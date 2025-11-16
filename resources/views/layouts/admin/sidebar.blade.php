<aside class="sidebar p-3">
    <div class="mb-4 px-2">
        <h5 class="mb-0 brand">{{ config('app.name', 'Aplikasi') }}</h5>
        <small class="text-muted">Admin Panel</small>
    </div>

    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('anak.index') }}">Data Anak</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('jadwal.index') }}">Jadwal Posyandu</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('grafik.index') }}">Grafik</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('konsultasi.index') }}">Konsultasi</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('notifikasi.index') }}">Notifikasi</a></li>
    </ul>

    <div class="mt-auto px-2 pt-4">
        <small class="text-muted">Versi 1.0</small>
    </div>
</aside>
