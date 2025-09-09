<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Toolbar\ToolbarHelper;

defined('_JEXEC') or die;

/**
 * KsbComponent view.
 *
 * @package   KsbComponent
 * @since     1.0.0
 */
class KsbComponentViewKsbComponent extends HtmlView {
    /**
     * KsbComponent helper
     *
     * @var    KsbComponentHelper
     * @since  1.0.0
     */
    protected $helper;

    /**
     * The sidebar to show
     *
     * @var    string
     * @since  1.0.0
     */
    protected $sidebar = '';

    /**
     * Execute and display a template script.
     *
     * @param string $tpl The name of the template file to parse; automatically searches through the template paths.
     *
     * @return  mixed  A string if successful, otherwise a JError object.
     *
     * @see     fetch()
     * @since   1.0.0
     */
    public function display($tpl = null) {
        // Show the toolbar
        $this->toolbar();

        // Show the sidebar
        $this->helper = new KsbComponentHelper;
        $this->helper->addSubmenu('KsbComponent');
        $this->sidebar = HTMLHelper::_('sidebar.render');

        // Display it all
        return parent::display($tpl);
    }

    /**
     * Displays a toolbar for a specific page.
     *
     * @return  void
     *
     * @since   1.0.0
     */
    private function toolbar() {
        ToolBarHelper::title(Text::_('COM_KSBCOMPONENT'), '');

        // Options button.
        if (Factory::getUser()->authorise('core.admin', 'com_ksbcomponent')) {
            ToolBarHelper::preferences('com_ksbcomponent');
        }
    }
}
