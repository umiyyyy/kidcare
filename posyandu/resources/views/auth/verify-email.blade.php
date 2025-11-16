<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-sky-50 flex items-center justify-center min-h-screen">
    <div class="bg-white p-10 rounded-xl shadow-md text-center max-w-md">
        <h1 class="text-2xl font-bold text-sky-700 mb-4">Verifikasi Email</h1>
        <p class="text-gray-700 mb-6">
            Terima kasih telah mendaftar! Sebelum melanjutkan, silakan periksa email Anda untuk link verifikasi.
            Jika Anda belum menerima email, klik tombol di bawah untuk mengirim ulang.
        </p>

        @if(session('success'))
            <p class="text-green-600 mb-4">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="px-6 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 font-semibold">
                Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="px-6 py-2 border border-red-500 text-red-500 rounded-lg hover:bg-red-100 font-semibold">
                Logout
            </button>
        </form>
    </div>
</body>
</html>
