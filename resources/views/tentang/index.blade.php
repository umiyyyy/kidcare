<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tentang Kami - Posyandu Sehat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" />
</head>

<body class="bg-gradient-to-b from-sky-50 to-white min-h-screen flex flex-col">
    <nav class="bg-white/80 backdrop-blur-md shadow-md fixed w-full top-0 z-10">
        <div class="w-full px-6 md:px-12 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" class="w-10" alt="Logo" />
                <h1 class="text-xl font-bold text-sky-700">Posyandu Sehat</h1>
            </div>

            <div class="space-x-6 hidden md:flex">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-sky-600 font-medium transition">Beranda</a>
                <a href="{{ route('stunting.index') }}" class="text-gray-700 hover:text-sky-600 font-medium transition">Cek Stunting</a>
                <a href="{{ route('tentang.index') }}" class="text-sky-600 font-semibold border-b-2 border-sky-600 pb-1 transition">Tentang</a> 
                <a href="{{ route('kontak.index') }}" class="text-gray-700 hover:text-sky-600 font-medium transition">Hubungi Kami</a>
            </div>

            <div class="space-x-3 flex items-center">
                @guest
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-sky-500 text-white rounded-md hover:bg-sky-600 font-semibold transition">Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 border border-sky-400 text-sky-600 rounded-md hover:bg-sky-50 font-semibold transition">Daftar</a>
                @else
                    <span class="text-gray-800 font-semibold">Halo, {{ Auth::user()->name }}!</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">@csrf
                        <button type="submit" class="px-4 py-2 border border-red-500 text-red-500 rounded-md hover:bg-red-100 font-semibold transition">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

    <section class="w-full bg-gradient-to-tr from-sky-50 to-white py-32 px-6 md:px-16 mt-10">
        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-16 items-center">
            
            <div class="space-y-6 text-center md:text-left">

                <span class="inline-block px-4 py-1 text-sm font-semibold tracking-wider text-sky-700 uppercase bg-sky-200 rounded-full shadow-md">
                    Solusi Digital Kesehatan Anak
                </span>
                
                <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 leading-tight drop-shadow-sm">
                    Menciptakan <span class="text-sky-700">Generasi Sehat</span> Melalui KidCare
                </h1>
                
                <p class="text-gray-600 text-xl leading-relaxed max-w-lg mx-auto md:mx-0">
                    Kami adalah platform yang didedikasikan untuk memberdayakan kader dan mempermudah orang tua dalam memantau pertumbuhan dan kesehatan anak, membangun masa depan yang lebih sehat.
                </p>

                
            </div>

            <div class="flex justify-center md:justify-end">
    <div class="relative w-full max-w-md aspect-square rounded-3xl shadow-2xl shadow-sky-200/50 border-4 border-sky-300 overflow-hidden">
        <!-- Foto memenuhi kotak -->
        <img src="posyandu5.png" alt="Ilustrasi Posyandu" class="w-full h-full object-cover">

        <!-- Teks di atas foto -->
        <div class="absolute inset-0 flex flex-col items-center justify-center text-sky-700 text-2xl font-medium bg-black/20">
            <p class="text-center text-sm text-gray-100">
                
            </p>
        </div>
    </div>
</div>


            
        </div>
    </section>

   <section id="visimisi-section" class="w-full bg-white py-16 px-6 md:px-16">
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 items-center">
        <div class="space-y-5">
            <h2 class="text-3xl font-bold text-sky-700">Visi Kami</h2>
            <p class="text-gray-700 leading-relaxed">
                Menjadi solusi digital terpercaya dalam meningkatkan kesehatan ibu dan anak di Indonesia melalui pelayanan Posyandu yang lebih efektif, efisien, dan menyenangkan.
            </p>
            <h2 class="text-3xl font-bold text-sky-700 mt-6">Misi Kami</h2> 
            <ul class="list-disc list-inside text-gray-700 space-y-2">
                <li>Memberdayakan kader Posyandu dengan teknologi digital yang mudah digunakan.</li>
                <li>Mempermudah orang tua dalam memantau pertumbuhan anak secara real-time.</li>
                <li>Meningkatkan kesadaran masyarakat tentang pentingnya gizi seimbang.</li>
                <li>Menjadi jembatan antara Posyandu, Puskesmas, dan masyarakat.</li>
            </ul>
        </div>

        <div class="flex justify-center">
            <div class="w-80 h-80 bg-sky-100 flex items-center justify-center rounded-xl shadow-xl hover:scale-105 transition">
                <i class="fas fa-handshake fa-4x text-sky-600"></i>
            </div>
        </div>
    </div>
</section>


    <section class="w-full bg-sky-50 py-20 px-6 md:px-16">
        <div class="max-w-6xl mx-auto text-center">
            <h2 class="text-3xl font-bold text-sky-700 mb-10">Tim Pengembang</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10">
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Darmawati" class="w-24 h-24 mx-auto rounded-full" />
                    <h3 class="text-lg font-semibold text-sky-700 mt-4">Project Manager</h3>
                    <p class="text-gray-600 text-sm">Arma</p>
                </div>

                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
                    <img src="https://cdn-icons-png.flaticon.com/512/4202/4202841.png" alt="Tim Kader" class="w-24 h-24 mx-auto rounded-full" />
                    <h3 class="text-lg font-semibold text-sky-700 mt-4">Designer</h3>
                    <p class="text-gray-600 text-sm">Pipi Yona Leka</p>
                </div>

                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
                    <img src="https://cdn-icons-png.flaticon.com/512/4333/4333609.png" alt="Tim Posyandu" class="w-24 h-24 mx-auto rounded-full" />
                    <h3 class="text-lg font-semibold text-sky-700 mt-4">Programmer</h3>
                    <p class="text-gray-600 text-sm">Umi Roatun</p>
                </div>
                <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
                    <img src="https://cdn-icons-png.flaticon.com/512/4333/4333609.png" alt="Tim Posyandu" class="w-24 h-24 mx-auto rounded-full" />
                    <h3 class="text-lg font-semibold text-sky-700 mt-4">Programmer</h3>
                    <p class="text-gray-600 text-sm">Zahratul Aini</p>
                </div>
            </div>
        </div>
    </section>

    <section class="w-full py-20 px-6 md:px-16">
        <div class="max-w-5xl mx-auto text-center">
            <h2 class="text-3xl font-bold text-sky-700 mb-6">Nilai & Komitmen Kami</h2>
            <p class="text-gray-700 mb-10 max-w-3xl mx-auto">
                Kami berkomitmen untuk selalu memberikan pelayanan terbaik melalui teknologi yang mudah diakses, 
                transparan, dan ramah bagi semua pengguna, terutama ibu dan anak Indonesia.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition">
                    <span class="text-4xl">💙</span>
                    <h3 class="font-semibold text-sky-700 mt-3">Peduli</h3>
                    <p class="text-gray-600 text-sm mt-2">Kami peduli terhadap tumbuh kembang generasi penerus bangsa.</p>
                </div>
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition">
                    <span class="text-4xl">⚙️</span>
                    <h3 class="font-semibold text-sky-700 mt-3">Inovatif</h3>
                    <p class="text-gray-600 text-sm mt-2">Kami menghadirkan solusi digital yang inovatif dan berkelanjutan.</p>
                </div>
                <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition">
                    <span class="text-4xl">🤝</span>
                    <h3 class="font-semibold text-sky-700 mt-3">Kolaboratif</h3>
                    <p class="text-gray-600 text-sm mt-2">Kami bekerja sama dengan berbagai pihak untuk menciptakan Posyandu modern.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- KONTAK -->
    <section id="kontak" class="w-full bg-[#45B0E5] text-white py-20 px-6 md:px-16">
        <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-12 items-start">

            <div>
                <div class="flex items-center space-x-3 mb-4">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png"
                         class="w-14 h-14 bg-white rounded-full p-2" />
                    <h2 class="text-2xl font-bold">Posyandu Sehat</h2>
                </div>
                <p class="text-sm text-white/90">
                    Platform digital untuk membantu kader posyandu dan masyarakat dalam meningkatkan
                    pelayanan kesehatan ibu & anak di Indonesia.
                </p>

                <div class="mt-6">
                    <p class="font-semibold mb-2">Ikuti Kami</p>
                    <div class="flex space-x-4">
                        <a href="#" class="bg-white text-sky-600 p-2 rounded-full hover:scale-110 transition">
                            <img src="https://www.svgrepo.com/show/521725/facebook.svg" class="w-5 h-5" />
                        </a>
                        <a href="#" class="bg-white text-sky-600 p-2 rounded-full hover:scale-110 transition">
                            <img src="https://www.svgrepo.com/show/521713/instagram.svg" class="w-5 h-5" />
                        </a>
                        <a href="#" class="bg-white text-sky-600 p-2 rounded-full hover:scale-110 transition">
                            <img src="https://www.svgrepo.com/show/521711/youtube.svg" class="w-5 h-5" />
                        </a>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-3">Tautan Bantuan</h3>
                <ul class="space-y-2 text-white/90">
                    <li><a href="#" class="hover:underline">Beranda</a></li>
                    <li><a href="#" class="hover:underline">Konsultasi</a></li>
                    <li><a href="#" class="hover:underline">Cek Kesehatan</a></li>
                    <li><a href="#" class="hover:underline">Tentang Kami</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-3">Hubungi Kami</h3>
                <p class="text-white/90">support@posyandusehat.id</p>
                <p class="mt-2 text-white/90">0812-3456-7890</p>
                <p class="mt-2 text-white/90">Jakarta, Indonesia</p>
            </div>

        </div>
    </section>

    <footer class="bg-[#003D79] text-white text-center py-6 mt-auto">
        <p class="text-sm opacity-90">© 2025 Posyandu Sehat. Semua hak dilindungi.</p>
    </footer>
</body>
</html>