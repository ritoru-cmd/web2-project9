<?php
namespace App\Http\Controllers;
use App\Models\Inventaris;
use App\Models\Kategori;
use App\Models\Kondisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class InventarisAjaxController extends Controller
{
    public function index()
    {
        $inventaris = Inventaris::with('kategori')
            ->latest()
            ->paginate(10);
        $inventaris->withPath(route('ajax.inventaris.data'));
        $kategoris = Kategori::orderBy('nama')->get();
        $kondisis = Kondisi::orderBy('nama')->get();
        $lokasis = Inventaris::select('lokasi')
            ->whereNotNull('lokasi')
            ->distinct()
            ->orderBy('lokasi')
            ->pluck('lokasi');
        return view('inventaris.ajax', compact(
            'inventaris',
            'kategoris',
            'kondisis',
            'lokasis'
        ));
    }
    public function data(Request $request)
    {
        $inventaris = Inventaris::with('kategori', 'kondisi')
            ->when($request->keyword, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('kode_barang', 'like', '%' . $request->keyword . '%')
                        ->orWhere('nama_barang', 'like', '%' . $request->keyword . '%')
                        ->orWhere('merek', 'like', '%' . $request->keyword . '%')
                        ->orWhere('lokasi', 'like', '%' . $request->keyword . '%');
                });
            })
            ->when($request->kategori_id, function ($query) use ($request) {
                $query->where('kategori_id', $request->kategori_id);
            })
            ->when($request->kondisi_id, function ($query) use ($request) {
                $query->where('kondisi_id', $request->kondisi_id);
            })
            ->latest()
            ->paginate(10)
            ->withPath(route('ajax.inventaris.data'))
            ->appends($request->query());
            
        $kondisis = Kondisi::orderBy('nama')->get();
        $html = view(
            'inventaris.partials._table_ajax',
            compact('inventaris', 'kondisis')
        )->render();

        return response()->json([
            'html' => $html,
            'total' => $inventaris->total(),
        ]);
    }
    public function search(Request $request)
    {
        return $this->data($request);
    }
    public function updateKondisi(Request $request, Inventaris $inventaris)
    {
        $request->validate([
            'kondisi_id' => 'required|exists:kondisis,id',
        ]);
        $inventaris->update([
            'kondisi_id' => $request->kondisi_id,
        ]);
        return response()->json([
            'message' => 'Kondisi barang berhasil diperbarui.',
        ]);
    }
    public function detail(Inventaris $inventari)
    {
        $inventari->load('kategori', 'kondisi');
        return response()->json([
            'id' => $inventari->id,
            'kode_barang' => $inventari->kode_barang,
            'nama_barang' => $inventari->nama_barang,
            'kategori' => $inventari->kategori->nama ?? '-',
            'merek' => $inventari->merek ?? '-',
            'lokasi' => $inventari->lokasi ?? '-',
            'kondisi' => $inventari->kondisi->nama ?? '-',
            'jumlah' => $inventari->jumlah,
            'tanggal_pengadaan' => $inventari->tanggal_pengadaan,
            'keterangan' => $inventari->keterangan ?? '-',
            'foto_url' => $inventari->foto_path
                ? asset('storage/' . $inventari->foto_path)
                : null,
            'dokumen_url' => $inventari->dokumen_path
                ? asset('storage/' . $inventari->dokumen_path)
                : null,
        ]);
    }
    public function destroy(Inventaris $inventaris)
    {
        if ($inventaris->foto_path) {
            Storage::disk('public')->delete($inventaris->foto_path);
        }
        if ($inventaris->dokumen_path) {
            Storage::disk('public')->delete($inventaris->dokumen_path);
        }
        $inventaris->delete();
        return response()->json([
            'message' => 'Data inventaris berhasil dihapus.',
        ]);
    }
}