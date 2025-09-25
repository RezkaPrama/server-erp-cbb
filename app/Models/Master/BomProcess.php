<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BomProcess extends Model
{
    use HasFactory;

    protected $table = 'm_bom_process';
    protected $primaryKey = 'id';
    protected $guarded = [];
}
