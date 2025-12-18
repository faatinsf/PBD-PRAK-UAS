<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transaksi Penjualan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Transaksi Penjualan</h1>
        <p class="text-gray-600 mt-1">Transaksi / Penjualan / Buat</p>
    </div>

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
        {{ session('error') }}
    </div>
    @endif

    <form method="POST" action="{{ route('penjualan.store') }}" id="formPenjualan">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- LEFT SIDE -->
            <div class="lg:col-span-2">
                <!-- MARGIN SECTION -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-lg font-bold mb-4">Margin Penjualan</h3>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            Margin Keuntungan <span class="text-red-500">*</span>
                        </label>
                        
                        <input type="text" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100"
                               value="{{ $margins->persen }}%"
                               readonly>

                        <!-- Hidden input untuk margin value (dipakai di JavaScript) -->
                        <input type="hidden" 
                               id="marginValue" 
                               value="{{ $margins->persen }}">

                        <input type="hidden"
                               name="idmargin_penjualan"
                               value="{{ $margins->idmargin_penjualan }}">

                        @error('idmargin_penjualan')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- ITEMS SECTION -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Item Barang</h3>
                        <button type="button" 
                                onclick="addItem()" 
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                            + Tambah Item
                        </button>
                    </div>
                    
                    <div id="itemsContainer">
                        <!-- ITEM ROW TEMPLATE -->
                        <div class="item-row border-b pb-4 mb-4 relative">
                            <div class="grid grid-cols-12 gap-3">
                                <!-- Barang -->
                                <div class="col-span-5">
                                    <label class="block text-sm font-semibold mb-1">Barang</label>
                                    <select name="idbarang[]" 
                                            class="w-full px-3 py-2 border border-gray-300 rounded-lg select-barang" 
                                            required 
                                            onchange="checkStok(this)">
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($barang as $b)
                                            <option value="{{ $b->idbarang }}" 
                                                    data-harga="{{ $b->harga }}">
                                                {{ $b->nama_barang }} ({{ $b->nama_satuan }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <!-- Stok -->
                                <div class="col-span-2">
                                    <label class="block text-sm font-semibold mb-1">Stok</label>
                                    <input type="text" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 stok-display" 
                                           readonly 
                                           placeholder="0">
                                </div>
                                
                                <!-- Jumlah -->
                                <div class="col-span-2">
                                    <label class="block text-sm font-semibold mb-1">Jumlah</label>
                                    <input type="number" 
                                           name="jumlah[]" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg jumlah" 
                                           min="1" 
                                           required>
                                </div>
                                
                                <!-- Subtotal -->
                                <div class="col-span-3">
                                    <label class="block text-sm font-semibold mb-1">Subtotal</label>
                                    <input type="text" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 subtotal" 
                                           readonly 
                                           placeholder="Rp 0">
                                    <input type="hidden" class="harga-modal">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE - RINGKASAN -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                    <h3 class="text-lg font-bold mb-4">Ringkasan</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between border-b pb-2">
                            <span>Subtotal:</span>
                            <span class="font-bold" id="displaySubtotal">Rp 0</span>
                        </div>
                        <div class="flex justify-between border-b pb-2">
                            <span>PPN (12%):</span>
                            <span class="font-bold" id="displayPPN">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-lg">
                            <span class="font-bold">Total:</span>
                            <span class="font-bold text-green-600" id="displayTotal">Rp 0</span>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="space-y-2">
                        <button type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg font-semibold">
                            Proses Penjualan
                        </button>
                        <a href="{{ route('penjualan.index') }}" 
                           class="block w-full text-center bg-gray-500 hover:bg-gray-600 text-white px-4 py-3 rounded-lg font-semibold">
                            Batal
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// ============================================
// CEK STOK BARANG
// ============================================
function checkStok(el) {
    const row = el.closest('.item-row');
    const idbarang = el.value;
    const hargaModal = el.selectedOptions[0]?.dataset.harga || 0;

    // Set harga modal ke hidden input
    row.querySelector('.harga-modal').value = hargaModal;

    // Reset jika tidak ada barang dipilih
    if (!idbarang) {
        row.querySelector('.stok-display').value = '';
        row.querySelector('.jumlah').value = '';
        row.querySelector('.subtotal').value = '';
        hitungTotal();
        return;
    }

    // Fetch stok dari server
    fetch(`/transaksi/penjualan/get-stok/${idbarang}`)
        .then(response => response.json())
        .then(data => {
            row.querySelector('.stok-display').value = data.stok_tersedia;
            row.querySelector('.jumlah').max = data.stok_tersedia;
            
            // Auto focus ke input jumlah
            row.querySelector('.jumlah').focus();
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal mengambil data stok');
        });
}

// ============================================
// HITUNG SUBTOTAL PER ITEM
// ============================================
function hitungSubtotal(el) {
    const row = el.closest('.item-row');
    const margin = parseFloat(document.getElementById('marginValue').value || 0);
    const hargaModal = parseFloat(row.querySelector('.harga-modal').value) || 0;
    const jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
    const stok = parseFloat(row.querySelector('.stok-display').value) || 0;

    // Validasi: Harga modal harus ada
    if (hargaModal === 0) {
        row.querySelector('.subtotal').value = '';
        hitungTotal();
        return;
    }

    // Validasi: Jumlah tidak boleh melebihi stok
    if (jumlah > stok) {
        alert('Jumlah melebihi stok tersedia!');
        row.querySelector('.jumlah').value = stok;
        return;
    }

    // Hitung harga jual dengan margin
    const hargaJual = Math.floor(hargaModal * (1 + margin / 100));
    const subtotal = jumlah * hargaJual;

    // Tampilkan subtotal
    row.querySelector('.subtotal').value = 'Rp ' + subtotal.toLocaleString('id-ID');

    // Update total keseluruhan
    hitungTotal();
}

// ============================================
// HITUNG TOTAL KESELURUHAN
// ============================================
function hitungTotal() {
    let subtotal = 0;
    const margin = parseFloat(document.getElementById('marginValue').value || 0);

    // Loop semua item row
    document.querySelectorAll('.item-row').forEach(row => {
        const hargaModal = parseFloat(row.querySelector('.harga-modal').value) || 0;
        const jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
        
        // Hanya hitung jika ada harga dan jumlah
        if (hargaModal > 0 && jumlah > 0) {
            const hargaJual = Math.floor(hargaModal * (1 + margin / 100));
            subtotal += jumlah * hargaJual;
        }
    });

    // Hitung PPN dan Total
    const ppn = Math.floor(subtotal * 0.12);
    const total = subtotal + ppn;

    // Update tampilan
    document.getElementById('displaySubtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    document.getElementById('displayPPN').textContent = 'Rp ' + ppn.toLocaleString('id-ID');
    document.getElementById('displayTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

// ============================================
// TAMBAH ITEM BARU
// ============================================
function addItem() {
    const container = document.getElementById('itemsContainer');
    const firstItem = container.firstElementChild;
    const newItem = firstItem.cloneNode(true);

    // Reset semua input di item baru
    newItem.querySelectorAll('input').forEach(input => {
        input.value = '';
    });
    newItem.querySelector('select').value = '';
    newItem.querySelector('.subtotal').value = '';
    newItem.querySelector('.stok-display').value = '';

    // Hapus tombol delete yang mungkin sudah ada
    const existingDeleteBtn = newItem.querySelector('.delete-btn');
    if (existingDeleteBtn) {
        existingDeleteBtn.remove();
    }

    // Tambah tombol hapus
    const deleteBtn = document.createElement('button');
    deleteBtn.type = 'button';
    deleteBtn.className = 'delete-btn absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm font-semibold';
    deleteBtn.textContent = '× Hapus';
    deleteBtn.onclick = function() {
        if (container.children.length > 1) {
            this.closest('.item-row').remove();
            hitungTotal();
        } else {
            alert('Minimal harus ada 1 item!');
        }
    };

    newItem.appendChild(deleteBtn);
    container.appendChild(newItem);
}

// ============================================
// EVENT LISTENERS
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    // Auto hitung saat user ketik di input jumlah
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('jumlah')) {
            hitungSubtotal(e.target);
        }
    });

    // Validasi form sebelum submit
    document.getElementById('formPenjualan').addEventListener('submit', function(e) {
        const items = document.querySelectorAll('.item-row');
        let valid = true;

        items.forEach(row => {
            const barang = row.querySelector('.select-barang').value;
            const jumlah = row.querySelector('.jumlah').value;

            if (!barang || !jumlah || jumlah <= 0) {
                valid = false;
            }
        });

        if (!valid) {
            e.preventDefault();
            alert('Pastikan semua item sudah dipilih dan jumlahnya valid!');
        }
    });

    // Initial calculation
    hitungTotal();
});
</script>

</body>
</html>