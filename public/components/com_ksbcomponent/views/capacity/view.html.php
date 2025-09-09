<?php 

use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Factory;

// defined('_JEXEC') or die('Restricted access');

class KsbComponentViewCapacity extends HtmlView 
{

    public function display($tpl=null)
    {
        
        $funcType = Factory::getApplication()->input->get('functype', 'default', 'STRING');

        // $this->layout = $funcType;
        // $this->utilizationDataYTD = $this->getModel()->getChartBillableUt('YTD');
        // $this->utilizationDataMTD = $this->getModel()->getChartBillableUt('MTD');

        // $this->officeUtilizationDataYTD = $this->getModel()->getChartOfficeUt('YTD');
        // $this->officeUtilizationDataMTD = $this->getModel()->getChartOfficeUt('MTD');

        // $this->kpiData = $this->get('chartKpi');

        // $this->profitDataRate = $this->getModel()->getProfitData($funcType, 0);
        // $this->profitDataCode = $this->getModel()->getProfitData($funcType, 1);

        // $this->chartDataRate = $this->getModel()->getChartData($funcType, 0);
        // $this->chartDataCode = $this->getModel()->getChartData($funcType, 1);

        // $this->billableHomeHours = $this->getModel()->getDefaultDashboard('per_hrs');
        // $this->profitsByRate = $this->getModel()->getDefaultDashboard('bar_prof_rate');
        // $this->profitsByCode = $this->getModel()->getDefaultDashboard('bar_prof_code');
        // $this->yearsComparison = $this->getModel()->getDefaultDashboard('year_comparison');
        // $this->billableBreakdown = $this->getModel()->getDefaultDashboard('billable_breakdown');
        // $this->homeHoursBreakdown = $this->getModel()->getDefaultDashboard('office_breakdown');

        // $this->removeCompletedJobsRichmond = $this->getModel()->removeCompletedJobs('Richmond');
        // $this->removeCompletedJobsBake = $this->getModel()->removeCompletedJobs('Bake');
        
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
?>