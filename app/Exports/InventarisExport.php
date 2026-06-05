<?php
namespace App\Exports;
use App\Models\Inventaris;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
class InventarisExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithTitle
{
    public function __construct(private array $filters = [])
    {
        // Filter dikirim dari LaporanInventarisController.
    }
    public function query()
    {
        return Inventaris::query()
            ->with('kategori')
            ->when($this->filters['keyword'] ?? null, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('kode_barang', 'like', '%' . $keyword . '%')
                        ->orWhere('nama_barang', 'like', '%' . $keyword . '%')
                        ->orWhere('merek', 'like', '%' . $keyword . '%')
                        ->orWhere('lokasi', 'like', '%' . $keyword . '%');
                });
            })
            ->when($this->filters['kategori_id'] ?? null, function ($query, $kategoriId) {
                $query->where('kategori_id', $kategoriId);
            })
            ->when($this->filters['kondisi_id'] ?? null, function ($query, $kondisiId) {
                $query->where('kondisi_id', $kondisiId);
            })
            ->when($this->filters['lokasi'] ?? null, function ($query, $lokasi) {
                $query->where('lokasi', $lokasi);
            })
            ->when($this->filters['tanggal_mulai'] ?? null, function ($query, $tanggalMulai) {
                $query->whereDate('tanggal_pengadaan', '>=', $tanggalMulai);
            })
            ->when($this->filters['tanggal_selesai'] ?? null, function ($query, $tanggalSelesai) {
                $query->whereDate('tanggal_pengadaan', '<=', $tanggalSelesai);
            })
            ->orderBy('kode_barang');
    }
    public function headings(): array
    {
        return [
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Merek',
            'Lokasi',
            'Kondisi',
            'Jumlah',
            'Tanggal Pengadaan',
            'Keterangan',
            'Foto Path',
            'Dokumen Path',
        ];
    }
    public function map($inventaris): array
    {
        return [
            $inventaris->kode_barang,
            $inventaris->nama_barang,
            $inventaris->kategori->nama ?? '-',
            $inventaris->merek ?? '-',
            $inventaris->lokasi ?? '-',
            $inventaris->kondisi->nama ?? '-',
            $inventaris->jumlah,
            $inventaris->tanggal_pengadaan ? date('Y-m-d', strtotime($inventaris->tanggal_pengadaan)) : '-',
            $inventaris->keterangan ?? '-',
            $inventaris->foto_path ?? '-',
            $inventaris->dokumen_path ?? '-',
        ];
    }
    public function title(): string
    {
        return 'Laporan Inventaris';
    }
}