<?php 

defined('_JEXEC') or die ('Restricted access');

JLoader::import('/helpers/downloadUtils', JPATH_COMPONENT_ADMINISTRATOR);

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;


class KsbComponentControllerServiceQuoteEstimate extends BaseController
{
    // public function getModel($name='ServiceQuoteEstimate', $prefix='KsbComponentModel', $config = array('ignore_request' =>true))
    // {
    //     return parent::getModel($name,$prefix,$config);
    // }

    public function create($key = null, $urlVar = null)
    {
        $this -> checkToken();

        $app = JFactory::getApplication(); 
        $model = $this -> getModel('servicequoteestimate');

        $data = $this -> input -> post -> get ('jform', array(), 'array');

        $concept_data = $this ->getConceptData($data);

        if(empty($data['won_status']) && $data['won_status'] !== "0")
        {
            //set the status to null so that it doesn't default to 0 in database
            $data['won_status'] = null;
        }

        $success = $model -> createEstimate($data, $concept_data);    

        // // print_r($concept_data);

        // print_r($success);

        if ($success instanceof PDOException)
        {
            $msg = 'Unable to save your estimate. Please try again later ' . $success;
            $app->enqueueMessage($msg, 'error');
        }
        else if($success['response_code'] == 0)
        {
            $app->enqueueMessage($success['error_code'], 'error');
            
        }
        else
        {
            $msg = 'Your Service Quote Estimate Has Been Submitted';
            $app->enqueueMessage($msg,'success');
           
        }
        $app->redirect(JRoute::_("index.php?option=com_ksbcomponent&view=servicequoteestimate"));

    }

    public function download()
    {
        $this -> checkToken();

        $app = JFactory::getApplication(); 
          
        $data = $app->input->get('cid',array(),'array');

        $id = $data[0];

        // print_r($id);

        $template_type = 'sqelog';       

        $file = downloadFile($template_type, 0, $id, 0);
    }

    public function add()
    {
        $this->checkToken();
        $app = Factory::getApplication();
        $this->setRedirect(JRoute::_("index.php?option=com_ksbcomponent&view=servicequoteestimate&layout=create", false));
    }

    public function edit()
    {
        $this->checkToken();

        $app = Factory::getApplication();
        $cb = $app->input->get('cid', array(), 'array');

        $id = $cb[0];

        $this->setRedirect(JRoute::_("index.php?option=com_ksbcomponent&view=servicequoteestimate&layout=edit&id=$id",false));

    }

    public function save()
    {
        $this->checkToken();

        $app = Factory::getApplication();
        $model = $this -> getModel('servicequoteestimate');

        $data = $app->input->get('jform', array(), 'array');

        $concept_data = $this->getConceptData($data);

        

        $success = $model->save($data, $concept_data);

        if ($success instanceof PDOException)
        {
            $msg = 'Unable to save your estimate. Please try again later' . $success;
            $app->enqueueMessage($msg, 'error');
        }
        else if($success['response_code'] == 0)
        {
            $app->enqueueMessage($success['error_code'], 'error');            
        }
        else
        {
            $msg = $data['estimate_num'] . 'was successfully saved';
            $app->enqueueMessage($msg, 'success');
        }

        $app->redirect(JRoute::_("index.php?option=com_ksbcomponent&view=servicequoteestimate"));
    }

    private function getConceptData($allPostData)
    {
        $concept_data = array();
        foreach($allPostData as $key => $val)
        {
            if(substr($key, 0, 10) == 'num_visits' || substr($key,0,4) == 'days' || substr($key,0,4) == 'rate'||
            substr($key,0,5) == 'hours' || substr($key,0,5) == 'total' || substr($key,0,7) == 'concept' || substr($key,0,9) == 'total_hrs')
            {
                $concept_data[$key] = $val;
            }
        }
        return $concept_data;
    }
}
