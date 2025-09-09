<?php
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\MVC\Model\FormModel;

class KsbComponentModelInquiry extends FormModel
{

    public function __construct($config = array(), \Joomla\CMS\MVC\Factory\MVCFactoryInterface $factory = null)
    {
        parent::__construct($config, $factory);
        $option = array(); //prevent problems
        $db = require(JPATH_COMPONENT_ADMINISTRATOR . '/helpers/externalDbo.php');
        parent::setDbo($db);
    }

    public function getForm($data = array(), $loadData = true)
    {
        $form = $this->loadForm(
            'com_ksbcomponent.inquiry',  // just a unique name to identify the form
            'inquiry',                // the filename of the XML form definition
            // Joomla will look in the models/forms folder for this file
            array(
                'control' => 'jform',    // the name of the array for the POST parameters
                'load_data' => $loadData    // will be TRUE
            )
        );

        if (empty($form)) {
            $errors = $this->getErrors();
            throw new Exception(implode("\n", $errors), 500);
        }

        return $form;
    }

    protected function loadFormData()
    {
        // Check the session for previously entered form data.
        $data = JFactory::getApplication()->getUserState(
            'com_ksbcomponent.inquiry',    // a unique name to identify the data in the session
            array("telephone" => "0")    // prefill data if no data found in session
        );

        return $data;
    }

    public function insertFormData($validData): bool
    {
        $app = JFactory::getApplication();
        $data_obj = (object) $validData;
        return $this->getDbo()->insertObject('#__ksb_inquiry_form', $data_obj);
    }
}