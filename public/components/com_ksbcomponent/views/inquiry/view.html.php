<?php
/**
 * @package    KsbComponent
 *
 * @author     grant <your@email.com>
 * @copyright  A copyright
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 * @link       http://your.url.com
 */
defined('_JEXEC') or die('Restricted access');

use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Factory;

defined('_JEXEC') or die;

class KsbComponentViewInquiry extends HtmlView
{
    public function display($tpl = null)
    {
        if (!$this->form = $this->get('form')) {
            echo "Can't load form<br>";
            return;
        }
        parent::display($tpl);
    }
}
