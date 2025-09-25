<?php

namespace Modules\WorkOrders\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class t_manufacture_prod_stage extends Model
{
    use HasFactory;

    protected $fillable = [];
    
    protected static function newFactory()
    {
        return \Modules\WorkOrders\Database\factories\TManufactureProdStageFactory::new();
    }
}
