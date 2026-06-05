@extends('layouts.app')
@section('title', 'Laporan Inventaris')
@section('content')
    <h1>Laporan Inventaris Laboratorium</h1>
    <p class="muted">Gunakan filter untuk memilih data. Hasil preview, PDF, dan Excel harus sama.</p>
    <form method="GET" action="{{ route('laporan.inventaris.index') }}" style="margin-top:16px;">
        <label>Keyword</label>
        <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Cari kode, nama barang, merek, atau
        lokasi">
        <label>Kategori</label>
        <select name="kategori_id">
            <option value="">Semua kategori</option>
            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
        <label>Kondisi</label>
        <select name="kondisi_id">
            <option value="">Semua kondisi</option>

            @foreach($kondisis as $kondisi)
                <option value="{{ $kondisi->id }}" @selected(request('kondisi_id') == $kondisi->id)>
                    {{ $kondisi->nama }}
                </option>
            @endforeach
        </select>
        <label>Lokasi</label>
        <select name="lokasi">
            <option value="">Semua lokasi</option>
            @foreach ($lokasis as $lokasi)
                <option value="{{ $lokasi }}" @selected(request('lokasi') === $lokasi)>
                    {{ $lokasi }}
                </option>
            @endforeach
        </select>
        <label>Tanggal Pengadaan Mulai</label>
        <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}">
        <label>Tanggal Pengadaan Selesai</label>
        <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}">
        <div style="margin-top:14px;">
            <button class="btn" type="submit">Terapkan Filter</button>
            <a class="btn btn-secondary" href="{{ route('laporan.inventaris.index') }}">Reset</a>
            <a class="btn" href="{{ route('laporan.inventaris.pdf', request()->query()) }}">Export PDF</a>
            <a class="btn" href="{{ route('laporan.inventaris.excel', request()->query()) }}">Export Excel</a>
        </div>
    </form>
    <div class="cards">
        <div class="card">
            <h3>Total Jenis</h3><strong>{{ $summary['total_jenis'] }}</strong>
        </div>
        <div class="card">
            <h3>Total Unit</h3><strong>{{ $summary['total_unit'] }}</strong>
        </div>
        <div class="card">
            <h3>Kondisi Baik</h3><strong>{{ $summary['total_baik'] }}</strong>
        </div>
        <div class="card">
            <h3>Rusak</h3><strong>{{ $summary['total_rusak_ringan'] + $summary['total_rusak_berat']
        }}</strong>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Merek</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
                <th>Jumlah</th>
                <th>Tanggal Pengadaan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($inventaris as $item)
                <tr>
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
                    <td colspan="8">Data laporan tidak ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $inventaris->links() }}
@endsection