<?php

namespace App\Models\Akunting;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Purchase\Entities\Debt;

class DebtPayments extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 't_accounting_debt_payments';

    protected $fillable = [
        'debt_id',
        'user_id',
        'coa_id',
        'payment_code',
        'payment_date',
        'amount',
        'admin_fee',
        'payment_method',
        'reference_no',
        'notes',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
        'admin_fee' => 'decimal:2',
    ];

    /**
     * Get the debt that this payment belongs to.
     */
    public function debt()
    {
        return $this->belongsTo(Debt::class);
    }

    /**
     * Get the user who created this payment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship with creator
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the chart of account used for this payment.
     */
    public function chartOfAccount()
    {
        return $this->belongsTo(ChartOfAccount::class, 'coa_id', 'id_coa');
    }

    /**
     * Get formatted payment code for display
     */
    public function getFormattedPaymentCodeAttribute()
    {
        return $this->payment_code;
    }

    /**
     * Parse payment code to get components
     * Returns array with sequence, month_roman, year, suffix
     */
    public function getPaymentCodeComponentsAttribute()
    {
        if (!$this->payment_code) {
            return null;
        }

        $parts = explode('/', $this->payment_code);

        if (count($parts) >= 4) {
            return [
                'sequence' => $parts[0],
                'month_roman' => $parts[1],
                'year' => $parts[2],
                'suffix' => $parts[3],
                'month_number' => $this->romanToMonth($parts[1])
            ];
        }

        return null;
    }

    /**
     * Convert Roman numeral to month number
     */
    private function romanToMonth($roman)
    {
        $romanToNumber = [
            'I' => 1,
            'II' => 2,
            'III' => 3,
            'IV' => 4,
            'V' => 5,
            'VI' => 6,
            'VII' => 7,
            'VIII' => 8,
            'IX' => 9,
            'X' => 10,
            'XI' => 11,
            'XII' => 12
        ];

        return $romanToNumber[$roman] ?? null;
    }

    /**
     * Get payment month and year from code
     */
    public function getPaymentPeriodAttribute()
    {
        $components = $this->payment_code_components;

        if ($components) {
            $monthNames = [
                1 => 'Januari',
                2 => 'Februari',
                3 => 'Maret',
                4 => 'April',
                5 => 'Mei',
                6 => 'Juni',
                7 => 'Juli',
                8 => 'Agustus',
                9 => 'September',
                10 => 'Oktober',
                11 => 'November',
                12 => 'Desember'
            ];

            $monthName = $monthNames[$components['month_number']] ?? '';
            $fullYear = '20' . $components['year'];

            return $monthName . ' ' . $fullYear;
        }

        return null;
    }

    /**
     * Get the total amount including any admin fees.
     *
     * @return float
     */
    public function getTotalAmountAttribute()
    {
        return $this->amount + $this->admin_fee;
    }

    /**
     * Get the payment method display name.
     *
     * @return string
     */
    public function getPaymentMethodNameAttribute()
    {
        return [
            'cash' => 'Tunai',
            'transfer' => 'Transfer Bank',
            'check' => 'Cek/Giro',
        ][$this->payment_method] ?? $this->payment_method;
    }

     /**
     * Get payment method label
     */
    public function getPaymentMethodLabelAttribute()
    {
        $labels = [
            'cash' => 'Tunai',
            'transfer' => 'Transfer',
            'check' => 'Cek'
        ];

        return $labels[$this->payment_method] ?? $this->payment_method;
    }

    /**
     * Scope to search by payment code
     */
    public function scopeByPaymentCode($query, $code)
    {
        return $query->where('payment_code', 'LIKE', '%' . $code . '%');
    }

    /**
     * Scope to filter by month and year from payment code
     */
    public function scopeByPeriod($query, $month, $year)
    {
        $romanMonth = $this->convertToRoman($month);
        $shortYear = substr($year, -2);
        $pattern = '%/' . $romanMonth . '/' . $shortYear . '/HT';
        
        return $query->where('payment_code', 'LIKE', $pattern);
    }

    /**
     * Scope to filter by current month
     */
    public function scopeCurrentMonth($query)
    {
        $currentMonth = date('n');
        $currentYear = date('y');
        
        return $this->scopeByPeriod($query, $currentMonth, '20' . $currentYear);
    }

    /**
     * Convert month number to Roman numeral (helper for scopes)
     */
    private function convertToRoman($month)
    {
        $romanNumerals = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        
        return $romanNumerals[$month] ?? 'I';
    }

    /**
     * Scope to filter by payment method
     */
    public function scopeByPaymentMethod($query, $method)
    {
        return $query->where('payment_method', $method);
    }

    /**
     * Scope to filter by date range
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('payment_date', [$startDate, $endDate]);
    }
}
