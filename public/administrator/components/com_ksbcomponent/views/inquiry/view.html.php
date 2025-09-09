<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_ksbcomponent
 *
 * @copyright   Copyright (C) 2022 - KSB Inc.
 */

// No direct access to this file
use Joomla\CMS\MVC\View\HtmlView;

defined('_JEXEC') or die('Restricted access');

class KsbComponentViewInquiry extends HtmlView
{
    /**
     * View form
     *
     * @var         form
     */
    protected $form = null;

    public function display($tpl = null)
    {
        // Get the Data
        $this->form = $this->get('Form');
        $this->item = $this->get('Item');

        if (count($errors = $this->get('Errors'))) {
            JError::raiseError(500, implode('<br />', $errors));
            return false;
        }

        // Set the toolbar
        $this->addToolBar();
        // Display the template
        parent::display($tpl);
    }

    /**
     * Add the page title and toolbar.
     *
     * @return  void
     *
     * @since   1.6
     */
    protected function addToolBar()
    {
        $input = JFactory::getApplication()->input;

        // Hide Joomla Administrator Main menu
        $input->set('hidemainmenu', true);


        $title = "Edit Inquiry";

        JToolbarHelper::title($title, 'Inquiry');
        JToolbarHelper::save('inquiry.save');
        JToolbarHelper::cancel(
            'inquiry.cancel',
            'JTOOLBAR_CANCEL'
        );
    }
}