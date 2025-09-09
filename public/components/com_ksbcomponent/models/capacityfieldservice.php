<?php 

 use Joomla\CMS\MVC\Model\BaseDatabaseModel ;

defined('_JEXEC') or die('Restricted access');

class KsbComponentModelCapacityFieldService extends BaseDatabaseModel 
{

    private $inforDb;
    private $mysqlDb;
    private $catId = 11;


    public function __construct($config = array(), \Joomla\CMS\MVC\Factory\MVCFactoryInterface $factory = null)
    {
        parent::__construct($config,$factory);
        $option = array(); //prevent problems

        //ToDo: grab information from config file
        $option['driver'] = 'mysqli';            // Database driver name sqlsrv or mssql idk which
        $option['host'] = 'localhost';    // Database host name
        $option['user'] = 'ksbsupport';       // User for database authentication
        $option['password'] = '0YEjbisnspkQsHuiW9lb';   // Password for database authentication
        $option['database'] = 'repair-fs';      // Database name
        $option['prefix'] = 'rfs_';             // Database prefix (may be empty)
        
        
        $this-> mysqlDb = JDatabaseDriver::getInstance($option);

        $Infor_PDO_dsn = "sqlsrv:Server=ksbusa-sql01.ksbusa.com;Database=ksbsyte9";
        $Infor_PDO_username = "KsbIncLive";
        $Infor_PDO_password = "4415PPLive";
        $this->inforDb = new PDO($Infor_PDO_dsn, $Infor_PDO_username, $Infor_PDO_password);
    }


    public function getCapacityRichmond($range)
    {

        $stmt = $this ->inforDb -> prepare(self::CAPACITY_SQL);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt ->bindParam(1, $range, PDO::PARAM_STR);
            $stmt -> execute();
            $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
       
    }

    public function getOfficeUtRichmond($range)
    {
        $stmt = $this -> inforDb -> prepare(self::OFFICE_UT_SQL);
        if(!$stmt)
        {
            return false;
        }
        else 
        {
            $stmt ->bindParam(1, $range, PDO::PARAM_STR);
            $stmt -> execute();
            $set = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
    }

    public function getBillableUtRichmond($range) 
    {
        $stmt = $this -> inforDb -> prepare(self::BILLABLE_UT_SQL);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt ->bindParam(1, $range, PDO::PARAM_STR);
            $stmt -> execute();
            $set = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
    }

    const CAPACITY_SQL =    "set nocount on; EXECUTE [dbo].[KSB_SC_FieldServiceUtilization] @range = ? ";

    const OFFICE_UT_SQL = "set nocount on; EXECUTE [dbo].[KSB_SC_OfficeUtilization] @range = ?";

    const BILLABLE_UT_SQL = "set nocount on; EXECUTE [dbo].[KSB_SC_BillableUtilization] @range = ?";
   
}
      
   


    
       

  
