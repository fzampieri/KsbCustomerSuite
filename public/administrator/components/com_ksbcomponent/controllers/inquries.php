<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_ksbcomponent
 *
 * @copyright   Copyright (C) 2022 - KSB, Inc.
 */
// No direct access to this file
defined('_JEXEC') or die('Restricted access');
use \Joomla\CMS\MVC\Controller\AdminController;

// AdminController === JControllerAdmin
class KsbComponentControllerInquiries extends AdminController {
    /**
     * Proxy for getModel.
     *
     * @param string $name The model name. Optional.
     * @param string $prefix The class prefix. Optional.
     * @param array $config Configuration array for model. Optional.
     *
     * @return  object  The model.
     *
     * @since   1.6
     */
    public function getModel($name = 'Inquiry', $prefix = 'KsbComponentModel', $config = array('ignore_request' => true))
    {
        return parent::getModel($name, $prefix, $config);
    }
}