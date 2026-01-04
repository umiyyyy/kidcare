@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <h3>Edit Balita</h3>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('anak.update', $anak['id'] ?? 0) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Anak</label>
            <input type="text" name="nama_anak" class="form-control" 
                   value="{{ $anak['nama_anak'] ?? '' }}" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" 
                   value="{{ $anak['tanggal_lahir'] ?? '' }}" required>
        </div>

        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="L" {{ ($anak['jenis_kelamin'] ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ ($anak['jenis_kelamin'] ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Berat Badan (kg)</label>
            <input type="number" step="0.01" name="berat_badan" class="form-control"
                   value="{{ $anak['berat_badan'] ?? 0 }}" required>
        </div>

        <div class="mb-3">
            <label>Tinggi Badan (cm)</label>
            <input type="number" step="0.1" name="tinggi_badan" class="form-control"
                   value="{{ $anak['tinggi_badan'] ?? 0 }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
