<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Gedung;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GedungController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gedungs = Gedung::withCount('ruangs')->get();
        return view('superadmin.gedung.index', compact('gedungs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('superadmin.gedung.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_gedung' => 'required|string|max:255'
        ]);

        $gedung = Gedung::create($request->all());

        // Log activity
        ActivityLog::logActivity(
            'gedung_created',
            'Super Admin menambahkan gedung baru: ' . $gedung->nama_gedung,
            [
                'gedung_id' => $gedung->id,
                'details' => [
                    'gedung_id' => $gedung->id,
                    'nama_gedung' => $gedung->nama_gedung,
                    'admin' => Auth::user()->name
                ]
            ]
        );

        return redirect()->route('superadmin.gedung.index')
                        ->with('success', 'Gedung berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Gedung $gedung)
    {
        $gedung->load('ruangs');
        return view('superadmin.gedung.show', compact('gedung'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gedung $gedung)
    {
        return view('superadmin.gedung.edit', compact('gedung'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gedung $gedung)
    {
        $request->validate([
            'nama_gedung' => 'required|string|max:255'
        ]);

        $oldName = $gedung->nama_gedung;
        $gedung->update($request->all());

        // Log activity
        ActivityLog::logActivity(
            'gedung_updated',
            'Super Admin mengupdate gedung: ' . $oldName . ' menjadi ' . $gedung->nama_gedung,
            [
                'gedung_id' => $gedung->id,
                'details' => [
                    'gedung_id' => $gedung->id,
                    'nama_gedung_lama' => $oldName,
                    'nama_gedung_baru' => $gedung->nama_gedung,
                    'admin' => Auth::user()->name
                ]
            ]
        );

        return redirect()->route('superadmin.gedung.index')
                        ->with('success', 'Gedung berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */  
    public function destroy(Gedung $gedung)
    {
        $gedungName = $gedung->nama_gedung;
        $gedungId = $gedung->id;

        // Log activity before deletion
        ActivityLog::logActivity(
            'gedung_deleted',
            'Super Admin menghapus gedung: ' . $gedungName,
            [
                'details' => [
                    'gedung_id' => $gedungId,
                    'nama_gedung' => $gedungName,
                    'admin' => Auth::user()->name
                ]
            ]
        );

        $gedung->delete();

        return redirect()->route('superadmin.gedung.index')
                        ->with('success', 'Gedung berhasil dihapus.');
    }
}
