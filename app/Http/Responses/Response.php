<?php

namespace App\Http\Responses;

class Response
{
    public static function Success($data, $message, $code = 200)
    {
        return response()->json([
            'data' => $data,
            'status' => 1,
            'message' => $message,
        ], $code);
    }

    public static function Error($data, $message, $code = 500)
    {
        return response()->json([
            'data' => $data,
            'status' => 0,
            'message' => $message,
        ], $code);
    }
}
