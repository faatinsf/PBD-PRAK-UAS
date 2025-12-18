<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Pengadaan</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

<div class="min-h-screen p-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Buat Pengadaan Baru</h1>
        <p class="text-gray-600 mt-1">Transaksi / Pengadaan / Buat</p>
    </div>

    <form method="POST" action="{{ route('pengadaan.store') }}" id="formPengadaan">
        @csrf
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-bold mb-4">Informasi Vendor</h3>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Vendor <span class="text-red-500">*</span></label>
                        <select name="vendor_idvendor" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 @error('vendor_idvendor') border-red-500 @enderror" required>
                            <option value="">-- Pilih Vendor --</option>
                            @foreach($vendors as $v)
                                <option value="{{ $v->idvendor }}">{{ $v->nama_vendor }}</option>
                            @endforeach
                        </select>
                        @error('vendor_idvendor')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 mt-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold">Item Barang</h3>
                        <button type="button" onclick="addItem()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">+ Tambah Item</button>
                    </div>
                    
                    <div id="itemsContainer">
                        <div class="item-row border-b pb-4 mb-4">
                            <div class="grid grid-cols-12 gap-3">
                                <div class="col-span-5">
                                    <label class="block text-sm font-semibold mb-1">Barang</label>
                                    <select name="idbarang[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg" required>
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach($barang as $b)
                                            <option value="{{ $b->idbarang }}">{{ $b->nama_barang }} ({{ $b->nama_satuan }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-sm font-semibold mb-1">Jumlah</label>
                                    <input type="number" name="jumlah[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg jumlah" min="1" required onchange="hitungSubtotal(this)">
                                </div>
                                <div class="col-span-3">
                                    <label class="block text-sm font-semibold mb-1">Harga Satuan</label>
                                    <input type="number" name="harga_satuan[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg harga" min="0" required onchange="hitungSubtotal(this)">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-sm font-semibold mb-1">Subtotal</label>
                                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 subtotal" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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
                            <span class="font-bold text-blue-600" id="displayTotal">Rp 0</span>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="space-y-2">
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 rounded-lg font-semibold">Simpan Pengadaan</button>
                        <a href="{{ route('pengadaan.index') }}" class="block w-full text-center bg-gray-500 hover:bg-gray-600 text-white px-4 py-3 rounded-lg font-semibold">Batal</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
let itemCount = 1;

function addItem() {
    const container = document.getElementById('itemsContainer');
    const newItem = container.firstElementChild.cloneNode(true);
    newItem.querySelectorAll('input, select').forEach(el => el.value = '');
    newItem.querySelector('.subtotal').value = '';
    
    const deleteBtn = document.createElement('button');
    deleteBtn.type = 'button';
    deleteBtn.className = 'absolute top-2 right-2 bg-red-500 hover:bg-red-600 text-white px-2 py-1 rounded text-xs';
    deleteBtn.textContent = 'Hapus';
    deleteBtn.onclick = function() { 
        this.closest('.item-row').remove(); 
        hitungTotal(); 
    };
    
    newItem.style.position = 'relative';
    newItem.appendChild(deleteBtn);
    container.appendChild(newItem);
    itemCount++;
}

function hitungSubtotal(el) {
    const row = el.closest('.item-row');
    const jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
    const harga = parseFloat(row.querySelector('.harga').value) || 0;
    const subtotal = jumlah * harga;
    row.querySelector('.subtotal').value = 'Rp ' + subtotal.toLocaleString('id-ID');
    hitungTotal();
}

function hitungTotal() {
    let subtotal = 0;
    document.querySelectorAll('.item-row').forEach(row => {
        const jumlah = parseFloat(row.querySelector('.jumlah').value) || 0;
        const harga = parseFloat(row.querySelector('.harga').value) || 0;
        subtotal += jumlah * harga;
    });
    
    const ppn = Math.floor(subtotal * 0.12);
    const total = subtotal + ppn;
    
    document.getElementById('displaySubtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
    document.getElementById('displayPPN').textContent = 'Rp ' + ppn.toLocaleString('id-ID');
    document.getElementById('displayTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
}
</script>

</body>
</html>