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

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Date range filter
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        
        // Statistik Utama - Simplified
        $stats = [
            'total_users' => User::count(),
            'total_gedung' => Gedung::count(),
            'total_ruangan' => Ruang::count(),
            'total_bookings' => Booking::count(),
            'active_users' => User::whereHas('bookings')->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'approved_bookings' => Booking::where('status', 'approved')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count(),
            'rejected_bookings' => Booking::where('status', 'rejected')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->count(),
        ];

        // Booking Statistics by Status
        $bookingStats = Booking::select('status', DB::raw('count(*) as count'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        // User Type Distribution
        $userTypeStats = User::select('usertype', DB::raw('count(*) as count'))
            ->groupBy('usertype')
            ->get()
            ->pluck('count', 'usertype')
            ->toArray();

        // Most Active Users
        $mostActiveUsers = User::withCount(['bookings' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->orderBy('bookings_count', 'desc')
            ->limit(10)
            ->get();

        // Most Popular Rooms
        $popularRooms = Ruang::withCount(['bookings' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->with('gedung')
            ->orderBy('bookings_count', 'desc')
            ->limit(10)
            ->get();

        // Most Popular Buildings - Simplified
        $popularBuildings = DB::table('gedungs')
            ->join('ruangs', 'gedungs.id', '=', 'ruangs.gedung_id')
            ->join('bookings', 'ruangs.id', '=', 'bookings.ruang_id')
            ->select('gedungs.id', 'gedungs.nama_gedung', DB::raw('COUNT(bookings.id) as bookings_count'))
            ->whereBetween('bookings.created_at', [$startDate, $endDate])
            ->groupBy('gedungs.id', 'gedungs.nama_gedung')
            ->orderBy('bookings_count', 'desc')
            ->limit(10)
            ->get();

        // Booking Trends (Last 12 months)
        $bookingTrends = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $bookingTrends[] = [
                'month' => $month->format('M Y'),
                'count' => Booking::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count(),
                'approved' => Booking::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->where('status', 'approved')
                    ->count(),
                'rejected' => Booking::whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->where('status', 'rejected')
                    ->count(),
            ];
        }

        // Recent Activities
        $recentActivities = ActivityLog::with(['user'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        // Activity Type Summary
        $activitySummary = ActivityLog::select('activity_type', DB::raw('count(*) as count'))
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('activity_type')
            ->orderBy('count', 'desc')
            ->get();

        return view('superadmin.laporan.index', compact(
            'stats',
            'bookingStats',
            'userTypeStats',
            'mostActiveUsers',
            'popularRooms',
            'popularBuildings',
            'bookingTrends',
            'recentActivities',
            'activitySummary',
            'startDate',
            'endDate'
        ));
    }

    public function export(Request $request)
    {
        // Export functionality - could export to PDF, Excel, etc.
        // For now, let's create a simple CSV export
        
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        
        $bookings = Booking::with(['user', 'ruang.gedung'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();
            
        $filename = 'laporan_booking_' . $startDate . '_to_' . $endDate . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($bookings) {
            $file = fopen('php://output', 'w');
            
            // Header CSV
            fputcsv($file, [
                'ID',
                'Tanggal',
                'Jam Mulai',
                'Jam Selesai',
                'Pemohon',
                'Gedung',
                'Ruangan',
                'Keperluan',
                'Status',
                'Tanggal Dibuat'
            ]);
            
            // Data CSV
            foreach ($bookings as $booking) {
                fputcsv($file, [
                    $booking->id,
                    $booking->tanggal,
                    $booking->jam_mulai,
                    $booking->jam_selesai,
                    $booking->user->name,
                    $booking->ruang->gedung->nama_gedung,
                    $booking->ruang->nama_ruangan,
                    $booking->keperluan,
                    ucfirst($booking->status),
                    $booking->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    public function exportData(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $type = $request->get('type', 'bookings');

        $filename = "laporan_{$type}_" . date('Y-m-d') . ".csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($type, $startDate, $endDate) {
            $file = fopen('php://output', 'w');

            switch($type) {
                case 'activities':
                    fputcsv($file, ['ID', 'User', 'Activity Type', 'Description', 'Details', 'Created At']);
                    $activities = ActivityLog::with('user')
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->get();
                    
                    foreach ($activities as $activity) {
                        fputcsv($file, [
                            $activity->id,
                            $activity->user ? $activity->user->name : 'System',
                            $activity->activity_type,
                            $activity->description,
                            $activity->details,
                            $activity->created_at->format('Y-m-d H:i:s')
                        ]);
                    }
                    break;

                case 'users':
                    fputcsv($file, ['ID', 'Name', 'Email', 'User Type', 'NIP', 'Divisi', 'Total Bookings', 'Created At']);
                    $users = User::withCount('bookings')->get();
                    
                    foreach ($users as $user) {
                        fputcsv($file, [
                            $user->id,
                            $user->name,
                            $user->email,
                            $user->usertype,
                            $user->nip,
                            $user->divisi,
                            $user->bookings_count,
                            $user->created_at->format('Y-m-d H:i:s')
                        ]);
                    }
                    break;

                case 'gedung':
                    fputcsv($file, ['ID', 'Nama Gedung', 'Alamat', 'Total Ruang', 'Created At']);
                    $gedungs = Gedung::withCount('ruangs')->get();
                    
                    foreach ($gedungs as $gedung) {
                        fputcsv($file, [
                            $gedung->id,
                            $gedung->nama_gedung,
                            $gedung->alamat,
                            $gedung->ruangs_count,
                            $gedung->created_at->format('Y-m-d H:i:s')
                        ]);
                    }
                    break;

                case 'ruang':
                    fputcsv($file, ['ID', 'Nama Ruang', 'Gedung', 'Kapasitas', 'Fasilitas', 'Total Bookings', 'Created At']);
                    $ruangs = Ruang::with('gedung')->withCount('bookings')->get();
                    
                    foreach ($ruangs as $ruang) {
                        fputcsv($file, [
                            $ruang->id,
                            $ruang->nama_ruang,
                            $ruang->gedung->nama_gedung,
                            $ruang->kapasitas,
                            $ruang->fasilitas,
                            $ruang->bookings_count,
                            $ruang->created_at->format('Y-m-d H:i:s')
                        ]);
                    }
                    break;

                default: // bookings
                    fputcsv($file, ['ID', 'User', 'Ruang', 'Gedung', 'Tanggal Booking', 'Jam Mulai', 'Jam Selesai', 'Status', 'Tujuan', 'Created At']);
                    $bookings = Booking::with(['user', 'ruang.gedung'])
                        ->whereBetween('created_at', [$startDate, $endDate])
                        ->get();
                    
                    foreach ($bookings as $booking) {
                        fputcsv($file, [
                            $booking->id,
                            $booking->user->name,
                            $booking->ruang->nama_ruang,
                            $booking->ruang->gedung->nama_gedung,
                            $booking->tanggal_booking,
                            $booking->jam_mulai,
                            $booking->jam_selesai,
                            $booking->status,
                            $booking->tujuan,
                            $booking->created_at->format('Y-m-d H:i:s')
                        ]);
                    }
                    break;
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
