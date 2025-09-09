<?php


defined("\x4a\x50\101\x54\x48\x5f\x42\x41\x53\x45") or die;
jimport("\x6a\x6f\x6f\x6d\x6c\x61\x2e\146\157\162\x6d\56\146\x6f\162\x6d\x66\151\145\154\144");
use Joomla\CMS\Factory;
class JFormFieldModifiedby extends JFormField
{
    protected $type = "\x6d\157\x64\x69\146\151\x65\x64\142\x79";
    protected function getInput()
    {
        $bF = array();
        $user = Factory::getUser();
        $bF[] = "\x3c\x69\x6e\x70\x75\164\x20\x74\171\x70\x65\x3d\x22\x68\x69\144\144\x65\x6e\x22\40\156\x61\155\x65\75\42" . $this->name . "\x22\40\166\x61\x6c\x75\x65\75\42" . $user->id . "\42\x20\57\76";
        $bF[] = "\74\x64\151\x76\x3e" . $user->name . "\x20\x28" . $user->username . "\x29\74\57\x64\151\x76\x3e";
        return implode($bF);
    }
}
