<?php

namespace App\Http\Controllers\Admin\Accounting\AccountPayable;

use App\Http\Controllers\Controller;
use App\Models\Akunting\DebtPayments;
use App\Models\Master\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\Facades\DataTables;

class ListPembayaranHutangController extends Controller
{
    /**
     * Display a listing of the debt payments.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('daftar hutang.payment'), 403);

        if ($request->ajax()) {
            $query = DebtPayments::with(['debt', 'debt.purchase', 'debt.purchase.supplier', 'chartOfAccount', 'user'])
                ->select([
                    't_accounting_debt_payments.id',
                    't_accounting_debt_payments.debt_id',
                    't_accounting_debt_payments.user_id',
                    't_accounting_debt_payments.coa_id',
                    't_accounting_debt_payments.payment_code',
                    't_accounting_debt_payments.payment_date',
                    't_accounting_debt_payments.amount',
                    't_accounting_debt_payments.admin_fee',
                    't_accounting_debt_payments.payment_method',
                    't_accounting_debt_payments.reference_no',
                    't_accounting_debt_payments.notes',
                    't_accounting_debt_payments.created_at',
                    't_accounting_debt_payments.updated_at',
                ]);

            // Filter by payment method if provided
            if ($request->filled('payment_method')) {
                $query->where('payment_method', $request->payment_method);
            }

            // Filter by supplier if provided
            if ($request->filled('supplier_id')) {
                $query->whereHas('debt.purchase', function ($q) use ($request) {
                    $q->where('supplier_id', $request->supplier_id);
                });
            }

            // Filter by date range if provided
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('payment_date', [
                    Carbon::parse($request->start_date)->startOfDay(),
                    Carbon::parse($request->end_date)->endOfDay()
                ]);
            }

            // Calculate total payment amount
            $total_payment = $query->sum('amount');
            $total_admin_fee = $query->sum('admin_fee');

            $debtPayments = $query->get()
                ->map(function ($item) {
                    $item->amount_formatted = 'Rp ' . number_format($item->amount, 0, ',', '.');
                    $item->admin_fee_formatted = 'Rp ' . number_format($item->admin_fee, 0, ',', '.');
                    $item->total_payment = $item->amount + $item->admin_fee;
                    $item->total_payment_formatted = 'Rp ' . number_format($item->total_payment, 0, ',', '.');
                    $item->payment_date_formatted = Carbon::parse($item->payment_date)->format('d-m-Y');
                    
                    // Get debt info
                    $item->debt_amount = $item->debt ? $item->debt->amount : 0;
                    $item->debt_amount_formatted = 'Rp ' . number_format($item->debt_amount, 0, ',', '.');
                    $item->debt_status = $item->debt ? $item->debt->status : '-';
                    
                    // Get purchase info if available
                    $item->purchase_code = $item->debt && $item->debt->purchase ? $item->debt->purchase->reference : '-';
                    $item->supplier_name = $item->debt && $item->debt->purchase && $item->debt->purchase->supplier ? 
                        $item->debt->purchase->supplier->nama : 
                        ($item->debt ? $item->debt->vendor : '-');
                    
                    // User info
                    $item->user_name = $item->user ? $item->user->name : '-';
                    
                    // COA info
                    $item->coa_name = $item->coa ? $item->coa->name : '-';
                    
                    // Payment method in Indonesian
                    switch ($item->payment_method) {
                        case 'cash':
                            $item->payment_method_label = 'Tunai';
                            break;
                        case 'transfer':
                            $item->payment_method_label = 'Transfer';
                            break;
                        case 'check':
                            $item->payment_method_label = 'Cek';
                            break;
                        default:
                            $item->payment_method_label = $item->payment_method;
                    }

                    return $item;
                });

            return DataTables::of($debtPayments)
                ->addColumn('action', function ($payment) {
                    $actionBtn = '<div class="d-inline-flex">';
                    
                    // Detail button
                    if (Auth::check() && Auth::user()->can('daftar hutang.payment')) {
                        $actionBtn .= '<a href="' . route('debt-payments.show', $payment->id) . '" class="btn btn-info btn-sm me-2">';
                        $actionBtn .= '<i class="bi bi-eye-fill"></i> Detail</a>';
                    }
                    
                    $actionBtn .= '</div>';
                    return $actionBtn;
                })
                ->editColumn('payment_method', function ($payment) {
                    switch ($payment->payment_method) {
                        case 'cash':
                            return '<span class="badge badge-light-success">Tunai</span>';
                        case 'transfer':
                            return '<span class="badge badge-light-primary">Transfer</span>';
                        case 'check':
                            return '<span class="badge badge-light-warning">Cek</span>';
                        default:
                            return '<span class="badge badge-light-secondary">' . $payment->payment_method . '</span>';
                    }
                })
                ->editColumn('debt_status', function ($payment) {
                    if ($payment->debt_status == 'unpaid') {
                        return '<span class="badge badge-light-danger">Belum Dibayar</span>';
                    } else if ($payment->debt_status == 'partial') {
                        return '<span class="badge badge-light-warning">Sebagian</span>';
                    } else {
                        return '<span class="badge badge-light-success">Lunas</span>';
                    }
                })
                ->with([
                    'total_payment' => 'Rp ' . number_format($total_payment, 0, ',', '.'),
                    'total_admin_fee' => 'Rp ' . number_format($total_admin_fee, 0, ',', '.'),
                    'total_overall' => 'Rp ' . number_format($total_payment + $total_admin_fee, 0, ',', '.')
                ])
                ->rawColumns(['action', 'payment_method', 'debt_status'])
                ->make(true);
        }

        // Get suppliers for filter dropdown
        $suppliers = Supplier::orderBy('nama')->get();

        // Get payment methods for filter dropdown
        $paymentMethods = [
            'cash' => 'Tunai',
            'transfer' => 'Transfer',
            'check' => 'Cek'
        ];

        return view('admin.accounting.debtPayments.list', compact('suppliers', 'paymentMethods'));
    }
}
