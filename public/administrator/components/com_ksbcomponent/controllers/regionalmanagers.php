<?php

use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\Factory;

defined('_JEXEC') or die('Restricted access');

class KsbComponentControllerRegionalmanagers extends AdminController
{

    public function getModel($name='Regionalmanagers', $prefix = 'KsbComponentModel', $config=array('ignore_request' =>true))
    {
        $model = parent::getModel($name, $prefix, $config);
        return $model;
    }

    public function updateManagerRedirect()
    {
        $this->setRedirect(JRoute::_('index.php?option=com_ksbcomponent&layout=update&view=regionalmanagers', false));
    }

    public function addRedirect()
    {
        $this->setRedirect(JRoute::_('index.php?option=com_ksbcomponent&layout=add&view=regionalmanagers', false));
        
    }

    public function updateRecordRedirect()
    {
        $data = $this->input->post->get('jform', array(), 'array');
        $id = $data['id'];
        $this->editRecordId = $id;
        $this->setRedirect(JRoute::_('index.php?option=com_ksbcomponent&layout=updaterecord&view=regionalmanagers&id='.$id, false));
    }

    public function deleteRecordRedirect()
    {
        $data = $this->input->post->get('jform', array(), 'array');
        $id = $data['id'];
        $this->deleteRecordId = $id;
        $this->setRedirect(JRoute::_("index.php?option=com_ksbcomponent&layout=deleterecord&view=regionalmanagers&id=$id", false));

    }

    public function deleteManagerRedirect()
    {
        $this->setRedirect(JRoute::_('index.php?option=com_ksbcomponent&layout=delete&view=regionalmanagers', false));
    }

    public function managersHomeRedirect()
    {
        $this->setRedirect(JRoute::_('index.php?option=com_ksbcomponent&view=regionalmanagers', false));
    }

    private function checkForm($form, $model)
    {
         $app = Factory::getApplication();

         if(!$form){
            $app->enqueueMessage($model->getError(), 'error');
            return false;
        }
        return;
    }

    private function queueErrors($model)
    {
         $app = Factory::getApplication();

         $errors = $model-> getErrors();

            foreach ($errors as $error)
            {
                if($error instanceof \Exception)
                {
                    $app ->enqueueMessage($error -> getMessage(), 'warning');
                }
                else
                {
                    $app ->enqueueMessage($error, 'warning');
                }
        
            }
    }

    private function setFormState($data = null, $loadData)
    {
        $app = Factory::getApplication();

        if($loadData == true)
        {
            // Save the form data in the session, using unique identifier 
            $app ->setUserState('com_ksbcomponent.regionalmanagers',$data);            
        }
        else 
        {
            //Clear the form data in the session 
            $app->setUserState('com_ksbcomponent.regionalmanagers', null);
            $app->enqueueMessage("Data saved", 'notice');
        }

    }

    private function checkSuccess($success)
    {
        $app = Factory::getApplication();

        if ($success)
        {
            $this->setFormState(null, false);
        }
        else
        {
            $app->enqueueMessage("Unable to save data", 'error');
        }
    }

    public function submitRecord()
    {
        $this->checkToken();
        $data = $this->input->post->get('jform', array(), 'array');
        $model = $this->getModel('regionalmanagers');

        $form = $model->getForm($data, false);

        $this->checkForm($form, $model);
       
        $validData = $model->validate($form,$data);

        if($validData === false)
        {
            $this->queueErrors($model);
            $this->setFormState($data, true);
        }
        else 
        {
            $success = $model->submitRecord($validData);
            $this->checkSuccess($success);
        }
        // redirect back to the form in all cases 
        $this->addRedirect();
    }

    public function updateManager()
    {
        $this->checkToken();
        $data = $this->input->post->get('jform', array(), 'array');

        //set required fields that aren't needed in this update 
        $data['county'] = 'N/a';
        $data['state'] = 'n/a';
        $data['zip_code'] = 'n/a';

        $model = $this->getModel('regionalmanagers');

        $form = $model->getForm($data, false);

        $this->checkForm($form, $model);
       
        $validData = $model->validate($form,$data);

        if($validData === false)
        {
            $this->queueErrors($model);
            $this->setFormState($data, true);
        }
        else 
        {
            //strip out the fields we don't need 
            $updateData = array(
                "regional_manager" => $validData["regional_manager"],
                "regional_number" => $validData["regional_number"],
                "regional_email" => $validData["regional_email"],
                "territory_email" => $validData["territory_email"],
                "application_email" => $validData["application_email"],
                "application_type" => $validData["application_type"],
                "managers" => $validData["managers"]
            );
            $success = $model->updateManager($updateData);
            $this->checkSuccess($success);
        }
        // redirect back to the form in all cases 
        $this->managersHomeRedirect();
    }

    public function updateRecord()
    {
        $this->checkToken();
        $data = $this->input->post->get('jform', array(), 'array');
        $model = $this->getModel('regionalmanagers');

        $form = $model->getForm($data, false);

        $this->checkForm($form, $model);
       
        $validData = $model->validate($form,$data);

        if($validData === false)
        {
            $this->queueErrors($model);
            $this->setFormState($data, true);
        }
        else 
        {
            $success = $model->updateRecord($validData);
            $this->checkSuccess($success);
        }
        // redirect back to the form in all cases 
        $this->managersHomeRedirect();
    }

    public function deleteManager()
    {
        $this->checkToken();
        $data = $this->input->post->get('jform', array(), 'array');

        //set required fields that aren't needed in this update 
        $data['county'] = 'N/a';
        $data['state'] = 'n/a';
        $data['zip_code'] = 'n/a';
        $data['regional_number'] = '000000000';
        $data['regional_email'] = 'testing@gmail.com';
        $data['territory_email'] = 'testing@gmail.com';
        $data['application_email'] = 'testing@gmail.com';


        $data['regional_manager'] = $data['managers'];

        $model = $this->getModel('regionalmanagers');

        $form = $model->getForm($data, false);

        $this->checkForm($form, $model);
       
        $validData = $model->validate($form,$data);

        if($validData === false)
        {
            $this->queueErrors($model);
            $this->setFormState($data, true);
        }
        else 
        {
            $success = $model->deleteManager($validData);
            $this->checkSuccess($success);
        }

        // redirect back to the form in all cases 
        $this->managersHomeRedirect();
    }

    public function deleteRecord()
    {
        $this->checkToken();
        $data = $this->input->post->get('jform', array(), 'array');
        $model = $this->getModel('regionalmanagers');

        $form = $model->getForm($data, false);

        $this->checkForm($form, $model);
       
        $validData = $model->validate($form,$data);

        if($validData === false)
        {
            $this->queueErrors($model);
            $this->setFormState($data, true);
        }
        else 
        {
            $success = $model->deleteRecord($validData);
            $this->checkSuccess($success);
        }

        // redirect back to the form in all cases 
        $this->deleteRecordRedirect();
    }
    
}

?>