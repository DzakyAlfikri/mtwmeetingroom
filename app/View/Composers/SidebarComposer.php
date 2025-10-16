<?php

namespace App\View\Composers;

use Illuminate\View\View;
use App\Models\Booking;
use App\Models\Ruang;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class SidebarComposer
{
    /**
     * Bind data to the view.
     *
     * @param  View  $view
     * @return void
     */
    public function compose(View $view)
    {
        $user = Auth::user();
        $sidebarData = [];

        if ($user && $user->usertype === 'admin') {
            $sidebarData = [
                'pendingBookings' => Booking::where('status', 'pending')->count(),
                'todayBookings' => Booking::whereDate('tanggal', Carbon::today())->count(),
                'totalRuangan' => Ruang::where('status', 'aktif')->count(),
                'weeklyBookings' => Booking::whereBetween('created_at', [
                    Carbon::now()->startOfWeek(),
                    Carbon::now()->endOfWeek()
                ])->count(),
                'monthlyBookings' => Booking::whereBetween('created_at', [
                    Carbon::now()->startOfMonth(),
                    Carbon::now()->endOfMonth()
                ])->count(),
            ];
        } elseif ($user && $user->usertype === 'pegawai') {
            $sidebarData = [
                'userPendingBookings' => Booking::where('user_id', $user->id)
                    ->where('status', 'pending')
                    ->count(),
                'userTotalBookings' => Booking::where('user_id', $user->id)->count(),
                'availableRooms' => Ruang::where('status', 'aktif')->count(),
            ];
        }

        $view->with('sidebarData', $sidebarData);
    }
}