<?php


defined("\x4a\120\x41\124\110\x5f\x42\101\x53\x45") or die;
jimport("\x6a\x6f\x6f\x6d\x6c\x61\x2e\146\x6f\162\x6d\x2e\146\x6f\162\x6d\146\151\x65\x6c\x64");
use Joomla\CMS\Factory;
class JFormFieldModifiedby extends JFormField
{
    protected $type = "\x6d\x6f\x64\x69\x66\151\145\x64\142\171";
    protected function getInput()
    {
        $bF = array();
        $user = Factory::getUser();
        $bF[] = "\74\151\x6e\x70\165\x74\x20\x74\171\160\x65\x3d\x22\150\x69\144\144\x65\156\42\40\x6e\x61\155\145\75\x22" . $this->name . "\42\40\x76\141\154\165\x65\75\x22" . $user->id . "\x22\x20\57\x3e";
        $bF[] = "\74\x64\x69\166\76" . $user->name . "\40\x28" . $user->username . "\x29\x3c\57\144\151\x76\x3e";
        return implode($bF);
    }
}
