<?php
/**
 * @package    KsbComponent
 *
 * @author     briana briana.wynn@ckcminc.com
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

 use Joomla\CMS\MVC\Model\BaseDatabaseModel;

 defined('_JEXEC') or die;


class KsbComponentModelSurvey extends BaseDatabaseModel {
    /**
     * @var PDO
     */

     private $inforDb;

     public function __construct($config = array()){
        $Infor_PDO_dsn = "sqlsrv:Server=ksbusa-sql01.ksbusa.com;Database=ksbsyte9";
        $Infor_PDO_username = "KsbIncLive";
        $Infor_PDO_password = "4415PPLive";
        $this->inforDb = new PDO($Infor_PDO_dsn, $Infor_PDO_username, $Infor_PDO_password);
        parent::__construct($config);
     }
    
 
     public function getSurveys(){
        $query = "select * from ksb_sserv_survey";
        $stmt = $this-> inforDb -> prepare($query);
        $stmt -> execute();
        $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
        return $set;
            
     }
    }

?>