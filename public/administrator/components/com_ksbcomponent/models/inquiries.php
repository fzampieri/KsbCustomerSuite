<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_ksbcomponent
 *
 * @copyright   Copyright (C) 2022 - KSB, Inc.
 */
// No direct access to this file
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\MVC\Model\ListModel;
/**
 *WtProcessorList Model
 *
 * @since  0.0.1
 */
class KsbComponentModelInquiries extends ListModel {


    public function __construct($config = array(), \Joomla\CMS\MVC\Factory\MVCFactoryInterface $factory = null)
    {
        parent::__construct($config, $factory);
        $option = array(); //prevent problems
        $db = require(JPATH_COMPONENT_ADMINISTRATOR . '/helpers/externalDbo.php');
        parent::setDbo($db);
    }

    /**
     * Method to build an SQL query to load the list data.
     *
     * @return      string  An SQL query
     */
    protected function getListQuery() {
        // Initialize variables.
        $db = $this->getDbo();
        $query = $db->getQuery(true);

        // Create the base select statement.
        $query->select('*')
            ->from($db->quoteName('#__ksb_inquiry_form'));
        return $query;
    }
}