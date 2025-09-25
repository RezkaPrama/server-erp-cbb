<?php

namespace Modules\Purchase\Entities;

use App\Models\Master\Supplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Purchase extends Model
{
    use HasFactory;

    protected $table = 't_manufacture_purchases';

    protected $guarded = [];

    protected $fillable = [
        'date', 'date_received', 'reference', 'supplier_id', 'supplier_name',
        'tax_percentage', 'tax_amount', 'price_no_tax', 'discount_percentage',
        'discount_amount', 'shipping_amount', 'total_amount',
        'paid_amount', 'due_amount', 'status', 'payment_status',
        'payment_method', 'note', 'top',
        'logistics_verified_at', 'logistics_verified_by',
        'production_verified_at', 'production_verified_by', 
        'finance_verified_at', 'finance_verified_by',
        'logistics_note', 'production_note', 'finance_note',
        'rejection_logistics_note', 'rejection_production_note', 'rejection_finance_note',
        'has_difference', 'original_total_amount', 'has_excess'
    ];

    // Status constants
    const STATUS_DRAFT = 'draft';
    const STATUS_LOGISTICS_PENDING = 'logistics_pending';
    const STATUS_LOGISTICS_APPROVED = 'logistics_approved';
    const STATUS_PRODUCTION_PENDING = 'production_pending';
    const STATUS_PRODUCTION_APPROVED = 'production_approved';
    const STATUS_FINANCE_PENDING = 'finance_pending';
    const STATUS_FINANCE_APPROVED = 'finance_approved';
    const STATUS_COMPLETED = 'PO Sudah Terbuat';
    const STATUS_REJECTED = 'rejected';

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function purchaseDetails() {
        return $this->hasMany(PurchaseDetail::class, 'purchase_id', 'id');
    }

    public function purchasePayments() {
        return $this->hasMany(PurchasePayment::class, 'purchase_id', 'id');
    }

    public function scopeCompleted($query) {
        return $query->where('status', 'Completed');
    }

    // Status checking methods
    public function isPendingLogisticsVerification()
    {
        return $this->status === self::STATUS_LOGISTICS_PENDING;
    }

    public function isPendingProductionVerification()
    {
        return $this->status === self::STATUS_PRODUCTION_PENDING;
    }

    public function isPendingFinanceVerification()
    {
        return $this->status === self::STATUS_FINANCE_PENDING;
    }
}
