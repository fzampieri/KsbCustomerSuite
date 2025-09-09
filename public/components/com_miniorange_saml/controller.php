<?php


defined("\137\x4a\x45\x58\105\103") or die;
jimport("\x6a\x6f\157\x6d\x6c\x61\56\141\x70\160\154\151\143\x61\164\151\157\156\x2e\143\157\x6d\160\x6f\156\x65\x6e\164\x2e\143\x6f\156\164\x72\157\154\x6c\145\162");
use Joomla\CMS\Factory;
class Miniorange_samlController extends JControllerLegacy
{
    public function display($W4 = false, $FV = false)
    {
        $da = Factory::getApplication()->input->getCmd("\166\x69\x65\167", "\x6d\171\141\143\x63\157\x75\x6e\x74\163");
        Factory::getApplication()->input->set("\x76\151\145\x77", $da);
        parent::display($W4, $FV);
        return $this;
    }
}
