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

// This page hides the notice and instead turns into into a corresponding message in the page body
?>
<div class="reset-confirm<?php echo $this->pageclass_sfx; ?> login">
	<?php if ($this->params->get('show_page_heading')) : ?>
		<div class="page-header">
			<h1>
				<?php echo $this->escape($this->params->get('page_heading')); ?>
			</h1>
		</div>
	<?php endif; ?>
	<form action="<?php echo JRoute::_('index.php?option=com_users&task=reset.confirm'); ?>" method="post" class="form-validate form-vertical well">
        <fieldset>
            <p>An email has been sent to your email address. The email has a verification code, please paste the
                verification code in the field below to prove that you are the owner of this account.</p>
            <div class="control-group">
                <div class="control-label">
                    <label id="jform_username-lbl" for="jform_username" class="hasPopover required" title="Username"
                           data-content="Enter your email.">
                        Email Address<span class="star">&#160;*</span></label>
                </div>
                <div class="controls">
                    <input type="text" name="jform[username]" id="jform_username" value="" class="required" size="30"
                           required aria-required="true"/>
                </div>
            </div>

            <div class="control-group">
                <div class="control-label">
                    <label id="jform_token-lbl" for="jform_token" class="hasPopover required" title="Verification Code"
                           data-content="Enter the password reset verification code you received by email.">
                        Verification Code<span class="star">&#160;*</span></label>
                </div>
                <div class="controls">
                    <input type="text" name="jform[token]" id="jform_token" value="" class="required" size="32" required
                           aria-required="true"/>
                </div>
            </div>
        </fieldset>
        <div class="control-group">
            <div class="controls">
                <button type="submit" class="btn btn-primary validate"> <?php echo JText::_('JSUBMIT'); ?></button>
            </div>
        </div>
        <?php echo JHtml::_('form.token'); ?>
	</form>
</div>
