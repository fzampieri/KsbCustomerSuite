

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/form.css"/>
<?php $date = date_create();?>

    <div id="item_<?=$i?>" class="visually-hidden job-timesheet item" name="item_<?=$rowObj->timesheetId?>">
        <table style="width:100%; margin-bottom:0px;" >
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('job_num');?></td>
                <td style="width:85%"><?php echo $rowObj->job_num;?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('cust_name');?></td>
                <td style="width:85%"><?php echo $rowObj->cust_name;?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('contact_name');?></td>
                <td style="width:85%"><?php echo $rowObj->contact_name;?></td>
            </tr>
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('co_num');?></td>
                <td style="width:85%"><?php echo $rowObj->co_num;?></td>
            </tr>
            <tr>
                <td style="width:15%; border-bottom:0px;"><?php echo $this->form->getLabel('address');?></td>
                <td style="width:85%; border-bottom: 0px;"><?php echo $rowObj ->address;?></td>
            </tr>
        </table>
        <table style="width:100%">
            <tr>
                <td style="width:15%">Site Location: </td>
                <td style="width:85%"><?php echo $rowObj->site_loc;?></td>
            </tr>
                
        </table>       
        
        <table style="width:100%">
            <tr>
                <td style="width:15%"><?php echo $this->form->getLabel('pump_type_1');?></td>
                <td style="width:25%"><?php echo $rowObj->pump_type;?></td>
                <td style="width:15%"><?php echo $this->form->getLabel('serial_num_1');?></td>
                <td style="width:25%"><?php echo $rowObj->serial_num;?></td>
                <td style="width:20%; border:0px; !important"></td>
            </tr>
        </table>
        <table style="width:100%">
            <tr>
                <th style="width:7.5%">Day</th>
                <th style="width:7.5%">Date</th>
                <th style="width:9.4%">Holiday</th>
                <th style="width:9.4%">Regular Hours</th>
                <th style="width:9.4%">Overtime Hours</th>
                <th style="width:9.4%">Premium Hours </th>
                <th style="width:9.4%">Holdover Time</th>
                <th style="width:9.4%">Travel Hours</th>
                <th style="width:9.4%">Travel OT/Prem Hours</th>
                <th style="width:9.4%">PTO</th>
                <th style="width:9.4%">Total Hours</th>
            </tr>


            <?php for($i = 0; $i < count($days[0]); $i++)
            {
                $transdate = "trans_date".$i;
                $reghrs = "reg_hrs".$i;
                $othrs = "ot_hrs".$i;
                $premhrs = "prem_hrs".$i;
                $holdoverhrs = "holdover_hrs".$i;
                $travel_hrs = "travel_hrs".$i;
                $travelothrs = "travelOT_hrs".$i;
                $ptohrs = "pto".$i;
                $holidayhrs = "holiday".$i;
                $total_hrs = "total_hrs".$i;

                ?>
            <tr>
                
                <td><?php echo $days[0][$i]['weekday'];?></td>
                <td style="font-size:smaller;"><?php echo $rowObj->$transdate;?></td>
                <td><?php echo $rowObj->$holidayhrs;?></td>
                <td><?php echo $rowObj->$reghrs;?></td>
                <td><?php echo $rowObj->$othrs;?></td>
                <td><?php echo $rowObj->$premhrs;?></td>
                <td><?php echo $rowObj->$holdoverhrs;?></td>
                <td><?php echo $rowObj->$travel_hrs;?></td>
                <td><?php echo $rowObj->$travelothrs;?></td>
                <td><?php echo $rowObj->$ptohrs;?></td>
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
                <td style="width:22%"><?php echo $rowObj->site_city;?></td>
                <td style="width:22%">Date:</td>
                <td style="width:34%"><?php echo date_format($date, 'm/d/Y');?></td>
            </tr>
            <tr style="height: 60px">
                <td style="width:22%">Copy To:</td>
                <td style="width:22%"><?php echo $this->mngr;?></td>
                <td style="width:22%">Customer Signature:</td>
                <td style="width:34%"><img src="data:image/png;base64, <?php echo $rowObj->image;?>" width="300" height="60"></td>
            </tr>
        </table>
        
    </div>


