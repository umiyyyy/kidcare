@extends('admin.layout')

@section('content')

<style>
.dashboard-wrapper {
    padding: 32px;
    background: #f9fafb;
    font-family: 'Inter', sans-serif;
    color: #333;
}

/* HERO BANNER */
.hero-banner {
    background: #ffffff;
    border-radius: 24px;
    padding: 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease-in-out;
}

.hero-banner:hover {
    transform: scale(1.05);
}

.hero-text h2 {
    font-size: 32px;
    font-weight: 700;
    margin: 0;
    line-height: 1.4;
    color: #ffffff;
}

.hero-text p {
    font-size: 16px;
    color: #ffffff;
    margin-top: 8px;
}

.hero-img {
    width: 100px;
    margin-top: 10px;
}

/* SECTIONS */
.section {
    background: #fff;
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 40px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.section:hover {
    transform: translateY(-5px);
}

.section-header h4 {
    font-size: 24px;
    font-weight: 700;
    color: #2D3748;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* STATS GRID */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.stats-card {
    background: #f8fafc;
    border-radius: 16px;
    padding: 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: 0.3s ease;
    cursor: pointer;
    box-shadow: 0 6px 20px rgba(0,0,0,0.05);
}

.stats-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 16px 30px rgba(0,0,0,0.1);
}

.stat-title {
    font-size: 16px;
    color: #4a5568;
}

.stat-number {
    font-size: 36px;
    font-weight: 700;
    color: #1a202c;
}

.stat-icon {
    font-size: 40px;
    color: #4f46e5;
    background: rgba(79,70,229,0.1);
    border-radius: 50%;
    padding: 18px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

/* SHORTCUTS GRID */
.shortcuts {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 24px;
}

.shortcut-card {
    background: #eef2ff;
    padding: 24px 18px;
    border-radius: 16px;
    text-align: center;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s ease;
    text-decoration: none;
    color: #1e293b;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.shortcut-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 24px rgba(0,0,0,0.1);
}

.shortcut-card i {
    font-size: 36px;
    display: block;
    margin-bottom: 14px;
    color: #4f46e5;
}

/* BOTTOM GRID */
.bottom-grid {
    display: grid;
    grid-template-columns: 1.5fr 2fr;
    gap: 28px;
}

.notification-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
}

.notification-card h5 {
    font-weight: 700;
    margin-bottom: 18px;
    font-size: 20px;
    color: #1a202c;
}

.notification-card ul {
    padding-left: 18px;
}

.notification-card li {
    font-size: 15px;
    margin-bottom: 10px;
    color: #334155;
}

.notification-card li.text-muted {
    font-style: italic;
    color: #94a3b8;
}

/* ADDITIONAL STYLES */
.task-list {
    list-style: none;
    padding-left: 20px;
    margin-top: 16px;
}

.task-list li {
    font-size: 16px;
    margin-bottom: 8px;
    color: #4a5568;
}

.task-list li input[type="checkbox"] {
    margin-right: 10px;
}

.quick-actions {
    display: flex;
    gap: 24px;
    margin-top: 30px;
}

.quick-action-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: #4a5568;
    padding: 16px;
    background: #eef2ff;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    text-align: center;
    transition: 0.3s;
}

.quick-action-card:hover {
    background: #4f46e5;
    color: white;
}

.quick-action-card i {
    font-size: 28px;
    margin-bottom: 8px;
}

/* CHART CARD */
.chart-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
    margin-bottom: 40px;
}

.chart-card h5 {
    font-weight: 700;
    margin-bottom: 18px;
    font-size: 20px;
    color: #1a202c;
}

/* RESPONSIVE */
@media(max-width: 768px) {
    .hero-banner {
        flex-direction: column;
        align-items: flex-start;
    }
    .hero-img {
        margin-top: 16px;
    }
}
</style>

<div class="dashboard-wrapper">

    {{-- HERO --}}
<div class="hero-banner" style="background: linear-gradient(135deg, #4f46e5, #6366f1); color: white;">
    <div class="hero-text">
        <h2>Halo, Admin</h2>
        <p>Ringkasan Posyandu hari ini dan aktivitas terbaru</p>
    </div>
    <img src="https://cdn-icons-png.flaticon.com/512/8260/8260436.png" class="hero-img">
</div>


    {{-- TODAY DATA --}}
    <div class="section">
        <div class="section-header"><h4>Data</h4></div>
        <div class="stats-grid">
            <div class="stats-card">
                <div>
                    <div class="stat-title">Total Pengguna</div>
                    <div class="stat-number" id="total-pengguna">{{ $total_pengguna ?? 0 }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            </div>

            <div class="stats-card">
                <div>
                    <div class="stat-title">Konsultasi</div>
                    <div class="stat-number" id="total-konsultasi">{{ $total_konsultasi ?? 0 }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-chat-dots"></i></div>
            </div>

            <div class="stats-card">
                <div>
                    <div class="stat-title">Balita</div>
                    <div class="stat-number" id="total-anaks">{{ $total_anaks ?? 0 }}</div>
                </div>
                <div class="stat-icon"><i class="bi bi-calendar-check-fill"></i></div>
            </div>
        </div>
    </div>

    
    
    {{-- PENDAPATAN HARIAN (GRAFIK) --}}
    <div class="chart-card">
        <h5>Pendapatan Per Hari</h5>
        <canvas id="pendapatanChart" height="100"></canvas>
    </div>

    {{-- BOTTOM --}}
    <div class="bottom-grid">
        <div class="notification-card">
            <h5>Aktivitas Terbaru</h5>
            <ul>
                @forelse($notifikasi_terbaru ?? [] as $notif)
                    <li>{{ $notif->pesan }}</li>
                @empty
                    <li class="text-muted">Belum ada aktivitas.</li>
                @endforelse
            </ul>
        </div>
    </div>

</div>

@endsection

<!-- CountUp.js & Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.6/countUp.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // CountUp Animations
    if (typeof CountUp !== 'undefined') {
        var totalPengguna = new CountUp('total-pengguna', 0, {{ $total_pengguna ?? 0 }}, 0, 2.5);
        var totalKonsultasi = new CountUp('total-konsultasi', 0, {{ $total_konsultasi ?? 0 }}, 0, 2.5);
        var totalAnaks = new CountUp('total-anaks', 0, {{ $total_anaks ?? 0 }}, 0, 2.5);
        totalPengguna.start();
        totalKonsultasi.start();
        totalAnaks.start();
    }

    // Chart Pendapatan Harian
    const ctx = document.getElementById('pendapatanChart').getContext('2d');
    const pendapatanChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($pendapatan_hari ?? ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min']) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($jumlah_pendapatan_hari ?? [100000, 120000, 90000, 150000, 130000, 80000, 110000]) !!},
                backgroundColor: 'rgba(79, 70, 229, 0.7)',
                borderColor: 'rgba(79, 70, 229, 1)',
                borderWidth: 1,
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: function(value){ return 'Rp ' + value.toLocaleString(); } }
                }
            }
        }
    });
});
</script>
