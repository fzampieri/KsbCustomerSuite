<?php 

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;

class KsbComponentControllerProposals extends BaseController 
{
    public function submit($key = null, $urlVar = null)
    {
        $user;
        $userName;
    
    $this->checkToken();
    $app = JFactory:: getApplication();
    $model = $this->getModel('proposals');

    $data = $this->input->post->get('jform', array(), 'array');
   
   
    $user = JFactory::getUser();
    $userName = $user->name;

    $data['resp'] = $userName;

    $customFields = FieldsHelper::getFields('com_users.user', JFactory::getUser(), true);
    $userSalespersonId = $this->getValueByFieldName($customFields, "salespersonid");

    $data['cust_num'] = $userSalespersonId;
  
    $form = $model->getForm($data, false);
    

    if(!$form)
    {
       
        $app->enqueueMessage($model->getError(), 'error');
        return false;
    }

     $validData = $model->validate($form,$data);
     //TODO: make call to acctually validate data

    if($validData === false)
    {
        
        $errors = $model->getErrors();

        foreach($errors as $error)
        {
            if($error instanceof \Exception)
            {
                $app->enqueueMessage($error->getMessage(),'warning');
            }
            else
            {
                $app->enqueueMessage($error, 'warning');
            }
        }
        
       $app->setUserState('com_ksbcomponent.proposals', $data);
          
    }
    else
    {
         $success = $model->insertFormData($validData);
        if($success)
        {
            $app->enqueueMessage("Proposal Successfully Submitted", 'notice');
            $app->setUserState('com_ksbcomponent.proposals',null);
       
        }
        else
        {
            //echo($success);
            $app->enqueueMessage($success, 'error');
        }
      
        
    }
     $this->setRedirect(JRoute::_('index.php?option=com_ksbcomponent&view=proposals&functype=create', false));

    }
   

   public function edit($key = null, $urlVar = null)
   {
      
      $this->checkToken();

      $app = JFactory:: getApplication();
      $model = $this->getModel('proposals');
      $data = $this->input->post->get('jform',array(), 'array');
      $proposalKey; 
     
      $proposalKey = $data['proposalKey'];
      
      $form = $model->getForm($data, false);

      if(!$form)
      {
         $app->enqueueMessage($model->getError(), 'error');
         return false;
      }
      
      $validData = $model->validate($form,$data);

      if($validData ===false)
      {
         $errors = $model->getErrors();

         foreach($errors as $error)
         {
            if($error instanceof \Exception)
            {
               $app->enqueueMessage($error->getMessage(), 'warning');
            }
            else
            {
               $app->enqueueMessage($error, 'warning');
            }
         }

         $app->setUserState('com_ksbcomponent.proposals', $data);
      }
      else
      {
         $success = $model->editFormData($validData);
         if($success)
         {
            $app->enqueueMessage("Proposal Successfully Edited", 'notice');
         
            $app->setUserState('com_ksbcomponent.proposals',null);
         }
         else
         {
            $app->enqueueMessage("Error: Your proposal could not be updated", 'error');
         }
      }
      $this->setRedirect(JRoute::_('../../edit-proposals?proposalKey=' . $proposalKey,false));
   }

   public function cancel($key = null, $urlVar = null)
   {
      $this ->setRedirect(JRoute::_('index.php?option=com_ksbcomponent&view=proposals&functype=default', false));
   }

   
  public function getModel($name = 'Proposals', $prefix='KsbComponentModel', $config=array('ignore_request'=>true))
  {
     $model = parent:: getModel($name, $prefix, $config);
     return $model;
  }

  private function getValueByFieldName($fields, $field_name)
  {
      foreach($fields as $field)
      {
          if($field->name==$field_name)
          {
              if(is_array($field->rawvalue))
              {
                  return $field->rawvalue[0];
              }
              else
              {
                  return $field->rawvalue;
              }
              break;
          }
      }
  }
}

?>