<?php


class AESEncryption
{
    public static function encrypt_data($GD, $Qs)
    {
        return base64_encode(openssl_encrypt($GD, "\141\x65\x73\x2d\x31\62\x38\55\145\x63\142", $Qs, OPENSSL_RAW_DATA));
    }
    public static function decrypt_data($GD, $Qs)
    {
        return openssl_decrypt(base64_decode($GD), "\x61\145\x73\55\x31\x32\70\x2d\x65\x63\x62", $Qs, OPENSSL_RAW_DATA);
    }
}
