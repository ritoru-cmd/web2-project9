@extends('layouts.app')
@section('title', 'Inventaris AJAX')
@section('content')
    <div class="mt-4">
        <h3>Data Inventaris Laboratorium - AJAX</h3>
        <div id="ajax-alert"></div>
        <p id="statusText" class="muted">
            Silakan cari atau filter data inventaris.
        </p>
        <div class="row mb-3">
            <div class="col-md-4">
                <input type="text" id="keyword" class="form-control" placeholder="Cari nama barang / kode
                    barang">
            </div>
            <div class="col-md-3">
                <select id="kategori_id" class="form-control">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select id="kondisi_id" class="form-control">
                    <option value="">Semua Kondisi</option>

                    @foreach($kondisis as $kondisi)
                        <option value="{{ $kondisi->id }}">
                            {{ $kondisi->nama }}
                        </option>
                    @endforeach

                </select>
            </div>
        </div>
        <div id="loading" style="display: none;">
            Sedang memuat data...
        </div>
        <div id="table-container">
        @include('inventaris.partials._table_ajax', [
        'inventaris' => $inventaris,
        'kondisis' => $kondisis
        ])
        </div>
    </div>
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Detail Inventaris</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detailContent">
                    Memuat data...
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(function () {
            let typingTimer = null;
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            function escapeHtml(value) {
                return $('<div>').text(value ?? '').html();
            }
            function showAlert(type, message) {
                $('#ajax-alert').html(`
                    <div class="alert alert-${type}">
                    ${escapeHtml(message)}
                    </div>
                    `);
            }
            function loadInventaris(pageUrl = null) {
                $('#statusText').text('Mencari data...');
                $('#loading').show();
                $.get(pageUrl ?? "{{ route('ajax.inventaris.data') }}", {
                    keyword: $('#keyword').val(),
                    kategori_id: $('#kategori_id').val(),
                    kondisi_id: $('#kondisi_id').val()
                }).done(function (response) {
                    $('#table-container').html(response.html);
                    $('#statusText').text('Data berhasil dimuat. Total: ' + response.total + ' data');
                }).fail(function () {
                    showAlert('danger', 'Gagal memuat data inventaris.');
                }).always(function () {
                    $('#loading').hide();
                });
            }
            $('#keyword').on('keyup', function () {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(function () {
                    loadInventaris();
                }, 400);
            });
            $('#kategori_id, #kondisi_id').on('change', function () {
                loadInventaris();
            });
            $(document).on('click', '#table-container .pagination a', function (e) {
                e.preventDefault();
                const pageUrl = $(this).attr('href');
                if (pageUrl) {
                    loadInventaris(pageUrl);
                }
            });
            $(document).on('change', '.ajax-kondisi', function () {

                const id = $(this).data('id');
                const kondisiId = $(this).val();

                $.ajax({
                    url: `/ajax/inventaris/${id}/kondisi`,
                    method: 'PATCH',
                    data: {
                        kondisi_id: kondisiId
                    }
                }).done(function (response) {

                    showAlert('success', response.message);

                    loadInventaris();

                }).fail(function () {

                    showAlert('danger', 'Gagal mengubah kondisi barang.');

                });

            });
            $(document).on('click', '.btn-detail-ajax', function () {
                const id = $(this).data('id');
                $('#detailContent').html('Memuat data...');
                $.get(`/ajax/inventaris/${id}/detail`).done(function (item) {
                        console.log(item);
                    let fotoHtml = item.foto_url
                        ? `<img src="${item.foto_url}" width="120" alt="Foto Barang">`
                        : `<span class="muted">Belum ada foto</span>`;
                    let dokumenHtml = item.dokumen_url
                        ? `<a href="${item.dokumen_url}" target="_blank">Buka dokumen</a>`
                        : `<span class="muted">Belum ada dokumen</span>`;
                    $('#detailContent').html(`
                    <table class="table table-bordered">
                    <tr><th>Foto</th><td>${fotoHtml}</td></tr>
                    <tr><th>Kode</th><td>${escapeHtml(item.kode_barang)}</td></tr>
                    <tr><th>Nama</th><td>${escapeHtml(item.nama_barang)}</td></tr>
                    <tr><th>Kategori</th><td>${escapeHtml(item.kategori)}</td></tr>
                    <tr><th>Merek</th><td>${escapeHtml(item.merek)}</td></tr>
                    <tr><th>Lokasi</th><td>${escapeHtml(item.lokasi)}</td></tr>
                    <tr><th>Kondisi</th><td>${escapeHtml(item.kondisi)}</td></tr>
                    <tr><th>Jumlah</th><td>${escapeHtml(item.jumlah)}</td></tr>
                    <tr><th>Tanggal Pengadaan</th><td>${escapeHtml(item.tanggal_pengadaan)}</td></tr>
                    <tr><th>Dokumen</th><td>${dokumenHtml}</td></tr>
                    <tr><th>Keterangan</th><td>${escapeHtml(item.keterangan)}</td></tr>
                    </table>
                    `);
                    new bootstrap.Modal(document.getElementById('detailModal')).show();
                }).fail(function () {
                    showAlert('danger', 'Gagal mengambil detail data.');
                });
            });
            $(document).on('click', '.btn-delete-ajax', function () {
                if (!confirm('Hapus data ini tanpa reload halaman?')) {
                    return;
                }
                const id = $(this).data('id');
                $.ajax({
                    url: `/ajax/inventaris/${id}`,
                    method: 'DELETE'
                }).done(function (response) {
                    showAlert('success', response.message);
                    loadInventaris();
                }).fail(function (xhr) {
                    console.log('Status:', xhr.status);
                    console.log('Response:', xhr.responseText);
                    showAlert('danger', 'Gagal menghapus data. Status: ' + xhr.status);
                });
            });
        });
    </script>
@endpush