<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_ksbcomponent
 *
 * @copyright   Copyright (C) 2022 - KSB, Inc.
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

// No direct access
defined('_JEXEC') or die('Restricted access');

?>
<form action="<?php echo JRoute::_('index.php?option=com_ksbcomponent&layout=edit&inquiry_no=' . $this->item->inquiry_no); ?>"
      method="post" name="adminForm" id="adminForm" enctype="multipart/form-data">
    <div class="form-horizontal">
        <fieldset class="adminform">
            <legend>Details</legend>
            <div class="row-fluid">
                <div class="span6">
                    <?php
                    foreach ($this->form->getFieldset() as $field) {
                        echo $field->renderField();
                    }
                    ?>
                </div>
            </div>
        </fieldset>
    </div>
    <input type="hidden" name="task" value="inquiry.edit"/>
    <?php echo JHtml::_('form.token'); ?>
</form>
