<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenjualanController extends Controller
{
   public function index()
{
    $data = DB::select('SELECT * FROM view_penjualan_header');
    return view('superadmin.transaksi.penjualan.index', compact('data'));
}

    public function create()
    {
        $barang = DB::select('SELECT * FROM view_barang_aktif ORDER BY nama_barang');
        $margins = DB::selectOne('SELECT * FROM margin_penjualan WHERE iduser = 1 AND status = 1 LIMIT 1');

        
        return view('superadmin.transaksi.penjualan.form', [
            'barang' => $barang,
            'margins' => $margins,
            'penjualan' => null
        ]);
    }

    public function getStok($id)
    {
        $stok = DB::selectOne('
            SELECT 
                b.idbarang,
                b.nama,
                b.harga as harga_modal,
                s.nama_satuan,
                IFNULL(SUM(ks.masuk) - SUM(ks.keluar), 0) as stok_tersedia
            FROM barang b
            LEFT JOIN kartu_stok ks ON b.idbarang = ks.idbarang
            LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE b.idbarang = ?
            GROUP BY b.idbarang, b.nama, b.harga, s.nama_satuan
        ', [$id]);

        return response()->json($stok);
    }

    public function store(Request $request)
    {
        $request->validate([
            'idmargin_penjualan' => 'required|exists:margin_penjualan,idmargin_penjualan',
            'idbarang' => 'required|array|min:1',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $userId = Auth::id() ?? 1;
            $barangIds = implode(',', $request->idbarang);
            $jumlahItems = implode(',', $request->jumlah);

            // Call stored procedure
            DB::statement('CALL sp_proses_penjualan(?, ?, ?, ?, @idpenjualan)', [
                $userId,
                $request->idmargin_penjualan,
                $barangIds,
                $jumlahItems
            ]);

            DB::commit();
            return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diproses');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses penjualan: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $penjualan = DB::selectOne('SELECT * FROM penjualan WHERE idpenjualan = ?', [$id]);
        
        if (!$penjualan) {
            return redirect()->route('penjualan.index')->with('error', 'Penjualan tidak ditemukan');
        }

        $user = DB::selectOne('SELECT * FROM user WHERE iduser = ?', [$penjualan->iduser]);
        $margin = DB::selectOne('SELECT * FROM margin_penjualan WHERE idmargin_penjualan = ?', [$penjualan->idmargin_penjualan]);
        
        $details = DB::select('
            SELECT dp.*, b.nama as nama_barang, s.nama_satuan
            FROM detail_penjualan dp
            JOIN barang b ON dp.idbarang = b.idbarang
            JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE dp.penjualan_idpenjualan = ?
        ', [$id]);

        return view('superadmin.transaksi.penjualan.detail', compact('penjualan', 'user', 'margin', 'details'));
    }

    public function destroy($id)
    {
        return redirect()->route('penjualan.index')->with('error', 'Penjualan tidak dapat dihapus. Gunakan fitur retur jika ada kesalahan.');
    }
}