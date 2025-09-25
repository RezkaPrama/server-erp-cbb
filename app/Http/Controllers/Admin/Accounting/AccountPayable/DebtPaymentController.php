<?php

namespace App\Http\Controllers\Admin\Accounting\AccountPayable;

use App\Http\Controllers\Controller;
use App\Models\Akunting\ChartOfAccount;
use App\Models\Akunting\CoaCategory;
use App\Models\Akunting\DebtPayments;
use App\Models\Akunting\Journal;
use App\Models\Akunting\JournalDetail;
use App\Models\Master\Supplier;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Modules\Purchase\Entities\Debt;
use Yajra\DataTables\Facades\DataTables;

class DebtPaymentController extends Controller
{

    /**
     * Display a listing of the debts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
        abort_if(Gate::denies('daftar hutang.index'), 403);

        if ($request->ajax()) {
            $query = Debt::with(['purchase', 'purchase.supplier', 'payments'])
                ->select([
                    't_accounting_debts.id',
                    't_accounting_debts.purchase_id',
                    't_accounting_debts.amount',
                    't_accounting_debts.due_date',
                    't_accounting_debts.status',
                    't_accounting_debts.coa_id',
                    't_accounting_debts.vendor',
                    't_accounting_debts.desc',
                    't_accounting_debts.created_at',
                    't_accounting_debts.updated_at',
                    't_accounting_debts.created_by',
                    't_accounting_debts.updated_by',
                    't_accounting_debts.paid_amount',
                    't_accounting_debts.remaining_amount',
                ]);

            // Filter by status if provided
            if ($request->filled('status')) {
                $query->where('t_accounting_debts.status', $request->status);
            }

            // Filter by supplier if provided
            if ($request->filled('supplier_id')) {
                $query->whereHas('purchase', function ($q) use ($request) {
                    $q->where('supplier_id', $request->supplier_id);
                });
            }

            // Filter by date range if provided
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('t_accounting_debts.due_date', [
                    Carbon::parse($request->start_date)->startOfDay(),
                    Carbon::parse($request->end_date)->endOfDay()
                ]);
            }

            $debts = $query->get()
                ->map(function ($item) {
                    // Calculate total payments from debt_payments table
                    $totalPaid = $item->payments ? $item->payments->sum('amount') : 0;

                    // Calculate remaining amount
                    $remainingAmount = $item->amount - $totalPaid;

                    // Update the item with calculated values
                    $item->total_paid = $totalPaid;
                    $item->remaining_amount_calculated = max(0, $remainingAmount); // Ensure not negative

                    // Calculate aging (days from creation to due date)
                    $dueDate = Carbon::parse($item->due_date);
                    $today = Carbon::now();
                    $aging = $today->diffInDays($dueDate, false); // negative means overdue

                    // Format amounts
                    $item->amount_formatted = 'Rp ' . number_format($item->amount, 0, ',', '.');
                    $item->total_paid_formatted = 'Rp ' . number_format($totalPaid, 0, ',', '.');
                    $item->remaining_amount_formatted = 'Rp ' . number_format($item->remaining_amount_calculated, 0, ',', '.');

                    $item->due_date_formatted = Carbon::parse($item->due_date)->format('d-m-Y');
                    $item->aging_days = $aging;

                    // Calculate overdue amount based on remaining amount
                    $item->overdue_amount = $aging < 0 ? $item->remaining_amount_calculated : 0;
                    $item->overdue_amount_formatted = $item->overdue_amount > 0 ? 'Rp ' . number_format($item->overdue_amount, 0, ',', '.') : '-';

                    $item->purchase_code = $item->purchase ? $item->purchase->reference : '-';
                    $item->purchase_date = $item->purchase ? Carbon::parse($item->purchase->order_date)->format('d-m-Y') : '-';
                    $item->supplier_name = $item->purchase && $item->purchase->supplier ? $item->purchase->supplier->nama : '-';
                    $item->payment_term = $item->purchase ? $item->purchase->top : '-';
                    $item->coa_name = $item->coa ? $item->coa->name : '-';
                    $item->vendor = $item->vendor ?? '-';
                    $item->desc = $item->desc ?? '-';

                    // Add creator name
                    $item->creator_name = $item->creator ? $item->creator->username : '-';
                    $item->created_at_formatted = Carbon::parse($item->created_at)->format('d-m-Y H:i');

                    return $item;
                });

            // Calculate total remaining debt (based on remaining amounts)
            $total_remaining_debt = $debts->sum('remaining_amount_calculated');

            // Calculate total original debt
            $total_original_debt = $debts->sum('amount');

            // Calculate total paid
            $total_paid_amount = $debts->sum('total_paid');

            // Calculate average aging based on remaining debts only (exclude fully paid debts)
            $unpaidDebts = $debts->filter(function ($debt) {
                return $debt->remaining_amount_calculated > 0;
            });

            $average_aging = $unpaidDebts->count() > 0 ? $unpaidDebts->sum('aging_days') / $unpaidDebts->count() : 0;
            $average_aging = round($average_aging, 1);

            return DataTables::of($debts)
                ->addIndexColumn()
                ->addColumn('action', function ($debt) {
                    $actionBtn = '<div class="d-inline-flex">';

                    // Tombol Show/Detail - Only show if there's remaining amount
                    if ($debt->remaining_amount_calculated > 0) {
                        if (Auth::check() && Auth::user()->can('daftar hutang.payment')) {
                            $actionBtn .= '<a href="' . route('debt-payments.payment', $debt->id) . '" class="btn btn-info btn-sm me-2">';
                            $actionBtn .= '<i class="bi bi-credit-card-fill"></i> Bayar</a>';
                        } else {
                            $actionBtn .= '<a href="' . route('debt-payments.payment', $debt->id) . '" class="btn btn-info btn-sm me-2 disabled">';
                            $actionBtn .= '<i class="bi bi-credit-card-fill"></i> Bayar</a>';
                        }
                    } else {
                        $actionBtn .= '<span class="btn btn-success btn-sm me-2 disabled">';
                        $actionBtn .= '<i class="bi bi-check-circle-fill"></i> Lunas</span>';
                    }

                    $actionBtn .= '</div>';
                    return $actionBtn;
                })
                ->editColumn('status', function ($debt) {
                    if ($debt->remaining_amount_calculated <= 0) {
                        return '<span class="badge badge-light-success">Lunas</span>';
                    } else if ($debt->total_paid > 0) {
                        return '<span class="badge badge-light-warning">Sebagian</span>';
                    } else {
                        return '<span class="badge badge-light-danger">Belum Dibayar</span>';
                    }
                })
                ->addColumn('priority', function ($debt) {
                    // Only calculate priority for unpaid debts
                    if ($debt->remaining_amount_calculated <= 0) {
                        return '<span class="badge badge-light-success">Lunas</span>';
                    }

                    $aging = $debt->aging_days;
                    if ($aging < -30) {
                        return '<span class="badge badge-light-danger">P1</span>';
                    } else if ($aging < 0) {
                        return '<span class="badge badge-light-warning">P2</span>';
                    } else {
                        return '<span class="badge badge-light-primary">P3</span>';
                    }
                })
                ->addColumn('created_info', function ($debt) {
                    return '<div class="d-flex flex-column">
                    <span class="text-gray-800 fw-bold">' . $debt->creator_name . '</span>
                    <span class="text-muted fs-7">' . $debt->created_at_formatted . '</span>
                </div>';
                })
                // Add new column for purchase_code with link
                ->editColumn('purchase_code', function ($debt) {
                    if ($debt->purchase_code != '-') {
                        return '<a href="' . route('payment-history', $debt->id) . '" class="text-primary fw-bold text-decoration-underline" title="Lihat Riwayat Pembayaran">' . $debt->purchase_code . '</a>';
                    }
                    return $debt->purchase_code;
                })
                // Add payment status column to show paid vs remaining
                ->addColumn('payment_status', function ($debt) {
                    $html = '<div class="d-flex flex-column">';

                    if ($debt->total_paid > 0) {
                        $html .= '<small class="text-success">Dibayar: ' . $debt->total_paid_formatted . '</small>';
                    }

                    if ($debt->remaining_amount_calculated > 0) {
                        $html .= '<small class="text-danger">Sisa: ' . $debt->remaining_amount_formatted . '</small>';
                    }

                    $html .= '</div>';
                    return $html;
                })
                ->with([
                    'total_original_debt' => 'Rp ' . number_format($total_original_debt, 0, ',', '.'),
                    'total_remaining_debt' => 'Rp ' . number_format($total_remaining_debt, 0, ',', '.'),
                    'total_paid_amount' => 'Rp ' . number_format($total_paid_amount, 0, ',', '.'),
                    'average_aging' => $average_aging
                ])
                ->rawColumns(['action', 'status', 'priority', 'created_info', 'purchase_code', 'payment_status'])
                ->make(true);
        }

        // Get suppliers for filter dropdown
        $suppliers = Supplier::orderBy('nama')->get();

        // Get COA categories for accounting dropdown
        $coaCategories = CoaCategory::orderBy('name')->get();

        $availableColumns = [
            'coa_name' => 'Nama Akun',
            'desc' => 'Deskripsi',
            'purchase_code' => 'Referensi',
            'supplier_name' => 'Vendor',
            'purchase_date' => 'Tanggal',
            'remaining_amount_formatted' => 'Hutang',
            'amount_formatted' => 'Total Hutang',
            'payment_term' => 'TOP',
            'due_date_formatted' => 'Due Date',
            'aging_days' => 'Aging (Hari)',
            'overdue_amount_formatted' => 'Hutang Jatuh Tempo',
            'status' => 'Status',
            'priority' => 'Priority',
            'created_info' => 'Created by',
            'updated_by' => 'Updated by'
        ];

        return view('admin.accounting.debtPayments.index', compact('suppliers', 'coaCategories', 'availableColumns'));
    }

    // public function index(Request $request)
    // {
    //     abort_if(Gate::denies('daftar hutang.index'), 403);

    //     if ($request->ajax()) {
    //         $query = Debt::with(['purchase', 'purchase.supplier', 'payments'])
    //             ->select([
    //                 't_accounting_debts.id',
    //                 't_accounting_debts.purchase_id',
    //                 't_accounting_debts.amount',
    //                 't_accounting_debts.due_date',
    //                 't_accounting_debts.status',
    //                 't_accounting_debts.coa_id',
    //                 't_accounting_debts.vendor',
    //                 't_accounting_debts.desc',
    //                 't_accounting_debts.created_at',
    //                 't_accounting_debts.updated_at',
    //                 't_accounting_debts.created_by',
    //                 't_accounting_debts.updated_by',
    //                 't_accounting_debts.paid_amount',
    //                 't_accounting_debts.remaining_amount',
    //             ]);

    //         // Filter by status if provided
    //         if ($request->filled('status')) {
    //             $query->where('t_accounting_debts.status', $request->status);
    //         }

    //         // Filter by supplier if provided
    //         if ($request->filled('supplier_id')) {
    //             $query->whereHas('purchase', function ($q) use ($request) {
    //                 $q->where('supplier_id', $request->supplier_id);
    //             });
    //         }

    //         // Filter by date range if provided
    //         if ($request->filled('start_date') && $request->filled('end_date')) {
    //             $query->whereBetween('t_accounting_debts.due_date', [
    //                 Carbon::parse($request->start_date)->startOfDay(),
    //                 Carbon::parse($request->end_date)->endOfDay()
    //             ]);
    //         }

    //         $debts = $query->get()
    //             ->map(function ($item) {
    //                 // Calculate total payments from debt_payments table
    //                 $totalPaid = $item->payments ? $item->payments->sum('amount') : 0;

    //                 // Calculate remaining amount
    //                 $remainingAmount = $item->amount - $totalPaid;

    //                 // Update the item with calculated values
    //                 $item->total_paid = $totalPaid;
    //                 $item->remaining_amount_calculated = max(0, $remainingAmount); // Ensure not negative

    //                 // Calculate aging (days from creation to due date)
    //                 $dueDate = Carbon::parse($item->due_date);
    //                 $today = Carbon::now();
    //                 $aging = $today->diffInDays($dueDate, false); // negative means overdue

    //                 // Format amounts
    //                 $item->amount_formatted = 'Rp ' . number_format($item->amount, 0, ',', '.');
    //                 $item->total_paid_formatted = 'Rp ' . number_format($totalPaid, 0, ',', '.');
    //                 $item->remaining_amount_formatted = 'Rp ' . number_format($item->remaining_amount_calculated, 0, ',', '.');

    //                 $item->due_date_formatted = Carbon::parse($item->due_date)->format('d-m-Y');
    //                 $item->aging_days = $aging;

    //                 // Calculate overdue amount based on remaining amount
    //                 $item->overdue_amount = $aging < 0 ? $item->remaining_amount_calculated : 0;
    //                 $item->overdue_amount_formatted = $item->overdue_amount > 0 ? 'Rp ' . number_format($item->overdue_amount, 0, ',', '.') : '-';

    //                 $item->purchase_code = $item->purchase ? $item->purchase->reference : '-';
    //                 $item->purchase_date = $item->purchase ? Carbon::parse($item->purchase->order_date)->format('d-m-Y') : '-';
    //                 $item->supplier_name = $item->purchase && $item->purchase->supplier ? $item->purchase->supplier->nama : '-';
    //                 $item->payment_term = $item->purchase ? $item->purchase->top : '-';
    //                 $item->coa_name = $item->coa ? $item->coa->name : '-';
    //                 $item->vendor = $item->vendor ?? '-';
    //                 $item->desc = $item->desc ?? '-';

    //                 // Add creator name
    //                 $item->creator_name = $item->creator ? $item->creator->name : '-';
    //                 $item->created_at_formatted = Carbon::parse($item->created_at)->format('d-m-Y H:i');

    //                 return $item;
    //             });

    //         // Calculate total remaining debt (based on remaining amounts)
    //         $total_remaining_debt = $debts->sum('remaining_amount_calculated');

    //         // Calculate total original debt
    //         $total_original_debt = $debts->sum('amount');

    //         // Calculate total paid
    //         $total_paid_amount = $debts->sum('total_paid');

    //         // Calculate average aging based on remaining debts only (exclude fully paid debts)
    //         $unpaidDebts = $debts->filter(function ($debt) {
    //             return $debt->remaining_amount_calculated > 0;
    //         });

    //         $average_aging = $unpaidDebts->count() > 0 ? $unpaidDebts->sum('aging_days') / $unpaidDebts->count() : 0;
    //         $average_aging = round($average_aging, 1);

    //         return DataTables::of($debts)
    //             ->addColumn('action', function ($debt) {
    //                 $actionBtn = '<div class="d-inline-flex">';

    //                 // Tombol Show/Detail - Only show if there's remaining amount
    //                 if ($debt->remaining_amount_calculated > 0) {
    //                     if (Auth::check() && Auth::user()->can('daftar hutang.payment')) {
    //                         $actionBtn .= '<a href="' . route('debt-payments.payment', $debt->id) . '" class="btn btn-info btn-sm me-2">';
    //                         $actionBtn .= '<i class="bi bi-credit-card-fill"></i> Bayar</a>';
    //                     } else {
    //                         $actionBtn .= '<a href="' . route('debt-payments.payment', $debt->id) . '" class="btn btn-info btn-sm me-2 disabled">';
    //                         $actionBtn .= '<i class="bi bi-credit-card-fill"></i> Bayar</a>';
    //                     }
    //                 } else {
    //                     $actionBtn .= '<span class="btn btn-success btn-sm me-2 disabled">';
    //                     $actionBtn .= '<i class="bi bi-check-circle-fill"></i> Lunas</span>';
    //                 }

    //                 $actionBtn .= '</div>';
    //                 return $actionBtn;
    //             })
    //             ->editColumn('status', function ($debt) {
    //                 if ($debt->remaining_amount_calculated <= 0) {
    //                     return '<span class="badge badge-light-success">Lunas</span>';
    //                 } else if ($debt->total_paid > 0) {
    //                     return '<span class="badge badge-light-warning">Sebagian</span>';
    //                 } else {
    //                     return '<span class="badge badge-light-danger">Belum Dibayar</span>';
    //                 }
    //             })
    //             ->addColumn('priority', function ($debt) {
    //                 // Only calculate priority for unpaid debts
    //                 if ($debt->remaining_amount_calculated <= 0) {
    //                     return '<span class="badge badge-light-success">Lunas</span>';
    //                 }

    //                 $aging = $debt->aging_days;
    //                 if ($aging < -30) {
    //                     return '<span class="badge badge-light-danger">P1</span>';
    //                 } else if ($aging < 0) {
    //                     return '<span class="badge badge-light-warning">P2</span>';
    //                 } else {
    //                     return '<span class="badge badge-light-primary">P3</span>';
    //                 }
    //             })
    //             ->addColumn('created_info', function ($debt) {
    //                 return '<div class="d-flex flex-column">
    //     <span class="text-gray-800 fw-bold">' . $debt->creator_name . '</span>
    //     <span class="text-muted fs-7">' . $debt->created_at_formatted . '</span>
    // </div>';
    //             })
    //             // Add new column for purchase_code with link
    //             ->editColumn('purchase_code', function ($debt) {
    //                 if ($debt->purchase_code != '-') {
    //                     return '<a href="' . route('payment-history', $debt->id) . '" class="text-primary fw-bold text-decoration-underline" title="Lihat Riwayat Pembayaran">' . $debt->purchase_code . '</a>';
    //                 }
    //                 return $debt->purchase_code;
    //             })
    //             // Add payment status column to show paid vs remaining
    //             ->addColumn('payment_status', function ($debt) {
    //                 $html = '<div class="d-flex flex-column">';

    //                 if ($debt->total_paid > 0) {
    //                     $html .= '<small class="text-success">Dibayar: ' . $debt->total_paid_formatted . '</small>';
    //                 }

    //                 if ($debt->remaining_amount_calculated > 0) {
    //                     $html .= '<small class="text-danger">Sisa: ' . $debt->remaining_amount_formatted . '</small>';
    //                 }

    //                 $html .= '</div>';
    //                 return $html;
    //             })
    //             ->with([
    //                 'total_original_debt' => 'Rp ' . number_format($total_original_debt, 0, ',', '.'),
    //                 'total_remaining_debt' => 'Rp ' . number_format($total_remaining_debt, 0, ',', '.'),
    //                 'total_paid_amount' => 'Rp ' . number_format($total_paid_amount, 0, ',', '.'),
    //                 'average_aging' => $average_aging
    //             ])
    //             ->rawColumns(['action', 'status', 'priority', 'created_info', 'purchase_code', 'payment_status'])
    //             ->make(true);
    //     }

    //     // Get suppliers for filter dropdown
    //     $suppliers = Supplier::orderBy('nama')->get();

    //     // Get COA categories for accounting dropdown
    //     $coaCategories = CoaCategory::orderBy('name')->get();

    //     // Define available columns for selection
    //     $availableColumns = [
    //         'coa_name' => 'Nama Akun',
    //         'desc' => 'Deskripsi',
    //         'purchase_code' => 'Referensi',
    //         'supplier_name' => 'Vendor',
    //         'purchase_date' => 'Tanggal',
    //         'remaining_amount_formatted' => 'Hutang',
    //         'amount_formatted' => 'Total Hutang',
    //         'payment_term' => 'TOP',
    //         'due_date_formatted' => 'Due Date',
    //         'aging_days' => 'Aging (Hari)',
    //         'overdue_amount_formatted' => 'Hutang Jatuh Tempo',
    //         'status' => 'Status',
    //         'priority' => 'Priority',
    //         'created_info' => 'Created by',
    //         'updated_by' => 'Updated by'
    //     ];

    //     return view('admin.accounting.debtPayments.index', compact('suppliers', 'coaCategories', 'availableColumns'));
    // }

    /**
     * Get summary data for debt statistics
     */
    public function summary(Request $request)
    {
        try {
            $query = Debt::query();

            // Apply same filters as main table
            if ($request->has('status') && !empty($request->status)) {
                $query->where('status', $request->status);
            }

            if ($request->has('supplier') && !empty($request->supplier)) {
                $query->where('supplier_id', $request->supplier);
            }

            if ($request->has('start_date') && !empty($request->start_date)) {
                $query->whereDate('date', '>=', $request->start_date);
            }

            if ($request->has('end_date') && !empty($request->end_date)) {
                $query->whereDate('date', '<=', $request->end_date);
            }

            // Get summary statistics
            $summary = $query->select([
                DB::raw('COUNT(*) as total_debts'),
                DB::raw('SUM(total_amount) as total_amount'),
                DB::raw('SUM(paid_amount) as paid_amount'),
                DB::raw('SUM(total_amount - paid_amount) as remaining_amount')
            ])->first();

            // Additional statistics by status
            $statusStats = $query->select([
                'status',
                DB::raw('COUNT(*) as count'),
                DB::raw('SUM(total_amount) as amount')
            ])
                ->groupBy('status')
                ->get()
                ->keyBy('status');

            return response()->json([
                'total_debts' => $summary->total_debts ?? 0,
                'total_amount' => $summary->total_amount ?? 0,
                'paid_amount' => $summary->paid_amount ?? 0,
                'remaining_amount' => $summary->remaining_amount ?? 0,
                'status_breakdown' => [
                    'pending' => [
                        'count' => $statusStats['pending']->count ?? 0,
                        'amount' => $statusStats['pending']->amount ?? 0
                    ],
                    'partial' => [
                        'count' => $statusStats['partial']->count ?? 0,
                        'amount' => $statusStats['partial']->amount ?? 0
                    ],
                    'paid' => [
                        'count' => $statusStats['paid']->count ?? 0,
                        'amount' => $statusStats['paid']->amount ?? 0
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to load summary data',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get overdue debts summary
     */
    public function overdueDebts(Request $request)
    {
        try {
            $overdueDebts = Debt::where('due_date', '<', now())
                ->where('status', '!=', 'paid')
                ->with(['supplier'])
                ->select([
                    'id',
                    'reference_number',
                    'supplier_id',
                    'total_amount',
                    'paid_amount',
                    'due_date',
                    DB::raw('total_amount - paid_amount as remaining_amount'),
                    DB::raw('DATEDIFF(NOW(), due_date) as days_overdue')
                ])
                ->orderBy('due_date', 'asc')
                ->limit(10)
                ->get();

            $overdueTotal = Debt::where('due_date', '<', now())
                ->where('status', '!=', 'paid')
                ->sum(DB::raw('total_amount - paid_amount'));

            return response()->json([
                'overdue_debts' => $overdueDebts,
                'overdue_total' => $overdueTotal,
                'overdue_count' => $overdueDebts->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to load overdue debts',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show payment history for a specific debt
     */
    public function paymentHistory($debtId)
    {
        abort_if(Gate::denies('daftar hutang.index'), 403);

        $debt = Debt::with(['purchase', 'purchase.supplier', 'coa'])->findOrFail($debtId);

        return view('admin.accounting.debtPayments.payment-history', compact('debt'));
    }

    public function exportPdf($debtId)
    {
        $debt = Debt::with(['purchase.supplier', 'coa', 'payments.user'])->findOrFail($debtId);
        $payments = $debt->payments()->orderBy('payment_date', 'desc')->get();

        $pdf = Pdf::loadView('admin.accounting.debtPayments.pdf-template', compact('debt', 'payments'));

        $filename = 'riwayat-pembayaran-hutang-' . ($debt->purchase ? $debt->purchase->reference : $debt->id) . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Get payment history data for DataTables
     */
    public function paymentHistoryData($debtId)
    {
        abort_if(Gate::denies('daftar hutang.index'), 403);

        $payments = DB::table('t_accounting_debt_payments as dp')
            ->leftJoin('users as u', 'dp.user_id', '=', 'u.id')
            ->leftJoin('m_coa as c', 'dp.coa_id', '=', 'c.id_coa')
            ->select([
                'dp.id',
                'dp.payment_code',
                'dp.payment_date',
                'dp.amount',
                'dp.admin_fee',
                'dp.payment_method',
                'dp.reference_no',
                'dp.notes',
                'dp.created_at',
                'u.name as user_name',
                'c.name as coa_name'
            ])
            ->where('dp.debt_id', $debtId)
            ->whereNull('dp.deleted_at')
            ->orderBy('dp.payment_date', 'desc')
            ->get();

        $payments = $payments->map(function ($payment) {
            $payment->amount_formatted = 'Rp ' . number_format($payment->amount, 0, ',', '.');
            $payment->admin_fee_formatted = 'Rp ' . number_format($payment->admin_fee, 0, ',', '.');
            $payment->payment_date_formatted = Carbon::parse($payment->payment_date)->format('d-m-Y');
            $payment->created_at_formatted = Carbon::parse($payment->created_at)->format('d-m-Y H:i');

            // Format payment method
            $payment->payment_method_formatted = match ($payment->payment_method) {
                'cash' => 'Tunai',
                'transfer' => 'Transfer',
                'check' => 'Cek',
                default => $payment->payment_method
            };

            return $payment;
        });

        return DataTables::of($payments)
            ->addIndexColumn()
            ->addColumn('action', function ($payment) {
                $actionBtn = '<div class="d-inline-flex">';

                // Edit button (if user has permission)
                if (Auth::check() && Auth::user()->can('debt.payment.edit')) {
                    $actionBtn .= '<a href="' . route('debt-payments.edit-payment', $payment->id) . '" class="btn btn-sm btn-warning me-1" title="Edit Pembayaran">';
                    $actionBtn .= '<i class="bi bi-pencil-square"></i></a>';
                }

                // Delete button (if user has permission)
                if (Auth::check() && Auth::user()->can('debt.payment.delete')) {
                    $actionBtn .= '<button type="button" class="btn btn-sm btn-danger" onclick="deletePayment(' . $payment->id . ')" title="Hapus Pembayaran">';
                    $actionBtn .= '<i class="bi bi-trash"></i></button>';
                }

                $actionBtn .= '</div>';
                return $actionBtn;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function payment($id)
    {
        abort_if(Gate::denies('daftar hutang.payment'), 403);

        $debt = Debt::with(['purchase', 'purchase.supplier'])->findOrFail($id);
        $coas = ChartOfAccount::where('status', 'Aktif')->orderBy('code')->get();

        return view('admin.accounting.debtPayments.payment', compact('debt', 'coas'));
    }

    /**
     * Store a newly created payment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function processPayment(Request $request, $id)
    {
        abort_if(Gate::denies('daftar hutang.payment'), 403);

        $request->validate([
            'payment_amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|in:cash,transfer,check',
            'coa_id' => 'required|exists:m_coa,id_coa',
            'admin_fee' => 'nullable|numeric|min:0',
            'reference_no' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $debt = Debt::findOrFail($id);

        // Validate payment amount doesn't exceed remaining debt
        if ($request->payment_amount > $debt->remaining_amount) {
            return redirect()->back()->withErrors([
                'payment_amount' => 'Jumlah pembayaran tidak boleh melebihi sisa hutang.'
            ])->withInput();
        }

        DB::beginTransaction();

        try {
            // Create payment record
            $payment = new DebtPayments([
                'debt_id' => $debt->id,
                'user_id' => Auth::id(),
                'coa_id' => $request->coa_id,
                'payment_date' => $request->payment_date,
                'amount' => $request->payment_amount,
                'admin_fee' => $request->admin_fee ?? 0,
                'payment_method' => $request->payment_method,
                'reference_no' => $request->reference_no,
                'notes' => $request->notes,
            ]);

            $payment->save();

            // Update debt status
            $debt->updateStatus();

            // Create journal entry for this payment
            // $this->createJournalEntry($payment, $debt);

            DB::commit();

            return redirect()->route('daftar-hutang.index')
                ->with('success', 'Pembayaran hutang berhasil diproses');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Create journal entry for the payment.
     *
     * @param  \App\Models\DebtPayment  $payment
     * @param  \App\Models\Debt  $debt
     * @return void
     */
    private function createJournalEntry(DebtPayments $payment, Debt $debt)
    {
        // Get account payable COA ID (you might want to store this in settings)
        $accountPayableCoaId = config('accounting.account_payable_coa_id');
        $bankAdminFeeCoaId = config('accounting.bank_admin_fee_coa_id');

        // Create journal header
        $journal = new Journal();
        $journal->date = $payment->payment_date;
        $journal->description = 'Pembayaran hutang kepada ' . $debt->purchase->supplier->name;
        $journal->reference = 'DEBT-PAY-' . $payment->id;
        $journal->created_by = Auth::id();
        $journal->save();

        // Debit entry (Hutang Dagang)
        $journalDetail = new JournalDetail();
        $journalDetail->journal_id = $journal->id;
        $journalDetail->account_id = $accountPayableCoaId;
        $journalDetail->debit = $payment->amount;
        $journalDetail->credit = 0;
        $journalDetail->save();

        $totalCredit = $payment->amount;

        // If bank admin fee exists
        if ($payment->admin_fee > 0) {
            $journalDetail = new JournalDetail();
            $journalDetail->journal_id = $journal->id;
            $journalDetail->account_id = $bankAdminFeeCoaId;
            $journalDetail->debit = $payment->admin_fee;
            $journalDetail->credit = 0;
            $journalDetail->save();

            $totalCredit += $payment->admin_fee;
        }

        // Credit entry (Kas/Bank)
        $journalDetail = new JournalDetail();
        $journalDetail->journal_id = $journal->id;
        $journalDetail->account_id = $payment->coa_id;
        $journalDetail->debit = 0;
        $journalDetail->credit = $totalCredit;
        $journalDetail->save();
    }

    /**
     * Create journal entry for the payment.
     *
     * @param  \App\Models\DebtPayment  $payment
     * @param  \App\Models\Debt  $debt
     * @return void
     */
    public function show($id)
    {
        // abort_if(Gate::denies('daftar hutang.view'), 403);

        $payment = DebtPayments::with(['debt.purchase.supplier', 'user', 'chartOfAccount'])
            ->findOrFail($id);

        // Ambil data jurnal jika ada
        $journal = null;
        $journalDetails = null;

        $journalReference = 'DEBT-PAY-' . $payment->id;
        $journal = Journal::where('reference', $journalReference)->first();

        if ($journal) {
            $journalDetails = JournalDetail::with('account')
                ->where('journal_id', $journal->id)
                ->get();
        }

        return view('admin.accounting.debtPayments.show', compact('payment', 'journal', 'journalDetails'));
    }

    public function agingReport(Request $request)
    {
        abort_if(Gate::denies('daftar hutang.aging'), 403);

        $date = $request->date ?? date('Y-m-d');
        $vendorFilter = $request->vendor;

        // Dapatkan daftar vendor untuk dropdown filter
        $vendors = DB::table('t_accounting_debts as d')
            ->leftJoin('m_suppliers as s', 'd.purchase_id', '=', 's.id')
            ->select(
                DB::raw('COALESCE(d.vendor, s.nama, "Unknown") as vendor_name'),
                DB::raw('COALESCE(d.vendor, s.nama, "Unknown") as vendor_value')
            )
            ->whereNotNull('d.coa_id')
            ->where('d.status', '!=', 'paid')
            ->distinct()
            ->orderBy('vendor_name')
            ->get();

        // Dapatkan semua COA yang terhubung dengan hutang
        $coaIds = Debt::whereNotNull('coa_id')->distinct()->pluck('coa_id');
        $coas = DB::table('m_coa')->whereIn('id_coa', $coaIds)->get();

        $data = [];

        foreach ($coas as $coa) {
            $current = 0;
            $days30 = 0;
            $days60 = 0;
            $days90 = 0;
            $over90 = 0;

            // Ambil hutang dengan join ke supplier untuk mendapatkan nama supplier
            $debtsQuery = DB::table('t_accounting_debts as d')
                ->leftJoin('m_suppliers as s', 'd.purchase_id', '=', 's.id')
                ->where('d.coa_id', $coa->id_coa)
                ->where('d.status', '!=', 'paid')
                ->select('d.*', 's.nama as supplier_name');

            // Apply vendor filter if provided
            if (!empty($vendorFilter)) {
                $debtsQuery->where(function ($query) use ($vendorFilter) {
                    $query->where('d.vendor', $vendorFilter)
                        ->orWhere(function ($subQuery) use ($vendorFilter) {
                            $subQuery->whereNull('d.vendor')
                                ->where('s.nama', $vendorFilter);
                        });
                });
            }

            $debts = $debtsQuery->get();

            $vendorName = null;

            foreach ($debts as $debt) {
                $daysOverdue = Carbon::parse($debt->due_date)->diffInDays(Carbon::parse($date), false);
                $remainingAmount = $debt->remaining_amount ?? ($debt->amount - $debt->paid_amount);

                // Tentukan nama vendor: gunakan vendor jika ada, jika tidak gunakan supplier_name
                if (empty($vendorName)) {
                    $vendorName = $debt->vendor ?? $debt->supplier_name ?? 'Unknown';
                }

                if ($daysOverdue <= 0) {
                    $current += $remainingAmount;
                } elseif ($daysOverdue <= 30) {
                    $days30 += $remainingAmount;
                } elseif ($daysOverdue <= 60) {
                    $days60 += $remainingAmount;
                } elseif ($daysOverdue <= 90) {
                    $days90 += $remainingAmount;
                } else {
                    $over90 += $remainingAmount;
                }
            }

            if ($current + $days30 + $days60 + $days90 + $over90 > 0) {
                $data[] = [
                    'coa' => $coa,
                    'vendor' => $vendorName,
                    'current' => $current,
                    'days_30' => $days30,
                    'days_60' => $days60,
                    'days_90' => $days90,
                    'over_90' => $over90,
                    'total' => $current + $days30 + $days60 + $days90 + $over90
                ];
            }
        }

        return view('admin.accounting.debtPayments.aging', compact('data', 'date', 'vendors', 'vendorFilter'));
    }
}
