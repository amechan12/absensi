<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Attendance;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics untuk dashboard
        $stats = [
            'total_members' => User::where('role', 'member')->count(),
            'total_hadir' => Attendance::whereDate('date', today())
                ->where('status', 'hadir')
                ->count(),
            'total_izin' => Attendance::whereDate('date', today())
                ->where('status', 'izin')
                ->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
