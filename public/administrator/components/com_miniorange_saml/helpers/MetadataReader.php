<?php


class IDPMetadataReader
{
    private $identityProviders;
    private $serviceProviders;
    public function __construct(DOMNode $p5 = NULL)
    {
        $this->identityProviders = array();
        $this->serviceProviders = array();
        $ND = Utilities_SAML::xpQuery($p5, "\56\57\163\141\155\154\x5f\155\x65\164\141\144\141\x74\141\x3a\105\156\x74\151\x74\x79\x44\145\163\143\x72\151\x70\164\x6f\162");
        foreach ($ND as $CQ) {
            $z5 = Utilities_SAML::xpQuery($CQ, "\56\57\x73\x61\155\154\x5f\155\x65\164\x61\x64\141\x74\141\72\x49\x44\120\x53\123\x4f\104\x65\163\x63\x72\151\160\164\x6f\x72");
            if (!(isset($z5) && !empty($z5))) {
                goto wo;
            }
            array_push($this->identityProviders, new IdentityProviders($CQ));
            wo:
            dL:
        }
        Hv:
    }
    public function getIdentityProviders()
    {
        return $this->identityProviders;
    }
    public function getServiceProviders()
    {
        return $this->serviceProviders;
    }
}
class IdentityProviders
{
    private $idpName;
    private $entityID;
    private $loginDetails;
    private $logoutDetails;
    private $signingCertificate;
    private $encryptionCertificate;
    private $signedRequest;
    public function __construct(DOMElement $p5 = NULL)
    {
        $this->idpName = '';
        $this->loginDetails = array();
        $this->logoutDetails = array();
        $this->signingCertificate = array();
        $this->encryptionCertificate = array();
        if (!$p5->hasAttribute("\x65\x6e\x74\x69\x74\171\111\x44")) {
            goto Ei;
        }
        $this->entityID = $p5->getAttribute("\x65\156\x74\151\164\x79\x49\104");
        Ei:
        if (!$p5->hasAttribute("\127\141\x6e\x74\101\165\x74\150\x6e\122\x65\161\x75\x65\x73\164\163\123\x69\x67\x6e\x65\x64")) {
            goto Yk;
        }
        $this->signedRequest = $p5->getAttribute("\127\x61\x6e\164\x41\x75\164\x68\156\122\145\x71\165\145\163\164\x73\x53\x69\147\156\x65\x64");
        Yk:
        $z5 = Utilities_SAML::xpQuery($p5, "\x2e\57\x73\x61\155\x6c\x5f\x6d\x65\164\x61\144\x61\x74\141\x3a\x49\x44\x50\123\x53\x4f\104\x65\163\143\x72\x69\x70\x74\x6f\162");
        if (count($z5) > 1) {
            goto xF;
        }
        if (empty($z5)) {
            goto W3;
        }
        goto Be;
        xF:
        throw new Exception("\115\x6f\162\145\x20\164\x68\x61\x6e\40\x6f\156\145\x20\74\111\104\x50\x53\123\117\x44\145\x73\143\162\151\x70\164\157\162\76\40\x69\x6e\40\x3c\x45\156\164\x69\x74\x79\104\145\163\x63\x72\151\x70\x74\x6f\x72\x3e\56");
        goto Be;
        W3:
        throw new Exception("\115\x69\163\163\x69\x6e\x67\40\162\x65\161\165\x69\162\x65\144\x20\74\x49\x44\x50\123\123\x4f\104\x65\x73\x63\x72\x69\160\x74\x6f\x72\x3e\x20\x69\x6e\40\x3c\105\156\x74\151\x74\171\x44\145\x73\143\162\151\160\x74\157\x72\76\56");
        Be:
        $g6 = $z5[0];
        $GZ = Utilities_SAML::xpQuery($p5, "\56\57\163\x61\x6d\154\137\x6d\145\x74\x61\x64\x61\x74\141\72\105\170\x74\145\156\163\151\x6f\156\163");
        if (!$GZ) {
            goto lP;
        }
        $this->parseInfo($g6);
        lP:
        $this->parseSSOService($g6);
        $this->parseSLOService($g6);
        $this->parsex509Certificate($g6);
    }
    private function parseInfo($p5)
    {
        $P7 = Utilities_SAML::xpQuery($p5, "\56\57\x6d\144\165\x69\72\125\x49\x49\x6e\146\157\x2f\155\x64\x75\x69\x3a\x44\151\163\160\x6c\x61\171\x4e\141\x6d\145");
        foreach ($P7 as $Vp) {
            if (!($Vp->hasAttribute("\x78\x6d\x6c\72\154\141\156\147") && $Vp->getAttribute("\170\155\154\72\x6c\141\x6e\147") == "\x65\x6e")) {
                goto Nw;
            }
            $this->idpName = $Vp->textContent;
            Nw:
            vz:
        }
        XJ:
    }
    private function parseSSOService($p5)
    {
        $xt = Utilities_SAML::xpQuery($p5, "\x2e\57\163\x61\155\154\137\x6d\145\x74\x61\x64\x61\x74\x61\72\x53\x69\156\x67\x6c\x65\123\151\147\x6e\117\156\x53\145\x72\x76\x69\143\x65");
        foreach ($xt as $vu) {
            $nu = str_replace("\x75\x72\x6e\72\x6f\141\x73\151\x73\x3a\156\x61\x6d\x65\x73\x3a\164\x63\72\123\101\115\114\72\62\56\60\72\142\x69\x6e\x64\x69\156\147\x73\x3a", '', $vu->getAttribute("\102\x69\156\144\151\156\147"));
            $this->loginDetails = array_merge($this->loginDetails, array($nu => $vu->getAttribute("\114\x6f\143\x61\164\151\157\156")));
            iQ:
        }
        oy:
    }
    private function parseSLOService($p5)
    {
        $Rx = Utilities_SAML::xpQuery($p5, "\56\x2f\163\141\155\154\x5f\x6d\145\164\141\x64\x61\x74\x61\72\123\x69\x6e\x67\154\145\x4c\157\147\157\165\x74\123\x65\x72\166\151\143\x65");
        foreach ($Rx as $sH) {
            $nu = str_replace("\x75\x72\156\72\157\x61\163\x69\x73\72\156\x61\x6d\145\x73\72\164\143\72\x53\101\115\x4c\72\62\x2e\60\72\x62\151\x6e\x64\151\156\147\163\72", '', $sH->getAttribute("\x42\x69\x6e\144\151\156\x67"));
            $this->logoutDetails = array_merge($this->logoutDetails, array($nu => $sH->getAttribute("\x4c\157\x63\141\164\151\x6f\156")));
            UH:
        }
        hZ:
    }
    private function parsex509Certificate($p5)
    {
        foreach (Utilities_SAML::xpQuery($p5, "\56\x2f\x73\141\x6d\x6c\x5f\x6d\145\164\141\x64\141\x74\141\x3a\113\145\x79\x44\145\x73\143\x72\151\x70\164\157\162") as $W6) {
            if ($W6->hasAttribute("\x75\x73\x65")) {
                goto dT;
            }
            $this->parseSigningCertificate($W6);
            goto er;
            dT:
            if ($W6->getAttribute("\165\163\145") == "\145\156\x63\162\x79\x70\164\x69\157\156") {
                goto dB;
            }
            $this->parseSigningCertificate($W6);
            goto ys;
            dB:
            $this->parseEncryptionCertificate($W6);
            ys:
            er:
            mS:
        }
        TL:
    }
    private function parseSigningCertificate($p5)
    {
        $Sw = Utilities_SAML::xpQuery($p5, "\56\x2f\x64\163\x3a\113\x65\x79\111\x6e\x66\157\57\x64\x73\x3a\130\x35\60\x39\x44\141\164\x61\57\144\163\x3a\x58\65\x30\x39\x43\x65\162\164\x69\146\x69\143\141\x74\x65");
        $LP = trim($Sw[0]->textContent);
        $LP = str_replace(array("\15", "\xa", "\11", "\40"), '', $LP);
        if (empty($Sw)) {
            goto kl;
        }
        array_push($this->signingCertificate, Utilities_SAML::sanitize_certificate($LP));
        kl:
    }
    private function parseEncryptionCertificate($p5)
    {
        $Sw = Utilities_SAML::xpQuery($p5, "\x2e\x2f\144\x73\72\113\x65\171\111\156\146\157\57\x64\x73\72\x58\65\x30\x39\104\141\164\x61\57\144\x73\x3a\x58\x35\x30\71\x43\145\x72\x74\x69\146\151\x63\x61\x74\145");
        $LP = trim($Sw[0]->textContent);
        $LP = str_replace(array("\15", "\12", "\x9", "\40"), '', $LP);
        if (empty($Sw)) {
            goto rh;
        }
        array_push($this->encryptionCertificate, $LP);
        rh:
    }
    public function getIdpName()
    {
        return '';
    }
    public function getEntityID()
    {
        return $this->entityID;
    }
    public function getLoginURL($nu)
    {
        return $this->loginDetails[$nu];
    }
    public function getLogoutURL($nu)
    {
        return isset($this->logoutDetails[$nu]) ? $this->logoutDetails[$nu] : '';
    }
    public function getLoginDetails()
    {
        return $this->loginDetails;
    }
    public function getLogoutDetails()
    {
        return $this->logoutDetails;
    }
    public function getSigningCertificate()
    {
        return $this->signingCertificate;
    }
    public function getEncryptionCertificate()
    {
        return $this->encryptionCertificate[0];
    }
    public function isRequestSigned()
    {
        return $this->signedRequest;
    }
}
class ServiceProviders
{
}
