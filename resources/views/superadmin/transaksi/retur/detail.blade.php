<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Retur</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Detail Retur Barang</h1>
        <p class="text-gray-600 mt-1">Transaksi / Retur / Detail</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-bold mb-4 border-b pb-2">Informasi Retur</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">ID Retur:</span>
                        <span class="font-bold">RTR-{{ str_pad($retur->idretur, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tanggal:</span>
                        <span class="font-semibold">{{ date('d/m/Y H:i', strtotime($retur->created_at)) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Dibuat Oleh:</span>
                        <span class="font-semibold">{{ $user->username }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-bold mb-4 border-b pb-2">Penerimaan Terkait</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">ID Penerimaan:</span>
                        <span class="font-bold">RCV-{{ str_pad($penerimaan->idpenerimaan, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">ID Pengadaan:</span>
                        <span class="font-bold">PO-{{ str_pad($penerimaan->idpengadaan, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Vendor:</span>
                        <span class="font-semibold">{{ $penerimaan->nama_vendor }}</span>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('penerimaan.show', $penerimaan->idpenerimaan) }}" class="text-blue-600 hover:text-blue-700 font-semibold text-sm">
                            Lihat Penerimaan →
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('retur.index') }}" class="block w-full text-center bg-gray-500 hover:bg-gray-600 text-white px-4 py-3 rounded-lg font-semibold">
                    ← Kembali
                </a>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h3 class="text-xl font-bold">Barang yang Diretur</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">No</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Nama Barang</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Satuan</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Diterima</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Diretur</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Alasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($details as $index => $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-semibold">{{ $item->nama_barang }}</td>
                                <td class="px-6 py-4 text-center text-sm">{{ $item->nama_satuan }}</td>
                                <td class="px-6 py-4 text-center text-gray-600">{{ $item->jumlah_terima }}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full font-bold">{{ $item->jumlah }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-sm text-gray-700">{{ $item->alasan }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-red-50 border-l-4 border-red-500 p-4 mt-6 rounded-lg">
                <div class="flex items-center">
                    <svg class="w-6 h-6 text-red-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="font-semibold text-red-800">Stok Sudah Dikurangi</p>
                        <p class="text-sm text-red-700">Barang yang diretur sudah otomatis dikurangkan dari kartu stok.</p>
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <p class="text-gray-600 text-sm">Total Item Diretur</p>
                    <p class="text-2xl font-bold text-red-600">{{ count($details) }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <p class="text-gray-600 text-sm">Total Jumlah</p>
                    <p class="text-2xl font-bold text-red-600">{{ array_sum(array_column($details->toArray(), 'jumlah')) }}</p>
                </div>
                <div class="bg-white rounded-lg shadow p-4 text-center">
                    <p class="text-gray-600 text-sm">Status</p>
                    <p class="text-lg font-bold">
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm">Processed</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>