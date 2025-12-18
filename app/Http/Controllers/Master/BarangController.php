<?php

namespace App\Http\Controllers\Master;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // Menampilkan data dengan filter
    public function index(Request $request)
    {
        $status = $request->query('status', 'aktif');
        
        if ($status == 'semua') {
            $data = DB::select('SELECT * FROM view_barang_all ORDER BY idbarang DESC');
        } elseif ($status == 'nonaktif') {
            $data = DB::select('SELECT * FROM view_barang_all WHERE status = 0 ORDER BY idbarang DESC');
        } else {
            $data = DB::select('SELECT * FROM view_barang_aktif ORDER BY idbarang DESC');
        }

        return view('superadmin.master.barang.index', compact('data', 'status'));
    }

    // Menampilkan form tambah barang
    public function create()
    {
        $satuan = DB::select('SELECT * FROM satuan WHERE status = 1 ORDER BY nama_satuan');
        
        return view('superadmin.master.barang.form', [
            'satuan' => $satuan,
            'barang' => null
        ]);
    }

    // Menyimpan barang baru
    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:A,B,C,D',
            'nama' => 'required|max:45',
            'idsatuan' => 'required|exists:satuan,idsatuan',
            'harga' => 'required|integer|min:0',
            'status' => 'required|in:0,1'
        ]);

        DB::insert('INSERT INTO barang (jenis, nama, idsatuan, status, harga) VALUES (?, ?, ?, ?, ?)', [
            $request->jenis,
            $request->nama,
            $request->idsatuan,
            $request->status,
            $request->harga
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    // Menampilkan form edit barang
    public function edit($id)
    {
        $barang = DB::selectOne('SELECT * FROM barang WHERE idbarang = ?', [$id]);
        
        if (!$barang) {
            return redirect()->route('barang.index')->with('error', 'Barang tidak ditemukan');
        }

        $satuan = DB::select('SELECT * FROM satuan WHERE status = 1 ORDER BY nama_satuan');
        
        return view('superadmin.master.barang.form', [
            'satuan' => $satuan,
            'barang' => $barang
        ]);
    }

    // Update barang
    public function update(Request $request, $id)
    {
        $request->validate([
            'jenis' => 'required|in:A,B,C,D',
            'nama' => 'required|max:45',
            'idsatuan' => 'required|exists:satuan,idsatuan',
            'harga' => 'required|integer|min:0',
            'status' => 'required|in:0,1'
        ]);

        DB::update('UPDATE barang SET jenis = ?, nama = ?, idsatuan = ?, status = ?, harga = ? WHERE idbarang = ?', [
            $request->jenis,
            $request->nama,
            $request->idsatuan,
            $request->status,
            $request->harga,
            $id
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diupdate');
    }

    // Soft delete
    public function destroy($id)
    {
        DB::update('UPDATE barang SET status = 0 WHERE idbarang = ?', [$id]);
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dinonaktifkan');
    }

    // Aktifkan barang
    public function activate($id)
    {
        DB::update('UPDATE barang SET status = 1 WHERE idbarang = ?', [$id]);
        return redirect()->route('barang.index')->with('success', 'Barang berhasil diaktifkan');
    }

    // Hard delete
    public function forceDelete($id)
    {
        DB::delete('DELETE FROM barang WHERE idbarang = ?', [$id]);
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus permanent');
    }
}