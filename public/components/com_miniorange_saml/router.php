<?php


defined("\x5f\x4a\105\x58\105\x43") or die;
JLoader::registerPrefix("\x4d\151\x6e\x69\x6f\162\x61\156\x67\x65\137\163\x61\155\154", JPATH_SITE . "\x2f\x63\157\x6d\160\157\x6e\145\156\x74\x73\x2f\143\x6f\x6d\137\155\151\x6e\x69\157\x72\x61\156\147\x65\137\163\141\x6d\x6c\x2f");
class Miniorange_samlRouter extends JComponentRouterBase
{
    public function build(&$nK)
    {
        $F8 = array();
        $da = null;
        if (!isset($nK["\x74\141\x73\x6b"])) {
            goto l3;
        }
        $qm = explode("\x2e", $nK["\164\141\x73\153"]);
        $F8[] = implode("\x2f", $qm);
        $da = $qm[0];
        unset($nK["\164\141\163\x6b"]);
        l3:
        if (!isset($nK["\x76\x69\145\167"])) {
            goto xt;
        }
        $F8[] = $nK["\166\151\145\167"];
        $da = $nK["\166\151\145\167"];
        unset($nK["\x76\x69\145\x77"]);
        xt:
        if (!isset($nK["\151\144"])) {
            goto Z4;
        }
        if ($da !== null) {
            goto ut;
        }
        $F8[] = $nK["\x69\x64"];
        goto Qt;
        ut:
        $F8[] = $nK["\151\144"];
        Qt:
        unset($nK["\151\144"]);
        Z4:
        return $F8;
    }
    public function parse(&$F8)
    {
        $eE = array();
        $eE["\166\x69\145\x77"] = array_shift($F8);
        $i8 = Miniorange_samlHelpersMiniorange_saml::getModel($eE["\166\151\x65\x77"]);
        x3:
        if (empty($F8)) {
            goto Tg;
        }
        $Ba = array_pop($F8);
        if (is_numeric($Ba)) {
            goto Ys;
        }
        $eE["\164\141\163\x6b"] = $eE["\166\151\x65\167"] . "\56" . $Ba;
        goto Lz;
        Ys:
        $eE["\x69\x64"] = $Ba;
        Lz:
        goto x3;
        Tg:
        return $eE;
    }
}
