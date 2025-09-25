<?php

namespace App\Models\TypeMesin;

use App\Models\Mesin\m_mc;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class m_mc_line extends Model
{
    use HasFactory;
    protected $table = 'm_mc_line';
    protected $fillable = ['id_brand', 'type_mc', 'volume_month', 'volume_day', 'capacity', 'akronim_product'];
}
