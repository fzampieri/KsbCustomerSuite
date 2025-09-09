<?php


defined("\137\x4a\x45\130\105\103") or die;
use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Factory;
class Miniorange_samlController extends AdminController
{
    public function display($W4 = false, $FV = false)
    {
        $da = Factory::getApplication()->input->getCmd("\166\151\145\x77", "\x6d\x79\x61\143\x63\157\x75\x6e\164\163");
        Factory::getApplication()->input->set("\166\x69\x65\x77", $da);
        parent::display($W4, $FV);
        return $this;
    }
}
