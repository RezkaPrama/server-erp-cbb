<?php

namespace App\Models\Purchases;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class t_manufacture_purchases extends Model
{
    use HasFactory;
    protected $table = 't_manufacture_purchases';
    protected $fillable = [
        'date',
        'date_received',
        'reference',
        'supplier_id',
        'supplier_name',
        'tax_percentage',
        'tax_amount',
        'price_no_tax',
        'discount_percentage',
        'discount_amount',
        'shipping_amount',
        'total_amount',
        'paid_amount',
        'due_amount',
        'top',
        'status',
        'payment_status',
        'payment_method',
        'note',
        'logistics_note',
        'production_note',
        'finance_note',
        'rejection_logistics_note',
        'rejection_production_note',
        'rejection_finance_note',
        'logistics_verified_at',
        'logistics_verified_by',
        'production_verified_at',
        'production_verified_by',
        'has_difference',
        'original_total_amount'
    ];

    public function supplier()
    {
        return $this->belongsTo(t_manufacture_purchases::class);
    }
}
