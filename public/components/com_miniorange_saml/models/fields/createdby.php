<?php


defined("\x4a\120\x41\x54\110\x5f\x42\x41\123\105") or die;
jimport("\152\157\x6f\155\154\141\56\x66\157\x72\x6d\x2e\146\157\x72\155\146\x69\x65\154\x64");
use Joomla\CMS\Factory;
class JFormFieldCreatedby extends JFormField
{
    protected $type = "\143\x72\x65\141\164\145\x64\x62\x79";
    protected function getInput()
    {
        $bF = array();
        $tD = $this->value;
        if ($tD) {
            goto xg;
        }
        $user = Factory::getUser();
        $bF[] = "\74\x69\156\x70\x75\164\x20\x74\171\160\x65\75\42\x68\x69\x64\144\x65\x6e\42\x20\156\x61\x6d\145\75\42" . $this->name . "\42\x20\166\x61\x6c\x75\145\x3d\x22" . $user->id . "\42\x20\57\x3e";
        goto S0;
        xg:
        $user = Factory::getUser($tD);
        S0:
        $bF[] = "\74\x64\151\x76\x3e" . $user->name . "\x20\x28" . $user->username . "\x29\x3c\57\144\151\166\x3e";
        return implode($bF);
    }
}
