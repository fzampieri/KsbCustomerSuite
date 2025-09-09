<?php 
defined('_JEXEC') or die;
$currentManagers = $this->currentManagers;
JHtml::_('behavior.formvalidator');
?>

<form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=regionalmanagers');?>"
method="post" id="adminForm" name="adminForm" class="form-validate">
    <h1> Remove Manager </h1>

    <p> <b>You are permanently removing all records related to this manager!<b></p>
    <p> If you want to assign a new manager to 
        these locations please use the "Update Manager Details" tool. </p>

    <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
        <?php echo $this->form->renderField('application_type');?>
    </div>
    <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full"> 
        <div class="control-group">
            <div class="control-label">
                <label for="managers"> Manager to Delete
                <span class="star" aria-hideen="true">&nbsp;*</span>
                </label>
            </div>
            <div class="controls">
                <select id="jform_managers" name="jform[managers]" class="form-select inputbox required">
                    <?php foreach($currentManagers as $manager){
                    ?>
                    <option value="<?php echo $manager["regional_manager"];?>"><?php echo $manager["regional_manager"];?></option>
                    <?php }?>
                </select>
            </div>
        </div>
    </div>
    
    <button type="button" class="btn btn-danger" onclick="Joomla.submitbutton('Regionalmanagers.deleteManager')">Delete</button>
    <input type="hidden" name="task"/>
    <?php echo JHtml::_('form.token');?>
</form>