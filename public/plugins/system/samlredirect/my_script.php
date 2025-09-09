<?php


defined("\137\x4a\x45\x58\105\103") or die("\122\145\163\x74\x72\151\143\164\x65\x64\x20\141\143\143\145\x73\x73");
use Joomla\CMS\Factory;
class plgSystemSamlredirectInstallerScript
{
    public function install($p8)
    {
        $G6 = Factory::getDbo();
        $qw = array("\155\151\x6e\151\x6f\162\141\x6e\147\145\163\x61\155\154", "\163\141\x6d\154\x6c\157\x67\157\165\x74", "\x73\141\155\154\162\145\144\151\x72\145\x63\x74");
        foreach ($qw as $w2 => $Uo) {
            $PM = $G6->getQuery(true);
            $PM->update("\43\x5f\x5f\x65\x78\164\145\x6e\x73\x69\157\x6e\163");
            $PM->set($G6->quoteName("\145\156\x61\x62\x6c\x65\144") . "\40\75\x20\x31");
            $PM->where($G6->quoteName("\145\x6c\145\155\145\156\x74") . "\40\x3d\40" . $G6->quote($Uo));
            $PM->where($G6->quoteName("\164\x79\160\145") . "\40\x3d\40" . $G6->quote("\160\x6c\x75\147\x69\x6e"));
            $G6->setQuery($PM);
            $G6->execute();
            HG:
        }
        TF:
    }
    public function uninstall($p8)
    {
    }
    public function update($p8)
    {
    }
    public function preflight($z6, $p8)
    {
    }
    function postflight($z6, $p8)
    {
    }
}
