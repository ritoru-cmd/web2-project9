<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Inventaris extends Model
{
    use HasFactory;

    protected $table = 'inventaris';

    protected $fillable = [
        'kategori_id',
        'kode_barang',
        'nama_barang',
        'merek',
        'lokasi',
        'kondisi_id',
        'jumlah',
        'tanggal_pengadaan',
        'keterangan',
        'foto_path',
        'dokumen_path',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengadaan' => 'date',
        ];
    }


    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }
    public function kondisi()
    {
        return $this->belongsTo(Kondisi::class);
    }
}