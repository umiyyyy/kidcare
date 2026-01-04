@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold mb-4">Edit Data Timbangan</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.timbanganupdate', $timbangan['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nama_anak" class="form-label">Nama Anak</label>
            <input type="text" name="nama_anak" id="nama_anak" class="form-control" value="{{ $timbangan['nama_anak'] }}">
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="berat_badan" class="form-label">Berat Badan (kg)</label>
                <input type="number" step="0.01" name="berat_badan" id="berat_badan" class="form-control" value="{{ $timbangan['berat_badan'] }}">
            </div>
            <div class="col-md-4 mb-3">
                <label for="tinggi_badan" class="form-label">Tinggi Badan (cm)</label>
                <input type="number" step="0.1" name="tinggi_badan" id="tinggi_badan" class="form-control" value="{{ $timbangan['tinggi_badan'] }}">
            </div>
            <div class="col-md-4 mb-3">
                <label for="lingkar_lengan" class="form-label">Lingkar Lengan (cm)</label>
                <input type="number" step="0.1" name="lingkar_lengan" id="lingkar_lengan" class="form-control" value="{{ $timbangan['lingkar_lengan'] }}">
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="lingkar_kepala" class="form-label">Lingkar Kepala (cm)</label>
                <input type="number" step="0.1" name="lingkar_kepala" id="lingkar_kepala" class="form-control" value="{{ $timbangan['lingkar_kepala'] }}">
            </div>
            <div class="col-md-4 mb-3">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                    <option value="L" {{ $timbangan['jenis_kelamin'] == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ $timbangan['jenis_kelamin'] == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="{{ $timbangan['tanggal_lahir'] }}">
            </div>
        </div>

        <div class="mb-3">
            <label for="tanggal_timbang" class="form-label">Tanggal Timbang</label>
            <input type="date" name="tanggal_timbang" id="tanggal_timbang" class="form-control" value="{{ $timbangan['tanggal_timbang'] }}">
        </div>

        

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success">Update Timbangan</button>

            <!-- Tombol Hapus -->
            <a href="#" class="btn btn-danger"
               onclick="if(confirm('Yakin ingin menghapus data ini?')){ document.getElementById('hapus-form').submit(); }">
                Hapus Timbangan
            </a>
        </div>
    </form>

    <form id="hapus-form" action="{{ route('admin.timbanganhapus', $timbangan['id']) }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
</div>
@endsection
