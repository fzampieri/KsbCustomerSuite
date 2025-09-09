<?php 

use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Toolbar\Toolbar;
use Joomla\CMS\Toolbar\ToolbarButton\CustomButton;
use Joomla\CMS\Factory;


defined('_JEXEC') or die();

class KsbComponentViewRegionalmanagers extends HtmlView
{
    protected $form = null; 

    function display($tpl = null)
    {
        $document = JFactory::getDocument();
        $document->addStyleSheet("https://unpkg.com/tabulator-tables@4.9.3/dist/css/bootstrap/tabulator_bootstrap4.min.css");
        $document->addStyleSheet("/media/templates/administrator/atum/css/template.css");
        $document->addStyleDeclaration("
            [data-bs-theme='dark'] .tabulator-row:nth-child(even){
                background-color:var(--body-bg) !important;
            }
            [data-bs-theme='dark'] .tabulator-row:nth-child(odd){
                background-color:var(--secondary-bg) !important;
            }
            [data-bs-theme='dark'] .tabulator-row{
                color: var(--body-color);
            }
            [data-bs-theme='dark'] .tabulator-footer{
                background-color: var(--tertiary-bg);
                color: var(--light-text-emphasis); 
                border-top: none;
            }
            [data-bs-theme='dark'] .tabulator .tabulator-col{
                color: var(--light-text-emphasis) !important;
                background-color:var(--body-bg) !important;
            }
        ");

        $this->form = $this->get('Form');

        $this->currentManagers = $this->get('CurrentManagers');

        $this->record = $this->get('Record');

        if(count($errors = $this->get('Errors')))
        {
            JError::raiseError(500, implode('<br />', $errors));
            return false;
        }

        $this->addToolBar();
        parent::display($tpl);
    }

    protected function addToolBar()
    {
        // JToolbarHelper::title("Regional Managers");
        JToolbarHelper::custom("regionalmanagers.addRedirect", 'icon-plus', '', 'Add', false);
        JToolbarHelper::custom("regionalmanagers.updateManagerRedirect", 'icon-user', '',"Update Manager Details", false);
        // JToolbarHelper::custom('Regionalmanagers.deleteCounty', 'icon-trash','', 'Remove County',false);
        JToolbarHelper::custom('Regionalmanagers.deleteManagerRedirect', 'icon-trash','','Remove Manager',false);
    }
}

?>