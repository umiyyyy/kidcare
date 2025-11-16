@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">
  <h1 class="text-3xl font-bold text-sky-700 mb-8 text-center">
    Grafik Pertumbuhan Anak
  </h1>

  @if(!$anak)
    <p class="text-center text-gray-600">Belum ada data anak. Silakan tambahkan data anak terlebih dahulu.</p>
  @else
    <div class="bg-white p-6 rounded-2xl shadow-lg">
      <h2 class="text-xl font-semibold mb-4 text-gray-700">
        {{ $anak->nama }} ({{ $anak->jenis_kelamin }})
      </h2>

      @if($data->isEmpty())
        <p class="text-gray-600">Belum ada data pertumbuhan. Data akan muncul setelah kader menginput hasil penimbangan.</p>
      @else
        <canvas id="growthChart" height="120"></canvas>
      @endif
    </div>
  @endif
</div>

@if(!$data->isEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('growthChart');

  const labels = @json($data->pluck('tanggal_ukur'));
  const berat = @json($data->pluck('berat_badan'));
  const tinggi = @json($data->pluck('tinggi_badan'));

  new Chart(ctx, {
    type: 'line',
    data: {
      labels: labels,
      datasets: [
        {
          label: 'Berat Badan (kg)',
          data: berat,
          borderColor: '#0ea5e9',
          backgroundColor: 'rgba(14,165,233,0.2)',
          fill: true,
          tension: 0.3
        },
        {
          label: 'Tinggi Badan (cm)',
          data: tinggi,
          borderColor: '#f59e0b',
          backgroundColor: 'rgba(245,158,11,0.2)',
          fill: true,
          tension: 0.3
        }
      ]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: false,
          title: { display: true, text: 'Nilai' }
        },
        x: {
          title: { display: true, text: 'Tanggal Pengukuran' }
        }
      }
    }
  });
</script>
@endif
@endsection
