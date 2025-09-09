<?php


defined("\x4a\x50\101\124\110\x5f\102\x41\123\x45") or die;
jimport("\x6a\x6f\x6f\x6d\x6c\141\56\x66\157\162\155\56\x66\157\162\x6d\x66\151\x65\x6c\144");
class JFormFieldFileMultiple extends JFormField
{
    protected $type = "\x66\x69\x6c\145";
    protected function getInput()
    {
        $bF = "\x3c\151\x6e\x70\165\x74\40\164\171\x70\145\x3d\42\146\151\154\145\x22\x20\x6e\141\155\145\x3d\x22" . $this->name . "\x5b\135\42\x20\x6d\165\x6c\164\x69\160\154\x65\x20\76";
        return $bF;
    }
}
