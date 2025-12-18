<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of users
     */
    public function index()
    {
        $data = DB::table('user')
            ->join('role', 'user.idrole', '=', 'role.idrole')
            ->select('user.*', 'role.nama_role')
            ->orderBy('user.iduser', 'desc')
            ->get();
        
        return view('superadmin.user.index', [
            'title' => 'Data User',
            'page_title' => 'Master User',
            'data' => $data
        ]);
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $roles = DB::table('role')->get();
        
        return view('superadmin.user.create', [
            'title' => 'Tambah User',
            'page_title' => 'Form Tambah User',
            'roles' => $roles
        ]);
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|min:3|max:45|unique:user,username',
            'password' => 'required|min:6',
            'idrole' => 'required|exists:role,idrole'
        ], [
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah digunakan',
            'username.min' => 'Username minimal 3 karakter',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'idrole.required' => 'Role wajib dipilih',
            'idrole.exists' => 'Role tidak valid'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::table('user')->insert([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'idrole' => $request->idrole
            ]);

            // Log aktivitas (optional)
            if (auth()->check()) {
                DB::table('log_aktivitas')->insert([
                    'iduser' => auth()->user()->iduser,
                    'aktivitas' => 'Menambah user baru: ' . $request->username,
                    'created_at' => now()
                ]);
            }

            return redirect()->route('user.index')
                ->with('success', 'User berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan user: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show the form for editing user
     */
    public function edit($id)
    {
        $user = DB::table('user')->where('iduser', $id)->first();
        
        if (!$user) {
            return redirect()->route('user.index')
                ->with('error', 'User tidak ditemukan');
        }

        $roles = DB::table('role')->get();
        
        return view('superadmin.user.edit', [
            'title' => 'Edit User',
            'page_title' => 'Form Edit User',
            'user' => $user,
            'roles' => $roles
        ]);
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, $id)
    {
        $user = DB::table('user')->where('iduser', $id)->first();
        
        if (!$user) {
            return redirect()->route('user.index')
                ->with('error', 'User tidak ditemukan');
        }

        $validator = Validator::make($request->all(), [
            'username' => 'required|min:3|max:45|unique:user,username,' . $id . ',iduser',
            'password' => 'nullable|min:6',
            'idrole' => 'required|exists:role,idrole'
        ], [
            'username.required' => 'Username wajib diisi',
            'username.unique' => 'Username sudah digunakan',
            'username.min' => 'Username minimal 3 karakter',
            'password.min' => 'Password minimal 6 karakter',
            'idrole.required' => 'Role wajib dipilih',
            'idrole.exists' => 'Role tidak valid'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $updateData = [
                'username' => $request->username,
                'idrole' => $request->idrole
            ];

            // Update password hanya jika diisi
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }

            DB::table('user')
                ->where('iduser', $id)
                ->update($updateData);

            // Log aktivitas (optional)
            if (auth()->check()) {
                DB::table('log_aktivitas')->insert([
                    'iduser' => auth()->user()->iduser,
                    'aktivitas' => 'Mengupdate user: ' . $request->username,
                    'created_at' => now()
                ]);
            }

            return redirect()->route('user.index')
                ->with('success', 'User berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupdate user: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified user
     */
    public function destroy($id)
    {
        try {
            $user = DB::table('user')->where('iduser', $id)->first();
            
            if (!$user) {
                return redirect()->route('user.index')
                    ->with('error', 'User tidak ditemukan');
            }

            // Cek jika user sedang login
            if (auth()->check() && auth()->user()->iduser == $id) {
                return redirect()->route('user.index')
                    ->with('error', 'Tidak dapat menghapus user yang sedang login');
            }

            // Log aktivitas sebelum hapus
            if (auth()->check()) {
                DB::table('log_aktivitas')->insert([
                    'iduser' => auth()->user()->iduser,
                    'aktivitas' => 'Menghapus user: ' . $user->username,
                    'created_at' => now()
                ]);
            }

            DB::table('user')->where('iduser', $id)->delete();

            return redirect()->route('user.index')
                ->with('success', 'User berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('user.index')
                ->with('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }
}

