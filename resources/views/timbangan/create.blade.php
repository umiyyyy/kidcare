@extends('layouts.app')

@section('title', isset($data) ? 'Edit Timbangan Anak' : 'Input Timbangan Anak')

@section('content')

<style>
    .form-input {
        width: 100%;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        padding: 0.625rem;
        font-size: 0.95rem;
        background: white;
    }
    .form-input:focus {
        border-color: #0284c7;
        box-shadow: 0 0 0 2px rgba(2,132,199,.25);
        outline: none;
    }
</style>

<div class="w-full">

<h2 class="text-2xl font-bold text-sky-700 mb-6">
    {{ isset($data) ? 'Edit Data Timbangan Anak' : 'Input Timbangan Anak' }}
</h2>

<div class="bg-white p-8 rounded-2xl shadow-md border w-full">

<form
    action="{{ isset($data) ? route('timbangan.update',$data->id) : route('timbangan.store') }}"
    method="POST"
    class="space-y-10">

@csrf
@if(isset($data)) @method('PUT') @endif

{{-- ================= PILIH ANAK ================= --}}
<div>
    <label class="font-medium block mb-2">Pilih Anak</label>
    <select id="id_anak" name="id_anak" class="form-input" required>
    <option value="">-- Pilih Anak --</option>

    @if(is_array($anaks) && count($anaks) > 0)
        @foreach($anaks as $anak)
            <option
                value="{{ $anak['id'] }}"
                data-nama="{{ $anak['nama_anak'] }}"
                data-jk="{{ $anak['jenis_kelamin'] }}"
                data-lahir="{{ $anak['tanggal_lahir'] }}"
            >
                {{ $anak['nama_anak'] }}
                ({{ \Carbon\Carbon::parse($anak['tanggal_lahir'])->format('d-m-Y') }})
            </option>
        @endforeach
    @else
        <option disabled>❌ Data anak tidak ditemukan</option>
    @endif
</select>

</div>

{{-- ================= BIODATA (DISPLAY ONLY) ================= --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="font-medium">Nama Anak</label>
        <input type="text" id="nama_anak_display" class="form-input bg-gray-100" readonly>
    </div>

    <div>
        <label class="font-medium">Jenis Kelamin</label>
        <input type="text" id="jenis_kelamin_display" class="form-input bg-gray-100" readonly>
    </div>

    <div>
        <label class="font-medium">Tanggal Lahir</label>
        <input type="date" id="tanggal_lahir" class="form-input bg-gray-100" readonly>
    </div>

    <div>
        <label class="font-medium">Usia</label>
        <input type="text" id="usia" class="form-input bg-gray-100" readonly>
    </div>
</div>

<hr>

{{-- ================= FORM TIMBANGAN ================= --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label class="font-medium">Tanggal Timbang</label>
        <input type="date" name="tanggal_timbang" class="form-input"
               value="{{ $data->tanggal_timbang ?? '' }}" required>
    </div>

    <div>
        <label class="font-medium">Berat Badan (kg)</label>
        <input type="number" name="berat_badan" step="0.1" class="form-input"
               value="{{ $data->berat_badan ?? '' }}" required>
    </div>

    <div>
        <label class="font-medium">Tinggi Badan (cm)</label>
        <input type="number" name="tinggi_badan" class="form-input"
               value="{{ $data->tinggi_badan ?? '' }}" required>
    </div>

    <div>
        <label class="font-medium">Lingkar Lengan</label>
        <input type="number" name="lingkar_lengan" class="form-input"
               value="{{ $data->lingkar_lengan ?? '' }}">
    </div>

    <div>
        <label class="font-medium">Lingkar Kepala</label>
        <input type="number" name="lingkar_kepala" class="form-input"
               value="{{ $data->lingkar_kepala ?? '' }}">
    </div>
</div>

<div class="flex justify-end">
    <button class="px-6 py-2 bg-sky-600 text-white rounded-lg">
        {{ isset($data) ? 'Perbarui Data' : 'Simpan Data' }}
    </button>
</div>

</form>
</div>
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const select = document.getElementById('id_anak');
    const nama  = document.getElementById('nama_anak_display');
    const jk    = document.getElementById('jenis_kelamin_display');
    const lahir = document.getElementById('tanggal_lahir');
    const usia  = document.getElementById('usia');

    function updateBiodata() {
        const opt = select.options[select.selectedIndex];
        if (!opt || !opt.dataset.nama) return;

        nama.value  = opt.dataset.nama;
        jk.value    = opt.dataset.jk;
        lahir.value = opt.dataset.lahir;

        const tglLahir = new Date(opt.dataset.lahir);
        const today = new Date();

        let tahun = today.getFullYear() - tglLahir.getFullYear();
        let bulan = today.getMonth() - tglLahir.getMonth();

        if (today.getDate() < tglLahir.getDate()) bulan--;
        if (bulan < 0) {
            tahun--;
            bulan += 12;
        }

        usia.value = (tahun > 0 ? tahun + ' tahun ' : '') + bulan + ' bulan';
    }

    select.addEventListener('change', updateBiodata);
    updateBiodata(); // auto jalan saat edit
});
</script>
@endpush
