<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $table = 'm_suppliers';

    protected $fillable = [
        'id',
        'id_supplier',
        'id_jenis_toko',
        'register',
        'nama',
        'alamat',
        'idkota',
        'kode_cab',
        'telepon',
        'telepon_pemilik',
        'kode_rayon',
        'nama_pemilik',
        'kecamatan',
        'status',
        'blokir',
        'ktp',
        'kelurahan',
        'provinsi',
        'update_date',
        'create_by',
        'create_date',
        'update_by'
    ];

    public function product() {
        return $this->hasMany(Product::class, 'supplier_id', 'id');
    }
}
