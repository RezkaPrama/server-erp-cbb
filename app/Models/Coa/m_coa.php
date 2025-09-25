<?php

namespace App\Models\Coa;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class m_coa extends Model
{
    use HasFactory;
    protected $table = 'm_coa';
    protected $primaryKey = 'id_coa';
    protected $fillable = ['id_coa_category','parent_id','code','name','status','description','balance'];
}
