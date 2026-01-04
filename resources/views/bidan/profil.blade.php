@extends('bidan.app')

@section('content')

<div class="container" style="max-width: 900px; margin-top: 20px;">

    <!-- JUDUL -->
    <h2 style="font-weight: 700;">Profil Saya (Bidan)</h2>

    <!-- KARTU PROFIL ATAS -->
    <div style="background: white; padding: 20px; border-radius: 10px; margin-top: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

        <div style="display: flex; align-items: center;">
            <img src="https://cdn-icons-png.flaticon.com/512/921/921347.png" 
                 style="width: 120px; height: 120px; border-radius: 10px; margin-right: 20px;">
            
            <div>
                <h3 style="font-weight: 700; margin: 0;">Bidan Siti Aminah, S.Keb</h3>

                <span style="
                    background: #2ecc71; 
                    padding: 6px 12px; 
                    color: white; 
                    border-radius: 6px; 
                    display: inline-block; 
                    font-size: 14px;
                    margin-top: 10px;
                ">
                    ✔ Aktif & Tersedia untuk Konsultasi
                </span>
            </div>
        </div>

    </div>

    <!-- INFORMASI DASAR -->
    <div style="background: white; padding: 20px; border-radius: 10px; margin-top: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

        <h4 style="font-weight: 700; margin-bottom: 15px;">Informasi Dasar</h4>

        <table style="width: 100%; font-size: 15px;">
            <tr>
                <td style="font-weight: bold; width: 200px;">Nama Lengkap</td>
                <td>Siti Aminah, S.Keb.</td>
            </tr>

            <tr>
                <td style="font-weight: bold;">Nomor STRA</td>
                <td>13456789</td>
            </tr>

            <tr>
                <td style="font-weight: bold;">Spesialisasi</td>
                <td>Kesehatan Ibu & Anak, Kehamilan (ANC), KB, Imunisasi</td>
            </tr>

            <tr>
                <td style="font-weight: bold;">Pengalaman</td>
                <td>10 Tahun</td>
            </tr>

            <tr>
                <td style="font-weight: bold;">Bergabung</td>
                <td>Januari 2015</td>
            </tr>
        </table>

    </div>

    <!-- JADWAL PRAKTIK -->
    <div style="background: white; padding: 20px; border-radius: 10px; margin-top: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">

        <h4 style="font-weight: 700; margin-bottom: 15px;">Jadwal Praktik & Online</h4>

        <table style="width: 100%; font-size: 15px;">
            <tr>
                <td style="font-weight: bold; width: 200px;">Senin - Jumat</td>
                <td>09:00 - 17:00</td>
            </tr>

            <tr>
                <td style="font-weight: bold;">Sabtu</td>
                <td>
                    09:00 - 14:00 
                    <span style="
                        background: #2ecc71;
                        padding: 4px 8px;
                        color: white;
                        border-radius: 5px;
                        font-size: 13px;
                        margin-left: 5px;
                    ">✔ Tersedia</span>
                </td>
            </tr>
        </table>

        <p style="margin-top: 15px; line-height: 1.6;">
            Saya berfokus membantu ibu dan anak dalam kesehatan.  
            Menangani layanan ANC, persalinan, KB, imunisasi.  
            Mari konsultasi!
        </p>

        <p style="margin-top: 10px;">
            ⭐ <strong>6.9</strong> (255+ Ulasan Positif)
        </p>

    </div>

    <!-- TOMBOL -->
    <div style="margin-top: 25px; text-align: center;">
        <button style="
            background: #3498db; 
            color: white; 
            padding: 10px 20px; 
            border-radius: 8px; 
            border: none;
        ">✏ Edit Profil</button>

        <button style="
            background: #2ecc71; 
            color: white; 
            padding: 10px 20px; 
            border-radius: 8px; 
            border: none;
            margin-left: 10px;
        ">🔗 Bagikan Profil</button>
    </div>

</div>

@endsection
