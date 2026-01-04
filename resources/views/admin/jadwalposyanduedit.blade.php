@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <h3 class="fw-bold">Edit Jadwal Posyandu</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.jadwalposyandu.update', $jadwal->id) }}" method="POST">
        @csrf
        @method('POST') <!-- Karena di routes pakai POST untuk update -->
        
        <div class="mb-3">
            <label for="tanggal_kegiatan" class="form-label">Tanggal Kegiatan</label>
            <input type="date" name="tanggal_kegiatan" id="tanggal_kegiatan" class="form-control" value="{{ $jadwal->tanggal_kegiatan }}">
        </div>

        <div class="mb-3">
            <label for="waktu" class="form-label">Waktu</label>
            <input type="text" name="waktu" id="waktu" class="form-control" value="{{ $jadwal->waktu }}" placeholder="08:00 - 12:00">
        </div>

        <div class="mb-3">
            <label for="lokasi" class="form-label">Lokasi</label>
            <input type="text" name="lokasi" id="lokasi" class="form-control" value="{{ $jadwal->lokasi }}">
        </div>

        <div class="mb-3">
            <label for="pelaksana" class="form-label">Pelaksana</label>
            <input type="text" name="pelaksana" id="pelaksana" class="form-control" value="{{ $jadwal->pelaksana }}">
        </div>

        <div class="mb-3">
            <label for="kegiatan_1" class="form-label">Kegiatan 1</label>
            <input type="text" name="kegiatan_1" id="kegiatan_1" class="form-control" value="{{ $jadwal->kegiatan_1 }}">
        </div>

        <div class="mb-3">
            <label for="kegiatan_2" class="form-label">Kegiatan 2</label>
            <input type="text" name="kegiatan_2" id="kegiatan_2" class="form-control" value="{{ $jadwal->kegiatan_2 }}">
        </div>

        <div class="mb-3">
            <label for="kegiatan_3" class="form-label">Kegiatan 3</label>
            <input type="text" name="kegiatan_3" id="kegiatan_3" class="form-control" value="{{ $jadwal->kegiatan_3 }}">
        </div>

        <div class="mb-3">
            <label for="kegiatan_4" class="form-label">Kegiatan 4</label>
            <input type="text" name="kegiatan_4" id="kegiatan_4" class="form-control" value="{{ $jadwal->kegiatan_4 }}">
        </div>

        <button type="submit" class="btn btn-success">Update Jadwal</button>

       

    
</div>
@endsection
