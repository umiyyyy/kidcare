<!-- Tambahkan font Roboto (tetap) -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">

<!-- Font khusus untuk POSYANDU -->
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&display=swap" rel="stylesheet">



<style>
    body {
        font-family: 'Roboto', sans-serif;
    }

    .menu-active {
        background-color: #0288D1 !important;
        color: white !important;
    }
    .menu-active svg {
        stroke: white !important;
    }

    .menu-normal {
        color: white !important;
        transition: 0.2s ease-in-out;
    }
    .menu-normal:hover {
        background-color: rgba(255,255,255,0.25);
    }
    .menu-normal svg {
        stroke: white !important;
    }
</style>

<aside class="fixed top-0 left-0 w-60 h-full text-white flex flex-col shadow-lg"
       style="background-color: #4FC3F7; font-family: 'Roboto', sans-serif;">

   <!-- Header -->
<div class="p-4 border-b text-center"
     style="border-color: rgba(255,255,255,0.3);">

    <span style="
        font-family: 'Montserrat', sans-serif;
        font-size: 23px;
        font-weight: 800;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #ffffff;
        text-shadow:
            0 2px 4px rgba(0,0,0,0.25),
            0 6px 12px rgba(0,0,0,0.18);
        display: block;
    ">
        POSYANDU
    </span>

</div>


    <!-- Navigasi -->
    <nav class="flex-1 p-4 space-y-2 mt-2">

        <!-- Dashboard -->
        <a href="{{ route('home.kader') }}"
           class="flex items-center gap-3 py-2 px-3 rounded transition text-[15px]
                {{ request()->routeIs('home') ? 'menu-active' : 'menu-normal' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                 viewBox="0 0 24 24" stroke-width="1.5"
                 class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M2.25 12l8.954-8.955a1 1 0 011.414 0L21.75 12M4.5 9.75V21h5.25v-6h4.5v6H19.5V9.75"/>
            </svg>
            Dashboard
        </a>

        <!-- Kelola Data Anak -->
        <a href="{{ route('kelolaanak') }}"
           class="flex items-center gap-3 py-2 px-3 rounded transition text-[15px]
                {{ request()->routeIs('kelolaanak') ? 'menu-active' : 'menu-normal' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                 viewBox="0 0 24 24" stroke-width="1.5"
                 class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 6v12m0-12c-2-1.5-4.5-1.5-7 0v12c2.5-1.5 5-1.5 7 0m0-12c2-1.5 4.5-1.5 7 0v12c-2.5-1.5-5-1.5-7 0" />
            </svg>
            Kelola Data Anak
        </a>

        <!-- Laporan Bulanan -->
        <a href="{{ route('laporan') }}"
           class="flex items-center gap-3 py-2 px-3 rounded transition text-[15px]
                {{ request()->routeIs('laporan') ? 'menu-active' : 'menu-normal' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                 viewBox="0 0 24 24" stroke-width="1.5"
                 class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M7 2h6l5 5v13H7z" />
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M13 2v5h5" />
            </svg>
            Laporan Bulanan
        </a>

       
        <!-- Profil -->
        <a href="{{ route('profil') }}"
           class="flex items-center gap-3 py-2 px-3 rounded transition text-[15px]
                {{ request()->routeIs('profil') ? 'menu-active' : 'menu-normal' }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                 viewBox="0 0 24 24" stroke-width="1.5"
                 class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4.5 20.25a8.25 8.25 0 1115 0H4.5z" />
            </svg>
            Profil
        </a>

    </nav>

    <!-- Logout -->
    <form action="{{ route('logout') }}" method="POST" class="p-4">
        @csrf
        <button class="w-full py-2 px-3 rounded text-[15px] text-white font-medium transition
                       hover:bg-[#039BE5]" style="background-color: #0288D1;">
            Logout
        </button>
    </form>

</aside>