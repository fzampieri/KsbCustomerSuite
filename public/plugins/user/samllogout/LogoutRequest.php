<?php


class SAML2_LogoutRequest
{
    private $tagName;
    private $id;
    private $issuer;
    private $destination;
    private $issueInstant;
    private $certificates;
    private $validators;
    private $notOnOrAfter;
    private $encryptedNameId;
    private $nameId;
    private $sessionIndexes;
    public function __construct(DOMElement $PN = NULL)
    {
        $this->tagName = "\x4c\x6f\x67\157\165\164\x52\145\x71\165\145\163\164";
        $this->id = Utilities_SAML::generateID();
        $this->issueInstant = time();
        $this->certificates = array();
        $this->validators = array();
        if (!($PN === NULL)) {
            goto Eb;
        }
        return;
        Eb:
        if ($PN->hasAttribute("\111\x44")) {
            goto eN;
        }
        throw new Exception("\x4d\x69\x73\x73\151\x6e\x67\x20\x49\x44\x20\141\x74\x74\162\x69\142\x75\x74\145\x20\x6f\x6e\40\x53\101\x4d\114\x20\x6d\145\163\x73\x61\x67\145\56");
        eN:
        $this->id = $PN->getAttribute("\x49\x44");
        if (!($PN->getAttribute("\126\145\x72\163\x69\157\156") !== "\x32\56\x30")) {
            goto rP;
        }
        throw new Exception("\x55\x6e\x73\x75\160\160\x6f\162\x74\145\144\40\x76\145\x72\163\151\x6f\156\72\x20" . $PN->getAttribute("\126\145\162\163\151\157\156"));
        rP:
        $this->issueInstant = Utilities_SAML::xsDateTimeToTimestamp($PN->getAttribute("\x49\163\x73\165\145\x49\x6e\163\x74\x61\156\164"));
        if (!$PN->hasAttribute("\104\x65\163\x74\x69\156\141\x74\151\x6f\x6e")) {
            goto GK;
        }
        $this->destination = $PN->getAttribute("\x44\x65\x73\x74\151\x6e\x61\x74\x69\x6f\156");
        GK:
        $dd = Utilities_SAML::xpQuery($PN, "\x2e\x2f\x73\x61\155\x6c\137\x61\163\163\145\x72\164\x69\157\x6e\72\111\163\163\x75\x65\x72");
        if (empty($dd)) {
            goto EZ;
        }
        $this->issuer = trim($dd[0]->textContent);
        EZ:
        try {
            $qm = Utilities_SAML::validateElement($PN);
            if (!($qm !== FALSE)) {
                goto B4;
            }
            $this->certificates = $qm["\x43\145\x72\x74\x69\x66\x69\x63\x61\x74\x65\x73"];
            $this->validators[] = array("\106\165\x6e\x63\164\151\x6f\x6e" => array("\125\164\x69\154\151\164\x69\145\163\137\x53\x41\x4d\x4c", "\x76\141\154\x69\x64\x61\164\145\123\151\147\156\141\x74\165\162\x65"), "\104\141\x74\x61" => $qm);
            B4:
        } catch (Exception $tB) {
        }
        $this->sessionIndexes = array();
        if (!$PN->hasAttribute("\116\x6f\x74\x4f\x6e\x4f\x72\101\x66\x74\145\x72")) {
            goto Ov;
        }
        $this->notOnOrAfter = Utilities_SAML::xsDateTimeToTimestamp($PN->getAttribute("\x4e\157\164\117\x6e\117\162\x41\x66\164\x65\162"));
        Ov:
        $YA = Utilities_SAML::xpQuery($PN, "\56\x2f\x73\x61\x6d\154\137\x61\163\x73\x65\162\x74\x69\x6f\156\72\116\x61\155\x65\111\x44\x20\174\x20\56\x2f\x73\141\155\x6c\137\x61\x73\x73\x65\162\x74\x69\x6f\156\x3a\x45\x6e\143\x72\171\x70\164\x65\x64\111\x44\x2f\x78\145\156\x63\x3a\x45\x6e\x63\x72\x79\160\164\145\x64\x44\141\x74\141");
        if (empty($YA)) {
            goto S3;
        }
        if (count($YA) > 1) {
            goto ou;
        }
        goto l2;
        S3:
        throw new Exception("\115\x69\163\x73\151\156\147\40\x3c\x73\141\155\x6c\72\116\141\155\x65\x49\104\x3e\x20\157\x72\x20\x3c\x73\141\x6d\x6c\72\105\x6e\143\x72\x79\x70\x74\145\144\x49\x44\x3e\40\x69\156\x20\74\163\141\x6d\x6c\160\72\x4c\x6f\147\x6f\165\x74\x52\x65\161\165\x65\x73\x74\76\x2e");
        goto l2;
        ou:
        throw new Exception("\x4d\157\x72\x65\40\x74\150\141\156\40\x6f\156\x65\x20\74\163\141\x6d\x6c\x3a\x4e\141\x6d\x65\111\104\76\x20\x6f\x72\x20\74\x73\141\x6d\154\x3a\105\156\143\162\x79\x70\164\145\144\x44\76\x20\151\x6e\x20\74\x73\x61\x6d\154\160\x3a\x4c\157\x67\157\165\164\x52\x65\x71\x75\145\x73\x74\x3e\56");
        l2:
        $YA = $YA[0];
        if ($YA->localName === "\x45\x6e\143\162\x79\160\x74\x65\x64\x44\x61\164\141") {
            goto Ea;
        }
        $this->nameId = Utilities_SAML::parseNameId($YA);
        goto Hi;
        Ea:
        $this->encryptedNameId = $YA;
        Hi:
        $YJ = Utilities_SAML::xpQuery($PN, "\56\57\163\x61\x6d\x6c\x5f\160\x72\x6f\164\x6f\143\x6f\154\72\x53\145\x73\163\x69\157\x6e\x49\x6e\x64\x65\170");
        foreach ($YJ as $Sg) {
            $this->sessionIndexes[] = trim($Sg->textContent);
            ut:
        }
        O0:
    }
    public function getNotOnOrAfter()
    {
        return $this->notOnOrAfter;
    }
    public function setNotOnOrAfter($Jf)
    {
        $this->notOnOrAfter = $Jf;
    }
    public function isNameIdEncrypted()
    {
        if (!($this->encryptedNameId !== NULL)) {
            goto ee;
        }
        return TRUE;
        ee:
        return FALSE;
    }
    public function encryptNameId(XMLSecurityKey $Ea)
    {
        $vW = new DOMDocument();
        $IF = $vW->createElement("\162\x6f\x6f\x74");
        $vW->appendChild($IF);
        SAML2_Utils::addNameId($IF, $this->nameId);
        $YA = $IF->firstChild;
        SAML2_Utils::getContainer()->debugMessage($YA, "\145\156\x63\162\x79\x70\x74");
        $c8 = new XMLSecEnc();
        $c8->setNode($YA);
        $c8->type = XMLSecEnc::Element;
        $rR = new XMLSecurityKey(XMLSecurityKey::AES128_CBC);
        $rR->generateSessionKey();
        $c8->encryptKey($Ea, $rR);
        $this->encryptedNameId = $c8->encryptNode($rR);
        $this->nameId = NULL;
    }
    public function decryptNameId(XMLSecurityKey $Ea, array $ew = array())
    {
        if (!($this->encryptedNameId === NULL)) {
            goto se;
        }
        return;
        se:
        $YA = SAML2_Utils::decryptElement($this->encryptedNameId, $Ea, $ew);
        SAML2_Utils::getContainer()->debugMessage($YA, "\x64\x65\x63\x72\x79\160\x74");
        $this->nameId = SAML2_Utils::parseNameId($YA);
        $this->encryptedNameId = NULL;
    }
    public function getNameId()
    {
        if (!($this->encryptedNameId !== NULL)) {
            goto Pm;
        }
        throw new Exception("\101\x74\x74\x65\155\x70\164\x65\x64\x20\x74\x6f\x20\162\x65\x74\x72\151\x65\166\145\x20\145\x6e\x63\162\x79\160\x74\x65\x64\x20\x4e\x61\x6d\145\x49\104\x20\x77\x69\164\x68\x6f\x75\x74\40\144\x65\x63\162\x79\x70\x74\151\x6e\147\x20\151\x74\40\146\151\x72\163\164\x2e");
        Pm:
        return $this->nameId;
    }
    public function setNameId($YA)
    {
        $this->nameId = $YA;
    }
    public function getSessionIndexes()
    {
        return $this->sessionIndexes;
    }
    public function setSessionIndexes(array $YJ)
    {
        $this->sessionIndexes = $YJ;
    }
    public function getSessionIndex()
    {
        if (!empty($this->sessionIndexes)) {
            goto Yk;
        }
        return NULL;
        Yk:
        return $this->sessionIndexes[0];
    }
    public function setSessionIndex($Sg)
    {
        if (is_null($Sg)) {
            goto vg;
        }
        $this->sessionIndexes = array($Sg);
        goto Uk;
        vg:
        $this->sessionIndexes = array();
        Uk:
    }
    public function toUnsignedXML()
    {
        $IF = $this->toUnsignedXML();
        if (!($this->notOnOrAfter !== NULL)) {
            goto Il;
        }
        $IF->setAttribute("\x4e\157\x74\117\156\x4f\162\101\146\164\145\x72", gmdate("\131\x2d\x6d\x2d\144\x5c\124\110\72\x69\72\x73\x5c\x5a", $this->notOnOrAfter));
        Il:
        if ($this->encryptedNameId === NULL) {
            goto nx;
        }
        $hT = $IF->ownerDocument->createElementNS(SAML2_Const::NS_SAML, "\163\141\155\x6c\72" . "\105\x6e\x63\162\171\160\x74\145\x64\x49\x44");
        $IF->appendChild($hT);
        $hT->appendChild($IF->ownerDocument->importNode($this->encryptedNameId, TRUE));
        goto wd;
        nx:
        SAML2_Utils::addNameId($IF, $this->nameId);
        wd:
        foreach ($this->sessionIndexes as $Sg) {
            SAML2_Utils::addString($IF, SAML2_Const::NS_SAMLP, "\x53\x65\163\x73\151\x6f\x6e\x49\156\144\145\x78", $Sg);
            VJ:
        }
        Gg:
        return $IF;
    }
    public function getId()
    {
        return $this->id;
    }
    public function setId($QO)
    {
        $this->id = $QO;
    }
    public function getIssueInstant()
    {
        return $this->issueInstant;
    }
    public function setIssueInstant($lP)
    {
        $this->issueInstant = $lP;
    }
    public function getDestination()
    {
        return $this->destination;
    }
    public function setDestination($W1)
    {
        $this->destination = $W1;
    }
    public function getIssuer()
    {
        return $this->issuer;
    }
    public function setIssuer($dd)
    {
        $this->issuer = $dd;
    }
}
