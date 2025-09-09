<?php
/**
 * @package     Joomla.Administrator
 * @subpackage  com_ksbcomponent
 *
 * @copyright   Copyright (C) 2022 - KSB Inc.
 */

// No direct access to this file
defined('_JEXEC') or die('Restricted Access');
?>
<form action="index.php?option=com_ksbcomponent&view=inquiries" method="post" id="adminForm" name="adminForm">
    <table class="table table-striped table-hover">
        <thead>
        <tr>
            <th width="2%">
                <?php echo JHtml::_('grid.checkall'); ?>
            </th>
            <th width="1%">Inquiry No</th>
            <th>Date</th>
            <th>Company</th>
            <th width="50%">
                Subject
            </th>
        </tr>
        </thead>
        <tfoot>
        <tr>
            <td colspan="5">
                <?php echo $this->pagination->getListFooter(); ?>
            </td>
        </tr>
        </tfoot>
        <tbody>
        <?php if (!empty($this->items)) : ?>
            <?php foreach ($this->items as $i => $row) :
                $link = JRoute::_('index.php?option=com_ksbcomponent&task=inquiry.edit&inquiry_no=' . $row->inquiry_no);
                ?>
                <tr onclick="location.href='<?php echo $link; ?>'" style="cursor: pointer">
                    <td onclick="event.stopPropagation()">
                        <?php echo JHtml::_('grid.id', $i, $row->inquiry_no); ?>
                    </td>
                    <td>
                        <a href="<?php echo $link; ?>" title="Edit Report">
                            <?php echo $row->inquiry_no ?>
                        </a>
                    </td>
                    <td>
                        <?= $row->date ?>
                    </td>
                    <td>
                        <?= $row->company ?>
                    </td>

                    <td>
                        <?php echo $row->subject; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
    <input type="hidden" name="task" value=""/>
    <input type="hidden" name="boxchecked" value="0"/>
    <?php echo JHtml::_('form.token'); ?>
</form>