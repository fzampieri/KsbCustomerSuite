<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;
use Joomla\CMS;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;

defined('_JEXEC') or die;

/**
 * KsbComponent controller.
 *
 * @package  KsbComponent
 * @since    1.0.0
 */
class KsbComponentControllerOrderStatus2 extends BaseController {
    private KsbComponentUtils $ksbUtil;
    public function __construct($config=[])
    {
        parent::__construct($config);
        $container = JFactory::getContainer();
        $this->ksbUtil = $container->get(KsbComponentUtils::class);
    }

    /**
     * @return KsbComponentModelOrderStatus2
     * @since    1.0.0
     */
    public function getModel($name = 'OrderStatus2', $prefix = 'KsbComponentModel', $config = array('ignore_request' => true)): KsbComponentModelOrderStatus2
    {
        $model = parent::getModel($name, $prefix, $config);
        return $model;
    }

    /**
     * Gets JSON list of order numbers
     * Use internal view if user is superuser or (KSB email and salesperson ID not set).
     * @since 1.0.0
     */
    public function getOrders() {
        $input = JFactory::getApplication()->input;
        // Careful with SQL injection here. Data needs validation in the model
        $filterObj = $input->get('filter', null, "STRING");
        $model = $this->getModel();
        $customerNumber = $this->ksbUtil->getCurrentFieldValueForUser('customernumber');
        if (!$customerNumber) {
            http_response_code(403);
            $contactEmail = JFactory::getApplication()->input->get('contactemail', 'ksbinc.marketing@ksb.com', 'STRING');
            echo new JsonResponse(null, "If no orders appear below, your account may be incomplete. Please send an email to $contactEmail.", true);
            return;
        }
        $rows = $model->getOrders($filterObj, $customerNumber);
        echo new JsonResponse($rows);
    }

    public function getOrderLines() {
        $input = JFactory::getApplication()->input;
        $orderNum = $input->get('orderNumber', null, 'STRING');
        $customerNumber = $this->ksbUtil->getCurrentFieldValueForUser('customernumber');
        if (!$customerNumber) {
            http_response_code(403);
            $contactEmail = JFactory::getApplication()->input->get('contactemail', 'ksbinc.marketing@ksb.com', 'STRING');
            echo new JsonResponse(null, "If no orders appear below, your account may be incomplete. Please send an email to $contactEmail.", true);
            return;
        }
        if (!$orderNum) {
            http_response_code(400);
            echo new JsonResponse(["error" =>"No order number term provided"]);
        }

        $model = $this->getModel();
        $rows = $model->getOrderItems($orderNum, $customerNumber);
        echo new JsonResponse($rows);
    }

    public function getAutoCompleteOrderNumbers() {
        $input = JFactory::getApplication()->input;
        $search = $input->get('search', '', 'STRING');
        $customerNumber = $this->ksbUtil->getCurrentFieldValueForUser('customernumber');
        
        if (!$customerNumber) {
            http_response_code(403);
            $contactEmail = JFactory::getApplication()->input->get('contactemail', 'ksbinc.marketing@ksb.com', 'STRING');
            echo new JsonResponse([]);
            return;
        }

        $model = $this->getModel();
        $orderNumbers = $model->getAutoCompleteOrderSearch($search, $customerNumber);
        echo new JsonResponse($orderNumbers);
    }
}
