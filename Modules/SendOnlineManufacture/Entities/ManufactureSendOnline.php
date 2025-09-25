<?php

namespace Modules\SendOnlineManufacture\Entities;

use App\Models\Master\Customer;
use App\Models\Master\Employee;
use App\Models\Master\JenisBarang;
use App\Models\Master\Warehouse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ManufactureSendOnline extends Model
{
    use HasFactory;

    protected $table = 't_manufacture_send_online';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'no_faktur', 'tgl_faktur', 'periode', 'idemployee', 'id_sales_order', 'id_cust',
        'cust_name', 'cust_phone', 'cust_address', 'cust_rt_rw', 'cust_kel',
        'cust_kec', 'cust_kota_kab', 'cust_kota_provinsi', 'j_transaksi', 'j_barang',
        'no_po', 'id_warehouse_from', 'id_warehouse_to', 'type', 'status',
        'bruto_amount', 'discount_percentage', 'discount_amount', 'discount_percentage_2',
        'discount_amount_2', 'discount_percentage_3', 'discount_amount_3',
        'total_discount_amount', 'netto_amount', 'hpp_amount', 'shipping_amount',
        'tax_amount', 'total_pack', 'total_pasang', 'id_jenis_barang', 'status_faktur',
        'status_active', 'status_payment', 'status_pengiriman', 'update_date',
        'tgl_janji_bayar', 'rekening_pembayaran', 'note', 'create_by', 'created_at',
        'update_by', 'updated_at'
    ];

    /**
     * Relasi ke tabel detail (t_manufacture_send_online_detail)
     */
    public function details()
    {
        return $this->hasMany(ManufactureSendOnlineDetail::class, 'inv_send_id', 'id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'id_warehouse_from', 'id_warehouse');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_cust', 'idcust');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'idemployee', 'idemployee');
    }

    public function jenisBarang()
    {
        return $this->belongsTo(JenisBarang::class, 'id_jenis_barang', 'id_jenis_barang');
    }
}
