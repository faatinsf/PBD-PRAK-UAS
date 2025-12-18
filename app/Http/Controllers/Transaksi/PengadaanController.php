<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengadaanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'semua');
        
        if ($status == 'pending') {
            $data = DB::select('SELECT * FROM view_vendor_pengadaan WHERE status = "P" ORDER BY idpengadaan DESC');
        } elseif ($status == 'approved') {
            $data = DB::select('SELECT * FROM view_vendor_pengadaan WHERE status = "A" ORDER BY idpengadaan DESC');
        } else {
            $data = DB::select('SELECT * FROM view_vendor_pengadaan ORDER BY idpengadaan DESC');
        }

        return view('superadmin.transaksi.pengadaan.index', compact('data', 'status'));
    }

    public function create()
    {
        $vendors = DB::select('SELECT * FROM vendor WHERE status = "1" ORDER BY nama_vendor');
        $barang = DB::select('SELECT * FROM view_barang_aktif ORDER BY nama_barang');
        
        return view('superadmin.transaksi.pengadaan.form', [
            'vendors' => $vendors,
            'barang' => $barang,
            'pengadaan' => null
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_idvendor' => 'required|exists:vendor,idvendor',
            'idbarang' => 'required|array|min:1',
            'idbarang.*' => 'required|exists:barang,idbarang',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
            'harga_satuan' => 'required|array|min:1',
            'harga_satuan.*' => 'required|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            $userId = Auth::id() ?? 1;
            $barangIds = implode(',', $request->idbarang);
            $jumlahItems = implode(',', $request->jumlah);
            $hargaItems = implode(',', $request->harga_satuan);

            // Call stored procedure
            DB::statement('CALL sp_proses_pengadaan(?, ?, ?, ?, ?, @idpengadaan)', [
                $userId,
                $request->vendor_idvendor,
                $barangIds,
                $jumlahItems,
                $hargaItems
            ]);

            DB::commit();
            return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil dibuat');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membuat pengadaan: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $pengadaan = DB::selectOne('SELECT * FROM pengadaan WHERE idpengadaan = ?', [$id]);
        
        if (!$pengadaan) {
            return redirect()->route('pengadaan.index')->with('error', 'Pengadaan tidak ditemukan');
        }

        $vendor = DB::selectOne('SELECT * FROM vendor WHERE idvendor = ?', [$pengadaan->vendor_idvendor]);
        $user = DB::selectOne('SELECT * FROM user WHERE iduser = ?', [$pengadaan->user_iduser]);
        
        $details = DB::select('
            SELECT dp.*, b.nama as nama_barang, s.nama_satuan
            FROM detail_pengadaan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE dp.idpengadaan = ?
        ', [$id]);

        return view('superadmin.transaksi.pengadaan.detail', compact('pengadaan', 'vendor', 'user', 'details'));
    }

    public function destroy($id)
    {
        try {
            // Cek apakah sudah ada penerimaan
            $hasReceived = DB::selectOne('SELECT COUNT(*) as total FROM penerimaan WHERE idpengadaan = ?', [$id]);
            
            if ($hasReceived->total > 0) {
                return redirect()->route('pengadaan.index')->with('error', 'Pengadaan tidak dapat dihapus karena sudah ada penerimaan');
            }

            DB::beginTransaction();
            
            // Delete detail first
            DB::delete('DELETE FROM detail_pengadaan WHERE idpengadaan = ?', [$id]);
            
            // Delete header
            DB::delete('DELETE FROM pengadaan WHERE idpengadaan = ?', [$id]);
            
            DB::commit();
            return redirect()->route('pengadaan.index')->with('success', 'Pengadaan berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('pengadaan.index')->with('error', 'Gagal menghapus pengadaan: ' . $e->getMessage());
        }
    }
}