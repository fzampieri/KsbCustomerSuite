<?php


defined("\112\120\101\124\110\x5f\x42\x41\x53\105") or die;
jimport("\152\x6f\x6f\155\x6c\141\56\146\x6f\162\155\56\146\157\162\155\x66\151\145\154\144");
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
class JFormFieldTimeupdated extends JFormField
{
    protected $type = "\x74\x69\155\x65\x75\x70\144\x61\x74\145\144";
    protected function getInput()
    {
        $bF = array();
        $L2 = $this->value;
        $ze = (bool) $this->element["\x68\151\x64\x64\145\x6e"];
        if (!($ze == null || !$ze)) {
            goto BG;
        }
        if (!strtotime($L2)) {
            goto ja;
        }
        $AG = new JDate($L2);
        $WU = $AG->format(Text::_("\x44\x41\x54\x45\137\106\117\122\x4d\101\x54\x5f\114\103\x32"));
        $bF[] = "\x3c\x64\x69\x76\76" . $WU . "\x3c\57\144\x69\x76\76";
        goto e5;
        ja:
        $bF[] = "\55";
        e5:
        BG:
        $ne = Factory::getDate("\156\x6f\x77", Factory::getConfig()->get("\x6f\146\x66\x73\x65\x74"))->toSql(true);
        $bF[] = "\74\151\156\160\165\x74\x20\164\x79\160\145\75\x22\150\x69\x64\x64\145\x6e\42\40\x6e\x61\x6d\145\x3d\x22" . $this->name . "\x22\x20\x76\x61\154\165\x65\75\x22" . $ne . "\x22\x20\x2f\x3e";
        return implode($bF);
    }
}
