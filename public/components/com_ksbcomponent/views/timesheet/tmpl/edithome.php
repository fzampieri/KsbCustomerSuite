
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/form.css"/>

<?php 
JLoader::import('/helpers/version' , JPATH_COMPONENT_ADMINISTRATOR);
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Factory;

$jsVersion = getVersion();

$item = $this->homeTimesheet;
$allDays = $this->days;
$this->form->bind($item);
$today = date_create();
$emp_name = $item['emp_name'];

$this->form->setFieldAttribute('job_num', 'readonly','true');

$current_index = $item['current_index'];

$isMngr = Factory::getApplication()->input->get('mngr',0,'boolean');

?>


<form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=timesheet&layout=edit&id='. (int) $this->timesheet->id);?>"
method="post" name="adminForm" id="adminForm" enctype="multipart/form-data" class="form-validate">

<?=HTMLHelper::_('form.token');?>
<input type="hidden" name="option" value="com_ksbcomponent">
<input type="hidden" name="task" value=""/>
<input type="hidden" name="boxchecked" value="0"/>

<div class="d-lg-flex flex-row">

    <div class="p-3 flex-column" style="width:280px;">
        <?=$this->renderSaveToolbar(true);?>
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
            <table style="width:100%;" >
                <tr>
                    <td style="width:15%"><?php echo $this->form->getLabel('job_num');?></td>
                    <td style="width:85%"><?php echo $this->form->getInput('job_num');?></td>
                </tr>
         
            </table>           
      
            <table style="width:100%">
                <tbody class="hours">
                    <tr>
                        <th style="width:7.5%">Day</th>
                        <th style="width:7.5%">Date</th>
                        <th style="width:9.4%">Holiday</th>
                        <th style="width:9.4%">PTO</th>
                        <th style="width:9.4%">FSR</th>
                        <th style="width:9.4%">TSR/ER</th>
                        <th style="width:9.4%">Customer Support</th>
                        <th style="width:9.4%">Job Prep </th>
                        <th style="width:9.4%">Training</th>
                        <th style="width:9.4%">OTHER</th>
                        <th style="width:9.4%">Total Hours</th>
                    </tr>




                    <?php 
                        //include the hours template 
                        include('hourshome.php');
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
                <td style="width:22%">Home Office</td>
                <td style="width:22%">Date:</td>
                <td style="width:34%"><?php echo date_format($today, 'm/d/Y');?></td>
            </tr>
            <tr style="height: 60px">
                <td style="width:22%">Copy To:</td>
                <td style="width:22%"><?php echo $this->mngr;?></td>
                <td style="width:22%">Customer Signature:</td>
                <td style="width:34%"><?php echo $emp_name;?></td>
            </tr>
        </table>
        </div>
       
        <div class="visually-hidden">
            <?php 
                echo $this->form->getInput('timesheetId');
            
                //set a new form field and value for the caller of this page
                $isMngerField = new SimpleXMLElement('<field name="mngr_code" type="hidden" />');
                $this->form->setField($isMngerField);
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

<script>
const settings = <?php echo json_encode($allDays);?>
</script>
<script>
let currentIndex = <?php echo json_encode($current_index);?>
</script>

<script src="../../media/com_ksbcomponent/js/timesheethome.js?v=<?php echo $jsVersion;?>">
</script>

<script src="../../media/com_ksbcomponent/js/universal-timesheet.js?v=<?php echo $jsVersion;?>">
</script>

