<?php

namespace App\Models\HutangModal;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class m_hutang_modal extends Model
{
    use HasFactory;
    protected $table = 'hutang_modal';
    protected $fillable = [
        'investor',
        'nilai',
        'keterangan'
    ];
}
