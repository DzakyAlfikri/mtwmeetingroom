<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ruang;
use App\Models\Gedung;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class RuangController extends Controller
{
    public function index()
    {
        $ruangs = Ruang::with(['gedung', 'bookings' => function($query) {
            $query->where('status', 'approved')
                  ->whereDate('tanggal', '>=', Carbon::today());
        }])
        ->withCount([
            'bookings as total_bookings',
            'bookings as pending_bookings' => function($query) {
                $query->where('status', 'pending');
            },
            'bookings as today_bookings' => function($query) {
                $query->whereDate('tanggal', Carbon::today());
            }
        ])
        ->paginate(12);

        // Statistics
        $stats = [
            'total_ruangan' => Ruang::count(),
            'aktif' => Ruang::where('status', 'aktif')->count(),
            'nonaktif' => Ruang::where('status', 'nonaktif')->count(),
            'total_gedung' => Gedung::count(),
            'occupied_today' => Ruang::whereHas('bookings', function($query) {
                $query->where('status', 'approved')
                      ->whereDate('tanggal', Carbon::today())
                      ->where('jam_mulai', '<=', Carbon::now()->format('H:i'))
                      ->where('jam_selesai', '>=', Carbon::now()->format('H:i'));
            })->count(),
        ];

        return view('admin.ruang.index', compact('ruangs', 'stats'));
    }

    public function show(Ruang $ruang)
    {
        $ruang->load([
            'gedung',
            'bookings' => function($query) {
                $query->with('user')
                      ->orderBy('tanggal', 'desc')
                      ->orderBy('jam_mulai', 'desc')
                      ->limit(10);
            }
        ]);

        // Booking statistics untuk ruangan ini
        $bookingStats = [
            'total' => $ruang->bookings()->count(),
            'approved' => $ruang->bookings()->where('status', 'approved')->count(),
            'pending' => $ruang->bookings()->where('status', 'pending')->count(),
            'rejected' => $ruang->bookings()->where('status', 'rejected')->count(),
            'this_month' => $ruang->bookings()
                ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
                ->count(),
        ];

        // Upcoming bookings
        $upcomingBookings = $ruang->bookings()
            ->with('user')
            ->where('status', 'approved')
            ->where(function($query) {
                $query->whereDate('tanggal', '>', Carbon::today())
                      ->orWhere(function($q) {
                          $q->whereDate('tanggal', Carbon::today())
                            ->where('jam_mulai', '>', Carbon::now()->format('H:i'));
                      });
            })
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->limit(5)
            ->get();

        return view('admin.ruang.show', compact('ruang', 'bookingStats', 'upcomingBookings'));
    }

    public function updateStatus(Request $request, Ruang $ruang)
    {
        $request->validate([
            'status' => 'required|in:aktif,nonaktif'
        ]);

        $ruang->update([
            'status' => $request->status
        ]);

        return redirect()
            ->route('admin.ruang.index')
            ->with('success', "Status ruangan {$ruang->nama_ruangan} berhasil diubah menjadi {$request->status}.");
    }

    public function availability(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        
        $ruangs = Ruang::with(['gedung', 'bookings' => function($query) use ($date) {
            $query->where('status', 'approved')
                  ->whereDate('tanggal', $date)
                  ->orderBy('jam_mulai');
        }])
        ->where('status', 'aktif')
        ->get();

        return view('admin.ruang.availability', compact('ruangs', 'date'));
    }
}