<?php


defined("\112\120\x41\x54\x48\137\102\x41\x53\105") or die;
jimport("\152\x6f\x6f\155\x6c\x61\56\x66\x6f\x72\155\x2e\146\x6f\x72\x6d\146\151\x65\154\144");
use Joomla\CMS\Factory;
class JFormFieldForeignKey extends JFormField
{
    protected $type = "\x66\157\x72\x65\x69\147\x6e\153\x65\x79";
    private $input_type;
    private $table;
    private $key_field;
    private $value_field;
    protected function getInput()
    {
        $this->input_type = $this->getAttribute("\x69\156\x70\x75\164\x5f\x74\171\x70\x65");
        $this->table = $this->getAttribute("\164\x61\142\x6c\x65");
        $this->key_field = (string) $this->getAttribute("\x6b\x65\x79\x5f\x66\x69\145\x6c\x64");
        $this->value_field = (string) $this->getAttribute("\x76\141\154\x75\x65\x5f\x66\151\145\x6c\144");
        $bF = '';
        $be = Factory::getDbo();
        $nK = $be->getQuery(true);
        $nK->select(array($be->quoteName($this->key_field), $be->quoteName($this->value_field)))->from($this->table);
        $be->setQuery($nK);
        $Xb = $be->loadObjectList();
        $S5 = "\143\x6c\141\163\x73\x3d\42" . $this->getAttribute("\x63\154\x61\x73\x73") . "\x22";
        switch ($this->input_type) {
            case "\154\151\163\164":
            default:
                $mK = array();
                foreach ($Xb as $bV) {
                    $mK[] = JHtml::_("\163\x65\154\x65\143\164\x2e\x6f\160\164\x69\157\x6e", $bV->{$this->key_field}, $bV->{$this->value_field});
                    Wt:
                }
                ow:
                $wk = $this->value;
                if (is_string($wk)) {
                    goto gH;
                }
                if (is_object($wk)) {
                    goto Dt;
                }
                goto UE;
                gH:
                $wk = array($wk);
                goto UE;
                Dt:
                $wk = get_object_vars($wk);
                UE:
                if ($this->multiple) {
                    goto sK;
                }
                array_unshift($mK, JHtml::_("\x73\145\154\145\x63\x74\x2e\157\x70\164\x69\157\156", '', ''));
                goto Sl;
                sK:
                $S5 .= "\155\x75\x6c\x74\x69\x70\154\145\75\42\155\165\154\164\151\160\x6c\x65\x22";
                Sl:
                $bF = JHtml::_("\x73\145\x6c\145\x63\164\x2e\147\145\x6e\x65\162\151\x63\154\151\x73\164", $mK, $this->name, $S5, "\166\x61\x6c\165\x65", "\164\145\170\x74", $wk, $this->id);
                goto ca;
        }
        Tj:
        ca:
        return $bF;
    }
    public function getAttribute($xL, $bM = null)
    {
        if (!empty($this->element[$xL])) {
            goto UK;
        }
        return $bM;
        goto KS;
        UK:
        return $this->element[$xL];
        KS:
    }
}
