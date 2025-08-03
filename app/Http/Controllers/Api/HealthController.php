<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    /**
     * Health check endpoint
     */
    public function check(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => 'API is running',
            'timestamp' => now(),
            'version' => '1.0.0'
        ]);
    }

    /**
     * Get application info
     */
    public function info(): JsonResponse
    {
        return response()->json([
            'app_name' => config('app.name'),
            'environment' => config('app.env'),
            'debug' => config('app.debug'),
            'version' => '1.0.0'
        ]);
    }
} 