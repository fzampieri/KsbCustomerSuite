<?php


use Joomla\CMS\Factory;
use Joomla\CMS\Version;
use Joomla\CMS\Uri\Uri;
class Mo_saml_Local_Customer
{
    public $email;
    public $phone;
    public $customerKey;
    public $transactionId;
    private $defaultCustomerKey = "\61\66\65\65\x35";
    private $defaultApiKey = "\x66\x46\x64\x32\x58\143\x76\124\107\x44\145\155\x5a\166\x62\167\61\142\x63\125\x65\x73\x4e\112\127\x45\x71\x4b\x62\142\x55\x71";
    function get_customer_key()
    {
        if (Mo_saml_Local_Util::is_curl_installed()) {
            goto Mb;
        }
        return json_encode(array("\x61\x70\x69\113\x65\x79" => "\x43\125\x52\x4c\x5f\105\x52\x52\117\x52", "\x74\x6f\153\x65\156" => "\x3c\141\x20\x68\162\x65\x66\x3d\x22\x68\x74\x74\x70\72\x2f\57\x70\x68\x70\56\156\x65\x74\x2f\x6d\x61\x6e\x75\x61\154\x2f\145\156\57\x63\165\x72\154\56\x69\x6e\163\x74\141\x6c\154\x61\x74\151\157\156\56\160\x68\x70\x22\76\120\110\x50\40\x63\125\122\x4c\40\x65\x78\164\x65\156\163\x69\157\x6e\x3c\x2f\141\x3e\x20\x69\163\x20\x6e\x6f\x74\40\151\156\163\x74\x61\154\154\145\144\40\x6f\x72\x20\144\151\163\x61\x62\x6c\145\144\56"));
        Mb:
        $j2 = Mo_saml_Local_Util::getHostname();
        $ht = $j2 . "\x2f\x6d\157\141\x73\57\162\145\x73\x74\57\x63\x75\163\164\157\155\x65\162\57\x6b\145\x79";
        $AS = Utilities_SAML::__getDBValuesWOArray("\43\137\x5f\x6d\151\x6e\x69\x6f\162\141\156\x67\145\x5f\x73\141\x6d\x6c\x5f\x63\x75\x73\x74\x6f\x6d\x65\x72\137\x64\145\x74\141\x69\x6c\x73");
        $Vt = $AS["\x70\141\163\163\167\157\162\x64"];
        if (empty($Vt)) {
            goto pY;
        }
        $Vt = base64_decode($Vt);
        pY:
        $hb = array("\145\x6d\x61\x69\x6c" => $AS["\145\x6d\141\x69\x6c"], "\160\x61\x73\x73\x77\157\x72\x64" => $Vt);
        $UB = json_encode($hb);
        return self::curl_call($ht, $UB, 1);
    }
    function submit_contact_us($Mw, $bv, $nK)
    {
        if (Mo_saml_Local_Util::is_curl_installed()) {
            goto bY;
        }
        return json_encode(array("\x73\x74\141\x74\165\x73" => "\103\125\122\114\137\x45\x52\x52\117\122", "\x73\164\141\164\x75\x73\115\x65\163\x73\x61\147\x65" => "\74\141\x20\150\162\x65\146\x3d\x22\150\164\164\x70\72\57\x2f\160\150\160\56\x6e\x65\x74\57\x6d\141\156\165\141\x6c\x2f\145\156\x2f\143\165\x72\x6c\56\x69\x6e\163\164\x61\x6c\154\141\x74\x69\157\x6e\56\160\x68\160\x22\76\x50\x48\x50\40\x63\125\x52\114\40\x65\170\164\145\156\163\151\157\156\x3c\x2f\x61\x3e\40\x69\163\x20\x6e\157\x74\x20\x69\x6e\x73\x74\141\x6c\x6c\145\x64\x20\157\x72\x20\144\151\x73\x61\142\x6c\145\144\56"));
        bY:
        $j2 = Mo_saml_Local_Util::getHostname();
        $ht = $j2 . "\x2f\x6d\x6f\x61\163\x2f\162\x65\163\164\x2f\143\x75\163\164\157\155\x65\162\x2f\x63\x6f\156\x74\x61\x63\164\x2d\165\163";
        $current_user = Factory::getUser();
        $aI = phpversion();
        $pV = new JVersion();
        $A4 = $pV->getShortVersion();
        $U3 = Utilities_SAML::GetPluginVersion();
        $nK = "\133\112\157\x6f\155\154\141\40" . $A4 . "\40\x53\x41\x4d\x4c\x20\x32\x2e\x30\40\x53\120\40\120\162\145\155\151\x75\x6d\x20\x50\x6c\165\147\151\x6e\40\x7c\40" . $U3 . "\x20\174\x20\120\x48\120\x20" . $aI . "\x5d\40\72\x20" . $nK;
        $hb = array("\146\151\x72\x73\164\x4e\141\155\x65" => $current_user->username, "\143\157\x6d\x70\141\x6e\x79" => $_SERVER["\x53\x45\122\126\x45\x52\137\x4e\101\115\105"], "\x65\x6d\x61\x69\x6c" => $Mw, "\143\143\x45\155\x61\x69\x6c" => "\152\x6f\x6f\x6d\154\x61\x73\165\x70\160\157\162\164\x40\170\x65\x63\165\x72\151\x66\171\56\x63\157\x6d", "\x70\150\x6f\156\145" => $bv, "\161\x75\145\x72\x79" => $nK);
        $UB = json_encode($hb);
        return self::curl_call($ht, $UB, 1);
    }
    function submit_feedback_form($C0)
    {
        if (Mo_saml_Local_Util::is_curl_installed()) {
            goto dk;
        }
        return json_encode(array("\x73\x74\141\x74\x75\x73" => "\x43\125\x52\x4c\x5f\x45\122\x52\x4f\122", "\163\164\141\164\x75\x73\115\x65\x73\x73\141\147\x65" => "\74\141\x20\x68\x72\145\x66\75\x22\x68\164\x74\x70\x3a\x2f\57\160\x68\x70\56\156\145\x74\57\x6d\141\x6e\165\x61\x6c\x2f\145\156\57\143\165\162\154\x2e\x69\156\163\164\141\154\x6c\141\164\151\x6f\156\x2e\x70\x68\160\42\76\120\x48\x50\40\143\125\x52\x4c\x20\x65\170\164\145\156\x73\x69\157\156\x3c\x2f\141\76\x20\x69\163\x20\x6e\x6f\x74\40\x69\156\x73\164\x61\154\x6c\x65\x64\x20\x6f\x72\40\x64\151\x73\141\142\x6c\145\x64\56"));
        dk:
        $j2 = Mo_saml_Local_Util::getHostname();
        $ht = $j2 . "\57\155\x6f\141\163\57\141\x70\x69\57\x6e\x6f\164\151\x66\x79\x2f\x73\145\156\x64";
        $AS = Utilities_SAML::__getDBValuesWOArray("\x23\137\137\x6d\x69\156\x69\x6f\x72\x61\x6e\x67\145\x5f\163\x61\x6d\154\137\x63\165\x73\164\x6f\155\145\162\137\144\x65\164\141\151\x6c\163");
        $zr = "\61\66\65\x35\65";
        $xa = $AS["\x65\155\x61\151\154"];
        $Lf = $AS["\x61\144\x6d\151\156\137\160\150\x6f\156\x65"];
        $Wx = $AS["\165\x73\162\154\x6d\x74"];
        $hJ = strtotime($AS["\x6c\151\x63\145\156\x73\145\x45\170\x70\x69\162\x79"]);
        $i2 = strtotime($AS["\163\x75\x70\160\x6f\x72\164\105\x78\x70\x69\162\171"]);
        $hJ = $hJ === FALSE || $hJ <= -62169987208 ? "\55" : date("\106\40\x6a\x2c\x20\131\54\40\x67\72\151\40\x61", $hJ);
        $i2 = $i2 === FALSE || $i2 <= -62169987208 ? "\55" : date("\x46\40\152\x2c\40\131\x2c\40\x67\x3a\x69\40\141", $i2);
        $vB = "\x61\x72\141\164\x69\56\x63\x68\141\165\144\x68\141\162\x69\x40\170\x65\143\x75\162\x69\146\x79\56\x63\157\x6d";
        $yV = "\163\157\155\163\x68\145\153\x68\x61\x72\x40\x78\x65\x63\x75\162\151\146\171\x2e\x63\x6f\155";
        $yu = "\155\x69\156\151\x4f\x72\141\156\x67\145\40\x4a\x6f\157\155\x6c\141\40\123\x41\x4d\x4c\x20\x53\120\40\120\162\145\x6d\x69\x75\155\x20\x54\x72\151\x61\x6c\x20\x45\x6e\144";
        $Ci = "\x3c\x64\151\x76\x20\x3e\x48\x65\154\x6c\157\x2c\x20\x3c\142\162\76\x3c\x62\x72\x3e\74\163\x74\162\x6f\156\x67\76\103\x6f\x6d\x70\x61\156\x79\x20\x3a\x3c\141\40\150\162\x65\x66\x3d\x22" . $_SERVER["\x53\x45\x52\x56\105\122\x5f\116\101\x4d\x45"] . "\x22\40\x74\141\162\147\145\x74\75\x22\137\142\154\141\x6e\153\x22\x20\x3e\x3c\x2f\x73\x74\162\x6f\x6e\147\76" . $_SERVER["\x53\x45\x52\x56\105\122\x5f\x4e\101\115\x45"] . "\74\57\141\76\74\142\x72\76\74\142\162\x3e\x3c\x73\x74\162\x6f\x6e\147\x3e\x50\x68\157\156\x65\x20\x4e\x75\x6d\142\x65\162\x20\x3a\x3c\57\x73\x74\162\157\x6e\x67\76" . $Lf . "\74\x62\162\76\74\142\x72\76\x3c\x73\x74\x72\x6f\x6e\147\x3e\x41\144\155\x69\x6e\x20\x45\x6d\x61\151\x6c\x20\72\74\x61\40\x68\162\145\x66\75\42\155\x61\151\154\164\x6f\72" . $xa . "\42\40\164\x61\x72\147\x65\164\75\x22\x5f\142\x6c\141\156\x6b\x22\76" . $xa . "\74\57\x61\x3e\74\57\x73\164\x72\157\x6e\x67\x3e\74\x62\x72\x3e\x3c\x62\162\76\x3c\x73\x74\162\157\156\x67\76\x41\165\x74\x6f\40\x63\x72\145\x61\x74\x65\x64\40\125\x73\x65\x72\163\72\x3c\x2f\x73\x74\x72\157\156\x67\x3e" . $Wx . "\40\74\142\162\76\74\x62\162\76\x3c\163\164\162\x6f\x6e\147\x3e\40\114\151\143\x65\x6e\x73\145\40\x45\170\x70\151\162\x79\72\x3c\x2f\163\164\x72\157\x6e\x67\x3e\40" . $hJ . "\x3c\142\x72\76\74\x62\x72\76\74\x73\164\162\157\x6e\147\76\40\x53\165\160\160\157\162\164\x20\105\170\x70\151\162\171\x3a\x3c\x2f\163\164\x72\157\x6e\x67\x3e\x20" . $i2 . "\74\57\x64\x69\x76\76";
        if (!$C0) {
            goto OH;
        }
        $yu = "\155\151\156\151\117\162\141\156\x67\x65\x20\x4a\157\x6f\x6d\x6c\x61\x20\123\101\x4d\x4c\x20\123\x50\40\x50\x72\145\x6d\151\165\155\x20\x54\x72\151\x61\x6c\40\124\x72\141\143\x6b\151\156\147";
        $Ci = "\x3c\144\151\x76\40\76\x48\x65\x6c\x6c\x6f\x2c\x20\74\x62\x72\x3e\74\x62\162\76\74\x73\164\162\x6f\x6e\x67\x3e\103\x6f\155\x70\141\156\171\x20\x3a\x3c\x61\40\x68\x72\145\146\x3d\42" . $_SERVER["\x53\x45\122\x56\x45\122\137\116\x41\115\105"] . "\x22\40\x74\x61\x72\147\x65\x74\x3d\x22\x5f\142\154\x61\156\x6b\42\40\76\x3c\57\163\x74\x72\157\156\147\76" . $_SERVER["\123\x45\122\x56\105\x52\137\116\x41\115\x45"] . "\74\x2f\x61\x3e\x3c\x62\162\76\x3c\x62\x72\76\74\x73\164\x72\x6f\156\147\76\120\150\x6f\x6e\145\40\x4e\165\155\x62\x65\x72\x20\72\74\57\163\x74\x72\x6f\156\x67\76" . $Lf . "\74\142\x72\76\74\x62\x72\x3e\74\x73\164\x72\x6f\156\x67\x3e\x41\144\155\x69\x6e\40\x45\155\x61\151\x6c\x20\x3a\x3c\141\x20\150\162\145\x66\75\42\x6d\x61\151\154\x74\157\x3a" . $xa . "\42\x20\x74\141\162\x67\x65\164\75\x22\x5f\142\154\141\x6e\153\42\76" . $xa . "\x3c\57\x61\76\74\x2f\163\x74\162\157\x6e\x67\76\74\x62\x72\x3e\x3c\142\x72\x3e\74\x73\x74\162\x6f\x6e\147\x3e\x41\x75\x74\x6f\40\143\162\x65\x61\164\145\x64\40\x55\163\145\x72\x73\x3a\x3c\x2f\x73\164\162\157\x6e\147\76" . $Wx . "\40\74\142\x72\76\x3c\x62\162\x3e\74\x73\x74\162\157\156\x67\76\40\114\x69\x63\x65\x6e\x73\145\40\105\170\x70\151\162\171\72\74\57\x73\164\x72\x6f\156\147\x3e\40" . $hJ . "\74\x62\x72\76\74\x62\x72\x3e\74\163\164\162\157\x6e\147\x3e\x20\x53\165\160\x70\x6f\x72\x74\40\105\x78\x70\x69\162\x79\72\x3c\x2f\x73\164\162\x6f\156\x67\x3e\x20" . $i2 . "\74\142\162\x3e\x3c\142\162\x3e\x3c\x73\x74\162\x6f\x6e\147\x3e\x20\103\165\x72\162\x65\x6e\x74\x20\104\141\x74\145\x3a\x3c\x2f\x73\164\x72\157\x6e\x67\x3e\40" . date("\144\x2d\x6d\x2d\x79\x20\x68\x3a\x69\72\x73") . "\74\x2f\144\151\166\76";
        OH:
        $hb = array("\x63\165\x73\164\157\x6d\x65\162\x4b\145\171" => $zr, "\163\145\156\x64\105\x6d\141\151\x6c" => true, "\145\x6d\141\x69\x6c" => array("\x63\165\163\164\x6f\155\x65\162\113\145\171" => $zr, "\x66\162\157\x6d\105\x6d\x61\151\x6c" => $xa, "\142\x63\x63\x45\x6d\141\x69\154" => $yV, "\x66\162\x6f\x6d\116\x61\155\x65" => "\x6d\x69\x6e\151\117\x72\x61\x6e\147\x65", "\164\x6f\105\x6d\141\x69\154" => $vB, "\164\157\x4e\141\155\145" => $yV, "\x73\165\142\152\145\x63\x74" => $yu, "\143\x6f\x6e\164\x65\156\x74" => $Ci));
        $UB = json_encode($hb);
        return self::curl_call($ht, $UB, 1);
    }
    function check($rU)
    {
        $AS = Utilities_SAML::__getDBValuesWOArray("\43\137\137\x6d\x69\x6e\151\x6f\x72\141\x6e\x67\x65\137\163\x61\x6d\154\137\143\165\x73\x74\x6f\x6d\x65\162\x5f\144\145\x74\x61\151\x6c\163");
        $j2 = Mo_saml_Local_Util::getHostname();
        $ht = $j2 . "\57\x6d\157\141\x73\x2f\x61\160\151\x2f\x62\141\143\x6b\x75\x70\143\157\x64\145\x2f\166\145\162\x69\x66\x79";
        $zr = $AS["\x63\x75\x73\x74\157\x6d\x65\162\137\153\145\x79"];
        $MQ = URI::root();
        $hb = '';
        $hb = array("\x63\157\x64\145" => $rU, "\143\165\163\164\x6f\155\145\x72\113\x65\171" => $zr, "\141\144\144\151\164\151\157\x6e\141\x6c\x46\x69\x65\154\144\163" => array("\146\151\145\x6c\144\x31" => $MQ));
        $UB = json_encode($hb);
        return self::curl_call($ht, $UB, 1);
    }
    function check_customer($cU)
    {
        if (Mo_saml_Local_Util::is_curl_installed()) {
            goto Nf;
        }
        return json_encode(array("\x73\x74\141\164\x75\163" => "\x43\125\122\114\x5f\x45\x52\x52\117\122", "\x73\164\x61\164\165\163\115\145\163\163\141\x67\145" => "\74\x61\x20\x68\x72\145\146\75\x22\x68\164\164\x70\x3a\57\x2f\x70\x68\160\56\x6e\x65\x74\x2f\155\x61\156\165\141\x6c\57\145\156\57\143\x75\162\x6c\56\151\x6e\x73\x74\x61\154\x6c\x61\x74\x69\157\156\x2e\x70\x68\x70\x22\76\x50\110\120\x20\143\x55\x52\114\40\145\x78\x74\x65\x6e\163\151\157\x6e\74\57\x61\76\x20\151\163\40\156\x6f\164\x20\x69\156\x73\164\x61\x6c\154\x65\144\40\x6f\x72\40\x64\x69\163\141\142\154\x65\x64\x2e"));
        Nf:
        $j2 = Mo_saml_Local_Util::getHostname();
        $ht = $j2 . "\57\x6d\157\x61\x73\57\x72\x65\x73\x74\57\x63\165\163\x74\x6f\155\145\162\x2f\143\150\x65\143\153\x2d\151\146\55\145\170\151\x73\164\163";
        $hb = array("\x65\155\x61\151\154" => $cU);
        $UB = json_encode($hb);
        return self::curl_call($ht, $UB, 1);
    }
    function update_status()
    {
        $j2 = Mo_saml_Local_Util::getHostname();
        $ht = $j2 . "\57\155\x6f\141\x73\x2f\x61\x70\x69\57\142\x61\143\153\165\160\x63\x6f\144\145\57\165\160\x64\x61\164\x65\163\x74\141\x74\x75\163";
        $mJ = curl_init($ht);
        $AS = Utilities_SAML::__getDBValuesWOArray("\x23\x5f\x5f\155\151\x6e\x69\x6f\x72\141\156\x67\x65\137\163\141\x6d\x6c\x5f\x63\x75\163\164\x6f\x6d\145\162\137\144\x65\164\x61\x69\154\163");
        $zr = $AS["\143\165\x73\x74\157\x6d\x65\162\137\153\x65\x79"];
        $Uj = $AS["\163\x6d\154\137\x6c\x6b"];
        $rU = Mo_saml_Local_Util::decrypt($Uj);
        $hb = array("\x63\x6f\x64\x65" => $rU, "\143\x75\163\164\157\155\x65\162\x4b\145\x79" => $zr);
        $UB = json_encode($hb);
        return self::curl_call($ht, $UB, 1);
    }
    function ccl()
    {
        $j2 = Mo_saml_Local_Util::getHostname();
        $ht = $j2 . "\57\155\x6f\141\163\x2f\x72\x65\x73\164\57\x63\165\163\164\x6f\x6d\145\x72\x2f\154\x69\x63\145\156\x73\145";
        $AS = Utilities_SAML::__getDBValuesWOArray("\43\137\137\x6d\151\156\x69\x6f\162\141\x6e\147\x65\137\163\x61\155\x6c\x5f\x63\x75\163\164\x6f\x6d\x65\162\137\144\145\164\141\x69\x6c\x73");
        $zr = $AS["\x63\165\163\164\157\x6d\x65\162\137\x6b\x65\171"];
        $hb = array("\x63\165\163\x74\x6f\x6d\145\x72\111\144" => $zr, "\x61\x70\160\x6c\x69\143\141\164\x69\x6f\156\116\x61\155\x65" => Utilities_SAML::getLicensePlanName());
        $UB = json_encode($hb);
        return self::curl_call($ht, $UB, 1);
    }
    function curl_call($ht, $UB, $or)
    {
        $mJ = curl_init($ht);
        $AS = Utilities_SAML::__getDBValuesWOArray("\x23\137\137\155\151\156\x69\x6f\x72\141\x6e\147\145\137\163\x61\x6d\x6c\x5f\x63\165\x73\x74\157\x6d\145\162\137\x64\145\x74\x61\x69\154\x73");
        $zr = isset($AS["\143\x75\x73\x74\x6f\155\145\162\x5f\x6b\x65\171"]) ? $AS["\x63\165\163\x74\x6f\x6d\x65\162\137\x6b\x65\x79"] : $this->defaultCustomerKey;
        $i1 = isset($AS["\x61\160\x69\137\x6b\145\x79"]) ? $AS["\x61\160\151\137\153\145\171"] : $this->defaultApiKey;
        $Y6 = round(microtime(true) * 1000);
        $BJ = $zr . number_format($Y6, 0, '', '') . $i1;
        $qQ = hash("\x73\150\x61\65\61\x32", $BJ);
        $g2 = "\103\x75\x73\x74\157\155\145\162\x2d\113\x65\171\72\40" . $zr;
        $iF = "\x54\151\155\145\163\x74\141\155\160\x3a\x20" . number_format($Y6, 0, '', '');
        $LE = "\x41\x75\164\150\x6f\162\x69\172\141\164\x69\157\x6e\72\40" . $qQ;
        curl_setopt($mJ, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($mJ, CURLOPT_ENCODING, '');
        curl_setopt($mJ, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($mJ, CURLOPT_AUTOREFERER, true);
        curl_setopt($mJ, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($mJ, CURLOPT_MAXREDIRS, 10);
        curl_setopt($mJ, CURLOPT_HTTPHEADER, array("\103\x6f\x6e\x74\x65\x6e\164\x2d\x54\x79\x70\145\72\x20\141\160\160\154\151\x63\141\164\x69\157\x6e\x2f\152\x73\x6f\156", $g2, $iF, $LE));
        curl_setopt($mJ, CURLOPT_POST, true);
        curl_setopt($mJ, CURLOPT_POSTFIELDS, $UB);
        if (!$or) {
            goto eX;
        }
        $Bi = Utilities_SAML::__getDBValuesWOArray("\43\x5f\x5f\x6d\x69\x6e\x69\157\x72\141\156\147\x65\x5f\163\x61\x6d\154\137\160\x72\x6f\170\x79\x5f\x73\x65\x74\x75\x70");
        $oL = isset($Bi["\x70\x72\x6f\x78\171\137\x68\157\163\164\x5f\x6e\x61\155\x65"]) ? $Bi["\160\x72\157\170\x79\x5f\x68\x6f\163\x74\137\x6e\141\155\x65"] : '';
        $RL = isset($Bi["\160\x6f\162\164\137\x6e\x75\155\142\x65\162"]) ? $Bi["\160\157\x72\x74\x5f\x6e\165\155\142\x65\x72"] : '';
        $XP = isset($Bi["\x75\x73\x65\162\x6e\141\x6d\145"]) ? $Bi["\165\x73\x65\x72\x6e\141\x6d\145"] : '';
        $Vt = isset($Bi["\160\x61\163\x73\x77\157\x72\144"]) ? base64_decode($Bi["\x70\141\163\x73\x77\157\x72\x64"]) : '';
        if (empty($oL)) {
            goto Bc;
        }
        curl_setopt($mJ, CURLOPT_PROXY, $oL);
        curl_setopt($mJ, CURLOPT_PROXYPORT, $RL);
        curl_setopt($mJ, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($mJ, CURLOPT_PROXYUSERPWD, $XP . "\72" . $Vt);
        Bc:
        eX:
        $Ci = curl_exec($mJ);
        if (!curl_errno($mJ)) {
            goto fh;
        }
        echo "\122\x65\x71\165\145\x73\164\40\105\162\x72\x6f\162\x3a" . curl_error($mJ);
        exit;
        fh:
        curl_close($mJ);
        return $Ci;
    }
}
