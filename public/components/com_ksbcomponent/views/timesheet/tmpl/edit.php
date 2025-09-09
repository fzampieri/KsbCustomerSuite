
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/form.css"/>

<?php 
JLoader::import('/helpers/version', JPATH_COMPONENT_ADMINISTRATOR);
use Joomla\CMS\HTML\HTMLHelper; 
use Joomla\CMS\Factory;

$items = $this->timesheet;
$allDays = $this->days;
$current_index = $items[0]['current_index'];

$jsVersion = getVersion();

foreach($items[1][0] as $pumpName => $val)
{
    //create a field for each pump
    $pump_type = new SimpleXMLElement('<field name="'.$pumpName.'" type="text" label="KSB Type: " class="inputbox80"/>');
    $pump_type ->addAttribute('value', $val);
    $this->form->setField($pump_type);


    //create a field for each serial "
}
$this->form->bind($items[1][0]);
foreach($items[1][1] as $serialName =>$val)
{
    $serial_num = new SimpleXMLElement('<field name="'.$serialName.'" type="text" label="Serial No: " class="inputbox80"/>');
    $serial_num ->addAttribute('value', $val);
    $this->form->setField($serial_num);
}
$this->form->bind($items[1][1]);
//split the return pumpdata/ serial data fields into separate array

$this->form->bind($items[0]);

$today = date_create();

$imgData = $items[0]['image'];

$city = $items[0]['site_city'];


$isMngr = Factory::getApplication()->input->get('mngr',0, 'boolean');

?>



<form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=timesheet&layout=edit&id='. (int) $this->timesheet->timesheetId);?>"
method="post" name="adminForm" id="adminForm" enctype="multipart/form-data" class="form-validate">

<?=HTMLHelper::_('form.token');?>
<input type="hidden" name="option" value="com_ksbcomponent">
<input type="hidden" name="task" value=""/>
<input type="hidden" name="boxchecked" value="0"/>

<div class="d-lg-flex flex-row">

    <div class="p-3 flex-column" style="width:280px;">
        <?=$this->renderSaveToolbar(false);?>
        <div class="btn-wrapper" id="toolbar-previous">
            <button type="button" id="previousWeek" class="btn btn-small">
                <span class="icon-leftarrow" aria-hidden="true"></span>
                Previous Week
            </button>
        </div>
        <div class="btn-wrapper" id="toolbar-next">
            <button type="button" id="nextWeek" class="btn btn-small">
                Next Week
                <span class="icon-rightarrow" aria-hidden="true"></span>
            </button>
        </div>
    </div>

    <div class="p-3 flex-fill">
    
        <h1 class="d-inline-flex flex-row">Timesheet Report Portal</h1>
            
        <p> Submit Your Weekly Timesheets</p>

        <div id="timesheet-container" class="container">
        <table style ="width:100%; margin-bottom:0px;">

                <tr>
                    <td style="width:15%; border-bottom:none;"><?php echo $this->form->getLabel('is975job');?></td>
                    <td style="width:10%; border-bottom:none;"><?php echo $this->form->getInput('is975job');?></td>
                    <td style="width:15%; border-bottom:none;"><?php echo $this->form->getLabel('975_job_num'); echo $this->form->getLabel('job_num');?></td>
                    <td style="width:60%; border-bottom:none;"><?php echo $this->form->getInput('975_job_num'); echo $this->form->getInput('job_num');?></td>
                    
                </tr>
            </table>
            <table style="width:100%; margin-bottom:0px;" >
                <tr>
                    <td style="width:15%"><?php echo $this->form->getLabel('cust_name');?></td>
                    <td style="width:85%"><?php echo $this->form->getInput('cust_name');?></td>
                </tr>
                <tr>
                    <td style="width:15%"><?php echo $this->form->getLabel('contact_name');?></td>
                    <td style="width:85%"><?php echo $this->form->getInput('contact_name');?></td>
                </tr>
                <tr>
                    <td style="width:15%"><?php echo $this->form->getLabel('co_num');?></td>
                    <td style="width:85%"><?php echo $this->form->getInput('co_num');?></td>
                </tr>
                <tr>
                    <td style="width:15%; border-bottom:0px;"><?php echo $this->form->getLabel('address');?></td>
                    <td style="width:85%; border-bottom: 0px;"><?php echo $this->form->getInput('address');?></td>
                </tr>
            </table>
            <table style="width:100%">
                <tr>
                    <td style="width:15%">Site Location: </td>
                    <td style="width:10%"><?php echo $this->form->getLabel('site_city');?></td>
                    <td style="width:18%"><?php echo $this->form->getInput('site_city');?></td>
                    <td style="width:28%"><?php echo $this->form->getInput('site_state');?></td>
                    <td style="width:10%"><?php echo $this->form->getLabel('site_zip');?></td>
                    <td style="width:18%"><?php echo $this->form->getInput('site_zip');?></td>
                </tr>
                    
            </table>       
            
            <table style="width:100%">
                <?php 
                for($i = 2; $i<count($items[1][0]) + 2; $i++)
                {

                ?>
                <tr>
                    <td style="width:15%"><?php echo $this->form->getLabel('pump_type_'.$i);?></td>
                    <td style="width:25%"><?php echo $this->form->getInput('pump_type_'.$i);?></td>
                    <td style="width:15%"><?php echo $this->form->getLabel('serial_num_'.$i);?></td>
                    <td style="width:25%"><?php echo $this->form->getInput('serial_num_'.$i);?></td>
                    
                <?php
                }
                ?>
                    <!-- <td style="width:20%; border:0px; !important"><button type="button" id="addPump">Add KSB Pump </button> -->
                </tr>
            </table>
            <table style="width:100%">
                <tbody class="hours">
                    <tr>
                        <th style="width:7.5%">Day</th>
                        <th style="width:7.5%">Date</th>
                        <th style="width:9.4%">Holiday Hours </th>
                        <th style="width:9.4%">PTO</th>
                        <th style="width:9.4%">Regular Hours</th>
                        <th style="width:9.4%">Overtime Hours</th>
                        <th style="width:9.4%">Premium Hours </th>
                        <th style="width:9.4%">Holdover Time</th>
                        <th style="width:9.4%">Travel Hours</th>
                        <th style="width:9.4%">Travel OT/PREM Hours</th>
                        <th style="width:9.4%">Total Hours</th>
                    </tr>

                    <?php 
                        //include the hours template 
                        include('hours.php');
                        ?>
                </tbody>
            </table>

            <table style="width:100%">
                <tr>
                    <td style="width: 85%;text-align: right;padding-right: .5em;"><?php echo $this->form->getLabel('overall_hrs');?></td>
                    <td style="width:15%"><?php echo $this->form->getInput('overall_hrs');?></td>
                </tr>
            </table>

            <table style="width:100%">
                <tr>
                    <td><?php echo $this->form->getLabel('description');?></td>
                    <td><?php echo $this->form->getInput('description');?></td>
                </tr>
            </table>
            <table style="width:100%">
            <tr style="height:60px;">
                <td style="width:22%"><?php echo $this->form->getLabel('site_city');?></td>
                <td style="width:22%"><?php echo $city;?></td>
                <td style="width:22%">Date:</td>
                <td style="width:34%"><?php echo date_format($today, 'm/d/Y');?></td>
            </tr>
            <tr style="height: 60px">
                <td style="width:22%">Copy To:</td>
                <td style="width:22%"><?php echo $this->mngr;?></td>
                <td style="width:22%">Customer Signature:</td>
                <td style="width:34%"> 
                <?php 
                if(empty($imgData))
                {?>
                    <canvas id="cnv" name="cnv" width="300" height="60"></canvas>
                <?php
                }
                else
                {?>
                    <img src="data:image/png;base64, <?php echo $imgData;?>">
                <?php
                }?>
               
                </td>
            </tr>
           
        </table>

        <?php 
        if(empty($imgData))
        {?>
            <input id="SignBtn" name="SignBtn" type=button value="Add Signature" onclick=OnSign()>
        <?php
         }?>
        
        <input id="jform[signature]" name="jform[signature]" type="hidden" value="<?php echo $imgData?>" >
    </div>
       
        <div class="visually-hidden">
            <?php 
                echo $this->form->getInput('timesheetId');

                //set a new form field and value for the caller of this page 
                $isMngrField = new SimpleXMLElement('<field name="mngr_code" type="hidden"/>');
                $this->form->setField($isMngrField);
                $this->form->setValue('mngr_code', null, $isMngr);

                echo $this->form->getInput('mngr_code');
            ?>

        </div>
    </div> 
</div>


</form>


<script 
        src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" 
        crossorigin="anonymous"></script>

<script src="chrome-extension://dhcpobccjkdnmibckgpejmbpmpembgco/SigPlusExtLiteWrapper.js"></script>
<script>
    const settings = <?php echo json_encode($allDays);?>
</script>
<script>
    let currentIndex = <?php echo json_encode($current_index);?>
</script>
<script
        src="../../media/com_ksbcomponent/js/timesheet.js?v=<?php echo $jsVersion;?>">
</script>
<script
         src="../../media/com_ksbcomponent/js/universal-timesheet.js?v=<?php echo $jsVersion;?>">
</script>
