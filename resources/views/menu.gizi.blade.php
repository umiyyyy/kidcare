@extends('layouts.app')

@section('title', 'Menu Gizi Anak')

@section('content')
<!-- 🔹 Hero Section -->
<section class="relative bg-cover bg-center h-64 md:h-72" 
    style="background-image: url('https://img.freepik.com/free-photo/children-eating-healthy-food_23-2148394802.jpg');">
    <div class="absolute inset-0 bg-sky-900/60"></div>
    <div class="relative z-10 flex flex-col items-center justify-center h-full text-white text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-3">Menu Gizi Anak</h1>
        <p class="text-sm flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:underline text-gray-100">Beranda</a>
            <span>›</span>
            <span class="opacity-80">Menu Gizi Anak</span>
        </p>
    </div>
</section>

<!-- 🔹 Konten Utama -->
<section class="max-w-7xl mx-auto py-16 px-4 md:px-6">
    <!-- Judul -->
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-sky-700">🍎 Pilihan Menu Gizi Seimbang</h2>
        <p class="text-gray-600 mt-2">Temukan menu MPASI dan makanan sehat untuk anak sesuai usianya</p>
    </div>

    <!-- Tabs -->
    <div class="flex flex-wrap justify-center gap-3 mb-10">
        <button class="tab-btn bg-sky-500 text-white px-6 py-2 rounded-full font-semibold shadow-sm hover:shadow-md transition-all duration-300"
                onclick="showTab(event, '6-8')">6–8 Bulan</button>
        <button class="tab-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-semibold hover:bg-sky-100 transition-all duration-300"
                onclick="showTab(event, '9-11')">9–11 Bulan</button>
        <button class="tab-btn bg-gray-200 text-gray-700 px-6 py-2 rounded-full font-semibold hover:bg-sky-100 transition-all duration-300"
                onclick="showTab(event, '12+')">12+ Bulan</button>
    </div>

    <!-- 🔸 Tab 6–8 Bulan -->
    <div id="tab-6-8" class="tab-content grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach([
            ['Omelet Sayur Mini', 'https://www.masakapahariini.com/wp-content/uploads/2021/04/omelet-sayur-mini.jpg', 'MPASI 6–8 Bulan'],
            ['Puree Kentang Wortel', 'https://www.masakapahariini.com/wp-content/uploads/2021/04/puree-kentang-wortel.jpg', 'MPASI 6–8 Bulan'],
            ['Tim Hati Ayam', 'https://www.masakapahariini.com/wp-content/uploads/2020/12/tim-hati-ayam.jpg', 'MPASI 6–8 Bulan']
        ] as $menu)
        <article class="bg-white rounded-2xl shadow-md hover:shadow-lg overflow-hidden transition-all duration-300">
            <img src="{{ $menu[1] }}" alt="{{ $menu[0] }}" class="w-full h-52 object-cover">
            <div class="p-6">
                <div class="flex items-center text-sm text-gray-500 mb-3 gap-3">
                    <span class="bg-sky-100 text-sky-700 px-3 py-1 rounded-full text-xs font-semibold">13 Nov 2025</span>
                    <span>👁️ 1.4K</span>
                </div>
                <h3 class="font-bold text-lg text-sky-700 mb-2">{{ $menu[0] }}</h3>
                <p class="text-gray-600 text-sm mb-4">{{ $menu[2] }}</p>
                <a href="#" class="inline-block px-4 py-2 bg-sky-500 text-white text-sm rounded-lg font-semibold hover:bg-sky-600 transition">
                    Baca Selengkapnya →
                </a>
            </div>
        </article>
        @endforeach
    </div>

    <!-- 🔸 Tab 9–11 Bulan -->
    <div id="tab-9-11" class="tab-content hidden grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach([
            ['Nasi Bubur Ayam Bayam', 'https://www.masakapahariini.com/wp-content/uploads/2021/03/nasi-bubur-bayam.jpg', 'MPASI 9–11 Bulan'],
            ['Sup Daging Sayur', 'https://www.masakapahariini.com/wp-content/uploads/2021/04/sup-daging-sayur.jpg', 'MPASI 9–11 Bulan']
        ] as $menu)
        <article class="bg-white rounded-2xl shadow-md hover:shadow-lg overflow-hidden transition-all duration-300">
            <img src="{{ $menu[1] }}" alt="{{ $menu[0] }}" class="w-full h-52 object-cover">
            <div class="p-6">
                <div class="flex items-center text-sm text-gray-500 mb-3 gap-3">
                    <span class="bg-sky-100 text-sky-700 px-3 py-1 rounded-full text-xs font-semibold">13 Nov 2025</span>
                    <span>👁️ 1.2K</span>
                </div>
                <h3 class="font-bold text-lg text-sky-700 mb-2">{{ $menu[0] }}</h3>
                <p class="text-gray-600 text-sm mb-4">{{ $menu[2] }}</p>
                <a href="#" class="inline-block px-4 py-2 bg-sky-500 text-white text-sm rounded-lg font-semibold hover:bg-sky-600 transition">
                    Baca Selengkapnya →
                </a>
            </div>
        </article>
        @endforeach
    </div>

    <!-- 🔸 Tab 12+ Bulan -->
    <div id="tab-12+" class="tab-content hidden grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach([
            ['Bubur Ikan Lezat', 'https://www.masakapahariini.com/wp-content/uploads/2020/04/bubur-ikan.jpg', 'MPASI 12+ Bulan'],
            ['Sup Ayam Wortel', 'https://www.masakapahariini.com/wp-content/uploads/2020/04/sop-ayam-bening.jpg', 'MPASI 12+ Bulan']
        ] as $menu)
        <article class="bg-white rounded-2xl shadow-md hover:shadow-lg overflow-hidden transition-all duration-300">
            <img src="{{ $menu[1] }}" alt="{{ $menu[0] }}" class="w-full h-52 object-cover">
            <div class="p-6">
                <div class="flex items-center text-sm text-gray-500 mb-3 gap-3">
                    <span class="bg-sky-100 text-sky-700 px-3 py-1 rounded-full text-xs font-semibold">13 Nov 2025</span>
                    <span>👁️ 980</span>
                </div>
                <h3 class="font-bold text-lg text-sky-700 mb-2">{{ $menu[0] }}</h3>
                <p class="text-gray-600 text-sm mb-4">{{ $menu[2] }}</p>
                <a href="#" class="inline-block px-4 py-2 bg-sky-500 text-white text-sm rounded-lg font-semibold hover:bg-sky-600 transition">
                    Baca Selengkapnya →
                </a>
            </div>
        </article>
        @endforeach
    </div>
</section>

<script>
function showTab(event, age) {
    document.querySelectorAll('.tab-content').forEach(tab => tab.classList.add('hidden'));
    document.getElementById('tab-' + age).classList.remove('hidden');

    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('bg-sky-500', 'text-white');
        btn.classList.add('bg-gray-200', 'text-gray-700');
    });

    event.target.classList.add('bg-sky-500', 'text-white');
    event.target.classList.remove('bg-gray-200', 'text-gray-700');
}
</script>
@endsection
