<?php 

defined('_JEXEC') or die('Restricted access');

// JLoader::import('/helpers/customFields', JPATH_COMPONENT_ADMINISTRATOR);
JLoader::import('/helpers/ssmsDbo', JPATH_COMPONENT_ADMINISTRATOR);

use Joomla\CMS\MVC\Model\FormModel;
use Joomla\CMS\Factory;

use PhpOffice\PhpWord\Exception\CopyFileException;
use PhpOffice\PhpWord\Exception\CreateTemporaryFileException;

class KsbComponentModelServiceQuoteEstimate extends FormModel
{
    public function __construct($config = array(), \Joomla\CMS\MVC\Factory\MVCFactoryInterface $factory = null)
    {
        parent::__construct($config,$factory);
        $option = array();
        // $db = require(JPATH_COMPONENT_ADMINISTRATOR . '/helpers/externalDbo.php');
        
        $this->inforDb = getDb("ksbsyte9");

        
    }
    public function getForm($data = array(), $loadData = true) 
    {
        $form = $this -> loadForm(
            'com_ksbcomponent.servicequoteestimate',
            'servicequoteestimate',

            array(
                'control' => 'jform',
                'load_data' => $loadData
            )
        );

        if(empty($form))
        {
            $errors = $this->getErrors();
            throw new Exception(implode("\n", $errors), 500);
        }

        return $form;
    }

    protected function loadFormData()
    {
        $data = JFactory::getApplication()->getUserState(
            'com_ksbcomponent.servicequoteestimate',
            array("contact_name" => "briana")
        );

        return $data; 
    }

    public function getLog()
    {
        $stmt = $this -> inforDb -> prepare(self::READ_SC_SQE_LOG);

        if(!$stmt)
        {
            return false;
        }
        else 
        {
            $stmt -> execute();
            $result = $stmt ->fetchAll(PDO::FETCH_ASSOC);
            return $result;
        }
    }

    public function createEstimate($data, $concept_data)
    {
        $stmt = $this->inforDb->prepare(self::INSERT_SC_SQE_LOG);
        $mode = 'I';
        $customFields = FieldsHelper::getFields('com_users.user', Factory::getUser(), true);
        $mngr_code = $this->getValueByFieldName($customFields, "managercode");
        $joomla_user_id = Factory::getUser()->id;

        //concat concept_data into single respective fields

        $numVisits;
        $days;
        $hours;
        $concepts;
        $total_hrs;
        $rates;
        $totals;

        foreach($concept_data as $key => $val)
        {
            if(substr($key, 0, 10) == 'num_visits')
            {
                $numVisits = $numVisits . '; ' . $val;
            } 
            if(substr($key,0,4) == 'days')
            {
                $days = $days . '; '. $val;
            } 
            if(substr($key,0,4) == 'rate' && $key != 'rate_type')
            {
                $rates = $rates . '; ' . $val;
            } 
            if(substr($key,0,5) == 'hours')
            {
                $hours = $hours . '; ' . $val;
            } 
            if(substr($key,0,7) == 'concept')
            {
                $concepts = $concepts . '; ' . $val;
            } 
            if(substr($key,0,9) == 'total_hrs')
            {
                $total_hrs = $total_hrs . '; ' . $val;
            }
            else if(substr($key,0,5) == 'total')
            {
                $totals = $totals . '; ' . $val;
            }
        }
        
        
        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $stmt ->bindParam(1, $mode, PDO::PARAM_STR);
                $stmt ->bindParam(2, $data['team_loc'], PDO::PARAM_STR);
                $stmt ->bindParam(3, $data['estimate_num'], PDO::PARAM_STR);
                $stmt ->bindParam(4, $data['ksb_id'], PDO::PARAM_STR);
                $stmt ->bindParam(5, $data['ksb_entity'], PDO::PARAM_STR);
                $stmt ->bindParam(6, $data['poc'], PDO::PARAM_STR);
                $stmt ->bindParam(7, $data['rate_type'], PDO::PARAM_STR);
                $stmt ->bindParam(8, $data['market'], PDO::PARAM_STR);
                $stmt ->bindParam(9, $data['end_user'], PDO::PARAM_STR);
                $stmt ->bindParam(10, $data['plant'], PDO::PARAM_STR);
                $stmt ->bindParam(11, $data['location'], PDO::PARAM_STR);
                $stmt ->bindParam(12, $data['state_province'], PDO::PARAM_STR);
                $stmt ->bindParam(13, $data['country'], PDO::PARAM_STR);
                $stmt ->bindParam(14, $data['product'], PDO::PARAM_STR);
                $stmt ->bindParam(15, $data['service'], PDO::PARAM_STR);
                $stmt ->bindParam(16, $data['price'], PDO::PARAM_STR);
                $stmt ->bindParam(17, $numVisits, PDO::PARAM_STR);
                $stmt ->bindParam(18, $days, PDO::PARAM_STR);
                $stmt ->bindParam(19, $hours, PDO::PARAM_STR);
                $stmt ->bindParam(20, $concepts, PDO::PARAM_STR);
                $stmt ->bindParam(21, $total_hrs, PDO::PARAM_STR);
                $stmt ->bindParam(22, $rates, PDO::PARAM_STR);
                $stmt ->bindParam(23, $totals, PDO::PARAM_STR);
                $stmt ->bindParam(24, $data['won_status'], PDO::PARAM_STR);
                $stmt ->bindParam(25, $data['expenses_num_visits'], PDO::PARAM_STR);
                $stmt ->bindParam(26, $data['expenses_reason'], PDO::PARAM_STR);
                $stmt ->bindParam(27, $data['expenses'], PDO::PARAM_STR);
                $stmt ->bindParam(28, $joomla_user_id, PDO::PARAM_STR);
                $stmt ->bindParam(29, $mngr_code, PDO::PARAM_STR);
                $stmt ->bindParam(30, $data['reason_for_visit'], PDO::PARAM_STR);
                $stmt ->bindParam(31, $data['cust_po'], PDO::PARAM_STR);

                $stmt -> execute();

                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                return $row;
        
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }
        

    }

    public function getUserSQEs()
    {
        $userId = Factory::getUser()->id;
        $mode = 'RU'; //user sqes

        $stmt = $this->inforDb->prepare(self::READ_USER_SQE_LOG);

        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $stmt->bindParam(1,$mode, PDO::PARAM_STR);
                $stmt->bindParam(2,$userId, PDO::PARAM_STR);

                $stmt ->execute();

                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                //foreach record returned get the estimate num and call to the concept method to grab concept data for each value 
                $concepts = array();
                foreach($rows as $key => $val)
                {
                    foreach($val as $keyName => $value)
                    {
                        if($keyName == 'estimate_num')
                        {
                            $concepts[$key] = $this->getConceptData($value);
                        }
                    }
                   
                }          
                // return $rows;
                return array($rows,$concepts);
                // return $concepts;
                
            }
            catch (PDOException $e)
            {
                return $e;
            }
        }
    }

    public function getSqeById()
    {
        $input = Factory::getApplication()->input;
        $sqeId = $input->get('id',0,'str');
        $mode = 'id';
        
        $stmt = $this->inforDb ->prepare(self::GET_SQL_BY_ID);

        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $stmt->bindParam(1,$mode, PDO::PARAM_STR);
                $stmt->bindParam(2,$sqeId, PDO::PARAM_STR);
    
                $stmt ->execute();
                $row = $stmt->fetch(PDO::FETCH_ASSOC); 

                //get concept data for sqe

                $concepts = $this->getConceptData($sqeId);

                return array($row, $concepts);
                // return $row;
            }
            catch(PDOException $e)
            {
                return $e;
            }
           
        }
    }


    public function save($data, $concept_data)
    {
        //update the information for the provided estimate 

        $stmt = $this->inforDb->prepare(self::SAVE_SQE);

        $mode = 'S';
        $customFields = FieldsHelper::getFields('com_users.user', Factory::getUser(), true);
        $mngr_code = $this->getValueByFieldName($customFields, "managercode");
        $joomla_user_id = Factory::getUser()->id;

        $numVisits;
        $days;
        $hours;
        $concepts;
        $total_hrs;
        $rates;
        $totals;

        foreach($concept_data as $key => $val)
        {
            if(substr($key, 0, 10) == 'num_visits')
            {
                $numVisits = $numVisits . '; ' . $val;
            } 
            if(substr($key,0,4) == 'days')
            {
                $days = $days . '; '. $val;
            } 
            if(substr($key,0,4) == 'rate' && $key != 'rate_type')
            {
                $rates = $rates . '; ' . $val;
            } 
            if(substr($key,0,5) == 'hours')
            {
                $hours = $hours . '; ' . $val;
            } 
            if(substr($key,0,7) == 'concept')
            {
                $concepts = $concepts . '; ' . $val;
            } 
            if(substr($key,0,9) == 'total_hrs')
            {
                $total_hrs = $total_hrs . '; ' . $val;
            }
            else if(substr($key,0,5) == 'total')
            {
                $totals = $totals . '; ' . $val;
            }
            
        }
      
        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $stmt ->bindParam(1, $mode, PDO::PARAM_STR);
                $stmt ->bindParam(2, $data['team_loc'], PDO::PARAM_STR);
                $stmt ->bindParam(3, $data['estimate_num'], PDO::PARAM_STR);
                $stmt ->bindParam(4, $data['ksb_id'], PDO::PARAM_STR);
                $stmt ->bindParam(5, $data['ksb_entity'], PDO::PARAM_STR);
                $stmt ->bindParam(6, $data['poc'], PDO::PARAM_STR);
                $stmt ->bindParam(7, $data['rate_type'], PDO::PARAM_STR);
                $stmt ->bindParam(8, $data['market'], PDO::PARAM_STR);
                $stmt ->bindParam(9, $data['end_user'], PDO::PARAM_STR);
                $stmt ->bindParam(10, $data['plant'], PDO::PARAM_STR);
                $stmt ->bindParam(11, $data['location'], PDO::PARAM_STR);
                $stmt ->bindParam(12, $data['state_province'], PDO::PARAM_STR);
                $stmt ->bindParam(13, $data['country'], PDO::PARAM_STR);
                $stmt ->bindParam(14, $data['product'], PDO::PARAM_STR);
                $stmt ->bindParam(15, $data['service'], PDO::PARAM_STR);
                $stmt ->bindParam(16, $data['price'], PDO::PARAM_STR);
                $stmt ->bindParam(17, $numVisits, PDO::PARAM_STR);
                $stmt ->bindParam(18, $days, PDO::PARAM_STR);
                $stmt ->bindParam(19, $hours, PDO::PARAM_STR);
                $stmt ->bindParam(20, $concepts, PDO::PARAM_STR);
                $stmt ->bindParam(21, $total_hrs, PDO::PARAM_STR);
                $stmt ->bindParam(22, $rates, PDO::PARAM_STR);
                $stmt ->bindParam(23, $totals, PDO::PARAM_STR);
                $stmt ->bindParam(24, $data['won_status'], PDO::PARAM_STR);
                $stmt ->bindParam(25, $data['expenses_num_visits'], PDO::PARAM_STR);
                $stmt ->bindParam(26, $data['expenses_reason'], PDO::PARAM_STR);
                $stmt ->bindParam(27, $data['expenses'], PDO::PARAM_STR);
                $stmt ->bindParam(28, $joomla_user_id, PDO::PARAM_STR);
                $stmt ->bindParam(29, $mngr_code, PDO::PARAM_STR);
                $stmt ->bindParam(30, $data['reason_for_visit'], PDO::PARAM_STR);
                $stmt ->bindParam(31, $data['cust_po'], PDO::PARAM_STR);

                $stmt ->execute();

                $row = $stmt->fetch(PDO::FETCH_ASSOC);
             
                return $row;
            }
            catch(PDOException $e)
            {
                return $e;
            }
        
        }
    }

    public function getRates()
    {
        $stmt = $this->inforDb ->prepare(self::RATES);
        if(!$stmt)
        {
            return false;
        }
        else 
        {
            try
            {
                $stmt ->execute();
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $ratesAssoc = array();
                foreach($rows as $key => $val)
                {
                    $ratesAssoc[$val['rate_type']] = $val;
                }

                return $ratesAssoc;
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }
    }

    private function getConceptData($sqeId)
    {
        $stmt = $this->inforDb -> prepare(self::SQE_GET_CONCEPTS);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $stmt ->bindParam(1, $sqeId, PDO::PARAM_STR);
                $stmt ->execute();

                $rows = $stmt ->fetchAll(PDO::FETCH_ASSOC);
                return $rows;
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }
    }
    private function getValueByFieldName($fields, $field_name)
    {
        foreach($fields as $field)
        {
            if($field->name==$field_name)
            {
                if(is_array($field->rawvalue))
                {
                    return $field->rawvalue[0];
                }
                else
                {
                    return $field->rawvalue;
                }
                break;
            }
        }

    }

    const READ_SC_SQE_LOG = 
    " select * from SC_SQE_Log";

    const SQE_GET_CONCEPTS = 
    "
    EXECUTE [dbo].[SC_SQE_Concepts] 
        @estimate_num = ?
    ";
    const SAVE_SQE= 
    "  EXECUTE [dbo].[SC_SQE_CRUD] 
       @mode =?
      ,@team_loc =?
      ,@estimate_num =?
      ,@ksb_id =?
      ,@ksb_entity =?
      ,@poc =?
      ,@rate =?
      ,@market =?
      ,@end_user =?
      ,@plant =?
      ,@location =?
      ,@state_province =?
      ,@country =?
      ,@product =?
      ,@service =?
      ,@price =?
      ,@numVisits =?
      ,@days =?
      ,@hours =?
      ,@concepts =?
      ,@total_hrs =?
      ,@rates =?
      ,@totals =?
      ,@won_status =?
      ,@expenses_num_visits = ?
      ,@expenses_reason = ?
      ,@expenses = ?
      ,@joomla_user_id =?
      ,@mngr_code =?
      ,@reason_for_visit =?
      ,@cust_po = ?
    ";
    
    const GET_SQL_BY_ID = 
    "
    DECLARE @mode nvarchar(2)
    DECLARE @team_loc nvarchar(4)
    DECLARE @estimate_num nvarchar(12)
    DECLARE @ksb_id nvarchar(10)
    DECLARE @ksb_entity nvarchar(12)
    DECLARE @poc nvarchar(30)
    DECLARE @rate nvarchar(30)
    DECLARE @market nvarchar(20)
    DECLARE @end_user nvarchar(60)
    DECLARE @plant nvarchar(60)
    DECLARE @location nvarchar(60)
    DECLARE @state_province nvarchar(10)
    DECLARE @country nvarchar(20)
    DECLARE @product nvarchar(60)
    DECLARE @service nvarchar(60)
    DECLARE @price nvarchar(23)
    DECLARE @numVisits nvarchar(200)
    DECLARE @days nvarchar(200)
    DECLARE @hours nvarchar(200)
    DECLARE @concepts nvarchar(max)
    DECLARE @total_hrs nvarchar(200)
    DECLARE @rates nvarchar(200)
    DECLARE @totals nvarchar(200)
    DECLARE @won_status bit
    DECLARE @expenses_num_visits int
    DECLARE @expenses_reason nvarchar(200)
    DECLARE @expenses decimal(18,2)
    DECLARE @joomla_user_id nvarchar(4)
    DECLARE @mngr_code nvarchar(4)
    DECLARE @reason_for_visit nvarchar(max)
    Declare @cust_po nvarchar(60)
    
    -- TODO: Set parameter values here.
    set @mode = ?
    set @estimate_num = ?
    
    EXECUTE [dbo].[SC_SQE_CRUD] 
       @mode
      ,@team_loc
      ,@estimate_num
      ,@ksb_id
      ,@ksb_entity
      ,@poc
      ,@rate
      ,@market
      ,@end_user
      ,@plant
      ,@location
      ,@state_province
      ,@country
      ,@product
      ,@service
      ,@price
      ,@numVisits
      ,@days
      ,@hours
      ,@concepts
      ,@total_hrs
      ,@rates
      ,@totals
      ,@won_status
      ,@expenses_num_visits
      ,@expenses_reason
      ,@expenses
      ,@joomla_user_id
      ,@mngr_code
      ,@reason_for_visit 
      ,@cust_po
      ";

    const READ_USER_SQE_LOG = 
    " 
    DECLARE @mode nvarchar(2)
    DECLARE @team_loc nvarchar(4)
    DECLARE @estimate_num nvarchar(12)
    DECLARE @ksb_id nvarchar(10)
    DECLARE @ksb_entity nvarchar(12)
    DECLARE @poc nvarchar(30)
    DECLARE @rate nvarchar(30)
    DECLARE @market nvarchar(20)
    DECLARE @end_user nvarchar(60)
    DECLARE @plant nvarchar(60)
    DECLARE @location nvarchar(60)
    DECLARE @state_province nvarchar(10)
    DECLARE @country nvarchar(20)
    DECLARE @product nvarchar(60)
    DECLARE @service nvarchar(60)
    DECLARE @price nvarchar(23)
    DECLARE @numVisits nvarchar(200)
    DECLARE @days nvarchar(200)
    DECLARE @hours nvarchar(200)
    DECLARE @concepts nvarchar(max)
    DECLARE @total_hrs nvarchar(200)
    DECLARE @rates nvarchar(200)
    DECLARE @totals nvarchar(200)
    DECLARE @won_status bit
    DECLARE @expenses_num_visits int
    DECLARE @expenses_reason nvarchar(200)
    DECLARE @expenses decimal(18,2)
    DECLARE @joomla_user_id nvarchar(4)
    DECLARE @mngr_code nvarchar(4)
    DECLARE @reason_for_visit nvarchar(max)
    Declare @cust_po nvarchar(60)
    
    -- TODO: Set parameter values here.
    set @mode = ?
    set @joomla_user_id = ?
    
    EXECUTE [dbo].[SC_SQE_CRUD] 
       @mode
      ,@team_loc
      ,@estimate_num
      ,@ksb_id
      ,@ksb_entity
      ,@poc
      ,@rate
      ,@market
      ,@end_user
      ,@plant
      ,@location
      ,@state_province
      ,@country
      ,@product
      ,@service
      ,@price
      ,@numVisits
        ,@days
        ,@hours
        ,@concepts
        ,@total_hrs
        ,@rates
        ,@totals
      ,@won_status
      ,@expenses_num_visits
      ,@expenses_reason
      ,@expenses
      ,@joomla_user_id
      ,@mngr_code
      ,@reason_for_visit
      ,@cust_po
    
    ";

    const INSERT_SC_SQE_LOG = 
    " EXECUTE [dbo].[SC_SQE_CRUD] 
        @mode = ?,
        @team_loc =?,
        @estimate_num = ?,
        @ksb_id = ?,
        @ksb_entity = ?,
        @poc = ?,
        @rate = ?,
        @market = ?,
        @end_user = ?,
        @plant = ?,
        @location =?,
        @state_province = ?,
        @country = ?,
        @product = ?,
        @service = ?,
        @price = ?,
        @numVisits =?
        ,@days =?
        ,@hours =?
        ,@concepts =?
        ,@total_hrs =?
        ,@rates =?
        ,@totals =?
        ,@won_status =?
        ,@expenses_num_visits =?
        ,@expenses_reason = ?
        ,@expenses =?,
        @joomla_user_id = ?,
        @mngr_code =?,
        @reason_for_visit = ?,
        @cust_po = ?
    ";

    const RATES = "select rate_type, rate_reg, rate_ot, rate_prem, rate_vib_equip, rate_vib_equip_2, rate_las_equip,  rate_las_equip_2
    from sc_fs_rates where rate_year = year(getdate())";

}