<?php

namespace Modules\WorkOrders\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkProcessTime extends Model
{
    use HasFactory;

    protected $table = 't_manufacture_work_process_time';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_bom_process',
        'id_work_order',
        'shift',
        'name_process_start',
        'name_process_end',
        'duration'
    ];

    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class, 'id_work_order');
    }
}
