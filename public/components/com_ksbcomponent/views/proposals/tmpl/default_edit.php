<?php 

use Joomla\CMS\Form\Form;
use Joomla\CMS\Factory;

defined('_JEXEC') or die('Restricted access');

//grab the model
$proposalKey = $_GET['proposalKey'];



$model = $this-> getModel();
//$formType = $model -> getFormType();


 $proposalData = $model->getProposalByKey($proposalKey);



?>
    <form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=proposals');?>"
    method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">

<h1>Proposal Form</h1>
<p>Please edit proposals here.</p>

<?php 
   
   $this->form ->setFieldAttribute('prop_num','readonly',true);
   $this->form ->setFieldAttribute('co_num','readonly',true);
   $this->form ->setFieldAttribute('est_num','readonly',true);
   $this->form ->bind($proposalData);
 

    
   foreach ($this->form->getFieldset('proposalForm') as $field)
    {
            echo $field -> renderField($fieldName);

    }

     
?> 




<button type="button"  class="btn btn-primary" onclick="Joomla.submitbutton('proposals.edit')">Submit</button>
<button type="button" class="btn btn-danger" onclick="Joomla.submitbutton('proposals.cancel')">Cancel</button>

<input type="hidden" name="task" />
<?php echo JHtml::_('form.token');?>
</form>



