<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Gedung;
use App\Models\Ruang;
use App\Models\Booking;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SuperadminController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalUsers = User::count();
        $totalGedung = Gedung::count();
        $totalRuangan = Ruang::count();
        $ruanganAktif = Ruang::where('status', 'aktif')->count();
        $totalBooking = Booking::count();
        $bookingBulanIni = Booking::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        
        // Admin aktif (berdasarkan user type admin dan superadmin)
        $adminAktif = User::whereIn('usertype', ['admin', 'superadmin'])->count();
        
        // User berdasarkan type
        $userStats = [
            'admin' => User::where('usertype', 'admin')->count(),
            'pegawai' => User::where('usertype', 'pegawai')->count(),
            'superadmin' => User::where('usertype', 'superadmin')->count(),
        ];
        
        // Booking berdasarkan status
        $bookingStats = [
            'pending' => Booking::where('status', 'pending')->count(),
            'approved' => Booking::where('status', 'approved')->count(),
            'rejected' => Booking::where('status', 'rejected')->count(),
        ];
        
        // Booking hari ini
        $bookingHariIni = Booking::whereDate('tanggal', Carbon::today())->count();
        
        // Booking minggu ini
        $weeklyBookings = Booking::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->count();
        
        // Recent bookings untuk monitoring
        $recentBookings = Booking::with(['user', 'ruang.gedung'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Gedung dengan jumlah ruangan terbanyak
        $gedungPopuler = Gedung::withCount('ruangs')
            ->orderBy('ruangs_count', 'desc')
            ->limit(5)
            ->get();
        
        // Ruangan paling sering digunakan
        $ruanganPopuler = Booking::select('ruang_id')
            ->selectRaw('COUNT(*) as booking_count')
            ->with('ruang.gedung')
            ->where('status', 'approved')
            ->groupBy('ruang_id')
            ->orderBy('booking_count', 'desc')
            ->limit(5)
            ->get();
        
        // User paling aktif dalam booking
        $userAktif = Booking::select('user_id')
            ->selectRaw('COUNT(*) as booking_count')
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('booking_count', 'desc')
            ->limit(5)
            ->get();
        
        // Statistik booking per bulan (6 bulan terakhir)
        $bookingTrend = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $count = Booking::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
            $bookingTrend->push([
                'month' => $month->format('M Y'),
                'count' => $count
            ]);
        }

        return view('superadmin.dashboard', compact(
            'totalUsers',
            'totalGedung',
            'totalRuangan',
            'ruanganAktif',
            'totalBooking',
            'bookingBulanIni',
            'adminAktif',
            'userStats',
            'bookingStats',
            'bookingHariIni',
            'weeklyBookings',
            'recentBookings',
            'gedungPopuler',
            'ruanganPopuler',
            'userAktif',
            'bookingTrend'
        ));
    }

    public function activityLogs(Request $request)
    {
        $query = ActivityLog::with(['user', 'relatedBooking.ruang.gedung', 'relatedUser', 'relatedRuang.gedung', 'relatedGedung'])
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Filter berdasarkan tipe aktivitas
        if ($request->filled('activity_type')) {
            $query->where('activity_type', $request->activity_type);
        }

        // Filter berdasarkan user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $activityLogs = $query->paginate(20);

        // Data untuk filter
        $activityTypes = ActivityLog::distinct()->pluck('activity_type');
        $users = User::orderBy('name')->get(['id', 'name']);

        // Statistik aktivitas
        $stats = [
            'total_activities' => ActivityLog::count(),
            'today_activities' => ActivityLog::whereDate('created_at', Carbon::today())->count(),
            'week_activities' => ActivityLog::whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])->count(),
            'month_activities' => ActivityLog::whereMonth('created_at', Carbon::now()->month)
                ->whereYear('created_at', Carbon::now()->year)
                ->count(),
        ];

        // Recent activity summary by type
        $activitySummary = ActivityLog::select('activity_type', DB::raw('count(*) as count'))
            ->whereDate('created_at', '>=', Carbon::now()->subDays(7))
            ->groupBy('activity_type')
            ->orderBy('count', 'desc')
            ->get();

        return view('superadmin.activity-logs', compact(
            'activityLogs',
            'activityTypes',
            'users',
            'stats',
            'activitySummary'
        ));
    }
}
