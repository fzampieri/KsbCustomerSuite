<?php


defined("\x5f\x4a\105\130\x45\103") or die("\x52\145\163\x74\x72\151\x63\164\145\144\40\141\143\x63\x65\163\x73");
include_once "\114\x6f\x67\157\x75\164\122\145\x71\165\145\163\x74\56\160\x68\x70";
use Joomla\CMS\Filter\InputFilter;
use Joomla\CMS\User\UserHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Plugin\PluginHelper;
use Joomla\CMS\Uri\Uri;
jimport("\x6a\157\157\155\154\141\56\x70\x6c\x75\147\x69\x6e\56\x70\x6c\x75\147\x69\x6e");
jimport("\x6d\151\x6e\x69\x6f\x72\x61\156\147\145\x73\141\155\x6c\x70\x6c\x75\147\x69\x6e\56\165\x74\151\154\151\164\x79\x2e\x55\x74\x69\x6c\151\x74\151\x65\163\137\123\101\x4d\x4c");
jimport("\155\151\x6e\151\157\162\141\156\x67\x65\x73\x61\x6d\154\160\154\x75\147\x69\156\x2e\165\164\151\x6c\x69\x74\x79\x2e\x78\x6d\x6c\163\x65\x63\x6c\151\x62\163");
require_once JPATH_BASE . "\57\151\x6e\x63\x6c\x75\144\x65\x73\57\x64\x65\x66\x69\156\x65\163\56\x70\150\160";
require_once JPATH_BASE . "\x2f\x69\x6e\143\x6c\165\x64\x65\x73\x2f\x66\x72\141\155\x65\x77\157\162\x6b\56\160\150\x70";
$cD = Factory::getApplication()->input->get->getArray();
$KA = Factory::getApplication()->input->request->getArray();
if (array_key_exists("\123\x41\115\114\x52\x65\x71\165\145\x73\164", $KA) && !empty($KA["\123\101\x4d\114\122\x65\x71\165\x65\x73\164"])) {
    goto HM;
}
if (!(array_key_exists("\123\101\115\114\x52\145\163\160\157\156\163\x65", $KA) && !empty($KA["\x53\101\x4d\x4c\x52\x65\x73\160\x6f\156\163\145"]))) {
    goto cB;
}
$qL = $KA["\123\x41\x4d\x4c\122\x65\x73\x70\157\156\163\x65"];
$qL = base64_decode($qL);
if (!(array_key_exists("\x53\101\x4d\114\122\x65\x73\x70\x6f\x6e\163\x65", $cD) && !empty($cD["\x53\x41\115\114\x52\145\163\x70\157\x6e\163\145"]))) {
    goto cE;
}
$qL = gzinflate($qL);
cE:
$VD = new DOMDocument();
$qL = str_replace("\x26", "\x26\141\x6d\160\x3b", $qL);
$VD->loadXML($qL);
$s0 = $VD->firstChild;
if (!($s0->localName == "\x4c\x6f\147\157\x75\164\122\145\163\160\157\x6e\x73\x65")) {
    goto eT;
}
$Se = Factory::getApplication("\163\x69\164\145");
$Gg = URI::root();
if (!isset($KA["\122\145\154\x61\171\123\x74\x61\x74\x65"])) {
    goto Ed;
}
$Gg = $KA["\x52\x65\154\141\x79\x53\x74\x61\164\x65"];
Ed:
$sk = strpos($Gg, "\77");
if (!($sk !== false)) {
    goto jJ;
}
$Gg = substr($Gg, 0, $sk);
jJ:
$Se->redirect($Gg);
eT:
cB:
goto oP;
HM:
$Se = Factory::getApplication("\x73\x69\164\145");
$cC = Utilities_SAML::getJoomlaCmsVersion();
$cC = substr($cC, 0, 3);
if (!($cC < 4.0)) {
    goto lj;
}
$Se->initialise();
lj:
$M4 = $KA["\x53\101\x4d\114\122\x65\161\165\x65\x73\x74"];
$G3 = "\57";
if (!array_key_exists("\x52\x65\x6c\141\171\123\x74\x61\x74\x65", $KA)) {
    goto tY;
}
$G3 = $KA["\x52\x65\x6c\141\x79\123\164\x61\x74\145"];
tY:
$M4 = base64_decode($M4);
if (!(array_key_exists("\x53\x41\115\114\x52\145\161\165\x65\163\164", $cD) && !empty($cD["\x53\x41\115\114\122\145\x71\165\x65\163\164"]))) {
    goto gK;
}
$M4 = gzinflate($M4);
gK:
$VD = new DOMDocument();
$M4 = str_replace("\46", "\46\141\155\x70\x3b", $M4);
$VD->loadXML($M4);
$NS = $VD->firstChild;
if (!($NS->localName == "\x4c\x6f\147\157\165\x74\x52\x65\161\x75\145\163\x74")) {
    goto IK;
}
$J0 = new SAML2_LogoutRequest($NS);
$KZ = Factory::getSession();
$KZ->set("\x4d\117\137\x53\x41\x4d\x4c\137\x4c\117\x47\x4f\x55\x54\137\122\105\x51\125\105\123\x54", $M4);
$KZ->set("\x4d\117\137\x53\x41\115\114\x5f\122\x45\114\x41\131\x5f\123\x54\x41\124\x45", $G3);
$user = Factory::getUser();
$hl = $user->id;
$Se->logout($hl, array());
IK:
oP:
class plgUserSamllogout extends CMSPlugin
{
    private $sessionIndex;
    private $nameId;
    private $logout_request;
    private $relayState;
    public function onUserLogout($user, $Ey = array())
    {
        $KZ = Factory::getSession();
        $this->nameId = $KZ->get("\115\x4f\x5f\x53\101\x4d\114\x5f\x4e\x41\115\105\x49\x44");
        $this->sessionIndex = $KZ->get("\x4d\117\137\123\x41\115\114\137\x53\105\123\x53\111\x4f\x4e\137\x49\x4e\104\105\x58");
        $this->logout_request = $KZ->get("\x4d\x4f\x5f\x53\x41\115\114\137\x4c\x4f\x47\117\x55\124\137\x52\105\121\125\x45\123\124");
        $this->relayState = $KZ->get("\115\117\x5f\123\x41\x4d\114\x5f\122\105\114\101\x59\137\x53\x54\x41\124\x45");
        return true;
    }
    public function onUserAfterLogout($user, $Ey = array())
    {
        $post = Factory::getApplication()->input->post->getArray();
        $BC = isset($post["\x74\x61\x73\x6b"]) ? $post["\164\x61\163\153"] : '';
        $wY = isset($post["\142\157\170\143\x68\145\x63\153\x65\144"]) ? $post["\142\157\170\x63\x68\x65\143\x6b\x65\x64"] : 0;
        if (!($BC == "\x75\163\145\x72\163\56\142\154\x6f\143\x6b" && $wY)) {
            goto KY;
        }
        return;
        KY:
        $Pt = Utilities_SAML::isLoginRportAddonEnable();
        if (!$Pt) {
            goto cp;
        }
        $Gb = "\x53\x53\x4f\x20\x55\163\x65\162\40\x4c\x6f\x67\x6f\x75\164";
        commonUtilities::afterLogout($user, $Gb);
        cp:
        $Zg = Factory::getUser();
        if (!(isset($Zg->username) && isset($user["\165\x73\145\162\156\x61\x6d\145"]))) {
            goto kB;
        }
        if (!($user["\x75\x73\145\162\x6e\141\155\x65"] != $Zg->username)) {
            goto xt;
        }
        return true;
        xt:
        kB:
        $TV = Utilities_SAML::__getDBValuesWOArray("\43\137\x5f\155\x69\x6e\151\157\x72\141\156\x67\x65\137\x73\141\155\x6c\137\x63\157\x6e\x66\151\x67");
        $xH = '';
        $yv = '';
        $W2 = Utilities_SAML::__getDBValuesWOArray("\x23\x5f\x5f\155\x69\156\x69\157\x72\x61\x6e\147\145\x5f\x73\141\x6d\154\137\x63\157\156\x66\151\x67");
        $DE = Uri::getInstance();
        $KE = $DE->toString();
        if (!isset($TV["\163\160\137\142\x61\x73\145\x5f\x75\162\154"])) {
            goto yD;
        }
        $xH = $TV["\x73\x70\x5f\x62\x61\x73\x65\137\x75\162\154"];
        $yv = $TV["\x73\160\137\145\x6e\x74\151\164\x79\x5f\x69\x64"];
        yD:
        $OP = URI::root();
        if (!empty($xH)) {
            goto Ut;
        }
        $xH = $OP;
        Ut:
        if (!empty($yv)) {
            goto d1;
        }
        $yv = $OP . "\x70\154\x75\147\x69\156\x73\57\141\x75\x74\x68\145\x6e\x74\x69\143\x61\164\x69\157\x6e\57\155\x69\x6e\x69\x6f\162\x61\x6e\147\145\163\x61\155\x6c\x2f";
        d1:
        if (!(!isset($this->nameId) || empty($this->nameId))) {
            goto hU;
        }
        if (!strpos($KE, "\141\x64\x6d\151\x6e\151\163\164\x72\141\x74\157\162")) {
            goto ZL;
        }
        return;
        goto O7;
        ZL:
        $Xa = "\152\x6f\x6f\155\x6c\x61\x5f\162\x65\155\x65\x6d\x62\x65\x72\x5f\155\145\x5f" . UserHelper::getShortHashedUserAgent();
        $Se = Factory::getApplication();
        $nB = $Se->input;
        $nB->cookie->set($Xa, '', 1, $Se->get("\x63\x6f\x6f\153\x69\x65\x5f\160\141\x74\x68", "\x2f"), $Se->get("\x63\157\x6f\x6b\x69\145\137\144\x6f\155\x61\x69\156", ''));
        header("\x4c\157\x63\141\164\151\x6f\156\x3a\40" . $xH);
        exit;
        O7:
        hU:
        $fx = $TV["\145\x6e\141\142\154\x65\137\141\x64\x6d\x69\156\137\x72\x65\x64\x69\162\x65\143\164"];
        $y6 = $TV["\x65\156\x61\x62\154\x65\137\x6d\141\x6e\x61\x67\145\x72\137\154\157\x67\151\156"];
        $qr = !empty($_SERVER["\110\x54\124\120\x53"]) && $_SERVER["\x48\x54\124\120\x53"] !== "\x6f\x66\x66" || $_SERVER["\x53\105\122\126\x45\122\137\120\117\x52\124"] == 443 ? "\x68\x74\x74\160\163\x3a\x2f\57" : "\150\x74\x74\x70\x3a\x2f\57";
        $G3 = $qr . "{$_SERVER["\x48\124\x54\x50\x5f\x48\x4f\x53\x54"]}{$_SERVER["\x52\105\121\125\105\x53\124\137\x55\122\111"]}";
        $Bg = isset($TV["\x64\145\x66\141\x75\154\164\137\154\157\x67\x6f\x75\x74\137\162\x65\x64\151\162\x65\x63\164\x5f\165\162\154"]) ? $TV["\x64\145\146\141\x75\154\x74\x5f\154\157\x67\157\x75\x74\137\x72\x65\x64\x69\x72\x65\x63\x74\137\x75\x72\154"] : '';
        if (!(!empty($Bg) && !strpos($KE, "\141\144\x6d\x69\x6e\151\163\164\x72\141\164\x6f\x72"))) {
            goto Q5;
        }
        $G3 = $Bg;
        Q5:
        if (!($fx || $y6)) {
            goto bp;
        }
        $JI = $user["\165\163\145\x72\x6e\141\155\145"];
        $PF = UserHelper::getUserId($JI);
        $user = Factory::getUser($PF);
        $LX = $user->email;
        $K1 = Factory::getDBO();
        $Zu = $K1->getQuery(true);
        $tD = array($K1->quoteName("\x75\x73\x65\x72\x6e\x61\x6d\145") . "\x20\x3d\40" . $K1->quote($JI) . "\x4f\x52" . $K1->quoteName("\x75\163\x65\x72\x6e\141\x6d\145") . "\40\x3d\x20" . $K1->quote($LX));
        $Zu->delete($K1->quoteName("\x23\x5f\x5f\x73\x65\163\x73\x69\x6f\x6e"));
        $Zu->where($tD);
        $K1->setQuery($Zu);
        $ZZ = $K1->execute();
        bp:
        $TA = PluginHelper::getPlugin("\x61\165\x74\x68\145\156\x74\151\x63\141\164\151\x6f\156", "\155\x69\156\151\x6f\162\141\x6e\147\x65\x73\x61\155\x6c");
        $RA = $TV["\x73\x69\x6e\x67\x6c\x65\x5f\x6c\x6f\x67\157\x75\164\137\165\162\154"];
        $c5 = $TV["\x62\x69\156\144\x69\x6e\147"];
        if (!empty($RA)) {
            goto k3;
        }
        header("\x4c\x6f\143\x61\164\151\157\156\x3a\x20" . $G3);
        exit;
        k3:
        if (is_null($this->logout_request)) {
            goto qL;
        }
        self::createLogoutResponseAndRedirect($RA, $this->logout_request, $this->relayState, $c5);
        exit;
        qL:
        $qt = Utilities_SAML::createLogoutRequest($this->nameId, $yv, $RA, $c5, $this->sessionIndex);
        if (empty($c5) || $c5 == "\x48\x54\x54\120\x2d\x52\x65\144\x69\x72\x65\x63\164") {
            goto tU;
        }
        $a3 = dirname(__FILE__) . DIRECTORY_SEPARATOR . "\x63\145\x72\164" . DIRECTORY_SEPARATOR . "\x73\x70\55\x6b\145\x79\x2e\153\145\171";
        $Zv = dirname(__FILE__) . DIRECTORY_SEPARATOR . "\143\145\162\x74" . DIRECTORY_SEPARATOR . "\x73\x70\55\x63\x65\162\x74\151\x66\x69\143\141\x74\x65\x2e\143\162\164";
        $Qc = Utilities_SAML::signXML($qt, $Zv, $a3, "\116\141\155\x65\x49\104");
        Utilities_SAML::postSAMLRequest($RA, $Qc, $G3);
        goto Gd;
        tU:
        $qt = "\123\x41\x4d\114\122\x65\161\x75\145\x73\164\x3d" . $qt . "\46\122\145\154\141\x79\123\x74\141\164\145\x3d" . $G3 . "\x26\123\151\x67\x41\x6c\147\x3d" . urlencode(XMLSecurityKey::RSA_SHA256);
        $nI = array("\164\171\160\145" => "\x70\x72\x69\166\x61\x74\x65");
        $Ea = new XMLSecurityKey(XMLSecurityKey::RSA_SHA256, $nI);
        $OV = dirname(__FILE__) . DIRECTORY_SEPARATOR . "\x63\x65\x72\164" . DIRECTORY_SEPARATOR . "\x73\x70\x2d\x6b\145\x79\56\x6b\x65\x79";
        $Ea->loadKey($OV, TRUE);
        $vA = new XMLSecurityDSig();
        $lr = $Ea->signData($qt);
        $lr = base64_encode($lr);
        $Zc = $RA;
        if (strpos($RA, "\77") !== false) {
            goto Nb;
        }
        $Zc .= "\x3f";
        goto Od;
        Nb:
        $Zc .= "\x26";
        Od:
        $Zc .= $qt . "\x26\x53\x69\x67\x6e\x61\x74\x75\162\x65\x3d" . urlencode($lr);
        header("\114\x6f\143\x61\x74\x69\157\x6e\x3a\x20" . $Zc);
        exit;
        Gd:
    }
    function createLogoutResponseAndRedirect($OA, $cL, $o1, $c5)
    {
        $TV = Utilities_SAML::__getDBValuesWOArray("\x23\x5f\137\x6d\151\x6e\151\157\162\x61\x6e\147\x65\x5f\x73\x61\x6d\x6c\137\x63\157\x6e\146\151\x67");
        $xH = '';
        $yv = '';
        if (!isset($TV["\163\x70\137\x62\141\x73\145\x5f\165\x72\154"])) {
            goto cY;
        }
        $xH = $TV["\163\x70\137\142\x61\x73\x65\137\165\162\x6c"];
        $yv = $TV["\163\160\137\145\x6e\164\x69\164\171\137\x69\x64"];
        cY:
        $OP = URI::root();
        if (!empty($xH)) {
            goto Nm;
        }
        $xH = $OP;
        Nm:
        if (!empty($yv)) {
            goto bA;
        }
        $yv = $OP . "\160\x6c\x75\x67\x69\156\x73\57\x61\165\x74\150\145\156\164\x69\143\141\x74\x69\x6f\156\x2f\155\x69\156\151\x6f\x72\141\x6e\147\x65\163\141\x6d\x6c\x2f";
        bA:
        $VD = new DOMDocument();
        $VD->loadXML($cL);
        $cL = $VD->firstChild;
        if (!($cL->localName == "\x4c\x6f\x67\x6f\x75\164\x52\145\161\165\x65\x73\x74")) {
            goto Wq;
        }
        $J0 = new SAML2_LogoutRequest($cL);
        $W1 = $OA;
        $TC = Utilities_SAML::createLogoutResponse($J0->getId(), $yv, $W1, $c5);
        if (empty($c5) || $c5 == "\110\124\x54\120\55\122\145\x64\151\x72\x65\x63\164") {
            goto BI;
        }
        $a3 = dirname(__FILE__) . DIRECTORY_SEPARATOR . "\x63\145\162\164" . DIRECTORY_SEPARATOR . "\x73\x70\x2d\153\x65\x79\x2e\153\x65\171";
        $Zv = dirname(__FILE__) . DIRECTORY_SEPARATOR . "\x63\145\x72\164" . DIRECTORY_SEPARATOR . "\163\160\55\x63\x65\162\x74\151\x66\x69\143\x61\164\145\56\143\162\x74";
        $Qc = Utilities_SAML::signXML($TC, $Zv, $a3, "\x53\x74\x61\x74\x75\x73");
        Utilities_SAML::postSAMLResponse($OA, $Qc, $o1);
        goto RQ;
        BI:
        $Zc = $OA;
        if (strpos($OA, "\77") !== false) {
            goto zH;
        }
        $Zc .= "\77";
        goto mV;
        zH:
        $Zc .= "\x26";
        mV:
        $Zc .= "\123\101\x4d\114\122\145\x73\x70\157\156\163\145\75" . $TC . "\46\x52\145\x6c\141\171\x53\x74\x61\x74\145\75" . urlencode($o1);
        header("\x4c\157\143\x61\164\x69\x6f\x6e\x3a\40" . $Zc);
        exit;
        RQ:
        Wq:
    }
}
