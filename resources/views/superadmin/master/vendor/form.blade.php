<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($vendor) ? 'Edit Vendor' : 'Tambah Vendor' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">{{ isset($vendor) ? 'Edit Vendor' : 'Tambah Vendor' }}</h1>
        <p class="text-gray-600 mt-1">Master Data / Vendor / {{ isset($vendor) ? 'Edit' : 'Tambah' }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200 bg-blue-600">
                    <h2 class="text-xl font-bold text-white">{{ isset($vendor) ? 'Form Edit Vendor' : 'Form Tambah Vendor' }}</h2>
                </div>
                
                <div class="p-6">
                    <form method="POST" action="{{ isset($vendor) ? route('vendor.update', $vendor->idvendor) : route('vendor.store') }}">
                        @csrf
                        @if(isset($vendor))
                            @method('PUT')
                        @endif
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Nama Vendor <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="nama_vendor" 
                                   value="{{ isset($vendor) ? $vendor->nama_vendor : old('nama_vendor') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nama_vendor') border-red-500 @enderror" 
                                   placeholder="Masukkan nama vendor"
                                   maxlength="100"
                                   required>
                            @error('nama_vendor')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Badan Hukum <span class="text-red-500">*</span>
                            </label>
                            <select name="badan_hukum" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('badan_hukum') border-red-500 @enderror" required>
                                <option value="">-- Pilih Badan Hukum --</option>
                                <option value="P" {{ isset($vendor) && $vendor->badan_hukum == 'P' ? 'selected' : '' }}>P - PT (Perseroan Terbatas)</option>
                                <option value="C" {{ isset($vendor) && $vendor->badan_hukum == 'C' ? 'selected' : '' }}>C - CV (Comanditer Venootschap)</option>
                                <option value="U" {{ isset($vendor) && $vendor->badan_hukum == 'U' ? 'selected' : '' }}>U - UD (Usaha Dagang)</option>
                            </select>
                            @error('badan_hukum')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('status') border-red-500 @enderror" required>
                                <option value="1" {{ isset($vendor) && $vendor->status == '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ isset($vendor) && $vendor->status == '0' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                            @error('status')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <hr class="my-6">
                        
                        <div class="flex justify-between">
                            <a href="{{ route('vendor.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold transition duration-200">
                                ← Kembali
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition duration-200">
                                {{ isset($vendor) ? 'Update' : 'Simpan' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200 bg-blue-100">
                    <h3 class="text-lg font-bold text-gray-800">Informasi Badan Hukum</h3>
                </div>
                <div class="p-6">
                    <div class="text-sm text-gray-600 space-y-3">
                        <ul class="list-disc list-inside space-y-1">
                            <li><strong>PT</strong> - Perseroan Terbatas</li>
                            <li><strong>CV</strong> - Comanditer Venootschap</li>
                            <li><strong>UD</strong> - Usaha Dagang</li>
                        </ul>
                        <p class="mt-4 pt-4 border-t border-gray-200">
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