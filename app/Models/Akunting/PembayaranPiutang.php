<?php

namespace App\Models\Akunting;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranPiutang extends Model
{
    use HasFactory;

     /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 't_accounting_pembayaran_piutang';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'no_bayar';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The data type of the auto-incrementing ID.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'no_bayar',
        'tgl_bayar',
        'no_piutang',
        'no_penjualan',
        'periode',
        'id_employee',
        'tunai',
        'transfer',
        'nama_giro',
        'no_giro',
        'tgl_jtempo',
        'jml_giro',
        'no_retur',
        'jml_retur',
        'jml_cm',
        'jml_dm',
        'total',
        'jenis_pembayaran',
        'status_posting',
        'reject_reason',
        'keterangan',
        'create_by',
        'create_date',
        'update_by',
        'update_date'
    ];
}
