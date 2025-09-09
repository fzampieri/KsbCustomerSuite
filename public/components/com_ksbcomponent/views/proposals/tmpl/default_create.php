<?php 
//use Joomla\CMS\JFactory; 

defined('_JEXEC') or die('Restricted access');


$model = $this->getModel();

$user = JFactory::getUser();
$userName = $user->name; 

?>
    <form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=proposals');?>"
    method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">

<h1>Proposal Form</h1>
<p>Submit a New Proposal</p>

<?php 

    $this->form->setValue('resp', $userName,'_default');
    $this->form->setFieldAttribute('resp', 'hint', $userName);
    $this->form->setFieldAttribute('resp', 'readonly', true);
    $this->form->setFieldAttribute('co_num','disabled',true);
    $this->form->setFieldAttribute('est_num', 'disabled',true);
    foreach($this->form->getFieldset('proposalForm') as $field)
    {
        
        echo $field->renderField();
    }
    ?>

<button type="button" class="btn btn-primary" onclick="Joomla.submitbutton('Proposals.submit')">Submit</button>
<button type="button" class="btn btn-danger" onclick="Joomla.submitbutton('Proposals.cancel')">Cancel</button>
<input type="hidden" name="task"/>
<?php echo JHtml::_('form.token');?>
</form>








