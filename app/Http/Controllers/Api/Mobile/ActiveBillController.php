<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Crm\ActiveBills;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ActiveBillController extends Controller
{
    public function index(Request $request)
    {
        try {
            $user = Auth::user();

            $query = ActiveBills::where('user_id', $user->id);

            // Filter by kode_pelanggan if provided
            if ($request->has('kode_pelanggan')) {
                $query->where('kode_pelanggan', 'like', '%' . $request->kode_pelanggan . '%');
            }

            // Filter by nama_pelanggan if provided
            if ($request->has('nama_pelanggan')) {
                $query->where('nama_pelanggan', 'like', '%' . $request->nama_pelanggan . '%');
            }

            $bills = $query->get();

            return response()->json([
                'success' => true,
                'data' => $bills,
                'message' => 'CRM active bills retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve CRM active bills: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $user = Auth::user();

            $bill = ActiveBills::where('user_id', $user->id)
                ->where('id', $id)
                ->first();

            if (!$bill) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bill not found or not authorized'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $bill,
                'message' => 'CRM active bill retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve CRM active bill: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all invoices for a specific customer
     */

    public function getCustomerInvoices($kode_pelanggan)
    {
        try {
            $user = Auth::user();

            // Get the base invoices data
            $invoices = ActiveBills::where('user_id', $user->id)
                ->where('kode_pelanggan', $kode_pelanggan)
                ->get();

            if ($invoices->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No invoices found for this customer'
                ], 404);
            }

            // Get customer details including discount information
            $customer = DB::table('m_customer')
                ->where('idcust', $kode_pelanggan)
                ->select(
                    'idcust as kode_pelanggan',
                    'nama as nama_pelanggan',
                    'd_putus',
                    'd_retunable',
                    'd_konsinyasi',
                    'd_counter',
                    'd_cns'
                )
                ->first();

            if (!$customer) {
                // Fallback to getting customer info from invoice if not found in m_customer
                $customer = [
                    'kode_pelanggan' => $invoices->first()->kode_pelanggan,
                    'nama_pelanggan' => $invoices->first()->nama_pelanggan,
                    'd_putus' => null,
                    'd_retunable' => null,
                    'd_konsinyasi' => null,
                    'd_counter' => null,
                    'd_cns' => null
                ];
            }

            // Process each invoice to check for payments and add discount info
            foreach ($invoices as $invoice) {
                // Find payments for this invoice
                $payments = DB::table('t_accounting_pembayaran_piutang')
                    ->where('no_penjualan', $invoice->no_faktur)
                    ->get();

                // Calculate total payments
                $totalPayments = $payments->sum('total');

                // Update piutang_fisik based on payments
                $invoice->original_piutang = $invoice->piutang_fisik; // Store original value
                $invoice->piutang_fisik = max(0, $invoice->piutang_fisik - $totalPayments);

                // Add discount information based on jenis_transaksi
                switch (strtoupper($invoice->jenis_transaksi)) {
                    case 'PUTUS':
                        $invoice->discount = $customer->d_putus;
                        $invoice->discount_type = 'PUTUS';
                        break;
                    case 'RETUNABLE':
                        $invoice->discount = $customer->d_retunable;
                        $invoice->discount_type = 'RETUNABLE';
                        break;
                    case 'KONSINYASI':
                        $invoice->discount = $customer->d_konsinyasi;
                        $invoice->discount_type = 'KONSINYASI';
                        break;
                    case 'COUNTER':
                        $invoice->discount = $customer->d_counter;
                        $invoice->discount_type = 'COUNTER';
                        break;
                    case 'COUNTER NON SPG':
                        $invoice->discount = $customer->d_cns;
                        $invoice->discount_type = 'COUNTER NON SPG';
                        break;
                    default:
                        $invoice->discount = 0;
                        $invoice->discount_type = 'NONE';
                }

                // Update status based on payments and current status
                if ($payments->count() > 0 && strtolower($invoice->status) !== 'lunas') {
                    // If there are payments and the invoice is not marked as paid
                    $invoice->status = 'Belum Verifikasi Admin';
                    $invoice->has_unverified_payment = true; // Additional flag for frontend
                } elseif (strtolower($invoice->status) == 'lunas') {
                    $invoice->status = 'Lunas';
                    $invoice->has_unverified_payment = false;
                } else {
                    $invoice->has_unverified_payment = false;
                }

                // Add payment information to invoice
                $invoice->payments = $payments;
                $invoice->total_payments = $totalPayments;
            }

            return response()->json([
                'success' => true,
                'customer' => $customer,
                'invoices' => $invoices,
                'message' => 'Customer invoices retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve customer invoices: ' . $e->getMessage()
            ], 500);
        }
    }

    // public function getCustomerInvoices($kode_pelanggan)
    // {
    //     try {
    //         $user = Auth::user();
    //         // Get the base invoices data
    //         $invoices = ActiveBills::where('user_id', $user->id)
    //             ->where('kode_pelanggan', $kode_pelanggan)
    //             ->get();
    //         if ($invoices->isEmpty()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'No invoices found for this customer'
    //             ], 404);
    //         }
    //         // Get customer details from the first invoice
    //         $customer = [
    //             'kode_pelanggan' => $invoices->first()->kode_pelanggan,
    //             'nama_pelanggan' => $invoices->first()->nama_pelanggan,
    //         ];

    //         // Process each invoice to check for payments
    //         foreach ($invoices as $invoice) {
    //             // Find payments for this invoice
    //             $payments = DB::table('t_accounting_pembayaran_piutang')
    //                 ->where('no_penjualan', $invoice->no_faktur)
    //                 ->get();

    //             // Calculate total payments
    //             $totalPayments = $payments->sum('total');

    //             // Update piutang_fisik based on payments
    //             $invoice->original_piutang = $invoice->piutang_fisik; // Store original value
    //             $invoice->piutang_fisik = max(0, $invoice->piutang_fisik - $totalPayments);

    //             // Update status based on payments and current status
    //             //  if ($invoice->piutang_fisik == 0) {
    //             //      $invoice->status = 'Lunas';
    //             //      $invoice->has_unverified_payment = false;
    //             //  } elseif ($payments->count() > 0 && strtolower($invoice->status) !== 'lunas') {
    //             //      // If there are payments and the invoice is not marked as paid
    //             //      $invoice->status = 'Belum Verifikasi Admin';
    //             //      $invoice->has_unverified_payment = true; // Additional flag for frontend
    //             //  }
    //             if ($payments->count() > 0 && strtolower($invoice->status) !== 'lunas') {
    //                 // If there are payments and the invoice is not marked as paid
    //                 $invoice->status = 'Belum Verifikasi Admin';
    //                 $invoice->has_unverified_payment = true; // Additional flag for frontend
    //             } elseif (strtolower($invoice->status) == 'lunas') {
    //                 $invoice->status = 'Lunas';
    //             }

    //             // Add payment information to invoice
    //             $invoice->payments = $payments;
    //             $invoice->total_payments = $totalPayments;
    //         }

    //         return response()->json([
    //             'success' => true,
    //             'customer' => $customer,
    //             'invoices' => $invoices,
    //             'message' => 'Customer invoices retrieved successfully'
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to retrieve customer invoices: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * Get invoice details by invoice number
     */
    public function getInvoiceDetails($no_faktur)
    {
        try {
            $user = Auth::user();

            $invoice = ActiveBills::where('user_id', $user->id)
                ->where('no_faktur', $no_faktur)
                ->first();

            if (!$invoice) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invoice not found or not authorized'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $invoice,
                'message' => 'Invoice details retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve invoice details: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getCustomers(Request $request)
    {
        try {
            $user = Auth::user();
            $query = ActiveBills::where('user_id', $user->id)
                ->select('kode_pelanggan', 'nama_pelanggan', 'jenis_transaksi')
                ->distinct();

            // Filter by customer code if provided
            if ($request->has('kode_pelanggan')) {
                $query->where('kode_pelanggan', 'like', '%' . $request->kode_pelanggan . '%');
            }

            // Filter by customer name if provided
            if ($request->has('nama_pelanggan')) {
                $query->where('nama_pelanggan', 'like', '%' . $request->nama_pelanggan . '%');
            }

            // Filter by jenis_transaksi if provided
            if ($request->has('jenis_transaksi')) {
                $query->where('jenis_transaksi', $request->jenis_transaksi);
            }

            $customers = $query->get();
            return response()->json([
                'success' => true,
                'data' => $customers,
                'message' => 'Customer list retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve customers: ' . $e->getMessage()
            ], 500);
        }
    }

    public function searchCustomers(Request $request)
    {
        try {
            $user = Auth::user();
            $query = DB::table('t_crm_active_bills')
                ->where('user_id', $user->id)
                ->select(
                    'kode_pelanggan',
                    'nama_pelanggan',
                    'jenis_transaksi', // Tambahkan jenis_transaksi ke select
                    DB::raw('COUNT(no_faktur) as total_invoices'),
                    DB::raw('SUM(piutang_fisik) as total_piutang')
                )
                ->groupBy('kode_pelanggan', 'nama_pelanggan', 'jenis_transaksi'); // Tambahkan jenis_transaksi ke group by

            // Filter by customer code if provided
            if ($request->has('kode_pelanggan')) {
                $query->where('kode_pelanggan', 'like', '%' . $request->kode_pelanggan . '%');
            }

            // Filter by customer name if provided
            if ($request->has('nama_pelanggan')) {
                $query->where('nama_pelanggan', 'like', '%' . $request->nama_pelanggan . '%');
            }

            // Filter by jenis_transaksi if provided
            if ($request->has('jenis_transaksi')) {
                $query->where('jenis_transaksi', $request->jenis_transaksi);
            }

            $customers = $query->get();
            return response()->json([
                'success' => true,
                'data' => $customers,
                'message' => 'Customer list with invoice summary retrieved successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to search customers: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get unique customers (no duplicate kode_pelanggan)
     */
    // public function getCustomers(Request $request)
    // {
    //     try {
    //         $user = Auth::user();

    //         $query = ActiveBills::where('user_id', $user->id)
    //             ->select('kode_pelanggan', 'nama_pelanggan')
    //             ->distinct();

    //         // Filter by customer code if provided
    //         if ($request->has('kode_pelanggan')) {
    //             $query->where('kode_pelanggan', 'like', '%' . $request->kode_pelanggan . '%');
    //         }

    //         // Filter by customer name if provided
    //         if ($request->has('nama_pelanggan')) {
    //             $query->where('nama_pelanggan', 'like', '%' . $request->nama_pelanggan . '%');
    //         }

    //         $customers = $query->get();

    //         return response()->json([
    //             'success' => true,
    //             'data' => $customers,
    //             'message' => 'Customer list retrieved successfully'
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to retrieve customers: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * Search customers with invoice summary
     */
    // public function searchCustomers(Request $request)
    // {
    //     try {
    //         $user = Auth::user();

    //         $query = DB::table('t_crm_active_bills')
    //             ->where('user_id', $user->id)
    //             ->select(
    //                 'kode_pelanggan',
    //                 'nama_pelanggan',
    //                 DB::raw('COUNT(no_faktur) as total_invoices'),
    //                 DB::raw('SUM(piutang_fisik) as total_piutang')
    //             )
    //             ->groupBy('kode_pelanggan', 'nama_pelanggan');

    //         // Filter by customer code if provided
    //         if ($request->has('kode_pelanggan')) {
    //             $query->where('kode_pelanggan', 'like', '%' . $request->kode_pelanggan . '%');
    //         }

    //         // Filter by customer name if provided
    //         if ($request->has('nama_pelanggan')) {
    //             $query->where('nama_pelanggan', 'like', '%' . $request->nama_pelanggan . '%');
    //         }

    //         $customers = $query->get();

    //         return response()->json([
    //             'success' => true,
    //             'data' => $customers,
    //             'message' => 'Customer list with invoice summary retrieved successfully'
    //         ], 200);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to search customers: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }
}
