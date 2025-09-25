<?php

namespace App\Models\Piutang;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class t_acc_piutang extends Model
{
    use HasFactory;
    protected $table = 't_acc_piutang';
    protected $fillable = [
        'no_piutang',
        'no_penjualan',
        'tgl_terima',
        'tgl_input_penjualan',
        'periode',
        'idemployee',
        'id_cust',
        'j_transaksi',
        'bruto',
        'diskon1',
        'diskon2',
        'netto',
        'hpp',
        'stpiutang',
        'status_posting'
    ];

}
