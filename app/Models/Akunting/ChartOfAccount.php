<?php

namespace App\Models\Akunting;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartOfAccount extends Model
{
    use HasFactory;

    protected $table = 'm_coa';
    protected $primaryKey = 'id_coa';
    
    protected $fillable = [
        'id_coa_category',
        'parent_id',
        'code',
        'name',
        'status',
        'description',
        'normal_balance',
        'balance',
        'created_by',
        'updated_by'
    ];
    
    public function category()
    {
        return $this->belongsTo(CoaCategory::class, 'id_coa_category');
    }
    
    public function parent()
    {
        return $this->belongsTo(ChartOfAccount::class, 'parent_id');
    }
    
    public function children()
    {
        return $this->hasMany(ChartOfAccount::class, 'parent_id');
    }
    
    public function journalDetails()
    {
        return $this->hasMany(JournalDetail::class, 'id_coa');
    }
}
