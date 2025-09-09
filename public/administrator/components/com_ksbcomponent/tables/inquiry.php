<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_wtprocessor
 *
 * @copyright   Copyright (C) 2022 - KSB, Inc.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */
// No direct access
use Joomla\CMS\Table\Table;

defined('_JEXEC') or die('Restricted access');

/**
 * Hello Table class
 *
 * @since  0.0.1
 */
class KsbComponentTableInquiry extends Table
{
    function __construct(&$db)
    {
        parent::__construct('#__ksb_inquiry_form', 'inquiry_no', $db);
    }

}