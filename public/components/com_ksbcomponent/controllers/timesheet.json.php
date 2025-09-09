<?php

defined('_JEXEC') or die ('Restricted access');

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Response\JsonResponse;


class KsbComponentControllerTimesheet extends BaseController
{
    public function getModel($name='Timesheet', $prefix='KsbComponentModel', $config = array('ignore_request' =>true))
    {
        return parent::getModel($name,$prefix,$config);
    }

    public function getSubmittedTimesheets()
    {
        $model = $this->getModel();
        $user = Factory::getUser();

        $key = array_search(3,$user->getAuthorisedViewLevels());

        $app = Factory::getApplication();
        if(!$key)
        {
            //redirect back to main submit timesheet page 
            $app->enqueueMessage('You are not authorized to use this functionality', 'notice');
            $app->redirect(JRoute::_('index.php/richmond-field-service/create-timesheet'));
           
        }
        else
        {
            $app->enqueueMessage('Success', 'notice');
            $rows = $model->getSubmittedTimesheets();
            echo new JsonResponse($rows);
        }
    
 

       
    }

    public function getPreviousTimesheets()
    {
        $model = $this->getModel();
        $rows = $model -> getPreviousTimesheets();

        echo new JsonResponse($rows);

    }

    public function getErroredTimesheets()
    {
        $model = $this->getModel();
        $rows = $model -> getErroredTimesheets();

        echo new JsonResponse($rows);
    }
}

?>