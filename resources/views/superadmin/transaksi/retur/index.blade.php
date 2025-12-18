<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Retur</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Retur Barang</h1>
            <p class="text-gray-600 mt-1">Kelola retur barang ke vendor</p>
        </div>
        <a href="{{ route('retur.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold shadow-md">
            + Buat Retur
        </a>
    </div>
   <a href="{{ route('superadmin.dashboard') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition duration-200 shadow-md">
        🔙 Back to Dashboard
    </a>
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow">
            <div class="flex items-center">
                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow">
            <div class="flex items-center">
                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">Data Retur Barang</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">No</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">ID</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Nama Barang</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Jumlah</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Alasan</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">Dibuat Oleh</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($data as $index => $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm">{{ $index + 1 }}</td>
                        <td class="px-6 py-4"><span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-200 text-red-800">RTR-{{ str_pad($item->idretur, 4, '0', STR_PAD_LEFT) }}</span></td>
                        <td class="px-6 py-4 text-sm">{{ date('d/m/Y H:i', strtotime($item->created_at)) }}</td>
                        <td class="px-6 py-4 font-semibold">{{ $item->nama_barang }}</td>
                        <td class="px-6 py-4 text-center font-bold text-red-600">{{ $item->jumlah }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $item->alasan }}</td>
                        <td class="px-6 py-4 text-sm">{{ $item->dibuat_oleh }}</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('retur.show', $item->idretur) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg text-sm font-semibold">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">Tidak ada data retur</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
setTimeout(() => { document.querySelectorAll('[class*="border-l-4"]').forEach(a => a.style.display = 'none'); }, 5000);
</script>

</body>
</html>