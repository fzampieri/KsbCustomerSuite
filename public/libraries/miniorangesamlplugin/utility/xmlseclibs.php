<?php


class XMLSecurityKey
{
    const TRIPLEDES_CBC = "\150\164\x74\160\x3a\x2f\57\167\167\167\x2e\x77\63\x2e\157\x72\x67\57\62\x30\x30\61\57\x30\64\x2f\x78\155\x6c\x65\x6e\x63\43\x74\x72\x69\160\154\145\x64\x65\x73\x2d\x63\142\x63";
    const AES128_CBC = "\150\164\x74\x70\x3a\57\57\x77\x77\167\x2e\167\x33\56\x6f\162\x67\x2f\x32\60\60\x31\57\x30\x34\57\x78\x6d\154\145\156\143\43\141\145\163\61\x32\70\x2d\143\142\143";
    const AES192_CBC = "\x68\164\x74\160\72\x2f\x2f\x77\x77\x77\x2e\x77\63\56\x6f\x72\x67\57\62\60\x30\61\57\x30\64\x2f\170\x6d\154\145\x6e\x63\x23\141\145\x73\61\x39\x32\x2d\143\x62\143";
    const AES256_CBC = "\x68\164\x74\x70\x3a\57\57\167\167\x77\x2e\167\x33\56\x6f\x72\147\x2f\62\x30\x30\x31\57\x30\64\57\x78\155\x6c\x65\156\143\43\x61\x65\163\x32\65\66\x2d\143\142\x63";
    const AES128_GCM = "\x68\164\x74\x70\x3a\x2f\x2f\x77\167\167\56\167\x33\x2e\x6f\x72\147\57\62\x30\60\x39\x2f\170\x6d\x6c\x65\156\x63\61\x31\43\x61\145\x73\61\62\x38\55\x67\143\155";
    const AES192_GCM = "\x68\x74\x74\160\x3a\x2f\x2f\x77\167\x77\x2e\x77\63\56\x6f\x72\147\57\62\60\x30\71\57\170\155\x6c\145\x6e\x63\61\x31\43\141\145\x73\x31\71\x32\55\147\x63\x6d";
    const AES256_GCM = "\150\164\164\160\x3a\57\57\167\x77\x77\x2e\167\63\x2e\157\x72\147\x2f\x32\x30\x30\x39\x2f\170\x6d\x6c\x65\156\143\61\61\x23\x61\x65\x73\x32\x35\66\x2d\x67\x63\x6d";
    const RSA_1_5 = "\x68\164\164\x70\72\x2f\x2f\x77\x77\167\x2e\x77\63\56\x6f\x72\x67\57\62\60\60\x31\57\60\x34\57\x78\x6d\154\145\x6e\x63\43\x72\163\141\x2d\x31\x5f\65";
    const RSA_OAEP_MGF1P = "\x68\x74\x74\x70\72\x2f\57\x77\x77\167\x2e\x77\63\56\157\162\x67\x2f\x32\x30\60\x31\57\60\x34\x2f\x78\x6d\x6c\x65\156\x63\43\162\163\x61\55\157\141\x65\160\x2d\155\147\x66\61\x70";
    const RSA_OAEP = "\150\x74\164\x70\72\x2f\x2f\x77\x77\x77\56\167\x33\56\157\162\x67\x2f\x32\x30\x30\x39\57\x78\155\154\x65\x6e\x63\61\x31\x23\162\x73\x61\55\157\141\145\160";
    const DSA_SHA1 = "\150\x74\164\160\x3a\57\57\x77\x77\167\56\x77\x33\x2e\157\x72\x67\x2f\x32\x30\60\60\57\60\71\x2f\170\x6d\154\x64\163\x69\x67\43\x64\163\x61\55\163\x68\141\x31";
    const RSA_SHA1 = "\x68\164\164\160\72\57\x2f\x77\x77\x77\56\x77\63\x2e\157\162\x67\x2f\x32\x30\x30\60\57\60\71\x2f\170\x6d\154\x64\163\151\147\x23\162\x73\141\55\163\x68\141\x31";
    const RSA_SHA256 = "\x68\164\164\x70\72\57\x2f\x77\x77\167\x2e\x77\x33\56\157\162\147\x2f\x32\60\60\x31\x2f\x30\x34\57\170\155\154\144\163\151\x67\55\155\x6f\x72\145\43\x72\163\141\55\x73\150\141\62\x35\66";
    const RSA_SHA384 = "\150\164\x74\x70\72\57\x2f\167\x77\x77\x2e\x77\x33\56\x6f\x72\x67\x2f\62\60\x30\61\57\60\x34\57\170\155\x6c\x64\163\x69\x67\55\155\157\x72\x65\x23\x72\x73\x61\55\x73\x68\x61\63\70\x34";
    const RSA_SHA512 = "\150\164\x74\x70\x3a\57\57\167\167\x77\x2e\x77\63\56\157\162\x67\57\x32\60\60\x31\x2f\x30\x34\x2f\170\x6d\x6c\144\x73\x69\147\55\x6d\157\x72\145\43\162\163\141\55\163\x68\x61\x35\x31\62";
    const HMAC_SHA1 = "\150\164\x74\160\72\x2f\57\167\x77\167\56\167\x33\56\157\x72\x67\x2f\62\x30\x30\x30\57\x30\71\x2f\x78\x6d\x6c\x64\163\151\x67\x23\x68\155\141\143\x2d\163\150\141\x31";
    const AUTHTAG_LENGTH = 16;
    private $cryptParams = array();
    public $type = 0;
    public $key = null;
    public $passphrase = '';
    public $iv = null;
    public $name = null;
    public $keyChain = null;
    public $isEncrypted = false;
    public $encryptedCtx = null;
    public $guid = null;
    private $x509Certificate = null;
    private $X509Thumbprint = null;
    public function __construct($ST, $Tk = null)
    {
        switch ($ST) {
            case self::TRIPLEDES_CBC:
                $this->cryptParams["\x6c\x69\142\162\141\162\171"] = "\x6f\160\145\x6e\x73\163\154";
                $this->cryptParams["\x63\x69\x70\x68\145\x72"] = "\144\145\163\x2d\x65\144\x65\63\x2d\x63\142\x63";
                $this->cryptParams["\164\171\x70\x65"] = "\x73\x79\x6d\x6d\x65\164\x72\x69\x63";
                $this->cryptParams["\x6d\x65\x74\x68\x6f\144"] = "\x68\164\x74\x70\x3a\57\x2f\167\x77\x77\x2e\x77\63\56\x6f\x72\x67\57\62\60\60\61\x2f\60\x34\x2f\170\x6d\x6c\145\156\x63\43\164\162\151\x70\x6c\145\x64\145\x73\55\x63\x62\x63";
                $this->cryptParams["\x6b\x65\x79\163\x69\x7a\x65"] = 24;
                $this->cryptParams["\x62\154\157\x63\x6b\163\x69\x7a\145"] = 8;
                goto GN;
            case self::AES128_CBC:
                $this->cryptParams["\x6c\151\142\162\141\162\171"] = "\x6f\160\145\156\163\163\x6c";
                $this->cryptParams["\x63\151\160\150\x65\162"] = "\141\x65\x73\x2d\x31\x32\70\x2d\x63\x62\x63";
                $this->cryptParams["\164\171\x70\x65"] = "\x73\171\155\155\145\x74\x72\151\x63";
                $this->cryptParams["\155\x65\164\x68\x6f\144"] = "\x68\x74\164\160\x3a\x2f\57\167\x77\x77\56\167\63\56\157\162\147\57\x32\60\x30\61\57\60\x34\57\x78\x6d\x6c\x65\x6e\x63\x23\141\145\163\x31\x32\70\x2d\x63\x62\143";
                $this->cryptParams["\153\145\x79\163\x69\x7a\x65"] = 16;
                $this->cryptParams["\x62\x6c\x6f\x63\153\163\x69\x7a\145"] = 16;
                goto GN;
            case self::AES192_CBC:
                $this->cryptParams["\154\x69\x62\162\141\162\x79"] = "\157\160\x65\x6e\163\x73\154";
                $this->cryptParams["\143\151\160\x68\x65\162"] = "\x61\x65\x73\x2d\61\71\x32\55\x63\142\143";
                $this->cryptParams["\x74\x79\x70\145"] = "\163\171\155\x6d\x65\164\162\151\143";
                $this->cryptParams["\x6d\145\164\x68\157\144"] = "\150\x74\x74\x70\x3a\57\57\167\x77\167\x2e\167\63\x2e\x6f\x72\x67\x2f\x32\60\60\61\57\x30\64\57\x78\155\x6c\x65\156\x63\43\x61\x65\x73\x31\x39\62\55\x63\x62\x63";
                $this->cryptParams["\153\x65\171\163\x69\x7a\145"] = 24;
                $this->cryptParams["\x62\x6c\157\143\x6b\163\151\x7a\x65"] = 16;
                goto GN;
            case self::AES256_CBC:
                $this->cryptParams["\x6c\x69\x62\162\x61\162\171"] = "\x6f\x70\x65\156\163\163\154";
                $this->cryptParams["\143\x69\x70\150\145\162"] = "\141\x65\x73\x2d\x32\x35\66\55\143\142\143";
                $this->cryptParams["\x74\x79\x70\145"] = "\x73\171\x6d\x6d\x65\164\162\x69\x63";
                $this->cryptParams["\x6d\145\164\x68\x6f\x64"] = "\150\164\164\x70\72\x2f\57\x77\167\x77\56\167\63\x2e\157\x72\147\57\x32\x30\x30\61\x2f\x30\x34\x2f\170\155\154\x65\x6e\143\x23\141\x65\x73\62\65\x36\x2d\143\142\x63";
                $this->cryptParams["\153\x65\x79\x73\151\172\x65"] = 32;
                $this->cryptParams["\x62\154\157\x63\x6b\x73\151\x7a\x65"] = 16;
                goto GN;
            case self::AES128_GCM:
                $this->cryptParams["\x6c\x69\142\x72\141\x72\x79"] = "\157\x70\145\x6e\163\163\x6c";
                $this->cryptParams["\143\151\x70\x68\145\162"] = "\x61\x65\x73\55\x31\62\70\x2d\147\x63\x6d";
                $this->cryptParams["\x74\171\x70\x65"] = "\x73\171\155\x6d\145\x74\162\x69\143";
                $this->cryptParams["\155\x65\x74\150\157\144"] = "\x68\x74\x74\x70\x3a\x2f\57\x77\167\167\56\167\x33\x2e\x6f\162\147\x2f\62\x30\60\71\x2f\x78\x6d\154\x65\x6e\x63\x31\x31\x23\x61\145\163\61\62\70\x2d\x67\143\x6d";
                $this->cryptParams["\153\145\171\163\x69\x7a\x65"] = 16;
                $this->cryptParams["\x62\154\x6f\x63\x6b\x73\x69\x7a\145"] = 16;
                goto GN;
            case self::AES192_GCM:
                $this->cryptParams["\154\151\142\x72\x61\x72\171"] = "\157\x70\x65\156\x73\163\x6c";
                $this->cryptParams["\x63\x69\x70\150\x65\x72"] = "\x61\145\x73\x2d\61\x39\x32\55\147\143\155";
                $this->cryptParams["\164\x79\x70\x65"] = "\x73\x79\x6d\155\x65\x74\x72\x69\x63";
                $this->cryptParams["\x6d\x65\164\x68\x6f\144"] = "\150\164\164\160\72\57\x2f\167\167\x77\x2e\x77\63\56\x6f\x72\x67\57\62\x30\x30\71\x2f\x78\155\154\145\x6e\x63\61\x31\43\141\145\x73\x31\x39\62\x2d\147\x63\x6d";
                $this->cryptParams["\x6b\145\171\163\151\x7a\145"] = 24;
                $this->cryptParams["\x62\x6c\157\143\x6b\x73\151\x7a\x65"] = 16;
                goto GN;
            case self::AES256_GCM:
                $this->cryptParams["\154\151\x62\162\141\x72\171"] = "\x6f\160\x65\156\163\x73\x6c";
                $this->cryptParams["\143\x69\x70\150\145\162"] = "\141\145\163\x2d\62\65\x36\55\147\143\155";
                $this->cryptParams["\164\x79\160\145"] = "\x73\171\155\x6d\145\x74\162\x69\143";
                $this->cryptParams["\155\x65\x74\x68\157\144"] = "\x68\164\164\160\x3a\x2f\x2f\167\x77\x77\x2e\167\63\56\x6f\162\147\57\62\x30\x30\x39\x2f\x78\x6d\154\145\156\143\x31\x31\43\141\145\163\x32\x35\x36\x2d\x67\x63\155";
                $this->cryptParams["\x6b\145\171\x73\151\x7a\x65"] = 32;
                $this->cryptParams["\x62\x6c\x6f\x63\153\x73\x69\172\145"] = 16;
                goto GN;
            case self::RSA_1_5:
                $this->cryptParams["\x6c\x69\142\162\x61\162\x79"] = "\157\x70\x65\156\x73\163\154";
                $this->cryptParams["\160\x61\144\144\151\156\147"] = OPENSSL_PKCS1_PADDING;
                $this->cryptParams["\x6d\145\x74\150\x6f\144"] = "\150\x74\164\x70\72\57\x2f\x77\167\167\x2e\167\x33\56\x6f\162\147\57\x32\60\60\x31\x2f\60\64\57\x78\x6d\x6c\145\x6e\x63\43\x72\163\x61\55\61\137\65";
                if (!(is_array($Tk) && !empty($Tk["\x74\x79\x70\145"]))) {
                    goto FU;
                }
                if (!($Tk["\x74\x79\160\145"] == "\x70\165\142\154\x69\x63" || $Tk["\x74\x79\x70\x65"] == "\160\162\151\x76\141\164\145")) {
                    goto B7;
                }
                $this->cryptParams["\164\x79\x70\x65"] = $Tk["\164\171\x70\x65"];
                goto GN;
                B7:
                FU:
                throw new Exception("\x43\x65\x72\x74\151\146\x69\x63\141\x74\x65\x20\42\164\171\x70\145\x22\40\x28\160\x72\x69\166\x61\x74\x65\57\x70\x75\142\154\151\x63\51\40\155\165\163\164\x20\x62\145\40\160\x61\x73\163\x65\144\40\x76\151\x61\40\x70\141\162\x61\x6d\145\164\x65\x72\x73");
            case self::RSA_OAEP_MGF1P:
                $this->cryptParams["\x6c\x69\142\x72\x61\x72\x79"] = "\x6f\x70\145\x6e\x73\163\154";
                $this->cryptParams["\x70\141\144\144\x69\x6e\x67"] = OPENSSL_PKCS1_OAEP_PADDING;
                $this->cryptParams["\x6d\145\164\x68\x6f\x64"] = "\x68\164\x74\x70\x3a\57\57\167\167\167\56\x77\63\56\157\x72\x67\x2f\62\x30\x30\x31\x2f\60\64\57\x78\x6d\x6c\145\156\x63\x23\162\x73\141\x2d\157\x61\145\x70\x2d\155\147\146\x31\x70";
                $this->cryptParams["\150\141\163\150"] = null;
                if (!(is_array($Tk) && !empty($Tk["\164\x79\160\x65"]))) {
                    goto pW;
                }
                if (!($Tk["\164\171\160\145"] == "\x70\165\142\154\x69\x63" || $Tk["\x74\x79\x70\145"] == "\x70\162\151\x76\x61\164\145")) {
                    goto OO;
                }
                $this->cryptParams["\164\171\160\x65"] = $Tk["\164\171\160\145"];
                goto GN;
                OO:
                pW:
                throw new Exception("\x43\x65\x72\x74\151\x66\151\143\141\164\x65\40\42\164\171\160\145\42\40\50\x70\162\x69\166\x61\164\145\x2f\x70\165\x62\154\x69\x63\51\40\155\x75\x73\164\40\142\x65\40\x70\141\163\x73\145\144\x20\166\x69\141\x20\x70\x61\x72\x61\x6d\145\x74\x65\162\163");
            case self::RSA_OAEP:
                $this->cryptParams["\x6c\151\x62\x72\141\x72\x79"] = "\157\x70\x65\x6e\x73\163\154";
                $this->cryptParams["\x70\141\x64\144\x69\x6e\x67"] = OPENSSL_PKCS1_OAEP_PADDING;
                $this->cryptParams["\155\x65\x74\x68\x6f\x64"] = "\150\164\164\160\x3a\x2f\x2f\x77\167\x77\x2e\167\63\56\157\162\x67\x2f\x32\60\60\x39\57\170\155\x6c\x65\x6e\143\x31\61\x23\x72\163\141\55\x6f\x61\x65\x70";
                $this->cryptParams["\x68\141\163\x68"] = "\150\164\164\x70\x3a\x2f\x2f\x77\167\x77\56\x77\63\56\157\x72\147\57\x32\60\x30\x39\57\x78\155\x6c\x65\156\x63\61\61\x23\x6d\x67\x66\x31\x73\150\141\x31";
                if (!(is_array($Tk) && !empty($Tk["\x74\171\x70\145"]))) {
                    goto N5;
                }
                if (!($Tk["\x74\x79\160\145"] == "\x70\x75\x62\x6c\151\143" || $Tk["\x74\171\x70\x65"] == "\160\x72\x69\166\x61\164\x65")) {
                    goto JZ;
                }
                $this->cryptParams["\x74\171\160\x65"] = $Tk["\x74\x79\x70\x65"];
                goto GN;
                JZ:
                N5:
                throw new Exception("\103\145\162\164\151\x66\x69\143\141\x74\145\x20\42\x74\171\x70\145\x22\40\50\x70\162\x69\x76\x61\x74\x65\x2f\x70\x75\142\x6c\x69\x63\51\40\155\165\x73\164\40\x62\x65\40\160\141\163\x73\145\x64\x20\166\x69\x61\x20\x70\x61\x72\x61\155\x65\x74\x65\162\x73");
            case self::RSA_SHA1:
                $this->cryptParams["\x6c\151\142\162\x61\162\x79"] = "\x6f\x70\x65\x6e\163\x73\154";
                $this->cryptParams["\155\145\x74\150\x6f\x64"] = "\x68\164\164\160\x3a\x2f\57\167\167\167\56\167\63\x2e\x6f\x72\147\x2f\x32\x30\x30\x30\x2f\x30\x39\57\x78\x6d\x6c\x64\163\x69\x67\43\x72\163\141\55\x73\150\x61\x31";
                $this->cryptParams["\160\141\144\x64\x69\156\x67"] = OPENSSL_PKCS1_PADDING;
                if (!(is_array($Tk) && !empty($Tk["\x74\x79\x70\x65"]))) {
                    goto KZ;
                }
                if (!($Tk["\x74\171\160\145"] == "\x70\165\x62\154\151\143" || $Tk["\164\x79\160\x65"] == "\160\x72\151\x76\x61\x74\x65")) {
                    goto sc;
                }
                $this->cryptParams["\x74\x79\160\145"] = $Tk["\x74\171\160\145"];
                goto GN;
                sc:
                KZ:
                throw new Exception("\103\x65\162\x74\151\x66\151\143\141\x74\145\x20\42\164\171\x70\145\x22\40\x28\x70\162\x69\x76\x61\164\x65\57\160\x75\142\x6c\x69\x63\51\40\155\x75\x73\164\40\x62\145\x20\160\141\163\163\145\144\x20\x76\151\x61\40\x70\x61\x72\x61\x6d\x65\164\x65\162\163");
            case self::RSA_SHA256:
                $this->cryptParams["\x6c\x69\142\162\x61\162\x79"] = "\x6f\160\x65\x6e\x73\x73\154";
                $this->cryptParams["\155\x65\x74\x68\157\144"] = "\x68\164\164\160\x3a\57\x2f\167\167\x77\56\167\63\x2e\x6f\162\147\57\62\60\x30\x31\x2f\x30\64\x2f\x78\155\154\144\163\x69\x67\x2d\155\x6f\162\145\43\162\x73\141\55\163\150\x61\62\65\x36";
                $this->cryptParams["\160\x61\x64\144\151\156\x67"] = OPENSSL_PKCS1_PADDING;
                $this->cryptParams["\x64\x69\x67\x65\163\164"] = "\x53\110\101\62\x35\66";
                if (!(is_array($Tk) && !empty($Tk["\164\x79\x70\145"]))) {
                    goto XX;
                }
                if (!($Tk["\164\171\160\145"] == "\160\165\x62\154\151\143" || $Tk["\164\171\x70\145"] == "\160\x72\151\x76\x61\x74\x65")) {
                    goto hX;
                }
                $this->cryptParams["\164\x79\160\145"] = $Tk["\x74\171\x70\x65"];
                goto GN;
                hX:
                XX:
                throw new Exception("\x43\145\162\x74\x69\x66\x69\x63\x61\x74\x65\x20\x22\164\x79\160\145\42\40\x28\x70\162\151\x76\x61\164\145\57\x70\x75\x62\x6c\x69\x63\x29\x20\x6d\165\163\x74\40\142\x65\x20\x70\141\x73\x73\x65\144\x20\166\x69\141\40\x70\141\162\141\x6d\x65\164\145\162\x73");
            case self::RSA_SHA384:
                $this->cryptParams["\x6c\x69\x62\162\141\x72\171"] = "\157\160\x65\156\x73\163\x6c";
                $this->cryptParams["\155\x65\x74\x68\157\144"] = "\x68\164\164\x70\72\x2f\x2f\167\x77\x77\x2e\167\63\56\x6f\162\x67\x2f\62\x30\60\61\57\x30\x34\57\x78\x6d\x6c\144\x73\151\147\x2d\x6d\x6f\162\x65\43\x72\x73\141\55\x73\150\x61\63\x38\64";
                $this->cryptParams["\160\141\x64\x64\x69\156\147"] = OPENSSL_PKCS1_PADDING;
                $this->cryptParams["\144\x69\147\x65\x73\x74"] = "\123\x48\101\x33\x38\x34";
                if (!(is_array($Tk) && !empty($Tk["\x74\171\160\x65"]))) {
                    goto r9;
                }
                if (!($Tk["\164\x79\160\145"] == "\160\x75\x62\154\151\143" || $Tk["\x74\171\x70\145"] == "\160\x72\151\166\141\x74\x65")) {
                    goto OD;
                }
                $this->cryptParams["\x74\x79\160\145"] = $Tk["\x74\x79\160\x65"];
                goto GN;
                OD:
                r9:
                throw new Exception("\x43\145\x72\x74\151\x66\151\143\141\x74\145\x20\x22\x74\x79\160\x65\x22\40\50\160\x72\151\166\x61\164\145\x2f\x70\x75\142\154\151\x63\x29\x20\155\165\163\x74\40\x62\x65\x20\160\x61\163\x73\x65\x64\40\x76\x69\x61\40\x70\x61\162\x61\x6d\x65\x74\145\162\x73");
            case self::RSA_SHA512:
                $this->cryptParams["\x6c\x69\142\162\x61\162\171"] = "\x6f\x70\145\156\163\163\x6c";
                $this->cryptParams["\x6d\145\164\150\x6f\144"] = "\150\164\164\x70\72\x2f\57\x77\x77\x77\x2e\x77\63\x2e\157\162\x67\x2f\x32\60\x30\61\57\60\64\x2f\x78\x6d\154\144\x73\x69\x67\55\155\157\162\x65\x23\x72\x73\x61\x2d\163\x68\x61\65\61\62";
                $this->cryptParams["\160\x61\144\144\x69\156\147"] = OPENSSL_PKCS1_PADDING;
                $this->cryptParams["\144\151\x67\145\x73\x74"] = "\x53\x48\101\x35\61\62";
                if (!(is_array($Tk) && !empty($Tk["\x74\x79\160\145"]))) {
                    goto mQ;
                }
                if (!($Tk["\164\171\160\x65"] == "\x70\165\x62\154\x69\143" || $Tk["\164\x79\160\x65"] == "\x70\162\x69\166\x61\x74\x65")) {
                    goto Zf;
                }
                $this->cryptParams["\164\171\x70\145"] = $Tk["\x74\x79\160\x65"];
                goto GN;
                Zf:
                mQ:
                throw new Exception("\103\145\x72\164\x69\146\x69\x63\141\x74\x65\x20\x22\164\x79\160\x65\x22\40\x28\x70\162\x69\x76\141\164\145\x2f\160\165\x62\x6c\x69\x63\51\x20\155\165\163\x74\x20\142\145\40\x70\141\x73\x73\145\x64\x20\x76\x69\141\40\160\x61\162\141\x6d\x65\x74\x65\x72\163");
            case self::HMAC_SHA1:
                $this->cryptParams["\x6c\151\x62\x72\141\162\x79"] = $ST;
                $this->cryptParams["\155\145\164\150\157\144"] = "\x68\x74\164\x70\x3a\x2f\57\x77\x77\167\56\167\63\56\x6f\x72\147\57\62\x30\x30\60\57\60\x39\x2f\x78\155\154\144\x73\x69\147\x23\x68\155\141\x63\55\163\x68\141\61";
                goto GN;
            default:
                throw new Exception("\x49\x6e\x76\x61\154\x69\x64\40\113\x65\x79\40\x54\171\160\145");
        }
        XZ:
        GN:
        $this->type = $ST;
    }
    public function getSymmetricKeySize()
    {
        if (isset($this->cryptParams["\153\145\x79\x73\151\x7a\x65"])) {
            goto fj;
        }
        return null;
        fj:
        return $this->cryptParams["\x6b\145\x79\163\151\x7a\x65"];
    }
    public function generateSessionKey()
    {
        if (isset($this->cryptParams["\153\x65\171\163\x69\172\145"])) {
            goto Ih;
        }
        throw new Exception("\125\156\x6b\x6e\x6f\x77\156\x20\x6b\x65\171\40\x73\151\172\145\x20\x66\157\x72\40\164\171\x70\x65\x20\x22" . $this->type . "\42\56");
        Ih:
        $jY = $this->cryptParams["\153\x65\171\163\x69\172\x65"];
        $Qs = openssl_random_pseudo_bytes($jY);
        if (!($this->type === self::TRIPLEDES_CBC)) {
            goto ER;
        }
        $sx = 0;
        dF:
        if (!($sx < strlen($Qs))) {
            goto lA;
        }
        $Jh = ord($Qs[$sx]) & 0xfe;
        $FW = 1;
        $at = 1;
        uv:
        if (!($at < 8)) {
            goto hn;
        }
        $FW ^= $Jh >> $at & 1;
        an:
        $at++;
        goto uv;
        hn:
        $Jh |= $FW;
        $Qs[$sx] = chr($Jh);
        jB:
        $sx++;
        goto dF;
        lA:
        ER:
        $this->key = $Qs;
        return $Qs;
    }
    public static function getRawThumbprint($Kn)
    {
        $GH = explode("\12", $Kn);
        $GD = '';
        $A2 = false;
        foreach ($GH as $nU) {
            if (!$A2) {
                goto IJ;
            }
            if (!(strncmp($nU, "\55\x2d\x2d\x2d\x2d\105\x4e\x44\x20\103\x45\122\124\x49\106\x49\x43\101\x54\105", 20) == 0)) {
                goto S_;
            }
            goto Q_;
            S_:
            $GD .= trim($nU);
            goto ZO;
            IJ:
            if (!(strncmp($nU, "\x2d\x2d\55\55\x2d\x42\x45\107\x49\x4e\x20\x43\x45\122\x54\x49\x46\x49\x43\101\x54\x45", 22) == 0)) {
                goto ir;
            }
            $A2 = true;
            ir:
            ZO:
            y6:
        }
        Q_:
        if (empty($GD)) {
            goto ld;
        }
        return strtolower(sha1(base64_decode($GD)));
        ld:
        return null;
    }
    public function loadKey($Qs, $YN = false, $Aw = false)
    {
        if ($YN) {
            goto sk;
        }
        $this->key = $Qs;
        goto T0;
        sk:
        $this->key = file_get_contents($Qs);
        T0:
        if ($Aw) {
            goto re;
        }
        $this->x509Certificate = null;
        goto W6;
        re:
        $this->key = openssl_x509_read($this->key);
        openssl_x509_export($this->key, $eJ);
        $this->x509Certificate = $eJ;
        $this->key = $eJ;
        W6:
        if (!($this->cryptParams["\x6c\x69\142\162\x61\162\x79"] == "\x6f\x70\145\156\163\163\154")) {
            goto He;
        }
        switch ($this->cryptParams["\164\171\x70\145"]) {
            case "\160\165\142\154\151\x63":
                if (!$Aw) {
                    goto CS;
                }
                $this->X509Thumbprint = self::getRawThumbprint($this->key);
                CS:
                $this->key = openssl_get_publickey($this->key);
                if ($this->key) {
                    goto LR;
                }
                throw new Exception("\x55\x6e\x61\142\154\x65\40\164\x6f\40\145\170\164\162\x61\x63\164\40\x70\x75\142\154\151\x63\40\153\145\171");
                LR:
                goto R1;
            case "\x70\x72\x69\x76\x61\164\x65":
                $this->key = openssl_get_privatekey($this->key, $this->passphrase);
                goto R1;
            case "\x73\x79\155\155\x65\164\162\151\143":
                if (!(strlen($this->key) < $this->cryptParams["\153\x65\171\163\x69\x7a\x65"])) {
                    goto y2;
                }
                throw new Exception("\113\145\x79\40\155\x75\163\164\40\x63\157\156\164\141\151\x6e\x20\x61\x74\40\154\145\141\163\164\40" . $this->cryptParams["\153\145\x79\x73\151\172\x65"] . "\40\x63\150\141\162\x61\143\x74\x65\x72\163\x20\x66\x6f\x72\x20\164\x68\x69\163\x20\x63\x69\160\150\x65\x72\54\40\x63\157\x6e\164\141\x69\x6e\x73\40" . strlen($this->key));
                y2:
                goto R1;
            default:
                throw new Exception("\x55\x6e\153\156\157\167\x6e\x20\164\171\x70\x65");
        }
        gd:
        R1:
        He:
    }
    private function padISO10126($GD, $dt)
    {
        if (!($dt > 256)) {
            goto nf;
        }
        throw new Exception("\x42\154\x6f\143\x6b\x20\163\151\x7a\145\40\150\x69\x67\x68\x65\162\40\164\150\141\x6e\40\62\x35\x36\40\156\x6f\164\40\141\154\x6c\157\167\x65\x64");
        nf:
        $zD = $dt - strlen($GD) % $dt;
        $KA = chr($zD);
        return $GD . str_repeat($KA, $zD);
    }
    private function unpadISO10126($GD)
    {
        $zD = substr($GD, -1);
        $Sw = ord($zD);
        return substr($GD, 0, -$Sw);
    }
    private function encryptSymmetric($GD)
    {
        $this->iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($this->cryptParams["\x63\151\160\x68\x65\162"]));
        $Zn = null;
        if (in_array($this->cryptParams["\x63\x69\160\x68\145\162"], ["\x61\x65\x73\x2d\61\62\x38\55\x67\x63\155", "\x61\x65\x73\x2d\61\71\x32\55\147\x63\x6d", "\x61\145\163\55\62\x35\66\55\147\x63\155"])) {
            goto tW;
        }
        $GD = $this->padISO10126($GD, $this->cryptParams["\x62\x6c\x6f\143\153\163\151\x7a\145"]);
        $tD = openssl_encrypt($GD, $this->cryptParams["\143\x69\x70\150\145\162"], $this->key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $this->iv);
        goto Bf;
        tW:
        if (!(version_compare(PHP_VERSION, "\x37\x2e\x31\x2e\60") < 0)) {
            goto o6;
        }
        throw new Exception("\x50\x48\120\x20\x37\x2e\x31\x2e\60\40\151\x73\40\x72\x65\161\x75\151\x72\x65\144\x20\x74\x6f\40\x75\x73\x65\40\x41\105\123\40\x47\x43\115\40\141\x6c\147\157\162\151\164\150\155\163");
        o6:
        $Zn = openssl_random_pseudo_bytes(self::AUTHTAG_LENGTH);
        $tD = openssl_encrypt($GD, $this->cryptParams["\x63\x69\160\150\x65\x72"], $this->key, OPENSSL_RAW_DATA, $this->iv, $Zn);
        Bf:
        if (!(false === $tD)) {
            goto dM;
        }
        throw new Exception("\x46\141\151\154\165\x72\145\40\145\x6e\x63\162\x79\x70\164\151\x6e\x67\40\104\x61\x74\141\40\50\x6f\x70\x65\156\163\x73\154\40\x73\171\155\155\x65\x74\x72\151\143\51\40\x2d\x20" . openssl_error_string());
        dM:
        return $this->iv . $tD . $Zn;
    }
    private function decryptSymmetric($GD)
    {
        $FL = openssl_cipher_iv_length($this->cryptParams["\143\x69\x70\150\x65\x72"]);
        $this->iv = substr($GD, 0, $FL);
        $GD = substr($GD, $FL);
        $Zn = null;
        if (in_array($this->cryptParams["\x63\151\x70\150\x65\x72"], ["\x61\x65\163\x2d\61\62\70\55\147\x63\x6d", "\141\145\163\55\x31\71\x32\x2d\147\143\x6d", "\141\145\x73\x2d\x32\65\x36\x2d\x67\143\155"])) {
            goto jj;
        }
        $yX = openssl_decrypt($GD, $this->cryptParams["\x63\151\x70\x68\x65\162"], $this->key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $this->iv);
        goto Ng;
        jj:
        if (!(version_compare(PHP_VERSION, "\67\56\x31\x2e\x30") < 0)) {
            goto jo;
        }
        throw new Exception("\120\x48\x50\x20\x37\x2e\61\56\x30\x20\151\x73\40\162\145\x71\x75\151\162\145\x64\40\x74\157\40\x75\x73\x65\x20\x41\x45\123\x20\107\x43\x4d\x20\141\x6c\147\x6f\162\151\x74\x68\x6d\163");
        jo:
        $Lw = 0 - self::AUTHTAG_LENGTH;
        $Zn = substr($GD, $Lw);
        $GD = substr($GD, 0, $Lw);
        $yX = openssl_decrypt($GD, $this->cryptParams["\x63\x69\160\150\x65\162"], $this->key, OPENSSL_RAW_DATA, $this->iv, $Zn);
        Ng:
        if (!(false === $yX)) {
            goto c_;
        }
        throw new Exception("\106\141\151\x6c\165\162\x65\40\x64\x65\143\x72\x79\160\x74\x69\156\147\40\x44\141\x74\141\40\x28\x6f\160\145\x6e\163\163\154\40\x73\171\155\x6d\x65\x74\x72\151\x63\51\x20\x2d\x20" . openssl_error_string());
        c_:
        return null !== $Zn ? $yX : $this->unpadISO10126($yX);
    }
    private function encryptPublic($GD)
    {
        if (openssl_public_encrypt($GD, $tD, $this->key, $this->cryptParams["\x70\x61\144\144\151\x6e\147"])) {
            goto OB;
        }
        throw new Exception("\106\141\x69\x6c\165\162\145\x20\x65\x6e\x63\162\x79\160\164\151\156\147\40\x44\141\x74\x61\40\50\157\x70\145\x6e\x73\163\x6c\x20\x70\x75\x62\x6c\151\143\x29\40\x2d\x20" . openssl_error_string());
        OB:
        return $tD;
    }
    private function decryptPublic($GD)
    {
        if (openssl_public_decrypt($GD, $yX, $this->key, $this->cryptParams["\x70\x61\x64\144\151\x6e\x67"])) {
            goto U9;
        }
        throw new Exception("\x46\x61\151\x6c\165\x72\145\40\x64\145\x63\x72\171\x70\x74\151\x6e\x67\x20\x44\141\x74\141\40\50\x6f\160\145\156\163\163\154\x20\x70\x75\142\154\x69\x63\x29\x20\x2d\40" . openssl_error_string());
        U9:
        return $yX;
    }
    private function encryptPrivate($GD)
    {
        if (openssl_private_encrypt($GD, $tD, $this->key, $this->cryptParams["\160\x61\144\144\151\x6e\x67"])) {
            goto y3;
        }
        throw new Exception("\106\141\x69\154\x75\162\145\x20\145\x6e\x63\x72\x79\x70\x74\x69\156\x67\40\104\x61\164\141\40\x28\x6f\160\145\x6e\x73\x73\x6c\x20\x70\x72\x69\166\141\x74\145\x29\x20\55\40" . openssl_error_string());
        y3:
        return $tD;
    }
    private function decryptPrivate($GD)
    {
        if (openssl_private_decrypt($GD, $yX, $this->key, $this->cryptParams["\x70\141\x64\144\151\x6e\147"])) {
            goto mB;
        }
        throw new Exception("\106\141\151\x6c\165\x72\x65\x20\x64\145\x63\x72\x79\x70\164\151\156\147\x20\104\x61\x74\x61\40\50\157\160\145\156\163\x73\154\x20\160\162\151\166\141\164\145\51\x20\x2d\40" . openssl_error_string());
        mB:
        return $yX;
    }
    private function signOpenSSL($GD)
    {
        $sn = OPENSSL_ALGO_SHA1;
        if (empty($this->cryptParams["\x64\151\x67\145\x73\164"])) {
            goto Jt;
        }
        $sn = $this->cryptParams["\144\x69\x67\x65\x73\164"];
        Jt:
        if (openssl_sign($GD, $YR, $this->key, $sn)) {
            goto nO;
        }
        throw new Exception("\106\x61\151\x6c\165\x72\x65\x20\123\151\147\156\151\156\x67\x20\x44\x61\x74\141\72\x20" . openssl_error_string() . "\x20\x2d\40" . $sn);
        nO:
        return $YR;
    }
    private function verifyOpenSSL($GD, $YR)
    {
        $sn = OPENSSL_ALGO_SHA1;
        if (empty($this->cryptParams["\x64\x69\147\145\163\164"])) {
            goto Ia;
        }
        $sn = $this->cryptParams["\x64\x69\147\145\x73\x74"];
        Ia:
        return openssl_verify($GD, $YR, $this->key, $sn);
    }
    public function encryptData($GD)
    {
        if (!($this->cryptParams["\154\x69\142\x72\x61\162\171"] === "\x6f\x70\145\156\x73\163\154")) {
            goto M_;
        }
        switch ($this->cryptParams["\164\x79\x70\145"]) {
            case "\163\171\x6d\155\145\x74\x72\151\143":
                return $this->encryptSymmetric($GD);
            case "\160\x75\142\154\151\x63":
                return $this->encryptPublic($GD);
            case "\x70\162\x69\x76\141\164\x65":
                return $this->encryptPrivate($GD);
        }
        iW:
        Dz:
        M_:
    }
    public function decryptData($GD)
    {
        if (!($this->cryptParams["\x6c\x69\x62\162\141\162\171"] === "\157\160\145\x6e\x73\x73\x6c")) {
            goto K9;
        }
        switch ($this->cryptParams["\164\171\x70\x65"]) {
            case "\x73\x79\x6d\155\145\164\x72\151\x63":
                return $this->decryptSymmetric($GD);
            case "\x70\165\x62\x6c\x69\143":
                return $this->decryptPublic($GD);
            case "\160\162\151\x76\x61\x74\145":
                return $this->decryptPrivate($GD);
        }
        Py:
        V7:
        K9:
    }
    public function signData($GD)
    {
        switch ($this->cryptParams["\154\x69\x62\x72\x61\x72\x79"]) {
            case "\x6f\x70\145\156\x73\163\154":
                return $this->signOpenSSL($GD);
            case self::HMAC_SHA1:
                return hash_hmac("\163\150\141\61", $GD, $this->key, true);
        }
        N4:
        rV:
    }
    public function verifySignature($GD, $YR)
    {
        switch ($this->cryptParams["\154\x69\142\x72\x61\x72\171"]) {
            case "\157\160\x65\x6e\163\163\154":
                return $this->verifyOpenSSL($GD, $YR);
            case self::HMAC_SHA1:
                $st = hash_hmac("\163\150\x61\61", $GD, $this->key, true);
                return strcmp($YR, $st) == 0;
        }
        gM:
        WC:
    }
    public function getAlgorith()
    {
        return $this->getAlgorithm();
    }
    public function getAlgorithm()
    {
        return $this->cryptParams["\x6d\145\x74\150\157\144"];
    }
    public static function makeAsnSegment($ST, $x_)
    {
        switch ($ST) {
            case 0x2:
                if (!(ord($x_) > 0x7f)) {
                    goto CU;
                }
                $x_ = chr(0) . $x_;
                CU:
                goto dn;
            case 0x3:
                $x_ = chr(0) . $x_;
                goto dn;
        }
        RU:
        dn:
        $jm = strlen($x_);
        if ($jm < 128) {
            goto Ev;
        }
        if ($jm < 0x100) {
            goto h7;
        }
        if ($jm < 0x10000) {
            goto bL;
        }
        $Uu = null;
        goto dg;
        bL:
        $Uu = sprintf("\45\143\45\x63\x25\143\45\143\x25\x73", $ST, 0x82, $jm / 0x100, $jm % 0x100, $x_);
        dg:
        goto OU;
        h7:
        $Uu = sprintf("\x25\143\x25\x63\45\x63\45\163", $ST, 0x81, $jm, $x_);
        OU:
        goto d0;
        Ev:
        $Uu = sprintf("\45\x63\45\x63\x25\x73", $ST, $jm, $x_);
        d0:
        return $Uu;
    }
    public static function convertRSA($qI, $L_)
    {
        $ek = self::makeAsnSegment(0x2, $L_);
        $Td = self::makeAsnSegment(0x2, $qI);
        $to = self::makeAsnSegment(0x30, $Td . $ek);
        $O_ = self::makeAsnSegment(0x3, $to);
        $xj = pack("\x48\x2a", "\63\60\60\104\x30\66\x30\x39\62\101\70\x36\x34\x38\70\66\106\x37\60\104\x30\61\60\61\60\61\x30\65\60\x30");
        $yt = self::makeAsnSegment(0x30, $xj . $O_);
        $MT = base64_encode($yt);
        $YZ = "\x2d\55\55\x2d\x2d\102\105\107\x49\116\40\120\x55\102\114\x49\x43\x20\113\105\x59\x2d\x2d\x2d\55\x2d\xa";
        $Lw = 0;
        KL:
        if (!($Lt = substr($MT, $Lw, 64))) {
            goto v5;
        }
        $YZ = $YZ . $Lt . "\12";
        $Lw += 64;
        goto KL;
        v5:
        return $YZ . "\x2d\x2d\x2d\x2d\55\105\x4e\x44\40\x50\x55\x42\x4c\111\103\x20\x4b\x45\x59\55\x2d\x2d\x2d\x2d\xa";
    }
    public function serializeKey($SJ)
    {
    }
    public function getX509Certificate()
    {
        return $this->x509Certificate;
    }
    public function getX509Thumbprint()
    {
        return $this->X509Thumbprint;
    }
    public static function fromEncryptedKeyElement(DOMElement $sa)
    {
        $F8 = new XMLSecEnc();
        $F8->setNode($sa);
        if ($uj = $F8->locateKey()) {
            goto SB;
        }
        throw new Exception("\125\x6e\141\x62\154\145\x20\164\157\40\154\x6f\x63\141\164\145\x20\141\154\x67\x6f\162\x69\164\150\x6d\x20\x66\157\162\x20\x74\x68\x69\163\x20\x45\x6e\x63\x72\x79\x70\x74\145\x64\40\113\x65\171");
        SB:
        $uj->isEncrypted = true;
        $uj->encryptedCtx = $F8;
        XMLSecEnc::staticLocateKeyInfo($uj, $sa);
        return $uj;
    }
}
class XMLSecurityDSig
{
    const XMLDSIGNS = "\x68\x74\164\x70\72\x2f\x2f\167\x77\x77\56\167\63\56\157\x72\147\57\62\60\60\x30\57\60\71\57\x78\x6d\x6c\144\163\x69\x67\x23";
    const SHA1 = "\150\x74\x74\x70\72\x2f\x2f\x77\x77\167\x2e\x77\x33\56\x6f\162\147\57\x32\x30\60\x30\57\x30\x39\57\170\155\154\144\x73\151\147\x23\163\150\x61\x31";
    const SHA256 = "\x68\164\x74\x70\72\x2f\x2f\x77\167\x77\x2e\167\63\56\x6f\162\147\x2f\x32\60\60\x31\57\x30\x34\x2f\x78\x6d\x6c\145\x6e\x63\43\x73\150\x61\62\x35\x36";
    const SHA384 = "\150\164\164\x70\72\57\57\167\x77\x77\x2e\167\x33\x2e\x6f\162\147\57\x32\60\x30\x31\x2f\60\x34\x2f\x78\155\x6c\144\x73\x69\x67\x2d\x6d\157\x72\145\x23\x73\x68\x61\x33\x38\x34";
    const SHA512 = "\150\164\x74\x70\x3a\57\x2f\x77\167\167\x2e\x77\x33\x2e\x6f\162\147\57\x32\x30\60\61\57\60\64\57\170\x6d\x6c\145\156\143\43\x73\x68\141\65\61\62";
    const RIPEMD160 = "\x68\164\164\160\72\57\57\167\167\x77\x2e\x77\63\x2e\x6f\x72\147\57\x32\x30\x30\61\x2f\60\64\x2f\x78\x6d\x6c\145\156\143\x23\162\x69\160\x65\x6d\x64\x31\x36\60";
    const C14N = "\150\x74\164\x70\x3a\57\x2f\x77\167\x77\x2e\x77\63\56\157\x72\147\x2f\x54\x52\x2f\x32\60\x30\x31\x2f\122\x45\103\x2d\x78\155\154\55\x63\x31\64\x6e\x2d\x32\x30\x30\61\60\x33\x31\x35";
    const C14N_COMMENTS = "\150\x74\164\160\x3a\57\x2f\167\167\167\x2e\167\63\56\x6f\162\x67\x2f\x54\122\x2f\x32\x30\60\x31\x2f\x52\x45\103\x2d\x78\x6d\x6c\x2d\x63\61\64\x6e\x2d\x32\60\60\x31\60\63\61\65\x23\127\x69\x74\x68\x43\157\155\155\x65\x6e\x74\x73";
    const EXC_C14N = "\150\x74\164\x70\72\57\57\167\167\167\x2e\x77\x33\x2e\x6f\x72\147\57\62\60\60\61\x2f\61\60\57\170\155\154\55\x65\x78\143\x2d\x63\x31\64\156\43";
    const EXC_C14N_COMMENTS = "\150\x74\164\160\x3a\x2f\x2f\x77\167\167\56\x77\63\56\157\x72\x67\57\x32\60\60\x31\57\61\60\57\170\x6d\154\55\x65\x78\143\55\143\x31\64\x6e\x23\127\151\x74\x68\103\x6f\155\155\x65\x6e\x74\x73";
    const template = "\x3c\144\x73\x3a\x53\x69\x67\x6e\141\164\x75\x72\145\40\170\155\x6c\156\163\72\144\x73\75\42\150\x74\164\x70\x3a\57\57\167\x77\167\56\x77\63\x2e\157\x72\x67\x2f\x32\60\60\60\x2f\x30\x39\x2f\170\x6d\x6c\144\x73\x69\x67\x23\42\76\15\12\x20\74\x64\x73\x3a\x53\151\x67\x6e\x65\x64\x49\x6e\146\x6f\76\xd\xa\x20\x20\40\74\144\163\72\123\151\x67\x6e\x61\x74\x75\x72\145\115\145\164\150\x6f\144\x20\57\x3e\xd\12\x20\74\x2f\144\x73\x3a\x53\151\x67\x6e\145\x64\111\x6e\146\157\x3e\xd\xa\40\x20\40\x3c\57\144\x73\72\x53\151\x67\x6e\x61\x74\x75\162\145\76";
    const BASE_TEMPLATE = "\74\123\151\147\x6e\141\x74\x75\x72\145\x20\x78\155\x6c\156\163\x3d\x22\x68\x74\164\x70\72\57\57\x77\167\x77\x2e\x77\x33\x2e\157\162\147\x2f\x32\x30\60\x30\57\60\71\x2f\x78\155\154\x64\x73\x69\x67\43\x22\x3e\xd\12\x20\40\x20\74\x53\x69\x67\156\145\144\x49\x6e\146\x6f\76\xd\xa\x20\x20\x20\x20\x20\x20\x20\x3c\x53\151\147\156\x61\164\x75\x72\145\x4d\x65\164\150\157\144\x20\x2f\76\xd\12\x20\x20\40\74\57\x53\151\x67\156\x65\x64\x49\x6e\146\157\76\15\12\40\40\40\x3c\x2f\x53\x69\x67\156\x61\x74\x75\162\145\76";
    public $sigNode = null;
    public $idKeys = array();
    public $idNS = array();
    private $signedInfo = null;
    private $xPathCtx = null;
    private $canonicalMethod = null;
    private $prefix = '';
    private $searchpfx = "\163\x65\143\x64\163\x69\x67";
    private $validatedNodes = null;
    public function __construct($dq = "\144\163")
    {
        $Gg = self::BASE_TEMPLATE;
        if (empty($dq)) {
            goto RG;
        }
        $this->prefix = $dq . "\x3a";
        $Lq = array("\74\123", "\74\57\x53", "\170\155\x6c\x6e\163\x3d");
        $nc = array("\74{$dq}\x3a\123", "\x3c\x2f{$dq}\72\x53", "\170\x6d\x6c\x6e\163\72{$dq}\x3d");
        $Gg = str_replace($Lq, $nc, $Gg);
        RG:
        $mM = new DOMDocument();
        $mM->loadXML($Gg);
        $this->sigNode = $mM->documentElement;
    }
    private function resetXPathObj()
    {
        $this->xPathCtx = null;
    }
    private function getXPathObj()
    {
        if (!(empty($this->xPathCtx) && !empty($this->sigNode))) {
            goto Td;
        }
        $t_ = new DOMXPath($this->sigNode->ownerDocument);
        $t_->registerNamespace("\x73\x65\x63\x64\163\151\147", self::XMLDSIGNS);
        $this->xPathCtx = $t_;
        Td:
        return $this->xPathCtx;
    }
    public static function generateGUID($dq = "\160\146\x78")
    {
        $ds = md5(uniqid(mt_rand(), true));
        $mp = $dq . substr($ds, 0, 8) . "\x2d" . substr($ds, 8, 4) . "\x2d" . substr($ds, 12, 4) . "\55" . substr($ds, 16, 4) . "\55" . substr($ds, 20, 12);
        return $mp;
    }
    public static function generate_GUID($dq = "\x70\x66\x78")
    {
        return self::generateGUID($dq);
    }
    public function locateSignature($Py, $tG = 0)
    {
        if ($Py instanceof DOMDocument) {
            goto g7;
        }
        $b3 = $Py->ownerDocument;
        goto Bw;
        g7:
        $b3 = $Py;
        Bw:
        if (!$b3) {
            goto en;
        }
        $t_ = new DOMXPath($b3);
        $t_->registerNamespace("\163\145\x63\144\x73\151\147", self::XMLDSIGNS);
        $U4 = "\56\57\57\x73\145\x63\x64\x73\151\x67\x3a\123\x69\147\x6e\x61\164\165\x72\x65";
        $B4 = $t_->query($U4, $Py);
        $this->sigNode = $B4->item($tG);
        $U4 = "\56\57\163\x65\143\144\163\151\147\72\123\151\147\x6e\145\144\x49\x6e\146\157";
        $B4 = $t_->query($U4, $this->sigNode);
        if (!($B4->length > 1)) {
            goto CW;
        }
        throw new Exception("\111\156\x76\141\154\151\x64\x20\x73\x74\162\165\x63\x74\x75\162\145\x20\x2d\x20\x54\x6f\157\x20\x6d\x61\156\x79\40\x53\151\147\x6e\x65\x64\x49\x6e\x66\x6f\x20\x65\154\145\x6d\145\156\164\x73\40\x66\x6f\165\x6e\144");
        CW:
        return $this->sigNode;
        en:
        return null;
    }
    public function createNewSignNode($pV, $H7 = null)
    {
        $b3 = $this->sigNode->ownerDocument;
        if (!is_null($H7)) {
            goto XQ;
        }
        $km = $b3->createElementNS(self::XMLDSIGNS, $this->prefix . $pV);
        goto Sr;
        XQ:
        $km = $b3->createElementNS(self::XMLDSIGNS, $this->prefix . $pV, $H7);
        Sr:
        return $km;
    }
    public function setCanonicalMethod($a3)
    {
        switch ($a3) {
            case "\x68\164\164\160\72\57\57\167\x77\x77\56\x77\x33\56\157\162\147\57\124\122\57\62\x30\x30\61\x2f\x52\105\x43\55\170\155\154\55\x63\x31\64\156\55\x32\x30\60\x31\60\63\61\65":
            case "\x68\164\x74\x70\x3a\x2f\57\x77\x77\167\x2e\167\x33\x2e\157\x72\x67\57\124\x52\57\x32\x30\60\x31\x2f\x52\x45\103\55\170\155\154\x2d\143\x31\x34\x6e\55\x32\60\60\61\x30\x33\x31\65\x23\127\151\164\x68\103\157\155\155\145\x6e\x74\x73":
            case "\150\164\x74\160\x3a\x2f\57\167\x77\x77\56\x77\x33\56\x6f\162\x67\57\x32\x30\60\x31\x2f\61\60\57\170\155\154\55\145\170\143\55\143\61\x34\156\43":
            case "\150\164\x74\160\72\x2f\x2f\x77\x77\x77\x2e\167\63\56\157\x72\147\57\62\60\x30\x31\x2f\x31\x30\57\170\155\154\x2d\145\x78\x63\x2d\x63\61\x34\156\x23\127\x69\x74\150\103\x6f\155\155\145\x6e\x74\163":
                $this->canonicalMethod = $a3;
                goto P9;
            default:
                throw new Exception("\x49\x6e\x76\x61\x6c\x69\x64\40\103\141\156\x6f\x6e\x69\x63\141\x6c\40\115\145\x74\150\x6f\x64");
        }
        jS:
        P9:
        if (!($t_ = $this->getXPathObj())) {
            goto sl;
        }
        $U4 = "\x2e\x2f" . $this->searchpfx . "\x3a\x53\151\147\156\x65\x64\111\156\x66\157";
        $B4 = $t_->query($U4, $this->sigNode);
        if (!($Ev = $B4->item(0))) {
            goto mg;
        }
        $U4 = "\56\57" . $this->searchpfx . "\103\141\x6e\157\x6e\151\143\141\x6c\x69\x7a\141\164\151\x6f\156\115\x65\x74\x68\x6f\x64";
        $B4 = $t_->query($U4, $Ev);
        if ($zM = $B4->item(0)) {
            goto cL;
        }
        $zM = $this->createNewSignNode("\103\x61\x6e\x6f\156\x69\143\x61\x6c\151\172\141\x74\151\157\156\115\x65\164\x68\157\x64");
        $Ev->insertBefore($zM, $Ev->firstChild);
        cL:
        $zM->setAttribute("\x41\x6c\147\x6f\x72\151\x74\150\155", $this->canonicalMethod);
        mg:
        sl:
    }
    private function canonicalizeData($km, $GA, $o1 = null, $C3 = null)
    {
        $kj = false;
        $AC = false;
        switch ($GA) {
            case "\150\164\x74\160\x3a\x2f\57\x77\167\167\x2e\x77\63\x2e\157\x72\x67\57\x54\122\57\x32\60\x30\61\x2f\122\105\x43\x2d\x78\x6d\x6c\55\x63\61\64\156\55\62\x30\x30\x31\60\63\61\65":
                $kj = false;
                $AC = false;
                goto fJ;
            case "\150\164\164\160\72\57\x2f\x77\167\x77\x2e\167\x33\56\x6f\162\147\x2f\x54\x52\x2f\62\60\x30\x31\x2f\x52\105\103\x2d\x78\x6d\x6c\55\143\x31\x34\156\55\x32\60\x30\61\x30\x33\x31\x35\43\x57\151\164\x68\x43\x6f\x6d\x6d\145\x6e\164\x73":
                $AC = true;
                goto fJ;
            case "\x68\164\x74\160\x3a\57\57\x77\x77\167\56\167\63\x2e\x6f\162\147\57\62\x30\60\x31\57\61\x30\57\170\x6d\x6c\55\x65\170\143\55\143\61\64\156\x23":
                $kj = true;
                goto fJ;
            case "\x68\x74\164\160\x3a\x2f\x2f\x77\167\x77\x2e\x77\x33\56\x6f\x72\147\x2f\x32\60\60\61\57\61\x30\x2f\170\x6d\154\x2d\x65\170\x63\55\143\x31\x34\x6e\43\x57\151\164\x68\x43\x6f\155\155\145\156\x74\163":
                $kj = true;
                $AC = true;
                goto fJ;
        }
        hm:
        fJ:
        if (!(is_null($o1) && $km instanceof DOMNode && $km->ownerDocument !== null && $km->isSameNode($km->ownerDocument->documentElement))) {
            goto Cz;
        }
        $sa = $km;
        WZ:
        if (!($V9 = $sa->previousSibling)) {
            goto mh;
        }
        if (!($V9->nodeType == XML_PI_NODE || $V9->nodeType == XML_COMMENT_NODE && $AC)) {
            goto vI;
        }
        goto mh;
        vI:
        $sa = $V9;
        goto WZ;
        mh:
        if (!($V9 == null)) {
            goto xr;
        }
        $km = $km->ownerDocument;
        xr:
        Cz:
        return $km->C14N($kj, $AC, $o1, $C3);
    }
    public function canonicalizeSignedInfo()
    {
        $b3 = $this->sigNode->ownerDocument;
        $GA = null;
        if (!$b3) {
            goto PM;
        }
        $t_ = $this->getXPathObj();
        $U4 = "\x2e\57\x73\x65\143\x64\163\151\147\x3a\123\151\x67\156\145\x64\111\156\146\157";
        $B4 = $t_->query($U4, $this->sigNode);
        if (!($B4->length > 1)) {
            goto Oe;
        }
        throw new Exception("\111\x6e\x76\x61\154\x69\x64\40\x73\164\162\x75\x63\x74\165\162\145\40\x2d\40\x54\x6f\157\40\x6d\141\156\x79\40\123\151\x67\x6e\145\x64\111\x6e\146\x6f\40\x65\x6c\145\155\x65\x6e\164\163\40\x66\x6f\x75\x6e\144");
        Oe:
        if (!($tK = $B4->item(0))) {
            goto Xn;
        }
        $U4 = "\56\x2f\x73\145\143\144\163\151\x67\72\x43\141\x6e\x6f\156\x69\143\141\154\x69\172\x61\164\151\157\x6e\x4d\x65\x74\150\x6f\x64";
        $B4 = $t_->query($U4, $tK);
        $C3 = null;
        if (!($zM = $B4->item(0))) {
            goto mb;
        }
        $GA = $zM->getAttribute("\x41\x6c\147\x6f\162\x69\x74\150\x6d");
        foreach ($zM->childNodes as $km) {
            if (!($km->localName == "\111\x6e\x63\154\165\163\x69\166\145\x4e\x61\x6d\x65\163\x70\x61\x63\145\x73")) {
                goto YD;
            }
            if (!($bw = $km->getAttribute("\120\162\145\x66\x69\x78\x4c\151\x73\164"))) {
                goto QH;
            }
            $Lx = array_filter(explode("\x20", $bw));
            if (!(count($Lx) > 0)) {
                goto zs;
            }
            $C3 = array_merge($C3 ? $C3 : array(), $Lx);
            zs:
            QH:
            YD:
            Ze:
        }
        RS:
        mb:
        $this->signedInfo = $this->canonicalizeData($tK, $GA, null, $C3);
        return $this->signedInfo;
        Xn:
        PM:
        return null;
    }
    public function calculateDigest($U6, $GD, $i5 = true)
    {
        switch ($U6) {
            case self::SHA1:
                $jT = "\163\x68\141\x31";
                goto RQ;
            case self::SHA256:
                $jT = "\163\x68\141\x32\x35\66";
                goto RQ;
            case self::SHA384:
                $jT = "\x73\x68\141\63\70\x34";
                goto RQ;
            case self::SHA512:
                $jT = "\163\150\x61\x35\61\x32";
                goto RQ;
            case self::RIPEMD160:
                $jT = "\162\151\x70\145\x6d\144\x31\66\x30";
                goto RQ;
            default:
                throw new Exception("\103\x61\x6e\156\157\164\x20\x76\x61\154\x69\144\x61\164\145\x20\x64\151\x67\x65\163\x74\72\x20\x55\156\x73\x75\x70\160\x6f\x72\x74\145\144\x20\x41\x6c\147\x6f\162\x69\x74\150\155\x20\x3c{$U6}\x3e");
        }
        NV:
        RQ:
        $au = hash($jT, $GD, true);
        if (!$i5) {
            goto R6;
        }
        $au = base64_encode($au);
        R6:
        return $au;
    }
    public function validateDigest($aT, $GD)
    {
        $t_ = new DOMXPath($aT->ownerDocument);
        $t_->registerNamespace("\x73\x65\x63\144\163\151\147", self::XMLDSIGNS);
        $U4 = "\163\x74\162\151\156\x67\50\56\x2f\x73\x65\143\x64\163\x69\x67\72\x44\x69\147\145\x73\x74\x4d\145\164\150\157\144\x2f\x40\101\154\x67\157\x72\151\x74\x68\x6d\51";
        $U6 = $t_->evaluate($U4, $aT);
        $i1 = $this->calculateDigest($U6, $GD, false);
        $U4 = "\163\x74\162\151\156\147\x28\56\x2f\163\145\143\x64\163\151\147\x3a\x44\x69\147\x65\163\x74\x56\x61\x6c\165\x65\51";
        $jO = $t_->evaluate($U4, $aT);
        return $i1 === base64_decode($jO);
    }
    public function processTransforms($aT, $bI, $x3 = true)
    {
        $GD = $bI;
        $t_ = new DOMXPath($aT->ownerDocument);
        $t_->registerNamespace("\163\x65\x63\x64\x73\x69\147", self::XMLDSIGNS);
        $U4 = "\56\57\x73\145\143\x64\163\x69\x67\x3a\124\x72\141\156\163\x66\157\x72\x6d\x73\x2f\x73\x65\143\x64\x73\x69\147\x3a\x54\162\x61\156\x73\146\157\162\155";
        $N7 = $t_->query($U4, $aT);
        $cu = "\x68\164\164\x70\72\x2f\x2f\x77\167\x77\56\167\x33\56\157\x72\x67\57\124\122\x2f\62\60\60\61\57\122\105\103\55\170\x6d\x6c\x2d\x63\61\64\x6e\55\x32\60\60\x31\x30\63\x31\65";
        $o1 = null;
        $C3 = null;
        foreach ($N7 as $h0) {
            $c4 = $h0->getAttribute("\x41\x6c\147\157\x72\x69\x74\150\155");
            switch ($c4) {
                case "\150\x74\164\160\x3a\57\x2f\x77\x77\x77\56\x77\63\56\157\x72\147\57\62\x30\x30\61\x2f\x31\x30\x2f\170\x6d\154\55\x65\170\x63\x2d\x63\61\64\x6e\x23":
                case "\x68\x74\164\160\72\57\x2f\x77\x77\x77\56\x77\63\x2e\157\x72\147\x2f\x32\60\x30\61\x2f\x31\x30\x2f\170\x6d\x6c\x2d\145\170\143\x2d\143\61\x34\156\43\127\151\x74\150\x43\157\x6d\x6d\x65\156\164\x73":
                    if (!$x3) {
                        goto G9;
                    }
                    $cu = $c4;
                    goto Tg;
                    G9:
                    $cu = "\150\164\164\x70\72\57\57\167\x77\167\x2e\167\63\x2e\x6f\162\x67\57\x32\x30\x30\61\57\61\60\x2f\x78\x6d\154\55\x65\170\143\55\143\61\x34\156\x23";
                    Tg:
                    $km = $h0->firstChild;
                    ty:
                    if (!$km) {
                        goto wQ;
                    }
                    if (!($km->localName == "\x49\156\x63\x6c\x75\163\x69\x76\145\x4e\x61\x6d\x65\x73\160\x61\x63\x65\163")) {
                        goto z0;
                    }
                    if (!($bw = $km->getAttribute("\120\162\145\146\151\x78\114\151\x73\164"))) {
                        goto SK;
                    }
                    $Lx = array();
                    $mx = explode("\x20", $bw);
                    foreach ($mx as $bw) {
                        $Rp = trim($bw);
                        if (empty($Rp)) {
                            goto i0;
                        }
                        $Lx[] = $Rp;
                        i0:
                        zz:
                    }
                    pn:
                    if (!(count($Lx) > 0)) {
                        goto Zu;
                    }
                    $C3 = $Lx;
                    Zu:
                    SK:
                    goto wQ;
                    z0:
                    $km = $km->nextSibling;
                    goto ty;
                    wQ:
                    goto e4;
                case "\x68\164\164\x70\72\x2f\57\167\167\167\x2e\167\x33\56\x6f\x72\x67\x2f\x54\x52\x2f\x32\x30\x30\x31\x2f\x52\x45\103\55\170\155\x6c\55\143\x31\64\x6e\55\x32\x30\60\x31\60\x33\x31\65":
                case "\150\x74\164\160\x3a\57\57\x77\167\x77\x2e\x77\63\56\x6f\162\147\x2f\x54\122\57\62\x30\x30\61\x2f\x52\x45\103\55\x78\155\x6c\x2d\143\x31\x34\x6e\x2d\x32\x30\x30\61\x30\x33\x31\65\x23\127\x69\164\x68\103\157\155\155\x65\156\x74\163":
                    if (!$x3) {
                        goto Ho;
                    }
                    $cu = $c4;
                    goto Rs;
                    Ho:
                    $cu = "\x68\164\x74\x70\x3a\57\x2f\x77\x77\167\x2e\x77\x33\56\157\x72\147\57\124\x52\57\x32\60\60\61\57\122\105\x43\55\x78\x6d\154\55\143\x31\64\x6e\55\x32\60\x30\61\60\63\x31\65";
                    Rs:
                    goto e4;
                case "\x68\x74\x74\x70\72\x2f\x2f\167\167\167\x2e\x77\63\x2e\157\x72\147\x2f\x54\x52\57\61\x39\x39\x39\57\122\105\x43\x2d\170\160\x61\164\x68\55\61\71\71\x39\61\61\61\x36":
                    $km = $h0->firstChild;
                    Qk:
                    if (!$km) {
                        goto No;
                    }
                    if (!($km->localName == "\130\120\141\164\x68")) {
                        goto bn;
                    }
                    $o1 = array();
                    $o1["\x71\165\145\x72\x79"] = "\50\x2e\x2f\x2f\x2e\x20\174\x20\x2e\57\x2f\x40\x2a\40\174\40\x2e\57\x2f\156\x61\155\145\x73\x70\141\143\145\x3a\x3a\52\x29\x5b" . $km->nodeValue . "\135";
                    $o1["\156\141\x6d\145\x73\x70\x61\143\145\x73"] = array();
                    $JJ = $t_->query("\56\x2f\x6e\141\x6d\x65\163\160\141\x63\145\x3a\x3a\x2a", $km);
                    foreach ($JJ as $X9) {
                        if (!($X9->localName != "\170\x6d\154")) {
                            goto hR;
                        }
                        $o1["\156\141\x6d\x65\163\160\x61\143\x65\163"][$X9->localName] = $X9->nodeValue;
                        hR:
                        Iz:
                    }
                    DR:
                    goto No;
                    bn:
                    $km = $km->nextSibling;
                    goto Qk;
                    No:
                    goto e4;
            }
            z5:
            e4:
            Y3:
        }
        Im:
        if (!$GD instanceof DOMNode) {
            goto jR;
        }
        $GD = $this->canonicalizeData($bI, $cu, $o1, $C3);
        jR:
        return $GD;
    }
    public function processRefNode($aT)
    {
        $i6 = null;
        $x3 = true;
        if ($wT = $aT->getAttribute("\x55\x52\111")) {
            goto Tn;
        }
        $x3 = false;
        $i6 = $aT->ownerDocument;
        goto Fb;
        Tn:
        $IZ = parse_url($wT);
        if (!empty($IZ["\160\141\x74\150"])) {
            goto fx;
        }
        if ($Cc = $IZ["\146\162\x61\147\x6d\145\156\164"]) {
            goto C4;
        }
        $i6 = $aT->ownerDocument;
        goto Fm;
        C4:
        $x3 = false;
        $WH = new DOMXPath($aT->ownerDocument);
        if (!($this->idNS && is_array($this->idNS))) {
            goto Fv;
        }
        foreach ($this->idNS as $Tu => $Lk) {
            $WH->registerNamespace($Tu, $Lk);
            oh:
        }
        pE:
        Fv:
        $kP = "\100\111\x64\x3d\x22" . XPath::filterAttrValue($Cc, XPath::DOUBLE_QUOTE) . "\x22";
        if (!is_array($this->idKeys)) {
            goto jL;
        }
        foreach ($this->idKeys as $S0) {
            $kP .= "\x20\x6f\x72\x20\x40" . XPath::filterAttrName($S0) . "\75\42" . XPath::filterAttrValue($Cc, XPath::DOUBLE_QUOTE) . "\x22";
            tl:
        }
        Kk:
        jL:
        $U4 = "\x2f\57\52\x5b" . $kP . "\135";
        $i6 = $WH->query($U4)->item(0);
        Fm:
        fx:
        Fb:
        $GD = $this->processTransforms($aT, $i6, $x3);
        if ($this->validateDigest($aT, $GD)) {
            goto K4;
        }
        return false;
        K4:
        if (!$i6 instanceof DOMNode) {
            goto DX;
        }
        if (!empty($Cc)) {
            goto V_;
        }
        $this->validatedNodes[] = $i6;
        goto x1;
        V_:
        $this->validatedNodes[$Cc] = $i6;
        x1:
        DX:
        return true;
    }
    public function getRefNodeID($aT)
    {
        if (!($wT = $aT->getAttribute("\125\x52\x49"))) {
            goto Ko;
        }
        $IZ = parse_url($wT);
        if (!empty($IZ["\160\x61\x74\150"])) {
            goto La;
        }
        if (!($Cc = $IZ["\x66\x72\x61\x67\x6d\145\156\x74"])) {
            goto jh;
        }
        return $Cc;
        jh:
        La:
        Ko:
        return null;
    }
    public function getRefIDs()
    {
        $Mk = array();
        $t_ = $this->getXPathObj();
        $U4 = "\x2e\57\163\x65\x63\x64\x73\151\147\x3a\123\x69\147\x6e\145\144\x49\156\x66\157\133\x31\x5d\57\x73\x65\143\x64\x73\x69\147\x3a\122\x65\x66\145\162\145\156\143\145";
        $B4 = $t_->query($U4, $this->sigNode);
        if (!($B4->length == 0)) {
            goto Wb;
        }
        throw new Exception("\122\145\x66\145\x72\145\x6e\x63\145\x20\x6e\157\x64\x65\x73\40\156\157\x74\40\146\x6f\165\156\x64");
        Wb:
        foreach ($B4 as $aT) {
            $Mk[] = $this->getRefNodeID($aT);
            FB:
        }
        dw:
        return $Mk;
    }
    public function validateReference()
    {
        $Ve = $this->sigNode->ownerDocument->documentElement;
        if ($Ve->isSameNode($this->sigNode)) {
            goto Np;
        }
        if (!($this->sigNode->parentNode != null)) {
            goto pA;
        }
        $this->sigNode->parentNode->removeChild($this->sigNode);
        pA:
        Np:
        $t_ = $this->getXPathObj();
        $U4 = "\56\x2f\x73\x65\x63\144\163\x69\x67\72\x53\x69\x67\156\145\x64\x49\x6e\x66\157\133\x31\x5d\57\x73\x65\143\x64\x73\151\x67\x3a\122\x65\x66\145\162\145\156\143\x65";
        $B4 = $t_->query($U4, $this->sigNode);
        if (!($B4->length == 0)) {
            goto YO;
        }
        throw new Exception("\x52\145\x66\x65\x72\x65\x6e\x63\145\x20\156\x6f\144\x65\163\x20\156\157\164\x20\146\x6f\165\156\x64");
        YO:
        $this->validatedNodes = array();
        foreach ($B4 as $aT) {
            if ($this->processRefNode($aT)) {
                goto xu;
            }
            $this->validatedNodes = null;
            throw new Exception("\122\145\146\145\162\x65\x6e\x63\145\40\x76\141\x6c\151\144\x61\164\151\157\x6e\x20\146\141\151\154\x65\x64");
            xu:
            ak:
        }
        Xt:
        return true;
    }
    private function addRefInternal($W6, $km, $c4, $ry = null, $ct = null)
    {
        $dq = null;
        $xy = null;
        $iU = "\x49\144";
        $VZ = true;
        $lk = false;
        if (!is_array($ct)) {
            goto yE;
        }
        $dq = empty($ct["\x70\x72\145\146\x69\170"]) ? null : $ct["\160\162\145\146\x69\170"];
        $xy = empty($ct["\x70\x72\145\x66\151\170\137\156\x73"]) ? null : $ct["\x70\x72\x65\146\x69\170\137\x6e\x73"];
        $iU = empty($ct["\151\144\137\x6e\x61\x6d\145"]) ? "\x49\144" : $ct["\x69\x64\x5f\156\x61\x6d\145"];
        $VZ = !isset($ct["\157\x76\x65\x72\x77\x72\x69\x74\145"]) ? true : (bool) $ct["\157\166\145\162\x77\x72\151\x74\x65"];
        $lk = !isset($ct["\x66\157\162\143\x65\137\x75\x72\151"]) ? false : (bool) $ct["\146\157\162\x63\x65\x5f\165\162\x69"];
        yE:
        $bd = $iU;
        if (empty($dq)) {
            goto Hj;
        }
        $bd = $dq . "\72" . $bd;
        Hj:
        $aT = $this->createNewSignNode("\122\145\x66\x65\162\145\x6e\x63\x65");
        $W6->appendChild($aT);
        if (!$km instanceof DOMDocument) {
            goto IC;
        }
        if ($lk) {
            goto k7;
        }
        goto Mz;
        IC:
        $wT = null;
        if ($VZ) {
            goto Rl;
        }
        $wT = $xy ? $km->getAttributeNS($xy, $iU) : $km->getAttribute($iU);
        Rl:
        if (!empty($wT)) {
            goto Cf;
        }
        $wT = self::generateGUID();
        $km->setAttributeNS($xy, $bd, $wT);
        Cf:
        $aT->setAttribute("\125\122\111", "\43" . $wT);
        goto Mz;
        k7:
        $aT->setAttribute("\x55\x52\x49", '');
        Mz:
        $F9 = $this->createNewSignNode("\124\162\x61\156\163\146\157\162\155\x73");
        $aT->appendChild($F9);
        if (is_array($ry)) {
            goto qJ;
        }
        if (!empty($this->canonicalMethod)) {
            goto YC;
        }
        goto iH;
        qJ:
        foreach ($ry as $h0) {
            $Jq = $this->createNewSignNode("\x54\x72\x61\156\163\x66\157\x72\155");
            $F9->appendChild($Jq);
            if (is_array($h0) && !empty($h0["\150\x74\x74\160\72\57\57\x77\167\167\56\167\63\56\x6f\162\147\x2f\124\x52\57\61\x39\x39\x39\57\122\x45\x43\55\170\160\x61\x74\x68\55\61\71\x39\71\x31\61\x31\x36"]) && !empty($h0["\150\x74\164\x70\x3a\57\x2f\x77\x77\167\x2e\167\63\56\x6f\162\x67\57\124\x52\57\x31\71\71\x39\57\x52\105\x43\55\x78\x70\x61\x74\x68\55\61\x39\x39\x39\x31\61\x31\66"]["\x71\165\x65\162\x79"])) {
                goto TT;
            }
            $Jq->setAttribute("\x41\154\147\x6f\162\151\164\150\x6d", $h0);
            goto Kx;
            TT:
            $Jq->setAttribute("\x41\x6c\147\157\162\151\x74\150\x6d", "\x68\x74\164\160\x3a\x2f\57\167\x77\167\x2e\167\x33\x2e\157\x72\x67\x2f\x54\x52\57\61\x39\x39\71\57\x52\x45\103\55\170\160\141\164\150\x2d\x31\71\71\x39\x31\61\61\x36");
            $dR = $this->createNewSignNode("\130\x50\141\164\150", $h0["\x68\164\x74\160\72\57\57\167\x77\167\56\x77\x33\x2e\157\162\x67\x2f\124\122\x2f\x31\71\71\71\x2f\122\105\103\55\x78\160\141\x74\x68\55\x31\71\71\71\x31\x31\61\66"]["\x71\x75\145\162\171"]);
            $Jq->appendChild($dR);
            if (empty($h0["\x68\x74\164\x70\72\57\x2f\167\167\167\56\167\x33\56\x6f\x72\x67\57\124\x52\57\61\71\71\71\57\x52\x45\x43\x2d\170\x70\x61\164\150\55\61\x39\x39\71\61\x31\61\66"]["\156\141\x6d\145\x73\160\141\x63\x65\x73"])) {
                goto oC;
            }
            foreach ($h0["\150\164\x74\160\72\57\57\167\x77\167\56\167\x33\56\157\162\x67\57\124\x52\x2f\x31\71\x39\71\57\x52\105\x43\x2d\x78\160\x61\164\x68\55\x31\71\x39\71\x31\x31\x31\66"]["\156\141\155\x65\x73\160\x61\143\145\x73"] as $dq => $CM) {
                $dR->setAttributeNS("\x68\164\x74\160\x3a\x2f\x2f\x77\x77\167\56\x77\63\56\157\162\147\x2f\62\60\x30\x30\x2f\x78\x6d\154\x6e\163\x2f", "\170\x6d\154\x6e\163\x3a{$dq}", $CM);
                HW:
            }
            oJ:
            oC:
            Kx:
            Fd:
        }
        LB:
        goto iH;
        YC:
        $Jq = $this->createNewSignNode("\x54\162\141\x6e\x73\146\157\x72\155");
        $F9->appendChild($Jq);
        $Jq->setAttribute("\101\x6c\147\x6f\162\151\164\x68\155", $this->canonicalMethod);
        iH:
        $s9 = $this->processTransforms($aT, $km);
        $i1 = $this->calculateDigest($c4, $s9);
        $nu = $this->createNewSignNode("\x44\151\x67\x65\163\x74\115\145\164\150\x6f\144");
        $aT->appendChild($nu);
        $nu->setAttribute("\101\x6c\x67\157\x72\151\x74\150\x6d", $c4);
        $jO = $this->createNewSignNode("\x44\x69\x67\145\x73\x74\x56\x61\x6c\165\145", $i1);
        $aT->appendChild($jO);
    }
    public function addReference($km, $c4, $ry = null, $ct = null)
    {
        if (!($t_ = $this->getXPathObj())) {
            goto EJ;
        }
        $U4 = "\x2e\57\163\x65\x63\144\163\151\x67\x3a\x53\151\147\156\x65\144\x49\x6e\146\x6f";
        $B4 = $t_->query($U4, $this->sigNode);
        if (!($Cz = $B4->item(0))) {
            goto ey;
        }
        $this->addRefInternal($Cz, $km, $c4, $ry, $ct);
        ey:
        EJ:
    }
    public function addReferenceList($mh, $c4, $ry = null, $ct = null)
    {
        if (!($t_ = $this->getXPathObj())) {
            goto uI;
        }
        $U4 = "\x2e\57\163\145\x63\144\x73\x69\147\x3a\x53\151\147\156\145\x64\x49\156\146\x6f";
        $B4 = $t_->query($U4, $this->sigNode);
        if (!($Cz = $B4->item(0))) {
            goto MW;
        }
        foreach ($mh as $km) {
            $this->addRefInternal($Cz, $km, $c4, $ry, $ct);
            zx:
        }
        GY:
        MW:
        uI:
    }
    public function addObject($GD, $sV = null, $YZ = null)
    {
        $Ds = $this->createNewSignNode("\117\x62\152\x65\x63\164");
        $this->sigNode->appendChild($Ds);
        if (empty($sV)) {
            goto in;
        }
        $Ds->setAttribute("\x4d\x69\x6d\x65\x54\171\160\x65", $sV);
        in:
        if (empty($YZ)) {
            goto CH;
        }
        $Ds->setAttribute("\105\156\x63\157\144\151\156\x67", $YZ);
        CH:
        if ($GD instanceof DOMElement) {
            goto w0;
        }
        $LW = $this->sigNode->ownerDocument->createTextNode($GD);
        goto pr;
        w0:
        $LW = $this->sigNode->ownerDocument->importNode($GD, true);
        pr:
        $Ds->appendChild($LW);
        return $Ds;
    }
    public function locateKey($km = null)
    {
        if (!empty($km)) {
            goto ll;
        }
        $km = $this->sigNode;
        ll:
        if ($km instanceof DOMNode) {
            goto QK;
        }
        return null;
        QK:
        if (!($b3 = $km->ownerDocument)) {
            goto RP;
        }
        $t_ = new DOMXPath($b3);
        $t_->registerNamespace("\163\x65\x63\144\163\151\147", self::XMLDSIGNS);
        $U4 = "\163\164\x72\x69\x6e\x67\x28\x2e\x2f\163\145\x63\144\x73\x69\147\72\x53\151\x67\156\x65\x64\111\156\x66\157\x2f\x73\145\143\x64\x73\151\x67\x3a\x53\x69\147\156\141\x74\165\x72\145\115\145\164\x68\x6f\144\x2f\x40\101\154\x67\157\162\151\x74\150\155\x29";
        $c4 = $t_->evaluate($U4, $km);
        if (!$c4) {
            goto SD;
        }
        try {
            $uj = new XMLSecurityKey($c4, array("\164\x79\160\145" => "\160\165\142\x6c\x69\x63"));
        } catch (Exception $gP) {
            return null;
        }
        return $uj;
        SD:
        RP:
        return null;
    }
    public function verify($uj)
    {
        $b3 = $this->sigNode->ownerDocument;
        $t_ = new DOMXPath($b3);
        $t_->registerNamespace("\x73\145\x63\144\x73\x69\147", self::XMLDSIGNS);
        $U4 = "\163\x74\162\x69\156\x67\50\56\57\x73\145\143\144\163\151\x67\x3a\123\x69\147\156\x61\164\x75\x72\145\126\x61\x6c\x75\145\51";
        $p_ = $t_->evaluate($U4, $this->sigNode);
        if (!empty($p_)) {
            goto Qp;
        }
        throw new Exception("\125\x6e\x61\142\154\x65\40\164\157\x20\154\157\x63\141\x74\145\40\x53\x69\x67\x6e\141\x74\165\162\145\126\x61\154\x75\145");
        Qp:
        return $uj->verifySignature($this->signedInfo, base64_decode($p_));
    }
    public function signData($uj, $GD)
    {
        return $uj->signData($GD);
    }
    public function sign($uj, $Yz = null)
    {
        if (!($Yz != null)) {
            goto bA;
        }
        $this->resetXPathObj();
        $this->appendSignature($Yz);
        $this->sigNode = $Yz->lastChild;
        bA:
        if (!($t_ = $this->getXPathObj())) {
            goto Fz;
        }
        $U4 = "\56\57\163\x65\143\144\163\x69\x67\72\123\151\x67\156\x65\x64\111\156\x66\157";
        $B4 = $t_->query($U4, $this->sigNode);
        if (!($Cz = $B4->item(0))) {
            goto JS;
        }
        $U4 = "\x2e\57\163\x65\143\x64\163\x69\147\72\x53\x69\147\156\x61\164\x75\162\x65\115\x65\164\150\x6f\144";
        $B4 = $t_->query($U4, $Cz);
        $N9 = $B4->item(0);
        $N9->setAttribute("\x41\154\147\157\162\x69\164\x68\x6d", $uj->type);
        $GD = $this->canonicalizeData($Cz, $this->canonicalMethod);
        $p_ = base64_encode($this->signData($uj, $GD));
        $sv = $this->createNewSignNode("\x53\151\x67\x6e\141\164\x75\162\145\x56\x61\x6c\x75\x65", $p_);
        if ($gq = $Cz->nextSibling) {
            goto TK;
        }
        $this->sigNode->appendChild($sv);
        goto eK;
        TK:
        $gq->parentNode->insertBefore($sv, $gq);
        eK:
        JS:
        Fz:
    }
    public function appendCert()
    {
    }
    public function appendKey($uj, $SJ = null)
    {
        $uj->serializeKey($SJ);
    }
    public function insertSignature($km, $QP = null)
    {
        $jH = $km->ownerDocument;
        $nx = $jH->importNode($this->sigNode, true);
        if ($QP == null) {
            goto el;
        }
        return $km->insertBefore($nx, $QP);
        goto b_;
        el:
        return $km->insertBefore($nx);
        b_:
    }
    public function appendSignature($TX, $f7 = false)
    {
        $QP = $f7 ? $TX->firstChild : null;
        return $this->insertSignature($TX, $QP);
    }
    public static function get509XCert($Kn, $jA = true)
    {
        $AV = self::staticGet509XCerts($Kn, $jA);
        if (empty($AV)) {
            goto TP;
        }
        return $AV[0];
        TP:
        return '';
    }
    public static function staticGet509XCerts($AV, $jA = true)
    {
        if ($jA) {
            goto fc;
        }
        return array($AV);
        goto XW;
        fc:
        $GD = '';
        $kp = array();
        $GH = explode("\12", $AV);
        $A2 = false;
        foreach ($GH as $nU) {
            if (!$A2) {
                goto Bd;
            }
            if (!(strncmp($nU, "\x2d\x2d\55\x2d\55\105\116\x44\x20\x43\x45\122\124\x49\106\111\x43\101\124\105", 20) == 0)) {
                goto oi;
            }
            $A2 = false;
            $kp[] = $GD;
            $GD = '';
            goto ze;
            oi:
            $GD .= trim($nU);
            goto L7;
            Bd:
            if (!(strncmp($nU, "\55\x2d\55\x2d\x2d\102\x45\107\111\x4e\40\x43\105\122\x54\111\106\111\103\x41\124\105", 22) == 0)) {
                goto RF;
            }
            $A2 = true;
            RF:
            L7:
            ze:
        }
        w8:
        return $kp;
        XW:
    }
    public static function staticAdd509Cert($wN, $Kn, $jA = true, $Ui = false, $t_ = null, $ct = null)
    {
        if (!$Ui) {
            goto SM;
        }
        $Kn = file_get_contents($Kn);
        SM:
        if ($wN instanceof DOMElement) {
            goto Vd;
        }
        throw new Exception("\111\156\x76\141\x6c\x69\144\x20\160\141\x72\145\156\164\40\x4e\x6f\x64\x65\40\160\141\x72\141\155\x65\x74\145\x72");
        Vd:
        $da = $wN->ownerDocument;
        if (!empty($t_)) {
            goto Gx;
        }
        $t_ = new DOMXPath($wN->ownerDocument);
        $t_->registerNamespace("\163\145\x63\144\x73\x69\147", self::XMLDSIGNS);
        Gx:
        $U4 = "\56\57\163\x65\143\144\163\151\147\72\x4b\x65\x79\x49\x6e\146\157";
        $B4 = $t_->query($U4, $wN);
        $VL = $B4->item(0);
        $Ay = '';
        if (!$VL) {
            goto E0;
        }
        $bw = $VL->lookupPrefix(self::XMLDSIGNS);
        if (empty($bw)) {
            goto bl;
        }
        $Ay = $bw . "\x3a";
        bl:
        goto YA;
        E0:
        $bw = $wN->lookupPrefix(self::XMLDSIGNS);
        if (empty($bw)) {
            goto K1;
        }
        $Ay = $bw . "\x3a";
        K1:
        $uk = false;
        $VL = $da->createElementNS(self::XMLDSIGNS, $Ay . "\x4b\145\x79\x49\156\146\x6f");
        $U4 = "\56\x2f\x73\x65\x63\x64\163\x69\147\72\117\142\152\145\143\164";
        $B4 = $t_->query($U4, $wN);
        if (!($sj = $B4->item(0))) {
            goto nc;
        }
        $sj->parentNode->insertBefore($VL, $sj);
        $uk = true;
        nc:
        if ($uk) {
            goto vl;
        }
        $wN->appendChild($VL);
        vl:
        YA:
        $AV = self::staticGet509XCerts($Kn, $jA);
        $HB = $da->createElementNS(self::XMLDSIGNS, $Ay . "\x58\65\x30\x39\104\141\164\x61");
        $VL->appendChild($HB);
        $Z5 = false;
        $Tq = false;
        if (!is_array($ct)) {
            goto V0;
        }
        if (empty($ct["\x69\163\x73\165\145\162\123\x65\162\151\x61\154"])) {
            goto f7;
        }
        $Z5 = true;
        f7:
        if (empty($ct["\x73\x75\142\x6a\145\143\164\x4e\141\155\145"])) {
            goto eT;
        }
        $Tq = true;
        eT:
        V0:
        foreach ($AV as $D9) {
            if (!($Z5 || $Tq)) {
                goto Pq;
            }
            if (!($Zd = openssl_x509_parse("\55\x2d\x2d\x2d\55\102\x45\x47\111\116\x20\x43\105\x52\124\111\x46\x49\103\x41\x54\x45\55\x2d\55\x2d\x2d\12" . chunk_split($D9, 64, "\xa") . "\x2d\55\x2d\55\55\105\116\x44\40\103\x45\122\124\x49\106\111\x43\x41\x54\105\55\x2d\x2d\55\x2d\12"))) {
                goto Wj;
            }
            if (!($Tq && !empty($Zd["\x73\165\x62\x6a\x65\143\x74"]))) {
                goto h4;
            }
            if (is_array($Zd["\x73\165\x62\152\x65\x63\x74"])) {
                goto Fq;
            }
            $Ut = $Zd["\151\163\163\165\145\x72"];
            goto CY;
            Fq:
            $Q9 = array();
            foreach ($Zd["\163\x75\x62\152\x65\x63\164"] as $Qs => $H7) {
                if (is_array($H7)) {
                    goto sB;
                }
                array_unshift($Q9, "{$Qs}\x3d{$H7}");
                goto mq;
                sB:
                foreach ($H7 as $CH) {
                    array_unshift($Q9, "{$Qs}\75{$CH}");
                    zR:
                }
                ve:
                mq:
                Vz:
            }
            Q7:
            $Ut = implode("\54", $Q9);
            CY:
            $SX = $da->createElementNS(self::XMLDSIGNS, $Ay . "\x58\65\60\x39\x53\165\x62\x6a\145\143\164\x4e\x61\x6d\145", $Ut);
            $HB->appendChild($SX);
            h4:
            if (!($Z5 && !empty($Zd["\151\163\x73\x75\x65\162"]) && !empty($Zd["\x73\x65\x72\151\141\154\x4e\x75\x6d\142\145\162"]))) {
                goto Ms;
            }
            if (is_array($Zd["\151\x73\163\165\x65\162"])) {
                goto Wt;
            }
            $Nc = $Zd["\151\163\x73\165\145\x72"];
            goto vC;
            Wt:
            $Q9 = array();
            foreach ($Zd["\151\x73\163\x75\145\x72"] as $Qs => $H7) {
                array_unshift($Q9, "{$Qs}\75{$H7}");
                pR:
            }
            cB:
            $Nc = implode("\x2c", $Q9);
            vC:
            $s_ = $da->createElementNS(self::XMLDSIGNS, $Ay . "\x58\65\x30\x39\111\163\163\165\x65\162\x53\x65\162\x69\141\x6c");
            $HB->appendChild($s_);
            $vs = $da->createElementNS(self::XMLDSIGNS, $Ay . "\x58\65\x30\71\x49\163\163\165\145\x72\116\141\155\x65", $Nc);
            $s_->appendChild($vs);
            $vs = $da->createElementNS(self::XMLDSIGNS, $Ay . "\130\65\60\x39\x53\x65\162\x69\x61\154\x4e\165\155\x62\145\x72", $Zd["\163\x65\162\151\x61\x6c\116\x75\155\142\145\162"]);
            $s_->appendChild($vs);
            Ms:
            Wj:
            Pq:
            $Oc = $da->createElementNS(self::XMLDSIGNS, $Ay . "\x58\65\60\x39\103\x65\x72\164\151\x66\151\x63\x61\164\145", $D9);
            $HB->appendChild($Oc);
            tC:
        }
        Dc:
    }
    public function add509Cert($Kn, $jA = true, $Ui = false, $ct = null)
    {
        if (!($t_ = $this->getXPathObj())) {
            goto bS;
        }
        self::staticAdd509Cert($this->sigNode, $Kn, $jA, $Ui, $t_, $ct);
        bS:
    }
    public function appendToKeyInfo($km)
    {
        $wN = $this->sigNode;
        $da = $wN->ownerDocument;
        $t_ = $this->getXPathObj();
        if (!empty($t_)) {
            goto Ru;
        }
        $t_ = new DOMXPath($wN->ownerDocument);
        $t_->registerNamespace("\x73\145\143\144\163\151\x67", self::XMLDSIGNS);
        Ru:
        $U4 = "\56\57\x73\145\x63\x64\x73\151\147\x3a\x4b\x65\x79\111\x6e\x66\x6f";
        $B4 = $t_->query($U4, $wN);
        $VL = $B4->item(0);
        if ($VL) {
            goto aB;
        }
        $Ay = '';
        $bw = $wN->lookupPrefix(self::XMLDSIGNS);
        if (empty($bw)) {
            goto gD;
        }
        $Ay = $bw . "\72";
        gD:
        $uk = false;
        $VL = $da->createElementNS(self::XMLDSIGNS, $Ay . "\113\145\171\111\156\x66\x6f");
        $U4 = "\x2e\x2f\163\x65\x63\144\163\x69\x67\x3a\117\142\x6a\145\x63\x74";
        $B4 = $t_->query($U4, $wN);
        if (!($sj = $B4->item(0))) {
            goto g1;
        }
        $sj->parentNode->insertBefore($VL, $sj);
        $uk = true;
        g1:
        if ($uk) {
            goto eh;
        }
        $wN->appendChild($VL);
        eh:
        aB:
        $VL->appendChild($km);
        return $VL;
    }
    public function getValidatedNodes()
    {
        return $this->validatedNodes;
    }
}
class XMLSecEnc
{
    const template = "\74\x78\x65\156\143\72\105\x6e\x63\x72\171\x70\164\x65\x64\104\141\164\141\40\170\155\154\156\163\x3a\170\145\x6e\143\x3d\47\150\164\x74\160\72\x2f\57\167\x77\x77\x2e\x77\63\x2e\157\x72\147\x2f\x32\60\60\x31\57\60\64\x2f\170\155\x6c\x65\156\x63\x23\x27\76\xd\12\x20\40\74\x78\145\x6e\143\72\103\151\x70\150\x65\x72\x44\x61\164\x61\76\xd\xa\x20\40\40\x20\40\74\x78\145\x6e\x63\x3a\103\151\x70\x68\x65\162\126\x61\154\x75\145\76\74\57\170\145\x6e\x63\72\x43\151\x70\150\x65\162\x56\141\x6c\165\145\76\15\xa\x20\40\x3c\57\170\x65\x6e\143\x3a\103\x69\160\150\x65\x72\104\x61\164\141\x3e\15\12\40\40\40\74\x2f\170\145\x6e\x63\72\105\x6e\143\x72\x79\x70\164\145\x64\104\x61\x74\x61\76";
    const Element = "\x68\x74\164\160\x3a\57\57\167\167\x77\56\167\63\x2e\x6f\162\x67\57\62\x30\x30\x31\x2f\60\64\57\170\x6d\x6c\145\156\143\43\105\x6c\x65\155\145\156\x74";
    const Content = "\150\x74\x74\x70\72\57\x2f\x77\167\167\x2e\x77\63\x2e\157\x72\147\57\62\60\60\x31\x2f\x30\x34\x2f\x78\x6d\x6c\145\156\143\x23\x43\x6f\156\x74\x65\156\164";
    const URI = 3;
    const XMLENCNS = "\150\x74\x74\x70\72\x2f\x2f\x77\x77\x77\56\167\x33\56\x6f\162\147\57\62\60\60\61\57\60\x34\x2f\x78\x6d\x6c\x65\156\143\x23";
    private $encdoc = null;
    private $rawNode = null;
    public $type = null;
    public $encKey = null;
    private $references = array();
    public function __construct()
    {
        $this->_resetTemplate();
    }
    private function _resetTemplate()
    {
        $this->encdoc = new DOMDocument();
        $this->encdoc->loadXML(self::template);
    }
    public function addReference($pV, $km, $ST)
    {
        if ($km instanceof DOMNode) {
            goto ZX;
        }
        throw new Exception("\44\x6e\x6f\144\145\x20\151\163\40\x6e\x6f\164\40\157\x66\40\164\x79\x70\x65\40\104\x4f\x4d\x4e\157\x64\x65");
        ZX:
        $E1 = $this->encdoc;
        $this->_resetTemplate();
        $HY = $this->encdoc;
        $this->encdoc = $E1;
        $uX = XMLSecurityDSig::generateGUID();
        $sa = $HY->documentElement;
        $sa->setAttribute("\x49\144", $uX);
        $this->references[$pV] = array("\156\x6f\144\145" => $km, "\164\171\160\145" => $ST, "\145\156\x63\x6e\x6f\x64\x65" => $HY, "\162\x65\x66\165\162\x69" => $uX);
    }
    public function setNode($km)
    {
        $this->rawNode = $km;
    }
    public function encryptNode($uj, $nc = true)
    {
        $GD = '';
        if (!empty($this->rawNode)) {
            goto zy;
        }
        throw new Exception("\x4e\157\144\x65\x20\164\157\x20\145\156\143\x72\x79\160\x74\40\150\x61\x73\x20\156\x6f\164\x20\x62\145\145\156\x20\163\x65\164");
        zy:
        if ($uj instanceof XMLSecurityKey) {
            goto YL;
        }
        throw new Exception("\111\156\x76\x61\154\x69\x64\x20\x4b\x65\171");
        YL:
        $b3 = $this->rawNode->ownerDocument;
        $WH = new DOMXPath($this->encdoc);
        $ZA = $WH->query("\x2f\170\145\156\x63\x3a\x45\x6e\143\x72\171\160\x74\145\144\x44\141\164\x61\x2f\x78\145\x6e\143\x3a\x43\151\160\150\145\x72\x44\141\x74\141\x2f\170\145\156\143\x3a\103\x69\x70\150\x65\x72\x56\141\154\x75\x65");
        $Wf = $ZA->item(0);
        if (!($Wf == null)) {
            goto fk;
        }
        throw new Exception("\x45\162\x72\x6f\x72\40\154\157\x63\141\x74\x69\x6e\x67\x20\x43\151\x70\x68\145\162\126\141\154\x75\145\40\145\x6c\145\155\145\156\164\40\167\x69\164\150\x69\156\40\164\x65\x6d\160\x6c\x61\x74\145");
        fk:
        switch ($this->type) {
            case self::Element:
                $GD = $b3->saveXML($this->rawNode);
                $this->encdoc->documentElement->setAttribute("\x54\171\x70\145", self::Element);
                goto UJ;
            case self::Content:
                $Dj = $this->rawNode->childNodes;
                foreach ($Dj as $oX) {
                    $GD .= $b3->saveXML($oX);
                    pX:
                }
                fD:
                $this->encdoc->documentElement->setAttribute("\124\x79\160\x65", self::Content);
                goto UJ;
            default:
                throw new Exception("\x54\171\160\145\x20\151\x73\x20\x63\165\x72\x72\x65\x6e\x74\154\171\x20\x6e\157\x74\40\163\165\x70\160\157\162\x74\145\x64");
        }
        yt:
        UJ:
        $m1 = $this->encdoc->documentElement->appendChild($this->encdoc->createElementNS(self::XMLENCNS, "\170\145\x6e\143\x3a\105\x6e\143\x72\171\x70\164\151\x6f\156\115\x65\164\150\157\144"));
        $m1->setAttribute("\101\154\147\157\x72\x69\x74\x68\155", $uj->getAlgorithm());
        $Wf->parentNode->parentNode->insertBefore($m1, $Wf->parentNode->parentNode->firstChild);
        $Ac = base64_encode($uj->encryptData($GD));
        $H7 = $this->encdoc->createTextNode($Ac);
        $Wf->appendChild($H7);
        if ($nc) {
            goto JV;
        }
        return $this->encdoc->documentElement;
        goto vO;
        JV:
        switch ($this->type) {
            case self::Element:
                if (!($this->rawNode->nodeType == XML_DOCUMENT_NODE)) {
                    goto no;
                }
                return $this->encdoc;
                no:
                $Ib = $this->rawNode->ownerDocument->importNode($this->encdoc->documentElement, true);
                $this->rawNode->parentNode->replaceChild($Ib, $this->rawNode);
                return $Ib;
            case self::Content:
                $Ib = $this->rawNode->ownerDocument->importNode($this->encdoc->documentElement, true);
                Uq:
                if (!$this->rawNode->firstChild) {
                    goto tU;
                }
                $this->rawNode->removeChild($this->rawNode->firstChild);
                goto Uq;
                tU:
                $this->rawNode->appendChild($Ib);
                return $Ib;
        }
        pZ:
        g0:
        vO:
    }
    public function encryptReferences($uj)
    {
        $wB = $this->rawNode;
        $w_ = $this->type;
        foreach ($this->references as $pV => $En) {
            $this->encdoc = $En["\x65\x6e\x63\x6e\x6f\x64\x65"];
            $this->rawNode = $En["\x6e\x6f\x64\x65"];
            $this->type = $En["\164\171\160\145"];
            try {
                $z5 = $this->encryptNode($uj);
                $this->references[$pV]["\x65\156\x63\x6e\x6f\144\145"] = $z5;
            } catch (Exception $gP) {
                $this->rawNode = $wB;
                $this->type = $w_;
                throw $gP;
            }
            cz:
        }
        PJ:
        $this->rawNode = $wB;
        $this->type = $w_;
    }
    public function getCipherValue()
    {
        if (!empty($this->rawNode)) {
            goto GC;
        }
        throw new Exception("\x4e\157\x64\145\x20\164\157\40\144\145\143\162\x79\x70\x74\x20\150\141\163\40\x6e\x6f\164\40\x62\145\145\x6e\x20\x73\145\x74");
        GC:
        $b3 = $this->rawNode->ownerDocument;
        $WH = new DOMXPath($b3);
        $WH->registerNamespace("\x78\x6d\154\145\156\x63\x72", self::XMLENCNS);
        $U4 = "\x2e\x2f\170\155\x6c\x65\156\143\162\72\x43\x69\160\150\145\162\104\x61\164\141\x2f\170\155\154\x65\x6e\143\162\72\x43\151\160\150\x65\x72\x56\141\154\165\x65";
        $B4 = $WH->query($U4, $this->rawNode);
        $km = $B4->item(0);
        if ($km) {
            goto u0;
        }
        return null;
        u0:
        return base64_decode($km->nodeValue);
    }
    public function decryptNode($uj, $nc = true)
    {
        if ($uj instanceof XMLSecurityKey) {
            goto Jw;
        }
        throw new Exception("\111\x6e\166\141\154\x69\144\40\x4b\x65\171");
        Jw:
        $n3 = $this->getCipherValue();
        if ($n3) {
            goto Xx;
        }
        throw new Exception("\x43\141\x6e\156\157\x74\x20\x6c\x6f\x63\x61\164\x65\40\x65\156\x63\162\x79\160\x74\145\144\40\144\x61\x74\x61");
        goto ga;
        Xx:
        $yX = $uj->decryptData($n3);
        if ($nc) {
            goto yv;
        }
        return $yX;
        goto Zm;
        yv:
        switch ($this->type) {
            case self::Element:
                $gl = new DOMDocument();
                $gl->loadXML($yX);
                if (!($this->rawNode->nodeType == XML_DOCUMENT_NODE)) {
                    goto Vj;
                }
                return $gl;
                Vj:
                $Ib = $this->rawNode->ownerDocument->importNode($gl->documentElement, true);
                $this->rawNode->parentNode->replaceChild($Ib, $this->rawNode);
                return $Ib;
            case self::Content:
                if ($this->rawNode->nodeType == XML_DOCUMENT_NODE) {
                    goto Xr;
                }
                $b3 = $this->rawNode->ownerDocument;
                goto OF;
                Xr:
                $b3 = $this->rawNode;
                OF:
                $af = $b3->createDocumentFragment();
                $af->appendXML($yX);
                $SJ = $this->rawNode->parentNode;
                $SJ->replaceChild($af, $this->rawNode);
                return $SJ;
            default:
                return $yX;
        }
        oQ:
        Q0:
        Zm:
        ga:
    }
    public function encryptKey($Th, $BG, $Sx = true)
    {
        if (!(!$Th instanceof XMLSecurityKey || !$BG instanceof XMLSecurityKey)) {
            goto aO;
        }
        throw new Exception("\111\x6e\x76\141\x6c\x69\144\40\x4b\x65\171");
        aO:
        $Gx = base64_encode($Th->encryptData($BG->key));
        $YA = $this->encdoc->documentElement;
        $sF = $this->encdoc->createElementNS(self::XMLENCNS, "\x78\145\156\143\x3a\105\156\x63\162\x79\x70\164\145\x64\x4b\x65\171");
        if ($Sx) {
            goto iS;
        }
        $this->encKey = $sF;
        goto o4;
        iS:
        $VL = $YA->insertBefore($this->encdoc->createElementNS("\x68\x74\x74\x70\72\x2f\57\x77\x77\167\56\167\63\x2e\x6f\x72\x67\57\62\60\x30\60\x2f\x30\x39\x2f\x78\155\154\x64\x73\151\147\x23", "\x64\163\x69\x67\72\x4b\x65\171\111\x6e\x66\x6f"), $YA->firstChild);
        $VL->appendChild($sF);
        o4:
        $m1 = $sF->appendChild($this->encdoc->createElementNS(self::XMLENCNS, "\170\145\156\x63\72\105\x6e\x63\x72\171\160\164\x69\x6f\x6e\115\x65\164\150\157\144"));
        $m1->setAttribute("\x41\154\147\157\162\151\x74\150\x6d", $Th->getAlgorith());
        if (empty($Th->name)) {
            goto md;
        }
        $VL = $sF->appendChild($this->encdoc->createElementNS("\x68\164\x74\x70\72\x2f\57\x77\x77\167\x2e\167\63\56\157\x72\x67\x2f\62\60\60\x30\x2f\60\x39\x2f\x78\155\154\144\x73\151\x67\x23", "\x64\x73\151\x67\72\113\x65\171\x49\156\146\x6f"));
        $VL->appendChild($this->encdoc->createElementNS("\150\164\164\160\x3a\57\57\x77\167\167\56\167\x33\x2e\157\x72\x67\x2f\x32\60\60\60\57\60\x39\x2f\x78\155\154\144\163\x69\147\x23", "\144\163\151\147\72\113\145\171\x4e\141\155\145", $Th->name));
        md:
        $Jk = $sF->appendChild($this->encdoc->createElementNS(self::XMLENCNS, "\x78\145\x6e\x63\72\x43\151\160\150\x65\x72\x44\141\164\141"));
        $Jk->appendChild($this->encdoc->createElementNS(self::XMLENCNS, "\170\x65\x6e\143\72\103\151\160\150\145\162\126\141\x6c\165\x65", $Gx));
        if (!(is_array($this->references) && count($this->references) > 0)) {
            goto KG;
        }
        $YE = $sF->appendChild($this->encdoc->createElementNS(self::XMLENCNS, "\170\x65\x6e\143\72\122\145\x66\x65\x72\145\156\x63\145\x4c\151\163\x74"));
        foreach ($this->references as $pV => $En) {
            $uX = $En["\x72\x65\146\165\x72\151"];
            $S3 = $YE->appendChild($this->encdoc->createElementNS(self::XMLENCNS, "\170\145\156\x63\x3a\x44\141\164\x61\122\x65\x66\145\x72\x65\156\143\x65"));
            $S3->setAttribute("\125\x52\x49", "\x23" . $uX);
            XL:
        }
        ic:
        KG:
        return;
    }
    public function decryptKey($sF)
    {
        if ($sF->isEncrypted) {
            goto I9;
        }
        throw new Exception("\113\145\x79\40\x69\163\40\156\157\164\x20\105\x6e\x63\162\171\x70\x74\x65\144");
        I9:
        if (!empty($sF->key)) {
            goto jf;
        }
        throw new Exception("\x4b\x65\171\40\151\163\x20\x6d\151\163\x73\151\156\147\x20\144\141\x74\141\x20\164\x6f\40\160\145\x72\146\157\162\155\40\x74\150\x65\40\x64\145\143\162\x79\160\164\x69\157\156");
        jf:
        return $this->decryptNode($sF, false);
    }
    public function locateEncryptedData($sa)
    {
        if ($sa instanceof DOMDocument) {
            goto VB;
        }
        $b3 = $sa->ownerDocument;
        goto by;
        VB:
        $b3 = $sa;
        by:
        if (!$b3) {
            goto WQ;
        }
        $t_ = new DOMXPath($b3);
        $U4 = "\57\57\52\133\x6c\157\x63\141\154\x2d\x6e\x61\x6d\x65\x28\x29\75\47\105\156\143\x72\x79\x70\164\x65\x64\104\x61\x74\x61\x27\x20\141\156\144\x20\x6e\x61\x6d\x65\x73\x70\x61\x63\145\x2d\x75\x72\151\x28\x29\x3d\47" . self::XMLENCNS . "\47\x5d";
        $B4 = $t_->query($U4);
        return $B4->item(0);
        WQ:
        return null;
    }
    public function locateKey($km = null)
    {
        if (!empty($km)) {
            goto hf;
        }
        $km = $this->rawNode;
        hf:
        if ($km instanceof DOMNode) {
            goto QU;
        }
        return null;
        QU:
        if (!($b3 = $km->ownerDocument)) {
            goto VP;
        }
        $t_ = new DOMXPath($b3);
        $t_->registerNamespace("\130\115\114\123\145\143\x45\156\143", self::XMLENCNS);
        $U4 = "\x2e\57\x2f\x58\x4d\x4c\123\145\x63\x45\x6e\x63\72\105\156\x63\162\x79\x70\164\x69\x6f\156\115\x65\x74\x68\157\x64";
        $B4 = $t_->query($U4, $km);
        if (!($bR = $B4->item(0))) {
            goto rh;
        }
        $b9 = $bR->getAttribute("\101\154\x67\x6f\x72\151\x74\150\155");
        try {
            $uj = new XMLSecurityKey($b9, array("\x74\x79\160\145" => "\x70\x72\x69\x76\141\164\145"));
        } catch (Exception $gP) {
            return null;
        }
        return $uj;
        rh:
        VP:
        return null;
    }
    public static function staticLocateKeyInfo($oJ = null, $km = null)
    {
        if (!(empty($km) || !$km instanceof DOMNode)) {
            goto UX;
        }
        return null;
        UX:
        $b3 = $km->ownerDocument;
        if ($b3) {
            goto zN;
        }
        return null;
        zN:
        $t_ = new DOMXPath($b3);
        $t_->registerNamespace("\130\115\x4c\123\145\143\x45\156\x63", self::XMLENCNS);
        $t_->registerNamespace("\x78\x6d\x6c\163\x65\x63\x64\x73\151\x67", XMLSecurityDSig::XMLDSIGNS);
        $U4 = "\x2e\57\x78\155\154\163\x65\143\x64\x73\151\147\x3a\x4b\145\171\x49\x6e\x66\x6f";
        $B4 = $t_->query($U4, $km);
        $bR = $B4->item(0);
        if ($bR) {
            goto wj;
        }
        return $oJ;
        wj:
        foreach ($bR->childNodes as $oX) {
            switch ($oX->localName) {
                case "\x4b\145\171\116\x61\155\x65":
                    if (empty($oJ)) {
                        goto T9;
                    }
                    $oJ->name = $oX->nodeValue;
                    T9:
                    goto LY;
                case "\x4b\145\x79\126\141\x6c\x75\145":
                    foreach ($oX->childNodes as $qJ) {
                        switch ($qJ->localName) {
                            case "\104\123\x41\x4b\x65\171\126\141\x6c\165\145":
                                throw new Exception("\x44\x53\x41\113\145\171\126\141\154\x75\145\x20\x63\x75\162\x72\145\156\164\154\171\x20\156\x6f\x74\x20\x73\x75\160\160\157\162\164\x65\x64");
                            case "\x52\x53\101\113\145\171\126\x61\154\165\x65":
                                $qI = null;
                                $L_ = null;
                                if (!($yU = $qJ->getElementsByTagName("\115\157\144\165\154\165\163")->item(0))) {
                                    goto eQ;
                                }
                                $qI = base64_decode($yU->nodeValue);
                                eQ:
                                if (!($u7 = $qJ->getElementsByTagName("\x45\x78\x70\x6f\156\x65\156\164")->item(0))) {
                                    goto zW;
                                }
                                $L_ = base64_decode($u7->nodeValue);
                                zW:
                                if (!(empty($qI) || empty($L_))) {
                                    goto rm;
                                }
                                throw new Exception("\115\x69\x73\x73\x69\x6e\x67\x20\115\x6f\x64\165\x6c\165\x73\40\157\x72\40\x45\x78\160\157\x6e\145\156\x74");
                                rm:
                                $f3 = XMLSecurityKey::convertRSA($qI, $L_);
                                $oJ->loadKey($f3);
                                goto aC;
                        }
                        Xl:
                        aC:
                        e1:
                    }
                    Kh:
                    goto LY;
                case "\x52\x65\x74\162\x69\x65\x76\x61\x6c\x4d\145\x74\x68\x6f\x64":
                    $ST = $oX->getAttribute("\124\171\160\x65");
                    if (!($ST !== "\150\x74\x74\x70\72\x2f\x2f\x77\167\167\56\x77\x33\x2e\157\x72\147\57\x32\x30\60\61\57\x30\64\x2f\x78\x6d\x6c\x65\x6e\143\x23\x45\x6e\x63\162\x79\x70\164\x65\x64\x4b\x65\x79")) {
                        goto hd;
                    }
                    goto LY;
                    hd:
                    $wT = $oX->getAttribute("\125\x52\111");
                    if (!($wT[0] !== "\43")) {
                        goto uH;
                    }
                    goto LY;
                    uH:
                    $RW = substr($wT, 1);
                    $U4 = "\57\x2f\130\115\x4c\x53\x65\x63\105\156\x63\x3a\105\156\x63\162\x79\x70\x74\145\144\113\145\171\x5b\x40\111\x64\x3d\42" . XPath::filterAttrValue($RW, XPath::DOUBLE_QUOTE) . "\x22\135";
                    $jP = $t_->query($U4)->item(0);
                    if ($jP) {
                        goto u1;
                    }
                    throw new Exception("\125\156\141\x62\154\x65\40\164\x6f\40\x6c\157\143\x61\x74\145\x20\105\156\143\x72\171\x70\164\x65\x64\113\x65\x79\x20\167\151\164\150\40\x40\111\144\x3d\x27{$RW}\47\x2e");
                    u1:
                    return XMLSecurityKey::fromEncryptedKeyElement($jP);
                case "\105\x6e\x63\x72\x79\x70\x74\145\x64\x4b\145\x79":
                    return XMLSecurityKey::fromEncryptedKeyElement($oX);
                case "\130\65\x30\71\104\x61\164\x61":
                    if (!($RF = $oX->getElementsByTagName("\x58\x35\x30\71\103\x65\x72\164\x69\x66\x69\143\x61\x74\x65"))) {
                        goto ue;
                    }
                    if (!($RF->length > 0)) {
                        goto kl;
                    }
                    $j9 = $RF->item(0)->textContent;
                    $j9 = str_replace(array("\xd", "\12", "\40"), '', $j9);
                    $j9 = "\55\55\55\x2d\55\102\x45\107\111\x4e\x20\x43\x45\x52\x54\111\106\111\x43\x41\124\x45\x2d\x2d\55\x2d\x2d\xa" . chunk_split($j9, 64, "\xa") . "\55\55\55\x2d\55\x45\116\104\x20\x43\x45\122\124\x49\x46\x49\103\101\124\x45\x2d\55\x2d\55\55\xa";
                    $oJ->loadKey($j9, false, true);
                    kl:
                    ue:
                    goto LY;
            }
            My:
            LY:
            JD:
        }
        KV:
        return $oJ;
    }
    public function locateKeyInfo($oJ = null, $km = null)
    {
        if (!empty($km)) {
            goto yF;
        }
        $km = $this->rawNode;
        yF:
        return self::staticLocateKeyInfo($oJ, $km);
    }
}
class XPath
{
    const ALPHANUMERIC = "\x5c\x77\134\x64";
    const NUMERIC = "\134\144";
    const LETTERS = "\134\167";
    const EXTENDED_ALPHANUMERIC = "\x5c\x77\134\144\134\163\x5c\x2d\137\x3a\134\56";
    const SINGLE_QUOTE = "\x27";
    const DOUBLE_QUOTE = "\42";
    const ALL_QUOTES = "\133\47\x22\135";
    public static function filterAttrValue($H7, $lq = self::ALL_QUOTES)
    {
        return preg_replace("\x23" . $lq . "\x23", '', $H7);
    }
    public static function filterAttrName($pV, $MJ = self::EXTENDED_ALPHANUMERIC)
    {
        return preg_replace("\x23\133\x5e" . $MJ . "\x5d\43", '', $pV);
    }
}
