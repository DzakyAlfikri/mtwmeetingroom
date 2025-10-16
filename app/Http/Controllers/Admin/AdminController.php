<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ruang;
use App\Models\Gedung;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalRuangan = Ruang::where('status', 'aktif')->count();
        $pendingApproval = Booking::where('status', 'pending')->count();
        $bookingHariIni = Booking::whereDate('tanggal', Carbon::today())->count();
        $totalGedung = Gedung::count();

        // Recent bookings untuk activity feed
        $recentBookings = Booking::with(['user', 'ruang.gedung'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Booking hari ini untuk jadwal
        $todayBookings = Booking::with(['user', 'ruang.gedung'])
            ->whereDate('tanggal', Carbon::today())
            ->orderBy('jam_mulai')
            ->get();

        // Statistik booking berdasarkan status
        $bookingStats = [
            'pending' => Booking::where('status', 'pending')->count(),
            'approved' => Booking::where('status', 'approved')->count(),
            'rejected' => Booking::where('status', 'rejected')->count(),
        ];

        // Booking minggu ini
        $weeklyBookings = Booking::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->count();

        // Ruangan paling sering digunakan
        $popularRooms = Booking::select('ruang_id')
            ->selectRaw('COUNT(*) as booking_count')
            ->with('ruang.gedung')
            ->where('status', 'approved')
            ->groupBy('ruang_id')
            ->orderBy('booking_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRuangan',
            'pendingApproval', 
            'bookingHariIni',
            'totalGedung',
            'recentBookings',
            'todayBookings',
            'bookingStats',
            'weeklyBookings',
            'popularRooms'
        ));
    }
}
