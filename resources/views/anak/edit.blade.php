@extends('layouts.app')

@section('title', 'Edit Profil Anak')

@section('content')
<div class="flex justify-center items-start py-16">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-xl border border-sky-200">

        <h1 class="text-3xl font-bold text-sky-700 text-center mb-6">
            Edit Profil Anak 👶
        </h1>

        <form action="{{ route('anak.update', $anak->id) }}" method="POST" class="space-y-5" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Anak</label>
                <input type="text" name="nama_anak" value="{{ $anak->nama_anak }}"
                       class="w-full p-3 border border-sky-300 rounded-lg focus:ring focus:ring-sky-200" required>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="w-full p-3 border border-sky-300 rounded-lg focus:ring focus:ring-sky-200" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki" {{ $anak->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ $anak->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ $anak->tanggal_lahir }}"
                       class="w-full p-3 border border-sky-300 rounded-lg focus:ring focus:ring-sky-200" required>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Berat Badan (kg)</label>
                <input type="number" step="0.1" name="berat_badan" value="{{ $anak->berat_badan }}"
                       class="w-full p-3 border border-sky-300 rounded-lg focus:ring focus:ring-sky-200" required>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Tinggi Badan (cm)</label>
                <input type="number" name="tinggi_badan" value="{{ $anak->tinggi_badan }}"
                       class="w-full p-3 border border-sky-300 rounded-lg focus:ring focus:ring-sky-200" required>
            </div>

            <div>
                <label class="block font-semibold text-gray-700 mb-1">Foto Anak</label>
                <input type="file" name="foto_anak" class="w-full border p-2 rounded-lg focus:ring focus:ring-sky-200">
                @if($anak->foto_anak)
                    <img src="{{ asset('storage/' . $anak->foto_anak) }}" alt="Foto Anak" class="w-32 h-32 object-cover rounded mt-2 border">
                @endif
            </div>

            <button type="submit"
                class="w-full bg-yellow-500 text-white font-bold p-3 rounded-lg hover:bg-yellow-600 transition">
                Simpan Perubahan
            </button>

            <a href="{{ route('anak.show', $anak->id) }}" 
               class="block text-center mt-3 text-sky-600 font-semibold hover:underline">
                ← Kembali ke Profil Anak
            </a>
        </form>

    </div>
</div>
@endsection
