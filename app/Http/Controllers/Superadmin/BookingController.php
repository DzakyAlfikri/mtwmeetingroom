<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Gedung;
use App\Models\Ruang;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'ruang.gedung']);

        // Filter berdasarkan status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('tanggal') && $request->tanggal != '') {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Filter berdasarkan gedung
        if ($request->has('gedung_id') && $request->gedung_id != '') {
            $query->whereHas('ruang', function($q) use ($request) {
                $q->where('gedung_id', $request->gedung_id);
            });
        }

        // Filter berdasarkan user
        if ($request->has('user_id') && $request->user_id != '') {
            $query->where('user_id', $request->user_id);
        }

        // Search berdasarkan nama user atau ruangan
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($userQuery) use ($search) {
                    $userQuery->where('name', 'like', '%' . $search . '%')
                             ->orWhere('email', 'like', '%' . $search . '%');
                })
                ->orWhereHas('ruang', function($ruangQuery) use ($search) {
                    $ruangQuery->where('nama_ruang', 'like', '%' . $search . '%');
                })
                ->orWhere('tujuan', 'like', '%' . $search . '%')
                ->orWhere('keperluan', 'like', '%' . $search . '%');
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->paginate(15);

        // Data untuk filter dropdown
        $gedungs = Gedung::orderBy('nama_gedung')->get();
        $users = User::where('usertype', '!=', 'superadmin')->orderBy('name')->get();

        // Statistik singkat
        $stats = [
            'total' => Booking::count(),
            'pending' => Booking::where('status', 'pending')->count(),
            'approved' => Booking::where('status', 'approved')->count(),
            'rejected' => Booking::where('status', 'rejected')->count(),
            'today' => Booking::whereDate('tanggal', today())->count(),
        ];

        return view('superadmin.bookings.index', compact('bookings', 'gedungs', 'users', 'stats'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'ruang.gedung']);
        
        // Log activity
        ActivityLog::logActivity(
            'booking_view',
            'Superadmin melihat detail booking #' . $booking->id,
            [
                'booking_id' => $booking->id,
                'user' => $booking->user->name,
                'ruang' => $booking->ruang->nama_ruang,
                'status' => $booking->status
            ]
        );

        return view('superadmin.bookings.show', compact('booking'));
    }

    public function approve(Booking $booking)
    {
        $oldStatus = $booking->status;
        
        $booking->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id()
        ]);

        // Log activity
        ActivityLog::logActivity(
            'booking_approved',
            'Superadmin menyetujui booking #' . $booking->id,
            [
                'booking_id' => $booking->id,
                'user' => $booking->user->name,
                'ruang' => $booking->ruang->nama_ruang,
                'old_status' => $oldStatus,
                'new_status' => 'approved',
                'approved_by' => Auth::user()->name
            ]
        );

        return redirect()->back()->with('success', 'Booking berhasil disetujui');
    }

    public function reject(Request $request, Booking $booking)
    {
        $request->validate([
            'catatan_penolakan' => 'required|string|max:500'
        ]);

        $oldStatus = $booking->status;

        $booking->update([
            'status' => 'rejected',
            'catatan_penolakan' => $request->catatan_penolakan,
            'rejected_at' => now(),
            'rejected_by' => Auth::id()
        ]);

        // Log activity
        ActivityLog::logActivity(
            'booking_rejected',
            'Superadmin menolak booking #' . $booking->id,
            [
                'booking_id' => $booking->id,
                'user' => $booking->user->name,
                'ruang' => $booking->ruang->nama_ruang,
                'old_status' => $oldStatus,
                'new_status' => 'rejected',
                'catatan_penolakan' => $request->catatan_penolakan,
                'rejected_by' => Auth::user()->name
            ]
        );

        return redirect()->back()->with('success', 'Booking berhasil ditolak');
    }

    public function cancel(Booking $booking)
    {
        $oldStatus = $booking->status;

        $booking->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancelled_by' => Auth::id()
        ]);

        // Log activity
        ActivityLog::logActivity(
            'booking_cancelled',
            'Superadmin membatalkan booking #' . $booking->id,
            [
                'booking_id' => $booking->id,
                'user' => $booking->user->name,
                'ruang' => $booking->ruang->nama_ruang,
                'old_status' => $oldStatus,
                'new_status' => 'cancelled',
                'cancelled_by' => Auth::user()->name
            ]
        );

        return redirect()->back()->with('success', 'Booking berhasil dibatalkan');
    }

    public function destroy(Booking $booking)
    {
        // Log activity sebelum delete
        ActivityLog::logActivity(
            'booking_deleted',
            'Superadmin menghapus booking #' . $booking->id,
            [
                'booking_id' => $booking->id,
                'user' => $booking->user->name,
                'ruang' => $booking->ruang->nama_ruang,
                'status' => $booking->status,
                'tanggal' => $booking->tanggal,
                'deleted_by' => Auth::user()->name
            ]
        );

        $booking->delete();

        return redirect()->route('superadmin.bookings.index')->with('success', 'Booking berhasil dihapus');
    }

    public function export(Request $request)
    {
        $query = Booking::with(['user', 'ruang.gedung']);

        // Apply same filters as index
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->has('tanggal') && $request->tanggal != '') {
            $query->whereDate('tanggal', $request->tanggal);
        }

        if ($request->has('gedung_id') && $request->gedung_id != '') {
            $query->whereHas('ruang', function($q) use ($request) {
                $q->where('gedung_id', $request->gedung_id);
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();

        $filename = 'monitor_bookings_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($bookings) {
            $file = fopen('php://output', 'w');
            
            // Header CSV
            fputcsv($file, [
                'ID',
                'Tanggal Booking',
                'Jam Mulai',
                'Jam Selesai',
                'User',
                'Email',
                'Gedung',
                'Ruangan',
                'Tujuan',
                'Status',
                'Catatan Penolakan',
                'Tanggal Dibuat',
                'Disetujui Oleh',
                'Ditolak Oleh'
            ]);
            
            // Data
            foreach ($bookings as $booking) {
                fputcsv($file, [
                    $booking->id,
                    $booking->tanggal,
                    $booking->jam_mulai,
                    $booking->jam_selesai,
                    $booking->user->name,
                    $booking->user->email,
                    $booking->ruang->gedung->nama_gedung,
                    $booking->ruang->nama_ruang,
                    $booking->tujuan ?? $booking->keperluan,
                    ucfirst($booking->status),
                    $booking->catatan_penolakan ?: '-',
                    $booking->created_at->format('Y-m-d H:i:s'),
                    $booking->approved_by ? User::find($booking->approved_by)->name ?? '-' : '-',
                    $booking->rejected_by ? User::find($booking->rejected_by)->name ?? '-' : '-'
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}