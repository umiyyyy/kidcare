 @extends('layouts.app')

@section('title', 'Grafik Pertumbuhan Anak')

@section('content')

<h1 class="text-2xl font-bold text-sky-700 mb-5">Grafik Pertumbuhan Anak</h1>

{{-- Form Pencarian --}}
<form action="{{ route('grafik.index') }}" method="GET" class="mb-6 flex gap-2">

    <input 
        type="text" 
        name="nama_anak" 
        placeholder="Cari nama anak..." 
        class="border px-3 py-2 rounded w-64"
        value="{{ request('nama_anak') }}"
    >
    <button class="bg-sky-600 text-white px-4 py-2 rounded">Cari</button>
</form>

{{-- Jika data kosong --}}
@if($data->isEmpty())

    <p class="text-gray-600">Belum ada data grafik untuk ditampilkan.</p>

@else

    {{-- Judul --}}
    <h2 class="text-xl font-semibold mb-4">
        Grafik Pertumbuhan: 
        <span class="text-sky-700">{{ $data->first()->nama_anak }}</span>
    </h2>

    {{-- Grafik --}}
    <canvas id="grafikPertumbuhan" height="140"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('grafikPertumbuhan').getContext('2d');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($data->pluck('tanggal_timbang')),

                datasets: [
                    {
                        label: 'Berat Badan (kg)',
                        data: @json($data->pluck('berat_badan')),
                        borderWidth: 3,
                        tension: 0.3
                    },
                    {
                        label: 'Tinggi Badan (cm)',
                        data: @json($data->pluck('tinggi_badan')),
                        borderWidth: 3,
                        tension: 0.3
                    },
                    {
                        label: 'Lingkar Kepala (cm)',
                        data: @json($data->pluck('lingkar_kepala')),
                        borderWidth: 3,
                        tension: 0.3
                    },
                    {
                        label: 'Lingkar Lengan (cm)',
                        data: @json($data->pluck('lingkar_lengan')),
                        borderWidth: 3,
                        tension: 0.3
                    }
                ]
            }
        });
    </script>

@endif

@endsection
