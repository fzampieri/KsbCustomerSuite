<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_users
 *
 * @copyright   Copyright (C) 2005 - 2020 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

JHtml::_('behavior.keepalive');
JHtml::_('behavior.formvalidator');

$app = JFactory::getApplication();
$params = $app->getTemplate(true)->params;
$sitetitle = $params->get("sitetitle", "Resource Center");
?>

<div class="registration<?php echo $this->pageclass_sfx; ?>">
	<?php if ($this->params->get('show_page_heading')) : ?>
		<div class="page-header">
			<h1><?php echo $this->escape($this->params->get('page_heading')); ?></h1>
		</div>
	<?php endif; ?>
	<form id="member-registration" action="<?php echo JRoute::_('index.php?option=com_users&task=registration.register'); ?>" method="post" class="form-vertical well" enctype="multipart/form-data">
        <fieldset>
            <legend>Account Profile Setup</legend>

            <div class="control-group">
                <div class="control-label">
                    <label id="jform_name-lbl" for="jform_name" class="required" title="" data-content="Enter your full name." data-original-title="Name"> Name</label>
                </div>
                <div class="controls">
                    <input type="text" name="jform[name]" id="jform_name" value="<?php echo $this->form->getValue('name') ?>" class="required" size="30" required="" aria-required="true" />
                </div>
            </div>

            <div class="control-group">
                <div class="control-label">
                    <label id="jform_com_fields_company-lbl" for="jform_com_fields_company" class="required"> Company</label>
                </div>
                <div class="controls">
                    <input type="text" name="jform[com_fields][company]" id="jform_com_fields_company" value="<?php echo $this->form->getValue('company', 'com_fields') ?>" class="required" required="" aria-required="true" />
                </div>
            </div>

            <div class="control-group">
                <div class="control-label">
                    <label id="jform_email1-lbl" for="jform_email1" class="required" title="" data-content="Enter your email address." data-original-title="Email Address"> Email Address</label>
                </div>
                <div class="controls">
                    <input type="email" name="jform[email1]" class="validate-email required" id="jform_email1" value="<?php echo $this->form->getValue('email1') ?>" size="30" autocomplete="email" required="" aria-required="true" />
                </div>
            </div>

            <div class="control-group">
                <div class="control-label">
                    <label id="jform_email2-lbl" for="jform_email2" class="hasPopover required" title="" data-content="Confirm your email address." data-original-title="Confirm Email Address">
                        Confirm Email Address
                    </label>
                </div>
                <div class="controls">
                    <input type="email" name="jform[email2]" class="validate-email required" id="jform_email2" value="<?php echo $this->form->getValue('email2') ?>" size="30" required="" aria-required="true" />
                </div>
            </div>

            <div class="control-group">
                <div class="control-label">
                    <label id="jform_password1-lbl" for="jform_password1" class="required" title="" data-content="Enter your desired password." data-original-title="Password"> Create Password</label>
                </div>
                <div class="controls">
                    <input
                        type="password"
                        name="jform[password1]"
                        id="jform_password1"
                        value="<?php echo $this->form->getValue('password1') ?>"
                        autocomplete="off"
                        class="validate-password required"
                        size="30"
                        maxlength="99"
                        required=""
                        aria-required="true"
                    />
                </div>
            </div>

            <div class="control-group">
                <div class="control-label">
                    <label id="jform_password2-lbl" for="jform_password2" class="required" title="" data-content="Confirm your password." data-original-title="Confirm Password"> Confirm Password</label>
                </div>
                <div class="controls">
                    <input
                        type="password"
                        name="jform[password2]"
                        id="jform_password2"
                        value="<?php echo $this->form->getValue('password2') ?>"
                        autocomplete="off"
                        class="validate-password required"
                        size="30"
                        maxlength="99"
                        required=""
                        aria-required="true"
                    />
                </div>
            </div>
        </fieldset>

		<div class="control-group">
			<div class="controls">
				<button type="submit" class="btn btn-primary validate" style="margin-bottom: 5px;">
					Request Access
				</button>
				<a class="btn" href="<?php echo JRoute::_(''); ?>" title="<?php echo JText::_('JCANCEL'); ?>">
					<?php echo JText::_('JCANCEL'); ?>
				</a>
				<input type="hidden" name="option" value="com_users" />
				<input type="hidden" name="task" value="registration.register" />
			</div>
		</div>
		<?php echo JHtml::_('form.token'); ?>
	</form>
	<script>
        document.title = 'Register - KSB <?php echo $sitetitle; ?>';
		$('#member-registration').submit(function(eventObj) {
			const username = $('#jform_email1').val();
			$(this).append('<input type="hidden" name="jform[username]" value="'+ username + '">');
			return true;
		});
	</script>
</div>
