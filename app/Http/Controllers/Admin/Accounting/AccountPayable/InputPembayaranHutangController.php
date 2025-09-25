<?php

namespace App\Http\Controllers\Admin\Accounting\AccountPayable;

use App\Http\Controllers\Controller;
use App\Models\Akunting\ChartOfAccount;
use App\Models\Akunting\DebtPayments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Purchase\Entities\Debt;

class InputPembayaranHutangController extends Controller
{

    /**
     * Get debt details for AJAX request
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDebtDetails(Request $request)
    {
        $debtId = $request->debt_id;
        // $debt = Debt::with(['purchase', 'purchase.supplier'])->findOrFail($debtId);

        // $remainingAmount = $debt->amount - $debt->paid_amount;

        // return response()->json([
        //     'debt' => $debt,
        //     'purchase' => $debt->purchase,
        //     'supplier' => $debt->purchase->supplier,
        //     'remaining_amount' => $remainingAmount,
        //     'formatted_remaining' => number_format($remainingAmount, 2),
        //     'due_date' => $debt->due_date
        // ]);

        $debt = Debt::with(['purchase', 'purchase.supplier'])->findOrFail($debtId);

        // Mengembalikan data dalam format yang sesuai dengan yang diharapkan frontend
        return response()->json($debt);
    }

    /**
     * Display the debt payment form
     *
     * @return \Illuminate\View\View
     */
    public function payment()
    {
        abort_if(Gate::denies('daftar hutang.payment'), 403);

        // Get all debts with their purchase and supplier info
        $debt = Debt::with(['purchase', 'purchase.supplier'])->orderBy('due_date')->get();

        // Get active chart of accounts
        $coas = ChartOfAccount::where('status', 'Aktif')->orderBy('code')->get();

        return view('admin.accounting.debtPayments.form-payment', compact('debt', 'coas'));
    }

    public function processPayment(Request $request)
    {
        abort_if(Gate::denies('daftar hutang.payment'), 403);

        // Validate the request
        $request->validate([
            'debt_id' => 'required|exists:t_accounting_debts,id',
            'payment_amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|in:cash,transfer,check',
            'coa_id' => 'required|exists:m_coa,id_coa',
            'admin_fee' => 'nullable|numeric|min:0',
            'reference_no' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        // Find the debt record
        $debt = Debt::findOrFail($request->debt_id);

        // Calculate remaining amount correctly
        $remainingAmount = $debt->amount - $debt->paid_amount;

        // Add some debugging to see the actual values
        Log::info('Payment validation check', [
            'payment_amount' => (float)$request->payment_amount,
            'remaining_amount' => (float)$remainingAmount,
            'debt_amount' => (float)$debt->amount,
            'paid_amount' => (float)$debt->paid_amount,
            'comparison_result' => (float)$request->payment_amount > (float)$remainingAmount ? 'EXCEEDS' : 'VALID'
        ]);

        // Validate payment amount doesn't exceed remaining debt - Use explicit float casting
        if ((float)$request->payment_amount > (float)$remainingAmount) {
            return redirect()->back()->withErrors([
                'payment_amount' => 'Jumlah pembayaran tidak boleh melebihi sisa hutang (Rp ' . number_format($remainingAmount, 2, ',', '.') . ')'
            ])->withInput();
        }

        try {
            DB::beginTransaction();

            // Generate payment code
            $paymentCode = $this->generatePaymentCode();

            // Create payment record
            $payment = new DebtPayments();
            $payment->debt_id = $request->debt_id;
            $payment->payment_code = $paymentCode; 
            $payment->amount = $request->payment_amount;
            $payment->payment_date = $request->payment_date;
            $payment->payment_method = $request->payment_method;
            $payment->coa_id = $request->coa_id;
            $payment->admin_fee = $request->admin_fee ?? 0;
            $payment->reference_no = $request->reference_no;
            $payment->notes = $request->notes;
            $payment->created_by = Auth::id();
            $payment->user_id = Auth::id();
            $payment->save();

            // Update debt paid amount
            $debt->paid_amount = $debt->paid_amount + $request->payment_amount;

            // Update debt status if fully paid
            if ($debt->paid_amount >= $debt->amount) {
                $debt->status = 'paid';
            } else if ($debt->paid_amount > 0) {
                $debt->status = 'partial';
            }
            $debt->save();

            // Record journal entries for this payment
            // Make sure this method exists and works correctly
            if (method_exists($this, 'recordJournalEntries')) {
                $this->recordJournalEntries($payment, $debt);
            }

            DB::commit();

            // Add debug logging to verify the transaction was committed
            Log::info('Payment saved successfully', [
                'debt_id' => $debt->id,
                'payment_id' => $payment->id,
                'payment_code' => $paymentCode,
                'amount' => $request->payment_amount
            ]);

            return redirect()->route('form-debt-payments.payment')
                ->with('success', 'Pembayaran hutang berhasil disimpan dengan kode: ' . $paymentCode);
        } catch (\Exception $e) {
            DB::rollBack();

            // Enhanced error logging
            Log::error('Error processing payment', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'debt_id' => $request->debt_id,
                'payment_amount' => $request->payment_amount
            ]);

            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Generate unique payment code
     * Format: XXX/RRR/YY/HT
     * Example: 001/III/25/HT (001 = sequence, III = March in Roman, 25 = year 2025, HT = Hutang)
     */
    private function generatePaymentCode()
    {
        $currentMonth = date('n'); // 1-12
        $currentYear = date('y');  // 2-digit year
        $romanMonth = $this->convertToRoman($currentMonth);

        // Get current month and year pattern for filtering
        $monthYearPattern = '%/' . $romanMonth . '/' . $currentYear . '/HT';

        // Get the latest payment code for current month and year
        $latestPayment = DebtPayments::where('payment_code', 'LIKE', $monthYearPattern)
            ->orderBy('payment_code', 'desc')
            ->first();

        if ($latestPayment) {
            // Extract the sequence number from the latest code (first 3 digits)
            $parts = explode('/', $latestPayment->payment_code);
            $lastSequence = (int) $parts[0];
            $newSequence = $lastSequence + 1;
        } else {
            // First payment of the month
            $newSequence = 1;
        }

        // Format sequence with leading zeros (3 digits)
        $sequenceStr = str_pad($newSequence, 3, '0', STR_PAD_LEFT);

        return $sequenceStr . '/' . $romanMonth . '/' . $currentYear . '/HT';
    }

    /**
     * Convert month number to Roman numeral
     * 
     * @param int $month Month number (1-12)
     * @return string Roman numeral
     */
    private function convertToRoman($month)
    {
        $romanNumerals = [
            1 => 'I',     // January
            2 => 'II',    // February  
            3 => 'III',   // March
            4 => 'IV',    // April
            5 => 'V',     // May
            6 => 'VI',    // June
            7 => 'VII',   // July
            8 => 'VIII',  // August
            9 => 'IX',    // September
            10 => 'X',    // October
            11 => 'XI',   // November
            12 => 'XII'   // December
        ];

        return $romanNumerals[$month] ?? 'I';
    }

    // public function processPayment(Request $request)
    // {
    //     abort_if(Gate::denies('daftar hutang.payment'), 403);

    //     // Validate the request
    //     $request->validate([
    //         'debt_id' => 'required|exists:t_accounting_debts,id',
    //         'payment_amount' => 'required|numeric|min:0',
    //         'payment_date' => 'required|date',
    //         'payment_method' => 'required|string|in:cash,transfer,check',
    //         'coa_id' => 'required|exists:m_coa,id_coa',
    //         'admin_fee' => 'nullable|numeric|min:0',
    //         'reference_no' => 'nullable|string|max:255',
    //         'notes' => 'nullable|string',
    //     ]);

    //     // Find the debt record
    //     $debt = Debt::findOrFail($request->debt_id);

    //     // Calculate remaining amount correctly
    //     $remainingAmount = $debt->amount - $debt->paid_amount;

    //     // Add some debugging to see the actual values
    //     Log::info('Payment validation check', [
    //         'payment_amount' => (float)$request->payment_amount,
    //         'remaining_amount' => (float)$remainingAmount,
    //         'debt_amount' => (float)$debt->amount,
    //         'paid_amount' => (float)$debt->paid_amount,
    //         'comparison_result' => (float)$request->payment_amount > (float)$remainingAmount ? 'EXCEEDS' : 'VALID'
    //     ]);

    //     // Validate payment amount doesn't exceed remaining debt - Use explicit float casting
    //     if ((float)$request->payment_amount > (float)$remainingAmount) {
    //         return redirect()->back()->withErrors([
    //             'payment_amount' => 'Jumlah pembayaran tidak boleh melebihi sisa hutang (Rp ' . number_format($remainingAmount, 2, ',', '.') . ')'
    //         ])->withInput();
    //     }

    //     try {
    //         DB::beginTransaction();

    //         // Create payment record
    //         $payment = new DebtPayments();
    //         $payment->debt_id = $request->debt_id;
    //         $payment->amount = $request->payment_amount;
    //         $payment->payment_date = $request->payment_date;
    //         $payment->payment_method = $request->payment_method;
    //         $payment->coa_id = $request->coa_id;
    //         $payment->admin_fee = $request->admin_fee ?? 0;
    //         $payment->reference_no = $request->reference_no;
    //         $payment->notes = $request->notes;
    //         $payment->created_by = Auth::id();
    //         $payment->user_id = Auth::id();
    //         $payment->save();

    //         // Update debt paid amount
    //         $debt->paid_amount = $debt->paid_amount + $request->payment_amount;

    //         // Update debt status if fully paid
    //         if ($debt->paid_amount >= $debt->amount) {
    //             $debt->status = 'paid';
    //         } else if ($debt->paid_amount > 0) {
    //             $debt->status = 'partial';
    //         }
    //         $debt->save();

    //         // Record journal entries for this payment
    //         // Make sure this method exists and works correctly
    //         if (method_exists($this, 'recordJournalEntries')) {
    //             $this->recordJournalEntries($payment, $debt);
    //         }

    //         DB::commit();

    //         // Add debug logging to verify the transaction was committed
    //         Log::info('Payment saved successfully', [
    //             'debt_id' => $debt->id,
    //             'payment_id' => $payment->id,
    //             'amount' => $request->payment_amount
    //         ]);

    //         return redirect()->route('form-debt-payments.payment')
    //             ->with('success', 'Pembayaran hutang berhasil disimpan.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         // Enhanced error logging
    //         Log::error('Error processing payment', [
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString(),
    //             'debt_id' => $request->debt_id,
    //             'payment_amount' => $request->payment_amount
    //         ]);

    //         return redirect()->back()
    //             ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
    //             ->withInput();
    //     }
    // }

    /**
     * Record journal entries for the debt payment
     *
     * @param  \App\Models\Akunting\DebtPayments  $payment
     * @param  \Modules\Purchase\Entities\Debt  $debt
     * @return void
     */
    private function recordJournalEntries($payment, $debt)
    {
        // Get accounts
        $cashAccount = ChartOfAccount::findOrFail($payment->coa_id);
        $apAccount = ChartOfAccount::where('code', 'like', '2%') // Assuming accounts payable accounts start with 2
            ->where('name', 'like', '%Hutang%')
            ->first();

        // Get admin fee account (if applicable)
        $adminFeeAccount = null;
        if ($payment->admin_fee > 0) {
            $adminFeeAccount = ChartOfAccount::where('code', 'like', '6%') // Assuming expense accounts start with 6
                ->where('name', 'like', '%Biaya Admin%')
                ->first();
        }

        // Create journal entries
        $journalEntry = [
            'transaction_date' => $payment->payment_date,
            'reference_no' => $payment->reference_no ?? 'PYMNT-' . $payment->id,
            // 'description' => 'Pembayaran hutang ke ' . $debt->purchase->supplier->name,
            'description' => 'Pembayaran hutang',
            'created_by' => Auth::id(),
            'entries' => []
        ];

        // Add AP Credit entry
        $journalEntry['entries'][] = [
            'coa_id' => $apAccount->id_coa,
            'debit' => $payment->amount,
            'credit' => 0,
            // 'description' => 'Pembayaran hutang invoice ' . $debt->purchase->invoice_number
            'description' => 'Pembayaran hutang invoice ' . $payment->reference_no
        ];

        // Add Cash/Bank Debit entry
        $totalOutflow = $payment->amount;
        if ($payment->admin_fee > 0) {
            $totalOutflow += $payment->admin_fee;
        }

        $journalEntry['entries'][] = [
            'coa_id' => $cashAccount->id_coa,
            'debit' => 0,
            'credit' => $totalOutflow,
            'description' => 'Pengeluaran untuk pembayaran hutang'
        ];

        // Add Admin Fee entry if applicable
        if ($payment->admin_fee > 0 && $adminFeeAccount) {
            $journalEntry['entries'][] = [
                'coa_id' => $adminFeeAccount->id_coa,
                'debit' => $payment->admin_fee,
                'credit' => 0,
                'description' => 'Biaya admin pembayaran hutang'
            ];
        }

        // Save journal entry using your journal entry service or model
        // This will depend on how you've implemented the journal system
        // For example:
        // JournalEntry::create($journalEntry);

        // If you have a service class:
        // app(JournalEntryService::class)->recordJournal($journalEntry);
    }

    /**
     * Display payment history for a specific debt
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function paymentHistory($id)
    {
        abort_if(Gate::denies('daftar hutang.view'), 403);

        $debt = Debt::with(['purchase', 'purchase.supplier'])->findOrFail($id);
        $payments = DebtPayments::where('debt_id', $id)
            ->orderBy('payment_date', 'desc')
            ->get();

        return view('admin.accounting.debtPayments.payment-history', compact('debt', 'payments'));
    }

    /**
     * Show the form for editing a payment
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function editPayment($id)
    {
        abort_if(Gate::denies('daftar hutang.edit'), 403);

        $payment = DebtPayments::with('debt', 'debt.purchase', 'debt.purchase.supplier')->findOrFail($id);
        $coas = ChartOfAccount::where('status', 'Aktif')->orderBy('code')->get();

        return view('admin.accounting.debtPayments.edit-payment', compact('payment', 'coas'));
    }

    /**
     * Update the payment record
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePayment(Request $request, $id)
    {
        abort_if(Gate::denies('daftar hutang.edit'), 403);

        $request->validate([
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|in:cash,transfer,check',
            'coa_id' => 'required|exists:m_coa,id_coa',
            'admin_fee' => 'nullable|numeric|min:0',
            'reference_no' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $payment = DebtPayments::findOrFail($id);
        $oldAmount = $payment->amount; // Store old amount for debt adjustment

        // Start transaction
        DB::beginTransaction();

        try {
            // Update payment fields that can be changed
            $payment->payment_date = $request->payment_date;
            $payment->payment_method = $request->payment_method;
            $payment->coa_id = $request->coa_id;
            $payment->admin_fee = $request->admin_fee ?? 0;
            $payment->reference_no = $request->reference_no;
            $payment->notes = $request->notes;
            $payment->updated_by = Auth::id();
            $payment->save();

            // No need to adjust debt paid_amount since we're not changing the payment amount

            // Update journal entries if implemented
            // This would require finding and updating the existing journal entries

            DB::commit();

            return redirect()->route('admin.accounting.debt-payments.index')
                ->with('success', 'Pembayaran hutang berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Delete a payment record
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyPayment($id)
    {
        abort_if(Gate::denies('daftar hutang.delete'), 403);

        $payment = DebtPayments::findOrFail($id);
        $debt = Debt::findOrFail($payment->debt_id);

        // Start transaction
        DB::beginTransaction();

        try {
            // Adjust debt paid amount
            $debt->paid_amount = $debt->paid_amount - $payment->amount;

            // Update debt status
            if ($debt->paid_amount <= 0) {
                $debt->status = 'unpaid';
            } else if ($debt->paid_amount < $debt->amount) {
                $debt->status = 'partial';
            }

            $debt->save();

            // Delete related journal entries if implemented
            // This would require finding and deleting the relevant journal entries

            // Delete the payment
            $payment->delete();

            DB::commit();

            return redirect()->route('admin.accounting.debt-payments.index')
                ->with('success', 'Pembayaran hutang berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }
}
