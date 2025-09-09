<?php


defined("\137\x4a\105\130\x45\103") or die;
use Joomla\CMS\MVC\Model\ListModel;
use Joomla\CMS\Factory;
use Joomla\CMS\Component\ComponentHelper;
class Miniorange_samlModelMyaccounts extends ListModel
{
    protected function populateState($Ih = null, $R0 = null)
    {
        $lV = Factory::getApplication("\141\144\155\x69\156\x69\x73\x74\x72\141\x74\157\162");
        $oU = $lV->getUserStateFromRequest($this->context . "\56\146\x69\154\x74\x65\x72\56\x73\x65\x61\162\143\150", "\x66\151\x6c\x74\x65\162\x5f\163\145\141\162\x63\150");
        $this->setState("\146\151\154\x74\145\162\56\163\145\x61\x72\143\x68", $oU);
        $RF = $lV->getUserStateFromRequest($this->context . "\x2e\x66\x69\x6c\x74\145\x72\x2e\163\164\x61\164\145", "\146\x69\154\x74\x65\162\137\x70\165\142\154\x69\163\x68\145\x64", '', "\x73\x74\x72\x69\x6e\147");
        $this->setState("\146\151\x6c\x74\145\x72\56\163\164\141\164\x65", $RF);
        $oo = ComponentHelper::getComponent("\x63\x6f\x6d\137\155\x69\x6e\151\157\162\141\156\x67\x65\137\x73\141\155\x6c");
        $this->setState("\x70\141\x72\x61\155\x73", $oo);
        parent::populateState("\x61\56\x69\144", "\141\x73\143");
    }
    protected function getStoreId($wM = '')
    {
        $wM .= "\72" . $this->getState("\146\151\154\164\x65\162\56\163\x65\141\x72\x63\x68");
        $wM .= "\x3a" . $this->getState("\x66\151\x6c\164\x65\x72\56\x73\x74\141\164\145");
        return parent::getStoreId($wM);
    }
    protected function getListQuery()
    {
        $be = $this->getDbo();
        $nK = $be->getQuery(true);
        return $nK;
    }
    public function getItems()
    {
        $r7 = parent::getItems();
        return $r7;
    }
}
