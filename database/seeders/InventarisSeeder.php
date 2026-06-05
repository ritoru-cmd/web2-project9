<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
class InventarisSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $kategoriData = [
            [
                'kode' => 'KMP',
                'nama' => 'Komputer',
            ],
            [
                'kode' => 'JRG',
                'nama' => 'Jaringan',
            ],
            [
                'kode' => 'PRF',
                'nama' => 'Periferal',
            ],
            [
                'kode' => 'AUD',
                'nama' => 'Audio Visual',
            ],
            [
                'kode' => 'FRN',
                'nama' => 'Furniture Lab',
            ],
        ];
        foreach ($kategoriData as $kategori) {
            DB::table('kategoris')->updateOrInsert(
                ['kode' => $kategori['kode']],
                [
                    'nama' => $kategori['nama'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
        $kategoris = DB::table('kategoris')
            ->whereIn(
                'nama',
                collect($kategoriData)->pluck('nama')->toArray()
            )
            ->pluck('id', 'nama')
            ->toArray();
        $namaBarang = [
            'Komputer Desktop',
            'Laptop Praktikum',
            'Monitor LED',
            'Keyboard',
            'Mouse',
            'Printer',
            'Scanner',
            'Router',
            'Switch Hub',
            'Access Point',
            'Proyektor',
            'Speaker Aktif',
            'Meja Komputer',
            'Kursi Praktikum',
            'Webcam',
            'Harddisk Eksternal',
            'SSD Eksternal',
            'Kabel LAN',
            'UPS',
            'MikroTik Router',
        ];
        $merekList = [
            'Asus',
            'Acer',
            'Lenovo',
            'HP',
            'Dell',
            'Logitech',
            'Epson',
            'Canon',
            'TP-Link',
            'MikroTik',
        ];
        $lokasiList = [
            'Lab Komputer 1',
            'Lab Komputer 2',
            'Ruang Server',
            'Ruang Multimedia',
            'Gudang IT',
        ];
        $kondisiList = [
            1,
            2,
            3,
        ];
        for ($i = 1; $i <= 100; $i++) {
            $kode = 'INV-' . str_pad((string) $i, 4, '0', STR_PAD_LEFT);
            $nama = $namaBarang[array_rand($namaBarang)];
            $merek = $merekList[array_rand($merekList)];
            $lokasi = $lokasiList[array_rand($lokasiList)];
            $kondisi = $kondisiList[array_rand($kondisiList)];
            $kategoriNama = $this->tentukanKategori($nama);
            $kategoriId = $kategoris[$kategoriNama] ?? reset($kategoris);
            $fotoPath = 'sample/foto/foto_' . str_pad((string) $i, 4, '0', STR_PAD_LEFT) . '.svg';
            $dokumenPath = 'sample/dokumen/dokumen_' . str_pad((string) $i, 4, '0', STR_PAD_LEFT) .
                '.txt';
            Storage::disk('public')->put(
                $fotoPath,
                $this->buatSampleFotoSvg($kode, $nama)
            );
            Storage::disk('public')->put(
                $dokumenPath,
                $this->buatSampleDokumen($kode, $nama, $merek, $lokasi, $kondisi)
            );
            DB::table('inventaris')->updateOrInsert(
                ['kode_barang' => $kode],
                [
                    'kategori_id' => $kategoriId,
                    'nama_barang' => $nama . ' ' . $i,
                    'merek' => $merek,
                    'lokasi' => $lokasi,
                    'kondisi_id' => $kondisi,
                    'jumlah' => rand(1, 10),
                    'tanggal_pengadaan' => Carbon::now()
                        ->subDays(rand(30, 900))
                        ->format('Y-m-d'),
                    'keterangan' => 'Data sample inventaris laboratorium nomor ' . $i,
                    'foto_path' => $fotoPath,
                    'dokumen_path' => $dokumenPath,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
    private function tentukanKategori(string $namaBarang): string
    {
        if (
            str_contains($namaBarang, 'Router') ||
            str_contains($namaBarang, 'Switch') ||
            str_contains($namaBarang, 'Access Point') ||
            str_contains($namaBarang, 'LAN') ||
            str_contains($namaBarang, 'MikroTik')
        ) {
            return 'Jaringan';
        }
        if (
            str_contains($namaBarang, 'Keyboard') ||
            str_contains($namaBarang, 'Mouse') ||
            str_contains($namaBarang, 'Printer') ||
            str_contains($namaBarang, 'Scanner') ||
            str_contains($namaBarang, 'Webcam')
        ) {
            return 'Periferal';
        }
        if (
            str_contains($namaBarang, 'Proyektor') ||
            str_contains($namaBarang, 'Speaker')
        ) {
            return 'Audio Visual';
        }
        if (
            str_contains($namaBarang, 'Meja') ||
            str_contains($namaBarang, 'Kursi')
        ) {
            return 'Furniture Lab';
        }
        return 'Komputer';
    }
    private function buatSampleFotoSvg(string $kode, string $nama): string
    {
        $kode = htmlspecialchars($kode, ENT_QUOTES, 'UTF-8');
        $nama = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="500" height="350" viewBox="0 0 500 350">
<rect width="500" height="350" fill="#eaf4ff"/>
<rect x="40" y="40" width="420" height="270" rx="18" fill="#ffffff" stroke="#0f4c81"
stroke-width="4"/>
<circle cx="250" cy="135" r="55" fill="#0f4c81"/>
<rect x="135" y="215" width="230" height="34" rx="8" fill="#0f4c81"/>
<text x="250" y="145" text-anchor="middle" font-size="26" font-family="Arial"
fill="#ffffff">LAB</text>
<text x="250" y="245" text-anchor="middle" font-size="18" font-family="Arial"
fill="#ffffff">{$kode}</text>
<text x="250" y="290" text-anchor="middle" font-size="20" font-family="Arial"
fill="#0f4c81">{$nama}</text>
Lampiran Pertemuan 8 - Pemrograman Web 2 Praktik AJAX dan jQuery Laravel
Dokumen praktik - gunakan bersama project Laravel inventaris lab Halaman 5
</svg>
SVG;
    }
    private function buatSampleDokumen(
        string $kode,
        string $nama,
        string $merek,
        string $lokasi,
        string $kondisi
    ): string {
        return <<<TXT
DOKUMEN SAMPLE INVENTARIS LABORATORIUM
Kode Barang : {$kode}
Nama Barang : {$nama}
Merek : {$merek}
Lokasi : {$lokasi}
Kondisi : {$kondisi}
Dokumen ini dibuat otomatis oleh InventarisSeeder sebagai contoh file pendukung.
TXT;
    }
}
