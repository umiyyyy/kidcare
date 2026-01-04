@extends('admin.layout')

@section('header_title', 'Aktivitas Terbaru')

@section('content')

<h2 class="fw-bold mb-4">Aktivitas Terbaru</h2>

<div class="card shadow-sm p-4">
    <ul class="list-group">

        <li class="list-group-item d-flex justify-content-between align-items-center">
            Pencatatan imunisasi balita Aisyah
            <span class="badge bg-success">Baru</span>
        </li>

        <li class="list-group-item d-flex justify-content-between align-items-center">
            Penimbangan balita Rafi
            <span class="badge bg-info">Hari ini</span>
        </li>

        <li class="list-group-item d-flex justify-content-between align-items-center">
            Kader mengunggah laporan bulanan
            <span class="badge bg-primary">Kemarin</span>
        </li>

    </ul>
</div>

@endsection
