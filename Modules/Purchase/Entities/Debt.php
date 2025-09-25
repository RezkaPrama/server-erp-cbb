<?php

namespace Modules\Purchase\Entities;

use App\Models\Akunting\ChartOfAccount;
use App\Models\Akunting\DebtPayments;
use App\Models\Master\Departement;
use App\Models\Master\Supplier;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Debt extends Model
{
    use HasFactory;

    protected $table = 't_accounting_debts';

    protected $guarded = [];

    protected $fillable = [
        'purchase_id',
        'amount',
        'paid_amount',
        'remaining_amount',
        'due_date',
        'input_date',
        'top_days',
        'status',
        'coa_id',
        'dept_id',
        'desc',
        'vendor',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',

    ];

    protected $dates = [
        'due_date',
        'input_date',
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    /**
     * Get the COA associated with the debt.
     */
    public function coa()
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_id', 'id_coa');
    }

    // Relasi dengan departement
    public function departement()
    {
        return $this->belongsTo(Departement::class, 'dept_id', 'iddept');
    }

    /**
     * Get all payments for this debt.
     */
    public function payments()
    {
        return $this->hasMany(DebtPayments::class);
    }

    // Relasi dengan User (creator)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    // Relasi dengan User (updater)
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    /**
     * Get the total amount paid for this debt.
     *
     * @return float
     */
    public function getPaidAmountAttribute()
    {
        return $this->payments()->sum('amount');
    }

    /**
     * Get the remaining amount to be paid.
     *
     * @return float
     */
    public function getRemainingAmountAttribute()
    {
        return $this->amount - $this->paid_amount;
    }

    /**
     * Check if the debt is fully paid.
     *
     * @return bool
     */
    public function getIsFullyPaidAttribute()
    {
        return $this->remaining_amount <= 0;
    }

    public function updateStatus()
    {
        $totalPaid = $this->payments()->sum('amount');

        if ($totalPaid >= $this->amount) {
            $this->status = 'paid';
        } else if ($totalPaid > 0) {
            $this->status = 'partial';
        } else {
            $this->status = 'unpaid';
        }

        $this->paid_amount = $totalPaid;
        $this->remaining_amount = $this->amount - $totalPaid;
        $this->save();
    }
}
