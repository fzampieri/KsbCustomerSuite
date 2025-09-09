<?php
defined('_JEXEC') or die('Restricted access');
?>
<form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&view=inquiry'); ?>"
      method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">
    <h1>Inquiry Form</h1>
    <p>Please submit inquiries here. KSB will be on contact with you within 48 hours.</p>
    <?php echo $this->form->renderField('inquiry_no'); ?>

    <?php echo $this->form->renderField('date'); ?>

    <?php echo $this->form->renderField('company'); ?>

    <?php echo $this->form->renderField('contact'); ?>

    <?php echo $this->form->renderField('email'); ?>

    <?php echo $this->form->renderField('phone'); ?>

    <?php echo $this->form->renderField('subject'); ?>

    <?php echo $this->form->renderField('ksb_group'); ?>

    <?php echo $this->form->renderField('department'); ?>

    <?php echo $this->form->renderField('notes'); ?>

    <?php echo $this->form->renderField('responsible_party'); ?>

    <?php echo $this->form->renderField('followup_date'); ?>

    <?php echo $this->form->renderField('status'); ?>

    <?php echo $this->form->renderField('resolution'); ?>

    <?php echo $this->form->renderField('resolution_date'); ?>

    <?php echo $this->form->renderField('cost'); ?>

    <button type="button" class="btn btn-primary" onclick="Joomla.submitbutton('inquiry.submit')">Submit</button>

    <input type="hidden" name="task"/>
    <?php echo JHtml::_('form.token'); ?>
</form>