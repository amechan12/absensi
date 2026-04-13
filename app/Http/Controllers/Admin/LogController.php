<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LogController extends Controller
{
    /**
     * Display attendance logs
     */
    public function index(Request $request)
    {
        $query = Attendance::with('user')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc');

        // Filter by date range
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $attendances = $query->get();

        // Statistics
        $stats = [
            'total_members' => User::where('role', 'member')->count(),
            'total_hadir' => Attendance::whereDate('date', today())
                ->where('status', 'hadir')
                ->count(),
            'total_izin' => Attendance::whereDate('date', today())
                ->where('status', 'izin')
                ->count(),
        ];

        return view('admin.log', compact('attendances', 'stats'));
    }

    /**
     * Get attendance data for DataTables
     */
    public function getData(Request $request)
    {
        $query = Attendance::with('user');

        // Apply filters
        $filter = $request->filter ?? 'all';
        
        switch ($filter) {
            case '7':
                $query->where('date', '>=', now()->subDays(7));
                break;
            case '30':
                $query->where('date', '>=', now()->subDays(30));
                break;
            case 'thismonth':
                $query->whereMonth('date', now()->month)
                      ->whereYear('date', now()->year);
                break;
            case 'lastmonth':
                $query->whereMonth('date', now()->subMonth()->month)
                      ->whereYear('date', now()->subMonth()->year);
                break;
            case 'custom':
                if ($request->has('start_date') && $request->has('end_date')) {
                    $query->whereBetween('date', [
                        $request->start_date,
                        $request->end_date
                    ]);
                }
                break;
        }

        $attendances = $query->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        return response()->json([
            'data' => $attendances->map(function($attendance) {
                return [
                    'id' => $attendance->id,
                    'nama' => $attendance->user->name,
                    'status' => $attendance->status,
                    'tanggal' => $attendance->date->format('d/m/Y'),
                    'waktu' => $attendance->time->format('H:i:s'),
                    'confidence' => $attendance->confidence ? round($attendance->confidence * 100, 1) . '%' : '-',
                    'location' => $attendance->location ?? '-',
                    'notes' => $attendance->notes ?? '-',
                ];
            })
        ]);
    }

    /**
     * Store manual attendance
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:hadir,izin,sakit,alpha',
            'date' => 'required|date',
            'notes' => 'nullable|string|max:500',
            'location' => 'nullable|string|max:255',
        ]);

        try {
            // Check if already exists
            $existing = Attendance::where('user_id', $request->user_id)
                ->whereDate('date', $request->date)
                ->first();

            if ($existing) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anggota sudah absen pada tanggal tersebut'
                ], 422);
            }

            $attendance = Attendance::create([
                'user_id' => $request->user_id,
                'status' => $request->status,
                'date' => $request->date,
                'time' => now()->format('H:i:s'),
                'notes' => $request->notes,
                'location' => $request->location,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil ditambahkan',
                'data' => $attendance->load('user')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan absensi: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete attendance record
     */
    public function destroy(Attendance $attendance)
    {
        try {
            $attendance->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data absensi berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}