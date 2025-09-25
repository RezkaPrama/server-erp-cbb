<?php

namespace Modules\WorkOrders\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkOrderProcessHistory extends Model
{
    use HasFactory;

    protected $table = 't_manufacture_work_order_process_history';
    
    protected $fillable = [
        'work_order_id',
        'process',
        'processed_qty',
        'processed_qty_dz',
        'processed_qty_pcs',
        'bs_a_qty',
        'bs_b_qty', 
        'bs_c_qty',
        'majun_gram',
        'notes',
        'pic',
        'processed_by',
        'processed_at'
    ];
    
    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }
    
    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
