<?php

namespace App\Models\Spesifikasi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class t_bom_spk extends Model
{
    use HasFactory;
    protected $table = 't_bom_spk';
    protected $fillable = [
        'id_prod_plan',
        'karet_1_panjang',
        'karet_1_putaran',
        'karet_1_lebar',
        'karet_1_tarikan',
        'karet_2_panjang',
        'karet_2_putaran',
        'karet_2_lebar',
        'karet_2_tarikan',
        'body_1_panjang',
        'body_1_putaran',
        'body_1_lebar',
        'body_1_tarikan',
        'body_2_panjang',
        'body_2_putaran',
        'body_2_lebar',
        'body_2_tarikan',
        
    ];
}
