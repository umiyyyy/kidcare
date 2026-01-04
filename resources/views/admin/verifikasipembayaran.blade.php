@extends('admin.layout')

@section('content')

<style>
    .empty-wrapper {
        min-height: 85vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .empty-card {
        background: white;
        padding: 50px;
        border-radius: 22px;
        width: 90%;
        max-width: 900px;
        text-align: center;
        box-shadow: 0 10px 35px rgba(0, 0, 0, 0.08);
        border: 1px solid #eef1f6;
        animation: fadeIn 0.5s ease;
    }

    .empty-icon {
        width: 180px;
        margin-bottom: 20px;
        opacity: 0.95;
    }

    h2 {
        font-weight: 800;
        color: #1d3557;
        font-size: 32px;
    }

    .empty-text {
        font-size: 17px;
        color: #6b7280;
        margin-bottom: 15px;
    }

    .btn-refresh {
        background: #2563eb;
        padding: 12px 22px;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        transition: 0.2s;
        border: none;
    }

    .btn-refresh:hover {
        background: #1d4ed8;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="empty-wrapper">
    <div class="empty-card">

        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" 
             class="empty-icon" alt="Empty">

        <h2>Belum Ada Pembayaran Masuk</h2>

        <p class="empty-text">
            Saat ini belum ada transaksi pembayaran yang diterima.<br>
            Silakan cek kembali beberapa saat lagi.
        </p>

        <button onclick="location.reload()" class="btn-refresh">
            🔄 Perbarui Halaman
        </button>

    </div>
</div>

@endsection