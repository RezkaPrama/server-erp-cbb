<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class JenisToko extends Model
{
    use HasFactory;

    protected $table = 'm_jenis_toko';
    
    protected $primaryKey = 'id';
    
    public $timestamps = false; // Karena menggunakan create_date dan update_date custom
    
    protected $fillable = [
        'id_jenis_toko',
        'jenis_toko',
        'create_by',
        'create_date',
        'update_by',
        'update_date'
    ];

    protected $casts = [
        'create_date' => 'datetime',
        'update_date' => 'datetime',
    ];

    // Mutator untuk otomatis set create_by dan create_date saat insert
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->create_by = Auth::user()->name ?? 'system';
            $model->create_date = now();
        });

        static::updating(function ($model) {
            $model->update_by = Auth::user()->name ?? 'system';
            $model->update_date = now();
        });
    }

    // Accessor untuk nama (alias untuk jenis_toko)
    public function getNamaAttribute()
    {
        return $this->jenis_toko;
    }

    // Relationship dengan Customer
    public function customers()
    {
        return $this->hasMany(Customer::class, 'id_jenis_toko', 'id');
    }

    // Scope untuk pencarian
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('id_jenis_toko', 'like', "%{$search}%")
              ->orWhere('jenis_toko', 'like', "%{$search}%");
        });
    }

    // Scope untuk data aktif (jika ada field status)
    public function scopeActive($query)
    {
        return $query->whereNotNull('jenis_toko');
    }

    // Method untuk generate ID jenis toko otomatis
    public static function generateIdJenisToko()
    {
        $lastRecord = self::orderBy('id', 'desc')->first();
        
        if (!$lastRecord) {
            return 'JT001';
        }

        $lastId = $lastRecord->id_jenis_toko;
        $number = (int) substr($lastId, 2); // Ambil angka setelah 'JT'
        $newNumber = $number + 1;
        
        return 'JT' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    // Method untuk mendapatkan jumlah customer per jenis toko
    public function getCustomerCountAttribute()
    {
        return $this->customers()->count();
    }

    // Method untuk format display
    public function getDisplayNameAttribute()
    {
        return $this->id_jenis_toko . ' - ' . $this->jenis_toko;
    }
}
