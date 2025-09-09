<?php


defined("\112\x50\101\x54\110\137\x42\x41\x53\105") or die;
jimport("\152\157\x6f\x6d\x6c\141\x2e\146\157\x72\155\x2e\x66\157\x72\155\x66\x69\145\x6c\144");
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
class JFormFieldTimeupdated extends JFormField
{
    protected $type = "\x74\x69\155\x65\165\x70\x64\x61\x74\x65\144";
    protected function getInput()
    {
        $bF = array();
        $L2 = $this->value;
        $ze = (bool) $this->element["\150\151\x64\144\145\x6e"];
        if (!($ze == null || !$ze)) {
            goto up;
        }
        if (!strtotime($L2)) {
            goto Dn;
        }
        $AG = new JDate($L2);
        $WU = $AG->format(Text::_("\x44\101\x54\x45\137\106\117\x52\x4d\x41\x54\137\x4c\103\x32"));
        $bF[] = "\x3c\144\x69\x76\76" . $WU . "\74\57\144\x69\166\76";
        goto O1;
        Dn:
        $bF[] = "\x2d";
        O1:
        up:
        $ne = Factory::getDate()->toSql();
        $bF[] = "\74\151\156\160\165\x74\x20\x74\171\160\x65\75\x22\150\x69\144\x64\x65\156\42\40\156\x61\x6d\145\75\42" . $this->name . "\42\x20\166\x61\154\165\145\75\x22" . $ne . "\x22\x20\x2f\x3e";
        return implode($bF);
    }
}
