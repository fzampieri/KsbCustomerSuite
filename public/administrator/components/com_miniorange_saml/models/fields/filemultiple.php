<?php


defined("\x4a\x50\101\124\110\137\x42\x41\x53\x45") or die;
jimport("\x6a\157\x6f\x6d\154\x61\x2e\146\157\x72\155\x2e\x66\x6f\x72\155\146\x69\x65\x6c\x64");
class JFormFieldFileMultiple extends JFormField
{
    protected $type = "\x66\x69\154\x65";
    protected function getInput()
    {
        $bF = "\74\x69\156\160\x75\x74\x20\x74\x79\160\x65\75\42\146\151\154\145\x22\40\x6e\x61\x6d\145\x3d\x22" . $this->name . "\x5b\135\42\40\155\165\x6c\x74\151\x70\154\x65\x3e";
        return $bF;
    }
}
