<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @link       http://your.url.com
 */

use Joomla\CMS\Language\Text;
use Joomla\CMS\HTML\HTMLHelper;

defined('_JEXEC') or die;

/**
 * KsbComponent helper.
 *
 * @package   KsbComponent
 * @since     1.0.0
 */
class KsbComponentHelper {
    /**
     * Render submenu.
     *
     * @param string $vName The name of the current view.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    public function addSubmenu($vName) {
        HTMLHelper::_('sidebar.addEntry', Text::_('COM_KSBCOMPONENT'), 'index.php?option=com_ksbcomponent&view=KsbComponent', $vName === 'KsbComponent');
    }
}
