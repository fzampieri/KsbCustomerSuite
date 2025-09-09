<?php
/**
 * @package    KsbComponent
 */

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;
use Joomla\CMS\Factory as JFactoryAlias;

defined('_JEXEC') or die;

class KsbComponentControllerInventoryKsbx extends BaseController {
    private KsbComponentModelInfor $inforModel;
    private KsbComponentUtils $ksbUtil;

    public function __construct($config = array()) {
        parent::__construct($config);
        $container = JFactory::getContainer();
        $this->inforModel = $this->getModel('Infor', 'KsbComponentModel');
        $this->ksbUtil = $container->get(KsbComponentUtils::class);
    }

    public function getKsbxInventoryData() {

        $productCode = $this->app->input->get('product_code', null, 'STRING');
        $pumpCode = $this->app->input->get('pump_code', null, 'STRING');
        $motorCode = $this->app->input->get('motor_code', null, 'STRING');

        if (!$productCode) {
            echo new JsonResponse(null, JText::_('product_code is required'), true);
            return;
        }
        $allowedProductCodes = ['ARX', 'KRT', "ACCESSORY", "AMAMIX", "MOVITEC", "PART"];
        if (!in_array(($productCode), $allowedProductCodes)) {
            echo new JsonResponse(null, JText::_("Product code must be one of" . json_encode($allowedProductCodes)), true);
            return;
        }

        try {
            // Fetch from Infor API
            $raw = $this->inforModel->getInventoryList($productCode, $pumpCode, $motorCode);
            $decoded = json_decode((string)$raw, true);
            // Support either {data: [...]} or [...] root
            $rows = [];
            if (is_array($decoded)) {
                if (array_key_exists('data', $decoded) && is_array($decoded['data'])) {
                    $rows = $decoded['data'];
                } else {
                    $rows = $decoded;
                }
            }
            // Enrich with curveLink and has_parts when applicable
            $inventoryModel = $this->getModel();
            $config = JComponentHelper::getParams('com_ksbcomponent');
            $curveFilesDir = $config->get('curve_files_directory', DEFAULT_CURVES_DIR);

            if (strtoupper($productCode) === 'ARX') {
                $arxCurveDir = $curveFilesDir . '/ARX Curve Preview Library';
                $availableFiles = is_dir($arxCurveDir) ? scandir($arxCurveDir) : [];
                foreach ($rows as $i => $row) {
                    $fileName = null;
                    if (($row['Description'] ?? '') === 'AMAREX N') {
                        $fileName = $this->ksbUtil->getAmarexNsCurveFileName($row['Ident Numb'] ?? '');
                    } else {
                        $fileName = $this->ksbUtil->getAmarexCurveFileName($row['Description'] ?? '');
                    }
                    if ($fileName && in_array($fileName, $availableFiles)) {
                        $rows[$i]['curveLink'] = JRoute::_('/images/curves/ARX Curve Preview Library/' . $fileName);
                    } else {
                        $rows[$i]['curveLink'] = '';
                    }
                }
            } else if (strtoupper($productCode) === 'KRT') {
                $availableFiles = is_dir($curveFilesDir) ? scandir($curveFilesDir) : [];
                foreach ($rows as $i => $row) {
                    $fileName = $this->ksbUtil->getKrtCurveFileName($row);
                    if ($fileName && in_array($fileName, $availableFiles)) {
                        $rows[$i]['curveLink'] = JRoute::_('/images/curves/' . $fileName);
                    } else {
                        $rows[$i]['curveLink'] = '';
                    }
                }
            }

            echo new JsonResponse($rows);
        } catch (Exception $e) {
            echo new JsonResponse(null, $e->getMessage(), true);
        }
    }
}
