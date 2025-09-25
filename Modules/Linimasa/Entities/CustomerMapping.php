<?php

namespace Modules\Linimasa\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CustomerMapping extends Model
{
    use HasFactory;

    protected $table = 'm_customer_mapping';
    protected $primaryKey = 'idcust';
    public $incrementing = false;
    public $timestamps = false;
    
    protected $fillable = [
        'register', 'pic_store', 'contact_store', 'name_store', 'address_store', 'category_store',
        'competitors', 'idkota', 'kode_cab', 'putus', 'retunable', 'counter', 'konsinyasi', 'cns',
        'd_putus', 'd_retunable', 'd_konsinyasi', 'd_counter', 'd_cns', 'telepon', 'telepon_pemilik',
        'kode_rayon', 'nama_pemilik', 'kecamatan', 'status', 'blokir', 'ktp', 'kelurahan', 'provinsi',
        'photo', 'latitude', 'longitude', 'update_date', 'create_by', 'create_date', 'update_by'
    ];

    protected $casts = [
        'idcust' => 'integer',
        'register' => 'integer',
        'putus' => 'boolean',
        'retunable' => 'boolean',
        'counter' => 'boolean',
        'konsinyasi' => 'boolean',
        'cns' => 'boolean',
        'd_putus' => 'integer',
        'd_retunable' => 'integer',
        'd_konsinyasi' => 'integer',
        'd_counter' => 'integer',
        'd_cns' => 'integer',
        'update_date' => 'datetime',
        'create_date' => 'datetime'
    ];

    /**
     * Get mapping data with user and employee information
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getMapping()
    {
        return $this->select('*')
            ->leftJoin('users', 'users.id', '=', 'm_customer_mapping.register')
            ->leftJoin('m_employee', 'users.id_employee', '=', 'm_employee.id')
            ->whereNotNull('latitude')
            ->where('latitude', '!=', '')
            ->whereNotNull('longitude')
            ->where('longitude', '!=', '')
            ->get();
    }

    /**
     * Define relationship with User model
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'register', 'id');
    }
}
