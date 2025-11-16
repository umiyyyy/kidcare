<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Posyandu Sehat - Pantau Kesehatan Ibu & Anak</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link
    rel="icon"
    href="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png"
  />

  <script>
    // Smooth scroll navigasi
    document.addEventListener("DOMContentLoaded", function () {
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener("click", function (e) {
          e.preventDefault();
          document.querySelector(this.getAttribute("href")).scrollIntoView({
            behavior: "smooth"
          });
        });
      });
    });
  </script>

  <style>
    @keyframes bounce-slow {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-8px); }
    }
    .animate-bounce-slow {
      animation: bounce-slow 3s infinite;
    }
  </style>
</head>

<body class="bg-gradient-to-b from-sky-100 to-white min-h-screen flex flex-col">

  <!-- 🔹 Navbar -->
  <nav class="bg-white/80 backdrop-blur-md shadow-md fixed w-full top-0 z-10">
    <div class="w-full px-6 md:px-12 py-4 flex justify-between items-center">
      <div class="flex items-center space-x-2">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" class="w-10" alt="Logo" />
        <h1 class="text-xl font-bold text-sky-700">Posyandu Sehat</h1>
      </div>

      <div class="space-x-6 hidden md:flex">
        <a href="#beranda" class="text-gray-700 hover:text-sky-600 font-medium">Beranda</a>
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
<section id="beranda" 
  class="relative w-full flex flex-col md:flex-row items-center justify-between px-6 md:px-16 pt-32 md:pt-40 pb-20 overflow-hidden">

  <!-- 🔮 Background Gradient + Floating Light -->
  <div class="absolute inset-0 bg-gradient-to-br from-sky-100 via-white to-sky-200 -z-10"></div>

  <!-- Efek cahaya animasi -->
  <div class="absolute w-96 h-96 bg-sky-300/40 rounded-full blur-3xl top-0 left-[-5%] animate-move1 -z-10"></div>
  <div class="absolute w-80 h-80 bg-sky-400/30 rounded-full blur-3xl bottom-0 right-[-5%] animate-move2 -z-10"></div>
  <div class="absolute w-72 h-72 bg-indigo-300/30 rounded-full blur-3xl top-[40%] right-[30%] animate-move3 -z-10"></div>

  <div class="md:w-1/2 space-y-6 z-10">
    <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 leading-tight">
      Pantau Pertumbuhan dan Kesehatan Anak<br />
      bersama <span class="text-sky-600">Posyandu Sehat</span>
    </h1>
    <p class="text-gray-600 text-lg">
      Platform digital yang membantu orang tua dan kader Posyandu memantau tumbuh kembang anak secara mudah, cepat, dan akurat.
    </p>

    <div class="space-x-3">
      @guest
      <a href="{{ route('register') }}" class="px-6 py-3 bg-sky-500 hover:bg-sky-600 text-white rounded-lg font-semibold transition">Mulai Sekarang</a>
      <a href="#fitur" class="px-6 py-3 border border-sky-400 text-sky-600 rounded-lg font-semibold hover:bg-sky-50 transition">Pelajari Lebih Lanjut</a>
      @else
      <span class="text-gray-700 font-semibold">Selamat datang, {{ Auth::user()->name }}!</span>
      @endguest
    </div>
  </div>

  <div class="md:w-1/2 mt-10 md:mt-0 flex justify-center relative z-10">
    <div class="absolute bg-sky-200/40 w-72 h-72 rounded-full blur-3xl top-10 right-10 -z-10"></div>
    <img src="posyandu.png" alt="Ibu dan Anak" class="w-100 max-w-sm mx-auto drop-shadow-xl animate-bounce-slow" />
  </div>
</section>


   <!-- 🔹 Gizi Seimbang Section (Versi Card Grid) -->
<section id="gizi" class="w-full bg-gradient-to-b from-sky-50 via-white to-sky-100 py-24 px-6 md:px-16">
  <div class="max-w-6xl mx-auto text-center mb-14">
    <h2 class="text-3xl md:text-4xl font-extrabold text-sky-700 mb-4">Informasi Gizi Seimbang 🍎</h2>
    <p class="text-gray-600 max-w-3xl mx-auto">
      Dapatkan berbagai informasi seputar makanan bergizi dan pola makan sehat untuk menunjang tumbuh kembang anak dan kesehatan keluarga Anda.
    </p>
  </div>

  <!-- Grid Card -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 max-w-6xl mx-auto">

    <!-- Card 1 -->
    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl overflow-hidden transition hover:-translate-y-1 duration-300">
      <div class="relative">
        <img src="https://www.masakapahariini.com/wp-content/uploads/2020/02/resep-sayur-bayam-telur-puyuh.jpg" 
             alt="Sayur Bayam Telur Puyuh" 
             class="w-full h-52 object-cover">
        <div class="absolute top-3 left-3 bg-sky-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
          Vitamin & Mineral
        </div>
      </div>
      <div class="p-5 text-left">
        <h3 class="font-semibold text-lg text-sky-700">Sayur Bayam Telur Puyuh</h3>
        <p class="text-gray-600 text-sm mt-2">
          Kaya vitamin A, zat besi, dan protein hewani yang mendukung daya tahan tubuh anak.
        </p>
        <div class="pt-4">
          <a href="{{ route('gizi.index') }}" 
             class="text-sky-600 font-semibold hover:underline">Baca Selengkapnya →</a>
        </div>
      </div>
    </div>

    <!-- Card 2 -->
    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl overflow-hidden transition hover:-translate-y-1 duration-300">
      <div class="relative">
        <img src="https://www.masakapahariini.com/wp-content/uploads/2020/04/sop-ayam-bening.jpg" 
             alt="Sup Ayam Wortel" 
             class="w-full h-52 object-cover">
        <div class="absolute top-3 left-3 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
          Protein Hewani
        </div>
      </div>
      <div class="p-5 text-left">
        <h3 class="font-semibold text-lg text-sky-700">Sup Ayam Wortel</h3>
        <p class="text-gray-600 text-sm mt-2">
          Mengandung protein, vitamin A, dan mineral penting untuk pertumbuhan tulang dan otot anak.
        </p>
        <div class="pt-4">
          <a href="{{ route('gizi.index') }}" 
             class="text-sky-600 font-semibold hover:underline">Baca Selengkapnya →</a>
        </div>
      </div>
    </div>

    <!-- Card 3 -->
    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl overflow-hidden transition hover:-translate-y-1 duration-300">
      <div class="relative">
        <img src="https://www.masakapahariini.com/wp-content/uploads/2022/04/nasi-tim-ayam-brokoli.jpg" 
             alt="Nasi Tim Ayam Brokoli" 
             class="w-full h-52 object-cover">
        <div class="absolute top-3 left-3 bg-yellow-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
          Karbo & Serat
        </div>
      </div>
      <div class="p-5 text-left">
        <h3 class="font-semibold text-lg text-sky-700">Nasi Tim Ayam Brokoli</h3>
        <p class="text-gray-600 text-sm mt-2">
          Kombinasi karbohidrat dan serat yang seimbang untuk energi dan pencernaan sehat.
        </p>
        <div class="pt-4">
          <a href="{{ route('gizi.index') }}" 
             class="text-sky-600 font-semibold hover:underline">Baca Selengkapnya →</a>
        </div>
      </div>
    </div>

  </div>

  <!-- Tombol Lihat Semua -->
  <div class="text-center mt-12">
    <a href="{{ route('gizi.index') }}" 
       class="px-6 py-3 bg-sky-500 text-white font-semibold rounded-lg shadow-md hover:bg-sky-600 transition">
      Jelajahi Lebih Banyak Informasi Gizi
    </a>
  </div>
</section>

<!-- 🔹 Informasi Stunting Section (Desain Baru) -->
<section id="stunting" class="w-full bg-gradient-to-r from-sky-100 via-white to-green-100 py-24 px-6 md:px-16">
  <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-10">

    <!-- 🩺 Teks Kiri -->
    <div class="md:w-1/2 space-y-6">
      <p class="text-green-600 font-semibold uppercase tracking-wide">Cegah Stunting, Mulai Sekarang</p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 leading-snug">
        Wujudkan Generasi Sehat dan Cerdas <br class="hidden md:block" />
        dengan Pemenuhan Gizi Seimbang.
      </h2>
      <p class="text-gray-700 leading-relaxed">
        Stunting adalah kondisi gagal tumbuh akibat kekurangan gizi jangka panjang pada anak di bawah usia lima tahun.  
        Dengan pola makan seimbang, sanitasi yang baik, dan pemantauan pertumbuhan di Posyandu, stunting dapat dicegah sejak dini.
      </p>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-gray-700">
        <div class="flex items-center space-x-2 bg-white/70 rounded-lg p-3 shadow-sm">
          <span class="text-green-500 text-xl">🍎</span>
          <span>Asupan gizi lengkap setiap hari</span>
        </div>
        <div class="flex items-center space-x-2 bg-white/70 rounded-lg p-3 shadow-sm">
          <span class="text-green-500 text-xl">🧸</span>
          <span>Pantau tinggi & berat badan anak</span>
        </div>
        <div class="flex items-center space-x-2 bg-white/70 rounded-lg p-3 shadow-sm">
          <span class="text-green-500 text-xl">💧</span>
          <span>Jaga kebersihan dan sanitasi</span>
        </div>
        <div class="flex items-center space-x-2 bg-white/70 rounded-lg p-3 shadow-sm">
          <span class="text-green-500 text-xl">👩‍⚕️</span>
          <span>Konsultasi rutin di Posyandu</span>
        </div>
      </div>

      <div class="pt-4">
        <a href="{{ route('stunting.index') }}" 
           class="inline-block px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg shadow-md transition">
          Lihat Panduan Pencegahan Stunting
        </a>
      </div>
    </div>

    <!-- 🖼️ Gambar Kanan -->
    <div class="md:w-1/2 flex justify-center">
      <div class="relative">
        <div class="absolute bg-green-200/50 w-72 h-72 rounded-full blur-3xl -top-10 -right-10 -z-10"></div>
        <img src="bayistunting.jpg" 
             alt="Cegah Stunting Anak" 
             class="rounded-2xl shadow-2xl w-full max-w-md hover:scale-105 transition duration-500" />
      </div>
    </div>
  </div>
</section>



  <!-- 🔹 Fitur Utama -->
  <section id="fitur" class="w-full bg-white py-20 px-6 md:px-16">
    <h2 class="text-3xl font-bold text-center text-sky-700 mb-12">Fitur Utama</h2>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
      <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">
        <img src="https://cdn-icons-png.flaticon.com/512/3524/3524659.png" class="w-14 mx-auto mb-3" />
        <h3 class="font-semibold text-sky-700 text-lg">Jadwal Posyandu</h3>
        <p class="text-sm text-gray-600 mt-2">Lihat jadwal kegiatan Posyandu di wilayahmu.</p>
      </div>

      <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">
        <img src="https://cdn-icons-png.flaticon.com/512/2966/2966486.png" class="w-14 mx-auto mb-3" />
        <h3 class="font-semibold text-sky-700 text-lg">Jadwal Imunisasi</h3>
        <p class="text-sm text-gray-600 mt-2">Ketahui jadwal imunisasi anak sesuai usia.</p>
      </div>

      <a href="{{ route('gizi.index') }}" class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition block hover:-translate-y-1 transform duration-300">
        <img src="https://cdn-icons-png.flaticon.com/512/3081/3081939.png" class="w-14 mx-auto mb-3" />
        <h3 class="font-semibold text-sky-700 text-lg">Menu Gizi Anak</h3>
        <p class="text-sm text-gray-600 mt-2">Dapatkan rekomendasi menu sehat setiap hari.</p>
      </a>

      <div class="bg-white rounded-2xl shadow-lg p-6 hover:shadow-2xl transition">
        <img src="https://cdn-icons-png.flaticon.com/512/4472/4472581.png" class="w-14 mx-auto mb-3" />
        <h3 class="font-semibold text-sky-700 text-lg">Grafik Pertumbuhan</h3>
        <p class="text-sm text-gray-600 mt-2">Pantau pertumbuhan anak dengan visual menarik.</p>
      </div>
    </div>
  </section>

  <!-- 🔹 Kenapa Harus Posyandu Sehat -->
  <section id="manfaat" class="w-full bg-white py-20 px-6 md:px-16">
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-14">
      Kenapa Harus Posyandu Sehat?
    </h2>

    <div class="grid md:grid-cols-2 gap-10 max-w-5xl mx-auto">
      <div class="flex items-center bg-yellow-50 p-5 rounded-xl shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
        <div class="bg-yellow-400 p-3 rounded-lg text-white mr-4">
          <img src="https://cdn-icons-png.flaticon.com/512/1170/1170678.png" class="w-7 h-7" />
        </div>
        <div>
          <h3 class="font-semibold text-gray-800 text-lg">Mudah Digunakan</h3>
          <p class="text-gray-600 text-sm">Desain ramah pengguna untuk semua usia, termasuk kader dan orang tua.</p>
        </div>
      </div>

      <div class="flex items-center bg-green-50 p-5 rounded-xl shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
        <div class="bg-green-400 p-3 rounded-lg text-white mr-4">
          <img src="https://cdn-icons-png.flaticon.com/512/1828/1828884.png" class="w-7 h-7" />
        </div>
        <div>
          <h3 class="font-semibold text-gray-800 text-lg">Desain Menarik</h3>
          <p class="text-gray-600 text-sm">Warna dan tampilan yang ceria untuk menarik perhatian anak-anak dan orang tua.</p>
        </div>
      </div>

      <div class="flex items-center bg-pink-50 p-5 rounded-xl shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
        <div class="bg-pink-400 p-3 rounded-lg text-white mr-4">
          <img src="https://cdn-icons-png.flaticon.com/512/565/565547.png" class="w-7 h-7" />
        </div>
        <div>
          <h3 class="font-semibold text-gray-800 text-lg">Aman Digunakan</h3>
          <p class="text-gray-600 text-sm">Data anak dan pengguna tersimpan dengan aman di sistem.</p>
        </div>
      </div>

      <div class="flex items-center bg-blue-50 p-5 rounded-xl shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
        <div class="bg-blue-400 p-3 rounded-lg text-white mr-4">
          <img src="https://cdn-icons-png.flaticon.com/512/1828/1828817.png" class="w-7 h-7" />
        </div>
        <div>
          <h3 class="font-semibold text-gray-800 text-lg">Mendukung Semua Usia</h3>
          <p class="text-gray-600 text-sm">Cocok digunakan oleh kader, orang tua, dan tenaga kesehatan.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 🔹 Rekomendasi Gizi -->
  <section id="rekomendasi" class="w-full bg-white py-16 px-6 md:px-16">
    <h2 class="text-3xl font-bold text-center text-sky-700 mb-10">Rekomendasi Gizi Hari Ini 🍎</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <div class="bg-sky-50 rounded-xl shadow-lg overflow-hidden hover:scale-105 transition">
        <img src="https://www.masakapahariini.com/wp-content/uploads/2020/02/resep-sayur-bayam-telur-puyuh.jpg" class="w-full h-56 object-cover" />
        <div class="p-4">
          <h3 class="font-semibold text-lg text-sky-700">Sayur Bayam Telur Puyuh</h3>
          <p class="text-gray-600 text-sm mt-2">Penuh vitamin A dan zat besi untuk daya tahan tubuh anak.</p>
        </div>
      </div>
      <div class="bg-sky-50 rounded-xl shadow-lg overflow-hidden hover:scale-105 transition">
        <img src="https://www.masakapahariini.com/wp-content/uploads/2020/04/sop-ayam-bening.jpg" class="w-full h-56 object-cover" />
        <div class="p-4">
          <h3 class="font-semibold text-lg text-sky-700">Sup Ayam Wortel</h3>
          <p class="text-gray-600 text-sm mt-2">Lezat dan kaya nutrisi untuk pertumbuhan tulang anak.</p>
        </div>
      </div>
    </div>
  </section>
  <!-- 🔹 Jadwal Posyandu Section -->
<section id="jadwal" class="w-full bg-gradient-to-r from-sky-50 via-white to-sky-100 py-24 px-6 md:px-16">
  <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-10">

    <!-- 📅 Gambar Ilustrasi -->
    <div class="md:w-1/2 flex justify-center order-2 md:order-1">
      <div class="relative">
        <div class="absolute bg-sky-200/50 w-72 h-72 rounded-full blur-3xl -top-10 -left-10 -z-10"></div>
        <img src="posyandu2.jpeg" 
             alt="Jadwal Posyandu" 
             class="rounded-2xl shadow-2xl w-full max-w-md hover:scale-105 transition duration-500" />
      </div>
    </div>

    <!-- 🩺 Teks Informasi -->
    <div class="md:w-1/2 space-y-6 order-1 md:order-2">
      <p class="text-sky-600 font-semibold uppercase tracking-wide">Jadwal Posyandu</p>
      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 leading-snug">
        Cek Jadwal Posyandu di Wilayahmu<br class="hidden md:block" />
        dan Pastikan Kehadiran Anak Tepat Waktu!
      </h2>
      <p class="text-gray-700 leading-relaxed">
        Dengan fitur jadwal Posyandu, Anda dapat mengetahui kapan waktu kegiatan 
        penimbangan, imunisasi, serta pemeriksaan kesehatan ibu dan anak. 
        Jadwal diperbarui secara berkala oleh kader setempat agar Anda tidak tertinggal informasi penting.
      </p>

      <ul class="text-gray-700 space-y-2">
        <li class="flex items-center"><span class="text-sky-500 text-xl mr-2">📆</span> Lihat jadwal Posyandu di wilayah Anda</li>
        <li class="flex items-center"><span class="text-sky-500 text-xl mr-2">📍</span> Informasi lokasi dan petugas yang bertugas</li>
        <li class="flex items-center"><span class="text-sky-500 text-xl mr-2">🔔</span> Notifikasi pengingat sebelum jadwal dimulai</li>
      </ul>

      <!-- Tambahan Tombol Langsung ke Jadwal Posyandu di Hero Section -->
<div class="mt-4">
  <a href="{{ route('jadwal.index') }}" 
     class="inline-block px-6 py-3 bg-green-500 hover:bg-green-600 text-white font-semibold rounded-lg shadow-md transition">
    Cek Jadwal Posyandu Sekarang
  </a>
</div>

    </div>
  </div>
</section>

<!-- 🔹 Informasi Grafik Pertumbuhan -->
<section id="grafik" class="relative w-full py-24 bg-gradient-to-b from-sky-50 to-white overflow-hidden z-0">
  <!-- Background dekoratif -->
  <div class="absolute top-0 left-0 w-96 h-96 bg-sky-200/40 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2 z-0"></div>
  <div class="absolute bottom-0 right-0 w-96 h-96 bg-sky-100/50 rounded-full blur-3xl translate-x-1/2 translate-y-1/2 z-0"></div>

  <div class="max-w-4xl mx-auto text-center relative z-10">
    <!-- Judul dan Subjudul -->
    <p class="text-sky-600 font-semibold uppercase tracking-widest mb-3">Informasi Grafik Pertumbuhan</p>
    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-800 mb-6">
      Pantau Tumbuh Kembang Anak Lebih Mudah
    </h2>
    <p class="text-gray-600 max-w-2xl mx-auto leading-relaxed mb-12">
      Fitur ini membantu Anda memantau perkembangan berat badan dan tinggi badan anak setiap bulan, 
      lengkap dengan grafik pertumbuhan interaktif dan status gizi otomatis sesuai standar WHO.
    </p>

    <!-- Kartu Utama -->
    <div class="relative flex justify-center z-20">
      <div class="bg-white shadow-2xl rounded-3xl p-10 md:p-14 pt-16 border border-sky-100 hover:shadow-sky-200/70 transition duration-500 w-full max-w-2xl relative">
        
        <!-- Ikon di dalam kartu (tidak akan menembus) -->
        <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-sky-500 text-white w-20 h-20 rounded-full flex items-center justify-center shadow-lg z-30 border-4 border-white">
          <span class="text-3xl">📊</span>
        </div>

        <div class="mt-10 space-y-5 text-center relative z-20">
          <ul class="text-gray-700 text-left inline-block mx-auto space-y-3">
            <li class="flex items-center"><span class="text-sky-500 text-xl mr-3">📈</span> Lihat grafik tinggi & berat badan anak setiap bulan</li>
            <li class="flex items-center"><span class="text-sky-500 text-xl mr-3">📆</span> Pantauan otomatis dari hasil penimbangan Posyandu</li>
            <li class="flex items-center"><span class="text-sky-500 text-xl mr-3">🧒</span> Status gizi anak berdasarkan standar WHO</li>
            <li class="flex items-center"><span class="text-sky-500 text-xl mr-3">📥</span> Unduh laporan pertumbuhan anak dalam format PDF</li>
          </ul>

          <div class="pt-6">
            <a href="{{ route('grafik.index') }}" 
               class="inline-block px-8 py-3 bg-sky-500 hover:bg-sky-600 text-white font-semibold rounded-xl shadow-md transition">
              Buka Grafik Pertumbuhan
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
s


  <!-- 🔹 Testimoni -->
  <section id="testimoni" class="w-full bg-sky-50 py-20 px-6 md:px-16">
    <h2 class="text-3xl font-bold text-center text-sky-700 mb-10">Apa Kata Mereka 💬</h2>
    <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
      <div class="bg-white shadow-lg rounded-xl p-6 text-center">
        <p class="text-gray-600 italic">“Sekarang pencatatan anak jadi jauh lebih mudah dan cepat!”</p>
        <h4 class="mt-3 font-semibold text-sky-700">Bu Rina – Kader Posyandu Melati</h4>
      </div>
      <div class="bg-white shadow-lg rounded-xl p-6 text-center">
        <p class="text-gray-600 italic">“Suka banget sama tampilannya, mudah dipakai dan informatif.”</p>
        <h4 class="mt-3 font-semibold text-sky-700">Ibu Dita – Orang Tua Balita</h4>
      </div>
      <div class="bg-white shadow-lg rounded-xl p-6 text-center">
        <p class="text-gray-600 italic">“Membantu kami di lapangan mencatat data dengan efisien.”</p>
        <h4 class="mt-3 font-semibold text-sky-700">Pak Arif – Petugas Puskesmas</h4>
      </div>
    </div>
  </section>

  <!-- 🔹 Tentang -->
  <section id="tentang" class="w-full py-20 px-6 md:px-16">
    <h2 class="text-3xl font-bold text-center text-sky-700 mb-6">Tentang Kami</h2>
    <p class="text-gray-700 text-lg text-center max-w-3xl mx-auto">
      Posyandu Sehat adalah platform digital yang dikembangkan untuk membantu kader dan masyarakat
      dalam meningkatkan pelayanan kesehatan ibu & anak di Indonesia.
    </p>
  </section>

  <!-- 🔹 Kontak (Desain Baru) -->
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
