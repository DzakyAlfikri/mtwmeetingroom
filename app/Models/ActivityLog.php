<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $fillable = [
        'user_id',
        'activity_type',
        'description',
        'details',
        'ip_address',
        'user_agent',
        'related_booking_id',
        'related_user_id',
        'related_ruang_id',
        'related_gedung_id',
    ];

    protected $casts = [
        'details' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function relatedBooking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'related_booking_id');
    }

    public function relatedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'related_user_id');
    }

    public function relatedRuang(): BelongsTo
    {
        return $this->belongsTo(Ruang::class, 'related_ruang_id');
    }

    public function relatedGedung(): BelongsTo
    {
        return $this->belongsTo(Gedung::class, 'related_gedung_id');
    }

    // Static method untuk log aktivitas
    public static function logActivity(string $activityType, string $description, array $options = [])
    {
        return self::create([
            'user_id' => Auth::id(),
            'activity_type' => $activityType,
            'description' => $description,
            'details' => $options['details'] ?? null,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
            'related_booking_id' => $options['booking_id'] ?? null,
            'related_user_id' => $options['user_id'] ?? null,
            'related_ruang_id' => $options['ruang_id'] ?? null,
            'related_gedung_id' => $options['gedung_id'] ?? null,
        ]);
    }

    // Scope untuk filter berdasarkan tipe aktivitas
    public function scopeOfType($query, string $type)
    {
        return $query->where('activity_type', $type);
    }

    // Scope untuk filter berdasarkan user
    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Scope untuk recent activities
    public function scopeRecent($query, int $limit = 50)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    // Get activity icon based on type
    public function getActivityIcon(): string
    {
        return match($this->activity_type) {
            'user_login' => '<path d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>',
            'user_logout' => '<path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>',
            'user_register', 'user_created' => '<path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>',
            'user_updated' => '<path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>',
            'user_deleted' => '<path d="M13 7a6 6 0 00-12 0v4a6 6 0 0012 0V7zM13 7h3a2 2 0 012 2v9a2 2 0 01-2 2H6a2 2 0 01-2-2v-9a2 2 0 012-2h3"/>',
            'user_password_reset' => '<path d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>',
            'booking_submitted', 'booking_created' => '<path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
            'booking_approved' => '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>',
            'booking_rejected' => '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>',
            'booking_updated' => '<path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>',
            'booking_deleted' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>',
            'ruang_created' => '<path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>',
            'ruang_updated' => '<path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>',
            'ruang_deleted' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>',
            'gedung_created' => '<path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>',
            'gedung_updated' => '<path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>',
            'gedung_deleted' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>',
            default => '<path d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>'
        };
    }

    // Get activity color based on type
    public function getActivityColor(): string
    {
        return match($this->activity_type) {
            'user_login' => 'bg-green-100 text-green-800',
            'user_logout' => 'bg-gray-100 text-gray-800',
            'user_register', 'user_created' => 'bg-blue-100 text-blue-800',
            'user_updated' => 'bg-yellow-100 text-yellow-800',
            'user_deleted' => 'bg-red-100 text-red-800',
            'user_password_reset' => 'bg-orange-100 text-orange-800',
            'booking_submitted', 'booking_created' => 'bg-indigo-100 text-indigo-800',
            'booking_approved' => 'bg-green-100 text-green-800',
            'booking_rejected' => 'bg-red-100 text-red-800',
            'booking_updated' => 'bg-yellow-100 text-yellow-800',
            'booking_deleted' => 'bg-red-100 text-red-800',
            'ruang_created' => 'bg-purple-100 text-purple-800',
            'ruang_updated' => 'bg-yellow-100 text-yellow-800',
            'ruang_deleted' => 'bg-red-100 text-red-800',
            'gedung_created' => 'bg-teal-100 text-teal-800',
            'gedung_updated' => 'bg-yellow-100 text-yellow-800',
            'gedung_deleted' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }
}
