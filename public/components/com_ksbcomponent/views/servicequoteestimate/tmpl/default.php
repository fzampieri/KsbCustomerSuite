<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/form.css"/>
<?php
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Factory;

//get service quote estimates for the logged in user
$items = $this->userSQEs;

?>

<form action="<?=JRoute::_('index.php?option=com_ksbcomponent&view=servicequoteestimate')?>" method="post" id="adminForm" name="adminForm">
<?=HTMLHelper::_('form.token');?>
<input type="hidden" name="option" value="com_ksbcomponent"/>
<input type="hidden" name="task" value=""/>
<input type="hidden" name="boxchecked" value="0"/>

<div class="d-lg-flex flex-row">
    <div class="p-3 flex-column" style="width:280px;">
        <div class="flex">
            <ul>
                <?php foreach ($items[0] as $i => $row):
                     $rowObj = (object)$row; ?>
                     <li><?php echo HTMLHelper::_('grid.id', $i, $rowObj->estimate_num);?><label for="cb<?php echo($i); ?>"><?php echo $rowObj->estimate_num;?></label></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div id="sqeToolbar">
            <?= $this->renderSidebar();?>
        </div>
    </div>

    <div class="p-3 flex-fill ">
        <h1 class="d-inline-flex flex-row">Service Quote Estimate</h1>
        
        <p>Create a new service quote for a customer</p>
        <div id="sqe-container" class="container">
            <?php
                foreach($items[0] as $i => $row):
                    $rowObj = (object)$row;
                    include 'sqelanding.php';

                endforeach
            ?>
        </div>
    </div>
</div>
</form>

<script src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

<script src="../../../media/com_ksbcomponent/js/toggle-items.js"></script>


