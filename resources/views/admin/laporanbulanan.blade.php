@extends('admin.layout')

@section('content')

<div class="w-full px-6 py-6">

    <!-- Page Title -->
    <h1 class="text-3xl font-bold text-blue-700 mb-6">Laporan Bulanan</h1>

    <!-- Filter Card -->
    <div class="bg-white shadow-xl rounded-xl p-6 mb-8 border border-blue-200">
        <h2 class="text-xl font-semibold text-blue-700 mb-4">Filter Laporan</h2>

        <form class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="block text-blue-700 font-medium mb-1">Bulan</label>
                <select class="w-full border border-blue-300 p-2 bg-blue-50 rounded-lg focus:ring focus:ring-blue-400">
                    <option>-- Pilih Bulan --</option>
                </select>
            </div>

            <div>
                <label class="block text-blue-700 font-medium mb-1">Tahun</label>
                <select class="w-full border border-blue-300 p-2 bg-blue-50 rounded-lg focus:ring focus:ring-blue-400">
                    <option>-- Pilih Tahun --</option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="button" class="w-full bg-blue-600 text-white p-2 rounded-lg hover:bg-blue-700 shadow">
                    Tampilkan
                </button>
            </div>
        </form>
    </div>

    <!-- Empty State (Belum Ada Data) -->
    <div class="bg-blue-50 shadow-xl rounded-xl p-10 border border-blue-200 text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076500.png" 
             class="w-32 mx-auto opacity-70 mb-4">

        <h3 class="text-xl font-bold text-blue-700 mb-2">Belum Ada Data Laporan</h3>
        <p class="text-blue-600 mb-4">
            Silakan pilih bulan & tahun terlebih dahulu.<br>
            Data laporan akan muncul di sini setelah tersedia.
        </p>

        <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 shadow">
            Refresh
        </button>
    </div>

</div>

@endsection
