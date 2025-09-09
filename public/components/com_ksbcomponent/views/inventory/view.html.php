<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

use Joomla\CMS\Factory;
use Joomla\CMS\MVC\View\HtmlView;

defined('_JEXEC') or die;

class KsbComponentViewInventory extends HtmlView {

    function display($tpl = null) {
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
            
            .tabulator-col-title, .tabulator-cell {
                font-size: 13px;
            }
            .tabulator-header-filter input { height: 25px; }
            
            .pdfobject-container { 
                 height: 85vh !important;
             }
        ");
        $this->introParagraphs = "
        <p>The inventory table displayed below is pulled from the KSB database server the moment you arrive on this page. You are seeing a real-time view of KSB inventory. The table is also updated any time you refresh the page.</p>
        <p><span style='font-weight: bold'>IMPORTANT: Orders are subject to prior sales.</span> Please note that the quantity available for any item may be less than that shown if another's order for the same item is submitted just prior to yours. To know if your order was impacted by another's, carefully review the order confirmation email you will receive within 24 hours. Check that the items you ordered and their quantities match your order submission.</p>
        ";
        $stockType = Factory::getApplication()->input->get('stocktype', 'krt', 'STRING');
        return parent::display($stockType);
    }
}
