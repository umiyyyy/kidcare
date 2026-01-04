<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Posyandu</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #eef2f7; }
        .sidebar { background: linear-gradient(180deg,#1f3c88 0%, #16306a 100%); padding-top: 24px; border-right: 1px solid rgba(255,255,255,0.06); color: #ffffff; }
        .sidebar a { display: block; padding: 10px 22px; margin: 6px 12px; border-radius: 8px; color: #e6eefc; font-weight: 500; transition: background .18s, color .18s; cursor:pointer; }
        .sidebar a:hover { background: rgba(255,255,255,0.08); color: #ffffff; }
        .navbar { border-bottom: 1px solid #e6edf5; background: #ffffff; }
        .ml-64 { margin-left: 16rem; }
        @media (max-width: 1024px) { .ml-64 { margin-left: 0; } }

        .page { display: none; }
        .page.active { display: block; }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="w-64 h-screen fixed text-white sidebar shadow-xl">
    <div class="px-6 mb-6">
        <h1 class="text-2xl font-bold">POSYANDU</h1>
        <div class="border-b border-white/30 mt-3"></div>
    </div>

    <nav class="mt-4">
        <a onclick="showPage('dashboard')">Dashboard</a>
        <a onclick="showPage('dataBalita')">Data Balita</a>
        <a onclick="showPage('orangTua')">Data Pengguna</a>
        <a onclick="showPage('pembayaran')">Pembayaran</a>
        <a onclick="showPage('konsultasi')">Konsultasi</a>
        <a onclick="showPage('laporan')">Laporan</a>
        <a onclick="showPage('pengaturan')">Pengaturan</a>
    </nav>
</aside>

<!-- CONTENT -->
<div class="ml-64 p-10">

    <!-- NAVBAR -->
    <div class="w-full bg-white navbar px-8 py-4 flex justify-between items-center mb-10">
        <h2 id="pageTitle" class="text-xl font-semibold text-gray-700">Dashboard</h2>

        <div class="flex items-center gap-6">
            <span class="text-xl text-gray-600">🔔</span>
            <div class="flex items-center gap-3">
                <span class="font-medium text-gray-700">Admin</span>
                <div class="w-10 h-10 rounded-full bg-gray-300"></div>
            </div>
        </div>
    </div>

    <!-- PAGE: DASHBOARD -->
    <div id="dashboard" class="page active">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

            <div class="bg-white rounded-xl p-0 border border-gray-200 shadow-sm">
                <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
                    <span class="text-xl">👶</span>
                    <h3 class="text-lg font-semibold text-gray-800">Total Balita</h3>
                </div>
                <div class="p-5">
                    <div class="text-3xl font-bold text-blue-600">120</div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-0 border border-gray-200 shadow-sm">
                <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
                    <span class="text-xl">📆</span>
                    <h3 class="text-lg font-semibold text-gray-800">Kunjungan Bulan Ini</h3>
                </div>
                <div class="p-5">
                    <div class="text-3xl font-bold text-green-600">45</div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-0 border border-gray-200 shadow-sm">
                <div class="px-5 py-4 border-b border-gray-200 flex items-center gap-2">
                    <span class="text-xl">⏰</span>
                    <h3 class="text-lg font-semibold text-gray-800">Jadwal Terdekat</h3>
                </div>
                <div class="p-5">
                    <div class="text-3xl font-bold text-orange-500">20 Nov 2025</div>
                </div>
            </div>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mt-4">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Data Posyandu</h3>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th>No</th>
                            <th>Nama Balita</th>
                            <th>Orang Tua</th>
                            <th>Imunisasi</th>
                            <th>Penimbangan (kg)</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr><td>1</td><td>Aisyah</td><td>Fitri</td><td>Lengkap</td><td>12.5</td><td>12 Nov 2025</td></tr>
                        <tr><td>2</td><td>Budi</td><td>Andi</td><td>Belum</td><td>13.2</td><td>13 Nov 2025</td></tr>
                        <tr><td>3</td><td>Citra</td><td>Dewi</td><td>Lengkap</td><td>11.8</td><td>14 Nov 2025</td></tr>
                        <tr><td>4</td><td>Doni</td><td>Sari</td><td>Belum</td><td>12.0</td><td>15 Nov 2025</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- PAGE: DATA BALITA -->
    <div id="dataBalita" class="page bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Data Balita</h3>
        <p>Konten Data Balita bisa diisi sesuai kebutuhan.</p>
    </div>

    <!-- PAGE: DATA ORANG TUA -->
    <div id="orangTua" class="page bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Data Pengguna</h3>
        <p>Konten Data Pengguna bisa diisi sesuai kebutuhan.</p>
    </div>

    <!-- PAGE: PEMBAYARAN -->
    <div id="pembayaran" class="page bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Pembayaran</h3>
        <p>Halaman Pembayaran bisa diisi sesuai kebutuhan.</p>
    </div>

    <!-- PAGE: KONSULTASI -->
    <div id="konsultasi" class="page bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Konsultasi</h3>
        <p>Halaman Konsultasi bisa diisi sesuai kebutuhan.</p>
    </div>

    <!-- PAGE: LAPORAN -->
    <div id="laporan" class="page bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Laporan</h3>
        <p>Konten Laporan bisa diisi sesuai kebutuhan.</p>
    </div>

    <!-- PAGE: PENGATURAN -->
    <div id="pengaturan" class="page bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Pengaturan</h3>
        <p>Konten Pengaturan bisa diisi sesuai kebutuhan.</p>
    </div>

</div>

<script>
    function showPage(pageId){
        document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
        document.getElementById(pageId).classList.add('active');

        // Ubah title navbar sesuai halaman
        document.getElementById('pageTitle').innerText =
            document.getElementById(pageId).querySelector('h3').innerText;

        window.scrollTo(0,0);
    }
</script>

</body>
</html>
