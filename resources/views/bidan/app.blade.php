<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Bidan Posyandu</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
            font-family: "Segoe UI", sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #2e7d32;
            color: white;
            padding: 20px 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
            display: flex;
            flex-direction: column;
        }

        .sidebar h4 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 12px 15px;
            color: white;
            text-decoration: none;
            margin-bottom: 6px;
            font-weight: 500;
            border-radius: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #1b5e20;
        }

        /* LOGOUT */
        .logout-btn {
            margin-top: auto;
        }

        .logout-btn button {
            width: 100%;
            background: #c62828;
            border: none;
            color: white;
            padding: 12px 15px;
            font-weight: 500;
            text-align: left;
            border-radius: 6px;
        }

        .logout-btn button:hover {
            background: #b71c1c;
        }

        /* CONTENT */
        .content {
            margin-left: 260px;
            padding: 20px;
        }

        .navbar {
            border-radius: 12px;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div>
        <h4>Bidan Posyandu</h4>

        <a href="{{ route('bidan.dashboard') }}"
           class="{{ request()->routeIs('bidan.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <a href="{{ route('bidan.profil') }}"
           class="{{ request()->routeIs('bidan.profil') ? 'active' : '' }}">
            <i class="bi bi-person-vcard me-2"></i> Profil
        </a>

        <a href="{{ route('bidan.riwayat') }}"
           class="{{ request()->routeIs('bidan.riwayat') ? 'active' : '' }}">
            <i class="bi bi-clock-history me-2"></i> Riwayat
        </a>

        <a href="{{ route('bidan.konsultasi') }}"
           class="{{ request()->routeIs('bidan.konsultasi') ? 'active' : '' }}">
            <i class="bi bi-chat-left-text me-2"></i> Konsultasi
        </a>
    </div>

    <!-- LOGOUT -->
    <div class="logout-btn">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </div>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- TOP NAV -->
    <nav class="navbar navbar-light bg-white p-3 shadow-sm mb-4">
        <span class="fw-bold">
            Selamat Datang, {{ auth()->user()->name ?? 'Bidan' }}
        </span>
    </nav>

    @yield('content')

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
