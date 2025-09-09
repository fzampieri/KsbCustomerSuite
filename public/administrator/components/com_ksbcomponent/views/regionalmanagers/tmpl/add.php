<?php 
defined('_JEXEC') or die;
JHtml::_('behavior.formvalidator');
?>

<form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=regionalmanagers');?>" method="post" id="adminForm" 
name="adminForm" class="form-validate"> 
    <h1> Add New Record </h1>

    <div id="regional-managers-container" class="container">
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <?php echo $this->form->renderField('application_type');?>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <?php echo $this->form->renderField('regional_manager');?>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <?php echo $this->form->renderField('regional_number');?>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <?php echo $this->form->renderField('regional_email');?>
        </div>        
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <?php echo $this->form->renderField('territory_email');?>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <?php echo $this->form->renderField('application_email');?>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <?php echo $this->form->renderField('county');?>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <?php echo $this->form->renderField('state');?>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <?php echo $this->form->renderField('zip_code');?>
        </div>
        <button type="button" class="btn btn-primary" onclick="Joomla.submitbutton('Regionalmanagers.submitRecord')">Save</button>
        <input type="hidden" name="task"/>
        <?php echo JHtml::_('form.token');?>
    </div>
</form>

