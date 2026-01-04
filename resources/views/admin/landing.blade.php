<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KidCare — Landing Page</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-100">

    <!-- HEADER -->
    <header class="bg-blue-600 text-white p-6 shadow-md">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">KidCare</h1>
            <nav class="space-x-4">
                <a href="#tentang" class="hover:underline">Tentang</a>
                <a href="#fitur" class="hover:underline">Fitur</a>
                <a href="#kontak" class="hover:underline">Kontak</a>
            </nav>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="max-w-6xl mx-auto mt-10 grid grid-cols-1 md:grid-cols-2 gap-10 items-center px-6">
        <div>
            <h2 class="text-4xl md:text-5xl font-extrabold text-blue-700 leading-tight">
                Sistem Monitoring <br> Kesehatan Balita
            </h2>
            <p class="mt-4 text-gray-600 text-lg">
                Pantau tumbuh kembang anak secara akurat, cepat dan mudah bersama KidCare.
            </p>

            <div class="mt-6 flex space-x-4">
                <a href="/login-admin" 
                   class="bg-blue-600 text-white px-5 py-3 rounded-xl shadow hover:bg-blue-700 font-semibold">
                    Login Admin
                </a>

                <a href="/login-user" 
                   class="bg-white text-blue-600 border border-blue-600 px-5 py-3 rounded-xl shadow hover:bg-blue-50 font-semibold">
                    Login Pengguna
                </a>
            </div>
        </div>

        <!-- FOTO SAMPING -->
        <div class="flex justify-center">
            <img src="https://i.ibb.co/zXqvyBk/kidcare.png"
                 alt="KidCare Image"
                 class="rounded-2xl shadow-xl w-80 md:w-full">
        </div>
    </section>

    <!-- FITUR -->
    <section id="fitur" class="mt-16 bg-white py-16 shadow-inner">
        <div class="max-w-6xl mx-auto px-6">
            <h3 class="text-3xl font-bold text-center text-blue-700">Fitur Unggulan</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-10">

                <!-- Kartu 1 -->
                <div class="bg-blue-50 p-6 rounded-xl shadow">
                    <h4 class="text-xl font-bold text-blue-700">Monitoring Kesehatan</h4>
                    <p class="mt-2 text-gray-600">Pantau berat badan, tinggi dan status gizi anak.</p>
                </div>

                <!-- Kartu 2 -->
                <div class="bg-blue-50 p-6 rounded-xl shadow">
                    <h4 class="text-xl font-bold text-blue-700">Grafik Pertumbuhan</h4>
                    <p class="mt-2 text-gray-600">Grafik otomatis berdasarkan data balita.</p>
                </div>

                <!-- Kartu 3 -->
                <div class="bg-blue-50 p-6 rounded-xl shadow">
                    <h4 class="text-xl font-bold text-blue-700">Jadwal Imunisasi</h4>
                    <p class="mt-2 text-gray-600">Lihat jadwal posyandu dan imunisasi dengan mudah.</p>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="kontak" class="text-center py-6 mt-10 bg-blue-600 text-white">
        <p>&copy; 2025 KidCare — Posyandu Digital</p>
    </footer>

</body>
</html>
