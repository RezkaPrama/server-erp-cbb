<?php

namespace App\Models\Bank;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class m_bank extends Model
{
    use HasFactory;
    protected $table = 'm_bank';
    protected $fillable = [
        'rekening',
        'cabang',
        'atas_nama'
    ];
}
