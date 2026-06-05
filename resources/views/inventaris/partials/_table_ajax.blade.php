<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Foto</th>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Merek</th>
            <th>Lokasi</th>
            <th>Kondisi</th>
            <th>Jumlah</th>
            <th>Dokumen</th>
            <th width="190">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($inventaris as $item)
            <tr>
                <td>
                    @if ($item->foto_path)
                        <img src="{{ asset('storage/' . $item->foto_path) }}" alt="Foto {{ $item->nama_barang }}" width="70">
                    @else
                        <span class="muted">Belum ada foto</span>
                    @endif
                </td>
                <td>{{ $item->kode_barang }}</td>
                <td>{{ $item->nama_barang }}</td>
                <td>{{ $item->kategori->nama ?? '-' }}</td>
                <td>{{ $item->merek ?? '-' }}</td>
                <td>{{ $item->lokasi ?? '-' }}</td>
                <td>
                    <select class="form-select form-select-sm ajax-kondisi" data-id="{{ $item->id }}">

                        @foreach ($kondisis as $kondisi)

                            <option value="{{ $kondisi->id }}" {{ $item->kondisi_id == $kondisi->id ? 'selected' : '' }}>

                                {{ $kondisi->nama }}

                            </option>

                        @endforeach

                    </select>
                </td>
                <td>{{ $item->jumlah }}</td>
                <td>
                    @if ($item->dokumen_path)
                        <a href="{{ asset('storage/' . $item->dokumen_path) }}" target="_blank">
                            Ada dokumen
                        </a>
                    @else
                        <span class="muted">Belum ada</span>
                    @endif
                </td>
                <td>
                    <button type="button" class="btn btn-secondary btn-sm btn-detail-ajax" data-id="{{ $item->id }}">
                        Detail
                    </button>
                    @if (auth()->user()->role === 'admin')
                        <button type="button" class="btn btn-danger btn-sm btn-delete-ajax" data-id="{{ $item->id }}">
                            Hapus
                        </button>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="10" class="text-center">
                    Data inventaris belum tersedia.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
<div style="margin-top: 16px;">
    {{ $inventaris->links('pagination::bootstrap-5') }}
</div>