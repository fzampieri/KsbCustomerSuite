<?php
/**
 * @package    KsbComponent
 */

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Response\JsonResponse;

defined('_JEXEC') or die;

class KsbComponentControllerDashboard extends BaseController {
    /**
     * Basic example endpoint for dashboard applet.
     * GET /index.php?option=com_ksbcomponent&task=Dashboard.getSummary&format=json
     */
    public function getSummary() {
        try {
            $data = [
                'message' => 'Dashboard endpoint is wired up',
                'timestamp' => date('c'),
            ];
            echo new JsonResponse($data);
        } catch (Exception $e) {
            echo new JsonResponse(null, $e->getMessage(), true);
        }
    }
}
