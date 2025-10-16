<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Ruang;
use App\Models\Gedung;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RuangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ruangs = Ruang::with('gedung')->get();
        return view('superadmin.ruang.index', compact('ruangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gedungs = Gedung::all();
        return view('superadmin.ruang.create', compact('gedungs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'fasilitas' => 'nullable|string',
            'gedung_id' => 'required|exists:gedungs,id',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        $ruang = Ruang::create($request->all());
        $ruang->load('gedung');

        // Log activity
        ActivityLog::logActivity(
            'ruang_created',
            'Super Admin menambahkan ruang baru: ' . $ruang->nama_ruangan . ' di ' . $ruang->gedung->nama_gedung,
            [
                'ruang_id' => $ruang->id,
                'gedung_id' => $ruang->gedung_id,
                'details' => [
                    'ruang_id' => $ruang->id,
                    'nama_ruangan' => $ruang->nama_ruangan,
                    'kapasitas' => $ruang->kapasitas,
                    'gedung' => $ruang->gedung->nama_gedung,
                    'status' => $ruang->status,
                    'admin' => Auth::user()->name
                ]
            ]
        );

        return redirect()->route('superadmin.ruang.index')
                        ->with('success', 'Ruangan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Ruang $ruang)
    {
        $ruang->load('gedung');
        return view('superadmin.ruang.show', compact('ruang'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Ruang $ruang)
    {
        $gedungs = Gedung::all();
        return view('superadmin.ruang.edit', compact('ruang', 'gedungs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Ruang $ruang)
    {
        $request->validate([
            'nama_ruangan' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'fasilitas' => 'nullable|string',
            'gedung_id' => 'required|exists:gedungs,id',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        $oldData = $ruang->toArray();
        $ruang->update($request->all());
        $ruang->load('gedung');

        // Log activity
        ActivityLog::logActivity(
            'ruang_updated',
            'Super Admin mengupdate ruang: ' . $ruang->nama_ruangan . ' di ' . $ruang->gedung->nama_gedung,
            [
                'ruang_id' => $ruang->id,
                'gedung_id' => $ruang->gedung_id,
                'details' => [
                    'ruang_id' => $ruang->id,
                    'nama_ruangan' => $ruang->nama_ruangan,
                    'kapasitas_lama' => $oldData['kapasitas'],
                    'kapasitas_baru' => $ruang->kapasitas,
                    'status_lama' => $oldData['status'],
                    'status_baru' => $ruang->status,
                    'gedung' => $ruang->gedung->nama_gedung,
                    'admin' => Auth::user()->name
                ]
            ]
        );

        return redirect()->route('superadmin.ruang.index')
                        ->with('success', 'Ruangan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Ruang $ruang)
    {
        $ruangName = $ruang->nama_ruangan;
        $gedungName = $ruang->gedung->nama_gedung;
        $ruangId = $ruang->id;

        // Log activity before deletion
        ActivityLog::logActivity(
            'ruang_deleted',
            'Super Admin menghapus ruang: ' . $ruangName . ' di ' . $gedungName,
            [
                'details' => [
                    'ruang_id' => $ruangId,
                    'nama_ruangan' => $ruangName,
                    'kapasitas' => $ruang->kapasitas,
                    'gedung' => $gedungName,
                    'admin' => Auth::user()->name
                ]
            ]
        );

        $ruang->delete();

        return redirect()->route('superadmin.ruang.index')
                        ->with('success', 'Ruangan berhasil dihapus.');
    }

    /**
     * Show room availability for a specific date
     */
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

        // Log activity
        ActivityLog::logActivity(
            'room_availability_checked',
            'SuperAdmin melihat ketersediaan ruangan untuk tanggal ' . $date,
            [
                'date' => $date,
                'total_rooms' => $ruangs->count()
            ]
        );

        return view('superadmin.ruang.availability', compact('ruangs', 'date'));
    }
}
