<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Pembayaran Konsultasi</title>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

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
            <button type="submit" class="px-4 py-2 border border-red-500 text-red-500 rounded-md hover:bg-red-100 font-semibold transition">
              Logout
            </button>
          </form>
        @endguest
      </div>
    </div>
  </nav>

  <!-- 🔹 Hero Section -->
  <section class="w-full bg-gradient-to-r from-sky-100 via-white to-sky-50 py-32 px-6 md:px-16 mt-24">
    <div class="max-w-4xl mx-auto text-center space-y-6">
      <h1 class="text-5xl font-extrabold text-sky-700">Detail Paket Konsultasi</h1>
      <p class="text-gray-600 text-lg max-w-2xl mx-auto">
        Lihat informasi lengkap paket konsultasi yang Anda pilih sebelum melakukan pembayaran.
      </p>
    </div>
  </section>

  <!-- 🟢 Konten utama -->
  <div class="flex-grow px-6 md:px-16 -mt-16 mb-10">
    <div class="max-w-3xl mx-auto bg-white p-10 rounded-3xl shadow-xl border">

      <h1 class="text-3xl font-bold text-sky-700 text-center mb-8">
        Detail Pembayaran
      </h1>

      <p class="text-xl font-semibold mb-2">Paket: {{ $paket->nama_paket }}</p>

      <p class="text-xl text-sky-600 font-bold mb-4">
        Total: Rp {{ number_format($paket->harga, 0, ',', '.') }}
      </p>

      <!-- FORM -->
      <form action="{{ route('konsultasi.pembayaran') }}" method="POST" id="payForm">
        @csrf
        <input type="hidden" name="paket_id" value="{{ $paket->id }}">
        <input type="hidden" name="metode" id="metode">

        <!-- LANGKAH 1 -->
        <p class="font-semibold mb-2">Pilih Kategori Pembayaran</p>

        <div class="grid grid-cols-2 gap-4 mb-6">
          <button type="button"
            onclick="chooseCategory('ewallet')"
            class="p-4 border rounded-xl font-bold bg-gray-100 hover:bg-sky-100 flex flex-col items-center"
            id="btn-ewallet">
            <img src="wallet.png" class="w-10 mb-2"> <!-- IKON DOMPET -->
            E-Wallet
          </button>

          <button type="button"
            onclick="chooseCategory('bank')"
            class="p-4 border rounded-xl font-bold bg-gray-100 hover:bg-sky-100 flex flex-col items-center"
            id="btn-bank">
            <img src="https://cdn-icons-png.flaticon.com/512/639/639365.png" class="w-10 mb-2"> <!-- IKON GEDUNG BANK -->
            Transfer Bank
          </button>
        </div>

        <!-- LANGKAH 2 -->
        <div id="methodSection" class="hidden mb-6">
          <p class="font-semibold mb-3">Pilih Metode</p>

          <!-- E-WALLET -->
          <div id="list-ewallet" class="grid grid-cols-2 gap-4 hidden">
            <button type="button" onclick="setMethod('gopay')"
              class="method-btn p-3 bg-blue-100 rounded-xl hover:bg-blue-200 flex items-center gap-3">
              <img src="https://seeklogo.com/images/G/gopay-logo-60455CD5E6-seeklogo.com.png" class="w-8">
              GoPay
            </button>

            <button type="button" onclick="setMethod('ovo')"
              class="method-btn p-3 bg-purple-100 rounded-xl hover:bg-purple-200 flex items-center gap-3">
              <img src="https://seeklogo.com/images/O/ovo-logo-270B6F7E7F-seeklogo.com.png" class="w-8">
              OVO
            </button>

            <button type="button" onclick="setMethod('dana')"
              class="method-btn p-3 bg-blue-50 rounded-xl hover:bg-blue-100 flex items-center gap-3">
              <img src="https://seeklogo.com/images/D/dana-e-wallet-logo-8B6B5C1E79-seeklogo.com.png" class="w-8">
              DANA
            </button>

            <button type="button" onclick="setMethod('shopee')"
              class="method-btn p-3 bg-orange-100 rounded-xl hover:bg-orange-200 flex items-center gap-3">
              <img src="https://seeklogo.com/images/S/shopeepay-logo-90D40B1AA2-seeklogo.com.png" class="w-8">
              ShopeePay
            </button>
          </div>

          <!-- BANK -->
          <div id="list-bank" class="grid grid-cols-2 gap-4 hidden">
            <button type="button" onclick="setMethod('bri')"
              class="method-btn p-3 bg-yellow-100 rounded-xl hover:bg-yellow-200 flex items-center gap-3">
              <img src="https://seeklogo.com/images/B/bri-bank-rakyat-indonesia-logo-45C70ED45E-seeklogo.com.png" class="w-10">
              BRI
            </button>

            <button type="button" onclick="setMethod('bca')"
              class="method-btn p-3 bg-blue-100 rounded-xl hover:bg-blue-200 flex items-center gap-3">
              <img src="https://seeklogo.com/images/B/bca-bank-central-asia-logo-18035C9A7D-seeklogo.com.png" class="w-10">
              BCA
            </button>

            <button type="button" onclick="setMethod('mandiri')"
              class="method-btn p-3 bg-indigo-100 rounded-xl hover:bg-indigo-200 flex items-center gap-3">
              <img src="https://seeklogo.com/images/B/bank-mandiri-logo-7A852D0E36-seeklogo.com.png" class="w-10">
              Mandiri
            </button>
          </div>
        </div>

        <!-- BUTTON BAYAR -->
        <button id="btnPay" disabled
          class="w-full py-4 bg-gray-300 text-white font-bold rounded-xl transition">
          Bayar Sekarang
        </button>

      </form>
    </div>
  </div>

  <!-- 🔹 Footer -->
  <footer class="bg-[#003D79] text-white text-center py-6 mt-auto">
    <p class="text-sm opacity-90">© 2025 Posyandu Sehat. Semua hak dilindungi.</p>
  </footer>

<script>
  function chooseCategory(type) {
    document.getElementById('methodSection').classList.remove('hidden');
    document.getElementById('metode').value = "";

    document.getElementById("btnPay").disabled = true;
    document.getElementById("btnPay").classList.remove("bg-sky-600");
    document.getElementById("btnPay").classList.add("bg-gray-300");

    document.getElementById("list-ewallet").classList.add("hidden");
    document.getElementById("list-bank").classList.add("hidden");

    if (type === "ewallet") {
      document.getElementById("list-ewallet").classList.remove("hidden");
    } else {
      document.getElementById("list-bank").classList.remove("hidden");
    }
  }

  function setMethod(method) {
    document.getElementById("metode").value = method;

    const btn = document.getElementById("btnPay");
    btn.disabled = false;
    btn.classList.remove("bg-gray-300");
    btn.classList.add("bg-sky-600");
  }
</script>

</body>
</html>
