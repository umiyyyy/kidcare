@extends('layouts.app')

@section('title', 'Edit Profil Anak')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 p-4">
    <div class="w-full max-w-2xl bg-white shadow-lg rounded-xl p-8">
        <h2 class="text-2xl font-bold text-sky-700 mb-6 text-center">Edit Profil Anak</h2>

        <!-- Pesan sukses -->
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- Pesan error -->
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded mb-4 text-center">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('updateanak', $anak->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Foto Anak -->
            <div>
                <label class="block font-medium text-sky-700 mb-1">Foto Anak</label>
                @if($anak->foto)
                    <img src="{{ asset('storage/' . $anak->foto) }}" alt="Foto Anak" class="w-24 h-24 object-cover rounded-full mb-2">
                @endif
                <input type="file" name="foto" class="w-full border border-gray-300 rounded px-3 py-2 focus:ring-2 focus:ring-sky-400 focus:outline-none">
                @error('foto')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Anak -->
            <div>
                <label for="nama_anak" class="block font-medium text-sky-700 mb-1">Nama Anak</label>
                <input type="text" name="nama_anak" id="nama_anak" 
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-400"
                       value="{{ old('nama_anak', $anak->nama_anak) }}">
                @error('nama_anak')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Lahir -->
            <div>
                <label for="tanggal_lahir" class="block font-medium text-sky-700 mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-400"
                       value="{{ old('tanggal_lahir', $anak->tanggal_lahir) }}">
                @error('tanggal_lahir')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Jenis Kelamin -->
            <div>
                <label for="jenis_kelamin" class="block font-medium text-sky-700 mb-1">Jenis Kelamin</label>
                <select name="jenis_kelamin" id="jenis_kelamin"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-400">
                    <option value="L" {{ old('jenis_kelamin', $anak->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin', $anak->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Berat Badan -->
            <div>
                <label for="berat_badan" class="block font-medium text-sky-700 mb-1">Berat Badan (kg)</label>
                <input type="number" name="berat_badan" id="berat_badan" step="0.1"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-400"
                       value="{{ old('berat_badan', $anak->berat_badan) }}">
                @error('berat_badan')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tinggi Badan -->
            <div>
                <label for="tinggi_badan" class="block font-medium text-sky-700 mb-1">Tinggi Badan (cm)</label>
                <input type="number" name="tinggi_badan" id="tinggi_badan" step="0.1"
                       class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-sky-400"
                       value="{{ old('tinggi_badan', $anak->tinggi_badan) }}">
                @error('tinggi_badan')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tombol Submit -->
            <div class="flex justify-between mt-6">
                <a href="{{ url()->previous() }}"
                   class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition">Batal</a>
                <button type="submit"
                        class="px-4 py-2 bg-sky-600 text-white rounded hover:bg-sky-700 transition">Update Profil</button>
            </div>
        </form>
    </div>
</div>
@endsection
