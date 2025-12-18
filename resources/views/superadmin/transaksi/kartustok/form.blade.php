
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Kartu Stok</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Form Input Kartu Stok</h1>
            <p class="text-gray-600 mt-1">Input data kartu stok manual</p>
        </div>
        <a href="{{ route('kartustok.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md">
            ← Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow">
            <div class="flex items-center mb-2">
                <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <span class="font-medium">Terdapat kesalahan input:</span>
            </div>
            <ul class="list-disc list-inside ml-9">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-md overflow-hidden max-w-4xl mx-auto">
        <div class="px-6 py-4 border-b bg-gradient-to-r from-blue-600 to-blue-700">
            <h2 class="text-xl font-bold text-white">Formulir Input Kartu Stok</h2>
        </div>

        <form action="{{ route('kartustok.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Barang -->
                <div>
                    <label for="idbarang" class="block text-sm font-semibold text-gray-700 mb-2">
                        Barang <span class="text-red-600">*</span>
                    </label>
                    <select name="idbarang" id="idbarang" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('idbarang') border-red-500 @enderror">
                        <option value="">-- Pilih Barang --</option>
                        @foreach($allBarang as $item)
                            <option value="{{ $item->idbarang }}" {{ old('idbarang') == $item->idbarang ? 'selected' : '' }}>
                                {{ $item->nama_barang }} ({{ $item->nama_satuan }})
                            </option>
                        @endforeach
                    </select>
                    @error('idbarang')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jenis Transaksi -->
                <div>
                    <label for="jenis_transaksi" class="block text-sm font-semibold text-gray-700 mb-2">
                        Jenis Transaksi <span class="text-red-600">*</span>
                    </label>
                    <select name="jenis_transaksi" id="jenis_transaksi" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('jenis_transaksi') border-red-500 @enderror">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="P" {{ old('jenis_transaksi') == 'P' ? 'selected' : '' }}>Penerimaan (Masuk)</option>
                        <option value="J" {{ old('jenis_transaksi') == 'J' ? 'selected' : '' }}>Penjualan (Keluar)</option>
                        <option value="R" {{ old('jenis_transaksi') == 'R' ? 'selected' : '' }}>Retur (Keluar)</option>
                    </select>
                    @error('jenis_transaksi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ID Transaksi -->
                <div>
                    <label for="idtransaksi" class="block text-sm font-semibold text-gray-700 mb-2">
                        ID Transaksi <span class="text-red-600">*</span>
                    </label>
                    <input type="number" name="idtransaksi" id="idtransaksi" required
                           value="{{ old('idtransaksi') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('idtransaksi') border-red-500 @enderror"
                           placeholder="Masukkan ID transaksi">
                    @error('idtransaksi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah Masuk -->
                <div>
                    <label for="masuk" class="block text-sm font-semibold text-gray-700 mb-2">
                        Jumlah Masuk
                    </label>
                    <input type="number" name="masuk" id="masuk" min="0"
                           value="{{ old('masuk', 0) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('masuk') border-red-500 @enderror"
                           placeholder="0">
                    @error('masuk')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jumlah Keluar -->
                <div>
                    <label for="keluar" class="block text-sm font-semibold text-gray-700 mb-2">
                        Jumlah Keluar
                    </label>
                    <input type="number" name="keluar" id="keluar" min="0"
                           value="{{ old('keluar', 0) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('keluar') border-red-500 @enderror"
                           placeholder="0">
                    @error('keluar')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Stok -->
                <div>
                    <label for="stok" class="block text-sm font-semibold text-gray-700 mb-2">
                        Stok Saat Ini <span class="text-red-600">*</span>
                    </label>
                    <input type="number" name="stok" id="stok" required
                           value="{{ old('stok') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('stok') border-red-500 @enderror"
                           placeholder="Stok setelah transaksi">
                    @error('stok')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Stok setelah transaksi ini dilakukan</p>
                </div>
            </div>

            <div class="flex justify-between items-center mt-8 pt-6 border-t">
                <a href="{{ route('kartustok.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold shadow-md">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<script>
setTimeout(() => { document.querySelectorAll('[class*="border-l-4"]').forEach(a => a.style.display = 'none'); }, 5000);
</script>

</body>
</html>


