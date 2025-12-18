<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Stok - Inventory System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        .badge-circle {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }
        
        .tab-button {
            transition: all 0.3s ease;
        }
        
        .tab-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .card-shadow {
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
            transition: all 0.3s cubic-bezier(.25,.8,.25,1);
        }
        
        .card-shadow:hover {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15), 0 2px 4px rgba(0, 0, 0, 0.12);
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <!-- Header Section -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Kartu Stok</h1>
            <p class="text-gray-600 mt-1">Riwayat pergerakan stok barang</p>
        </div>
        <a href="{{ route('superadmin.dashboard') }}" 
           class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-200 shadow-md">
            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Filter Barang -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <label for="filterBarang" class="block text-sm font-semibold text-gray-700 mb-2">Pilih Barang</label>
        <select id="filterBarang" 
                onchange="filterByBarang(this.value)"
                class="w-full md:w-1/2 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <option value="">-- Semua Barang --</option>
            @foreach($allBarang as $item)
                <option value="{{ $item->idbarang }}" {{ $idbarang == $item->idbarang ? 'selected' : '' }}>
                    {{ $item->nama_barang }} ({{ $item->nama_satuan }})
                </option>
            @endforeach
        </select>
    </div>

    @if($barang)
        <!-- Info Barang Card -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <h6 class="text-xs text-gray-500 uppercase mb-1">Nama Barang</h6>
                    <p class="text-lg font-bold text-gray-800">{{ $barang->nama }}</p>
                </div>
                <div>
                    <h6 class="text-xs text-gray-500 uppercase mb-1">Jenis</h6>
                    <p class="text-gray-800">{{ $barang->jenis }}</p>
                </div>
                <div>
                    <h6 class="text-xs text-gray-500 uppercase mb-1">Satuan</h6>
                    <p class="text-gray-800">{{ $barang->nama_satuan }}</p>
                </div>
                <div>
                    <h6 class="text-xs text-gray-500 uppercase mb-1">Harga</h6>
                    <p class="text-gray-800">Rp {{ number_format($barang->harga, 0, ',', '.') }}</p>
                </div>
                <div>
                    <h6 class="text-xs text-gray-500 uppercase mb-1">Stok Akhir</h6>
                    <p class="text-2xl font-bold text-blue-600">
                        {{ count($kartuStok) > 0 ? $kartuStok[0]->stok : 0 }} {{ $barang->nama_satuan }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Tabs & Table Card -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Tabs -->
            <div class="flex gap-2 p-4 border-b border-gray-200 bg-gray-50">
                <a href="{{ route('kartustok.index', ['idbarang' => $idbarang, 'filter' => 'semua']) }}" 
                   class="tab-button px-6 py-3 rounded-lg font-semibold flex items-center gap-2 {{ $filter == 'semua' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                    <i class="bi bi-list-ul"></i>
                    Semua
                    <span class="badge-circle {{ $filter == 'semua' ? 'bg-white text-blue-600' : 'bg-blue-600 text-white' }} text-xs">
                        {{ $transaksiCount->total }}
                    </span>
                </a>
                <a href="{{ route('kartustok.index', ['idbarang' => $idbarang, 'filter' => 'terima']) }}" 
                   class="tab-button px-6 py-3 rounded-lg font-semibold flex items-center gap-2 {{ $filter == 'terima' ? 'bg-green-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                    <i class="bi bi-arrow-down-circle"></i>
                    Terima
                    <span class="badge-circle {{ $filter == 'terima' ? 'bg-white text-green-600' : 'bg-green-600 text-white' }} text-xs">
                        {{ $transaksiCount->terima }}
                    </span>
                </a>
                <a href="{{ route('kartustok.index', ['idbarang' => $idbarang, 'filter' => 'jual']) }}" 
                   class="tab-button px-6 py-3 rounded-lg font-semibold flex items-center gap-2 {{ $filter == 'jual' ? 'bg-red-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100' }}">
                    <i class="bi bi-arrow-up-circle"></i>
                    Jual
                    <span class="badge-circle {{ $filter == 'jual' ? 'bg-white text-red-600' : 'bg-red-600 text-white' }} text-xs">
                        {{ $transaksiCount->jual }}
                    </span>
                </a>
            </div>

            <!-- Table Header -->
            <div class="flex justify-between items-center p-4 border-b border-gray-200 bg-gray-50">
                <div class="flex items-center gap-2">
                    <i class="bi bi-card-list text-xl text-gray-700"></i>
                    <h6 class="font-bold text-gray-800">Riwayat Kartu Stok</h6>
                </div>
                <span class="bg-blue-600 text-white px-4 py-2 rounded-full font-semibold text-sm">
                    {{ count($kartuStok) }} transaksi
                </span>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Jenis</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">ID Transaksi</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Barang</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Masuk</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Keluar</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Stok</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Info</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($kartuStok as $index => $item)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-4 py-4 text-center">
                                    <span class="badge-circle bg-gray-300 text-gray-700 text-sm">
                                        {{ count($kartuStok) - $index }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-2">
                                        <i class="bi bi-calendar3 text-gray-400"></i>
                                        <div>
                                            <div class="font-medium text-gray-900">
                                                {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                <i class="bi bi-clock"></i>
                                                {{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    @if($item->jenis_transaksi == 'P')
                                        <span class="badge-circle bg-green-500 text-white">T</span>
                                    @elseif($item->jenis_transaksi == 'J')
                                        <span class="badge-circle bg-red-500 text-white">J</span>
                                    @else
                                        <span class="badge-circle bg-gray-500 text-white">S</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="bg-blue-600 text-white px-3 py-1 rounded-lg text-sm font-semibold">
                                        #{{ $item->idtransaksi }}
                                    </span>
                                </td>
                                <td class="px-4 py-4">
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $item->nama_barang }}</div>
                                        <div class="text-sm text-gray-500">Makanan | {{ $item->satuan }}</div>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    @if($item->masuk > 0)
                                        <span class="badge-circle bg-green-500 text-white">
                                            +{{ $item->masuk }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-center">
                                    @if($item->keluar > 0)
                                        <span class="badge-circle bg-red-500 text-white">
                                            -{{ $item->keluar }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="bg-blue-600 text-white px-3 py-2 rounded-lg font-semibold">
                                        {{ $item->stok }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <button onclick="showDetail({{ $item->idkartu_stok }})"
                                            class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-2 rounded-lg text-sm font-medium transition duration-150">
                                        {{ $item->jenis_transaksi == 'P' ? 'Penerimaan' : 'Penjualan' }} #{{ $item->idtransaksi }}
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-4 py-12 text-center">
                                    <i class="bi bi-inbox text-6xl text-gray-300 block mb-4"></i>
                                    <p class="text-gray-500">Tidak ada data transaksi</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Footer Legend -->
            <div class="flex flex-wrap gap-6 p-4 border-t border-gray-200 bg-gray-50">
                <div class="flex items-center gap-2">
                    <span class="badge-circle bg-green-500 text-white text-xs">T</span>
                    <span class="text-sm text-gray-600">Terima: Stok masuk dari penerimaan</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="badge-circle bg-red-500 text-white text-xs">J</span>
                    <span class="text-sm text-gray-600">Jual: Stok keluar untuk penjualan</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="badge-circle bg-blue-600 text-white text-xs">S</span>
                    <span class="text-sm text-gray-600">Stok: Sisa stok setelah transaksi</span>
                </div>
            </div>
        </div>
    @else
        <!-- Summary All Items -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="flex justify-between items-center p-4 border-b border-gray-200 bg-gray-50">
                <div class="flex items-center gap-2">
                    <i class="bi bi-box-seam text-xl text-gray-700"></i>
                    <h5 class="font-bold text-gray-800">Ringkasan Stok Semua Barang</h5>
                </div>
                <span class="bg-blue-600 text-white px-4 py-2 rounded-full font-semibold text-sm">
                    {{ count($summary) }} barang
                </span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">No</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama Barang</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Satuan</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Total Masuk</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Total Keluar</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Stok Akhir</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Transaksi</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($summary as $index => $item)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-4 py-4 text-center text-gray-700">{{ $index + 1 }}</td>
                                <td class="px-4 py-4 font-medium text-gray-900">{{ $item->nama_barang }}</td>
                                <td class="px-4 py-4 text-gray-600">{{ $item->satuan }}</td>
                                <td class="px-4 py-4 text-center">
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-lg text-sm font-semibold">
                                        +{{ $item->total_masuk }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-lg text-sm font-semibold">
                                        -{{ $item->total_keluar }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="px-3 py-1 rounded-lg text-sm font-semibold {{ $item->stok_akhir <= 0 ? 'bg-red-600 text-white' : 'bg-blue-600 text-white' }}">
                                        {{ $item->stok_akhir }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <span class="bg-cyan-100 text-cyan-700 px-3 py-1 rounded-lg text-sm font-semibold">
                                        {{ $item->jumlah_transaksi }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-center">
                                    <a href="{{ route('kartustok.index', ['idbarang' => $item->idbarang]) }}" 
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-2 transition duration-150">
                                        <i class="bi bi-eye"></i> Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-12 text-center">
                                    <i class="bi bi-inbox text-6xl text-gray-300 block mb-4"></i>
                                    <p class="text-gray-500">Belum ada data stok</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<!-- Modal Detail -->
<div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center p-6 border-b border-gray-200">
            <h5 class="text-xl font-bold text-gray-800">Detail Transaksi Kartu Stok</h5>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <i class="bi bi-x-lg text-2xl"></i>
            </button>
        </div>
        <div id="detailContent" class="p-6">
            <div class="flex justify-center items-center py-12">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
            </div>
        </div>
        <div class="flex justify-end gap-2 p-6 border-t border-gray-200">
            <button onclick="closeModal()" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2 rounded-lg font-medium transition duration-150">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
function filterByBarang(idbarang) {
    if (idbarang) {
        window.location.href = "{{ route('kartustok.index') }}?idbarang=" + idbarang;
    } else {
        window.location.href = "{{ route('kartustok.index') }}";
    }
}

function showDetail(idkartu_stok) {
    document.getElementById('detailModal').classList.remove('hidden');
    
    fetch(`{{ url('/transaksi/kartustok/detail') }}/${idkartu_stok}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const item = data.data;
                let jenisTransaksi = '';
                let badgeColor = '';
                
                if (item.jenis_transaksi === 'P') {
                    jenisTransaksi = 'Penerimaan';
                    badgeColor = 'green';
                } else if (item.jenis_transaksi === 'J') {
                    jenisTransaksi = 'Penjualan';
                    badgeColor = 'red';
                } else {
                    jenisTransaksi = 'Lainnya';
                    badgeColor = 'gray';
                }
                
                const tanggal = new Date(item.created_at).toLocaleString('id-ID', {
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
                
                document.getElementById('detailContent').innerHTML = `
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="text-xs text-gray-500 uppercase">ID Kartu Stok</label>
                            <p class="font-bold text-gray-800">#${item.idkartu_stok}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Tanggal Transaksi</label>
                            <p class="font-bold text-gray-800">${tanggal}</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Jenis Transaksi</label>
                            <p><span class="bg-${badgeColor}-600 text-white px-3 py-1 rounded-lg text-sm font-semibold">${jenisTransaksi}</span></p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 uppercase">ID Transaksi</label>
                            <p class="font-bold text-gray-800">#${item.idtransaksi}</p>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="mb-4">
                        <label class="text-xs text-gray-500 uppercase">Nama Barang</label>
                        <p class="font-bold text-gray-800">${item.nama_barang}</p>
                    </div>
                    
                    <div class="grid grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Stok Masuk</label>
                            <p class="text-2xl font-bold text-green-600">+${item.masuk} ${item.satuan}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Stok Keluar</label>
                            <p class="text-2xl font-bold text-red-600">-${item.keluar} ${item.satuan}</p>
                        </div>
                        <div>
                            <label class="text-xs text-gray-500 uppercase">Stok Akhir</label>
                            <p class="text-2xl font-bold text-blue-600">${item.stok} ${item.satuan}</p>
                        </div>
                    </div>
                    
                    ${item.user_transaksi ? `
                    <hr class="my-4">
                    <div>
                        <label class="text-xs text-gray-500 uppercase">Diproses Oleh</label>
                        <p class="font-bold text-gray-800">${item.user_transaksi}</p>
                    </div>
                    ` : ''}
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('detailContent').innerHTML = `
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <i class="bi bi-exclamation-triangle"></i> Gagal memuat detail transaksi
                </div>
            `;
        });
}

function closeModal() {
    document.getElementById('detailModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('detailModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});
</script>

</body>
</html>