<?php

namespace App\Models\Master;

use App\Models\Crm\ListSend;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'm_employee';
    protected $primaryKey = 'idemployee';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'idemployee',
        'idjab',
        'iddept',
        'no_identitas',
        'nama',
        'tmp_lahir',
        'tgl_lahir',
        'alamat',
        'telepon',
        'tgl_masuk',
        'tgl_resign',
        'aktif',
        'kode_cab',
        'update_date',
        'create_by',
        'create_date',
        'update_by'
    ];

    // Relationship with ListSend
    public function listSends()
    {
        return $this->hasMany(ListSend::class, 'idemployee', 'idemployee');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'kode_cab', 'kode_cab');
    }

    public function departement()
    {
        return $this->belongsTo(Departement::class, 'iddept', 'iddept');
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'idjab', 'idjab');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id_employee', 'id');
    }
}
