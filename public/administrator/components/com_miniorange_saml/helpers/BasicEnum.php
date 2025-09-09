<?php


abstract class BasicEnum
{
    private static $constCacheArray = NULL;
    public static function getConstants()
    {
        if (!(self::$constCacheArray == NULL)) {
            goto r1;
        }
        self::$constCacheArray = array();
        r1:
        $re = get_called_class();
        if (array_key_exists($re, self::$constCacheArray)) {
            goto yI;
        }
        $nI = new ReflectionClass($re);
        self::$constCacheArray[$re] = $nI->getConstants();
        yI:
        return self::$constCacheArray[$re];
    }
    public static function isValidName($Vp, $rg = false)
    {
        $Lx = self::getConstants();
        if (!$rg) {
            goto iZ;
        }
        return array_key_exists($Vp, $Lx);
        iZ:
        $KT = array_map("\x73\164\x72\x74\x6f\154\x6f\167\145\162", array_keys($Lx));
        return in_array(strtolower($Vp), $KT);
    }
    public static function isValidValue($wk, $rg = true)
    {
        $BY = array_values(self::getConstants());
        return in_array($wk, $BY, $rg);
    }
}
