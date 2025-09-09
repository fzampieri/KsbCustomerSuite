<?php


class Mo_saml_Local_Util
{
    public static function is_customer_registered()
    {
        $bV = Utilities_SAML::__getDBValuesWOArray("\43\137\x5f\x6d\x69\156\x69\157\x72\141\156\147\145\x5f\x73\141\x6d\x6c\137\x63\165\x73\164\157\155\x65\162\x5f\x64\145\x74\x61\151\x6c\163");
        $cU = $bV["\145\x6d\141\x69\x6c"];
        $zr = $bV["\143\165\163\164\x6f\155\x65\x72\x5f\x6b\x65\x79"];
        if (!$cU || !$zr || !is_numeric(trim($zr))) {
            goto lc;
        }
        return 1;
        goto Rl;
        lc:
        return 0;
        Rl:
    }
    public static function checkEmptyOrNull($wk)
    {
        if (!(!isset($wk) || empty($wk))) {
            goto Rb;
        }
        return true;
        Rb:
        return false;
    }
    public static function is_curl_installed()
    {
        if (in_array("\x63\x75\x72\154", get_loaded_extensions())) {
            goto k8;
        }
        return 0;
        goto B2;
        k8:
        return 1;
        B2:
    }
    public static function is_extension_installed($Vp)
    {
        if (in_array($Vp, get_loaded_extensions())) {
            goto QQ;
        }
        return false;
        goto rX;
        QQ:
        return true;
        rX:
    }
    public static function encrypt($iv)
    {
        $iv = stripcslashes($iv);
        if (Mo_saml_Local_Util::is_extension_installed("\157\160\145\156\x73\x73\154")) {
            goto Jg;
        }
        return;
        Jg:
        $AS = Utilities_SAML::__getDBValuesWOArray("\x23\x5f\x5f\155\x69\156\x69\157\x72\x61\x6e\147\x65\137\163\x61\155\x6c\x5f\x63\x75\x73\164\x6f\x6d\x65\162\137\x64\x65\164\x61\151\x6c\x73");
        $IZ = $AS["\x63\165\163\x74\x6f\x6d\x65\162\137\164\157\x6b\145\x6e"];
        return base64_encode(openssl_encrypt($iv, "\141\x65\x73\x2d\x31\62\x38\55\x65\143\x62", $IZ, OPENSSL_RAW_DATA));
    }
    public static function decrypt($wk)
    {
        if (Mo_saml_Local_Util::is_extension_installed("\x6f\160\x65\x6e\x73\x73\154")) {
            goto tX;
        }
        return;
        tX:
        $AS = Utilities_SAML::__getDBValuesWOArray("\x23\x5f\x5f\x6d\151\x6e\x69\157\162\141\156\147\x65\137\x73\141\x6d\154\137\143\165\163\164\x6f\155\x65\x72\137\x64\x65\164\x61\151\x6c\x73");
        $IZ = $AS["\x63\x75\x73\164\x6f\x6d\x65\162\137\x74\157\x6b\145\x6e"];
        $O1 = rtrim(openssl_decrypt(base64_decode($wk), "\141\145\x73\x2d\x31\62\70\x2d\145\x63\x62", $IZ, OPENSSL_RAW_DATA), "\x0");
        return trim($O1, "\x0\56\56\32");
    }
    public static function encrypt_value($iv)
    {
        if (Mo_saml_Local_Util::is_extension_installed("\x6f\x70\x65\x6e\163\x73\154")) {
            goto hc;
        }
        return;
        hc:
        $AS = Utilities_SAML::_genericGetDBValues("\43\x5f\137\x6d\151\156\x69\x6f\x72\x61\x6e\x67\x65\137\163\141\155\154\x5f\143\165\163\164\157\x6d\145\162\x5f\x64\145\x74\x61\x69\154\x73");
        $IZ = $AS["\x63\x75\163\x74\x6f\155\x65\162\137\164\157\x6b\x65\156"];
        return base64_encode(openssl_encrypt($iv, "\x61\x65\x73\x2d\61\x32\70\55\145\x63\142", $IZ, OPENSSL_RAW_DATA));
    }
    public static function decrypt_value($wk)
    {
        if (Mo_saml_Local_Util::is_extension_installed("\x6f\160\x65\x6e\x73\x73\154")) {
            goto LC;
        }
        return;
        LC:
        $AS = Utilities_SAML::_genericGetDBValues("\x23\137\x5f\155\151\x6e\x69\x6f\x72\x61\x6e\x67\145\137\163\x61\155\154\x5f\x63\x75\x73\164\x6f\x6d\145\x72\137\144\x65\164\141\151\154\163");
        $IZ = $AS["\143\165\163\164\x6f\155\145\x72\x5f\164\157\153\145\156"];
        return openssl_decrypt(base64_decode(strval($wk)), "\141\145\x73\55\x31\62\70\55\145\143\x62", $IZ, OPENSSL_RAW_DATA);
    }
    public static function getHostname()
    {
        return "\150\164\164\160\163\72\x2f\57\154\157\x67\x69\156\56\170\145\143\165\x72\x69\x66\171\56\x63\x6f\x6d";
    }
    public static function getCustomertoken()
    {
        $AS = Utilities_SAML::__getDBValuesWOArray("\43\x5f\x5f\155\x69\156\151\x6f\162\x61\156\x67\145\x5f\163\141\155\154\137\x63\165\x73\164\157\x6d\x65\162\137\x64\x65\x74\141\x69\154\163");
        $kP = $AS["\x63\165\163\x74\x6f\155\x65\x72\x5f\x74\157\x6b\145\156"];
        return $kP;
    }
    public static function getCustomerKey()
    {
        $AS = Utilities_SAML::__getDBValuesWOArray("\x23\137\137\x6d\x69\156\151\157\x72\x61\156\x67\x65\137\x73\x61\155\x6c\137\143\165\x73\x74\157\x6d\x65\162\137\144\145\164\141\x69\154\x73");
        $gB = $AS["\x63\165\x73\164\157\155\x65\x72\x5f\153\x65\171"];
        return $gB;
    }
    public static function check($kp)
    {
        if (empty($kp)) {
            goto P6;
        }
        return Mo_saml_Local_Util::decrypt($kp);
        goto ur;
        P6:
        return '';
        ur:
    }
    public static function sanitize_certificate($r2)
    {
        $r2 = preg_replace("\57\x5b\xd\xa\135\53\57", '', $r2);
        $r2 = str_replace("\55", '', $r2);
        $r2 = str_replace("\102\105\107\111\116\40\x43\105\122\x54\x49\x46\111\x43\x41\124\x45", '', $r2);
        $r2 = str_replace("\105\116\x44\40\x43\105\x52\x54\111\x46\111\x43\101\x54\x45", '', $r2);
        $r2 = str_replace("\x20", '', $r2);
        $r2 = chunk_split($r2, 64, "\15\xa");
        $r2 = "\55\55\55\x2d\x2d\102\105\107\x49\116\40\103\x45\x52\x54\111\x46\111\103\101\x54\x45\x2d\55\x2d\x2d\x2d\xd\12" . $r2 . "\55\55\x2d\x2d\x2d\105\x4e\104\x20\103\105\x52\124\x49\x46\111\103\x41\124\105\55\55\x2d\x2d\55";
        return $r2;
    }
    public static function showDashboardNotification()
    {
        $hP = Utilities_SAML::getExpiryDate();
        $UK = isset($hP) ? date("\x46\x20\152\54\x20\131\x2c\x20\147\x3a\x69\40\141", strtotime($hP)) : '';
        $xU = Utilities_SAML::checkIsLicenseExpired();
        $A4 = Utilities_SAML::getJoomlaCmsVersion();
        $A4 = substr($A4, 0, 3);
        if (!($A4 < 4.0)) {
            goto B3;
        }
        $Lq = Utilities_SAML::renewalMessage($xU, $UK, "\152\x6f\x6f\x6d\x6c\141\x5f\63");
        echo $Lq;
        B3:
    }
    public static function check_special_character_in_url($ht)
    {
        $R7 = preg_match("\57\x5b\47\x5e\302\243\x24\45\x26\52\50\51\x7d\173\x40\x23\176\77\x3e\74\x3e\x2c\174\x3d\x5f\53\xc2\254\x2d\x5d\57", $ht);
        if ($R7) {
            goto yw;
        }
        return $ht;
        goto mF;
        yw:
        return urldecode($ht);
        mF:
    }
}
