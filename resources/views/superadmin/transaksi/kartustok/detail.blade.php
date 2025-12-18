

<!-- ========================================
     FILE: kartustok/detail.blade.php
     ======================================== -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Kartu Stok</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Detail Kartu Stok</h1>
            <p class="text-gray-600 mt-1">Informasi lengkap kartu stok barang</p>
        </div>
        <a href="{{ route('kartustok.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md">
            ← Kembali
        </a>
    </div>

    @if($kartuStok)
    <!-- Detail Kartu Stok -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="px-6 py-4 border-b bg-gradient-to-r from-indigo-600 to-indigo-700">
            <h2 class="text-xl font-bold text-white">Informasi Kartu Stok</h2>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kolom Kiri -->
                <div class="space-y-4">
                    <div class="flex border-b pb-3">
                        <span class="text-gray-600 font-semibold w-48">ID Kartu Stok</span>
                        <span class="text-gray-900">: <span class="px-3 py-1 text-xs font-semibold rounded-full bg-indigo-200 text-indigo-800">KS-{{ str_pad($kartuStok->idkartu_stok, 4, '0', STR_PAD_LEFT) }}</span></span>
                    </div>
                    <div class="flex border-b pb-3">
                        <span class="text-gray-600 font-semibold w-48">Nama Barang</span>
                        <span class="text-gray-900">: <strong>{{ $kartuStok->nama_barang }}</strong></span>
                    </div>
                    <div class="flex border-b pb-3">
                        <span class="text-gray-600 font-semibold w-48">Jenis Transaksi</span>
                        <span class="text-gray-900">: 
                            @if($kartuStok->jenis_transaksi == 'P')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-200 text-blue-800">Penerimaan</span>
                            @elseif($kartuStok->jenis_transaksi == 'J')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-200 text-yellow-800">Penjualan</span>
                            @elseif($kartuStok->jenis_transaksi == 'R')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-200 text-red-800">Retur</span>
                            @endif
                        </span>
                    </div>
                    <div class="flex border-b pb-3">
                        <span class="text-gray-600 font-semibold w-48">ID Transaksi</span>
                        <span class="text-gray-900">: {{ $kartuStok->idtransaksi }}</span>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="space-y-4">
                    <div class="flex border-b pb-3">
                        <span class="text-gray-600 font-semibold w-48">Tanggal Transaksi</span>
                        <span class="text-gray-900">: {{ date('d F Y H:i:s', strtotime($kartuStok->created_at)) }}</span>
                    </div>
                    <div class="flex border-b pb-3">
                        <span class="text-gray-600 font-semibold w-48">Jumlah Masuk</span>
                        <span class="text-gray-900">: <span class="font-bold text-green-600 text-lg">{{ number_format($kartuStok->masuk) }}</span></span>
                    </div>
                    <div class="flex border-b pb-3">
                        <span class="text-gray-600 font-semibold w-48">Jumlah Keluar</span>
                        <span class="text-gray-900">: <span class="font-bold text-red-600 text-lg">{{ number_format($kartuStok->keluar) }}</span></span>
                    </div>
                    <div class="flex border-b pb-3">
                        <span class="text-gray-600 font-semibold w-48">Stok Setelah Transaksi</span>
                        <span class="text-gray-900">: <span class="font-bold text-blue-600 text-xl">{{ number_format($kartuStok->stok) }}</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Transaksi -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gradient-to-r from-green-600 to-green-700">
            <h2 class="text-xl font-bold text-white">Riwayat Transaksi Barang Ini</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">No</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Jenis</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">ID Transaksi</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Masuk</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Keluar</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($riwayat as $index => $rw)
                    <tr class="{{ $rw->idkartu_stok == $kartuStok->idkartu_stok ? 'bg-yellow-50 border-l-4 border-yellow-500' : 'hover:bg-gray-50' }}">
                        <td class="px-6 py-4 text-sm">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm">{{ date('d/m/Y H:i', strtotime