<?php 
defined('_JEXEC') or die;
$currentManagers = $this->currentManagers;
JHtml::_('behavior.formvalidator');
?>

<form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=regionalmanagers');?>"
method="post" id="adminForm" name="adminForm" class="form-validate">
    <h1> Update Manager Details </h1>

    <div id="regional-managers-container" class="container">
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            
            <div class="control-group">
                <div class="control-label">
                    <label id="jform_managers-lbl" for="jform_managers"> Current Manager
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

        <hr>
        <hr>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <div class="control-group">
                <div class="control-label">
                    <label id="jform_regional_manager-lbl" for="jform_regional_manager" class="required">
                        New Application Type
                    <span class="star" aria-hideen="true">&nbsp;*</span>
                    </label>
                </div>
                <div class="controls">
                    <?php echo $this->form->getInput('application_type');?>
                </div>
            </div>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <div class="control-group">
                <div class="control-label">
                    <label id="jform_regional_manager-lbl" for="jform_regional_manager" class="required">
                        New Manager Name
                    <span class="star" aria-hideen="true">&nbsp;*</span>
                    </label>
                </div>
                <div class="controls">
                    <?php echo $this->form->getInput('regional_manager');?>
                </div>
            </div>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <div class="control-group">
                <div class="control-label">
                    <label id="jform_regional_number-lbl" for="jform_regional_number" class="required">
                        New Manager Phone #
                    <span class="star" aria-hideen="true">&nbsp;*</span>
                    </label>
                </div>
                <div class="controls">
                    <?php echo $this->form->getInput('regional_number');?>
                </div>
            </div>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <div class="control-group">
                <div class="control-label">
                    <label id="jform_regional_email-lbl" for="jform_regional_email" class="required">
                        New Manager Email
                    <span class="star" aria-hideen="true">&nbsp;*</span>
                    </label>
                </div>
                <div class="controls">
                    <?php echo $this->form->getInput('regional_email');?>
                </div>
            </div>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <div class="control-group">
                <div class="control-label">
                    <label id="jform_territory_email-lbl" for="jform_territory_email" class="required">
                        New National Sales Email
                    <span class="star" aria-hideen="true">&nbsp;*</span>
                    </label>
                </div>
                <div class="controls">
                    <?php echo $this->form->getInput('territory_email');?>
                </div>
            </div>
        </div>
        <div class="control-group flex flex-row align-items-top gap-2 mt-2 mb-2 w-full">
            <div class="control-group">
                <div class="control-label">
                    <label id="jform_application_email-lbl" for="jform_application_email" class="required">
                        New Application Engineer Email
                    <span class="star" aria-hideen="true">&nbsp;*</span>
                    </label>
                </div>
                <div class="controls">
                    <?php echo $this->form->getInput('application_email');?>
                </div>
            </div>
        </div>
        <button type="button" class="btn btn-primary" onclick="Joomla.submitbutton('Regionalmanagers.updateManager')">Save</button>
        <input type="hidden" name="task"/>
        <?php echo JHtml::_('form.token');?>
    </div>
</form>