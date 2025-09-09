
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/form.css"/>

<?php 

use Joomla\CMS\HTML\HTMLHelper; 
use Joomla\CMS\Factory;

//get the timesheet items from the db 

    $items = $this->timesheets;
    $days = $this->days;

    ?>
    
    <form action="<?= JRoute::_('index.php?option=com_ksbcomponent&view=timesheet')?>" method="post" id="adminForm" name="adminForm">
    <?=HTMLHelper::_('form.token');?>
    <input type="hidden" name="option" value="com_ksbcomponent">
    <input type="hidden" name="task" value=""/>
    <input type="hidden" name="boxchecked" value="0"/>

        <div class="d-lg-flex flex-row">

            <div class="p-3 flex-column" style="width: 280px;">
                    <div class="flex">
                    <ul>
                            

                            <?php foreach ($items as $i => $row) : 
                                $rowObj = (object)$row; ?>
                                <li><?php echo HTMLHelper::_('grid.id', $i, $rowObj->timesheetId.'|'.$rowObj->is_home_office );?><label for="cb<?php echo ($i); ?>"><?php echo $rowObj->title;?></label></li>
                            <?php endforeach; ?>
                    </ul>
                    </div>
            
                
                 <div id="timesheetToolbar">
                        <?= $this->renderSidebar(); ?>
                </div>             
            </div>            
            <div class="p-3 flex-fill ">
                <h1 class="d-inline-flex flex-row">Timesheet Report Portal</h1>
                
                <p> Submit Your Weekly Timesheets</p>
                <div id="timesheet-container" class="container">
                <?php
                foreach($items as $i => $row):
                    $rowObj = (object)$row;
                    

                    if($rowObj ->is_home_office == 0)
                    {
                        //want to display the job site timesheet 
                        include 'timesheetlanding.php';
                        
                    }
                    else 
                    {
                        //want to display the home office timesheet
                        include 'timesheethomelanding.php';
                        
                    }
                endforeach
                ?>
                </div>
            </div>
        </div>
    </form>



<script src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>



<script src="../../../media/com_ksbcomponent/js/toggle-items.js"></script>