@extends('admin.layout')

@section('header_title', 'Grafik')

@section('content')

<h2 class="fw-bold mb-4">Grafik Perkembangan Balita</h2>

<div class="card p-4 shadow-sm mb-4">
    <canvas id="chartBB" height="120"></canvas>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctxBB = document.getElementById('chartBB');

new Chart(ctxBB, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
            label: 'Berat Badan (Kg)',
            data: [9, 9.5, 10, 10.8, 11.2, 11.7],
            borderWidth: 3,
            tension: 0.3
        }]
    }
});
</script>

@endsection
