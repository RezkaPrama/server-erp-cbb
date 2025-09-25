<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SupplierResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'id_jenis_toko' => $this->id_jenis_toko,
            'register' => $this->register,
            'nama' => $this->nama,
            'alamat' => $this->alamat,
            'idkota' => $this->idkota,
            'kode_cab' => $this->kode_cab,
            'telepon' => $this->telepon,
            'telepon_pemilik' => $this->telepon_pemilik,
            'kode_rayon' => $this->kode_rayon,
            'top' => $this->top,
            'nama_pemilik' => $this->nama_pemilik,
            'kecamatan' => $this->kecamatan,
            'status' => $this->status,
            'blokir' => $this->blokir,
            'ktp' => $this->ktp,
            'kelurahan' => $this->kelurahan,
            'provinsi' => $this->provinsi
        ];
    }
}
