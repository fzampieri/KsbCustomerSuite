<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-grid.min.css" integrity="sha512-2cWcZ9cbPMZFm2inlFOhwsBVbNMmNxKBtVXqL8OY9tXCZahhnIfXMxPCzpKqiHF2I2mOiNHNXEDUDglwd+4uYw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.1/css/bootstrap-utilities.min.css" integrity="sha512-cfwnOJPyV+wKMunF+AeiFo+CJX+AN3xF+DyT7TQ0P9/RjcVM9ZlRFoN6m6ZjU+avqGKL8w8hKFXkdjSk8CDl0A==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 

<link rel="stylesheet" href="../../../media/com_ksbcomponent/css/form.css"/>
<?php 

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Factory;

?>

<form action="<?=JRoute::_('index.php?option=com_ksbcomponent&view=servicequoteestimate')?>"
method="post" id="adminForm" name="adminForm">
<?HTMLHelper::_('form.token');?>
<input type="hidden" name="option" value="com_ksbcomponent"/>
<input type="hidden" name="task" value=""/>
<input type="hidden" name="boxchecked" value="0"/>

<div class="d-lg-flex flex-row">
    <div class="p-3 flex-column" style="width:280px;">
        <div class="flex">
            <ul>

            </ul>
        </div>

        <div id="ratesToolbar">
            <p> some text to test this toolbar f'nly</p>
            <?= $this->renderRatesToolbar();?>
        </div>
    </div>

    <div class="p-3 flex-fill">
        <h1 class="d-inline-flex flex-row">Update Rates</h1>

        <p>Create a new set of Quote Rates</p>
        <div id="rates-container" class="container">
            <?php 
                include 'rateslanding.php';
            ?>
        </div>
    </div>
</div>
</form>

<script src="https://code.jquery.com/jquery-3.6.3.min.js"
        integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>

<script src="../../../media/com_ksbcomponent/js/toggle-items.js"></script>