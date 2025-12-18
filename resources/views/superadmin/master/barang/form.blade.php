<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($barang) ? 'Edit Barang' : 'Tambah Barang' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">{{ isset($barang) ? 'Edit Barang' : 'Tambah Barang' }}</h1>
        <p class="text-gray-600 mt-1">Master Data / Barang / {{ isset($barang) ? 'Edit' : 'Tambah' }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200 bg-blue-600">
                    <h2 class="text-xl font-bold text-white">{{ isset($barang) ? 'Form Edit Barang' : 'Form Tambah Barang' }}</h2>
                </div>
                
                <div class="p-6">
                    <form method="POST" action="{{ isset($barang) ? route('barang.update', $barang->idbarang) : route('barang.store') }}">
                        @csrf
                        @if(isset($barang))
                            @method('PUT')
                        @endif
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Jenis Barang <span class="text-red-500">*</span>
                            </label>
                            <select name="jenis" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('jenis') border-red-500 @enderror" required>
                                <option value="">-- Pilih Jenis --</option>
                                <option value="A" {{ isset($barang) && $barang->jenis == 'A' ? 'selected' : '' }}>A - Barang Jenis A</option>
                                <option value="B" {{ isset($barang) && $barang->jenis == 'B' ? 'selected' : '' }}>B - Barang Jenis B</option>
                                <option value="C" {{ isset($barang) && $barang->jenis == 'C' ? 'selected' : '' }}>C - Barang Jenis C</option>
                                <option value="D" {{ isset($barang) && $barang->jenis == 'D' ? 'selected' : '' }}>D - Barang Jenis D</option>
                            </select>
                            @error('jenis')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Nama Barang <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="nama" 
                                   value="{{ isset($barang) ? $barang->nama : old('nama') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nama') border-red-500 @enderror" 
                                   placeholder="Masukkan nama barang"
                                   maxlength="45"
                                   required>
                            @error('nama')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Satuan <span class="text-red-500">*</span>
                            </label>
                            <select name="idsatuan" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('idsatuan') border-red-500 @enderror" required>
                                <option value="">-- Pilih Satuan --</option>
                                @foreach($satuan as $s)
                                    <option value="{{ $s->idsatuan }}" {{ isset($barang) && $barang->idsatuan == $s->idsatuan ? 'selected' : '' }}>
                                        {{ $s->nama_satuan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('idsatuan')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Harga <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-3 text-gray-500 font-semibold">Rp</span>
                                <input type="number" 
                                       name="harga" 
                                       value="{{ isset($barang) ? $barang->harga : old('harga') }}"
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('harga') border-red-500 @enderror" 
                                       placeholder="0"
                                       min="0"
                                       required>
                            </div>
                            @error('harga')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('status') border-red-500 @enderror" required>
                                <option value="1" {{ isset($barang) && $barang->status == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ isset($barang) && $barang->status == 0 ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <hr class="my-6">
                        
                        <div class="flex justify-between">
                            <a href="{{ route('barang.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold transition duration-200">
                                ← Kembali
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition duration-200">
                                {{ isset($barang) ? 'Update' : 'Simpan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200 bg-blue-100">
                    <h3 class="text-lg font-bold text-gray-800">Informasi</h3>
                </div>
                <div class="p-6">
                    <div class="text-sm text-gray-600 space-y-3">
                        <p class="font-semibold text-gray-800">Jenis Barang:</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li><strong>A</strong> - Kategori A</li>
                            <li><strong>B</strong> - Kategori B</li>
                            <li><strong>C</strong> - Kategori C</li>
                            <li><strong>D</strong> - Kategori D</li>
                        </ul>
                        <p class="mt-4 pt-4 border-t border-gray-200">
                            <strong>Catatan:</strong><br>
                            Field dengan tanda <span class="text-red-500">*</span> wajib diisi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>