<?php

namespace Modules\PurchaseReturn\Entities;

use App\Models\Master\Supplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PurchaseReturn extends Model
{
    protected $table = 't_manufacture_purchase_returns';

    protected $guarded = [];

    protected $fillable = [
        'date', 'reference', 'supplier_id', 'supplier_name',
        'tax_percentage', 'tax_amount', 'price_no_tax', 'discount_percentage',
        'discount_amount', 'shipping_amount', 'total_amount',
        'paid_amount', 'due_amount', 'price_no_tax', 'status', 'payment_status',
        'payment_method', 'note'
    ];

    const STATUS_DRAFT = 'draft';
    const STATUS_LOGISTICS_PENDING = 'logistics_pending';
    const STATUS_LOGISTICS_APPROVED = 'logistics_approved';
    const STATUS_PRODUCTION_PENDING = 'production_pending';
    const STATUS_PRODUCTION_APPROVED = 'production_approved';
    const STATUS_FINANCE_PENDING = 'finance_pending';
    const STATUS_FINANCE_APPROVED = 'finance_approved';
    const STATUS_COMPLETED = 'Retur Sudah Terbuat';
    const STATUS_REJECTED = 'rejected';

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function purchaseReturnDetails() {
        return $this->hasMany(PurchaseReturnDetails::class, 'purchase_return_id', 'id');
    }
}
