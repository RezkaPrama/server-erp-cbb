<?php

namespace Modules\SendReturnInventory\Entities;

use App\Models\Master\Customer;
use App\Models\Master\Employee;
use App\Models\Master\JenisBarang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventorySendReturn extends Model
{
    use HasFactory;

    protected $table = 't_inventory_send_return';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'no_retur', 'tgl_terima', 'periode', 'idemployee', 'id_cust',
        'j_transaksi', 'j_barang', 'type', 'status', 'bruto', 'diskon1',
        'diskon2', 'netto', 'hpp', 'total_pack', 'total_pasang',
        'total_retur_terima', 'id_jenis_barang', 'status_faktur', 'note',
        'no_faktur', 'update_date', 'create_by', 'create_date', 'update_by'
    ];

    public function details()
    {
        return $this->hasMany(InventorySendReturnDetail::class, 'inv_send_return_id', 'id');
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
