<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

use Joomla\CMS\MVC\View\HtmlView;

defined('_JEXEC') or die;

class KsbComponentViewOrderStatus extends HtmlView {

    function display($tpl = null) {
        $document = JFactory::getDocument();
        $document->addStyleSheet("https://unpkg.com/tabulator-tables@4.0.5/dist/css/bootstrap/tabulator_bootstrap4.min.css");
        $document->addStyleDeclaration(".tabulator .tabulator-header .tabulator-col .tabulator-col-content .tabulator-col-title { white-space: normal; }");
        $document->addStyleDeclaration("
            .full-table-container {
               clear: both;
               height: 75vh; 
               width: 95vw; 
               margin-left: 50%;
               transform: translateX(-50%);
            }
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
        ");
        $wa = $document->getWebAssetManager();
        $wa->useScript('messages');
        $wa->useStyle('webcomponent.joomla-alert');
        $orderType = JFactory::getApplication()->input->get('ordertype', 'default', 'STRING');
        if ($orderType === "default") {
            $tpl = null;
        } else {
            $tpl = $orderType;
        }
        return parent::display($tpl);
    }
}
