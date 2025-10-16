<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::paginate(10);
        return view('superadmin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('superadmin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'nip' => 'nullable|string|max:255',
            'divisi' => 'nullable|string|max:255',
            'usertype' => 'required|in:admin,pegawai,superadmin',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nip' => $request->nip,
            'divisi' => $request->divisi,
            'usertype' => $request->usertype,
            'password' => Hash::make('12345678'), // Default password
        ]);

        // Log activity
        ActivityLog::logActivity(
            'user_created',
            'Super Admin mendaftarkan user baru: ' . $user->name . ' (' . $user->usertype . ')',
            [
                'user_id' => $user->id,
                'details' => [
                    'user_id' => $user->id,
                    'nama' => $user->name,
                    'email' => $user->email,
                    'nip' => $user->nip,
                    'divisi' => $user->divisi,
                    'usertype' => $user->usertype,
                    'admin' => Auth::user()->name
                ]
            ]
        );

        return redirect()->route('superadmin.users.index')
                        ->with('success', 'User berhasil ditambahkan dengan password default: 12345678');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('superadmin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('superadmin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'nip' => 'nullable|string|max:255',
            'divisi' => 'nullable|string|max:255',
            'usertype' => 'required|in:admin,pegawai,superadmin',
        ]);

        $oldData = $user->toArray();
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'nip' => $request->nip,
            'divisi' => $request->divisi,
            'usertype' => $request->usertype,
        ]);

        // Log activity
        ActivityLog::logActivity(
            'user_updated',
            'Super Admin mengupdate user: ' . $user->name . ' (' . $user->usertype . ')',
            [
                'user_id' => $user->id,
                'details' => [
                    'user_id' => $user->id,
                    'nama_lama' => $oldData['name'],
                    'nama_baru' => $user->name,
                    'email_lama' => $oldData['email'],
                    'email_baru' => $user->email,
                    'usertype_lama' => $oldData['usertype'],
                    'usertype_baru' => $user->usertype,
                    'admin' => Auth::user()->name
                ]
            ]
        );

        return redirect()->route('superadmin.users.index')
                        ->with('success', 'User berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $userName = $user->name;
        $userType = $user->usertype;
        $userId = $user->id;

        // Log activity before deletion
        ActivityLog::logActivity(
            'user_deleted',
            'Super Admin menghapus user: ' . $userName . ' (' . $userType . ')',
            [
                'details' => [
                    'user_id' => $userId,
                    'nama' => $userName,
                    'email' => $user->email,
                    'usertype' => $userType,
                    'admin' => Auth::user()->name
                ]
            ]
        );

        $user->delete();

        return redirect()->route('superadmin.users.index')
                        ->with('success', 'User berhasil dihapus.');
    }

    /**
     * Reset user password to default
     */
    public function resetPassword(User $user)
    {
        $user->update([
            'password' => Hash::make('12345678')
        ]);

        // Log activity
        ActivityLog::logActivity(
            'user_password_reset',
            'Super Admin mereset password user: ' . $user->name,
            [
                'user_id' => $user->id,
                'details' => [
                    'user_id' => $user->id,
                    'nama' => $user->name,
                    'email' => $user->email,
                    'admin' => Auth::user()->name
                ]
            ]
        );

        return redirect()->route('superadmin.users.index')
                        ->with('success', 'Password user berhasil direset ke: 12345678');
    }
}
