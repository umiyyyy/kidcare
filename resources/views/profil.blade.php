@extends('layouts.app')

@section('title', 'Profil')

@section('content')

@php
    $user = $user; // dari Auth
    $profile = $profileData; // dari JSON atau default
@endphp

<div class="p-6">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- CARD PROFIL -->
        <div class="bg-white rounded-xl shadow p-6 space-y-6">
            <div class="flex flex-col items-center">
                <img src="{{ $profile['foto'] ? asset('storage/' . $profile['foto']) : 'https://via.placeholder.com/150' }}" 
                     class="w-32 h-32 rounded-full object-cover">

                <h2 class="mt-4 text-lg font-semibold text-gray-700">
                    {{ $profile['name'] ?? 'Nama Kader' }}
                </h2>

                <p class="text-gray-500 text-sm">{{ $user->email }}</p>
            </div>

            <hr>

            <div class="text-sm">
                <h3 class="font-bold text-gray-700 mb-3 text-base">Informasi</h3>
                <p class="mb-2"><span class="font-semibold">Nama:</span> {{ $profile['name'] ?? '-' }}</p>
                <p class="mb-2"><span class="font-semibold">Email:</span> {{ $user->email }}</p>
                <p class="mb-2"><span class="font-semibold">Telepon:</span> {{ $profile['telepon'] ?? '-' }}</p>
                <p class="mb-2"><span class="font-semibold">Peran:</span> Kader Posyandu</p>
            </div>
        </div>

        <!-- CARD EDIT PROFIL -->
        <div class="bg-white rounded-xl shadow p-6 md:col-span-2 space-y-8">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">Pengaturan Akun</h2>

            <form class="space-y-6" method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-gray-700 font-medium">Nama Lengkap</label>
                        <input 
                            type="text" 
                            name="nama" 
                            value="{{ old('nama', $profile['name']) }}"
                            placeholder="Masukkan nama"
                            class="w-full mt-1 p-3 border rounded-lg focus:ring focus:ring-sky-300">
                    </div>

                    <div>
                        <label class="text-gray-700 font-medium">Nomor Telepon</label>
                        <input 
                            type="text" 
                            name="telepon" 
                            value="{{ old('telepon', $profile['telepon']) }}"
                            placeholder="Masukkan nomor telepon"
                            class="w-full mt-1 p-3 border rounded-lg focus:ring focus:ring-sky-300">
                    </div>

                    <div>
                        <label class="text-gray-700 font-medium">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            value="{{ old('email', $user->email) }}"
                            placeholder="Masukkan email"
                            class="w-full mt-1 p-3 border rounded-lg focus:ring focus:ring-sky-300">
                    </div>

                    <div>
                        <label class="text-gray-700 font-medium">Foto Profil</label>
                        <input 
                            type="file" 
                            name="foto"
                            class="w-full mt-1 p-3 border rounded-lg bg-white">
                    </div>
                </div>

                <button type="submit"
                    class="px-6 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-lg shadow">
                    Simpan Perubahan
                </button>
            </form>
        </div>

    </div>
</div>

@endsection
