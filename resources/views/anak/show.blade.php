@extends('layouts.app')

@section('title', 'Detail Profil Anak')

@section('content')
<div class="flex justify-center items-start py-16">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-xl border border-sky-200">

        <!-- Judul -->
        <h1 class="text-3xl font-bold text-sky-700 text-center mb-6">
            Profil Anak 👶
        </h1>

        <!-- Tombol Aksi -->
        <div class="flex justify-between mb-6 space-x-2">
            <!-- Tambah Profil Anak -->
            <a href="{{ route('anak.create') }}"
               class="flex-1 bg-green-600 text-white font-bold py-2 px-4 rounded-lg text-center hover:bg-green-700 transition">
               + Tambah Anak
            </a>

            <!-- Edit Profil Anak -->
            <a href="{{ route('anak.editAnak', $anak->id) }}"
   class="flex-1 bg-yellow-500 text-white font-bold py-2 px-4 rounded-lg text-center hover:bg-yellow-600 transition">
   ✏️ Edit
</a>


            <!-- Hapus Profil Anak -->
            <form action="{{ route('anak.destroyAnak', $anak->id) }}" method="POST" class="flex-1">
    @csrf
    @method('DELETE')
    <button type="submit"
            onclick="return confirm('Apakah Anda yakin ingin menghapus anak ini?')"
            class="w-full bg-red-600 text-white font-bold py-2 px-4 rounded-lg hover:bg-red-700 transition">
        🗑️ Hapus
    </button>
</form>

        </div>

        <!-- Foto Anak -->
        @if($anak->foto_anak)
            <div class="flex justify-center mb-6">
                <img src="{{ asset('storage/' . $anak->foto_anak) }}" 
                     alt="{{ $anak->nama_anak }}" 
                     class="w-40 h-40 object-cover rounded-full border border-sky-300">
            </div>
        @endif

        <!-- Detail Anak -->
        <div class="space-y-4">
            <div>
                <h2 class="font-semibold text-gray-700">Nama:</h2>
                <p class="text-gray-900">{{ $anak->nama_anak }}</p>
            </div>

            <div>
                <h2 class="font-semibold text-gray-700">Jenis Kelamin:</h2>
                <p class="text-gray-900">{{ $anak->jenis_kelamin }}</p>
            </div>

            <div>
                <h2 class="font-semibold text-gray-700">Tanggal Lahir:</h2>
                <p class="text-gray-900">{{ \Carbon\Carbon::parse($anak->tanggal_lahir)->format('d F Y') }}</p>
            </div>

            <div>
                <h2 class="font-semibold text-gray-700">Berat Badan:</h2>
                <p class="text-gray-900">{{ $anak->berat_badan }} kg</p>
            </div>

            <div>
                <h2 class="font-semibold text-gray-700">Tinggi Badan:</h2>
                <p class="text-gray-900">{{ $anak->tinggi_badan }} cm</p>
            </div>
        </div>

        <!-- Tombol Kembali -->
        <a href="{{ route('beranda') }}" 
           class="block text-center mt-6 text-sky-600 font-semibold hover:underline">
            ← Kembali ke Beranda
        </a>

    </div>
</div>
@endsection
