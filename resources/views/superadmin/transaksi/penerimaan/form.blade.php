<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Penerimaan - Inventory System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 text-gray-900">

<div class="min-h-screen p-6">
   

    <!-- Breadcrumb -->
    <div class="text-sm text-gray-600 mb-4">
        <a href="{{ route('superadmin.dashboard') }}" class="hover:text-blue-600">Transaksi</a> / 
        <a href="{{ route('penerimaan.index') }}" class="hover:text-blue-600">Penerimaan</a> / 
        <span class="text-gray-900 font-semibold">Buat</span>
    </div>

    <form action="{{ route('penerimaan.store') }}" method="POST" id="penerimaanForm">
        @csrf
        <input type="hidden" name="idvendor" id="hiddenVendor">
        <input type="hidden" name="idpengadaan" id="hiddenPengadaan">
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content - Left Side -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Pilih Pengadaan -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">
                        <i class="bi bi-file-earmark-text text-blue-600"></i> Pilih Pengadaan
                    </h2>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Pengadaan yang Sudah Disetujui <span class="text-red-500">*</span>
                        </label>
                        <select id="pengadaanSelect" 
                                name="pengadaan_id"
                                required
                                onchange="loadPengadaanDetail()"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">-- Pilih Pengadaan --</option>
                            @foreach($pengadaan as $po)
                                <option value="{{ $po->idpengadaan }}" 
                                        data-vendor="{{ $po->nama_vendor }}"
                                        data-idvendor="{{ $po->vendor_idvendor }}">
                                    {{ $po->idpengadaan }} - {{ $po->nama_vendor }} ({{ \Carbon\Carbon::parse($po->timestamp)->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="bi bi-info-circle"></i> Pilih pengadaan yang ingin diterima barangnya
                        </p>
                    </div>
                </div>

                <!-- Detail Barang yang Diterima -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-2xl font-bold text-gray-800">
                            <i class="bi bi-box text-blue-600"></i> Detail Barang yang Diterima
                        </h2>
                        <span class="text-sm text-gray-600">
                            <i class="bi bi-check-square"></i> Centang barang yang diterima
                        </span>
                    </div>

                    <div id="itemsContainer" class="space-y-4">
                        <!-- Item barang akan dimuat di sini -->
                    </div>

                    <div class="mt-4 text-center text-gray-500 py-8" id="emptyState">
                        <i class="bi bi-inbox text-6xl block mb-3 text-gray-300"></i>
                        <p class="text-lg">Pilih pengadaan untuk memuat daftar barang</p>
                        <p class="text-sm">Sistem akan menampilkan barang yang belum/baru sebagian diterima</p>
                    </div>

                    <div id="loadingState" class="hidden text-center text-gray-500 py-8">
                        <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
                        <p class="text-lg mt-4">Memuat data pengadaan...</p>
                    </div>
                </div>
            </div>

            <!-- Sidebar - Right Side -->
            <div class="space-y-6">
                <!-- Informasi -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="bi bi-info-circle text-blue-600"></i> Informasi
                    </h3>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start gap-2">
                            <i class="bi bi-check-circle text-green-600 mt-1"></i>
                            <span>Pilih pengadaan terlebih dahulu</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="bi bi-check-circle text-green-600 mt-1"></i>
                            <span>Centang barang yang diterima</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="bi bi-check-circle text-green-600 mt-1"></i>
                            <span>Periksa jumlah dan harga barang</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="bi bi-check-circle text-green-600 mt-1"></i>
                            <span>Stok akan otomatis bertambah</span>
                        </li>
                    </ul>
                </div>

                <!-- Ringkasan -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-lg shadow-md p-6 border-2 border-blue-200">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="bi bi-calculator text-blue-600"></i> Ringkasan
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between text-gray-700 text-lg">
                            <span>Jumlah Item:</span>
                            <span id="totalItems" class="font-bold text-blue-600">0</span>
                        </div>
                        <div class="flex justify-between text-gray-700 text-lg">
                            <span>Subtotal:</span>
                            <span id="subtotal" class="font-bold">Rp 0</span>
                        </div>
                        <!-- ✅ TAMBAHKAN INI -->
                        <div class="flex justify-between text-gray-700 text-lg">
                            <span>PPN (12%):</span>
                            <span id="ppn" class="font-bold text-orange-600">Rp 0</span>
                        </div>
                        <div class="border-t-2 border-gray-300 pt-3 flex justify-between text-2xl font-bold text-blue-600">
                            <span>Total:</span>
                            <span id="total">Rp 0</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-3">
                    <button type="submit" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-4 rounded-lg font-bold transition duration-200 shadow-lg flex items-center justify-center gap-2 text-lg">
                        <i class="bi bi-check-circle-fill"></i> Proses Penerimaan
                    </button>
                    <a href="{{ route('penerimaan.index') }}" 
                       class="block w-full bg-gray-600 hover:bg-gray-700 text-white px-6 py-4 rounded-lg font-bold text-center transition duration-200 shadow-lg flex items-center justify-center gap-2 text-lg">
                        <i class="bi bi-x-circle-fill"></i> Batal
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
let itemIndex = 0;
let pengadaanData = {};

async function loadPengadaanDetail() {
    const select = document.getElementById('pengadaanSelect');
    const idpengadaan = select.value;
    
    if (!idpengadaan) {
        document.getElementById('itemsContainer').innerHTML = '';
        document.getElementById('emptyState').style.display = 'block';
        return;
    }

    // Set vendor ID dan pengadaan ID
    const selectedOption = select.options[select.selectedIndex];
    document.getElementById('hiddenVendor').value = selectedOption.dataset.idvendor;
    document.getElementById('hiddenPengadaan').value = idpengadaan;

    // Show loading
    document.getElementById('emptyState').style.display = 'none';
    document.getElementById('loadingState').classList.remove('hidden');
    document.getElementById('itemsContainer').innerHTML = '';

    try {
        const response = await fetch(`/transaksi/penerimaan/get-pengadaan/${idpengadaan}`);
        const data = await response.json();
        
        console.log('Response:', data); // Debug
        
        if (data.success) {
            pengadaanData = data.data;
            displayItems(data.data);
        } else {
            alert('Gagal memuat data pengadaan');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Gagal memuat data pengadaan: ' + error.message);
    } finally {
        document.getElementById('loadingState').classList.add('hidden');
    }
}

function displayItems(items) {
    const container = document.getElementById('itemsContainer');
    container.innerHTML = '';
    itemIndex = 0; // Reset index
    
    if (items.length === 0) {
        document.getElementById('emptyState').innerHTML = `
            <i class="bi bi-check-circle text-6xl block mb-3 text-green-400"></i>
            <p class="text-lg text-green-600 font-semibold">Semua barang sudah diterima!</p>
            <p class="text-sm">Pengadaan ini telah selesai sepenuhnya.</p>
        `;
        document.getElementById('emptyState').style.display = 'block';
        return;
    }

    items.forEach((item) => {
        itemIndex++;
        const sisaBelumTerima = item.jumlah - item.jumlah_diterima;
        const persenDiterima = ((item.jumlah_diterima / item.jumlah) * 100).toFixed(0);
        
        const itemHtml = `
            <div class="border-2 border-blue-200 rounded-lg p-4 bg-blue-50 hover:shadow-md transition duration-200" id="item-${itemIndex}">
                <div class="flex items-start gap-3 mb-4">
                    <input type="checkbox" 
                           id="check-${itemIndex}"
                           onchange="toggleItem(${itemIndex})"
                           class="w-5 h-5 mt-1 text-blue-600 rounded focus:ring-2 focus:ring-blue-500">
                    
                    <div class="flex-1">
                        <label for="check-${itemIndex}" class="cursor-pointer">
                            <h4 class="font-bold text-gray-800 text-lg">${item.nama_barang}</h4>
                            <p class="text-sm text-gray-600">${item.nama_satuan}</p>
                        </label>
                        
                        <!-- Progress Bar -->
                        <div class="mt-2">
                            <div class="flex justify-between text-xs text-gray-600 mb-1">
                                <span>Progress Penerimaan</span>
                                <span class="font-semibold">${persenDiterima}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-500 h-2 rounded-full transition-all duration-300" style="width: ${persenDiterima}%"></div>
                            </div>
                            <div class="flex justify-between text-xs text-gray-500 mt-1">
                                <span>Dipesan: ${item.jumlah} ${item.nama_satuan}</span>
                                <span>Diterima: ${item.jumlah_diterima} ${item.nama_satuan}</span>
                                <span class="font-semibold text-orange-600">Sisa: ${sisaBelumTerima} ${item.nama_satuan}</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 item-inputs" style="display: none;">
                    <input type="hidden" name="items[${itemIndex}][idbarang]" value="${item.idbarang}">
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Jumlah Terima Sekarang <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" 
                                   name="items[${itemIndex}][jumlah_terima]" 
                                   min="1"
                                   max="${sisaBelumTerima}"
                                   value="${sisaBelumTerima}"
                                   placeholder="Max: ${sisaBelumTerima}"
                                   onchange="calculateTotal()"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <span class="absolute right-3 top-3 text-gray-500 text-sm">${item.nama_satuan}</span>
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Maksimal: ${sisaBelumTerima} ${item.nama_satuan}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Harga Satuan <span class="text-red-500">*</span>
                        </label>
                        <input type="number" 
                               name="items[${itemIndex}][harga_satuan_terima]" 
                               min="0"
                               value="${item.harga_satuan}"
                               onchange="calculateTotal()"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Harga PO: Rp ${formatRupiah(item.harga_satuan)}</p>
                    </div>
                    
                    <div class="md:col-span-2 bg-white rounded-lg p-3 border border-gray-200">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Subtotal Item:</span>
                            <span class="subtotal-item text-lg font-bold text-blue-600">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', itemHtml);
    });
}

function toggleItem(id) {
    const checkbox = document.getElementById(`check-${id}`);
    const inputs = document.querySelector(`#item-${id} .item-inputs`);
    const container = document.getElementById(`item-${id}`);
    
    if (checkbox.checked) {
        inputs.style.display = 'grid';
        container.classList.remove('bg-blue-50', 'border-blue-200');
        container.classList.add('bg-green-50', 'border-green-300');
        
        inputs.querySelectorAll('input').forEach(input => {
            if (input.type !== 'hidden') {
                input.required = true;
            }
        });
    } else {
        inputs.style.display = 'none';
        container.classList.remove('bg-green-50', 'border-green-300');
        container.classList.add('bg-blue-50', 'border-blue-200');
        
        inputs.querySelectorAll('input').forEach(input => {
            input.required = false;
        });
    }
    
    calculateTotal();
}

function calculateTotal() {
    let subtotal = 0;
    let itemCount = 0;
    
    document.querySelectorAll('#itemsContainer > div').forEach(item => {
        const checkbox = item.querySelector('input[type="checkbox"]');
        if (!checkbox || !checkbox.checked) return;
        
        const jumlah = parseFloat(item.querySelector('input[name*="jumlah_terima"]')?.value || 0);
        const harga = parseFloat(item.querySelector('input[name*="harga_satuan_terima"]')?.value || 0);
        const subtotalItem = jumlah * harga;
        
        const subtotalElement = item.querySelector('.subtotal-item');
        if (subtotalElement) {
            subtotalElement.textContent = 'Rp ' + formatNumber(subtotalItem);
        }
        
        subtotal += subtotalItem;
        if (jumlah > 0) itemCount++;
    });
    
    const ppn = subtotal * 0.11;
    const total = subtotal + ppn;
    
    document.getElementById('totalItems').textContent = itemCount;
    document.getElementById('subtotal').textContent = 'Rp ' + formatNumber(subtotal);
    document.getElementById('ppn').textContent = 'Rp ' + formatNumber(ppn);
    document.getElementById('total').textContent = 'Rp ' + formatNumber(total);
}

function formatRupiah(angka) {
    return parseFloat(angka).toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
}

function formatNumber(angka) {
    return angka.toLocaleString('id-ID', {minimumFractionDigits: 0, maximumFractionDigits: 0});
}

document.getElementById('penerimaanForm').addEventListener('submit', function(e) {
    const pengadaan = document.getElementById('pengadaanSelect').value;
    if (!pengadaan) {
        e.preventDefault();
        alert('❌ Harap pilih pengadaan terlebih dahulu!');
        return false;
    }
    
    const checkedItems = document.querySelectorAll('#itemsContainer input[type="checkbox"]:checked');
    if (checkedItems.length === 0) {
        e.preventDefault();
        alert('❌ Harap centang minimal 1 barang yang akan diterima!');
        return false;
    }
    
    document.querySelectorAll('#itemsContainer > div').forEach(item => {
        const checkbox = item.querySelector('input[type="checkbox"]');
        if (!checkbox || !checkbox.checked) {
            item.querySelectorAll('input[name^="items"]').forEach(input => {
                input.disabled = true;
            });
        }
    });
    
    const totalItems = document.getElementById('totalItems').textContent;
    const total = document.getElementById('total').textContent;
    
    if (!confirm(`Proses penerimaan dengan:\n\n✓ ${totalItems} item barang\n✓ Total nilai: ${total}\n\nLanjutkan?`)) {
        e.preventDefault();
        return false;
    }
});
</script>

</body>
</html>