<?php

use Illuminate\Support\Facades\Route;
use App\Services\FaceRecognitionService;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Health Check
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
        'version' => app()->version(),
    ]);
});

// Check Face Recognition API Status
Route::get('/check-face-api', function (FaceRecognitionService $faceService) {
    $isOnline = $faceService->checkApiHealth();
    
    return response()->json([
        'status' => $isOnline ? 'ok' : 'offline',
        'message' => $isOnline ? 'Face Recognition API is online' : 'Face Recognition API is offline',
        'api_url' => config('face_recognition.api_url'),
    ]);
});