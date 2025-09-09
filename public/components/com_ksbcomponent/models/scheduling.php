<?php

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Model\BaseDatabaseModel;

defined('_JEXEC') or die('Restricted Access');

class KsbComponentModelScheduling extends BaseDatabaseModel
{
    protected $inforDb;
    protected $mysqlDb;
    protected $table;

    public function __construct($config=array(), \Joomla\CMS\MVC\Factory\MVCFactoryInterface $factory =null)
    {
        parent::__construct($config,$factory);

        $this->mysqlDb = Factory::getDbo();
        $this->inforDb = Factory::getContainer()->get('InforPdo');

        //get table prefix and set table name
        $app = Factory::getApplication();
        $prefix = $app->get('dbprefix');
        $this ->table = $prefix . 'dpcalendar_events';
    }
    
    public function getCapacity($location)
    {
        $stmt = $this->inforDb ->prepare(self::CAPACITY_SQL);
        $stmt -> execute(['location' => $location]);
        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $set;
    }
    
    public function scheduleJobs($location, $catId, $isFieldService)
    {
        //check the database for jobs that need to be scheduled
        $stmt = $this->inforDb->prepare(self::SCHEDULE_JOBS_SQL);
        $stmt->execute(['location'=>$location, 'isFieldService'=>$isFieldService]);
        $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if(count($set) == 0 || empty($set))
        {
            return;
        }
        else
        {
            return $this->scheduleEvent($set, $catId, $location);
        }
    }

    public function removeCompletedJobs($location, $catId)
    {
        //get a list of job to remove from the calendar
        $jobs = $this->getCompletedJobs($location);

        //iterate through list of jobs, set value and make call to db
        foreach($jobs as $key => $val)
        {
            $query = $this->mysqlDb ->getQuery(true);
            $fields = array(
                $this->mysqlDb->quoteName('state').' ='.$val['state']
            );

            $conditions = array(
                $this->mysqlDb->quoteName('alias').' like ' . $this->mysqlDb->quote($val['alias']),
                $this->mysqlDb->quoteName('catid'). ' = ' . $catId
            );

            $query ->update($this->mysqlDb -> quoteName($this->table))->set($fields)->where($conditions);
            $this->mysqlDb ->setQuery($query);

            //make the call to mysql db to update the state of the jobs supplied 
            $result = $this->mysqlDb->execute();

            //modify the jobs array to add a record to determine if the update was successful
            $jobs[$key]['success'] = $result;
        }

        //call to method to update inforDb with results of records updated 
        $table = $this->updateCompletedJobs($jobs)

    }

    private function scheduleEvent($event, $catId, $location)
    {
        $successArrayList = array();

        if($event)
        {
            for($i=0; $i < count($event); $i++)
            {
                $isSeries = $event[$i]['series'];
                $co_num = $event[$i]['co_num'];
                $co_line = $event[$i]['co_line'];

                $baseEvent = $this->buildEvent($event[$i], $catId);

                if(!$isSeries)
                {
                    $success = $this->mysqlDb -> insertObject($this->table, $baseEvent);
                    $successArray = array('co_num'=>$co_num, 'co_line' => $co_line, 'scheduled' => 1);
                    array_push($successArrayList, $successArray);
                }
                else
                {
                    $count = $event[$i]['tot_num_working_days'] + 1;
                    $success = $this->mysqlDb->insertObject($this->table,$baseEvent,'id');
                    $id = $baseEvent ->id;
                    $isLastDay = 0;

                    for($j = 0; $j < $count; $j++)
                    {
                        if($j == $count -1)
                        {
                            $isLastDay = 1;
                        }
                        $identifiers = (object) array("eventCounter"=>$j+1, "isLastDay" => $isLastDay, "co_num" => $co_num, "co_line" => $co_line, "id"=>$id);
                        $eventSeries = $this->buildSeriesEvent($baseEvent, $identifiers);
                        $this->mysqlDb->insertObject($this->table, $eventSeries);
                        
                    }
                    $successArray = array('co_num' => $co_num, 'co_line'=> $co_line, 'scheduled'=> 1);
                    array_push($successArrayList, $successArray);
                }
            }

            $this->insertJobSchedule($successArrayList, $location);
        }
        return $successArrayList;
    }

    private function buildEvent($event, $catId)
    {
        $co_num = $event['co_num'];
        $co_line = $event['co_line'];
        $uid = $event['uid'];
        $end_date = $event['end_date'];
        $start_date = $event['start_date'];
        $rrule = $event['rrule'];
        $original_id = $event['original_id'];
        $division = $event['division'];
        $color = $event['color'];
        $title = "Job #: $co_num Job Line #: $co_line";
        $description = "<h2 style='color: #$color'>Division: $division </h2>";

        $alias = "$co_num-$co_line-100";

        $baseEvent = (object) array('id'=>0,'catid'=>$catId, 'uid' => $uid, 'original_id' => $original_id, 'rrule' => $rrule, 'title' => $title, 'alias' => $alias, 
        'start_date' =>$start_date, 'end_date' => $end_date, 'show_end_time' => 1, 'color' => $color, 'description' => $description, 'state'=>1//,'images'=>self::IMAGES
        ,'capacity'=>0, 'max_tickets'=>0, 'created_by' =>594);

        return $baseEvent;
    }

    private function buildSeriesEvent($baseEvent, $identifiers)
    {
        $eventCounter = $identifiers->eventCounter;
        $alias = "$identifiers->co_num-$identifiers->co_line-10$eventCounter";
        $catId = $baseEvent->catid;
        $startDate = date_create($baseEvent->start_date);
        $dateCounter = $eventCounter -1 . "day";
        $recurrence_id = date_format(date_add($startDate, date_interval_create_from_date_string($dateCounter)),'Ymd')."T160000Z";

        if($identifiers->isLastDay ==1)
        {
            $endDate = $baseEvent ->end_date;
        }
        {
            $endStartDate = date_create($baseEvent->start_date);
            date_modify($endStartDate, "16:00:00.000");
            $endDate = date_format($endStartDate, 'Y-m-d H:i:s');
        }

        $seriesEvent = (object) array('catid'=>$catId, 'uid' => $baseEvent ->uid, 'original_id' => $identifiers->id, 'title' => $baseEvent -> title, 'alias' => $alias,
        'start_date' =>date_format($startDate, 'Y-m-d H:i:s'), 'end_date' => $endDate, 'show_end_time' => 1, 'color' => $baseEvent ->color,'recurrence_id' => $recurrence_id,
        'state'=>1,'capacity'=>0, 'max_tickets'=>0, 'created_by' => 594);

        return $seriesEvent;
    }

    private function insertJobSchedule($successArray, $location)
    {
        $stmt = $this->inforDb->prepare(self::INSERT_JOB_SCHEDULE);

        if(!$stmt)
        {
            return false;
        }
        else
        {
            for($i = 0; $i<count($successArray); $i++)
            {
                $showing_in_cal = 1;
                $stmt->execute([
                    'co_num'=>$successArray[$i]['co_num'], 
                    'co_line' => $successArray[$i]['co_line'],
                    'scheduled'=>$successArray[$i]['scheduled'], 
                    'location' => $location, 
                    'showing_in_cal' => $showing_in_cal
                ]);
            }
            return true;
        }
    }

    private function updateCompletedJobs($jobs)
    {
         try
        {
            $stmt = $this->inforDb ->prepare(self::UPDATE_COMPLETED_JOBS);
            if(!$stmt)
            {
                return false;
            }
            else
            {
                $table = array();
                foreach($jobs as $key=>$val)
                {
                    $tempData = array('loc'=>$val['loc'], 'co_num' => $val['co_num'], 'co_line'=>$val['co_line'],'updatedsuccessfully'=>$val['success']);
                    array_push($table,$tempData);
                }

                $serializedTable = json_encode($table);
                $stmt -> execute(['updatedEvents' => $serializedTable]);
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
        $stmt = $this ->inforDb -> prepare(self::COMPLETED_JOBS);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt -> execute(['location' => $location]);
            $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
    }

    //get all shop jobs
    const CAPACITY_SQL = "EXECUTE [dbo].[GetCapacity] @location = :location";

    //get jobs that are ready to be scheduled
    const SCHEDULE_JOBS_SQL = "EXECUTE [dbo].[SC_Schedule_Jobs] @location = :location, @isFieldService = :isFieldService";
    
    //insert new record into shop capacity table
    const INSERT_JOB_SCHEDULE = "insert into shop_capacity_calendar(co_num, co_line, scheduled, loc, showing_in_cal)
    values(:co_num, :co_line, :scheduled, :location, :showing_in_cal)";

    //update all completed records to not showing in mysql
    const UPDATE_COMPLETED_JOBS = "EXECUTE [dbo].[SC_UpdateCompletedJobs] @updatedEvents = :updatedEvents";
    
    //gets all completed jobs for a location
    const COMPLETED_JOBS = "EXECUTE [dbo].[SC_GetCompletedJobs] @location = :location";
}
