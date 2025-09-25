<?php

namespace App\Models\HutangBank;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class m_hutang_bank extends Model
{
    use HasFactory;
    protected $table = 'hutang_bank';
    protected $fillable = [
        'bank',
        'jenis',
        'nilai',
        'sisa',
        'penarikan_mutasi',
        'cicilan_pokok',
        'bunga',
        'tarikan_perbulan'
    ];
}
