<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FaceRecognitionService
{
    private string $baseUrl;
    private int $timeout;
    private float $confidenceThreshold;

    public function __construct()
    {
        $this->baseUrl = config('face_recognition.api_url', 'http://localhost:5000');
        $this->timeout = config('face_recognition.timeout', 30);
        $this->confidenceThreshold = config('face_recognition.confidence_threshold', 0.6);
    }

    /**
     * Register new face - generate embedding dari foto wajah
     * 
     * @param string $imageBase64 Base64 encoded image
     * @return array|null Face embedding array atau null jika gagal
     */
    public function registerFace(string $imageBase64): ?array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/api/register-face", [
                    'image' => $imageBase64,
                ]);

            $data = $response->json() ?? [];

            if ($response->successful()) {
                if ($data['success'] ?? false) {
                    return $data['embedding'];
                }
                
                Log::warning('Face registration failed', [
                    'error' => $data['error'] ?? 'Unknown error',
                    'error_code' => $data['error_code'] ?? null,
                    'details' => $data['details'] ?? null
                ]);
                return null;
            }

            Log::error('Face recognition API error', [
                'status' => $response->status(),
                'body' => $response->body(),
                'error_data' => $data
            ]);
            return null;

        } catch (\Exception $e) {
            Log::error('Face recognition service exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * Verify face - cocokkan wajah dengan embedding yang terdaftar
     * 
     * @param string $imageBase64 Base64 encoded image
     * @param array $registeredEmbeddings Array of registered face embeddings
     * @return array ['success' => bool, 'matched_index' => int|null, 'confidence' => float|null, 'error' => string|null, ...]
     */
    public function verifyFace(string $imageBase64, array $registeredEmbeddings): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->post("{$this->baseUrl}/api/verify-face", [
                    'image' => $imageBase64,
                    'embeddings' => $registeredEmbeddings,
                    'threshold' => $this->confidenceThreshold,
                ]);

            // Get full response data
            $data = $response->json() ?? [];
            
            // If response is successful (2xx status code)
            if ($response->successful()) {
                return [
                    'success' => $data['success'] ?? false,
                    'matched_index' => $data['matched_index'] ?? null,
                    'confidence' => $data['confidence'] ?? null,
                    'distance' => $data['distance'] ?? null,
                    'error' => $data['error'] ?? null,
                    // Forward additional error details
                    'error_code' => $data['error_code'] ?? null,
                    'suggestions' => $data['suggestions'] ?? null,
                    'details' => $data['details'] ?? null,
                ];
            }

            // If response failed (4xx, 5xx), forward ALL error details from Python API
            Log::warning('Face verification API returned error', [
                'status' => $response->status(),
                'response' => $data
            ]);

            return [
                'success' => false,
                'matched_index' => null,
                'confidence' => null,
                'distance' => null,
                'error' => $data['error'] ?? 'API request failed: ' . $response->status(),
                // Forward ALL error details from Python API
                'error_code' => $data['error_code'] ?? 'API_ERROR',
                'suggestions' => $data['suggestions'] ?? [],
                'details' => $data['details'] ?? [
                    'http_status' => $response->status(),
                    'response_body' => $data
                ],
            ];

        } catch (\Exception $e) {
            Log::error('Face verification exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'matched_index' => null,
                'confidence' => null,
                'distance' => null,
                'error' => 'Service error: ' . $e->getMessage(),
                'error_code' => 'SERVICE_EXCEPTION',
                'suggestions' => ['Coba lagi dalam beberapa saat', 'Hubungi administrator jika masalah berlanjut'],
                'details' => [
                    'exception' => get_class($e),
                    'message' => $e->getMessage()
                ],
            ];
        }
    }

    /**
     * Check if Python API is running
     */
    public function checkApiHealth(): bool
    {
        try {
            $response = Http::timeout(5)
                ->get("{$this->baseUrl}/api/health");

            return $response->successful() && ($response->json()['status'] ?? '') === 'ok';
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get confidence threshold
     */
    public function getConfidenceThreshold(): float
    {
        return $this->confidenceThreshold;
    }

    /**
     * Convert image file to base64
     */
    public function imageToBase64($imagePath): ?string
    {
        try {
            if (file_exists($imagePath)) {
                $imageData = file_get_contents($imagePath);
                return base64_encode($imageData);
            }
            return null;
        } catch (\Exception $e) {
            Log::error('Image to base64 conversion failed', [
                'path' => $imagePath,
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }
}