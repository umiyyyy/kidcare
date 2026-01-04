<nav class="bg-white shadow-md fixed w-full top-0 z-10">
  <div class="w-full px-6 md:px-12 py-3 flex justify-between items-center">

    {{-- Logo --}}
    <div class="flex items-center gap-2">
      <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" class="w-10" alt="">
      <h1 class="text-xl font-bold text-sky-700">Posyandu Sehat</h1>
    </div>

    {{-- Menu --}}
<div class="hidden md:flex items-center gap-6">
  <a href="{{ route('beranda') }}" class="hover:text-sky-600">Beranda</a>
  
  <a href="{{ route('stunting.create') }}" class="hover:text-sky-600">Cek Stunting</a>
  <a href="{{ route('tentang.index') }}" class="hover:text-sky-600">Tentang</a>
  <a href="{{ route('kontak.index') }}" class="hover:text-sky-600">Hubungi Kami</a>
</div>


    {{-- Profil & tombol --}}
    @auth
    <div class="flex items-center gap-3">
        {{-- Tombol Profil Anak --}}
        @if($anakNavbar)
            <a href="{{ route('anak.show', $anakNavbar->id) }}"
               class="flex items-center gap-2 px-2 py-1 text-xs bg-green-500 text-white rounded hover:bg-green-600">
               <img src="{{ $anakNavbar->foto_anak ? asset('storage/'.$anakNavbar->foto_anak) : 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}"
                    class="w-6 h-6 rounded-full border object-cover">
               <span>{{ $anakNavbar->nama_anak }} • {{ \Carbon\Carbon::parse($anakNavbar->tanggal_lahir)->age }} th</span>
            </a>
        @else
            <a href="{{ route('anak.create') }}"
               class="px-2 py-1 text-xs bg-green-500 text-white rounded hover:bg-green-600">
               + Anak
            </a>
        @endif

        {{-- Profil User --}}
        <div class="flex items-center gap-2">
            <img
              src="{{ Auth::user()->foto ?? 'https://cdn-icons-png.flaticon.com/512/149/149071.png' }}"
              class="w-9 h-9 rounded-full border object-cover">
            <div class="text-sm leading-tight">
                <p class="font-semibold text-gray-700">{{ Auth::user()->name }}</p>
            </div>
        </div>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="px-3 py-1 border border-red-500 text-red-500 rounded hover:bg-red-100 font-semibold transition">
              Logout
            </button>
        </form>
    </div>
    @endauth

    {{-- Tombol Login & Daftar untuk guest --}}
    @guest
    <div class="flex items-center gap-3">
        <a href="{{ route('login') }}"
           class="px-3 py-1 border border-sky-500 text-sky-500 rounded hover:bg-sky-100 font-semibold transition">
           Login
        </a>
        <a href="{{ route('register') }}"
           class="px-3 py-1 bg-sky-500 text-white rounded hover:bg-sky-600 font-semibold transition">
           Daftar
        </a>
    </div>
    @endguest

  </div>
</nav>
