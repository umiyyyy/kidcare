<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Posyandu</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    body{
        background:#eef3ff;
        font-family:"Segoe UI",sans-serif;
    }

    /* ================= SIDEBAR ================= */
    .sidebar{
        width:260px;
        height:100vh;
        position:fixed;
        left:0;
        top:0;
        background:#dbeafe; /* BIRU MUDA */
        border-right:3px solid #60a5fa;
        padding-top:90px;
        overflow-y:auto;
    }

    /* ================= HEADER ================= */
    .brand-top{
        position:fixed;
        top:0;
        left:0;
        width:260px;
        height:70px;
        background:#2563eb;
        border-bottom:3px solid #1e40af;
        display:flex;
        align-items:center;
        padding-left:20px;
        font-size:22px;
        font-weight:700;
        color:white;
        z-index:20;
        letter-spacing:1px;
    }

    /* ================= MENU ================= */
    .sidebar a{
        color:#1e3a8a;
        text-decoration:none;
        padding:10px 18px;
        display:flex;
        align-items:center;
        gap:10px;
        font-size:15px;
        border-radius:10px;
        margin:6px 12px;
        transition:0.25s;
    }

    .sidebar i{
        color:#2563eb;
        font-size:17px;
    }

    .sidebar a:hover{
        background:#bfdbfe;
        color:#1e3a8a;
        transform:translateX(4px);
        font-weight:600;
    }

    /* ================= ACTIVE MENU ================= */
    .active{
        background:#93c5fd !important;
        color:#1e3a8a !important;
        font-weight:700!important;
        border-left:5px solid #2563eb;
        padding-left:14px !important;
    }

    /* ================= SUBMENU ================= */
    .submenu{
        padding-left:48px !important;
        font-size:14px !important;
        opacity:0.9;
    }

    /* ================= MAIN CONTENT ================= */
    .main{
        margin-left:260px;
        padding:30px;
    }

    /* ================= SCROLL BAR ================= */
    .sidebar::-webkit-scrollbar{
        width:6px;
    }
    .sidebar::-webkit-scrollbar-thumb{
        background:#60a5fa;
        border-radius:20px;
    }
  </style>
</head>

<body>

<!-- HEADER -->
<div class="brand-top">
  <i class="bi bi-heart-pulse"></i>&nbsp; POSYANDU
</div>

<!-- SIDEBAR -->
<div class="sidebar">

  <a href="{{ url('admin/dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
    <i class="bi bi-speedometer2"></i> Dashboard
  </a>

  <!-- DATA -->
  <a class="fw-bold"><i class="bi bi-people-fill"></i> Data</a>
  <a href="{{ url('admin/datapengguna') }}" class="submenu {{ request()->is('admin/datapengguna') ? 'active' : '' }}">Data Pengguna</a>
  <a href="{{ url('admin/kader') }}" class="submenu {{ request()->is('admin/kader') ? 'active' : '' }}">Data Kader</a>
  <a href="{{ url('admin/balita') }}" class="submenu {{ request()->is('admin/balita') ? 'active' : '' }}">Data Balita</a>

  <!-- PEMBAYARAN-->
  <a class="fw-bold"><i class="bi bi-chat-dots"></i> Pembayaran</a>
  <a href="{{ url('admin/verifikasi-pembayaran') }}" 
    class="submenu {{ request()->is('admin/verifikasi-pembayaran') ? 'active' : '' }}">
    verifikasi pembayaran
  </a>

  <!-- PENDAPATAN -->
  <a class="fw-bold"><i class="bi bi-file-earmark-text"></i> Pendapatan</a>
  <a href="{{ url('admin/pendapatanbulanan') }}" class="submenu {{ request()->is('admin/pendapatanbulanan') ? 'active' : '' }}">Pendapatan Bulanan</a>

  <!-- PENGATURAN -->
  <a class="fw-bold"><i class="bi bi-gear"></i> Pengaturan</a>
  <a href="{{ url('admin/pengaturan/profil') }}" class="submenu {{ request()->is('admin/pengaturan/profil') ? 'active' : '' }}">Profil Sistem</a>
  <a href="{{ url('admin/pengaturan/logout') }}" class="submenu">Logout</a>

  <!-- NOTIFIKASI -->
  <a class="fw-bold"><i class="bi bi-bell-fill"></i> Notifikasi</a>
  <a href="{{ url('admin/pembayaran') }}" class="submenu {{ request()->is('admin/pembayaran') ? 'active' : '' }}">Pembayaran</a>
  <a href="{{ url('admin/jadwal-posyandu') }}" class="submenu {{ request()->is('admin/jadwal-posyandu') ? 'active' : '' }}">Jadwal Posyandu</a>

</div>

<!-- MAIN CONTENT -->
<div class="main">
  @yield('header_title')
  @yield('content')
</div>

</body>
</html>