<?php

namespace Modules\WorkOrders\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkOrderKnittingProgress extends Model
{
    use HasFactory;

    protected $table = 't_mnf_wo_knitting_progress';

    protected $fillable = [
        'work_order_id',
        'processed_qty',
        'status',
        'notes',
        'updated_by',
        'completed_at'
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'processed_qty' => 'decimal:2'
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
