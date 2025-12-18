<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pengadaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Detail Pengadaan</h1>
        <p class="text-gray-600 mt-1">Transaksi / Pengadaan / Detail</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Info Card -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-bold mb-4 border-b pb-2">Informasi Pengadaan</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">ID Pengadaan:</span>
                        <span class="font-bold">{{ $pengadaan->idpengadaan }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tanggal:</span>
                        <span class="font-semibold">{{ date('d/m/Y H:i', strtotime($pengadaan->timestamp)) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span>
                            @if($pengadaan->status == 'P')
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                            @else
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Approved</span>
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Dibuat Oleh:</span>
                        <span class="font-semibold">{{ $user->username }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-bold mb-4 border-b pb-2">Vendor</h3>
                <div class="space-y-2 text-sm">
                    <p class="font-bold text-lg">{{ $vendor->nama_vendor }}</p>
                    <p class="text-gray-600">
                        @if($vendor->badan_hukum == 'P')
                            PT (Perseroan Terbatas)
                        @elseif($vendor->badan_hukum == 'C')
                            CV (Comanditer Venootschap)
                        @else
                            UD (Usaha Dagang)
                        @endif
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold mb-4 border-b pb-2">Total Pembayaran</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span>Subtotal:</span>
                        <span class="font-semibold">Rp {{ number_format($pengadaan->subtotal_nilai, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>PPN (12%):</span>
                        <span class="font-semibold">Rp {{ number_format($pengadaan->ppn, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold border-t pt-3">
                        <span>Total:</span>
                        <span class="text-blue-600">Rp {{ number_format($pengadaan->total_nilai, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('pengadaan.index') }}" class="block w-full text-center bg-gray-500 hover:bg-gray-600 text-white px-4 py-3 rounded-lg font-semibold">
                    ← Kembali
                </a>
            </div>
        </div>

        <!-- Detail Items -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h3 class="text-xl font-bold">Detail Barang</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">No</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Nama Barang</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Satuan</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Jumlah</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase">Harga Satuan</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($details as $index => $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-semibold">{{ $item->nama_barang }}</td>
                                <td class="px-6 py-4 text-center text-sm">{{ $item->nama_satuan }}</td>
                                <td class="px-6 py-4 text-center font-semibold">{{ $item->jumlah }}</td>
                                <td class="px-6 py-4 text-right">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right font-bold">Rp {{ number_format($item->sub_total, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-right font-bold">Total Keseluruhan:</td>
                                <td class="px-6 py-4 text-right font-bold text-lg text-blue-600">
                                    Rp {{ number_format($pengadaan->total_nilai, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>