<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu Gizi Anak</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Animasi fade-in & scale untuk menu-item */
    .menu-item {
      transition: all 0.5s ease;
    }
    .menu-item.opacity-0 {
      opacity: 0;
      transform: scale(0.95);
    }
    .menu-item:not(.opacity-0) {
      opacity: 1;
      transform: scale(1);
    }
  </style>
</head>
<body class="bg-gray-100 text-gray-800">

  <!-- Header / Navbar -->
  <nav class="bg-white/80 backdrop-blur-md shadow-md fixed w-full top-0 z-10">
    <div class="w-full px-6 md:px-12 py-4 flex justify-between items-center">
      <div class="flex items-center space-x-2">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" class="w-10" alt="Logo" />
        <h1 class="text-xl font-bold text-sky-700">Posyandu Sehat</h1>
      </div>

      <div class="space-x-6 hidden md:flex">
        <a href="{{ route('home') }}" class="text-gray-700 hover:text-sky-600 font-medium">Beranda</a>
        <a href="#" class="text-gray-700 hover:text-sky-600 font-medium">Konsultasi</a>
        <a href="#" class="text-gray-700 hover:text-sky-600 font-medium">Cek</a>
        <a href="#" class="text-gray-700 hover:text-sky-600 font-medium">Tentang</a>
        <a href="#" class="text-gray-700 hover:text-sky-600 font-medium">Kontak</a>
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

  <!-- Spacer -->
  <div class="pt-24"></div>

  <!-- Hero Section -->
  <section class="relative bg-cover bg-center h-64" style="background-image: url('https://img.freepik.com/free-photo/children-eating-healthy-food_23-2148394802.jpg');">
    <div class="absolute inset-0 bg-blue-700 bg-opacity-50 flex items-center justify-center">
      <h2 class="text-white text-4xl font-bold drop-shadow-lg">Menu Gizi Anak</h2>
    </div>
  </section>

  <!-- Konten Utama -->
  <main class="max-w-6xl mx-auto py-10 px-4">

    <!-- Filter Menu -->
    <div class="mb-6 flex flex-wrap gap-3">
      <button onclick="filterMenu('6–8 Bulan', this)" class="filter-btn px-4 py-2 bg-sky-500 text-white rounded-full transition duration-300 hover:bg-sky-600">6–8 Bulan</button>
      <button onclick="filterMenu('9–12 Bulan', this)" class="filter-btn px-4 py-2 bg-sky-500 text-white rounded-full transition duration-300 hover:bg-sky-600">9–12 Bulan</button>
      <button onclick="filterMenu('1–2 Tahun', this)" class="filter-btn px-4 py-2 bg-sky-500 text-white rounded-full transition duration-300 hover:bg-sky-600">1–2 Tahun</button>
      <button onclick="filterMenu('All', this)" class="filter-btn px-4 py-2 bg-gray-300 text-gray-800 rounded-full transition duration-300 hover:bg-gray-400">Semua</button>
    </div>

    <!-- Grid Menu -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
      @foreach([
        ['Omelet Sayur Mini', '6–8 Bulan', 'https://www.masakapahariini.com/wp-content/uploads/2021/04/omelet-sayur-mini.jpg'],
        ['Puree Kentang Wortel', '6–8 Bulan', 'https://www.masakapahariini.com/wp-content/uploads/2021/04/puree-kentang-wortel.jpg'],
        ['Tim Hati Ayam', '6–8 Bulan', 'https://www.masakapahariini.com/wp-content/uploads/2020/12/tim-hati-ayam.jpg'],
        ['Bubur Ayam Wortel', '9–12 Bulan', 'https://example.com/bubur-ayam-wortel.jpg'],
        ['Puding Buah', '1–2 Tahun', 'https://example.com/puding-buah.jpg']
      ] as $menu)
      <div class="bg-white rounded-xl shadow-md overflow-hidden transform transition duration-500 hover:scale-105 hover:shadow-2xl hover:bg-sky-50 menu-item" data-usia="{{ $menu[1] }}">
        <img src="{{ $menu[2] }}" alt="{{ $menu[0] }}" class="w-full h-48 object-cover">
        <div class="p-4">
          <h3 class="text-xl font-bold mb-2 text-blue-700 drop-shadow-sm">{{ $menu[0] }}</h3>
          <span class="inline-block bg-sky-200 text-sky-800 px-2 py-1 rounded-full text-sm font-medium mb-2">{{ $menu[1] }}</span>
          <p class="text-gray-600 mb-2">Menu bergizi untuk perkembangan anak sesuai usia.</p>
          <a href="#" class="text-blue-600 hover:underline font-medium">Lihat Resep →</a>
        </div>
      </div>
      @endforeach
    </div>
  </main>

  <!-- Script Filter & Active Button -->
  <script>
    const filterButtons = document.querySelectorAll('.filter-btn');

    function filterMenu(usia, btn) {
      const items = document.querySelectorAll('.menu-item');
      items.forEach(item => {
        if(usia === 'All' || item.dataset.usia === usia) {
          item.style.display = 'block';
          item.classList.add('opacity-0');
          setTimeout(() => item.classList.remove('opacity-0'), 50);
        } else {
          item.style.display = 'none';
        }
      });

      // Highlight tombol aktif
      filterButtons.forEach(b => {
        b.classList.remove('bg-blue-700', 'text-white');
        b.classList.add('bg-sky-500', 'text-white');
      });
      btn.classList.add('bg-blue-700', 'text-white');
    }
  </script>

  <!-- Footer -->
  <footer class="bg-blue-600 text-white text-center py-4 mt-8">
    <p>&copy; 2025 Sistem Monitoring Posyandu. Semua hak dilindungi.</p>
  </footer>

</body>
</html>
