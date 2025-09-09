<?php 

defined('_JEXEC') or die ('Restricted access');

JLoader::import('/helpers/downloadUtils', JPATH_COMPONENT_ADMINISTRATOR);

// $dir = JPATH_COMPONENT_ADMINISTRATOR . '/helpers/downloadUtils';

// echo($dir);

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;


class KsbComponentControllerTimesheet extends BaseController
{
    private $editingTimesheetId;
    private $postedTimesheetDate;

 

    public function getModel($name='Timesheet', $prefix='KsbComponentModel', $config = array('ignore_request' =>true))
    {
        return parent::getModel($name,$prefix,$config);
    }
   
    public function submit($key = null, $urlVar = null)
    {
        $this -> checkToken();

        $app = JFactory::getApplication(); 
        $model = $this -> getModel('timesheet');
      
        $data = $app->input->get('cid',array(),'array');

        $id = explode("|", $data[0]);

        $success = $model->submit($id[0]);

        if(!$success)
        {
            $msg = "Unable to submit your timesheet at this moment";
            $app->enqueueMessage($msg,'error');
            $app->redirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet"));
        }
        else
        {
            $msg = "Your timesheet has been submitted";
            $app->enqueueMessage($msg,'success');
            $app->redirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet"));
        }
    }

    public function download()
    {
        $this -> checkToken();

        $app = JFactory::getApplication(); 
        $model = $this -> getModel('timesheet');

      
        $data = $app->input->get('cid',array(),'array');

        $ids = explode("|", $data[0]);
        $id = $ids[0]; 
        $isHomeOffice = $ids[1];

        echo("controller");
        echo("<br><br>");

        // $template_type;

        if($isHomeOffice == 1) 
        {
            $template_type = 'hometimesheet';
            $id = $ids[0];
        }
        else if($id == 1 || $id == 2)
        {
            $template_type = 'mastertimesheet';
            $id = $ids;
        }
        else 
        {
            $template_type = 'jobtimesheet';
            $id = $ids[0];
        }

        $file = downloadFile($template_type, 0, $id, 0);


       
    }

    public function add()
    {
        $this->checkToken();

        $app = Factory::getApplication();
    

        $this->setRedirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet&layout=create",false));
    }

    public function addHome()
    {
        $this->checkToken();

        $app = Factory::getApplication();
    
        $this->setRedirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet&layout=createhome",false));
    }

    public function createHome()
    {
        $this->checkToken();

        $app = Factory::getApplication();
        $userId = Factory::getUser() ->id;

        $data = $app ->input->get('jform', array(), 'array');

        $model = $this->getModel('timesheet');

        if($userId == 606)
        {
            $data['job_num'] = '5022';
        }
        else 
        {
            $data['job_num'] = '5004';
        }
       
        $success = $model ->createHome($data);

        if($success instanceof PDOException)
        {
            $msg = 'Unable to save your timesheet. Please try again later' .$success;
            $app->enqueueMessage($msg,'error');
    
        }
        else
        {
            $msg = "Your timesheet has been saved!";
            $app->enqueueMessage($msg, 'success');
        
        }

        $app->redirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet&funcType=default"));

    }

    public function create()
    {
        $this->checkToken();

        $app = Factory::getApplication();

        $data = $app->input->get('jform',array(),'array');

        $model = $this->getModel('timesheet');

        if($data['is975job'] == 1)
        {
            $data['job_num'] = $data['975_job_num'];
        }
        // print_r($data);
        $pump_data = $this->getPumpDataFromForm($data);
        $serial_data = $this->getSerialNumDataFromForm($data);
            
            $success = $model->create($data, $pump_data,$serial_data);
        
            if($success instanceof PDOException)
            {
                $msg = 'Unable to save your timesheet. Please try again later' .$success;
                $app->enqueueMessage($msg,'error');
            
                
            }
            else if (!empty($success['ErrorNumber']))   
            {
                $msg = $success['ErrorMessage'];
                $app->enqueueMessage($msg, 'error');
            }
            else
            {
            
                $msg = "Your timesheet has been saved!";
                $app->enqueueMessage($msg, 'success');
            
            }

        $app->redirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet&funcType=default"));
       
    }

    private function getPumpDataFromForm($allPostData)
    {
        $pump_items = array();
        foreach($allPostData as $key => $val)
        {
            if(substr($key, 0, 9) == 'pump_type')
            {
                $pump_items[$key] = $val;
            }           
        }

        return $pump_items;
    }

    private function getSerialNumDataFromForm($allPostData)
    {
        $serial_items = array();
        foreach($allPostData as $key => $val)
        {
            if(substr($key, 0, 10) == 'serial_num')
            {
                $serial_items[$key] = $val;
            }
        }

        return $serial_items;
    }

    public function approve()
    {
        $app = Factory::getApplication();
        $timesheetId = $app->input->get('id','int');
        
        $model = $this ->getModel('timesheet');
        $success = $model -> approve($timesheetId);

        if($success instanceof PDOException || $success == 0) 
        {
            $msg = "Can't approve this timesheet at this moment." . $success;
            $app->enqueueMessage($msg,'error');
        }
        else
        {
            $msg = "Timesheet approved";
            $app->enqueueMessage($msg,'success');
        }
       
        $app->redirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet&funcType=manager"));

    }

    public function deny()
    {
        $app = Factory::getApplication();
        $timesheetId = $app->input->get('id','int');
        
        $model = $this->getModel('timesheet');
        $success = $model -> deny($timesheetId);

        if($success instanceof PDOException || $success == 0) 
        {
            $msg = "Can't deny this timesheet at this moment." . $success;
            $app->enqueueMessage($msg, 'error');
        }
        else
        {
            $msg = "Timesheet Denied";
            $app->enqueueMessage($msg,'success');
            
        }
    
        $app->redirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet&funcType=manager"));

    }

    public function save()
    {
        $this->checkToken();

        $app = Factory::getApplication();

        $data = $app->input->get('jform',array(),'array');     

        if($data['is975job'] == 1)
        {
            $data['job_num'] = $data['975_job_num'];
        }

        $isMngr = $data['mngr_code'];
     
        //get the model and save the data

        $model = $this->getModel('timesheet');

        $pump_data = $this->getPumpDataFromForm($data);
        $serial_data = $this->getSerialNumDataFromForm($data);

        $success = $model->save($data, $pump_data, $serial_data);

        if($success instanceof PDOException)
        {
            $msg = 'Unable to save your timesheet. Please try again later'.$success;
            $app ->enqueueMessage($msg,'error');
        }
        else
        {
            $msg = "Your timesheet has been saved!";
            $app->enqueueMessage($msg,'success');
        
        }
        
        //setup http url builder 

        if($isMngr == 1)
        {
            $this->setRedirect(JRoute::_('index.php?option=com_ksbcomponent&view=timesheet&functype=manager',false));
        }
        else
        {
            $this->setRedirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet&functype=default",false));

        }
    }

    public function saveHome()
    {
        $this->checkToken();

        $app = Factory::getApplication();

        $data = $app->input->get('jform',array(),'array');    
        
        $isMngr = $data['mngr_code'];
      
        $model = $this->getModel('timesheet');

        $success = $model->saveHome($data);

        if($success instanceof PDOException)
        {
            $msg = 'Unable to save your timesheet. Please try again later'.$success;
            $app ->enqueueMessage($msg,'error');
        }
        else
        {
            
            $msg = "Your timesheet has been saved!";
            $app->enqueueMessage($msg,'success');
         
        }
        if($isMngr == 1)
        {
            $this->setRedirect(JRoute::_('index.php?option=com_ksbcomponent&view=timesheet&functype=manager',false));
        }
        else
        {
            $this->setRedirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet&functype=default",false));

        }

    }

    public function edit()
    {
        $this->checkToken();

        //get the input

        $app = Factory::getApplication();

        $cb = $app->input->get('cid', array(), 'array');
        
        $isHomeOffice = explode("|", $cb[0])[1];

        $id = explode("|",$cb[0])[0];
        
        $this->editingTimesheetId = $id;

        //set redirect to edit layout of the form depending on type of form 

        if($isHomeOffice)
        {
            $this->setRedirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet&layout=edithome&id=$id",false));
        }
        else
        {
            $this->setRedirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet&layout=edit&id=$id",false));

        }


    }

    public function previous()
    {
        $this->checkToken();
        $app = Factory::getApplication();
        $model = $this->getModel('timesheet');

        $data = $app->input->get('jform', array(), 'array');

        $date = $data['postedTimesheetDate'];

        $this->postedTimesheetDate = $date;

        $this->setRedirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet&layout=post&date=$date",false));

    }

    public function delete()
    {
        $this->checkToken();

        $app = Factory::getApplication();
        $cb = $app->input->get('cid',array(),'array');
        $id = explode("|",$cb[0])[0];
        
        $model = $this->getModel('timesheet');

        $success = $model->delete($id);

        if($success instanceof PDOException)
        {
            $msg = 'Unable to delete your timesheet. Please try again later ' . $success;
            $app ->enqueueMessage($msg, 'error');
        }
        else
        {
            $msg = 'Timesheet Deleted'; 
            $app -> enqueueMessage($msg, 'success');
        }

        $this->setRedirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet"));
    }

    public function cancel()
    {
        $app = Factory::getApplication();

        $data = $app->input->get('jform',array(),'array');    
        
        $isMngr = $data['mngr_code'];
      
        if($isMngr == 1)
        {
            $this->setRedirect(JRoute::_('index.php?option=com_ksbcomponent&view=timesheet&functype=manager',false));
        }
        else
        {
            $this->setRedirect(JRoute::_("index.php?option=com_ksbcomponent&view=timesheet&functype=default",false));

        }
    }


}