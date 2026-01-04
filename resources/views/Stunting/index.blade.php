@extends('layouts.app')

@section('title', 'Cek Stunting Anak')

@section('content')
<div class="w-full min-h-screen bg-sky-200 flex items-center justify-center p-4">
  
  {{-- Form tetap di tengah dan responsif --}}
  <div class="w-full max-w-xl bg-white shadow-lg p-8 rounded-xl">
    <h2 class="text-2xl font-bold text-sky-700 mb-6 text-center">Form Cek Stunting</h2>

    <form action="{{ route('stunting.cek') }}" method="POST">
      @csrf

      <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Usia Anak (bulan)</label>
        <input type="number" name="usia_bulan" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-sky-400" value="{{ old('usia_bulan') }}" required>
      </div>

      <div class="mb-4">
        <label class="block text-gray-700 font-medium mb-2">Jenis Kelamin</label>
        <select name="jenis_kelamin" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-sky-400" required>
          <option value="">-- Pilih --</option>
          <option value="Laki-laki" {{ old('jenis_kelamin')=='Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
          <option value="Perempuan" {{ old('jenis_kelamin')=='Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>
      </div>

      <div class="mb-4 grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-gray-700 font-medium mb-2">Tinggi Badan (cm)</label>
          <input type="number" step="0.1" name="tinggi_badan" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-sky-400" value="{{ old('tinggi_badan') }}" required>
        </div>
        <div>
          <label class="block text-gray-700 font-medium mb-2">Berat Badan (kg)</label>
          <input type="number" step="0.1" name="berat_badan" class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-sky-400" value="{{ old('berat_badan') }}" required>
        </div>
      </div>

      <div class="text-center md:text-right">
        <button type="submit" class="px-5 py-2 bg-sky-500 text-white rounded-lg hover:bg-sky-600 transition">
          Cek Sekarang
        </button>
      </div>
    </form>

    @if(session('error'))
      <div class="mt-4 p-4 bg-red-100 text-red-700 rounded-lg">
          {{ session('error') }}
      </div>
    @endif
  </div>
</div>

{{-- Pastikan body menutupi seluruh layar --}}
<style>
  html, body, #app {
    height: 100%;
    margin: 0;
  }
</style>
@endsection
