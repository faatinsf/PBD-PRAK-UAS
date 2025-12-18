---

## 📁 SATUAN FORM
**File:** `resources/views/superadmin/master/satuan/form.blade.php`

```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($satuan) ? 'Edit Satuan' : 'Tambah Satuan' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">{{ isset($satuan) ? 'Edit Satuan' : 'Tambah Satuan' }}</h1>
        <p class="text-gray-600 mt-1">Master Data / Satuan / {{ isset($satuan) ? 'Edit' : 'Tambah' }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 bg-blue-600">
                    <h2 class="text-xl font-bold text-white">{{ isset($satuan) ? 'Form Edit Satuan' : 'Form Tambah Satuan' }}</h2>
                </div>
                <div class="p-6">
                    <form method="POST" action="{{ isset($satuan) ? route('satuan.update', $satuan->idsatuan) : route('satuan.store') }}">
                        @csrf
                        @if(isset($satuan)) @method('PUT') @endif
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Nama Satuan <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_satuan" value="{{ isset($satuan) ? $satuan->nama_satuan : old('nama_satuan') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('nama_satuan') border-red-500 @enderror" 
                                   placeholder="Contoh: Pcs, Box, Kg" maxlength="45" required>
                            @error('nama_satuan')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                        </div>
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Status <span class="text-red-500">*</span></label>
                            <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" required>
                                <option value="1" {{ isset($satuan) && $satuan->status == 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ isset($satuan) && $satuan->status == 0 ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                        
                        <hr class="my-6">
                        <div class="flex justify-between">
                            <a href="{{ route('satuan.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold">← Kembali</a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold">{{ isset($satuan) ? 'Update' : 'Simpan' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 bg-blue-100"><h3 class="text-lg font-bold text-gray-800">Contoh Satuan</h3></div>
                <div class="p-6 text-sm text-gray-600">
                    <ul class="list-disc list-inside space-y-1">
                        <li>Pcs (Pieces)</li>
                        <li>Box (Kotak)</li>
                        <li>Kg (Kilogram)</li>
                        <li>Liter</li>
                        <li>Pack</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
```

---

Karena keterbatasan panjang response, saya akan lanjutkan dengan **Margin Penjualan, User, dan Role** di artifact terpisah.