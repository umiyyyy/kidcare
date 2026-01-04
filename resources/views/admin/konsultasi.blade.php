@extends('admin.layout')

@section('header_title', 'Konsultasi Chat')

@section('content')

@php
    // FIX ERROR: Jika variabel tidak dikirim, buat array kosong
    $konsultasi = $konsultasi ?? [];
@endphp

<div class="container py-4">
    <h4 class="mb-4 text-primary fw-bold">Konsultasi Chat</h4>

    {{-- Chat Box --}}
    <div class="chat-box border rounded p-3 mb-3" id="chat-box" 
         style="height: 500px; overflow-y: auto; background-color: #f8f9fa;">

        @foreach($konsultasi as $c)
            @php
                $sender = $c['sender'] ?? 'user';
                $nama = $c['nama'] ?? 'Pengguna';
                $pesan = $c['pesan'] ?? '';
                $tanggal = $c['tanggal'] ?? date('d M Y H:i');
            @endphp

            @if($sender == 'user')
                <div class="chat-message d-flex mb-2">
                    <div class="chat-bubble user p-3 rounded shadow-sm">
                        <strong>{{ $nama }}</strong><br>
                        {{ $pesan }}
                        <div class="text-muted small">{{ $tanggal }}</div>
                    </div>
                </div>
            @else
                <div class="chat-message d-flex justify-content-end mb-2">
                    <div class="chat-bubble admin p-3 rounded shadow-sm text-white" 
                         style="background:#0F233F;">
                        <strong>Admin</strong><br>
                        {{ $pesan }}
                        <div class="text-light small">{{ $tanggal }}</div>
                    </div>
                </div>
            @endif
        @endforeach

    </div>

</div>

@endsection
