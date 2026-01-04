@extends('layouts.app') 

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
 <section id="heroSection" class="relative w-full min-h-[650px] flex items-center overflow-hidden select-none">

    <!-- PARTICLE / DOT -->
    <span class="particle p1"></span>
    <span class="particle p2"></span>
    <span class="particle p3"></span>
    <span class="particle p4"></span>
    <span class="particle p5"></span>
    <span class="particle p6"></span>
    <span class="particle p7"></span>
    <span class="particle p8"></span>

    <!-- ORNAMENTS (BUKAN BUBBLE) -->
    <span class="shape-square"></span>
    <span class="shape-line"></span>

    <!-- ⭐ NEW — FLOATING STARS -->
    <span class="star s1"></span><span class="star s2"></span><span class="star s3"></span>
    <span class ="star s4"></span><span class="star s5"></span><span class="star s6"></span>

    <!-- 🔻 NEW — TRIANGLE NEON -->
    <span class="tri t1"></span><span class="tri t2"></span><span class="tri t3"></span>

    <!-- ⬡ NEW — HONEYCOMB HEX -->
    <div class="hex h1"></div><div class="hex h2"></div><div class="hex h3"></div>

    <!-- ⚡ NEW — ELECTRIC LINE -->
    <div class="electricLine e1"></div><div class="electricLine e2"></div>

    <!-- WAVES -->
    <svg class="absolute bottom-0 left-0 w-full wave-animate2" viewBox="0 0 1440 250" fill="#1976D2">
        <path d="M0,224L60,197.3C120,171,240,117,360,106.7C480,96,600,128,720,138.7C840,149,960,139,1080,112C1200,85,1320,43,1380,21.3L1440,0V300H0Z"/>
    </svg>

    <div class="container relative mx-auto z-20 px-6 md:px-16 flex flex-col md:flex-row items-center">

        <div class="md:w-1/2">
            <h1 class="fadeUp2 text-4xl md:text-5xl font-extrabold text-gray-900 leading-tight">
                Pantau Tumbuh Kembang Anak  
                <span class="text-blue-600 glowText">Secara Digital</span>
            </h1>

            <p class="fadeUp2 delay-2 text-gray-600 mt-6 text-lg leading-relaxed">
                Sistem Posyandu modern untuk memantau imunisasi, gizi, serta pertumbuhan anak.
                Semua terdata otomatis & bisa dipantau kapan saja.
            </p>

            <div class="mt-6 flex gap-3 fadeUp2 delay-4">
                <a href="#" class="btnAnim px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold shadow">
                    Daftar Sekarang
                </a>
                <a href="#" class="btnOutlineAnim px-6 py-3 border border-blue-600 text-blue-600 rounded-lg font-semibold">
                    Lihat Fitur
                </a>
            </div>
        </div>

        <div class="md:w-1/2 flex justify-center mt-10 md:mt-0">
            <img src="posyandu.png" class="heroImg max-w-md w-full drop-shadow-2xl" alt="Ilustrasi Posyandu">
        </div>

    </div>

    <!-- 🌫 MIST ANIMATION -->
    <div class="mistLayer"></div>

</section>
<style>

.fadeUp2{opacity:0;transform:translateY(50px) scale(.95);animation:fadeZoom 1.4s ease forwards;}
.delay-2{animation-delay:.35s}
.delay-4{animation-delay:.7s}
@keyframes fadeZoom{to{opacity:1;transform:translateY(0) scale(1);}}

/* FLOATING HERO IMAGE */
.heroImg{animation:floatHero 5s ease-in-out infinite;}
@keyframes floatHero{50%{transform:translateY(-15px) scale(1.03);}}

/* SHINE EFFECT */
.heroImg::after{
    content:"";position:absolute;inset:0;
    background:radial-gradient(circle at 70% 30%,rgba(255,255,255,.45),transparent 65%);
    animation:shineGlow 4.5s ease-in-out infinite alternate;pointer-events:none;
}
@keyframes shineGlow{to{opacity:.45;transform:scale(1.12);}}

/* WAVE ANIMATE */
.wave-animate2{
    filter:drop-shadow(0 0 10px rgba(33,150,243,.6));
    animation:waveFloatUp 6s ease-in-out infinite alternate;
}
@keyframes waveFloatUp{to{transform:translateY(-18px);}}

/* PARTICLE */
.particle{
    position:absolute;width:22px;height:22px;border-radius:50%;
    background:rgba(33,150,243,.8);filter:blur(4px);opacity:.7;
    animation:particleFly 6s ease-in-out infinite alternate;
}
.p1{top:35%;left:25%;animation-duration:5s}
.p2{top:58%;left:60%;animation-duration:6.5s}
.p3{top:45%;left:70%;animation-duration:7.5s}
.p4{top:63%;left:18%;animation-duration:8s}
.p5{top:22%;left:50%;animation-duration:9s}
.p6{top:70%;left:42%;animation-duration:6s}
.p7{top:18%;left:32%;animation-duration:8.5s}
.p8{top:78%;left:68%;animation-duration:7.8s}
@keyframes particleFly{
    0%{transform:translate(-15px,10px) scale(.8);}
    50%{transform:translate(25px,-25px) scale(1.35);}
    100%{transform:translate(-5px,20px) scale(.9);}
}

/* SHAPE SQUARE + LINE */
.shape-square{
    position:absolute;width:70px;height:70px;
    border:3px solid rgba(0,132,255,.6);
    rotate:17deg;right:10%;top:15%;
    animation:squareFloat 5.5s ease-in-out infinite alternate;
}
@keyframes squareFloat{to{transform:translateY(-25px) rotate(35deg);}}
.star{
    position:absolute;width:6px;height:6px;border-radius:50%;
    background:#4fa8ff;filter:blur(.5px);opacity:.8;
    animation:starFloat 6s linear infinite;
}
@keyframes starFloat{to{transform:translateY(-120px) scale(1.6);opacity:.3;}}

.s1{left:12%;bottom:10%;animation-duration:7s}
.s2{left:28%;bottom:18%;animation-duration:8s}
.s3{left:52%;bottom:14%;animation-duration:6s}
.s4{left:74%;bottom:16%;animation-duration:9s}
.s5{left:84%;bottom:8%; animation-duration:7s}
.s6{left:38%;bottom:22%;animation-duration:10s}
.tri{
    position:absolute;width:0;height:0;
    border-left:14px solid transparent;border-right:14px solid transparent;border-bottom:22px solid #1a86ff;
    opacity:.7;filter:drop-shadow(0 0 6px #1a86ff);
    animation:triMove 7s ease-in-out infinite alternate;
}
@keyframes triMove{to{transform:translate(40px,-40px) rotate(55deg);}}

.t1{left:20%;top:28%}
.t2{left:65%;top:42%;animation-duration:8s}
.t3{left:42%;top:18%;animation-duration:9s}

.hex{
    position:absolute;width:50px;height:50px;
    background:rgba(0,132,255,.12);
    clip-path:polygon(50% 0%,100% 25%,100% 75%,50% 100%,0% 75%,0% 25%);
    animation:hexFloat 10s infinite alternate ease-in-out;
}
@keyframes hexFloat{to{transform:translateY(-35px) scale(1.2);}}

.h1{left:12%;top:55%}
.h2{left:77%;top:30%;animation-duration:12s}
.h3{left:48%;top:70%;animation-duration:11s}

.electricLine{
    position:absolute;height:2px;width:160px;
    background:linear-gradient(90deg,transparent,#00a6ff,transparent);
    filter:drop-shadow(0 0 8px #00a6ff70);
    animation:electricBlink 3s infinite linear;
}
.e1{top:22%;left:30%}
.e2{bottom:30%;left:65%}
@keyframes electricBlink{
    0%,100%{opacity:.1;transform:scaleX(.7);}
    50%{opacity:1;transform:scaleX(1.4);}
}

.mistLayer{
    position:absolute;inset:0;
    background:radial-gradient(circle at 40% 60%,rgba(200,230,255,.35),transparent 60%);
    animation:mist 12s ease-in-out infinite alternate;
}
@keyframes mist{
    from{transform:translateX(-40px) scale(1)}
    to{transform:translateX(40px) scale(1.18)}
}

#heroSection{animation:bgShift 12s ease-in-out infinite alternate;}
@keyframes bgShift{
    0%{background:#ffffff;}
    100%{background:#f4fbff;}
}

.btnAnim:hover{transform:scale(1.07);box-shadow:0 0 14px rgba(33,150,243,.5);}
.btnOutlineAnim:hover{transform:scale(1.07);background:#ebf6ff;}

</style>

  <section id="manfaat" class="w-full bg-white py-24 px-6 md:px-16">
  <p class="text-center text-sky-500 font-bold uppercase tracking-widest mb-2">Keunggulan Kami</p>
  <h2 class="text-4xl font-extrabold text-center text-gray-800 mb-16">
    Kenapa Harus KidCare?
  </h2>

  <div class="grid lg:grid-cols-4 md:grid-cols-2 gap-8 max-w-6xl mx-auto">

    <div class="group flex flex-col items-center p-8 rounded-2xl shadow-lg bg-blue-50 hover:shadow-xl transition duration-300 transform hover:-translate-y-2 text-center">
      <div class="bg-blue-500 group-hover:bg-blue-600 p-4 rounded-full text-white mb-5 transition duration-300 shadow-md">
        <img src="https://cdn-icons-png.flaticon.com/512/1170/1170678.png" class="w-7 h-7" alt="Ikon Mudah Digunakan" />
      </div>
      <h3 class="font-bold text-gray-900 text-xl mb-3">Mudah Digunakan</h3>
      <p class="text-gray-700 text-base">
        Desain ramah pengguna dan intuitif untuk semua kalangan, termasuk kader dan orang tua.
      </p>
    </div>

    <div class="group flex flex-col items-center p-8 rounded-2xl shadow-lg bg-green-50 hover:shadow-xl transition duration-300 transform hover:-translate-y-2 text-center">
      <div class="bg-green-500 group-hover:bg-green-600 p-4 rounded-full text-white mb-5 transition duration-300 shadow-md">
        <img src="https://cdn-icons-png.flaticon.com/512/1828/1828884.png" class="w-7 h-7" alt="Ikon Desain Menarik" />
      </div>
      <h3 class="font-bold text-gray-900 text-xl mb-3">Desain Menarik</h3>
      <p class="text-gray-700 text-base">
        Warna dan tampilan visual yang ceria dan modern untuk menarik minat pengguna.
      </p>
    </div>

    <div class="group flex flex-col items-center p-8 rounded-2xl shadow-lg bg-rose-50 hover:shadow-xl transition duration-300 transform hover:-translate-y-2 text-center">
      <div class="bg-red-500 group-hover:bg-red-600 p-4 rounded-full text-white mb-5 transition duration-300 shadow-md">
        <img src="https://cdn-icons-png.flaticon.com/512/565/565547.png" class="w-7 h-7" alt="Ikon Aman Digunakan" />
      </div>
      <h3 class="font-bold text-gray-900 text-xl mb-3">Aman Digunakan</h3>
      <p class="text-gray-700 text-base">
        Infrastruktur sistem yang menjamin data anak dan pengguna tersimpan dengan aman dan rahasia.
      </p>
    </div>

    <div class="group flex flex-col items-center p-8 rounded-2xl shadow-lg bg-amber-50 hover:shadow-xl transition duration-300 transform hover:-translate-y-2 text-center">
      <div class="bg-yellow-500 group-hover:bg-yellow-600 p-4 rounded-full text-white mb-5 transition duration-300 shadow-md">
        <img src="https://cdn-icons-png.flaticon.com/512/1828/1828817.png" class="w-7 h-7" alt="Ikon Mendukung Semua Usia" />
      </div>
      <h3 class="font-bold text-gray-900 text-xl mb-3">Mendukung Multi-User</h3>
      <p class="text-gray-700 text-base">
        Cocok digunakan oleh berbagai peran, dari kader Posyandu, orang tua, hingga tenaga kesehatan.
      </p>
    </div>

  </div>
</section>

<section id="fitur" class="w-full bg-sky-50 py-24 px-6 md:px-16">
  <p class="text-center text-sky-600 font-semibold uppercase tracking-widest mb-2">Layanan Kami</p>
  <h2 class="text-4xl font-extrabold text-center text-gray-800 mb-16">
    Fitur Utama
  </h2>

  <div class="grid md:grid-cols-2 gap-8 max-w-4xl mx-auto">
    
    <div class="flex items-start p-6 rounded-xl border border-sky-300 bg-white shadow-md transition duration-300 hover:shadow-2xl hover:border-sky-500">
      <div class="bg-blue-100 p-3 rounded-xl text-white mr-4 flex-shrink-0">
        <img src="calendar.svg" class="w-8 h-8" alt="Ikon Jadwal Posyandu" />
      </div>
      <div>
        <h3 class="font-bold text-sky-800 text-lg mb-1">Jadwal Posyandu</h3>
        <p class="text-sm text-gray-600">Lihat jadwal kegiatan Posyandu di wilayahmu dengan mudah dan terstruktur.</p>
      </div>
    </div>

    <div class="flex items-start p-6 rounded-xl border border-sky-300 bg-white shadow-md transition duration-300 hover:shadow-2xl hover:border-sky-500">
      <div class="bg-green-100 p-3 rounded-xl text-white mr-4 flex-shrink-0">
        <img src="https://cdn-icons-png.flaticon.com/512/2966/2966486.png" class="w-8 h-8" alt="Ikon Jadwal Imunisasi" />
      </div>
      <div>
        <h3 class="font-bold text-sky-800 text-lg mb-1">Jadwal Imunisasi</h3>
        <p class="text-sm text-gray-600">Ketahui jadwal imunisasi anak yang wajib dilakukan sesuai usia mereka.</p>
      </div>
    </div>

    <a href="{{ route('gizi.index') }}" class="flex items-start p-6 rounded-xl border border-sky-300 bg-white shadow-md transition duration-300 hover:shadow-2xl hover:border-sky-500">
      <div class="bg-orange-100 p-3 rounded-xl text-white mr-4 flex-shrink-0">
        <img src="rice.svg" class="w-8 h-8" alt="Ikon Menu Gizi Anak" />
      </div>
      <div>
        <h3 class="font-bold text-sky-800 text-lg mb-1">Menu Gizi Anak</h3>
        <p class="text-sm text-gray-600">Dapatkan rekomendasi menu makanan sehat untuk tumbuh kembang optimal.</p>
      </div>
    </a>

    <div class="flex items-start p-6 rounded-xl border border-sky-300 bg-white shadow-md transition duration-300 hover:shadow-2xl hover:border-sky-500">
      <div class="bg-purple-100 p-3 rounded-xl text-white mr-4 flex-shrink-0">
        <img src="grafik.svg" class="w-8 h-8" alt="Ikon Grafik Pertumbuhan" />
      </div>
      <div>
        <h3 class="font-bold text-sky-800 text-lg mb-1">Grafik Pertumbuhan</h3>
        <p class="text-sm text-gray-600">Pantau perkembangan berat dan tinggi anak dengan visualisasi interaktif.</p>
      </div>
    </div>
  </div>
</section>
<section id="gizi" class="w-full py-24 px-6 md:px-16 relative bg-white">
  
  <div class="absolute inset-0 z-0 pointer-events-none" style="
    background-color: #ffffff; 
    background-image: radial-gradient(rgba(0, 0, 0, 0.05) 1px, transparent 1px);
    background-size: 20px 20px;
  "></div>
  
  <div class="max-w-6xl mx-auto text-center mb-16 relative z-10">
    <p class="text-center text-blue-600 font-bold uppercase tracking-widest mb-2">NUTRISI TERBAIK UNTUK BUAH HATI</p>
    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4">Rekomendasi Gizi <span class="text-sky-700">Pilihan Bunda</span></h2>
    <p class="text-gray-700 max-w-4xl mx-auto text-lg">
      Temukan inspirasi resep MPASI dan ide makanan sehat yang lezat, mudah dibuat, dan mendukung tumbuh kembang optimal anak Anda.
    </p>
  </div>
  
  <div id="menuGrid" class="grid gap-10 sm:grid-cols-2 lg:grid-cols-3 max-w-6xl mx-auto relative z-10">

    <div class="menu-item bg-white rounded-2xl shadow-xl overflow-hidden transition duration-300 hover:shadow-2xl hover:-translate-y-1">

      <a href="{{ route('gizi.show', 1) }}">
        <img src="omeletsayur.png"
          class="w-full h-56 object-cover" alt="Omelet Sayur Mini" />
      </a>

      <div class="p-6 pb-8"> <a href="{{ route('gizi.show', 1) }}">
          <h3 class="text-xl font-bold text-blue-700 hover:text-blue-500 transition mb-1">Omelet Sayur Mini</h3>
        </a>
        <p class="text-gray-500 text-sm mb-4">Resep MPASI: <span class="font-semibold text-gray-700">9–11 Bulan</span></p>

        <div class="flex items-center gap-4 mt-4">
          <button class="like-btn p-1 rounded-full hover:bg-red-50 transition"><img src="like.svg" class="w-6 opacity-80 hover:opacity-100" /></button>
          <button class="save-btn p-1 rounded-full hover:bg-yellow-50 transition"><img src="save.svg" class="w-6 opacity-80 hover:opacity-100" /></button>
          <button class="share-btn p-1 rounded-full hover:bg-sky-50 transition"><img src="share.svg" class="w-6 opacity-80 hover:opacity-100" /></button>
        </div>
      </div>

    </div>

    <div class="menu-item bg-white rounded-2xl shadow-xl overflow-hidden transition duration-300 hover:shadow-2xl hover:-translate-y-1"
      data-usia="6–8 Bulan">

      <a href="{{ route('gizi.show', 2) }}">
        <img src="buburayamhalus.png"
          class="w-full h-56 object-cover" alt="Bubur Ayam Halus" />
      </a>

      <div class="p-6 pb-8">
        <a href="{{ route('gizi.show', 2) }}">
          <h3 class="text-xl font-bold text-blue-700 hover:text-blue-500 transition mb-1">Bubur Ayam Halus</h3>
        </a>
        <p class="text-gray-500 text-sm mb-4">Resep MPASI: <span class="font-semibold text-gray-700">6–8 Bulan</span></p>

        <div class="flex items-center gap-4 mt-4">
          <button class="like-btn p-1 rounded-full hover:bg-red-50 transition"><img src="like.svg" class="w-6 opacity-80 hover:opacity-100" /></button>
          <button class="save-btn p-1 rounded-full hover:bg-yellow-50 transition"><img src="save.svg" class="w-6 opacity-80 hover:opacity-100" /></button>
          <button class="share-btn p-1 rounded-full hover:bg-sky-50 transition"><img src="share.svg" class="w-6 opacity-80 hover:opacity-100" /></button>
        </div>
      </div>

    </div>

    <div class="menu-item bg-white rounded-2xl shadow-xl overflow-hidden transition duration-300 hover:shadow-2xl hover:-translate-y-1"
      data-usia="12+ Bulan">

      <a href="{{ route('gizi.show', 3) }}">
        <img src="roladeayamsayur.jpg"
          class="w-full h-56 object-cover" alt="Rolade Ayam Sayur" />
      </a>

      <div class="p-6 pb-8">
        <a href="{{ route('gizi.show', 3) }}">
          <h3 class="text-xl font-bold text-blue-700 hover:text-blue-500 transition mb-1">Rolade Ayam Sayur</h3>
        </a>
        <p class="text-gray-500 text-sm mb-4">Resep MPASI: <span class="font-semibold text-gray-700">12+ Bulan</span></p>

        <div class="flex items-center gap-4 mt-4">
          <button class="like-btn p-1 rounded-full hover:bg-red-50 transition"><img src="like.svg" class="w-6 opacity-80 hover:opacity-100" /></button>
          <button class="save-btn p-1 rounded-full hover:bg-yellow-50 transition"><img src="save.svg" class="w-6 opacity-80 hover:opacity-100" /></button>
          <button class="share-btn p-1 rounded-full hover:bg-sky-50 transition"><img src="share.svg" class="w-6 opacity-80 hover:opacity-100" /></button>
        </div>

      </div>

    </div>

  </div>
  
  <div class="text-center mt-16 relative z-10">
    <a href="{{ route('gizi.index') }}" 
      class="px-8 py-3 bg-sky-500 text-white font-semibold rounded-full shadow-lg hover:bg-sky-600 transition transform hover:scale-105">
      Jelajahi Lebih Banyak Informasi Gizi
    </a>
  </div>
</section>

<section id="stunting" class="w-full py-28 px-6 md:px-16 relative overflow-hidden select-none bg-[#E1F5FE] min-h-[650px]">
  
  <!-- Particles -->
  <span class="stunting-particle p1"></span>
  <span class="stunting-particle p2"></span>
  <span class="stunting-particle p3"></span>
  <span class="stunting-particle p4"></span>
  
  <!-- Stars -->
  <span class="stunting-star s1"></span>
  <span class="stunting-star s2"></span>
  <span class="stunting-star s3"></span>
  <span class="stunting-star s4"></span>
  <span class="stunting-star s5"></span>

  <!-- Triangles -->
  <span class="stunting-tri t1"></span>
  <span class="stunting-tri t2"></span>

  <!-- Hexagons -->
  <div class="stunting-hex h1"></div>
  <div class="stunting-hex h2"></div>

  <!-- Mist Layer -->
  <div class="stunting-mistLayer"></div>

  <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-12 relative z-10">

    <!-- Image -->
    <div class="md:w-1/2 flex justify-center order-1 stunting-fade-zoom delay-2">
      <div class="relative p-2 bg-white rounded-full shadow-2xl shadow-[#4FC3F7]/50 transition duration-500 stunting-float-hero">
        <div class="absolute bg-[#4FC3F7]/20 w-full h-full rounded-full -top-4 -left-4 -z-10 stunting-pulse-slow"></div>
        <img src="bayistunting.jpg" 
             alt="Ilustrasi Cegah Stunting Anak" 
             class="rounded-full w-64 h-64 md:w-80 md:h-80 object-cover border-4 border-white" />
        <span class="absolute -bottom-8 right-1/4 bg-[#2C3E50] text-white text-xs font-bold px-4 py-2 rounded-full shadow-lg transform rotate-2">Gizi Seimbang</span>
      </div>
    </div>
    
    <!-- Text Content -->
    <div class="md:w-1/2 space-y-7 order-2 stunting-fade-zoom delay-4">
      <p class="text-[#2C3E50] font-extrabold uppercase tracking-widest mb-1">CEGAH STUNTING</p>
      <h2 class="text-4xl md:text-5xl font-extrabold text-[#1E3A5F] leading-tight">
        Wujudkan Generasi Sehat dan Cerdas.
      </h2>
      <p class="text-[#1E3A5F] leading-relaxed text-lg">
        Stunting adalah kondisi gagal tumbuh akibat kekurangan gizi jangka panjang pada anak. Melalui <strong>pola hidup seimbang</strong> dan pemantauan rutin, kita bisa mencegahnya sejak dini.
      </p>

      <!-- List -->
      <div class="space-y-4 pt-3">
        <div class="flex items-start space-x-3 stunting-fade-zoom delay-6">
          <span class="text-green-600 text-2xl mt-1.5 p-1 bg-green-100 rounded-full flex-shrink-0">🍏</span>
          <div>
            <h4 class="font-bold text-[#1E3A5F]">Asupan Gizi Lengkap</h4>
            <p class="text-[#2C3E50] text-sm">Pastikan asupan gizi makro dan mikro seimbang setiap hari.</p>
          </div>
        </div>
        <div class="flex items-start space-x-3 stunting-fade-zoom delay-8">
          <span class="text-yellow-700 text-2xl mt-1.5 p-1 bg-yellow-100 rounded-full flex-shrink-0">📏</span>
          <div>
            <h4 class="font-bold text-[#1E3A5F]">Pemantauan Rutin</h4>
            <p class="text-[#2C3E50] text-sm">Pantau tinggi & berat badan secara berkala di Posyandu.</p>
          </div>
        </div>
        <div class="flex items-start space-x-3 stunting-fade-zoom delay-10">
          <span class="text-[#4FC3F7] text-2xl mt-1.5 p-1 bg-blue-100 rounded-full flex-shrink-0">🧼</span>
          <div>
            <h4 class="font-bold text-[#1E3A5F]">Jaga Kebersihan</h4>
            <p class="text-[#2C3E50] text-sm">Pentingnya sanitasi dan cuci tangan untuk mencegah penyakit.</p>
          </div>
        </div>
        <div class="flex items-start space-x-3 stunting-fade-zoom delay-12">
          <span class="text-[#2C3E50] text-2xl mt-1.5 p-1 bg-indigo-100 rounded-full flex-shrink-0">🏥</span>
          <div>
            <h4 class="font-bold text-[#1E3A5F]">Konsultasi Posyandu</h4>
            <p class="text-[#2C3E50] text-sm">Konsultasi rutin untuk edukasi dan intervensi dini.</p>
          </div>
        </div>
      </div>

      <!-- Button -->
      <div class="pt-4 stunting-fade-zoom delay-14">
        <a href="{{ route('stunting.index') }}" 
           class="inline-block px-10 py-3 bg-white hover:bg-[#1E3A5F] text-[#2C3E50] font-bold rounded-full shadow-lg shadow-[#4FC3F7]/50 transition transform duration-300 hover:scale-105"
           style="filter: drop-shadow(0 0 10px rgba(0,0,0,0.2));">
         Cek Stunting
        </a>
      </div>
    </div>
  </div>
</section>


<section id="jadwal" class="w-full bg-white py-24 px-6 md:px-16">
  <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-12">

    <!-- Konten Teks -->
    <div class="md:w-1/2 space-y-6 order-1">
      <p class="text-[#4FC3F7] font-semibold uppercase tracking-wide">Jadwal Posyandu</p>

      <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-snug">
        Cek Jadwal Posyandu di Wilayahmu<br class="hidden md:block" />
        dan Pastikan Kehadiran Anak Tepat Waktu!
      </h2>

      <p class="text-gray-700 leading-relaxed">
        Dengan fitur jadwal Posyandu, Anda dapat mengetahui kapan waktu kegiatan 
        penimbangan, imunisasi, serta pemeriksaan kesehatan ibu dan anak. 
        Jadwal diperbarui secara berkala oleh kader setempat agar Anda tidak tertinggal informasi penting.
      </p>

      <ul class="text-gray-700 space-y-3 pt-2">
        <li class="flex items-center space-x-2">
          <svg class="w-5 h-5 text-[#4FC3F7] fill-current" viewBox="0 0 20 20"><path d="M0 11l2-2 5 5L18 3l2 2-13 13-7-7z"/></svg>
          <span class="font-medium">Lihat jadwal Posyandu di wilayah Anda</span>
        </li>
        <li class="flex items-center space-x-2">
          <svg class="w-5 h-5 text-[#4FC3F7] fill-current" viewBox="0 0 20 20"><path d="M0 11l2-2 5 5L18 3l2 2-13 13-7-7z"/></svg>
          <span class="font-medium">Informasi lokasi dan petugas yang bertugas</span>
        </li>
        <li class="flex items-center space-x-2">
          <svg class="w-5 h-5 text-[#4FC3F7] fill-current" viewBox="0 0 20 20"><path d="M0 11l2-2 5 5L18 3l2 2-13 13-7-7z"/></svg>
          <span class="font-medium">Notifikasi pengingat sebelum jadwal dimulai</span>
        </li>
      </ul>

      <div class="mt-8">
        <a href="{{ route('jadwal.index') }}" 
           class="inline-block px-8 py-3 bg-[#4FC3F7] hover:bg-[#3AB4E3] text-white font-bold rounded-lg shadow-lg transition transform hover:scale-105">
          Cek Jadwal Posyandu Sekarang
        </a>
      </div>
    </div>

    <!-- Ilustrasi -->
    <div class="md:w-1/2 flex justify-center order-2">
      <div class="relative p-8 bg-white shadow-2xl rounded-xl border border-gray-100"
           style="transform: rotate(-5deg); filter: drop-shadow(4px 4px 15px rgba(0, 0, 0, 0.15));">
        
        <img src="posyandu2.jpeg" 
             alt="Jadwal Posyandu" 
             class="w-full max-w-sm object-cover rounded-xl transition duration-500 transform rotate-6 hover:rotate-0" />
             
        <div class="absolute inset-0 bg-gray-50 rounded-xl -top-3 -left-3 -z-10 transform rotate-3"></div>
      </div>
    </div>
    
  </div>
</section>




<section id="grafik" class="relative w-full py-28 bg-[#E1F5FE] overflow-hidden z-0">
    
  <!-- Efek blur di background -->
  <div class="absolute inset-0 z-0 pointer-events-none">
    <div class="absolute bottom-[-150px] left-1/2 w-4/5 h-1/2 bg-[#2833c1]/5 rounded-full blur-[150px] transform -translate-x-1/2"></div>
  </div>

  <div class="max-w-6xl mx-auto text-center relative z-10">
    <p class="text-[#4FC3F7] font-extrabold uppercase tracking-widest mb-3">FITUR UNGGULAN</p>
    <h2 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-6">
      Pantau Tumbuh Kembang Anak Lebih Mudah
    </h2>
    <p class="text-gray-700 max-w-3xl mx-auto leading-relaxed mb-12 text-lg">
      Fitur ini membantu Anda memantau perkembangan berat badan dan tinggi badan anak setiap bulan, 
      lengkap dengan grafik pertumbuhan interaktif dan status gizi otomatis sesuai standar WHO.
    </p>

    <div class="relative flex justify-center z-20">
      <div class="bg-white shadow-2xl rounded-3xl p-8 md:p-10 border border-[#4FC3F7]/50 hover:shadow-[#2833c1]/30 transition duration-500 w-full max-w-4xl flex flex-col lg:flex-row items-center gap-8">
        
        <!-- Gambar ilustrasi -->
        <div class="lg:w-1/3 flex justify-center p-4">
            <img src="https://via.placeholder.com/300x250/4FC3F7/FFFFFF?text=Ilustrasi+Grafik+Pertumbuhan" 
                 alt="Ilustrasi Grafik Pertumbuhan" 
                 class="w-full max-w-xs rounded-xl shadow-lg border-2 border-white transform hover:scale-[1.02] transition" />
        </div>

        <!-- Konten teks -->
        <div class="lg:w-2/3 text-left">
          <h3 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
             <span class="text-4xl mr-3 text-[#4FC3F7]">📊</span> Analisis Pertumbuhan Anak
          </h3>
          
          <ul class="text-gray-700 space-y-4">
            <li class="flex items-start">
                <span class="text-green-500 text-xl mr-3 font-extrabold flex-shrink-0">✓</span>
                <div>
                    <span class="font-semibold text-gray-900">Visualisasi Interaktif:</span> Lihat grafik tinggi & berat badan anak setiap bulan.
                </div>
            </li>
            <li class="flex items-start">
                <span class="text-green-500 text-xl mr-3 font-extrabold flex-shrink-0">✓</span>
                <div>
                    <span class="font-semibold text-gray-900">Pemantauan Otomatis:</span> Data terupdate langsung dari hasil penimbangan Posyandu.
                </div>
            </li>
            <li class="flex items-start">
                <span class="text-green-500 text-xl mr-3 font-extrabold flex-shrink-0">✓</span>
                <div>
                    <span class="font-semibold text-gray-900">Status Gizi WHO:</span> Status gizi anak berdasarkan standar baku emas WHO.
                </div>
            </li>
            
          </ul>

          <div class="pt-8">
    @foreach ($anak as $a)
        <a href="{{ route('grafik.index', ['id_anak' => $a->id]) }}" 
           class="inline-block px-10 py-3 bg-[#4FC3F7] hover:bg-[#3AB4E3] text-white font-bold rounded-full shadow-lg shadow-[#4FC3F7]/50 transition transform hover:scale-105 mb-4">
          Buka Grafik Pertumbuhan {{ $a->nama }}
        </a>
    @endforeach
</div>


        </div>
      </div>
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
                            <img src="instagram.svg" class="w-5 h-5" />
                        </a>
                        <a href="#" class="bg-white text-sky-600 p-2 rounded-full hover:scale-110 transition">
                            <img src="tiktok.svg" class="w-5 h-5" />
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
