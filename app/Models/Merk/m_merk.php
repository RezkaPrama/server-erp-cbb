<?php

namespace App\Models\Merk;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class m_merk extends Model
{
    use HasFactory;
    protected $table = 'm_merk';
    protected $fillable = ['idmerk','merk'];
}
