<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    /**
     * Display a listing of roles
     */
    public function index()
    {
        $data = DB::table('role')
            ->orderBy('idrole', 'asc')
            ->get();
            
        return view('superadmin.user.role', [
            'title' => 'Role & Hak Akses',
            'page_title' => 'Manajemen Role',
            'data' => $data
        ]);
    }

    /**
     * Show the form for creating a new role
     */
    public function create()
    {
        return view('superadmin.user.role-create', [
            'title' => 'Tambah Role',
            'page_title' => 'Form Tambah Role'
        ]);
    }

    /**
     * Store a newly created role
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_role' => 'required|min:3|max:100|unique:role,nama_role'
        ], [
            'nama_role.required' => 'Nama role wajib diisi',
            'nama_role.min' => 'Nama role minimal 3 karakter',
            'nama_role.max' => 'Nama role maksimal 100 karakter',
            'nama_role.unique' => 'Nama role sudah digunakan'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::table('role')->insert([
                'nama_role' => $request->nama_role
            ]);

            // Log aktivitas (optional)
            if (auth()->check()) {
                DB::table('log_aktivitas')->insert([
                    'iduser' => auth()->user()->iduser,
                    'aktivitas' => 'Menambah role baru: ' . $request->nama_role,
                    'created_at' => now()
                ]);
            }

            return redirect()->route('role.index')
                ->with('success', 'Role berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan role: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Show the form for editing role
     */
    public function edit($id)
    {
        $role = DB::table('role')->where('idrole', $id)->first();
        
        if (!$role) {
            return redirect()->route('role.index')
                ->with('error', 'Role tidak ditemukan');
        }
        
        return view('superadmin.user.role-edit', [
            'title' => 'Edit Role',
            'page_title' => 'Form Edit Role',
            'role' => $role
        ]);
    }

    /**
     * Update the specified role
     */
    public function update(Request $request, $id)
    {
        $role = DB::table('role')->where('idrole', $id)->first();
        
        if (!$role) {
            return redirect()->route('role.index')
                ->with('error', 'Role tidak ditemukan');
        }

        $validator = Validator::make($request->all(), [
            'nama_role' => 'required|min:3|max:100|unique:role,nama_role,' . $id . ',idrole'
        ], [
            'nama_role.required' => 'Nama role wajib diisi',
            'nama_role.min' => 'Nama role minimal 3 karakter',
            'nama_role.max' => 'Nama role maksimal 100 karakter',
            'nama_role.unique' => 'Nama role sudah digunakan'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::table('role')
                ->where('idrole', $id)
                ->update([
                    'nama_role' => $request->nama_role
                ]);

            // Log aktivitas (optional)
            if (auth()->check()) {
                DB::table('log_aktivitas')->insert([
                    'iduser' => auth()->user()->iduser,
                    'aktivitas' => 'Mengupdate role: ' . $request->nama_role,
                    'created_at' => now()
                ]);
            }

            return redirect()->route('role.index')
                ->with('success', 'Role berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengupdate role: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified role
     */
    public function destroy($id)
    {
        try {
            $role = DB::table('role')->where('idrole', $id)->first();
            
            if (!$role) {
                return redirect()->route('role.index')
                    ->with('error', 'Role tidak ditemukan');
            }

            // Cek apakah role masih digunakan
            $userCount = DB::table('user')->where('idrole', $id)->count();
            
            if ($userCount > 0) {
                return redirect()->route('role.index')
                    ->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh ' . $userCount . ' user');
            }

            // Log aktivitas sebelum hapus
            if (auth()->check()) {
                DB::table('log_aktivitas')->insert([
                    'iduser' => auth()->user()->iduser,
                    'aktivitas' => 'Menghapus role: ' . $role->nama_role,
                    'created_at' => now()
                ]);
            }

            DB::table('role')->where('idrole', $id)->delete();

            return redirect()->route('role.index')
                ->with('success', 'Role berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('role.index')
                ->with('error', 'Gagal menghapus role: ' . $e->getMessage());
        }
    }
}