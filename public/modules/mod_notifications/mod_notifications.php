<?php
/**
 * @package    mod_notifications
 *
 * @author     Grant Klich <grant.klich@gmail.com
 * @copyright  2026 KSB Inc.
 */
// No direct access to this file
defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;

require ModuleHelper::getLayoutPath('mod_notifications', $params->get('layout', 'default'));