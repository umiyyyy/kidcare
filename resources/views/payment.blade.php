<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pembayaran Midtrans</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- SNAP MIDTRANS -->
    <script
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.client_key') }}">
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-sky-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg p-8 max-w-md w-full">
        <h1 class="text-2xl font-bold text-sky-700 mb-6 text-center">Konfirmasi Pembayaran</h1>

        <!-- Card Order -->
        <div class="bg-sky-50 p-4 rounded-lg mb-6 space-y-2">
            <p><span class="font-semibold text-gray-800">Order ID:</span> {{ $order->order_id }}</p>
            <p><span class="font-semibold text-gray-800">Nama:</span> {{ $order->customer_name }}</p>
            <p><span class="font-semibold text-gray-800">Email:</span> {{ $order->customer_email }}</p>
            <p><span class="font-semibold text-gray-800">Total:</span> <span class="font-bold">Rp {{ number_format($order->amount, 0, ',', '.') }}</span></p>
        </div>

        <button id="pay-button" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-bold py-3 rounded-lg transition duration-200">
            Bayar Sekarang
        </button>
    </div>

    <script>
        document.getElementById('pay-button').addEventListener('click', function (e) {
            e.preventDefault(); // mencegah reload halaman

            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function (result) {
                    window.location.href = "{{ route('konsultasi.chat', $order->id) }}";
                },
                onPending: function (result) {
                    window.location.href = "{{ route('konsultasi.chat', $order->id) }}";
                },
                onError: function (result) {
                    alert("Pembayaran gagal!");
                },
                onClose: function () {
                    alert("Anda menutup popup pembayaran.");
                }
            });
        });
    </script>

</body>
</html>
