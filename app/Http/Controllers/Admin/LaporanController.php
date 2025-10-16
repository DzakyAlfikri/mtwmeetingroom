<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ruang;
use App\Models\Gedung;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Filter tanggal
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Statistik Umum
        $stats = [
            'total_bookings' => Booking::whereBetween('tanggal', [$startDate, $endDate])->count(),
            'approved_bookings' => Booking::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'approved')->count(),
            'rejected_bookings' => Booking::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'rejected')->count(),
            'pending_bookings' => Booking::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'pending')->count(),
            'total_users' => User::where('usertype', 'pegawai')->count(),
            'total_rooms' => Ruang::where('status', 'aktif')->count(),
            'total_buildings' => Gedung::count(),
        ];

        // Booking per hari dalam periode
        $dailyBookings = Booking::whereBetween('tanggal', [$startDate, $endDate])
            ->select(DB::raw('DATE(tanggal) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Ruangan paling populer
        $popularRooms = Booking::whereBetween('tanggal', [$startDate, $endDate])
            ->where('status', 'approved')
            ->select('ruang_id', DB::raw('COUNT(*) as booking_count'))
            ->with('ruang.gedung')
            ->groupBy('ruang_id')
            ->orderBy('booking_count', 'desc')
            ->limit(10)
            ->get();

        // User paling aktif
        $activeUsers = Booking::whereBetween('tanggal', [$startDate, $endDate])
            ->select('user_id', DB::raw('COUNT(*) as booking_count'))
            ->with('user')
            ->groupBy('user_id')
            ->orderBy('booking_count', 'desc')
            ->limit(10)
            ->get();

        // Tingkat persetujuan per bulan
        $approvalRate = Booking::whereBetween('tanggal', [$startDate, $endDate])
            ->select(
                DB::raw('MONTH(tanggal) as month'),
                DB::raw('YEAR(tanggal) as year'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN status = "approved" THEN 1 ELSE 0 END) as approved')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Waktu booking paling populer
        $popularTimes = Booking::whereBetween('tanggal', [$startDate, $endDate])
            ->where('status', 'approved')
            ->select(
                DB::raw('HOUR(jam_mulai) as hour'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        return view('admin.laporan.index', compact(
            'stats',
            'dailyBookings',
            'popularRooms',
            'activeUsers',
            'approvalRate',
            'popularTimes',
            'startDate',
            'endDate'
        ));
    }

    public function statistik(Request $request)
    {
        // Filter tanggal
        $period = $request->get('period', 'month'); // day, week, month, year
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        switch ($period) {
            case 'day':
                $startDate = $startDate ?: Carbon::today()->format('Y-m-d');
                $endDate = $endDate ?: Carbon::today()->format('Y-m-d');
                break;
            case 'week':
                $startDate = $startDate ?: Carbon::now()->startOfWeek()->format('Y-m-d');
                $endDate = $endDate ?: Carbon::now()->endOfWeek()->format('Y-m-d');
                break;
            case 'month':
                $startDate = $startDate ?: Carbon::now()->startOfMonth()->format('Y-m-d');
                $endDate = $endDate ?: Carbon::now()->endOfMonth()->format('Y-m-d');
                break;
            case 'year':
                $startDate = $startDate ?: Carbon::now()->startOfYear()->format('Y-m-d');
                $endDate = $endDate ?: Carbon::now()->endOfYear()->format('Y-m-d');
                break;
        }

        // Statistik Real-time
        $realtimeStats = [
            'today_bookings' => Booking::whereDate('tanggal', Carbon::today())->count(),
            'this_week_bookings' => Booking::whereBetween('tanggal', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])->count(),
            'this_month_bookings' => Booking::whereBetween('tanggal', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth()
            ])->count(),
            'pending_count' => Booking::where('status', 'pending')->count(),
            'room_utilization' => $this->calculateRoomUtilization(),
            'avg_booking_duration' => $this->calculateAverageBookingDuration(),
        ];

        // Trend bookings
        $trendData = $this->getTrendData($period, $startDate, $endDate);

        // Status distribution
        $statusDistribution = Booking::whereBetween('tanggal', [$startDate, $endDate])
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get();

        // Peak hours
        $peakHours = Booking::whereBetween('tanggal', [$startDate, $endDate])
            ->where('status', 'approved')
            ->select(
                DB::raw('HOUR(jam_mulai) as hour'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('hour')
            ->orderBy('count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.statistik.index', compact(
            'realtimeStats',
            'trendData',
            'statusDistribution',
            'peakHours',
            'period',
            'startDate',
            'endDate'
        ));
    }

    private function calculateRoomUtilization()
    {
        $totalRooms = Ruang::where('status', 'aktif')->count();
        $bookedRoomsToday = Booking::whereDate('tanggal', Carbon::today())
            ->where('status', 'approved')
            ->distinct('ruang_id')
            ->count();

        return $totalRooms > 0 ? round(($bookedRoomsToday / $totalRooms) * 100, 2) : 0;
    }

    private function calculateAverageBookingDuration()
    {
        $bookings = Booking::where('status', 'approved')
            ->whereNotNull('jam_mulai')
            ->whereNotNull('jam_selesai')
            ->get();

        if ($bookings->isEmpty()) {
            return 0;
        }

        $totalMinutes = 0;
        foreach ($bookings as $booking) {
            $start = Carbon::parse($booking->jam_mulai);
            $end = Carbon::parse($booking->jam_selesai);
            $totalMinutes += $start->diffInMinutes($end);
        }

        return round($totalMinutes / $bookings->count() / 60, 2); // Return in hours
    }

    private function getTrendData($period, $startDate, $endDate)
    {
        switch ($period) {
            case 'day':
                return Booking::whereBetween('tanggal', [$startDate, $endDate])
                    ->select(
                        DB::raw('HOUR(created_at) as period'),
                        DB::raw('COUNT(*) as count')
                    )
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

            case 'week':
                return Booking::whereBetween('tanggal', [$startDate, $endDate])
                    ->select(
                        DB::raw('DAYOFWEEK(tanggal) as period'),
                        DB::raw('COUNT(*) as count')
                    )
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

            case 'month':
                return Booking::whereBetween('tanggal', [$startDate, $endDate])
                    ->select(
                        DB::raw('DAY(tanggal) as period'),
                        DB::raw('COUNT(*) as count')
                    )
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

            case 'year':
                return Booking::whereBetween('tanggal', [$startDate, $endDate])
                    ->select(
                        DB::raw('MONTH(tanggal) as period'),
                        DB::raw('COUNT(*) as count')
                    )
                    ->groupBy('period')
                    ->orderBy('period')
                    ->get();

            default:
                return collect();
        }
    }

    public function export(Request $request)
    {
        // Export functionality can be implemented here
        // For now, we'll return JSON data for AJAX requests
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $data = [
            'period' => $startDate . ' to ' . $endDate,
            'bookings' => Booking::whereBetween('tanggal', [$startDate, $endDate])
                ->with(['user', 'ruang.gedung'])
                ->get(),
            'stats' => [
                'total' => Booking::whereBetween('tanggal', [$startDate, $endDate])->count(),
                'approved' => Booking::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'approved')->count(),
                'rejected' => Booking::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'rejected')->count(),
                'pending' => Booking::whereBetween('tanggal', [$startDate, $endDate])->where('status', 'pending')->count(),
            ]
        ];

        return response()->json($data);
    }
}