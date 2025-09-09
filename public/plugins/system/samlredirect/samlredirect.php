<?php


defined("\137\112\x45\130\105\103") or die("\x52\x65\163\164\x72\x69\143\x74\x65\x64\x20\141\x63\x63\145\163\x73");
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\User\User;
use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\User\UserHelper;
use Joomla\CMS\String\PunycodeHelper;
require_once JPATH_SITE . DIRECTORY_SEPARATOR . "\141\x64\155\151\156\151\x73\164\x72\141\164\x6f\162" . DIRECTORY_SEPARATOR . "\143\x6f\155\x70\157\156\145\x6e\164\x73" . DIRECTORY_SEPARATOR . "\x63\157\x6d\x5f\x6d\151\x6e\x69\x6f\162\141\x6e\x67\x65\x5f\163\141\155\x6c" . DIRECTORY_SEPARATOR . "\150\x65\154\x70\x65\162\163" . DIRECTORY_SEPARATOR . "\155\x6f\55\x73\x61\x6d\x6c\x2d\165\164\x69\154\x69\x74\171\56\160\x68\160";
class plgSystemSamlredirect extends CMSPlugin
{
    public function onAfterInitialise()
    {
        jimport("\155\151\x6e\x69\x6f\162\141\156\x67\145\163\x61\x6d\x6c\x70\x6c\165\147\x69\156\x2e\x75\x74\x69\x6c\x69\x74\x79\x2e\125\164\151\x6c\151\x74\151\x65\x73\137\x53\x41\x4d\114");
        $Ru = Factory::getApplication()->input->get->getArray();
        $M0 = Factory::getApplication()->input->request->getArray();
        $EC = Factory::getApplication()->input->server->getArray();
        $KW = Utilities_SAML::checkIsLicenseExpired();
        if (!($KW["\114\x69\x63\x65\x6e\x73\145\x45\x78\160\151\x72\145\144"] || $KW["\x4c\x69\x63\x65\156\x73\145\x45\x78\x70\x69\162\x79"])) {
            goto z3;
        }
        Utilities_SAML::showLicenseExpiryMessage($KW);
        z3:
        $Fa = Utilities_SAML::__getDBValuesWOArray("\x23\x5f\137\x6d\x69\156\151\x6f\x72\x61\x6e\x67\145\x5f\163\141\x6d\154\137\143\157\156\x66\151\147");
        $Kr = Utilities_SAML::__getDBValuesWOArray("\43\137\137\x6d\151\156\151\157\162\x61\156\x67\x65\x5f\163\x61\155\154\x5f\x63\x75\163\164\157\155\145\162\x5f\x64\x65\x74\141\151\154\163");
        if (!($KW["\x4c\x69\143\145\x6e\x73\x65\124\x72\151\x61\154\105\170\x70\x69\x72\x79"] && !empty($Kr["\163\155\x6c\137\x6c\153"]) && Mo_saml_Local_Util::decrypt($Kr["\x74\162\x69\163\164\163"]))) {
            goto it;
        }
        Utilities_SAML::fetchTLicense();
        it:
        if (empty($Kr["\163\155\x6c\x5f\x6c\x6b"])) {
            goto IA;
        }
        $i_ = $Kr["\164\x72\151\163\x74\163"];
        $i_ = Mo_saml_Local_Util::decrypt($i_);
        if (!$i_) {
            goto ij;
        }
        $KW = Utilities_SAML::gt_lk_trl();
        $QL = 0;
        Utilities_SAML::auto_fetch_details();
        if (!$KW["\x4c\x69\143\145\x6e\x73\145\x45\170\160\x69\162\x65\x64"]) {
            goto uQ;
        }
        Utilities_SAML::rmvextnsns();
        $I5 = Utilities_SAML::get_message_and_cause($KW["\114\151\143\145\156\x73\x65\105\x78\160\151\x72\145\144"], $QL);
        Utilities_SAML::show_error_messages($I5["\x6d\x73\147"], $I5["\x63\141\x75\163\x65"]);
        uQ:
        ij:
        IA:
        if (isset($Ru["\155\157\x72\x65\161\x75\x65\163\x74"]) && $Ru["\155\x6f\x72\x65\161\x75\x65\163\x74"] == "\x73\x73\x6f") {
            goto YD;
        }
        if (isset($Ru["\155\157\162\145\161\165\x65\163\164"]) && $Ru["\155\157\162\x65\161\165\x65\x73\x74"] == "\141\x63\163") {
            goto Bv;
        }
        if (isset($Ru["\155\157\162\x65\161\165\145\x73\164"]) && $Ru["\155\157\x72\x65\x71\x75\145\x73\164"] == "\155\145\x74\x61\x64\141\164\141") {
            goto sk;
        }
        if (isset($Ru["\x6d\157\x72\x65\x71\x75\x65\x73\x74"]) && $Ru["\x6d\157\x72\x65\161\x75\145\163\x74"] == "\x64\x6f\167\156\154\x6f\141\144\x5f\155\x65\164\x61\144\141\x74\141") {
            goto Re;
        }
        if (!(array_key_exists("\123\x41\115\x4c\122\x65\x73\160\157\156\x73\145", $M0) && !empty($M0["\123\101\x4d\114\x52\x65\163\160\x6f\156\x73\145"]))) {
            goto Tm;
        }
        $lu = $M0["\123\x41\x4d\x4c\122\145\x73\160\157\156\x73\145"];
        $lu = base64_decode($lu);
        if (!(array_key_exists("\123\101\x4d\114\x52\x65\163\x70\157\x6e\163\x65", $Ru) && !empty($Ru["\123\x41\115\114\x52\x65\163\x70\x6f\156\163\x65"]))) {
            goto xn;
        }
        $lu = gzinflate($lu);
        xn:
        $this->getSamlLogoutResponse($lu);
        Tm:
        goto KF;
        Re:
        $cV = true;
        $this->generateMetadata($Fa, $cV);
        KF:
        goto Cn;
        sk:
        $this->generateMetadata($Fa);
        Cn:
        goto Nd;
        Bv:
        $this->getSamlResponse($Fa);
        Nd:
        goto Rr;
        YD:
        $this->sendSamlRequest($Fa);
        Rr:
        if (!(isset($_COOKIE["\155\157\163\141\x6d\x6c\162\x65\x64\x69\162\x65\143\164"]) && $_COOKIE["\x6d\157\x73\x61\x6d\x6c\162\x65\x64\x69\162\x65\x63\x74"] != "\55\x31")) {
            goto SM;
        }
        $this->adminDashboardLogin($Fa);
        SM:
        $Yb = isset($Fa["\145\156\141\142\x6c\x65\x5f\x61\144\x6d\x69\x6e\137\162\145\144\x69\x72\145\x63\x74"]) ? $Fa["\x65\x6e\x61\142\154\145\137\x61\144\155\x69\x6e\137\x72\x65\x64\151\162\x65\x63\164"] : 0;
        $Pz = isset($Fa["\145\x6e\x61\142\x6c\145\x5f\155\141\x6e\x61\147\145\x72\137\154\x6f\x67\x69\156"]) ? $Fa["\145\156\x61\142\x6c\x65\x5f\155\x61\156\141\147\x65\162\137\x6c\x6f\x67\x69\156"] : 0;
        $FO = isset($Fa["\145\156\141\x62\x6c\x65\x5f\162\145\x64\x69\x72\x65\143\164"]) ? $Fa["\145\x6e\x61\x62\x6c\145\137\162\145\x64\x69\x72\x65\x63\164"] : 0;
        $A9 = !empty($EC["\x48\x54\124\x50\x53"]) && $EC["\x48\124\x54\x50\x53"] !== "\157\x66\146" || $EC["\123\105\122\x56\x45\122\x5f\x50\117\122\x54"] == 443 ? "\x68\164\164\x70\163\x3a\57\x2f" : "\x68\164\164\160\72\57\x2f";
        $tq = $A9 . $EC["\x48\124\x54\x50\x5f\x48\117\123\x54"] . $EC["\122\x45\121\125\x45\123\124\x5f\x55\x52\111"];
        if (!($Yb && strpos($tq, "\141\144\x6d\x69\x6e\151\x73\164\x72\141\x74\x6f\x72") || $Pz && strpos($tq, "\x61\144\155\x69\x6e\151\163\164\x72\141\x74\x6f\x72") || $FO && !strpos($tq, "\141\x64\x6d\x69\x6e\151\163\164\162\x61\x74\x6f\162"))) {
            goto dF;
        }
        $this->autoRedirect($Fa);
        dF:
    }
    function onExtensionBeforeUninstall($fu)
    {
        $V9 = Factory::getDbo()->getTableList();
        $YP["\145\x6c\145\x6d\145\x6e\x74"] = "\143\x6f\155\x5f\155\151\156\151\157\162\141\156\x67\x65\x5f\x73\141\x6d\x6c";
        $KU = Utilities_SAML::fetchDetails("\x65\170\164\145\x6e\x73\x69\157\156\137\151\144", "\x23\x5f\137\145\170\164\x65\x6e\x73\x69\157\156\163", "\x6c\x6f\141\144\x43\x6f\154\x75\x6d\156", $YP);
        $V9 = Factory::getDbo()->getTableList();
        $el = 0;
        $V9 = Factory::getDbo()->getTableList();
        $post = Factory::getApplication()->input->post->getArray();
        foreach ($V9 as $Sn) {
            if (!(strpos($Sn, "\155\151\x6e\151\157\x72\141\x6e\147\x65\137\x73\x61\x6d\x6c\137\x63\157\x6e\146\x69\147") !== FALSE)) {
                goto H9;
            }
            $el = $Sn;
            H9:
            c3:
        }
        cC:
        if (!($el === 0)) {
            goto sJ;
        }
        return;
        sJ:
        if (!($el && isset($post["\143\x69\144"]) && !empty($post["\143\x69\144"]))) {
            goto yy;
        }
        if (!in_array($KU[0], $post["\x63\151\144"])) {
            goto q6;
        }
        Utilities_SAML::rmvlk(1);
        q6:
        yy:
    }
    function __checkisURLRestrict()
    {
        $zc = Utilities_SAML::__getDBValuesWOArray("\43\x5f\x5f\155\151\x6e\x69\157\x72\141\x6e\x67\145\137\163\x61\x6d\154\x5f\x63\x6f\x6e\x66\151\147");
        $wp = isset($zc["\x63\165\163\x74\157\155\x5f\141\165\164\157\137\162\x65\144\151\x72\145\x63\x74\137\165\x72\154"]) ? $zc["\143\x75\163\x74\x6f\x6d\137\x61\165\x74\x6f\137\162\145\144\x69\x72\145\143\164\x5f\165\x72\154"] : '';
        $GS = Joomla\CMS\Uri\Uri::getInstance();
        $jQ = trim($GS->toString());
        if (!(!empty($wp) && $wp != '')) {
            goto d_;
        }
        $wp = unserialize($wp);
        $vo = 0;
        Ej:
        if (!($vo < count($wp))) {
            goto ld;
        }
        if (empty($wp[$vo])) {
            goto v1;
        }
        $kM = trim($wp[$vo]);
        if (!($kM === $jQ || strpos($jQ, $kM) !== false)) {
            goto Zf;
        }
        return true;
        Zf:
        v1:
        nx:
        $vo++;
        goto Ej;
        ld:
        return false;
        d_:
    }
    function sendSamlRequest($Fa)
    {
        $Fa = Utilities_SAML::__getDBValuesWOArray("\43\137\137\155\151\156\151\x6f\162\x61\x6e\x67\x65\137\x73\141\x6d\x6c\x5f\143\x6f\156\x66\x69\x67");
        if ($Fa["\151\x64\160\137\x65\156\x74\151\164\171\137\151\144"]) {
            goto mV;
        }
        Utilities_SAML::show_error_messages("\116\x6f\40\111\104\120\x20\x69\163\x20\x63\x6f\156\x66\x69\147\165\162\145\144", "\120\154\x65\x61\x73\145\40\x63\x6f\156\x66\151\147\x75\x72\x65\x20\x61\156\40\111\104\120\40\164\x6f\40\160\145\162\146\x6f\x72\x6d\x20\x53\x53\117");
        mV:
        $BH = '';
        $S9 = '';
        if (!isset($Fa["\x73\x70\137\142\x61\x73\145\137\165\162\x6c"])) {
            goto Kx;
        }
        $BH = $Fa["\x73\160\137\142\x61\x73\x65\137\165\162\154"];
        $S9 = $Fa["\163\160\x5f\145\x6e\164\x69\164\171\137\x69\x64"];
        Kx:
        $r8 = URI::root();
        if (!empty($BH)) {
            goto Y6;
        }
        $BH = $r8;
        Y6:
        if (!empty($S9)) {
            goto Gz;
        }
        $S9 = $r8 . "\160\154\x75\147\151\156\x73\57\141\165\x74\x68\x65\x6e\164\x69\x63\141\164\x69\x6f\x6e\x2f\x6d\x69\x6e\x69\x6f\x72\x61\156\x67\x65\x73\141\155\x6c\x2f";
        Gz:
        if (defined("\x5f\112\104\105\106\111\x4e\105\x53")) {
            goto Ew;
        }
        require_once JPATH_BASE . "\57\x69\x6e\x63\154\165\x64\x65\163\x2f\144\x65\x66\151\x6e\145\x73\56\160\x68\x70";
        Ew:
        require_once JPATH_BASE . "\x2f\151\x6e\x63\x6c\x75\x64\x65\163\x2f\146\162\x61\x6d\145\x77\x6f\x72\x6b\56\x70\150\x70";
        $xH = Factory::getApplication("\163\151\x74\145");
        $sE = Utilities_SAML::getJoomlaCmsVersion();
        $sE = substr($sE, 0, 3);
        if (!($sE < 4.0)) {
            goto AD;
        }
        $xH->initialise();
        AD:
        $Ky = $BH;
        $user = Factory::getUser();
        $IW = $BH . "\77\x6d\157\x72\x65\161\x75\145\163\x74\x3d\141\x63\163";
        $eW = $Fa["\163\x69\x6e\x67\x6c\x65\137\x73\x69\147\156\x6f\x6e\137\163\145\x72\x76\151\x63\145\x5f\165\162\x6c"];
        $Xm = $Fa["\x62\x69\x6e\x64\x69\x6e\147"];
        $PS = $Fa["\x6e\141\x6d\x65\137\151\144\137\x66\x6f\162\x6d\141\x74"];
        $eI = $Fa["\x73\x61\x6d\x6c\137\x72\x65\161\x75\145\163\x74\137\163\x69\x67\156"];
        $M0 = Factory::getApplication()->input->request->getArray();
        $DP = $this->getRelayState($BH, $M0);
        $S_ = Utilities_SAML::createAuthnRequest($IW, $S9, $eW, $PS, "\146\x61\x6c\x73\145", $Xm);
        $this->sendSamlRequestByBindingType($S_, $Xm, $DP, $eW, $eI);
    }
    function getRelayState($BH, $M0)
    {
        $base_url = $_SERVER["\x48\124\124\x50\x5f\110\x4f\123\124"];
        $zc = Utilities_SAML::__getDBValuesWOArray("\x23\137\x5f\155\x69\156\x69\x6f\162\x61\x6e\x67\x65\137\x73\141\x6d\x6c\137\x63\x6f\x6e\146\151\147");
        $QU = '';
        if (!(isset($zc["\x64\145\146\141\165\x6c\x74\137\x72\145\x6c\x61\x79\x5f\x73\x74\141\164\x65"]) && $zc["\x64\x65\146\141\x75\154\x74\137\x72\145\x6c\x61\171\x5f\x73\164\141\164\145"] != '')) {
            goto lo;
        }
        $QU = $zc["\x64\145\x66\x61\165\x6c\x74\x5f\x72\x65\x6c\141\x79\137\163\164\x61\164\145"];
        lo:
        $DP = $BH;
        if (isset($M0["\161"])) {
            goto wG;
        }
        if (isset($zc["\x64\145\x66\141\x75\154\164\x5f\x72\145\x6c\141\171\137\163\x74\141\164\x65"]) && $zc["\144\145\146\141\x75\154\164\137\162\x65\x6c\x61\171\x5f\x73\x74\141\164\145"] != '') {
            goto xN;
        }
        $XR = isset($_SERVER["\x48\124\124\x50\137\x52\105\x46\x45\x52\x45\122"]) ? $_SERVER["\110\124\x54\120\x5f\122\105\106\105\122\105\x52"] : '';
        if (isset($M0["\x52\x65\154\x61\x79\123\164\141\164\145"])) {
            goto EW;
        }
        if (isset($M0["\x6d\157\137\163\163\157\137\157\162\151\147\x69\156"]) && trim($M0["\155\x6f\x5f\x73\163\x6f\137\157\x72\x69\147\151\x6e"]) != '') {
            goto QV;
        }
        if (!($XR != '')) {
            goto qk;
        }
        $DP = $XR;
        qk:
        goto Si;
        QV:
        $A9 = !empty($_SERVER["\110\x54\124\120\123"]) && $_SERVER["\110\x54\124\x50\x53"] !== "\x6f\x66\146" || $_SERVER["\123\105\x52\126\x45\122\x5f\x50\x4f\x52\124"] == 443 ? "\150\x74\164\160\163\72\57\x2f" : "\150\x74\164\x70\72\x2f\x2f";
        $DP = $A9 . $base_url . $M0["\x6d\157\x5f\163\x73\157\x5f\x6f\162\x69\147\151\x6e"];
        Si:
        goto Kl;
        EW:
        $DP = $M0["\122\x65\x6c\141\171\x53\x74\141\x74\x65"];
        Kl:
        goto hi;
        xN:
        $DP = $zc["\144\x65\x66\141\x75\154\x74\x5f\162\x65\x6c\x61\171\x5f\163\x74\141\164\145"];
        hi:
        goto PE;
        wG:
        if (!($M0["\161"] == "\x74\x65\163\x74\137\x63\157\x6e\146\x69\147")) {
            goto yT;
        }
        $DP = "\x74\145\163\164\126\141\x6c\151\x64\x61\x74\x65";
        yT:
        PE:
        return $DP;
    }
    function sendSamlRequestByBindingType($S_, $Xm, $DP, $eW, $eI)
    {
        $o5 = $eW;
        if (strpos($eW, "\x3f") !== false) {
            goto AK;
        }
        $o5 .= "\77";
        goto XQ;
        AK:
        $o5 .= "\x26";
        XQ:
        if (empty($Xm) || $Xm == "\x48\124\124\x50\55\122\x65\x64\151\162\145\143\164") {
            goto oX;
        }
        $zc = Utilities_SAML::__getDBValuesWOArray("\x23\x5f\x5f\x6d\x69\x6e\151\x6f\x72\141\x6e\x67\145\137\163\141\155\154\x5f\x63\157\x6e\x66\x69\x67");
        $Sx = '';
        if (!($eI == "\x73\151\x67\156\x65\144")) {
            goto ZW;
        }
        $Sx = JPATH_BASE . DIRECTORY_SEPARATOR . "\160\x6c\x75\147\x69\156\163" . DIRECTORY_SEPARATOR . "\x61\165\164\x68\145\156\164\x69\x63\x61\x74\151\x6f\x6e" . DIRECTORY_SEPARATOR . "\155\x69\x6e\151\157\x72\141\x6e\147\x65\163\x61\x6d\154" . DIRECTORY_SEPARATOR . "\x73\141\155\154\62" . DIRECTORY_SEPARATOR . "\143\x65\162\164" . DIRECTORY_SEPARATOR . "\x73\160\55\x6b\145\171\56\153\145\171";
        ZW:
        $Od = JPATH_BASE . DIRECTORY_SEPARATOR . "\x70\154\165\x67\151\156\163" . DIRECTORY_SEPARATOR . "\141\x75\x74\x68\145\156\164\x69\x63\x61\x74\x69\157\156" . DIRECTORY_SEPARATOR . "\155\151\156\151\157\x72\141\x6e\x67\x65\163\x61\155\154" . DIRECTORY_SEPARATOR . "\x73\x61\x6d\154\62" . DIRECTORY_SEPARATOR . "\143\145\x72\x74" . DIRECTORY_SEPARATOR . "\x73\160\55\x63\x65\x72\164\151\146\x69\143\141\164\x65\x2e\143\x72\164";
        $h9 = Utilities_SAML::signXML($S_, $Od, $Sx, "\x4e\x61\x6d\145\x49\104\120\157\x6c\151\143\x79");
        Utilities_SAML::postSAMLRequest($eW, $h9, $DP);
        goto UG;
        oX:
        if (!($eI !== "\163\x69\x67\156\145\144")) {
            goto aQ;
        }
        $o5 .= "\123\x41\x4d\114\x52\x65\161\165\145\163\x74\x3d" . $S_ . "\46\122\x65\x6c\141\171\x53\164\x61\164\x65\x3d" . urlencode($DP);
        header("\114\x6f\143\141\164\151\x6f\156\x3a\40" . $o5);
        exit;
        aQ:
        $S_ = "\x53\x41\115\114\122\145\x71\165\x65\163\164\x3d" . $S_ . "\x26\122\x65\x6c\x61\x79\x53\x74\141\x74\x65\x3d" . urlencode($DP) . "\46\123\151\147\101\154\147\x3d" . urlencode(XMLSecurityKey::RSA_SHA256);
        $kC = array("\x74\171\160\x65" => "\x70\x72\151\166\x61\x74\145");
        $w2 = new XMLSecurityKey(XMLSecurityKey::RSA_SHA256, $kC);
        $L7 = JPATH_BASE . DIRECTORY_SEPARATOR . "\160\154\165\147\x69\156\x73" . DIRECTORY_SEPARATOR . "\141\165\164\x68\x65\x6e\x74\151\x63\x61\164\151\x6f\x6e" . DIRECTORY_SEPARATOR . "\x6d\151\x6e\151\157\162\141\156\x67\x65\163\141\x6d\154" . DIRECTORY_SEPARATOR . "\x73\x61\155\x6c\x32" . DIRECTORY_SEPARATOR . "\x63\x65\162\x74" . DIRECTORY_SEPARATOR . "\163\x70\x2d\153\x65\171\56\x6b\x65\x79";
        $w2->loadKey($L7, TRUE);
        $Fm = new XMLSecurityDSig();
        $nq = $w2->signData($S_);
        $nq = base64_encode($nq);
        if ($eI == "\x73\x69\147\156\145\144") {
            goto Jz;
        }
        $o5 .= $S_;
        goto jZ;
        Jz:
        $o5 .= $S_ . "\46\123\x69\x67\x6e\141\164\x75\162\x65\x3d" . urlencode($nq);
        jZ:
        header("\x4c\x6f\x63\x61\164\151\x6f\156\72\40" . $o5);
        exit;
        UG:
    }
    function getSamlResponse($Fa)
    {
        $SE = Utilities_SAML::__getDBValuesWColumn("\151\156\137\143\155\160", "\43\x5f\x5f\155\x69\156\x69\157\x72\141\x6e\147\x65\x5f\x73\x61\x6d\154\x5f\x63\x75\x73\x74\157\x6d\x65\x72\x5f\144\145\x74\141\x69\154\163");
        $WP = Utilities_SAML::__getDBValuesWColumn("\x73\155\x6c\137\x6c\153", "\x23\137\x5f\x6d\151\156\151\x6f\x72\141\156\147\145\137\163\x61\155\154\x5f\143\x75\x73\x74\157\x6d\x65\x72\x5f\x64\x65\x74\x61\x69\x6c\x73");
        $i_ = Utilities_SAML::__getDBValuesWColumn("\164\162\x69\163\164\163", "\x23\137\x5f\155\151\156\x69\x6f\x72\141\156\x67\x65\x5f\x73\x61\155\154\137\143\165\x73\164\x6f\155\145\162\x5f\144\145\164\x61\x69\x6c\x73");
        $VV = Utilities_SAML::__getDBValuesWColumn("\x75\x73\162\x6c\x6d\x74", "\x23\137\x5f\x6d\151\x6e\151\157\x72\x61\x6e\x67\x65\137\163\x61\x6d\154\137\143\165\163\x74\157\x6d\x65\162\137\x64\x65\x74\x61\151\x6c\x73");
        foreach ($WP as $w2) {
            $D5 = $w2;
            EE:
        }
        qn:
        $KJ = URI::root() . $D5;
        require_once JPATH_BASE . DIRECTORY_SEPARATOR . "\x61\x64\155\151\156\x69\163\x74\162\141\164\x6f\162" . DIRECTORY_SEPARATOR . "\143\x6f\x6d\160\157\x6e\145\x6e\164\163" . DIRECTORY_SEPARATOR . "\x63\x6f\x6d\137\155\151\156\x69\x6f\162\141\156\147\x65\x5f\x73\141\155\x6c" . DIRECTORY_SEPARATOR . "\150\145\x6c\160\145\x72\163" . DIRECTORY_SEPARATOR . "\x6d\x6f\x2d\163\141\x6d\154\55\165\164\x69\x6c\x69\164\x79\56\160\x68\x70";
        $KJ = Mo_saml_Local_Util::encrypt($KJ);
        foreach ($SE as $w2) {
            if (!($KJ === $w2) && $w2 != null && $w2 != '') {
                goto re;
            }
            if (!($w2 == null || $w2 == '')) {
                goto YH;
            }
            echo "\x3c\x6c\151\156\x6b\x20\x72\x65\154\x3d\42\163\164\171\154\145\x73\x68\x65\145\164\42\40\164\x79\x70\x65\x3d\42\164\x65\170\164\57\143\163\x73\42\40\x68\162\145\146\x3d\42" . URI::root() . "\x61\144\x6d\x69\156\151\x73\164\x72\141\164\157\162\x2f\x63\157\x6d\x70\x6f\156\145\x6e\164\163\x2f\143\157\155\x5f\x6d\151\x6e\x69\157\162\x61\156\x67\x65\137\x73\141\155\x6c\57\x61\x73\x73\x65\164\x73\x2f\143\163\163\57\155\157\137\x73\x61\x6d\x6c\137\x73\x74\x79\x6c\145\137\x73\x68\x65\x65\x74\56\143\163\x73\x22\57\76\12\40\40\40\40\40\x20\x20\x20\x20\40\40\40\x20\x20\40\40\x20\40\40\x20\x3c\144\x69\166\40\143\154\x61\163\163\75\x22\x6d\157\x5f\x73\141\x6d\154\x5f\x66\157\156\164\x22\x3e";
            echo "\x3c\144\151\166\40\x63\154\141\x73\x73\75\42\x6d\x6f\x5f\163\x61\x6d\x6c\137\145\162\x72\157\162\x5f\x6d\145\163\x73\141\x67\145\42\76\x20\105\x52\122\x4f\122\74\57\144\151\x76\x3e\xa\x20\x20\x20\40\x20\40\40\40\x20\x20\40\40\x20\x20\x20\x20\x20\x20\40\40\40\40\40\40\x3c\x64\151\166\40\143\154\x61\x73\x73\75\x22\155\157\137\x73\x61\x6d\x6c\x5f\144\x75\160\154\151\143\141\x74\x65\x5f\145\x72\x72\157\x72\137\x6d\x65\163\x73\x61\147\145\42\76\74\x70\x3e\74\163\164\162\x6f\156\147\76\105\x72\x72\x6f\x72\x3a\40\x3c\57\163\164\162\157\x6e\x67\76\131\157\165\40\141\162\145\x20\156\157\164\x20\154\157\x67\147\x65\x64\40\x69\x6e\74\x2f\x70\76\12\40\40\40\x20\x20\40\40\40\40\40\40\40\x20\40\x20\x20\x20\x20\x20\x20\x20\x20\x20\x20\40\x20\40\x20\x3c\x70\x3e\120\154\145\x61\x73\145\40\x6c\157\x67\x69\x6e\x20\x66\151\162\163\x74\40\164\157\x20\x61\x63\164\x69\x76\141\164\145\40\163\x69\x6e\x67\x6c\x65\40\163\151\147\156\40\x6f\x6e\x2e\74\57\160\x3e\12\40\x20\x20\x20\40\x20\40\x20\40\x20\x20\x20\x20\40\x20\x20\x20\x20\x20\40\40\x20\40\40\40\40\40\x20\x3c\160\x3e\74\x73\164\162\x6f\x6e\147\x3e\120\157\163\x73\151\142\154\x65\x20\103\x61\x75\x73\x65\x3a\x20\74\57\163\164\x72\157\x6e\x67\76\x4d\141\x6b\x65\x20\163\x75\162\x65\x20\x79\157\165\x20\150\141\x76\145\40\x6c\157\x67\147\x65\x64\40\x69\156\x2f\40\122\x65\147\151\x73\164\x65\x72\x20\151\x6e\40\164\157\40\160\x6c\165\x67\x69\156\74\57\160\x3e\xa\40\40\40\40\40\40\x20\x20\x20\40\x20\x20\x20\x20\40\40\40\40\x20\40\40\40\x20\x20\74\57\144\x69\x76\76";
            $pz = URI::root();
            echo "\x3c\x61\x20\150\162\145\x66\x3d\x22" . $pz . "\42\76\12\x20\40\x20\40\40\40\40\40\40\40\x20\x20\x20\40\x20\40\40\40\40\40\74\x69\156\160\x75\164\40\x63\x6c\x61\x73\x73\x3d\x22\x6d\157\137\143\154\x6f\x73\x65\137\x62\164\156\x22\x20\164\x79\160\x65\x3d\42\x62\165\x74\164\x6f\x6e\42\x20\166\141\x6c\x75\145\75\x22\x44\157\156\145\x22\x3e\x3c\x2f\x61\x3e\xa\40\x20\40\x20\40\x20\40\x20\x20\x20\40\x20\x20\40\40\40\40\x20\x20\x20\x3c\x2f\x64\x69\x76\76";
            exit;
            YH:
            goto xM;
            re:
            echo "\x3c\x6c\151\x6e\153\x20\162\145\x6c\x3d\42\163\164\171\x6c\x65\163\x68\145\145\164\x22\40\164\x79\x70\145\x3d\42\164\x65\x78\164\x2f\x63\x73\163\42\40\150\x72\145\x66\75\x22" . URI::root() . "\x61\144\155\151\x6e\151\x73\x74\162\141\x74\x6f\x72\57\143\157\x6d\x70\x6f\156\x65\156\x74\x73\x2f\x63\x6f\155\x5f\155\x69\156\x69\x6f\x72\x61\156\x67\x65\x5f\x73\141\155\x6c\57\x61\163\163\145\164\x73\57\143\163\163\x2f\x6d\x6f\x5f\163\141\x6d\154\x5f\163\x74\x79\154\145\x5f\163\150\145\145\x74\56\x63\x73\x73\x22\x2f\76\xa\40\x20\40\40\x20\x20\x20\x20\x20\40\40\x20\40\40\40\40\x3c\144\151\x76\x20\x63\x6c\x61\163\x73\x3d\42\155\x6f\x5f\163\141\155\154\x5f\146\157\156\x74\42\x3e";
            echo "\74\144\x69\x76\x20\x73\x74\x79\x6c\x65\x3d\x22\x63\x6f\154\x6f\162\72\x20\43\141\71\64\x34\x34\62\73\x62\141\143\153\147\x72\x6f\x75\x6e\x64\x2d\143\x6f\154\x6f\x72\72\x20\43\x66\x32\x64\145\x64\145\73\160\x61\144\x64\x69\156\x67\x3a\x20\61\65\x70\x78\73\155\x61\x72\x67\151\156\x2d\x62\x6f\164\x74\157\x6d\72\40\x32\60\160\x78\73\x74\x65\x78\164\x2d\x61\x6c\x69\x67\156\x3a\x63\x65\x6e\x74\x65\162\x3b\142\157\x72\144\x65\162\x3a\x31\x70\x78\40\163\157\x6c\x69\144\40\x23\x45\66\x42\63\102\62\73\146\x6f\x6e\x74\55\x73\x69\172\x65\72\x31\70\x70\164\73\42\x3e\40\x45\122\122\117\122\74\x2f\x64\151\x76\x3e\12\40\40\40\x20\40\x20\x20\40\40\40\40\40\x20\40\40\40\x20\40\x20\40\40\x20\x20\x20\74\144\x69\166\x20\x63\154\141\163\x73\75\x22\x6d\157\137\163\x61\x6d\x6c\x5f\x64\165\x70\154\x69\143\x61\164\145\x5f\x65\x72\162\157\x72\x5f\x6d\x65\163\163\141\x67\x65\42\76\74\x70\x3e\x3c\x73\164\162\x6f\x6e\x67\76\105\162\x72\x6f\162\72\40\x3c\57\x73\164\162\x6f\x6e\x67\76\x44\x75\x70\x6c\x69\x63\x61\x74\145\x20\x4c\x69\143\145\156\x63\x65\x20\x4b\145\171\40\x69\163\40\x45\x6e\143\x6f\x75\x6e\164\x65\162\x65\x64\56\x3c\57\x70\x3e\xa\x20\40\x20\x20\x20\x20\x20\40\x20\40\x20\x20\40\x20\x20\x20\40\x20\x20\x20\40\x20\x20\40\40\x20\x20\40\x3c\x70\x3e\x50\154\x65\x61\163\x65\40\x63\x6f\156\x74\141\143\x74\40\x79\157\x75\162\40\141\144\x6d\151\156\x69\163\164\x72\141\x74\157\x72\40\141\x6e\x64\x20\x72\145\160\x6f\162\164\x20\x74\150\145\40\146\157\154\154\157\x77\151\x6e\147\40\x65\162\x72\x6f\162\72\74\57\160\x3e\12\40\x20\x20\40\40\40\40\40\x20\x20\40\40\x20\x20\40\40\40\x20\40\x20\x20\x20\40\x20\40\x20\x20\40\x3c\160\x3e\74\x73\x74\162\157\156\147\x3e\x50\x6f\x73\x73\151\142\x6c\x65\x20\103\x61\165\x73\145\x3a\x20\74\x2f\163\164\162\157\x6e\147\x3e\40\114\151\x63\x65\x6e\x73\x65\x20\153\145\171\40\x66\x6f\162\x20\x74\x68\x69\163\40\x69\x6e\x73\x74\141\156\143\145\40\x69\163\40\151\156\143\x6f\162\162\145\143\164\x2e\40\x4d\141\153\145\x20\163\x75\162\x65\40\171\x6f\165\40\x68\x61\x76\x65\x20\156\157\x74\x20\x74\141\x6d\x70\145\x72\x65\x64\x20\167\151\164\150\x20\151\164\x20\141\164\x20\x61\x6c\x6c\x2e\40\120\x6c\145\x61\x73\145\x20\145\x6e\164\145\162\x20\x61\x20\x76\x61\154\x69\x64\x20\154\x69\x63\x65\x6e\163\x65\40\153\x65\171\56\x3c\57\x70\76\xa\40\x20\x20\40\40\x20\x20\40\40\x20\40\40\x20\40\40\40\40\x20\x20\40\x20\x20\x20\x20\x3c\57\x64\151\x76\76";
            $pz = URI::root();
            echo "\x3c\x61\x20\150\x72\145\146\x3d\x22" . $pz . "\42\x3e\12\40\x20\40\40\40\40\40\x20\40\40\40\40\x20\x20\x20\40\74\x69\156\x70\165\164\40\143\x6c\141\x73\x73\75\x22\x6d\x6f\x5f\x63\154\157\163\145\x5f\x62\x74\156\42\40\x74\x79\160\145\x3d\x22\142\x75\x74\164\x6f\156\42\40\x76\x61\x6c\165\145\x3d\42\x44\x6f\156\x65\x22\76\74\57\x61\76\x3c\x2f\x64\151\x76\76";
            exit;
            xM:
            NQ:
        }
        LY:
        $KW = Utilities_SAML::checkIsLicenseExpired();
        if (!($KW["\x4c\151\143\145\156\163\x65\105\170\x70\x69\x72\145\144"] || $KW["\x4c\x69\x63\145\x6e\163\x65\105\x78\160\151\x72\171"])) {
            goto K1;
        }
        Utilities_SAML::_cuc();
        K1:
        if (defined("\137\112\104\x45\x46\111\x4e\105\123")) {
            goto i1;
        }
        require_once JPATH_BASE . "\57\151\156\x63\154\165\x64\145\163\x2f\x64\x65\146\151\x6e\145\x73\x2e\160\x68\160";
        i1:
        require_once JPATH_BASE . "\x2f\x69\x6e\143\x6c\x75\144\145\x73\57\146\162\141\x6d\145\x77\157\162\153\x2e\160\150\160";
        $hV = JPATH_BASE . DIRECTORY_SEPARATOR . "\160\x6c\165\x67\x69\156\163" . DIRECTORY_SEPARATOR . "\141\165\x74\150\x65\156\x74\x69\x63\x61\164\151\157\156" . DIRECTORY_SEPARATOR . "\155\151\x6e\151\157\x72\141\x6e\147\145\x73\x61\155\x6c";
        include_once $hV . DIRECTORY_SEPARATOR . "\x73\x61\155\x6c\62" . DIRECTORY_SEPARATOR . "\x52\145\x73\160\x6f\156\163\x65\56\160\x68\x70";
        $i_ = Mo_saml_Local_Util::decrypt($i_[0]);
        if (!($i_ == true)) {
            goto v6;
        }
        $KW = Utilities_SAML::gt_lk_trl();
        $QL = 0;
        if (!$KW["\x4c\x69\143\145\x6e\163\145\105\x78\160\x69\x72\145\144"]) {
            goto C7;
        }
        Utilities_SAML::rmvextnsns();
        $I5 = Utilities_SAML::get_message_and_cause($KW["\x4c\151\143\x65\x6e\163\145\x45\170\160\151\x72\x65\x64"], $QL);
        Utilities_SAML::show_error_messages($I5["\155\163\147"], $I5["\x63\x61\x75\163\145"]);
        C7:
        v6:
        jimport("\x6d\151\x6e\x69\x6f\x72\x61\x6e\147\145\x73\141\155\154\x70\154\165\147\151\156\x2e\165\x74\151\154\151\x74\x79\x2e\145\156\143\x72\x79\160\x74\x69\x6f\x6e");
        jimport("\152\157\x6f\155\x6c\x61\x2e\x61\x70\160\x6c\x69\143\141\x74\151\157\156\56\x61\x70\160\154\151\x63\x61\164\x69\157\x6e");
        jimport("\x6a\157\157\x6d\154\x61\x2e\150\x74\155\154\56\160\x61\x72\141\x6d\x65\164\x65\x72");
        $BH = '';
        $S9 = '';
        $QU = '';
        if (!isset($Fa["\x73\x70\137\x62\141\x73\145\x5f\x75\x72\154"])) {
            goto KA;
        }
        $BH = $Fa["\x73\160\137\x62\141\x73\145\137\x75\x72\x6c"];
        $S9 = $Fa["\163\x70\137\145\156\x74\x69\164\171\137\x69\144"];
        $QU = $Fa["\144\145\146\x61\165\x6c\164\x5f\x72\x65\x6c\x61\x79\137\x73\164\x61\164\x65"];
        KA:
        $r8 = URI::root();
        if (!empty($BH)) {
            goto r9;
        }
        $BH = $r8;
        r9:
        if (!empty($QU)) {
            goto ju;
        }
        $QU = $r8;
        ju:
        $xH = Factory::getApplication("\x73\x69\164\x65");
        $sE = Utilities_SAML::getJoomlaCmsVersion();
        $sE = substr($sE, 0, 3);
        if (!($sE < 4.0)) {
            goto Uf;
        }
        $xH->initialise();
        Uf:
        if (!($i_ == true)) {
            goto aY;
        }
        $KW = Utilities_SAML::gt_lk_trl();
        $QL = 0;
        if (!($KW["\x4e\157\x6f\x66\x55\163\145\162\163"] <= $VV[0])) {
            goto mC;
        }
        Utilities_SAML::rmvextnsns();
        $QL = 1;
        $I5 = Utilities_SAML::get_message_and_cause($KW["\x4c\x69\143\x65\x6e\x73\x65\105\170\x70\x69\x72\x65\x64"], $QL);
        Utilities_SAML::show_error_messages($I5["\x6d\163\147"], $I5["\143\x61\165\163\x65"]);
        mC:
        aY:
        $M0 = Factory::getApplication()->input->request->getArray();
        if (array_key_exists("\123\x41\x4d\x4c\122\x65\163\160\157\x6e\x73\x65", $M0)) {
            goto eV;
        }
        throw new Exception("\115\151\163\x73\x69\156\147\40\123\101\115\x4c\122\x65\x71\165\x65\x73\x74\x20\x6f\x72\x20\123\x41\115\114\x52\x65\x73\160\x6f\156\163\145\40\x70\141\x72\141\x6d\145\164\x65\162\x2e");
        goto dA;
        eV:
        $lu = $M0["\123\x41\x4d\114\122\145\x73\160\x6f\156\163\x65"];
        $lu = base64_decode($lu);
        $Ru = Factory::getApplication()->input->get->getArray();
        if (!(array_key_exists("\x53\101\x4d\x4c\x52\x65\163\160\x6f\156\163\145", $Ru) && !empty($Ru["\x53\101\x4d\x4c\x52\x65\163\160\x6f\156\x73\145"]))) {
            goto lH;
        }
        $lu = gzinflate($lu);
        lH:
        $this->validateSamlResponse($lu, $BH, $S9, $Fa, $xH, $QU);
        dA:
    }
    function validateSamlResponse($lu, $BH, $S9, $zc, $xH, $QU)
    {
        $M0 = Factory::getApplication()->input->request->getArray();
        $eY = Utilities_SAML::__getDBValuesWOArray("\43\137\x5f\x6d\x69\156\151\157\162\x61\x6e\147\x65\137\163\x61\155\x6c\x5f\143\165\x73\164\x6f\155\145\x72\137\x64\x65\164\141\x69\x6c\x73");
        if (array_key_exists("\x52\x65\x6c\x61\x79\x53\164\x61\164\x65", $M0) && $M0["\x52\x65\154\141\x79\123\164\x61\164\x65"] != "\x2f" && $M0["\x52\x65\x6c\141\x79\x53\164\x61\x74\145"] != '') {
            goto bS;
        }
        $UK = $QU;
        goto gi;
        bS:
        $UK = $M0["\122\x65\154\141\x79\123\x74\x61\164\x65"];
        gi:
        $post = Factory::getApplication()->input->post->getArray();
        if (!(isset($post["\x66\x69\170\x5f\x69\163\x73\165\145\x72\x5f\x69\163\x73\165\x65"]) && $post["\146\151\170\137\151\163\x73\165\x65\162\x5f\x69\x73\x73\x75\x65"] == "\164\x72\x75\x65")) {
            goto aV;
        }
        $ln = "\43\x5f\x5f\155\x69\156\x69\157\162\141\x6e\147\x65\x5f\163\141\x6d\x6c\137\143\157\156\x66\151\147";
        $B5 = array("\163\160\137\145\x6e\x74\x69\164\x79\x5f\x69\x64" => $post["\151\x73\163\165\145\x72"]);
        Utilities_SAML::__genDBUpdate($ln, $B5);
        aV:
        $xW = new DOMDocument();
        $xW->loadXML($lu);
        $i_ = $eY["\x74\x72\x69\x73\x74\163"];
        $Qs = $xW->firstChild;
        $Fd = $xW->documentElement;
        $eD = new DOMXpath($xW);
        $eD->registerNamespace("\x73\x61\155\x6c\x70", "\x75\x72\156\x3a\x6f\141\x73\151\x73\x3a\156\141\155\x65\163\x3a\x74\143\x3a\x53\101\115\114\72\x32\x2e\x30\x3a\x70\162\157\164\x6f\143\157\154");
        $eD->registerNamespace("\163\x61\x6d\154", "\165\x72\x6e\72\157\141\x73\x69\x73\x3a\156\141\x6d\145\163\x3a\x74\143\72\x53\x41\x4d\114\x3a\x32\x2e\x30\72\141\x73\163\x65\162\x74\151\x6f\x6e");
        $ho = $eD->query("\57\57\163\141\155\x6c\x3a\103\157\x6e\144\x69\164\x69\x6f\156\x73\57\x40\116\x6f\x74\x42\x65\x66\157\162\145")->item(0);
        $tf = $eD->query("\x2f\x2f\x73\x61\x6d\x6c\x3a\x43\157\156\x64\151\x74\x69\x6f\156\163\57\x40\x4e\x6f\x74\x4f\156\117\162\x41\146\164\x65\162")->item(0);
        $hb = $ho ? strtotime($ho->nodeValue) : null;
        $wQ = $tf ? strtotime($tf->nodeValue) : null;
        $RZ = time();
        $qV = 120;
        if (!($hb !== null && $wQ !== null)) {
            goto IU;
        }
        if (!($RZ + $qV < $hb || $RZ - $qV >= $wQ)) {
            goto CB;
        }
        $Ie = "\123\x41\x4d\114\x20\x52\x65\163\160\x6f\156\x73\x65\40\x69\163\40\145\170\160\x69\162\x65\x64\40\157\162\x20\x6e\157\x74\40\x76\x61\x6c\151\x64\x2e";
        $a5 = "\x54\x68\145\x20\123\101\115\114\40\122\145\x73\x70\157\156\163\145\40\164\x69\x6d\145\40\151\163\40\x6f\165\x74\x73\x69\144\x65\40\x74\150\x65\40\x76\x61\x6c\x69\144\x20\x77\151\x6e\144\157\167\x2e";
        Utilities_SAML::show_error_messages($Ie, $a5);
        CB:
        IU:
        $nY = $eD->query("\57\x73\141\155\154\x70\x3a\122\145\163\160\157\156\x73\145\x2f\163\141\155\154\x70\x3a\x53\164\x61\x74\x75\x73\x2f\163\141\x6d\154\160\72\123\x74\141\164\x75\x73\103\157\144\145", $Fd);
        $Gz = $nY->item(0)->getAttribute("\x56\141\154\165\x65");
        $qc = '';
        if (!($nY->item(0)->firstChild !== null)) {
            goto VO;
        }
        $qc = $nY->item(0)->firstChild->getAttribute("\126\141\154\x75\145");
        VO:
        $YE = Mo_saml_Local_Util::decrypt($i_);
        $WS = explode("\x3a", $Gz);
        $nY = $WS[7];
        if (!($nY != "\x53\x75\143\x63\x65\163\163")) {
            goto vd;
        }
        if (empty($qc)) {
            goto cB;
        }
        $V0 = explode("\x3a", $qc);
        $nY = $V0[7];
        cB:
        $this->show_error_message($nY, $UK);
        vd:
        $IW = $BH . "\x3f\155\157\x72\x65\x71\165\x65\163\x74\x3d\x61\143\x73";
        $ou = $zc["\x63\x65\x72\164\151\x66\x69\143\x61\164\145"];
        $dB = explode("\x3b", $ou);
        $eh = array();
        $vo = 0;
        foreach ($dB as $P6) {
            $ou = Utilities_SAML::sanitize_certificate($P6);
            $eh[$vo] = XMLSecurityKey::getRawThumbprint($ou);
            $vo++;
            ig:
        }
        n1:
        $lu = new SAML2_Response($Qs);
        if (!$YE) {
            goto A2;
        }
        $KW = Utilities_SAML::gt_lk_trl();
        $QL = 0;
        if (!($KW["\x4e\x6f\x6f\146\x55\x73\145\x72\163"] <= $eY["\165\163\x72\x6c\x6d\164"])) {
            goto Ze;
        }
        Utilities_SAML::rmvextnsns();
        $QL = 1;
        $I5 = Utilities_SAML::get_message_and_cause($KW["\x4c\151\x63\x65\156\163\145\x45\x78\160\151\162\x65\x64"], $QL);
        Utilities_SAML::show_error_messages($I5["\x6d\163\x67"], $I5["\x63\141\165\163\x65"]);
        Ze:
        A2:
        $iD = $lu->getSignatureData();
        $mV = current($lu->getAssertions())->getSignatureData();
        if (!$YE) {
            goto d3;
        }
        $KW = Utilities_SAML::gt_lk_trl();
        $QL = 0;
        if (!$KW["\x4c\151\x63\x65\x6e\163\x65\x45\170\160\151\x72\145\144"]) {
            goto bq;
        }
        Utilities_SAML::rmvextnsns();
        $I5 = Utilities_SAML::get_message_and_cause($KW["\114\x69\143\145\x6e\163\145\x45\x78\160\151\162\x65\x64"], $QL);
        Utilities_SAML::show_error_messages($I5["\x6d\x73\x67"], $I5["\x63\x61\165\163\145"]);
        bq:
        d3:
        if (empty($iD)) {
            goto QD;
        }
        $le = Utilities_SAML::processResponse($IW, $eh, $iD, $lu, $ou, $UK);
        if (!($le === FALSE)) {
            goto p3;
        }
        echo "\111\156\166\x61\x6c\151\x64\x20\x73\x69\x67\x6e\141\164\x75\162\145\x20\x69\156\40\164\x68\x65\40\123\101\115\114\40\122\145\x73\160\x6f\x6e\x73\145\56";
        exit;
        p3:
        QD:
        if (empty($mV)) {
            goto kX;
        }
        $le = Utilities_SAML::processResponse($IW, $eh, $mV, $lu, $ou, $UK);
        if (!($le === FALSE)) {
            goto ID;
        }
        echo "\111\156\x76\141\x6c\x69\x64\x20\163\151\147\156\141\x74\x75\162\145\40\x69\x6e\40\164\150\x65\x20\123\101\115\114\x20\x41\163\x73\x65\162\x74\x69\x6f\x6e\x2e";
        exit;
        ID:
        kX:
        if (!(empty($mV) && empty($iD))) {
            goto G9;
        }
        echo "\x3c\154\151\156\x6b\x20\x72\x65\x6c\75\42\163\164\x79\154\x65\163\x68\x65\145\164\x22\40\x74\x79\x70\145\75\x22\164\x65\170\x74\57\143\x73\x73\x22\x20\x68\x72\145\x66\75\42" . URI::root() . "\x61\x64\x6d\151\156\151\163\164\x72\141\x74\x6f\162\57\143\157\155\x70\157\x6e\x65\156\x74\x73\x2f\x63\x6f\155\137\x6d\151\x6e\x69\x6f\162\x61\156\147\145\137\x73\141\155\x6c\57\x61\x73\x73\x65\164\x73\57\x63\163\x73\57\x6d\x6f\137\x73\x61\x6d\154\x5f\163\x74\x79\154\x65\x5f\x73\x68\x65\x65\x74\56\143\x73\163\x22\x2f\76\12\40\x20\x20\x20\x20\40\x20\40\x20\40\40\x20\x3c\144\x69\x76\40\143\x6c\141\163\163\x3d\x22\x6d\x6f\137\163\x61\155\x6c\137\x65\162\x72\x6f\162\137\x6d\x65\163\163\x61\x67\x65\x22\x3e\x20\105\122\122\x4f\x52\x3c\57\144\151\166\x3e\12\40\40\x20\40\x20\x20\x20\x20\x20\40\40\x20\x20\x20\40\x20\x20\40\x20\x20\40\x20\x20\x20\74\x64\x69\x76\x20\143\x6c\x61\x73\163\75\42\x6d\x6f\x5f\163\141\155\154\137\144\165\160\154\x69\x63\141\164\x65\137\x65\162\x72\x6f\x72\x5f\x6d\145\x73\163\141\147\145\x22\x3e\xa\x20\x20\x20\40\40\40\40\40\40\40\x20\x20\40\40\40\40\x20\x20\x20\x20\x20\40\40\40\40\40\40\x20\74\160\76\x3c\163\164\162\x6f\156\147\76\x45\162\x72\x6f\162\x3a\40\x3c\57\163\164\x72\x6f\x6e\147\76\127\x65\40\x63\x6f\165\154\144\x20\156\x6f\164\x20\163\151\x67\x6e\x20\171\157\165\40\151\x6e\56\40\x50\154\145\141\x73\x65\x20\x63\x6f\x6e\x74\x61\x63\x74\x20\x79\x6f\165\x72\x20\x41\x64\x6d\151\x6e\151\x73\164\x72\x61\x74\x6f\162\x2e\74\57\160\x3e\12\x20\x20\x20\x20\40\x20\40\x20\x20\x20\x20\x20\x20\40\x20\x20\40\x20\x20\x20\x20\40\x20\40\x20\40\40\x20\x3c\x70\x3e\74\163\164\x72\x6f\156\x67\x3e\120\x6f\x73\163\151\142\x6c\x65\x20\103\141\x75\163\145\x3a\40\x3c\x2f\x73\164\162\x6f\156\147\x3e\x20\116\x6f\40\x73\151\147\156\x61\164\x75\162\x65\40\x69\156\40\123\101\115\114\x20\x52\145\x73\x70\x6f\156\163\x65\40\157\162\x20\x41\x73\x73\145\x72\164\151\157\156\56\x3c\x2f\160\76\xa\40\x20\40\40\x20\40\40\40\x20\40\40\40\x20\40\40\x20\x20\x20\x20\40\40\x20\x20\x20\74\x2f\144\x69\166\x3e\x3c\x62\162\x3e\xa\x20\40\x20\x20\40\40\40\40\40\40\x20\40\40\x20\40\x20\40\x20\40\40\x20\x20\x20\40\74\151\x6e\x70\165\164\x20\163\x74\171\x6c\x65\x3d\x22\160\141\x64\144\151\x6e\x67\72\x31\x25\x3b\167\151\144\164\x68\x3a\x31\60\60\160\x78\73\x6d\141\x72\x67\151\156\x2d\154\x65\146\x74\72\x34\x34\45\73\x62\x61\x63\153\x67\162\157\x75\156\x64\x3a\x20\x23\60\60\x39\61\103\104\x20\156\157\x6e\x65\40\x72\145\160\x65\141\164\40\x73\143\162\157\x6c\154\x20\60\x25\x20\60\45\x3b\x63\165\162\163\157\x72\x3a\40\160\157\151\x6e\x74\x65\162\73\x66\x6f\x6e\x74\x2d\163\x69\x7a\x65\x3a\61\65\x70\170\x3b\142\157\162\144\x65\x72\x2d\167\x69\x64\x74\150\72\x20\61\160\x78\x3b\142\157\162\x64\145\162\x2d\163\164\x79\154\145\72\40\x73\157\154\x69\144\x3b\142\x6f\x72\144\145\x72\x2d\162\x61\144\x69\x75\x73\x3a\40\63\160\170\x3b\x77\150\x69\x74\145\x2d\x73\x70\x61\x63\x65\x3a\x20\x6e\157\167\162\x61\x70\x3b\142\x6f\170\x2d\163\151\x7a\x69\x6e\x67\x3a\40\142\157\x72\x64\145\x72\x2d\x62\x6f\170\73\x62\x6f\x72\144\x65\x72\55\143\x6f\154\157\162\72\x20\x23\x30\60\x37\x33\x41\x41\73\x62\x6f\170\x2d\x73\x68\141\144\157\x77\72\40\x30\160\x78\x20\x31\160\x78\40\60\160\170\40\x72\x67\x62\141\x28\61\62\60\54\x20\62\x30\x30\x2c\40\62\x33\60\x2c\x20\60\56\x36\x29\x20\151\x6e\163\145\164\73\x63\157\x6c\157\162\72\40\x23\106\106\106\x3b\x22\x20\164\x79\x70\145\75\42\142\165\x74\x74\157\x6e\42\x20\166\141\x6c\x75\145\75\42\x43\154\157\x73\x65\x22\40\x6f\156\103\154\151\143\x6b\75\x22\163\x65\x6c\146\56\143\x6c\x6f\163\x65\50\51\x3b\42\x3e\74\x2f\x64\151\x76\x3e";
        exit;
        G9:
        $w9 = Utilities_SAML::__getDBValuesWOArray("\43\137\x5f\x6d\151\x6e\151\x6f\162\x61\156\x67\145\137\163\141\155\x6c\137\x63\x6f\156\x66\151\147");
        $v8 = $w9["\151\x64\x70\x5f\145\156\164\x69\x74\171\x5f\151\x64"];
        $S9 = $w9["\163\x70\137\x65\156\x74\x69\x74\171\x5f\x69\144"];
        if (!empty($S9)) {
            goto Zr;
        }
        $S9 = URI::root() . "\160\154\x75\147\151\156\163\x2f\141\165\x74\x68\x65\156\164\x69\143\x61\164\x69\x6f\156\57\x6d\x69\156\x69\x6f\162\141\x6e\147\145\163\141\x6d\x6c\57";
        Zr:
        Utilities_SAML::validateIssuerAndAudience($lu, $S9, $v8, $UK, $post);
        $gu = current(current($lu->getAssertions())->getNameId());
        $sF = current($lu->getAssertions())->getAttributes();
        $sF["\x41\123\123\x45\122\124\x49\x4f\116\137\x4e\101\x4d\x45\137\x49\x44"] = current(current($lu->getAssertions())->getNameId());
        if (!($UK == "\x74\145\x73\164\x56\x61\154\151\144\x61\164\x65")) {
            goto Ny;
        }
        Utilities_SAML::mo_saml_show_test_result($gu, $sF, $BH);
        Ny:
        $cb = current($lu->getAssertions())->getSessionIndex();
        $sF["\101\123\x53\105\122\124\111\117\x4e\137\123\105\123\123\111\x4f\116\x5f\111\116\104\x45\130"] = $cb;
        $M_ = $gu;
        $rg = '';
        $qn = '';
        $Jg = '';
        $hd = isset($zc["\146\x69\x72\163\164\x5f\156\x61\155\x65"]) ? trim($zc["\146\151\x72\163\x74\137\156\141\x6d\x65"]) : '';
        $EU = isset($zc["\x6c\141\163\x74\137\156\x61\x6d\145"]) ? trim($zc["\x6c\141\163\164\x5f\156\x61\x6d\x65"]) : '';
        $gq = isset($zc["\165\163\145\162\x6e\x61\x6d\145"]) ? trim($zc["\165\x73\x65\x72\x6e\141\155\x65"]) : '';
        $AW = isset($zc["\x65\155\141\x69\154"]) ? trim($zc["\145\155\141\x69\154"]) : '';
        $s0 = isset($zc["\147\162\x70"]) ? trim($zc["\x67\x72\160"]) : '';
        $fP = isset($zc["\144\x69\x73\x61\142\154\x65\x5f\165\160\x64\141\x74\x65\137\x65\x78\x69\x73\x74\151\156\147\137\165\x73\145\162\x73\137\141\x74\164\162\x69\142\165\164\x65"]) ? $zc["\144\x69\x73\141\142\154\145\x5f\165\160\144\141\x74\x65\x5f\145\x78\151\163\164\x69\156\147\x5f\x75\163\145\162\163\137\x61\x74\x74\x72\151\x62\x75\x74\x65"] : '';
        if (!(!empty($gq) && !empty($sF[$gq]))) {
            goto oe;
        }
        $gu = $sF[$gq];
        if (!is_array($gu)) {
            goto JO;
        }
        $gu = $gu[0];
        JO:
        oe:
        if (!(!empty($AW) && isset($sF[$AW]) && !empty($sF[$AW]))) {
            goto ci;
        }
        $M_ = $sF[$AW];
        if (!is_array($M_)) {
            goto hb;
        }
        $M_ = $M_[0];
        hb:
        ci:
        if (!(!empty($hd) && isset($sF[$hd][0]) && !empty($sF[$hd][0]))) {
            goto S2;
        }
        $qn = $sF[$hd];
        if (!is_array($qn)) {
            goto wI;
        }
        $qn = $qn[0];
        wI:
        S2:
        if (!(!empty($EU) && isset($sF[$EU][0]) && !empty($sF[$EU][0]))) {
            goto jf;
        }
        $Jg = $sF[$EU];
        if (!is_array($Jg)) {
            goto fW;
        }
        $Jg = $Jg[0];
        fW:
        jf:
        if (!empty($s0) && isset($sF[$s0]) && !empty($sF[$s0])) {
            goto sW;
        }
        $YB = array();
        goto rA;
        sW:
        $YB = $sF[$s0];
        rA:
        if (isset($zc["\145\x6e\x61\142\x6c\x65\x5f\x65\155\x61\151\x6c"]) && $zc["\x65\156\141\142\154\145\x5f\145\x6d\x61\x69\154"] == 0) {
            goto xV;
        }
        $sl = "\145\x6d\x61\x69\154";
        goto UL;
        xV:
        $sl = "\165\163\x65\162\156\141\155\145";
        UL:
        if (!(isset($qn) && !empty($qn))) {
            goto hM;
        }
        $rg = $qn . "\40";
        hM:
        if (!(isset($Jg) && !empty($Jg))) {
            goto wr;
        }
        $rg = $rg . $Jg;
        wr:
        $KU = Utilities_SAML::get_user_from_joomla($sl, $gu, $M_);
        $Ky = isset($UK) ? $UK : $BH;
        if ($KU) {
            goto SG;
        }
        $this->RegisterCurrentUser($sF, $Ky, $rg, $gu, $M_, $sl, $xH, $YB, $zc["\x75\x73\145\x72\x5f\160\162\x6f\x66\151\x6c\x65\137\x61\x74\x74\162\151\x62\165\164\x65\163"]);
        goto k6;
        SG:
        if (!$KU->block) {
            goto iq;
        }
        JFactory::getApplication()->enqueueMessage("\116\157\x74\40\x41\154\x6c\x6f\167\x65\144\40\164\157\40\154\157\147\x69\x6e\x20\141\163\x6b\40\x41\x64\x6d\x69\x6e\x20\164\157\x20\165\x6e\x62\154\157\x63\153", "\145\162\x72\x6f\162");
        $xH->redirect(URI::root());
        goto R0;
        iq:
        $this->loginCurrentUser($KU, $sF, $Ky, $rg, $gu, $M_, $sl, $xH, $YB, $fP, $zc["\x75\x73\145\162\x5f\x70\162\157\x66\151\x6c\x65\137\x61\164\x74\162\151\x62\165\164\145\x73"]);
        R0:
        k6:
    }
    function show_error_message($kD, $UK)
    {
        if ($UK == "\x74\145\x73\x74\126\141\154\151\x64\x61\x74\x65") {
            goto dy;
        }
        if ($kD == "\122\145\161\165\x65\163\x74\x44\145\156\151\x65\x64") {
            goto Qy;
        }
        echo "\127\145\40\143\157\165\x6c\144\x20\156\157\x74\x20\x73\x69\147\x6e\40\171\x6f\165\x20\151\x6e\x2e\x20\120\154\145\x61\163\145\40\x63\157\x6e\164\141\x63\164\x20\171\157\x75\x72\x20\x41\x64\x6d\x69\156\x69\x73\164\x72\x61\x74\157\162\x2e";
        exit;
        goto Ke;
        Qy:
        echo "\131\x6f\165\x20\x61\x72\145\x20\x6e\x6f\x74\x20\141\154\x6c\157\x77\145\144\40\x74\x6f\x20\x6c\157\147\151\156\x20\151\156\x74\x6f\x20\164\150\x65\40\163\151\164\x65\x2e\x20\x50\154\145\141\x73\x65\x20\x63\x6f\x6e\164\x61\143\164\x20\171\x6f\165\x72\x20\x41\x64\155\151\x6e\151\x73\x74\x72\x61\x74\157\162\x2e";
        exit;
        Ke:
        goto KG;
        dy:
        echo "\74\x6c\x69\156\153\x20\x72\x65\x6c\x3d\42\163\164\x79\154\145\x73\x68\x65\145\x74\42\40\x74\x79\160\145\75\42\x74\145\170\x74\x2f\143\163\163\42\40\150\162\x65\146\x3d\42" . URI::root() . "\x61\x64\155\x69\x6e\151\163\164\162\141\x74\157\x72\x2f\x63\x6f\155\x70\x6f\x6e\145\x6e\x74\x73\57\143\x6f\155\137\x6d\x69\156\x69\x6f\162\141\156\x67\145\137\x73\x61\155\154\x2f\x61\163\x73\x65\164\163\57\143\x73\163\x2f\155\157\137\x73\141\x6d\154\x5f\163\x74\171\x6c\145\x5f\x73\x68\145\145\164\56\143\163\163\x22\x2f\76\xa\40\x20\x20\x20\40\40\40\40\x20\40\x20\x20\x20\x20\x20\x20\x3c\x64\x69\x76\x20\143\x6c\x61\163\x73\x3d\42\x6d\x6f\137\x73\141\155\x6c\137\146\x6f\156\x74\x22\x3e";
        echo "\x3c\x64\x69\166\x20\x63\x6c\x61\x73\163\x3d\x22\155\x6f\x5f\x73\x61\155\154\137\x65\x72\162\x6f\162\137\x6d\145\163\163\x61\147\x65\x22\x3e\x20\105\122\122\x4f\122\x3c\57\x64\151\x76\x3e\xa\x20\x20\40\40\x20\x20\x20\x20\x20\x20\x20\x20\74\144\151\166\40\x63\154\141\163\x73\75\x22\x6d\157\x5f\x73\141\x6d\154\x5f\144\x75\160\x6c\x69\143\x61\x74\x65\137\145\162\162\x6f\x72\137\155\x65\163\163\141\x67\145\x22\76\x3c\x70\x3e\74\x73\x74\x72\157\156\147\x3e\x45\162\x72\x6f\162\x3a\x20\x3c\57\163\164\x72\x6f\x6e\x67\x3e\40\111\x6e\x76\x61\154\151\x64\x20\x53\101\115\114\x20\122\145\163\x70\157\156\163\145\40\x53\164\141\164\165\x73\56\x3c\57\160\76\xa\40\40\40\x20\40\x20\x20\40\x20\x20\x20\x20\74\x70\76\x3c\x73\164\162\157\156\147\76\103\141\165\163\x65\x73\74\x2f\x73\x74\162\x6f\156\x67\76\72\x20\x49\144\145\x6e\x74\x69\x74\171\40\120\x72\157\166\151\144\x65\162\x20\x68\x61\x73\x20\163\145\156\164\40\x27" . $kD . "\47\x20\163\x74\141\x74\165\163\x20\x63\x6f\144\145\40\151\156\40\x53\x41\x4d\114\x20\x52\x65\163\160\157\x6e\163\x65\56\x20\74\57\160\76\12\x20\x20\40\x20\x20\x20\x20\40\40\x20\40\40\40\x20\x20\40\x20\x20\40\40\x20\x20\x20\x20\40\40\40\40\74\160\x3e\x3c\x73\x74\x72\x6f\x6e\x67\x3e\x52\145\x61\163\157\156\74\x2f\x73\x74\x72\157\156\x67\76\x3a\40" . $this->get_status_message($kD) . "\x3c\x2f\x70\x3e\x3c\142\x72\x3e\12\x20\40\40\40\40\40\40\40\40\40\40\x20\74\57\144\151\x76\76\12\x20\40\40\x20\x20\40\x20\x20\x20\x20\x20\40\x3c\x69\156\x70\165\x74\40\x63\x6c\x61\x73\x73\75\42\x6d\x6f\x5f\143\x6c\157\x73\x65\x5f\x62\x74\156\42\40\164\171\160\145\x3d\42\142\165\164\164\157\x6e\x22\40\x76\x61\x6c\x75\x65\x3d\x22\104\x6f\156\145\x22\x20\157\x6e\103\x6c\x69\143\x6b\75\x22\163\x65\154\x66\56\x63\x6c\x6f\x73\x65\50\51\x3b\x22\x3e\74\57\x64\151\166\x3e";
        exit;
        KG:
    }
    function get_status_message($kD)
    {
        switch ($kD) {
            case "\122\x65\161\x75\x65\x73\x74\x44\145\156\x69\x65\x64":
                return "\x59\157\165\x20\141\162\145\40\156\x6f\x74\40\x61\x6c\154\x6f\x77\x65\x64\40\164\157\x20\x6c\x6f\x67\x69\156\40\x69\156\x74\157\40\x74\x68\x65\x20\x73\x69\164\145\56\40\120\x6c\145\141\163\145\x20\143\157\x6e\x74\141\x63\164\40\x79\x6f\x75\x72\x20\101\x64\x6d\151\156\151\x73\164\x72\x61\x74\x6f\x72\56";
                goto rE;
            case "\122\145\161\x75\x65\163\x74\x65\162":
                return "\x54\150\145\x20\x72\x65\x71\x75\x65\163\x74\40\143\x6f\165\x6c\144\40\156\157\x74\40\142\x65\x20\160\x65\x72\x66\x6f\x72\155\145\144\x20\144\165\x65\x20\164\157\40\141\x6e\40\145\x72\x72\x6f\x72\40\157\156\40\164\150\x65\40\160\141\162\164\x20\x6f\146\40\x74\150\145\40\162\145\x71\x75\145\x73\x74\145\x72\x2e";
                goto rE;
            case "\122\145\x73\x70\x6f\x6e\144\x65\162":
                return "\x54\x68\x65\x20\x72\145\x71\165\145\163\164\x20\143\x6f\x75\154\x64\x20\156\157\164\40\x62\145\40\x70\x65\162\x66\157\x72\155\145\144\x20\x64\165\145\40\164\x6f\x20\141\x6e\40\x65\x72\x72\157\x72\40\x6f\x6e\x20\164\150\145\x20\160\141\162\x74\40\157\x66\40\164\150\x65\x20\123\x41\x4d\x4c\40\x72\x65\x73\160\157\156\144\x65\x72\x20\x6f\162\x20\x53\101\x4d\x4c\40\141\x75\x74\150\x6f\x72\151\164\171\56";
                goto rE;
            case "\126\145\x72\x73\151\157\156\x4d\151\x73\x6d\x61\x74\143\150":
                return "\x54\150\x65\x20\123\x41\115\114\x20\x72\145\163\160\157\156\144\145\162\40\143\x6f\165\154\x64\x20\156\x6f\x74\40\x70\162\157\x63\145\x73\x73\x20\x74\150\x65\x20\x72\145\x71\165\145\163\x74\40\x62\145\143\x61\165\163\145\40\164\150\145\x20\x76\145\x72\x73\x69\157\156\40\157\146\x20\164\x68\145\x20\x72\x65\x71\x75\x65\x73\164\40\x6d\x65\x73\x73\x61\x67\145\40\167\x61\163\40\151\156\143\157\162\162\x65\143\x74\x2e";
                goto rE;
            default:
                return "\x55\x6e\153\156\157\x77\156";
        }
        pi:
        rE:
    }
    function loginCurrentUser($KU, $sF, $Ky, $rg, $gu, $M_, $sl, $xH, $YB, $fP, $qu)
    {
        $user = User::getInstance($KU->id);
        if (!($user->block == 1)) {
            goto oN;
        }
        $xH = Factory::getApplication();
        $xH->enqueueMessage("\x59\157\x75\40\141\x72\x65\x20\x6e\157\x74\x20\x61\154\x6c\x6f\x77\145\x64\40\164\157\40\154\x6f\x67\x69\x6e\x20\151\x6e\x74\x6f\40\x74\x68\145\x20\x73\x69\x74\x65\x2e\x20\x50\154\145\x61\163\145\40\143\157\156\x74\x61\143\164\40\x79\x6f\x75\162\x20\101\x64\155\151\x6e\x69\163\x74\x72\x61\x74\157\162\x2e", "\x65\x72\x72\157\x72");
        $xH->redirect(URI::root());
        oN:
        $OR = Utilities_SAML::__getDBValuesWOArray("\x23\137\137\x6d\151\x6e\151\157\x72\x61\x6e\x67\x65\137\x73\x61\155\x6c\137\x72\x6f\154\x65\x5f\155\141\160\160\x69\x6e\x67");
        $e6 = Utilities_SAML::__getDBValuesWOArray("\43\x5f\x5f\155\x69\156\151\x6f\162\x61\x6e\x67\145\x5f\x73\x61\x6d\x6c\137\x63\157\x6e\146\151\x67");
        $Gl = Utilities_SAML::__getDBValuesWOArray("\43\137\137\155\151\156\x69\x6f\x72\141\x6e\147\145\x5f\x73\141\x6d\154\137\143\x75\x73\x74\157\x6d\145\x72\x5f\144\x65\x74\x61\151\x6c\x73");
        $ER = $OR["\x75\x70\144\141\164\x65\x5f\145\170\x69\163\x74\151\156\x67\x5f\x75\163\145\x72\x73\137\162\157\154\x65\x5f\167\151\x74\x68\x6f\165\x74\x5f\x72\145\x6d\157\x76\x69\x6e\147\x5f\x63\165\162\x72\165\156\x74"];
        $uY = isset($e6["\145\156\141\x62\x6c\x65\x5f\x6d\x61\156\141\147\x65\x72\137\x6c\157\147\x69\x6e"]) ? $e6["\145\x6e\141\x62\x6c\x65\x5f\x6d\141\x6e\141\x67\x65\162\x5f\154\x6f\x67\151\x6e"] : 0;
        $Bk = isset($OR["\x64\x69\x73\141\142\x6c\x65\x5f\x65\x78\151\x73\x74\151\156\147\137\x75\163\x65\162\163\x5f\162\157\154\145\x5f\x75\160\x64\141\x74\145"]) ? $OR["\x64\151\163\141\x62\154\x65\x5f\145\x78\x69\163\164\151\156\x67\137\165\163\x65\162\163\137\x72\157\154\145\137\165\x70\144\x61\164\145"] : 0;
        $i_ = $Gl["\164\162\151\163\164\163"];
        if (!($Bk == 0)) {
            goto UQ;
        }
        $dK = isset($OR["\x6d\x61\x70\x70\151\156\147\x5f\166\x61\154\165\145\x5f\144\145\146\141\165\154\x74"]) ? $OR["\x6d\141\160\x70\x69\x6e\147\137\166\141\x6c\165\145\137\x64\x65\146\141\x75\154\x74"] : 2;
        $E3 = isset($OR["\162\157\154\145\x5f\x6d\x61\x70\x70\151\156\147\137\x6b\145\171\137\x76\141\x6c\x75\x65"]) ? json_decode($OR["\162\x6f\x6c\145\x5f\155\x61\160\x70\151\156\x67\x5f\x6b\145\171\137\x76\x61\x6c\x75\x65"]) : array();
        $rU = isset($OR["\x65\156\141\142\x6c\145\x5f\163\141\x6d\x6c\137\162\x6f\x6c\145\x5f\x6d\x61\x70\x70\x69\156\x67"]) ? $OR["\145\x6e\x61\142\x6c\145\x5f\x73\141\x6d\154\x5f\x72\x6f\154\x65\x5f\155\x61\160\x70\x69\156\147"] : 0;
        jimport("\x6a\x6f\x6f\x6d\154\141\x2e\x75\163\145\x72\x2e\150\145\154\x70\145\162");
        if (!($rU == 1)) {
            goto fM;
        }
        $n3 = Utilities_SAML::get_mapped_groups($E3, $YB);
        $this->addOrRemoveUserFromGroup($n3, $dK, $user, $ER);
        fM:
        UQ:
        $rz = Mo_saml_Local_Util::decrypt($i_);
        if (!$rz) {
            goto YV;
        }
        $KW = Utilities_SAML::gt_lk_trl();
        $QL = 0;
        if (!$KW["\114\151\x63\x65\156\163\x65\x45\170\160\x69\x72\145\144"]) {
            goto dX;
        }
        Utilities_SAML::rmvextnsns();
        $I5 = Utilities_SAML::get_message_and_cause($KW["\x4c\151\x63\x65\156\163\145\105\x78\x70\x69\162\145\144"], $QL);
        Utilities_SAML::show_error_messages($I5["\155\163\147"], $I5["\x63\141\165\x73\x65"]);
        dX:
        YV:
        if ($fP) {
            goto ah;
        }
        Utilities_SAML::updateCurrentUserName($user->id, $rg);
        $this->updateUserProfileAttributes($user->id, $sF, $qu);
        ah:
        $Bx = Factory::getSession();
        if (strpos($Ky, "\x61\x64\x6d\151\x6e\x69\x73\x74\162\141\x74\x6f\x72")) {
            goto IG;
        }
        $Bx->set("\165\x73\145\x72", $user);
        $Bx->set("\115\x4f\x5f\123\x41\x4d\114\x5f\116\101\x4d\105\111\104", $sF["\x41\123\x53\105\x52\124\111\x4f\116\x5f\x4e\x41\115\x45\x5f\111\x44"]);
        $Bx->set("\x4d\x4f\x5f\x53\101\115\x4c\137\x53\105\x53\123\111\117\116\x5f\111\x4e\104\105\x58", $sF["\101\123\123\105\122\x54\111\x4f\x4e\x5f\123\105\x53\x53\x49\x4f\x4e\x5f\x49\116\x44\105\x58"]);
        IG:
        $xH->checkSession();
        $xL = $Bx->getId();
        Utilities_SAML::updateUsernameToSessionId($user->id, $user->username, $xL);
        if (!$rz) {
            goto ZJ;
        }
        $KW = Utilities_SAML::gt_lk_trl();
        $QL = 0;
        if (!($KW["\116\157\157\146\x55\x73\145\162\163"] <= $Gl["\x75\163\x72\154\155\164"])) {
            goto Sh;
        }
        Utilities_SAML::rmvextnsns();
        $QL = 1;
        $I5 = Utilities_SAML::get_message_and_cause($KW["\114\x69\x63\x65\156\x73\x65\x45\170\x70\151\x72\x65\144"], $QL);
        Utilities_SAML::show_error_messages($I5["\x6d\163\147"], $I5["\143\x61\x75\163\x65"]);
        Sh:
        ZJ:
        $user->setLastVisit();
        $be = Utilities_SAML::IsUserSuperUser($user);
        $mh = Utilities_SAML::IsUserManager($user);
        $Ky = Mo_saml_Local_Util::check_special_character_in_url($Ky);
        $lZ = isset($_COOKIE["\x69\156\x69\164\137\162\x65\x71\x75\x65\x73\164\137\165\162\x69\x5f\162\x65\154\141\x79\x5f\x73\x74\x61\x74\145"]) ? $_COOKIE["\151\156\x69\164\x5f\x72\145\x71\x75\x65\163\x74\137\165\162\x69\137\x72\x65\x6c\x61\171\x5f\163\x74\x61\164\145"] : '';
        $_SESSION["\162\157\x6c\x65\137\x62\x61\163\x65\144\x5f\x72\145\x64\151\x72\145\143\164\x69\x6f\156\x5f\163\x65\x73\163\151\x6f\156"] = "\163\x73\x6f\x5f\165\163\145\162\x5f\x72\145\147\151\x73\164\x65\162\145\x64";
        $_SESSION["\x73\x73\157\137\151\156\151\x74\151\x61\x74\x65\144\137\x75\x72\151"] = $Ky;
        $A1 = Utilities_SAML::isLoginRportAddonEnable();
        if (!$A1) {
            goto jx;
        }
        $IF = "\123\123\x4f\40\125\x73\145\162";
        commonUtilities::createLogs($user->username, $IF);
        jx:
        $VG = JPATH_BASE . DIRECTORY_SEPARATOR . "\154\151\142\162\x61\162\x69\x65\x73" . DIRECTORY_SEPARATOR . "\155\x69\x6e\x69\x6f\162\141\x6e\147\x65\x63\x6f\x6d\155\165\156\151\x74\171\142\x75\x69\154\144\x65\x72" . DIRECTORY_SEPARATOR . "\x75\164\x69\154\x69\x74\171" . DIRECTORY_SEPARATOR . "\103\142\125\164\151\154\x69\x74\x69\145\163\56\x70\x68\160";
        if (!file_exists($VG)) {
            goto UP;
        }
        jimport("\155\x69\x6e\x69\157\162\x61\x6e\147\145\143\157\155\x6d\165\156\x69\164\x79\x62\x75\x69\154\x64\145\162\56\165\164\x69\154\151\x74\x79\x2e\x43\142\x55\164\x69\x6c\x69\x74\x69\145\163");
        $kM = CbUtilities::checkAndUpdateCBAttributes($user->id, $sF);
        if (!($kM == "\x46\101\111\114\105\104\x5f\103\102")) {
            goto eJ;
        }
        $Ie = "\x49\164\x20\141\x70\160\145\x61\162\163\40\164\150\x61\x74\40\x74\x68\x65\40\x63\x6f\x6d\x70\162\157\146\151\x6c\145\x72\40\x74\x61\x62\x6c\x65\x20\x69\163\40\x6d\x69\x73\163\x69\x6e\147\x20\x66\x72\157\155\40\x79\x6f\x75\162\x20\144\x61\x74\x61\x62\141\x73\145\56\40\x54\x68\145\x20\141\164\x74\x72\151\142\x75\x74\145\x73\x20\x63\157\x75\154\144\40\x6e\x6f\164\40\142\145\x20\155\141\x70\x70\145\x64\56";
        $xH = Factory::getApplication("\x73\x69\164\145");
        $xH->enqueueMessage($Ie, "\167\141\x72\156\x69\x6e\x67");
        eJ:
        UP:
        if ($be || $mh && $uY) {
            goto A8;
        }
        if ($uY) {
            goto bd;
        }
        $xH->redirect($Ky);
        goto BI;
        bd:
        if (strpos($Ky, "\141\144\x6d\151\156\x69\163\164\162\x61\x74\x6f\x72") || strpos($lZ, "\x61\x64\x6d\x69\156\151\163\164\x72\141\164\x6f\162")) {
            goto l9;
        }
        $xH->redirect($Ky);
        goto AW;
        l9:
        if (!(!$be || !$mh)) {
            goto ne;
        }
        Utilities_SAML::show_error_messages("\131\157\x75\x20\141\162\145\40\156\x6f\x74\40\141\x6c\154\157\x77\x65\144\40\x74\157\40\154\x6f\x67\151\156\x20\x69\156\164\x6f\x20\x62\141\143\x6b\145\156\144", "\131\157\165\x20\144\157\40\156\x6f\x74\x20\150\141\x76\x65\x20\x61\143\143\x65\x73\x73\x20\164\x6f\40\142\141\143\153\145\x6e\x64");
        exit;
        ne:
        AW:
        BI:
        goto mM;
        A8:
        if (strpos($Ky, "\x61\144\x6d\151\x6e\151\163\164\x72\141\164\157\x72") || strpos($lZ, "\141\x64\x6d\151\156\151\x73\x74\x72\141\164\157\162")) {
            goto DT;
        }
        $xH->redirect($Ky);
        goto ea;
        DT:
        $Bx->set("\115\x4f\137\123\x41\115\x4c\137\116\x41\115\105\x49\104", $sF["\x41\123\x53\x45\x52\124\111\117\116\x5f\116\101\x4d\105\137\111\x44"]);
        $this->loginIntoAdminDashboardIfEnabled($Ky, $user, $Bx, $xH, true);
        ea:
        mM:
    }
    function addOrRemoveUserFromGroup($n3, $dK, $user, $ER)
    {
        if (empty($n3)) {
            goto Ha;
        }
        $JQ = 1;
        foreach ($n3 as $EN) {
            UserHelper::addUserToGroup($user->id, $EN);
            if (!$JQ) {
                goto EI;
            }
            if (!($ER == 0)) {
                goto VU;
            }
            foreach ($user->groups as $MA) {
                if (!($MA != $EN)) {
                    goto ma;
                }
                UserHelper::removeUserFromGroup($user->id, $MA);
                ma:
                Rx:
            }
            vl:
            $JQ = 0;
            VU:
            EI:
            wS:
        }
        ra:
        goto So;
        Ha:
        UserHelper::addUserToGroup($user->id, $dK);
        if (!($ER == 0)) {
            goto de;
        }
        foreach ($user->groups as $MA) {
            if (!($MA != $dK)) {
                goto rd;
            }
            UserHelper::removeUserFromGroup($user->id, $MA);
            rd:
            l8:
        }
        ZU:
        de:
        So:
    }
    function updateUserProfileAttributes($il, $sF, $qu)
    {
        $pl = Utilities_SAML::get_user_profile_data($sF, $qu);
        $bZ = array();
        $bZ = Utilities_SAML::get_user_profile_data_from_table($il);
        if (!(isset($pl) && !empty($pl))) {
            goto aX;
        }
        $uq = Utilities_SAML::selectMaxOrdering($il);
        $G6 = Factory::getDbo();
        foreach ($pl as $fc) {
            $eH = false;
            if (isset($fc["\151\163\137\x63\x75\x73\x74\x6f\155"]) && $fc["\x69\163\137\143\x75\x73\x74\157\155"]) {
                goto lQ;
            }
            $xC = $fc["\x70\162\157\x66\x69\x6c\x65\x5f\x6b\145\171"];
            if (!(strpos($xC, "\x2e") !== false && !in_array($xC, ["\141\x64\144\x72\145\x73\x73\61", "\141\x64\x64\x72\x65\163\163\x32", "\143\151\164\x79", "\162\x65\147\x69\x6f\156", "\143\x6f\x75\156\x74\162\171", "\x70\157\163\164\141\x6c\137\x63\157\144\x65", "\160\150\157\156\x65", "\x77\145\x62\163\x69\x74\x65", "\146\x61\x76\x6f\x72\x69\x74\145\142\157\x6f\x6b", "\141\x62\157\x75\164\x6d\145", "\x64\x6f\x62"]))) {
                goto aF;
            }
            $eH = true;
            aF:
            goto fX;
            lQ:
            $eH = true;
            fX:
            if ($eH) {
                goto hG;
            }
            $w2 = "\160\162\157\x66\x69\154\x65\56" . strtolower($fc["\x70\162\x6f\146\x69\x6c\145\137\x6b\145\x79"]);
            $Uo = $fc["\x70\x72\x6f\x66\x69\154\x65\x5f\166\x61\154\165\x65"];
            goto o2;
            hG:
            $w2 = $fc["\x70\162\157\x66\151\x6c\x65\x5f\x6b\145\171"];
            $Uo = json_encode($fc["\160\x72\157\x66\x69\x6c\145\137\166\141\154\x75\145"]);
            o2:
            if (in_array($w2, $bZ)) {
                goto D0;
            }
            $PM = $G6->getQuery(true);
            $IG = array("\x75\x73\x65\162\x5f\151\x64", "\160\162\157\146\x69\x6c\145\x5f\x6b\x65\171", "\x70\162\157\146\151\154\145\137\x76\x61\x6c\x75\x65", "\157\162\x64\145\162\x69\156\x67");
            $Me = array($G6->quote($il), $G6->quote($w2), $G6->quote($Uo), $G6->quote(++$uq));
            $PM->insert($G6->quoteName("\x23\x5f\137\x75\x73\145\x72\x5f\x70\x72\x6f\x66\x69\154\x65\163"))->columns($G6->quoteName($IG))->values(implode("\54", $Me));
            $G6->setQuery($PM);
            $G6->execute();
            goto FF;
            D0:
            $PM = $G6->getQuery(true);
            $Qk = array($G6->quoteName("\x70\162\x6f\146\151\x6c\145\137\166\141\154\x75\145") . "\x20\x3d\x20" . $G6->quote($Uo));
            $Sd = array($G6->quoteName("\x75\x73\x65\x72\137\x69\x64") . "\x20\75\x20" . $G6->quote($il), $G6->quoteName("\160\162\x6f\146\151\x6c\x65\x5f\x6b\x65\x79") . "\40\x3d\x20" . $G6->quote($w2));
            $PM->update($G6->quoteName("\x23\137\x5f\165\x73\x65\162\x5f\x70\x72\157\146\x69\x6c\x65\x73"))->set($Qk)->where($Sd);
            $G6->setQuery($PM);
            $G6->execute();
            FF:
            xg:
        }
        Uq:
        aX:
    }
    function loginIntoAdminDashboardIfEnabled($Ky, $user, $Bx, $xH, $vL)
    {
        $Gl = Utilities_SAML::__getDBValuesWOArray("\43\x5f\x5f\155\151\156\x69\x6f\162\x61\x6e\147\145\137\x73\141\x6d\154\137\143\165\163\x74\x6f\x6d\x65\162\x5f\144\x65\x74\141\x69\x6c\163");
        $zc = Utilities_SAML::__getDBValuesWOArray("\x23\x5f\x5f\x6d\151\x6e\151\x6f\162\141\156\x67\x65\137\163\x61\155\154\x5f\x63\x6f\156\x66\x69\x67");
        $Yb = $zc["\x65\156\141\142\154\x65\x5f\x61\x64\x6d\151\156\137\162\145\x64\151\x72\x65\x63\x74"];
        $Pz = $zc["\145\x6e\141\142\x6c\145\137\155\x61\156\x61\147\145\162\137\154\x6f\147\151\x6e"];
        $Hk = Utilities_SAML::IsUserManager($user);
        $aW = Utilities_SAML::IsUserSuperUser($user);
        if ($Yb && $aW || $Pz && $Hk) {
            goto th;
        }
        $xH->redirect($Ky);
        goto XY;
        th:
        $Gq = time();
        $Pu = $Gl["\x61\x70\151\x5f\153\145\x79"];
        $Mf = $Gq . "\x3a" . $Pu . "\x3a" . $user->username;
        $Tk = $Gl["\x63\165\x73\164\x6f\155\145\162\137\164\x6f\153\x65\156"];
        $Mf = AESEncryption::encrypt_data($Mf, $Tk);
        $Yd = $Gq + 30;
        $rh = setcookie("\155\157\163\x61\155\154\x72\x65\x64\x69\x72\145\143\x74", $Mf, $Yd, "\x2f");
        $sA = $Bx->get("\x4d\117\x5f\123\x41\115\x4c\x5f\116\x41\x4d\x45\x49\x44");
        $cb = $Bx->set("\115\117\137\x53\x41\115\x4c\137\123\x45\x53\123\x49\117\116\137\x49\x4e\104\105\x58");
        $Mf = $cb . "\72" . $sA;
        $Mf = AESEncryption::encrypt_data($Mf, $Tk);
        $rh = setcookie("\x5f\155\x6f\163\x65\163\163\x69\x6f\156", $Mf, $Yd, "\57");
        $Ky = Mo_saml_Local_Util::check_special_character_in_url($Ky);
        if (!empty($Ky)) {
            goto NS;
        }
        $ky = URI::base();
        $dT = $ky . "\x61\x64\155\x69\156\151\x73\x74\x72\141\x74\157\x72";
        goto Eh;
        NS:
        $dT = $Ky;
        Eh:
        $xH->redirect($dT);
        XY:
    }
    function RegisterCurrentUser($sF, $Ky, $rg, $gu, $M_, $sl, $xH, $YB, $qu)
    {
        $zc = Utilities_SAML::__getDBValuesWOArray("\43\137\137\x6d\151\x6e\151\x6f\x72\x61\156\x67\145\137\x73\141\155\x6c\137\x63\x75\163\x74\x6f\x6d\x65\162\137\x64\x65\164\141\x69\154\163");
        $VG = JPATH_BASE . DIRECTORY_SEPARATOR . "\x6c\x69\142\x72\x61\162\151\x65\163" . DIRECTORY_SEPARATOR . "\155\x69\156\x69\x6f\x72\x61\156\x67\x65\143\x6f\x6d\x6d\x75\156\x69\164\171\142\165\x69\154\144\145\162" . DIRECTORY_SEPARATOR . "\x75\x74\x69\x6c\x69\164\x79" . DIRECTORY_SEPARATOR . "\103\142\125\x74\151\x6c\x69\164\151\x65\x73\x2e\x70\150\x70";
        $Tr = 0;
        if (!file_exists($VG)) {
            goto e5;
        }
        jimport("\155\151\156\x69\157\x72\x61\156\x67\x65\x63\x6f\x6d\155\165\x6e\x69\164\171\x62\165\x69\x6c\x64\x65\162\x2e\165\164\x69\154\x69\164\171\56\103\142\125\x74\151\x6c\x69\164\x69\x65\x73");
        $Tr = CbUtilities::checkAndMapCBAttributes();
        e5:
        $OR = Utilities_SAML::__getDBValuesWOArray("\x23\x5f\x5f\155\x69\x6e\x69\x6f\x72\141\x6e\147\145\x5f\163\x61\x6d\x6c\x5f\x72\157\154\x65\x5f\x6d\x61\x70\x70\x69\x6e\147");
        $e6 = Utilities_SAML::__getDBValuesWOArray("\43\137\x5f\x6d\151\x6e\x69\x6f\x72\141\x6e\147\145\137\x73\141\x6d\154\x5f\143\x6f\156\x66\x69\x67");
        $dK = isset($OR["\x6d\x61\x70\160\x69\x6e\x67\x5f\x76\x61\x6c\x75\x65\x5f\x64\145\x66\141\x75\154\x74"]) ? $OR["\155\x61\160\x70\151\x6e\x67\137\166\141\154\165\x65\x5f\x64\145\146\x61\165\x6c\x74"] : 2;
        $El = isset($OR["\x64\x69\163\x61\142\x6c\145\x5f\x63\x72\145\x61\164\145\137\165\163\x65\x72\x73"]) ? $OR["\x64\x69\x73\141\x62\x6c\145\x5f\143\x72\145\141\x74\145\x5f\x75\x73\x65\x72\163"] : 0;
        $E3 = isset($OR["\162\x6f\154\x65\137\155\x61\x70\x70\x69\156\147\137\x6b\x65\x79\137\x76\141\x6c\165\x65"]) ? json_decode($OR["\162\x6f\154\x65\137\x6d\141\x70\160\151\x6e\147\137\153\x65\171\x5f\x76\141\154\x75\145"]) : array();
        $rU = isset($OR["\145\156\141\x62\154\x65\137\163\141\x6d\154\x5f\162\157\x6c\145\x5f\x6d\x61\160\x70\151\156\x67"]) ? $OR["\x65\x6e\x61\x62\x6c\145\x5f\163\141\x6d\x6c\137\x72\x6f\154\x65\x5f\155\141\x70\160\x69\x6e\147"] : 0;
        $YE = $zc["\164\x72\151\163\x74\x73"];
        $cI = isset($e6["\x65\x6d\141\151\154\x5f\145\162\x72\157\x72"]) ? $e6["\x65\155\141\x69\x6c\x5f\x65\162\162\x6f\x72"] : '';
        $uY = isset($e6["\x65\156\141\x62\154\145\137\155\x61\156\141\x67\145\162\x5f\154\157\x67\x69\x6e"]) ? $e6["\145\x6e\x61\x62\154\145\x5f\x6d\x61\156\141\147\145\162\137\154\x6f\147\x69\x6e"] : 0;
        $i2 = isset($e6["\x65\156\141\142\154\x65\x5f\144\157\x5f\156\x6f\x74\137\141\165\x74\x6f\x5f\143\162\145\141\x74\145\x5f\165\163\145\162\163"]) ? $e6["\x65\x6e\141\142\154\x65\x5f\x64\157\137\x6e\x6f\164\x5f\141\165\164\157\x5f\x63\162\x65\141\164\x65\137\165\163\x65\x72\163"] : 0;
        $YE = Mo_saml_Local_Util::decrypt($YE);
        if (!$i2) {
            goto VG;
        }
        Utilities_SAML::showErrorMessage("\127\x65\40\x63\157\165\x6c\x64\40\x6e\x6f\x74\x20\163\x69\x67\x6e\x20\171\x6f\165\x20\151\156\56\x20\120\154\145\141\x73\145\40\x63\x6f\x6e\x74\141\x63\x74\x20\x79\157\x75\162\40\x41\144\x6d\151\x6e\151\x73\x74\162\x61\164\157\162\56", "\116\x65\167\40\x55\x73\x65\x72\x73\40\141\162\145\x20\x6e\x6f\x74\40\141\154\154\x6f\167\x65\x64\40\x74\157\40\154\157\147\x20\151\x6e\164\x6f\x20\164\x68\145\x20\x77\145\x62\x73\151\164\145\40\141\164\40\x74\150\x69\163\40\x70\157\151\x6e\164\x2e");
        VG:
        $pZ["\156\141\x6d\x65"] = isset($rg) && !empty($rg) ? $rg : $gu;
        $pZ["\165\163\145\x72\156\141\x6d\145"] = $gu;
        $pZ["\145\x6d\x61\151\154"] = $pZ["\145\155\x61\x69\154\x31"] = $pZ["\x65\x6d\x61\151\154\x32"] = PunycodeHelper::emailToPunycode($M_);
        $pZ["\x70\141\163\x73\x77\157\x72\144"] = $pZ["\160\x61\163\x73\x77\x6f\162\x64\61"] = $pZ["\x70\x61\x73\x73\167\157\162\x64\x32"] = UserHelper::genRandomPassword();
        $pZ["\x61\x63\x74\x69\166\x61\164\x69\x6f\156"] = "\60";
        $pZ["\142\x6c\157\143\x6b"] = "\60";
        $pZ["\143\150\x65\143\153\x65\x5f\x64\141\164\145\137\141\156\x64\137\x74\x69\x6d\x65"] = "\x30\60\60\x30\x2d\x30\x30\x2d\x30\60\40\x30\60\x3a\x30\x30\72\60\60";
        if ($rU == 1) {
            goto ad;
        }
        $pZ["\x67\162\157\165\160\163"][] = "\x32";
        goto EF;
        ad:
        $n3 = Utilities_SAML::get_mapped_groups($E3, $YB);
        if (empty($n3)) {
            goto Mb;
        }
        foreach ($n3 as $EN) {
            $pZ["\147\162\x6f\x75\160\x73"][] = $EN;
            RH:
        }
        Cq:
        goto bC;
        Mb:
        if (!($El == 1)) {
            goto UX;
        }
        Utilities_SAML::showErrorMessage("\x57\145\x20\143\157\x75\154\x64\40\156\157\164\x20\x73\151\147\x6e\40\171\157\x75\40\x69\x6e\56\40\x50\154\x65\x61\x73\x65\x20\143\x6f\x6e\x74\141\x63\x74\x20\171\157\165\162\x20\x41\144\x6d\151\x6e\151\x73\x74\x72\x61\x74\157\162\56", "\x4e\x65\167\40\125\163\145\162\x73\40\141\162\145\x20\156\157\x74\x20\141\x6c\154\x6f\x77\145\144\40\x74\157\40\154\x6f\x67\x20\x69\x6e\164\x6f\x20\x74\150\x65\40\x77\145\x62\163\151\164\x65\40\141\x74\40\x74\150\x69\x73\40\x70\x6f\151\x6e\164\56");
        UX:
        $pZ["\x67\x72\157\165\x70\x73"][] = $dK;
        bC:
        EF:
        if (!$YE) {
            goto cj;
        }
        $KW = Utilities_SAML::gt_lk_trl();
        $QL = 0;
        if (!$KW["\x4c\151\x63\x65\x6e\163\x65\105\170\x70\151\x72\x65\x64"]) {
            goto QO;
        }
        Utilities_SAML::rmvextnsns();
        $I5 = Utilities_SAML::get_message_and_cause($KW["\x4c\151\x63\145\x6e\163\145\105\x78\x70\x69\162\x65\144"], $QL);
        Utilities_SAML::show_error_messages($I5["\155\163\147"], $I5["\143\x61\x75\163\x65"]);
        QO:
        cj:
        jimport("\x6a\157\157\155\154\141\56\141\x70\x70\x6c\151\x63\141\x74\151\157\x6e\56\x63\x6f\155\x70\157\156\x65\x6e\164\x2e\x6d\157\x64\145\x6c");
        if (defined("\112\120\x41\124\110\x5f\x43\x4f\115\x50\117\116\105\116\x54")) {
            goto iW;
        }
        define("\112\120\101\x54\x48\x5f\103\x4f\115\x50\x4f\x4e\x45\116\124", JPATH_BASE . "\x2f\143\157\155\160\157\156\145\x6e\164\163\57");
        iW:
        if (!($YE == true)) {
            goto nL;
        }
        $KW = Utilities_SAML::gt_lk_trl();
        $QL = 0;
        if (!($KW["\x4e\x6f\x6f\146\x55\x73\145\162\163"] <= $zc["\x75\163\162\154\155\x74"])) {
            goto HC;
        }
        Utilities_SAML::rmvextnsns();
        $QL = 1;
        Utilities_SAML::get_message_and_cause($KW["\114\151\x63\145\156\x73\145\x45\170\x70\151\162\145\x64"], $QL);
        Utilities_SAML::show_error_messages($I5["\155\163\x67"], $I5["\143\141\x75\x73\x65"]);
        HC:
        nL:
        $user = new User();
        if ($user->bind($pZ)) {
            goto bL;
        }
        Utilities_SAML::showErrorMessage("\x43\157\165\154\x64\x20\x6e\x6f\164\40\x62\x69\x6e\x64\40\144\141\x74\x61\56", $user->getError());
        bL:
        if (!$user->save()) {
            goto MG;
        }
        if (!$YE) {
            goto XO;
        }
        Utilities_SAML::addUser($zc["\x75\x73\162\154\x6d\164"]);
        XO:
        goto zV;
        MG:
        if (empty($cI)) {
            goto WT;
        }
        Utilities_SAML::showErrorMessage("\103\157\165\154\144\x20\x6e\157\164\40\163\141\166\145\x20\x75\163\145\x72\56", $cI);
        goto ha;
        WT:
        $cI = "\x43\x6f\x75\154\x64\40\x6e\x6f\164\40\163\141\166\145\x20\165\x73\x65\162\x2e\x20\120\157\x73\x73\x69\x62\x6c\x65\40\103\x61\165\x73\145\x20\72\x20" . $user->getError();
        Utilities_SAML::showErrorMessage("\x43\157\x75\154\x64\x20\x6e\x6f\164\x20\x73\141\x76\x65\40\165\x73\x65\162\56", $user->getError());
        ha:
        zV:
        $KU = Utilities_SAML::get_user_from_joomla($sl, $gu, $M_);
        if (!$KU) {
            goto s5;
        }
        $user = User::getInstance($KU->id);
        if (!$Tr) {
            goto YZ;
        }
        CbUtilities::mapAttributes($user, $sF);
        YZ:
        $this->updateUserProfileAttributes($user->id, $sF, $qu);
        $Bx = Factory::getSession();
        if (strpos($Ky, "\141\144\155\x69\156\151\x73\164\162\x61\x74\x6f\x72")) {
            goto wW;
        }
        $Bx->set("\x75\163\145\162", $user);
        $Bx->set("\x4d\117\137\x53\101\115\114\x5f\x4e\x41\115\x45\111\x44", $sF["\x41\x53\123\105\x52\x54\111\x4f\x4e\x5f\116\101\115\105\137\x49\104"]);
        $Bx->set("\115\117\137\x53\101\x4d\x4c\137\123\x45\x53\x53\111\117\x4e\137\x49\x4e\104\105\130", $sF["\x41\123\x53\105\122\x54\x49\x4f\x4e\137\x53\x45\123\123\111\x4f\x4e\x5f\111\116\x44\x45\x58"]);
        wW:
        $xH->checkSession();
        $xL = $Bx->getId();
        Utilities_SAML::updateUsernameToSessionId($user->id, $user->username, $xL);
        $user->setLastVisit();
        $be = Utilities_SAML::IsUserSuperUser($user);
        $mh = Utilities_SAML::IsUserManager($user);
        $Ky = Mo_saml_Local_Util::check_special_character_in_url($Ky);
        $lZ = isset($_COOKIE["\151\x6e\x69\164\137\x72\x65\161\165\145\163\x74\x5f\165\x72\x69\137\x72\145\154\141\171\x5f\163\x74\x61\x74\x65"]) ? $_COOKIE["\x69\x6e\x69\x74\x5f\162\x65\x71\x75\x65\x73\164\x5f\x75\x72\151\x5f\x72\x65\154\141\x79\137\163\164\141\x74\145"] : '';
        if (!(session_status() == PHP_SESSION_NONE)) {
            goto mZ;
        }
        session_start();
        mZ:
        $_SESSION["\x72\157\x6c\145\137\142\141\x73\145\x64\137\x72\x65\144\151\162\145\x63\164\151\157\x6e\x5f\163\x65\163\163\x69\157\x6e"] = "\x73\163\x6f\x5f\x75\163\x65\x72\x5f\x72\x65\147\151\x73\164\x65\162\x65\144";
        $_SESSION["\x73\163\157\137\x69\156\151\x74\x69\x61\164\x65\x64\137\x75\162\x69"] = $Ky;
        $A1 = Utilities_SAML::isLoginRportAddonEnable();
        if (!$A1) {
            goto a4;
        }
        $B8 = "\123\x53\117\40\125\x73\145\162";
        commonUtilities::createLogs($user->username, $B8);
        a4:
        if ($be || $mh && $uY) {
            goto Zb;
        }
        if ($uY) {
            goto S4;
        }
        $xH->redirect($Ky);
        goto F7;
        S4:
        if (strpos($Ky, "\x61\x64\x6d\151\x6e\151\163\x74\162\141\x74\x6f\x72") || strpos($lZ, "\141\144\x6d\x69\x6e\x69\x73\x74\x72\141\x74\157\162")) {
            goto mW;
        }
        $xH->redirect($Ky);
        goto U0;
        mW:
        if (!(!$be || !$mh)) {
            goto Ei;
        }
        Utilities_SAML::show_error_messages("\x59\x6f\x75\40\141\162\x65\40\x6e\157\x74\40\x61\154\x6c\157\x77\x65\144\x20\164\x6f\40\x6c\157\x67\x69\x6e\40\151\156\164\157\40\142\141\143\153\x65\x6e\144", "\x59\157\165\x20\x64\x6f\40\x6e\157\x74\x20\x68\141\x76\145\40\x61\143\x63\145\163\x73\40\x74\157\40\x62\141\x63\153\x65\156\144");
        exit;
        Ei:
        U0:
        F7:
        goto BF;
        Zb:
        if (strpos($Ky, "\141\144\x6d\151\156\151\163\164\x72\141\x74\157\162") || strpos($lZ, "\x61\x64\155\x69\x6e\151\x73\164\x72\x61\164\x6f\162")) {
            goto vL;
        }
        $xH->redirect($Ky);
        goto CY;
        vL:
        $Bx->set("\x4d\x4f\137\123\x41\115\114\137\x4e\x41\115\105\111\x44", $sF["\x41\123\123\105\122\x54\x49\117\116\x5f\116\x41\x4d\105\137\111\x44"]);
        $this->loginIntoAdminDashboardIfEnabled($Ky, $user, $Bx, $xH, true);
        CY:
        BF:
        s5:
    }
    function generateMetadata($zc, $cV = false)
    {
        $BH = '';
        $S9 = '';
        $PS = '';
        if (!isset($zc["\x73\160\137\142\141\163\145\x5f\x75\162\154"])) {
            goto p9;
        }
        $BH = $zc["\x73\160\137\142\x61\x73\145\137\x75\162\154"];
        $S9 = $zc["\163\160\137\145\156\x74\x69\164\x79\137\x69\x64"];
        $PS = $zc["\x6e\x61\x6d\x65\x5f\x69\144\137\146\157\x72\155\141\164"];
        p9:
        $Ar = $zc["\157\x72\147\x61\x6e\x69\x7a\141\164\151\x6f\x6e\137\x6e\141\155\145"];
        $C1 = $zc["\x6f\162\x67\141\x6e\x69\x7a\x61\164\x69\157\x6e\137\x64\151\x73\x70\x6c\141\x79\137\x6e\x61\155\145"];
        $W1 = $zc["\157\162\x67\141\156\151\172\x61\x74\151\157\x6e\137\x75\x72\x6c"];
        $Xa = $zc["\x74\145\x63\150\137\160\x65\162\x5f\x6e\x61\155\145"];
        $r0 = $zc["\x74\145\143\150\x5f\145\155\141\x69\x6c\x5f\141\x64\144"];
        $Ho = $zc["\x73\x75\x70\160\157\162\164\x5f\x70\145\162\x5f\x6e\x61\155\x65"];
        $ks = $zc["\163\165\x70\160\x6f\162\x74\137\x65\155\141\x69\154\137\x61\144\144"];
        $r8 = URI::root();
        if (!empty($BH)) {
            goto PF;
        }
        $BH = $r8;
        PF:
        if (!empty($S9)) {
            goto Pw;
        }
        $S9 = $r8 . "\160\154\x75\x67\151\156\x73\57\x61\165\x74\150\145\156\x74\x69\143\x61\x74\x69\157\x6e\57\x6d\x69\156\151\157\x72\141\156\x67\145\163\x61\155\x6c\x2f";
        Pw:
        $Nc = $BH . "\x3f\x6d\157\x72\145\161\165\x65\163\x74\x3d\141\x63\x73";
        $gQ = $BH . "\x69\x6e\144\x65\170\56\x70\x68\x70\77\157\160\164\151\157\156\75\143\157\x6d\x5f\x75\163\x65\162\x73\46\x61\x6d\160\73\x74\x61\x73\153\75\154\x6f\147\x6f\x75\x74";
        $zc = Utilities_SAML::__getDBValuesWOArray("\x23\x5f\x5f\x6d\x69\x6e\x69\x6f\162\141\x6e\147\145\x5f\x73\141\155\154\137\143\157\156\x66\151\x67");
        $TD = JPATH_BASE . DIRECTORY_SEPARATOR . "\x70\x6c\165\147\151\156\163" . DIRECTORY_SEPARATOR . "\141\x75\x74\x68\145\156\x74\x69\143\141\x74\x69\157\x6e" . DIRECTORY_SEPARATOR . "\x6d\151\156\x69\157\x72\x61\156\147\x65\x73\x61\x6d\x6c" . DIRECTORY_SEPARATOR . "\163\141\x6d\154\62" . DIRECTORY_SEPARATOR . "\143\x65\162\164" . DIRECTORY_SEPARATOR . "\163\x70\55\x63\x65\x72\164\x69\146\151\143\141\x74\145\x2e\x63\162\164";
        $TD = file_get_contents($TD);
        $TD = Utilities_SAML::desanitize_certificate($TD);
        if ($cV) {
            goto Ri;
        }
        header("\103\x6f\156\164\145\x6e\x74\55\x54\x79\x70\145\x3a\40\x74\145\170\x74\x2f\170\155\154");
        goto Zs;
        Ri:
        header("\x43\x6f\x6e\164\145\x6e\164\x2d\104\x69\163\x70\x6f\163\151\164\x69\x6f\x6e\72\40\141\x74\x74\141\143\150\x6d\145\156\x74\73\40\x66\151\154\145\156\141\155\145\x3d\x22\115\x65\x74\x61\144\141\x74\141\x2e\x78\x6d\154\42");
        Zs:
        echo "\x3c\x3f\170\155\154\40\x76\145\x72\x73\151\x6f\x6e\75\42\61\56\60\x22\x3f\x3e\12\x20\40\x20\40\40\40\x20\40\x3c\155\x64\72\105\x6e\164\x69\x74\171\x44\145\x73\x63\162\x69\160\x74\x6f\x72\x20\170\155\x6c\x6e\x73\x3a\155\144\75\42\165\162\156\72\x6f\x61\163\x69\163\72\156\141\155\x65\163\72\x74\143\72\123\101\115\114\x3a\x32\x2e\x30\72\x6d\145\164\141\144\x61\164\x61\x22\x20\166\141\154\151\x64\x55\156\164\151\x6c\x3d\x22\x32\x30\62\x36\55\60\65\55\61\x35\x54\x32\x33\72\65\71\x3a\x35\71\x5a\x22\x20\143\x61\143\150\145\104\x75\162\x61\x74\x69\157\x6e\75\42\x50\124\61\64\x34\66\x38\x30\70\x37\71\x32\123\42\x20\x65\156\164\151\164\171\x49\104\x3d\42" . $S9 . "\x22\x3e\xa\40\x20\x20\x20\40\x20\40\40\40\x20\x3c\x6d\x64\x3a\123\x50\x53\x53\x4f\x44\x65\x73\143\162\151\160\x74\x6f\x72\40\101\165\164\150\x6e\x52\145\x71\165\x65\163\164\x73\123\151\x67\x6e\145\144\x3d\42\x74\x72\165\145\42\x20\x57\x61\156\x74\x41\x73\163\145\x72\x74\x69\157\156\x73\123\151\147\156\145\x64\x3d\x22\164\x72\x75\x65\x22\40\160\x72\x6f\164\157\x63\x6f\154\x53\165\160\x70\157\162\164\x45\x6e\165\x6d\x65\162\x61\x74\x69\157\156\75\x22\165\162\156\x3a\x6f\141\x73\151\163\72\156\141\155\145\x73\72\164\143\72\x53\101\115\114\72\62\x2e\60\x3a\x70\162\x6f\x74\157\x63\157\154\42\76\xa\40\x20\40\40\x20\x20\40\x20\40\40\x20\x20\x3c\155\144\72\x4b\145\171\104\145\163\143\162\x69\x70\x74\x6f\x72\x20\165\x73\x65\75\42\x73\151\147\156\x69\x6e\x67\42\76\12\x20\x20\x20\40\40\x20\40\40\x20\x20\x20\x20\40\40\74\144\x73\72\x4b\145\x79\x49\156\x66\x6f\x20\170\155\154\x6e\x73\72\x64\x73\x3d\x22\150\x74\164\160\x3a\57\57\167\167\x77\x2e\x77\63\56\x6f\162\147\57\62\x30\x30\60\57\x30\x39\57\170\155\154\144\x73\x69\x67\x23\x22\x3e\xa\40\x20\x20\x20\x20\x20\x20\x20\x20\40\x20\x20\x20\40\40\40\x3c\144\x73\x3a\130\x35\x30\71\104\141\164\141\76\xa\x20\40\x20\40\40\x20\40\x20\40\x20\x20\x20\40\x20\40\x20\x20\40\74\x64\163\x3a\130\65\x30\x39\x43\145\162\x74\x69\x66\x69\x63\x61\x74\145\76" . $TD . "\74\x2f\x64\x73\72\x58\65\60\x39\x43\x65\x72\164\x69\x66\151\143\x61\x74\145\x3e\xa\40\40\x20\x20\40\40\40\40\x20\40\x20\40\40\40\x20\x20\74\57\144\163\72\130\65\60\71\104\x61\164\141\x3e\xa\40\x20\x20\40\x20\40\40\40\40\x20\40\x20\40\x20\x3c\57\x64\163\72\x4b\145\171\111\156\x66\x6f\x3e\xa\x20\40\x20\40\40\x20\40\40\40\40\x20\40\74\x2f\155\144\72\113\145\171\104\145\x73\143\162\x69\x70\x74\157\x72\76\xa\40\40\40\x20\x20\x20\x20\40\x20\40\40\40\74\155\x64\72\113\145\x79\x44\x65\163\x63\x72\151\160\164\x6f\162\40\165\x73\x65\75\42\x65\156\x63\162\x79\160\164\151\157\156\42\76\12\x20\x20\x20\40\x20\40\x20\40\40\40\40\x20\x20\40\x3c\x64\x73\72\113\x65\171\x49\156\x66\x6f\x20\x78\x6d\x6c\x6e\163\x3a\x64\163\x3d\x22\x68\164\164\160\72\x2f\57\x77\167\x77\x2e\167\63\56\x6f\x72\147\x2f\62\60\x30\x30\x2f\x30\x39\57\x78\x6d\x6c\144\x73\x69\147\x23\x22\x3e\12\x20\x20\40\40\x20\x20\x20\40\x20\x20\x20\x20\40\x20\x20\x20\x3c\144\163\x3a\130\x35\x30\71\x44\x61\x74\x61\x3e\12\40\x20\40\x20\x20\40\40\40\40\40\40\40\40\40\x20\x20\x20\40\74\144\163\72\x58\65\60\x39\103\145\x72\164\x69\146\x69\x63\x61\x74\x65\x3e" . $TD . "\74\x2f\x64\x73\x3a\130\x35\60\71\103\145\x72\x74\151\x66\151\143\141\x74\145\76\12\40\x20\x20\x20\x20\40\x20\x20\40\40\x20\x20\40\x20\x20\x20\x3c\x2f\144\x73\x3a\x58\x35\x30\x39\x44\x61\x74\x61\x3e\12\x20\40\x20\x20\40\40\40\x20\x20\40\40\40\x20\x20\74\x2f\144\163\x3a\113\145\171\x49\156\146\157\76\12\x20\40\40\40\40\x20\x20\x20\40\x20\40\40\74\x2f\x6d\144\x3a\113\x65\x79\x44\145\163\x63\162\x69\x70\164\157\x72\x3e\xa\x20\x20\x20\x20\x20\40\x20\40\40\40\40\40\74\x6d\x64\x3a\123\x69\x6e\x67\x6c\x65\x4c\157\x67\157\x75\x74\123\145\x72\166\x69\143\145\x20\x42\x69\x6e\144\151\156\x67\75\42\x75\x72\x6e\72\x6f\141\163\x69\x73\72\x6e\141\x6d\x65\x73\x3a\x74\x63\x3a\x53\x41\115\x4c\x3a\x32\56\60\72\x62\x69\x6e\144\x69\156\147\163\72\x48\124\x54\120\55\x50\117\123\x54\x22\40\x4c\157\143\x61\x74\151\x6f\156\x3d\42" . $gQ . "\42\57\x3e\xa\40\40\x20\40\40\x20\40\40\40\40\x20\40\x3c\155\144\72\123\151\x6e\x67\x6c\145\x4c\157\x67\157\x75\164\x53\x65\x72\166\x69\143\x65\x20\102\x69\x6e\x64\x69\x6e\x67\x3d\x22\x75\x72\x6e\72\x6f\141\x73\x69\x73\72\156\141\155\145\x73\72\164\x63\72\123\101\x4d\114\x3a\62\56\60\72\142\151\156\144\x69\156\x67\163\72\x48\x54\x54\120\55\x52\x65\x64\x69\162\x65\143\x74\x22\x20\114\x6f\143\141\x74\x69\157\156\75\x22" . $gQ . "\x22\57\x3e\xa\x20\40\x20\x20\x20\40\40\x20\x20\40\x20\40\x3c\x6d\144\72\x4e\141\155\145\111\104\x46\157\162\x6d\x61\x74\x3e\165\162\156\x3a\x6f\x61\163\x69\163\x3a\156\x61\155\145\163\72\x74\x63\72\123\101\115\x4c\72\61\x2e\61\x3a\156\x61\x6d\145\x69\144\x2d\146\x6f\162\x6d\x61\x74\72\x75\x6e\x73\160\x65\143\x69\146\151\145\144\74\x2f\x6d\144\x3a\116\x61\x6d\145\111\104\x46\157\x72\155\141\164\76\12\x20\x20\40\40\40\40\x20\40\40\x20\x20\40\x3c\155\x64\72\x4e\x61\x6d\145\111\x44\106\157\162\x6d\x61\164\x3e\x75\162\x6e\72\157\x61\x73\x69\163\72\156\141\x6d\x65\x73\72\x74\x63\72\123\x41\115\x4c\x3a\61\x2e\61\x3a\x6e\141\155\x65\x69\x64\x2d\x66\x6f\x72\x6d\x61\x74\72\x65\x6d\x61\x69\154\101\x64\x64\x72\x65\x73\x73\x3c\x2f\x6d\x64\72\x4e\x61\x6d\145\111\x44\x46\x6f\162\x6d\x61\x74\x3e\12\40\x20\x20\40\40\x20\40\x20\40\40\x20\40\74\x6d\144\72\x4e\x61\x6d\x65\x49\x44\x46\157\162\x6d\141\x74\76\165\x72\x6e\x3a\x6f\x61\163\151\163\x3a\x6e\x61\x6d\145\x73\x3a\164\143\72\123\x41\x4d\x4c\x3a\62\x2e\60\x3a\x6e\141\155\145\x69\144\x2d\x66\x6f\x72\155\x61\164\72\160\x65\x72\163\x69\x73\164\x65\x6e\164\x3c\x2f\155\x64\72\x4e\141\155\x65\x49\104\106\x6f\162\155\x61\164\76\12\x20\x20\40\x20\40\x20\40\40\x20\x20\40\x20\x3c\x6d\x64\72\x4e\x61\x6d\x65\x49\x44\106\x6f\162\x6d\x61\164\76\165\x72\x6e\72\157\x61\x73\x69\163\x3a\156\141\155\x65\x73\x3a\x74\x63\x3a\123\101\115\x4c\x3a\x32\56\x30\72\x6e\141\155\x65\x69\x64\55\x66\x6f\162\x6d\141\164\72\x74\x72\x61\x6e\x73\151\145\156\164\x3c\x2f\155\x64\72\116\141\155\x65\x49\x44\x46\157\x72\x6d\141\x74\x3e\xa\40\40\x20\40\40\x20\x20\x20\x20\40\40\40\74\155\144\x3a\x41\163\x73\x65\162\x74\151\x6f\x6e\103\157\156\163\165\155\x65\162\123\x65\162\x76\151\x63\x65\x20\x42\x69\156\144\151\x6e\147\75\42\x75\x72\x6e\x3a\157\141\163\x69\x73\72\x6e\x61\155\145\x73\x3a\x74\x63\72\x53\101\x4d\114\x3a\x32\56\60\x3a\x62\x69\156\144\x69\156\x67\x73\x3a\110\124\x54\x50\55\x50\117\x53\124\x22\40\114\157\143\141\x74\x69\157\x6e\75\x22" . $Nc . "\42\x20\x69\x6e\144\145\x78\75\x22\61\42\57\76\12\40\x20\x20\x20\40\x20\x20\x20\40\40\74\57\x6d\144\72\123\120\123\123\117\104\145\x73\143\162\x69\160\164\x6f\x72\76\xa\40\40\x20\x20\x20\40\40\40\x20\40\74\155\x64\x3a\x4f\x72\x67\x61\x6e\x69\x7a\x61\x74\151\157\156\76\12\40\40\40\x20\40\40\x20\40\x20\x20\40\40\74\x6d\144\72\x4f\x72\147\x61\x6e\151\x7a\x61\164\151\x6f\x6e\x4e\x61\155\145\x20\170\x6d\154\x3a\x6c\141\156\x67\x3d\42\x65\x6e\x2d\125\x53\42\76" . $Ar . "\74\57\155\x64\x3a\x4f\162\x67\141\156\x69\172\x61\x74\151\157\156\116\x61\155\145\x3e\xa\40\x20\x20\x20\x20\40\40\x20\40\40\x20\x20\74\155\x64\x3a\x4f\162\147\x61\156\151\172\x61\x74\x69\x6f\156\104\151\x73\160\x6c\141\171\x4e\141\155\x65\40\x78\x6d\154\72\154\141\156\147\x3d\x22\x65\156\55\x55\123\42\76" . $C1 . "\74\x2f\x6d\x64\x3a\117\x72\147\141\x6e\x69\172\141\164\x69\x6f\156\104\x69\x73\x70\x6c\x61\x79\x4e\x61\x6d\x65\76\12\x20\40\40\x20\40\40\40\40\x20\40\x20\40\74\x6d\x64\72\117\162\147\x61\156\151\172\x61\x74\151\x6f\156\125\x52\x4c\x20\x78\x6d\154\x3a\x6c\141\156\x67\x3d\42\x65\156\x2d\x55\x53\x22\x3e" . $W1 . "\x3c\57\x6d\144\72\117\x72\147\x61\156\151\x7a\x61\164\151\157\x6e\x55\x52\114\x3e\xa\40\40\x20\x20\40\40\40\x20\40\40\74\x2f\155\144\x3a\x4f\x72\147\x61\156\x69\x7a\141\x74\x69\157\x6e\x3e\xa\x20\x20\x20\40\40\40\x20\x20\40\40\74\155\144\72\103\x6f\x6e\164\x61\x63\164\x50\145\x72\x73\157\x6e\x20\x63\157\x6e\164\141\143\164\124\x79\x70\145\75\42\x74\x65\143\150\156\151\143\x61\x6c\42\x3e\xa\40\40\40\x20\40\x20\40\x20\40\x20\40\x20\74\155\144\x3a\107\x69\166\x65\x6e\x4e\x61\155\145\x3e" . $Xa . "\x3c\x2f\155\x64\72\107\x69\x76\145\156\116\141\x6d\x65\x3e\12\40\x20\x20\x20\x20\40\x20\40\x20\x20\40\x20\x3c\155\x64\72\x45\155\141\x69\154\101\x64\x64\x72\145\x73\163\x3e" . $r0 . "\74\57\155\x64\x3a\x45\155\141\x69\154\x41\144\x64\162\x65\x73\163\76\xa\x20\x20\40\x20\x20\40\x20\x20\x20\40\74\57\155\x64\x3a\x43\157\x6e\164\141\x63\x74\120\x65\x72\x73\x6f\156\76\12\x20\x20\40\40\x20\40\x20\x20\x20\40\74\155\144\x3a\x43\157\156\x74\x61\x63\x74\x50\145\x72\x73\x6f\x6e\x20\143\157\156\x74\x61\143\x74\x54\x79\x70\145\x3d\42\x73\165\x70\160\157\x72\164\42\x3e\12\40\40\40\x20\x20\40\40\x20\x20\40\40\40\x3c\x6d\144\72\x47\x69\166\x65\x6e\x4e\x61\155\145\76" . $Ho . "\x3c\x2f\x6d\x64\72\107\151\166\x65\x6e\x4e\141\x6d\145\76\12\x20\40\x20\40\x20\x20\x20\x20\x20\40\x20\40\74\155\144\72\105\x6d\141\x69\154\x41\144\x64\162\145\163\x73\x3e" . $ks . "\x3c\57\155\144\x3a\105\155\141\x69\154\x41\144\x64\162\145\x73\x73\76\xa\x20\x20\40\40\40\x20\40\40\40\40\x3c\x2f\x6d\144\x3a\x43\x6f\156\164\x61\143\164\x50\145\162\163\157\156\x3e\12\x20\40\x20\40\40\x20\40\40\x3c\x2f\155\x64\72\105\x6e\x74\151\x74\x79\x44\145\163\143\162\x69\160\164\157\162\76";
        exit;
    }
    function getSamlLogoutResponse($lu)
    {
        $M0 = Factory::getApplication()->input->request->getArray();
        $xW = new DOMDocument();
        $lu = str_replace("\46", "\x26\141\155\160\x3b", $lu);
        $xW->loadXML($lu);
        $Qs = $xW->firstChild;
        if (!($Qs->localName == "\114\x6f\x67\157\165\x74\x52\x65\x73\x70\x6f\x6e\163\145")) {
            goto OM;
        }
        $xH = Factory::getApplication("\163\x69\x74\145");
        $pz = URI::root();
        if (!isset($M0["\122\x65\x6c\141\x79\123\x74\141\164\145"])) {
            goto mN;
        }
        $pz = $M0["\122\x65\x6c\x61\171\123\x74\141\x74\145"];
        mN:
        $gy = strpos($pz, "\x3f");
        if (!($gy !== false)) {
            goto gB;
        }
        $pz = substr($pz, 0, $gy);
        gB:
        $xH->redirect($pz);
        OM:
    }
    function adminDashboardLogin($zc)
    {
        $xW = Factory::getApplication()->getDocument();
        $Gl = Utilities_SAML::__getDBValuesWOArray("\43\137\137\155\x69\156\151\x6f\162\141\x6e\147\x65\137\163\x61\x6d\154\x5f\x63\x75\x73\x74\157\155\145\162\x5f\144\145\164\141\151\x6c\x73");
        $zc = Utilities_SAML::__getDBValuesWOArray("\43\x5f\x5f\x6d\x69\x6e\151\x6f\162\x61\x6e\x67\x65\137\x73\x61\x6d\x6c\137\143\x6f\x6e\x66\x69\x67");
        $Yb = $zc["\x65\156\141\x62\154\x65\x5f\141\x64\x6d\x69\x6e\x5f\x72\x65\x64\x69\x72\145\x63\x74"];
        $RP = $zc["\145\156\141\x62\154\145\137\155\x61\156\x61\147\x65\162\137\x6c\157\147\x69\156"];
        if (!($Yb || $RP)) {
            goto Yd;
        }
        $BH = '';
        $S9 = '';
        if (!isset($zc["\163\160\x5f\142\141\163\x65\x5f\x75\162\154"])) {
            goto QI;
        }
        $BH = $zc["\x73\x70\137\x62\x61\x73\x65\x5f\165\162\x6c"];
        $S9 = $zc["\x73\x70\137\x65\156\164\151\x74\171\x5f\x69\x64"];
        QI:
        $r8 = URI::root();
        if (!empty($BH)) {
            goto nR;
        }
        $BH = $r8;
        nR:
        if (!empty($S9)) {
            goto si;
        }
        $S9 = $r8 . "\160\x6c\165\147\x69\156\x73\x2f\x61\165\164\x68\145\x6e\164\151\x63\141\164\151\157\x6e\x2f\155\151\x6e\151\x6f\162\x61\x6e\x67\x65\163\141\x6d\x6c\x2f";
        si:
        jimport("\x6d\151\x6e\x69\157\162\x61\156\147\x65\x73\x61\x6d\154\160\154\x75\x67\x69\x6e\56\165\x74\x69\154\x69\164\x79\56\145\156\143\162\x79\x70\x74\x69\157\156");
        $Mf = $_COOKIE["\x6d\157\163\141\155\154\x72\145\x64\x69\162\x65\x63\x74"];
        $eZ = $Gl["\143\x75\163\x74\x6f\155\x65\x72\x5f\164\x6f\x6b\145\x6e"];
        $gj = $Gl["\x61\160\151\137\x6b\x65\171"];
        $Mf = AESEncryption::decrypt_data($Mf, $eZ);
        $PE = array();
        $PE = explode("\x3a", $Mf);
        $KI = $PE[0];
        $iE = $PE[1];
        $gu = $PE[2];
        $Gq = time();
        if (!($iE == $gj && $Gq - $KI < 30)) {
            goto PH;
        }
        setcookie("\155\x6f\163\x61\155\154\162\x65\x64\x69\x72\145\143\164", "\x2d\61", time() - 100, "\x2f");
        unset($_COOKIE["\155\157\163\141\x6d\x6c\x72\x65\144\151\x72\145\x63\164"]);
        $Gq = time();
        $Mf = $Gq . "\72" . $gj;
        $Mf = AESEncryption::encrypt_data($Mf, $eZ);
        $Yd = $Gq + 30;
        $rh = setcookie("\x6d\x6f\163\141\155\154\x61\x75\164\x68\x61\x64\x6d\151\x6e", $Mf, $Yd, "\57");
        $dT = $BH . "\x61\x64\155\151\x6e\151\x73\164\x72\x61\x74\x6f\162\x2f\151\156\x64\x65\x78\56\x70\150\x70";
        $Mf = $_COOKIE["\137\x6d\157\x73\145\163\163\151\157\x6e"];
        setcookie("\137\x6d\x6f\163\x65\x73\163\x69\157\x6e", "\x2d\x31", time() - 100, "\57");
        unset($_COOKIE["\x5f\x6d\x6f\163\x65\x73\163\151\157\156"]);
        $Mf = AESEncryption::decrypt_data($Mf, $eZ);
        $D_ = array();
        $D_ = explode("\72", $Mf);
        $Da = $D_[0];
        $Jx = $D_[1];
        $Bx = Factory::getSession();
        $Bx->set("\115\117\137\x53\101\115\x4c\x5f\116\x41\x4d\105\x49\x44", $Jx);
        $Bx->set("\x4d\117\x5f\123\101\x4d\x4c\x5f\x53\105\123\x53\x49\x4f\116\x5f\x49\x4e\104\105\130", $Da);
        echo "\x3c\146\157\x72\x6d\x20\151\x64\75\x22\x6d\x6f\163\141\x6d\154\x5f\x61\144\155\x69\x6e\x6c\x6f\147\x69\x6e\x66\x6f\x72\x6d\x22\40\x61\x63\x74\151\157\x6e\x3d\42" . $dT . "\x22\x20\155\x65\x74\x68\157\144\75\42\160\157\x73\x74\42\x3e\xa\x20\40\40\x20\x20\x20\x20\40\x20\x20\40\x20\40\x20\40\40\40\x20\x20\x20\74\x69\156\x70\165\x74\x20\x74\171\x70\145\75\x22\150\151\x64\x64\145\x6e\42\40\x6e\x61\155\145\x3d\42\x75\x73\x65\162\x6e\141\155\x65\42\x20\x76\141\x6c\165\145\x3d\42" . $gu . "\42\x20\x2f\76\xa\40\x20\x20\x20\40\x20\40\40\x20\40\40\x20\x20\x20\x20\x20\40\x20\40\x20\74\x69\156\x70\x75\164\40\164\x79\x70\x65\75\x22\x68\x69\144\144\x65\x6e\x22\x20\x6e\141\155\x65\x3d\x22\x70\141\x73\x73\x77\144\x22\40\166\x61\x6c\165\x65\x3d\x22\160\141\x73\x73\167\x64\x22\x20\x2f\76\12\40\x20\40\x20\40\40\x20\40\x20\40\x20\40\x20\x20\x20\40\40\x20\40\40\x3c\x69\x6e\160\x75\x74\40\x74\171\160\145\x3d\42\x68\151\x64\144\x65\156\42\40\156\x61\155\145\75\42\157\x70\x74\151\x6f\156\42\40\x76\x61\154\x75\145\x3d\x22\x63\x6f\x6d\137\x6c\157\147\x69\156\42\76\12\40\x20\40\40\x20\x20\40\40\x20\x20\40\40\x20\x20\x20\x20\x20\40\x20\40\74\151\x6e\160\165\x74\40\x74\171\160\145\75\x22\x68\x69\x64\x64\145\156\42\40\x6e\141\155\145\75\x22\164\141\163\x6b\x22\40\166\x61\154\165\145\x3d\x22\x6c\x6f\x67\151\156\42\76\12\x20\x20\40\x20\40\x20\x20\x20\x20\x20\40\40\x20\40\40\x20\x20\40\x20\40\x3c\151\x6e\160\x75\164\x20\164\x79\x70\145\x3d\42\150\x69\x64\x64\145\156\42\40\156\x61\x6d\145\75\42\162\x65\164\x75\162\156\42\x20\x76\x61\154\x75\145\x3d\42\x61\x57\65\x6b\x5a\130\147\x75\143\107\150\x77\42\x3e" . HTMLHelper::_("\x66\x6f\162\155\56\164\157\153\x65\x6e") . "\74\57\x66\x6f\162\155\x3e\12\40\40\x20\40\x20\x20\x20\x20\40\x20\x20\40\x20\x20\x20\x20\x3c\163\x63\x72\151\160\x74\76\xa\x20\40\40\x20\40\x20\40\40\40\40\x20\x20\x20\40\x20\x20\x20\40\40\40\x73\x65\164\124\151\155\x65\x6f\165\164\50\x66\x75\156\143\164\x69\157\x6e\x28\51\173\xa\x20\40\x20\x20\x20\x20\40\x20\x20\40\40\x20\x20\x20\x20\40\40\x20\x20\40\x20\40\40\x20\x64\157\143\x75\155\x65\x6e\164\x2e\147\145\164\x45\154\x65\155\x65\156\164\x42\171\x49\x64\50\42\x6d\157\163\x61\155\x6c\x5f\141\144\x6d\151\x6e\x6c\157\x67\151\156\146\x6f\162\155\x22\x29\x2e\x73\165\x62\x6d\151\164\50\51\73\12\40\40\40\40\40\x20\x20\40\40\x20\x20\x20\x20\x20\x20\x20\x20\x20\40\40\175\54\x20\61\60\60\x29\73\x20\40\x20\40\xa\x20\40\40\40\40\x20\40\x20\40\40\x20\x20\x20\x20\40\x20\x3c\x2f\163\143\x72\151\x70\x74\x3e";
        exit;
        PH:
        Yd:
    }
    function autoRedirect($Fa)
    {
        $user = Factory::getUser();
        $xH = Factory::getApplication("\x73\x69\164\x65");
        $sE = Utilities_SAML::getJoomlaCmsVersion();
        $sE = substr($sE, 0, 3);
        if (!($sE < 4.0)) {
            goto Sz;
        }
        $xH->initialise();
        Sz:
        $XK = 0;
        $Kr = Utilities_SAML::__getDBValuesWOArray("\43\x5f\x5f\x6d\151\x6e\151\157\x72\141\156\147\x65\137\x73\x61\x6d\x6c\137\x63\x75\163\164\157\155\x65\x72\x5f\x64\x65\x74\x61\x69\x6c\163");
        $i5 = JPATH_ROOT . DIRECTORY_SEPARATOR . "\x70\x6c\x75\x67\151\x6e\x73" . DIRECTORY_SEPARATOR . "\x73\171\x73\x74\x65\155" . DIRECTORY_SEPARATOR . "\155\151\x6e\151\x6f\x72\x61\156\147\x65\x70\141\147\x65\x72\x65\163\164\x72\151\x63\x74\x69\x6f\x6e" . DIRECTORY_SEPARATOR . "\155\151\x6e\151\157\162\x61\156\147\145\x70\x61\x67\145\x72\145\163\x74\x72\151\x63\x74\151\x6f\x6e\x2e\160\x68\x70";
        $M0 = Factory::getApplication()->input->request->getArray();
        if (!file_exists($i5)) {
            goto gA;
        }
        include_once JPATH_ROOT . DIRECTORY_SEPARATOR . "\160\154\165\x67\151\156\x73" . DIRECTORY_SEPARATOR . "\163\171\163\164\x65\x6d" . DIRECTORY_SEPARATOR . "\155\151\x6e\x69\157\162\x61\x6e\147\x65\x70\x61\x67\145\162\145\x73\164\x72\151\x63\x74\151\x6f\156" . DIRECTORY_SEPARATOR . "\x6d\x69\156\x69\x6f\x72\x61\x6e\x67\145\x70\141\147\x65\x72\145\x73\164\x72\151\143\x74\x69\157\x6e\56\160\x68\x70";
        $Xh = plgSystemMiniorangepagerestriction::getCustomerDetails();
        $XK = $Xh["\x65\x6e\x61\142\154\x65\x5f\160\x61\x67\x65\137\x72\x65\x73\x74\162\151\x63\164\x69\157\156"];
        gA:
        if ($user->id == 0 && !isset($M0["\x6d\157\x72\145\x71\x75\145\163\164"]) && !isset($_COOKIE["\x62\x61\x63\x6b\x64\x6f\x6f\x72\137\x75\162\x6c\137\x73\x65\164"]) && $XK == 0) {
            goto dd;
        }
        if ($user->id == 0 && !isset($_COOKIE["\162\x65\161\x75\145\x73\x74\x5f\165\162\x69\137\x72\x65\x6c\x61\x79\137\163\164\141\x74\145"]) && $XK == 1) {
            goto Mu;
        }
        if (isset($_COOKIE["\162\145\161\165\x65\x73\x74\137\165\162\x69\137\162\x65\x6c\141\171\137\163\164\141\x74\145"])) {
            goto lj;
        }
        if (!isset($_COOKIE["\142\141\143\153\144\x6f\157\x72\137\x75\162\154\x5f\163\x65\164"])) {
            goto bh;
        }
        unset($_COOKIE["\x62\141\x63\153\x64\x6f\x6f\162\x5f\165\x72\154\x5f\x73\145\164"]);
        bh:
        goto EO;
        lj:
        unset($_COOKIE["\162\145\161\165\145\x73\164\137\165\x72\151\137\x72\x65\154\x61\x79\x5f\163\x74\141\164\145"]);
        EO:
        goto Cz;
        Mu:
        plgSystemMiniorangepagerestriction::page_resitriction_flow();
        Cz:
        goto Zt;
        dd:
        $this->redirectToIDP($Fa);
        Zt:
    }
    function onAfterRender()
    {
        $xH = Factory::getApplication();
        $Ep = $xH->getBody();
        $pz = URI::root();
        $Ru = Factory::getApplication()->input->get->getArray();
        $lw = Utilities_SAML::getExpiryDate();
        $lL = isset($lw) ? date("\x46\x20\152\x2c\x20\x59\54\x20\147\72\x69\x20\141", strtotime($lw)) : '';
        $KW = Utilities_SAML::checkIsLicenseExpired();
        $AE = $KW["\114\x69\143\145\x6e\163\145\105\x78\160\151\162\x65\x64"] == 1 ? Utilities_SAML::showLicenseExpiryMessage($KW) : 0;
        $fk = $KW["\114\x69\x63\145\156\x73\145\x45\170\160\151\162\171"] == 1 ? Utilities_SAML::showLicenseExpiryMessage($KW) : 0;
        if (!($AE || $fk)) {
            goto CG;
        }
        if (!(stristr($Ep, "\143\157\156\x74\x65\x6e\x74") && !isset($Ru["\157\x70\x74\151\x6f\156"]))) {
            goto xc;
        }
        $Ie = Utilities_SAML::renewalMessage($KW, $lL, "\150\x6f\155\145");
        $Oi = "\x3c\x64\151\x76\x20\x63\154\141\x73\x73\x3d\42\x63\157\156\x74\141\151\x6e\145\162\55\x66\x6c\165\x69\144\x20\143\x6f\x6e\164\x61\151\156\145\162\55\x6d\x61\151\156\42\76" . $Ie;
        $Ep = str_replace("\x3c\144\x69\x76\x20\x63\x6c\x61\x73\163\x3d\42\143\157\156\x74\141\151\x6e\145\x72\55\x66\x6c\165\x69\x64\40\x63\x6f\x6e\164\x61\x69\x6e\145\x72\x2d\x6d\x61\151\156\x22\x3e", $Oi, $Ep);
        $xH->setBody($Ep);
        xc:
        if (!(stristr($Ep, "\x74\157\x6f\154\142\141\x72") && stristr($Ep, "\152\x6f\157\155\x6c\x61\x2d\x74\x6f\x6f\x6c\x62\x61\162\x2d\142\x75\x74\164\157\156"))) {
            goto aw;
        }
        $Ie = Utilities_SAML::renewalMessage($KW, $lL, "\x70\x6c\x75\147\x69\156");
        $ZH = "\40\x3c\152\x6f\157\155\x6c\x61\55\x74\157\157\154\x62\x61\x72\x2d\142\x75\x74\x74\x6f\156\40\x63\154\x61\x73\x73\x3d\42\x6d\x73\55\x61\165\x74\157\42\76" . $Ie;
        $Ep = str_replace("\x3c\152\157\157\x6d\x6c\x61\x2d\x74\157\157\154\142\x61\x72\x2d\x62\x75\x74\x74\157\156\40\143\x6c\x61\163\163\75\x22\155\x73\55\x61\x75\x74\157\42\x3e", $ZH, $Ep);
        $xH->setBody($Ep);
        aw:
        CG:
    }
    function redirectToIDP($Fa)
    {
        $eW = $Fa["\163\151\x6e\147\154\x65\x5f\x73\x69\x67\156\x6f\156\137\163\145\x72\x76\x69\x63\145\x5f\x75\162\154"];
        $Ru = Factory::getApplication()->input->getArray();
        $EC = Factory::getApplication()->input->server->getArray();
        if (!empty($eW)) {
            goto tu;
        }
        return;
        tu:
        $BH = isset($Fa["\163\160\x5f\x62\x61\163\x65\137\x75\162\x6c"]) ? $Fa["\x73\x70\137\x62\141\x73\x65\x5f\x75\162\x6c"] : '';
        $S9 = isset($Fa["\x73\160\137\145\x6e\x74\151\x74\171\x5f\x69\144"]) ? $Fa["\163\160\x5f\x65\x6e\x74\151\x74\x79\137\x69\x64"] : '';
        $r8 = URI::root();
        if (!empty($BH)) {
            goto Vh;
        }
        $BH = $r8;
        Vh:
        if (!empty($S9)) {
            goto YE;
        }
        $S9 = $r8 . "\160\154\165\x67\151\156\163\x2f\x61\165\x74\150\145\x6e\x74\151\143\141\164\151\157\156\57\155\x69\156\151\x6f\162\x61\x6e\147\145\x73\x61\155\154\x2f";
        YE:
        $A9 = !empty($EC["\x48\x54\124\120\x53"]) && $EC["\x48\x54\x54\x50\123"] !== "\x6f\x66\x66" || $EC["\x53\105\122\126\105\122\137\x50\117\x52\124"] == 443 ? "\x68\164\x74\160\163\72\57\57" : "\150\x74\164\x70\72\57\57";
        $UK = $A9 . $EC["\110\124\x54\120\x5f\110\117\123\124"] . $EC["\x52\x45\x51\x55\105\x53\124\x5f\x55\122\x49"];
        $KX = Factory::getApplication()->input->cookie;
        $KX->set("\162\145\161\x75\145\x73\164\137\x75\x72\151\137\162\x65\x6c\x61\171\x5f\x73\x74\141\164\145", $UK, time() + 5, "\x2f");
        $KX->set("\x69\156\x69\x74\x5f\x72\145\161\165\x65\x73\x74\x5f\165\x72\x69\x5f\162\x65\x6c\141\171\137\x73\x74\141\164\145", $UK, time() + 5, "\57");
        $Yb = isset($Fa["\x65\x6e\x61\x62\x6c\x65\137\141\x64\x6d\x69\x6e\137\162\x65\144\151\x72\x65\143\x74"]) ? $Fa["\x65\x6e\141\142\x6c\145\x5f\141\x64\x6d\151\156\x5f\x72\145\x64\x69\162\145\143\x74"] : 0;
        $Pz = isset($Fa["\145\x6e\141\142\x6c\x65\x5f\155\141\156\141\147\x65\x72\x5f\154\x6f\147\x69\156"]) ? $Fa["\x65\x6e\x61\142\154\145\x5f\x6d\x61\156\141\147\145\162\x5f\154\157\147\151\x6e"] : 0;
        $FO = isset($Fa["\x65\156\x61\x62\154\x65\137\162\x65\144\151\162\145\143\x74"]) ? $Fa["\x65\x6e\141\142\x6c\x65\x5f\x72\145\x64\x69\162\145\x63\164"] : 0;
        if (isset($_COOKIE["\155\157\163\141\x6d\x6c\141\165\164\150\x61\144\x6d\151\x6e"]) && $_COOKIE["\155\157\x73\141\155\154\x61\165\x74\150\x61\144\155\x69\156"] != "\x2d\x31") {
            goto cA;
        }
        if ($FO && !strpos($UK, "\x61\144\x6d\x69\156\151\x73\164\162\x61\x74\157\162")) {
            goto dv;
        }
        if (!(($Yb || $Pz) && strpos($UK, "\x61\144\155\x69\x6e\x69\x73\x74\x72\141\164\157\x72"))) {
            goto eA;
        }
        if (isset($Ru["\155\x6f\x70\141\163\x73\141\144\155\x69\156\x73\163\x6f"]) && $Ru["\x6d\x6f\x70\141\163\163\x61\144\155\151\156\163\163\157"] == "\x74\162\165\x65") {
            goto lX;
        }
        $o5 = $BH . "\77\155\157\x72\145\x71\x75\x65\x73\x74\75\x73\x73\157\x26\x52\x65\x6c\141\171\x53\164\141\164\145\x3d" . urlencode($UK);
        header("\x4c\x6f\x63\141\x74\151\x6f\x6e\x3a\40" . $o5);
        exit;
        goto ux;
        lX:
        $KX->set("\142\141\x63\153\144\x6f\157\162\x5f\165\x72\x6c\137\163\x65\164", 1, time() + 50, "\57");
        header("\x4c\157\143\141\x74\151\157\156\72\x20" . $UK);
        exit;
        ux:
        eA:
        goto LC;
        dv:
        $o5 = $BH . "\x3f\x6d\157\x72\145\x71\165\145\163\164\x3d\x73\163\x6f\x26\122\x65\154\x61\x79\x53\x74\x61\x74\145\75" . urlencode($UK);
        header("\114\x6f\143\141\164\x69\157\x6e\72\40" . $o5);
        exit;
        LC:
        goto Fp;
        cA:
        unset($_COOKIE["\x72\x65\x71\165\x65\163\164\x5f\x75\162\x69\137\162\x65\154\141\171\137\x73\164\x61\164\145"]);
        Fp:
    }
}
