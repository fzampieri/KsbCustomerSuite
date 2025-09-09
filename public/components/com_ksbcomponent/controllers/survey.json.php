<?php 

/**
 * @package    KsbComponent
 *
 * @author     briana briana.wynn@ckcminc.com
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

 use Joomla\CMS\Factory;
 use Joomla\CMS\MVC\Controller\BaseController;
 use Joomla\CMS\Response\JsonResponse;

 defined('_JEXEC') or die;

 class KsbComponentControllerSurvey extends BaseController {
    public function getModel($name = 'Survey', $prefix = 'KsbComponentModel', $config= array('ignore_request' => true)){
        $model = parent:: getModel($name, $prefix, $config);
        return $model;
    }

    function getSurveys(){
        $model = $this ->getModel();
        $rows = $model->getSurveys();
        echo new JsonResponse($rows);
    }
 }