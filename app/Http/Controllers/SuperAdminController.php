<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuperAdminController extends Controller
{
    public function dashboard()
    {
        // Query langsung ke view database
        $barangs = DB::table('view_barang_web')->get();
        $vendors = DB::table('view_vendor_web')->get();
        $penerimaan = DB::table('view_penerimaan_web')->get();

        return view('superadmin.dashboard', compact('barangs', 'vendors', 'penerimaan'));
    }

    public function user()
    {
        // Query dengan join manual
        $users = DB::table('user')
            ->join('role', 'user.idrole', '=', 'role.idrole')
            ->select('user.*', 'role.nama_role')
            ->get();
            
        // Atau bisa menggunakan view yang sudah ada
        // $users = DB::table('view_user_all')->get();

        return view('superadmin.user', compact('users'));
    }

    public function barang()
    {
        $barangs = DB::table('view_barang_web')->get();
        return view('superadmin.barang', compact('barangs'));
    }

    public function transaksi()
    {
        $penerimaan = DB::table('view_penerimaan_web')->get();
        $penjualan = DB::table('view_penjualan_web')->get();
        $retur = DB::table('view_retur_web')->get();

        return view('superadmin.transaksi', compact('penerimaan', 'penjualan', 'retur'));
    }

    public function laporan()
    {
        $kartuStok = DB::table('view_kartu_stok_web')->get();
        return view('superadmin.laporan', compact('kartuStok'));
    }

    public function pengaturan()
    {
        $vendors = DB::table('view_vendor_web')->get();
        $barangs = DB::table('view_barang_web')->get();
        return view('superadmin.pengaturan', compact('vendors', 'barangs'));
    }

    public function vendor()
    {
        $vendors = DB::table('view_vendor_web')->get();
        return view('superadmin.vendor', compact('vendors'));
    }
}