<?php


defined("\x4a\x50\x41\124\110\x5f\102\101\x53\x45") or die;
use Joomla\CMS\Factory;
jimport("\x6a\157\157\x6d\154\141\x2e\x66\x6f\162\155\56\146\x6f\162\155\x66\151\145\x6c\x64");
class JFormFieldCreatedby extends JFormField
{
    protected $type = "\143\x72\145\141\164\145\144\x62\171";
    protected function getInput()
    {
        $bF = array();
        $tD = $this->value;
        if ($tD) {
            goto rg;
        }
        $user = Factory::getUser();
        $bF[] = "\x3c\151\x6e\x70\x75\164\40\x74\x79\160\x65\75\42\150\151\x64\x64\x65\156\x22\x20\156\141\155\x65\x3d\42" . $this->name . "\x22\x20\x76\141\x6c\x75\x65\x3d\42" . $user->id . "\42\x20\57\x3e";
        goto lY;
        rg:
        $user = Factory::getUser($tD);
        lY:
        $bF[] = "\x3c\x64\x69\x76\x3e" . $user->name . "\40\x28" . $user->username . "\51\74\x2f\144\151\166\x3e";
        return implode($bF);
    }
}
