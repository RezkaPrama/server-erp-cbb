<?php

namespace App\Models\Master;

use App\Models\Crm\ListSend;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'm_customer';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'idcust',
        'id_jenis_toko',
        'register',
        'nama',
        'alamat',
        'idkota',
        'kode_cab',
        'putus',
        'retunable',
        'counter',
        'konsinyasi',
        'cns',
        'd_putus',
        'd_retunable',
        'd_konsinyasi',
        'd_counter',
        'd_cns',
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
        'update_by',
        'cust_online',
        'no_ktp',
        'foto_ktp',
        'foto_toko',
        'foto_survey',
    ];

    protected $casts = [
        'putus' => 'boolean',
        'retunable' => 'boolean',
        'counter' => 'boolean',
        'konsinyasi' => 'boolean',
        'cns' => 'boolean',
        'cust_online' => 'boolean',
        'create_date' => 'datetime',
        'update_date' => 'datetime',
    ];

    // Relationship with ListSend
    // Relationships
    public function jenisToko()
    {
        return $this->belongsTo(JenisToko::class, 'id_jenis_toko', 'id');
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class, 'kode_cab', 'kode');
    }

    public function rayon()
    {
        return $this->belongsTo(Rayon::class, 'kode_rayon', 'kode');
    }

    // Accessors for image URLs
    public function getFotoKtpUrlAttribute()
    {
        return $this->foto_ktp ? asset('storage/' . $this->foto_ktp) : null;
    }

    public function getFotoTokoUrlAttribute()
    {
        return $this->foto_toko ? asset('storage/' . $this->foto_toko) : null;
    }

    public function getFotoSurveyUrlAttribute()
    {
        return $this->foto_survey ? asset('storage/' . $this->foto_survey) : null;
    }

    public function listSends()
    {
        return $this->hasMany(ListSend::class, 'id_cust', 'idcust');
    }
}
