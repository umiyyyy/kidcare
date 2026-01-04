<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Resep - {{ $menu['judul'] ?? 'Menu Tidak Ditemukan' }}</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

  <!-- HEADER -->
  <div class="w-full bg-white border-b flex items-center gap-3 px-4 py-3 shadow-sm">
    <span class="text-xl cursor-pointer" onclick="history.back()">‹</span>
    <p class="text-blue-700 font-semibold text-lg">Menu Gizi Anak</p>
  </div>

  <div class="max-w-7xl mx-auto mt-6">

    @if(isset($menu))
      <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <img src="/{{ $menu['gambar'] }}" alt="{{ $menu['judul'] }}" class="w-full max-h-[400px] object-cover rounded-lg" />

        <div class="p-6">
          <h1 class="text-3xl font-bold mb-2">{{ $menu['judul'] }}</h1>
          <div class="flex items-center gap-3 bg-gray-100 p-4 rounded-xl shadow-sm mb-6">
            <span class="text-2xl">🍽️</span>
            <div>
              <p class="font-semibold">Kategori: {{ $menu['kategori'] }}</p>
              <p class="text-gray-600 text-sm">Untuk usia: {{ $menu['usia'] }}</p>
            </div>
          </div>

          <!-- Tab Buttons -->
          <div class="flex gap-4 mb-5">
            <button class="tab-btn bg-teal-700 text-white px-6 py-2 rounded-full font-semibold" onclick="openTab(event, 'gizi')">Gizi</button>
            <button class="tab-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-semibold" onclick="openTab(event, 'bahan')">Bahan</button>
            <button class="tab-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-semibold" onclick="openTab(event, 'cara')">Cara</button>
          </div>

          <!-- Tab Contents -->
          <div id="gizi" class="tab-content grid grid-cols-2 md:grid-cols-3 gap-6 mb-6">
            @foreach($menu['gizi'] as $g)
            <div class="flex flex-col items-center bg-yellow-100 p-4 rounded-xl">
              <p class="text-xl">{{ $g['emoji'] }}</p>
              <h4 class="font-bold">{{ $g['label'] }}</h4>
              <p class="text-gray-600 text-sm">{{ $g['value'] }}</p>
            </div>
            @endforeach
          </div>

          <div id="bahan" class="tab-content hidden">
            <ul class="list-disc pl-6 space-y-2">
              @foreach($menu['bahan'] as $b)
                <li>{{ $b }}</li>
              @endforeach
            </ul>
          </div>

          <div id="cara" class="tab-content hidden">
            <ol class="list-decimal pl-6 space-y-2 text-gray-700">
              @foreach($menu['cara'] as $c)
                <li>{{ $c }}</li>
              @endforeach
            </ol>
          </div>

        </div>
      </div>
    @else
      <p class="text-center text-red-500 mt-6">Menu tidak ditemukan.</p>
    @endif

  </div>

  <!-- Footer -->
  <footer class="bg-[#003D79] text-white text-center py-6 mt-12">
    <p class="text-sm opacity-90">© 2025 Posyandu Sehat. Semua hak dilindungi.</p>
  </footer>

  <script>
    function openTab(event, tabName) {
      document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
      document.getElementById(tabName).classList.remove('hidden');

      document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('bg-teal-700', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
      });

      event.target.classList.remove('bg-gray-200', 'text-gray-700');
      event.target.classList.add('bg-teal-700', 'text-white');
    }

    // Set tab default ke Gizi
    document.addEventListener('DOMContentLoaded', () => {
      const defaultTab = document.querySelector('.tab-btn');
      if(defaultTab) defaultTab.click();
    });
  </script>

</body>
</html>
