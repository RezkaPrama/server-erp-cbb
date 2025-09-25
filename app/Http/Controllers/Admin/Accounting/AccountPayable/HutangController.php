<?php

namespace App\Http\Controllers\Admin\Accounting\AccountPayable;

use App\Http\Controllers\Controller;
use App\Models\Akunting\ChartOfAccount;
use App\Models\Akunting\CoaCategory;
use App\Models\Akunting\DebtPayments;
use App\Models\Akunting\Journal;
use App\Models\Akunting\JournalDetail;
use App\Models\Master\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Modules\Purchase\Entities\Debt;
use Modules\Purchase\Entities\Purchase;
use Yajra\DataTables\Facades\DataTables;

class HutangController extends Controller
{
    /**
     * __construct
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['permission:daftar hutang.index|daftar hutang.create|daftar hutang.edit|daftar hutang.delete']);
    }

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
            $query = Debt::with(['purchase', 'purchase.supplier'])
                ->select([
                    't_accounting_debts.id',
                    't_accounting_debts.purchase_id',
                    't_accounting_debts.amount',
                    't_accounting_debts.due_date',
                    't_accounting_debts.status',
                    't_accounting_debts.coa_id',
                    't_accounting_debts.created_at',
                    't_accounting_debts.updated_at',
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

            // Calculate total debt amount
            $total_debt = $query->sum('amount');

            $debts = $query->get()
                ->map(function ($item) {
                    // Calculate aging (days from creation to due date)
                    $dueDate = Carbon::parse($item->due_date);
                    $today = Carbon::now();
                    $aging = $today->diffInDays($dueDate, false); // negative means overdue

                    $item->amount_formatted = 'Rp ' . number_format($item->amount, 0, ',', '.');
                    $item->due_date_formatted = Carbon::parse($item->due_date)->format('d-m-Y');
                    $item->aging_days = $aging;
                    $item->overdue_amount = $aging < 0 ? $item->amount : 0;
                    $item->overdue_amount_formatted = $item->overdue_amount > 0 ? 'Rp ' . number_format($item->overdue_amount, 0, ',', '.') : '-';
                    $item->purchase_code = $item->purchase ? $item->purchase->reference : '-';
                    $item->purchase_date = $item->purchase ? Carbon::parse($item->purchase->order_date)->format('d-m-Y') : '-';
                    $item->supplier_name = $item->purchase && $item->purchase->supplier ? $item->purchase->supplier->nama : '-';
                    $item->payment_term = $item->purchase ? $item->purchase->top : '-';
                    $item->coa_name = $item->coa ? $item->coa->name : '-';

                    return $item;
                });

            // Calculate average aging
            $average_aging = $debts->count() > 0 ? $debts->sum('aging_days') / $debts->count() : 0;
            $average_aging = round($average_aging, 1);

            return DataTables::of($debts)
                ->addColumn('action', function ($debt) {
                    $actions = '<td class="text-end">';
                    $actions .= '
                        <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            Actions
                            <span class="svg-icon svg-icon-5 m-0">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                </svg>
                            </span>
                        </a>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">';

                    if (Auth::check() && Auth::user()->can('daftar hutang.edit')) {
                        $actions .= '<div class="menu-item px-3">
                            <a href="' . route('daftar-hutang.edit', $debt->id) . '" class="menu-link px-3">Edit</a>
                        </div>';
                    } else {
                        $actions .= '<div class="menu-item px-3">
                            <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
                        </div>';
                    }

                    if (Auth::check() && Auth::user()->can('daftar hutang.delete')) {
                        $actions .= '<div class="menu-item px-3">
                            <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
                            data-id="' . $debt->id . '" 
                            data-token="' . csrf_token() . '">Delete</a>
                        </div>';
                    } else {
                        $actions .= '<div class="menu-item px-3">
                            <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Delete</a>
                        </div>';
                    }

                    // if (Auth::check() && Auth::user()->can('daftar hutang.payment')) {
                    //     $actions .= '<div class="menu-item px-3">
                    //         <a href="' . route('debts.payment', $debt->id) . '" class="menu-link px-3">Bayar</a>
                    //     </div>';
                    // }

                    $actions .= '</div>';
                    $actions .= '</td>';
                    return $actions;
                })
                ->editColumn('status', function ($debt) {
                    if ($debt->status == 'unpaid') {
                        return '<span class="badge badge-light-danger">Belum Dibayar</span>';
                    } else if ($debt->status == 'partial') {
                        return '<span class="badge badge-light-warning">Sebagian</span>';
                    } else {
                        return '<span class="badge badge-light-success">Lunas</span>';
                    }
                })
                ->addColumn('priority', function ($debt) {
                    $aging = $debt->aging_days;
                    if ($aging < -30) {
                        return '<span class="badge badge-light-danger">P1</span>';
                    } else if ($aging < 0) {
                        return '<span class="badge badge-light-warning">P2</span>';
                    } else {
                        return '<span class="badge badge-light-primary">P3</span>';
                    }
                })
                ->with([
                    'total_debt' => 'Rp ' . number_format($total_debt, 0, ',', '.'),
                    'average_aging' => $average_aging
                ])
                ->rawColumns(['action', 'status', 'priority'])
                ->make(true);
        }

        // Get suppliers for filter dropdown
        $suppliers = Supplier::orderBy('nama')->get();

        // Get COA categories for accounting dropdown
        $coaCategories = CoaCategory::orderBy('name')->get();

        return view('admin.accounting.debts.index', compact('suppliers', 'coaCategories'));
    }

    /**
     * Show the form for creating a new debt entry.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        abort_if(Gate::denies('debt.create'), 403);

        // Get all suppliers
        $suppliers = Supplier::orderBy('nama')->get();

        // Get purchases without associated debt
        $purchases = Purchase::whereDoesntHave('debt')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get COA for accounting
        $coas = ChartOfAccount::where('status', 'Aktif')->orderBy('code')->get();

        return view('admin.accounting.debts.create', compact('suppliers', 'purchases', 'coas'));
    }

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

    /**
     * Store a newly created debt in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        abort_if(Gate::denies('daftar hutang.create'), 403);

        $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:unpaid,partial,paid',
            'coa_id' => 'required|exists:m_coa,id_coa',
        ]);

        $debt = new Debt();
        $debt->purchase_id = $request->purchase_id;
        $debt->amount = $request->amount;
        $debt->due_date = $request->due_date;
        $debt->status = $request->status;
        $debt->coa_id = $request->coa_id;
        $debt->save();

        return redirect()->route('debts.index')->with('success', 'Data hutang berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified debt.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        abort_if(Gate::denies('daftar hutang.edit'), 403);

        $debt = Debt::findOrFail($id);
        $suppliers = Supplier::orderBy('nama')->get();
        $purchases = Purchase::orderBy('created_at', 'desc')->get();
        $coas = ChartOfAccount::where('status', 'Aktif')->orderBy('code')->get();

        return view('admin.accounting.debts.edit', compact('debt', 'suppliers', 'purchases', 'coas'));
    }

    /**
     * Update the specified debt in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        abort_if(Gate::denies('daftar hutang.edit'), 403);

        $request->validate([
            'purchase_id' => 'required|exists:purchases,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:unpaid,partial,paid',
            'coa_id' => 'required|exists:m_coa,id_coa',
        ]);

        $debt = Debt::findOrFail($id);
        $debt->purchase_id = $request->purchase_id;
        $debt->amount = $request->amount;
        $debt->due_date = $request->due_date;
        $debt->status = $request->status;
        $debt->coa_id = $request->coa_id;
        $debt->save();

        return redirect()->route('debts.index')->with('success', 'Data hutang berhasil diperbarui');
    }

    /**
     * Remove the specified debt from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('daftar hutang.delete'), 403);

        $debt = Debt::findOrFail($id);
        $debt->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data hutang berhasil dihapus'
        ]);
    }

    /**
     * Show the form for payment of a debt.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function payment($id)
    {
        abort_if(Gate::denies('daftar hutang.payment'), 403);

        $debt = Debt::with(['purchase', 'purchase.supplier'])->findOrFail($id);
        $coas = ChartOfAccount::where('status', 'Aktif')->orderBy('code')->get();

        return view('admin.accounting.debts.payment', compact('debt', 'coas'));
    }

    // public function agingReport(Request $request)
    // {
    //     abort_if(Gate::denies('daftar hutang.aging'), 403);

    //     $date = $request->date ?? date('Y-m-d');
    //     $suppliers = Supplier::all();

    //     $data = [];
    //     foreach ($suppliers as $supplier) {
    //         $current = 0;
    //         $days30 = 0;
    //         $days60 = 0;
    //         $days90 = 0;
    //         $over90 = 0;

    //         $debts = Debt::where('supplier_id', $supplier->id)
    //             ->where('status', '!=', 'paid')
    //             ->get();

    //         foreach ($debts as $debt) {
    //             $daysOverdue = Carbon::parse($debt->due_date)->diffInDays(Carbon::parse($date), false);
    //             $remainingAmount = $debt->amount - $debt->paid_amount;

    //             if ($daysOverdue <= 0) {
    //                 $current += $remainingAmount;
    //             } elseif ($daysOverdue <= 30) {
    //                 $days30 += $remainingAmount;
    //             } elseif ($daysOverdue <= 60) {
    //                 $days60 += $remainingAmount;
    //             } elseif ($daysOverdue <= 90) {
    //                 $days90 += $remainingAmount;
    //             } else {
    //                 $over90 += $remainingAmount;
    //             }
    //         }

    //         if ($current + $days30 + $days60 + $days90 + $over90 > 0) {
    //             $data[] = [
    //                 'supplier' => $supplier,
    //                 'current' => $current,
    //                 'days_30' => $days30,
    //                 'days_60' => $days60,
    //                 'days_90' => $days90,
    //                 'over_90' => $over90,
    //                 'total' => $current + $days30 + $days60 + $days90 + $over90
    //             ];
    //         }
    //     }

    //     return view('admin.accounting.reports.aging', compact('data', 'date'));
    // }
}
