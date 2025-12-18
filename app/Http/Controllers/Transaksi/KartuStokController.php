<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class KartuStokController extends Controller
{
    public function index(Request $request)
    {
        $idbarang = $request->query('idbarang');
        $filter = $request->query('filter', 'semua'); // semua, terima, jual
        
        if ($idbarang) {
            // Ambil data barang
            $barang = DB::selectOne('
                SELECT b.*, s.nama_satuan 
                FROM barang b 
                JOIN satuan s ON b.idsatuan = s.idsatuan 
                WHERE b.idbarang = ?
            ', [$idbarang]);
            
            // Query kartu stok dengan filter jenis transaksi
            $query = '
                SELECT 
                    ks.idkartu_stok,
                    ks.created_at,
                    ks.jenis_transaksi,
                    ks.idtransaksi,
                    b.nama as nama_barang,
                    s.nama_satuan as satuan,
                    ks.masuk,
                    ks.keluar,
                    ks.stok,
                    CASE 
                        WHEN ks.jenis_transaksi = "P" THEN "Penerimaan"
                        WHEN ks.jenis_transaksi = "J" THEN "Penjualan"
                        ELSE "Lainnya"
                    END as jenis_transaksi_text
                FROM kartu_stok ks
                JOIN barang b ON ks.idbarang = b.idbarang
                JOIN satuan s ON b.idsatuan = s.idsatuan
                WHERE ks.idbarang = ?
            ';
            
            // Tambahkan filter berdasarkan jenis transaksi
            if ($filter === 'terima') {
                $query .= ' AND ks.jenis_transaksi = "P"';
            } elseif ($filter === 'jual') {
                $query .= ' AND ks.jenis_transaksi = "J"';
            }
            
            $query .= ' ORDER BY ks.created_at DESC, ks.idkartu_stok DESC';
            
            $kartuStok = DB::select($query, [$idbarang]);
            
            // Hitung jumlah transaksi per jenis untuk badge
            $transaksiCount = DB::selectOne('
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN jenis_transaksi = "P" THEN 1 ELSE 0 END) as terima,
                    SUM(CASE WHEN jenis_transaksi = "J" THEN 1 ELSE 0 END) as jual
                FROM kartu_stok
                WHERE idbarang = ?
            ', [$idbarang]);
            
        } else {
            $barang = null;
            $kartuStok = [];
            $transaksiCount = (object)['total' => 0, 'terima' => 0, 'jual' => 0];
        }

        // Data barang aktif untuk dropdown/pilihan
        $allBarang = DB::select('SELECT * FROM view_barang_aktif ORDER BY nama_barang');
        
        // Summary untuk view "Semua" - menampilkan ringkasan per barang
        $summary = DB::select('
            SELECT 
                b.idbarang,
                b.nama as nama_barang,
                s.nama_satuan as satuan,
                COALESCE(SUM(ks.masuk), 0) as total_masuk,
                COALESCE(SUM(ks.keluar), 0) as total_keluar,
                COALESCE((SELECT stok FROM kartu_stok 
                         WHERE idbarang = b.idbarang 
                         ORDER BY created_at DESC, idkartu_stok DESC 
                         LIMIT 1), 0) as stok_akhir,
                COUNT(ks.idkartu_stok) as jumlah_transaksi
            FROM barang b
            JOIN satuan s ON b.idsatuan = s.idsatuan
            LEFT JOIN kartu_stok ks ON b.idbarang = ks.idbarang
            WHERE b.status = 1
            GROUP BY b.idbarang, b.nama, s.nama_satuan
            ORDER BY b.nama
        ');

        return view('superadmin.transaksi.kartustok.index', compact(
            'kartuStok', 
            'allBarang', 
            'barang', 
            'summary', 
            'transaksiCount',
            'filter',
            'idbarang'  // TAMBAHKAN INI
        ));
    }

    public function getStokByBarang($id)
    {
        $kartuStok = DB::select('
            SELECT 
                ks.idkartu_stok,
                ks.created_at,
                ks.jenis_transaksi,
                ks.idtransaksi,
                b.nama as nama_barang,
                s.nama_satuan as satuan,
                ks.masuk,
                ks.keluar,
                ks.stok,
                CASE 
                    WHEN ks.jenis_transaksi = "P" THEN "T"
                    WHEN ks.jenis_transaksi = "J" THEN "J"
                    ELSE "S"
                END as jenis_singkat,
                CASE 
                    WHEN ks.jenis_transaksi = "P" THEN "Penerimaan"
                    WHEN ks.jenis_transaksi = "J" THEN "Penjualan"
                    ELSE "Lainnya"
                END as jenis_transaksi_text
            FROM kartu_stok ks
            JOIN barang b ON ks.idbarang = b.idbarang
            JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE ks.idbarang = ?
            ORDER BY ks.created_at DESC, ks.idkartu_stok DESC
        ', [$id]);

        return response()->json([
            'success' => true,
            'data' => $kartuStok
        ]);
    }
    
    public function getDetailTransaksi($id)
    {
        $detail = DB::selectOne('
            SELECT 
                ks.*,
                b.nama as nama_barang,
                s.nama_satuan as satuan,
                b.harga,
                CASE 
                    WHEN ks.jenis_transaksi = "P" THEN pn.idpenerimaan
                    WHEN ks.jenis_transaksi = "J" THEN pj.idpenjualan
                    ELSE NULL
                END as id_transaksi_asli,
                CASE 
                    WHEN ks.jenis_transaksi = "P" THEN u_pn.username
                    WHEN ks.jenis_transaksi = "J" THEN u_pj.username
                    ELSE NULL
                END as user_transaksi,
                CASE 
                    WHEN ks.jenis_transaksi = "P" THEN pn.created_at
                    WHEN ks.jenis_transaksi = "J" THEN pj.created_at
                    ELSE NULL
                END as tanggal_transaksi
            FROM kartu_stok ks
            JOIN barang b ON ks.idbarang = b.idbarang
            JOIN satuan s ON b.idsatuan = s.idsatuan
            LEFT JOIN penerimaan pn ON ks.idtransaksi = pn.idpenerimaan AND ks.jenis_transaksi = "P"
            LEFT JOIN user u_pn ON pn.iduser = u_pn.iduser
            LEFT JOIN penjualan pj ON ks.idtransaksi = pj.idpenjualan AND ks.jenis_transaksi = "J"
            LEFT JOIN user u_pj ON pj.iduser = u_pj.iduser
            WHERE ks.idkartu_stok = ?
        ', [$id]);

        return response()->json([
            'success' => true,
            'data' => $detail
        ]);
    }
    
    public function getStokTerkini($idbarang)
    {
        $stokTerkini = DB::selectOne('
            SELECT 
                stok,
                created_at
            FROM kartu_stok
            WHERE idbarang = ?
            ORDER BY created_at DESC, idkartu_stok DESC
            LIMIT 1
        ', [$idbarang]);

        return response()->json([
            'success' => true,
            'data' => $stokTerkini
        ]);
    }
}