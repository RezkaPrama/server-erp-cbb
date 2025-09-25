<?php

namespace App\Models\Kategori;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class m_kategori extends Model
{
    use HasFactory;
    protected $table = 'm_kategori';
    protected $fillable = ['idkategori','kategori'];
}
