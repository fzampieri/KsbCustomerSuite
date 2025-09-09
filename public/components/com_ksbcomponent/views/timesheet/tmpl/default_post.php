
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/form.css"/>


<?php 
// defined('_JEXEC') or die('Restricted access');
// define('JPATH_BASE', __DIR__);
// require_once JPATH_BASE . '/includes/defines.php';
// require_once JPATH_BASE . '/includes/framework.php';

use Joomla\CMS\HTML\HTMLHelper; 
use Joomla\CMS\Factory;

//get the timesheet items from the db 

    $itemsAll = $this -> AdminTimesheets;

    $masterDate = $this->getModel()->getMasterTimesheetDate();

    $items = $itemsAll[0];
    $itemsDetailed = $itemsAll[1];

    $days =  $this->getModel()->getDates();    

    $weekOneItems = array();
    $weekTwoItems = array();
    $weekOneItemsDetailed = array();
    $weekTwoItemsDetailed = array();

    foreach($itemsDetailed as $key =>$val)
    {
        if($val['week_number'] == 1 ) 
        {
            $weekOneItemsDetailed += array($key => $val);
        }
        else 
        {
            $weekTwoItemsDetailed += array($key => $val);
        }
    }

    foreach($items as $key =>$val)
    {
        if($val['week_number'] == 1 ) 
        {
            $weekOneItems += array($key => $val);
        }
        else 
        {
            $weekTwoItems += array($key => $val);
        }
    }


   $timesheetArrays1 = array_chunk($weekOneItemsDetailed, 7, false);
   $timesheetArrays2 = array_chunk($weekTwoItemsDetailed, 7, false);

   $weekly_timesheets1 = array();
   $weekly_timesheets2 = array();
   foreach($timesheetArrays1 as $key => $val)
   {
        foreach($val as $keyName => $value)
        {
            $weekly_timesheets1 += array($key => array_slice($val, 0,1));
        }
       
   }

   foreach($timesheetArrays2 as $key => $val)
   {
        foreach($val as $keyName => $value)
        {
            $weekly_timesheets2 += array($key => array_slice($val, 0,1));
        }
   }

   $weekOneItems = array_values($weekOneItems);
   $weekTwoItems = array_values($weekTwoItems);

?>

<form action="<?= JRoute::_('index.php?option=com_ksbcomponent&view=timesheet')?>" 
method="post" id="adminForm" name="adminForm" enctype="multipart/form-data">
                    <?=HTMLHelper::_('form.token');?>
                    <input type="hidden" name="option" value="com_ksbcomponent">
                    <input type="hidden" name="task" value=""/>
                    <input type="hidden" name="boxchecked" value="0"/>
                    

    <div class="d-lg-flex flex-row">

        <div class="p-3 flex-column" style="width: 280px;">
                <div id="masterTimesheetToolbar">
                    <?php echo $this->form->getLabel('postedTimesheetDate');?>
                    <?php echo $this->form->getInput('postedTimesheetDate');?>
                    <?=$this->renderMasterToolbar();?>
                </div>
                <div class="flex">

                    <ul >
                        <li><?php echo HTMLHelper::_('grid.id', 0, $weekOneItems[0]['week_number']. '|' . $masterDate);?><label for="cb0"><?php echo $weekOneItems[0]['title'];?></label></li>
                            <ul class="collapsible">
                                <?php foreach($weekly_timesheets1 as $key => $val)
                                {
                                        foreach($val as $keyName => $value)
                                        {
                                ?>          <li><?php echo HTMLHelper::_('grid.id',$key + 2,$value['timesheetId'] . "|" . $value['ishomeoffice']);?><label for="cb<?php echo ($key +2)?>"><?php echo $value['emp_name']. ' '. $value['timesheetId'];?></label></li>
                            
                                <?php   }
                                }
                                ?>
                            </ul>
                    </ul>
                    <ul >
                        <li><?php echo HTMLHelper::_('grid.id', 1, $weekTwoItems[0]['week_number']. '|' .$masterDate);?><label for="cb1"><?php echo $weekTwoItems[0]['title'];?></label></li>
                            <ul class="collapsible" >
                                <?php foreach($weekly_timesheets2 as $key => $val)
                                {
                                        foreach($val as $keyName => $value)
                                        {
                                ?>          <li><?php echo HTMLHelper::_('grid.id',$key + 2 + count($weekly_timesheets1),$value['timesheetId'] . "|" . $value['ishomeoffice']);?><label for="cb<?php echo ($key + 2 + count($weekly_timesheets1))?>"><?php echo $value['emp_name']. ' '. $value['timesheetId'];?></label></li>
                            
                                <?php   }
                                }
                                ?>
                            </ul>
                    </ul>
                </div>
        </div>

        <div class="p-3 flex-fill ">
            <h1 class="d-inline-flex flex-row">Timesheet Report Portal</h1>
            
            <p> Post Team's Weekly Timesheets</p>

            <div id="timesheet-container" class="container">
               <?php include 'post.php'; ?>
            </div>
        </div>
    </div>
    <?php echo JHtml::_('form.token');?>
</form>

<script src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>


<script> 
const masterDate = <?php echo json_encode($masterDate);?>

//get the current date value and set the form field to value 
    $('#jform_postedTimesheetDate').val(masterDate);
</script>

<script src="../../../media/com_ksbcomponent/js/toggle-items.js"></script>