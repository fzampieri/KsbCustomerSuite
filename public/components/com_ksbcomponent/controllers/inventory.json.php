<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;

defined('_JEXEC') or die;

require_once(__DIR__."/../utils/sapApi.php");
require_once(__DIR__."/../data/PumpProject.php");

/**
 * KsbComponent controller.
 *
 * @package  KsbComponent
 * @since    1.0.0
 */
class KsbComponentControllerInventory extends BaseController {
    private KsbComponentModelInfor $inforModel;
    private KsbComponentModelProjects $projectModel;
    private KsbComponentUtils $ksbUtil;

    public function __construct($config = array()) {
        parent::__construct($config);
        $container = JFactory::getContainer();
        $this->ksbUtil = $container->get(KsbComponentUtils::class);
        $this->projectModel = $this->getModel('Projects', 'KsbComponentModel');
        $this->inforModel = $this->getModel('Infor', 'KsbComponentModel');
    }


    public function getModel($name = 'Inventory', $prefix = 'KsbComponentModel', $config = array('ignore_request' => true)) {
        $model = parent::getModel($name, $prefix, $config);
        return $model;
    }

    function getAmarexes() {
        $model = $this->getModel();
        $rows = $model->getAmarexes();
        echo new JsonResponse($rows);
    }

    function getAmamixes() {
        $model = $this->getModel();
        $rows = $model->getAmamixes();
        echo new JsonResponse($rows);
    }

    function getKrts() {
        $model = $this->getModel();
        $rows = $model->getKrts();
        echo new JsonResponse($rows);
    }

    function getKrtParts() {
        $input =Factory::getApplication()->input;
        $pumpCode = $input->get('pumpCode', null, 'STRING');
        $motorCode = $input->get('motorCode', null, 'STRING');
        $model = $this->getModel();
        $rows = $model->getKrtParts($pumpCode, $motorCode);
        echo new JsonResponse($rows);
    }

    function getParts() {
        $model = $this->getModel();
        $identNumber = $this->app->input->get('identNumber', "%", 'STRING');
        $pumpCode = $this->app->input->get('pumpCode', "%", 'STRING');
        $motorCode = $this->app->input->get('motorCode', "%", 'STRING');
        $rows = $model->getParts($identNumber, $pumpCode, $motorCode);
        echo new JsonResponse($rows);
    }

    function getAccessories() {
        $model = $this->getModel();
        $rows = $model->getAccessories();
        echo new JsonResponse($rows);
    }

    function getSupremeServParts() {
        $model = $this->getModel();
        $rows = $model->getSupremeServParts();
        echo new JsonResponse($rows);
    }

    function getMovi(){
        $model = $this->getModel();
        $rows = $model->getMovi();
        echo new JsonResponse($rows);
    }

    function getAnsichem(){
        $model= $this->getModel();
        $rows = $model->getAnsichem();
        echo new JsonResponse($rows);
    }

    function getAnsichemSeals(){
        $model=$this->getModel();
        $rows = $model->getAnsichemSeals();
        echo new JsonResponse($rows);
    }

    function getEtas(){
        $model = $this->getModel();
        $rows = $model->getEtas();
        echo new JsonResponse($rows);
    }

    function getBySerialNumber() {
        $input = Factory::getApplication()->input;
        $serialNumber = $input->get('serial_number', null, 'STRING');
        // BOM API uses the numbers only. No slashes and dashes
        $serialNumber = $this->cleanSerialNumber($serialNumber);
        // For quick testing
        if ($serialNumber == "997432707000010001" && $this->ksbUtil->isLocalServer()) {
            readfile(__DIR__."/../test_data/bom-997432707000010001.json");
            return;
        }
        $model = $this->getModel();
        $res = $model->getBySerialNumber($serialNumber);
        echo new JsonResponse($res);
    }

    function getDrawingDocument() {
        $input = Factory::getApplication()->input;
        $documentPath = $input->get('document_path', null, 'STRING');
        // TODO use document path to parameterize this call
        $decodedFile = SapApi::getDrawingDocument($documentPath);
        header('Content-Type: application/pdf');
        header("Content-Disposition: inline; filename=\"document.pdf\"");
        echo $decodedFile;
        die(); // need to die here to prevent joomla from overriding headers
    }

    function getUsModifications() {
        $input = Factory::getApplication()->input;
        $serialNumber = $input->get('serial_number', null, 'STRING');
        $model = $this->getModel();
        $rows = $model->getUsModifications($serialNumber);
        echo new JsonResponse($rows);
    }

    function getStockInfoForProject() {
        $projectId = $this->app->input->get('id', null, 'STRING');
        $project = PumpProject::getById($projectId);
        $items = [];
        foreach ($project->items as $i=>$item) {
            if (isset($item->identNumber)) {
                $items[] = [
                    "itemId" => $i,
                    "productId" => $item->identNumber,
                    "quantity" => strval($item->quantity),
                    "unit" => "PCE"
                ];
            }
        }
        echo $this->inforModel->getStockInfoForItems($items);
    }

    private function cleanSerialNumber($serialNumber) {
        return preg_replace('/\W/', '', $serialNumber);
    }

    public function getSerialNumberSearchResult() {
        $query = $this->app->input->get('query', null, 'STRING');
        if ($query) {
            echo json_encode(SapApi::getSerialNumberSearchResults($query));
        } else {
            throw new Exception("query is required");
        }
    }
}