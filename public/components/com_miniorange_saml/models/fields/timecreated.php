<?php


defined("\x4a\x50\x41\x54\x48\x5f\102\101\123\105") or die;
jimport("\152\x6f\157\155\x6c\x61\x2e\x66\x6f\162\155\56\x66\x6f\x72\x6d\x66\151\x65\x6c\x64");
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
class JFormFieldTimecreated extends JFormField
{
    protected $type = "\x74\151\x6d\x65\x63\162\x65\141\164\145\144";
    protected function getInput()
    {
        $bF = array();
        $su = $this->value;
        if (strtotime($su)) {
            goto VA;
        }
        $su = Factory::getDate()->toSql();
        $bF[] = "\74\151\x6e\160\x75\x74\40\x74\171\160\145\x3d\42\x68\x69\x64\x64\x65\x6e\42\x20\x6e\x61\155\145\75\42" . $this->name . "\x22\40\x76\141\154\x75\145\75\x22" . $su . "\42\x20\x2f\76";
        VA:
        $ze = (bool) $this->element["\x68\151\144\144\x65\x6e"];
        if (!($ze == null || !$ze)) {
            goto Mp;
        }
        $AG = new JDate($su);
        $WU = $AG->format(Text::_("\x44\101\x54\x45\x5f\x46\x4f\x52\x4d\x41\124\x5f\x4c\103\62"));
        $bF[] = "\74\x64\x69\x76\x3e" . $WU . "\74\x2f\x64\151\166\x3e";
        Mp:
        return implode($bF);
    }
}
