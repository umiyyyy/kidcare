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


  <!-- 🔹 Hero Contact -->
  <section class="w-full relative py-32 px-6 md:px-16 mt-10"
           style="background-color: #f0f9ff; 
                  background-image: radial-gradient(#bae6fd 1px, transparent 0);
                  background-size: 25px 25px;">

    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-16 items-center">

      <!-- TEXT BAGIAN KIRI -->
      <div class="space-y-6 text-center md:text-left">

        <span
          class="inline-block px-4 py-1 text-sm font-semibold tracking-wider text-sky-700 uppercase bg-sky-200 rounded-full shadow-md">
          Hubungan & Bantuan
        </span>

        <h1 class="text-5xl md:text-6xl font-extrabold text-sky-700 leading-tight drop-shadow-sm">
          Hubungi <span class="text-sky-900">Kami</span>
        </h1>

        <p class="text-gray-600 text-xl leading-relaxed max-w-lg mx-auto md:mx-0">
          Kami siap membantu Anda! Jangan ragu untuk menghubungi Posyandu Sehat untuk pertanyaan,
          saran, atau informasi lebih lanjut.
        </p>

      </div>

      <!-- ILUSTRASI BAGIAN KANAN -->
      <div class="flex justify-center md:justify-end">
    <div class="relative w-full max-w-6xl aspect-video rounded-3xl bg-sky-200 shadow-2xl overflow-hidden p-8 border-4 border-sky-300">
        <!-- Menambahkan gambar yang mengikuti ukuran kotak -->
        <img src="foto.jpeg" alt="Ilustrasi Kontak" class="w-full h-full object-cover">
    </div>
</div>



    </div>
  </section>


  <!-- 🔹 Konten Utama -->
  <section class="w-full py-20 px-6 md:px-16">
    <div class="max-w-6xl mx-auto space-y-12">

      <!-- 🔹 Informasi Kontak -->
      <div>
        <h2 class="text-3xl font-bold text-sky-700 mb-6">Informasi Kontak</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

          <!-- Card 1 - Alamat -->
          <div class="bg-white p-6 rounded-2xl shadow-lg border border-sky-100 hover:shadow-2xl hover:scale-105 transition transform duration-300">
            <div class="flex justify-center mb-4">
              <div class="w-14 h-14 bg-gradient-to-br from-sky-400 to-sky-600 rounded-2xl flex items-center justify-center shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2.25c-3.727 0-6.75 3.022-6.75 6.75 0 5.25 6.75 12.75 6.75 12.75s6.75-7.5 6.75-12.75c0-3.728-3.023-6.75-6.75-6.75zm0 9.75a3 3 0 110-6 3 3 0 010 6z"/>
                </svg>
              </div>
            </div>
            <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Alamat</h3>
            <p class="text-gray-600 text-center">
              Jl. Hang Tuah<br>gg.Skb<br>
            </p>
          </div>

          <!-- Card 2 - Telepon -->
          <div class="bg-white p-6 rounded-2xl shadow-lg border border-sky-100 hover:shadow-2xl hover:scale-105 transition transform duration-300">
            <div class="flex justify-center mb-4">
              <div class="w-14 h-14 bg-gradient-to-br from-sky-400 to-sky-600 rounded-2xl flex items-center justify-center shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M2.25 4.5l2.1-.7a2.25 2.25 0 012.5.83l2 2.7a2.25 2.25 0 01-.14 2.86l-1.3 1.3c1.4 3 3.7 5.3 6.7 6.7l1.3-1.3a2.25 2.25 0 012.86-.14l2.6 1.6a2.25 2.25 0 01.83 2.46l-.7 2.1A2.25 2.25 0 0117.2 24C9 24 3 18 3 9.75A2.25 2.25 0 012.25 4.5z"/>
                </svg>
              </div>
            </div>
            <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Telepon</h3>
            <p class="text-gray-600 text-center">0821-5555-1234</p>
          </div>

          <!-- Card 3 - Email -->
          <div class="bg-white p-6 rounded-2xl shadow-lg border border-sky-100 hover:shadow-2xl hover:scale-105 transition transform duration-300">
            <div class="flex justify-center mb-4">
              <div class="w-14 h-14 bg-gradient-to-br from-sky-400 to-sky-600 rounded-2xl flex items-center justify-center shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M3 5.25A2.25 2.25 0 015.25 3h13.5A2.25 2.25 0 0121 5.25v13.5A2.25 2.25 0 0118.75 21H5.25A2.25 2.25 0 013 18.75V5.25zm9 6L4.5 6.75V18a.75.75 0 00.75.75h13.5A.75.75 0 0019.5 18V6.75L12 13.5 3.9 5.85 5.4 4.5h13.2l1.5 1.35z"/>
                </svg>
              </div>
            </div>
            <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Email</h3>
            <p class="text-gray-600 text-center">posyandusehat@gmail.com</p>
          </div>

          <!-- Card 4 - Jam Operasional -->
          <div class="bg-white p-6 rounded-2xl shadow-lg border border-sky-100 hover:shadow-2xl hover:scale-105 transition transform duration-300">
            <div class="flex justify-center mb-4">
              <div class="w-14 h-14 bg-gradient-to-br from-sky-400 to-sky-600 rounded-2xl flex items-center justify-center shadow-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M12 2.25a9.75 9.75 0 100 19.5 9.75 9.75 0 000-19.5zM12 6a.75.75 0 01.75.75v4.2l2.7 1.62a.75.75 0 11-.75 1.3l-3-1.8a.75.75 0 01-.37-.64V6.75A.75.75 0 0112 6z"/>
                </svg>
              </div>
            </div>
            <h3 class="text-xl font-bold text-gray-800 text-center mb-2">Jam Operasional</h3>
            <ul class="text-gray-600 text-center space-y-1">
              <li>Senin–Jumat: 08.00–16.00</li>
              <li>Sabtu: 08.00–12.00</li>
              <li>Minggu: Tutup</li>
            </ul>
          </div>

        </div>
      </div>


      <!-- 🔹 Form Kirim Pesan -->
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


  <!-- 🔹 Footer -->
  <footer class="bg-[#003D79] text-white text-center py-6 mt-auto">
    <p class="text-sm opacity-90">© 2025 Posyandu Sehat. Semua hak dilindungi.</p>
  </footer>

</body>
</html>
