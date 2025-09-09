<?php


defined("\x5f\x4a\105\x58\105\103") or die;
use Joomla\CMS\Factory;
jimport("\x6a\157\157\155\154\x61\x2e\x61\x70\x70\154\151\x63\141\x74\x69\x6f\x6e\56\x63\x6f\x6d\x70\157\x6e\145\x6e\x74\56\x63\157\x6e\x74\x72\x6f\x6c\x6c\145\x72");
JLoader::registerPrefix("\115\x69\156\x69\157\x72\x61\x6e\147\x65\x5f\x73\141\x6d\154", JPATH_COMPONENT);
JLoader::register("\x4d\x69\156\151\157\x72\x61\x6e\147\x65\x5f\163\141\155\x6c\x43\157\x6e\x74\x72\157\x6c\x6c\x65\x72", JPATH_COMPONENT . "\x2f\x63\157\156\x74\x72\157\154\154\x65\x72\56\160\150\x70");
$ct = JControllerLegacy::getInstance("\115\151\x6e\x69\x6f\x72\141\156\x67\x65\x5f\x73\x61\155\x6c");
$ct->execute(Factory::getApplication()->input->get("\x74\x61\163\153"));
$ct->redirect();
