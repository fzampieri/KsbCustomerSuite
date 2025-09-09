<?php
/**
 * @package     Joomla.Site
 * @subpackage  com_users
 *
 * @copyright   Copyright (C) 2005 - 2020 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;
$app = JFactory::getApplication();
$lastMessage = $app->getMessageQueue()[0]['message'];
$params = $app->getTemplate(true)->params;
?>
<div class="registration-complete<?php echo $this->pageclass_sfx; ?>">

    <?php if ($lastMessage == JText::_('COM_USERS_REGISTRATION_COMPLETE_VERIFY')): ?>
        <h1>
            Please verify your email address
        </h1>
        <p>
            Thank you for providing the information needed to setup
            access to the <?php echo $params->get("sitetitle", "Resource Center"); ?>. You must confirm your email before <?=$params->get('companyname')?> receives your request.
            A verification link has been sent to the email address you entered.
            Note that you must verify the account by selecting the verification link
            when you get the email. After verification, please allow up to 3 business days for
            your account to be activated. A notification will sent to
            the email address you provided when the account becomes active.
        </p>
        <p>
            If you have any questions about this process, please contact
            <?=$params->get('supportemail')?>
        </p>
    <?php elseif ($lastMessage == JText::_('COM_USERS_REGISTRATION_VERIFY_SUCCESS')): ?>
        <h1>
            Thank you.
        </h1>
        <p>
            Your email address has been verified and your submission has been received at <?=$params->get('companyname')?> Please allow up to
            3 business days for your account to be activated. A notification will sent to the email address you provided
            when the account becomes active.
        </p>
        <p>
            If you have any questions about this process, please contact
            <?=$params->get('supportemail')?>
        </p>
    <?php endif ?>
</div>
<?php if ($lastMessage ==  JText::_('COM_USERS_REGISTRATION_COMPLETE_VERIFY') || $lastMessage == JText::_('COM_USERS_REGISTRATION_VERIFY_SUCCESS')): ?>
<script>
    $('#system-message-container').hide();
</script>
<?php endif ?>
