<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Konsultasi - Posyandu Sehat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" />
</head>

<body class="bg-gradient-to-b from-sky-50 to-white min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="bg-white/80 backdrop-blur-md shadow-md fixed w-full top-0 z-20">
        <div class="w-full px-6 md:px-12 py-4 flex justify-between items-center">

            <div class="flex items-center space-x-2">
                <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" class="w-10" />
                <h1 class="text-xl font-bold text-sky-700">Posyandu Sehat</h1>
            </div>

            <div class="space-x-6 hidden md:flex">
                <a href="{{ route('home') }}" class="text-gray-700 hover:text-sky-600 font-medium">Beranda</a>
                <a href="{{ route('konsultasi.index') }}" class="text-sky-600 font-semibold border-b-2 border-sky-600 pb-1">Konsultasi</a>
                <a href="{{ route('stunting.index') }}" class="text-gray-700 hover:text-sky-600 font-medium">Cek Stunting</a>
                <a href="{{ route('tentang.index') }}" class="text-gray-700 hover:text-sky-600 font-medium">Tentang</a>
                <a href="{{ route('kontak.index') }}" class="hover:underline">Hubungi Kami</a>
            </div>

            <div class="space-x-3 flex items-center">
                @guest
                    <a href="{{ route('login') }}" class="px-4 py-2 bg-sky-500 text-white rounded-md hover:bg-sky-600">Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 border border-sky-400 text-sky-600 rounded-md hover:bg-sky-50">Daftar</a>
                @else
                    <span class="text-gray-800 font-semibold">Halo, {{ Auth::user()->name }}!</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">@csrf
                        <button type="submit" class="px-4 py-2 border border-red-500 text-red-500 rounded-md hover:bg-red-100">Logout</button>
                    </form>
                @endguest
            </div>

        </div>
    </nav>

    <!-- HERO -->
    <section class="w-full relative py-32 px-6 md:px-16 mt-10" 
             style="background-color: #f0f9ff;
                    background-image: radial-gradient(#bae6fd 1px, transparent 0);
                    background-size: 25px 25px;">

        <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-16 items-center">
            
            <div class="space-y-6 text-center md:text-left">

                <span class="inline-block px-4 py-1 text-sm font-semibold tracking-wider text-sky-700 uppercase bg-sky-200 rounded-full shadow-md">
                    Layanan Kesehatan Profesional
                </span>
                
                <h1 class="text-5xl md:text-6xl font-extrabold text-sky-700 leading-tight drop-shadow-sm">
                    Pilih <span class="text-sky-900">Paket Konsultasi Ideal</span> untuk anak anda
                </h1>
                
                <p class="text-gray-600 text-xl leading-relaxed max-w-lg mx-auto md:mx-0">
                    Dapatkan pendampingan eksklusif dari tim dokter, bidan, dan ahli gizi yang berdedikasi melalui layanan tatap muka atau telekonsultasi yang fleksibel dan terpercaya.
                </p>
            </div>

          <div class="flex justify-center md:justify-end">
    <div class="relative w-full max-w-4xl aspect-video rounded-3xl bg-sky-200 shadow-2xl overflow-hidden p-8 border-4 border-sky-300">
        <!-- Menambahkan gambar yang lebih besar -->
        <img src="konsultasi.jpg" alt="Ilustrasi Keluarga Sehat" class="w-full h-full object-cover">
    </div>
</div>


            
        </div>
    </section>

    <!-- LIST PAKET (CARD) -->
    <section class="w-full py-16 px-6 md:px-16">
        <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">

            @foreach($paket as $p)
            <div class="bg-white border border-sky-100 rounded-2xl shadow-xl 
                        hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 
                        p-8 flex flex-col">

                <!-- ICON -->
                <div class="w-14 h-14 bg-sky-100 rounded-2xl flex items-center justify-center shadow mb-5">
                    <img src="stethoscope.png" class="w-8" />
                </div>

                <!-- TITLE -->
                <h3 class="text-2xl font-bold text-sky-700">{{ $p['nama'] }}</h3>

                <!-- DESCRIPTION -->
                <p class="text-gray-500 mt-3 text-sm flex-1">
                    {{ $p['deskripsi'] ?? 'Layanan konsultasi profesional untuk kebutuhan kesehatan keluarga Anda.' }}
                </p>

                <!-- PRICE -->
                <p class="text-3xl font-extrabold text-sky-700 mt-6">
                    Rp {{ number_format($p['harga'], 0, ',', '.') }}
                </p>

                <!-- BUTTON -->
                <a href="{{ route('konsultasi.pilih', $p['id']) }}"
                    class="mt-6 w-full text-center px-6 py-3 bg-sky-500 hover:bg-sky-600 text-white font-semibold 
                           rounded-xl shadow-md hover:shadow-xl transition-all">
                    Pilih Paket
                </a>

            </div>
            @endforeach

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
