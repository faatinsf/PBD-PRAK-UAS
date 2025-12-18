<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($margin) ? 'Edit Margin' : 'Tambah Margin' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">{{ isset($margin) ? 'Edit Margin' : 'Tambah Margin' }}</h1>
        <p class="text-gray-600 mt-1">Master Data / Margin / {{ isset($margin) ? 'Edit' : 'Tambah' }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 bg-blue-600"><h2 class="text-xl font-bold text-white">Form {{ isset($margin) ? 'Edit' : 'Tambah' }} Margin</h2></div>
                <div class="p-6">
                    <form method="POST" action="{{ isset($margin) ? route('marginpenjualan.update', $margin->idmargin_penjualan) : route('marginpenjualan.store') }}">
                        @csrf
                        @if(isset($margin)) @method('PUT') @endif
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Persentase Margin (%) <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <input type="number" name="persen" step="0.01" value="{{ isset($margin) ? $margin->persen : old('persen') }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('persen') border-red-500 @enderror" 
                                       placeholder="5.5" min="0" max="100" required>
                                <span class="absolute right-4 top-3 text-gray-500 font-bold">%</span>
                            </div>
                            @error('persen')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                            <small class="text-gray-600">Masukkan angka 0-100</small>
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                            <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                                <option value="1" {{ isset($margin) && $margin->status == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ isset($margin) && $margin->status == 0 ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                        
                        <hr class="my-6">
                        <div class="flex justify-between">
                            <a href="{{ route('marginpenjualan.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold">← Kembali</a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold">{{ isset($margin) ? 'Update' : 'Simpan' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 bg-blue-100"><h3 class="text-lg font-bold text-gray-800">Contoh Perhitungan</h3></div>
                <div class="p-6 text-sm text-gray-600 space-y-2">
                    <p><strong>Harga Modal:</strong> Rp 10.000</p>
                    <p><strong>Margin:</strong> 10%</p>
                    <p><strong>Harga Jual:</strong> Rp 11.000</p>
                    <p class="pt-3 border-t mt-3">Margin digunakan untuk menghitung harga jual dari harga modal.</p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>