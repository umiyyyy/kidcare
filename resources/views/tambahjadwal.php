@extends('layouts.app')

@section('title', 'Input Timbangan Anak')

@section('content')
<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    @include('sidebar')

    <!-- KONTEN -->
    <div class="flex-1 flex flex-col px-10 py-8">

        <!-- CARD FORM -->
        <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">

            <!-- HEADER FORM -->
            <div class="bg-sky-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Form Tambah Jadwal Posyandu</h3>
            </div>

            <!-- ISI FORM -->
            <div class="p-8">
                <form>
                    <!-- INPUTAN UTAMA -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Posyandu</label>
                            <input type="text" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Tanggal</label>
                            <input type="date" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Waktu</label>
                            <input type="time" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                    </div>

                    <!-- CARD KEGIATAN -->
                    <div class="bg-white shadow-sm rounded-xl p-5 border border-gray-200 mb-8">
                        <h3 class="text-base font-semibold text-gray-700 mb-3">Kegiatan Posyandu</h3>
                        <div class="space-y-3">
                            <input type="text" placeholder="Kegiatan 1" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            <input type="text" placeholder="Kegiatan 2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            <input type="text" placeholder="Kegiatan 3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            <input type="text" placeholder="Kegiatan 4" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        </div>
                    </div>

                    <!-- TOMBOL -->
                    <div class="flex justify-end gap-3">
                        <button type="button" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2.5 px-6 rounded-lg transition">
                            Batal
                        </button>
                        <button type="submit" class="bg-sky-600 hover:bg-sky-700 text-white font-semibold py-2.5 px-6 rounded-lg shadow transition">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
