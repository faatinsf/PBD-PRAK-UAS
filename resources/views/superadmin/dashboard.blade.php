<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Super Admin</title>
  <link rel="stylesheet" href="{{ asset('css/superadmin.css') }}">
</head>
<body>
  <aside class="sidebar">
    <div class="sidebar-header"><h1>Super Admin</h1></div>
    <nav class="menu">
      <div class="menu-group">
        <a href="{{ route('superadmin.dashboard') }}" class="menu-item active">🏠 Dashboard</a>
      </div>

      <div class="menu-group">
        <a href="#" class="menu-item">👥 Manajemen Pengguna</a>
        <ul class="submenu">
          <li><a href="{{ route('data.index') }}">Daftar User</a></li>
          <li><a href="{{ route('role.index') }}">Role & Hak Akses</a></li>
        </ul>
      </div>

      <div class="menu-group">
        <a href="#" class="menu-item">📦 Master Data</a>
        <ul class="submenu">
          <li><a href="{{ route('barang.index') }}">Data Barang</a></li>
          <li><a href="{{ route('satuan.index') }}">Data Satuan</a></li>
          <li><a href="{{ route('vendor.index') }}">Data Vendor</a></li>
          <li><a href="{{ route('margin.index') }}">Data Margin Penjualan</a></li>
        </ul>
      </div>

      <div class="menu-group">
        <a href="#" class="menu-item">🧾 Transaksi</a>
        <ul class="submenu">
          <li><a href="{{ route('pengadaan.index') }}">Pengadaan</a></li>
          <li><a href="{{ route('penerimaan.index') }}">Penerimaan</a></li>
          <li><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
          
          <li><a href="{{ route('kartustok.index') }}">Kartu Stok</a></li>
        </ul>
      </div>




     <div class="logout">
    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
    </a>
</div>

<form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
    @csrf
</form>
    </nav>
  </aside>

  <main class="main">
    <div class="topbar">
      <h2>Dashboard Super Admin</h2>
      <div class="welcome">👋 Selamat datang, <b>{{ session('username') }}</b></div>
    </div>

  <div style="text-align: center; margin-top: 50px;">
  <img src="https://cdn-icons-png.flaticon.com/512/869/869636.png"
       alt="Toko 2D"
       width="300"
       style="display: block; margin: 0 auto;">
  <h2 style="margin-top: 20px;">SELAMAT DATANG DI DASHBOARD ADMIN!!</h2>
</div>

  </main>

  <script>
  document.querySelectorAll('.menu-item').forEach(item=>{
    item.addEventListener('click',()=>item.parentElement.classList.toggle('open'));
  });
  </script>
</body>
</html>
