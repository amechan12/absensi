<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class MemberController extends Controller
{
    /**
     * Member Dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Get attendance statistics for current member
        $stats = [
            'total_hadir' => Attendance::where('user_id', $user->id)
                ->where('status', 'hadir')
                ->count(),
            'total_izin' => Attendance::where('user_id', $user->id)
                ->where('status', 'izin')
                ->count(),
            'total_sakit' => Attendance::where('user_id', $user->id)
                ->where('status', 'sakit')
                ->count(),
            'total_alpha' => Attendance::where('user_id', $user->id)
                ->where('status', 'alpha')
                ->count(),
        ];

        // Check if attended today
        $todayAttendance = Attendance::where('user_id', $user->id)
            ->whereDate('date', today())
            ->first();

        return view('member.dashboard', compact('user', 'stats', 'todayAttendance'));
    }

    /**
     * Member Attendance Log
     */
    public function log(Request $request)
    {
        $user = Auth::user();

        $query = Attendance::where('user_id', $user->id)
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc');

        // Filter by date range if provided
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // Filter by month if provided
        if ($request->has('month') && $request->has('year')) {
            $query->whereMonth('date', $request->month)
                ->whereYear('date', $request->year);
        }

        $attendances = $query->paginate(20);

        // Monthly statistics
        $monthlyStats = [
            'hadir' => Attendance::where('user_id', $user->id)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->where('status', 'hadir')
                ->count(),
            'izin' => Attendance::where('user_id', $user->id)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->where('status', 'izin')
                ->count(),
            'sakit' => Attendance::where('user_id', $user->id)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->where('status', 'sakit')
                ->count(),
            'alpha' => Attendance::where('user_id', $user->id)
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->where('status', 'alpha')
                ->count(),
        ];

        return view('member.log', compact('attendances', 'monthlyStats'));
    }

    /**
     * Member Profile
     */
    public function profile()
    {
        $user = Auth::user();
        return view('member.profile', compact('user'));
    }

    /**
     * Update Profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'username' => $request->username,
        ]);

        ActivityLog::logActivity('update_profile', "Member update profile: {$user->name}");

        return back()->with('success', 'Profile berhasil diupdate');
    }

    /**
     * Change Password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required|string',
            'new_password' => 'required|string|min:6',
        ]);

        $user = Auth::user();

        // Check old password
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->with('error', 'Password lama tidak sesuai');
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        ActivityLog::logActivity('change_password', "Member ganti password: {$user->name}");

        return back()->with('success', 'Password berhasil diubah');
    }

    /**
     * Store Manual Attendance (Member can only input: hadir, izin, sakit)
     */
    public function storeAttendance(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'date' => 'required|date|before_or_equal:today',
            'status' => 'required|in:hadir,izin,sakit', // ONLY these 3, NO alpha
            'notes' => 'nullable|string|max:500',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Max 2MB
            'location' => 'nullable|string|max:255',
        ]);

        try {
            // Check if already attended on this date
            $existing = Attendance::where('user_id', $user->id)
                ->whereDate('date', $request->date)
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah absen pada tanggal tersebut'
                ], 422);
            }

            // Handle photo upload if provided
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('attendance_photos', 'public');
            }

            // Create attendance record
            $attendance = Attendance::create([
                'user_id' => $user->id,
                'status' => $request->status,
                'date' => $request->date,
                'time' => now()->format('H:i:s'),
                'confidence' => null, // Manual entry, no confidence score
                'notes' => $request->notes,
                'photo' => $photoPath,
                'location' => $request->location,
            ]);

            ActivityLog::logActivity(
                'manual_attendance',
                "Member absen manual: {$user->name} - {$request->status}",
                $user->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil disimpan',
                'data' => $attendance
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan absensi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadReport(Request $request)
    {
        $user = Auth::user();

        // Get filter parameters
        $periode = $request->get('periode', 'all');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        // Build query
        $query = Attendance::where('user_id', $user->id)
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc');

        // Apply filters
        $periodeText = 'Semua';

        if ($periode == 'today') {
            $query->whereDate('date', Carbon::today());
            $periodeText = Carbon::today()->format('d-m-Y');
        } elseif ($periode == 'week') {
            $query->whereBetween('date', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ]);
            $periodeText = 'Minggu Ini';
        } elseif ($periode == 'month') {
            $query->whereMonth('date', Carbon::now()->month)
                ->whereYear('date', Carbon::now()->year);
            $periodeText = Carbon::now()->format('F Y');
        } elseif ($periode == 'custom' && $startDate && $endDate) {
            $query->whereBetween('date', [$startDate, $endDate]);
            $periodeText = Carbon::parse($startDate)->format('d-m-Y') . ' s/d ' .
                Carbon::parse($endDate)->format('d-m-Y');
        }

        $logs = $query->get();

        // Generate PDF
        $pdf = Pdf::loadView('member.report-pdf', [
            'user' => $user,
            'logs' => $logs,
            'periode' => $periodeText
        ]);

        // Set paper size and orientation
        $pdf->setPaper('a4', 'portrait');

        // Generate filename
        $filename = 'Laporan_Absensi_' . str_replace(' ', '_', $user->name) . '_' . date('Y-m-d') . '.pdf';

        // Log activity
        ActivityLog::logActivity(
            'download_report',
            "Member download laporan: {$user->name} - Periode: {$periodeText}",
            $user->id
        );

        // Download PDF
        return $pdf->download($filename);
    }
}
