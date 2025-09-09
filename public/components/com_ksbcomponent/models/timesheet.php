<?php 

defined('_JEXEC') or die('Restricted access');
JLoader::import('/helpers/ssmsDbo', JPATH_COMPONENT_ADMINISTRATOR);

use Joomla\CMS\MVC\Model\FormModel;
use Joomla\CMS\Factory;
// use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;



class KsbComponentModelTimesheet extends FormModel
{
    
    private $totals; 

    private $inforDb;

    private $timesheets;

    private $inforDbTest;

    private $masterDate;

    public function __construct($config = array(), \Joomla\CMS\MVC\Factory\MVCFactoryInterface $factory = null)
    {
       
       parent:: __construct($config, $factory); 
        $this->inforDb = getDb("ksbsyte9");
        // require(JPATH_COMPONENT_ADMINISTRATOR . '/helpers/ssmsDbo.php');

    }

    public function getForm($data = array(), $loadData = true) 
    {
        $form = $this -> loadForm(
            'com_ksbcomponent.timesheet',
            'timesheet',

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
            'com_ksbcomponent.timesheet',
            
        );

        if(empty($data))
        {
            $data = $this->getTimesheet();
        }

        return $data; 
    }

    public function getDates()
    {
        $maxDays = 7;
        $today = date_create();
        
        $wday = getdate(date_format($today,"U"))["wday"]; 
        $sunday = date_add($today,date_interval_create_from_date_string("-".$wday."days"));
       
        $dates = array();
        $currentWeek = $this->getWeekDates($sunday);
        // array_push($dates, $tempDatesArrayHolder);
        array_push($dates, $currentWeek);

        for($i = 0; $i < 3; $i++)
        {
            $sunday = date_create($dates[$i][0]["date"]);
            $sunday = date_add($sunday, date_interval_create_from_date_string("-7 days"));
            $weekData = $this->getWeekDates($sunday);
            array_push($dates, $weekData);
        }
    
        return $dates;
       
    }

    private function getWeekDates($sunday)
    {
        //get first date from array 
        $tempDatesArrayHolder = array();
        //create additional arrays for previous weeks 
        for($i = 0; $i < 7; $i++)
        {
            $dateInfo = getdate(date_format($sunday,"U"));
            $tempDateArray = array("weekday" =>substr($dateInfo["weekday"],0,3), "wday" => $dateInfo["wday"], "date" => date_format($sunday, "m/d/y"));
            array_push($tempDatesArrayHolder, $tempDateArray);
            date_add($sunday,date_interval_create_from_date_string("1 days"));
        }

        return $tempDatesArrayHolder;
    }

    public function getTimesheets()
    {
        //get the specific user
        //call to db to get timesheets for the specified user for the current week
        //return as an array

        $userId = Factory::getUser() ->id;
        $type = 'C'; //current timesheets
        $isDetailed = 0;
        $timesheetId = null;
        $date = null;

        $stmt = $this->inforDb ->prepare(self::TIMESHEET_REPORT_GET);
       
        if(!$stmt)
        {
            return false;
        }
        else
        {

            try
            {
               
                $stmt ->bindParam(1, $userId, PDO::PARAM_STR);
                $stmt ->bindParam(2, $type, PDO::PARAM_STR);
                $stmt ->bindParam(3, $isDetailed, PDO::PARAM_STR);
                $stmt ->bindParam(4, $timesheetId, PDO::PARAM_STR);
                $stmt ->bindParam(5, $date, PDO::PARAM_STR);


                $stmt ->execute();

                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                
                return $rows;
            }
            catch (PDOException $e)
            {
                return $e;
            }
      

        }
    }

    private function getTimesheetPumps($timesheetId)
    {
        $stmt = $this->inforDb -> prepare(self::TIMESHEET_REPORT_GET_PUMPS);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $stmt ->bindParam(1,$timesheetId,PDO::PARAM_STR);
                $stmt -> execute();

                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                $counterPump = 2;
                $counterSer = 2;
                $pumpData = array();
                $serialData = array();
                foreach($rows as $key => $val)
                {
                    foreach($val as $keyName => $value)
                    {
                        if(substr($keyName,0,9) == 'pump_type')
                        {
                            $pumpData += array($keyName.'_'.$counterPump => $value);
                            $counterPump++;
                        }
                    
                        if(substr($keyName,0,10)=='serial_num')
                        {
                            $serialData += array($keyName.'_'.$counterSer => $value);
                            $counterSer++;
                        }           
                    }
                }

                return array($pumpData, $serialData);
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }
    }

    public function getTimesheet()
    {
        

        $input = Factory::getApplication()->input;
        $userId = Factory::getUser()->id;
        $timesheetId = $input->get('id',0,'int');
        $type = 'id';
        $isDetailed = 0;
        $date = null;
        //get just the one timesheet with this id
        
        $stmt = $this->inforDb ->prepare(self::TIMESHEET_REPORT_GET);

        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $stmt ->bindParam(1,$userId, PDO::PARAM_STR);
                $stmt ->bindParam(2,$type, PDO::PARAM_STR);
                $stmt ->bindParam(3,$isDetailed, PDO::PARAM_STR);
                $stmt ->bindParam(4,$timesheetId, PDO::PARAM_STR);
                $stmt ->bindParam(5,$date, PDO::PARAM_STR);

                $stmt->execute();
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if(!$row)
                {
                    return false;
                }
                else
                {
                    //grab the pumps for the timesheet
                    $pumps = $this->getTimesheetPumps($timesheetId);

                    
                    return array($row,$pumps);
                }
               
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }

      

    }

    public function getHomeTimesheet()
    {
        //Todo update script to get Home Timesheet, not regular timesheet
        $input = Factory::getApplication()->input;
        $userId = Factory::getUser()->id;
        $timesheetId = $input->get('id',0,'int');
        $type = 'id';
        $isDetailed = 0;
        $date = null;


        //get just the one timesheet with this id
        
        $stmt = $this->inforDb ->prepare(self::TIMESHEET_REPORT_GET);

        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $stmt ->bindParam(1,$userId, PDO::PARAM_STR);
                $stmt ->bindParam(2,$type, PDO::PARAM_STR);
                $stmt ->bindParam(3,$isDetailed, PDO::PARAM_STR);
                $stmt ->bindParam(4,$timesheetId, PDO::PARAM_STR);
                $stmt ->bindParam(5,$date, PDO::PARAM_STR);
        

                $stmt->execute();
                $row = $stmt->fetch(PDO::FETCH_ASSOC);

                if(!$row)
                {
                    return false;
                }
                else
                {
                    //grab the pumps for the timesheet                    
                    return $row;
                }
               
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }
    }

    public function getPreviousTimesheets()
    {
        //get the specific user
        //call to db to get timesheets for the specifiued user for all previous timesheets
        //return as an array

        $userId = Factory::getUser()->id;
        $type = 'PR';
        $isDetailed = 0;
        $timesheetId = null;
        $date = null;

        $stmt = $this->inforDb ->prepare(self::TIMESHEET_REPORT_GET);
        if(!$stmt)
        {
            return false;
        }
        else 
        {
            try
            {
                $stmt ->bindParam(1, $userId, PDO::PARAM_STR);
                $stmt ->bindParam(2, $type, PDO::PARAM_STR);
                $stmt ->bindParam(3, $isDetailed, PDO::PARAM_STR);
                $stmt ->bindParam(4, $timesheetId, PDO::PARAM_STR);
                $stmt ->bindParam(5, $date, PDO::PARAM_STR);

                $stmt ->execute();
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                return $rows;
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }

    }

    public function getSubmittedTimesheets()
    {
        //get all timesheets for the specified manager using the manager code 
            //for the current week
        $customFields = FieldsHelper::getFields('com_users.user',Factory::getUser(),true);

        $userId = Factory::getUser()->id;
        $type = 'S';
        $isDetailed = 0;
        $timesheetId = null;
        $date = null;
        
        
        $stmt = $this->inforDb -> prepare(self::TIMESHEET_REPORT_GET);
        if(!$stmt)
        {
            return false;
        }
        else 
        {
            try
            {
                $stmt->bindParam(1,$userId,PDO::PARAM_STR);
                $stmt->bindParam(2,$type,PDO::PARAM_STR);
                $stmt->bindParam(3,$isDetailed,PDO::PARAM_STR);
                $stmt->bindParam(4,$timesheetId, PDO::PARAM_STR);
                $stmt->bindParam(5,$date,PDO::PARAM_STR);
               

                $stmt ->execute();
                $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

                return $rows;
            }
            catch(PDOException $e)
            {
                return $e;
               
            }
        }
    }

    public function getAdminTimesheets()
    {
        $type = 'AJ';
        $userId = Factory::getUser()->id;

        $input = Factory::getApplication()->input;
        $today = date_create();
        $today = date_format($today, 'Y-m-d');
        $date = $input->get('date', $today, 'string');

        $this->masterDate = $date;

        $stmt = $this->inforDb ->prepare(self::TIMESHEET_REPORT_GET);
        $stmtDetailed = $this->inforDb ->prepare(self::TIMESHEET_REPORT_GET);

        $overview_rows = array();
        $detailed_rows = array();
        
        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $isDetailed = 0;
                $timesheetId = null;
                $stmt ->bindParam(1,$userId, PDO::PARAM_STR);
                $stmt ->bindParam(2,$type, PDO::PARAM_STR);
                $stmt ->bindParam(3,$isDetailed, PDO::PARAM_STR);
                $stmt ->bindParam(4,$timesheetId, PDO::PARAM_STR);
                $stmt ->bindParam(5,$date, PDO::PARAM_STR);

                $stmt ->execute();
                $overview_rows = $stmt ->fetchAll(PDO::FETCH_ASSOC);

                $isDetailed = 1;
                $stmtDetailed ->bindParam(1, $userId, PDO::PARAM_STR);
                $stmtDetailed ->bindParam(2, $type, PDO::PARAM_STR);
                $stmtDetailed ->bindParam(3, $isDetailed, PDO::PARAM_STR);
                $stmtDetailed ->bindParam(4, $timesheetId, PDO::PARAM_STR);
                $stmtDetailed ->bindParam(5, $date, PDO::PARAM_STR);

                $stmtDetailed ->execute();
                $detailed_rows = $stmtDetailed ->fetchAll(PDO::FETCH_ASSOC);

                return array($overview_rows, $detailed_rows);

                
                
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }
    }

    public function getMasterTimesheetDate()
    {
        return $this->masterDate;
    }

    public function getPostedTimesheets()
    {

    }
    
    public function getManager()
    {
        $customFields = FieldsHelper::getFields('com_users.user', Factory::getUser(),true);
        $mngr_code = $this->getValueByFieldName($customFields, "managercode", 0);
        return $mngr_code;
    }

    public function createHome($data)
    {
        //get employee data from custom fields

        $customFields = FieldsHelper::getFields('com_users.user', Factory::getUser(),true);
        $team_name = $this->getValueByFieldName($customFields, "teamname");

        $mngr_code = $this->getValueByFieldName($customFields,"managercode");

        $team_loc = $this->getValueByFieldName($customFields,"teamloc");

        $userId = Factory::getUser() ->id;

        $stmt = $this->inforDb ->prepare(self::CREATE_TIMESHEET_HOME_REPORT);
       
        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {               
                $stmt ->bindParam(1, $team_name, PDO::PARAM_STR);
                $stmt ->bindParam(2, $team_loc, PDO::PARAM_STR);
                $stmt ->bindParam(3, $mngr_code, PDO::PARAM_STR);
                $stmt ->bindParam(4, $userId, PDO::PARAM_STR);
                $stmt ->bindParam(5, $data['job_num'], PDO::PARAM_STR);
                $stmt ->bindParam(6, $data['overall_hrs'], PDO::PARAM_STR);
                $stmt ->bindParam(7, $data['description'] ,PDO::PARAM_STR);

                $stmt ->bindParam(8, $data['holiday0'], PDO::PARAM_STR);
                $stmt ->bindParam(9, $data['fsr0'], PDO::PARAM_STR);
                $stmt ->bindParam(10, $data['tsr_er0'], PDO::PARAM_STR);
                $stmt ->bindParam(11, $data['cust_support0'], PDO::PARAM_STR);
                $stmt ->bindParam(12, $data['job_prep0'], PDO::PARAM_STR);
                $stmt ->bindParam(13, $data['training0'], PDO::PARAM_STR);
                $stmt ->bindParam(14, $data['pto0'], PDO::PARAM_STR);
                $stmt ->bindParam(15, $data['other0'], PDO::PARAM_STR);
                $stmt ->bindParam(16, $data['total_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(17, $data['trans_date0'], PDO::PARAM_STR);
                
                $stmt ->bindParam(18, $data['holiday1'], PDO::PARAM_STR);
                $stmt ->bindParam(19, $data['fsr1'], PDO::PARAM_STR);
                $stmt ->bindParam(20, $data['tsr_er1'], PDO::PARAM_STR);
                $stmt ->bindParam(21, $data['cust_support1'], PDO::PARAM_STR);
                $stmt ->bindParam(22, $data['job_prep1'], PDO::PARAM_STR);
                $stmt ->bindParam(23, $data['training1'], PDO::PARAM_STR);
                $stmt ->bindParam(24, $data['pto1'], PDO::PARAM_STR);
                $stmt ->bindParam(25, $data['other1'], PDO::PARAM_STR);
                $stmt ->bindParam(26, $data['total_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(27, $data['trans_date1'], PDO::PARAM_STR);
                
                $stmt ->bindParam(28, $data['holiday2'], PDO::PARAM_STR);
                $stmt ->bindParam(29, $data['fsr2'], PDO::PARAM_STR);
                $stmt ->bindParam(30, $data['tsr_er2'], PDO::PARAM_STR);
                $stmt ->bindParam(31, $data['cust_support2'], PDO::PARAM_STR);
                $stmt ->bindParam(32, $data['job_prep2'], PDO::PARAM_STR);
                $stmt ->bindParam(33, $data['training2'], PDO::PARAM_STR);
                $stmt ->bindParam(34, $data['pto2'], PDO::PARAM_STR);
                $stmt ->bindParam(35, $data['other2'], PDO::PARAM_STR);
                $stmt ->bindParam(36, $data['total_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(37, $data['trans_date2'], PDO::PARAM_STR);
                
                $stmt ->bindParam(38, $data['holiday3'], PDO::PARAM_STR);
                $stmt ->bindParam(39, $data['fsr3'], PDO::PARAM_STR);
                $stmt ->bindParam(40, $data['tsr_er3'], PDO::PARAM_STR);
                $stmt ->bindParam(41, $data['cust_support3'], PDO::PARAM_STR);
                $stmt ->bindParam(42, $data['job_prep3'], PDO::PARAM_STR);
                $stmt ->bindParam(43, $data['training3'], PDO::PARAM_STR);
                $stmt ->bindParam(44, $data['pto3'], PDO::PARAM_STR);
                $stmt ->bindParam(45, $data['other3'], PDO::PARAM_STR);
                $stmt ->bindParam(46, $data['total_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(47, $data['trans_date3'], PDO::PARAM_STR);
                
                $stmt ->bindParam(48, $data['holiday4'], PDO::PARAM_STR);
                $stmt ->bindParam(49, $data['fsr4'], PDO::PARAM_STR);
                $stmt ->bindParam(50, $data['tsr_er4'], PDO::PARAM_STR);
                $stmt ->bindParam(51, $data['cust_support4'], PDO::PARAM_STR);
                $stmt ->bindParam(52, $data['job_prep4'], PDO::PARAM_STR);
                $stmt ->bindParam(53, $data['training4'], PDO::PARAM_STR);
                $stmt ->bindParam(54, $data['pto4'], PDO::PARAM_STR);
                $stmt ->bindParam(55, $data['other4'], PDO::PARAM_STR);
                $stmt ->bindParam(56, $data['total_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(57, $data['trans_date4'], PDO::PARAM_STR);
                
                $stmt ->bindParam(58, $data['holiday5'], PDO::PARAM_STR);
                $stmt ->bindParam(59, $data['fsr5'], PDO::PARAM_STR);
                $stmt ->bindParam(60, $data['tsr_er5'], PDO::PARAM_STR);
                $stmt ->bindParam(61, $data['cust_support5'], PDO::PARAM_STR);
                $stmt ->bindParam(62, $data['job_prep5'], PDO::PARAM_STR);
                $stmt ->bindParam(63, $data['training5'], PDO::PARAM_STR);
                $stmt ->bindParam(64, $data['pto5'], PDO::PARAM_STR);
                $stmt ->bindParam(65, $data['other5'], PDO::PARAM_STR);
                $stmt ->bindParam(66, $data['total_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(67, $data['trans_date5'], PDO::PARAM_STR);
                
                $stmt ->bindParam(68, $data['holiday6'], PDO::PARAM_STR);
                $stmt ->bindParam(69, $data['fsr6'], PDO::PARAM_STR);
                $stmt ->bindParam(70, $data['tsr_er6'], PDO::PARAM_STR);
                $stmt ->bindParam(71, $data['cust_support6'], PDO::PARAM_STR);
                $stmt ->bindParam(72, $data['job_prep6'], PDO::PARAM_STR);
                $stmt ->bindParam(73, $data['training6'], PDO::PARAM_STR);
                $stmt ->bindParam(74, $data['pto6'], PDO::PARAM_STR);
                $stmt ->bindParam(75, $data['other6'], PDO::PARAM_STR);
                $stmt ->bindParam(76, $data['total_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(77, $data['trans_date6'], PDO::PARAM_STR);
              
                $stmt -> execute();

                $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
                
                return   $row;
            
            }
            catch(PDOException $e)
            {
                return $e;
            }

        }        
    }
    public function create($data, $pumpData, $serialData)
    {
        //takes in timesheet object
        //calls to sp to save the provided data

        //get employee data from custom fields

        $customFields = FieldsHelper::getFields('com_users.user', Factory::getUser(),true);
        $team_name = $this->getValueByFieldName($customFields, "teamname");

        $mngr_code = $this->getValueByFieldName($customFields,"managercode");

        $team_loc = $this->getValueByFieldName($customFields,"teamloc");

        $userId = Factory::getUser() ->id;

        //concat pumps into one field

        $pumpType;
        $serialNum;

        foreach($pumpData as $key => $val)
        {
            $pumpType = $pumpType . '; '.$val;
        }


        //concat serial_nums into one field
        foreach($serialData as $key => $val)
        {
            $serialNum = $serialNum . '; ' . $val;
        }

        //bind the main timesheet data 

        $stmt = $this->inforDb ->prepare(self::CREATE_TIMESHEET_REPORT);
       
        if(!$stmt)
        {
            return false;
        }
        else
        {

            try
            {
                $stmt ->bindParam(1, $team_name, PDO::PARAM_STR);
                $stmt ->bindParam(2, $team_loc, PDO::PARAM_STR);
                $stmt ->bindParam(3, $mngr_code, PDO::PARAM_STR);
                $stmt ->bindParam(4, $userId, PDO::PARAM_STR);
                $stmt ->bindParam(5, $data['job_num'], PDO::PARAM_STR);
                $stmt ->bindParam(6, $data['cust_name'], PDO::PARAM_STR);
                $stmt ->bindParam(7, $data['co_num'], PDO::PARAM_STR);
                $stmt ->bindParam(8, $data['overall_hrs'], PDO::PARAM_STR);
                $stmt ->bindParam(9, $data['address'], PDO::PARAM_STR);
                $stmt ->bindParam(10, $data['site_state'], PDO::PARAM_STR);
                $stmt ->bindParam(11, $data['site_zip'] ,PDO::PARAM_STR);
                $stmt ->bindParam(12, $data['site_city'] ,PDO::PARAM_STR);
                $stmt ->bindParam(13, $data['contact_name'], PDO::PARAM_STR);
                $stmt ->bindParam(14, $data['description'] ,PDO::PARAM_STR);
                $stmt ->bindParam(15, $pumpType, PDO::PARAM_STR);
                $stmt ->bindParam(16, $serialNum, PDO::PARAM_STR);
            
            
                $stmt ->bindParam(17, $data['holiday0'], PDO::PARAM_STR);
                $stmt ->bindParam(18, $data['reg_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(19, $data['ot_hrs0'] , PDO::PARAM_STR);
                $stmt ->bindParam(20, $data['prem_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(21, $data['holdover_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(22, $data['travel_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(23, $data['travelOT_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(24, $data['pto0'], PDO::PARAM_STR);
                $stmt ->bindParam(25, $data['total_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(26, $data['trans_date0'], PDO::PARAM_STR);

                $stmt ->bindParam(27, $data['holiday1'], PDO::PARAM_STR);
                $stmt ->bindParam(28, $data['reg_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(29, $data['ot_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(30, $data['prem_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(31, $data['holdover_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(32, $data['travel_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(33, $data['travelOT_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(34, $data['pto1'], PDO::PARAM_STR);
                $stmt ->bindParam(35, $data['total_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(36, $data['trans_date1'], PDO::PARAM_STR);

                $stmt ->bindParam(37, $data['holiday2'], PDO::PARAM_STR);
                $stmt ->bindParam(38, $data['reg_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(39, $data['ot_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(40, $data['prem_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(41, $data['holdover_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(42, $data['travel_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(43, $data['travelOT_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(44, $data['pto2'], PDO::PARAM_STR);
                $stmt ->bindParam(45, $data['total_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(46, $data['trans_date2'], PDO::PARAM_STR);

                $stmt ->bindParam(47, $data['holiday3'], PDO::PARAM_STR);
                $stmt ->bindParam(48, $data['reg_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(49, $data['ot_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(50, $data['prem_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(51, $data['holdover_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(52, $data['travel_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(53, $data['travelOT_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(54, $data['pto3'], PDO::PARAM_STR);
                $stmt ->bindParam(55, $data['total_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(56, $data['trans_date3'], PDO::PARAM_STR);

                $stmt ->bindParam(57, $data['holiday4'], PDO::PARAM_STR);
                $stmt ->bindParam(58, $data['reg_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(59, $data['ot_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(60, $data['prem_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(61, $data['holdover_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(62, $data['travel_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(63, $data['travelOT_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(64, $data['pto4'], PDO::PARAM_STR);
                $stmt ->bindParam(65, $data['total_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(66, $data['trans_date4'], PDO::PARAM_STR);

                $stmt ->bindParam(67, $data['holiday5'], PDO::PARAM_STR);
                $stmt ->bindParam(68, $data['reg_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(69, $data['ot_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(70, $data['prem_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(71, $data['holdover_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(72, $data['travel_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(73, $data['travelOT_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(74, $data['pto5'], PDO::PARAM_STR);
                $stmt ->bindParam(75, $data['total_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(76, $data['trans_date5'], PDO::PARAM_STR);

                $stmt ->bindParam(77, $data['holiday6'], PDO::PARAM_STR);
                $stmt ->bindParam(78, $data['reg_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(79, $data['ot_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(80, $data['prem_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(81, $data['holdover_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(82, $data['travel_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(83, $data['travelOT_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(84, $data['pto6'], PDO::PARAM_STR);
                $stmt ->bindParam(85, $data['total_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(86, $data['trans_date6'], PDO::PARAM_STR);

                $stmt ->bindParam(87, $data['signature'], PDO::PARAM_STR);
               
                $stmt -> execute();

                $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
                
                return   $row;
            
            }
            catch(PDOException $e)
            {
                return $e;
            }

        }         
    }

    public function save($data,$pumpData, $serialData)
    {
       //update the information for the provided timesheet 
       
       $stmt = $this->inforDb->prepare(self::SAVE_TIMESHEET_REPORT);
       //concat pumps into one field
       $pumpType;
       $serialNum;
       foreach($pumpData as $key => $val)
       {
           $pumpType = $pumpType . '; '.$val;
       }
       //concat serial_nums into one field
       foreach($serialData as $key => $val)
       {
           $serialNum = $serialNum . '; ' . $val;
       }
        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
    
                $stmt ->bindParam(1,$data["timesheetId"], PDO::PARAM_STR);
                $stmt ->bindParam(2,$data["job_num"], PDO::PARAM_STR);
                $stmt ->bindParam(3,$data["cust_name"], PDO::PARAM_STR);
                $stmt ->bindParam(4,$data["address"], PDO::PARAM_STR);
                $stmt ->bindParam(5,$data["site_state"], PDO::PARAM_STR);
                $stmt ->bindParam(6,$data["site_zip"],PDO::PARAM_STR);
                $stmt ->bindParam(7,$data["site_city"],PDO::PARAM_STR);
                $stmt ->bindParam(8,$data["contact_name"],PDO::PARAM_STR);
                $stmt ->bindParam(9,$data["co_num"],PDO::PARAM_STR);
                $stmt ->bindParam(10,$data["overall_hrs"],PDO::PARAM_STR);
                $stmt ->bindParam(11,$data["description"],PDO::PARAM_STR);

                $stmt ->bindParam(12, $pumpType, PDO::PARAM_STR);
                $stmt ->bindParam(13, $serialNum, PDO::PARAM_STR);
             
                $stmt ->bindParam(14, $data['holiday0'], PDO::PARAM_STR);
                $stmt ->bindParam(15, $data['reg_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(16, $data['ot_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(17, $data['prem_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(18, $data['holdover_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(19, $data['travel_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(20, $data['travelOT_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(21, $data['pto0'],PDO::PARAM_STR);
                $stmt ->bindParam(22, $data['total_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(23, $data['trans_date0'], PDO::PARAM_STR);
                
                $stmt ->bindParam(24, $data['holiday1'], PDO::PARAM_STR);
                $stmt ->bindParam(25, $data['reg_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(26, $data['ot_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(27, $data['prem_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(28, $data['holdover_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(29, $data['travel_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(30, $data['travelOT_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(31, $data['pto1'], PDO::PARAM_STR);
                $stmt ->bindParam(32, $data['total_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(33, $data['trans_date1'],PDO::PARAM_STR);
                
                $stmt ->bindParam(34, $data['holiday2'], PDO::PARAM_STR);
                $stmt ->bindParam(35, $data['reg_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(36, $data['ot_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(37, $data['prem_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(38, $data['holdover_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(39, $data['travel_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(40, $data['travelOT_hrs2'], PDO::PARAM_STR); 
                $stmt ->bindParam(41, $data['pto2'], PDO::PARAM_STR);
                $stmt ->bindParam(42, $data['total_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(43, $data['trans_date2'],PDO::PARAM_STR);
                
                $stmt ->bindParam(44, $data['holiday3'], PDO::PARAM_STR);
                $stmt ->bindParam(45, $data['reg_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(46, $data['ot_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(47, $data['prem_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(48, $data['holdover_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(49, $data['travel_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(50, $data['travelOT_hrs3'], PDO::PARAM_STR); 
                $stmt ->bindParam(51, $data['pto3'], PDO::PARAM_STR);
                $stmt ->bindParam(52, $data['total_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(53, $data['trans_date3'], PDO::PARAM_STR);
                
                $stmt ->bindParam(54, $data['holiday4'], PDO::PARAM_STR);
                $stmt ->bindParam(55, $data['reg_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(56, $data['ot_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(57, $data['prem_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(58, $data['holdover_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(59, $data['travel_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(60, $data['travelOT_hrs4'], PDO::PARAM_STR); 
                $stmt ->bindParam(61, $data['pto4'], PDO::PARAM_STR);
                $stmt ->bindParam(62, $data['total_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(63, $data['trans_date4'], PDO::PARAM_STR);
                
                $stmt ->bindParam(64, $data['holiday5'], PDO::PARAM_STR);
                $stmt ->bindParam(65, $data['reg_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(66, $data['ot_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(67, $data['prem_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(68, $data['holdover_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(69, $data['travel_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(70, $data['travelOT_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(71, $data['pto5'], PDO::PARAM_STR);
                $stmt ->bindParam(72, $data['total_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(73, $data['trans_date5'], PDO::PARAM_STR);
                
                $stmt ->bindParam(74, $data['holiday6'], PDO::PARAM_STR);
                $stmt ->bindParam(75, $data['reg_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(76, $data['ot_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(77, $data['prem_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(78, $data['holdover_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(79, $data['travel_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(80, $data['travelOT_hrs6'], PDO::PARAM_STR); 
                $stmt ->bindParam(81, $data['pto6'], PDO::PARAM_STR);
                $stmt ->bindParam(82, $data['total_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(83, $data['trans_date6'], PDO::PARAM_STR);
                
                $stmt ->bindParam(84, $data['signature'], PDO::PARAM_STR);

                $stmt ->execute();

                return true;
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }
      
    }

    public function saveHome($data)
    {
        //update the information for the provided timesheet 
        $stmt = $this->inforDb->prepare(self::SAVE_HOME_TIMESHEET_REPORT);

        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $stmt ->bindParam(1,$data["timesheetId"], PDO::PARAM_STR);
                $stmt ->bindParam(2,$data["job_num"], PDO::PARAM_STR);
                $stmt ->bindParam(3,$data["overall_hrs"],PDO::PARAM_STR);
                $stmt ->bindParam(4,$data["description"],PDO::PARAM_STR);
             
                $stmt ->bindParam(5, $data['holiday0'], PDO::PARAM_STR);
                $stmt ->bindParam(6, $data['fsr0'], PDO::PARAM_STR);
                $stmt ->bindParam(7, $data['tsr_er0'], PDO::PARAM_STR);
                $stmt ->bindParam(8, $data['cust_support0'], PDO::PARAM_STR);
                $stmt ->bindParam(9, $data['job_prep0'], PDO::PARAM_STR);
                $stmt ->bindParam(10, $data['training0'], PDO::PARAM_STR);
                $stmt ->bindParam(11, $data['pto0'], PDO::PARAM_STR);
                $stmt ->bindParam(12, $data['other0'], PDO::PARAM_STR);
                $stmt ->bindParam(13, $data['total_hrs0'], PDO::PARAM_STR);
                $stmt ->bindParam(14, $data['trans_date0'], PDO::PARAM_STR);
                
                $stmt ->bindParam(15, $data['holiday1'], PDO::PARAM_STR);
                $stmt ->bindParam(16, $data['fsr1'], PDO::PARAM_STR);
                $stmt ->bindParam(17, $data['tsr_er1'], PDO::PARAM_STR);
                $stmt ->bindParam(18, $data['cust_support1'], PDO::PARAM_STR);
                $stmt ->bindParam(19, $data['job_prep1'], PDO::PARAM_STR);
                $stmt ->bindParam(20, $data['training1'], PDO::PARAM_STR);
                $stmt ->bindParam(21, $data['pto1'], PDO::PARAM_STR);
                $stmt ->bindParam(22, $data['other1'], PDO::PARAM_STR);
                $stmt ->bindParam(23, $data['total_hrs1'], PDO::PARAM_STR);
                $stmt ->bindParam(24, $data['trans_date1'], PDO::PARAM_STR);
                
                $stmt ->bindParam(25, $data['holiday2'], PDO::PARAM_STR);
                $stmt ->bindParam(26, $data['fsr2'], PDO::PARAM_STR);
                $stmt ->bindParam(27, $data['tsr_er2'], PDO::PARAM_STR);
                $stmt ->bindParam(28, $data['cust_support2'], PDO::PARAM_STR);
                $stmt ->bindParam(29, $data['job_prep2'], PDO::PARAM_STR);
                $stmt ->bindParam(30, $data['training2'], PDO::PARAM_STR);
                $stmt ->bindParam(31, $data['pto2'], PDO::PARAM_STR);
                $stmt ->bindParam(32, $data['other2'], PDO::PARAM_STR);
                $stmt ->bindParam(33, $data['total_hrs2'], PDO::PARAM_STR);
                $stmt ->bindParam(34, $data['trans_date2'], PDO::PARAM_STR);
                
                $stmt ->bindParam(35, $data['holiday3'], PDO::PARAM_STR);
                $stmt ->bindParam(36, $data['fsr3'], PDO::PARAM_STR);
                $stmt ->bindParam(37, $data['tsr_er3'], PDO::PARAM_STR);
                $stmt ->bindParam(38, $data['cust_support3'], PDO::PARAM_STR);
                $stmt ->bindParam(39, $data['job_prep3'], PDO::PARAM_STR);
                $stmt ->bindParam(40, $data['training3'], PDO::PARAM_STR);
                $stmt ->bindParam(41, $data['pto3'], PDO::PARAM_STR);
                $stmt ->bindParam(42, $data['other3'], PDO::PARAM_STR);
                $stmt ->bindParam(43, $data['total_hrs3'], PDO::PARAM_STR);
                $stmt ->bindParam(44, $data['trans_date3'], PDO::PARAM_STR);
                
                $stmt ->bindParam(45, $data['holiday4'], PDO::PARAM_STR);
                $stmt ->bindParam(46, $data['fsr4'], PDO::PARAM_STR);
                $stmt ->bindParam(47, $data['tsr_er4'], PDO::PARAM_STR);
                $stmt ->bindParam(48, $data['cust_support4'], PDO::PARAM_STR);
                $stmt ->bindParam(49, $data['job_prep4'], PDO::PARAM_STR);
                $stmt ->bindParam(50, $data['training4'], PDO::PARAM_STR);
                $stmt ->bindParam(51, $data['pto4'], PDO::PARAM_STR);
                $stmt ->bindParam(52, $data['other4'], PDO::PARAM_STR);
                $stmt ->bindParam(53, $data['total_hrs4'], PDO::PARAM_STR);
                $stmt ->bindParam(54, $data['trans_date4'], PDO::PARAM_STR);
                
                $stmt ->bindParam(55, $data['holiday5'], PDO::PARAM_STR);
                $stmt ->bindParam(56, $data['fsr5'], PDO::PARAM_STR);
                $stmt ->bindParam(57, $data['tsr_er5'], PDO::PARAM_STR);
                $stmt ->bindParam(58, $data['cust_support5'], PDO::PARAM_STR);
                $stmt ->bindParam(59, $data['job_prep5'], PDO::PARAM_STR);
                $stmt ->bindParam(60, $data['training5'], PDO::PARAM_STR);
                $stmt ->bindParam(61, $data['pto5'], PDO::PARAM_STR);
                $stmt ->bindParam(62, $data['other5'], PDO::PARAM_STR);
                $stmt ->bindParam(63, $data['total_hrs5'], PDO::PARAM_STR);
                $stmt ->bindParam(64, $data['trans_date5'], PDO::PARAM_STR);
                
                $stmt ->bindParam(65, $data['holiday6'], PDO::PARAM_STR);
                $stmt ->bindParam(66, $data['fsr6'], PDO::PARAM_STR);
                $stmt ->bindParam(67, $data['tsr_er6'], PDO::PARAM_STR);
                $stmt ->bindParam(68, $data['cust_support6'], PDO::PARAM_STR);
                $stmt ->bindParam(69, $data['job_prep6'], PDO::PARAM_STR);
                $stmt ->bindParam(70, $data['training6'], PDO::PARAM_STR);
                $stmt ->bindParam(71, $data['pto6'], PDO::PARAM_STR);
                $stmt ->bindParam(72, $data['other6'], PDO::PARAM_STR);
                $stmt ->bindParam(73, $data['total_hrs6'], PDO::PARAM_STR);
                $stmt ->bindParam(74, $data['trans_date6'], PDO::PARAM_STR);

                $stmt ->execute();

                if(!$stmt)
                {
                    return false;
                }
                else 
                {
                    return true;
                }
                
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }
    }

    public function submit($timesheetId)
    {
        //takes in a timesheet  
        //calls to sp to update the submit status of all ids to 1
        //calls to sp to notify the manager via email that the timesheets have been submitted
        $status = 1;
       
            $stmt = $this->inforDb ->prepare(self::TIMESHEET_REPORT_SUBMIT);

            if(!$stmt)
            {
                return false;
            }
            else
            {
                try
                {
                    $stmt ->bindParam(1,$timesheetId,PDO::PARAM_STR);
                    $stmt ->bindParam(2,$status,PDO::PARAM_STR);

                    $stmt->execute();
                    return true;
                }
                catch(PDOExceoption $e)
                {
                    return $e;
                }
            }
        
    }


    public function approve($timesheetId)
    {
        
        //Todo: calls to timeposting infor sp to post time
        //Todo: calls to sp to notify the end user via email that the timesheet has been approved
        $approvalStatus = 1;
        $stmt = $this->inforDb ->prepare(self::TIMESHEET_REPORT_APPROVE);
        $userId = Factory::getUser()->id;

        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $stmt ->bindParam(1,$timesheetId,PDO::PARAM_STR);
                $stmt ->bindParam(2,$approvalStatus,PDO::PARAM_STR);
                $stmt ->bindParam(3,$userId, PDO::PARAM_INT);

                $stmt ->execute();

                return true;
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }
    }

    public function deny($timesheetId)
    {
        
        //updates submitted status to 0, sets approval status to 0
        //todo: calls to sp to notify the end user via email that the timesheet has been denied
        $approvalStatus = 0;
        $userId = Factory::getUser() ->id;
        $stmt = $this->inforDb ->prepare(self::TIMESHEET_REPORT_APPROVE);

        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $result = 0;
                $stmt ->bindParam(1,$timesheetId,PDO::PARAM_STR);
                $stmt ->bindParam(2,$approvalStatus,PDO::PARAM_STR);
                $stmt ->bindParam(3,$userId, PDO::PARAM_STR);

                $result = $stmt ->execute();

               if(!$result)
               {
                return false;
               }
               else 
               {
                return true;
               }
               
                
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }

    }

    public function getErroredTimesheets()
    {
        $stmt = $this->inforDb ->prepare(self::TIMESHEET_ERRORS);

        if(!$stmt)
        {
            return false;
        }
        else
        {
            try
            {
                $result = 0;
                $stmt ->bindParam(1,$timesheetId,PDO::PARAM_STR);
                $stmt ->bindParam(2,$approvalStatus,PDO::PARAM_STR);
                $stmt ->bindParam(3,$userId, PDO::PARAM_STR);

                $stmt ->execute();

               if(!$stmt)
               {
                return false;
               }
               else 
               {
                $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
                return $set;
               }                
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }

    }

    public function edit()
    {
        //takes in a timesheet id
        //calls to the db to pull the specific timesheet
        //returns timesheet 
    }

    public function getSig() //need to update this to not be hardcoded
    {
        $query = "Select image from ksb_timesheet_reports where id =?";
        $id = 111;
        $stmt = $this ->inforDb ->prepare($query);

        $stmt ->bindParam(1,$id, PDO::PARAM_INT);
        
        $stmt -> execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row;
    }

    public function delete($timesheetId)
    {
        $stmt = $this->inforDb->prepare(self::TIMESHEET_REPORT_GET);
        $userId = Factory::getUser() ->id;
        $type = 'D';
        $isDetailed = 0;
        $date = null;

        if(!$stmt)
        {
            return false;
        }
        else 
        {
            try
            {
                $stmt ->bindParam(1, $userId, PDO::PARAM_STR);
                $stmt ->bindParam(2, $type, PDO::PARAM_STR);
                $stmt ->bindParam(3, $isDetailed, PDO::PARAM_STR);
                $stmt ->bindParam(4, $timesheetId, PDO::PARAM_STR);
                $stmt ->bindParam(5, $date, PDO::PARAM_STR);

                $stmt ->execute();
                // return true;

                return $userId;
                
            }
            catch(PDOException $e)
            {
                return $e;
            }
        }
    }

    private function getValueByFieldName($fields, $field_name, $rawvalue = 1)
    {
        foreach($fields as $field)
        {
            if($field->name==$field_name)
            {
                if(is_array($field->rawvalue))
                {
                    if($rawvalue)
                    {
                        return $field->rawvalue[0];
                    }
                    else
                    {
                        return $field->value;
                    }
                    
                }
                else
                {
                    if($rawvalue)
                    {
                        return $field->rawvalue;
                    }
                    else
                    {
                        return $field->value;
                    }
                    
                }
                break;

                
            }
        }

    }

    const TIMESHEET_ERRORS = 
    "
        select job, dc.emp_num, stat, errorMessage errorMessage, trans_date
        from ksbsyte9.dbo.dcsfc_mst  dc
        join Joomla_employee_connection jec 
        on ltrim(rtrim(dc.emp_num)) = ltrim(rtrim(jec.emp_num))
        and jec.active = 1
        and jec.joomla_site = 'repairfs'
    ";

    const TIMESHEET_REPORT_GET_PUMPS = 
    "
        Declare @timesheetId int 

        set @timesheetId = ?

        EXECUTE [dbo].[KSB_TIMESHEET_REPORTS_PUMPS]
            @timesheetId
    ";

    const TIMESHEET_REPORT_APPROVE=
    "
        Declare @timesheetId int 
        Declare @approvalStatus tinyint 
        Declare @joomla_user_id int

        set @timesheetId = ?
        set @approvalStatus =?
        set @joomla_user_id =?

        EXECUTE [dbo].[KSB_TIMESHEET_REPORTS_APPROVE]
            @timesheetId
           ,@approvalStatus 
           ,@joomla_user_id
    ";
    const TIMESHEET_REPORT_SUBMIT=
    "
        Declare @timesheetId int
        Declare @submitStatus tinyint

        set @timesheetId = ?
        set @submitStatus =?

        EXECUTE [dbo].[KSB_timesheet_reports_submit]
            @timesheetId
           ,@submitStatus 
    
    ";





    const TIMESHEET_REPORT_GET = 
    " 
        Declare @joomla_user_id nvarchar(4)
        Declare @type nvarchar(2) 
        Declare @detailed_master_timesheet int
        Declare @timesheetId int
        Declare @current_day_week datetime
 

        set @joomla_user_id = ?
        set @type = ?
        set @detailed_master_timesheet = ?
        set @timesheetId = ?
        set @current_day_week = ?
        
        EXECUTE [dbo].[KSB_timesheet_reports_get]
             @joomla_user_id
            ,@type
            ,@detailed_master_timesheet
            ,@timesheetId
            ,@current_day_week
            ";

    // const TIMESHEET_REPORT_GET_ONE = 
    // "
    
    //     Declare @joomla_user_id nvarchar(4)
    //     Declare @type nvarchar(2) 
    //     Declare @timesheetId int
      

    //     set @joomla_user_id = ?
    //     set @type = ?
    //     set @timesheetId = ?

    //     EXECUTE [dbo].[KSB_timesheet_reports_get]
    //         @joomla_user_id
    //         ,@type
    //         ,@timesheetId
    //         ";
    
    const SAVE_TIMESHEET_REPORT =
    "
        EXECUTE [dbo].[KSB_TIMESHEET_REPORTS_SAVE]
         @timesheetId =?
        ,@job_num =?
        ,@cust_name =?
        ,@address =?
        ,@site_state =?
        ,@site_zip =?
        ,@site_city =?
        ,@contact_name =?
        ,@co_num =?
        ,@overall_hrs =?
        ,@description =?

        ,@pump_type =?
        ,@serial_num =?
        ,@holiday0 =?
        ,@reg_hrs0 =?
        ,@ot_hrs0 =?
        ,@prem_hrs0 =?
        ,@holdover_hrs0 =?
        ,@travel_hrs0 =?
        ,@travelOT_hrs0 =?
        ,@pto0=?
        ,@total_hrs0 =?

        ,@date0 =?
        ,@holiday1 =?
        ,@reg_hrs1 =?
        ,@ot_hrs1 =?
        ,@prem_hrs1 =?
        ,@holdover_hrs1 =?
        ,@travel_hrs1 =?
        ,@travelOT_hrs1 =?
        ,@pto1=?
        ,@total_hrs1 =?
        ,@date1 =?

        ,@holiday2 =?
        ,@reg_hrs2 =?
        ,@ot_hrs2 =?
        ,@prem_hrs2 =?
        ,@holdover_hrs2 =?
        ,@travel_hrs2 =?
        ,@travelOT_hrs2 =?
        ,@pto2=?
        ,@total_hrs2 =?
        ,@date2 =?

        ,@holiday3 =?
        ,@reg_hrs3 =?
        ,@ot_hrs3 =?
        ,@prem_hrs3 =?
        ,@holdover_hrs3 =?
        ,@travel_hrs3 =?
        ,@travelOT_hrs3 =?
        ,@pto3=?
        ,@total_hrs3 =?
        ,@date3 =?

        ,@holiday4 =?
        ,@reg_hrs4 =?
        ,@ot_hrs4 =?
        ,@prem_hrs4 =?
        ,@holdover_hrs4 =?
        ,@travel_hrs4 =?
        ,@travelOT_hrs4 =?
        ,@pto4=?
        ,@total_hrs4 =?
        ,@date4 =?

        ,@holiday5 =?
        ,@reg_hrs5 =?
        ,@ot_hrs5 =?
        ,@prem_hrs5 =?
        ,@holdover_hrs5 =?
        ,@travel_hrs5 =?
        ,@travelOT_hrs5 =?
        ,@pto5=?
        ,@total_hrs5 =?
        ,@date5 =?

        ,@holiday6 =?
        ,@reg_hrs6 =?
        ,@ot_hrs6 =?
        ,@prem_hrs6 =?
        ,@holdover_hrs6 =?
        ,@travel_hrs6 =?
        ,@travelOT_hrs6 =?
        ,@pto6=?
        ,@total_hrs6 =?
        ,@date6 =?
        ,@image =?
    ";
    const SAVE_HOME_TIMESHEET_REPORT = 
    "   
        EXECUTE [dbo].[KSB_timesheet_reports_save_home] 
             @timesheetId =?
            ,@job_num =?
            ,@overall_hrs =?
            ,@description =?

            ,@holiday0 =?
            ,@fsr0 =?
            ,@tsr_er0 =?
            ,@cust_support0 =?
            ,@job_prep0 =?
            ,@training0 =?
            ,@pto0 =?
            ,@other0 =?
            ,@total_hrs0 =?
            ,@date0 =?

            ,@holiday1=?
            ,@fsr1 =?
            ,@tsr_er1 =?
            ,@cust_support1 =?
            ,@job_prep1 =?
            ,@training1 =?
            ,@pto1 =?
            ,@other1 =?
            ,@total_hrs1 =?
            ,@date1 =?

            ,@holiday2=?
            ,@fsr2 =?
            ,@tsr_er2 =?
            ,@cust_support2 =?
            ,@job_prep2 =? 
            ,@training2 =?
            ,@pto2 =?
            ,@other2 =?
            ,@total_hrs2 =?
            ,@date2 =?

            ,@holiday3=?
            ,@fsr3 =?
            ,@tsr_er3 =?
            ,@cust_support3 =?
            ,@job_prep3 =?
            ,@training3 =?
            ,@pto3 =?
            ,@other3 =?
            ,@total_hrs3 =?
            ,@date3 =?

            ,@holiday4=?
            ,@fsr4 =?
            ,@tsr_er4 =?
            ,@cust_support4 =? 
            ,@job_prep4 =?
            ,@training4 =?
            ,@pto4 =?
            ,@other4 =?
            ,@total_hrs4 =?
            ,@date4 =?

            ,@holiday5=?
            ,@fsr5 =?
            ,@tsr_er5 =?
            ,@cust_support5 =?
            ,@job_prep5 =?
            ,@training5 =?
            ,@pto5 =?
            ,@other5 =?
            ,@total_hrs5 =?
            ,@date5 =?

            ,@holiday6=?
            ,@fsr6 =?
            ,@tsr_er6 =?
            ,@cust_support6 =?
            ,@job_prep6 =?
            ,@training6 =?
            ,@pto6 =?
            ,@other6 =?
            ,@total_hrs6 =?
            ,@date6 =?
    ";

    const CREATE_TIMESHEET_REPORT = 
        "
      
        EXECUTE [dbo].[KSB_timesheet_reports_create] 
           @team_name =?
          ,@team_loc =?
          ,@mngr_code =?
          ,@joomla_user_id =?
          ,@job_num =?
          ,@cust_name =?
          ,@co_num = ?
          ,@overall_hrs =?
          ,@address = ?
          ,@site_state =?
          ,@site_zip=?
          ,@site_city=?
          ,@contact_name=?
          ,@description=?
          ,@pump_type =?
          ,@serial_num =?
          ,@holiday0 =?
          ,@reg_hrs0 =?
          ,@ot_hrs0 =?
          ,@prem_hrs0 =?
          ,@holdover_hrs0 = ?
          ,@travel_hrs0 = ?
          ,@travelOT_hrs0 = ?
          ,@pto0 = ?
          ,@total_hrs0 =?
          ,@date0 =?
          ,@holiday1 =?
          ,@reg_hrs1 =?
          ,@ot_hrs1 =?
          ,@prem_hrs1 =?
          ,@holdover_hrs1 = ?
          ,@travel_hrs1 = ?
          ,@travelOT_hrs1 = ?
          ,@pto1=?
          ,@total_hrs1 =?
          ,@date1 =?
          ,@holiday2 =?
          ,@reg_hrs2 =?
          ,@ot_hrs2 =?
          ,@prem_hrs2 =?
          ,@holdover_hrs2 = ?
          ,@travel_hrs2 = ?
          ,@travelOT_hrs2 = ?
          ,@pto2=?
          ,@total_hrs2 =?
          ,@date2 =?
          ,@holiday3 =?
          ,@reg_hrs3 =?
          ,@ot_hrs3 =?
          ,@prem_hrs3 =?
          ,@holdover_hrs3 = ?
          ,@travel_hrs3 = ?
          ,@travelOT_hrs3 = ?
          ,@pto3=?
          ,@total_hrs3 =?
          ,@date3 =?
          ,@holiday4 =?
          ,@reg_hrs4 =?
          ,@ot_hrs4 =?
          ,@prem_hrs4 =?
          ,@holdover_hrs4 = ?
          ,@travel_hrs4 = ?
          ,@travelOT_hrs4 = ?
          ,@pto4=?
          ,@total_hrs4 =?
          ,@date4 =?
          ,@holiday5 =?
          ,@reg_hrs5 =?
          ,@ot_hrs5 =?
          ,@prem_hrs5 =?
          ,@holdover_hrs5 = ?
          ,@travel_hrs5 = ?
          ,@travelOT_hrs5 = ?
          ,@pto5=?
          ,@total_hrs5 =?
          ,@date5 =?
          ,@holiday6 =?
          ,@reg_hrs6 =?
          ,@ot_hrs6 =?
          ,@prem_hrs6 =?
          ,@holdover_hrs6 = ?
          ,@travel_hrs6 = ?
          ,@travelOT_hrs6 = ?
          ,@pto6=?
          ,@total_hrs6 =?
          ,@date6 =?
          ,@image = ?
        ";

        const CREATE_TIMESHEET_HOME_REPORT= 
        "
            EXECUTE [dbo].[ksb_timesheet_reports_create_home]
                @team_name =?
                ,@team_loc =?
                ,@mngr_code =?
                ,@joomla_user_id =?
                ,@job_num =?
                ,@overall_hrs =?
                ,@description=?
        
                ,@holiday0 = ?
                ,@fsr0 =?
                ,@tsr_er0 =?
                ,@cust_support0 =?
                ,@job_prep0 =?
                ,@training0 = ?
                ,@pto0 = ?
                ,@other0 = ?
                ,@total_hrs0 =?
                ,@date0 =?
                
                ,@holiday1 = ?
                ,@fsr1 =?
                ,@tsr_er1 =?
                ,@cust_support1 =?
                ,@job_prep1 =?
                ,@training1 = ?
                ,@pto1 = ?
                ,@other1 = ?
                ,@total_hrs1 =?
                ,@date1 =?

                ,@holiday2 =?
                ,@fsr2 =?
                ,@tsr_er2 =?
                ,@cust_support2 =?
                ,@job_prep2 =?
                ,@training2 = ?
                ,@pto2 = ?
                ,@other2 = ?
                ,@total_hrs2 =?
                ,@date2 =?

                ,@holiday3=?
                ,@fsr3 =?
                ,@tsr_er3 =?
                ,@cust_support3 =?
                ,@job_prep3 =?
                ,@training3 = ?
                ,@pto3 = ?
                ,@other3 = ?
                ,@total_hrs3 =?
                ,@date3 =?

                ,@holiday4=?
                ,@fsr4 =?
                ,@tsr_er4 =?
                ,@cust_support4 =?
                ,@job_prep4 =?
                ,@training4 = ?
                ,@pto4 = ?
                ,@other4 = ?
                ,@total_hrs4 =?
                ,@date4 =?

                ,@holiday5=?
                ,@fsr5 =?
                ,@tsr_er5 =?
                ,@cust_support5 =?
                ,@job_prep5 =?
                ,@training5 = ?
                ,@pto5 = ?
                ,@other5 = ?
                ,@total_hrs5 =?
                ,@date5 =?

                ,@holiday6=?
                ,@fsr6 =?
                ,@tsr_er6 =?
                ,@cust_support6 =?
                ,@job_prep6 =?
                ,@training6 = ?
                ,@pto6 = ?
                ,@other6 = ?
                ,@total_hrs6 =?
                ,@date6 =?
        ";
}