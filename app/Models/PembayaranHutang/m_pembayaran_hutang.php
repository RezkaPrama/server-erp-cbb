<?php

namespace App\Models\PembayaranHutang;

use App\Models\Debts\Debts;
use App\Models\Purchases\t_manufacture_purchases;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class m_pembayaran_hutang extends Model
{
    use HasFactory;
    protected $table = 'm_pembayaran';
    protected $fillable = [
        'user_id',
        'debts_id',
        'tanggal_bayar',
        'metode_pembayaran',
        'jumlah_bayar',
        'sisa_bayar',
        'status',
        'keterangan'
    ];

    public function debts()
    {
        return $this->belongsTo(Debts::class, 'debts_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function purchase()
    {
        return $this->belongsTo(t_manufacture_purchases::class, 'purchase_id','id');
    }

}
