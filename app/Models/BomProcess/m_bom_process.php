<?php

namespace App\Models\BomProcess;

use App\Models\ProductionPlans\t_production_plans;
use App\Models\Produk\m_product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class m_bom_process extends Model
{
    use HasFactory;
    protected $table = 'm_bom_process';
    public $timestamps = false;

    protected $fillable = ['id_process','name','journal_cost','journal_income'];

   
    public function product()
    {
        return $this->belongsTo(m_product::class, 'id_process', 'id_product');
    }
}
