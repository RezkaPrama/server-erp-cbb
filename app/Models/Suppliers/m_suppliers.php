<?php

namespace App\Models\Suppliers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class m_suppliers extends Model
{
    use HasFactory;
    protected $table = 'm_suppliers';
    protected $fillable = ['id_jenis_toko','register','nama','alamat','idkota','kode_cab','telepon','telepon_pemilik',
    'kode_rayon','top','nama_pemilik','kecamatan','status','blokir','ktp','keluarahan','provinsi'];
}
