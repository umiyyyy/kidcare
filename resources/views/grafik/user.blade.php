@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">

  <h1 class="text-3xl font-bold text-sky-700 mb-8 text-center">
    Grafik Pertumbuhan Anak
  </h1>

  @if(!$anak)
    <p class="text-center text-gray-600">
      Data anak tidak ditemukan.
    </p>
  @else

    <div class="bg-white p-6 rounded-2xl shadow-lg mb-6">
      <h2 class="text-xl font-semibold text-gray-700">
        {{ $anak->nama_anak }} ({{ $anak->jenis_kelamin }})
      </h2>
    </div>

    @if($data->isEmpty())
      <p class="text-center text-gray-600">
        Belum ada data pertumbuhan. Data akan muncul setelah kader menginput hasil penimbangan.
      </p>
    @else

      {{-- BERAT BADAN --}}
      <div class="bg-white p-6 rounded-xl shadow mb-6">
        <h3 class="font-semibold mb-2">Berat Badan</h3>
        <canvas id="beratChart"></canvas>
        <p class="mt-2">
          Berat: {{ $data->last()->berat_badan }} kg · Normal
        </p>
      </div>

      {{-- TINGGI BADAN --}}
      <div class="bg-white p-6 rounded-xl shadow mb-6">
        <h3 class="font-semibold mb-2">Tinggi Badan</h3>
        <canvas id="tinggiChart"></canvas>
        <p class="mt-2">
          Tinggi: {{ $data->last()->tinggi_badan }} cm · Normal
        </p>
      </div>

    @endif
  @endif

</div>

@if($data && !$data->isEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const labels = @json($data->pluck('tanggal_timbang'));
const berat = @json($data->pluck('berat_badan'));
const tinggi = @json($data->pluck('tinggi_badan'));

function buatChart(id, label, data, warna) {
    new Chart(document.getElementById(id), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: label,
                data: data,
                borderColor: warna,
                backgroundColor: warna + '33',
                fill: true,
                tension: 0.4,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            }
        }
    });
}

buatChart('beratChart', 'Berat Badan (kg)', berat, '#ef4444');
buatChart('tinggiChart', 'Tinggi Badan (cm)', tinggi, '#3b82f6');
</script>
@endif
@endsection
