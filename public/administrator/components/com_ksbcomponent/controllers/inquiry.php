<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_ksbcomponent
 *
 * @copyright   Copyright (C) 2022 - KSB, Inc.
 */

// No direct access to this file
use Joomla\CMS\MVC\Controller\FormController;

defined('_JEXEC') or die('Restricted access');

class KsbComponentControllerInquiry extends FormController
{

    public function getModel($name = 'Inquiry', $prefix = 'KsbComponentModel', $config = array('ignore_request' => true))
    {
        $model = parent::getModel($name, $prefix, $config);
        return $model;
    }
}