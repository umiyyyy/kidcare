@extends('layouts.app')

@section('content')
<div class="w-full py-6">

  <h1 class="text-3xl font-bold text-sky-700 mb-8 text-center">
    Grafik Pertumbuhan Anak
  </h1>

  @if(!$anak)
    <p class="text-center text-gray-600">
      Data anak tidak ditemukan.
    </p>
  @else

    @php
        // Hitung usia anak dari tanggal lahir sampai timbang terakhir
        $tglLahir = \Carbon\Carbon::parse($anak->tanggal_lahir);
        $tglTimbang = $data->isNotEmpty() ? \Carbon\Carbon::parse($data->last()->tanggal_timbang) : \Carbon\Carbon::now();
        $usia = $tglLahir->diff($tglTimbang);
        $usiaBulan = $usia->y * 12 + $usia->m; // total bulan

        // Fungsi status berat badan (kg)
        function statusBerat($usiaBulan, $berat){
            $normal = [
                0 => 3.3, 1 => 4.5, 2 => 5.6, 3 => 6.4, 4 => 7.0, 5 => 7.5, 6 => 7.9,
                7 => 8.3, 8 => 8.6, 9 => 8.9, 10 => 9.2, 11 => 9.4, 12 => 9.6
            ];
            $min = $normal[$usiaBulan] - 2;
            $max = $normal[$usiaBulan] + 2;
            return ($berat >= $min && $berat <= $max) ? 'Normal' : 'Tidak Normal';
        }

        // Fungsi status lingkar lengan (MUAC) cm
        function statusLengan($usiaBulan, $lengan){
            $normal = [
                0 => 11.0, 1 => 11.5, 2 => 12.0, 3 => 12.5, 4 => 13.0, 5 => 13.3, 6 => 13.5,
                7 => 13.7, 8 => 13.9, 9 => 14.0, 10 => 14.2, 11 => 14.3, 12 => 14.5
            ];
            $min = $normal[$usiaBulan] - 1;
            $max = $normal[$usiaBulan] + 1;
            return ($lengan >= $min && $lengan <= $max) ? 'Normal' : 'Tidak Normal';
        }

        // Fungsi status tinggi badan (cm)
        function statusTinggi($usiaBulan, $tinggi){
            $normal = [
                0 => 50, 1 => 54, 2 => 57, 3 => 60, 4 => 62, 5 => 64, 6 => 66,
                7 => 68, 8 => 69, 9 => 71, 10 => 72, 11 => 74, 12 => 75
            ];
            $min = $normal[$usiaBulan] - 2;
            $max = $normal[$usiaBulan] + 2;
            return ($tinggi >= $min && $tinggi <= $max) ? 'Normal' : 'Tidak Normal';
        }

        // Fungsi status lingkar kepala (cm)
        function statusKepala($usiaBulan, $kepala){
            $normal = [
                0 => 34, 1 => 36, 2 => 38, 3 => 40, 4 => 41, 5 => 42, 6 => 43,
                7 => 44, 8 => 45, 9 => 46, 10 => 46.5, 11 => 47, 12 => 47.5
            ];
            $min = $normal[$usiaBulan] - 1;
            $max = $normal[$usiaBulan] + 1;
            return ($kepala >= $min && $kepala <= $max) ? 'Normal' : 'Tidak Normal';
        }

        // Fungsi warna status
        function colorStatus($status){
            return $status === 'Normal' ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold';
        }
    @endphp

    {{-- Card Informasi Anak --}}
    <div class="bg-gradient-to-r from-sky-100 to-sky-200 p-6 shadow-lg mb-6 mx-auto w-full max-w-[1600px] rounded-xl border-l-4 border-sky-500">
      <h2 class="text-2xl font-bold text-sky-800 mb-2">
        {{ $anak->nama_anak }}
      </h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-2 text-gray-700">
        <p><span class="font-semibold">Jenis Kelamin:</span> {{ $anak->jenis_kelamin }}</p>
        <p><span class="font-semibold">Tanggal Lahir:</span> {{ $tglLahir->format('d M Y') }}</p>
        <p><span class="font-semibold">Usia:</span> {{ $usia->y }} tahun {{ $usia->m }} bulan {{ $usia->d }} hari</p>
      </div>
    </div>

    @if($data->isEmpty())
      <p class="text-center text-gray-600">
        Belum ada data pertumbuhan. Data akan muncul setelah kader menginput hasil penimbangan.
      </p>
    @else

      <div class="flex flex-col gap-6">

        {{-- BERAT BADAN --}}
        <div class="bg-white p-6 shadow mx-auto w-full max-w-[1600px] rounded-xl">
          <h3 class="font-semibold mb-2">Berat Badan</h3>
          <canvas id="beratChart" width="400" height="200"></canvas>
          @php $status = statusBerat($usiaBulan, $data->last()->berat_badan) @endphp
          <p class="mt-2 {{ colorStatus($status) }}">
            Berat: {{ $data->last()->berat_badan }} kg · {{ $status }}
          </p>
        </div>

        {{-- TINGGI BADAN --}}
        <div class="bg-white p-6 shadow mx-auto w-full max-w-[1600px] rounded-xl">
          <h3 class="font-semibold mb-2">Tinggi Badan</h3>
          <canvas id="tinggiChart" width="400" height="200"></canvas>
          @php $status = statusTinggi($usiaBulan, $data->last()->tinggi_badan) @endphp
          <p class="mt-2 {{ colorStatus($status) }}">
            Tinggi: {{ $data->last()->tinggi_badan }} cm · {{ $status }}
          </p>
        </div>

        {{-- LINGKAR KEPALA --}}
        <div class="bg-white p-6 shadow mx-auto w-full max-w-[1600px] rounded-xl">
          <h3 class="font-semibold mb-2">Lingkar Kepala</h3>
          <canvas id="kepalaChart" width="400" height="200"></canvas>
          @php $status = statusKepala($usiaBulan, $data->last()->lingkar_kepala) @endphp
          <p class="mt-2 {{ colorStatus($status) }}">
            Lingkar Kepala: {{ $data->last()->lingkar_kepala }} cm · {{ $status }}
          </p>
        </div>

        {{-- LINGKAR LENGAN --}}
        <div class="bg-white p-6 shadow mx-auto w-full max-w-[1600px] rounded-xl">
          <h3 class="font-semibold mb-2">Lingkar Lengan</h3>
          <canvas id="lenganChart" width="400" height="200"></canvas>
          @php $status = statusLengan($usiaBulan, $data->last()->lingkar_lengan) @endphp
          <p class="mt-2 {{ colorStatus($status) }}">
            Lingkar Lengan: {{ $data->last()->lingkar_lengan }} cm · {{ $status }}
          </p>
        </div>

      </div>

    @endif
  @endif

</div>

@if($data && !$data->isEmpty())
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-moment@1.0.1"></script>

<script>
const tanggal = @json($data->pluck('tanggal_timbang'));
const berat = @json($data->pluck('berat_badan'));
const tinggi = @json($data->pluck('tinggi_badan'));
const kepala = @json($data->pluck('lingkar_kepala'));
const lengan = @json($data->pluck('lingkar_lengan'));

// Semua bulan Januari-Desember tahun pertama
const tahun = new Date(tanggal[0]).getFullYear();
const allMonths = [];
for(let m=0; m<12; m++){
    allMonths.push(new Date(tahun, m, 1));
}

function buatChart(id, label, data, warna, maxY){
    const garisData = allMonths.map(month => {
        const foundIndex = tanggal.findIndex(t => {
            const d = new Date(t);
            return d.getFullYear() === month.getFullYear() && d.getMonth() === month.getMonth();
        });
        return foundIndex >= 0 ? {x: month, y: data[foundIndex]} : {x: month, y: 0};
    });

    const titikData = allMonths.map(month => {
        const foundIndex = tanggal.findIndex(t => {
            const d = new Date(t);
            return d.getFullYear() === month.getFullYear() && d.getMonth() === month.getMonth();
        });
        return {x: month, y: foundIndex >= 0 ? data[foundIndex] : 0};
    });

    const titikWarna = allMonths.map(month => {
        const foundIndex = tanggal.findIndex(t => {
            const d = new Date(t);
            return d.getFullYear() === month.getFullYear() && d.getMonth() === month.getMonth();
        });
        return foundIndex >= 0 ? warna : '#cccccc';
    });

    new Chart(document.getElementById(id), {
        type: 'line',
        data: {
            datasets: [
                {
                    label: label,
                    data: garisData,
                    borderColor: warna,
                    backgroundColor: warna + '33',
                    fill: true,
                    tension: 0,
                    spanGaps: true,
                    pointRadius: 0
                },
                {
                    label: 'Titik ' + label,
                    data: titikData,
                    type: 'scatter',
                    pointRadius: 6,
                    pointBackgroundColor: titikWarna,
                    showLine: false
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    type: 'time',
                    time: { unit: 'month', tooltipFormat: 'MMM YYYY', displayFormats: { month: 'MMM' } },
                    title: { display: true, text: 'Bulan' },
                    ticks: { autoSkip: false }
                },
                y: { 
                    beginAtZero: true,
                    max: maxY
                }
            }
        }
    });
}

// Buat semua chart dengan max sumbu Y realistis
buatChart('beratChart', 'Berat Badan (kg)', berat, '#ef4444', 20);
buatChart('tinggiChart', 'Tinggi Badan (cm)', tinggi, '#3b82f6', 100);
buatChart('kepalaChart', 'Lingkar Kepala (cm)', kepala, '#f59e0b', 60);
buatChart('lenganChart', 'Lingkar Lengan (cm)', lengan, '#10b981', 50);
</script>
@endif
@endsection
