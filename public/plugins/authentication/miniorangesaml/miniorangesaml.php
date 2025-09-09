<?php


use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\User\User;
use Joomla\CMS\Authentication\Authentication;
if (!defined("\x5f\112\105\x58\x45\103")) {
    goto q4;
}
class plgauthenticationminiorangesaml extends CMSPlugin
{
    function onUserAuthenticate($bE, $kK, &$L7)
    {
        if (!(isset($_COOKIE["\155\x6f\163\x61\x6d\154\x61\165\164\x68\141\x64\155\151\x6e"]) && $_COOKIE["\x6d\x6f\x73\x61\155\x6c\x61\x75\164\x68\x61\144\155\151\x6e"] != "\x2d\x31")) {
            goto hF;
        }
        $nb = Utilities_SAML::__getDBValuesWOArray("\43\137\137\155\151\156\x69\157\162\141\156\147\x65\137\x73\x61\x6d\x6c\x5f\x63\165\x73\164\157\155\145\162\x5f\x64\145\x74\141\151\154\x73");
        $dG = $nb["\145\156\x61\142\x6c\145\137\x61\144\155\x69\156\137\x6c\x6f\147\x69\156"];
        $J_ = Utilities_SAML::__getDBValuesWOArray("\43\x5f\137\x6d\151\x6e\151\157\162\141\156\x67\x65\137\x73\141\x6d\x6c\x5f\143\157\x6e\146\151\x67");
        $Fx = $J_["\145\x6e\141\142\154\x65\x5f\x61\144\x6d\151\156\137\162\x65\x64\151\x72\145\x63\x74"];
        $p4 = $J_["\x65\x6e\141\x62\x6c\145\137\x6d\141\156\141\147\x65\162\x5f\154\157\x67\151\156"];
        if (!($Fx || $p4)) {
            goto xu;
        }
        jimport("\155\x69\x6e\x69\x6f\162\141\156\x67\145\x73\141\155\154\x70\154\x75\x67\151\156\x2e\165\164\151\x6c\x69\164\171\x2e\x65\156\143\x72\171\x70\x74\x69\x6f\x6e");
        $Aa = $_COOKIE["\x6d\157\163\x61\x6d\x6c\141\x75\x74\x68\141\144\x6d\x69\x6e"];
        $cj = $nb["\x63\x75\163\x74\x6f\155\145\162\x5f\164\x6f\x6b\x65\156"];
        $CZ = $nb["\141\x70\x69\x5f\x6b\x65\171"];
        $Aa = AESEncryption::decrypt_data($Aa, $cj);
        $Za = array();
        $Za = explode("\72", $Aa);
        $N8 = $Za[0];
        $Na = $Za[1];
        $zO = time();
        if (!($Na == $CZ && $zO - $N8 < 30)) {
            goto V8;
        }
        setcookie("\x6d\x6f\163\x61\x6d\154\141\165\x74\x68\x61\144\x6d\x69\x6e", "\55\x31", time() - 100, "\57");
        unset($_COOKIE["\155\157\x73\141\155\154\141\165\164\150\141\144\155\151\156"]);
        $Zj = Factory::getDbo();
        $l8 = $Zj->getQuery(true)->select("\x69\144\x2c\x20\160\x61\163\163\167\x6f\162\144")->from("\43\x5f\137\x75\163\145\162\x73")->where("\x75\163\x65\162\x6e\x61\x6d\145\x3d" . $Zj->quote($bE["\x75\x73\x65\162\156\141\155\x65"]));
        $Zj->setQuery($l8);
        $IL = $Zj->loadObject();
        if (!$IL) {
            goto QH;
        }
        $user = User::getInstance($IL->id);
        $L7->email = $user->email;
        $L7->fullname = $user->name;
        $L7->email = $user->email;
        $L7->fullname = $user->name;
        $L7->language = $user->getParam("\x61\144\x6d\x69\x6e\x5f\154\x61\156\147\x75\141\147\x65");
        $L7->language = $user->getParam("\154\x61\156\x67\165\x61\x67\x65");
        $L7->status = Authentication::STATUS_SUCCESS;
        $L7->error_message = '';
        QH:
        V8:
        xu:
        hF:
    }
}
q4:
