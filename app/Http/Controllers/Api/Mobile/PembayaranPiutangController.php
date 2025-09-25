<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Akunting\PembayaranPiutang;
use App\Models\Crm\ActiveBills;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PembayaranPiutangController extends Controller
{
    /**
     * Get payment methods
     */
    public function getPaymentMethods()
    {
        try {
            $paymentMethods = [
                ['id' => 'transfer', 'name' => 'Transfer Bank'],
                ['id' => 'Cash', 'name' => 'Cash Deposit Machine'],
                ['id' => 'cm', 'name' => 'CM'],
                ['id' => 'retur', 'name' => 'Retur']
            ];

            return response()->json([
                'success' => true,
                'data' => $paymentMethods,
                'message' => 'Payment methods retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve payment methods: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a new payment
     */

    // public function store(Request $request)
    // {
    //     try {
    //         $user = Auth::user();

    //         // Validate request
    //         $validator = Validator::make($request->all(), [
    //             'kode_pelanggan' => 'required|string',
    //             'payment_method' => 'required|string|in:transfer,Cash,cm,retur', // Added 'Cash' as valid payment method
    //             'total_payment' => 'required|numeric|min:1',
    //             'invoices' => 'required|array|min:1',
    //             'invoices.*.no_faktur' => 'required|string',
    //             'invoices.*.amount' => 'required|numeric|min:1',

    //             // Transfer specific fields
    //             'bank_name' => 'required_if:payment_method,transfer,Cash|string|nullable', // Updated for Cash method
    //             'account_number' => 'required_if:payment_method,transfer,Cash|string|nullable', // Updated for Cash method
    //             'transfer_proof' => 'required_if:payment_method,transfer,Cash|image|mimes:jpeg,png,jpg|max:2048|nullable', // Updated for Cash method

    //             // CM specific fields
    //             'cm_amount' => 'required_if:payment_method,cm|numeric|nullable',
    //             'cm_description' => 'required_if:payment_method,cm|string|nullable',

    //             // Retur specific fields
    //             'no_retur' => 'required_if:payment_method,retur|string|nullable',
    //             'jml_retur' => 'required_if:payment_method,retur|numeric|nullable',
    //         ]);

    //         if ($validator->fails()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Validation error',
    //                 'errors' => $validator->errors()
    //             ], 422);
    //         }

    //         // Start a database transaction
    //         DB::beginTransaction();

    //         // Generate a unique payment number with the format: 0001/I/20/BP
    //         $today = Carbon::now();
    //         $year = $today->format('y'); // 2-digit year
    //         $month = $today->month; // Month as number (1-12)

    //         // Convert month to Roman numerals
    //         $romanMonths = [
    //             1 => 'I',
    //             2 => 'II',
    //             3 => 'III',
    //             4 => 'IV',
    //             5 => 'V',
    //             6 => 'VI',
    //             7 => 'VII',
    //             8 => 'VIII',
    //             9 => 'IX',
    //             10 => 'X',
    //             11 => 'XI',
    //             12 => 'XII'
    //         ];
    //         $romanMonth = $romanMonths[$month];

    //         // Get the latest payment number with the same year and month
    //         $latestPayment = DB::table('t_accounting_pembayaran_piutang')
    //             ->where('no_bayar', 'like', '%/' . $romanMonth . '/' . $year . '/BP')
    //             ->orderBy('no_bayar', 'desc')
    //             ->first();

    //         $sequence = 1;
    //         if ($latestPayment) {
    //             // Extract the sequence number from the payment number
    //             $parts = explode('/', $latestPayment->no_bayar);
    //             $sequence = intval($parts[0]) + 1;
    //         }

    //         // Format the payment number: 0001/I/20/BP
    //         $paymentNumber = str_pad($sequence, 4, '0', STR_PAD_LEFT) . '/' . $romanMonth . '/' . $year . '/BP';

    //         // Create the payment record
    //         $payment = new PembayaranPiutang();
    //         $payment->no_bayar = $paymentNumber;
    //         $payment->tgl_bayar = $today->format('Y-m-d');
    //         $payment->periode = Carbon::parse($request->tgl_bayar)->format('ym');
    //         // $payment->periode = $today->format('Ym');
    //         $payment->id_employee = $user->id;
    //         $payment->jenis_pembayaran = $request->payment_method;
    //         $payment->total = $request->total_payment;
    //         $payment->status_posting = 'BELUM POSTING';
    //         $payment->create_by = $user->name ?? $user->email;
    //         $payment->create_date = $today;

    //         // Handle file upload for transfer or Cash deposit proof
    //         $transferProofPath = null;
    //         if (($request->payment_method == 'transfer' || $request->payment_method == 'Cash') && $request->hasFile('transfer_proof')) {
    //             $file = $request->file('transfer_proof');
    //             $fileName = $request->payment_method . '_' . time() . '_' . $paymentNumber . '.' . $file->getClientOriginalExtension();
    //             $transferProofPath = $file->storeAs('payment_proofs', $fileName, 'public');
    //             $payment->bukti_transfer = $transferProofPath;
    //         }

    //         // Set payment specific details based on payment method
    //         switch ($request->payment_method) {
    //             case 'transfer':
    //                 $payment->transfer = $request->total_payment;
    //                 $payment->tunai = 0;
    //                 $payment->jml_cm = 0;
    //                 $payment->jml_retur = 0;
    //                 $payment->nama_giro = $request->bank_name;
    //                 $payment->no_giro = $request->account_number;
    //                 break;

    //             case 'Cash':
    //                 $payment->transfer = 0;
    //                 $payment->tunai = $request->total_payment;
    //                 $payment->jml_cm = 0;
    //                 $payment->jml_retur = 0;
    //                 $payment->nama_giro = $request->bank_name;
    //                 $payment->no_giro = $request->account_number;
    //                 break;

    //             case 'cm':
    //                 $payment->jml_cm = $request->cm_amount;
    //                 $payment->tunai = 0;
    //                 $payment->transfer = 0;
    //                 $payment->jml_retur = 0;
    //                 // Additional CM details can be stored in keterangan field if needed
    //                 $payment->keterangan = $request->cm_description;
    //                 break;

    //             case 'retur':
    //                 $payment->no_retur = $request->no_retur;
    //                 $payment->jml_retur = $request->jml_retur;
    //                 $payment->tunai = 0;
    //                 $payment->transfer = 0;
    //                 $payment->jml_cm = 0;
    //                 break;
    //         }

    //         // Process each invoice payment
    //         $paymentRecords = [];
    //         foreach ($request->invoices as $invoicePayment) {
    //             // Check if invoice exists (without updating it)
    //             $invoice = ActiveBills::where('user_id', $user->id)
    //                 ->where('kode_pelanggan', $request->kode_pelanggan)
    //                 ->where('no_faktur', $invoicePayment['no_faktur'])
    //                 ->first();

    //             if (!$invoice) {
    //                 DB::rollBack();
    //                 return response()->json([
    //                     'success' => false,
    //                     'message' => 'Invoice not found: ' . $invoicePayment['no_faktur']
    //                 ], 404);
    //             }

    //             // Create a new payment record for each faktur
    //             $invoicePaymentEntry = clone $payment;
    //             $invoicePaymentEntry->no_piutang = $invoice->id; // Assuming id can be used as piutang reference
    //             $invoicePaymentEntry->no_penjualan = $invoicePayment['no_faktur'];
    //             $invoicePaymentEntry->total = $invoicePayment['amount']; // This payment entry's amount is the invoice's payment amount
    //             $invoicePaymentEntry->save();

    //             $paymentRecords[] = $invoicePaymentEntry;

    //             // The ActiveBills update code was here - now removed
    //         }

    //         DB::commit();

    //         // Calculate the total amount from all payment records
    //         $totalProcessed = collect($paymentRecords)->sum('total');

    //         return response()->json([
    //             'success' => true,
    //             'data' => [
    //                 'payment_number' => $paymentNumber,
    //                 'payment_date' => $today->format('Y-m-d'),
    //                 'total_amount' => $totalProcessed,
    //                 'invoice_count' => count($paymentRecords),
    //                 'transfer_proof_path' => $transferProofPath
    //             ],
    //             'message' => 'Payment processed successfully'
    //         ], 201);
    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to process payment: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function store(Request $request)
    {
        try {
            $user = Auth::user();

            // Validate request
            $validator = Validator::make($request->all(), [
                'kode_pelanggan' => 'required|string',
                'payment_method' => 'required|string|in:transfer,Cash,cm,retur',
                'total_payment' => 'required|numeric|min:1',
                'invoices' => 'required|array|min:1',
                'invoices.*.no_faktur' => 'required|string',
                'invoices.*.amount' => 'required|numeric|min:1',

                // Transfer specific fields
                'bank_name' => 'required_if:payment_method,transfer,Cash|string|nullable',
                'account_number' => 'required_if:payment_method,transfer,Cash|string|nullable',
                'transfer_proof' => 'required_if:payment_method,transfer,Cash|image|mimes:jpeg,png,jpg|max:2048|nullable',

                // CM specific fields
                'cm_amount' => 'required_if:payment_method,cm|numeric|nullable',
                'cm_description' => 'required_if:payment_method,cm|string|nullable',

                // Retur specific fields
                'no_retur' => 'required_if:payment_method,retur|string|nullable',
                'jml_retur' => 'required_if:payment_method,retur|numeric|nullable',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Start a database transaction
            DB::beginTransaction();

            // Generate payment number
            $today = Carbon::now();
            $year = $today->format('y');
            $month = $today->month;

            $romanMonths = [
                1 => 'I',
                2 => 'II',
                3 => 'III',
                4 => 'IV',
                5 => 'V',
                6 => 'VI',
                7 => 'VII',
                8 => 'VIII',
                9 => 'IX',
                10 => 'X',
                11 => 'XI',
                12 => 'XII'
            ];
            $romanMonth = $romanMonths[$month];

            $latestPayment = DB::table('t_accounting_pembayaran_piutang')
                ->where('no_bayar', 'like', '%/' . $romanMonth . '/' . $year . '/BP')
                ->orderBy('no_bayar', 'desc')
                ->first();

            $sequence = 1;
            if ($latestPayment) {
                $parts = explode('/', $latestPayment->no_bayar);
                $sequence = intval($parts[0]) + 1;
            }

            $paymentNumber = str_pad($sequence, 4, '0', STR_PAD_LEFT) . '/' . $romanMonth . '/' . $year . '/BP';

            // Validate and prepare invoice data
            $invoiceDetails = [];
            $totalInvoiceAmount = 0;

            foreach ($request->invoices as $invoicePayment) {
                $invoice = ActiveBills::where('user_id', $user->id)
                    ->where('kode_pelanggan', $request->kode_pelanggan)
                    ->where('no_faktur', $invoicePayment['no_faktur'])
                    ->first();

                if (!$invoice) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Invoice not found: ' . $invoicePayment['no_faktur']
                    ], 404);
                }

                if ($invoicePayment['amount'] > $invoice->piutang_fisik) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => 'Payment amount exceeds outstanding balance for invoice: ' . $invoicePayment['no_faktur']
                    ], 400);
                }

                $invoiceDetails[] = [
                    'invoice' => $invoice,
                    'payment_amount' => $invoicePayment['amount'],
                    'remaining_balance' => $invoice->piutang_fisik - $invoicePayment['amount']
                ];

                $totalInvoiceAmount += $invoicePayment['amount'];
            }

            // Validate total payment
            if (abs($request->total_payment - $totalInvoiceAmount) > 0.01) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Total payment amount does not match sum of invoice payments'
                ], 400);
            }

            // Handle file upload
            $transferProofPath = null;
            if (($request->payment_method == 'transfer' || $request->payment_method == 'Cash') && $request->hasFile('transfer_proof')) {
                $file = $request->file('transfer_proof');
                $fileName = $request->payment_method . '_' . time() . '_' . str_replace('/', '_', $paymentNumber) . '.' . $file->getClientOriginalExtension();
                $transferProofPath = $file->storeAs('payment_proofs', $fileName, 'public');
            }

            // Create main payment record
            $payment = new PembayaranPiutang();
            $payment->no_bayar = $paymentNumber;
            $payment->tgl_bayar = $today->format('Y-m-d');
            $payment->periode = Carbon::parse($request->tgl_bayar)->format('ym');
            $payment->id_employee = $user->id;
            $payment->jenis_pembayaran = $request->payment_method;
            $payment->total = $request->total_payment;
            $payment->status_posting = 'BELUM POSTING';
            $payment->create_by = $user->name ?? $user->email;
            $payment->create_date = $today;
            $payment->bukti_transfer = $transferProofPath;

            // Set payment method specific fields
            switch ($request->payment_method) {
                case 'transfer':
                    $payment->transfer = $request->total_payment;
                    $payment->tunai = 0;
                    $payment->jml_cm = 0;
                    $payment->jml_retur = 0;
                    $payment->nama_giro = $request->bank_name;
                    $payment->no_giro = $request->account_number;
                    break;

                case 'Cash':
                    $payment->transfer = 0;
                    $payment->tunai = $request->total_payment;
                    $payment->jml_cm = 0;
                    $payment->jml_retur = 0;
                    $payment->nama_giro = $request->bank_name;
                    $payment->no_giro = $request->account_number;
                    break;

                case 'cm':
                    $payment->jml_cm = $request->cm_amount;
                    $payment->tunai = 0;
                    $payment->transfer = 0;
                    $payment->jml_retur = 0;
                    $payment->keterangan = $request->cm_description;
                    break;

                case 'retur':
                    $payment->no_retur = $request->no_retur;
                    $payment->jml_retur = $request->jml_retur;
                    $payment->tunai = 0;
                    $payment->transfer = 0;
                    $payment->jml_cm = 0;
                    break;
            }

            $payment->save();

            // Create payment details and update invoices
            $processedInvoices = [];
            foreach ($invoiceDetails as $detail) {
                $invoice = $detail['invoice'];
                $paymentAmount = $detail['payment_amount'];
                $remainingBalance = $detail['remaining_balance'];

                // Create payment detail record
                DB::table('t_accounting_pembayaran_piutang_detail')->insert([
                    'no_bayar' => $paymentNumber,
                    'active_bill_id' => $invoice->id,
                    'no_faktur' => $invoice->no_faktur,
                    'jumlah_bayar' => $paymentAmount,
                    'sisa_piutang' => $remainingBalance,
                    'status_faktur' => $remainingBalance == 0 ? 'LUNAS' : 'BELUM LUNAS',
                    'keterangan' => 'Pembayaran melalui ' . $request->payment_method,
                    'created_at' => $today,
                    'updated_at' => $today
                ]);

                // Update invoice
                $invoice->piutang_fisik = $remainingBalance;
                $invoice->status = $remainingBalance == 0 ? 'LUNAS' : 'BELUM LUNAS';
                $invoice->updated_at = $today;
                $invoice->save();

                $processedInvoices[] = [
                    'no_faktur' => $invoice->no_faktur,
                    'payment_amount' => $paymentAmount,
                    'remaining_balance' => $remainingBalance,
                    'status' => $invoice->status
                ];
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => [
                    'payment_number' => $paymentNumber,
                    'payment_date' => $today->format('Y-m-d'),
                    'total_amount' => $request->total_payment,
                    'invoice_count' => count($invoiceDetails),
                    'transfer_proof_path' => $transferProofPath,
                    'processed_invoices' => $processedInvoices
                ],
                'message' => 'Payment processed successfully'
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to process payment: ' . $e->getMessage()
            ], 500);
        }
    }

    // Method tambahan untuk melihat detail pembayaran
    // public function getPaymentDetail($paymentNumber)
    // {
    //     try {
    //         $payment = PembayaranPiutang::where('no_bayar', $paymentNumber)->first();

    //         if (!$payment) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Payment not found'
    //             ], 404);
    //         }

    //         $details = DB::table('t_accounting_pembayaran_piutang_detail as pd')
    //             ->join('t_crm_active_bills as ab', 'pd.active_bill_id', '=', 'ab.id')
    //             ->where('pd.no_bayar', $paymentNumber)
    //             ->select([
    //                 'pd.*',
    //                 'ab.nama_pelanggan',
    //                 'ab.total as total_faktur',
    //                 'ab.duedate'
    //             ])
    //             ->get();

    //         return response()->json([
    //             'success' => true,
    //             'data' => [
    //                 'payment' => $payment,
    //                 'details' => $details
    //             ]
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to get payment details: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * Get payment history for a customer
     */
    public function getPaymentHistory($kode_pelanggan)
    {
        try {
            $user = Auth::user();

            $payments = DB::table('t_accounting_pembayaran_piutang as p')
                ->join('t_crm_active_bills as ab', 'p.no_penjualan', '=', 'ab.no_faktur')
                ->where('ab.user_id', $user->id)
                ->where('ab.kode_pelanggan', $kode_pelanggan)
                ->select(
                    'p.no_bayar',
                    'p.tgl_bayar',
                    'p.no_penjualan as no_faktur',
                    'p.total',
                    'p.jenis_pembayaran',
                    'p.create_date'
                )
                ->orderBy('p.create_date', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $payments,
                'message' => 'Payment history retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve payment history: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get payment details
     */
    public function getPaymentDetail($no_bayar)
    {
        try {
            $user = Auth::user();

            $payment = DB::table('t_accounting_pembayaran_piutang as p')
                ->join('t_crm_active_bills as ab', 'p.no_penjualan', '=', 'ab.no_faktur')
                ->where('ab.user_id', $user->id)
                ->where('p.no_bayar', $no_bayar)
                ->select(
                    'p.*',
                    'ab.kode_pelanggan',
                    'ab.nama_pelanggan'
                )
                ->first();

            if (!$payment) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment not found or not authorized'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $payment,
                'message' => 'Payment details retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve payment details: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get payment summary for a customer
     */
    public function getCustomerPaymentSummary($kode_pelanggan)
    {
        try {
            $user = Auth::user();

            // Get customer information
            $customer = DB::table('t_crm_active_bills')
                ->where('user_id', $user->id)
                ->where('kode_pelanggan', $kode_pelanggan)
                ->select('kode_pelanggan', 'nama_pelanggan')
                ->first();

            if (!$customer) {
                return response()->json([
                    'success' => false,
                    'message' => 'Customer not found'
                ], 404);
            }

            // Get invoice summary
            $invoiceSummary = DB::table('t_crm_active_bills')
                ->where('user_id', $user->id)
                ->where('kode_pelanggan', $kode_pelanggan)
                ->select(
                    DB::raw('COUNT(no_faktur) as total_invoices'),
                    DB::raw('SUM(total) as total_amount'),
                    DB::raw('SUM(piutang_fisik) as total_outstanding')
                )
                ->first();

            // Get payment summary
            $paymentSummary = DB::table('t_accounting_pembayaran_piutang as p')
                ->join('t_crm_active_bills as ab', 'p.no_penjualan', '=', 'ab.no_faktur')
                ->where('ab.user_id', $user->id)
                ->where('ab.kode_pelanggan', $kode_pelanggan)
                ->select(
                    DB::raw('COUNT(DISTINCT p.no_bayar) as total_payments'),
                    DB::raw('SUM(p.total) as total_paid')
                )
                ->first();

            $result = [
                'customer' => $customer,
                'invoice_summary' => $invoiceSummary,
                'payment_summary' => $paymentSummary
            ];

            return response()->json([
                'success' => true,
                'data' => $result,
                'message' => 'Customer payment summary retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve customer payment summary: ' . $e->getMessage()
            ], 500);
        }
    }
}
