<?php 

defined('_JEXEC') or die('Restricted access'); 


use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Factory; 
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Toolbar\Toolbar;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\HTML\HTMLHelper;
// use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;


class KsbComponentViewTimesheet extends HtmlView
{

    public function display($tpl = null) 
    {

       $funcType = Factory::getApplication()->input->get('functype', 'default', 'STRING');
       $customFields = FieldsHelper::getFields('com_users.user', Factory::getUser(), true);

       $this ->signature = $this->get('Sig');

       $this ->mngr = $this->get('Manager');
       $this->customFields = $customFields;

       $this->days = $this->get('Dates');
              
       $this->timesheets = $this->get('Timesheets');

       $this->timesheet = $this->get('Timesheet');

       $this->previousTimesheets = $this->get('PreviousTimesheets');

       $this->submittedTimesheets = $this->get('SubmittedTimesheets');

       $this ->AdminTimesheets = $this->get('AdminTimesheets');

       $this->homeTimesheet = $this->get('HomeTimesheet');

       $this->mngr_code = $this->getValueByFieldName($customFields,"managercode");
       $this->team_name = $this->getValueByFieldName($customFields, "teamname");
       $this->team_loc = $this->getValueByFieldName($customFields,"teamloc");

       if(!$this->form = $this->get('form'))
            {
                echo "Can't load form<br>";
                return;
            }
        

       if($funcType === 'default')
       {
           
            
            HTMLHelper::_('formbehavior.chosen','select');
            JHtml::_('behavior.formvalidator');

            $this->form->bind($this->timesheet);

            
            $document = Factory::getDocument();
            $document->addStyleSheet(URI::root() . '/../../media/com_ksbcomponent/css/form.css');
            $document->addStyleDeclaration("
                .invalid {
                    border-color: red !important;
                }

            ");

            parent::display($tpl);
        }
        else 
        {
            
            $document = Factory::getDocument();
            $document->addStyleSheet("https://unpkg.com/tabulator-tables@4.9.3/dist/css/bootstrap/tabulator_bootstrap4.min.css");
            $document->addStyleDeclaration(".tabulator-tree-level-1 { color: #f75c1e; }");
            $document->addStyleDeclaration(".tabulator .tabulator-header .tabulator-col .tabulator-col-content .tabulator-col-title { white-space: normal; }");
            $document->addStyleDeclaration(".tabulator.table-striped:not(.table-dark) .tabulator-row:nth-child(2n) {
                background-color: #f2f7fb; 
            }");
            $document->addStyleDeclaration("
                .arrow-right {
                    display: inline-block;
                    margin-right: 7px;
                    width: 0px;
                    height: 0px;
                    border-top: 6px solid transparent;
                    border-bottom: 6px solid transparent;
                    border-left: 11px solid gray;
                }
                .arrow-down {
                    display: inline-block;
                    margin-right: 7px;
                    width: 0px;
                    height: 0px;
                    border-top: 11px solid gray;
                    border-right: 6px solid transparent;
                    border-left: 6px solid transparent;
                }
                .full-table-container {
                   clear: both;
                   height: 75vh; 
                   width: 95vw; 
                   margin-left: 50%;
                   transform: translateX(-50%);
                }
                .btn-stock-config, .btn-stock-config:active {
                   float: right;
                   clear: right;
                   width: 200px;
                   margin-bottom: 5px;
                   background: #f3d078;
                   background: -webkit-linear-gradient(top,#f7dfa5, #f0c14b52, #f0c14b);
                   background: linear-gradient(to bottom,#f7dfa5, #f0c14b52, #f0c14b);
                   color: black;
                }
                .btn-stock-config:hover {
                  background-position: initial;
                }
                
                div.tabulator-header div.tabulator-col-content {
                    padding: 0.5rem !important;
                }
                
                .tabulator-header-filter input { height: 25px; }
                
                .pdfobject-container { 
                     height: 85vh !important;
                 }
            ");
           
            parent::display($funcType);
        }
    }

    protected function renderCreateToolbar($ishome)
    {
        if($ishome)
        {
            JToolBarHelper::save('timesheet.createHome', "Save Home");
        }
        else
        {
            JToolBarHelper::save('timesheet.create',"Save New");
        }
        
       // JToolBarHelper::custom('timesheet.signature','','','Add Customer Sig');
        JToolBarHelper::cancel('timesheet.cancel',"Cancel");

        return Toolbar::getInstance()->render();
    }

    protected function renderMasterToolbar()
    {
        JToolBarHelper::custom('timesheet.previous','eye-open','',"View Timesheet", false);
        JToolBarHelper::custom('timesheet.download','download','',"Export Timesheet");

        return Toolbar::getInstance()->render();
    }

    protected function renderSidebar()
    {

        JToolBarHelper::editList('timesheet.edit',"Edit Timesheet");       
        JToolBarHelper::custom('timesheet.download','download','',"Export File");
        JToolBarHelper::custom('timesheet.submit','publish','', "Submit for Approval");
        JToolBarHelper::custom('timesheet.delete','delete' , '',"Delete Timesheet");
        JToolBarHelper::addNew('timesheet.add', "Add Job Site Timesheet");
        JToolBarHelper::addNew('timesheet.addHome', "Add Home Office Timesheet");
        
        return Toolbar::getInstance()->render();
        
    }
    protected function renderHomeSidebar()
    {
        JToolBarHelper::editList('timesheet.edithome', "Edit Home Timesheet");
        JToolBarHelper::custom('timesheet.submit','','', "Submit for Approval");
        JToolBarHelper::addNew('timesheet.add', "Add Job Site Timesheet");
        JToolBarHelper::addNew('timesheet.addHome', "Add Home Office Timesheet");

        return Toolbar::getInstance()->render();
    }

    protected function renderSaveToolbar($ishome)
    {
        if($ishome)
        {
            JToolBarHelper::save('timesheet.savehome', "Save");
        }
        else
        {
            JToolBarHelper::save('timesheet.save',"Save");
        }
        //JToolBarHelper::custom('timesheet.signature','','',"Add Customer Sig");
        JToolBarHelper::cancel('timesheet.cancel',"Cancel");

        return Toolbar::getInstance()->render();
        
    }

    private function getValueByFieldName($fields, $field_name)
    {
        foreach($fields as $field)
        {
            if($field->name==$field_name)
            {
                if(is_array($field->rawvalue))
                {
                    return $field->rawvalue[0];
                }
                else
                {
                    return $field->rawvalue;
                }
                break;
            }
        }

    }
}


?>
