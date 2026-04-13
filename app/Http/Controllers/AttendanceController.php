<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;
use App\Models\ActivityLog;
use App\Services\FaceRecognitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    protected $faceService;

    public function __construct(FaceRecognitionService $faceService)
    {
        $this->faceService = $faceService;
    }

    /**
     * Show scanner page for members
     */
    public function scanner()
    {
        return view('scanner');
    }

    /**
     * Verify face and record attendance
     */
    public function verify(Request $request)
    {
        $request->validate([
            'image' => 'required|string',
        ]);

        try {
            // Check if Python API is running
            if (!$this->faceService->checkApiHealth()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Face Recognition Service tidak aktif. Hubungi administrator.'
                ], 503);
            }

            // Extract base64 image
            $imageData = $request->image;
            if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                $imageData = substr($imageData, strpos($imageData, ',') + 1);
            }
            $imageData = base64_decode($imageData);

            if (!$imageData) {
                return response()->json([
                    'success' => false,
                    'message' => 'Format gambar tidak valid'
                ], 422);
            }

            // Get all registered face embeddings
            $users = User::where('role', 'member')
                ->where('is_active', true)
                ->whereNotNull('face_embedding')
                ->get();

            if ($users->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Belum ada wajah terdaftar dalam sistem'
                ], 404);
            }

            // Prepare embeddings array with user IDs
            $embeddings = [];
            $userIds = [];
            foreach ($users as $user) {
                $embeddings[] = $user->face_embedding;
                $userIds[] = $user->id;
            }

            // Verify face with Python API
            $base64Image = base64_encode($imageData);
            $result = $this->faceService->verifyFace($base64Image, $embeddings);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['error'] ?? 'Wajah tidak dikenali. Pastikan wajah terlihat jelas.'
                ], 422);
            }

            // Get matched user
            $matchedIndex = $result['matched_index'];
            if ($matchedIndex === null || !isset($userIds[$matchedIndex])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Wajah tidak cocok dengan data yang terdaftar'
                ], 422);
            }

            $matchedUser = User::find($userIds[$matchedIndex]);
            if (!$matchedUser) {
                return response()->json([
                    'success' => false,
                    'message' => 'User tidak ditemukan'
                ], 404);
            }

            // Check if already attended today
            $existingAttendance = Attendance::where('user_id', $matchedUser->id)
                ->whereDate('date', today())
                ->first();

            if ($existingAttendance) {
                return response()->json([
                    'success' => false,
                    'message' => "Anda sudah absen hari ini pada pukul {$existingAttendance->time->format('H:i:s')}",
                    'user' => [
                        'name' => $matchedUser->name,
                        'username' => $matchedUser->username,
                    ],
                    'attendance' => [
                        'time' => $existingAttendance->time->format('H:i:s'),
                        'status' => $existingAttendance->status,
                    ]
                ], 422);
            }

            // Record attendance
            $attendance = Attendance::create([
                'user_id' => $matchedUser->id,
                'status' => 'hadir',
                'date' => today(),
                'time' => now()->format('H:i:s'),
                'confidence' => $result['confidence'],
            ]);

            // Log activity
            ActivityLog::logActivity(
                'face_attendance',
                "Absensi via face recognition: {$matchedUser->name}",
                $matchedUser->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil!',
                'user' => [
                    'id' => $matchedUser->id,
                    'name' => $matchedUser->name,
                    'username' => $matchedUser->username,
                    'group' => $matchedUser->group,
                ],
                'attendance' => [
                    'id' => $attendance->id,
                    'date' => $attendance->date->format('d/m/Y'),
                    'time' => $attendance->time->format('H:i:s'),
                    'confidence' => round($result['confidence'] * 100, 1),
                    'status' => $attendance->status,
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Attendance verification error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.'
            ], 500);
        }
    }
}