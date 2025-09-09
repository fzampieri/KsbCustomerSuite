<?php 

 use Joomla\CMS\MVC\Model\FormModel;

defined('_JEXEC') or die('Restricted access');

class KsbComponentModelProposals extends FormModel
{

    private $inforDb;
    //private $site;
    // private $formType;
    // private $formControl;
    // private $formName;
    // private $formId;

    public function __construct($config = array(), \Joomla\CMS\MVC\Factory\MVCFactoryInterface $factory = null)
    {
        parent::__construct($config,$factory);
        $option = array();
        $db = require(JPATH_COMPONENT_ADMINISTRATOR . '/helpers/externalDbo.php');

        $Infor_PDO_dsn = "sqlsrv:Server=ksbusa-sql01.ksbusa.com;Database=ksbsyte9";
        $Infor_PDO_username = "KsbIncLive";
        $Infor_PDO_password = "4415PPLive";
        $this->inforDb = new PDO($Infor_PDO_dsn, $Infor_PDO_username, $Infor_PDO_password);
        parent::setDbo($db);

        //get the site information on model creation
        //self::getSite();


    }

    // public function getFormControl()
    // {
    //     return $this -> formControl;
    // }

    // public function getFormId()
    // {
    //     return $this-> formId;
    // }

    // public function getFormType()
    // {
    //     return $this->formType;
    // }

    // private function getSite()
    // {
    //     $config = JFactory::getConfig();
    //     $this -> site = $config->get('sitename');
    //     if(str_contains($this->site,'Repair') )
    //     {
    //         $this ->formType = 2; 
    //         $this ->formId = 'com_ksbcomponent.repairproposal';
    //         $this ->formName = 'repairproposals';
    //         $this ->formControl = 'rform';
    //     }
    //     else
    //     {
    //         $this ->formType = 1;
    //         $this ->formId = 'com_ksbcomponent.proposal';
    //         $this ->formName = 'proposals';
    //         $this ->formControl = 'jform';
    //     }
    // }

    public function getForm($data =array(), $loadData = true)
    {
        
         
        
        $form = $this ->loadForm(
            'com_ksbcomponent.proposals',
            'proposals',
            array(
                'control' => 'jform',
                'load_data' =>$loadData 
            )
         
        );
        

        if (empty($form))
        {
           
            $errors = $this->getErrors();
            throw new Exception(implode("\n",$errors),500);
        }

        return $form;
    }

    protected function loadFormData()
    {        
    
       
         $data =JFactory::getApplication()->getUserState(
            'com_ksbcomponent.proposals',
            array()
        );


       
       
        return $data;
    }

    public function getProposalByKey($proposalKey)
    {
     

        $stmt = $this ->inforDb ->prepare(self::GET_PROPOSAL);

        if(!$stmt)
        {
            return "An error occurred during preparation";
        
        }
        else
        {
            $cust_num = null;
            $stmt ->bindParam(1,$proposalKey,PDO::PARAM_STR);
            $stmt ->bindParam(2,$cust_num);
            $stmt ->execute();
            $result = $stmt ->fetch(PDO::FETCH_ASSOC);

            if(!$result)
            {
            return "No proposal was found using that key" + $proposalKey;
            }
            else
            {
                return $result;
            }
        }
        }
            
    

   
    
    public function insertFormData($validData)
    {
    
        
         
        $stmt = $this->inforDb -> prepare(self::PROPOSAL_SUBMIT_SQL);

        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt ->bindParam(1, $validData['rfq_date'], PDO::PARAM_STR);
            $stmt ->bindParam(2, $validData['proposal_date'], PDO::PARAM_STR);
            $stmt ->bindParam(3, $validData['prop_num'], PDO::PARAM_STR);
            $stmt ->bindParam(4, $validData['resp'], PDO::PARAM_STR);
            $stmt ->bindParam(5, $validData['division'],PDO::PARAM_STR);
            $stmt ->bindParam(6, $validData['state'],PDO::PARAM_STR);
            $stmt ->bindParam(7, $validData['rm'],PDO::PARAM_STR);
            $stmt ->bindParam(8, $validData['cust_type'],PDO::PARAM_STR);
            $stmt ->bindParam(9, $validData['cust_name'],PDO::PARAM_STR);
            $stmt ->bindParam(10,$validData['serial_num'],PDO::PARAM_STR);
            $stmt ->bindParam(11,$validData['ident_num'],PDO::PARAM_STR);
            $stmt ->bindParam(12,$validData['pump_model'],PDO::PARAM_STR);
            $stmt ->bindParam(13,$validData['pump_size'],PDO::PARAM_STR);
            $stmt ->bindParam(14,$validData['ksb_factory'],PDO::PARAM_STR);
            $stmt ->bindParam(15,$validData['gen_description'],PDO::PARAM_STR);
            $stmt ->bindParam(16,$validData['amount'],PDO::PARAM_STR);
            $stmt ->bindParam(17,$validData['status'],PDO::PARAM_STR);
            $stmt ->bindParam(18,$validData['comments'],PDO::PARAM_STR);
            $stmt ->bindParam(19,$validData['cust_po_date'],PDO::PARAM_STR);
            $stmt ->bindParam(20,$validData['po_num'],PDO::PARAM_STR);
            $stmt ->bindParam(21,$validData['po_amount'],PDO::PARAM_STR);
            $stmt ->bindParam(22,$validData['co_num'],PDO::PARAM_STR);
            $stmt ->bindParam(23,$validData['est_num'],PDO::PARAM_STR);
            $stmt ->bindParam(24,$validData['cust_num'],PDO::PARAM_STR);
            $stmt ->bindParam(25,$validData['line_items'],PDO::PARAM_STR);



            $stmt -> execute();
            return true;
        
                
        
            
            
        }
    }

    public function editFormData($validData)
    {
       

       
        $stmt = $this ->inforDb ->prepare(self::PROPOSAL_EDIT_SQL);

        if(!$stmt)
        {
            echo "An error occurred";
        }
        else 
        {
            $stmt ->bindParam(1,$validData['rfq_date'],PDO::PARAM_STR);
            $stmt ->bindParam(2,$validData['proposal_date'],PDO::PARAM_STR);
            $stmt ->bindParam(3,$validData['prop_num'], PDO::PARAM_STR);
            $stmt ->bindParam(4,$validData['resp'],PDO::PARAM_STR);
            $stmt ->bindParam(5,$validData['division'],PDO::PARAM_STR);
            $stmt ->bindParam(6,$validData['state'],PDO::PARAM_STR);
            $stmt ->bindParam(7,$validData['rm'],PDO::PARAM_STR);
            $stmt ->bindParam(8,$validData['cust_type'],PDO::PARAM_STR);
            $stmt ->bindParam(9,$validData['cust_name'],PDO::PARAM_STR);
            $stmt ->bindParam(10,$validData['serial_num'],PDO::PARAM_STR);
            $stmt ->bindParam(11,$validData['ident_num'],PDO::PARAM_STR);
            $stmt ->bindParam(12,$validData['pump_model'],PDO::PARAM_STR);
            $stmt ->bindParam(13,$validData['pump_size'],PDO::PARAM_STR);
            $stmt ->bindParam(14,$validData['ksb_factory'],PDO::PARAM_STR);
            $stmt ->bindParam(15,$validData['gen_description'],PDO::PARAM_STR);
            $stmt ->bindParam(16,$validData['amount'],PDO::PARAM_STR);
            $stmt ->bindParam(17,$validData['status'],PDO::PARAM_STR);
            $stmt ->bindParam(18,$validData['comments'],PDO::PARAM_STR);
            $stmt ->bindParam(19,$validData['cust_po_date'],PDO::PARAM_STR);
            $stmt ->bindParam(20,$validData['po_num'],PDO::PARAM_STR);
            $stmt ->bindParam(21,$validData['po_amount'],PDO::PARAM_STR);
            $stmt ->bindParam(22,$validData['co_num'],PDO::PARAM_STR);
            $stmt ->bindParam(23,$validData['est_num'],PDO::PARAM_STR);
            $stmt ->bindParam(24,$validData['cust_num'],PDO::PARAM_STR);
            $stmt ->bindParam(25,$validData['proposalKey'],PDO::PARAM_STR);
            $stmt ->bindParam(26,$validData['line_items'],PDO::PARAM_STR);

            $stmt ->execute();
            return true;
       
        }
    }

    public function getProposals()
    {
        
        $stmt = $this ->inforDb -> prepare(self::GET_PROPOSAL);

        $proposalId = null;
        $cust_num = null;

        if(!$stmt)
        {
            return false;
        }
        else 
        {
            $stmt->bindParam(1,$proposalId, PDO::PARAM_STR);
            $stmt->bindParam(2,$cust_num, PDO::PARAM_STR);
            $stmt -> execute();
            $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
            return $set;

        }
      
    }


    public function getProposalSet($userSalesPersonId)
    {

        $stmt = $this->inforDb -> prepare(self::GET_PROPOSAL);
        $proposalId = null;

        if(!$stmt)
        {
            return false;
        }
        else
        {
            $stmt->bindParam(1, $proposalId, PDO::PARAM_STR);
            $stmt ->bindParam(2, $userSalesPersonId, PDO::PARAM_STR);

            $stmt -> execute();
            $set = $stmt ->fetchAll(PDO::FETCH_ASSOC);
            return $set;
        }
    }

    const PROPOSAL_SUBMIT_SQL = 
    " EXECUTE [dbo].[insert_spareparts_proposallog] 
         @rfq_date = ?
        ,@proposal_date = ?
        ,@prop_num = ?
        ,@resp = ?
        ,@division = ?
        ,@state = ?
        ,@rm = ?
        ,@cust_type = ?
        ,@cust_name = ?
        ,@serial_num = ?
        ,@ident_num = ?
        ,@pump_model = ?
        ,@pump_size = ?
        ,@ksb_factory = ?
        ,@gen_description = ?
        ,@amount = ?
        ,@status = ?
        ,@comments = ?
        ,@cust_po_date = ?
        ,@po_num = ?
        ,@po_amount = ?
        ,@co_num = ?
        ,@est_num = ?
        ,@cust_num = ?
        ,@line_items = ?
        ";

    
    //const PROPOSAL_GET_SQL = "select * from ksb_spareparts_proposallog where ltrim(rtrim(proposalkey)) = ?";
    
    const GET_PROPOSAL = 
    " EXECUTE [dbo].[GetSparePartsProposal] 
         @proposalId = ?
        ,@cust_num = ?
    ";

    const PROPOSAL_EDIT_SQL = 
    " EXECUTE [dbo].[update_spareparts_proposallog] 
         @rfq_date =?
        ,@proposal_date =?
        ,@prop_num =?
        ,@resp =?
        ,@division =?
        ,@state =?
        ,@rm =?
        ,@cust_type =?
        ,@cust_name =?
        ,@serial_num =?
        ,@ident_num =?
        ,@pump_model =?
        ,@pump_size =?
        ,@ksb_factory =?
        ,@gen_description =?
        ,@amount =?
        ,@status =?
        ,@comments =?
        ,@cust_po_date =?
        ,@po_num =?
        ,@po_amount =?
        ,@co_num =?
        ,@est_num =?
        ,@cust_num =?
        ,@proposalkey =?
        ,@line_items = ?
    
    ";
    }

  
