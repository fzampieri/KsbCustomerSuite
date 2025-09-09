<?php 

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
use Joomla\CMS\Response\JsonResponse;

defined('_JEXEC') or die('Restricted access');

class KsbComponentControllerCapacity extends BaseController
{
   
   public function getModel($name = 'Capacity', $prefix='KsbComponentModel', $config=array('ignore_request'=>true))
   {
     $model = parent:: getModel($name, $prefix, $config);
     return $model;
   }

   public function getCapacity()
   {
      $location = JFactory::getApplication()->input->get('loc', 'rich');
      $model = $this ->getModel();
   
         $rows = $model->getCapacity($location);
      echo new JsonResponse($rows);
   }

   public function getCapacityFieldService()
   {
      $range = JFactory::getApplication()->input->get('range', 'mtd');
      //$model = $this->getModel('CapacityFieldService');
      $model = $this ->getModel();
      $rows = $model -> getCapacityFieldService('RICH',$range);
      echo new JsonResponse($rows);
   }

   public function getOfficeUtFieldService()
   {
      $range = JFactory::getApplication()->input->get('range', 'mtd');
      //$model = $this->getModel('CapacityFieldService');
      $model= $this->getModel();
      $rows = $model -> getOfficeUtFieldService('RICH',$range);

      echo new JsonResponse($rows);
   }

   public function getBillableUtFieldService()
   {
      $range = JFactory::getApplication()->input->get('range', 'mtd');
           
      //$model = $this ->getModel('CapacityFieldService');
      $model = $this->getModel();
      $rows = $model -> getBillableUtFieldService('RICH',$range);

      echo new JsonResponse($rows);
   }

   public function getKpi()
   {
      $isTotalsOnly = JFactory::getApplication()->input->get('isTotalsOnly', 0);
      $isSummary = JFactory::getApplication() -> input ->get('isSummary', 0);

      $model = $this ->getModel();
      $rows = $model ->getKpi($isTotalsOnly, $isSummary, 0);

      echo new JsonResponse($rows);
   }

   public function getDashboardFiltered()
   {
      $type = JFactory::getApplication()->input->get('type');
      $isCodeFiltered = JFactory::getApplication()->input->get('isCode');
      $model = $this->getModel();
      $rows = $model->getDashboardFiltered($type, $isCodeFiltered);
      echo new JsonResponse($rows);
   }

   public function getOfficeDashboardFiltered()
   {
      $model = $this->getModel();
      $rows = $model->getOfficeDashboardFiltered();
      echo new JsonResponse($rows);
   }

   private function getValueByFieldName($fields, $field_name) 
   {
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