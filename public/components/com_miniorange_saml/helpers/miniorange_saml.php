<?php


defined("\137\112\x45\130\x45\103") or die;
class Miniorange_samlHelpersMiniorange_saml
{
    public static function getModel($Vp)
    {
        $i8 = null;
        if (!file_exists(JPATH_SITE . "\x2f\143\x6f\x6d\x70\x6f\156\x65\x6e\164\163\x2f\x63\157\155\x5f\155\x69\x6e\151\157\x72\141\x6e\147\x65\137\x73\141\155\x6c\57\155\157\x64\x65\x6c\x73\57" . strtolower($Vp) . "\56\160\150\160")) {
            goto wT;
        }
        require_once JPATH_SITE . "\x2f\143\157\155\x70\157\x6e\x65\156\x74\163\57\x63\x6f\x6d\137\x6d\x69\156\151\157\162\141\x6e\147\145\137\x73\141\x6d\154\x2f\155\x6f\x64\145\154\163\57" . strtolower($Vp) . "\56\x70\150\x70";
        $i8 = JModelLegacy::getInstance($Vp, "\115\x69\x6e\x69\157\162\x61\156\147\145\x5f\x73\141\x6d\154\115\x6f\144\x65\154");
        wT:
        return $i8;
    }
}
