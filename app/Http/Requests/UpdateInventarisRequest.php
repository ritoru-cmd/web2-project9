<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInventarisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $inventaris = $this->route('inventaris');
        $id = $inventaris?->id;
        return [
            'kode_barang' => [
                'required',
                'string',
                'max:30',
                Rule::unique('inventaris', 'kode_barang')->ignore($id),
            ],
            'nama_barang' => ['required', 'string', 'min:3', 'max:100'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'kondisi' => ['required', 'in:Baik,Rusak Ringan,Rusak Berat'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:999'],
            'tanggal_pengadaan' => ['required', 'date', 'before_or_equal:today'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'foto_barang' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'dokumen_pendukung' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ];
    }

}