<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ruang;
use App\Models\Gedung;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::with(['ruang.gedung'])
                          ->where('user_id', Auth::id())
                          ->orderBy('created_at', 'desc')
                          ->paginate(10);
        
        return view('pegawai.bookings.index', compact('bookings'));
    }

    /**
     * Show buildings selection page
     */
    public function selectBuilding()
    {
        $gedungs = Gedung::all();
        return view('pegawai.bookings.select-building', compact('gedungs'));
    }

    /**
     * Show rooms in a specific building
     */
    public function selectRoom($gedungId)
    {
        $gedung = Gedung::with(['ruangs' => function($query) {
            $query->where('status', 'aktif');
        }])->findOrFail($gedungId);
        
        return view('pegawai.bookings.select-room', compact('gedung'));
    }

    /**
     * Show room details and booking form
     */
    public function roomDetail($ruangId)
    {
        $ruang = Ruang::with('gedung')->findOrFail($ruangId);
        
        // Get bookings for the next 10 days to show availability
        $today = Carbon::today();
        $tenDaysLater = Carbon::today()->addDays(10);
        
        $existingBookings = Booking::where('ruang_id', $ruangId)
                                 ->whereBetween('tanggal', [$today, $tenDaysLater])
                                 ->where('status', 'approved')
                                 ->get();
        
        return view('pegawai.bookings.room-detail', compact('ruang', 'existingBookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gedungs = Gedung::with('ruangs')->get();
        $ruangs = Ruang::with('gedung')->where('status', 'aktif')->get();
        
        return view('pegawai.bookings.create', compact('gedungs', 'ruangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $maxBookingDate = Carbon::today()->addDays(10);
        
        $request->validate([
            'ruang_id' => 'required|exists:ruangs,id',
            'tanggal' => 'required|date|after_or_equal:today|before_or_equal:' . $maxBookingDate->format('Y-m-d'),
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'keperluan' => 'required|string|max:500',
        ], [
            'tanggal.before_or_equal' => 'Tanggal booking maksimal 10 hari dari hari ini.',
        ]);

        // Check if room is available at the requested time
        $conflictingBooking = Booking::where('ruang_id', $request->ruang_id)
                                   ->where('tanggal', $request->tanggal)
                                   ->where('status', '!=', 'rejected')
                                   ->where(function($query) use ($request) {
                                       $query->whereBetween('jam_mulai', [$request->jam_mulai, $request->jam_selesai])
                                             ->orWhereBetween('jam_selesai', [$request->jam_mulai, $request->jam_selesai])
                                             ->orWhere(function($q) use ($request) {
                                                 $q->where('jam_mulai', '<=', $request->jam_mulai)
                                                   ->where('jam_selesai', '>=', $request->jam_selesai);
                                             });
                                   })
                                   ->exists();

        if ($conflictingBooking) {
            return back()->withErrors(['jam_mulai' => 'Ruangan sudah dibooking pada waktu tersebut.'])->withInput();
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'ruang_id' => $request->ruang_id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'keperluan' => $request->keperluan,
            'status' => 'pending',
        ]);

        // Load relationships for activity log
        $booking->load(['ruang.gedung']);

        // Log activity submission
        ActivityLog::logActivity(
            'booking_submitted',
            'Pegawai mengajukan booking ruang ' . $booking->ruang->nama_ruangan,
            [
                'booking_id' => $booking->id,
                'ruang_id' => $booking->ruang_id,
                'gedung_id' => $booking->ruang->gedung_id,
                'details' => [
                    'booking_id' => $booking->id,
                    'pemohon' => Auth::user()->name,
                    'ruang' => $booking->ruang->nama_ruangan,
                    'gedung' => $booking->ruang->gedung->nama_gedung,
                    'tanggal' => $booking->tanggal,
                    'jam_mulai' => $booking->jam_mulai,
                    'jam_selesai' => $booking->jam_selesai,
                    'keperluan' => $booking->keperluan
                ]
            ]
        );

        return redirect()->route('pegawai.bookings.index')
                        ->with('success', 'Booking berhasil dibuat dan menunggu persetujuan admin.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        // Ensure user can only view their own bookings
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $booking->load(['ruang.gedung', 'user']);
        return view('pegawai.bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        // Ensure user can only edit their own bookings
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        // Only allow editing if booking is pending
        if ($booking->status !== 'pending') {
            return redirect()->route('pegawai.bookings.index')
                           ->with('error', 'Hanya booking dengan status pending yang dapat diedit.');
        }

        $gedungs = Gedung::with('ruangs')->get();
        $ruangs = Ruang::with('gedung')->where('status', 'aktif')->get();
        
        return view('pegawai.bookings.edit', compact('booking', 'gedungs', 'ruangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        // Ensure user can only update their own bookings
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        // Only allow updating if booking is pending
        if ($booking->status !== 'pending') {
            return redirect()->route('pegawai.bookings.index')
                           ->with('error', 'Hanya booking dengan status pending yang dapat diupdate.');
        }

        $maxBookingDate = Carbon::today()->addDays(10);

        $request->validate([
            'ruang_id' => 'required|exists:ruangs,id',
            'tanggal' => 'required|date|after_or_equal:today|before_or_equal:' . $maxBookingDate->format('Y-m-d'),
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'keperluan' => 'required|string|max:500',
        ], [
            'tanggal.before_or_equal' => 'Tanggal booking maksimal 10 hari dari hari ini.',
        ]);

        // Check if room is available at the requested time (excluding current booking)
        $conflictingBooking = Booking::where('ruang_id', $request->ruang_id)
                                   ->where('tanggal', $request->tanggal)
                                   ->where('status', '!=', 'rejected')
                                   ->where('id', '!=', $booking->id)
                                   ->where(function($query) use ($request) {
                                       $query->whereBetween('jam_mulai', [$request->jam_mulai, $request->jam_selesai])
                                             ->orWhereBetween('jam_selesai', [$request->jam_mulai, $request->jam_selesai])
                                             ->orWhere(function($q) use ($request) {
                                                 $q->where('jam_mulai', '<=', $request->jam_mulai)
                                                   ->where('jam_selesai', '>=', $request->jam_selesai);
                                             });
                                   })
                                   ->exists();

        if ($conflictingBooking) {
            return back()->withErrors(['jam_mulai' => 'Ruangan sudah dibooking pada waktu tersebut.'])->withInput();
        }

        $booking->update([
            'ruang_id' => $request->ruang_id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'keperluan' => $request->keperluan,
        ]);

        return redirect()->route('pegawai.bookings.index')
                        ->with('success', 'Booking berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        // Ensure user can only delete their own bookings
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        // Only allow deleting if booking is pending
        if ($booking->status !== 'pending') {
            return redirect()->route('pegawai.bookings.index')
                           ->with('error', 'Hanya booking dengan status pending yang dapat dihapus.');
        }

        $booking->delete();

        return redirect()->route('pegawai.bookings.index')
                        ->with('success', 'Booking berhasil dihapus.');
    }

    /**
     * Check room availability
     */
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'ruang_id' => 'required|exists:ruangs,id',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'booking_id' => 'nullable|exists:bookings,id',
        ]);

        $query = Booking::where('ruang_id', $request->ruang_id)
                       ->where('tanggal', $request->tanggal)
                       ->where('status', '!=', 'rejected');

        // Exclude current booking when editing
        if ($request->booking_id) {
            $query->where('id', '!=', $request->booking_id);
        }

        $conflictingBooking = $query->where(function($query) use ($request) {
                                       $query->whereBetween('jam_mulai', [$request->jam_mulai, $request->jam_selesai])
                                             ->orWhereBetween('jam_selesai', [$request->jam_mulai, $request->jam_selesai])
                                             ->orWhere(function($q) use ($request) {
                                                 $q->where('jam_mulai', '<=', $request->jam_mulai)
                                                   ->where('jam_selesai', '>=', $request->jam_selesai);
                                             });
                                   })
                                   ->exists();

        return response()->json([
            'available' => !$conflictingBooking,
            'message' => $conflictingBooking ? 'Ruangan sudah dibooking pada waktu tersebut' : 'Ruangan tersedia'
        ]);
    }
}
