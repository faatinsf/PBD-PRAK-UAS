<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'aktif');
        
        if ($status == 'semua') {
            $data = DB::select('SELECT * FROM view_vendor_all ORDER BY idvendor DESC');
        } elseif ($status == 'nonaktif') {
            $data = DB::select('SELECT * FROM view_vendor_all WHERE status = "0" ORDER BY idvendor DESC');
        } else {
            $data = DB::select('SELECT * FROM view_vendor_aktif ORDER BY idvendor DESC');
        }

        return view('superadmin.master.vendor.index', compact('data', 'status'));
    }

    public function create()
    {
        return view('superadmin.master.vendor.form', ['vendor' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_vendor' => 'required|max:100',
            'badan_hukum' => 'required|in:P,C,U',
            'status' => 'required|in:0,1'
        ]);

        DB::insert('INSERT INTO vendor (nama_vendor, badan_hukum, status) VALUES (?, ?, ?)', [
            $request->nama_vendor,
            $request->badan_hukum,
            $request->status
        ]);

        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil ditambahkan');
    }

    public function edit($id)
    {
        $vendor = DB::selectOne('SELECT * FROM vendor WHERE idvendor = ?', [$id]);
        
        if (!$vendor) {
            return redirect()->route('vendor.index')->with('error', 'Vendor tidak ditemukan');
        }
        
        return view('superadmin.master.vendor.form', ['vendor' => $vendor]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_vendor' => 'required|max:100',
            'badan_hukum' => 'required|in:P,C,U',
            'status' => 'required|in:0,1'
        ]);

        DB::update('UPDATE vendor SET nama_vendor = ?, badan_hukum = ?, status = ? WHERE idvendor = ?', [
            $request->nama_vendor,
            $request->badan_hukum,
            $request->status,
            $id
        ]);

        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::update('UPDATE vendor SET status = "0" WHERE idvendor = ?', [$id]);
        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil dinonaktifkan');
    }

    public function activate($id)
    {
        DB::update('UPDATE vendor SET status = "1" WHERE idvendor = ?', [$id]);
        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil diaktifkan');
    }

    public function forceDelete($id)
    {
        DB::delete('DELETE FROM vendor WHERE idvendor = ?', [$id]);
        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil dihapus permanent');
    }
}