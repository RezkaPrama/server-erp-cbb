<?php

namespace App\Models\CoaCategory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class m_coacategory extends Model
{
    use HasFactory;
    protected $table = 'm_coa_category';
    protected $primaryKey = 'id_coa_category';
    protected $fillable = ['name','description'];
}
