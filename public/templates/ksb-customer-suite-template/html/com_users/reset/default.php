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

<div class="reset<?php echo $this->pageclass_sfx; ?> login">
	<?php if ($this->params->get('show_page_heading')) : ?>
		<div class="page-header">
			<h1>
				<?php echo $this->escape($this->params->get('page_heading')); ?>
			</h1>
		</div>
	<?php endif; ?>
	<form id="user-registration" action="<?php echo JRoute::_('index.php?option=com_users&task=reset.request'); ?>" method="post" class="form-validate form-vertical well">
        <h1>Password Reset</h1>
        <p>
           Please enter the email address used for your <?php echo $sitetitle; ?> account. A verification code will be emailed to you.
           Once you have received the verification code, you will be able to choose a new password for your account.
        </p>
        <p>
           The email address you enter must match the address associated with your account profile.
        </p>
            
        <fieldset>
            <div class="control-group">
                <div class="control-label">
                    <label id="jform_email-lbl" for="jform_email" class="hasPopover required" title="" data-content="Please enter the email address associated with your User account.<br />A verification code will be sent to you. Once you have received the verification code, you will be able to choose a new password for your account." data-original-title="Email Address">
                        Email Address (used for account access)</label>
                </div>
                <div class="controls">
                    <input type="text" name="jform[email]" id="jform_email" value="" class="validate-username required" size="30" required="required" aria-required="true">
                </div>
            </div>
        </fieldset>
		<div class="control-group">
			<div class="controls">
				<button type="submit" class="btn btn-primary validate">
                    Request New Password
				</button>
			</div>
		</div>
		<?php echo JHtml::_('form.token'); ?>
	</form>
</div>
<div class="login-footer-msg">
    If you have forgotten your email address, please contact: <a href="mailto:<?=$params->get('supportemail')?>"><?=$params->get('supportemail')?></a>
</div>
<script>
    document.title = 'Reset Password - <?php echo $sitetitle; ?>';
</script>