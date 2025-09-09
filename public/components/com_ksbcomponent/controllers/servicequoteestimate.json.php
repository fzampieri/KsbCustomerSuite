<?php 

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Response\JsonResponse;

defined('_JEXEC') or die ('Restricted access');

class KsbComponentControllerServiceQuoteEstimate extends BaseController
{
    public function getModel($name = 'ServiceQuoteEstimate', $prefix='KsbComponentModel', $config=array('ignore_request' =>true))
    {
        $model = parent::getModel($name, $prefix, $config);
        return $model;
    }

    public function getLog()
    {
        $model = $this->getModel();
        $rows = $model->getLog();
        echo new JsonResponse($rows);

    }
}