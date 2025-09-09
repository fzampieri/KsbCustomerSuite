<?php 

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Response\JsonResponse;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;


defined('_JEXEC') or die('Restricted access');

class ksbComponentControllerProposals extends BaseController
{
   
  public function getModel($name = 'Proposals', $prefix='KsbComponentModel', $config=array('ignore_request'=>true))
  {
     $model = parent:: getModel($name, $prefix, $config);
     return $model;
  }

  public function getProposals(){
   $model = $this ->getModel();
   //check the salesperson id
   //if not all then call getProposals(cust_num)

   $customFields = FieldsHelper::getFields('com_users.user', JFactory::getUser(), true);
   $userSalespersonId = $this->getValueByFieldName($customFields, "salespersonid");
 
   if($userSalespersonId === 'ALL' )
   {
      $rows = $model->getProposals();
   }
   else 
   {
      $rows = $model->getProposalSet($userSalespersonId);
   }

   
   echo new JsonResponse($rows);
   }

 

   private function getValueByFieldName($fields, $field_name) {
      foreach ($fields as $field) {
          if ($field->name == $field_name) {
              if (is_array($field->rawvalue)) {
                return $field->rawvalue[0]; // For list fields, it's stored as an array even though we only store a single value
              } else {
                  return $field->rawvalue;
              }
              break;
          }
      }
  }

   
 
}
?>