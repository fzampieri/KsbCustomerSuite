<?php

use Joomla\CMS\Response\JsonResponse;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\Database\DatabaseInterface;


require JPATH_COMPONENT_SITE . '/vendor/autoload.php';
require_once __DIR__ . '/KsbDatabaseModel.php';

// Constants
const STALE_DAYS_THRESHOLD = 90;


function convertLeadTimeWeeksToString($numWeeks) {
    if (!is_numeric($numWeeks)) {
        throw new Exception("leadTime must be numeric (number of weeks). Received: " . $numWeeks);
    }
    return $numWeeks === 1 ? "1 week" : $numWeeks . " weeks";

}

class ProjectDocument {
    public string $filename;
    public string $url;
    public string $document_type = 'general';
    public ?string $upload_date = null;
}

class ProjectItem implements JsonSerializable
{
    use KsbDatabaseModel;

    public string $id;
    public string $source;
    public ?float $netEach = null;
    public int $quantity = 1;
    public string $tagNumber;
    public string $description;
    public ?string $identNumber = null;
    // This is for the refresh date of the price
    public ?string $lastRefreshed = null;
    public ?bool $manuallyPriced = false;
    public ?string $rfpPriceStatus = null; // null | "requested" | "complete"
    public ?string $rfpLeadTimeStatus = null; // null | "requested" | "complete"
    public ?object $pumpDetails = null;
    public ?string $parentId = null;
    public ?string $spaixItemId = null;
    public ?string $leadTime = null;
    public ?string $leadTimeLastRefreshed = null;
    public ?bool $manualLeadTime = false;
    public ?string $rfpComment = null; // RFP-specific comment for this line item
    public ?float $rfpPrice = null; // Temporary price during RFP review
    public ?string $rfpLeadTime = null; // Temporary lead time during RFP review
    public ?string $userNotes = null; // User notes to AE for this line item
    private ?array $_initialValues = null;

    /**
     * @param $json object[] list of stclass project items
     * @return ProjectItem[]
     */
    public static function fromJsonList(array $json) {
        $items = [];
        foreach ($json as $item) {
            $items[] = ProjectItem::fromJson($item);
        }
        return $items;
    }

    public static function fromJson(object|array $json): ProjectItem {
        $container = JFactory::getContainer();
        /** @var KsbComponentUtils $ksbUtil */
        $ksbUtil = $container->get(KsbComponentUtils::class);
        $json = $ksbUtil->toStdClassRecursive($json);
        // fix for existing projects that have pumpDetails saved incorrectly as [] not {}
        if (isset($json->pumpDetails) && is_array($json->pumpDetails) && sizeof($json->pumpDetails) == 0) {
            $json->pumpDetails = new stdClass();
        }
        
        // Migration: Convert rfpStatus to rfpPriceStatus and add rfpLeadTimeStatus
        if (property_exists($json, 'rfpStatus') && !property_exists($json, 'rfpPriceStatus')) {
            $json->rfpPriceStatus = $json->rfpStatus;
            unset($json->rfpStatus);
        }
        
        // Migration: Set rfpLeadTimeStatus based on leadTime and manualLeadTime
        if (!property_exists($json, 'rfpLeadTimeStatus')) {
            if (isset($json->manualLeadTime) && $json->manualLeadTime === true) {
                $json->rfpLeadTimeStatus = "complete";
            } elseif (isset($json->leadTime) && $json->leadTime !== null) {
                $json->rfpLeadTimeStatus = "complete";
            } else {
                $json->rfpLeadTimeStatus = null;
            }
        }
        $obj = new ProjectItem();
        $initialValues = [];
        $fieldNames = $obj->getFields();
        foreach ($fieldNames as $fieldName) {
            if (property_exists($json, $fieldName)) {
                $obj->$fieldName = $json->$fieldName;
                if ($obj->_initialValues === null) {
                    $initialValues[$fieldName] = $json->$fieldName;
                }
            }
        }
        $obj->_initialValues = $initialValues;
        return $obj;
    }

    public function set(object $data) {
        $obj_keys = $this->getFields();
        foreach ($obj_keys as $key) {
            if (in_array($key, array_keys(get_object_vars($data)))) {
                $this->$key = $data->$key;
            }
        }
    }

    /**
     *
     * Updates the estimatedLeadTime field and leadTimeLastRefreshed field from Infor if it has a identNumber.
     * If it does not, the leadtime is reset to null and requires another RFP.
     * Does not save it, you still must call save() on the project
     * @return void
     */
    public function refreshLeadTime() {
        /**@var KsbComponentModelInfor $inforModel **/
        if ($this->identNumber == null) {
            $this->leadTime = null;
            $this->leadTimeLastRefreshed = date("c");
            return;
        }

        $inforModel = JFactory::getApplication()->bootComponent('com_ksbcomponent')->getMVCFactory()->createModel('Infor', 'KsbComponentModel');
        $stockInfo = $inforModel->getStockInfoForItems([
            [
                "itemId" => 1,
                "productId" => $this->identNumber,
                "quantity" => strval($this->quantity),
                "unit" => "PCE"
            ]
        ]);
        $stockInfo = json_decode($stockInfo);
        if (sizeof($stockInfo->items) > 0) {
            if (strcasecmp($stockInfo->items[0]->leadTime, "Upon Request") !== 0) {
                $this->leadTime = $stockInfo->items[0]->leadTime;
                $this->leadTimeLastRefreshed = date("c");
            } else {
                $this->leadTime = null;
                $this->leadTimeLastRefreshed = date("c");
            }
        }
    }

    public function valueHasChanged(string $field): bool {
        if (($this->_initialValues[$field] ?? null) != $this->$field) {
            return true;
        }
        return false;
    }

    public function jsonSerialize(): mixed
    {
        $arr = get_object_vars($this);
        unset($arr['_initialValues']);;
        return $arr;
    }
}

class PumpProject implements JsonSerializable {
    use KsbDatabaseModel;

    public ?string $application_type = null;
    public ?bool $basis_of_design = null;
    public ?string $bid_date = null;
    /** @var object{id: int, name: string, username: string} $creator */
    public ?object $creator = null;
    public ?string $created_at = null;
    public ?string $end_user_name = null;
    public ?string $engineer_name = null;
    public ?string $estimated_order_date = null;
    public ?string $existing_brand = null;
    public ?string $id = null;
    public ?string $industry_type = null;
    public ?bool $is_test_project = null;
    /** @var ProjectItem[] */
    public ?array $items = [];
    /** @var object{id: int, name: string, username: string} $creator */
    public ?object $last_modified_user = null;
    public ?string $user_notes = null; // notes for ae during RFP
    public ?string $project_notes = null; // Notes on project details page
    public ?string $project_id = null;
    public ?string $project_name = null;
    public ?string $project_phase = null;
    public ?string $project_type = null;
    public ?string $regional_manager = null;
    public ?string $shipping_address = null;
    public ?string $shipping_city = null;
    public ?string $shipping_zip = null;
    public ?string $shipping_contact_name = null;
    public ?string $shipping_phone = null;
    public ?string $shipping_state = null;
    public ?string $status = "editing";
    public ?string $updated_at = null;
    public ?string $win_probability = null;

    public ?string $application_engineer_username = null;

    private KsbComponentUtils $ksbUtil;
    private KsbComponentTableProject $projectTable;

    public function __construct()
    {
        $container = JFactory::getContainer();
        $this->ksbUtil = $container->get(KsbComponentUtils::class);
        $this->projectTable = JFactory::getApplication()->bootComponent('com_ksbcomponent')->getMVCFactory()->createTable("Project", "KsbComponentTable");
    }

    public function save(): PumpProject {
        $this->checkUserPermissions();
        $user = JFactory::getApplication()->getIdentity();

        foreach ($this->items ?? [] as $item) {
            if ($item->valueHasChanged("netEach") && !$this->ksbUtil->isKsbUser()) {
                throw new Exception("netEach cannot be changed by user");
            }
            if ($item->identNumber === "") {
                throw new Exception("Item identNumber should not be empty. Should be populated or null");;
            }
        }

        $project_table = $this->projectTable;

        $db_values_array = get_object_vars($this);

        $db_values_array['last_modified_user_id'] = $user->id;
        if ($this->id == null) {
            $db_values_array['creator_id'] = $user->id;
        }
        // convert booleans to 1/0
        foreach ($db_values_array as $k => $v) {
            if (is_bool($v)) {
                $db_values_array[$k] = $v ? 1 : 0;
            }
        }
        // TODO convert nested objects like creator: {id: 1234, ... } to its creator_id equivalent.
        //        Right now we ignore them and just set the ids during save, which works for now

        $db_values_array['items'] = json_encode($db_values_array['items']);
        $project_table->load($this->id);
        $changed_values = $this->getChangedValues($db_values_array, $project_table);
        if (in_array("items.netEach", $changed_values) && !$this->ksbUtil->isKsbUser()) {
            throw new Exception("netEach cannot be changed by user");
        }
        $project_table->bind($db_values_array);
        // add some calculated fields that might be useful for analytics purposes later.
        $project_table->project_value = $this->getProjectValue();
        $project_table->last_refreshed_date = $this->getLastRefreshedDate();
        $project_table->store(true);
        if ($project_table->getError()){
            throw new Exception("error updating project: " . $project_table->getError());
        }
        $id = $project_table->id;
        $updated_project = self::getById($id);
        $this->set($updated_project);
        return $this;
    }

    private function getChangedValues($new_db_values, $old_db_values): array {
        $fields = $this->projectTable->getFields();
        $changed_values = [];
        foreach ($fields as $field_name => $field_metadata) {
            if (isset($new_db_values[$field_name]) && $new_db_values[$field_name] != $old_db_values->$field_name) {
                $changed_values[] = $field_name;
            }
        }
        $old_items = json_decode($old_db_values->items);
        $new_items = json_decode($new_db_values['items']);

        foreach ($new_items as $new_item) {
            $old_item = null;
            foreach ($old_items as $item) {
                if ($item->id === $new_item->id) {
                    $old_item = $item;
                    break;
                }
            }
            if ($old_item) {
                foreach (get_object_vars($new_item) as $field_name => $new_value) {
                    if (isset($new_value) && $new_value !== $old_item->$field_name) {
                        $changed_values[] = "items." . $field_name;
                    }
                }
            }
        }
        return array_unique($changed_values);
    }

    /**
     * @since 1.5
     * @return PumpProject[]
     */
    public static function getAll($id = null, $user_id = null) {
        $db = JFactory::getContainer()->get(DatabaseInterface::class);
        $query = $db->getQuery(true);
        $query
            ->select(['project.*'])
            ->select( ["creator.id as 'creator.id'", "creator.name as 'creator.name'", "creator.username as 'creator.username'"])
            ->select( ["updater.id as 'last_modified_user.id'", "updater.name as 'last_modified_user.name'", "updater.username as 'last_modified_user.username'"])
            ->from($db->qn('#__ksb_project', 'project'))
            ->join('LEFT', '#__users as creator', 'project.creator_id = creator.id')
            ->join('LEFT', '#__users as updater', 'project.last_modified_user_id = updater.id')
            ->order('project.created_at DESC');

        // TODO pass in arbitrary columns and allow for contains searches
        if ($id) {
            $query->where('project.id = ' . $db->quote($id));
        }
        if ($user_id) {
            $query->where('creator.id = ' . $db->quote($user_id));
        }
//        echo $query;
//        die();
        $db->setQuery($query);
        $result = $db->loadObjectList();
        $projectsJson = array();
        foreach ($result as $i => $value) {
            $projectsJson[] = PumpProject::fromDbResult($value);
        }
        return $projectsJson;
    }

    public static function getById($id) : PumpProject|null {
        $results = PumpProject::getAll(id: $id);
        if (sizeof($results) > 0) {
            $result = $results[0];
            return $result;
        } else {
            return null;
        }
    }

    public function set(object $data) {
       $data = $this->ksbUtil->toStdClassRecursive($data);
       $obj_field_names = $this->getFields();
       foreach ($obj_field_names as $key) {
            if (in_array($key, array_keys(get_object_vars($data)))) {
                switch($key) {
                    case "items":
                        $existingItems = $this->items ?? [];
                        $this->items = [];
                        foreach ($data->items as $newItem) {
                            $existingMatch = null;
                            foreach ($existingItems as $existingItem) {
                                if ($existingItem->id === $newItem->id) {
                                    $existingMatch = $existingItem;
                                    break;
                                }
                            }
                            if ($existingMatch) {
                                $existingMatch->set($newItem);
                                $this->items[] = $existingMatch;
                            } else {
                                $itemObj = ProjectItem::fromJson($newItem);
                                // new items should set their lead times
                                $itemObj->refreshLeadTime();
                                $this->items[] = $itemObj;
                            }
                        }
                        break;
                    default:
                        $this->$key = $data->$key;
                }
            }
        }
    }

    /**
     * Instantiate a PumpProject from an associative array of its JSON representation.
     * If $json['id'] is set, calling save() will update the existing project. Otherwise, a new
     * project is created on save()
     *
     * @param $json array respresentation of pump project
     * @return PumpProject
     */
    public static function fromJson(array|object $json): PumpProject {
        $ret = new PumpProject();
        $container = JFactory::getContainer();
        /** @var KsbComponentUtils $ksbUtil */
        $ksbUtil = $container->get(KsbComponentUtils::class);
        // make sure nested values are always assoc array and not stdclass
        $json = $ksbUtil->toStdClassRecursive($json);
        $ret->set($json);
        return $ret;
    }

    public function jsonSerialize(): mixed
    {
        $ret = get_object_vars($this);
        $ret['documents'] = $this->getDocuments();
        $ret['project_value'] = $this->getProjectValue();
        $ret['last_refreshed_date'] = $this->getLastRefreshedDate();
        unset($ret['ksbUtil']);
        unset($ret['projectTable']);
        return $ret;
    }


    private static function fromDbResult($dbResult): PumpProject {
        $ret = new PumpProject();
        $obj_fields = get_object_vars($ret);

        foreach (array_keys($obj_fields) as $key) {
            $dbValue = $dbResult->$key ?? null;
            if ($dbValue) {
                // special cases of mapping DB fields to object fields
                switch ($key) {
                    case "items":
                        // Items need to be converted to real JSON dictionary
                        $arr = json_decode($dbValue);
                        $ret->items = ProjectItem::fromJsonList($arr);
                        break;
                    case "project_xml":
                        // project_xml is too large to include by default
                        break;
                    case "id":
                        // item is stored as number, but should be treated as string
                        $ret->id = strval($dbValue);
                        break;
                    default:
                        $ret->$key = $dbValue;
                }
            } else {
                foreach ($dbResult as $nested_db_key => $nested_db_value) {
                    if (str_contains($nested_db_key, $key . ".") && $nested_db_value !== null) {
                        $nested_field = explode('.', $nested_db_key)[1];
                        if ($ret->$key === null) {
                            $ret->$key = new stdClass();
                        }
                        $ret->$key->$nested_field = $nested_db_value;
                    }
                }
            }
        }
        $ret->project_id = self::getProjectId($dbResult->id);
        return $ret;
    }


    private static function getProjectId($id) {
       return "X-ID" . str_pad($id, 3, "0", STR_PAD_LEFT);
    }

    /**
     * @param $requestFiles This is the content of an entry of $_FILES
     * @return void
     */
    public function addDocuments($requestFiles) {
        $ksbUtil = $this->ksbUtil;
        if ($requestFiles && count($requestFiles['tmp_name']) > 0) {
            // Create or use a directory in /images/uploads/projecthub/{id}-{random_string} to store uploads
            $uploadDir = $this->getDocumentsDirectory();
            foreach ($requestFiles['tmp_name'] as $i => $tmpName) {
                // TODO where should these be stored? A shared drive?
                move_uploaded_file($tmpName, $uploadDir . '/' . $ksbUtil->sanitizeFilename($requestFiles['name'][$i]));
            }
        }
    }

    /**
     * @return ProjectDocument[]
     */
    public function getDocuments() {
        $baseDir = JPATH_SITE . '/images/uploads/projecthub';
        $uploadDir = $this->getDocumentsDirectory();
        if ($uploadDir) {
            $documents = [];

            // Get regular documents
            $files = glob($uploadDir . '/*');
            foreach ($files as $file) {
                // Skip directories
                if (is_dir($file)) {
                    continue;
                }
                $document = new ProjectDocument();
                $document->filename = basename($file);
                $document->url = JUri::base() . 'images/uploads/projecthub/' . basename($uploadDir) . '/' . $document->filename;
                $document->document_type = 'general';
                // Use file modification time for upload date
                $document->upload_date = date('c', filemtime($file));
                $documents[] = $document;
            }

            // Get RNC documents
            $rncDir = $uploadDir . '/rnc';
            if (is_dir($rncDir)) {
                $rncFiles = glob($rncDir . '/*');
                foreach ($rncFiles as $file) {
                    // Skip directories
                    if (is_dir($file)) {
                        continue;
                    }
                    $document = new ProjectDocument();
                    $document->filename = basename($file);
                    $document->url = JUri::base() . 'images/uploads/projecthub/' . basename($uploadDir) . '/rnc/' . $document->filename;
                    $document->document_type = 'rnc';
                    // Use file modification time for upload date
                    $document->upload_date = date('c', filemtime($file));
                    $documents[] = $document;
                }
            }

            return $documents;
        } else {
            return [];
        }
    }

    public function getDocumentsDirectory(): string|null {
        if (!$this->id) {
            return null;
        }
        $baseDir = JPATH_SITE . '/images/uploads/projecthub';
        $existingDirs = glob($baseDir . '/' . $this->ksbUtil->sanitizeFilename($this->id) . '-*');
        if (count($existingDirs) > 0) {
            return $existingDirs[0];
        }
        $uploadDir = $baseDir . '/' . $this->ksbUtil->sanitizeFilename($this->id) . '-' . bin2hex(random_bytes(16));
        mkdir($uploadDir, 0755, true);
        return $uploadDir;
    }

    /**
     * Deletes a document from the project's document directory
     * @param string $filename The name of the file to delete
     * @return bool True if the file was deleted successfully, false otherwise
     * @throws Exception If the project has no document directory or the file doesn't exist
     */
    public function deleteDocument(string $filename): bool {
        $uploadDir = $this->getDocumentsDirectory();
        if (!$uploadDir) {
            throw new Exception("Project document directory not found");
        }

        // Check if it's an RNC document first (in rnc subdirectory)
        $rncFilePath = $uploadDir . '/rnc/' . $this->ksbUtil->sanitizeFilename($filename);
        if (file_exists($rncFilePath)) {
            return unlink($rncFilePath);
        }

        // Check regular documents directory
        $filePath = $uploadDir . '/' . $this->ksbUtil->sanitizeFilename($filename);
        if (!file_exists($filePath)) {
            throw new Exception("File not found");
        }

        return unlink($filePath);
    }

    /**
     * Returns a list of data necessary to render the projects page. It is not an array of PumpProject objects
     * @return array
     */
    public static function getProjectListData() {
        $ksbUtil = JFactory::getContainer()->get(KsbComponentUtils::class);
        $db = JFactory::getContainer()->get(DatabaseInterface::class);
        $query = $db->getQuery(true);
        $query
            ->select(['project.id', 'project.end_user_name', 'project.project_value', 'project.last_refreshed_date', 'project.created_at', 'project.updated_at', 'project.project_name', 'project.status'])
            ->select( ["creator.name as 'creator_name'", "creator.username as 'creator_username'"])
            ->select( ["updater.name as 'last_modified_name'", "updater.username as 'last_modified_username'"])
            ->from($db->qn('#__ksb_project', 'project'))
            ->join('LEFT', '#__users as creator', 'project.creator_id = creator.id')
            ->join('LEFT', '#__users as updater', 'project.last_modified_user_id = updater.id')
            ->order('project.created_at DESC');

        $app = JFactory::getApplication();
        $user = $app->getIdentity();
        // Do not trust $user->email here because user can change that
        $userDomain = $ksbUtil->getUserDomain($user->username);
        if ($userDomain != "ksb.com" && !$user->authorise('core.admin')) {
            $query->where("creator.username LIKE concat('%@', " . $db->quote($userDomain) . ")");
        }
        $db->setQuery($query);
        $result = $db->loadObjectList();
        foreach ($result as $i => $value) {
            $value->project_id = self::getProjectId($value->id);
            $value->id = strval($value->id);
        }
        return $result;
    }

    public function getLastRefreshedDate(): string | null {
        $earliestDate = null;
        foreach ($this->items as $item) {
            if ($earliestDate == null || strtotime($item->lastRefreshed) < strtotime($earliestDate)) {
                $earliestDate = $item->lastRefreshed;
            }
        }
        if ($earliestDate == null) {
            return null;
        } else {
            $dt = new DateTime($earliestDate);
            return $dt->format('Y-m-d H:i:s.u');
        }
    }

    /** Returns total price of all items added up. Returns null if any item price is upon request */
    private function getProjectValue(): float | null {
        $value = 0;
        foreach ($this->items as $item) {
            if (!$item->netEach) {
                return null;
            }
            $value += $item->netEach * $item->quantity;
        }
        return $value;
    }

    public function delete(): bool {
        $this->checkUserPermissions();
        $success = $this->projectTable->delete($this->id);
        if (!$success) {
            $app = JFactory::getApplication();
            http_response_code(400);
            echo new JsonResponse(null, $this->projectTable->getError(), true);
            die();
        }
        $uploadsDir = $this->getDocumentsDirectory();
        if ($uploadsDir && is_dir($uploadsDir)) {
            array_map('unlink', glob($uploadsDir . '/*'));
            rmdir($uploadsDir);
        }
        return true;
    }

    /**
     * Makes sure a user is allowed to modify this project. They must either be from the creator's same domain or a admin (ksb.com) user
     * @return true|void
     * @throws Exception
     */
    public function checkUserPermissions() {
        $app = JFactory::getApplication();
        $user = $app->getIdentity();
        $ksbUtil = JFactory::getContainer()->get(KsbComponentUtils::class);

        if ($user->authorise('core.admin')) {
            return true;
        }
        
        if ($ksbUtil->getUserDomain($user->username) == "ksb.com") {
            return true;
        }
        if (!$this->id) {
            // If no ID, new project is being created. Anyone can do this
            return true;
        }
        if ($this->ksbUtil->getUserDomain($this->creator->username) != $this->ksbUtil->getUserDomain($user->username)) {
            $app->setHeader('Status', '401', true);
            throw new Exception("User does not have permission to this project");
        }
    }

    /**
     * Initiate RFP for items without prices or lead times
     * Sets rfpPriceStatus to "requested" for all items with null netEach
     * Sets rfpLeadTimeStatus to "requested" for all items with null leadTime
     */
    public function initiateRfp($projectNotes = null, $itemNotes = null): void {
        if (!$this->items) {
            $this->items = [];
        }
        // Apply project-level notes
        if ($projectNotes !== null) {
            $this->user_notes = $projectNotes;
        }
        // Apply per-item notes if provided as associative array id=>note
        if (is_array($itemNotes)) {
            $notesById = $itemNotes;
            foreach ($this->items as $item) {
                if (isset($notesById[$item->id]) && $notesById[$item->id] !== null) {
                    $item->userNotes = strval($notesById[$item->id]);
                }
            }
        }
        foreach ($this->items as $item) {
            if ($item->netEach === null) {
                $item->rfpPriceStatus = "requested";
            }
            if ($item->leadTime === null) {
                $item->rfpLeadTimeStatus = "requested";
            }
        }
        if (empty($this->application_engineer_email)) {
            $creatorUser = JFactory::getContainer()->get(UserFactoryInterface::class)->loadUserByUsername($this->creator->username);;
            $this->application_engineer_username = $this->ksbUtil->getUserProfileField($creatorUser->username, 'ksbprofile.application_engineer_email');;
        }
        $this->status = "rfp_requested";
    }

    /**
     * Update RFP for items without prices or lead times
     * Sets rfpPriceStatus to "requested" for items with null netEach that don't already have rfpPriceStatus
     * Sets rfpLeadTimeStatus to "requested" for items with null leadTime that don't already have rfpLeadTimeStatus
     */
    public function updateRfp($itemNotes = null): void {
        if (!$this->items) {
            return;
        }
        // Apply per-item notes if provided
        if (is_array($itemNotes)) {
            foreach ($this->items as $item) {
                if (isset($itemNotes[$item->id]) && $itemNotes[$item->id] !== null) {
                    $item->userNotes = strval($itemNotes[$item->id]);
                }
            }
        }
        
        foreach ($this->items as $item) {
            if ($item->netEach === null && $item->rfpPriceStatus === null) {
                $item->rfpPriceStatus = "requested";
            }
            if ($item->leadTime === null && $item->rfpLeadTimeStatus === null) {
                $item->rfpLeadTimeStatus = "requested";
            }
        }
    }

    /**
     * Cancel RFP - reset rfpPriceStatus and rfpLeadTimeStatus to null for all items with "requested" status
     */
    public function cancelRfp(): void {
        if (!$this->items) {
            $this->items = [];
        }
        
        foreach ($this->items as $item) {
            if ($item->rfpPriceStatus === "requested") {
                $item->rfpPriceStatus = null;
            }
            if ($item->rfpLeadTimeStatus === "requested") {
                $item->rfpLeadTimeStatus = null;
            }
            // Clear rfpPrice and rfpLeadTime when RFP is cancelled
            $item->rfpPrice = null;
            $item->rfpLeadTime = null;
        }
        $this->status = "editing";
    }

    /**
     * Get count of items that need RFP (have null prices or lead times)
     */
    public function getItemsNeedingRfp(): int {
        if (!$this->items) {
            return 0;
        }
        
        $count = 0;
        foreach ($this->items as $item) {
            if ($item->netEach === null || $item->leadTime === null) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Get count of items with RFP requested for prices
     */
    public function getItemsWithPriceRfpRequested(): int {
        if (!$this->items) {
            return 0;
        }
        
        $count = 0;
        foreach ($this->items as $item) {
            if ($item->rfpPriceStatus === "requested") {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Get count of items with RFP requested for lead times
     */
    public function getItemsWithLeadTimeRfpRequested(): int {
        if (!$this->items) {
            return 0;
        }
        
        $count = 0;
        foreach ($this->items as $item) {
            if ($item->rfpLeadTimeStatus === "requested") {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Remove all RNC items from the project
     */
    public function removeRncItems(): void {
        if (!$this->items) {
            return;
        }

        $this->items = array_filter($this->items, function($item) {
            return $item->source !== 'rnc';
        });
    }

    /**
     * Add RNC items from Excel file
     */
    public function addRncItemsFromExcel(string $filepath): void {
        $overviewSheetName = "Overview Test";
        $fileType = "Xlsx";
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($fileType);
        $reader->setReadDataOnly(true);
        $workbook = $reader->load($filepath);
        $overviewSheet = $workbook->getSheetByName($overviewSheetName);
        $removeThese = [",", "$"]; // Characters to remove from float strings

        // Check if sheet exists
        if(!$overviewSheet) {
            throw new Exception("File is not a valid RNC sheet. No Overview sheet found");
        }
        $highestRow = $overviewSheet->getHighestRow();
        $rows = [];
        for ($row = 1; $row <= $highestRow; $row++) {
            // VERY IMPORTANT that the spreadsheet uses automatic calculation, as PHPSpreadsheet does not have the
            // processing power to calculate formulas itself. If there is data discrepencies during RNC upload, this is
            // the first place to look. By default, Excel should do automatic calculation
            // https://support.microsoft.com/en-us/office/change-formula-recalculation-iteration-or-precision-in-excel-73fc7dac-91cf-4d36-86e8-67124f6bcce4
            $rowData = [];
            foreach (range('A', 'G') as $col) {
                $cell = $overviewSheet->getCell($col . $row);
                if ($cell) {
                    if ($cell->isFormula()) {
                        $rowData[] = $cell->getOldCalculatedValue();
                    } else {
                        $rowData[] = $cell->getValue();
                    }
                    if (last($rowData) == "N/A" or last($rowData) == "0" or last($rowData) == "#REF!" or trim(last($rowData)) == "") { // "N/A" and "0" should be treated as null
                        $rowData[count($rowData) - 1] = null;
                    }
                } else {
                    $rowData[] = null;
                }
            }
            $rows[] = $rowData;
        }
        // Get number of pumps in file (currently not in use)
        $numPumps = intval($rows[0][1]);
        // Ignore the header rows
        $rows = array_slice($rows, 4);
        // Keep track of the number of pumps read so far
        $currentPump = 0;
        $pump = null;
        foreach($rows as $row) {
            // Ths is the header for the next pump, so null out current pump and move on to the next
            if(str_contains($row[0], "Pump") and is_null($row[4])){
                $pump = null;
                ++$currentPump;
            }
            // If there is content, its an item and should be read
            else if(!is_null($row[0])){
                // This is a new pump, iniitialize it
                if(is_null($pump)){
                    // Check if this pump already exists in the project
                    $pumpId = last($row); 
                    if(!is_null($pumpId)) {
                        // Update item
                        $pump = $this->updateItem($pumpId, $row);
                    }
                    // Pump does not exist, create it
                    else {
                        $pumpId = bin2hex(random_bytes(8));
                        $pump = ProjectItem::fromJson([
                            'id' => $pumpId,
                            'source' => 'rnc',
                            'description' => $row[0] ?? '',
                            'identNumber' => $row[1] ?? null,
                            'quantity' => intval($row[2]) ?: 1,
                            'leadTime' => !empty($row[3]) ? convertLeadTimeWeeksToString($row[3]) : null,
                            'netEach' => !empty($row[4]) ? floatval($row[4]) : null,
                        ]);
                        $this->items[] = $pump;
                    }
                }
                // This is an accessory, so add it to the current pump
                else {
                    $accessoryId = last($row); 
                    // print_r($row);
                    // If accessory already exists, update it
                    if(!is_null($accessoryId)) {
                        $this->updateItem($accessoryId, $row);
                    }
                    // New accessory, add it to the project
                    else {
                        $accessoryId = bin2hex(random_bytes(8));
                        $accessory = ProjectItem::fromJson([
                            'id' => $accessoryId,
                            'source' => 'rnc',
                            'parentId' => $pump->id,
                            'description' => $row[0] ?? '',
                            'identNumber' => $row[1] ?? null,
                            'quantity' => intval($row[2]) ?: 1,
                            'leadTime' => !empty($row[3]) ? convertLeadTimeWeeksToString($row[3]) : null,
                            'netEach' => $row[4] !== '' ? floatval(str_replace($removeThese, "", $row[4])) : null,
                        ]);
                        $this->items[] = $accessory;
                    }
                }
            }
        }
    }

    /**
     * Update pump/accessory item when an existing project hub item is found in RNC upload
     * @param $itemId int Id of the item to search and update for
     * @return ProjectItem Reference to the existing pump
     */
    private function updateItem(string $itemId, array $row) {
        // Find the existing pump in the project
        $updateItem = null;
        foreach($this->items as &$item) {   
            if($item->id === $itemId) {
                $updateItem =& $item;
                break;
            }
        }
        // If still null, id was not found in project hub
        if(is_null($updateItem)) {
            throw new Exception("Item has an ID {$itemId} specified that does not correspond to an item on the project");
        }
        // Update item fields
        $updateItem->description = $row[0] ?? '';
        $updateItem->identNumber = $row[1] ?? null;
        $updateItem->quantity = intval($row[2]) ?: 1;
        $updateItem->leadTime = !empty($row[3]) ? convertLeadTimeWeeksToString($row[3]) : null;
        $updateItem->netEach = !empty($row[4]) ? floatval($row[4]) : null;
        $updateItem->rfpPriceStatus = "complete";
        $updateItem->rfpLeadTimeStatus = "complete";

        return $updateItem;
    }

    /**
     * Complete RFP - set netEach to rfpPrice for all items and clear rfpPrice
     * Sets rfpPriceStatus to "complete" for all items with rfpPrice set
     */
    public function completeRfp(): void {
        if (!$this->items) {
            return;
        }

        foreach ($this->items as $item) {
            if ($item->rfpPrice !== null) {
                $item->netEach = $item->rfpPrice;
                $item->rfpPriceStatus = "complete";
                $item->rfpPrice = null;
                $item->lastRefreshed = date("c");
            }
            if ($item->rfpLeadTime !== null) {
                $item->leadTime = $item->rfpLeadTime;
                $item->rfpLeadTimeStatus = "complete";
                $item->rfpLeadTime = null;
                $item->leadTimeLastRefreshed = date("c");
            }
        }
        $this->status = "rfp_complete";
    }

    /**
     * Refresh stale prices for all items in the project by calling the inventory model
     * Updates netEach and lastRefreshed for items with prices found in Infor
     * Sets netEach to null and rfpPriceStatus to null for items not found in Infor, as they will require
     * another RFP.
     */
    public function refreshExpiredItemPrices(): void {
        if (!$this->items) {
            return;
        }

        // Collect all ident numbers from items that have stale prices (more than STALE_DAYS_THRESHOLD days old)
        $staleIdents = [];
        $staleItems = [];
        foreach ($this->items as $item) {
            if ($item->netEach !== null) {
                if ($item->lastRefreshed) {
                    $lastRefreshedDate = new DateTime($item->lastRefreshed);
                    $now = new DateTime();
                    $daysDiff = $now->diff($lastRefreshedDate)->days;
                    if ($daysDiff > STALE_DAYS_THRESHOLD) {
                        $staleItems[] = $item;
                        if ($item->identNumber) {
                            $staleIdents[] = $item->identNumber;
                        }
                    }
                }
            }
        }

        // Get prices from Infor
        $inventoryModel = JFactory::getApplication()->bootComponent('com_ksbcomponent')->getMVCFactory()->createModel('Inventory', 'KsbComponentModel');
        $priceDict = $inventoryModel->getInforPrices($staleIdents);

        // Update only stale items based on price results
        foreach ($staleItems as $item) {
            if (isset($priceDict[$item->identNumber])) {
                // Price found in Infor - update it
                $item->netEach = $priceDict[$item->identNumber];
                $item->lastRefreshed = date("c");
            } else {
                // Price not found in Infor - clear it and set rfpPriceStatus to null
                $item->netEach = null;
                $item->rfpPriceStatus = null;
                $item->lastRefreshed = date("c");
            }
        }
    }

    /**
     * Revalidate all stale item values by refreshing lead times and prices
     * Calls refreshLeadTime() on each stale item and refreshExpiredItemPrices() on the project
     * Saves the project after all updates
     */
    public function revalidateStaleItemValues(): void {
        if (!$this->items) {
            return;
        }

        // Refresh lead times for stale items only
        foreach ($this->items as $item) {
            if ($item->leadTimeLastRefreshed) {
                $lastRefreshedDate = new DateTime($item->leadTimeLastRefreshed);
                $now = new DateTime();
                $daysDiff = $now->diff($lastRefreshedDate)->days;
                if ($daysDiff > STALE_DAYS_THRESHOLD) {
                    $item->refreshLeadTime();
                }
            } else {
                // If no leadTimeLastRefreshed date, consider it stale
                $item->refreshLeadTime();
            }
        }

        // Refresh prices for stale items only
        $this->refreshExpiredItemPrices();

        // Save the project
        $this->save();
    }

        /**
     * Generate a PDF coversheet for the project using DomPDF
     * 
     * @param bool $showPrices Whether to show prices in the coversheet
     * @return string The generated PDF content as a string
     * @throws Exception On error
     */
    public function generateCoversheet(bool $showPrices = false): string {
        try {
            // Check if DomPDF is available
            if (!class_exists('Dompdf\Dompdf')) {
                throw new Exception('DomPDF library is not available');
            }

            // Create HTML content for the coversheet
            $html = $this->generateCoversheetHtml($showPrices);
            
            // Initialize DomPDF
            $dompdf = new \Dompdf\Dompdf();
            
            // Set options for better rendering
            $options = $dompdf->getOptions();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isPhpEnabled', false);
            $options->set('isRemoteEnabled', false);
            $options->set('defaultFont', 'DejaVu Sans');
            $dompdf->setOptions($options);
            
            // Load HTML and render PDF
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            
            // Return the PDF content as a string
            return $dompdf->output();
            
        } catch (Exception $e) {
            throw new Exception('Failed to generate coversheet: ' . $e->getMessage());
        }
    }

        /**
     * Generate HTML content for the coversheet
     * 
     * @param bool $showPrices Whether to show prices in the coversheet
     * @return string HTML content
     */
    private function generateCoversheetHtml(bool $showPrices = false): string {
        $projectName = htmlspecialchars($this->project_name ?? '');
        $creatorName = htmlspecialchars($this->creator->name ?? '');
        $industryType = htmlspecialchars($this->industry_type ?? '');
        $endUserName = htmlspecialchars($this->end_user_name ?? '');
        $bidDate = htmlspecialchars($this->bid_date ?? '');
        $applicationType = htmlspecialchars($this->application_type ?? '');
        $projectPhase = htmlspecialchars($this->project_phase ?? '');
        $engineerName = htmlspecialchars($this->engineer_name ?? '');
        $basisOfDesign = htmlspecialchars($this->basis_of_design ? 'Yes' : 'No');
        $estimatedOrderDate = htmlspecialchars($this->estimated_order_date ?? '');
        $regionalManager = htmlspecialchars($this->regional_manager ?? '');
        $projectNotes = htmlspecialchars($this->notes ?? '');

        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Project Coversheet - ' . $projectName . '</title>
            <style>
                body {
                    font-family: DejaVu Sans, Arial, sans-serif;
                    font-size: 10pt;
                    line-height: 1.4;
                    margin: 20px;
                    color: #333;
                }
                .header {
                    text-align: center;
                    margin-bottom: 30px;
                    border-bottom: 2px solid #2c5aa0;
                    padding-bottom: 20px;
                }
                .header h1 {
                    color: #2c5aa0;
                    font-size: 24pt;
                    margin: 0 0 10px 0;
                    font-weight: bold;
                }
                .header h2 {
                    color: #666;
                    font-size: 14pt;
                    margin: 0;
                    font-weight: normal;
                }
                .project-details {
                    margin-bottom: 30px;
                }
                .project-details h3 {
                    color: #2c5aa0;
                    font-size: 14pt;
                    margin: 0 0 15px 0;
                    border-bottom: 1px solid #ddd;
                    padding-bottom: 5px;
                }
                .details-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-bottom: 20px;
                }
                .details-table td {
                    padding: 8px;
                    border: 1px solid #ddd;
                    vertical-align: top;
                }
                .details-table .label {
                    background-color: #f5f5f5;
                    font-weight: bold;
                    width: 25%;
                    color: #2c5aa0;
                }
                .details-table .value {
                    width: 75%;
                }
                .items-section h3 {
                    color: #2c5aa0;
                    font-size: 14pt;
                    margin: 0 0 15px 0;
                    border-bottom: 1px solid #ddd;
                    padding-bottom: 5px;
                }
                .items-table {
                    width: 100%;
                    border-collapse: collapse;
                    font-size: 9pt;
                }
                .items-table th {
                    background-color: #2c5aa0;
                    color: white;
                    padding: 10px 8px;
                    text-align: left;
                    font-weight: bold;
                    border: 1px solid #1a4a7a;
                }
                .items-table td {
                    padding: 8px;
                    border: 1px solid #ddd;
                    vertical-align: top;
                }
                .items-table tr:nth-child(even) {
                    background-color: #f9f9f9;
                }
                .parent-item {
                    background-color: #e8f4fd !important;
                    font-weight: bold;
                }
                .child-item {
                    background-color: #f5f5f5;
                    padding-left: 20px;
                }
                .child-item td:first-child {
                    padding-left: 28px;
                }
                .line-number {
                    text-align: center;
                    font-weight: bold;
                    color: #2c5aa0;
                }
                .no-line-number {
                    text-align: center;
                    color: #999;
                }
                .text-right {
                    text-align: right;
                }
                .text-center {
                    text-align: center;
                }
                .total-row {
                    background-color: #2c5aa0 !important;
                    color: white;
                    font-weight: bold;
                }
                .total-row td {
                    border-color: #1a4a7a;
                }
                .page-footer {
                    margin-top: 30px;
                    text-align: center;
                    font-size: 8pt;
                    color: #666;
                    border-top: 1px solid #ddd;
                    padding-top: 10px;
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>KSBX Project Coversheet</h1>
                <h2>' . $projectName . '</h2>
            </div>
            
            <div class="project-details">
                <h3>Project Information</h3>
                <table class="details-table">
                    <tr>
                        <td class="label">Project Name:</td>
                        <td class="value">' . $projectName . '</td>
                        <td class="label">Industry Type:</td>
                        <td class="value">' . $industryType . '</td>
                    </tr>
                    <tr>
                        <td class="label">Creator:</td>
                        <td class="value">' . $creatorName . '</td>
                        <td class="label">Engineering Firm:</td>
                        <td class="value">' . $endUserName . '</td>
                    </tr>
                    <tr>
                        <td class="label">Bid Date:</td>
                        <td class="value">' . $bidDate . '</td>
                        <td class="label">Application Type:</td>
                        <td class="value">' . $applicationType . '</td>
                    </tr>
                    <tr>
                        <td class="label">Project Phase:</td>
                        <td class="value">' . $projectPhase . '</td>
                        <td class="label">Engineer:</td>
                        <td class="value">' . $engineerName . '</td>
                    </tr>
                    <tr>
                        <td class="label">Basis of Design:</td>
                        <td class="value">' . $basisOfDesign . '</td>
                        <td class="label">Estimated Order Date:</td>
                        <td class="value">' . $estimatedOrderDate . '</td>
                    </tr>
                    <tr>
                        <td class="label">Regional Manager:</td>
                        <td class="value">' . $regionalManager . '</td>
                        <td class="label"></td>
                        <td class="value"></td>
                    </tr>
                </table>
                
                <h3>Project Notes</h3>
                <div style="padding: 10px; border: 1px solid #ddd; background-color: #f9f9f9; min-height: 40px;">
                    ' . nl2br($projectNotes) . '
                </div>
            </div>
            
            <div class="items-section">
                <h3>Project Items</h3>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th style="width: 8%;">Line #</th>
                            <th style="width: 15%;">Tag Number</th>
                            <th style="width: 35%;">Description</th>
                            <th style="width: 8%;">Qty</th>
                            <th style="width: 12%;">Lead Time</th>
                            <th style="width: 12%;">Net Each</th>
                            <th style="width: 10%;">Total Net</th>
                        </tr>
                    </thead>
                    <tbody>';

        if ($this->items && count($this->items) > 0) {
            $lineNumber = 1;
            $totalProjectValue = 0;
            $topLevelItems = array_filter($this->items, function($item) {
                return empty($item->parentId);
            });

                            foreach ($topLevelItems as $parentItem) {
                    // Add parent item
                    $itemTotal = ($parentItem->netEach ?? 0) * $parentItem->quantity;
                    $totalProjectValue += $itemTotal;
                    
                    $netEachDisplay = $showPrices ? ($parentItem->netEach ? '$' . number_format($parentItem->netEach, 2) : 'N/A') : '';
                    $itemTotalDisplay = $showPrices ? ($itemTotal > 0 ? '$' . number_format($itemTotal, 2) : 'N/A') : '';
                    
                    $html .= '
                        <tr class="parent-item">
                            <td class="line-number">' . $lineNumber . '</td>
                            <td>' . htmlspecialchars($parentItem->tagNumber ?? 'N/A') . '</td>
                            <td>' . htmlspecialchars($parentItem->description ?? 'N/A') . '</td>
                            <td class="text-center">' . ($parentItem->quantity ?? 1) . '</td>
                            <td class="text-center">' . htmlspecialchars($parentItem->leadTime ?? 'N/A') . '</td>
                            <td class="text-right">' . $netEachDisplay . '</td>
                            <td class="text-right">' . $itemTotalDisplay . '</td>
                        </tr>';
                    
                    // Add child items
                    $childItems = array_filter($this->items, function($item) use ($parentItem) {
                        return $item->parentId === $parentItem->id;
                    });
                    
                    foreach ($childItems as $childItem) {
                        $childTotal = ($childItem->netEach ?? 0) * $childItem->quantity;
                        $totalProjectValue += $childTotal;
                        
                        $childNetEachDisplay = $showPrices ? ($childItem->netEach ? '$' . number_format($childItem->netEach, 2) : 'N/A') : '';
                        $childTotalDisplay = $showPrices ? ($childTotal > 0 ? '$' . number_format($childTotal, 2) : 'N/A') : '';
                        
                        $html .= '
                            <tr class="child-item">
                                <td class="no-line-number">-</td>
                                <td>' . htmlspecialchars($childItem->tagNumber ?? 'N/A') . '</td>
                                <td>' . htmlspecialchars($childItem->description ?? 'N/A') . '</td>
                                <td class="text-center">' . ($childItem->quantity ?? 1) . '</td>
                                <td class="text-center">' . htmlspecialchars($childItem->leadTime ?? 'N/A') . '</td>
                                <td class="text-right">' . $childNetEachDisplay . '</td>
                                <td class="text-right">' . $childTotalDisplay . '</td>
                            </tr>';
                    }
                    
                    $lineNumber++;
                }
                
                // Add total row
                $totalDisplay = $showPrices ? '$' . number_format($totalProjectValue, 2) : '';
                $html .= '
                        <tr class="total-row">
                            <td colspan="6" style="text-align: right; font-weight: bold;">Total Project Value:</td>
                            <td class="text-right">' . $totalDisplay . '</td>
                        </tr>';
        } else {
            $html .= '
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 20px; color: #666;">
                                No items added to this project yet.
                            </td>
                        </tr>';
        }
        
        $html .= '
                    </tbody>
                </table>
            </div>
            
            <div class="page-footer">
                <p>Generated on ' . date('F j, Y \a\t g:i A') . '</p>
            </div>
        </body>
        </html>';
        
        return $html;
    }

}
