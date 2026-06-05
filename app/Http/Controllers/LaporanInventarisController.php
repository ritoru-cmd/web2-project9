<?php
namespace App\Http\Controllers;
use App\Exports\InventarisExport;
use App\Models\Inventaris;
use App\Models\Kategori;
use App\Models\Kondisi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
class LaporanInventarisController extends Controller
{
    public function index(Request $request)
    {
        $this->validateFilter($request);
        $query = $this->filteredQuery($request);
        $inventaris = $query
            ->paginate(10)
            ->appends($request->query());
        $kategoris = Kategori::orderBy('nama')->get();
        $kondisis = Kondisi::orderBy('nama')->get();
        $lokasis = Inventaris::select('lokasi')
            ->whereNotNull('lokasi')
            ->distinct()
            ->orderBy('lokasi')
            ->pluck('lokasi');
        $summary = $this->summary($request);
        return view('laporan.inventaris_index', compact(
            'inventaris',
            'kategoris',
            'kondisis',
            'lokasis',
            'summary'
        ));
    }
    public function pdf(Request $request)
    {
        $this->validateFilter($request);
        $inventaris = $this->filteredQuery($request)->get();
        $summary = $this->summary($request);
        $filters = $request->only([
            'keyword',
            'kategori_id',
            'kondisi_id',
            'lokasi',
            'tanggal_mulai',
            'tanggal_selesai',
        ]);
        $pdf = Pdf::loadView('laporan.inventaris_pdf', compact(
            'inventaris',
            'summary',
            'filters'
        ))->setPaper('a4', 'landscape');
        return $pdf->download('laporan-inventaris-' . now()->format('YmdHis') . '.pdf');
    }
    public function excel(Request $request)
    {
        $this->validateFilter($request);
        $filters = $request->only([
            'keyword',
            'kategori_id',
            'kondisi_id',
            'lokasi',
            'tanggal_mulai',
            'tanggal_selesai',
        ]);
        return Excel::download(
            new InventarisExport($filters),
            'laporan-inventaris-' . now()->format('YmdHis') . '.xlsx'
        );
    }
    private function filteredQuery(Request $request)
    {
        return Inventaris::query()
            ->with('kategori')
            ->when($request->filled('keyword'), function ($query) use ($request) {
                $keyword = $request->keyword;
                $query->where(function ($q) use ($keyword) {
                    $q->where('kode_barang', 'like', '%' . $keyword . '%')
                        ->orWhere('nama_barang', 'like', '%' . $keyword . '%')
                        ->orWhere('merek', 'like', '%' . $keyword . '%')
                        ->orWhere('lokasi', 'like', '%' . $keyword . '%');
                });
            })
            ->when($request->filled('kategori_id'), function ($query) use ($request) {
                $query->where('kategori_id', $request->kategori_id);
            })
            ->when($request->filled('kondisi_id'), function ($query) use ($request) {
                $query->where('kondisi_id', $request->kondisi_id);
            })
            ->when($request->filled('lokasi'), function ($query) use ($request) {
                $query->where('lokasi', $request->lokasi);
            })
            ->when($request->filled('tanggal_mulai'), function ($query) use ($request) {
                $query->whereDate('tanggal_pengadaan', '>=', $request->tanggal_mulai);
            })
            ->when($request->filled('tanggal_selesai'), function ($query) use ($request) {
                $query->whereDate('tanggal_pengadaan', '<=', $request->tanggal_selesai);
            })
            ->orderBy('kode_barang');
    }
    private function summary(Request $request): array
    {
        $baseQuery = $this->filteredQuery($request);
        return [
            'total_jenis' => (clone $baseQuery)->count(),
            'total_unit' => (clone $baseQuery)->sum('jumlah'),
            'total_baik' => (clone $baseQuery)->where('kondisi_id', 1)->count(),
            'total_rusak_ringan' => (clone $baseQuery)->where('kondisi_id', 2)->count(),
            'total_rusak_berat' => (clone $baseQuery)->where('kondisi_id', 3)->count(),
        ];
    }
    private function validateFilter(Request $request): void
    {
        $request->validate([
            'keyword' => 'nullable|string|max:100',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'kondisi_id' => 'nullable|exists:kondisis,id',
            'lokasi' => 'nullable|string|max:100',
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);
    }
}