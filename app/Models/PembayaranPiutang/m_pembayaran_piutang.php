<?php

namespace App\Models\PembayaranPiutang;

use Illuminate\Foundation\Auth\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class m_pembayaran_piutang extends Model
{
    use HasFactory;
    protected $table = 'm_pembayaran_piutang';
    protected $fillable = [
        'tanggal_bayar',
        'no_penjualan',
        'netto',
        'metode_pembayaran',
        'jumlah_bayar',
        'sisa_bayar',
        'status',
        'keterangan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
