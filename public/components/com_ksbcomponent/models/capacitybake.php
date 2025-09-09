<?php 

 use Joomla\CMS\MVC\Model\BaseDatabaseModel ;

defined('_JEXEC') or die('Restricted access');

class KsbComponentModelCapacityBake extends BaseDatabaseModel 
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


    public function getCapacity()
    {

        $stmt = $this ->inforDb -> prepare(self::CAPACITY_SQL);
        $stmt -> execute();
        $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
        return $set;
    }

    //Todo: setup functionality in interface that takes in the query, calendar,
    public function ScheduleJobs($location)
    {
        //if jobs to schedule 
            //run scheduler 
        //else return
        $stmt = $this ->inforDb -> prepare(self::SCHEDULE_JOBS_SQL);
        $stmt -> execute();
        $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);

        if(count($set) == 0 || empty($set))
        {
            return;
        }
        else
        {   //need to setup the dataobj for each element in the $set
            //check if it is a series
      
                
                return $this -> scheduleEvent($set);
               
            
        }
       
    }

  
    private function scheduleEvent($data_obj)
    {       
        $successArrayList =array();
             
       if($data_obj)
       {        
        for( $i = 0; $i < count($data_obj); $i++)
        {
                $isSeries = $data_obj[$i]['series'];
                $co_num = $data_obj[$i]['co_num'];
                $co_line = $data_obj[$i]['co_line'];
               

                $baseEvent = $this ->BuildEvent($data_obj[$i]);
                
                if(!$isSeries)
                {
                    $success = $this ->mysqlDb ->insertObject('repairfs_dpcalendar_events', $baseEvent);
                    $successArray = array('co_num' => $co_num, 'co_line'=> $co_line, 'scheduled'=> 1);
                    array_push($successArrayList, $successArray);
                }
                else
                {
                    $count = $data_obj[$i]['tot_num_working_days'] + 1;
                    $success = $this ->mysqlDb ->insertObject('repairfs_dpcalendar_events', $baseEvent, 'id');
                    $id = $baseEvent -> id;
                    $isLastEvent = 0;

                    for($j = 0; $j<$count; $j++)
                    {
                        if($j == $count -1)
                        {
                            $isLastEvent = 1;
                        }
                        $identifiers = (object) array('co_num' => $co_num, 'co_line' => $co_line, 'id' => $id, 'eventCounter' => $j+1, 'isLastEvent' => $isLastEvent, 'cat_id' => $this ->catId);
                        $eventSeries = $this ->CreateSeriesEvent($baseEvent, $identifiers);
                        $this ->mysqlDb ->insertObject('repairfs_dpcalendar_events', $eventSeries);
                        
                    }

                    $successArray = array('co_num' => $co_num, 'co_line'=> $co_line, 'scheduled'=> 1);
                    array_push($successArrayList, $successArray);
                }

       }
          
        //update ssms db 
  
        $this ->UpdateJobSchedule($successArrayList);
         
       }
       return $successArrayList;
    //    else
    //    {
    //         return (object) array('msg' => 'Unable to schedule event');
    //    }
    //         }
    //         return (object) array('msg' => 'Invalid data. Unable to Schedule event');
            //return $data_obj;
            
    }

    private function CreateSeriesEvent($baseEvent, $identifiers)
    {
        

        //update fields on Series Event
        $co_num = $identifiers ->co_num;
        $co_line = $identifiers ->co_line;
        $eventCounter = $identifiers -> eventCounter;
        $alias = "$co_num-$co_line-10$eventCounter";
        $start_date = date_create($baseEvent -> start_date);
        $dateCounter = $eventCounter -1 . "day";
        $recurrence_id = date_format(date_add($start_date, date_interval_create_from_date_string($dateCounter)),'Ymd'). "T160000Z";
        $end_date;

        if($identifiers -> isLastEvent == 1)
        {
            $end_date = $baseEvent -> end_date;
        }
        else
        {
            $endStartDate = date_create($baseEvent ->start_date);
            date_modify($endStartDate,"16:00:00.000");
            $end_date = date_format($endStartDate, 'Y-m-d H:i:s');
        }
        
        $seriesEvent = (object) array('catid'=>$this->catid, 'uid' => $baseEvent ->uid, 'original_id' => $identifiers ->id, 'title' => $baseEvent -> title, 'alias' => $alias,
        'start_date' =>date_format($start_date, 'Y-m-d H:i:s'), 'end_date' => $end_date, 'show_end_time' => 1, 'color' => $baseEvent ->color,'recurrence_id' => $recurrence_id,'state'=>1 
        ,'capacity'=>0, 'max_tickets'=>0, 'created_by' => 594);
        //'earlybird'=>self::EARLYBIRD,'user_discount'=>self::USER_DISCOUNT,'params'=>self::PARAMS, 'created_by'=>594, 'metadata' => self::METADATA);

        return $seriesEvent;

        

    }

    private function BuildEvent($data_obj)
    {
        

        $co_num = $data_obj['co_num'];
        $co_line = $data_obj['co_line'];
        $uid = $data_obj['uid'];
        $end_date = $data_obj['end_date'];
        $start_date = $data_obj['start_date'];
        $rrule = $data_obj['rrule']; 
        $original_id = $data_obj['original_id']; 
        $division = $data_obj['division'];
        $title = "Job #: $co_num Job Line #: $co_line";
        $alias = "$co_num-$co_line-100"; //always 100 for first event
        $color = $data_obj['color'];
        $description = "<h2 style='color: #$color'>Division: $division </h2>";
        
        $baseEvent= (object) array('id'=>0,'catid'=>$this ->catId, 'uid' => $uid, 'original_id' => $original_id, 'rrule' => $rrule, 'title' => $title, 'alias' => $alias, 
        'start_date' =>$start_date, 'end_date' => $end_date, 'show_end_time' => 1, 'color' => $color, 'description' => $description, 'state'=>1
        ,'capacity'=>0, 'max_tickets'=>0, 'created_by' =>594);
        //,'earlybird'=>self::EARLYBIRD,'user_discount'=>self::USER_DISCOUNT,'params'=>self::PARAMS, 'created_by'=>594, 'metadata' => self::METADATA);

        return $baseEvent;
    }

    private function UpdateJobSchedule($successArray)
    {
        $stmt = $this ->inforDb -> prepare(self::CAPACITY_UPDATE_JOB_SQL);
      

        if(!$stmt)
        {
            return false;
        }
        else
        {
            
            for($i = 0; $i<count($successArray); $i++)
            {
                $loc = "bake";

                $stmt ->bindParam(1,$successArray[$i]['co_num'],PDO::PARAM_STR);
                $stmt ->bindParam(2,$successArray[$i]['co_line'], PDO::PARAM_STR);
                $stmt ->bindParam(3,$successArray[$i]['scheduled'], PDO::PARAM_STR);
                $stmt ->bindParam(4,$loc, PDO::PARAM_STR);
                $stmt -> execute();
        
                
            }

            return true;

    }
}


      
    const CAPACITY_SQL =    "select ltrim(rtriM(co_num))co_num, co_line, line_stat, cust_name, isnull(convert(nvarchar(10),due_date,101),'')due_date, act_hours_formatted, planned_hours_formatted, time_needed_formatted, 
        scheduled, uf_sales_category, division,pump_manu,pump_model,pump_type, cim_item,description,value,cust_po, cust_po_rcvd, parts_rcvd_date, takenby_createdby,division
        from ksb_bake_service_center ORDER BY
        (
        CASE
        WHEN line_stat='In Progress' THEN 0
        ELSE 1
        END), due_date";


    const CAPACITY_BY_KEY_SQL = "select ltrim(rtriM(co_num))co_num, co_line, line_stat, cust_name, isnull(convert(nvarchar(10),due_date,101),'')due_date from ksb_bake_service_center where ltrim(rtrim(co_num)) = ? and ltrim(rtrim(co_line)) = ?";
    

   
    const SCHEDULE_JOBS_SQL = "select  ltrim(rtriM(co_num)) co_num, co_line, series, uid, tot_num_working_days, original_id, rrule, start_date, end_date, color, due_date,division, alert_passed_date
                               from readyToScheduleJobs where loc = 'bake' order by co_num";


   // Schedule jobs marked complete 
    // const SCHEDULE_JOBS_SQL = "select ltrim(rtriM(co_num)) co_num, co_line, 0 series, newId() uid, 0 tot_num_working_days, 
    // 0 original_id, null rrule, due_date as start_date, due_date as end_date, 
    // case 
    //     when division is NULL then 'ff20eb'
    //     when ltrim(rtrim(division)) = 'ENERGY' then '5dda0b'
    //     when ltrim(rtrim(division)) = 'INDUSTRY' then 'db5b0e'
    //     when ltrim(rtrim(division)) = 'SUPREMESERV' then '3339e5'
    //     when ltrim(rtrim(division)) = 'WATER & WASTEWATER' then '988fea'
    //     else 'aa43e4'
    // end color, due_date,division,  0 alert_passed_date
    //     from ksb_bake_service_center
    //     where line_stat = 'Complete'
    //     order by co_num";

   
    


    const CAPACITY_UPDATE_JOB_SQL = "
    insert into shop_capacity_calendar(co_num, co_line, scheduled, loc) 
    values(?,?,?,?) ";
    

    //dp calendar constants 

    // const IMAGES = '{"image_intro":"","image_intro_alt":"","image_intro_caption":"","image_full":"","image_full_alt":"","image_full_caption":""}';
    // const EARLYBIRD = '{"value":[],"type":[],"date":[],"label":[],"description":[]}';
    // const USER_DISCOUNT = '{"value":[],"type":[],"date":[],"label":[],"description":[],"discount_groups":[]}';
    // const PARAMS = '{"event_date_format":"","event_time_format":"","event_show_calendar":"","event_show_date":"",
    //         "event_show_location":"","event_show_url":"","event_show_author":"","event_show_hosts":"",
    //         "event_show_booking_form":"","event_show_bookings":"","event_show_price":"","event_show_capacity":"",
    //         "event_show_capacity_used":"","event_show_series":"","event_show_tickets":"","event_show_print":"",
    //         "event_show_mail":"","event_show_copy":"","event_show_map":"","event_map_zoom":"","event_map_lat":"",
    //         "event_map_long":"","event_count_clicks":"",
    //         "event_show_page_heading":"","event_prefix_meta_description":""}';
    // const METADATA = '{"metakey":"","metadesc":"","robots":"","rights":""}';
        }

       

  
