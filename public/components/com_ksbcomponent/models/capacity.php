<?php 

 use Joomla\CMS\Factory;
 use Joomla\CMS\MVC\Model\BaseDatabaseModel ;

defined('_JEXEC') or die('Restricted access');

class KsbComponentModelCapacity extends BaseDatabaseModel 
{

    private $inforDb;
    private $mysqlDb;
    // // private $catId = 10;

    // public function __construct($config = array(), \Joomla\CMS\MVC\Factory\MVCFactoryInterface $factory = null)
    // {
    //     parent::__construct($config,$factory);
    //     $option = array(); //prevent problems

    //     $this->mysqlDb = Factory::getDbo();
    //     $this->inforDb = Factory::getContainer()->get('InforPdo');
    // }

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
        // $option['prefix'] = 'ax1xd_';             // Database prefix (may be empty)
        $option['prefix'] = 'repairfs_';
        
        
        $this-> mysqlDb = JDatabaseDriver::getInstance($option);

        $Infor_PDO_dsn = "sqlsrv:Server=ksbusa-sql01.ksbusa.com;Database=ksbsyte9";
        $Infor_PDO_username = "KsbIncLive";
        $Infor_PDO_password = "4415PPLive";
        $this->inforDb = new PDO($Infor_PDO_dsn, $Infor_PDO_username, $Infor_PDO_password);
    }


    public function getCapacity($location)
    {

        $stmt = $this ->inforDb -> prepare(self::CAPACITY_SQL);
        $stmt ->bindParam(1,$location, PDO::PARAM_STR);
        $stmt -> execute();
        $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
        return $set;
    }

    
    public function getCapacityFieldService($location,$range)
    {

        $stmt = $this ->inforDb -> prepare(self::CAPACITY_FIELD_SERVICE);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt ->bindParam(1, $range, PDO::PARAM_STR);
            //stmt ->bindParam(2, $location, PDO::PARAM_STR);
            $stmt -> execute();
            $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
       
    }

    public function getChartOfficeUt($range)
    {
        $data = $this->getOfficeUtFieldService('RICH',$range, 1);
        return $data;
    }

    public function getOfficeUtFieldService($location,$range, $isChart = 0)
    {
        $stmt = $this -> inforDb -> prepare(self::OFFICE_UT_SQL);
        if(!$stmt)
        {
            return false;
        }
        else 
        {
            $stmt ->bindParam(1, $range, PDO::PARAM_STR);
            $stmt ->bindParam(2, $isChart, PDO::PARAM_STR);
            $stmt -> execute();
            $set = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
    }

    public function getChartBillableUt($range)
    {
        $data = $this-> getBillableUtFieldservice('RICH',$range, 1);
        return $data;
    }
    public function getBillableUtFieldservice($location,$range, $isChart = 0) 
    {
        $stmt = $this -> inforDb -> prepare(self::BILLABLE_UT_SQL);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt ->bindParam(1, $range, PDO::PARAM_STR);
            $stmt ->bindParam(2, $isChart, PDO::PARAM_STR);
            $stmt -> execute();
            $set = $stmt -> fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
    }

    public function getChartKpi()
    {
        $data = $this->getKpi(0,0,1);

        //manipulate data to the correct format then return 
        foreach($data as &$sub_array)
        {
            unset($sub_array["name"]); //remove the name column of the array
            $sub_array = array_values($sub_array); //set the array to be index based
        }
         

        return $data;
    }

    public function getKpi($isTotalsOnly, $isSummary, $isChart)
    {
        $stmt = $this->inforDb -> prepare(self::KPI);
        if(!$stmt)
        {
            return false;
        }
        else 
        {
            $stmt ->bindParam(1, $isTotalsOnly, PDO::PARAM_STR);
            $stmt ->bindParam(2, $isSummary, PDO::PARAM_STR);
            $stmt ->bindParam(3, $isChart, PDO::PARAM_STR);
            $stmt -> execute();
            $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
    }

    public function getDashboardFiltered($type, $isFilteredOnCode)
    {
        if($type=="www")
        {
            $type='W&WW';
        }

        if($type=="intcost")
        {
            $type='int cost';
        }

        if($isFilteredOnCode == 1)
        {
            $stmt = $this->inforDb->prepare(self::FILTERED_DASHBOARD_CODE);
        }
        else
        {
            $stmt = $this->inforDb ->prepare(self::FILTERED_DASHBOARD);
        }

        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt ->bindParam(1,$type, PDO::PARAM_STR);
            $stmt ->execute();
            $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
    }

    public function getOfficeDashboardFiltered()
    {
        $stmt = $this->inforDb->prepare(self::OFFICE_DASHBOARD);

        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt ->execute();
            $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }

    }

    public function getProfitData($type, $isFilteredOnCode)
    {
        if($type=="www")
        {
            $type="W&WW";
        }

        if($type=="intcost")
        {
            $type="int cost";
        }

        if($isFilteredOnCode == 1)
        {
            $stmt = $this->inforDb->prepare(self::PROFIT_DASHBOARD_CODE);
        }
        else
        {
            $stmt = $this->inforDb ->prepare(self::PROFIT_DASHBOARD);
        }

        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt ->bindParam(1, $type, PDO::PARAM_STR);
            $stmt ->execute();
            $set = $stmt ->fetch(PDO::FETCH_ASSOC);
            return $set;
        }
    }

    public function getChartData($type, $isFilteredOnCode)
    {
        if($type=="www")
        {
            $type="W&WW";
        }

        if($type=="intcost")
        {
            $type="int cost";
        }

        if($isFilteredOnCode == 1)
        {
            $stmt = $this->inforDb->prepare(self::CHART_DASHBOARD_CODE);
        }
        else
        {
            $stmt = $this->inforDb ->prepare(self::CHART_DASHBOARD);
        }

        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt ->bindParam(1, $type, PDO::PARAM_STR);
            $stmt ->execute();
            $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);

            $total_filtered_prof = 0;
            $total = 0;
            foreach($set as $key => $val)
            { 
                $total_filtered_prof += $val['tot_prof_filtered'];
                $total += $val['tot_prof'];        
            }
            $result = array("tot_prof_filtered" => $total_filtered_prof, "tot_prof" => $total);
            return $result;
        }
    }

    public function getDefaultDashboard($type)
    {
        $stmt = $this->inforDb -> prepare(self::DEFAULT_DASHBOARD);
        if(!$stmt)
        {
            return false;
        }
        else 
        {
            $stmt ->bindParam(1, $type, PDO::PARAM_STR);
            $stmt -> execute();
            $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
    }

    public function ScheduleJobs($location, $catId, $isFieldService)
    {
        //if jobs to schedule 
            //run scheduler 
        //else return
        $stmt = $this ->inforDb -> prepare(self::SCHEDULE_JOBS_SQL);
        $stmt -> bindParam(1, $location, PDO::PARAM_STR);
        $stmt -> bindParam(2, $isFieldService, PDO::PARAM_STR);
        $stmt -> execute();
        $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);

        if(count($set) == 0 || empty($set))
        {
            return;
        }
        else
        {   //need to setup the dataobj for each element in the $set
            //check if it is a series
      
                
                return $this -> scheduleEvent($set, $catId);
               
            
        }
       
    }
  
    private function scheduleEvent($data_obj, $catId)
    {       
        $successArrayList =array();
             
       if($data_obj)
       {        
        for( $i = 0; $i < count($data_obj); $i++)
        {
                $isSeries = $data_obj[$i]['series'];
                $co_num = $data_obj[$i]['co_num'];
                $co_line = $data_obj[$i]['co_line'];
               

                $baseEvent = $this ->BuildEvent($data_obj[$i], $catId);
                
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
                        $identifiers = (object) array('co_num' => $co_num, 'co_line' => $co_line, 'id' => $id, 'eventCounter' => $j+1, 'isLastEvent' => $isLastEvent, 'cat_id' => $catId);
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
        $catId = $identifiers -> cat_id;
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
        
        $seriesEvent = (object) array('catid'=>$catId, 'uid' => $baseEvent ->uid, 'original_id' => $identifiers ->id, 'title' => $baseEvent -> title, 'alias' => $alias,
        'start_date' =>date_format($start_date, 'Y-m-d H:i:s'), 'end_date' => $end_date, 'show_end_time' => 1, 'color' => $baseEvent ->color,'recurrence_id' => $recurrence_id,'state'=>1//'images'=>self::IMAGES
        ,'capacity'=>0, 'max_tickets'=>0, 'created_by' => 594);
        //'earlybird'=>self::EARLYBIRD,'user_discount'=>self::USER_DISCOUNT,'params'=>self::PARAMS, 'created_by'=>594, 'metadata' => self::METADATA);

        return $seriesEvent;

        

    }

    private function BuildEvent($data_obj, $catId)
    {


        $co_num = $data_obj['co_num'];
        $co_line = $data_obj['co_line'];
        $job = $data_obj['job'];
        $fse = $data_obj['fse'];
        $uid = $data_obj['uid'];
        $end_date = $data_obj['end_date'];
        $start_date = $data_obj['start_date'];
        $rrule = $data_obj['rrule']; 
        $original_id = $data_obj['original_id']; 
        $division;
        $color;
        $title;
        $description;
        if($catId == 12)
        {
            $division = $data_obj['division_fs'];
            $color = $data_obj['color_fs'];
            $title = "FSE: $fse Job #: $job ";
            $description = "<h2 style='color: #$color'>Division: $division </h2>";
        }
        else 
        {
            $division = $data_obj['division'];
            $color = $data_obj['color'];
            $title = "Job #: $co_num Job Line #: $co_line";
            $description = "<h2 style='color: #$color'>Division: $division </h2>";
        }
        
        $alias = "$co_num-$co_line-100"; //always 100 for first event
        
        
        
        $baseEvent= (object) array('id'=>0,'catid'=>$catId, 'uid' => $uid, 'original_id' => $original_id, 'rrule' => $rrule, 'title' => $title, 'alias' => $alias, 
        'start_date' =>$start_date, 'end_date' => $end_date, 'show_end_time' => 1, 'color' => $color, 'description' => $description, 'state'=>1//,'images'=>self::IMAGES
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
                $loc = "Richmond";

                $showing_in_cal = 1;

                $stmt ->bindParam(1,$successArray[$i]['co_num'],PDO::PARAM_STR);
                $stmt ->bindParam(2,$successArray[$i]['co_line'], PDO::PARAM_STR);
                $stmt ->bindParam(3,$successArray[$i]['scheduled'], PDO::PARAM_STR);
                $stmt ->bindParam(4,$loc, PDO::PARAM_STR);
                $stmt ->bindParam(5,$showing_in_cal, PDO::PARAM_STR);
                $stmt -> execute();
        
                
            }

            return true;

    }
    }

    public function removeCompletedJobs($location)
    {
        if($location === 'Richmond') 
        {
            $catId = 10;
        }
        else if ($location === 'Bake')
        {
            $catId = 11;
        }
        else 
        {
            $catId = null;
        }

        //get list of jobs to remove from calendar
        $jobs = $this->getCompletedJobs($location);

        //iterate through list of jobs, set value and make call to db 
        foreach($jobs as $key => $val)
        {
            $query = $this->mysqlDb -> getQuery(true);
            //fields to update
            $fields = array(
                $this->mysqlDb->quoteName('state') . ' =' . $val['state']
            );

            $conditions = array(
                $this->mysqlDb->quoteName('alias') . ' like ' . $this->mysqlDb->quote($val['alias']) , 
                $this->mysqlDb->quoteName('catId') . ' = '. $catId
            );
    
            $query -> update($this->mysqlDb->quoteName('repairfs_dpcalendar_events'))->set($fields)->where($conditions);
    
            $this->mysqlDb -> setQuery($query);

            //make a call to mysql db to update the state of the jobs supplied 
            $result = $this->mysqlDb->execute();

            //modify the jobs array to add a record to determine if the update was sucessful using the result 
            $jobs[$key]['success'] = $result;

        }
        
        //call to method to update sql database with results of records updated
        $table = $this->updateCompletedJobs($jobs);
        return $table;    
    }

    private function updateCompletedJobs($jobs)
    {
        try{
            $stmt = $this->inforDb ->prepare(self::UPDATE_COMPLETED_JOBS);
            if(!$stmt)
            {
                return false;
            }
            else
            {
                $table = array();
                foreach($jobs as $key => $val)
                {
                    $tempData = array('loc' => $val['loc'],'co_num' => $val['co_num'], 'co_line' => $val['co_line'], 'updatedsuccessfully' =>$val['success']);
                    array_push($table, $tempData);
                }

                $serializedTable = json_encode($table);
                $stmt ->bindParam(1, $serializedTable, PDO::PARAM_STR);
                $stmt ->execute();
                return $serializedTable;
            }
        } 
        catch(PDOException $e)
        {
            return $e;
        }
    }

    private function getCompletedJobs($location)
    {
        $stmt = $this->inforDb -> prepare(self::COMPLETED_JOBS);
        if(!$stmt)
        {
            return false;
        }
        else 
        {
            $stmt ->bindParam(1, $location, PDO::PARAM_STR);
            $stmt -> execute();
            $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }      
    }

    const UPDATE_COMPLETED_JOBS = "EXEC [dbo].[SC_UpdateCompletedJobs] @updatedEvents = ?";
    const COMPLETED_JOBS = "EXEC [dbo].[SC_GetCompletedJobs] @location =?";
    const REPAIR_PROPOSAL_SUBMIT_SQL = "insert into ksb_repairfsproposallog(
            job_num, cust_name, salesman, units, manufacturer, pump_model, api_type, work_desc, dci_quote_date,
            hours_quoted, dci_quote_value, cust_po, cust_po_date, pump_rcvd_date, dci_start_date, dci_report_complete_date, repair_quote_date, repair_hours_quoted,
            repair_quote_value, up_cust_po_date, up_cust_po, requistion_date, issued_date, availability_date, parts_rcvd_date,
            repair_start_date, due_date, close_date, notes)
            values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    
    const CAPACITY_SQL =   "EXECUTE [dbo].[GetCapacity] @location = ?";
    // "select ltrim(rtriM(co_num))co_num, co_line, line_stat, cust_name, isnull(convert(nvarchar(10),due_date,121),'')due_date, act_hours_formatted, planned_hours_formatted, time_needed_formatted, 
    //     scheduled, uf_sales_category, division,pump_manu,pump_model,pump_type, cim_item,description,value,cust_po, cust_po_rcvd, parts_rcvd_date, takenby_createdby,division
    //     from ksb_repairfsproposallog where year(due_date) >= year(getdate()) ORDER BY
    //     (
    //     CASE
    //     WHEN line_stat='In Progress' THEN 0
    //     ELSE 1
    //     END), due_date";

    const CAPACITY_FIELD_SERVICE =    "set nocount on; EXECUTE [dbo].[KSB_SC_FieldServiceUtilization] @range = ?";

    const CAPACITY_BY_KEY_SQL = "select ltrim(rtriM(co_num))co_num, co_line, line_stat, cust_name, isnull(convert(nvarchar(10),due_date,101),'')due_date from ksb_repairfsproposallog where ltrim(rtrim(co_num)) = ? and ltrim(rtrim(co_line)) = ?";
    

    const SCHEDULE_JOBS_SQL =   
    // "select  ltrim(rtriM(co_num)) co_num, co_line, series, uid, tot_num_working_days, original_id, rrule, start_date, end_date, color, due_date,division, alert_passed_date
    // from readyToScheduleJobs where loc = ? order by co_num";
    "
    EXECUTE [dbo].[SC_Schedule_Jobs]
    @location = ?,
    @isFieldService = ?
    ";


    // Schedule jobs marked complete 
    // "select ltrim(rtriM(co_num)) co_num, co_line, 0 series, newId() uid, 0 tot_num_working_days, 
    // 0 original_id, null rrule, due_date as start_date, due_date as end_date, 
    // case 
    //     when division is NULL then 'ff20eb'
    //     when ltrim(rtrim(division)) = 'ENERGY' then '5dda0b'
    //     when ltrim(rtrim(division)) = 'INDUSTRY' then 'db5b0e'
    //     when ltrim(rtrim(division)) = 'SUPREMESERV' then '3339e5'
    //     when ltrim(rtrim(division)) = 'WATER & WASTEWATER' then '988fea'
    //     else 'aa43e4'
    // end color, due_date,division,  0 alert_passed_date
    //     from ksb_repairfsproposallog 
    //     where line_stat = 'Complete'
    //     order by co_num";

   
    


    const CAPACITY_UPDATE_JOB_SQL = "
    insert into shop_capacity_calendar(co_num, co_line, scheduled, loc, showing_in_cal) 
    values(?,?,?,?,?) ";
    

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


    const BILLABLE_UT_SQL = "set nocount on; EXECUTE [dbo].[KSB_SC_BillableUtilization] @range = ? , @isChart = ?";

    const OFFICE_UT_SQL = "set nocount on; EXECUTE [dbo].[KSB_SC_OfficeUtilization] @range = ? , @isChart = ?";

    const KPI = "set nocount on; EXECUTE [dbo].[KSB_SC_FieldServiceUtilizationKPI] @totalsOnly = ?, @totalsFullData = ?, @isChart = ?";

    const FILTERED_DASHBOARD = "select month_name,[week],fse,format(reg_hrs,'N2') reg_hrs,format(ot_hrs,'N2') ot_hrs,format(prem_hrs,'N2') prem_hrs,
    format(office, 'N2') office,format(pto, 'N2') pto,format(holiday,'N2') holiday,job_num, cost_center,code,rate,bus_unit,cust_name,city,[state],serv_type,product
    from sc_dashboard_base_view where rate = ? and year = 2023"; 

    const FILTERED_DASHBOARD_CODE = "select month_name,[week],fse,format(reg_hrs,'N2') reg_hrs,format(ot_hrs,'N2') ot_hrs,format(prem_hrs,'N2') prem_hrs,
    format(office, 'N2') office,format(pto, 'N2') pto,format(holiday,'N2') holiday,job_num, cost_center,code,rate,bus_unit,cust_name,city,[state],serv_type,product
    from sc_dashboard_base_view where code = ? and year = 2023";

    const PROFIT_DASHBOARD = "select format(sum(reg_hrs), 'N2') tot_reg_hrs, format(sum(ot_hrs), 'N2') tot_ot_hrs, format(sum(prem_hrs), 'N2') tot_prem_hrs,
    format(max(rate_reg),'N2') rate_reg, format(max(rate_ot), 'N2') rate_ot, format(max(rate_prem), 'N2') rate_prem,format(sum(reg_hrs) * max(rate_reg), 'N2') reg_prof,
    format(sum(ot_hrs) * max(rate_ot), 'N2') ot_prof,format(sum(prem_hrs) * max(rate_prem), 'N2') prem_prof,
    format(sum(reg_hrs) * max(rate_reg) + sum(ot_hrs) * max(rate_ot) + sum(prem_hrs) * max(rate_prem), 'N2') tot_prof
    from sc_dashboard_base_view scdb left join sc_fs_rates scfr on scdb.rate = scfr.rate_type where rate = ? and year = 2023";

    const PROFIT_DASHBOARD_CODE = "select format(sum(reg_hrs), 'N2') tot_reg_hrs, format(sum(ot_hrs), 'N2') tot_ot_hrs, format(sum(prem_hrs), 'N2') tot_prem_hrs,
    format(max(rate_reg),'N2') rate_reg, format(max(rate_ot), 'N2') rate_ot, format(max(rate_prem), 'N2') rate_prem,format(sum(reg_hrs) * max(rate_reg), 'N2') reg_prof,
    format(sum(ot_hrs) * max(rate_ot), 'N2') ot_prof,format(sum(prem_hrs) * max(rate_prem), 'N2') prem_prof,
    format(sum(reg_hrs) * max(rate_reg) + sum(ot_hrs) * max(rate_ot) + sum(prem_hrs) * max(rate_prem), 'N2') tot_prof
    from sc_dashboard_base_view scdb left join sc_fs_rates scfr on scdb.rate = scfr.rate_type where code = ? and year = 2023";

    const OFFICE_DASHBOARD = "select month_name, [week], fse, format(office, 'N2') office, format(pto,'N2') pto, format(holiday, 'N2') holiday, job_num, cost_center
    from sc_dashboard_base_view where job_num in ('005004', '5004', '5022') and year = 2023";

    const CHART_DASHBOARD = "select
    sum(reg_hrs) * max(rate_reg) + sum(ot_hrs) * max(rate_ot) + sum(prem_hrs) * max(rate_prem) tot_prof_filtered,
	0.0 tot_prof
    from sc_dashboard_base_view scdb left join sc_fs_rates scfr on scdb.rate = scfr.rate_type where rate = ? and year = 2023
	union 
	select 
	0.0 tot_prof_filtered,
	sum(reg_hrs) * max(rate_reg) + sum(ot_hrs) * max(rate_ot) + sum(prem_hrs) * max(rate_prem) tot_prof
	from sc_dashboard_base_view scdb left join sc_fs_rates scfr on scdb.rate = scfr.rate_type where job_num not in ('005004', '5004', '5022') and year = 2023";

    const CHART_DASHBOARD_CODE = "select
    sum(reg_hrs) * max(rate_reg) + sum(ot_hrs) * max(rate_ot) + sum(prem_hrs) * max(rate_prem) tot_prof_filtered,
	0.0 tot_prof
    from sc_dashboard_base_view scdb left join sc_fs_rates scfr on scdb.rate = scfr.rate_type where code = ? and year= 2023
	union 
	select 
	0.0 tot_prof_filtered,
	sum(reg_hrs) * max(rate_reg) + sum(ot_hrs) * max(rate_ot) + sum(prem_hrs) * max(rate_prem) tot_prof
	from sc_dashboard_base_view scdb left join sc_fs_rates scfr on scdb.rate = scfr.rate_type where job_num not in ('005004', '5004', '5022') and year = 2023";

    const DEFAULT_DASHBOARD = "
        EXECUTE [dbo].[SC_Dashboard_default] 
        @chart_type = ?
    ";
}

       

  