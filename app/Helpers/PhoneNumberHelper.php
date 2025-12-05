<?php

namespace App\Helpers;

class PhoneNumberHelper
{
    public static function handle(string $phone)
    {
        $leadingZero = substr($phone, 0, 1);
        if($leadingZero == 0){
            $phone = ltrim($phone, 0);
            $phone = "62" . $phone;
        }
        $prefix = substr((int)$phone,0, 2);
        if($leadingZero != 0 && $prefix != 62){
            if($prefix != 62){
                $phone = "62" . $phone;
            }
        }
        $nospaces = preg_replace('/\s+/', '', $phone);
        $nodash = str_replace('-', '', $nospaces);
        $phone = (int)$nodash;
        
        return (string) '+' . $phone;
    }
    public static function noPlus(string $phone)
    {
        $leadingZero = substr($phone, 0, 1);
        if($leadingZero == 0){
            $phone = ltrim($phone, 0);
            $phone = "62" . $phone;
        }
        $prefix = substr((int)$phone,0, 2);
        if($leadingZero != 0 && $prefix != 62){
            if($prefix != 62){
                $phone = "62" . $phone;
            }
        }
        $nospaces = preg_replace('/\s+/', '', $phone);
        $nodash = str_replace('-', '', $nospaces);
        $phone = (int)$nodash;
        
        return (string) $phone;
    }
}
