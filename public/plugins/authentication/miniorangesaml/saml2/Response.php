<?php


include_once "\101\163\x73\x65\162\x74\151\157\x6e\56\160\x68\x70";
class SAML2_Response
{
    private $assertions;
    private $destination;
    private $certificates;
    private $signatureData;
    public function __construct(DOMElement $ZI = NULL)
    {
        $this->assertions = array();
        $this->certificates = array();
        if (!($ZI === NULL)) {
            goto eV;
        }
        return;
        eV:
        $ao = Utilities_SAML::validateElement($ZI);
        if (!($ao !== FALSE)) {
            goto el;
        }
        $this->certificates = $ao["\x43\145\x72\x74\x69\x66\x69\x63\141\x74\145\x73"];
        $this->signatureData = $ao;
        el:
        if (!$ZI->hasAttribute("\104\x65\x73\164\151\156\141\x74\x69\157\156")) {
            goto W2;
        }
        $this->destination = $ZI->getAttribute("\104\145\163\164\151\x6e\141\x74\x69\x6f\156");
        W2:
        $x1 = $ZI->firstChild;
        n1:
        if (!($x1 !== NULL)) {
            goto Hw;
        }
        if (!($x1->namespaceURI !== "\165\162\156\72\157\141\x73\151\163\x3a\x6e\141\155\145\x73\72\x74\143\x3a\123\x41\x4d\x4c\x3a\62\x2e\x30\72\141\163\x73\x65\162\164\x69\157\x6e")) {
            goto Mm;
        }
        goto jP;
        Mm:
        if (!($x1->localName === "\x41\163\x73\x65\x72\x74\x69\157\156" || $x1->localName === "\x45\x6e\143\x72\171\160\x74\145\144\x41\x73\163\145\162\164\x69\157\x6e")) {
            goto XX;
        }
        $this->assertions[] = new SAML2_Assertion($x1);
        XX:
        jP:
        $x1 = $x1->nextSibling;
        goto n1;
        Hw:
    }
    public function getAssertions()
    {
        return $this->assertions;
    }
    public function setAssertions(array $Xd)
    {
        $this->assertions = $Xd;
    }
    public function getDestination()
    {
        return $this->destination;
    }
    public function toUnsignedXML()
    {
        $SW = $this->toUnsignedXML();
        foreach ($this->assertions as $Gy) {
            $Gy->toXML($SW);
            Le:
        }
        aQ:
        return $SW;
    }
    public function getCertificates()
    {
        return $this->certificates;
    }
    public function getSignatureData()
    {
        return $this->signatureData;
    }
}
