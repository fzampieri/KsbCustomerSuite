<?php


defined("\x5f\x4a\x45\x58\x45\x43") or die;
use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\MVC\Controller\AdminController;
use Joomla\CMS\Language\Text;
require_once JPATH_COMPONENT . "\x2f\x68\x65\154\x70\x65\x72\163\x2f\x6d\x6f\x2d\x73\141\155\154\x2d\165\x74\151\x6c\151\164\x79\x2e\160\x68\160";
require_once JPATH_COMPONENT . "\57\150\x65\x6c\160\x65\x72\x73\x2f\x6d\157\55\163\x61\155\154\x2d\x63\x75\x73\164\157\155\x65\162\x2d\x73\145\x74\x75\x70\56\160\150\x70";
require_once JPATH_COMPONENT . "\57\150\x65\154\x70\145\162\x73\x2f\x6d\157\x5f\x73\x61\155\x6c\x5f\163\x75\160\x70\x6f\x72\164\x2e\160\150\x70";
require_once JPATH_COMPONENT . "\57\x68\145\x6c\x70\x65\x72\163\57\x6d\151\x6e\x69\x6f\x72\x61\x6e\147\145\137\163\141\155\x6c\56\160\150\x70";
require_once JPATH_COMPONENT . "\57\x68\145\154\160\145\162\163\57\x4d\157\103\x6f\156\x73\x74\141\x6e\x74\163\56\x70\150\160";
if (Factory::getUser()->authorise("\x63\157\162\x65\56\155\x61\156\x61\x67\145", "\143\157\155\137\x6d\151\x6e\x69\x6f\x72\x61\156\x67\145\x5f\x73\x61\x6d\x6c")) {
    goto PA;
}
throw new Exception(Text::_("\x4a\x45\x52\122\x4f\122\137\x41\x4c\x45\122\124\116\x4f\x41\125\124\110\117\122"));
PA:
JLoader::registerPrefix("\115\151\x6e\151\x6f\x72\x61\156\x67\x65\137\163\141\155\x6c", JPATH_COMPONENT_ADMINISTRATOR);
$ct = BaseController::getInstance("\x4d\151\x6e\151\x6f\162\141\156\x67\x65\x5f\163\141\x6d\x6c");
if (!empty(Factory::getApplication()->input->get("\x74\141\x73\153"))) {
    goto IE;
}
$ct->execute('');
goto w0;
IE:
$ct->execute(Factory::getApplication()->input->get("\x74\141\x73\x6b"));
w0:
$ct->redirect();
