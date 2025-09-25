<?php

namespace Modules\SalesOrder\Entities;

use App\Models\Master\Customer;
use App\Models\Master\Employee;
use App\Models\Master\JenisBarang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalesOrder extends Model
{
    use HasFactory;

    protected $table = 't_crm_sales_order';
    protected $primaryKey = 'id';
    public $timestamps = true;
    public $incrementing = true;

    protected $fillable = [
        'date', 'date_process', 'date_invoice', 'date_shipping', 'date_invoice_receipt', 'date_receipt_report',
        'code', 'code_invoice', 'id_sales_order', 'id_contact', 'id_customer', 'cust_name', 'address_name',
        'id_shipping', 'address_shipping', 'rt_rw', 'kel', 'kec', 'kota_kab', 'provinsi', 'contact_po_name',
        'contact_po_no', 'contact_payment_name', 'contact_payment_no', 'j_trans', 'total_qty_pack', 'total_qty_pcs',
        'discount_percentage', 'discount_amount', 'discount_percentage_2', 'discount_amount_2',
        'discount_percentage_3', 'discount_amount_3', 'total_discount_amount', 'netto_amount', 'bruto_amount', 'hpp_amount',
        'shipping_amount', 'tax_amount', 'status', 'package_name_shipping', 'driver_shipping', 'no_resi', 'note',
        'due_date_option', 'due_date', 'created_by', 'updated_by', 'created_at', 'updated_at', 'id_jenis_barang', 'periode'
    ];

    public function details()
    {
        return $this->hasMany(SalesOrderDetail::class, 'sales_order_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_customer', 'idcust' );
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'id_sales_order', 'idemployee');
    }

    public function jenisBarang()
    {
        return $this->belongsTo(JenisBarang::class, 'id_jenis_barang', 'id_jenis_barang');
    }
}
