@extends('layouts.app')
@section('title', 'Statistik')
@section('page-title', 'Statistik Lulusan')
@section('content')
<style>
    .chart-wrapper {
        position: relative;
        height: 280px;
        width: 100%;
    }
</style>

<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:20px;">
    <div class="card-custom">
        <h3 style="font-size:16px; margin-bottom:15px;">Status Pekerjaan</h3>
        <div class="chart-wrapper">
            <canvas id="chart1"></canvas>
        </div>
    </div>
    <div class="card-custom">
        <h3 style="font-size:16px; margin-bottom:15px;">Range Gaji Alumni</h3>
        <div class="chart-wrapper">
            <canvas id="chart2"></canvas>
        </div>
    </div>
    <div class="card-custom">
        <h3 style="font-size:16px; margin-bottom:15px;">Alumni per Tahun Lulus</h3>
        <div class="chart-wrapper">
            <canvas id="chart3"></canvas>
        </div>
    </div>
    <div class="card-custom">
        <h3 style="font-size:16px; margin-bottom:15px;">Kesesuaian Jurusan</h3>
        <div class="chart-wrapper">
            <canvas id="chart4"></canvas>
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/chart.min.js') }}"></script>
<script>
const opts = {
    responsive: true,
    maintainAspectRatio: false,
    animation: false,
    plugins: { legend: { position: 'bottom' } }
};

new Chart(document.getElementById('chart1'), {
    type: 'pie',
    data: {
        labels: {!! json_encode(array_keys($statusKerja)) !!},
        datasets: [{
            data: {!! json_encode(array_values($statusKerja)) !!},
            backgroundColor: ['#1e40af','#ef4444','#10b981','#f59e0b']
        }]
    },
    options: opts
});

const gajiLabel = {1:'<3jt', 2:'3-5jt', 3:'5-10jt', 4:'>10jt'};
const gajiKeys = {!! json_encode(array_keys($gaji)) !!}.map(k => gajiLabel[k]);
new Chart(document.getElementById('chart2'), {
    type: 'bar',
    data: {
        labels: gajiKeys,
        datasets: [{
            label: 'Jumlah',
            data: {!! json_encode(array_values($gaji)) !!},
            backgroundColor: '#3b82f6',
            borderRadius: 6
        }]
    },
    options: { ...opts, plugins: { legend: { display: false } } }
});

new Chart(document.getElementById('chart3'), {
    type: 'line',
    data: {
        labels: {!! json_encode(array_keys($tahunLulus)) !!},
        datasets: [{
            label: 'Alumni',
            data: {!! json_encode(array_values($tahunLulus)) !!},
            borderColor: '#1e40af',
            backgroundColor: 'rgba(30,64,175,0.1)',
            fill: true,
            tension: 0.3
        }]
    },
    options: opts
});

new Chart(document.getElementById('chart4'), {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(array_keys($kesesuaian)) !!},
        datasets: [{
            data: {!! json_encode(array_values($kesesuaian)) !!},
            backgroundColor: ['#1e40af','#3b82f6','#f59e0b','#ef4444']
        }]
    },
    options: opts
});
</script>
@endpush
@endsection