<?php 
defined('_JEXEC') or die;
$item = $this->record;
$this->form->bind($item);
$id = $item["id"];
JHtml::_('behavior.formvalidator');
?>

<script src="https://code.jquery.com/jquery-3.6.3.min.js" integrity="sha256-pvPw+upLPUjgMXY0G+8O0xUf+/Im1MZjXxxgOcBQBXU=" crossorigin="anonymous"></script>


<form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=regionalmanagers');?>" method="post" id="adminForm" 
name="adminForm" class="form-validate">
    <h1> Delete Record </h1>
    <p><b>You are permanently deleting this record!</b></p>
    <p> Please use the update feature if you don't want to delete records </p>

    <div id="regional-managers-container" class="container">
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <div class="control-group">
                <div class="control-label">
                    <?php echo $this->form->getLabel('application_type');?>
                </div>
                <div class="controls">
                    <input type="text" name="jform[application_type]" id="jform_application_type" 
                    value="<?php echo $item["application_type"];?>" class="form-control inputbox required" required readonly>
                </div>
            </div>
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
            <div class="control-group">
                <div class="control-label">
                    <?php echo $this->form->getLabel('state');?>
                </div>
                <div class="controls">
                    <input type="text" name="jform[state]" id="jform_state" 
                    value="<?php echo $item["state"];?>" class="form-control inputbox required" required readonly>
                </div>
            </div>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <?php echo $this->form->renderField('zip_code');?>
        </div>
        <button type="button" class="btn btn-danger" onclick="Joomla.submitbutton('Regionalmanagers.deleteRecord')">Delete</button>
        <input type="hidden" name="task"/>
        <input type="hidden" name="jform[id]" id="jform_id" value="<?php echo $id; ?>"/>
        <?php echo JHtml::_('form.token');?>
    </div>
</form>

<script>

    $(document).ready(function(){
        $('#adminForm :input').each(function(){
            $(this).prop('readonly',true);
        });
    })

</script>

