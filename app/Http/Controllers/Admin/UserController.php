<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use App\Services\FaceRecognitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    protected $faceService;

    public function __construct(FaceRecognitionService $faceService)
    {
        $this->faceService = $faceService;
    }

    /**
     * Display a listing of members
     */
    public function index()
    {
        $users = User::where('role', 'member')
            ->with(['attendances' => function($query) {
                $query->whereDate('date', today());
            }])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Store a newly created member
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
            'group' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::create([
                'name' => $request->name,
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role' => 'member',
                'group' => $request->group,
                'is_active' => true,
            ]);

            ActivityLog::logActivity(
                'create_member',
                "Membuat anggota baru: {$user->name}",
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Anggota berhasil ditambahkan',
                'data' => $user
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan anggota: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified member
     */
    public function update(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:6',
            'group' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $data = [
                'name' => $request->name,
                'username' => $request->username,
                'group' => $request->group,
                'is_active' => $request->is_active ?? $user->is_active,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            ActivityLog::logActivity(
                'update_member',
                "Mengupdate data anggota: {$user->name}",
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Data anggota berhasil diupdate',
                'data' => $user
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate anggota: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified member
     */
    public function destroy(User $user)
    {
        try {
            // Hapus foto wajah jika ada
            if ($user->face_image_path && Storage::exists($user->face_image_path)) {
                Storage::delete($user->face_image_path);
            }

            $userName = $user->name;
            $user->delete();

            ActivityLog::logActivity(
                'delete_member',
                "Menghapus anggota: {$userName}",
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Anggota berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus anggota: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Register face for a member
     */
    public function registerFace(Request $request, User $user)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|string', // Base64 image
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Check if Python API is running
            if (!$this->faceService->checkApiHealth()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Face Recognition Service tidak aktif. Pastikan Python API sudah berjalan.'
                ], 503);
            }

            // Extract base64 image (remove data:image/...;base64, prefix if exists)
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

            // Save temporary image
            $tempPath = 'temp/' . uniqid() . '.jpg';
            Storage::put($tempPath, $imageData);

            // Get embedding from Python API
            $base64Image = base64_encode($imageData);
            $embedding = $this->faceService->registerFace($base64Image);

            // Delete temp file
            Storage::delete($tempPath);

            if (!$embedding) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mendeteksi wajah. Pastikan wajah terlihat jelas dan hanya ada 1 wajah dalam foto.'
                ], 422);
            }

            // Save face image
            $facePath = 'face_images/' . $user->id . '_' . time() . '.jpg';
            Storage::put($facePath, $imageData);

            // Delete old face image if exists
            if ($user->face_image_path && Storage::exists($user->face_image_path)) {
                Storage::delete($user->face_image_path);
            }

            // Update user with embedding and image path
            $user->update([
                'face_embedding' => $embedding,
                'face_image_path' => $facePath,
            ]);

            ActivityLog::logActivity(
                'register_face',
                "Mendaftarkan wajah untuk anggota: {$user->name}",
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Wajah berhasil didaftarkan',
                'data' => [
                    'face_image_url' => Storage::url($facePath)
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mendaftarkan wajah: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get face image from private storage
     */
    public function getFaceImage(User $user)
    {
        if (!$user->face_image_path || !Storage::exists($user->face_image_path)) {
            abort(404);
        }

        return response()->file(Storage::path($user->face_image_path));
    }

    /**
     * Delete registered face
     */
    public function deleteFace(User $user)
    {
        try {
            if ($user->face_image_path && Storage::exists($user->face_image_path)) {
                Storage::delete($user->face_image_path);
            }

            $user->update([
                'face_embedding' => null,
                'face_image_path' => null,
            ]);

            ActivityLog::logActivity(
                'delete_face',
                "Menghapus data wajah untuk anggota: {$user->name}",
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Data wajah berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data wajah: ' . $e->getMessage()
            ], 500);
        }
    }
}