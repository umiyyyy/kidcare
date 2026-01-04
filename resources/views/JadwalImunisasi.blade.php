@extends('layouts.app')

@section('title', 'Jadwal Imunisasi - Kader')

@section('content')
<style>
    body {
        background: #F5F8FF;
        font-family: 'Poppins', sans-serif;
    }

    .page-title {
        font-size: 22px;
        font-weight: 600;
        padding: 15px;
        background: #58C5FF;
        color: white;
    }

    .card {
        background: white;
        border-radius: 15px;
        padding: 15px 18px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        margin-bottom: 22px;
    }

    .umur-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .imun-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: white;
        padding: 10px 12px;
        border-radius: 12px;
        border: 1px solid #f0f0f0;
        margin-bottom: 10px;
        gap: 10px;
    }

    .status-box {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 14px;
        font-weight: 600;
    }

    .form-input {
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        padding: 0.4rem 0.6rem;
        font-size: 0.95rem;
        outline: none;
        transition: all 0.2s ease;
    }

    .form-input:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 2px rgba(2, 132, 199, 0.25);
    }
</style>

<div class="container mt-4">

    {{-- POPUP NOTIFIKASI --}}
    @if(session('success'))
        <script>
            alert("{{ session('success') }}");
        </script>
    @endif

    <form action="{{ route('jadwalimunisasi.store') }}" method="POST">
        @csrf

        {{-- INPUT ANAK_ID --}}
        <input type="hidden" name="anak_id" value="{{ request()->get('anak_id', '') }}">

        <!-- 0 Bulan -->
        <div class="card">
            <div class="umur-title">0 Bulan</div>

            <div class="imun-item">
                <span>Hepatitis B </span>
                <div class="status-box">
                    <select name="hepatitis_b1_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->hepatitis_b1_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->hepatitis_b1_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="hepatitis_b1_tanggal" class="form-input" value="{{ optional($jadwal)->hepatitis_b1_tanggal }}">
                </div>
            </div>

            <div class="imun-item">
                <span>Polio </span>
                <div class="status-box">
                    <select name="polio0_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->polio0_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->polio0_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="polio0_tanggal" class="form-input" value="{{ optional($jadwal)->polio0_tanggal }}">
                </div>
            </div>

            <div class="imun-item">
                <span>BCG</span>
                <div class="status-box">
                    <select name="bcg_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->bcg_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->bcg_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="bcg_tanggal" class="form-input" value="{{ optional($jadwal)->bcg_tanggal }}">
                </div>
            </div>
        </div>

        <!-- 2 Bulan -->
        <div class="card">
            <div class="umur-title">2 Bulan</div>

            <div class="imun-item">
                <span>Hepatitis B</span>
                <div class="status-box">
                    <select name="rotavirus1_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->rotavirus1_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->rotavirus1_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="rotavirus1_tanggal" class="form-input" value="{{ optional($jadwal)->rotavirus1_tanggal }}">
                </div>
            </div>

            <div class="imun-item">
                <span>Polio</span>
                <div class="status-box">
                    <select name="pcv1_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->pcv1_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->pcv1_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="pcv1_tanggal" class="form-input" value="{{ optional($jadwal)->pcv1_tanggal }}">
                </div>
            </div>

            <div class="imun-item">
                <span>DPT-HB-HiB </span>
                <div class="status-box">
                    <select name="hib1_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->hib1_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->hib1_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="hib1_tanggal" class="form-input" value="{{ optional($jadwal)->hib1_tanggal }}">
                </div>
            </div>
        </div>

        <!-- 3 Bulan -->
        <div class="card">
            <div class="umur-title">3 Bulan</div>

            <div class="imun-item">
                <span>Hepatitis B </span>
                <div class="status-box">
                    <select name="hib2_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->hib2_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->hib2_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="hib2_tanggal" class="form-input" value="{{ optional($jadwal)->hib2_tanggal }}">
                </div>
            </div>

            <div class="imun-item">
                <span>Polio</span>
                <div class="status-box">
                    <select name="dtp2_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->dtp2_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->dtp2_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="dtp2_tanggal" class="form-input" value="{{ optional($jadwal)->dtp2_tanggal }}">
                </div>
            </div>

            <div class="imun-item">
                <span>DPT-HB-HiB</span>
                <div class="status-box">
                    <select name="polio2_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->polio2_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->polio2_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="polio2_tanggal" class="form-input" value="{{ optional($jadwal)->polio2_tanggal }}">
                </div>
            </div>
        </div>

        <!-- 4 Bulan -->
        <div class="card">
            <div class="umur-title">4 Bulan</div>

            <div class="imun-item">
                <span>Hepatitis B </span>
                <div class="status-box">
                    <select name="hib3_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->hib3_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->hib3_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="hib3_tanggal" class="form-input" value="{{ optional($jadwal)->hib3_tanggal }}">
                </div>
            </div>

            <div class="imun-item">
                <span>Polio</span>
                <div class="status-box">
                    <select name="pcv2_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->pcv2_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->pcv2_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="pcv2_tanggal" class="form-input" value="{{ optional($jadwal)->pcv2_tanggal }}">
                </div>
            </div>

            <div class="imun-item">
                <span>DPT-HBH-HiB</span>
                <div class="status-box">
                    <select name="polio3_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->polio3_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->polio3_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="polio3_tanggal" class="form-input" value="{{ optional($jadwal)->polio3_tanggal }}">
                </div>
            </div>
        </div>

        <!-- 9 Bulan -->
        <div class="card">
            <div class="umur-title">9 Bulan</div>

            <div class="imun-item">
                <span>Campak Rubella</span>
                <div class="status-box">
                    <select name="campak_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->campak_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->campak_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="campak_tanggal" class="form-input" value="{{ optional($jadwal)->campak_tanggal }}">
                </div>
            </div>
        </div>

        <!-- 18 Bulan -->
        <div class="card">
            <div class="umur-title">18 Bulan</div>

            <div class="imun-item">
                <span>Hepatitis B</span>
                <div class="status-box">
                    <select name="dpt_lanjut_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->dpt_lanjut_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->dpt_lanjut_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="dpt_lanjut_tanggal" class="form-input" value="{{ optional($jadwal)->dpt_lanjut_tanggal }}">
                </div>
            </div>

            <div class="imun-item">
                <span>Campak Rubella</span>
                <div class="status-box">
                    <select name="polio_lanjut_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->polio_lanjut_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->polio_lanjut_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="polio_lanjut_tanggal" class="form-input" value="{{ optional($jadwal)->polio_lanjut_tanggal }}">
                </div>
            </div>

            <div class="imun-item">
                <span>DPT-HB-Hib</span>
                <div class="status-box">
                    <select name="dpt_hb_hib_lanjut_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->dpt_hb_hib_lanjut_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->dpt_hb_hib_lanjut_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="dpt_hb_hib_lanjut_tanggal" class="form-input" value="{{ optional($jadwal)->dpt_hb_hib_lanjut_tanggal }}">
                </div>
            </div>
        </div>

        <!-- 59 Bulan -->
        <div class="card">
            <div class="umur-title">59 Bulan (5 Tahun)</div>

            <div class="imun-item">
                <span>Campak Rubella</span>
                <div class="status-box">
                    <select name="campak_lanjut_status" class="form-input">
                        <option value="Belum" {{ optional($jadwal)->campak_lanjut_status == 'Belum' ? 'selected' : '' }}>Belum</option>
                        <option value="Sudah" {{ optional($jadwal)->campak_lanjut_status == 'Sudah' ? 'selected' : '' }}>Sudah</option>
                    </select>
                    <input type="date" name="campak_lanjut_tanggal" class="form-input" value="{{ optional($jadwal)->campak_lanjut_tanggal }}">
                </div>
            </div>

            <!-- TOMBOL SIMPAN -->
            <div class="flex justify-end mt-4">
                <button type="submit" class="px-6 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-lg shadow">
                    Simpan Perubahan
                </button>
            </div>
        </div>

    </form>
</div>
@endsection