<?php


use Joomla\CMS\Factory;
use Joomla\CMS\Object\CMSObject;
use Joomla\CMS\HTML\Sidebar;
use Joomla\CMS\Language\Text;
defined("\137\112\105\x58\x45\103") or die;
class Miniorange_samlHelpersMiniorange_saml
{
    public static function addSubmenu($P2 = '')
    {
    }
    public static function getActions()
    {
        $user = Factory::getUser();
        $bV = new CMSObject();
        $vc = "\143\x6f\155\x5f\155\x69\156\151\x6f\162\141\x6e\x67\145\x5f\163\141\x6d\x6c";
        $Fz = array("\x63\157\x72\145\x2e\x61\144\155\x69\156", "\143\x6f\162\145\56\155\141\156\141\147\145", "\143\x6f\x72\x65\56\143\x72\145\141\x74\x65", "\143\x6f\x72\x65\56\145\x64\x69\x74", "\x63\157\162\x65\x2e\x65\144\151\x74\56\157\x77\x6e", "\x63\x6f\162\x65\x2e\x65\144\151\164\56\x73\164\141\164\145", "\x63\157\162\145\x2e\x64\145\154\x65\164\x65");
        foreach ($Fz as $nQ) {
            $bV->set($nQ, $user->authorise($nQ, $vc));
            L5:
        }
        MC:
        return $bV;
    }
}
