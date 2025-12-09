<?php

namespace App\Helpers;

class ApiResponse
{
    public static function send($status, $data = null, $message = "")
    {
        return response()->json([
            'status'  => $status,
            'data'    => $data,
            'message' => $message
        ]);
    }
}
