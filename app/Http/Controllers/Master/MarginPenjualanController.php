<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MarginPenjualanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'aktif');
        
        if ($status == 'semua') {
            $data = DB::select('SELECT * FROM view_margin_penjualan_all ORDER BY idmargin_penjualan DESC');
        } elseif ($status == 'nonaktif') {
            $data = DB::select('SELECT * FROM view_margin_penjualan_all WHERE status = 0 ORDER BY idmargin_penjualan DESC');
        } else {
            $data = DB::select('SELECT * FROM view_margin_penjualan_aktif ORDER BY idmargin_penjualan DESC');
        }

        return view('superadmin.master.marginpenjualan.index', compact('data', 'status'));
    }

    public function create()
    {
        return view('superadmin.master.marginpenjualan.form', ['margin' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:0,1'
        ]);

        $userId = Auth::id() ?? 1;

        DB::insert('INSERT INTO margin_penjualan (persen, status, iduser) VALUES (?, ?, ?)', [
            $request->persen,
            $request->status,
            $userId
        ]);

        return redirect()->route('marginpenjualan.index')->with('success', 'Margin penjualan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $margin = DB::selectOne('SELECT * FROM margin_penjualan WHERE idmargin_penjualan = ?', [$id]);
        
        if (!$margin) {
            return redirect()->route('marginpenjualan.index')->with('error', 'Margin penjualan tidak ditemukan');
        }
        
        return view('superadmin.master.marginpenjualan.form', ['margin' => $margin]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
            'status' => 'required|in:0,1'
        ]);

        DB::update('UPDATE margin_penjualan SET persen = ?, status = ? WHERE idmargin_penjualan = ?', [
            $request->persen,
            $request->status,
            $id
        ]);

        return redirect()->route('marginpenjualan.index')->with('success', 'Margin penjualan berhasil diupdate');
    }

    public function destroy($id)
    {
        DB::update('UPDATE margin_penjualan SET status = 0 WHERE idmargin_penjualan = ?', [$id]);
        return redirect()->route('marginpenjualan.index')->with('success', 'Margin penjualan berhasil dinonaktifkan');
    }

    public function activate($id)
    {
        DB::update('UPDATE margin_penjualan SET status = 1 WHERE idmargin_penjualan = ?', [$id]);
        return redirect()->route('marginpenjualan.index')->with('success', 'Margin penjualan berhasil diaktifkan');
    }

    public function forceDelete($id)
    {
        $used = DB::selectOne('SELECT COUNT(*) as total FROM penjualan WHERE idmargin_penjualan = ?', [$id]);
        
        if ($used->total > 0) {
            return redirect()->route('marginpenjualan.index')->with('error', 'Margin tidak dapat dihapus karena masih digunakan dalam ' . $used->total . ' transaksi penjualan');
        }

        DB::delete('DELETE FROM margin_penjualan WHERE idmargin_penjualan = ?', [$id]);
        return redirect()->route('marginpenjualan.index')->with('success', 'Margin penjualan berhasil dihapus permanent');
    }
}