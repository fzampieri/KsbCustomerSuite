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

defined('_JEXEC') or die;

JLoader::import('/helpers/ssmsDbo', JPATH_COMPONENT_ADMINISTRATOR);


/**
 * KsbComponent model.
 *
 * @package   KsbComponent
 * @since     1.0.0
 */
class KsbComponentModelInventory extends BaseDatabaseModel {
    /**
     * @var PDO
     */
    private $inforDb;

    public function __construct($config = array()) {
        parent::__construct($config);
        $this->inforDb = getDb("ksbsyte9");
        $container = JFactory::getContainer();
        $this->ksbUtil = $container->get(KsbComponentUtils::class);
    }

    public function getAmarexes() {
        $stmt = $this->inforDb->prepare(self::AMAREXES_SQL);
        $stmt->execute();
        $arr = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $config = JComponentHelper::getParams('com_ksbcomponent');
        $curveFilesDir = $config->get('curve_files_directory', DEFAULT_CURVES_DIR);
        $curveFilesDir = $curveFilesDir . '/ARX Curve Preview Library';
        if (is_dir($curveFilesDir)) {
            $curveFiles = scandir($curveFilesDir);
        } else {
            $curveFiles = array(); // skip loading available files if failed to read directory
            if (isset($_GET["debug"])) echo("$curveFilesDir is not a directory\n");
        }
        $curveDirUrl = JRoute::_('/images/curves/ARX Curve Preview Library/');
        // Add the link to the curves files
        foreach ($arr as $i=>$row) {
            // NS pumps have their data in the Ident Numb instead
            if ($row['Description'] == "AMAREX N") {
                $fileName =  $this->ksbUtil->getAmarexNsCurveFileName($row['Ident Numb']);
            } else {
                $fileName = $this->ksbUtil->getAmarexCurveFileName($row['Description']);
            }
            if ($fileName) {
                if (in_array($fileName, $curveFiles)) {
                    $arr[$i]['curveLink'] = $curveDirUrl . ($fileName);
                    if (isset($_GET["debug"])) echo("Filename '$fileName' FOUND in curves directory\n");
                } else {
                    $arr[$i]['curveLink'] = '';
                    if (isset($_GET["debug"])) echo("Filename '$fileName' is not in the curves directory\n");
                }
            }
            if ($i == 50 && isset($_GET["debug"])) return;
        }
        return self::forwardNet($arr);
    }

    public function getAmamixes() {
//       $set = [
//            ["Avail Qty"=>"-5","0-14Days"=>"0","15-30Days"=>"2","31-45Days"=>"1","46-60Days"=>"0","61-75Days"=>"1","76-90Days"=>".00000000","91-105Days"=>"1.00000000"],
//        ];
        $stmt = $this->inforDb->prepare(self::AMAMIXES_SQL);
        $stmt->execute();
        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return self::forwardNet($set);
    }

    /**
     * Takes a 2d array with columns "Avail Qty", "0-14Days", "15-30Days", "31-45Days", "46-60Days", "61-75Days", "76-90Days", "91-105Days"
     * and returns a new array where, if "Avail Qty" is negative, it subtracts from the next available quantities until Avail Qty is zero.
     *
     * @param array
     */
    public static function forwardNet($inventorySet) {
        $columnNames = ["0-14Days", "15-30Days", "31-45Days", "46-60Days", "61-75Days", "76-90Days", "91-105Days"];
        foreach ($inventorySet as $i => $row) {
            $inventorySet[$i]["Avail Qty"] = intval($inventorySet[$i]["Avail Qty"]);
            foreach ($columnNames as $columnName) {
                $inventorySet[$i][$columnName] = intval($inventorySet[$i][$columnName]);  // convert to numbers
            }
            foreach ($columnNames as $columnName) {
                if ($row[$columnName] > 0 && $inventorySet[$i]["Avail Qty"] < 0) {
                    $inventorySet[$i][$columnName] = intval($inventorySet[$i][$columnName]);
                    $amountTranferable =  min(abs($inventorySet[$i]["Avail Qty"]), $inventorySet[$i][$columnName]);
                    $inventorySet[$i]["Avail Qty"]  = $inventorySet[$i]["Avail Qty"]  + $amountTranferable;
                    $inventorySet[$i][$columnName] = $inventorySet[$i][$columnName] - $amountTranferable;
                }
                if ($row["Avail Qty"] == 0) {
                    break;
                }
            }
            if($row["Avail Qty"] < 0) {
                $inventorySet[$i]["Avail Qty"] = 0;
            }
        }
        return $inventorySet;
    }

    public function getKrts() {
//        return [
//            ["Ident Numb" => "KRT_E080-200\/__1_4X2G(144)_230", "Description" => "KRTE080-200\/14 X2G (144) 230 VOLTS", "pump code" => "E080-200", "motor code" => "34XG", "product_code" => "KRTSTOCKED", "Avail Qty" => ".00000000", "0-14Days" => ".00000000", "15-30Days" => ".00000000", "31-45Days" => ".00000000", "46-60Days" => ".00000000", "61-75Days" => ".00000000", "76-90Days" => ".00000000",
//                "91-105Days" => ".00000000",
//                "_children" => [
//                    ["Ident Numb" => "123456", "Description" => "Spare Part #1", "pump code" => "E080-200", "motor code" => "24WG", "product_code" => "KRTSTOCKED", "Avail Qty" => ".00000000", "0-14Days" => ".00000000", "15-30Days" => ".00000000", "31-45Days" => ".00000000", "46-60Days" => ".00000000", "61-75Days" => ".00000000", "76-90Days" => ".00000000", "91-105Days" => ".00000000"]
//                ]
//            ],
//            ["Ident Numb"=>"KRT_E080-200\/__2_4WG_(144)_460","Description"=>"KRTE 080-200\/24 WG (144) 460VOLTS","pump code"=>"E080-200","motor code"=>"24WG","product_code"=>"KRTSTOCKED","Avail Qty"=>".00000000","0-14Days"=>".00000000","15-30Days"=>".00000000","31-45Days"=>".00000000","46-60Days"=>".00000000","61-75Days"=>".00000000","76-90Days"=>".00000000","91-105Days"=>".00000000"],
//            ["Ident Numb"=>"KRT_E080-200\/__2_4XG_(141)_230","Description"=>"KRTE 080-200\/24 XG (141) 230V","pump code"=>"E080-200","motor code"=>"24XG","product_code"=>"KRTSTOCKED","Avail Qty"=>".00000000","0-14Days"=>".00000000","15-30Days"=>".00000000","31-45Days"=>".00000000","46-60Days"=>".00000000","61-75Days"=>".00000000","76-90Days"=>".00000000","91-105Days"=>".00000000"],
//            ["Ident Numb"=>"KRT_E080-200\/__2_4XG_(141)_460","Description"=>"KRTE 080-200\/24 XG (141) 460V","pump code"=>"E080-200","motor code"=>"24XG","product_code"=>"KRTSTOCKED","Avail Qty"=>".00000000","0-14Days"=>".00000000","15-30Days"=>".00000000","31-45Days"=>".00000000","46-60Days"=>".00000000","61-75Days"=>"4.00000000","76-90Days"=>".00000000","91-105Days"=>".00000000"],
//            ["Ident Numb"=>"KRT_E080-200\/__2_4XG_(144)_230","Description"=>"KRTE 080-200\/24 XG (144) 230V","pump code"=>"E080-200","motor code"=>"24XG","product_code"=>"KRTSTOCKED","Avail Qty"=>".00000000","0-14Days"=>".00000000","15-30Days"=>".00000000","31-45Days"=>".00000000","46-60Days"=>".00000000","61-75Days"=>".00000000","76-90Days"=>".00000000","91-105Days"=>".00000000"],
//            ["Ident Numb"=>"KRT_E080-200\/__2_4XG_(144)_460","Description"=>"KRTE 080-200\/24 XG (144) 460V","pump code"=>"E080-200","motor code"=>"24XG","product_code"=>"KRTSTOCKED","Avail Qty"=>".00000000","0-14Days"=>".00000000","15-30Days"=>".00000000","31-45Days"=>".00000000","46-60Days"=>".00000000","61-75Days"=>".00000000","76-90Days"=>".00000000","91-105Days"=>".00000000"],
//            ["Ident Numb"=>"KRT_E080-200\/__2_4XG_(159)_230","Description"=>"KRTE 080-200\/24 XG (159) 230V","pump code"=>"E080-200","motor code"=>"24XG","product_code"=>"KRTSTOCKED","Avail Qty"=>".00000000","0-14Days"=>"1.00000000","15-30Days"=>"6.00000000","31-45Days"=>".00000000","46-60Days"=>".00000000","61-75Days"=>".00000000","76-90Days"=>".00000000","91-105Days"=>".00000000"],
//            ["Ident Numb"=>"KRT_E080-200\/__2_4XG_(159)_460","Description"=>"KRTE 080-200\/24 XG (159) 460V","pump code"=>"E080-200","motor code"=>"24XG","product_code"=>"KRTSTOCKED","Avail Qty"=>".00000000","0-14Days"=>".00000000","15-30Days"=>"5.00000000","31-45Days"=>".00000000","46-60Days"=>".00000000","61-75Days"=>".00000000","76-90Days"=>".00000000","91-105Days"=>".00000000"],
//            ["Ident Numb"=>"KRT_E080-200\/__2_4XG_(177)_230","Description"=>"KRTE 080-200\/24 XG (177) 230V","pump code"=>"E080-200","motor code"=>"24XG","product_code"=>"KRTSTOCKED","Avail Qty"=>".00000000","0-14Days"=>".00000000","15-30Days"=>".00000000","31-45Days"=>"3.00000000","46-60Days"=>".00000000","61-75Days"=>".00000000","76-90Days"=>".00000000","91-105Days"=>".00000000"],
//            ["Ident Numb"=>"KRT_E080-200\/__2_4XG_(177)_460","Description"=>"KRT E080-200\/24XG (177) 460V","pump code"=>"E080-200","motor code"=>"24XG","product_code"=>"KRTSTOCKED","Avail Qty"=>"1.00000000","0-14Days"=>"-1.00000000","15-30Days"=>".00000000","31-45Days"=>".00000000","46-60Days"=>".00000000","61-75Days"=>".00000000","76-90Days"=>".00000000","91-105Days"=>".00000000"]
//        ];
        $stmt = $this->inforDb->prepare(self::KRTS_SQL);
        $stmt->execute();
        $arr = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $config = JComponentHelper::getParams('com_ksbcomponent');
        $curveFilesDir = $config->get('curve_files_directory', DEFAULT_CURVES_DIR);
        if (isset($_GET["debug"])) echo("$$curveFilesDir is the curves directory");

        if (is_dir($curveFilesDir)) {
            $curveFiles = scandir($curveFilesDir);
        } else {
            $curveFiles = array(); // skip loading available files if failed to read directory
            if (isset($_GET["debug"])) echo("$curveFilesDir is not a directory\n");
        }
        $curveDirUrl = JRoute::_('/images/curves/');
        // Add the link to the curves files
        foreach ($arr as $i=>$row) {
            $fileName = $this->ksbUtil->getKrtCurveFileName($row);
            if (!$fileName) {
                if (isset($_GET["debug"])) {
                    echo("Ident Numb {$arr[$i]['Ident Numb']} or {$arr[$i]['Description']} does not match expected format\n");
                };
            } else if(in_array($fileName, $curveFiles)) {
                $arr[$i]['curveLink'] = $curveDirUrl . ($fileName);
            } else {
                $arr[$i]['curveLink'] = '';
                if (isset($_GET["debug"])) echo("Filename $fileName is not in the curves directory\n");
            }
            if ($i == 500 && isset($_GET["debug"])) return;
        }
        return self::forwardNet($arr);
    }

    public function getKrtParts($pumpCode, $motorCode) {
        $stmt = $this->inforDb->prepare(self::KRT_PARTS_SQL);
        $stmt->execute([
            "pumpCode" => $pumpCode,
            "motorCode" => $motorCode
        ]);
        $stmt->execute();

        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return self::forwardNet($set);
    }

    public function getParts($identNumber="%", $pumpCode="%", $motorCode="%") {
        $stmt = $this->inforDb->prepare(self::PARTS_SQL);
        $stmt->execute([
            "identNumber" => $identNumber,
            "pumpCode" => $pumpCode,
            "motorCode" => $motorCode
        ]);
        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($set as $i=>$item) {
            // PDO returns numerics as string values.
            $set[$i]["CLP"] = floatval($set[$i]["CLP"]);
        }
        return self::forwardNet($set);
    }

    public function getSupremeServParts() {
        $stmt = $this->inforDb->prepare(self::SUPREMESERV_PARTS_SQL);
        $stmt->execute();
        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return self::forwardNet($set);
    }

    public function getAccessories() {
        $stmt = $this->inforDb->prepare(self::ACCESSORIES_SQL);
        $stmt->execute();
        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return self::forwardNet($set);
    }

    public function getMovi()
    {
        $stmt = $this->inforDb->prepare(self::MOVI_SQL);
        $stmt->execute();
        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return self::forwardNet($set);
    }

    public function getAnsichem()
    {
        $stmt = $this->inforDb->prepare(self::ANSICHEM_SQL);
        $stmt->execute();
        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return self::forwardNet($set);
    }

    public function getAnsichemSeals()
    {
        $stmt = $this->inforDb->prepare(self::ANSICHEM_SEALS_SQL);
        $stmt->execute();
        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return self::forwardNet($set);
    }

    public function getEtas()
    {
        $stmt = $this->inforDb->prepare(self::ETAS_SQL);
        $stmt->execute();
        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return self::forwardNet($set);
    }

    public function getUsModifications($serialNumber) {
        $stmt = $this->inforDb->prepare(self::US_MODIFICATIONS_SQL);
        $stmt->execute([
            "serialNumber" => $serialNumber
        ]);
        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($set as $i=>$modItem) {
            // PDO returns numerics as string values.
            $set[$i]["Qty Added"] = floatval($modItem["Qty Added"]);;
        }
        return $set;
    }

    public function getBySerialNumber($serialNumber) {
        $sapBomData = SapApi::getBomBySerialNumber($serialNumber);

        if (isset($sapBomData->d->bom->results)) {
            $bomItems = $sapBomData->d->bom->results;
            $identsDict = [];
            foreach ($bomItems as $bomItem) {
                // PDO returns numerics as string values.
                $bomItem->quantity = floatval($bomItem->quantity);
                $identsDict[$bomItem->productID] = null;
            }
            $idents = array_keys($identsDict);
            $priceDict = $this->getInforPrices($idents);
            foreach($sapBomData->d->bom->results as $i=>$bomItem) {
                $sapBomData->d->bom->results[$i]->price = $priceDict[$bomItem->productID];
            }

        }
        return $sapBomData;

    }

    public function getInforPrices($idents) {
        if (empty($idents)) {
            return array();
        }
        $query = self::INFOR_ITEM_PRICES_SQL;
        $listParam = "(" . implode(',', array_fill(0, count($idents), '?')) . ")";
        $query =  str_replace('?', $listParam, $query);

        $stmt = $this->inforDb->prepare($query);
        $stmt->execute($idents);
        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $priceDict = [];
        foreach ($set as $row) {
            $priceDict[$row['item']] = $row['unit_price1'] ? round($row['unit_price1'], 2) : null;
        }
        return $priceDict;
    }
    
    const AMAREXES_SQL = "
select * from KSB_INV_VIEW_AMN3 
where [Avail Qty] <> 0 or [0-14Days] <> 0 or [15-30Days] <> 0 or [31-45Days] <> 0 or [46-60Days] <> 0 or [61-75Days] <> 0 or [76-90Days] <> 0 or [91-105Days] <> 0
    ";

    const AMAMIXES_SQL = "
select * from KSB_INV_VIEW_AMM3 
where [Avail Qty] <> 0 or [0-14Days] <> 0 or [15-30Days] <> 0 or [31-45Days] <> 0 or [46-60Days] <> 0 or [61-75Days] <> 0 or [76-90Days] <> 0 or [91-105Days] <> 0
    ";

    const KRTS_SQL = "
select * from KSB_INV_VIEW_KRT3
where [Avail Qty] <> 0 or [0-14Days] <> 0 or [15-30Days] <> 0 or [31-45Days] <> 0 or [46-60Days] <> 0 or [61-75Days] <> 0 or [76-90Days] <> 0 or [91-105Days] <> 0
    ";

    const KRT_PARTS_SQL = "
select * from KSB_INV_VIEW_WSPA3 
where [pump code] like :pumpCode and [motor code] like :motorCode
and ([Avail Qty] <> 0 or [0-14Days] <> 0 or [15-30Days] <> 0 or [31-45Days] <> 0 or [46-60Days] <> 0 or [61-75Days] <> 0 or [76-90Days] <> 0 or [91-105Days] <> 0)
    ";

    const PARTS_SQL = "
select DISTINCT [Ident Numb], [Description], product_code, NetAvailTimeFrame, [Avail Qty], [0-14Days], [15-30Days], [31-45Days], [46-60Days], [61-75Days], [76-90Days], [91-105Days], [CLP]
-- Exclude motor and pump code from results. These are only used for filtering purposes
from KSB_INV_VIEW_WSP3 
where [Ident Numb] like :identNumber and [pump code] like :pumpCode and [motor code] like :motorCode
and ([Avail Qty] <> 0 or [0-14Days] <> 0 or [15-30Days] <> 0 or [31-45Days] <> 0 or [46-60Days] <> 0 or [61-75Days] <> 0 or [76-90Days] <> 0 or [91-105Days] <> 0)
    ";

    const ACCESSORIES_SQL = "
select * from KSB_INV_VIEW_WAC3 
where [Avail Qty] <> 0 or [0-14Days] <> 0 or [15-30Days] <> 0 or [31-45Days] <> 0 or [46-60Days] <> 0 or [61-75Days] <> 0 or [76-90Days] <> 0 or [91-105Days] <> 0
    ";

    const SUPREMESERV_PARTS_SQL = "
select * from ksb_inv_view_sserv3 
where [Avail Qty] <> 0 or [0-14Days] <> 0 or [15-30Days] <> 0 or [31-45Days] <> 0 or [46-60Days] <> 0 or [61-75Days] <> 0 or [76-90Days] <> 0 or [91-105Days] <> 0
    ";

    const MOVI_SQL = "
select * from ksb_inv_view_movi3 
where [Avail Qty] <> 0 or [0-14Days] <> 0 or [15-30Days] <> 0 or [31-45Days] <> 0 or [46-60Days] <> 0 or [61-75Days] <> 0 or [76-90Days] <> 0 or [91-105Days] <> 0
    ";

    const ANSICHEM_SQL = "
select * from ksb_inv_view_ansichem3 
where ([Avail Qty] <> 0 or [0-14Days] <> 0 or [15-30Days] <> 0 or [31-45Days] <> 0 or [46-60Days] <> 0 or [61-75Days] <> 0 or [76-90Days] <> 0 or [91-105Days] <> 0)
and (description not like '%seal%' and description not like '%coupling%' and [Ident Numb] not in ('11233648', '11233649'))
    ";

    const ANSICHEM_SEALS_SQL = "select * from ksb_inv_view_ansichem3 
where ([Avail Qty] <> 0 or [0-14Days] <> 0 or [15-30Days] <> 0 or [31-45Days] <> 0 or [46-60Days] <> 0 or [61-75Days] <> 0 or [76-90Days] <> 0 or [91-105Days] <> 0)
and (description like '%seal%' or description like '%coupling%' or [Ident Numb] in ('11233648', '11233649'))";

    const ETAS_SQL = "
    select * from ksb_inv_view_etas3
    where [Avail Qty] <> 0 or [0-14Days] <> 0 or [15-30Days] <> 0 or [31-45Days] <> 0 or [46-60Days] <> 0 or [61-75Days] <> 0 or [76-90Days] <> 0 or [91-105Days] <> 0
    ";

    // TODO this needs to be a view inside the DB
    const US_MODIFICATIONS_SQL = "
SELECT * FROM KSBX_Serial_To_Job_Lookup
WHERE dbo.RemoveNonWordCharacters([Serial Number]) like dbo.RemoveNonWordCharacters(:serialNumber)
    ";

    const INFOR_ITEM_PRICES_SQL = "SELECT * FROM KSBX_UNIT_PRICE_RICH where item IN ?";
}