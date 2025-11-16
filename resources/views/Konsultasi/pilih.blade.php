<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pilih Paket Konsultasi - Posyandu Sehat</title>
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
        <a href="{{ route('kontak.index') }}" class="hover:underline">Hubungi Kami</a>
      </div>

      <div class="space-x-3 flex items-center">
        @guest
          <a href="{{ route('login') }}" class="px-4 py-2 bg-sky-500 text-white rounded-md hover:bg-sky-600 font-semibold transition">Login</a>
          <a href="{{ route('register') }}" class="px-4 py-2 border border-sky-400 text-sky-600 rounded-md hover:bg-sky-50 font-semibold transition">Daftar</a>
        @else
          <span class="text-gray-800 font-semibold">Halo, {{ Auth::user()->name }}!</span>
          <form method="POST" action="{{ route('logout') }}" class="inline">@csrf
            <button type="submit" class="px-4 py-2 border border-red-500 text-red-500 rounded-md hover:bg-red-100 font-semibold transition">
              Logout
            </button>
          </form>
        @endguest
      </div>
    </div>
  </nav>

  <!-- 🔹 Hero -->
  <section class="w-full bg-gradient-to-r from-sky-100 via-white to-sky-50 py-32 px-6 md:px-16 mt-10">
    <div class="max-w-4xl mx-auto text-center space-y-6">
      <h1 class="text-5xl font-extrabold text-sky-700">Detail Paket Konsultasi</h1>
      <p class="text-gray-600 text-lg max-w-2xl mx-auto">
        Lihat informasi lengkap paket konsultasi yang Anda pilih.
      </p>
    </div>
  </section>

  <!-- 🔹 Card Detail Paket (lebih cantik) -->
  <section class="w-full py-20 px-6 md:px-16">
    <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-2xl border border-sky-100 p-12
                hover:shadow-[0_0_30px_rgba(14,165,233,0.2)] transition">

      <!-- Nama Paket -->
      <h2 class="text-4xl font-extrabold text-sky-700 text-center mb-6 drop-shadow">
        {{ $paket->nama_paket }}
      </h2>

      <!-- Icon -->
      <div class="flex justify-center mb-6">
        <div class="w-28 h-28 bg-sky-100 flex justify-center items-center rounded-2xl shadow-lg border border-sky-200">
          <img src="https://www.svgrepo.com/show/532444/health.svg" class="w-16 opacity-90">
        </div>
      </div>

      <!-- Deskripsi -->
      <p class="text-gray-700 leading-relaxed text-center text-lg mb-8 px-4">
        {{ $paket->deskripsi ?? 'Layanan konsultasi kesehatan ibu & anak oleh tenaga ahli Posyandu.' }}
      </p>

      <!-- Harga -->
      <p class="text-sky-600 font-extrabold text-5xl text-center mb-10 drop-shadow tracking-wide">
        Rp {{ number_format($paket->harga, 0, ',', '.') }}
      </p>

      <!-- Tombol -->
      <form action="{{ route('konsultasi.bayar') }}" method="POST" class="text-center">
        @csrf
        <input type="hidden" name="paket_id" value="{{ $paket->id }}">

        <button type="submit"
          class="px-10 py-4 bg-gradient-to-r from-sky-500 to-sky-600 hover:from-sky-600 hover:to-sky-700
                 text-white rounded-xl text-xl font-bold transition transform hover:scale-105
                 shadow-xl hover:shadow-2xl">
          Lanjut Pembayaran
        </button>
      </form>

    </div>
  </section>

  <!-- 🔹 Footer -->
  <footer class="bg-[#003D79] text-white text-center py-6 mt-auto">
    <p class="text-sm opacity-90">© 2025 Posyandu Sehat. Semua hak dilindungi.</p>
  </footer>

</body>
</html>
