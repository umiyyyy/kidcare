<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cek Stunting Anak - Posyandu Sehat</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" href="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" />

  <style>
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }
    .animate-float {
      animation: float 4s ease-in-out infinite;
    }
  </style>
</head>
<body class="bg-gradient-to-b from-sky-100 via-white to-sky-200 min-h-screen flex flex-col">

  <!-- 🔹 Navbar -->
  <nav class="bg-white/80 backdrop-blur-md shadow-md fixed w-full top-0 z-10">
    <div class="w-full px-6 md:px-12 py-4 flex justify-between items-center">
      <div class="flex items-center space-x-2">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" class="w-10" alt="Logo" />
        <h1 class="text-xl font-bold text-sky-700">Posyandu Sehat</h1>
      </div>

      <div class="space-x-6 hidden md:flex">
        <a href="{{ route('home') }}" class="text-gray-700 hover:text-sky-600 font-medium">Beranda</a>
        <a href="{{ route('konsultasi.index') }}" class="text-gray-700 hover:text-sky-600 font-medium">Konsultasi</a>

        <a href="{{ route('stunting.index') }}" class="text-gray-700 hover:text-sky-600 font-medium">Cek Stunting</a>

        <a href="{{ route('tentang.index') }}" class="text-gray-700 hover:text-sky-600 font-medium">Tentang</a>

        <a href="{{ route('kontak.index') }}" class="hover:underline">Hubungi Kami</a>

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

  <!-- 🔹 Hero Section -->
  <section class="pt-36 pb-20 flex flex-col items-center text-center px-6 md:px-0 relative">
    <div class="absolute top-0 left-0 w-96 h-96 bg-sky-200/50 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2 -z-10"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-200/50 rounded-full blur-3xl translate-x-1/3 translate-y-1/3 -z-10"></div>

    <img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" class="w-24 mb-6 animate-float" alt="Icon Stunting" />
    <h2 class="text-4xl font-extrabold text-sky-700 mb-3">🩺 Cek Stunting Anak</h2>
    <p class="text-gray-600 max-w-lg">
      Masukkan data umur dan tinggi badan anak untuk mengetahui apakah anak Anda berisiko stunting.
    </p>
  </section>

  <!-- 🔹 Form Cek Stunting -->
  <div class="max-w-xl mx-auto bg-white shadow-lg rounded-2xl p-8 mb-16 border border-sky-100">
    <form method="POST" action="{{ route('stunting.cek') }}" class="space-y-6">
      @csrf
      <div>
        <label class="block text-gray-700 font-semibold mb-2">Umur Anak (tahun)</label>
        <input type="number" name="umur" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-400 focus:outline-none" placeholder="Misal: 3" required>
      </div>
      <div>
        <label class="block text-gray-700 font-semibold mb-2">Tinggi Badan (cm)</label>
        <input type="number" name="tinggi_badan" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-sky-400 focus:outline-none" placeholder="Misal: 90" required>
      </div>
      <div class="flex justify-center">
        <button type="submit" class="bg-sky-500 hover:bg-sky-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md transition">
          Cek Sekarang
        </button>
      </div>
    </form>

    @isset($hasil)
      <div class="mt-6 text-center">
        <div class="p-4 rounded-lg text-white font-semibold 
          {{ $hasil == 'Normal' ? 'bg-green-500' : 'bg-red-500' }}">
          Hasil: Anak dinyatakan <b>{{ $hasil }}</b>.
        </div>
      </div>
    @endisset
  </div>
  <section id="kontak" class="w-full bg-[#45B0E5] text-white py-20 px-6 md:px-16">
    <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-12 items-start">

      <!-- Kiri -->
      <div>
        <div class="flex items-center space-x-3 mb-4">
          <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" class="w-14 h-14 bg-white rounded-full p-2" />
          <h2 class="text-2xl font-bold">Posyandu Sehat</h2>
        </div>
        <p class="text-sm leading-relaxed text-white/90">
          Posyandu Sehat adalah platform digital yang membantu kader dan masyarakat dalam meningkatkan
          pelayanan kesehatan ibu & anak di Indonesia.
        </p>

        <div class="mt-6">
          <p class="font-semibold mb-2">Ikuti Kami</p>
          <div class="flex space-x-4">
            <a href="#" class="bg-white text-[#F85A16] p-2 rounded-full hover:scale-110 transition">
              <img src="https://www.svgrepo.com/show/521725/facebook.svg" class="w-5 h-5" />
            </a>
            <a href="#" class="bg-white text-[#F85A16] p-2 rounded-full hover:scale-110 transition">
              <img src="https://www.svgrepo.com/show/521713/instagram.svg" class="w-5 h-5" />
            </a>
            <a href="#" class="bg-white text-[#F85A16] p-2 rounded-full hover:scale-110 transition">
              <img src="https://www.svgrepo.com/show/521711/youtube.svg" class="w-5 h-5" />
            </a>
          </div>
        </div>
      </div>

      <!-- Tengah -->
      <div>
        <h3 class="text-lg font-semibold mb-3">Tautan Bantuan</h3>
        <ul class="space-y-2 text-white/90">
          <li><a href="#beranda" class="hover:underline">Beranda</a></li>
          <li><a href="#fitur" class="hover:underline">Konsultasi</a></li>
          <li><a href="#manfaat" class="hover:underline">Cek Kesehatan</a></li>
          <li><a href="#tentang" class="hover:underline">Tentang Kami</a></li>
        </ul>
      </div>

      <!-- Kanan -->
      <div>
        <h3 class="text-lg font-semibold mb-3">Hubungi Kami</h3>
        <p class="text-white/90">📧 support@posyandusehat.id</p>
        <p class="text-white/90 mt-2">📞 0812-3456-7890</p>
        <p class="text-white/90 mt-2">📍 Jakarta, Indonesia</p>
      </div>
    </div>
  </section>

  <!-- 🔹 Footer -->
  <footer class="bg-[#003D79] text-white text-center py-6 mt-auto">
    <p class="text-sm opacity-90">© 2025 Posyandu Sehat. Semua hak dilindungi.</p>
  </footer>

</body>
</html>
