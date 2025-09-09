<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/form.css"/>

<?php $today = date_create();?>

    <div id="item_<?=$i?>" class="visually-hidden home-timesheet item" name="item_<?=$rowObj->timesheetId?>">
        <table style="width:100%;" >
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('job_num');?></td>
                <td style="width:85%"><?php echo $rowObj->job_num;?></td>
            </tr>
        </table>
             
        <table style="width:100%">
            <tr>
                <th style="width:7.5%">Day</th>
                <th style="width:7.5%">Date</th>
                <th style="width:9.4%">Holiday Hours </th>
                <th style="width:9.4%">FSR</th>
                <th style="width:9.4%">TSR/ER</th>
                <th style="width:9.4%">Customer Support</th>
                <th style="width:9.4%">Job Prep</th>
                <th style="width:9.4%">Training</th>
                <th style="width:9.4%">PTO</th>
                <th style="width:9.4%">Other</th>
                <th style="width:9.4%">Total Hours</th>
            </tr>

            <?php for($i = 0; $i<count($days[0]);$i++)
            {
                $transdate = "trans_date".$i;
                $holidayhrs = "holiday".$i;
                $fsr = "fsr".$i;
                $tsr_er = "tsr_er".$i;
                $cust_support = "cust_support".$i;
                $job_prep = "job_prep".$i;
                $training = "training".$i;
                $pto = "pto".$i;
                $other = "other".$i;
                $total_hrs = "total_hrs".$i;
                ?>
            
            <tr>
                <td><?php echo $days[0][$i]['weekday'];?></td>
                <td style="font-size:smaller;"><?php echo $rowObj->$transdate;?></td>
                <td><?php echo $rowObj->$holidayhrs;?></td>
                <td><?php echo $rowObj->$fsr;?></td>
                <td><?php echo $rowObj->$tsr_er;?></td>
                <td><?php echo $rowObj->$cust_support;?></td>
                <td><?php echo $rowObj->$job_prep;?></td>
                <td><?php echo $rowObj->$training;?></td>
                <td><?php echo $rowObj->$pto;?></td>
                <td><?php echo $rowObj->$other;?></td>
                <td><?php echo $rowObj->$total_hrs;?></td>
            </tr>
            <?php 
            }
            ?> 
        </table>

        <table style="width:100%">
            <tr>
                <td style="width: 85%;text-align: right;padding-right: .5em;"><?php echo $this->form->getLabel('overall_hrs');?></td>
                <td style="width:15%"><?php echo $rowObj ->overall_hrs;?></td>
            </tr>
        </table>

        <table style="width:100%">
            <tr>
                <td style="width: 15%"><?php echo $this->form->getLabel('description');?></td>
                <td style="width:80%"><?php echo $rowObj->description;?></td>
            </tr>
        </table>
        <table style="width:100%">
            <tr style="height:60px;">
                <td style="width:22%"><?php echo $this->form->getLabel('site_city');?></td>
                <td style="width:22%">Home Office</td>
                <td style="width:22%">Date:</td>
                <td style="width:34%"><?php echo date_format($today, 'm/d/Y');?></td>
            </tr>
            <tr style="height: 60px">
                <td style="width:22%">Copy To:</td>
                <td style="width:22%"><?php echo $this->mngr;?></td>
                <td style="width:22%">Customer Signature:</td>
                <td style="width:34%"><?php echo $rowObj->emp_name;?></td>
            </tr>
        </table>
    </div>
