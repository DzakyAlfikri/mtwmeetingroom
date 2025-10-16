<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PegawaiController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        
        // Get statistics
        $totalBookings = Booking::where('user_id', $userId)->count();
        $pendingBookings = Booking::where('user_id', $userId)->where('status', 'pending')->count();
        $approvedBookings = Booking::where('user_id', $userId)->where('status', 'approved')->count();
        $rejectedBookings = Booking::where('user_id', $userId)->where('status', 'rejected')->count();
        
        // Get recent bookings (last 3)
        $recentBookings = Booking::with(['ruang.gedung'])
                               ->where('user_id', $userId)
                               ->orderBy('created_at', 'desc')
                               ->take(3)
                               ->get();
        
        // Get schedule for next 5 days
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays(4); // 5 days including today
        
        $upcomingSchedule = Booking::with(['ruang.gedung'])
                                 ->where('user_id', $userId)
                                 ->whereBetween('tanggal', [$startDate, $endDate])
                                 ->orderBy('tanggal', 'asc')
                                 ->orderBy('jam_mulai', 'asc')
                                 ->get()
                                 ->groupBy(function($booking) {
                                     return $booking->tanggal;
                                 });
        
        return view('dashboard', compact(
            'totalBookings', 
            'pendingBookings', 
            'approvedBookings', 
            'rejectedBookings',
            'recentBookings',
            'upcomingSchedule'
        ));
    }
    
    public function availability(Request $request)
    {
        // Set the date range boundaries: today to 10 days from now
        $today = Carbon::today();
        $maxDate = $today->copy()->addDays(10);
        
        // Get date from request or use today
        $requestDate = $request->get('date', $today->format('Y-m-d'));
        $checkDate = Carbon::parse($requestDate);
        
        // Ensure the requested date is within the allowed range
        if ($checkDate->lt($today) || $checkDate->gt($maxDate)) {
            $date = $today->format('Y-m-d');
        } else {
            $date = $requestDate;
        }
        
        // Get gedung_id filter
        $gedungId = $request->get('gedung_id');
        
        // Get all gedung for the filter dropdown
        $gedungs = \App\Models\Gedung::all();
        
        // Get all approved bookings for the selected date
        $query = Booking::where('status', 'approved')
                        ->where('tanggal', $date)
                        ->with(['ruang.gedung', 'user']);
                        
        // Filter by gedung if selected
        if ($gedungId) {
            $query->whereHas('ruang', function($q) use ($gedungId) {
                $q->where('gedung_id', $gedungId);
            });
        }
        
        // Get bookings and sort by time
        $bookings = $query->orderBy('jam_mulai')
                          ->get();
        
        // Calculate min and max dates for the date picker
        $minDate = $today->format('Y-m-d');
        $maxDateStr = $maxDate->format('Y-m-d');
        
        return view('pegawai.availability', compact(
            'bookings', 'date', 'gedungs', 'gedungId', 'minDate', 'maxDateStr'
        ));
    }
    
    public function getRoomAvailability(Request $request)
    {
        $date = $request->get('date');
        
        // Validate date
        if (!$date || !strtotime($date)) {
            return response()->json(['error' => 'Invalid date'], 400);
        }
        
        // Get all rooms with their buildings
        $rooms = \App\Models\Ruang::with(['gedung', 'bookings' => function($query) use ($date) {
            $query->where('tanggal', $date)
                  ->where('status', '!=', 'rejected');
        }])->get();
        
        // Format the data
        $formattedRooms = $rooms->map(function($room) {
            return [
                'id' => $room->id,
                'nama_ruangan' => $room->nama_ruangan,
                'kapasitas' => $room->kapasitas,
                'status' => $room->status ?? 'active',
                'gedung' => [
                    'nama_gedung' => $room->gedung->nama_gedung ?? 'Unknown'
                ],
                'bookings' => $room->bookings->map(function($booking) {
                    $jamMulai = is_string($booking->jam_mulai) ? $booking->jam_mulai : $booking->jam_mulai->format('H:i');
                    $jamSelesai = is_string($booking->jam_selesai) ? $booking->jam_selesai : $booking->jam_selesai->format('H:i');
                    
                    return [
                        'jam_mulai' => $jamMulai,
                        'jam_selesai' => $jamSelesai,
                        'status' => $booking->status,
                        'judul_kegiatan' => $booking->keperluan
                    ];
                })
            ];
        });
        
        return response()->json([
            'success' => true,
            'date' => $date,
            'rooms' => $formattedRooms
        ]);
    }
    
    public function roomStatus(Request $request)
    {
        // Get the current date and time
        $today = Carbon::today();
        $currentDate = $today->format('Y-m-d');
        $now = Carbon::now();
        $currentTime = $now->format('H:i');
        
        // Get all gedungs for the filter dropdown
        $gedungs = \App\Models\Gedung::all();
        
        // Get gedung_id filter
        $gedungId = $request->get('gedung_id');
        
        // Get all rooms with their current status and today's approved bookings
        $roomsQuery = \App\Models\Ruang::with(['gedung', 'bookings' => function($query) use ($currentDate) {
            $query->where('tanggal', $currentDate)
                  ->where('status', 'approved')
                  ->orderBy('jam_mulai');
        }]);
        
        // Filter by gedung if selected
        if ($gedungId) {
            $roomsQuery->where('gedung_id', $gedungId);
        }
        
        $rooms = $roomsQuery->get();
        
        // Process each room to determine current status
        $rooms->each(function($room) use ($now, $currentTime, $currentDate) {
            $room->current_status = 'available';
            $room->current_booking = null;
            $room->next_booking = null;
            
            // Check if room has bookings for today
            if ($room->bookings->count() > 0) {
                // Check if room is currently in use
                foreach ($room->bookings as $booking) {
                    // Get jam_mulai and jam_selesai as string format
                    $jamMulai = is_object($booking->jam_mulai) 
                        ? $booking->jam_mulai->format('H:i') 
                        : $booking->jam_mulai;
                    $jamSelesai = is_object($booking->jam_selesai) 
                        ? $booking->jam_selesai->format('H:i') 
                        : $booking->jam_selesai;
                    
                    // Debug logging
                    Log::info("DEBUG - Room: {$room->nama_ruangan}, Current: {$currentTime}, Booking: {$jamMulai}-{$jamSelesai}");
                    
                    // Check if current time is within booking time using string comparison
                    if ($currentTime >= $jamMulai && $currentTime < $jamSelesai) {
                        $room->current_status = 'in_use';
                        $room->current_booking = $booking;
                        Log::info("SETTING ROOM {$room->nama_ruangan} TO IN_USE");
                        break;
                    }
                    
                    // Find next booking
                    if ($currentTime < $jamMulai && !$room->next_booking) {
                        $room->next_booking = $booking;
                    }
                }
            }
        });
        
        // Get operating hours info
        $startOperatingHour = "07:30";
        $endOperatingHour = "16:00";
        $isOperatingHours = ($currentTime >= $startOperatingHour && $currentTime <= $endOperatingHour);
        
        return view('pegawai.room-status', compact(
            'rooms', 'gedungs', 'gedungId', 'currentDate', 'currentTime', 
            'isOperatingHours', 'startOperatingHour', 'endOperatingHour'
        ));
    }
}
