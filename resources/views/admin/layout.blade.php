<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Posyandu</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    body {
      background: #eef3ff;
      font-family: "Segoe UI", sans-serif;
      margin: 0;
    }

    /* HEADER */
    .brand-top {
      position: fixed;
      top: 0;
      left: 0;
      width: 260px;
      height: 70px;
      background: #2563eb;
      border-bottom: 3px solid #1e40af;
      display: flex;
      align-items: center;
      padding-left: 20px;
      font-size: 22px;
      font-weight: 700;
      color: white;
      z-index: 20;
    }

    /* SIDEBAR */
    .sidebar {
      width: 260px;
      height: 100vh;
      position: fixed;
      left: 0;
      top: 0;
      background: #dbeafe;
      border-right: 3px solid #60a5fa;
      padding-top: 90px;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .sidebar a {
      color: #1e3a8a;
      text-decoration: none;
      padding: 10px 18px;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 15px;
      border-radius: 10px;
      margin: 6px 12px;
      transition: 0.25s;
    }

    .sidebar i {
      color: #2563eb;
      font-size: 17px;
    }

    .sidebar a:hover {
      background: #bfdbfe;
      font-weight: 600;
      transform: translateX(4px);
    }

    .active {
      background: #93c5fd !important;
      color: #1e3a8a !important;
      font-weight: 700 !important;
      border-left: 5px solid #2563eb;
      padding-left: 14px !important;
    }

    .submenu {
      padding-left: 48px !important;
      font-size: 14px !important;
      opacity: 0.9;
    }

    /* LOGOUT FOOTER */
    .logout-footer {
      padding: 15px 20px;
      border-top: 1px solid #60a5fa;
    }

    .logout-footer a {
      background: #2563eb;
      color: white;
      font-weight: 600;
      border-radius: 8px;
      justify-content: center;
      display: flex;
      padding: 10px;
    }

    .logout-footer a:hover {
      background: #dc2626;
      transform: translateY(-2px);
    }

    /* MAIN CONTENT */
    .main {
      margin-left: 260px;
      padding: 30px;
    }

    /* SCROLLBAR */
    .sidebar::-webkit-scrollbar {
      width: 6px;
    }

    .sidebar::-webkit-scrollbar-thumb {
      background: #60a5fa;
      border-radius: 20px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        padding-top: 20px;
      }
      .brand-top {
        width: 100%;
      }
      .main {
        margin-left: 0;
      }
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
    <div class="menu-items">
      <a href="{{ url('admin/dashboard') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
        <i class="bi bi-house-door"></i> Dashboard
      </a>

      <!-- Kelola Pengguna -->
      <a href="{{ url('admin/datapengguna') }}" class="fw-bold {{ request()->is('admin/datapengguna') ? 'active' : '' }}">
        <i class="bi bi-person-lines-fill"></i> Kelola Pengguna
      </a>
     

      

      <!-- Jadwal Posyandu Monitoring -->
      <a href="{{ url('admin/pendapatanbulanan') }}" class="fw-bold {{ request()->is('admin/pendapatanbulanan') ? 'active' : '' }}">
        <i class="bi bi-wallet2"></i> Pemasukan
      </a>

     <a href="{{ route('admin.jadwal') }}" class="fw-bold {{ request()->routeIs('admin.jadwal') ? 'active' : '' }}">
    <i class="bi bi-calendar-event"></i> Jadwal Posyandu
</a>


      <!-- Kelola Timbangan Anak -->
      <a href="{{ url('admin/kelola_timbangan') }}" class="fw-bold {{ request()->is('admin/kelola_timbangan') ? 'active' : '' }}">
        <i class="bi bi-graph-up"></i> Kelola Timbangan Anak
      </a>

      <!-- Pengaturan -->
      <a href="{{ url('admin/pengaturan/profil') }}" class="fw-bold {{ request()->is('admin/pengaturan/profil') ? 'active' : '' }}">
        <i class=""></i> 
      </a>
    </div>

    <div class="logout-footer">
      <a href="{{ url('admin/pengaturan/logout') }}">
        <i class="bi bi-box-arrow-right"></i>&nbsp; Logout
      </a>
    </div>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main">
    @yield('header_title')
    @yield('content')
  </div>

</body>
</html>
