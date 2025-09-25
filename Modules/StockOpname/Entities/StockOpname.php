<?php

namespace Modules\StockOpname\Entities;

use App\Models\Master\Warehouse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockOpname extends Model
{
    use HasFactory;

    protected $table = 't_inventory_stock_opname';
    protected $primaryKey = 'id_opname';
    public $timestamps = false;

    protected $fillable = [
        'no_opname',
        'id_warehouse',
        'opname_date',
        'status',
        'created_by',
        'created_at'
    ];

    const UPDATED_AT = null;

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'id_warehouse');
    }

    public function details()
    {
        return $this->hasMany(StockOpnameDetail::class, 'id_opname', 'id_opname');
    }
}
