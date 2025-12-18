<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PenerimaanController extends Controller
{
public function index()
{
    $penerimaan = DB::select('
        SELECT 
            pn.idpenerimaan,
            pn.created_at,
            u.username as diterima_oleh,
            COUNT(DISTINCT dp.iddetail_penerimaan) as jumlah_item,
            SUM(dp.jumlah_terima) as total_unit,
            SUM(dp.sub_total_terima) as subtotal_nilai,
            ROUND(SUM(dp.sub_total_terima) * 0.11) as ppn,
            ROUND(SUM(dp.sub_total_terima) * 1.11) as total_nilai
        FROM penerimaan pn
        JOIN user u ON pn.iduser = u.iduser
        LEFT JOIN detail_penerimaan dp ON dp.idpenerimaan = pn.idpenerimaan
        GROUP BY pn.idpenerimaan, pn.created_at, u.username
        ORDER BY pn.created_at DESC
    ');

    // Debug
    \Log::info('Jumlah penerimaan: ' . count($penerimaan));
    
    return view('superadmin.transaksi.penerimaan.index', compact('penerimaan'));
}

public function create()
{
    // Ambil pengadaan yang sudah disetujui (status = 'A')
    $pengadaan = DB::table('pengadaan as p')
        ->join('vendor as v', 'p.vendor_idvendor', '=', 'v.idvendor')
        ->select(
            'p.idpengadaan',
            'p.timestamp',
            'p.vendor_idvendor',
            'v.nama_vendor',
            'p.status',
            'p.total_nilai'
        )
        ->where('p.status', 'P') // Status A = Approved
        ->orderBy('p.timestamp', 'DESC')
        ->get();
    
    return view('superadmin.transaksi.penerimaan.form', compact('pengadaan'));
}

 public function store(Request $request)
{
    try {
        // Debug: Log request data
        \Log::info('Penerimaan Request:', $request->all());
        
        DB::beginTransaction();
        
        // Validasi input
        $request->validate([
            'idpengadaan' => 'required',
            'items' => 'required|array|min:1',
        ]);
        
        $idpengadaan = $request->input('idpengadaan');
        
        if (!$idpengadaan) {
            throw new \Exception('ID Pengadaan tidak ditemukan');
        }
        
        // Hitung total
        $subtotalNilai = 0;
        $items = [];
        
        foreach ($request->items as $key => $item) {
            if (isset($item['idbarang']) && isset($item['jumlah_terima']) && isset($item['harga_satuan_terima'])) {
                $subtotal = $item['jumlah_terima'] * $item['harga_satuan_terima'];
                $subtotalNilai += $subtotal;
                $items[] = [
                    'idbarang' => $item['idbarang'],
                    'jumlah_terima' => $item['jumlah_terima'],
                    'harga_satuan_terima' => $item['harga_satuan_terima'],
                    'subtotal' => $subtotal
                ];
            }
        }
        
        if (empty($items)) {
            throw new \Exception('Tidak ada item yang valid untuk diproses');
        }
        
        $ppn = $subtotalNilai * 0.11;
        $totalNilai = $subtotalNilai + $ppn;
        
        // Insert ke tabel penerimaan
        $idpenerimaan = DB::table('penerimaan')->insertGetId([
            'created_at' => now(),
            'status' => 'A',
            'idpengadaan' => $idpengadaan,
            'iduser' => 1, // Hardcode dulu untuk testing
        ]);
        
        \Log::info('ID Penerimaan created: ' . $idpenerimaan);
        
        // Insert detail penerimaan dan update kartu stok
        foreach ($items as $item) {
            // Insert detail penerimaan
            DB::table('detail_penerimaan')->insert([
                'idpenerimaan' => $idpenerimaan,
                'barang_idbarang' => $item['idbarang'],
                'jumlah_terima' => $item['jumlah_terima'],
                'harga_satuan_terima' => $item['harga_satuan_terima'],
                'sub_total_terima' => $item['subtotal'],
            ]);
            
            // Update kartu stok
            $stokTerakhir = DB::table('kartu_stok')
                ->where('idbarang', $item['idbarang'])
                ->orderBy('idkartu_stok', 'DESC')
                ->first();
            
            $stokBaru = ($stokTerakhir->stok ?? 0) + $item['jumlah_terima'];
            
            DB::table('kartu_stok')->insert([
                'jenis_transaksi' => 'P',
                'masuk' => $item['jumlah_terima'],
                'keluar' => 0,
                'stok' => $stokBaru,
                'created_at' => now(),
                'idtransaksi' => $idpenerimaan,
                'idbarang' => $item['idbarang'],
            ]);
        }
        
        DB::commit();
        
        \Log::info('Penerimaan berhasil disimpan');
        
        return redirect()->route('penerimaan.index')
            ->with('success', 'Penerimaan berhasil diproses! ID: ' . $idpenerimaan);
            
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error store penerimaan: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return back()
            ->with('error', 'Gagal memproses penerimaan: ' . $e->getMessage())
            ->withInput();
    }
}

    public function show($id)
    {
        // Ambil data penerimaan
        $penerimaan = DB::selectOne('
            SELECT 
                pn.idpenerimaan,
                pn.created_at,
                pn.status,
                u.username as diterima_oleh,
                v.nama_vendor,
                v.badan_hukum,
                pg.subtotal_nilai,
                pg.ppn,
                pg.total_nilai,
                pg.idpengadaan
            FROM penerimaan pn
            JOIN user u ON pn.iduser = u.iduser
            JOIN pengadaan pg ON pn.idpengadaan = pg.idpengadaan
            JOIN vendor v ON pg.vendor_idvendor = v.idvendor
            WHERE pn.idpenerimaan = ?
        ', [$id]);

        if (!$penerimaan) {
            return redirect()->route('penerimaan.index')
                ->with('error', 'Data penerimaan tidak ditemukan!');
        }

        // Ambil detail barang
        $detail = DB::select('
            SELECT 
                dp.iddetail_penerimaan,
                dp.jumlah_terima,
                dp.harga_satuan_terima,
                dp.sub_total_terima,
                b.nama as nama_barang,
                b.jenis,
                s.nama_satuan
            FROM detail_penerimaan dp
            JOIN barang b ON dp.barang_idbarang = b.idbarang
            JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE dp.idpenerimaan = ?
            ORDER BY b.nama
        ', [$id]);

        return view('superadmin.transaksi.penerimaan.detail', compact('penerimaan', 'detail'));
    }

    // API untuk mendapatkan harga barang
    public function getHargaBarang($idbarang)
    {
        $barang = DB::selectOne('
            SELECT 
                idbarang,
                nama,
                harga,
                s.nama_satuan
            FROM barang b
            JOIN satuan s ON b.idsatuan = s.idsatuan
            WHERE idbarang = ?
        ', [$idbarang]);
        
        if ($barang) {
            return response()->json([
                'success' => true,
                'data' => [
                    'harga' => $barang->harga,
                    'nama' => $barang->nama,
                    'satuan' => $barang->nama_satuan
                ]
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Barang tidak ditemukan'
        ], 404);
    }
public function getPengadaanDetail($id)
{
    // Ambil detail pengadaan dengan menghitung jumlah yang sudah diterima
    $detail = DB::select('
        SELECT 
            dp.iddetail_pengadaan,
            dp.idbarang,
            b.nama as nama_barang,
            s.nama_satuan,
            dp.jumlah,
            dp.harga_satuan,
            COALESCE(
                (SELECT SUM(dpr.jumlah_terima) 
                 FROM detail_penerimaan dpr
                 JOIN penerimaan pn ON dpr.idpenerimaan = pn.idpenerimaan
                 WHERE pn.idpengadaan = dp.idpengadaan 
                 AND dpr.barang_idbarang = dp.idbarang), 
                0
            ) as jumlah_diterima
        FROM detail_pengadaan dp
        JOIN barang b ON dp.idbarang = b.idbarang
        JOIN satuan s ON b.idsatuan = s.idsatuan
        WHERE dp.idpengadaan = ?
        HAVING dp.jumlah > jumlah_diterima
        ORDER BY b.nama
    ', [$id]);
    
    return response()->json([
        'success' => true,
        'data' => $detail
    ]);
}
}