<?php

namespace App\Models\Master;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MesinLine extends Model
{
    use HasFactory;

    protected $table = 'm_mc_line';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_brand',
        'type_mc',
        'volume_month',
        'volume_day',
        'capacity',
        'rpm',
        'target',
        'ukuran',
        'akronim_product',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    public function mesin()
    {
        return $this->hasMany(Mesin::class, 'id_mc_line');
    }
}
