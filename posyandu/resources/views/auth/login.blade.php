<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Posyandu Sehat</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body 
  class="min-h-screen bg-cover bg-center flex items-center justify-center px-6 md:px-16" 
  style="background-image: url('{{ asset('images/posyandu.png') }}');"
>

  <div class="flex flex-col md:flex-row items-center justify-between w-full max-w-6xl bg-blue-50/90 rounded-3xl p-10 md:p-16 shadow-2xl backdrop-blur-sm">

    <!-- KIRI: Tulisan dan ilustrasi -->
    <div class="text-gray-900 md:w-1/2 mb-10 md:mb-0">
      <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
        Pantau Kesehatan Ibu & Anak<br>
        di <span class="text-sky-500">Posyandu Sehat!</span>
      </h1>
      <p class="mt-4 text-gray-700 text-lg max-w-md">
        Dapatkan kemudahan layanan Posyandu modern, cepat, dan terintegrasi.
      </p>

      <img 
        src="https://cdn-icons-png.flaticon.com/512/706/706164.png" 
        alt="Ilustrasi" 
        class="mt-10 w-40 md:w-52 drop-shadow-lg"
      />
    </div>

    <!-- KANAN: Card Login -->
    <div class="md:w-[440px] w-full bg-white/70 backdrop-blur-lg p-8 rounded-2xl shadow-xl border border-sky-100">
      <div class="text-center mb-6">
        <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/Logo_posyandu.png" alt="Logo" class="w-14 mx-auto mb-2">
        <p class="text-sky-700 font-semibold">Posyandu Sehat</p>
      </div>

      <h2 class="text-center text-lg font-semibold mb-6 text-sky-800">
        Selamat Datang di Posyandu Sehat
      </h2>

      <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Pesan flash sukses / error -->
        @if(session('success'))
          <div class="p-3 text-green-700 bg-green-100 rounded-md">{{ session('success') }}</div>
        @endif
        @if(session('error'))
          <div class="p-3 text-red-700 bg-red-100 rounded-md">{{ session('error') }}</div>
        @endif

        <!-- Input Email -->
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
          class="w-full p-3 rounded-md border border-sky-200 focus:ring-2 focus:ring-sky-400 bg-blue-50/80 placeholder-sky-400" />
        @error('email')
          <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
        @enderror

        <!-- Input Password + Toggle -->
        <div class="relative">
          <input id="password" type="password" name="password" placeholder="Password"
            class="w-full p-3 rounded-md border border-sky-200 focus:ring-2 focus:ring-sky-400 bg-blue-50/80 placeholder-sky-400 pr-10" />
          @error('password')
            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
          @enderror

          <!-- Tombol Lihat/Sembunyi -->
          <button type="button" 
            onclick="togglePassword()" 
            class="absolute inset-y-0 right-3 flex items-center text-sky-500 hover:text-sky-700">
            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-5 h-5">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
          </button>
        </div>

        <button type="submit"
          class="w-full bg-sky-500 hover:bg-sky-600 text-white font-semibold p-3 rounded-md transition-all">
          Login
        </button>
      </form>

      <p class="text-center text-sm text-gray-700 mt-4">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-sky-600 hover:underline font-semibold">Daftar</a>
      </p>

      <div class="flex items-center my-4">
        <hr class="flex-1 border-sky-200">
        <span class="px-3 text-black-500 text-sm">atau</span>
        <hr class="flex-1 border-black-200">
      </div>

      <button
        class="w-full border border-sky-200 flex items-center justify-center gap-3 py-2 rounded-md bg-blue-50 hover:bg-blue-100 transition">
        <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5">
        <span class="text-sky-700 font-medium">Masuk dengan Google</span>
      </button>
    </div>
  </div>

  <!-- SCRIPT: Toggle Password -->
  <script>
    function togglePassword() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eyeIcon');
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.innerHTML = `
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7
               0.558-1.776 1.63-3.354 3.042-4.617m3.395-2.003A9.96 9.96 0 0112 5
               c4.478 0 8.268 2.943 9.542 7-.408 1.303-1.066 2.5-1.93 3.523M15 12a3 3 0 11-6 0
               3 3 0 016 0z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 3l18 18" />
        `;
      } else {
        passwordInput.type = 'password';
        eyeIcon.innerHTML = `
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
            d="M2.458 12C3.732 7.943 7.523 5 12 5
               c4.478 0 8.268 2.943 9.542 7
               -1.274 4.057-5.064 7-9.542 7
               -4.477 0-8.268-2.943-9.542-7z" />
        `;
      }
    }
  </script>

</body>
</html>

