@extends('layouts.app')
@section('title', 'Dashboard Grafik Inventaris')
@section('content')
    <h1>Dashboard Grafik Inventaris Laboratorium</h1>
    <p class="muted">Ringkasan data inventaris berdasarkan database, file foto, dokumen, kategori, dan
        kondisi barang.</p>
    <div class="cards">
        <div class="card">
            <h3>Total Data</h3><strong>{{ $totalData }}</strong>
        </div>
        <div class="card">
            <h3>Total Barang</h3><strong>{{ $totalBarang }}</strong>
        </div>
        <div class="card">
            <h3>Memiliki Foto</h3><strong>{{ $totalFoto }}</strong>
        </div>
        <div class="card">
            <h3>Memiliki Dokumen</h3><strong>{{ $totalDokumen }}</strong>
        </div>
    </div>
    <div class="grid-chart">
        <section class="chart-box">
            <h2>Jumlah Data per Kategori</h2>
            <canvas id="kategoriChart"></canvas>
        </section>
        <section class="chart-box">
            <h2>Jumlah Data per Kondisi</h2>
            <canvas id="kondisiChart"></canvas>
        </section>
        <section class="chart-box">
            <h2>Kelengkapan File</h2>
            <canvas id="fileChart"></canvas>
        </section>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const kategoriLabels = @json($kategoriLabels);
        const kategoriValues = @json($kategoriValues);
        const kondisiLabels = @json($kondisiLabels);
        const kondisiValues = @json($kondisiValues);
        const fileLabels = @json($fileLabels);
        const fileValues = @json($fileValues);
        new Chart(document.getElementById('kategoriChart'), {
            type: 'bar',
            data: { labels: kategoriLabels, datasets: [{ label: 'Jumlah Data', data: kategoriValues }] }
        });
        new Chart(document.getElementById('kondisiChart'), {
            type: 'doughnut',
            data: { labels: kondisiLabels, datasets: [{ label: 'Jumlah Data', data: kondisiValues }] }
        });
        new Chart(document.getElementById('fileChart'), {
            type: 'bar',
            data: { labels: fileLabels, datasets: [{ label: 'Jumlah', data: fileValues }] }
        });
    </script>
@endsection