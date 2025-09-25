<?php

namespace App\Http\Controllers\Admin\Accounting\AccountPayable;

use App\Http\Controllers\Controller;
use App\Models\Akunting\ChartOfAccount;
use App\Models\Akunting\CoaCategory;
use App\Models\Master\Departement;
use App\Models\Master\Supplier;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Modules\Purchase\Entities\Debt;
use Modules\Purchase\Entities\Purchase;
use Yajra\DataTables\Facades\DataTables;

class InputHutangController extends Controller
{
    /**
     * __construct
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['permission:input hutang.index|input hutang.create']);
    }

    /**
     * Display a listing of the debts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request)
    {
        abort_if(Gate::denies('input hutang.index'), 403);

        if ($request->ajax()) {
            $query = Debt::with(['purchase', 'purchase.supplier', 'departement', 'creator'])
                ->withSum('payments as total_paid', 'amount') // Sum of all payments for each debt
                ->select([
                    't_accounting_debts.id',
                    't_accounting_debts.purchase_id',
                    't_accounting_debts.amount',
                    't_accounting_debts.due_date',
                    't_accounting_debts.status',
                    't_accounting_debts.coa_id',
                    't_accounting_debts.dept_id',
                    't_accounting_debts.vendor',
                    't_accounting_debts.desc',
                    't_accounting_debts.created_at',
                    't_accounting_debts.updated_at',
                    't_accounting_debts.created_by',
                    't_accounting_debts.updated_by',
                ])
                ->where('t_accounting_debts.coa_id', '!=', 69);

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

            // Filter by department if provided
            if ($request->filled('dept_id')) {
                $query->where('t_accounting_debts.dept_id', $request->dept_id);
            }

            // Filter by date range if provided
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('t_accounting_debts.due_date', [
                    Carbon::parse($request->start_date)->startOfDay(),
                    Carbon::parse($request->end_date)->endOfDay()
                ]);
            }

            $debts = $query->get();

            // Calculate total remaining debt amount
            $total_remaining_debt = $debts->sum(function ($debt) {
                $totalPaid = $debt->total_paid ?? 0;
                return $debt->amount - $totalPaid;
            });

            $debts = $debts->map(function ($item) {
                // Calculate remaining amount
                $totalPaid = $item->total_paid ?? 0;
                $remainingAmount = $item->amount - $totalPaid;

                // Calculate aging (days from creation to due date)
                $dueDate = Carbon::parse($item->due_date);
                $today = Carbon::now();
                $aging = $today->diffInDays($dueDate, false); // negative means overdue

                // Format amounts
                $item->amount_formatted = 'Rp ' . number_format($item->amount, 0, ',', '.');
                $item->total_paid_formatted = 'Rp ' . number_format($totalPaid, 0, ',', '.');
                $item->remaining_amount = $remainingAmount;
                $item->remaining_amount_formatted = 'Rp ' . number_format($remainingAmount, 0, ',', '.');

                $item->due_date_formatted = Carbon::parse($item->due_date)->format('d-m-Y');
                $item->aging_days = $aging;

                // Calculate overdue amount based on remaining amount
                $item->overdue_amount = ($aging < 0 && $remainingAmount > 0) ? $remainingAmount : 0;
                $item->overdue_amount_formatted = $item->overdue_amount > 0 ? 'Rp ' . number_format($item->overdue_amount, 0, ',', '.') : '-';

                $item->purchase_code = $item->purchase ? $item->purchase->reference : '-';
                $item->purchase_date = $item->purchase ? Carbon::parse($item->purchase->order_date)->format('d-m-Y') : '-';
                $item->supplier_name = $item->purchase && $item->purchase->supplier ? $item->purchase->supplier->nama : '-';
                $item->payment_term = $item->purchase ? $item->purchase->top : '-';
                $item->coa_name = $item->coa ? $item->coa->name : '-';
                $item->vendor = $item->vendor ?? '-';
                $item->desc = $item->desc ?? '-';

                // Add department name
                $item->dept_name = $item->departement ? $item->departement->departement : '-';
                $item->dept_code = $item->departement ? $item->departement->iddept : '-';
                $item->dept_display = $item->departement ? $item->departement->departement : '-';

                // Add creator name
                $item->creator_name = $item->creator ? $item->creator->name : '-';
                $item->created_at_formatted = Carbon::parse($item->created_at)->format('d-m-Y H:i');

                return $item;
            });

            // Calculate average aging (only for debts with remaining amount > 0)
            $debtsWithRemaining = $debts->filter(function ($debt) {
                return $debt->remaining_amount > 0;
            });

            $average_aging = $debtsWithRemaining->count() > 0 ? $debtsWithRemaining->sum('aging_days') / $debtsWithRemaining->count() : 0;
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
                    // Only show priority if there's remaining amount
                    if ($debt->remaining_amount <= 0) {
                        return '<span class="badge badge-light-success">Lunas</span>';
                    }

                    if ($aging < -30) {
                        return '<span class="badge badge-light-danger">P1</span>';
                    } else if ($aging < 0) {
                        return '<span class="badge badge-light-warning">P2</span>';
                    } else {
                        return '<span class="badge badge-light-primary">P3</span>';
                    }
                })
                ->addColumn('department', function ($debt) {
                    return '<span class="badge badge-light-primary">' . $debt->dept_display . '</span>';
                })
                ->addColumn('created_info', function ($debt) {
                    return '<div class="d-flex flex-column">
                <span class="text-gray-800 fw-bold">' . $debt->creator_name . '</span>
                <span class="text-muted fs-7">' . $debt->created_at_formatted . '</span>
            </div>';
                })
                ->addColumn('debt_summary', function ($debt) {
                    $totalPaid = $debt->total_paid ?? 0;
                    $html = '<div class="d-flex flex-column">';
                    $html .= '<span class="text-gray-800 fw-bold">Sisa: ' . $debt->remaining_amount_formatted . '</span>';
                    if ($totalPaid > 0) {
                        $html .= '<span class="text-muted fs-7">Dibayar: ' . $debt->total_paid_formatted . '</span>';
                        $html .= '<span class="text-muted fs-7">Total: ' . $debt->amount_formatted . '</span>';
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->with([
                    'total_debt' => 'Rp ' . number_format($total_remaining_debt, 0, ',', '.'),
                    'average_aging' => $average_aging
                ])
                ->rawColumns(['action', 'status', 'priority', 'department', 'created_info', 'debt_summary'])
                ->make(true);
        }

        // Get suppliers for filter dropdown
        $suppliers = Supplier::orderBy('nama')->get();

        // Get COA categories for accounting dropdown
        $coaCategories = CoaCategory::orderBy('name')->get();

        // Get departments for filter dropdown
        $departments = Departement::orderBy('departement')->get();

        return view('admin.accounting.debtsInput.index', compact('suppliers', 'coaCategories', 'departments'));
    }

    // public function index(Request $request)
    // {
    //     abort_if(Gate::denies('input hutang.index'), 403);

    //     if ($request->ajax()) {
    //         $query = Debt::with(['purchase', 'purchase.supplier', 'departement', 'creator'])
    //             ->select([
    //                 't_accounting_debts.id',
    //                 't_accounting_debts.purchase_id',
    //                 't_accounting_debts.amount',
    //                 't_accounting_debts.due_date',
    //                 't_accounting_debts.status',
    //                 't_accounting_debts.coa_id',
    //                 't_accounting_debts.dept_id',
    //                 't_accounting_debts.vendor',
    //                 't_accounting_debts.desc',
    //                 't_accounting_debts.created_at',
    //                 't_accounting_debts.updated_at',
    //                 't_accounting_debts.created_by',
    //                 't_accounting_debts.updated_by',
    //             ])
    //             ->where('t_accounting_debts.coa_id', '!=', 69);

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

    //         // Filter by department if provided
    //         if ($request->filled('dept_id')) {
    //             $query->where('t_accounting_debts.dept_id', $request->dept_id);
    //         }

    //         // Filter by date range if provided
    //         if ($request->filled('start_date') && $request->filled('end_date')) {
    //             $query->whereBetween('t_accounting_debts.due_date', [
    //                 Carbon::parse($request->start_date)->startOfDay(),
    //                 Carbon::parse($request->end_date)->endOfDay()
    //             ]);
    //         }

    //         // Calculate total debt amount
    //         $total_debt = $query->sum('amount');

    //         $debts = $query->get()
    //             ->map(function ($item) {
    //                 // Calculate aging (days from creation to due date)
    //                 $dueDate = Carbon::parse($item->due_date);
    //                 $today = Carbon::now();
    //                 $aging = $today->diffInDays($dueDate, false); // negative means overdue

    //                 $item->amount_formatted = 'Rp ' . number_format($item->amount, 0, ',', '.');
    //                 $item->due_date_formatted = Carbon::parse($item->due_date)->format('d-m-Y');
    //                 $item->aging_days = $aging;
    //                 $item->overdue_amount = $aging < 0 ? $item->amount : 0;
    //                 $item->overdue_amount_formatted = $item->overdue_amount > 0 ? 'Rp ' . number_format($item->overdue_amount, 0, ',', '.') : '-';
    //                 $item->purchase_code = $item->purchase ? $item->purchase->reference : '-';
    //                 $item->purchase_date = $item->purchase ? Carbon::parse($item->purchase->order_date)->format('d-m-Y') : '-';
    //                 $item->supplier_name = $item->purchase && $item->purchase->supplier ? $item->purchase->supplier->nama : '-';
    //                 $item->payment_term = $item->purchase ? $item->purchase->top : '-';
    //                 $item->coa_name = $item->coa ? $item->coa->name : '-';
    //                 $item->vendor = $item->vendor ?? '-';
    //                 $item->desc = $item->desc ?? '-';

    //                 // Add department name
    //                 $item->dept_name = $item->departement ? $item->departement->departement : '-';
    //                 $item->dept_code = $item->departement ? $item->departement->iddept : '-';
    //                 // $item->dept_display = $item->departement ? $item->departement->iddept . ' - ' . $item->departement->departement : '-';
    //                 $item->dept_display = $item->departement ? $item->departement->departement : '-';

    //                 // Add creator name
    //                 $item->creator_name = $item->creator ? $item->creator->name : '-';
    //                 $item->created_at_formatted = Carbon::parse($item->created_at)->format('d-m-Y H:i');

    //                 return $item;
    //             });

    //         // Calculate average aging
    //         $average_aging = $debts->count() > 0 ? $debts->sum('aging_days') / $debts->count() : 0;
    //         $average_aging = round($average_aging, 1);

    //         return DataTables::of($debts)
    //             ->addColumn('action', function ($debt) {
    //                 $actions = '<td class="text-end">';
    //                 $actions .= '
    //                 <a href="#" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
    //                     Actions
    //                     <span class="svg-icon svg-icon-5 m-0">
    //                         <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
    //                             <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
    //                         </svg>
    //                     </span>
    //                 </a>
    //                 <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">';

    //                 if (Auth::check() && Auth::user()->can('daftar hutang.edit')) {
    //                     $actions .= '<div class="menu-item px-3">
    //                     <a href="' . route('daftar-hutang.edit', $debt->id) . '" class="menu-link px-3">Edit</a>
    //                 </div>';
    //                 } else {
    //                     $actions .= '<div class="menu-item px-3">
    //                     <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
    //                 </div>';
    //                 }

    //                 if (Auth::check() && Auth::user()->can('daftar hutang.delete')) {
    //                     $actions .= '<div class="menu-item px-3">
    //                     <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row" 
    //                     data-id="' . $debt->id . '" 
    //                     data-token="' . csrf_token() . '">Delete</a>
    //                 </div>';
    //                 } else {
    //                     $actions .= '<div class="menu-item px-3">
    //                     <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Delete</a>
    //                 </div>';
    //                 }

    //                 $actions .= '</div>';
    //                 $actions .= '</td>';
    //                 return $actions;
    //             })
    //             ->editColumn('status', function ($debt) {
    //                 if ($debt->status == 'unpaid') {
    //                     return '<span class="badge badge-light-danger">Belum Dibayar</span>';
    //                 } else if ($debt->status == 'partial') {
    //                     return '<span class="badge badge-light-warning">Sebagian</span>';
    //                 } else {
    //                     return '<span class="badge badge-light-success">Lunas</span>';
    //                 }
    //             })
    //             ->addColumn('priority', function ($debt) {
    //                 $aging = $debt->aging_days;
    //                 if ($aging < -30) {
    //                     return '<span class="badge badge-light-danger">P1</span>';
    //                 } else if ($aging < 0) {
    //                     return '<span class="badge badge-light-warning">P2</span>';
    //                 } else {
    //                     return '<span class="badge badge-light-primary">P3</span>';
    //                 }
    //             })
    //             ->addColumn('department', function ($debt) {
    //                 // return '<span class="text-gray-800 fw-bold">' . $debt->dept_display . '</span>';
    //                 return '<span class="badge badge-light-primary">' . $debt->dept_display . '</span>';
    //             })
    //             ->addColumn('created_info', function ($debt) {
    //                 return '<div class="d-flex flex-column">
    //                 <span class="text-gray-800 fw-bold">' . $debt->creator_name . '</span>
    //                 <span class="text-muted fs-7">' . $debt->created_at_formatted . '</span>
    //             </div>';
    //             })
    //             ->with([
    //                 'total_debt' => 'Rp ' . number_format($total_debt, 0, ',', '.'),
    //                 'average_aging' => $average_aging
    //             ])
    //             ->rawColumns(['action', 'status', 'priority', 'department', 'created_info'])
    //             ->make(true);
    //     }

    //     // Get suppliers for filter dropdown
    //     $suppliers = Supplier::orderBy('nama')->get();

    //     // Get COA categories for accounting dropdown
    //     $coaCategories = CoaCategory::orderBy('name')->get();

    //     // Get departments for filter dropdown
    //     $departments = Departement::orderBy('departement')->get();

    //     return view('admin.accounting.debtsInput.index', compact('suppliers', 'coaCategories', 'departments'));
    // }

    /**
     * Show the form for creating a new debt entry.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        abort_if(Gate::denies('input hutang.create'), 403);

        // Get all suppliers
        $suppliers = Supplier::orderBy('nama')->get();

        // Get purchases without associated debt
        // $purchases = Purchase::whereDoesntHave('debt')
        //     ->orderBy('created_at', 'desc')
        //     ->get();

        // Get COA for accounting
        $coas = ChartOfAccount::where('status', 'Aktif')->orderBy('code')->get();
        $departements = Departement::orderBy('departement')->get();

        // return view('admin.accounting.debtsInput.create', compact('suppliers', 'purchases', 'coas'));
        return view('admin.accounting.debtsInput.create', compact('suppliers', 'coas', 'departements'));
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
            'amount' => 'required|numeric|min:0',
            'input_date' => 'required|date',
            'top_days' => 'required|integer|min:0',
            'due_date' => 'required|date',
            'status' => 'required|in:unpaid,partial,paid',
            'coa_id' => 'required|exists:m_coa,id_coa',
            'dept_id' => 'required|exists:m_departement,iddept',
            'desc' => 'nullable|string|max:255',
            'vendor' => 'required|string|max:100',
        ]);

        $debt = new Debt();
        $debt->amount = $request->amount;
        $debt->input_date = $request->input_date;
        $debt->top_days = $request->top_days;
        $debt->due_date = $request->due_date;
        $debt->status = $request->status;
        $debt->coa_id = $request->coa_id;
        $debt->dept_id = $request->dept_id;
        $debt->desc = $request->desc;
        $debt->vendor = $request->vendor;
        $debt->save();

        return redirect()->route('input-hutang.index')->with('success', 'Data hutang berhasil ditambahkan');
    }
}
