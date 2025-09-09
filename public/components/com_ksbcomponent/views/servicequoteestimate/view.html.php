<?php 

defined('_JEXEC') or die('Restricted access'); 

use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Factory; 
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Toolbar\Toolbar;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\HTML\HTMLHelper;

class KsbComponentViewServiceQuoteEstimate extends HtmlView
{
    public function display($tpl = null) 
    {
        $funcType = Factory::getApplication()->input->get('functype','default', 'STRING');
        
        $this->userSQEs = $this->get('userSQEs');

        $this->sqeById = $this->get('sqeById');

        $this->rates = $this->get('rates');



        if ($funcType === 'default' || $funcType === 'rates')
        {
            if(!$this->form = $this->get('form'))
            {
                echo "Can't load form<br>";
                return;
            }

            HTMLHelper::_('formbehavior.chosen', 'select');
            JHtml::_('behavior.formvalidator');

            $document = Factory::getDocument();
            // $document->addStyleSheet(URI::root(). '/../../media/com_ksbcomponent/css/toolbar.css');
            $document->addStyleDeclaration("
                .invalid{
                    border-color: red !important;}");
            if($funcType === 'rates')
            {
                parent:: display($funcType);
            }
            else
            {
                parent::display($tpl);
            }
            
        }
        else //if ($funcType === 'sqelog')
        {
            $document = JFactory::getDocument();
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
    
    protected function renderCreateToolbar()
    {
        JToolBarHelper::save('servicequoteestimate.create', "Save");
        JToolBarHelper::cancel('servicequoteestimate.cancel', "Cancel");

        return Toolbar::getInstance()->render();
    }
    protected function renderSidebar()
    {
        JToolBarHelper::editList('servicequoteestimate.edit', "Edit Estimate");
        JToolBarHelper::custom('servicequoteestimate.download','','','Download SQE');
        JToolBarHelper::addNew('servicequoteestimate.add', 'Create Service Quote Estimate');
        

        return Toolbar::getInstance()->render();
    }

    protected function renderSaveToolbar()
    {
        JToolBarHelper::save('servicequoteestimate.save', "Save");
        JToolBarHelper::cancel('servicequoteestimate.cancel', "Cancel");

        return Toolbar::getInstance()->render();
    }

    protected function renderRatesToolbar()
    {
        JToolBarHelper::editList('servicequoteestimate.editrates', "Edit Rates");
        JToolBarHelper::addNew('servicequoteestimate.addrates', "Create Rates");

        return Toolbar::getInstance() ->render();
    }

    protected function renderSaveRates()
    {
        JToolBarHelper::save('servicequoteestimate.createRates', "Save");
        JToolBarHelper::cancel('servicequoteestimate.cancel', "Cancel");

        return Toolbar::getInstance() ->render();
    }

    protected function renderCreateRates()
    {
        JToolBarHelper::save('servicequoteestimate.editRates', "Save");
        JToolBarHelper::cancel('servicequoteestimate.cancel', "Cancel");

        return Toolbar::getInstance() ->render();
    }
}