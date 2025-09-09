<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_login
 *
 * @copyright   Copyright (C) 2005 - 2020 Open Source Matters, Inc. All rights reserved.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

JLoader::register('UsersHelperRoute', JPATH_SITE . '/components/com_users/helpers/route.php');

JHtml::_('behavior.keepalive');
JHtml::_('bootstrap.tooltip');

?>
<div class="btn-group">
    <a class="btn dropdown-toggle btn-primary" data-toggle="dropdown" href="#">
        <?php if ($params->get('greeting', 1)) : ?>
            <?php if (!$params->get('name', 0)) : ?>
                <?php echo JText::sprintf('Hello, %s', htmlspecialchars(explode(" ", $user->get('name'))[0], ENT_COMPAT, 'UTF-8')); ?>
            <?php else : ?>
                <?php echo JText::sprintf('Hello, %s', htmlspecialchars($user->get('username'), ENT_COMPAT, 'UTF-8')); ?>
            <?php endif; ?>
        <?php endif; ?>
        <span class="caret"></span>
    </a>
    <ul class="dropdown-menu pull-right login-mod-dropdown-body">
        <form action="<?php echo JRoute::_('index.php', true, $params->get('usesecure', 0)); ?>" method="post" id="login-form" class="form-vertical">
            <?php if ($params->get('greeting', 1)) : ?>
                <div>
                    <?php if (!$params->get('name', 0)) : ?>
                    <div>
                        <?php echo JText::sprintf('%s', htmlspecialchars($user->get('name'), ENT_COMPAT, 'UTF-8')); ?>
                    </div>
                    <?php endif; ?>
                    <?php if (!$params->get('username', 0)) : ?>
                    <div>
                        <?php echo JText::sprintf('%s', htmlspecialchars($user->get('username'), ENT_COMPAT, 'UTF-8')); ?>
                    </div>
                    <?php endif; ?>
                    <div>
                        <a href="/your-profile">Edit Profile</a>
                    </div>
                </div>
            <?php endif; ?>
            <?php if ($params->get('profilelink', 0)) : ?>
                <ul class="unstyled">
                    <li>
                        <a href="<?php echo JRoute::_('index.php?option=com_users&view=profile'); ?>">
                            <?php echo JText::_('MOD_LOGIN_PROFILE'); ?></a>
                    </li>
                </ul>
            <?php endif; ?>
            <div class="logout-button">
                <input type="submit" name="Submit" class="btn btn-primary" value="<?php echo JText::_('JLOGOUT'); ?>" />
                <input type="hidden" name="option" value="com_users" />
                <input type="hidden" name="task" value="user.logout" />
                <input type="hidden" name="return" value="<?php echo $return; ?>" />
                <?php echo JHtml::_('form.token'); ?>
            </div>
        </form>
    </ul>
    <script>
        // allows user interaction to dropdown login form without closing it
        $(document).on('click', '.header-position-0 .dropdown-menu', function (e) {
            e.stopPropagation();
        });
    </script>
</div>
