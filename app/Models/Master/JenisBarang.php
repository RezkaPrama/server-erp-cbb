<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisBarang extends Model
{
    use HasFactory;

    protected $table = 'm_jenis_barang';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = [
        'id_jenis_barang',
        'nama_jenis_barang',
        'jabatan',
        'update_date',
        'create_by',
        'create_date',
        'update_by'
    ];
}
