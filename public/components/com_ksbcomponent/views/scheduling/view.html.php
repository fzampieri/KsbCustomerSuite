<?php 

use Joomla\CMS\MVC\View\HtmlView;
use Joomla\CMS\Factory;

class KsbComponentViewScheduling extends HtmlView
{
    public function display($tpl=null)
    {
        $funcType = Factory::getApplication()->input->get('functype', 'default', 'STRING');
        parent::display($funcType);
    }
}

?>