<?php

namespace App\Models\PlansMesin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class t_plans_mesin extends Model
{
    use HasFactory;
    protected $table = 't_plans_mesin';
    protected $fillable = ['id_plan','nama_mesin','pic_mesin'];
}
