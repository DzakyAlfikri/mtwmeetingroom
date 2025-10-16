<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'ruang.gedung']);

        // Filter berdasarkan parameter dari sidebar
        if ($request->get('filter')) {
            switch ($request->get('filter')) {
                case 'pending':
                    $query->where('status', 'pending');
                    break;
                case 'today':
                    $query->whereDate('tanggal', Carbon::today());
                    break;
                case 'approved':
                    $query->where('status', 'approved');
                    break;
                case 'rejected':
                    $query->where('status', 'rejected');
                    break;
            }
        }

        // Filter berdasarkan status jika ada
        if ($request->get('status')) {
            $query->where('status', $request->get('status'));
        }

        // Filter berdasarkan tanggal jika ada
        if ($request->get('date')) {
            $query->whereDate('tanggal', $request->get('date'));
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(10);

        // Data tambahan untuk view
        $stats = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'approved' => Booking::where('status', 'approved')->count(),
            'rejected' => Booking::where('status', 'rejected')->count(),
            'today' => Booking::whereDate('tanggal', Carbon::today())->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'stats'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'ruang.gedung']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function approve(Booking $booking)
    {
        if ($booking->status !== 'pending') {
            if (request()->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking sudah diproses sebelumnya.'
                ], 400);
            }
            
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Booking sudah diproses sebelumnya.');
        }

        $booking->update([
            'status' => 'approved'
        ]);

        // Log activity approval
        ActivityLog::logActivity(
            'booking_approved',
            'Admin menyetujui booking ruang ' . $booking->ruang->nama_ruangan,
            [
                'booking_id' => $booking->id,
                'ruang_id' => $booking->ruang_id,
                'gedung_id' => $booking->ruang->gedung_id,
                'details' => [
                    'booking_id' => $booking->id,
                    'pemohon' => $booking->user->name,
                    'ruang' => $booking->ruang->nama_ruangan,
                    'gedung' => $booking->ruang->gedung->nama_gedung,
                    'tanggal' => $booking->tanggal,
                    'jam_mulai' => $booking->jam_mulai,
                    'jam_selesai' => $booking->jam_selesai,
                    'admin' => Auth::user()->name
                ]
            ]
        );

        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil disetujui.',
                'booking' => $booking
            ]);
        }

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking berhasil disetujui.');
    }

    public function reject(Request $request, Booking $booking)
    {
        if ($booking->status !== 'pending') {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking sudah diproses sebelumnya.'
                ], 400);
            }
            
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Booking sudah diproses sebelumnya.');
        }

        $request->validate([
            'catatan_penolakan' => 'nullable|string|max:500'
        ]);

        $booking->update([
            'status' => 'rejected',
            'catatan_penolakan' => $request->catatan_penolakan
        ]);

        // Log activity rejection
        ActivityLog::logActivity(
            'booking_rejected',
            'Admin menolak booking ruang ' . $booking->ruang->nama_ruangan,
            [
                'booking_id' => $booking->id,
                'ruang_id' => $booking->ruang_id,
                'gedung_id' => $booking->ruang->gedung_id,
                'details' => [
                    'booking_id' => $booking->id,
                    'pemohon' => $booking->user->name,
                    'ruang' => $booking->ruang->nama_ruangan,
                    'gedung' => $booking->ruang->gedung->nama_gedung,
                    'tanggal' => $booking->tanggal,
                    'jam_mulai' => $booking->jam_mulai,
                    'jam_selesai' => $booking->jam_selesai,
                    'catatan_penolakan' => $request->catatan_penolakan,
                    'admin' => Auth::user()->name
                ]
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Booking berhasil ditolak.',
                'booking' => $booking
            ]);
        }

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking berhasil ditolak.');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'booking_ids' => 'required|array',
            'booking_ids.*' => 'exists:bookings,id',
            'action' => 'required|in:approve,reject'
        ]);

        $bookings = Booking::whereIn('id', $request->booking_ids)
            ->where('status', 'pending')
            ->get();

        if ($bookings->isEmpty()) {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Tidak ada booking yang dapat diproses.');
        }

        $count = $bookings->count();

        if ($request->action === 'approve') {
            Booking::whereIn('id', $request->booking_ids)
                ->where('status', 'pending')
                ->update(['status' => 'approved']);
            
            return redirect()
                ->route('admin.bookings.index')
                ->with('success', "{$count} booking berhasil disetujui.");
        } else {
            Booking::whereIn('id', $request->booking_ids)
                ->where('status', 'pending')
                ->update([
                    'status' => 'rejected',
                    'catatan_penolakan' => $request->catatan_penolakan ?? 'Ditolak oleh admin'
                ]);
            
            return redirect()
                ->route('admin.bookings.index')
                ->with('success', "{$count} booking berhasil ditolak.");
        }
    }
}
