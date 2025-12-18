<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penerimaan #{{ $penerimaan->idpenerimaan }} - Inventory System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <!-- Breadcrumb - No Print -->
    <div class="text-sm text-gray-600 mb-4 no-print">
        <a href="{{ route('superadmin.dashboard') }}" class="hover:text-blue-600">Transaksi</a> / 
        <a href="{{ route('penerimaan.index') }}" class="hover:text-blue-600">Penerimaan</a> / 
        <span class="text-gray-900 font-semibold">Detail #{{ $penerimaan->idpenerimaan }}</span>
    </div>

    <!-- Header - No Print -->
    <div class="flex justify-between items-center mb-6 no-print">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Detail Penerimaan</h1>
            <p class="text-gray-600 mt-1">Informasi lengkap penerimaan barang</p>
        </div>
        <div class="flex gap-3">
            <button onclick="window.print()" 
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold shadow-md transition duration-200 flex items-center gap-2">
                <i class="bi bi-printer"></i> Cetak
            </button>
            <a href="{{ route('penerimaan.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-semibold shadow-md transition duration-200 flex items-center gap-2">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Header untuk Print -->
            <div class="bg-white rounded-lg shadow-md p-6 print:shadow-none">
                <div class="text-center mb-6 hidden print:block">
                    <h1 class="text-2xl font-bold text-gray-800 mb-2">BUKTI PENERIMAAN BARANG</h1>
                    <p class="text-gray-600">Inventory Management System</p>
                    <hr class="my-4 border-gray-300">
                </div>

                <!-- Info Penerimaan -->
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="bi bi-info-circle text-blue-600"></i>
                    Informasi Penerimaan
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-sm text-gray-600 font-semibold">ID Penerimaan</label>
                        <p class="text-lg font-bold text-blue-600">#{{ $penerimaan->idpenerimaan }}</p>
                    </div>
                    
                    <div>
                        <label class="text-sm text-gray-600 font-semibold">ID Pengadaan</label>
                        <p class="text-lg font-bold text-gray-800">#{{ $penerimaan->idpengadaan }}</p>
                    </div>
                    
                    <div>
                        <label class="text-sm text-gray-600 font-semibold">Tanggal Penerimaan</label>
                        <p class="text-lg font-bold text-gray-800">
                            <i class="bi bi-calendar3 text-gray-400"></i>
                            {{ \Carbon\Carbon::parse($penerimaan->created_at)->format('d F Y') }}
                        </p>
                        <p class="text-sm text-gray-600">
                            <i class="bi bi-clock text-gray-400"></i>
                            {{ \Carbon\Carbon::parse($penerimaan->created_at)->format('H:i') }} WIB
                        </p>
                    </div>
                    
                    <div>
                        <label class="text-sm text-gray-600 font-semibold">Vendor Supplier</label>
                        <p class="text-lg font-bold text-gray-800">{{ $penerimaan->nama_vendor }}</p>
                        <p class="text-sm text-gray-600">
                            @if($penerimaan->badan_hukum == 'P')
                                PT (Perseroan Terbatas)
                            @elseif($penerimaan->badan_hukum == 'C')
                                CV (Commanditaire Vennootschap)
                            @else
                                UD (Usaha Dagang)
                            @endif
                        </p>
                    </div>
                    
                    <div>
                        <label class="text-sm text-gray-600 font-semibold">Diterima Oleh</label>
                        <p class="text-lg font-bold text-gray-800">
                            <i class="bi bi-person-circle text-gray-400"></i>
                            {{ $penerimaan->diterima_oleh }}
                        </p>
                    </div>
                    
                    <div>
                        <label class="text-sm text-gray-600 font-semibold">Status</label>
                        <p>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold inline-flex items-center gap-1">
                                <i class="bi bi-check-circle-fill"></i> 
                                {{ $penerimaan->status == 'A' ? 'Selesai' : 'Pending' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Detail Barang -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden print:shadow-none">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                        <i class="bi bi-box-seam text-blue-600"></i>
                        Detail Barang Diterima
                    </h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama Barang</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Satuan</th>
                                <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Jumlah</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Harga Satuan</th>
                                <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @php
                                $totalQty = 0;
                            @endphp
                            @foreach($detail as $index => $item)
                                @php
                                    $totalQty += $item->jumlah_terima;
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 text-gray-700 font-medium">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">{{ $item->nama_barang }}</div>
                                        <div class="text-xs text-gray-500">
                                            Jenis: {{ $item->jenis }}
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                                            {{ $item->nama_satuan }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="font-bold text-gray-900 text-lg">{{ $item->jumlah_terima }}</span>
                                    </td>
                                    <td class="px-6 py-4 text-right text-gray-900">
                                        Rp {{ number_format($item->harga_satuan_terima, 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-right font-bold text-gray-900">
                                        Rp {{ number_format($item->sub_total_terima, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                            
                            <!-- Total Row -->
                            <tr class="bg-gray-50 font-bold">
                                <td colspan="3" class="px-6 py-4 text-right text-gray-700">TOTAL:</td>
                                <td class="px-6 py-4 text-center text-blue-600 text-lg">{{ $totalQty }}</td>
                                <td colspan="2" class="px-6 py-4"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Ringkasan Pembayaran -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-lg shadow-md p-6 border-2 border-blue-200 print:border print:border-gray-300">
                <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="bi bi-calculator text-blue-600"></i>
                    Ringkasan Pembayaran
                </h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between text-gray-700">
                        <span class="font-semibold">Jumlah Item:</span>
                        <span class="font-bold text-blue-600">{{ count($detail) }} item</span>
                    </div>
                    
                    <div class="flex justify-between text-gray-700">
                        <span class="font-semibold">Total Barang:</span>
                        <span class="font-bold">{{ collect($detail)->sum('jumlah_terima') }} unit</span>
                    </div>
                    
                    <hr class="border-gray-300">
                    
                    <div class="flex justify-between text-lg text-gray-700">
                        <span class="font-semibold">Subtotal:</span>
                        <span class="font-bold">Rp {{ number_format($penerimaan->subtotal_nilai, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="flex justify-between text-lg text-gray-700">
                        <span class="font-semibold">PPN (11%):</span>
                        <span class="font-bold">Rp {{ number_format($penerimaan->ppn, 0, ',', '.') }}</span>
                    </div>
                    
                    <hr class="border-gray-400 border-t-2">
                    
                    <div class="flex justify-between text-2xl font-bold text-blue-600">
                        <span>Grand Total:</span>
                        <span>Rp {{ number_format($penerimaan->total_nilai, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Timeline Status -->
            <div class="bg-white rounded-lg shadow-md p-6 no-print">
                <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="bi bi-clock-history text-blue-600"></i>
                    Timeline
                </h3>
                
                <div class="space-y-4">
                    <div class="flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                <i class="bi bi-check-circle-fill text-green-600"></i>
                            </div>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Penerimaan Selesai</p>
                            <p class="text-sm text-gray-600">
                                {{ \Carbon\Carbon::parse($penerimaan->created_at)->format('d M Y, H:i') }} WIB
                            </p>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ \Carbon\Carbon::parse($penerimaan->created_at)->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                <i class="bi bi-box-arrow-in-down-fill text-blue-600"></i>
                            </div>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Stok Bertambah</p>
                            <p class="text-sm text-gray-600">{{ count($detail) }} item telah ditambahkan ke stok</p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="flex-shrink-0">
                            <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                <i class="bi bi-card-checklist text-purple-600"></i>
                            </div>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-800">Kartu Stok Terupdate</p>
                            <p class="text-sm text-gray-600">Riwayat pergerakan telah tercatat</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Tambahan -->
            <div class="bg-yellow-50 border-2 border-yellow-200 rounded-lg p-4 no-print">
                <div class="flex gap-2">
                    <i class="bi bi-info-circle text-yellow-600 text-xl"></i>
                    <div>
                        <p class="font-semibold text-gray-800 mb-1">Informasi</p>
                        <p class="text-sm text-gray-600">
                            Dokumen ini merupakan bukti penerimaan barang yang sah dan dapat digunakan untuk keperluan administrasi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Print Footer -->
    <div class="hidden print:block mt-12 pt-6 border-t border-gray-300">
        <div class="grid grid-cols-3 gap-8 text-center">
            <div>
                <p class="text-sm text-gray-600 mb-12">Diterima Oleh,</p>
                <p class="font-bold text-gray-800 border-t border-gray-400 pt-2">{{ $penerimaan->diterima_oleh }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-600 mb-12">Mengetahui,</p>
                <p class="font-bold text-gray-800 border-t border-gray-400 pt-2">Manager</p>
            </div>
            <div>
                <p class="text-sm text-gray-600 mb-12">Vendor,</p>
                <p class="font-bold text-gray-800 border-t border-gray-400 pt-2">{{ $penerimaan->nama_vendor }}</p>
            </div>
        </div>
        <p class="text-center text-xs text-gray-500 mt-6">
            Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y, H:i') }} WIB
        </p>
    </div>
</div>

</body>
</html>