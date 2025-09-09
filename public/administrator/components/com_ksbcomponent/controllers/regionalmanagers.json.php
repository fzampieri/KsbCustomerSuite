<?php 

defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\Response\JsonResponse;

class KsbComponentControllerRegionalmanagers extends AdminController
{
    public function getModel($name='Regionalmanagers', $prefix= 'KsbComponentModel', $config = array('ignore_request' =>true))
    {
        return parent::getModel($name,$prefix,$config);
    }

    public function getRecords()
    {
        $model = $this->getModel('regionalmanagers');
        $data = $model -> getRecords();
        echo new JsonResponse($data);
    }
}