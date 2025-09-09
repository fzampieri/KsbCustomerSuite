<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 * @deprecated KsbComponentControllerOrderStatus2 is used for Customer Suite. This file can be removed once
 *             Resource Center is sunsetted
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
class KsbComponentControllerOrderStatus extends BaseController {

    /**
     * @return KsbComponentModelOrderStatus
     * @since    1.0.0
     */
    public function getModel($name = 'OrderStatus', $prefix = 'KsbComponentModel', $config = array('ignore_request' => true)) {
        $model = parent::getModel($name, $prefix, $config);
        return $model;
    }

    private function useInternalView() {
        $isSuperUser = JFactory::getUser()->authorise('core.admin');
        $email = JFactory::getUser()->email;
        $isKsbEmail = preg_match("/.+@ksb\.com/", $email);
        $customFields = FieldsHelper::getFields('com_users.user', JFactory::getUser(), true);
        $userSalespersonId = $this->getValueByFieldName($customFields, "salespersonid");
        if ($isSuperUser || ($isKsbEmail && !$userSalespersonId)) {
            return true;
        }
        return false;
    }

    /**
     * Gets JSON list of order data
     * Use internal view if user is superuser or (KSB email and salesperson ID not set).
     * @since 1.0.0
     */
    public function getOrderItemsByOrderNumber() {
        $input = JFactory::getApplication()->input;
        $orderNumber = $input->get('orderNumber', null, 'STRING');
        $useInternalView = $this->useInternalView();
        $customFields = FieldsHelper::getFields('com_users.user', JFactory::getUser(), true);
        $userSalespersonId = $this->getValueByFieldName($customFields, "salespersonid");

        if (!$useInternalView && !$userSalespersonId) {
            http_response_code(403);
            $contactEmail = JFactory::getApplication()->input->get('contactemail', 'ksbinc.marketing@ksb.com', 'STRING');
            echo new JsonResponse(null, "If no orders appear below, your account may be incomplete. Please send an email to $contactEmail.", true);
            return;
        }
        $model = $this->getModel();
        $rows = $model->getOrderItemsByOrderNumber($useInternalView ? null : $userSalespersonId, $orderNumber);
        echo new JsonResponse($rows);
    }

    /**
     * Gets JSON list of order numbers
     * Use internal view if user is superuser or (KSB email and salesperson ID not set).
     * @since 1.0.0
     */
    public function getOrderNumbers() {
        $input = JFactory::getApplication()->input;
        $orderNumber = $input->get('orderNumber', null, 'STRING');
        $repNumberDebugUrlParam = $input->get('repNumber', null, 'STRING');

        $useInternalView = $this->useInternalView();
        $customFields = FieldsHelper::getFields('com_users.user', JFactory::getUser(), true);
        $userSalespersonId = $this->getValueByFieldName($customFields, "salespersonid");

        // for testing rep's view
        if ($repNumberDebugUrlParam) {
            $useInternalView = false;
            $userSalespersonId = $repNumberDebugUrlParam;
        }

        if (!$useInternalView && !$userSalespersonId) {
            http_response_code(403);
            $contactEmail = JFactory::getApplication()->input->get('contactemail', 'ksbinc.marketing@ksb.com', 'STRING');
            echo new JsonResponse(null, "If no orders appear below, your account may be incomplete. Please send an email to $contactEmail.", true);
            return;
        }
        $model = $this->getModel();
        $rows = $model->getOrderNumbers($useInternalView ? null : $userSalespersonId);
        echo new JsonResponse($rows);
    }

    /**
     * Gets JSON list of order data
     * Use internal view if user is superuser or (KSB email and salesperson ID not set).
     * @since 1.0.0
     */
    public function getSupremeServOrderItemsByOrderNumber() {
        $input = JFactory::getApplication()->input;
        $orderNumber = $input->get('orderNumber', null, 'STRING');
        $customFields = FieldsHelper::getFields('com_users.user', JFactory::getUser(), true);
        $userSalespersonId = $this->getValueByFieldName($customFields, "salespersonid");
        if ($userSalespersonId == "ALL") {
            $userSalespersonId = "%";
        }
        // for testing rep's view, attach a repNumber query param to request
        $repNumberDebugUrlParam = $input->get('repNumber', null, 'STRING');
        if ($repNumberDebugUrlParam) {
            $userSalespersonId = $repNumberDebugUrlParam;
        }

        if (!$userSalespersonId) {
            http_response_code(403);
            $contactEmail = JFactory::getApplication()->input->get('contactemail', 'ksbinc.marketing@ksb.com', 'STRING');
            echo new JsonResponse(null, "If no orders appear below, your account may be incomplete. Please send an email to $contactEmail.", true);
            return;
        }
        $model = $this->getModel();
        $rows = $model->getSupremeServOrderItemsByOrderNumber($userSalespersonId, $orderNumber);
        echo new JsonResponse($rows);
    }

    /**
     * Gets JSON list of order for SupremeServ orders
     * @since 1.0.0
     */
    public function getSupremeServOrderNumbers() {
        $input = JFactory::getApplication()->input;
        $customFields = FieldsHelper::getFields('com_users.user', JFactory::getUser(), true);
        $userSalespersonId = $this->getValueByFieldName($customFields, "salespersonid");
        if ($userSalespersonId == "ALL") {
            $userSalespersonId = "%";
        }
        // for testing rep's view, attach a repNumber query param to request
        $repNumberDebugUrlParam = $input->get('repNumber', null, 'STRING');
        if ($repNumberDebugUrlParam) {
            $userSalespersonId = $repNumberDebugUrlParam;
        }

        if (!$userSalespersonId) {
            http_response_code(403);
            $contactEmail = JFactory::getApplication()->input->get('contactemail', 'ksbinc.marketing@ksb.com', 'STRING');
            echo new JsonResponse([], "If no orders appear below, your account may be incomplete. Please send an email to $contactEmail.", true);
            return;
        }
        $model = $this->getModel();
        $rows = $model->getSupremeServOrderNumbers($userSalespersonId);
        echo new JsonResponse($rows);
    }

    private function getValueByFieldName($fields, $field_name) {
        foreach ($fields as $field) {
            if ($field->name == $field_name) {
                if (is_array($field->rawvalue)) {
                  return $field->rawvalue[0]; // For list fields, it's stored as an array even though we only store a single value
                } else {
                    return $field->rawvalue;
                }
                break;
            }
        }
    }
}
