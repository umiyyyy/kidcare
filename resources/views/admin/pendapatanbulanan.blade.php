@extends('admin.layout')

@section('content')
<div class="container mt-4">

    <!-- HEADER -->
    <div class="card shadow-sm p-4 mb-4 d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h3 class="fw-bold">Laporan Pendapatan Bulanan Posyandu</h3>
            
        </div>

        <!-- DROPDOWN TAHUN -->
        <form action="{{ route('admin.laporan.pendapatan') }}" method="GET" class="d-flex align-items-center mt-3 mt-md-0">
            <label for="tahun" class="me-2 fw-bold">Pilih Tahun:</label>
            <select name="tahun" id="tahun" class="form-select me-2" onchange="this.form.submit()">
                @for($y = now()->year; $y >= 2020; $y--)
                    <option value="{{ $y }}" {{ request('tahun', now()->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>
    </div>

    <!-- KOTAK ATAS -->
    <div class="row mb-4">

        <!-- Total Pendapatan -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 text-white" style="background:#2E68FF; border-radius:18px;">
                <h6 class="fw-bold">TOTAL PEMASUKAN</h6>
                <h3 class="fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                <small>-</small>
            </div>
        </div>

    </div> <!-- PENUTUP ROW -->

    <!-- GRAFIK -->
    <div class="row mb-4">

        <!-- Line Chart -->
        <div class="col-md-12">
            <div class="card shadow-sm p-4">
                <h5 class="fw-bold mb-3">Grafik Pendapatan Tahun {{ request('tahun', now()->year) }}</h5>
                <canvas id="chartLine" style="width:100%; height:300px;"></canvas>
            </div>
        </div>

    </div>

    <!-- TABEL DETAIL TRANSAKSI -->
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="fw-bold mb-3">Detail Transaksi Pendapatan</h5>

        @if($transaksi->isEmpty())
            <div class="alert alert-info">Belum ada data pendapatan yang masuk.</div>
        @else
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Jumlah (Rp)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksi as $transaksiItem)
                        <tr>
                            <td>{{ $transaksiItem->order_id }}</td>
                            <td>{{ \Carbon\Carbon::parse($transaksiItem->created_at)->format('d-m-Y') }}</td>
                            <td>{{ $transaksiItem->metode }}</td>
                            <td>Rp {{ number_format($transaksiItem->harga, 0, ',', '.') }}</td>
                            <td>{{ $transaksiItem->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // LINE CHART - Menampilkan data pendapatan per bulan
    new Chart(document.getElementById('chartLine'), {
        type: 'line',
        data: {
            labels: @json($labels), // Bulan dalam tahun
            datasets: [{
                label: 'Pendapatan Posyandu',
                data: @json($dataForChart), // Pendapatan per bulan
                borderWidth: 3,
                tension: 0.4,
                borderColor: 'rgba(79, 70, 229, 0.8)',
                backgroundColor: 'rgba(79, 70, 229, 0.2)',
                fill: true,
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) { return 'Rp ' + value.toLocaleString(); }
                    }
                }
            }
        }
    });
</script>

@endsection
