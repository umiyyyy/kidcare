@extends('admin.layout')

@section('content')
<div class="container mt-4">

    <!-- HEADER -->
    <div class="card shadow-sm p-4 mb-4">
        <h3 class="fw-bold">Laporan Pendapatan Bulanan Posyandu</h3>
        <small class="text-muted">Belum ada data pendapatan</small>
    </div>

    <!-- KOTAK ATAS -->
    <div class="row mb-4">

        <!-- Total Pendapatan -->
        <div class="col-md-4">
            <div class="card shadow-sm p-4 text-white" style="background:#2E68FF; border-radius:18px;">
                <h6 class="fw-bold">TOTAL PEMASUKAN</h6>
                <h3 class="fw-bold">Rp 0</h3>
                <small>-</small>
            </div>
        </div>

    </div> <!-- PENUTUP ROW -->

    <!-- GRAFIK -->
    <div class="row mb-4">

        <!-- Line Chart -->
        <div class="col-md-12">
            <div class="card shadow-sm p-4">
                <h5 class="fw-bold mb-3">Grafik Pendapatan (Belum Ada Data)</h5>
                <canvas id="chartLine" style="width:100%; height:300px;"></canvas>
            </div>
        </div>

    </div>

    <!-- TABEL DETAIL TRANSAKSI -->
    <div class="card shadow-sm p-4 mb-4">
        <h5 class="fw-bold mb-3">Detail Transaksi Pendapatan</h5>

        <div class="alert alert-info">
            Belum ada data pendapatan yang masuk.
        </div>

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
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada transaksi</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // LINE CHART (kosong)
    new Chart(document.getElementById('chartLine'), {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Pendapatan Posyandu',
                data: [],
                borderWidth: 3,
                tension: 0.4,
                borderColor: 'rgba(150,150,150,0.5)'
            }]
        }
    });
</script>

@endsection
