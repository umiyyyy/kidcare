@extends('layouts.app')

@section('title', 'Profil Bidan')

@section('content')

<style>
  

    .form-card {
        background: white;
        padding: 24px;
        border-radius: 1rem;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        border: 1px solid #e5e9f0;
    }

    .form-input {
        width: 100%;
        border: 1px solid #d1d5db;
        padding: 10px 14px;
        border-radius: 0.75rem;
        outline: none;
        transition: .15s;
    }

    .form-input:focus {
        border-color: #0ea5e9;
        box-shadow: 0 0 0 3px rgba(14,165,233,.2);
    }
</style>

<main class="flex-1 p-8 w-full max-w-3xl mx-auto">

    <!-- HEADER -->
    <h2 class="text-3xl font-bold text-sky-700 mb-8">Profil Bidan</h2>

    <!-- FLASH MESSAGE -->
    @if(session('success'))
        <div class="p-3 bg-green-100 text-green-700 border-l-4 border-green-500 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-3 bg-red-100 text-red-700 border-l-4 border-red-500 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($bidan)
        <!-- PROFILE CARD -->
        <div class="bg-white shadow-md rounded-2xl p-5 flex items-center gap-4 border border-gray-100 mb-6">
            @if($bidan->foto)
                <img src="{{ asset('storage/' . $bidan->foto) }}" class="w-20 h-20 object-cover rounded-full border border-gray-300 shadow-sm">
            @else
                <img src="https://via.placeholder.com/100" class="w-20 h-20 object-cover rounded-full border border-gray-300 shadow-sm">
            @endif

            <div>
                <h3 class="font-semibold text-xl text-gray-800">{{ $bidan->nama }}</h3>
                <p class="text-sm text-gray-500">NIP: {{ $bidan->nip ?? '-' }}</p>
            </div>
        </div>

        <!-- FORM CARD -->
        <div class="form-card">
            <form action="{{ route('profilbidan.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Nama -->
                <div>
                    <label class="font-medium text-gray-700 block mb-1">Nama</label>
                    <input type="text" name="nama" class="form-input" value="{{ $bidan->nama ?? '' }}" required>
                </div>

                <!-- Nomor Telepon -->
                <div>
                    <label class="font-medium text-gray-700 block mb-1">Nomor Telepon</label>
                    <input type="text" name="nomor_telepon" class="form-input" value="{{ $bidan->nomor_telepon ?? '' }}">
                </div>

                <!-- Email -->
                <div>
                    <label class="font-medium text-gray-700 block mb-1">Email</label>
                    <input type="email" name="email" class="form-input" value="{{ $bidan->email ?? '' }}">
                </div>

                <!-- Nomor STR -->
                <div>
                    <label class="font-medium text-gray-700 block mb-1">Nomor STR</label>
                    <input type="text" name="nomor_str" class="form-input" value="{{ $bidan->nomor_str ?? '' }}">
                </div>

                <!-- Foto -->
                <div>
                    <label class="font-medium text-gray-700 block mb-1">Foto Profil</label>
                    <input type="file" name="foto" class="form-input">
                </div>

                <!-- BUTTON -->
                <div class="flex justify-end pt-4">
                    <button class="bg-sky-600 hover:bg-sky-700 text-white font-semibold py-3 px-10 rounded-lg shadow-md transition">
                        Update Profil
                    </button>
                </div>
            </form>
        </div>
    @else
        <p class="text-center text-gray-500">Data profil bidan belum tersedia.</p>
    @endif

</main>

@endsection
