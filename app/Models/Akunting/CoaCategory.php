<?php

namespace App\Models\Akunting;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoaCategory extends Model
{
    use HasFactory;

    protected $table = 'm_coa_category';
    protected $primaryKey = 'id_coa_category';
    
    protected $fillable = ['name', 'description'];
    
    public function accounts()
    {
        return $this->hasMany(ChartOfAccount::class, 'id_coa_category');
    }
}
