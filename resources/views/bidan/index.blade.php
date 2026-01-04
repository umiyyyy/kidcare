@extends('layouts.app')

@section('content')

<div class="row g-4">

    <div class="col-md-4">
        <div class="card p-4 shadow-sm">
            <h5 class="fw-bold">Profil</h5>
            <p class="text-muted">Lihat data diri bidan.</p>
            <a href="/profil" class="btn btn-success">Buka</a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 shadow-sm">
            <h5 class="fw-bold">Riwayat</h5>
            <p class="text-muted">Riwayat konsultasi pasien.</p>
            <a href="/riwayat" class="btn btn-primary">Lihat</a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-4 shadow-sm">
            <h5 class="fw-bold">Konsultasi</h5>
            <p class="text-muted">Chat dengan ibu balita.</p>
            <a href="/konsultasi" class="btn btn-warning">Mulai</a>
        </div>
    </div>

</div>

@endsection
