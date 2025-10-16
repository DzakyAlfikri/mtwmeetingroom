<?php

namespace App\View\Composers;

use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Gedung;
use App\Models\Ruang;
use App\Models\Booking;
use Carbon\Carbon;

class SuperadminSidebarComposer
{
    public function compose(View $view)
    {
        // Pastikan hanya untuk superadmin
        if (Auth::check() && Auth::user()->usertype === 'superadmin') {
            $sidebarData = [
                // User statistics
                'totalUsers' => User::count(),
                'totalAdmin' => User::where('usertype', 'admin')->count(),
                'totalPegawai' => User::where('usertype', 'pegawai')->count(),
                'totalSuperadmin' => User::where('usertype', 'superadmin')->count(),
                
                // Building & Room statistics
                'totalGedung' => Gedung::count(),
                'totalRuangan' => Ruang::count(),
                'ruanganAktif' => Ruang::where('status', 'aktif')->count(),
                'ruanganNonaktif' => Ruang::where('status', 'nonaktif')->count(),
                
                // Booking statistics
                'totalBooking' => Booking::count(),
                'bookingPending' => Booking::where('status', 'pending')->count(),
                'bookingApproved' => Booking::where('status', 'approved')->count(),
                'bookingRejected' => Booking::where('status', 'rejected')->count(),
                'bookingHariIni' => Booking::whereDate('tanggal', Carbon::today())->count(),
                'bookingBulanIni' => Booking::whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->count(),
                
                // Recent activities
                'recentActivitiesCount' => Booking::where('created_at', '>=', Carbon::now()->subHours(24))->count(),
                
                // Weekly summary
                'weeklyBookings' => Booking::whereBetween('created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])->count(),
                
                // Monthly summary
                'monthlyNewUsers' => User::whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year)
                    ->count(),
            ];

            $view->with('superadminSidebarData', $sidebarData);
        }
    }
}