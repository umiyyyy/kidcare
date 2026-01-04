@extends('admin.layout')

@section('content')
<style>
    body {
        background-color: #f4f6f9;
        font-family: 'Segoe UI', sans-serif;
    }

    .settings-container {
        max-width: 1100px;
        margin: auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,.05);
    }

    .section-title {
        font-weight: 600;
        font-size: 18px;
        margin-bottom: 20px;
        border-left: 5px solid #4e73df;
        padding-left: 10px;
        color: #4e73df;
    }

    .form-section {
        margin-bottom: 35px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px 20px;
    }

    .form-group label {
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 5px;
        display: block;
    }

    .form-control {
        width: 100%;
        padding: 9px 11px;
        border-radius: 8px;
        border: 1px solid #ddd;
        font-size: 14px;
    }

    .form-control:focus {
        outline: none;
        border-color: #4e73df;
        box-shadow: 0 0 5px rgba(78,115,223,.2);
    }

    .theme-box {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .save-btn {
        background: #4e73df;
        color: white;
        padding: 10px 25px;
        border-radius: 8px;
        border: none;
        font-size: 15px;
        cursor: pointer;
        float: right;
    }

    .save-btn:hover {
        background: #375acb;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>


<div class="settings-container">

    <h3 style="margin-bottom: 20px;">⚙ PENGATURAN SISTEM</h3>

    <form action="#" method="POST">

        <!-- Informasi Posyandu -->
        <div class="form-section">
            <div class="section-title">📍 Informasi Posyandu</div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Posyandu</label>
                    <input type="text" class="form-control" placeholder="Contoh: Posyandu Melati">
                </div>

                <div class="form-group">
                    <label>Alamat Posyandu</label>
                    <input type="text" class="form-control" placeholder="Jl. Mawar No. 12">
                </div>

                <div class="form-group">
                    <label>No Telepon</label>
                    <input type="text" class="form-control" placeholder="0812-3456-7890">
                </div>

                <div class="form-group">
                    <label>Email Posyandu</label>
                    <input type="email" class="form-control" placeholder="contoh@email.com">
                </div>
            </div>
        </div>

        <!-- Akun Admin -->
        <div class="form-section">
            <div class="section-title">👤 Pengaturan Akun Admin</div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Admin</label>
                    <input type="text" class="form-control" placeholder="Nama Admin">
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" class="form-control" placeholder="admin123">
                </div>

                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" class="form-control" placeholder="********">
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" class="form-control" placeholder="********">
                </div>
            </div>
        </div>

        <!-- Tema -->
        <div class="form-section">
            <div class="section-title">🎨 Tema Tampilan</div>

            <div class="form-grid">
                <div class="form-group">
                    <label>Mode Tampilan</label>
                    <select class="form-control">
                        <option>Mode Terang (Default)</option>
                        <option>Mode Gelap</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Warna Utama</label>
                    <input type="color" class="form-control" value="#4e73df">
                </div>
            </div>
        </div>

        <button class="save-btn">💾 Simpan Pengaturan</button>

    </form>

</div>

@endsection