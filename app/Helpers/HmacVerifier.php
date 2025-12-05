<?php

namespace App\Helpers;

class HmacVerifier
{
    public static function verify(string $signature, string $payload, string $secret): bool
    {
        $calculated_hmac = base64_encode(hash_hmac('sha256', $payload, $secret, true));
        return $signature == $calculated_hmac;
    }
}
