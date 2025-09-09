<?php


defined("\112\x50\101\124\110\137\102\101\123\105") or die;
jimport("\x6a\157\x6f\155\x6c\141\56\x66\x6f\162\x6d\56\146\157\162\155\146\x69\x65\154\x64");
use Joomla\CMS\Factory;
class JFormFieldForeignKey extends JFormField
{
    protected $type = "\x66\157\162\145\x69\147\x6e\x6b\145\171";
    private $input_type;
    private $table;
    private $key_field;
    private $value_field;
    protected function getInput()
    {
        $this->input_type = $this->getAttribute("\151\x6e\160\x75\164\137\164\x79\160\145");
        $this->table = $this->getAttribute("\x74\141\142\154\x65");
        $this->key_field = (string) $this->getAttribute("\x6b\x65\x79\x5f\x66\151\x65\154\144");
        $this->value_field = (string) $this->getAttribute("\166\x61\x6c\x75\145\x5f\146\151\x65\x6c\144");
        $bF = '';
        $be = Factory::getDbo();
        $nK = $be->getQuery(true);
        $nK->select(array($be->quoteName($this->key_field), $be->quoteName($this->value_field)))->from($this->table);
        $be->setQuery($nK);
        $Xb = $be->loadObjectList();
        $S5 = "\x63\x6c\x61\163\163\75\x22" . $this->getAttribute("\143\x6c\x61\x73\x73") . "\42";
        switch ($this->input_type) {
            case "\154\x69\163\164":
            default:
                $mK = array();
                foreach ($Xb as $bV) {
                    $mK[] = JHtml::_("\x73\x65\x6c\x65\143\x74\56\x6f\x70\164\151\x6f\x6e", $bV->{$this->key_field}, $bV->{$this->value_field});
                    BF:
                }
                s_:
                $wk = $this->value;
                if (is_string($wk)) {
                    goto co;
                }
                if (is_object($wk)) {
                    goto F2;
                }
                goto Ba;
                co:
                $wk = array($wk);
                goto Ba;
                F2:
                $wk = get_object_vars($wk);
                Ba:
                if ($this->multiple) {
                    goto Sa;
                }
                array_unshift($mK, JHtml::_("\x73\x65\x6c\145\143\x74\x2e\157\x70\164\151\157\156", '', ''));
                goto UN;
                Sa:
                $S5 .= "\155\x75\154\164\x69\x70\154\x65\75\42\155\x75\154\164\x69\x70\154\x65\x22";
                UN:
                $bF = JHtml::_("\x73\145\154\145\x63\x74\x2e\147\145\156\x65\x72\151\143\154\x69\x73\164", $mK, $this->name, $S5, "\x76\x61\154\165\x65", "\x74\145\x78\164", $wk, $this->id);
                goto zh;
        }
        V1:
        zh:
        return $bF;
    }
    public function getAttribute($xL, $bM = null)
    {
        if (!empty($this->element[$xL])) {
            goto sQ;
        }
        return $bM;
        goto JU;
        sQ:
        return $this->element[$xL];
        JU:
    }
}
