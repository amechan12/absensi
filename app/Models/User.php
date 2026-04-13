<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
        'group',
        'face_embedding',
        'face_image_path',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'face_embedding' => 'array', // Auto convert JSON to array
    ];

    // Relasi ke attendances
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    // Relasi ke activity logs
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    // Check if user has face registered
    public function hasFaceRegistered(): bool
    {
        return !empty($this->face_embedding);
    }

    // Get today's attendance
    public function todayAttendance()
    {
        return $this->attendances()
            ->whereDate('date', today())
            ->first();
    }

    // Check if already attended today
    public function hasAttendedToday(): bool
    {
        return $this->todayAttendance() !== null;
    }
}