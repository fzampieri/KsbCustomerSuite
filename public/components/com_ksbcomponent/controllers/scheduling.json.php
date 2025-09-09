<?php

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Response\JsonResponse;

class KsbComponentControllerScheduling extends BaseController
{
    protected $model;

    public function __construct($config = array())
    {
        parent::__construct($config);
        $this->model = $this->getModel('scheduling');

        //schedule jobs when visiting any page in controller
        $this->scheduleJobs('richmond', 9, 0); //schedule richmond jobs
    }
    public function getCapacity()
    {
        $location = Factory::getApplication()->input->get('loc', 'richmond');
        $rows = $this->model->getCapacity($location);
        echo new JsonResponse($rows);
    }

    public function scheduleJobs($location, $catId, $isFieldService)
    {
        $rows = $this->model->scheduleJobs($location, $catId, $isFieldService);
        // echo new JsonResponse($rows);
    }
}
?>