<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Gizi Anak - Posyandu Sehat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="icon" href="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" />
    <style>
        .liked i { color: #f43f5e; } /* Heart merah */
        .saved i { color: #0ea5e9; } /* Bookmark biru */
    </style>
</head>
<body class="bg-white text-gray-900">

<nav class="bg-white/90 backdrop-blur-md shadow-md fixed w-full top-0 z-20">
    <div class="w-full px-6 md:px-12 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <button onclick="history.back()" class="flex items-center text-sky-700 hover:text-sky-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <h1 class="text-xl font-bold text-sky-700">Menu Gizi Anak</h1>
        </div>
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" class="w-10" alt="Logo " />
    </div>
</nav>
<!-- Hero / Header Section -->
<section class="w-full bg-gradient-to-tr from-sky-50 to-white pt-28 pb-16 px-6 md:px-16">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-center">
        <div class="space-y-6 text-center md:text-left">
            <span class="inline-block px-4 py-1 text-sm font-semibold tracking-wider text-sky-700 uppercase bg-sky-200 rounded-full shadow-md">
                Tumbuh Kembang Optimal
            </span>
            <h2 class="text-5xl md:text-6xl font-extrabold text-gray-900 leading-tight drop-shadow-sm">
                Inspirasi Resep MPASI & <span class="text-sky-700">Gizi Terukur</span>
            </h2>
            <p class="text-gray-600 text-xl leading-relaxed max-w-lg mx-auto md:mx-0">
                Temukan ratusan resep makanan sehat, lezat, dan aman, yang disesuaikan secara ilmiah berdasarkan usia dan kebutuhan gizi spesifik anak Anda.
            </p>
        </div>
        <div class="flex justify-center md:justify-end">
            <div class="relative w-full max-w-md aspect-square rounded-3xl bg-sky-100 shadow-2xl shadow-sky-200/50 p-10 border-4 border-sky-300">
                <div class="flex flex-col items-center justify-center h-full text-sky-700 text-2xl font-medium">
                    <i class="fas fa-utensils fa-5x text-sky-500"></i>
                    <p class="mt-4 text-center text-sm text-gray-600">
                        [Ilustrasi Makanan Sehat Anak]
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<main class="max-w-7xl mx-auto px-6 py-28">

    <!-- Filter Usia -->
    <div class="flex flex-wrap gap-3 mb-8">
        <button onclick="filterMenu('6–8 Bulan', this)" class="filter-btn bg-gray-200 text-gray-700 px-5 py-2 rounded-full font-semibold hover:bg-sky-100 transition">6–8 Bulan</button>
        <button onclick="filterMenu('9–11 Bulan', this)" class="filter-btn bg-gray-200 text-gray-700 px-5 py-2 rounded-full font-semibold hover:bg-sky-100 transition">9–11 Bulan</button>
        <button onclick="filterMenu('12+ Bulan', this)" class="filter-btn bg-gray-200 text-gray-700 px-5 py-2 rounded-full font-semibold hover:bg-sky-100 transition">12+ Bulan</button>
        
    </div>

    <div id="menuGrid" class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
        @php
            
    $menus = [
    1 => ['judul'=>'Omelet Sayur Mini','gambar'=>'omeletsayur.png','usia'=>'9–11 Bulan'],
    2 => ['judul'=>'Bubur Ayam Halus','gambar'=>'buburayamhalus.png','usia'=>'6–8 Bulan'],
    3 => ['judul'=>'Rolade Ayam Sayur','gambar'=>'roladeayamsayur.jpg','usia'=>'12+ Bulan'],
    8 => ['judul'=>'Bubur Labu Bayi','gambar'=>'buburlabubayi.png','usia'=>'6–8 Bulan'],
    9 => ['judul'=>'Bubur Beras Merah','gambar'=>'buburberasmerah.png','usia'=>'6–8 Bulan'],
    10 => ['judul'=>'Puding Roti Bayi','gambar'=>'https://www.masakapahariini.com/wp-content/uploads/2021/05/puding-roklet-bayi.jpg','usia'=>'9–11 Bulan'],
    11 => ['judul'=>'Nasi Ayam Bumbu','gambar'=>'https://www.masakapahariini.com/wp-content/uploads/2022/02/nasi-ayam-bumbu.jpg','usia'=>'12+ Bulan'],
    12 => ['judul'=>'Sup Sayur Bening','gambar'=>'sup_bening_sayur.png','usia'=>'12+ Bulan'],
    13 => ['judul'=>'Puding Buah Segar','gambar'=>'puding_buah_segar.png','usia'=>'12+ Bulan'],
    14 => ['judul'=>'Bolu Kukus Susu','gambar'=>'bolu_kukus_susu.png','usia'=>'12+ Bulan'],
    15 => ['judul'=>'Puding Roti Marie','gambar'=>'pudding_roti_marie.jpg','usia'=>'12+ Bulan'],
    16 => ['judul'=>'Kue Talam Ubi','gambar'=>'kue_talam_ubi.png','usia'=>'12+ Bulan'],

    // Tambahan 3 resep untuk 9–11 Bulan
    17 => ['judul'=>'Bola-Bola Nasi Ayam Wortel','gambar'=>'bola_nasi_ayam_wortel.png','usia'=>'9–11 Bulan'],
    18 => ['judul'=>'Stik Rol Kentang Daun Kelor Lele','gambar'=>'stik_kelor_lele.png','usia'=>'9–11 Bulan'],
    19 => ['judul'=>'Bola-Bola Nasi Ikan','gambar'=>'bola_nasi_ikan.png','usia'=>'9–11 Bulan'],

    // Tambahan 3 resep baru untuk 6–8 Bulan
    20 => ['judul'=>'Bubur Jagung Manis','gambar'=>'buburjagung.jpg','usia'=>'6–8 Bulan'],
    21 => ['judul'=>'Bubur Labu Kuning Apel','gambar'=>'bubur_labu_apel.png','usia'=>'6–8 Bulan'],
    22 => ['judul'=>'Bubur Wortel Kentang','gambar'=>'bubur_wortel_kentang.png','usia'=>'6–8 Bulan'],
    23 => ['judul'=>'Bubur Kacang Hijau','gambar'=>'bubur_kacang_hijau.png','usia'=>'6–8 Bulan'],
];


@endphp

        @foreach ($menus as $id => $menu)
        <div class="menu-item bg-white rounded-xl shadow-lg border border-sky-100 overflow-hidden hover:shadow-xl transition hover:-translate-y-1" data-usia="{{ $menu['usia'] }}">
            <a href="{{ route('gizi.show', $id) }}">
                <img src="{{ $menu['gambar'] }}" class="w-full h-48 object-cover" alt="{{ $menu['judul'] }}" />
            </a>
            <div class="p-5">
                <a href="{{ route('gizi.show', $id) }}">
                    <h3 class="text-xl font-bold text-sky-700 mb-1">{{ $menu['judul'] }}</h3>
                </a>
                <p class="text-gray-500 text-sm mb-3">Resep MPASI: {{ $menu['usia'] }}</p>
                <div class="flex items-center gap-4 mt-4">
                    <button class="like-btn text-gray-400 hover:text-rose-500 transition"><i class="fas fa-heart text-2xl"></i></button>
                    <button class="save-btn text-gray-400 hover:text-sky-500 transition"><i class="fas fa-bookmark text-2xl"></i></button>
                    <button class="share-btn text-gray-400 hover:text-sky-500 transition"><i class="fas fa-share-alt text-2xl"></i></button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

</main>

<footer class="bg-[#003D79] text-white text-center py-6 mt-16">
    <p class="text-sm opacity-90">© 2025 Posyandu Sehat. Semua Hak Dilindungi.</p>
</footer>

<script>
    function filterMenu(usia, btn) {
        document.querySelectorAll(".menu-item").forEach(item => {
            item.style.display = item.dataset.usia === usia ? "block" : "none";
        });

        document.querySelectorAll(".filter-btn").forEach(b => {
            b.classList.remove("bg-sky-600", "text-white");
            b.classList.add("bg-gray-200", "text-gray-700");
        });

        btn.classList.add("bg-sky-600", "text-white");
        btn.classList.remove("bg-gray-200", "text-gray-700");
    }

    // Saat load halaman, langsung filter ke 6–8 Bulan
    window.onload = () => {
        const btn = document.querySelector(".filter-btn:nth-child(1)"); // tombol pertama = 6-8 bulan
        filterMenu('6–8 Bulan', btn);
    };

    // Like / Save / Share
    document.querySelectorAll(".like-btn").forEach(btn => btn.addEventListener("click", () => btn.classList.toggle("liked")));
    document.querySelectorAll(".save-btn").forEach(btn => btn.addEventListener("click", () => btn.classList.toggle("saved")));
    document.querySelectorAll(".share-btn").forEach(btn => btn.addEventListener("click", () => alert("Link menu berhasil disalin!")));
</script>



</body>
</html>

