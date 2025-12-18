<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'aktif');
        
        if ($status == 'semua') {
            $data = DB::select('SELECT * FROM view_satuan_all ORDER BY idsatuan DESC');
        } elseif ($status == 'nonaktif') {
            $data = DB::select('SELECT * FROM view_satuan_all WHERE status = 0 ORDER BY idsatuan DESC');
        } else {
            $data = DB::select('SELECT * FROM view_satuan_aktif WHERE status = 1 ORDER BY idsatuan DESC');
        }

        return view('superadmin.master.satuan.index', compact('data', 'status'));
    }

    public function create()
    {
        return view('superadmin.master.satuan.form', ['satuan' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|max:45',
            'status' => 'required|in:0,1'
        ]);

        DB::insert('INSERT INTO satuan (nama_satuan, status) VALUES (?, ?)', [
            $request->nama_satuan,
            $request->status
        ]);

        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $satuan = DB::selectOne('SELECT * FROM satuan WHERE idsatuan = ?', [$id]);
        
        if (!$satuan) {
            return redirect()->route('satuan.index')->with('error', 'Satuan tidak ditemukan');
        }
        
        return view('superadmin.master.satuan.form', ['satuan' => $satuan]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_satuan' => 'required|max:45',
            'status' => 'required|in:0,1'
        ]);

        DB::update('UPDATE satuan SET nama_satuan = ?, status = ? WHERE idsatuan = ?', [
            $request->nama_satuan,
            $request->status,
            $id
        ]);

        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil diupdate');
    }

    public function destroy($id)
    {
        $used = DB::selectOne('SELECT COUNT(*) as total FROM barang WHERE idsatuan = ?', [$id]);
        
        if ($used->total > 0) {
            return redirect()->route('satuan.index')->with('error', 'Satuan tidak dapat dinonaktifkan karena masih digunakan oleh ' . $used->total . ' barang');
        }

        DB::update('UPDATE satuan SET status = 0 WHERE idsatuan = ?', [$id]);
        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil dinonaktifkan');
    }

    public function activate($id)
    {
        DB::update('UPDATE satuan SET status = 1 WHERE idsatuan = ?', [$id]);
        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil diaktifkan');
    }

    public function forceDelete($id)
    {
        $used = DB::selectOne('SELECT COUNT(*) as total FROM barang WHERE idsatuan = ?', [$id]);
        
        if ($used->total > 0) {
            return redirect()->route('satuan.index')->with('error', 'Satuan tidak dapat dihapus karena masih digunakan oleh ' . $used->total . ' barang');
        }

        DB::delete('DELETE FROM satuan WHERE idsatuan = ?', [$id]);
        return redirect()->route('satuan.index')->with('success', 'Satuan berhasil dihapus permanent');
    }
}