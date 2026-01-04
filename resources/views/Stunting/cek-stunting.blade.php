<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cek Stunting Anak - Posyandu Sehat</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" href="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" />

  <style>
    body {
      margin: 0;
      padding: 0;
    }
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

  <!-- Navbar -->
  <nav class="bg-white/80 backdrop-blur-md shadow-md fixed w-full top-0 z-10">
    <div class="w-full px-6 md:px-12 py-4 flex justify-between items-center">
      <div class="flex items-center space-x-2">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" class="w-10" alt="Logo Posyandu Sehat" />
        <h1 class="text-xl font-bold text-sky-700">Posyandu Sehat</h1>
      </div>

      <div class="space-x-6 hidden md:flex">
        <a href="#beranda" class="text-gray-700 hover:text-sky-600 font-medium">Beranda</a>
        <a href="#konsultasi" class="text-gray-700 hover:text-sky-600 font-medium">Konsultasi</a>
        <a href="#cek-stunting" class="text-sky-600 font-bold border-b-2 border-sky-600">Cek Stunting</a>
        <a href="#tentang" class="text-gray-700 hover:text-sky-600 font-medium">Tentang</a>
        <a href="#kontak" class="hover:underline">Hubungi Kami</a>
      </div>

      <div class="space-x-3 flex items-center">
        <a href="#login" class="px-4 py-2 bg-sky-500 text-white rounded-md hover:bg-sky-600 font-semibold transition">Login</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section id="cek-stunting" class="pt-36 pb-10 flex flex-col items-center text-center px-6 md:px-0 relative">
    <div class="absolute top-0 left-0 w-96 h-96 bg-sky-200/50 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2 -z-10"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-200/50 rounded-full blur-3xl translate-x-1/3 translate-y-1/3 -z-10"></div>

    <img src="https://cdn-icons-png.flaticon.com/512/3075/3075977.png" class="w-24 mb-6 animate-float" alt="Ikon Stunting" />
    <h2 class="text-4xl font-extrabold text-sky-700 mb-3">🩺 Cek Stunting Anak</h2>
    <p class="text-gray-600 max-w-lg">
      Masukkan data lengkap pengukuran anak untuk mendapatkan <strong>analisis risiko stunting</strong> yang akurat.
    </p>
  </section>

  <!-- Form Cek Stunting -->
  <div class="max-w-xl mx-auto bg-white shadow-2xl rounded-2xl p-8 md:p-10 mb-16 border border-sky-200">
    <form method="POST" action="{{ route('stunting.cek') }}" class="space-y-6">
      @csrf

      <div>
        <label for="nama_anak" class="block text-gray-700 font-semibold mb-2">Nama Anak</label>
        <input type="text" id="nama_anak" name="nama_anak" placeholder="Nama Lengkap Anak" class="w-full border border-gray-300 rounded-lg px-4 h-12 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition" required>
      </div>

      <div class="grid grid-cols-2 gap-4">
        <div>
          <label for="jenis_kelamin" class="block text-gray-700 font-semibold mb-2">Jenis Kelamin</label>
          <select id="jenis_kelamin" name="jenis_kelamin" class="w-full border border-gray-300 rounded-lg px-4 h-12 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 appearance-none transition" required>
            <option value="">-- Pilih --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
          </select>
        </div>
        <div>
          <label for="usia_bulan" class="block text-gray-700 font-semibold mb-2">Usia Anak (Bulan)</label>
          <input type="number" id="usia_bulan" name="usia_bulan" min="0" max="60" placeholder="Maks. 60 bulan" class="w-full border border-gray-300 rounded-lg px-4 h-12 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition" required>
        </div>
      </div>

      <div class="grid grid-cols-2 gap-4 pt-2">
        <div>
          <label for="tinggi_badan" class="block text-gray-700 font-semibold mb-2">Tinggi Badan (cm)</label>
          <input type="number" step="0.1" id="tinggi_badan" name="tinggi_badan" placeholder="Contoh: 85.5" class="w-full border border-gray-300 rounded-lg px-4 h-12 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition" required>
        </div>
        <div>
          <label for="berat_badan" class="block text-gray-700 font-semibold mb-2">Berat Badan (kg)</label>
          <input type="number" step="0.1" id="berat_badan" name="berat_badan" placeholder="Contoh: 12.0" class="w-full border border-gray-300 rounded-lg px-4 h-12 focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition" required>
        </div>
      </div>

      <div class="flex justify-center pt-6">
        <button type="submit" class="w-full md:w-2/3 px-8 py-3 bg-sky-500 text-white font-bold rounded-full hover:bg-sky-600 transition shadow-xl shadow-sky-400/70">
          Cek Status Stunting Sekarang
        </button>
      </div>
    </form>
  </div>

  <!-- Kontak Section -->
  <section id="kontak" class="w-full bg-[#45B0E5] text-white py-20 px-6 md:px-16 mt-auto">
    <div class="max-w-6xl mx-auto grid md:grid-cols-3 gap-12 items-start">
      <div>
        <div class="flex items-center space-x-3 mb-4">
          <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" class="w-14 h-14 bg-white rounded-full p-2" alt="Logo Posyandu Sehat" />
          <h2 class="text-2xl font-bold">Posyandu Sehat</h2>
        </div>
        <p class="text-sm leading-relaxed text-white/90">
          Posyandu Sehat adalah platform digital yang membantu kader dan masyarakat dalam meningkatkan
          pelayanan kesehatan ibu & anak di Indonesia.
        </p>
      </div>

      <div>
        <h3 class="text-lg font-semibold mb-3">Tautan Bantuan</h3>
        <ul class="space-y-2 text-white/90">
          <li><a href="#beranda" class="hover:underline">Beranda</a></li>
          <li><a href="#konsultasi" class="hover:underline">Konsultasi</a></li>
          <li><a href="#cek-stunting" class="hover:underline">Cek Kesehatan</a></li>
          <li><a href="#tentang" class="hover:underline">Tentang Kami</a></li>
        </ul>
      </div>

      <div>
        <h3 class="text-lg font-semibold mb-3">Hubungi Kami</h3>
        <p class="text-white/90">📧 support@posyandusehat.id</p>
        <p class="text-white/90 mt-2">📞 0812-3456-7890</p>
        <p class="text-white/90 mt-2">📍 Jakarta, Indonesia</p>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-[#003D79] text-white text-center py-6">
    <p class="text-sm opacity-90">© 2025 Posyandu Sehat. Semua hak dilindungi.</p>
  </footer>

</body>
</html>
