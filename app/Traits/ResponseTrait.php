<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ResponseTrait
{
    public function success(int $code = 200, string $message = null, $extra = []): JsonResponse
    {
        return response()->json([
            'sucess' => true,
            'message' => $message,
            'data' => $extra
        ], $code);
    }

    public function failed(int $code = 400, string $message = null, $extra = []): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $extra
        ], $code);
    }
}
