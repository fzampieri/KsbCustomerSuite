<?php


defined("\x4a\120\x41\124\110\137\x42\101\x53\x45") or die;
jimport("\x6a\x6f\x6f\x6d\154\141\56\146\x6f\162\x6d\56\x66\x6f\x72\155\146\151\x65\x6c\x64");
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
class JFormFieldTimecreated extends JFormField
{
    protected $type = "\x74\151\x6d\145\143\x72\x65\x61\x74\x65\144";
    protected function getInput()
    {
        $bF = array();
        $su = $this->value;
        if (strtotime($su)) {
            goto kv;
        }
        $su = Factory::getDate("\x6e\157\167", Factory::getConfig()->get("\x6f\x66\146\x73\x65\164"))->toSql(true);
        $bF[] = "\74\x69\156\x70\x75\x74\x20\164\x79\x70\x65\75\42\x68\x69\x64\144\x65\156\x22\40\x6e\x61\x6d\x65\75\42" . $this->name . "\x22\x20\166\141\x6c\165\145\x3d\42" . $su . "\42\40\x2f\x3e";
        kv:
        $ze = (bool) $this->element["\x68\151\x64\x64\145\156"];
        if (!($ze == null || !$ze)) {
            goto vN;
        }
        $AG = new JDate($su);
        $WU = $AG->format(Text::_("\104\101\124\105\x5f\x46\117\x52\x4d\x41\x54\x5f\x4c\103\62"));
        $bF[] = "\74\x64\151\166\76" . $WU . "\x3c\x2f\x64\151\x76\76";
        vN:
        return implode($bF);
    }
}
