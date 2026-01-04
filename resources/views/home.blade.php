@extends('layouts.app')

@section('title', 'Dashboard Kader')

@section('content')

<style>
    * {
        box-sizing: border-box;
    }
</style>

@php
    $jadwal = \App\Models\JadwalPosyandu::first();
@endphp

<div class="flex">

    <!-- MAIN CONTENT -->
    <main class="flex-1 pl-0 pr-6 py-6 w-full">
        <div class="space-y-6">

           <!-- 🔹 BANNER HEADER -->
<div class="w-full bg-gradient-to-r from-[#0288D1] to-[#4FC3F7] rounded-2xl p-6 flex justify-between items-center shadow-md">

    <div>
        <span class="text-base font-semibold text-white">
            Selamat Pagi, Kader
        </span>

        <p class="text-white opacity-90 text-sm mt-1">
           Kamu memiliki aktivitas baru hari ini. Ayo mulai!
        </p>
    </div>

    <div class="w-20 h-20 bg-white/20 backdrop-blur-lg rounded-full flex justify-center items-center">
        <img src="{{ asset('icon-cactus.png') }}" class="w-10 h-10">
    </div>

</div>


            <!-- 🔹 Menu kotak -->
           <div class="grid grid-cols-1 md:grid-cols-4 gap-6">


                <!-- Input Timbangan -->
                <a href="{{ route('timbangan.create') }}" 
                class="bg-white rounded-2xl shadow-md p-5 h-24 flex justify-between items-center border-l-4 border-blue-500">
                    <div>
                        <p class="text-xs text-blue-600 font-medium">INPUT TIMBANGAN</p>
                    </div>
                    <img src="{{ asset('scale.jpg') }}" class="w-14 h-14 object-contain">
                </a>

                <!-- Jadwal Posyandu -->
                <a href="{{ route('jadwal.index') }}" 
                class="bg-white rounded-2xl shadow-md p-5 h-24 flex justify-between items-center border-l-4 border-yellow-400">
                    <div>
                        <p class="text-xs text-yellow-500 font-medium">JADWAL POSYANDU</p>
                    </div>
                    <img src="{{ asset('calender.png') }}" class="w-14 h-14 object-contain">
                </a>

                

                <!-- Data Timbangan -->
                <a href="{{ route('datatimbangan') }}" 
                class="bg-white rounded-2xl shadow-md p-5 h-24 flex justify-between items-center border-l-4 border-red-400">
                    <div>
                        <p class="text-xs text-red-500 font-medium">DATA TIMBANGAN</p>
                    </div>
                    <img src="{{ asset('image/Clipboard.png') }}">
                </a>



            </div>

            <!-- 🔹 Jadwal Posyandu Mendatang -->
            <div class="bg-white rounded-2xl shadow-lg p-6 mt-6">

                <h3 class="text-lg font-bold text-sky-700 mb-6">Jadwal Posyandu Mendatang</h3>

                @if($jadwal)
                    @php
                        $tanggal = \Carbon\Carbon::parse($jadwal->tanggal_kegiatan);
                    @endphp

                    <!-- Card Biru -->
                    <div class="flex bg-[#F3F8FF] rounded-xl p-4">
                        <div class="bg-sky-700 text-white rounded-lg w-16 h-16 flex flex-col justify-center items-center mr-4">
                            <span class="text-lg font-bold">{{ $tanggal->format('d') }}</span>
                            <span class="text-sm">{{ $tanggal->format('M') }}</span>
                        </div>

                        <div>
                            <p class="font-semibold text-gray-800">{{ $jadwal->lokasi }}</p>
                            <p class="text-gray-600 text-sm">
                                {{ $tanggal->format('l') }}, {{ $tanggal->format('d F') }} • {{ $jadwal->waktu }}
                            </p>
                        </div>
                    </div>

                    <!-- Kegiatan -->
                    <div class="mt-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <p class="text-sm text-gray-700">
                            <span class="font-semibold text-sky-700">Kegiatan:</span>
                        </p>
                        <ul class="list-disc ml-5 text-gray-700 text-sm mt-1">
                            @if($jadwal->kegiatan_1) <li>{{ $jadwal->kegiatan_1 }}</li> @endif
                            @if($jadwal->kegiatan_2) <li>{{ $jadwal->kegiatan_2 }}</li> @endif
                            @if($jadwal->kegiatan_3) <li>{{ $jadwal->kegiatan_3 }}</li> @endif
                            @if($jadwal->kegiatan_4) <li>{{ $jadwal->kegiatan_4 }}</li> @endif
                        </ul>
                    </div>

                @else
                    <p class="text-gray-500 text-sm">Belum ada jadwal posyandu yang diatur.</p>
                @endif

            </div>

        </div>
    </main>
</div>

@endsection