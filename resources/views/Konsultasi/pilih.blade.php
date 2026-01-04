<!DOCTYPE html>
<html>
<head>
    <title>Checkout Midtrans</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-sky-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg p-8 max-w-md w-full">
        <h1 class="text-2xl font-bold text-sky-700 mb-6 text-center">Checkout Paket</h1>

        <!-- Card Paket -->
        <div class="bg-sky-50 p-4 rounded-lg mb-6">
            <h2 class="text-xl font-semibold text-sky-800">{{ $paket['nama'] }}</h2>
            <p class="text-gray-700 mt-1">Harga: <span class="font-bold">Rp {{ number_format($paket['harga'], 0, ',', '.') }}</span></p>
        </div>

        <!-- Card Customer -->
        <div class="bg-sky-50 p-4 rounded-lg mb-6">
            <h3 class="font-semibold text-gray-800">Nama Customer:</h3>
            <p class="text-gray-700">{{ auth()->user()->name }}</p>
            <h3 class="font-semibold text-gray-800 mt-2">Email:</h3>
            <p class="text-gray-700">{{ auth()->user()->email }}</p>
        </div>

        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf

            <!-- Hidden inputs -->
            <input type="hidden" name="customer_name" value="{{ auth()->user()->name }}">
            <input type="hidden" name="customer_email" value="{{ auth()->user()->email }}">
            <input type="hidden" name="paket_id" value="{{ $paket['id'] }}">
            <input type="hidden" name="amount" value="{{ $paket['harga'] }}">

            <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-3 rounded-lg transition duration-200">
                Lanjut ke Pembayaran
            </button>
        </form>
    </div>

</body>
</html>
