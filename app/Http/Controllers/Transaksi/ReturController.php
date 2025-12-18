<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturController extends Controller
{
    public function index()
    {
        $data = DB::select('SELECT * FROM view_retur_all ORDER BY idretur DESC');
        return view('superadmin.transaksi.retur.index', compact('data'));
    }

    public function create()
    {
        // Ambil penerimaan yang sudah approved
        $penerimaan = DB::select('
            SELECT pn.*, v.nama_vendor, pg.idpengadaan
            FROM penerimaan pn
            JOIN pengadaan pg ON pn.idpengadaan = pg.idpengadaan
            JOIN vendor v ON pg.vendor_idvendor = v.idvendor
            WHERE pn.status = "A"
            ORDER BY pn.idpenerimaan DESC
        ');
        
        return view('superadmin.transaksi.retur.form', [
            'penerimaan' => $penerimaan,
            'retur' => null
        ]);
    }

    public function getPenerimaanDetail($id)
    {
        $details = DB::select('
            SELECT dp.*, b.nama as nama_barang, s.nama_satuan
            FROM detail_penerimaan dp
            JOIN barang b ON dp.barang_idbarang = b.idbarang
            JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE dp.idpenerimaan = ?
        ', [$id]);

        return response()->json($details);
    }

    public function store(Request $request)
    {
        $request->validate([
            'idpenerimaan' => 'required|exists:penerimaan,idpenerimaan',
            'iddetail_penerimaan' => 'required|array|min:1',
            'jumlah_retur' => 'required|array|min:1',
            'jumlah_retur.*' => 'required|integer|min:1',
            'alasan' => 'required|array|min:1',
            'alasan.*' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $userId = Auth::id() ?? 1;
            $detailIds = implode(',', $request->iddetail_penerimaan);
            $jumlahRetur = implode(',', $request->jumlah_retur);
            $alasanRetur = implode('|', $request->alasan);

            // Call stored procedure
            DB::statement('CALL sp_proses_retur(?, ?, ?, ?, ?, @idretur)', [
                $request->idpenerimaan,
                $userId,
                $detailIds,
                $jumlahRetur,
                $alasanRetur
            ]);

            DB::commit();
            return redirect()->route('retur.index')->with('success', 'Retur berhasil diproses');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses retur: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $retur = DB::selectOne('SELECT * FROM retur WHERE idretur = ?', [$id]);
        
        if (!$retur) {
            return redirect()->route('retur.index')->with('error', 'Retur tidak ditemukan');
        }

        $penerimaan = DB::selectOne('
            SELECT pn.*, v.nama_vendor, pg.idpengadaan
            FROM penerimaan pn
            JOIN pengadaan pg ON pn.idpengadaan = pg.idpengadaan
            JOIN vendor v ON pg.vendor_idvendor = v.idvendor
            WHERE pn.idpenerimaan = ?
        ', [$retur->idpenerimaan]);

        $user = DB::selectOne('SELECT * FROM user WHERE iduser = ?', [$retur->iduser]);
        
        $details = DB::select('
            SELECT dr.*, b.nama as nama_barang, s.nama_satuan, dp.jumlah_terima
            FROM detail_retur dr
            JOIN detail_penerimaan dp ON dr.iddetail_penerimaan = dp.iddetail_penerimaan
            JOIN barang b ON dp.barang_idbarang = b.idbarang
            JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE dr.idretur = ?
        ', [$id]);

        return view('superadmin.transaksi.retur.detail', compact('retur', 'penerimaan', 'user', 'details'));
    }
}