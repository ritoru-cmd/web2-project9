<?php
namespace App\Http\Controllers;
use App\Models\Inventaris;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalData = Inventaris::count();
        $totalBarang = Inventaris::sum('jumlah');
        $totalFoto = Inventaris::whereNotNull('foto_path')->count();
        $totalDokumen = Inventaris::whereNotNull('dokumen_path')->count();
        $kategori = Kategori::withCount('inventaris')
            ->orderBy('nama')
            ->get();
        $kondisi = \App\Models\Kondisi::withCount('inventaris')
            ->orderBy('nama')
            ->get();
        $fileStatus = [
            'Ada Foto' => $totalFoto,
            'Tanpa Foto' => max($totalData - $totalFoto, 0),
            'Ada Dokumen' => $totalDokumen,
            'Tanpa Dokumen' => max($totalData - $totalDokumen, 0),
        ];
        return view('dashboard.index', [
            'totalData' => $totalData,
            'totalBarang' => $totalBarang,
            'totalFoto' => $totalFoto,
            'totalDokumen' => $totalDokumen,
            'kategoriLabels' => $kategori->pluck('nama'),
            'kategoriValues' => $kategori->pluck('inventaris_count'),
            'kondisiLabels' => $kondisi->pluck('nama'),
            'kondisiValues' => $kondisi->pluck('inventaris_count'),
            'fileLabels' => array_keys($fileStatus),
            'fileValues' => array_values($fileStatus),
        ]);
    }
}