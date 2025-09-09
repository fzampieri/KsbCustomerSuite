<?php


defined("\x5f\x4a\x45\130\105\x43") or die("\122\x65\163\x74\x72\151\x63\164\145\144\40\141\x63\x63\145\163\163");
jimport("\x6a\157\x6f\x6d\x6c\141\56\x66\x6f\162\155\x2e\146\157\x72\155\x66\x69\x65\154\x64");
use Joomla\CMS\Language\Text;
class JFormFieldSubmit extends JFormField
{
    protected $type = "\x73\165\142\x6d\x69\x74";
    protected $value;
    protected $for;
    public function getInput()
    {
        $this->value = $this->getAttribute("\166\x61\154\165\x65");
        return "\74\142\x75\x74\164\x6f\156\40\151\144\75\42" . $this->id . "\x22" . "\x20\x6e\x61\x6d\x65\x3d\42\x73\x75\142\155\151\x74\x5f" . $this->for . "\x22" . "\x20\x76\x61\x6c\165\x65\x3d\x22" . $this->value . "\42" . "\x20\164\x69\164\x6c\x65\x3d\x22" . Text::_("\x4a\x53\x45\x41\x52\103\x48\x5f\106\x49\x4c\x54\x45\122\x5f\123\x55\x42\115\x49\x54") . "\x22" . "\x20\x63\x6c\141\163\x73\x3d\42\142\x74\x6e\42\x20\x73\164\x79\x6c\x65\75\x22\x6d\141\x72\147\x69\x6e\55\x74\x6f\x70\72\40\x2d\x31\x30\160\x78\73\42\76" . Text::_("\x4a\123\105\x41\122\x43\110\137\106\111\114\x54\105\x52\137\123\x55\x42\115\x49\x54") . "\40\x3c\x2f\142\x75\164\164\157\156\x3e";
    }
}
