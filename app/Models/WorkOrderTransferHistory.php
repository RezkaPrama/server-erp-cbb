<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\WorkOrders\Entities\WorkOrder;

class WorkOrderTransferHistory extends Model
{
    use HasFactory;

     /**
     * Nama tabel yang digunakan oleh model ini.
     *
     * @var string
     */
    protected $table = 't_manufacture_work_order_transfer_history';
    
    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array
     */
    protected $fillable = [
        'work_order_id',
        'to_work_order_id',
        'from_stage',
        'to_stage',
        'qty',
        'notes',
        'transferred_by',
        'transferred_at',
        'created_at',
        'updated_at'
    ];
    
    /**
     * Relasi ke model WorkOrder
     */
    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'work_order_id');
    }

    public function destinationWorkOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'to_work_order_id');
    }
    
    /**
     * Relasi ke model User untuk mengetahui siapa yang melakukan transfer
     */
    public function transferredBy()
    {
        return $this->belongsTo(User::class, 'transferred_by');
    }
}
