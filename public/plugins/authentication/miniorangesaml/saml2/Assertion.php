<?php


class SAML2_Assertion
{
    private $id;
    private $issueInstant;
    private $issuer;
    private $nameId;
    private $encryptedNameId;
    private $encryptedAttribute;
    private $encryptionKey;
    private $notBefore;
    private $notOnOrAfter;
    private $validAudiences;
    private $sessionNotOnOrAfter;
    private $sessionIndex;
    private $authnInstant;
    private $authnContextClassRef;
    private $authnContextDecl;
    private $authnContextDeclRef;
    private $AuthenticatingAuthority;
    private $attributes;
    private $nameFormat;
    private $signatureKey;
    private $certificates;
    private $signatureData;
    private $requiredEncAttributes;
    private $SubjectConfirmation;
    protected $wasSignedAtConstruction = FALSE;
    public function __construct(DOMElement $ZI = NULL)
    {
        $this->id = Utilities_SAML::generateId();
        $this->issueInstant = Utilities_SAML::generateTimestamp();
        $this->issuer = '';
        $this->authnInstant = Utilities_SAML::generateTimestamp();
        $this->attributes = array();
        $this->nameFormat = "\165\162\156\x3a\157\141\163\x69\x73\72\156\x61\155\145\163\72\x74\x63\x3a\123\x41\x4d\x4c\72\61\56\x31\x3a\x6e\141\155\145\x69\144\x2d\146\x6f\162\x6d\x61\164\x3a\165\x6e\x73\160\145\143\x69\x66\151\x65\144";
        $this->certificates = array();
        $this->AuthenticatingAuthority = array();
        $this->SubjectConfirmation = array();
        if (!($ZI === NULL)) {
            goto vs;
        }
        return;
        vs:
        if (!($ZI->localName === "\x45\x6e\143\x72\x79\160\x74\x65\x64\101\x73\163\x65\x72\x74\151\x6f\x6e")) {
            goto Zo;
        }
        $v0 = Utilities_SAML::xpQuery($ZI, "\x2e\57\x78\x65\x6e\143\72\105\x6e\x63\162\x79\x70\x74\x65\144\104\x61\x74\141");
        $cl = Utilities_SAML::xpQuery($ZI, "\56\x2f\x78\145\156\x63\72\105\x6e\x63\162\171\160\x74\145\144\x44\141\x74\141\x2f\x64\163\x3a\113\x65\x79\111\156\x66\157\57\170\145\x6e\143\x3a\105\x6e\x63\x72\x79\x70\164\x65\144\x4b\x65\171");
        $QD = '';
        if (empty($cl)) {
            goto Jx;
        }
        $QD = $cl[0]->firstChild->getAttribute("\x41\x6c\x67\x6f\x72\151\164\x68\155");
        goto gF;
        Jx:
        $cl = Utilities_SAML::xpQuery($ZI, "\56\57\170\x65\156\143\72\105\x6e\143\x72\171\x70\164\x65\x64\x4b\145\x79\57\x78\145\156\x63\72\x45\156\143\162\x79\x70\x74\x69\x6f\x6e\115\145\x74\x68\x6f\x64");
        $QD = $cl[0]->getAttribute("\x41\x6c\147\x6f\162\151\x74\150\x6d");
        gF:
        $k2 = Utilities_SAML::getEncryptionAlgorithm($QD);
        if (count($v0) === 0) {
            goto ZA;
        }
        if (count($v0) > 1) {
            goto AA;
        }
        goto Yk;
        ZA:
        throw new Exception("\x4d\x69\x73\x73\151\x6e\147\40\145\x6e\143\162\171\x70\x74\145\144\40\x64\141\x74\x61\40\x69\x6e\40\74\163\x61\155\x6c\72\x45\x6e\x63\x72\171\x70\164\x65\x64\x41\x73\x73\x65\x72\x74\151\157\x6e\x3e\56");
        goto Yk;
        AA:
        throw new Exception("\x4d\x6f\x72\145\x20\164\x68\141\x6e\40\x6f\156\x65\40\x65\x6e\143\162\x79\160\164\145\x64\40\x64\141\164\x61\x20\145\x6c\x65\x6d\x65\x6e\164\x20\x69\x6e\x20\x3c\x73\x61\155\x6c\72\x45\156\x63\x72\171\160\x74\145\144\101\163\163\145\162\x74\151\x6f\156\x3e\56");
        Yk:
        $CC = new XMLSecurityKey($k2, array("\164\171\160\x65" => "\x70\162\151\x76\141\164\145"));
        $MB = dirname(__FILE__) . DIRECTORY_SEPARATOR . "\143\145\x72\x74" . DIRECTORY_SEPARATOR . "\x73\x70\x2d\153\145\171\56\x6b\145\x79";
        $CC->loadKey($MB, TRUE);
        try {
            $ZI = Utilities_SAML::decryptElement($v0[0], $CC);
        } catch (Exception $sz) {
            echo "\103\141\165\x67\150\164\x20\145\170\143\x65\160\164\x69\x6f\x6e\72\40", $sz->getMessage(), "\xa";
        }
        Zo:
        if ($ZI->hasAttribute("\x49\x44")) {
            goto w8;
        }
        throw new Exception("\115\151\x73\163\x69\x6e\x67\x20\x49\104\x20\141\x74\x74\162\151\142\x75\x74\145\x20\x6f\156\x20\123\x41\x4d\114\40\141\163\x73\145\x72\164\151\157\x6e\x2e");
        w8:
        $this->id = $ZI->getAttribute("\x49\104");
        if (!($ZI->getAttribute("\126\145\162\163\x69\x6f\156") !== "\x32\x2e\60")) {
            goto aO;
        }
        throw new Exception("\x55\x6e\x73\x75\160\160\x6f\x72\164\x65\x64\x20\x76\145\x72\x73\x69\157\x6e\72\40" . $ZI->getAttribute("\x56\145\162\x73\151\x6f\x6e"));
        aO:
        $this->issueInstant = Utilities_SAML::xsDateTimeToTimestamp($ZI->getAttribute("\x49\163\x73\165\145\111\x6e\163\164\x61\156\x74"));
        $U1 = Utilities_SAML::xpQuery($ZI, "\x2e\x2f\x73\141\x6d\154\x5f\x61\x73\x73\x65\x72\x74\x69\157\156\x3a\x49\163\163\165\x65\162");
        if (!empty($U1)) {
            goto kj;
        }
        throw new Exception("\x4d\x69\163\163\151\156\147\x20\x3c\x73\x61\x6d\154\x3a\111\163\163\165\145\162\x3e\40\x69\x6e\x20\x61\163\163\145\162\x74\151\157\156\56");
        kj:
        $this->issuer = trim($U1[0]->textContent);
        $this->parseConditions($ZI);
        $this->parseAuthnStatement($ZI);
        $this->parseAttributes($ZI);
        $this->parseEncryptedAttributes($ZI);
        $this->parseSignature($ZI);
        $this->parseSubject($ZI);
    }
    private function parseSubject(DOMElement $ZI)
    {
        $Er = Utilities_SAML::xpQuery($ZI, "\56\x2f\x73\x61\x6d\x6c\137\x61\x73\163\145\162\164\151\x6f\156\x3a\123\165\142\x6a\145\x63\164");
        if (empty($Er)) {
            goto vE;
        }
        if (count($Er) > 1) {
            goto e1;
        }
        goto wQ;
        vE:
        return;
        goto wQ;
        e1:
        throw new Exception("\115\157\x72\145\x20\x74\150\141\156\40\x6f\156\x65\40\x3c\163\x61\x6d\x6c\72\123\165\142\152\145\143\x74\76\40\151\x6e\x20\x3c\163\141\x6d\154\x3a\101\163\x73\x65\162\x74\151\x6f\156\76\56");
        wQ:
        $Er = $Er[0];
        $UE = Utilities_SAML::xpQuery($Er, "\x2e\x2f\x73\x61\x6d\154\x5f\x61\163\163\x65\162\x74\151\157\x6e\72\116\141\155\145\111\x44\x20\174\40\56\57\163\141\155\154\137\x61\x73\x73\145\x72\x74\151\x6f\x6e\72\105\x6e\x63\162\x79\x70\x74\x65\x64\111\x44\x2f\170\145\156\143\72\105\156\x63\x72\x79\160\164\x65\144\x44\141\164\x61");
        if (empty($UE)) {
            goto Rw;
        }
        if (count($UE) > 1) {
            goto uL;
        }
        goto mW;
        Rw:
        throw new Exception("\x4d\x69\x73\163\151\x6e\147\x20\74\x73\141\x6d\x6c\x3a\116\141\x6d\145\111\x44\76\40\x6f\162\x20\74\x73\141\155\x6c\72\x45\156\143\162\171\x70\164\145\x64\x49\x44\x3e\x20\x69\x6e\40\x3c\163\x61\155\154\x3a\x53\x75\142\x6a\145\x63\164\76\x2e");
        goto mW;
        uL:
        throw new Exception("\115\x6f\162\145\40\x74\150\141\x6e\40\x6f\156\x65\40\x3c\x73\x61\155\x6c\x3a\116\x61\x6d\145\111\104\x3e\40\x6f\x72\40\x3c\163\141\155\154\72\105\156\143\162\x79\x70\164\145\x64\x44\76\x20\x69\x6e\40\74\163\x61\x6d\x6c\x3a\x53\x75\142\152\145\x63\x74\x3e\56");
        mW:
        $UE = $UE[0];
        if ($UE->localName === "\x45\x6e\x63\x72\x79\160\164\145\x64\104\x61\x74\141") {
            goto il;
        }
        $this->nameId = Utilities_SAML::parseNameId($UE);
        goto rR;
        il:
        $this->encryptedNameId = $UE;
        rR:
    }
    private function parseConditions(DOMElement $ZI)
    {
        $VS = Utilities_SAML::xpQuery($ZI, "\56\57\x73\141\155\154\x5f\x61\163\x73\x65\x72\x74\151\157\x6e\x3a\103\157\x6e\144\151\164\151\157\x6e\163");
        if (empty($VS)) {
            goto Zj;
        }
        if (count($VS) > 1) {
            goto Px;
        }
        goto l2;
        Zj:
        return;
        goto l2;
        Px:
        throw new Exception("\115\x6f\162\x65\40\x74\x68\141\156\x20\157\x6e\x65\x20\x3c\163\x61\155\x6c\x3a\103\x6f\156\144\151\164\x69\x6f\156\x73\76\40\x69\x6e\x20\74\x73\x61\155\x6c\72\x41\x73\x73\x65\x72\164\151\x6f\156\76\x2e");
        l2:
        $VS = $VS[0];
        if (!$VS->hasAttribute("\x4e\157\x74\x42\145\x66\157\x72\145")) {
            goto KM;
        }
        $V7 = Utilities_SAML::xsDateTimeToTimestamp($VS->getAttribute("\116\157\x74\x42\145\x66\157\162\145"));
        if (!($this->notBefore === NULL || $this->notBefore < $V7)) {
            goto db;
        }
        $this->notBefore = $V7;
        db:
        KM:
        if (!$VS->hasAttribute("\116\157\x74\x4f\x6e\x4f\x72\x41\146\x74\x65\x72")) {
            goto Eh;
        }
        $XX = Utilities_SAML::xsDateTimeToTimestamp($VS->getAttribute("\116\157\x74\117\x6e\117\162\x41\x66\164\x65\x72"));
        if (!($this->notOnOrAfter === NULL || $this->notOnOrAfter > $XX)) {
            goto CF;
        }
        $this->notOnOrAfter = $XX;
        CF:
        Eh:
        $x1 = $VS->firstChild;
        yV:
        if (!($x1 !== NULL)) {
            goto IQ;
        }
        if (!$x1 instanceof DOMText) {
            goto vt;
        }
        goto O7;
        vt:
        if (!($x1->namespaceURI !== "\x75\162\156\x3a\157\x61\163\151\163\x3a\156\x61\x6d\x65\163\x3a\164\x63\72\x53\101\x4d\x4c\72\62\56\60\x3a\141\163\163\145\x72\x74\151\157\x6e")) {
            goto VO;
        }
        throw new Exception("\x55\x6e\153\156\157\167\156\x20\x6e\141\x6d\x65\x73\x70\141\x63\x65\40\157\146\x20\143\157\x6e\144\x69\164\151\x6f\x6e\x3a\40" . var_export($x1->namespaceURI, TRUE));
        VO:
        switch ($x1->localName) {
            case "\101\x75\x64\x69\145\156\143\x65\122\145\163\164\162\x69\x63\x74\x69\x6f\x6e":
                $NU = Utilities_SAML::extractStrings($x1, "\165\162\x6e\72\157\141\163\x69\163\72\156\x61\155\x65\x73\72\164\x63\72\123\x41\x4d\x4c\x3a\x32\x2e\x30\72\x61\x73\163\x65\162\164\x69\157\x6e", "\x41\x75\144\151\145\x6e\x63\x65");
                if ($this->validAudiences === NULL) {
                    goto UY;
                }
                $this->validAudiences = array_intersect($this->validAudiences, $NU);
                goto gN;
                UY:
                $this->validAudiences = $NU;
                gN:
                goto SG;
            case "\117\156\145\124\151\155\145\125\x73\145":
                goto SG;
            case "\x50\162\157\170\171\x52\145\163\x74\x72\x69\x63\x74\x69\x6f\x6e":
                goto SG;
            default:
                throw new Exception("\x55\x6e\153\156\157\x77\x6e\x20\x63\x6f\156\144\151\x74\151\x6f\156\x3a\x20" . var_export($x1->localName, TRUE));
        }
        Q7:
        SG:
        O7:
        $x1 = $x1->nextSibling;
        goto yV;
        IQ:
    }
    private function parseAuthnStatement(DOMElement $ZI)
    {
        $KX = Utilities_SAML::xpQuery($ZI, "\56\x2f\x73\x61\155\x6c\137\141\163\x73\145\162\164\x69\157\x6e\72\101\165\164\x68\x6e\x53\164\141\164\145\155\145\x6e\164");
        if (empty($KX)) {
            goto RU;
        }
        if (count($KX) > 1) {
            goto IE;
        }
        goto z6;
        RU:
        $this->authnInstant = NULL;
        return;
        goto z6;
        IE:
        throw new Exception("\x4d\x6f\x72\145\x20\164\150\141\164\40\157\x6e\145\40\74\x73\141\x6d\x6c\72\x41\165\164\150\x6e\123\x74\x61\164\145\x6d\x65\156\164\76\x20\151\156\x20\x3c\163\141\x6d\154\x3a\101\163\x73\145\162\x74\x69\x6f\x6e\76\40\156\x6f\164\x20\x73\x75\160\160\x6f\x72\164\x65\x64\56");
        z6:
        $Tz = $KX[0];
        if ($Tz->hasAttribute("\x41\165\x74\x68\156\x49\156\x73\164\141\x6e\x74")) {
            goto zB;
        }
        throw new Exception("\115\151\163\x73\151\156\147\x20\x72\x65\161\165\x69\x72\145\144\40\x41\165\x74\x68\156\x49\156\x73\164\x61\156\164\x20\x61\x74\x74\162\151\x62\165\x74\x65\x20\x6f\x6e\40\x3c\163\x61\155\x6c\72\101\x75\164\150\156\x53\164\x61\164\145\x6d\145\x6e\x74\76\56");
        zB:
        $this->authnInstant = Utilities_SAML::xsDateTimeToTimestamp($Tz->getAttribute("\101\x75\x74\150\156\111\156\163\x74\141\156\164"));
        if (!$Tz->hasAttribute("\123\x65\163\163\x69\x6f\156\116\x6f\164\117\x6e\x4f\x72\101\146\x74\145\x72")) {
            goto Wv;
        }
        $this->sessionNotOnOrAfter = Utilities_SAML::xsDateTimeToTimestamp($Tz->getAttribute("\123\x65\163\163\151\157\156\116\157\x74\117\x6e\x4f\x72\101\146\x74\145\162"));
        Wv:
        if (!$Tz->hasAttribute("\123\x65\x73\163\x69\157\156\111\x6e\x64\145\170")) {
            goto iJ;
        }
        $this->sessionIndex = $Tz->getAttribute("\123\145\163\x73\x69\x6f\x6e\111\x6e\x64\145\x78");
        iJ:
        $this->parseAuthnContext($Tz);
    }
    private function parseAuthnContext(DOMElement $Wq)
    {
        $cD = Utilities_SAML::xpQuery($Wq, "\56\x2f\163\141\x6d\154\137\141\x73\163\145\162\x74\151\157\156\x3a\x41\165\164\150\156\x43\157\156\x74\x65\x78\x74");
        if (count($cD) > 1) {
            goto H0;
        }
        if (empty($cD)) {
            goto Wc;
        }
        goto TH;
        H0:
        throw new Exception("\x4d\157\162\x65\x20\x74\150\141\x6e\40\x6f\156\145\x20\74\x73\x61\x6d\154\72\101\165\x74\150\x6e\103\x6f\156\x74\145\x78\164\x3e\x20\151\156\40\x3c\163\141\x6d\x6c\72\101\165\x74\150\x6e\x53\x74\141\x74\x65\155\145\x6e\x74\x3e\x2e");
        goto TH;
        Wc:
        throw new Exception("\x4d\151\x73\x73\x69\156\147\40\x72\x65\x71\165\x69\x72\x65\144\40\x3c\x73\x61\155\154\x3a\101\x75\x74\150\156\x43\157\x6e\164\145\170\x74\x3e\x20\151\x6e\40\x3c\163\x61\x6d\154\x3a\101\x75\x74\x68\156\123\x74\x61\164\x65\x6d\145\156\164\76\56");
        TH:
        $yw = $cD[0];
        $m9 = Utilities_SAML::xpQuery($yw, "\56\x2f\163\141\x6d\154\x5f\141\x73\163\145\162\x74\151\x6f\156\72\101\165\164\x68\156\x43\x6f\x6e\164\x65\x78\x74\104\x65\143\x6c\x52\145\x66");
        if (count($m9) > 1) {
            goto FQ;
        }
        if (count($m9) === 1) {
            goto Ok;
        }
        goto WI;
        FQ:
        throw new Exception("\115\157\x72\x65\x20\164\150\x61\x6e\x20\157\x6e\145\x20\x3c\x73\x61\x6d\154\72\101\x75\164\x68\156\x43\157\156\164\x65\170\x74\x44\x65\143\x6c\x52\145\146\76\40\146\157\x75\x6e\144\x3f");
        goto WI;
        Ok:
        $this->setAuthnContextDeclRef(trim($m9[0]->textContent));
        WI:
        $Fu = Utilities_SAML::xpQuery($yw, "\x2e\57\163\141\155\x6c\x5f\141\x73\163\x65\162\164\151\x6f\x6e\72\x41\165\164\x68\156\x43\x6f\x6e\164\x65\x78\164\x44\145\x63\x6c");
        if (count($Fu) > 1) {
            goto SI;
        }
        if (count($Fu) === 1) {
            goto XE;
        }
        goto id;
        SI:
        throw new Exception("\115\157\x72\x65\x20\164\x68\141\156\x20\x6f\x6e\145\40\x3c\x73\141\155\x6c\x3a\x41\165\x74\x68\156\103\x6f\156\164\145\170\164\104\145\143\154\76\40\x66\157\x75\x6e\144\x3f");
        goto id;
        XE:
        $this->setAuthnContextDecl(new SAML2_XML_Chunk($Fu[0]));
        id:
        $yy = Utilities_SAML::xpQuery($yw, "\x2e\57\x73\x61\155\154\x5f\141\x73\x73\145\x72\x74\151\157\156\72\x41\165\164\150\x6e\x43\157\x6e\x74\x65\x78\164\103\154\141\163\163\122\x65\x66");
        if (count($yy) > 1) {
            goto mg;
        }
        if (count($yy) === 1) {
            goto la;
        }
        goto fd;
        mg:
        throw new Exception("\115\157\x72\x65\40\164\x68\x61\x6e\40\x6f\156\x65\x20\x3c\x73\141\155\154\x3a\x41\x75\164\x68\156\103\157\x6e\164\145\x78\164\103\x6c\141\x73\163\122\145\146\76\40\151\156\x20\74\x73\x61\155\x6c\72\x41\x75\164\x68\156\x43\157\156\x74\145\170\x74\x3e\x2e");
        goto fd;
        la:
        $this->setAuthnContextClassRef(trim($yy[0]->textContent));
        fd:
        if (!(empty($this->authnContextClassRef) && empty($this->authnContextDecl) && empty($this->authnContextDeclRef))) {
            goto O6;
        }
        throw new Exception("\115\151\x73\163\x69\156\147\40\145\x69\x74\x68\145\x72\x20\x3c\163\x61\155\x6c\x3a\101\165\x74\150\156\x43\x6f\x6e\x74\145\170\164\x43\x6c\x61\163\163\122\x65\146\x3e\40\157\x72\x20\74\163\x61\x6d\x6c\72\101\x75\x74\150\156\x43\157\x6e\x74\x65\170\x74\x44\145\143\x6c\122\x65\146\x3e\x20\x6f\x72\x20\x3c\163\141\x6d\154\72\x41\165\x74\150\156\103\x6f\x6e\x74\145\170\x74\x44\145\x63\154\76");
        O6:
        $this->AuthenticatingAuthority = Utilities_SAML::extractStrings($yw, "\165\x72\156\x3a\x6f\141\163\x69\163\x3a\156\141\x6d\145\163\72\x74\143\72\123\101\115\114\x3a\62\56\60\x3a\x61\163\x73\145\x72\x74\151\x6f\156", "\x41\165\x74\x68\x65\x6e\x74\151\x63\141\164\x69\156\147\x41\x75\x74\150\x6f\162\151\164\x79");
    }
    private function parseAttributes(DOMElement $ZI)
    {
        $x5 = TRUE;
        $FW = Utilities_SAML::xpQuery($ZI, "\x2e\57\163\141\x6d\154\x5f\141\163\163\x65\x72\x74\151\x6f\x6e\x3a\101\164\164\162\151\142\x75\x74\145\123\164\141\164\145\155\x65\x6e\164\x2f\163\141\x6d\x6c\x5f\x61\x73\x73\145\x72\x74\x69\x6f\156\x3a\101\x74\164\x72\x69\x62\x75\x74\x65");
        foreach ($FW as $J_) {
            if ($J_->hasAttribute("\116\x61\155\145")) {
                goto r6;
            }
            throw new Exception("\x4d\151\163\x73\151\x6e\x67\x20\x6e\x61\155\x65\x20\157\x6e\x20\74\x73\141\155\154\72\101\164\164\x72\x69\x62\x75\x74\145\76\x20\145\154\145\155\x65\156\x74\56");
            r6:
            $Ko = $J_->getAttribute("\116\x61\155\x65");
            if ($J_->hasAttribute("\x4e\141\x6d\x65\x46\x6f\162\x6d\x61\164")) {
                goto eY;
            }
            $oV = "\x75\162\x6e\x3a\x6f\141\x73\x69\163\72\x6e\x61\155\145\163\72\164\143\x3a\123\101\x4d\114\x3a\61\56\x31\72\156\141\155\145\x69\x64\55\146\x6f\162\x6d\x61\x74\x3a\165\156\x73\160\x65\143\x69\x66\x69\x65\144";
            goto js;
            eY:
            $oV = $J_->getAttribute("\116\x61\x6d\145\106\x6f\x72\x6d\141\x74");
            js:
            if ($x5) {
                goto vv;
            }
            if (!($this->nameFormat !== $oV)) {
                goto Y3;
            }
            $this->nameFormat = "\165\162\x6e\72\157\141\x73\x69\163\x3a\156\141\155\x65\x73\x3a\x74\x63\x3a\x53\x41\115\114\72\61\56\x31\72\x6e\141\155\145\x69\x64\55\x66\157\x72\155\x61\x74\72\x75\156\x73\160\145\x63\x69\146\151\x65\144";
            Y3:
            goto tt;
            vv:
            $this->nameFormat = $oV;
            $x5 = FALSE;
            tt:
            if (array_key_exists($Ko, $this->attributes)) {
                goto SO;
            }
            $this->attributes[$Ko] = array();
            SO:
            $gH = Utilities_SAML::xpQuery($J_, "\56\x2f\163\x61\155\154\137\141\163\163\x65\162\x74\x69\157\156\72\x41\x74\164\x72\x69\x62\x75\164\x65\x56\x61\154\165\145");
            foreach ($gH as $Nf) {
                $this->attributes[$Ko][] = trim($Nf->textContent);
                rm:
            }
            He:
            au:
        }
        Lr:
    }
    private function parseEncryptedAttributes(DOMElement $ZI)
    {
        $this->encryptedAttribute = Utilities_SAML::xpQuery($ZI, "\56\57\x73\141\155\x6c\x5f\141\163\163\145\x72\x74\x69\x6f\x6e\x3a\x41\x74\164\x72\x69\142\165\164\145\x53\164\x61\x74\x65\155\x65\156\x74\57\163\141\155\x6c\x5f\x61\163\163\145\x72\x74\151\x6f\156\72\105\x6e\x63\x72\x79\x70\x74\x65\x64\x41\x74\164\162\151\142\x75\x74\145");
    }
    private function parseSignature(DOMElement $ZI)
    {
        $ao = Utilities_SAML::validateElement($ZI);
        if (!($ao !== FALSE)) {
            goto lX;
        }
        $this->wasSignedAtConstruction = TRUE;
        $this->certificates = $ao["\x43\145\x72\164\x69\x66\151\x63\141\x74\x65\163"];
        $this->signatureData = $ao;
        lX:
    }
    public function validate(XMLSecurityKey $CC)
    {
        if (!($this->signatureData === NULL)) {
            goto JD;
        }
        return FALSE;
        JD:
        Utilities_SAML::validateSignature($this->signatureData, $CC);
        return TRUE;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setId($zG)
    {
        $this->id = $zG;
    }
    public function getIssueInstant()
    {
        return $this->issueInstant;
    }
    public function setIssueInstant($lk)
    {
        $this->issueInstant = $lk;
    }
    public function getIssuer()
    {
        return $this->issuer;
    }
    public function setIssuer($U1)
    {
        $this->issuer = $U1;
    }
    public function getNameId()
    {
        if (!($this->encryptedNameId !== NULL)) {
            goto tk;
        }
        throw new Exception("\101\x74\164\145\x6d\160\164\145\144\40\x74\157\40\162\x65\164\162\151\x65\166\145\x20\145\156\143\162\x79\160\164\145\144\40\116\141\155\x65\111\x44\x20\167\151\x74\x68\x6f\x75\x74\x20\x64\x65\143\x72\x79\160\164\x69\156\x67\40\151\x74\x20\146\x69\162\163\164\56");
        tk:
        return $this->nameId;
    }
    public function setNameId($UE)
    {
        $this->nameId = $UE;
    }
    public function isNameIdEncrypted()
    {
        if (!($this->encryptedNameId !== NULL)) {
            goto rU;
        }
        return TRUE;
        rU:
        return FALSE;
    }
    public function encryptNameId(XMLSecurityKey $CC)
    {
        $Du = new DOMDocument();
        $SW = $Du->createElement("\x72\x6f\157\x74");
        $Du->appendChild($SW);
        Utilities_SAML::addNameId($SW, $this->nameId);
        $UE = $SW->firstChild;
        Utilities_SAML::getContainer()->debugMessage($UE, "\x65\x6e\x63\162\x79\x70\164");
        $HU = new XMLSecEnc();
        $HU->setNode($UE);
        $HU->type = XMLSecEnc::Element;
        $PS = new XMLSecurityKey(XMLSecurityKey::AES128_CBC);
        $PS->generateSessionKey();
        $HU->encryptKey($CC, $PS);
        $this->encryptedNameId = $HU->encryptNode($PS);
        $this->nameId = NULL;
    }
    public function decryptNameId(XMLSecurityKey $CC, array $dq = array())
    {
        if (!($this->encryptedNameId === NULL)) {
            goto QX;
        }
        return;
        QX:
        $UE = Utilities_SAML::decryptElement($this->encryptedNameId, $CC, $dq);
        Utilities_SAML::getContainer()->debugMessage($UE, "\144\x65\x63\162\x79\x70\164");
        $this->nameId = Utilities_SAML::parseNameId($UE);
        $this->encryptedNameId = NULL;
    }
    public function decryptAttributes(XMLSecurityKey $CC, array $dq = array())
    {
        if (!($this->encryptedAttribute === NULL)) {
            goto L3;
        }
        return;
        L3:
        $x5 = TRUE;
        $FW = $this->encryptedAttribute;
        foreach ($FW as $e9) {
            $J_ = Utilities_SAML::decryptElement($e9->getElementsByTagName("\x45\x6e\x63\162\x79\160\164\x65\x64\104\x61\164\x61")->item(0), $CC, $dq);
            if ($J_->hasAttribute("\116\x61\155\x65")) {
                goto Hk;
            }
            throw new Exception("\115\151\163\x73\151\156\x67\x20\x6e\141\x6d\x65\40\x6f\x6e\x20\x3c\163\x61\155\x6c\72\101\164\164\x72\151\x62\x75\x74\x65\76\x20\x65\154\x65\x6d\145\156\x74\x2e");
            Hk:
            $Ko = $J_->getAttribute("\x4e\141\155\145");
            if ($J_->hasAttribute("\116\x61\x6d\145\106\157\162\x6d\141\x74")) {
                goto ke;
            }
            $oV = "\x75\x72\x6e\72\x6f\x61\x73\151\163\x3a\156\x61\155\145\x73\72\x74\x63\72\123\x41\115\x4c\x3a\x32\56\x30\x3a\x61\164\x74\x72\156\141\x6d\x65\55\x66\x6f\x72\155\141\164\x3a\165\x6e\163\160\145\x63\151\x66\x69\x65\x64";
            goto aX;
            ke:
            $oV = $J_->getAttribute("\116\x61\155\145\106\x6f\162\155\141\x74");
            aX:
            if ($x5) {
                goto YX;
            }
            if (!($this->nameFormat !== $oV)) {
                goto eP;
            }
            $this->nameFormat = "\165\x72\x6e\x3a\x6f\x61\163\x69\x73\x3a\156\x61\155\145\x73\x3a\x74\143\72\x53\101\115\114\x3a\x32\56\x30\x3a\x61\x74\x74\162\156\x61\x6d\145\55\x66\157\x72\155\141\x74\72\x75\156\163\160\x65\143\x69\x66\x69\x65\x64";
            eP:
            goto Is;
            YX:
            $this->nameFormat = $oV;
            $x5 = FALSE;
            Is:
            if (array_key_exists($Ko, $this->attributes)) {
                goto oJ;
            }
            $this->attributes[$Ko] = array();
            oJ:
            $gH = Utilities_SAML::xpQuery($J_, "\x2e\x2f\x73\141\x6d\x6c\137\141\163\163\145\x72\x74\151\157\x6e\x3a\101\164\164\x72\x69\x62\165\x74\145\126\x61\x6c\x75\x65");
            foreach ($gH as $Nf) {
                $this->attributes[$Ko][] = trim($Nf->textContent);
                aM:
            }
            zi:
            Rx:
        }
        OV:
    }
    public function getNotBefore()
    {
        return $this->notBefore;
    }
    public function setNotBefore($V7)
    {
        $this->notBefore = $V7;
    }
    public function getNotOnOrAfter()
    {
        return $this->notOnOrAfter;
    }
    public function setNotOnOrAfter($XX)
    {
        $this->notOnOrAfter = $XX;
    }
    public function setEncryptedAttributes($dY)
    {
        $this->requiredEncAttributes = $dY;
    }
    public function getValidAudiences()
    {
        return $this->validAudiences;
    }
    public function setValidAudiences(array $lw = NULL)
    {
        $this->validAudiences = $lw;
    }
    public function getAuthnInstant()
    {
        return $this->authnInstant;
    }
    public function setAuthnInstant($uv)
    {
        $this->authnInstant = $uv;
    }
    public function getSessionNotOnOrAfter()
    {
        return $this->sessionNotOnOrAfter;
    }
    public function setSessionNotOnOrAfter($w7)
    {
        $this->sessionNotOnOrAfter = $w7;
    }
    public function getSessionIndex()
    {
        return $this->sessionIndex;
    }
    public function setSessionIndex($si)
    {
        $this->sessionIndex = $si;
    }
    public function getAuthnContext()
    {
        if (empty($this->authnContextClassRef)) {
            goto Vg;
        }
        return $this->authnContextClassRef;
        Vg:
        if (empty($this->authnContextDeclRef)) {
            goto lH;
        }
        return $this->authnContextDeclRef;
        lH:
        return NULL;
    }
    public function setAuthnContext($ox)
    {
        $this->setAuthnContextClassRef($ox);
    }
    public function getAuthnContextClassRef()
    {
        return $this->authnContextClassRef;
    }
    public function setAuthnContextClassRef($ra)
    {
        $this->authnContextClassRef = $ra;
    }
    public function setAuthnContextDecl(SAML2_XML_Chunk $K_)
    {
        if (empty($this->authnContextDeclRef)) {
            goto qg;
        }
        throw new Exception("\101\165\x74\150\x6e\103\157\156\x74\x65\170\164\104\145\143\x6c\122\x65\x66\40\151\163\40\141\x6c\162\145\141\144\171\x20\162\x65\x67\151\x73\x74\145\x72\x65\x64\x21\x20\115\141\x79\x20\x6f\x6e\x6c\171\x20\150\x61\x76\145\x20\x65\151\164\150\145\x72\x20\x61\x20\104\145\143\154\40\157\162\x20\141\x20\x44\145\143\154\x52\145\x66\54\40\156\x6f\164\x20\x62\157\164\150\41");
        qg:
        $this->authnContextDecl = $K_;
    }
    public function getAuthnContextDecl()
    {
        return $this->authnContextDecl;
    }
    public function setAuthnContextDeclRef($hf)
    {
        if (empty($this->authnContextDecl)) {
            goto qj;
        }
        throw new Exception("\x41\165\x74\x68\156\x43\157\x6e\x74\145\170\164\x44\x65\143\x6c\x20\151\163\40\x61\154\x72\145\141\144\171\40\x72\145\147\151\163\x74\145\162\145\x64\41\x20\x4d\141\x79\40\x6f\x6e\x6c\x79\40\150\141\x76\145\40\145\x69\164\x68\145\162\x20\141\x20\104\x65\143\x6c\40\157\162\40\141\40\x44\145\143\154\x52\x65\146\54\x20\156\x6f\x74\x20\142\x6f\x74\x68\41");
        qj:
        $this->authnContextDeclRef = $hf;
    }
    public function getAuthnContextDeclRef()
    {
        return $this->authnContextDeclRef;
    }
    public function getAuthenticatingAuthority()
    {
        return $this->AuthenticatingAuthority;
    }
    public function setAuthenticatingAuthority($uz)
    {
        $this->AuthenticatingAuthority = $uz;
    }
    public function getAttributes()
    {
        return $this->attributes;
    }
    public function setAttributes(array $FW)
    {
        $this->attributes = $FW;
    }
    public function getAttributeNameFormat()
    {
        return $this->nameFormat;
    }
    public function setAttributeNameFormat($oV)
    {
        $this->nameFormat = $oV;
    }
    public function getSubjectConfirmation()
    {
        return $this->SubjectConfirmation;
    }
    public function setSubjectConfirmation(array $DG)
    {
        $this->SubjectConfirmation = $DG;
    }
    public function getSignatureKey()
    {
        return $this->signatureKey;
    }
    public function setSignatureKey(XMLsecurityKey $Bn = NULL)
    {
        $this->signatureKey = $Bn;
    }
    public function getEncryptionKey()
    {
        return $this->encryptionKey;
    }
    public function setEncryptionKey(XMLSecurityKey $Or = NULL)
    {
        $this->encryptionKey = $Or;
    }
    public function setCertificates(array $IY)
    {
        $this->certificates = $IY;
    }
    public function getCertificates()
    {
        return $this->certificates;
    }
    public function getWasSignedAtConstruction()
    {
        return $this->wasSignedAtConstruction;
    }
    public function toXML(DOMNode $hX = NULL)
    {
        if ($hX === NULL) {
            goto NR;
        }
        $wO = $hX->ownerDocument;
        goto Tm;
        NR:
        $wO = new DOMDocument();
        $hX = $wO;
        Tm:
        $SW = $wO->createElementNS("\x75\x72\156\72\157\x61\x73\x69\x73\72\x6e\x61\x6d\x65\x73\x3a\164\x63\72\x53\x41\x4d\x4c\72\x32\x2e\60\x3a\x61\x73\x73\145\162\x74\x69\x6f\x6e", "\x73\141\x6d\154\x3a" . "\x41\x73\163\145\162\164\151\157\156");
        $hX->appendChild($SW);
        $SW->setAttributeNS("\165\162\x6e\x3a\x6f\141\163\151\163\72\x6e\x61\155\x65\163\72\164\x63\72\123\101\x4d\x4c\x3a\62\56\x30\x3a\160\x72\157\x74\x6f\x63\157\154", "\163\x61\x6d\x6c\x70\x3a\164\x6d\x70", "\x74\x6d\x70");
        $SW->removeAttributeNS("\x75\x72\x6e\x3a\157\x61\x73\151\x73\x3a\156\141\155\x65\x73\x3a\164\143\x3a\123\x41\115\x4c\72\62\56\x30\x3a\160\x72\x6f\164\x6f\x63\157\154", "\x74\155\160");
        $SW->setAttributeNS("\150\164\x74\160\72\57\x2f\x77\x77\167\x2e\x77\x33\56\157\x72\147\57\x32\x30\x30\61\57\130\115\x4c\x53\x63\x68\x65\155\141\55\151\x6e\163\164\141\156\143\x65", "\x78\163\x69\72\164\155\160", "\164\155\160");
        $SW->removeAttributeNS("\x68\164\x74\160\x3a\57\x2f\x77\x77\167\56\167\63\x2e\x6f\162\147\x2f\x32\x30\x30\x31\57\130\x4d\x4c\123\x63\x68\x65\x6d\141\x2d\x69\x6e\163\x74\141\156\143\145", "\164\155\x70");
        $SW->setAttributeNS("\x68\x74\164\x70\x3a\57\x2f\x77\167\167\56\167\63\x2e\157\162\x67\57\62\x30\x30\61\x2f\x58\115\114\123\143\150\x65\x6d\x61", "\x78\x73\x3a\164\x6d\160", "\164\x6d\160");
        $SW->removeAttributeNS("\150\164\x74\160\72\57\x2f\x77\x77\x77\x2e\167\x33\x2e\x6f\x72\x67\57\62\x30\60\61\57\130\x4d\x4c\123\x63\x68\x65\155\x61", "\164\155\160");
        $SW->setAttribute("\111\104", $this->id);
        $SW->setAttribute("\126\x65\x72\x73\151\x6f\156", "\x32\56\x30");
        $SW->setAttribute("\x49\163\163\x75\145\x49\156\163\164\141\x6e\x74", gmdate("\x59\x2d\155\x2d\x64\134\x54\x48\x3a\x69\72\x73\134\x5a", $this->issueInstant));
        $U1 = Utilities_SAML::addString($SW, "\165\162\x6e\72\x6f\x61\163\x69\x73\72\156\x61\155\x65\x73\x3a\164\x63\72\x53\x41\x4d\x4c\x3a\x32\x2e\60\x3a\141\163\163\x65\162\x74\151\157\156", "\163\x61\155\x6c\72\x49\163\x73\x75\145\162", $this->issuer);
        $this->addSubject($SW);
        $this->addConditions($SW);
        $this->addAuthnStatement($SW);
        if ($this->requiredEncAttributes == FALSE) {
            goto De;
        }
        $this->addEncryptedAttributeStatement($SW);
        goto m8;
        De:
        $this->addAttributeStatement($SW);
        m8:
        if (!($this->signatureKey !== NULL)) {
            goto bQ;
        }
        Utilities_SAML::insertSignature($this->signatureKey, $this->certificates, $SW, $U1->nextSibling);
        bQ:
        return $SW;
    }
    private function addSubject(DOMElement $SW)
    {
        if (!($this->nameId === NULL && $this->encryptedNameId === NULL)) {
            goto Kt;
        }
        return;
        Kt:
        $Er = $SW->ownerDocument->createElementNS("\x75\162\x6e\x3a\157\x61\x73\151\163\x3a\156\x61\x6d\145\x73\72\x74\143\x3a\x53\x41\115\114\x3a\62\x2e\60\72\141\163\163\145\162\164\151\x6f\156", "\x73\141\x6d\154\72\123\x75\142\152\x65\x63\x74");
        $SW->appendChild($Er);
        if ($this->encryptedNameId === NULL) {
            goto Nh;
        }
        $cx = $Er->ownerDocument->createElementNS("\165\x72\x6e\x3a\x6f\x61\163\x69\163\x3a\156\141\155\145\x73\x3a\164\x63\72\123\x41\x4d\x4c\x3a\x32\56\x30\72\x61\x73\x73\x65\162\x74\x69\x6f\156", "\163\x61\x6d\x6c\x3a" . "\105\156\143\x72\x79\160\164\x65\144\111\104");
        $Er->appendChild($cx);
        $cx->appendChild($Er->ownerDocument->importNode($this->encryptedNameId, TRUE));
        goto QF;
        Nh:
        Utilities_SAML::addNameId($Er, $this->nameId);
        QF:
        foreach ($this->SubjectConfirmation as $JL) {
            $JL->toXML($Er);
            Tl:
        }
        zr:
    }
    private function addConditions(DOMElement $SW)
    {
        $wO = $SW->ownerDocument;
        $VS = $wO->createElementNS("\165\162\x6e\x3a\x6f\x61\x73\x69\x73\x3a\x6e\141\x6d\145\163\72\164\x63\72\x53\101\115\114\72\62\x2e\x30\72\x61\163\163\145\162\164\x69\x6f\x6e", "\163\141\155\x6c\72\x43\157\156\144\151\x74\x69\157\x6e\163");
        $SW->appendChild($VS);
        if (!($this->notBefore !== NULL)) {
            goto qP;
        }
        $VS->setAttribute("\x4e\157\164\x42\x65\146\157\162\x65", gmdate("\131\x2d\155\x2d\144\134\x54\x48\x3a\x69\72\x73\134\132", $this->notBefore));
        qP:
        if (!($this->notOnOrAfter !== NULL)) {
            goto Og;
        }
        $VS->setAttribute("\x4e\x6f\164\117\x6e\117\x72\x41\x66\164\x65\162", gmdate("\131\55\155\55\144\x5c\124\110\72\151\x3a\163\x5c\x5a", $this->notOnOrAfter));
        Og:
        if (!($this->validAudiences !== NULL)) {
            goto b1;
        }
        $wl = $wO->createElementNS("\165\162\x6e\72\157\x61\163\151\163\x3a\x6e\x61\155\145\163\72\x74\143\72\x53\101\x4d\x4c\72\62\56\60\72\141\x73\x73\145\162\164\151\157\156", "\163\141\x6d\x6c\x3a\x41\x75\x64\151\145\x6e\143\145\122\145\x73\x74\x72\x69\143\x74\151\x6f\156");
        $VS->appendChild($wl);
        Utilities_SAML::addStrings($wl, "\165\x72\156\72\157\141\163\x69\163\x3a\x6e\141\x6d\x65\163\x3a\x74\143\72\123\x41\x4d\x4c\x3a\62\x2e\x30\72\141\x73\163\145\x72\x74\x69\157\x6e", "\x73\x61\155\154\72\101\165\144\x69\145\156\143\145", FALSE, $this->validAudiences);
        b1:
    }
    private function addAuthnStatement(DOMElement $SW)
    {
        if (!($this->authnInstant === NULL || $this->authnContextClassRef === NULL && $this->authnContextDecl === NULL && $this->authnContextDeclRef === NULL)) {
            goto ak;
        }
        return;
        ak:
        $wO = $SW->ownerDocument;
        $Wq = $wO->createElementNS("\165\x72\156\72\157\141\x73\151\163\72\x6e\141\x6d\145\x73\72\164\143\x3a\123\x41\115\114\72\62\56\60\72\x61\163\x73\145\x72\164\151\157\x6e", "\163\141\155\x6c\72\x41\165\x74\x68\x6e\123\164\141\x74\145\x6d\145\x6e\x74");
        $SW->appendChild($Wq);
        $Wq->setAttribute("\101\x75\164\x68\x6e\x49\156\163\x74\141\x6e\x74", gmdate("\x59\55\x6d\55\x64\134\x54\x48\x3a\x69\x3a\x73\134\132", $this->authnInstant));
        if (!($this->sessionNotOnOrAfter !== NULL)) {
            goto Pq;
        }
        $Wq->setAttribute("\x53\x65\x73\x73\151\x6f\x6e\116\x6f\164\117\x6e\x4f\x72\x41\146\x74\145\162", gmdate("\131\55\x6d\55\x64\x5c\x54\x48\72\151\72\163\x5c\132", $this->sessionNotOnOrAfter));
        Pq:
        if (!($this->sessionIndex !== NULL)) {
            goto S7;
        }
        $Wq->setAttribute("\x53\145\x73\x73\x69\x6f\156\x49\156\x64\145\x78", $this->sessionIndex);
        S7:
        $yw = $wO->createElementNS("\165\162\156\72\157\141\x73\151\163\72\156\141\x6d\145\163\72\x74\143\x3a\x53\101\115\x4c\x3a\62\x2e\60\x3a\141\x73\x73\145\162\x74\x69\157\x6e", "\163\141\x6d\154\72\101\x75\x74\150\156\103\157\x6e\x74\145\170\164");
        $Wq->appendChild($yw);
        if (empty($this->authnContextClassRef)) {
            goto EZ;
        }
        Utilities_SAML::addString($yw, "\x75\162\156\x3a\x6f\x61\x73\x69\x73\72\x6e\x61\155\x65\163\72\164\x63\x3a\123\x41\x4d\x4c\x3a\x32\x2e\x30\x3a\x61\x73\163\145\x72\x74\151\157\156", "\163\141\x6d\x6c\x3a\x41\165\164\x68\156\x43\x6f\156\164\x65\x78\164\103\x6c\x61\163\163\122\145\x66", $this->authnContextClassRef);
        EZ:
        if (empty($this->authnContextDecl)) {
            goto dM;
        }
        $this->authnContextDecl->toXML($yw);
        dM:
        if (empty($this->authnContextDeclRef)) {
            goto Jv;
        }
        Utilities_SAML::addString($yw, "\165\162\x6e\x3a\x6f\x61\x73\151\163\72\x6e\141\155\x65\163\x3a\164\143\x3a\123\101\115\x4c\x3a\x32\56\x30\x3a\141\163\x73\145\x72\x74\x69\x6f\x6e", "\x73\x61\x6d\x6c\72\101\165\164\x68\156\103\x6f\156\x74\x65\170\x74\x44\145\143\154\122\145\x66", $this->authnContextDeclRef);
        Jv:
        Utilities_SAML::addStrings($yw, "\x75\162\156\72\x6f\x61\x73\151\163\x3a\156\x61\x6d\145\x73\72\x74\143\72\x53\101\115\x4c\72\62\x2e\60\72\141\x73\163\145\162\164\x69\157\156", "\x73\x61\155\x6c\72\x41\165\164\150\145\156\x74\151\143\x61\164\x69\x6e\147\x41\x75\x74\150\x6f\x72\151\x74\x79", FALSE, $this->AuthenticatingAuthority);
    }
    private function addAttributeStatement(DOMElement $SW)
    {
        if (!empty($this->attributes)) {
            goto Ao;
        }
        return;
        Ao:
        $wO = $SW->ownerDocument;
        $ly = $wO->createElementNS("\165\162\x6e\72\x6f\x61\163\x69\x73\72\156\x61\x6d\x65\163\72\164\143\72\x53\x41\115\114\72\62\56\60\72\x61\163\x73\145\x72\164\x69\157\156", "\163\141\155\x6c\x3a\101\164\x74\162\151\142\x75\x74\145\123\x74\141\x74\145\155\145\x6e\164");
        $SW->appendChild($ly);
        foreach ($this->attributes as $Ko => $gH) {
            $J_ = $wO->createElementNS("\x75\162\x6e\72\157\141\163\x69\163\72\156\x61\x6d\x65\x73\x3a\164\143\72\123\x41\x4d\114\x3a\x32\x2e\60\x3a\141\163\163\145\162\x74\151\157\156", "\x73\x61\x6d\x6c\72\101\164\164\162\x69\x62\165\x74\145");
            $ly->appendChild($J_);
            $J_->setAttribute("\x4e\x61\155\x65", $Ko);
            if (!($this->nameFormat !== "\165\x72\156\72\157\x61\x73\x69\x73\72\156\x61\155\x65\x73\x3a\164\143\72\x53\x41\115\x4c\x3a\x32\56\60\72\141\x74\x74\x72\156\141\x6d\145\55\x66\x6f\162\155\x61\x74\72\165\156\163\x70\145\x63\x69\146\x69\145\144")) {
                goto qT;
            }
            $J_->setAttribute("\116\x61\155\145\106\157\162\x6d\141\164", $this->nameFormat);
            qT:
            foreach ($gH as $Nf) {
                if (is_string($Nf)) {
                    goto QT;
                }
                if (is_int($Nf)) {
                    goto ls;
                }
                $DA = NULL;
                goto wv;
                QT:
                $DA = "\x78\x73\x3a\x73\x74\162\151\x6e\x67";
                goto wv;
                ls:
                $DA = "\170\163\72\151\156\164\145\x67\145\162";
                wv:
                $Qc = $wO->createElementNS("\165\x72\x6e\x3a\157\x61\163\x69\x73\72\x6e\141\x6d\145\163\x3a\x74\x63\72\x53\101\115\x4c\72\x32\x2e\x30\x3a\x61\163\x73\145\x72\164\151\157\156", "\163\141\x6d\x6c\x3a\101\164\164\x72\151\x62\165\164\x65\126\141\x6c\165\145");
                $J_->appendChild($Qc);
                if (!($DA !== NULL)) {
                    goto YP;
                }
                $Qc->setAttributeNS("\x68\x74\x74\160\x3a\x2f\57\167\167\x77\x2e\167\63\x2e\x6f\x72\147\57\x32\60\60\61\x2f\x58\115\114\123\143\x68\x65\x6d\141\x2d\x69\156\163\164\x61\156\x63\x65", "\x78\163\x69\72\164\171\x70\x65", $DA);
                YP:
                if (!is_null($Nf)) {
                    goto cG;
                }
                $Qc->setAttributeNS("\150\164\164\160\x3a\57\x2f\x77\x77\167\56\167\63\x2e\157\x72\x67\57\62\x30\x30\61\x2f\x58\115\114\x53\x63\150\x65\x6d\141\x2d\151\x6e\163\164\141\156\143\145", "\170\163\x69\x3a\156\151\x6c", "\x74\x72\x75\145");
                cG:
                if ($Nf instanceof DOMNodeList) {
                    goto AY;
                }
                $Qc->appendChild($wO->createTextNode($Nf));
                goto rC;
                AY:
                $iw = 0;
                jF:
                if (!($iw < $Nf->length)) {
                    goto Jl;
                }
                $x1 = $wO->importNode($Nf->item($iw), TRUE);
                $Qc->appendChild($x1);
                lA:
                $iw++;
                goto jF;
                Jl:
                rC:
                Y9:
            }
            Rm:
            vM:
        }
        Q9:
    }
    private function addEncryptedAttributeStatement(DOMElement $SW)
    {
        if (!($this->requiredEncAttributes == FALSE)) {
            goto XK;
        }
        return;
        XK:
        $wO = $SW->ownerDocument;
        $ly = $wO->createElementNS("\165\x72\x6e\x3a\x6f\141\x73\x69\x73\72\156\141\155\145\x73\72\x74\x63\x3a\123\x41\x4d\114\x3a\62\56\60\72\141\163\163\x65\x72\164\151\157\x6e", "\x73\x61\x6d\x6c\72\x41\x74\x74\x72\151\x62\x75\x74\x65\x53\164\141\x74\145\155\x65\x6e\x74");
        $SW->appendChild($ly);
        foreach ($this->attributes as $Ko => $gH) {
            $u8 = new DOMDocument();
            $J_ = $u8->createElementNS("\x75\162\x6e\72\x6f\x61\163\151\x73\x3a\x6e\141\x6d\145\163\72\x74\143\x3a\x53\101\115\114\x3a\x32\x2e\x30\x3a\141\x73\163\x65\x72\x74\151\157\x6e", "\x73\141\x6d\154\72\x41\x74\164\162\151\x62\165\x74\145");
            $J_->setAttribute("\x4e\x61\155\145", $Ko);
            $u8->appendChild($J_);
            if (!($this->nameFormat !== "\165\162\x6e\x3a\157\x61\163\151\x73\x3a\156\141\155\145\x73\72\164\143\72\123\x41\115\114\72\x32\x2e\60\72\x61\x74\164\x72\156\141\x6d\145\55\x66\157\x72\x6d\141\x74\72\x75\156\x73\x70\145\x63\x69\x66\151\145\x64")) {
                goto fv;
            }
            $J_->setAttribute("\x4e\141\x6d\x65\106\x6f\x72\155\141\164", $this->nameFormat);
            fv:
            foreach ($gH as $Nf) {
                if (is_string($Nf)) {
                    goto KR;
                }
                if (is_int($Nf)) {
                    goto ie;
                }
                $DA = NULL;
                goto g1;
                KR:
                $DA = "\x78\x73\72\x73\164\x72\x69\x6e\x67";
                goto g1;
                ie:
                $DA = "\x78\163\72\x69\x6e\x74\145\147\145\x72";
                g1:
                $Qc = $u8->createElementNS("\165\x72\156\72\157\x61\x73\151\x73\72\x6e\141\155\145\163\72\164\143\72\123\101\x4d\x4c\72\62\56\x30\72\x61\163\163\145\x72\164\x69\x6f\x6e", "\x73\141\x6d\154\72\101\164\164\162\151\142\165\x74\145\x56\141\x6c\165\x65");
                $J_->appendChild($Qc);
                if (!($DA !== NULL)) {
                    goto Rb;
                }
                $Qc->setAttributeNS("\x68\164\164\x70\72\x2f\x2f\167\x77\167\x2e\x77\x33\56\157\x72\147\x2f\62\60\60\61\x2f\130\115\x4c\123\x63\150\145\155\x61\x2d\x69\156\x73\x74\141\x6e\x63\x65", "\170\x73\x69\72\164\x79\160\145", $DA);
                Rb:
                if ($Nf instanceof DOMNodeList) {
                    goto tL;
                }
                $Qc->appendChild($u8->createTextNode($Nf));
                goto nV;
                tL:
                $iw = 0;
                MR:
                if (!($iw < $Nf->length)) {
                    goto ih;
                }
                $x1 = $u8->importNode($Nf->item($iw), TRUE);
                $Qc->appendChild($x1);
                xS:
                $iw++;
                goto MR;
                ih:
                nV:
                Xe:
            }
            yp:
            $eh = new XMLSecEnc();
            $eh->setNode($u8->documentElement);
            $eh->type = "\150\x74\x74\x70\x3a\57\57\167\x77\167\56\x77\x33\56\157\x72\147\x2f\62\60\x30\61\x2f\x30\64\57\x78\x6d\x6c\145\156\143\43\x45\154\x65\x6d\x65\156\164";
            $PS = new XMLSecurityKey(XMLSecurityKey::AES256_CBC);
            $PS->generateSessionKey();
            $eh->encryptKey($this->encryptionKey, $PS);
            $nC = $eh->encryptNode($PS);
            $AP = $wO->createElementNS("\165\x72\156\72\157\x61\163\x69\163\x3a\x6e\141\155\x65\x73\x3a\x74\143\x3a\x53\x41\x4d\114\x3a\62\56\x30\72\x61\x73\x73\145\x72\x74\x69\x6f\x6e", "\163\x61\155\x6c\x3a\x45\156\143\162\x79\x70\164\145\x64\x41\164\x74\x72\x69\142\165\x74\145");
            $ly->appendChild($AP);
            $nw = $wO->importNode($nC, TRUE);
            $AP->appendChild($nw);
            Np:
        }
        MJ:
    }
    public function getSignatureData()
    {
        return $this->signatureData;
    }
}
