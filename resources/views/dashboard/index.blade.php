@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Analitik')
@section('content')
<style>
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 25px; }
    .stat-card { background: white; border-radius: 12px; padding: 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); position:relative; overflow:hidden; }
    .stat-card::before { content:''; position:absolute; top:0; left:0; width:4px; height:100%; background: var(--primary); }
    .stat-card .icon { width: 45px; height: 45px; border-radius: 10px; background: var(--primary-soft); color: var(--primary); display:flex; align-items:center; justify-content:center; font-size: 22px; margin-bottom: 12px; }
    .stat-card .label { color: var(--text-gray); font-size: 13px; margin-bottom: 4px; }
    .stat-card .value { font-size: 28px; font-weight: 700; color: var(--text-dark); }
    .chart-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; }
    .chart-title { font-size: 16px; font-weight: 600; margin-bottom: 18px; }
    .chart-wrapper { position: relative; height: 280px; width: 100%; }
</style>

<div class="stats-grid">
    <div class="stat-card">
        <div class="icon"><i class="bi bi-people-fill"></i></div>
        <div class="label">Total Alumni</div>
        <div class="value">{{ $totalAlumni }}</div>
    </div>
    <div class="stat-card">
        <div class="icon"><i class="bi bi-clipboard-check-fill"></i></div>
        <div class="label">Survey Terisi</div>
        <div class="value">{{ $totalSurvey }}</div>
    </div>
    <div class="stat-card">
        <div class="icon"><i class="bi bi-briefcase-fill"></i></div>
        <div class="label">Sudah Bekerja</div>
        <div class="value">{{ $bekerja }}</div>
    </div>
    <div class="stat-card">
        <div class="icon"><i class="bi bi-graph-up"></i></div>
        <div class="label">% Bekerja</div>
        <div class="value">{{ $persentaseBekerja }}%</div>
    </div>
</div>

<div class="chart-grid">
    <div class="card-custom">
        <div class="chart-title">Status Pekerjaan Alumni</div>
        @if(array_sum([$bekerja, $belumBekerja, $wirausaha, $studi]) > 0)
            <div class="chart-wrapper">
                <canvas id="statusChart"></canvas>
            </div>
        @else
            <p style="color:#999; text-align:center; padding:60px 0;">Belum ada data survey</p>
        @endif
    </div>
    <div class="card-custom">
        <div class="chart-title">Kesesuaian Pekerjaan dengan Jurusan</div>
        @if(count($kesesuaian) > 0)
            <div class="chart-wrapper">
                <canvas id="kesesuaianChart"></canvas>
            </div>
        @else
            <p style="color:#999; text-align:center; padding:60px 0;">Belum ada data survey</p>
        @endif
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/chart.min.js') }}"></script>
<script>
@if(array_sum([$bekerja, $belumBekerja, $wirausaha, $studi]) > 0)
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Bekerja', 'Belum Bekerja', 'Wirausaha', 'Melanjutkan Studi'],
        datasets: [{
            data: [{{ $bekerja }}, {{ $belumBekerja }}, {{ $wirausaha }}, {{ $studi }}],
            backgroundColor: ['#1e40af', '#ef4444', '#10b981', '#f59e0b']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: false,
        plugins: { legend: { position: 'bottom' } }
    }
});
@endif

@if(count($kesesuaian) > 0)
new Chart(document.getElementById('kesesuaianChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_keys($kesesuaian)) !!},
        datasets: [{
            label: 'Jumlah',
            data: {!! json_encode(array_values($kesesuaian)) !!},
            backgroundColor: '#3b82f6',
            borderRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: false,
        plugins: { legend: { display: false } }
    }
});
@endif
</script>
@endpush
@endsection