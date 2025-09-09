<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Table\Table;

defined('_JEXEC') or die;

/**
 * KsbComponent model.
 *
 * @package   KsbComponent
 * @since     1.0.0
 */
class KsbComponentModelProjects extends BaseDatabaseModel {
    /**
     * @var PDO
     */
    private Table $projectTable;

    public function __construct($config = array()) {
        parent::__construct($config);
        $this->projectTable = $this->_createTable("Project", "KsbComponentTable");
    }

    public function getProjectXml($id) {
        $this->projectTable->load($id);
        // id should be treated as string
        return $this->projectTable->project_xml;
    }

    public function setProjectXml($id, SimpleXMLElement $xml) {
        $this->projectTable->load($id);
        $xmlStr = $xml->asXML();
        $this->projectTable->bind(["project_xml" => $xmlStr]);
        $this->projectTable->store();
        if ($this->projectTable->getError()){
            throw new Exception("error setting project xml: " . $this->projectTable->getError());
        }
        return true;
    }

    /**
     * @param $id
     * @param $items
     * @return void
     * @throws Exception
     *
     * Merges in ProjectItem objects that were returned from Spaix. If an item in the project
     * already has a matching spaix id, we reuse that item and only the fields in Spaix that woul
     * have changed
     */
    public function updatSpaixItemsInProject($id, $items) {
        $this->projectTable->load($id);
        $project = PumpProject::getById($id);

        // for each existing item in db, update or delete it based on if theres a matching new item
        foreach ($project->items as $i => $projectItem) {
            if ($projectItem->source == "xSelect") {
                $matchingItem = array_find($items, function($item) use ($projectItem) { return isset($item->spaixItemId) && $item->spaixItemId == $projectItem->spaixItemId; });
                if ($matchingItem) {
                    // update only fields that could have changed from Spaix.
                    $projectItem->set((object)[
                        "description" => $matchingItem->description,
                        // Do NOT update quantity for existing items. It was decided quantity in ProjectHub should be managed independently of Spaix for convenience
                        //"quantity" => $matchingItem->quantity,
                    ]);
                    // TODO if the price was manually set, we don't want to override this.
                    //      But it's also possible the item changed in a way where the price isn't valid
                    //      For now, just update the price if one exists. If a price doesn't exist,
                    //      use whatever existing price is on it - which would be from RFP
                    if ($matchingItem->netEach) {
                        $projectItem->netEach = $matchingItem->netEach;
                        $projectItem->lastRefreshed = $matchingItem->lastRefreshed;
                    }
                    // Preserve RFP status fields that shouldn't be reset by Spaix updates
                    // These fields are managed by the RFP system, not by Spaix
                    // repoint any children to the existing item
                    foreach ($items as $j => $item) {
                        if ($item->parentId == $matchingItem->id) {
                            $item->parentId = $projectItem->id;
                        }
                    }
                } else {
                    $project->items[$i] = null; // will filter this out later
                }
            }
        }
        // Add any new items in the items to project items
        foreach ($items as $i => $item) {
            $matchingItem = array_find($project->items, function($existingItem) use ($item) { return isset($item->spaixItemId) && $item->spaixItemId == $existingItem->spaixItemId; });
            if (!$matchingItem) {
                $project->items[] = $item;
            }
        }
        // Remove any null values we previous set
        $project->items = array_values(array_filter($project->items, fn($item) => $item !== null));;

        // update nonexistent parentIds. In certain cases, the parent pump can be replaced in spaix, which deletes
        // the old item. We should point its children to the new pump
        foreach ($project->items as $i => $item) {
            if (isset($item->parentId)) {
                $parentItem = array_find($project->items, fn($itm) => $itm->id == $item->parentId);
                if (!$parentItem) {
                    $matchingSpaixAccessory = array_find($items, fn($itm) => $itm->spaixItemId == $item->spaixItemId);
                    if ($matchingSpaixAccessory) {
                        $project->items[$i]->parentId = $matchingSpaixAccessory->parentId;
                    } else {
                        throw new Exception("Could not find new parent item for item " . $item->id);
                    }
                }
            }
        }

        $project->save();
    }


    /**
     * Rows coming back from Spaix that are describing the insllation, pump, and motor are not actual items and
     * shouldn't be saved to the project
     * @param $quoteRow
     * @return bool
     */
    private function shouldSkipQuoteRow($quoteRow)
    {
        $skipTypes = ["TDriveObj", "TCefuPumpInstall"];
        $itemType = strip_tags($quoteRow->ItemClass->asXml());
        return in_array($itemType, $skipTypes);
    }

    public function convertSpaixResponseToItems($projectId, SimpleXMLElement $xml) {
        $items = array();
        $currentPumpId = null;
        $currentSpaixGroupId = null;
        foreach ($xml->Data->Data->Data->ArrayOfQuoteDetail->quotedetail as $i => $quoteRow) {
            if (!$this->shouldSkipQuoteRow($quoteRow)) {
                $id = bin2hex(random_bytes(8));
                $price = strip_tags($quoteRow->Price->asXml());
                $itemType = strip_tags($quoteRow->ItemClass->asXml());
                $quantity = strip_tags($quoteRow->Quantity->asXml());
                $spaixGroupId = strip_tags($quoteRow->SpaixGroupId->asXML());
                $spaixItemId = strip_tags($quoteRow->SpaixItemId->asXML());
                $description = strip_tags($quoteRow->Name->asXml());
                $itemNumber = strip_tags($quoteRow->ItemNumber->asXml());
                // For the pump, we want the more verbose <Description> field not the name. Without the label
                // Ex "Centrifugal pump: Amarex F-max 50-220/0682USG2"
                if ($itemType == "TCentrifugalPump") {
                    $description = strip_tags($quoteRow->Description->asXml());
                    $description = preg_replace('/^[\w ]+?: /', '', $description, 1);
                }

                if ($itemType == "TCentrifugalPump") {
                    $currentPumpId = $id;
                    $currentSpaixGroupId = $spaixGroupId;
                }
                if ($price == "On req.") {
                    $price = null;
                }

                $item = ProjectItem::fromJson([
                    "id" => $id,
                    "description" => $description,
                    // TODO lookup prices here before inserting the items
                    "netEach" => is_numeric($price) ? floatval($price) : null,
                    "lastRefreshed" => date("c"),
                    "source" => "xSelect",
                    "quantity" => is_numeric($quantity) ? intval($quantity) : 1,
                    "spaixItemId" => $spaixItemId,
                ]);
                if ($itemType == "TCentrifugalPump") {
                    // add additional information about pump specs
                    $pumpDetails = new stdClass();
                    if (isset($quoteRow->Voltage)) {
                        $pumpDetails->voltage = strip_tags($quoteRow->Voltage->asXML());
                    }
                    if (isset($quoteRow->ImpellerDiameter)) {
                        $pumpDetails->impellerDiameter = strip_tags($quoteRow->ImpellerDiameter->asXML());
                    }
                    $item->pumpDetails = $pumpDetails;
                }

                if ($itemType == "TAccsyObj" && $spaixGroupId == $currentSpaixGroupId) {
                    $item->parentId = $currentPumpId;
                }
                if ($itemNumber && !ctype_space($itemNumber)) {
                    $item->identNumber = $itemNumber;
                }
                $items[] = $item;
            }
        }
        return $items;
    }
}