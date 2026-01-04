@extends('layouts.app')
@section('title', 'Input Data Laporan Bulanan')
@section('content')

<style>
    * { box-sizing: border-box; }
    table { min-width: 2400px; }
    table input, table select { padding: 6px 10px; font-size: 14px; }

    input[name="no[]"] { max-width: 80px; }
    input[name="anak_ke[]"] { max-width: 70px; }
    input[name="kk[]"], input[name="nik_anak[]"], input[name="nik_ortu[]"] { min-width: 190px; letter-spacing: 1px; }
    input[name="nama_anak[]"], input[name="nama_ortu[]"] { min-width: 260px; }
    input[name="hp[]"] { min-width: 160px; }
    input[name="alamat[]"] { min-width: 220px; }
    input[name="rt[]"], input[name="rw[]"] { max-width: 70px; }
    input[name="bb_lahir[]"], input[name="lila[]"], input[name="lika[]"] { max-width: 90px; }
    input[name="tb_lahir[]"], input[name="tb[]"], input[name="bb[]"] { max-width: 100px; }
    select[name="jk[]"] { min-width: 70px; text-align: center; }

    /* ================= PERBAIKAN KHUSUS ================= */

    /* ASI Eksklusif (1–6) */
    input[name^="asi_"] {
        max-width: 55px;
        text-align: center;
        padding: 4px;
        font-size: 13px;
    }

    /* Perkembangan */
    input[name="kpsp[]"],
    input[name="buku[]"],
    input[name="tindak[]"] {
        max-width: 80px;
        text-align: center;
        padding: 4px;
        font-size: 13px;
    }

    /* ================= END PERBAIKAN ================= */

    .laporan-header {
        background: #F1F7FF;
        border: 1px solid #CFE3FF;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 16px;
        display: flex;
        gap: 24px;
        flex-wrap: wrap;
        align-items: center;
    }
    .laporan-item { display: flex; align-items: center; gap: 8px; }
    .laporan-label { font-weight: 600; color: #374151; min-width: 110px; }
    .laporan-value { font-weight: 700; color: #4FC3F7; }
    .laporan-select {
        padding: 6px 12px;
        border: 1px solid #CBD5E1;
        border-radius: 6px;
        font-size: 14px;
        background: #fff;
    }
    .header-keterangan {
        font-size: 10px;
        color: #555;
        line-height: 1.2;
        margin-top: 2px;
    }
</style>

<form method="POST" action="{{ route('laporan-bulanan.store') }}">
@csrf

<div class="laporan-header">
    <div class="laporan-item">
        <span class="laporan-label">Nama Posyandu</span>
        <input type="text" id="nama_posyandu" name="nama_posyandu" class="laporan-select"
            value="{{ old('nama_posyandu', $nama_posyandu ?? 'BELIMBING') }}"
            required onchange="filterLaporan()">
    </div>

    <div class="laporan-item">
        <span class="laporan-label">Bulan</span>
        <select id="bulan" name="bulan" class="laporan-select" required onchange="filterLaporan()">
            <option value="">Pilih Bulan</option>
            @foreach (['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $b)
                <option value="{{ $b }}" {{ old('bulan', $bulan ?? '') == $b ? 'selected' : '' }}>{{ $b }}</option>
            @endforeach
        </select>
    </div>

    <div class="laporan-item">
        <span class="laporan-label">Tahun</span>
        <select id="tahun" name="tahun" class="laporan-select" required onchange="filterLaporan()">
            <option value="">Pilih Tahun</option>
            @for ($y = date('Y'); $y >= date('Y') - 5; $y--)
                <option value="{{ $y }}" {{ old('tahun', $tahun ?? '') == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
    </div>
</div>

<div class="bg-white p-6 rounded-xl shadow">

    <div class="flex justify-between mb-2">
        <button type="button" id="tambah-baris" class="px-4 py-2 bg-blue-500 text-white rounded">
            Tambah Anak
        </button>

        <a href="{{ route('laporan-bulanan.pdf', [
            'nama_posyandu'=>old('nama_posyandu', $nama_posyandu ?? 'BELIMBING'),
            'bulan'=>old('bulan', $bulan ?? date('F')),
            'tahun'=>old('tahun', $tahun ?? date('Y'))
        ]) }}"
        class="px-4 py-2 bg-green-500 text-white rounded">
            Unduh PDF
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm border border-gray-400 border-collapse">
           <thead class="bg-gray-100 text-center">
<tr>
    <th rowspan="4" class="border p-2">No</th>
    <th rowspan="4" class="border p-2">Anak Ke</th>
    <th rowspan="4" class="border p-2">Jenis Kelamin</th>
    <th rowspan="4" class="border p-2">No KK</th>
    <th rowspan="4" class="border p-2">NIK Anak</th>
    <th rowspan="4" class="border p-2">Nama Anak</th>
    <th rowspan="4" class="border p-2">BB Lahir</th>
    <th rowspan="4" class="border p-2">TB Lahir</th>
    <th rowspan="4" class="border p-2">KIA/KMS</th>
    <th rowspan="4" class="border p-2">IMD</th>
    <th rowspan="4" class="border p-2">Nama Orang Tua</th>
    <th rowspan="4" class="border p-2">NIK Orang Tua</th>
    <th rowspan="4" class="border p-2">No HP</th>
    <th rowspan="4" class="border p-2">Alamat</th>
    <th rowspan="4" class="border p-2">RT</th>
    <th rowspan="4" class="border p-2">RW</th>
    <th rowspan="4" class="border p-2">Tanggal Pengukuran</th>
    <th rowspan="4" class="border p-2">TB</th>
    <th rowspan="4" class="border p-2">Cara Ukur</th>
    <th rowspan="4" class="border p-2">BB</th>
    <th rowspan="4" class="border p-2">Vitamin A</th>

    <th colspan="6" class="border p-2">ASI Eksklusif</th>
    <th colspan="3" class="border p-2">Perkembangan</th>

    <th rowspan="4" class="border p-2">LILA</th>
    <th rowspan="4" class="border p-2">LIKA</th>
</tr>

<tr>
    <th colspan="6" class="border p-2">Umur (Bulan)</th>
    <th class="border p-2">KPSP</th>
    <th class="border p-2">BUKU</th>
    <th class="border p-2">TINDAK</th>
</tr>

<tr>
    <th class="border p-2">1</th>
    <th class="border p-2">2</th>
    <th class="border p-2">3</th>
    <th class="border p-2">4</th>
    <th class="border p-2">5</th>
    <th class="border p-2">6</th>

    <th class="border p-2">DS/DM/DP</th>
    <th class="border p-2">S/TS</th>
    <th class="border p-2">SL/SU/R</th>
</tr>
</thead>

<tbody>

@if($laporan->count())
    @foreach($laporan as $row)
    <tr>
        <td class="border p-2"><input name="no[]" value="{{ $row->no }}" maxlength="3" class="only-number"></td>
        <td class="border p-2"><input name="anak_ke[]" value="{{ $row->anak_ke }}" maxlength="2" class="only-number"></td>

        <td class="border p-2">
            <select name="jk[]">
                <option {{ $row->jk == 'L' ? 'selected' : '' }}>L</option>
                <option {{ $row->jk == 'P' ? 'selected' : '' }}>P</option>
            </select>
        </td>

        <td class="border p-2"><input name="kk[]" value="{{ $row->kk }}" maxlength="16" class="only-number"></td>
        <td class="border p-2"><input name="nik_anak[]" value="{{ $row->nik_anak }}" maxlength="16" class="only-number"></td>

        <td class="border p-2"><input name="nama_anak[]" value="{{ $row->nama_anak }}" maxlength="40" class="only-letter"></td>

        <td class="border p-2"><input name="bb_lahir[]" value="{{ $row->bb_lahir }}" class="only-decimal"></td>
        <td class="border p-2"><input name="tb_lahir[]" value="{{ $row->tb_lahir }}" class="only-decimal"></td>

        <td class="border p-2">
            <select name="kms[]">
                <option value="1" {{ $row->kms == 1 ? 'selected' : '' }}>1</option>
                <option value="2" {{ $row->kms == 2 ? 'selected' : '' }}>2</option>
            </select>
        </td>

        <td class="border p-2">
            <select name="imd[]">
                <option value="1" {{ $row->imd == 1 ? 'selected' : '' }}>1</option>
                <option value="2" {{ $row->imd == 2 ? 'selected' : '' }}>2</option>
            </select>
        </td>

        <td class="border p-2"><input name="nama_ortu[]" value="{{ $row->nama_ortu }}" maxlength="40" class="only-letter"></td>
        <td class="border p-2"><input name="nik_ortu[]" value="{{ $row->nik_ortu }}" maxlength="16" class="only-number"></td>
        <td class="border p-2"><input name="hp[]" value="{{ $row->hp }}" maxlength="12" class="only-number"></td>

        <td class="border p-2"><input name="alamat[]" value="{{ $row->alamat }}" maxlength="30" class="only-letter"></td>
        <td class="border p-2"><input name="rt[]" value="{{ $row->rt }}" maxlength="3" class="only-number"></td>
        <td class="border p-2"><input name="rw[]" value="{{ $row->rw }}" maxlength="3" class="only-number"></td>
        <td class="border p-2"><input type="date" name="tgl_ukur[]" value="{{ $row->tgl_ukur }}"></td>

        <td class="border p-2"><input name="tb[]" value="{{ $row->tb }}" class="only-decimal"></td>

        <td class="border p-2">
            <select name="cara_ukur[]">
                <option value="1" {{ $row->cara_ukur == 1 ? 'selected' : '' }}>1</option>
                <option value="2" {{ $row->cara_ukur == 2 ? 'selected' : '' }}>2</option>
            </select>
        </td>

        <td class="border p-2"><input name="bb[]" value="{{ $row->bb }}" class="only-decimal"></td>

        <td class="border p-2">
            <select name="vit_a[]">
                <option value="1" {{ $row->vit_a == 1 ? 'selected' : '' }}>1</option>
                <option value="2" {{ $row->vit_a == 2 ? 'selected' : '' }}>2</option>
            </select>
        </td>

        @for($i=1;$i<=6;$i++)
            <td class="border p-2">
                <input name="asi_{{ $i }}[]" value="{{ $row->{'asi_'.$i} }}">
            </td>
        @endfor

        <td class="border p-2"><input name="kpsp[]" value="{{ $row->kpsp }}"></td>
        <td class="border p-2"><input name="buku[]" value="{{ $row->buku }}"></td>
        <td class="border p-2"><input name="tindak[]" value="{{ $row->tindak }}"></td>

        <td class="border p-2"><input name="lila[]" value="{{ $row->lila }}" class="only-number"></td>
        <td class="border p-2"><input name="lika[]" value="{{ $row->lika }}" class="only-number"></td>
    </tr>
    @endforeach
@else
    {{-- BARIS KOSONG JIKA BELUM ADA DATA --}}
    <tr>
        <td class="border p-2"><input name="no[]" maxlength="3" class="only-number"></td>
        <td class="border p-2"><input name="anak_ke[]" maxlength="2" class="only-number"></td>
        <td class="border p-2"><select name="jk[]"><option>L</option><option>P</option></select></td>
        <td class="border p-2"><input name="kk[]" maxlength="16" class="only-number"></td>
        <td class="border p-2"><input name="nik_anak[]" maxlength="16" class="only-number"></td>
        <td class="border p-2"><input name="nama_anak[]" maxlength="40" class="only-letter"></td>
        <td class="border p-2"><input name="bb_lahir[]" class="only-decimal"></td>
        <td class="border p-2"><input name="tb_lahir[]" class="only-decimal"></td>
        <td class="border p-2"><select name="kms[]"><option>1</option><option>2</option></select></td>
        <td class="border p-2"><select name="imd[]"><option>1</option><option>2</option></select></td>
        <td class="border p-2"><input name="nama_ortu[]" maxlength="40" class="only-letter"></td>
        <td class="border p-2"><input name="nik_ortu[]" maxlength="16" class="only-number"></td>
        <td class="border p-2"><input name="hp[]" maxlength="12" class="only-number"></td>
        <td class="border p-2"><input name="alamat[]" maxlength="30" class="only-letter"></td>
        <td class="border p-2"><input name="rt[]" maxlength="3" class="only-number"></td>
        <td class="border p-2"><input name="rw[]" maxlength="3" class="only-number"></td>
        <td class="border p-2"><input type="date" name="tgl_ukur[]"></td>
        <td class="border p-2"><input name="tb[]" class="only-decimal"></td>
        <td class="border p-2"><select name="cara_ukur[]"><option>1</option><option>2</option></select></td>
        <td class="border p-2"><input name="bb[]" class="only-decimal"></td>
        <td class="border p-2"><select name="vit_a[]"><option>1</option><option>2</option></select></td>
        @for($i=1;$i<=6;$i++)
            <td class="border p-2"><input name="asi_{{ $i }}[]"></td>
        @endfor
        <td class="border p-2"><input name="kpsp[]"></td>
        <td class="border p-2"><input name="buku[]"></td>
        <td class="border p-2"><input name="tindak[]"></td>
        <td class="border p-2"><input name="lila[]" class="only-number"></td>
        <td class="border p-2"><input name="lika[]" class="only-number"></td>
    </tr>
@endif

</tbody>


</table>
</div>

<div class="flex justify-end mt-4">
    <button type="submit"
        class="px-6 py-2 text-white rounded-lg font-medium"
        style="background:#4FC3F7;">
        Simpan Data
    </button>
</div>

</div>
</form>

{{-- ================= SCRIPT ================= --}}

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: '{{ session('success') }}',
    confirmButtonColor: '#4FC3F7'
});
</script>
@endif

<script>
/* ================= TAMBAH BARIS ================= */
document.getElementById('tambah-baris').addEventListener('click', function () {
    const tbody = document.querySelector('table tbody');
    const row = tbody.querySelector('tr').cloneNode(true);

    row.querySelectorAll('input, select').forEach(el => {
        if (el.tagName === 'INPUT') el.value = '';
        if (el.tagName === 'SELECT') el.selectedIndex = 0;
    });

    tbody.appendChild(row);
});

/* ================= FILTER LAPORAN ================= */
function filterLaporan() {
    const nama_posyandu = document.getElementById('nama_posyandu')?.value;
    const bulan = document.getElementById('bulan')?.value;
    const tahun = document.getElementById('tahun')?.value;

    const params = new URLSearchParams();
    if (nama_posyandu) params.append('nama_posyandu', nama_posyandu);
    if (bulan) params.append('bulan', bulan);
    if (tahun) params.append('tahun', tahun);

    window.location.href = '{{ route("laporan") }}?' + params.toString();
}

/* ================= VALIDASI INPUT ================= */
document.addEventListener('input', function (e) {

    /* ANGKA SAJA */
    if (e.target.classList.contains('only-number')) {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    }

    /* ANGKA + 1 KOMA */
    if (e.target.classList.contains('only-decimal')) {
        let val = e.target.value;
        val = val.replace(/\./g, ',');
        val = val.replace(/[^0-9,]/g, '');

        const parts = val.split(',');
        if (parts.length > 2) {
            val = parts[0] + ',' + parts.slice(1).join('');
        }

        e.target.value = val;
    }

    /* HURUF SAJA (NAMA & ALAMAT) */
    if (e.target.classList.contains('only-letter')) {
        e.target.value = e.target.value.replace(/[^a-zA-Z\s]/g, '');
    }

});
</script>

@endsection