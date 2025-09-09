
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/form.css"/>

<div id="item_1" class="visually-hidden job-timesheet item" name="item_1">
    <div id="overview-container" style="height:300px; " class="row px-2 py-2">
        <div id="payroll-department-table"  class="col-4 container-fluid table-responsive px-0 py-0">
                <table class="h-100 w-100 ">
                    <tr style="height:20%;"><th>PAYROLL DEPARTMENT TABLE</th></tr>
                    <tr style="height:10%"><td class="text-start"><b>NOTES:</b></td></tr>
                    <tr style="height:10%"><td class="text-start">1. PTO HOURS</td></tr>
                    <tr style="height:10%"><td class="text-start">2. HOME OFFICE WORK HRS</td></tr>
                    <tr style="height:10%"><td class="text-start">3. JO REGULAR(MON-FRI 8 HRS)</td></tr>
                    <tr style="height:10%"><td class="text-start">4. JO HOLDOVER(MAX 8 REG HRS)</td></tr>
                    <tr style="height:10%"><td class="text-start">5. JO OVERTIME(AFTER 8 HRS OR SAT)</td></tr>
                    <tr style="height:10%"><td class="text-start">6. JO PREMIUM(AFTER 12 HRS OR SUN)</td></tr>
                    <tr style="height:10%"><td class="text-start">7. JO PREMIUM(HOLIDAYS ALL DAY)</td></tr>
                </table>
        </div>
        <div id="overview-time"  class="col-8 container-fluid table-responsive px-0 py-0">
                <table style="margin-left:0px;" class="h-100 w-100 ">
                <?php foreach($weekOneItems as $key => $val)
                        {

                ?>
                    <tr style="height:20%">
                        <td><b>NAME:</b></td>
                        <td><b><?php echo $val['emp_name']?></b></td>
                        <td style="margin:0px; padding:0px;">
                            <table style="margin:0px;" class="h-100 w-100">
                                <tr style="height:10%">
                                    <td><b>PTO </b></td>
                                    <td><b>OFFICE</b></td>
                                    <td><b>REG</b></td>
                                    <td><b>HOLDOVER</b></td>
                                    <td><b>OVERTIME</b></td>
                                    <td><b>PREMIUM</b></td>
                                </tr>
                                <tr style="height:10%">
                                    <td class="col-2"><?php echo $val['pto_hrs']?></td>
                                    <td class="col-2"><?php echo $val['office_hrs']?></td>
                                    <td class="col-2"><?php echo $val['reg_hrs']?></td>
                                    <td class="col-2"><?php echo $val['holdover_hrs']?></td>
                                    <td class="col-2"><?php echo $val['ot_hrs']?></td>
                                    <td class="col-2"><?php echo $val['prem_hrs']?></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                <?php 
                        }
                ?>                    
                </table>
        </div>

    </div>
    <div id="timesheet-container" class="px-2 py-2">
        <?php foreach ($weekly_timesheets1 as $key => $value)
        {
            $isHomeOffice = $weekly_timesheets1[$key][0]['ishomeoffice'];
            
        ?>
            <table style="margin:0px; padding:0px; width:100%">
                <tr class="row">
                    <th class="col-1">NAME:</th>
                    <th class="col-2"><?php echo $weekly_timesheets1[$key][0]['emp_name'] ;?></th>
                    <th class="col-1">JO</th>
                    <th class="col-1"><?php echo $weekly_timesheets1[$key][0]['job_num'] ;?></th>
                    <th class="col-1">SITE</th>
                    <th class="col-2"><?php echo $weekly_timesheets1[$key][0]['site'] ;?></th>
                    <th class="col-1">REASON</th>
                    <th class="col-3"><?php echo $weekly_timesheets1[$key][0]['reason'] ;?></th>
                </tr>
            </table>
        
            <table style="width:100%;">
                <tr class="row">
                    <td class="col-1 px-0">DAY</td>
                    <td class="col-1 px-0">DATE</td>
                    <td class="col-1 px-0">HOLIDAY PTO</td>
                    
                    <?php 
                    if($isHomeOffice == 1)
                    { ?>
                        <td class="col-1 px-0">FSR</td>
                        <td class="col-1 px-0">ADMIN TSR/ER</td>
                        <td class="col-1 px-0" style="font-size:smaller;">CUSTOMER SUPPORT</td>
                        <td class="col-1 px-0">JOB PREP</td>
                        <td class="col-1 px-0">TRAINING OTHER</td>
                    <?php
                        }
                        else 
                        {?>
                        <td class="col-1 px-0">TRAVEL</td>
                        <td class="col-1 px-0">REGULAR</td>
                        <td class="col-1 px-0">OVERTIME</td>
                        <td class="col-1 px-0">PREMIUM</td>
                        <td class="col-1 px-0">HOLDOVER TravelOT</td>
                    <?php }
                        
                    ?>
                    <td class="col-1 px-0">TOTAL HOURS</td>
                    <td class="col-1 px-0">REGULAR</td>
                    <td class="col-1 px-0">OVERTIME</td>
                    <td class="col-1 px-0">PREMIUM</td>
                </tr>
                <?php 
                        foreach($timesheetArrays1[$key] as $keyName => $val)
                        {?>
                        <tr class="row">
                            <td class="col-1"><?php echo $days[0][$keyName]['weekday']; ?></td>
                            <td class="col-1" style="font-size:smaller;"><?php echo $val['trans_date'];?></td>
                            <td class="col-1"><?php echo $val['holiday'] + $val['pto'];?></td>
                            <td class="col-1"><?php echo $val['travel_fsr'];?></td>
                            <td class="col-1"><?php echo $val['reg_tsr'];?></td>
                            <td class="col-1"><?php echo $val['ot_cust'];?></td>
                            <td class="col-1"><?php echo $val['prem_job'];?></td>
                            <td class="col-1"><?php echo $val['holdover_training'] + $val['travelot_other'];?></td>
                            <td class="col-1"><?php echo $val['total_hrs'];?></td>
                            <td class="col-1"><?php echo $val['reg_hrs'];?></td>
                            <td class="col-1"><?php echo $val['ot_hrs'];?></td>
                            <td class="col-1"><?php echo $val['prem_hrs'];?></td>
                        </tr>
                    <?php 
                        }
                        ?>
                <tr class="row">
                    <td class="col-6"></td>
                    <td class="col-2"><b>GRAND TOTAL</b></td>
                    <td class="col-1"><?php echo $weekly_timesheets1[$key][0]['overall_hrs'] ;?></td>
                    <td class="col-1"><?php echo $weekly_timesheets1[$key][0]['total_reg_hrs'] ;?></td>
                    <td class="col-1"><?php echo $weekly_timesheets1[$key][0]['total_ot_hrs'] ;?></td>
                    <td class="col-1"><?php echo $weekly_timesheets1[$key][0]['total_prem_hrs'] ;?></td>
                </tr>
                <tr class="row">
                    <td class="col-6"></td>
                    <td class="col-3"><b>TOTAL HOURS FOR PAYMENT</b></td>
                    <td class="col-3"><?php echo $weekly_timesheets1[$key][0]['overall_hrs'] ;?></td>
                </tr>
            </table>
        <?php
        }
        ?>
    </div>
</div>
<div id="item_2" class="visually-hidden job-timesheet item" name="item_2">
    <div id="overview-container" style="height:300px; " class="row px-2 py-2">
        <div id="payroll-department-table"  class="col-4 container-fluid table-responsive px-0 py-0">
                <table class="h-100 w-100 ">
                    <tr style="height:20%;"><th>PAYROLL DEPARTMENT TABLE</th></tr>
                    <tr style="height:10%"><td class="text-start"><b>NOTES:</b></td></tr>
                    <tr style="height:10%"><td class="text-start">1. PTO HOURS</td></tr>
                    <tr style="height:10%"><td class="text-start">2. HOME OFFICE WORK HRS</td></tr>
                    <tr style="height:10%"><td class="text-start">3. JO REGULAR(MON-FRI 8 HRS)</td></tr>
                    <tr style="height:10%"><td class="text-start">4. JO HOLDOVER(MAX 8 REG HRS)</td></tr>
                    <tr style="height:10%"><td class="text-start">5. JO OVERTIME(AFTER 8 HRS OR SAT)</td></tr>
                    <tr style="height:10%"><td class="text-start">6. JO PREMIUM(AFTER 12 HRS OR SUN)</td></tr>
                    <tr style="height:10%"><td class="text-start">7. JO PREMIUM(HOLIDAYS ALL DAY)</td></tr>
                </table>
        </div>
        <div id="overview-time"  class="col-8 container-fluid table-responsive px-0 py-0">
                <table style="margin-left:0px;" class="h-100 w-100 ">
                <?php foreach($weekTwoItems as $key => $val)
                        {

                ?>
                    <tr style="height:20%">
                        <td><b>NAME:</b></td>
                        <td><b><?php echo $val['emp_name']?></b></td>
                        <td style="margin:0px; padding:0px;">
                            <table style="margin:0px;" class="h-100 w-100">
                                <tr style="height:10%">
                                    <td><b>PTO </b></td>
                                    <td><b>OFFICE</b></td>
                                    <td><b>REG</b></td>
                                    <td><b>HOLDOVER</b></td>
                                    <td><b>OVERTIME</b></td>
                                    <td><b>PREMIUM</b></td>
                                </tr>
                                <tr style="height:10%">
                                    <td class="col-2"><?php echo $val['pto_hrs']?></td>
                                    <td class="col-2"><?php echo $val['office_hrs']?></td>
                                    <td class="col-2"><?php echo $val['reg_hrs']?></td>
                                    <td class="col-2"><?php echo $val['holdover_hrs']?></td>
                                    <td class="col-2"><?php echo $val['ot_hrs']?></td>
                                    <td class="col-2"><?php echo $val['prem_hrs']?></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                <?php 
                        }
                ?>                    
                </table>
        </div>

    </div>
    <div id="timesheet-container" class="px-2 py-2">
        <?php foreach ($weekly_timesheets2 as $key => $value)
        {
            $isHomeOffice = $weekly_timesheets2[$key][0]['ishomeoffice'];
            
        ?>
            <table style="margin:0px; padding:0px; width:100%">
                <tr class="row">
                    <th class="col-1">NAME:</th>
                    <th class="col-2"><?php echo $weekly_timesheets2[$key][0]['emp_name'] ;?></th>
                    <th class="col-1">JO</th>
                    <th class="col-1"><?php echo $weekly_timesheets2[$key][0]['job_num'] ;?></th>
                    <th class="col-1">SITE</th>
                    <th class="col-2"><?php echo $weekly_timesheets2[$key][0]['site'] ;?></th>
                    <th class="col-1">REASON</th>
                    <th class="col-3"><?php echo $weekly_timesheets2[$key][0]['reason'] ;?></th>
                </tr>
            </table>
        
            <table style="width:100%;">
                <tr class="row">
                    <td class="col-1 px-0">DAY</td>
                    <td class="col-1 px-0">DATE</td>
                    <td class="col-1 px-0">HOLIDAY PTO</td>
                    <?php 
                    if($isHomeOffice == 1)
                    { ?>
                        <td class="col-1 px-0">FSR</td>
                        <td class="col-1 px-0">ADMIN TSR/ER</td>
                        <td class="col-1 px-0" style="font-size:smaller;">CUSTOMER SUPPORT</td>
                        <td class="col-1 px-0">JOB PREP</td>
                        <td class="col-1 px-0">TRAINING OTHER</td>
                    <?php
                        }
                        else 
                        {?>
                        <td class="col-1 px-0">TRAVEL</td>
                        <td class="col-1 px-0">REGULAR</td>
                        <td class="col-1 px-0">OVERTIME</td>
                        <td class="col-1 px-0">PREMIUM</td>
                        <td class="col-1 px-0">HOLDOVER TRAVELOT</td>
                    <?php }
                        
                    ?>
                    <td class="col-1 px-0">TOTAL HOURS</td>
                    <td class="col-1 px-0">REGULAR</td>
                    <td class="col-1 px-0">OVERTIME</td>
                    <td class="col-1 px-0">PREMIUM</td>
                </tr>
                <?php 
                        foreach($timesheetArrays2[$key] as $keyName => $val)
                        {?>
                        <tr class="row">
                            <td class="col-1"><?php echo $days[0][$keyName]['weekday']; ?></td>
                            <td class="col-1" style="font-size:smaller;"><?php echo $val['trans_date'];?></td>
                            <td class="col-1"><?php echo $val['holiday'] + $val['pto'];?></td>
                            <td class="col-1"><?php echo $val['travel_fsr'];?></td>
                            <td class="col-1"><?php echo $val['reg_tsr'];?></td>
                            <td class="col-1"><?php echo $val['ot_cust'];?></td>
                            <td class="col-1"><?php echo $val['prem_job'];?></td>
                            <td class="col-1"><?php echo $val['holdover_training'] + $val['travelot_other'];?></td>
                            <td class="col-1"><?php echo $val['total_hrs'];?></td>
                            <td class="col-1"><?php echo $val['reg_hrs'];?></td>
                            <td class="col-1"><?php echo $val['ot_hrs'];?></td>
                            <td class="col-1"><?php echo $val['prem_hrs'];?></td>
                        </tr>
                    <?php 
                        }
                        ?>
                <tr class="row">
                    <td class="col-6"></td>
                    <td class="col-2"><b>GRAND TOTAL</b></td>
                    <td class="col-1"><?php echo $weekly_timesheets2[$key][0]['overall_hrs'] ;?></td>
                    <td class="col-1"><?php echo $weekly_timesheets2[$key][0]['total_reg_hrs'] ;?></td>
                    <td class="col-1"><?php echo $weekly_timesheets2[$key][0]['total_ot_hrs'] ;?></td>
                    <td class="col-1"><?php echo $weekly_timesheets2[$key][0]['total_prem_hrs'] ;?></td>
                </tr>
                <tr class="row">
                    <td class="col-6"></td>
                    <td class="col-3"><b>TOTAL HOURS FOR PAYMENT</b></td>
                    <td class="col-3"><?php echo $weekly_timesheets2[$key][0]['overall_hrs'] ;?></td>
                </tr>
            </table>
        <?php
        }
        ?>
    </div>
</div>
<?php 
    foreach($weekly_timesheets1 as $key => $val)
    { 
        $rowObj = (object)$val[0];
        $isHomeOffice = $val[0]['ishomeoffice'];
        
?>
    <div id="item_<?php echo $val[0]['timesheetId'];?>" class="visually-hidden item" name="item_<?php echo $val[0]['timesheetId'];?>">
        <?php 
            if($isHomeOffice == 1 )
            {
                foreach($timesheetArrays1[$key] as $keyName => $values)
                {
                    $rowObj -> {'trans_date' .$values['timesheet_seq']} = $values['trans_date'];
                    $rowObj -> {'holiday' . $values['timesheet_seq']} = $values['holiday'];
                    $rowObj -> {'fsr'.$values['timesheet_seq']} = $values['travel_fsr'];
                    $rowObj -> {'tsr_er'.$values['timesheet_seq']} = $values['reg_tsr'];
                    $rowObj -> {'cust_support'.$values['timesheet_seq']} = $values['ot_cust'];
                    $rowObj -> {'job_prep'.$values['timesheet_seq']} = $values['prem_job'];
                    $rowObj -> {'training'.$values['timesheet_seq']} = $values['holdover_training'];
                    $rowObj -> {'pto'.$values['timesheet_seq']} = $values['pto'];
                    $rowObj -> {'other'.$values['timesheet_seq']} = $values['travelot_other'];
                    $rowObj -> {'total_hrs'.$values['timesheet_seq']} = $values['total_hrs'];
                }
                include 'timesheethomelanding.php';
            }
            else 
            {
                foreach($timesheetArrays1[$key] as $keyName => $values)
                {
                    $rowObj -> {'trans_date' .$values['timesheet_seq']} = $values['trans_date'];
                    $rowObj -> {'holiday'.$values['timesheet_seq']} = $values['holiday'];
                    $rowObj -> {'reg_hrs'.$values['timesheet_seq']} = $values['reg_tsr'];
                    $rowObj -> {'ot_hrs'.$values['timesheet_seq']} = $values['ot_cust'];
                    $rowObj -> {'prem_hrs'.$values['timesheet_seq']} = $values['prem_job'];
                    $rowObj -> {'holdover_hrs'.$values['timesheet_seq']} = $values['holdover_training'];
                    $rowObj -> {'travel_hrs'.$values['timesheet_seq']} = $values['travel_fsr'];
                    $rowObj -> {'pto'.$values['timesheet_seq']} = $values['pto'];
                    $rowObj -> {'travelOT_hrs'.$values['timesheet_seq']} = $values['travelot_other'];
                    $rowObj -> {'total_hrs'.$values['timesheet_seq']} = $values['total_hrs'];
                }
                include 'timesheetlanding.php';
            }
        ?>
    </div>

<?php    
    }
?>
    <?php 
    foreach($weekly_timesheets2 as $key => $val)
    { 
        $rowObj = (object)$val[0];
        $isHomeOffice = $val[0]['ishomeoffice'];
        
?>
    <div id="item_<?php echo $val[0]['timesheetId'];?>" class="visually-hidden item" name="item_<?php echo $val[0]['timesheetId'];?>">
        <?php 
            if($isHomeOffice == 1 )
            {
                foreach($timesheetArrays2[$key] as $keyName => $values)
                {
                    $rowObj -> {'trans_date' .$values['timesheet_seq']} = $values['trans_date'];
                    $rowObj -> {'holiday' . $values['timesheet_seq']} = $values['holiday'];
                    $rowObj -> {'fsr'.$values['timesheet_seq']} = $values['travel_fsr'];
                    $rowObj -> {'tsr_er'.$values['timesheet_seq']} = $values['reg_tsr'];
                    $rowObj -> {'cust_support'.$values['timesheet_seq']} = $values['ot_cust'];
                    $rowObj -> {'job_prep'.$values['timesheet_seq']} = $values['prem_job'];
                    $rowObj -> {'training'.$values['timesheet_seq']} = $values['holdover_training'];
                    $rowObj -> {'pto'.$values['timesheet_seq']} = $values['pto'];
                    $rowObj -> {'other'.$values['timesheet_seq']} = $values['travelot_other'];
                    $rowObj -> {'total_hrs'.$values['timesheet_seq']} = $values['total_hrs'];
                }
                include 'timesheethomelanding.php';
            }
            else 
            {
                foreach($timesheetArrays2[$key] as $keyName => $values)
                {
                    $rowObj -> {'trans_date' .$values['timesheet_seq']} = $values['trans_date'];
                    $rowObj -> {'holiday'.$values['timesheet_seq']} = $values['holiday'];
                    $rowObj -> {'reg_hrs'.$values['timesheet_seq']} = $values['reg_tsr'];
                    $rowObj -> {'ot_hrs'.$values['timesheet_seq']} = $values['ot_cust'];
                    $rowObj -> {'prem_hrs'.$values['timesheet_seq']} = $values['prem_job'];
                    $rowObj -> {'holdover_hrs'.$values['timesheet_seq']} = $values['holdover_training'];
                    $rowObj -> {'travel_hrs'.$values['timesheet_seq']} = $values['travel_fsr'];
                    $rowObj -> {'pto'.$values['timesheet_seq']} = $values['pto'];
                    $rowObj -> {'travelOT_hrs'.$values['timesheet_seq']} = $values['travelot_other'];
                    $rowObj -> {'total_hrs'.$values['timesheet_seq']} = $values['total_hrs'];
                }
                include 'timesheetlanding.php';
            }
        ?>
    </div>

<?php    
    }
?>
               