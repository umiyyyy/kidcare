<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kontak Kami - Posyandu Sehat</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" href="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" />
</head>

<body class="bg-gradient-to-b from-sky-50 to-white min-h-screen flex flex-col">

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
        <a href="{{ route('kontak.index') }}" class="text-sky-600 font-semibold underline">Hubungi Kami</a>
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

  <!-- 🔹 Hero -->
  <section class="w-full bg-gradient-to-r from-sky-100 via-white to-sky-50 py-32 px-6 md:px-16 mt-10">
    <div class="max-w-5xl mx-auto text-center space-y-6">
      <h1 class="text-4xl md:text-5xl font-extrabold text-sky-700">Hubungi Kami</h1>
      <p class="text-gray-600 max-w-3xl mx-auto text-lg">
        Kami siap membantu Anda! Jangan ragu untuk menghubungi Posyandu Sehat untuk pertanyaan, saran, atau informasi lebih lanjut.
      </p>
    </div>
  </section>

    <!-- 🔹 Konten Utama -->
<section class="w-full py-20 px-6 md:px-16">
  <div class="max-w-6xl mx-auto space-y-12">

    <!-- 🔹 Informasi Kontak (Desain Baru & Menarik) -->
<div>
  <h2 class="text-3xl font-bold text-sky-700 mb-6">Informasi Kontak</h2>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

    <!-- Card -->
    <div class="bg-white p-6 rounded-2xl shadow-lg border border-sky-100 hover:shadow-2xl hover:scale-105 transition transform duration-300">
      <div class="text-sky-600 text-4xl mb-4 text-center">📍</div>
      <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Alamat</h3>
      <p class="text-gray-600 text-center">
        Jl. Sejahtera No. 10<br>Kelurahan Harmoni<br>Kecamatan Sentosa, Indonesia
      </p>
    </div>

    <!-- Card -->
    <div class="bg-white p-6 rounded-2xl shadow-lg border border-sky-100 hover:shadow-2xl hover:scale-105 transition transform duration-300">
      <div class="text-sky-600 text-4xl mb-4 text-center">📞</div>
      <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Telepon</h3>
      <p class="text-gray-600 text-center">0821-5555-1234</p>
    </div>

    <!-- Card -->
    <div class="bg-white p-6 rounded-2xl shadow-lg border border-sky-100 hover:shadow-2xl hover:scale-105 transition transform duration-300">
      <div class="text-sky-600 text-4xl mb-4 text-center">✉️</div>
      <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Email</h3>
      <p class="text-gray-600 text-center">posyandusehat@gmail.com</p>
    </div>

    <!-- Card -->
    <div class="bg-white p-6 rounded-2xl shadow-lg border border-sky-100 hover:shadow-2xl hover:scale-105 transition transform duration-300">
      <div class="text-sky-600 text-4xl mb-4 text-center">⏰</div>
      <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Jam Operasional</h3>
      <ul class="text-gray-600 text-center space-y-1">
        <li>Senin–Jumat: 08.00–16.00</li>
        <li>Sabtu: 08.00–12.00</li>
        <li>Minggu: Tutup</li>
      </ul>
    </div>

  </div>
</div>


    <!-- 🔹 Form Kirim Pesan (Tetap di bawah) -->
    <div class="bg-white p-8 rounded-2xl shadow-lg">
      <h2 class="text-3xl font-bold text-sky-700 mb-6">Kirim Pesan</h2>

      <form method="POST" action="#">
        @csrf

        <div class="mb-5">
          <label class="text-gray-700 font-semibold">Nama Lengkap</label>
          <input type="text" class="w-full mt-2 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-sky-400" placeholder="Masukkan nama Anda" required>
        </div>

        <div class="mb-5">
          <label class="text-gray-700 font-semibold">Email</label>
          <input type="email" class="w-full mt-2 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-sky-400" placeholder="Masukkan email Anda" required>
        </div>

        <div class="mb-5">
          <label class="text-gray-700 font-semibold">Pesan</label>
          <textarea rows="5" class="w-full mt-2 px-4 py-3 border rounded-lg focus:ring-2 focus:ring-sky-400" placeholder="Tuliskan pesan Anda..." required></textarea>
        </div>

        <button class="w-full bg-sky-600 text-white py-3 rounded-lg font-semibold hover:bg-sky-700 transition">
          Kirim Pesan
        </button>
      </form>
    </div>

  </div>
</section>



  <!-- 🔹 Footer -->
  <footer class="bg-[#003D79] text-white text-center py-6 mt-auto">
    <p class="text-sm opacity-90">© 2025 Posyandu Sehat. Semua hak dilindungi.</p>
  </footer>

</body>
</html>
