<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Penjualan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Detail Penjualan</h1>
            <p class="text-gray-600 mt-1">Transaksi / Penjualan / Detail</p>
        </div>
        <button onclick="window.print()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold shadow-md">
            🖨️ Cetak Struk
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="text-lg font-bold mb-4 border-b pb-2">Informasi Penjualan</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">ID Penjualan:</span>
                        <span class="font-bold">INV-{{ str_pad($penjualan->idpenjualan, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tanggal:</span>
                        <span class="font-semibold">{{ date('d/m/Y H:i', strtotime($penjualan->created_at)) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Kasir:</span>
                        <span class="font-semibold">{{ $user->username }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Margin:</span>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">{{ $margin->persen }}%</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold mb-4 border-b pb-2">Total Pembayaran</h3>
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span>Subtotal:</span>
                        <span class="font-semibold">Rp {{ number_format($penjualan->subtotal_nilai, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>PPN (12%):</span>
                        <span class="font-semibold">Rp {{ number_format($penjualan->ppn, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-xl font-bold border-t pt-3">
                        <span>Total Bayar:</span>
                        <span class="text-green-600">Rp {{ number_format($penjualan->total_nilai, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('penjualan.index') }}" class="block w-full text-center bg-gray-500 hover:bg-gray-600 text-white px-4 py-3 rounded-lg font-semibold">
                    ← Kembali
                </a>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b bg-gray-50">
                    <h3 class="text-xl font-bold">Barang yang Dijual</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-100 border-b">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">No</th>
                                <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Nama Barang</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Satuan</th>
                                <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Jumlah</th>
                                <th class="px-6 py-4 text-right text-xs font-bold text-gray-700 uppercase">Harga</th>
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
                                <td class="px-6 py-4 text-right font-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-right font-bold">Total:</td>
                                <td class="px-6 py-4 text-right font-bold text-lg text-green-600">
                                    Rp {{ number_format($penjualan->total_nilai, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- STRUK PENJUALAN (untuk print) -->
            <div class="hidden print:block mt-6">
                <div class="max-w-md mx-auto bg-white p-8 border-2 border-dashed border-gray-400">
                    <div class="text-center mb-6">
                        <h2 class="text-2xl font-bold">TOKO SERBA ADA</h2>
                        <p class="text-sm">Jl. Contoh No. 123</p>
                        <p class="text-sm">Telp: 0812-3456-7890</p>
                    </div>
                    <div class="border-t border-b border-dashed py-3 mb-3">
                        <p class="text-sm">No: INV-{{ str_pad($penjualan->idpenjualan, 4, '0', STR_PAD_LEFT) }}</p>
                        <p class="text-sm">Tanggal: {{ date('d/m/Y H:i', strtotime($penjualan->created_at)) }}</p>
                        <p class="text-sm">Kasir: {{ $user->username }}</p>
                    </div>
                    <table class="w-full text-sm mb-3">
                        @foreach($details as $item)
                        <tr>
                            <td colspan="3" class="py-1">{{ $item->nama_barang }}</td>
                        </tr>
                        <tr>
                            <td class="py-1">{{ $item->jumlah }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                            <td></td>
                            <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </table>
                    <div class="border-t border-dashed pt-3">
                        <div class="flex justify-between mb-1">
                            <span>Subtotal:</span>
                            <span>Rp {{ number_format($penjualan->subtotal_nilai, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between mb-1">
                            <span>PPN:</span>
                            <span>Rp {{ number_format($penjualan->ppn, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold border-t pt-2">
                            <span>TOTAL:</span>
                            <span>Rp {{ number_format($penjualan->total_nilai, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="text-center mt-6 text-sm">
                        <p>Terima kasih atas kunjungan Anda</p>
                        <p>Barang yang sudah dibeli tidak dapat ditukar</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .print\:block, .print\:block * {
        visibility: visible;
    }
    .print\:block {
        position: absolute;
        left: 0;
        top: 0;
    }
}
</style>

</body>
</html>