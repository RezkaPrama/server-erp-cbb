<?php

namespace App\Models\Debts;

use App\Models\Purchases\t_manufacture_purchases;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Debts extends Model
{
    use HasFactory;
    protected $table = 'debts';
    protected $fillable = ['purchase_id','amount','due_date','status'];

    public function purchase()
    {
        return $this->belongsTo(t_manufacture_purchases::class, 'purchase_id','id');
    }
}
