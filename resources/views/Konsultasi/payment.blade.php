<!DOCTYPE html>
<html>
<head>
    <title>Checkout Midtrans</title>
</head>
<body>
    <h1>Form Checkout</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <label>Nama Customer</label><br>
        <input type="text" name="customer_name" value="{{ old('customer_name') }}"><br><br>

        <label>Email</label><br>
        <input type="email" name="customer_email" value="{{ old('customer_email') }}"><br><br>

        <label>Jumlah (Rp)</label><br>
        <input type="number" name="amount" value="{{ old('amount', 100000) }}"><br><br>

        <button type="submit">Lanjut ke Pembayaran</button>
    </form>
</body>
</html>
