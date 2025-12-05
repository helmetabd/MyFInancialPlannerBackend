<?php

namespace App\Helpers;

class EditResponseHelper
{
   public static function json($status, $data, $params){
    $response = collect();
    $response->put('data', $data);
    $response->put('params', $params);
    return response()->json($response, $status);
   }
}
