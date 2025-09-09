<?php 

defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\MVC\Model\AdminModel;
use Joomla\CMS\Factory;

class KsbComponentModelRegionalmanagers extends AdminModel
{
    protected $inforDb;

    public function __construct($config=array(), \Joomla\CMS\MVC\Factory\MVCFactoryInterface $factory=null)
    {
        parent::__construct($config, $factory);

        $this->inforDb = Factory::getContainer()->get('InforPdo');
    }

    public function getForm($data=array(), $loadData=true)
    {
        $form = $this->loadForm(
            'com_ksbcomponent.regionalmanagers',
            'regionalmanagers',
            array(
                'control' => 'jform',
                'load_data'=>$loadData
            )
        );

        if(empty($form))
        {
            $errors = $this->getErrors();
            throw new Exception(implode("\n", $errors), 500);
            return false;
        }

        return $form;
    }

    public function getCurrentManagers()
    {
        $stmt = $this->inforDb->prepare(self::GET_MANAGERS_SQL);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt->execute();
            $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
    }

    public function getRecord()
    {
        $input = Factory::getApplication()->input;
        $recordId = $input->get('id', 0, 'int');

       $stmt = $this->inforDb->prepare(self::GET_RECORD_SQL);
       if(!$stmt)
       {
        return false;
       }
       else
       {
        $stmt->execute(["id" => $recordId]);
        $set = $stmt->fetch(PDO::FETCH_ASSOC);
        return $set;
       }
    }

    public function getRecords()
    {
        $stmt = $this->inforDb->prepare(self::GET_RECORDS_SQL);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt->execute();
            $set = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
    }

    protected function loadFormData()
    {
        $data= JFactory::getApplication()->getUserState(
            'com_ksbcomponent.regionalmanagers',
            array()
        );

        return $data;
    }

    public function submitRecord($data)
    {
        $stmt = $this->inforDb->prepare(self::SUBMIT_RECORD_SQL);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt -> execute($data);
            return true;
        }
    }

    public function updateManager($data)
    {
        $stmt = $this->inforDb->prepare(self::UPDATE_MANAGER_SQL);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt ->execute($data);
            return true;
        }
    }

    public function updateRecord($data)
    {
        $stmt = $this->inforDb->prepare(self::UPDATE_RECORD_SQL);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt ->execute($data);
            return true;
        }
    }

    public function deleteManager($data)
    {
        $stmt = $this->inforDb->prepare(self::DELETE_MANAGER_SQL);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            $strippedData = $data["managers"];
            $stmt ->execute($data);
            return true;
        }
    }
    
    public function deleteRecord($data)
    {
        $stmt = $this->inforDb->prepare(self::DELETE_RECORD_SQL);
        if(!$stmt)
        {
            return false;
        }
        else
        {
            $strippedData = $data["id"];
            $stmt ->execute(["id" => $strippedData]);
            return true;
        }
    }

    //get record 
    const GET_RECORD_SQL = "EXECUTE [dbo].[KSBX_regional_manager_getRecord]
    @id = :id";

    //get managers 
    const GET_MANAGERS_SQL = "EXECUTE [dbo].[KSBX_regional_manager_getManagers]
    ";

    //get records 
    const GET_RECORDS_SQL = "EXECUTE [dbo].[KSBX_regional_manager_getRecords]";

    //submit record
    const SUBMIT_RECORD_SQL = "EXECUTE [dbo].[KSBX_regional_manager_submitRecord] 
    @county = :county, 
    @state = :state,
    @regional_number = :regional_number,
    @regional_manager = :regional_manager,
    @regional_email = :regional_email,
    @territory_email = :territory_email,
    @application_email = :application_email,
    @application_type = :application_type,
    @zip_code = :zip_code";

    //update manager
    const UPDATE_MANAGER_SQL = "EXECUTE [dbo].[KSBX_regional_manager_updateManager]
    @new_regional_manager = :regional_manager,
    @new_regional_number = :regional_number,
    @new_regional_email = :regional_email,
    @new_territory_email = :territory_email,
    @new_application_email = :application_email,
    @new_application_type = :application_type,
    @current_manager = :managers";

    //update record
    const UPDATE_RECORD_SQL = "EXECUTE [dbo].[KSBX_regional_manager_updateRecord] 
    @county = :county, 
    @state = :state,
    @regional_number = :regional_number,
    @regional_manager = :regional_manager,
    @regional_email = :regional_email,
    @territory_email = :territory_email,
    @application_email = :application_email,
    @application_type = :application_type,
    @zip_code = :zip_code,
    @id = :id";

    //delete record
    const DELETE_RECORD_SQL = "EXECUTE [dbo].[KSBX_regional_manager_deleteRecord] 
    @id = :id";

    //delete manager
    const DELETE_MANAGER_SQL = "EXECUTE [dbo].[KSBX_regional_manager_deleteManager] 
    @manager_to_delete = :managers";
}