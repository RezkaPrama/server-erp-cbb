<?php

namespace App\Models\Crm;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActiveBills extends Model
{
    use HasFactory;

    protected $table = 't_crm_active_bills';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'cabang', 'regional', 'rayon', 'pic_penagihan', 
        'bulan_sampai_di_toko', 'tahun_sampai_di_toko', 'tanggal_sampai_di_toko', 
        'jenis_transaksi', 'kode_pelanggan', 'nama_pelanggan', 
        'bulan_faktur', 'tahun_faktur', 'no_faktur', 
        'total', 'piutang_fisik', 'top', 'aging', 'duedate', 
        'status', 'priority', 'status_faktur', 'keterangan', 'bulan_duedate'
    ];
    
    protected $casts = [
        'tanggal_sampai_di_toko' => 'date',
        'duedate' => 'date',
        'total' => 'decimal:2',
        'piutang_fisik' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
