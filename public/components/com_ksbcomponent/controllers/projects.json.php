<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

require_once __DIR__ . '/../vendor/autoload.php';

JLoader::import('/helpers/ssmsDbo', JPATH_COMPONENT_ADMINISTRATOR);

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\User\UserFactoryInterface;
use Joomla\Database\DatabaseInterface;


defined('_JEXEC') or die;


include_once __DIR__ . '/../data/PumpProject.php';
include_once __DIR__ . '/../utils/KsbKnockClient.php';
include_once __DIR__ . '/../utils/SpaixPdfUtils.php';

/**
 * KsbComponent controller.
 *
 * @package  KsbComponent
 * @since    1.0.0
 */
class KsbComponentControllerProjects extends BaseController {

    private KsbComponentUtils $ksbUtil;
    private KsbKnockClient $knockClient;

    public function __construct($config = array()) {
        parent::__construct($config);
        $container = JFactory::getContainer();
        $this->ksbUtil = $container->get(KsbComponentUtils::class);
        $this->knockClient = new KsbKnockClient();
    }

    /**
     * @return KsbComponentModelProjects
     * @since    1.0.0
     */
    public function getModel($name = 'Projects', $prefix = 'KsbComponentModel', $config = array('ignore_request' => true)) {
        $model = parent::getModel($name, $prefix, $config);
        return $model;
    }


    public function createProject() {
        $data = $_POST;
        
        // Get current user
        $user = JFactory::getApplication()->getIdentity();
        if (!$user || !$user->id) {
            $this->app->setHeader('Status', '403', true);
            echo json_encode(["error" => "User not authenticated"]);
            return;
        }

        // Get user's AE info and save to project
        try {
            $aeEmail = $this->ksbUtil->getUserProfileField($user->username, 'ksbprofile.application_engineer_email');

            if ($aeEmail) {
                $aeUser = JFactory::getContainer()->get(UserFactoryInterface::class)->loadUserByUsername($aeEmail);

                if ($aeUser && $aeUser->id) {
                    $data['application_engineer_username'] = $aeUser->username;
                }
            }
        } catch (Exception $e) {
            // Log error but don't fail project creation
            error_log("Failed to get regional manager info: " . $e->getMessage());
        }

        // Get user's regional manager information
        try {
            $regionalManagerEmail = $this->ksbUtil->getUserProfileField($user->username, 'ksbprofile.regional_manager_email');
            
            if ($regionalManagerEmail) {
                $rmUser = JFactory::getContainer()->get(UserFactoryInterface::class)->loadUserByUsername($regionalManagerEmail);
                
                if ($rmUser && $rmUser->id) {
                    $data['regional_manager'] = $rmUser->name;
                }
            }
        } catch (Exception $e) {
            // Log error but don't fail project creation
            error_log("Failed to get regional manager info: " . $e->getMessage());
        }
        
        // Auto-fill industry type from user's application type
        try {
            $applicationType = $this->ksbUtil->getUserProfileField($user->username, 'ksbprofile.application_type');
            
            if ($applicationType && !isset($data['industry_type'])) {
                $data['industry_type'] = $applicationType;
            }
        } catch (Exception $e) {
            // Log error but don't fail project creation
            error_log("Failed to get application type info: " . $e->getMessage());
        }
        
        // Auto-populate shipping address from Infor customer address
        try {
            $salespersonId = $this->ksbUtil->getCurrentFieldValueForUser('customernumber');
            
            if ($salespersonId && $salespersonId != "%") {
                // Get Infor database connection
                $inforDb = getDb("ksbsyte9");
                
                if ($inforDb) {
                    $query = "SELECT addr##1, addr##2, addr##3, addr##4, city, state, zip, name 
                              FROM custaddr_mst 
                              WHERE ltrim(rtrim(cust_num)) = :salespersonId 
                              AND cust_seq = '0' 
                              AND site_ref = 'RICH'";
                    
                    $stmt = $inforDb->prepare($query);
                    $stmt->execute(['salespersonId' => $salespersonId]);
                    $addressResult = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($addressResult) {
                        // Build shipping address from address lines
                        $shippingAddress = trim($addressResult['addr##1']);
                        if (!empty($addressResult['addr##2'])) {
                            $shippingAddress .= ', ' . trim($addressResult['addr##2']);
                        }
                        if (!empty($addressResult['addr##3'])) {
                            $shippingAddress .= ', ' . trim($addressResult['addr##3']);
                        }
                        if (!empty($addressResult['addr##4'])) {
                            $shippingAddress .= ', ' . trim($addressResult['addr##4']);
                        }
                        
                        // Set shipping fields if not already provided
                        if (!isset($data['shipping_address'])) {
                            $data['shipping_address'] = $shippingAddress;
                        }
                        if (!isset($data['shipping_city'])) {
                            $data['shipping_city'] = trim($addressResult['city']);
                        }
                        if (!isset($data['shipping_state'])) {
                            $data['shipping_state'] = trim($addressResult['state']);
                        }
                        if (!isset($data['shipping_zip'])) {
                            $data['shipping_zip'] = trim($addressResult['zip']);
                        }
                        if (!isset($data['shipping_contact_name'])) {
                            $data['shipping_contact_name'] = $user->name;
                        }
                    }
                }
            }
        } catch (Exception $e) {
            // Log error but don't fail project creation
            error_log("Failed to get shipping address info: " . $e->getMessage());
        }
        
        $project = PumpProject::fromJson($data);
        $project->save();
        
        // If spaix_xml_url is present, parse it for the newly created project
        if (!empty($data['spaix_xml_url'])) {
            try {
                $this->parseSpaixXmlUrlForProject($data['spaix_xml_url'], $project->id);
                // Refresh the project data after parsing
                $project = PumpProject::getById($project->id);
            } catch (Exception $e) {
                // Log error but don't fail the project creation
                error_log("Failed to parse Spaix data for new project. Project not saved." . $e->getMessage());
                $project->delete();
            }
        }
        
        echo json_encode($project);
    }

    public function getProjects() {
        $resultObjects = PumpProject::getProjectListData();
		echo json_encode($resultObjects);
    }

    public function getProject() {
        $input = $this->app->input;
        $id = $input->get('id', '', 'STRING');
        $resultObject = PumpProject::getById($id);
        $resultObject->checkUserPermissions();

        if ($resultObject) {
            echo json_encode($resultObject);
        } else {
            $this->app->setHeader('Status', '404', true);
            echo json_encode(["message" => "Project not found"]);
        }
    }

    public function updateProject() {
        /** @var DatabaseInterface $db */
        $db = JFactory::getContainer()->get(DatabaseInterface::class);
        try {
            $db->transactionStart();
            $input = $this->app->input;
            $jsonData = $input->json->getRaw();
            $data = json_decode($jsonData);
            $project = PumpProject::getById($data->id);
            $oldStatus = $project->status;
            $project->checkUserPermissions();
            $project->set($data);
            foreach ($project->items ?? [] as $item) {
                if ($item->valueHasChanged("quantity")) {
                    $item->refreshLeadTime();
                }
            }
            $project->save();
            echo json_encode(PumpProject::getById($data->id));
            $db->transactionCommit();
        } catch (\Http\Client\Exception $e) {
            $db->transactionRollback();
            throw $e;
        }
    }

    public function initiateRfp() {
        /** @var DatabaseInterface $db */
        $db = JFactory::getContainer()->get(DatabaseInterface::class);
        try {
            $db->transactionStart();
            $input = $this->app->input;
            $id = $input->get('id', '', 'STRING');
            $project = PumpProject::getById($id);
            $project->checkUserPermissions();
            $projectNotes = $_POST['user_notes'] ?? null;
            $itemNotesRaw = $_POST['item_notes'] ?? null;
            $itemNotes = null;
            if ($itemNotesRaw) {
                $decoded = json_decode($itemNotesRaw, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $itemNotes = $decoded;
                }
            }
            $project->initiateRfp($projectNotes, $itemNotes);
            $project->save();
            $this->knockClient->sendRfpInitiatedNotifications($project);
            echo json_encode($project);
            $db->transactionCommit();
        } catch (Exception $e) {
            $db->transactionRollback();
            $this->app->setHeader('Status', '400', true);
            echo json_encode(["message" => $e->getMessage()]);
        }
    }

    public function updateRfp() {
        /** @var DatabaseInterface $db */
        $db = JFactory::getContainer()->get(DatabaseInterface::class);
        try {
            $db->transactionStart();
            $input = $this->app->input;
            $id = $input->get('id', '', 'STRING');
            $project = PumpProject::getById($id);
            $project->checkUserPermissions();
            $itemNotesRaw = isset($_POST['item_notes']) ? $_POST['item_notes'] : null;
            $itemNotes = null;
            if ($itemNotesRaw) {
                $decoded = json_decode($itemNotesRaw, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $itemNotes = $decoded;
                }
            }
            $project->updateRfp($itemNotes);
            $project->save();
            $this->knockClient->sendRfpUpdatedNotifications($project);
            echo json_encode($project);
            $db->transactionCommit();
        } catch (Exception $e) {
            $db->transactionRollback();
            $this->app->setHeader('Status', '400', true);
            echo json_encode(["message" => $e->getMessage()]);
        }
    }

    public function cancelRfp() {
        /** @var DatabaseInterface $db */
        $db = JFactory::getContainer()->get(DatabaseInterface::class);
        try {
            $db->transactionStart();
            $input = $this->app->input;
            $id = $input->get('id', '', 'STRING');
            $project = PumpProject::getById($id);
            $project->checkUserPermissions();
            $project->cancelRfp();
            $project->save();
            $this->knockClient->sendRfpCancelledNotifications($project);
            echo json_encode($project);
            $db->transactionCommit();
        } catch (Exception $e) {
            $db->transactionRollback();
            $this->app->setHeader('Status', '400', true);
            echo json_encode(["message" => $e->getMessage()]);
        }
    }

    public function completeRfp() {
        /** @var DatabaseInterface $db */
        $db = JFactory::getContainer()->get(DatabaseInterface::class);
        try {
            $db->transactionStart();
            $input = $this->app->input;
            $id = $input->get('id', '', 'STRING');
            $project = PumpProject::getById($id);
            $project->checkUserPermissions();
            $project->completeRfp();
            $project->save();
            $this->knockClient->sendRfpCompleteNotification($project);
            echo json_encode($project);
            $db->transactionCommit();
        } catch (Exception $e) {
            $db->transactionRollback();
            $this->app->setHeader('Status', '400', true);
            echo json_encode(["message" => $e->getMessage()]);
        }
    }

    public function acceptRfp() {
        /** @var DatabaseInterface $db */
        $db = JFactory::getContainer()->get(DatabaseInterface::class);
        try {
            $db->transactionStart();
            $input = $this->app->input;
            $id = $input->get('id', '', 'STRING');
            $notifyRepresentative = $input->get('notify_representative', false, 'BOOLEAN');
            $assignedAe = $input->get('assigned_ae', false, 'STRING');
            
            $project = PumpProject::getById($id);
            $project->checkUserPermissions();
            
            // Change status to rfp_in_progress
            $project->status = "rfp_in_progress";
            if (!empty($assignedAe)) {
                $project->application_engineer_username = $assignedAe;
            }
            $project->save();
            
            // If user opted to notify representative, trigger Knock workflow
            if ($notifyRepresentative) {
                $this->knockClient->sendRfpAcceptedNotification($project);
            }
            
            echo json_encode($project);
            $db->transactionCommit();
        } catch (Exception $e) {
            $db->transactionRollback();
            $this->app->setHeader('Status', '400', true);
            echo json_encode(["message" => $e->getMessage()]);
        }
    }

    public function setDelayReason() {
        if (!$this->ksbUtil->isKsbUser()) {
            $this->app->setHeader('Status', '401', true);
            echo json_encode(["error" => "Unauthorized"]);
            return;
        }
        try {
            $input = $this->app->input;
            $id = $input->get('id', '', 'STRING');
            $reason = $input->get('reason', '', 'STRING');
            $note = $input->get('note', '', 'STRING');

            $project = PumpProject::getById($id);
            $project->checkUserPermissions();
            
            // Check if delay reason has changed to determine if we should send notification
            $reasonChanged = $project->delay_reason !== $reason;
            $noteChanged = $project->delay_notes !== $note;
            
            // Update the project with new delay information
            $project->delay_reason = $reason;
            $project->delay_notes = $note;
            $project->save();
            
            // Only send notification if the reason or notes have changed
            if (!empty($reason) && ($reasonChanged || $noteChanged)) {
                $this->knockClient->sendProjectDelayMessage($project, $reason, $note);
            }
            
            echo json_encode($project);
        } catch (Exception $e) {
            $this->app->setHeader('Status', '400', true);
            echo json_encode(["message" => $e->getMessage()]);
        }
    }

    // helpful endpoint for make migration changes to all projects. Only call
    // when rolling out changes to project schema
    public function migrateAllProjects() {

        try {
            // Check if user is a superuser
            $user = JFactory::getApplication()->getIdentity();
            if (!$user || !$user->authorise('core.admin')) {
                $this->app->setHeader('Status', '403', true);
                echo json_encode(["message" => "Access denied. Superuser privileges required."]);
                return;
            }
            
            $projects = PumpProject::getAll();
            $totalProjects = count($projects);
            $processedCount = 0;
            $errorCount = 0;
            $errors = [];
            
            foreach ($projects as $project) {
                try {
                    // Save the project to trigger migration logic
                    foreach ($project->items as $item) {
                        if ($item->netEach === null && $project->status === "rfp_requested" ) {
                            $item->rfpPriceStatus = "requested";
                        }
                        if ($item->manuallyPriced === true) {
                            $item->rfpPriceStatus = "complete";
                        }
                        if ($item->leadTime === null && $project->status === "rfp_requested" ) {
                            $item->rfpLeadTimeStatus = "requested";
                        }
                        if ($item->manualLeadTime === true) {
                            $item->rfpLeadTimeStatus = "complete";
                        }
                    }
                    $project->save();
                    $processedCount++;
                } catch (Exception $e) {
                    $errorCount++;
                    $errors[] = "Project {$project->id}: " . $e->getMessage();
                }
            }
            
            echo json_encode([
                "success" => true,
                "totalProjects" => $totalProjects,
                "processedCount" => $processedCount,
                "errorCount" => $errorCount,
                "errors" => $errors
            ]);
        } catch (Exception $e) {
            $this->app->setHeader('Status', '400', true);
            echo json_encode(["message" => $e->getMessage()]);
        }
    }

    public function addProjectDocuments() {
        $input = $this->app->input;
        $id = $input->get('id', '', 'STRING');
        $project = PumpProject::getById($id);
        $project->checkUserPermissions();
        $documents = $_FILES['documents'];
        $project->addDocuments($documents);
    }

    public function deleteProject() {
        $id = $this->app->input->get('id', '', 'STRING');
        $project = PumpProject::getById($id);
        $project->checkUserPermissions();
        $success = $project->delete();

        if ($success) {
            $this->app->setHeader('Status', '204', true);
        } else {
            $this->app->setHeader('Status', '500', true);
            echo json_encode(["error" => "Failed to delete project"]);
        }
    }

    public function getSpaixProjectXml() {
        $id = $this->app->input->get('id', '', 'STRING');

        $projectXmlStr = !empty($id) ? $this->getModel()->getProjectXml($id) : null;
        $project = !empty($id) ? PumpProject::getById($id) : null;

        // use existing project XML or use new empty project xml
        $emptyProjectXmlStr = file_get_contents(JPATH_SITE . '/components/com_ksbcomponent/data/empty-spaix-project.xml');
        $emptyProjectXml = new SimpleXMLElement($emptyProjectXmlStr);
        if (!$projectXmlStr) {
            $projectXml = $emptyProjectXml;
        } else {
            // All projects are stored as UTF-8, but older projects may incorrectly say the encoding is UTF-16 encoding
            // so we need to fix that before initializing the SimpleXMLElement
            mb_regex_encoding("UTF-8");
            $projectXmlStr = mb_ereg_replace('encoding="utf-16"', 'encoding="utf-8"', $projectXmlStr);
            $projectXml = new SimpleXMLElement($projectXmlStr);
        }

        // Override the non-project data (<Schema>, <ProcessingParameter>) with the most recent data in the template file
        $processingParam = dom_import_simplexml($projectXml->ProcessingParameter);
        $processingParamTemplate = dom_import_simplexml($emptyProjectXml->ProcessingParameter);
        $processingParamNew = $processingParam->ownerDocument->importNode($processingParamTemplate, true);
        $processingParam->parentNode->replaceChild($processingParamNew, $processingParam);

        $projectXml->ProcessingParameter->CrmReDirUrl =
            JUri::base() . "index.php?option=com_ksbcomponent&task=Projects.handleSpaixRedirect&format=json&id=$id&xml=";
        $projectXml->ProcessingParameter->CrmCancelUrl =
            JUri::base() . "index.php?option=com_ksbcomponent&task=Projects.handleSpaixCancel&format=json&id=$id";


        $schema = dom_import_simplexml($projectXml->Schema);
        $schemaTemplate = dom_import_simplexml($emptyProjectXml->Schema);
        $schemaNew = $schema->ownerDocument->importNode($schemaTemplate, true);
        $schema->parentNode->replaceChild($schemaNew, $schema);

        if ($project) {
            $projectXml->Data->Data->quote->quo_number = $project->project_name;
            $projectXml->Data->Data->quote->quo_name = $project->project_id;
        }

        $projectXmlStr = $projectXml->asXML();

        header('Content-Type: text/xml');
        print $projectXmlStr;
        die(); // need to die here to prevent joomla from overriding headers
    }

    public function handleSpaixRedirect() {
        $xmlUrl = $this->app->input->get('xml', null, "RAW");
        if (!$xmlUrl) {
            throw new Exception("XML URL is required");
        }

        $projectId = $this->app->input->get('id', null, "STRING");
        
        // If no project ID is provided, redirect to new project page with XML URL
        if (!$projectId) {
            $encodedXmlUrl = base64_encode($xmlUrl);
            $redirectUrl = JRoute::_("/projects#/new?spaixData=" . $encodedXmlUrl);
            $this->app->redirect($redirectUrl);
            return;
        } else {
            // else update the project
            $this->parseSpaixXmlUrlForProject($xmlUrl, $projectId);
            $this->app->redirect(JRoute::_("/projects#/project/$projectId"));
        }
    }

    private function parseSpaixXmlUrlForProject($xmlUrl, $projectId) {
        if (!$projectId) {
            throw new Exception("Project ID is required");
        }
        $project = PumpProject::getById($projectId);
        $project->checkUserPermissions();

        // for automated testing, a test url call specify a path in components/com_ksbcomponent/test_data
        // such as "testxml://basic_project.xml
        if (str_starts_with($xmlUrl, "testxml://")) {
            $xmlRelativeFilePath = str_replace("testxml://", "", $xmlUrl);
            $xmlFile = basename($xmlRelativeFilePath);
            $xmlFilePath = JPATH_COMPONENT_SITE . "/test_data/" . $xmlFile;
            $xmlStr = file_get_contents($xmlFilePath);
        } else if (!str_starts_with($xmlUrl, "https://ksbx.spaix.net/")) {
            echo json_encode(["error" => "Invalid XML URL"]);
            $this->app->setHeader('Status', '400', true);
            $this->app->setHeader('Content-Type', 'application/json', true);
            return;
        } else {
            $client = new GuzzleHttp\Client();
            $res = $client->request('GET', $xmlUrl);
            $xmlStr= $res->getBody()->getContents();
        }

        $xml = simplexml_load_string($xmlStr);
        if ($_GET['debug'] == "1") {
            $app = JFactory::getApplication();
            $app->setHeader('Content-Type', 'text/xml', true); echo $xml->asXML();
            return;
        }
        $items = $this->getModel()->convertSpaixResponseToItems($projectId, $xml);
        $this->getModel()->updatSpaixItemsInProject($projectId, $items);
        $this->getModel()->setProjectXml($projectId, $xml);

        $pdfUrl = urldecode((string)$xml->ProcessingParameter->GetPdfUrl);
        if ($pdfUrl) {
            try {
                $project = PumpProject::getById($projectId);
                $spaixDocFile = $project->getDocumentsDirectory() . "/{$project->project_id}_documents.pdf";
                $client = new GuzzleHttp\Client();
                $client->request('GET', $pdfUrl, ["sink" => $spaixDocFile]);

                // Parse the downloaded PDF to extract the spec sheet
                if (file_exists($spaixDocFile)) {
                    SpaixPdfUtils::parseSpaixPdf($spaixDocFile, $projectId, $project);
                }
            } catch (Exception $e) {
                // Log error but continue with rest of processing
                error_log("Failed to fetch and parse PDF: " . $e->getMessage());
                JFactory::getApplication()->enqueueMessage("Failed to fetch data sheets from X-Select. Some documents may be missing.", 'error');
            }
        }
    }

    public function handleSpaixCancel() {
        $this->app->redirect(JRoute::_('/projects/'));
    }

    public function deleteProjectDocument() {
        try {
            /** @var DatabaseInterface $db */
            $db = JFactory::getContainer()->get(DatabaseInterface::class);
            $db->transactionStart();
            
            $id = $this->app->input->get('id', '', 'STRING');
            $documentId = $this->app->input->get('document_id', '', 'INT');

            if (!$id || !$documentId) {
                throw new Exception('Project ID and document_id are required');
            }

            $project = PumpProject::getById($id);
            if (!$project) {
                throw new Exception('Project not found');
            }
            $project->checkUserPermissions();

            // Get the document record directly by ID
            $projectDocumentModel = $this->getModel('ProjectDocument', 'KsbComponentModel');
            $documentToDelete = $projectDocumentModel->getProjectDocument($documentId);
            
            if (!$documentToDelete) {
                throw new Exception('Document not found in database');
            }
            
            // Verify the document belongs to this project
            if ($documentToDelete->project_id != $id) {
                throw new Exception('Document does not belong to this project');
            }
            
            // Get the filename for filesystem deletion
            $filename = basename($documentToDelete->file_path);
            
            // Delete the file from filesystem
            if (!$project->deleteDocument($filename)) {
                throw new Exception('Failed to delete file from filesystem');
            }
            
            // Delete the database record
            if (!$projectDocumentModel->deleteProjectDocument($documentId)) {
                throw new Exception('Failed to delete document record from database');
            }
            
            $db->transactionCommit();
            $this->app->setHeader('Status', '204', true);
            
        } catch (Exception $e) {
            $db->transactionRollback();
            $this->app->setHeader('Status', '400', true);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public function test() {
        $user = JFactory::getApplication()->getIdentity();
        $appEngineerEmail = $this->ksbUtil->getUserProfileField($user->username, 'ksbprofile.application_engineer_email');;
    }

    public function getContactInfo() {
        $user = JFactory::getApplication()->getIdentity();
        
        if (!$user->id) {
            $this->app->setHeader('Status', '403', true);
            echo json_encode(["error" => "Not logged in"]);
            return;
        }

        try {
            // Get the emails from user profile fields
            $regionalManagerEmail = $this->ksbUtil->getUserProfileField($user->username, 'ksbprofile.regional_manager_email');
            $applicationEngineerEmail = $this->ksbUtil->getUserProfileField($user->username, 'ksbprofile.application_engineer_email');

            $contacts = [];

            // Get Regional Manager info
            if ($regionalManagerEmail) {
                $rmUser = JFactory::getContainer()->get(UserFactoryInterface::class)->loadUserByUsername($regionalManagerEmail);
                if ($rmUser && $rmUser->id) {
                    // Check for profile picture
                    $safeEmail = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '_', $regionalManagerEmail));
                    $profileImagePath = "/media/com_ksbcomponent/images/profile-pictures/{$safeEmail}.png";
                    $fullImagePath = JPATH_SITE . $profileImagePath;
                    
                    $imageUrl = file_exists($fullImagePath) ? $profileImagePath : '/media/com_ksbcomponent/images/placeholder-profile.svg';
                    
                    $contacts[] = [
                        'fullName' => $rmUser->name,
                        'email' => $regionalManagerEmail,
                        'imageUrl' => $imageUrl,
                        'role' => 'Regional Manager'
                    ];
                }
            }

            // Get Application Engineer info
            if ($applicationEngineerEmail) {
                $aeUser = JFactory::getContainer()->get(UserFactoryInterface::class)->loadUserByUsername($applicationEngineerEmail);
                if ($aeUser && $aeUser->id) {
                    // Check for profile picture
                    $safeEmail = strtolower(preg_replace('/[^a-zA-Z0-9_]/', '_', $applicationEngineerEmail));
                    $profileImagePath = "/media/com_ksbcomponent/images/profile-pictures/{$safeEmail}.png";
                    $fullImagePath = JPATH_SITE . $profileImagePath;
                    
                    $imageUrl = file_exists($fullImagePath) ? $profileImagePath : '/media/com_ksbcomponent/images/placeholder-profile.svg';
                    
                    $contacts[] = [
                        'fullName' => $aeUser->name,
                        'email' => $applicationEngineerEmail,
                        'imageUrl' => $imageUrl,
                        'role' => 'Application Engineer'
                    ];
                }
            }

            echo json_encode($contacts);
        } catch (Exception $e) {
            $this->app->setHeader('Status', '500', true);
            echo json_encode(["error" => "Failed to get contact information"]);
        }
    }

    public function revalidateItemValues() {
        try {
            $input = $this->app->input;
            $id = $input->get('id', '', 'STRING');
            $project = PumpProject::getById($id);
            $project->checkUserPermissions();
            $project->revalidateStaleItemValues();
            echo json_encode($project);
        } catch (Exception $e) {
            $this->app->setHeader('Status', '500', true);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public function uploadProjectDocument() {
        try {
            /** @var DatabaseInterface $db */
            $db = JFactory::getContainer()->get(DatabaseInterface::class);
            $db->transactionStart();
            
            $input = $this->app->input;
            $projectId = $input->get('project_id', '', 'STRING');
            $itemId = $input->get('item_id', '', 'STRING');
            $documentType = $input->get('document_type', '', 'STRING');
            
            // Validate required parameters
            if (empty($projectId)) {
                throw new Exception('project_id is required');
            }
            if (empty($documentType)) {
                throw new Exception('document_type is required');
            }
            
            // Validate document type
            $allowedTypes = ['rnc', 'general', 'testing', 'data_sheet', 'order_confirmation'];
            if (!in_array($documentType, $allowedTypes)) {
                throw new Exception('Invalid document_type. Must be one of: ' . implode(', ', $allowedTypes));
            }
            

            // Check KSB user restrictions for sensitive document types
            $restrictedTypes = ['data_sheet', 'rnc', 'order_confirmation'];
            if (in_array($documentType, $restrictedTypes)) {
                $user = JFactory::getApplication()->getIdentity();
                if (!$this->ksbUtil->isKsbUser($user)) {
                    throw new Exception('Only KSB users can upload ' . $documentType . ' documents');
                }
            }
            
            // Get project and check permissions
            $project = PumpProject::getById($projectId);
            $project->checkUserPermissions();
            
            // Get uploaded file
            $file = $_FILES['document'];
            if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('No file uploaded or upload error occurred');
            }

            // Validate file type for PDF bundle documents
            $originalFilename = $file['name'];
            $pdfBundleTypes = ['testing', 'data_sheet', 'order_confirmation', 'spec_sheet'];
            if (in_array($documentType, $pdfBundleTypes)) {
                $fileExtension = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));
                if ($fileExtension !== 'pdf') {
                    throw new Exception('Only PDF files are allowed for ' . $documentType . ' documents');
                }
            }
            
            // Get current user
            $user = JFactory::getApplication()->getIdentity();
            if (!$user || !$user->id) {
                throw new Exception('User not authenticated');
            }
            
            // Get project document directory
            $documentDir = $project->getDocumentsDirectory();
            if (!$documentDir) {
                throw new Exception('Failed to get project document directory');
            }
            
            // Generate safe filename
            $fileExtension = pathinfo($originalFilename, PATHINFO_EXTENSION);
            $safeFilename = $this->ksbUtil->sanitizeFilename(pathinfo($originalFilename, PATHINFO_FILENAME));
            $uniqueHash = bin2hex(random_bytes(4));
            $newFilename = $safeFilename . '.' . $uniqueHash . '.' . $fileExtension;
            $filePath = $documentDir . '/' . $newFilename;
            
            // Move uploaded file
            if (!move_uploaded_file($file['tmp_name'], $filePath)) {
                throw new Exception('Failed to save uploaded file');
            }
            
            $projectDocumentModel = $this->getModel('ProjectDocument', 'KsbComponentModel');
            $documentData = [
                'file_path' => $filePath,
                'size' => $file['size'],
                'uploader_id' => $user->id,
                'original_filename' => $originalFilename,
                'project_id' => $projectId,
                'item_id' => !empty($itemId) ? $itemId : null,
                'document_type' => $documentType
            ];
            
            $projectDocumentModel->createProjectDocument($documentData);
            
            // Special handling for RNC documents
            if ($documentType === 'rnc') {
                // $project->removeRncItems();     -- Commented out for the moment for new RNC requirements
                $project->addRncItemsFromExcel($filePath);
                $project->save();
            }

            echo json_encode([
                'success' => true,
                'message' => 'Document uploaded successfully',
                'filename' => $newFilename,
                'original_filename' => $originalFilename,
                'size' => $file['size']
            ]);
            
            $db->transactionCommit();
            
        } catch (Exception $e) {
            $db->transactionRollback();
            
            // Clean up uploaded file if it exists
            if (isset($filePath) && file_exists($filePath)) {
                unlink($filePath);
            }
            
            $this->app->setHeader('Status', '400', true);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public function getProjectDocuments() {
        try {
            $input = $this->app->input;
            $projectId = $input->get('project_id', '', 'STRING');
            
            if (empty($projectId)) {
                throw new Exception('project_id is required');
            }
            
            // Get project and check permissions
            $project = PumpProject::getById($projectId);
            $project->checkUserPermissions();
            
            // Get project documents
            $projectDocumentModel = $this->getModel('ProjectDocument', 'KsbComponentModel');
            $documents = $projectDocumentModel->getProjectDocuments($projectId);
            
            // Filter out restricted documents for non-KSB users
            $user = JFactory::getApplication()->getIdentity();
            $isKsbUser = $this->ksbUtil->isKsbUser($user);
            
            if (!$isKsbUser) {
                $restrictedTypes = ['data_sheet', 'rnc', 'order_confirmation'];
                $documents = array_filter($documents, function($document) use ($restrictedTypes) {
                    return !in_array($document->document_type, $restrictedTypes);
                });
            }
            
            // Add href field to each document and hide file_path
            foreach ($documents as $document) {
                // Generate href based on file_path
                if (!empty($document->file_path) && file_exists($document->file_path)) {
                    // Convert absolute server path to relative URL
                    $relativePath = str_replace(JPATH_SITE, '', $document->file_path);
                    $document->href = $relativePath;
                } else {
                    $document->href = null;
                }
                unset($document->file_path);
            }
            
            echo json_encode($documents);
            
        } catch (Exception $e) {
            $this->app->setHeader('Status', '400', true);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }

    public function generateProjectDocumentBundle() {
        try {
            // Get JSON input
            $input = $this->app->input;
            $jsonData = $input->json->getRaw();
            $data = json_decode($jsonData);
            
            if (!$data) {
                throw new Exception('Invalid JSON input');
            }
            
            // Validate required fields
            if (empty($data->project_id)) {
                throw new Exception('project_id is required');
            }
            if (empty($data->document_types) || !is_array($data->document_types)) {
                throw new Exception('document_types array is required');
            }
            // Get project and check permissions
            $project = PumpProject::getById($data->project_id);
            $project->checkUserPermissions();
            
            // Check if pdftk is available
            if (!$this->isPdftkAvailable()) {
                throw new Exception('pdftk is not available on the system');
            }
            
            // Get project documents
            $projectDocumentModel = $this->getModel('ProjectDocument', 'KsbComponentModel');
            $allDocuments = $projectDocumentModel->getProjectDocuments($data->project_id);
            
            // Filter documents by type and organize them
            $documentsToMerge = [];
            $tempFiles = [];

            // Create temporary file for the merged PDF and temporary coversheet PDF
            $tempDir = sys_get_temp_dir();

            try {
                // 0. Generate and add project coversheet first
                $showPrices = $data->show_prices ?? false;
                $coversheetPdfContent = $project->generateCoversheet($showPrices);
                $coversheetPath = $tempDir . '/coversheet_' . bin2hex(random_bytes(4)) . '.pdf';
                file_put_contents($coversheetPath, $coversheetPdfContent);
                $tempFiles[] = $coversheetPath;
                $documentsToMerge[] = $coversheetPath;
                
                // 1. Add project-level data_sheet if requested and exists
                if (in_array('data_sheet', $data->document_types)) {
                    $projectDataSheet = $this->findProjectDocument($allDocuments, 'data_sheet', null);
                    if ($projectDataSheet) {
                        $documentsToMerge[] = $projectDataSheet->file_path;
                    }
                }
                
                // 2. Add project-level if requested and exists
                if (in_array('spec_sheet', $data->document_types)) {
                    $projectSpecs = $this->findProjectDocument($allDocuments, 'spec_sheet', null);
                    if ($projectSpecs) {
                        $documentsToMerge[] = $projectSpecs->file_path;
                    }
                }
                
                // 3. For each pump item, add requested documents
                foreach ($data->item_ids as $itemId) {
                    // Find the item in the project
                    $item = null;
                    foreach ($project->items as $projectItem) {
                        if ($projectItem->id === $itemId) {
                            $item = $projectItem;
                            break;
                        }
                    }
                    
                    if (!$item) {
                        continue; // Skip if item not found
                    }
                    
                    // Add data sheet for this pump if requested and exists
                    if (in_array('data_sheet', $data->document_types)) {
                        $itemDataSheet = $this->findProjectDocument($allDocuments, 'data_sheet', $itemId);
                        if ($itemDataSheet) {
                            $documentsToMerge[] = $itemDataSheet->file_path;
                        }
                    }
                    
                    // Add testing certificate for this pump if requested and exists
                    if (in_array('testing', $data->document_types)) {
                        $itemTesting = $this->findProjectDocument($allDocuments, 'testing', $itemId);
                        if ($itemTesting) {
                            $documentsToMerge[] = $itemTesting->file_path;
                        }
                    }
                }
                
                // Check if we have any documents to merge
                if (empty($documentsToMerge)) {
                    throw new Exception('No documents found matching the requested types. Please configure pumps in X-Select or contact an AE.');
                }
                
                $mergedPdfPath = $tempDir . '/document_bundle_' . bin2hex(random_bytes(4)) . '.pdf';
                $tempFiles[] = $mergedPdfPath;
                
                // Merge PDFs using pdftk
                $this->mergePdfs($documentsToMerge, $mergedPdfPath);
                
                // Check if merged PDF was created successfully
                if (!file_exists($mergedPdfPath)) {
                    throw new Exception('Failed to create merged PDF');
                }
                
                // Set headers for PDF download
                $sanitizedProjectName = $this->ksbUtil->sanitizeFilename($project->project_name);
                $sanitizedProjectName = str_replace(' ', '_', $sanitizedProjectName);
                $filename = $sanitizedProjectName . '_document_bundle.pdf';
                header('Content-Type: application/pdf');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                header('Content-Length: ' . filesize($mergedPdfPath));
                header('Cache-Control: no-cache, must-revalidate');
                header('Pragma: no-cache');
                
                // Output the PDF
                readfile($mergedPdfPath);
                die(); // Prevent Joomla from interfering with headers
                
            } finally {
                // Clean up temporary files
                foreach ($tempFiles as $tempFile) {
                    if (file_exists($tempFile)) {
                        unlink($tempFile);
                    }
                }
            }
            
        } catch (Exception $e) {
            $this->app->setHeader('Status', '400', true);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }
    


    /**
     * Find a project document by type and optional item ID
     * 
     * @param array $documents Array of project documents
     * @param string $documentType Document type to search for
     * @param string|null $itemId Item ID (null for project-level documents)
     * @return object|null Document object or null if not found
     */
    private function findProjectDocument($documents, $documentType, $itemId = null) {
        foreach ($documents as $document) {
            if ($document->document_type === $documentType) {
                // For project-level documents, item_id should be null
                if ($itemId === null && empty($document->item_id)) {
                    return $document;
                }
                // For item-specific documents, item_id should match
                if ($itemId !== null && $document->item_id === $itemId) {
                    return $document;
                }
            }
        }
        return null;
    }
    
    /**
     * Check if pdftk is available on the system
     * 
     * @return bool True if pdftk is available
     */
    private function isPdftkAvailable() {
        $output = [];
        $returnVar = 0;
        exec('which pdftk', $output, $returnVar);
        return $returnVar === 0;
    }
    
    /**
     * Merge multiple PDF files into a single PDF using pdftk
     * 
     * @param array $inputPaths Array of input PDF file paths
     * @param string $outputPath Output PDF file path
     * @throws Exception On error
     */
    private function mergePdfs($inputPaths, $outputPath) {
        // Validate input files exist
        foreach ($inputPaths as $path) {
            if (!file_exists($path)) {
                throw new Exception("Input PDF file not found: $path");
            }
        }
        
        // Build pdftk command
        $inputArgs = [];
        foreach ($inputPaths as $path) {
            $inputArgs[] = '"' . $path . '"';
        }
        
        $command = 'pdftk ' . implode(' ', $inputArgs) . ' cat output "' . $outputPath . '"';
        
        // Execute command
        $output = [];
        $returnVar = 0;
        exec($command, $output, $returnVar);
        
        if ($returnVar !== 0) {
            throw new Exception("Failed to merge PDFs: " . implode("\n", $output));
        }
    }

}
