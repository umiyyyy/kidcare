<!-- resources/views/anak/create.blade.php -->
@extends('layouts.app')

@section('title', 'Tambah Profil Anak')

@section('content')
<div class="flex justify-center items-start py-16">
    <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-xl border border-sky-200">

        <!-- Judul -->
        <h1 class="text-3xl font-bold text-sky-700 text-center mb-6">
            Tambah Profil Anak 👶
        </h1>

        <!-- FORM -->
        <form action="{{ route('anak.store') }}" method="POST" class="space-y-5" enctype="multipart/form-data">
            @csrf

            <!-- Nama Anak -->
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Anak</label>
                <input type="text" name="nama_anak"
                       class="w-full p-3 border border-sky-300 rounded-lg focus:ring focus:ring-sky-200"
                       placeholder="Masukkan nama anak" required>
            </div>

            <!-- Jenis Kelamin -->
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Jenis Kelamin</label>
                <select name="jenis_kelamin"
                        class="w-full p-3 border border-sky-300 rounded-lg focus:ring focus:ring-sky-200"
                        required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <!-- Tanggal Lahir -->
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir"
                       class="w-full p-3 border border-sky-300 rounded-lg focus:ring focus:ring-sky-200"
                       required>
            </div>

            <!-- Berat Badan -->
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Berat Badan (kg)</label>
                <input type="number" step="0.1" name="berat_badan"
                       class="w-full p-3 border border-sky-300 rounded-lg focus:ring focus:ring-sky-200"
                       placeholder="Contoh: 12.5" required>
            </div>

            <!-- Tinggi Badan -->
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Tinggi Badan (cm)</label>
                <input type="number" name="tinggi_badan"
                       class="w-full p-3 border border-sky-300 rounded-lg focus:ring focus:ring-sky-200"
                       placeholder="Contoh: 90" required>
            </div>

            <!-- Foto Anak -->
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Foto Anak</label>
                <input type="file" name="foto_anak" class="w-full border p-2 rounded-lg focus:ring focus:ring-sky-200">
            </div>

            <!-- Tombol Submit -->
            <button type="submit"
                class="w-full bg-sky-600 text-white font-bold p-3 rounded-lg hover:bg-sky-700 transition">
                Simpan Profil Anak
            </button>

            <!-- Tombol Kembali -->
            <a href="{{ route('beranda') }}" 
               class="block text-center mt-3 text-sky-600 font-semibold hover:underline">
                ← Kembali ke Beranda
            </a>

        </form>
    </div>
</div>
@endsection
