<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tentang Kami - Posyandu Sehat</title>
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
            <button type="submit" class="px-4 py-2 border border-red-500 text-red-500 rounded-md hover:bg-red-100 font-semibold transition">Logout</button>
          </form>
        @endguest
      </div>
    </div>
  </nav>

  <!-- 🔹 Hero Section -->
  <section class="w-full bg-gradient-to-r from-sky-100 via-white to-sky-50 py-32 px-6 md:px-16 mt-10">
    <div class="max-w-5xl mx-auto text-center space-y-6">
      <h1 class="text-4xl md:text-5xl font-extrabold text-sky-700">Tentang Posyandu Sehat</h1>
      <p class="text-gray-600 max-w-3xl mx-auto text-lg">
        Posyandu Sehat adalah platform digital yang dirancang untuk mempermudah masyarakat, 
        kader, dan tenaga kesehatan dalam memantau pertumbuhan dan kesehatan ibu & anak.
      </p>
    </div>
  </section>

  <!-- 🔹 Misi & Visi -->
  <section class="w-full py-16 px-6 md:px-16">
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 items-center">
      <div class="space-y-5">
        <h2 class="text-3xl font-bold text-sky-700">Visi Kami</h2>
        <p class="text-gray-700 leading-relaxed">
          Menjadi solusi digital terpercaya dalam meningkatkan kesehatan ibu dan anak di Indonesia melalui pelayanan Posyandu yang lebih efektif, efisien, dan menyenangkan.
        </p>
        <h2 class="text-3xl font-bold text-sky-700 mt-8">Misi Kami</h2>
        <ul class="list-disc list-inside text-gray-700 space-y-2">
          <li>Memberdayakan kader Posyandu dengan teknologi digital yang mudah digunakan.</li>
          <li>Mempermudah orang tua dalam memantau pertumbuhan anak secara real-time.</li>
          <li>Meningkatkan kesadaran masyarakat tentang pentingnya gizi seimbang.</li>
          <li>Menjadi jembatan antara Posyandu, Puskesmas, dan masyarakat.</li>
        </ul>
      </div>

      <div class="flex justify-center">
        <img src="https://cdn-icons-png.flaticon.com/512/706/706164.png" 
             alt="Visi Misi" class="w-80 h-auto rounded-xl shadow-xl hover:scale-105 transition" />
      </div>
    </div>
  </section>

  <!-- 🔹 Tim Pengembang -->
  <section class="w-full bg-sky-50 py-20 px-6 md:px-16">
    <div class="max-w-6xl mx-auto text-center">
      <h2 class="text-3xl font-bold text-sky-700 mb-10">Tim Pengembang</h2>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
        <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
          <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="w-24 h-24 mx-auto rounded-full" />
          <h3 class="text-lg font-semibold text-sky-700 mt-4">Darmawati</h3>
          <p class="text-gray-600 text-sm">Project Manager</p>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
          <img src="https://cdn-icons-png.flaticon.com/512/4202/4202841.png" class="w-24 h-24 mx-auto rounded-full" />
          <h3 class="text-lg font-semibold text-sky-700 mt-4">Tim Kader</h3>
          <p class="text-gray-600 text-sm">UI/UX Designer</p>
        </div>

        <div class="bg-white rounded-2xl shadow-md p-6 hover:shadow-xl transition">
          <img src="https://cdn-icons-png.flaticon.com/512/4333/4333609.png" class="w-24 h-24 mx-auto rounded-full" />
          <h3 class="text-lg font-semibold text-sky-700 mt-4">Tim Posyandu</h3>
          <p class="text-gray-600 text-sm">Full Stack Developer</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 🔹 Nilai & Komitmen -->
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

  <!-- 🔹 Footer -->
  <footer class="bg-[#003D79] text-white text-center py-6 mt-auto">
    <p class="text-sm opacity-90">© 2025 Posyandu Sehat. Semua hak dilindungi.</p>
  </footer>
</body>
</html>
