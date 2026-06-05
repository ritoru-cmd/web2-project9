<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Laporan Inventaris</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #111827;
        }

        h1 {
            margin: 0;
            font-size: 20px;
            color: #0f4c81;
        }

        .muted {
            color: #64748b;
        }

        .summary {
            margin: 12px 0;
            width: 100%;
        }

        .summary td {
            border: 1px solid #cbd5e1;
            padding: 6px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.data th,
        table.data td {
            border: 1px solid #cbd5e1;
            padding: 5px;
        }

        table.data th {
            background: #eaf4ff;
            color: #0f4c81;
        }

        .footer {
            margin-top: 12px;
            font-size: 10px;
            color: #64748b;
        }
    </style>
</head>

<body>
    <h1>Laporan Inventaris Laboratorium</h1>
    <p class="muted">Tanggal cetak: {{ now()->format('d/m/Y H:i') }}</p>
    <table class="summary">
        <tr>
            <td>Total Jenis: <strong>{{ $summary['total_jenis'] }}</strong></td>
            <td>Total Unit: <strong>{{ $summary['total_unit'] }}</strong></td>
            <td>Kondisi Baik: <strong>{{ $summary['total_baik'] }}</strong></td>
            <td>Rusak Ringan: <strong>{{ $summary['total_rusak_ringan'] }}</strong></td>
            <td>Rusak Berat: <strong>{{ $summary['total_rusak_berat'] }}</strong></td>
        </tr>
    </table>
    <p class="muted">
        Filter keyword: {{ $filters['keyword'] ?? '-' }} |
        Kondisi: {{ $filters['kondisi_id'] ?? '-' }} |
        Lokasi: {{ $filters['lokasi'] ?? '-' }} |
        Tanggal: {{ $filters['tanggal_mulai'] ?? '-' }} s.d. {{ $filters['tanggal_selesai'] ?? '-' }}
    </p>
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Merek</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventaris as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori->nama ?? '-' }}</td>
                    <td>{{ $item->merek ?? '-' }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->kondisi->nama ?? '-' }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>{{ $item->tanggal_pengadaan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Data laporan tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer">
        Dokumen ini dibuat otomatis dari aplikasi Laravel Sistem Inventaris Laboratorium.
    </div>
</body>

</html>