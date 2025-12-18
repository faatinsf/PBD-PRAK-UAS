
<!-- ========================================
     FILE: user/role-edit.blade.php
     ======================================== -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title ?? 'Edit Role' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">{{ $page_title ?? 'Form Edit Role' }}</h1>
            <p class="text-gray-600 mt-1">Update data role</p>
        </div>
        <a href="{{ route('role.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md">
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

    <div class="bg-white rounded-lg shadow-md overflow-hidden max-w-2xl mx-auto">
        <div class="px-6 py-4 border-b bg-gradient-to-r from-orange-600 to-orange-700">
            <h2 class="text-xl font-bold text-white">Formulir Edit Role</h2>
        </div>

        <form action="{{ route('role.update', $role->idrole) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Nama Role -->
                <div>
                    <label for="nama_role" class="block text-sm font-semibold text-gray-700 mb-2">
                        Nama Role <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="nama_role" id="nama_role" required
                           value="{{ old('nama_role', $role->nama_role) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent @error('nama_role') border-red-500 @enderror"
                           placeholder="Contoh: Admin Gudang, Kasir, dll">
                    @error('nama_role')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-gray-500 mt-1">Nama role harus unik dan minimal 3 karakter</p>
                </div>
            </div>

            <div class="flex justify-between items-center mt-8 pt-6 border-t">
                <a href="{{ route('role.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md">
                    Batal
                </a>
                <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white px-8 py-3 rounded-lg font-semibold shadow-md">
                    Update Role
                </button>
            </div>
        </form>
    </div>
</div>

<script>
setTimeout(() => { 
    document.querySelectorAll('[class*="border-l-4"]').forEach(a => a.style.display = 'none'); 
}, 5000);
</script>

</body>
</html>