<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Tampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        // Cari user dari database
        $user = DB::select("SELECT * FROM user WHERE username = ? LIMIT 1", [$username]);

        // Cek user ada atau tidak
        if (empty($user)) {
            return back()->with('error', 'Username tidak ditemukan!');
        }

        $user = $user[0]; // Ambil data pertama

        // Cek password
        if ($password !== $user->password) {
            return back()->with('error', 'Password salah!');
        }

        // Tentukan role (sesuaikan dengan kolom di tabel user Anda)
        // Jika tidak ada kolom role, tentukan berdasarkan username
        $role = 'user'; // default
        
        if (property_exists($user, 'role')) {
            $role = $user->role;
        } else {
            // Tentukan role berdasarkan username
            if ($username == 'superadmin') {
                $role = 'superadmin';
            } elseif (strpos($username, 'admin') !== false) {
                $role = 'admin';
            }
        }

        // Simpan ke session
        session([
            'user_id' => $user->iduser,
            'username' => $user->username,
            'role' => $role,
            'nama' => property_exists($user, 'nama') ? $user->nama : $user->username
        ]);

        // Redirect sesuai role
        if ($role == 'superadmin') {
            return redirect('/superadmin');
        } elseif ($role == 'admin') {
            return redirect('/admin');
        } else {
            return redirect('/user');
        }
    }

    // Logout
    public function logout()
    {
        session()->flush();
        return redirect('auth.login')->with('success', 'Berhasil logout!');
    }

    // Dashboard Super Admin
    public function superadmin()
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        // Ambil data user dari session
        $user = (object)[
            'iduser' => session('user_id'),
            'username' => session('username'),
            'role' => session('role'),
            'nama' => session('nama')
        ];
        
        return view('superadmin', compact('user'));
    }

    // Dashboard Admin
    public function admin()
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        // Ambil data user dari session
        $user = (object)[
            'iduser' => session('user_id'),
            'username' => session('username'),
            'role' => session('role'),
            'nama' => session('nama')
        ];
        
        return view('admin', compact('user'));
    }

    // Dashboard User
    public function user()
    {
        if (!session('user_id')) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        // Ambil data user dari session
        $user = (object)[
            'iduser' => session('user_id'),
            'username' => session('username'),
            'role' => session('role'),
            'nama' => session('nama')
        ];
        
        return view('user', compact('user'));
    }
}