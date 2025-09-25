<?php

namespace Modules\PlanManufaktureB\Http\Controllers;

use App\Models\Master\BomItem;
use App\Models\Master\BomProcess;
use App\Models\Master\BomSpk;
use App\Models\Master\Mesin;
use App\Models\Master\MesinLine;
use App\Models\Master\Product;
use App\Models\User;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Modules\PlanManufakture\Entities\PlanManufakture;
use Modules\WorkOrders\Entities\WorkOrder;
use Modules\WorkOrders\Entities\WorkOrderDetail;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Mail;

class PlanManufaktureBController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    // public function index(Request $request)
    // {
    //     abort_if(Gate::denies('perencanaan manufaktur.index'), 403);

    //     if ($request->ajax()) {
    //         $query = PlanManufakture::select([
    //             'id',
    //             'date',
    //             'code',
    //             'id_sales_order',
    //             'id_contact',
    //             'total_qty',
    //             'total_hpp',
    //             'planned_date',
    //             'status',
    //             'type',
    //             'note',
    //             'created_at',  // Tambahkan created_at untuk sorting
    //             'updated_at'   // Tambahkan updated_at jika diperlukan
    //         ]);

    //         return DataTables::of($query)
    //             ->addColumn('action', function ($purchase) {
    //                 return $this->getActionButtons($purchase);
    //             })
    //             ->addIndexColumn()
    //             ->editColumn('date', function ($row) {
    //                 return TanggalID($row->date);
    //             })
    //             ->editColumn('planned_date', function ($row) {
    //                 return TanggalID($row->planned_date);
    //             })
    //             ->editColumn('total_hpp', function ($row) {
    //                 return moneyFormat($row->total_hpp);
    //             })
    //             ->addColumn('status_raw', function ($row) {
    //                 return $row->status; // Raw status untuk JavaScript
    //             })
    //             ->editColumn('status', function ($row) {
    //                 $statusClasses = [
    //                     'draft' => 'badge-light-secondary',
    //                     'processing' => 'badge-light-warning',
    //                     'production_pending' => 'badge-light-warning',
    //                     'production_approved' => 'badge-light-primary',
    //                     'completed' => 'badge-light-success',
    //                     'rejected' => 'badge-light-danger',
    //                     'revisi' => 'badge-light-warning',
    //                     'cancelled' => 'badge-light-danger',
    //                 ];
    //                 $statusClass = $statusClasses[$row->status] ?? 'badge-light-default';
    //                 $html = '<div class="d-flex flex-column">';
    //                 $html .= '<span class="badge ' . $statusClass . ' mb-1"><center>' . ucfirst(str_replace('_', ' ', $row->status)) . '</center></span>';
    //                 return $html;
    //             })
    //             ->editColumn('total_qty', function ($row) {
    //                 return '<span class="badge-light-info">' . $row->total_qty . ' Lusin</span>';
    //             })
    //             ->editColumn('type', function ($row) {
    //                 return '<span class="badge-light-info">' . $row->type . ' </span>';
    //             })
    //             ->order(function ($query) {
    //                 // Default ordering - data terbaru di atas
    //                 $query->orderBy('created_at', 'desc');
    //             })
    //             ->rawColumns(['action', 'status', 'total_qty', 'type'])
    //             ->make(true);
    //     }

    //     return view('planmanufaktureb::index');
    // }

    public function index(Request $request)
    {
        abort_if(Gate::denies('perencanaan manufaktur.index'), 403);

        if ($request->ajax()) {
            // Query dengan JOIN untuk mendapatkan artikel dari detail pertama
            $query = PlanManufakture::select([
                't_manufacture_production_plans.id',
                't_manufacture_production_plans.date',
                't_manufacture_production_plans.code',
                't_manufacture_production_plans.id_sales_order',
                't_manufacture_production_plans.id_contact',
                't_manufacture_production_plans.total_qty',
                't_manufacture_production_plans.total_hpp',
                't_manufacture_production_plans.planned_date',
                't_manufacture_production_plans.status',
                't_manufacture_production_plans.type',
                't_manufacture_production_plans.note',
                't_manufacture_production_plans.created_at',
                't_manufacture_production_plans.updated_at',
                'detail.product_name as artikel'
            ])
                ->leftJoin('t_manufacture_production_plans_details as detail', function ($join) {
                    $join->on('t_manufacture_production_plans.id', '=', 'detail.production_plan_id')
                        ->whereRaw('detail.id = (SELECT MIN(id) FROM t_manufacture_production_plans_details WHERE production_plan_id = t_manufacture_production_plans.id)');
                });

            return DataTables::of($query)
                ->addColumn('action', function ($purchase) {
                    return $this->getActionButtons($purchase);
                })
                ->addIndexColumn()
                ->editColumn('date', function ($row) {
                    return TanggalID($row->date);
                })
                ->editColumn('planned_date', function ($row) {
                    return TanggalID($row->planned_date);
                })
                ->editColumn('total_hpp', function ($row) {
                    return moneyFormat($row->total_hpp);
                })
                ->addColumn('status_raw', function ($row) {
                    return $row->status;
                })
                ->editColumn('status', function ($row) {
                    $statusClasses = [
                        'draft' => 'badge-light-secondary',
                        'processing' => 'badge-light-warning',
                        'production_pending' => 'badge-light-warning',
                        'production_approved' => 'badge-light-primary',
                        'completed' => 'badge-light-success',
                        'rejected' => 'badge-light-danger',
                        'revisi' => 'badge-light-warning',
                        'cancelled' => 'badge-light-danger',
                    ];
                    $statusClass = $statusClasses[$row->status] ?? 'badge-light-default';
                    $html = '<div class="d-flex flex-column">';
                    $html .= '<span class="badge ' . $statusClass . ' mb-1"><center>' . ucfirst(str_replace('_', ' ', $row->status)) . '</center></span>';
                    return $html;
                })
                ->editColumn('total_qty', function ($row) {
                    return '<span class="badge-light-info">' . $row->total_qty . ' Lusin</span>';
                })
                ->editColumn('type', function ($row) {
                    // Ubah "Offline" menjadi "Reguler"
                    $displayType = $row->type == 'Offline' ? 'Reguler' : $row->type;
                    return '<span class="badge-light-info">' . $displayType . '</span>';
                })
                // Kolom artikel yang sudah ada dari query JOIN
                ->editColumn('artikel', function ($row) {
                    $productName = $row->artikel ?: '-';
                    return '<span class="text-dark fw-bolder">' . $productName . '</span>';
                })
                ->order(function ($query) {
                    $query->orderBy('t_manufacture_production_plans.created_at', 'desc');
                })
                ->rawColumns(['action', 'status', 'total_qty', 'type', 'artikel'])
                ->make(true);
        }

        return view('planmanufaktureb::index');
    }

    private function getActionButtons($purchase)
    {
        $buttons = '<td class="text-end">';

        // Tombol dropdown untuk Action
        $buttons .= '
        <a href="javascript:void(0);" class="btn btn-light btn-active-light-primary btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">  
        Actions
            <span class="svg-icon svg-icon-5 m-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                </svg>
            </span>
        </a>
        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-bold fs-7 w-125px py-4" data-kt-menu="true">';

        // Tombol Show
        $buttons .= '<div class="menu-item px-3">
                <a href="' . route('admin.planmanufaktureB.verify', $purchase->id) . '" class="menu-link px-3">Lihat</a>
            </div>';

        // // Tombol Edit
        // if (Auth::check() && Auth::user()->can('perencanaan manufaktur.edit') && $purchase->rejection_production_note !== 'Cancel' && $purchase->rejection_finance_note !== 'Cancel' && $purchase->status !== 'received') {
        //     $buttons .= '<div class="menu-item px-3">
        //         <a href="' . route('planmanufakture.edit', $purchase->id) . '" class="menu-link px-3" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
        //     </div>';
        // } else {
        //     $buttons .= '<div class="menu-item px-3">
        //         <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
        //     </div>';
        // }

        // Tombol Delete
        if (Auth::check() && Auth::user()->can('perencanaan manufaktur.delete')) {
            $buttons .= '<div class="menu-item px-3">
            <a href="#" class="menu-link px-3" data-kt-customer-table-filter="delete_row " class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;"
            data-id="' . $purchase->id . '" 
            data-token="' . csrf_token() . '">Delete</a>
        </div>';
        } else {
            $buttons .= '<div class="menu-item px-3">
            <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Delete</a>
        </div>';
        }

        // Verifikasi berdasarkan status
        switch ($purchase->status) {

            case 'processing':
                if (Auth::check() && Auth::user()->can('perencanaan manufaktur.production_director_approval')) {
                    $buttons .= '<div class="menu-item px-3">
                    <a href="' . route('admin.planmanufaktureB.verify', $purchase->id) . '" class="menu-link px-3">Verifikasi </a>
                </div>';
                }

                // Tombol Edit
                if (Auth::check() && Auth::user()->can('perencanaan manufaktur.edit')) {
                    $buttons .= '<div class="menu-item px-3">
                <a href="' . route('planmanufaktureB.edit', $purchase->id) . '" class="menu-link px-3" class="menu-link px-3" >Edit</a>
            </div>';
                }
                break;

            case 'completed':
                // Tombol Print
                $buttons .= '<div class="menu-item px-3">
                    <a href="' . route('admin.planmanufaktureB.print', $purchase->id) . '" class="menu-link px-3">Print</a>
                </div>';
                break;
        }

        $buttons .= '</div>';
        $buttons .= '</td>';

        return $buttons;
    }

    public function getProductAcronym($id)
    {
        $product = Product::find($id);
        return response()->json([
            'acronym' => $product ? $product->akronim : ''
        ]);
    }

    public function getMatchingMachines(Request $request)
    {
        $acronym = $request->input('acronym');

        // Find all machine lines that have this acronym in their akronim_product list
        $mcLines = MesinLine::whereRaw("FIND_IN_SET(?, akronim_product) > 0", [$acronym])
            ->orWhere('akronim_product', 'LIKE', "%$acronym%")
            ->pluck('id');

        // Get all machines that belong to these machine lines
        $machines = Mesin::whereIn('id_mc_line', $mcLines)->get();

        return response()->json([
            'machines' => $machines,
            'mcLines' => $mcLines
        ]);
    }

    public function getAllMachines()
    {
        // Ambil semua mesin dari database
        $machines = Mesin::all(['id', 'name']);

        return response()->json([
            'success' => true,
            'machines' => $machines
        ]);
    }

    // Tambahkan method ini di Controller PlanManufakture
    // public function exportExcel(Request $request)
    // {
    //     abort_if(Gate::denies('perencanaan manufaktur.index'), 403);

    //     // Query data dengan JOIN untuk mendapatkan semua informasi
    //     $data = DB::table('t_manufacture_production_plans as plan')
    //         ->leftJoin('t_manufacture_production_plans_details as detail', function ($join) {
    //             $join->on('plan.id', '=', 'detail.production_plan_id')
    //                 ->whereRaw('detail.id = (SELECT MIN(id) FROM t_manufacture_production_plans_details WHERE production_plan_id = plan.id)');
    //         })
    //         ->leftJoin('m_mc as mc', 'detail.id_mc', '=', 'mc.id')
    //         ->leftJoin('m_mc_line as mcl', 'mc.id_mc_line', '=', 'mcl.id')
    //         ->select([
    //             'plan.*',
    //             'detail.product_name as artikel',
    //             'mc.name as machine_name',
    //             'mcl.type_mc',
    //             'mcl.target',
    //             'mcl.rpm'
    //         ])
    //         ->orderBy('plan.created_at', 'desc')
    //         ->get();

    //     // Siapkan data untuk export
    //     $exportData = [];

    //     foreach ($data as $plan) {
    //         // Get PICs dari machine assignments
    //         $pics = DB::table('t_manufacture_machine_assignments')
    //             ->where('plan_id', $plan->id)
    //             ->whereNotNull('pic')
    //             ->pluck('pic')
    //             ->unique()
    //             ->filter()
    //             ->implode(', ');

    //         // Get semua mesin yang digunakan untuk plan ini
    //         $allMachines = DB::table('t_manufacture_machine_assignments as ma')
    //             ->leftJoin('m_mc as mc', 'ma.machine_id', '=', 'mc.id')
    //             ->where('ma.plan_id', $plan->id)
    //             ->whereNotNull('mc.name')
    //             ->pluck('mc.name')
    //             ->unique()
    //             ->filter()
    //             ->implode(', ');

    //         // Get semua tipe mesin
    //         $allMachineTypes = DB::table('t_manufacture_machine_assignments as ma')
    //             ->leftJoin('m_mc as mc', 'ma.machine_id', '=', 'mc.id')
    //             ->leftJoin('m_mc_line as mcl', 'mc.id_mc_line', '=', 'mcl.id')
    //             ->where('ma.plan_id', $plan->id)
    //             ->whereNotNull('mcl.type_mc')
    //             ->pluck('mcl.type_mc')
    //             ->unique()
    //             ->filter()
    //             ->implode(', ');

    //         // Format type (ubah Offline jadi Reguler)
    //         $displayType = $plan->type == 'Offline' ? 'Reguler' : $plan->type;

    //         $exportData[] = [
    //             'ID' => $plan->id,
    //             'Tanggal SPK' => \Carbon\Carbon::parse($plan->date)->format('d/m/Y'),
    //             'Kode' => $plan->code,
    //             'Artikel' => $plan->artikel ?: '-',
    //             'Tipe SPK' => $displayType,
    //             'Total Qty' => $plan->total_qty . ' Lusin',
    //             'Total HPP' => 'Rp ' . number_format($plan->total_hpp, 0, ',', '.'),
    //             'Tanggal Direncanakan' => \Carbon\Carbon::parse($plan->planned_date)->format('d/m/Y'),
    //             'Status' => ucfirst(str_replace('_', ' ', $plan->status)),
    //             'Note' => $plan->note ?: '-',
    //             'Nama Mesin (Detail)' => $plan->machine_name ?: '-',
    //             'Tipe Mesin (Detail)' => $plan->type_mc ?: '-',
    //             'Target Mesin (Detail)' => $plan->target ?: '-',
    //             'RPM Mesin (Detail)' => $plan->rpm ?: '-',
    //             'PIC' => $pics ?: '-',
    //             'Semua Mesin (Assignment)' => $allMachines ?: '-',
    //             'Semua Tipe Mesin (Assignment)' => $allMachineTypes ?: '-',
    //             'Shift 1' => '', // Kolom kosong untuk Shift 1
    //             'Shift 2' => '', // Kolom kosong untuk Shift 2
    //             'Shift 3' => '', // Kolom kosong untuk Shift 3
    //         ];
    //     }

    //     // Buat spreadsheet
    //     $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    //     $sheet = $spreadsheet->getActiveSheet();

    //     // Set header
    //     $headers = [
    //         'A1' => 'ID',
    //         'B1' => 'Tanggal SPK',
    //         'C1' => 'Kode',
    //         'D1' => 'Artikel',
    //         'E1' => 'Tipe SPK',
    //         'F1' => 'Total Qty',
    //         'G1' => 'Total HPP',
    //         'H1' => 'Tanggal Direncanakan',
    //         'I1' => 'Status',
    //         'J1' => 'Note',
    //         'K1' => 'Nama Mesin (Detail)',
    //         'L1' => 'Tipe Mesin (Detail)',
    //         'M1' => 'Target Mesin (Detail)',
    //         'N1' => 'RPM Mesin (Detail)',
    //         'O1' => 'PIC',
    //         'P1' => 'Semua Mesin (Assignment)',
    //         'Q1' => 'Semua Tipe Mesin (Assignment)',
    //         'R1' => 'Shift 1', // Tambahan kolom Shift 1
    //         'S1' => 'Shift 2', // Tambahan kolom Shift 2
    //         'T1' => 'Shift 3', // Tambahan kolom Shift 3
    //     ];

    //     foreach ($headers as $cell => $value) {
    //         $sheet->setCellValue($cell, $value);
    //     }

    //     // Style header
    //     $headerStyle = [
    //         'font' => ['bold' => true],
    //         'fill' => [
    //             'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
    //             'startColor' => ['rgb' => 'E8F4FD']
    //         ],
    //         'borders' => [
    //             'allBorders' => [
    //                 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
    //             ],
    //         ],
    //     ];
    //     $sheet->getStyle('A1:T1')->applyFromArray($headerStyle); // Update range ke T1

    //     // Add data
    //     $row = 2;
    //     foreach ($exportData as $data) {
    //         $col = 'A';
    //         foreach ($data as $value) {
    //             $sheet->setCellValue($col . $row, $value);
    //             $col++;
    //         }
    //         $row++;
    //     }

    //     // Auto size columns
    //     foreach (range('A', 'T') as $col) { // Update range ke T
    //         $sheet->getColumnDimension($col)->setAutoSize(true);
    //     }

    //     // Style data borders
    //     $dataStyle = [
    //         'borders' => [
    //             'allBorders' => [
    //                 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
    //             ],
    //         ],
    //     ];
    //     $sheet->getStyle('A1:T' . ($row - 1))->applyFromArray($dataStyle); // Update range ke T

    //     // Create writer
    //     $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

    //     // Set response headers
    //     $filename = 'Perencanaan_Produksi_' . date('Y-m-d_H-i-s') . '.xlsx';

    //     return response()->streamDownload(function () use ($writer) {
    //         $writer->save('php://output');
    //     }, $filename, [
    //         'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    //     ]);
    // }

    public function exportExcel(Request $request)
    {
        abort_if(Gate::denies('perencanaan manufaktur.index'), 403);

        // Query data dengan JOIN untuk mendapatkan semua informasi
        $query = DB::table('t_manufacture_production_plans as plan')
            ->leftJoin('t_manufacture_production_plans_details as detail', function ($join) {
                $join->on('plan.id', '=', 'detail.production_plan_id')
                    ->whereRaw('detail.id = (SELECT MIN(id) FROM t_manufacture_production_plans_details WHERE production_plan_id = plan.id)');
            })
            ->leftJoin('m_mc as mc', 'detail.id_mc', '=', 'mc.id')
            ->leftJoin('m_mc_line as mcl', 'mc.id_mc_line', '=', 'mcl.id')
            ->select([
                'plan.*',
                'detail.product_name as artikel',
                'mc.name as machine_name',
                'mcl.type_mc',
                'mcl.target',
                'mcl.rpm'
            ]);

        // Filter berdasarkan bulan jika ada parameter
        if ($request->has('month') && $request->month) {
            $month = $request->month;
            $year = $request->year ?: date('Y'); // Default tahun sekarang jika tidak ada parameter year

            $query->whereRaw('YEAR(plan.date) = ? AND MONTH(plan.date) = ?', [$year, $month]);
        }

        // Filter berdasarkan tahun saja jika ada parameter year tanpa month
        if ($request->has('year') && $request->year && !$request->has('month')) {
            $query->whereRaw('YEAR(plan.date) = ?', [$request->year]);
        }

        // Filter berdasarkan range tanggal jika ada parameter start_date dan end_date
        if ($request->has('start_date') && $request->start_date) {
            $query->where('plan.date', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->where('plan.date', '<=', $request->end_date);
        }

        $data = $query->orderBy('plan.created_at', 'desc')->get();

        // Siapkan data untuk export
        $exportData = [];

        foreach ($data as $plan) {
            // Get PICs dari machine assignments
            $pics = DB::table('t_manufacture_machine_assignments')
                ->where('plan_id', $plan->id)
                ->whereNotNull('pic')
                ->pluck('pic')
                ->unique()
                ->filter()
                ->implode(', ');

            // Get semua mesin yang digunakan untuk plan ini
            $allMachines = DB::table('t_manufacture_machine_assignments as ma')
                ->leftJoin('m_mc as mc', 'ma.machine_id', '=', 'mc.id')
                ->where('ma.plan_id', $plan->id)
                ->whereNotNull('mc.name')
                ->pluck('mc.name')
                ->unique()
                ->filter()
                ->implode(', ');

            // Get semua tipe mesin
            $allMachineTypes = DB::table('t_manufacture_machine_assignments as ma')
                ->leftJoin('m_mc as mc', 'ma.machine_id', '=', 'mc.id')
                ->leftJoin('m_mc_line as mcl', 'mc.id_mc_line', '=', 'mcl.id')
                ->where('ma.plan_id', $plan->id)
                ->whereNotNull('mcl.type_mc')
                ->pluck('mcl.type_mc')
                ->unique()
                ->filter()
                ->implode(', ');

            // Format type (ubah Offline jadi Reguler)
            $displayType = $plan->type == 'Offline' ? 'Reguler' : $plan->type;

            $exportData[] = [
                'ID' => $plan->id,
                'Tanggal SPK' => \Carbon\Carbon::parse($plan->date)->format('d/m/Y'),
                'Kode' => $plan->code,
                'Artikel' => $plan->artikel ?: '-',
                'Tipe SPK' => $displayType,
                'Total Qty' => $plan->total_qty . ' Lusin',
                'Total HPP' => 'Rp ' . number_format($plan->total_hpp, 0, ',', '.'),
                'Tanggal Direncanakan' => \Carbon\Carbon::parse($plan->planned_date)->format('d/m/Y'),
                'Status' => ucfirst(str_replace('_', ' ', $plan->status)),
                'Note' => $plan->note ?: '-',
                'Nama Mesin (Detail)' => $plan->machine_name ?: '-',
                'Tipe Mesin (Detail)' => $plan->type_mc ?: '-',
                'Target Mesin (Detail)' => $plan->target ?: '-',
                'RPM Mesin (Detail)' => $plan->rpm ?: '-',
                'PIC' => $pics ?: '-',
                'Semua Mesin (Assignment)' => $allMachines ?: '-',
                'Semua Tipe Mesin (Assignment)' => $allMachineTypes ?: '-',
                'Shift 1' => '', // Kolom kosong untuk Shift 1
                'Shift 2' => '', // Kolom kosong untuk Shift 2
                'Shift 3' => '', // Kolom kosong untuk Shift 3
            ];
        }

        // Buat spreadsheet
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set header
        $headers = [
            'A1' => 'ID',
            'B1' => 'Tanggal SPK',
            'C1' => 'Kode',
            'D1' => 'Artikel',
            'E1' => 'Tipe SPK',
            'F1' => 'Total Qty',
            'G1' => 'Total HPP',
            'H1' => 'Tanggal Direncanakan',
            'I1' => 'Status',
            'J1' => 'Note',
            'K1' => 'Nama Mesin (Detail)',
            'L1' => 'Tipe Mesin (Detail)',
            'M1' => 'Target Mesin (Detail)',
            'N1' => 'RPM Mesin (Detail)',
            'O1' => 'PIC',
            'P1' => 'Semua Mesin (Assignment)',
            'Q1' => 'Semua Tipe Mesin (Assignment)',
            'R1' => 'Shift 1',
            'S1' => 'Shift 2',
            'T1' => 'Shift 3',
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        // Style header
        $headerStyle = [
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'E8F4FD']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A1:T1')->applyFromArray($headerStyle);

        // Add data
        $row = 2;
        foreach ($exportData as $data) {
            $col = 'A';
            foreach ($data as $value) {
                $sheet->setCellValue($col . $row, $value);
                $col++;
            }
            $row++;
        }

        // Auto size columns
        foreach (range('A', 'T') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Style data borders
        $dataStyle = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ];
        $sheet->getStyle('A1:T' . ($row - 1))->applyFromArray($dataStyle);

        // Create writer
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);

        // Buat nama file dengan filter info
        $filterInfo = '';
        if ($request->has('month') && $request->month) {
            $monthName = \Carbon\Carbon::create()->month($request->month)->format('F');
            $year = $request->year ?: date('Y');
            $filterInfo = '_' . $monthName . '_' . $year;
        } elseif ($request->has('year') && $request->year) {
            $filterInfo = '_' . $request->year;
        } elseif ($request->has('start_date') && $request->start_date) {
            $startDate = \Carbon\Carbon::parse($request->start_date)->format('d-m-Y');
            $endDate = $request->end_date ? \Carbon\Carbon::parse($request->end_date)->format('d-m-Y') : 'now';
            $filterInfo = '_' . $startDate . '_to_' . $endDate;
        }

        $filename = 'Perencanaan_Produksi' . $filterInfo . '_' . date('Y-m-d_H-i-s') . '.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        $product = Product::where('id_category', 1)
            ->where('status', 'Active')->get();

        $mesin = Mesin::all();
        $mcLines = MesinLine::all();

        return view('planmanufaktureb::create', compact('product', 'mesin', 'mcLines'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'date' => 'required|date',
                'type' => 'required|string',
                'planned_date' => 'required|date',
                'split_spk_count' => 'nullable|integer|min:1|max:26',
            ]);

            // Parse items JSON
            $items = json_decode($request->items, true);
            if (empty($items)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No items selected'
                ], 422);
            }

            // Parse machine IDs and PICs
            $machineIds = json_decode($request->mc_ids, true);
            $machinePICs = json_decode($request->machine_pics, true);

            // Get split count
            $splitCount = max(1, (int) $request->split_spk_count);

            Log::info('SPK Creation Started', [
                'split_count' => $splitCount,
                'items_count' => count($items),
                'total_qty' => array_sum(array_column($items, 'quantity'))
            ]);

            // Handle extension logic
            $isExtension = $request->is_extension == '1';
            $originalCode = $request->original_code;

            if ($isExtension && !empty($originalCode)) {
                $originalPlan = PlanManufakture::where('code', $originalCode)->first();
                if ($originalPlan && !preg_match('/(.*)-([A-Z])$/', $originalPlan->code)) {
                    $originalPlan->code = $originalPlan->code . '-A';
                    $originalPlan->save();
                }
            }

            // Base code without suffix
            $baseCode = $request->code;
            if (preg_match('/(.*)-([A-Z])$/', $baseCode, $matches)) {
                $baseCode = $matches[1];
            }

            $createdPlans = [];

            // Create multiple SPKs based on split count
            for ($i = 0; $i < $splitCount; $i++) {
                $suffix = chr(65 + $i); // A, B, C, etc.
                $spkCode = $baseCode . '-' . $suffix;

                Log::info("Processing SPK {$suffix}", ['spk_code' => $spkCode]);

                // Calculate quantities for this SPK
                $spkItems = [];
                foreach ($items as $item) {
                    $originalQty = (int) $item['quantity'];
                    $itemDivision = isset($item['spk_division']) ? (int) $item['spk_division'] : $splitCount;

                    // Jika item ini tidak perlu dibagi sebanyak splitCount, sesuaikan
                    $actualDivision = min($itemDivision, $splitCount);

                    if ($i < $actualDivision) {
                        $qtyPerSPK = floor($originalQty / $actualDivision);
                        $remainder = $originalQty % $actualDivision;

                        // Distribute remainder to first few SPKs
                        $finalQty = $qtyPerSPK + ($i < $remainder ? 1 : 0);

                        if ($finalQty > 0) {
                            $spkItems[] = array_merge($item, [
                                'quantity' => $finalQty
                            ]);
                        }
                    } else {
                        // SPK ini tidak mendapat item karena pembagian item lebih kecil dari splitCount
                        Log::info("Item {$item['product_name']} not included in SPK {$suffix} (division: {$itemDivision})");
                    }
                }

                // Skip jika tidak ada items untuk SPK ini
                if (empty($spkItems)) {
                    Log::info("SPK {$suffix} skipped - no items");
                    continue;
                }

                // Calculate totals for this SPK
                $totalQty = array_sum(array_column($spkItems, 'quantity'));
                $totalHpp = ($request->total_hpp * $totalQty) / array_sum(array_column($items, 'quantity'));

                Log::info("Creating SPK {$suffix}", [
                    'total_qty' => $totalQty,
                    'items_count' => count($spkItems)
                ]);

                // Create the main plan record
                $plan = PlanManufakture::create([
                    'date' => $request->date,
                    'code' => $spkCode,
                    'total_qty' => $totalQty,
                    'total_hpp' => $totalHpp,
                    'planned_date' => $request->planned_date,
                    'status' => 'processing',
                    'type' => $request->type,
                    'warehouse' => $request->warehouse,
                    'note' => $request->note . ($splitCount > 1 ? " (SPK Bagian $suffix dari $splitCount)" : ""),
                    'mc_id' => $machineIds[0] ?? null,
                    'parent_id' => $isExtension && isset($originalPlan) ? $originalPlan->id : null,
                    'split_info' => json_encode([
                        'is_split' => $splitCount > 1,
                        'split_count' => $splitCount,
                        'split_index' => $i + 1,
                        'base_code' => $baseCode
                    ])
                ]);

                // Store machine assignments and PICs
                if (!empty($machineIds)) {
                    foreach ($machineIds as $machineId) {
                        $pics = $machinePICs[$machineId] ?? [];

                        if (is_array($pics) && count($pics) > 0) {
                            foreach ($pics as $index => $pic) {
                                if (!empty($pic)) {
                                    $plan->machineAssignments()->create([
                                        'machine_id' => $machineId,
                                        'pic' => $pic,
                                        'pic_order' => $index + 1
                                    ]);
                                }
                            }
                        } else if (!empty($pics) && is_string($pics)) {
                            $plan->machineAssignments()->create([
                                'machine_id' => $machineId,
                                'pic' => $pics,
                                'pic_order' => 1
                            ]);
                        }
                    }
                }

                // Create plan details for this SPK
                foreach ($spkItems as $item) {
                    $plan->details()->create([
                        'id_product' => $item['product_id'],
                        'id_mc' => $machineIds[0] ?? null,
                        'product_name' => $item['product_name'],
                        'product_barcode' => $item['product_code'],
                        'quantity' => $item['quantity'],
                        'scheduled_date' => $item['scheduled_date'],
                        'notes' => $item['notes'],
                    ]);
                }

                $createdPlans[] = $plan;
            }

            DB::commit();

            // ========== NOTIFICATION SECTION ==========
            // Send notifications after successful SPK creation
            try {
                $this->sendSpkNotifications($createdPlans, $request);
            } catch (\Exception $e) {
                // Don't fail the whole operation if notification fails
                Log::error('Failed to send SPK notifications: ' . $e->getMessage());
                Log::error('SPK notification error trace: ' . $e->getTraceAsString());
            }

            Log::info('SPK Creation Completed', [
                'requested_split_count' => $splitCount,
                'actual_created_count' => count($createdPlans)
            ]);

            $message = count($createdPlans) > 1
                ? "Berhasil membuat " . count($createdPlans) . " SPK dari pembagian quantity"
                : 'SPK Berhasil dibuat';

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => $createdPlans,
                'split_count' => $splitCount,
                'created_count' => count($createdPlans)
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('SPK creation error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    // public function store(Request $request)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $request->validate([
    //             'date' => 'required|date',
    //             'type' => 'required|string',
    //             'planned_date' => 'required|date',
    //             'split_spk_count' => 'nullable|integer|min:1|max:26',
    //         ]);

    //         // Parse items JSON
    //         $items = json_decode($request->items, true);
    //         if (empty($items)) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'No items selected'
    //             ], 422);
    //         }

    //         // Parse machine IDs and PICs
    //         $machineIds = json_decode($request->mc_ids, true);
    //         $machinePICs = json_decode($request->machine_pics, true);

    //         // Get split count
    //         $splitCount = max(1, (int) $request->split_spk_count);

    //         Log::info('SPK Creation Started', [
    //             'split_count' => $splitCount,
    //             'items_count' => count($items),
    //             'total_qty' => array_sum(array_column($items, 'quantity'))
    //         ]);

    //         // Handle extension logic
    //         $isExtension = $request->is_extension == '1';
    //         $originalCode = $request->original_code;

    //         if ($isExtension && !empty($originalCode)) {
    //             $originalPlan = PlanManufakture::where('code', $originalCode)->first();
    //             if ($originalPlan && !preg_match('/(.*)-([A-Z])$/', $originalPlan->code)) {
    //                 $originalPlan->code = $originalPlan->code . '-A';
    //                 $originalPlan->save();
    //             }
    //         }

    //         // Base code without suffix
    //         $baseCode = $request->code;
    //         if (preg_match('/(.*)-([A-Z])$/', $baseCode, $matches)) {
    //             $baseCode = $matches[1];
    //         }

    //         $createdPlans = [];

    //         // Create multiple SPKs based on split count
    //         for ($i = 0; $i < $splitCount; $i++) {
    //             $suffix = chr(65 + $i); // A, B, C, etc.
    //             $spkCode = $baseCode . '-' . $suffix;

    //             Log::info("Processing SPK {$suffix}", ['spk_code' => $spkCode]);

    //             // Calculate quantities for this SPK
    //             $spkItems = [];
    //             foreach ($items as $item) {
    //                 $originalQty = (int) $item['quantity'];
    //                 $itemDivision = isset($item['spk_division']) ? (int) $item['spk_division'] : $splitCount;

    //                 // Jika item ini tidak perlu dibagi sebanyak splitCount, sesuaikan
    //                 $actualDivision = min($itemDivision, $splitCount);

    //                 if ($i < $actualDivision) {
    //                     $qtyPerSPK = floor($originalQty / $actualDivision);
    //                     $remainder = $originalQty % $actualDivision;

    //                     // Distribute remainder to first few SPKs
    //                     $finalQty = $qtyPerSPK + ($i < $remainder ? 1 : 0);

    //                     if ($finalQty > 0) {
    //                         $spkItems[] = array_merge($item, [
    //                             'quantity' => $finalQty
    //                         ]);
    //                     }
    //                 } else {
    //                     // SPK ini tidak mendapat item karena pembagian item lebih kecil dari splitCount
    //                     Log::info("Item {$item['product_name']} not included in SPK {$suffix} (division: {$itemDivision})");
    //                 }
    //             }

    //             // Skip jika tidak ada items untuk SPK ini
    //             if (empty($spkItems)) {
    //                 Log::info("SPK {$suffix} skipped - no items");
    //                 continue;
    //             }

    //             // Calculate totals for this SPK
    //             $totalQty = array_sum(array_column($spkItems, 'quantity'));
    //             $totalHpp = ($request->total_hpp * $totalQty) / array_sum(array_column($items, 'quantity'));

    //             Log::info("Creating SPK {$suffix}", [
    //                 'total_qty' => $totalQty,
    //                 'items_count' => count($spkItems)
    //             ]);

    //             // Create the main plan record
    //             $plan = PlanManufakture::create([
    //                 'date' => $request->date,
    //                 'code' => $spkCode,
    //                 'total_qty' => $totalQty,
    //                 'total_hpp' => $totalHpp,
    //                 'planned_date' => $request->planned_date,
    //                 'status' => 'processing',
    //                 'type' => $request->type,
    //                 'warehouse' => $request->warehouse,
    //                 'note' => $request->note . ($splitCount > 1 ? " (SPK Bagian $suffix dari $splitCount)" : ""),
    //                 'mc_id' => $machineIds[0] ?? null,
    //                 'parent_id' => $isExtension && isset($originalPlan) ? $originalPlan->id : null,
    //                 'split_info' => json_encode([
    //                     'is_split' => $splitCount > 1,
    //                     'split_count' => $splitCount,
    //                     'split_index' => $i + 1,
    //                     'base_code' => $baseCode
    //                 ])
    //             ]);

    //             // Store machine assignments and PICs
    //             if (!empty($machineIds)) {
    //                 foreach ($machineIds as $machineId) {
    //                     $pics = $machinePICs[$machineId] ?? [];

    //                     if (is_array($pics) && count($pics) > 0) {
    //                         foreach ($pics as $index => $pic) {
    //                             if (!empty($pic)) {
    //                                 $plan->machineAssignments()->create([
    //                                     'machine_id' => $machineId,
    //                                     'pic' => $pic,
    //                                     'pic_order' => $index + 1
    //                                 ]);
    //                             }
    //                         }
    //                     } else if (!empty($pics) && is_string($pics)) {
    //                         $plan->machineAssignments()->create([
    //                             'machine_id' => $machineId,
    //                             'pic' => $pics,
    //                             'pic_order' => 1
    //                         ]);
    //                     }
    //                 }
    //             }

    //             // Create plan details for this SPK
    //             foreach ($spkItems as $item) {
    //                 $plan->details()->create([
    //                     'id_product' => $item['product_id'],
    //                     'id_mc' => $machineIds[0] ?? null,
    //                     'product_name' => $item['product_name'],
    //                     'product_barcode' => $item['product_code'],
    //                     'quantity' => $item['quantity'],
    //                     'scheduled_date' => $item['scheduled_date'],
    //                     'notes' => $item['notes'],
    //                 ]);
    //             }

    //             $createdPlans[] = $plan;
    //         }

    //         DB::commit();

    //         // ========== NOTIFICATION SECTION ==========
    //         // Send notifications after successful SPK creation
    //         try {
    //             $this->sendSpkNotifications($createdPlans, $request);
    //         } catch (\Exception $e) {
    //             // Don't fail the whole operation if notification fails
    //             Log::error('Failed to send SPK notifications: ' . $e->getMessage());
    //         }

    //         Log::info('SPK Creation Completed', [
    //             'requested_split_count' => $splitCount,
    //             'actual_created_count' => count($createdPlans)
    //         ]);

    //         $message = count($createdPlans) > 1
    //             ? "Berhasil membuat " . count($createdPlans) . " SPK dari pembagian quantity"
    //             : 'SPK Berhasil dibuat';

    //         return response()->json([
    //             'success' => true,
    //             'message' => $message,
    //             'data' => $createdPlans,
    //             'split_count' => $splitCount,
    //             'created_count' => count($createdPlans)
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         Log::error('SPK creation error: ' . $e->getMessage());
    //         Log::error('Stack trace: ' . $e->getTraceAsString());

    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * Send notifications for created SPKs
     */
    private function sendSpkNotifications($createdPlans, $request)
    {
        foreach ($createdPlans as $plan) {
            // Get product details for this SPK
            $products = $plan->details()->select('product_name', 'quantity', 'product_barcode')->get();

            // Prepare notification data
            $notificationData = [
                'spk_code' => $plan->code,
                'total_qty' => $plan->total_qty,
                'planned_date' => Carbon::parse($plan->planned_date)->format('d/m/Y'),
                'type' => $plan->type,
                'warehouse' => $plan->warehouse,
                'created_by' => auth()->user()->name ?? 'System',
                'created_at' => $plan->created_at->format('d/m/Y H:i'),
                'products' => $products,
            ];

            // Get PICs from machine assignments
            $pics = $plan->machineAssignments()->pluck('pic')->unique()->toArray();

            // Send Email notification
            $this->sendEmailNotification($notificationData, $pics);
        }
    }

    private function sendEmailNotification($data, $pics)
    {
        try {
            // Set email destinations
            $emailAddresses = [
                'rezkaprama2@gmail.com',
                'Amihabibaturrahmii@gmail.com',
            ];

            Log::info('Attempting to send email for SPK: ' . $data['spk_code']);

            // Log current mail configuration
            Log::info('Current mail config:', [
                'mailer' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'username' => config('mail.mailers.smtp.username'),
                'encryption' => config('mail.mailers.smtp.encryption'),
                'from_address' => config('mail.from.address'),
                'from_name' => config('mail.from.name'),
            ]);

            // Send the actual notification email
            foreach ($emailAddresses as $emailAddress) {
                try {
                    Mail::send('emails.spk-notification', $data, function ($message) use ($emailAddress, $data) {
                        $message->to($emailAddress)
                            ->subject('SPK Baru Dibuat - ' . $data['spk_code'])
                            ->from(config('mail.from.address'), config('mail.from.name'))
                            ->replyTo(config('mail.from.address'));
                    });

                    Log::info("Email sent successfully to: {$emailAddress} for SPK: {$data['spk_code']}");
                } catch (\Exception $emailError) {
                    Log::error("Failed to send email to {$emailAddress}: " . $emailError->getMessage());
                    Log::error("Email error trace: " . $emailError->getTraceAsString());
                    throw $emailError;
                }
            }

            Log::info('All email notifications sent successfully for SPK: ' . $data['spk_code']);
        } catch (\Exception $e) {
            Log::error('Email notification failed for SPK: ' . $data['spk_code']);
            Log::error('Email error: ' . $e->getMessage());
            Log::error('Email error trace: ' . $e->getTraceAsString());

            // Don't rethrow - let the SPK creation succeed even if email fails
            // But log the error clearly
            Log::error('SPK created successfully but email notification failed');
        }
    }

    /**
     * Debug method untuk test email langsung dari controller
     * Tambahkan route sementara untuk testing
     */
    public function testEmailFromController()
    {
        try {
            Log::info('=== EMAIL DEBUG TEST START ===');

            // Test 1: Configuration check
            Log::info('Mail Configuration:', [
                'default' => config('mail.default'),
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'username' => config('mail.mailers.smtp.username'),
                'encryption' => config('mail.mailers.smtp.encryption'),
                'from_address' => config('mail.from.address'),
                'from_name' => config('mail.from.name'),
            ]);

            // Test 2: Simple email
            $testEmail = 'rezkaprama2@gmail.com';

            Mail::raw('Test email from controller - ' . now(), function ($message) use ($testEmail) {
                $message->to($testEmail)
                    ->subject('Controller Test Email - ' . now())
                    ->from(config('mail.from.address'), config('mail.from.name'));
            });

            Log::info('=== EMAIL DEBUG TEST SUCCESS ===');

            return response()->json([
                'success' => true,
                'message' => 'Test email sent successfully from controller',
                'timestamp' => now(),
                'config' => [
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'username' => config('mail.mailers.smtp.username'),
                    'from' => config('mail.from.address')
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('=== EMAIL DEBUG TEST FAILED ===');
            Log::error('Error: ' . $e->getMessage());
            Log::error('Trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Test email failed: ' . $e->getMessage(),
                'error' => $e->getMessage(),
                'config' => [
                    'host' => config('mail.mailers.smtp.host'),
                    'port' => config('mail.mailers.smtp.port'),
                    'username' => config('mail.mailers.smtp.username'),
                    'from' => config('mail.from.address')
                ]
            ]);
        }
    }

    /**
     * Method untuk test email dengan data SPK dummy
     */
    public function testSpkEmailTemplate()
    {
        try {
            Log::info('Testing SPK email template');

            // Dummy data for testing
            $dummyData = [
                'spk_code' => 'TEST-SPK-001',
                'total_qty' => 100,
                'planned_date' => '27/06/2025',
                'type' => 'Testing',
                'warehouse' => 'Test Warehouse',
                'created_by' => 'Test User',
                'created_at' => '27/06/2025 10:00',
                'products' => collect([
                    (object)[
                        'product_name' => 'Test Product 1',
                        'product_barcode' => 'TEST001',
                        'quantity' => 50
                    ],
                    (object)[
                        'product_name' => 'Test Product 2',
                        'product_barcode' => 'TEST002',
                        'quantity' => 50
                    ]
                ])
            ];

            $testEmail = 'rezkaprama2@gmail.com';

            Mail::send('emails.spk-notification', $dummyData, function ($message) use ($testEmail, $dummyData) {
                $message->to($testEmail)
                    ->subject('TEST - SPK Template - ' . $dummyData['spk_code'])
                    ->from(config('mail.from.address'), config('mail.from.name'));
            });

            Log::info('SPK email template test successful');

            return response()->json([
                'success' => true,
                'message' => 'SPK email template test sent successfully',
                'data' => $dummyData
            ]);
        } catch (\Exception $e) {
            Log::error('SPK email template test failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'SPK email template test failed: ' . $e->getMessage(),
                'error' => $e->getMessage()
            ]);
        }
    }

    public function getExistingPlans()
    {
        try {
            $plans = PlanManufakture::orderBy('created_at', 'desc')
                ->limit(50) // Limit to recent plans
                // ->get(['id', 'code', 'date', 'status', 'type', 'warehouse']);
                ->get();

            return response()->json([
                'success' => true,
                'data' => $plans
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getPlanDetails($id)
    {
        try {
            $plan = PlanManufakture::with(['details', 'machineAssignments.mesin'])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $plan
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function generateExtensionCode(Request $request)
    {
        try {
            $originalCode = $request->input('original_code');

            // Check if it already has an extension suffix
            if (preg_match('/(.*)-([A-Z])$/', $originalCode, $matches)) {
                $baseCode = $matches[1];
                $currentSuffix = $matches[2];

                // Get the next letter suffix
                $nextSuffix = chr(ord($currentSuffix) + 1);
            } else {
                // This is the first extension
                $baseCode = $originalCode;
                $nextSuffix = 'B'; // Original becomes A, new one is B
            }

            $newCode = $baseCode . '-' . $nextSuffix;

            return response()->json([
                'success' => true,
                'data' => [
                    'code' => $newCode,
                    'original_code' => $originalCode,
                    'base_code' => $baseCode
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function showVerification($id)
    {
        // Load the plan with details and related models
        $plan = PlanManufakture::with(['details'])->findOrFail($id);

        // Get the product ID from the first detail item
        $productId = $plan->details->first()->id_product ?? null;

        // Initialize the bomItems array for component data
        $bomItems = [];

        // If there's a product ID, pre-load the BOM data
        if ($productId) {
            $bomItems = BomItem::select(
                'm_bom_items.id',
                'm_bom_items.name as product_name',
                'm_bom_items.type',
                'm_bom_items.quantity',
                'm_bom_items.price_per_unit as price_buy_unit',
                'm_bom_items.total_price as price_buy',
                'm_bom_items.size',
                'm_bom_items.uom',
                'm_bom_items.color',
                'm_bom_items.bom_id',
                'm_bom_headers.product_id',
                'm_bom_headers.brand as kategori',
                'm_bom_headers.total_production_cost',
                'm_bom_headers.production_cost',
                'm_bom_headers.marketing_cost',
                'm_bom_headers.hpp'
            )
                ->leftJoin('m_bom_headers', 'm_bom_items.bom_id', '=', 'm_bom_headers.id')
                ->where('m_bom_headers.product_id', $productId)
                ->get();
        }

        return view('planmanufaktureb::verify-plan', compact('plan', 'bomItems', 'productId'));
    }

    public function updateMachine(Request $request, $id)
    {
        // Find the plan
        $plan = PlanManufakture::findOrFail($id);

        // Only allow updates if plan is completed
        if ($plan->status !== 'completed') {
            return redirect()->back()->with('error', 'Hanya rencana produksi dengan status completed yang dapat diupdate');
        }

        // Validate the request data
        // $request->validate([
        //     'new_machine_ids' => 'required|array',
        //     'new_machine_ids.*' => 'nullable|exists:machines,id',
        //     'update_all_pics' => 'array',
        // ]);

        DB::beginTransaction();

        try {
            // Loop through each old machine ID that needs to be updated
            foreach ($request->new_machine_ids as $oldMachineId => $newMachineId) {
                // Skip if new machine ID is empty or null
                if (empty($newMachineId)) {
                    continue;
                }

                // Check if we should update all PICs for this machine
                $updateAllPics = isset($request->update_all_pics[$oldMachineId]);

                if ($updateAllPics) {
                    // Update all assignments for this machine in t_manufacture_machine_assignments
                    DB::table('t_manufacture_machine_assignments')
                        ->where('plan_id', $plan->id)
                        ->where('machine_id', $oldMachineId)
                        ->update(['machine_id' => $newMachineId]);

                    // Update all corresponding records in m_plan_machine
                    DB::table('m_plan_machine')
                        ->where('plan_id', $plan->id)
                        ->where('machine_id', $oldMachineId)
                        ->update(['machine_id' => $newMachineId]);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Mesin berhasil diupdate');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Approve production plan
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function approve(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            // Find the production plan with details loaded
            $plan = PlanManufakture::with('machineAssignments', 'details')->findOrFail($id);
            // Check if plan is already processed
            if ($plan->status !== 'processing') {
                return response()->json([
                    'success' => false,
                    'message' => 'SPK ini sudah diproses sebelumnya.'
                ], 422);
            }
            // Generate unique work order code base
            $workOrderCodeBase = 'WO-' . $plan->code . '-' . now()->format('Ymd');
            // Get unique machines from assignments
            $uniqueMachines = $plan->machineAssignments->pluck('machine_id')->unique();
            // Prepare first detail (in case of multiple details)
            $firstDetail = $plan->details->first();
            // Calculate qty per machine (dividing total qty among machines)
            $qtyPerMachine = ceil($plan->total_qty / $uniqueMachines->count());

            // Create mapping of machine_id to work_order_id for later updates
            $machineToWorkOrderMap = [];

            // Create one work order per machine, not per PIC
            foreach ($uniqueMachines as $machineId) {
                // Get all PICs for this machine (for reference only)
                $machinePICs = $plan->machineAssignments
                    ->where('machine_id', $machineId)
                    ->pluck('pic')
                    ->filter()
                    ->implode(', ');
                // Create work order for this machine
                $workOrder = WorkOrder::create([
                    'production_plan_id' => $plan->id,
                    'work_order_code' => $workOrderCodeBase . '-M' . $machineId,
                    'total_qty_plan' => $qtyPerMachine,
                    'status' => 'knitting',
                    'id_proses' => 1,
                    'start_date' => $plan->planned_date,
                    'end_date' => $plan->planned_date,
                    'notes' => $plan->note . ($machinePICs ? "\nPICs: " . $machinePICs : ""),
                ]);

                $workOrderId = DB::table('t_work_orders')->insertGetId([
                    'production_plan_id' => $plan->id,
                    'work_order_code' => $workOrderCodeBase . '-M' . $machineId,
                    'total_qty_plan' => $qtyPerMachine,
                    'status' => 'knitting',
                    'id_proses' => 1,
                    'start_date' => $plan->planned_date,
                    'end_date' => $plan->planned_date,
                    'notes' => $plan->note . ($machinePICs ? "\nPICs: " . $machinePICs : ""),
                ]);

                // Store the mapping of machine_id to work_order_id
                $machineToWorkOrderMap[$machineId] = $workOrder->id;

                $machineToWorkOrderMap1[$machineId] = $workOrderId;

                // Create work order details
                $workOrderDetail = WorkOrderDetail::create([
                    'work_order_id' => $workOrder->id,
                    'product_name' => $firstDetail ? $firstDetail->product_name : null,
                    'id_product' => $firstDetail ? $firstDetail->id_product : null,
                    'product_barcode' => $firstDetail ? $firstDetail->product_barcode : null,
                    'qty_plan' => $qtyPerMachine,
                    'scheduled_date' => $plan->planned_date,
                    'status' => 'knitting',
                    'shift' => 1,
                ]);

                DB::table('t_work_order_details')->insert([
                    'work_order_id' => $workOrderId,
                    'product_name' => $firstDetail ? $firstDetail->product_name : null,
                    'id_product' => $firstDetail ? $firstDetail->id_product : null,
                    'product_barcode' => $firstDetail ? $firstDetail->product_barcode : null,
                    'qty_plan' => $qtyPerMachine,
                    'scheduled_date' => $plan->planned_date,
                    'status' => 'knitting',
                    'shift' => 1,
                ]);
            }

            // Update machine assignments with work_id based on machine_id
            foreach ($plan->machineAssignments as $assignment) {
                if (isset($machineToWorkOrderMap[$assignment->machine_id])) {
                    $assignment->work_id = $machineToWorkOrderMap[$assignment->machine_id];
                    $assignment->save();
                }
            }

            // After creating $machineToWorkOrderMap
            foreach ($plan->machineAssignments as $assignment) {
                if (isset($machineToWorkOrderMap[$assignment->machine_id])) {
                    // Directly insert into m_plan_machine table
                    DB::table('m_plan_machine')->insert([
                        // 'id' => $assignment->id, 
                        'plan_id' => $plan->id,
                        'work_order_id' => $machineToWorkOrderMap1[$assignment->machine_id],
                        'machine_id' => $assignment->machine_id,
                        'pic' => $assignment->pic,
                        // 'pic_qc' => $assignment->pic_qc,
                        // 'pic_sewing' => $assignment->pic_sewing,
                        // 'pic_setting' => $assignment->pic_setting,
                        // 'pic_lipatan' => $assignment->pic_lipatan,
                        // 'pic_packing' => $assignment->pic_packing,
                        // 'pic_order' => $assignment->pic_order,
                        // // Copy actual qty fields
                        // 'actual_qty_knitting' => $assignment->actual_qty_knitting,
                        // 'actual_qty_qc' => $assignment->actual_qty_qc,
                        // 'actual_qty_sewing' => $assignment->actual_qty_sewing,
                        // 'actual_qty_setting' => $assignment->actual_qty_setting,
                        // 'actual_qty_lipatan' => $assignment->actual_qty_lipatan,
                        // 'actual_qty_packing' => $assignment->actual_qty_packing,
                        // 'notes' => $assignment->notes,
                        // 'created_at' => now(),
                        // 'updated_at' => now(),
                        // // Copy BS and Majun qty fields
                        // 'bs_a_qty' => $assignment->bs_a_qty_knitting, // Consolidating BS qty fields
                        // 'bs_b_qty' => $assignment->bs_b_qty_knitting,
                        // 'bs_c_qty' => $assignment->bs_c_qty_knitting,
                        // 'majun_gram' => $assignment->majun_gram_knitting,
                        // 'bs_a_qty_qc' => $assignment->bs_a_qty_qc,
                        // 'bs_b_qty_qc' => $assignment->bs_b_qty_qc,
                        // 'bs_c_qty_qc' => $assignment->bs_c_qty_qc,
                        // 'majun_gram_qc' => $assignment->majun_gram_qc,
                        // 'bs_a_qty_sewing' => $assignment->bs_a_qty_sewing,
                        // 'bs_b_qty_sewing' => $assignment->bs_b_qty_sewing,
                        // 'bs_c_qty_sewing' => $assignment->bs_c_qty_sewing,
                        // 'majun_gram_sewing' => $assignment->majun_gram_sewing,
                        // 'bs_a_qty_setting' => $assignment->bs_a_qty_setting,
                        // 'bs_b_qty_setting' => $assignment->bs_b_qty_setting,
                        // 'bs_c_qty_setting' => $assignment->bs_c_qty_setting,
                        // 'majun_gram_setting' => $assignment->majun_gram_setting,
                        // 'bs_a_qty_lipatan' => $assignment->bs_a_qty_lipatan,
                        // 'bs_b_qty_lipatan' => $assignment->bs_b_qty_lipatan,
                        // 'bs_c_qty_lipatan' => $assignment->bs_c_qty_lipatan,
                        // 'majun_gram_lipatan' => $assignment->majun_gram_lipatan,
                        // 'bs_a_qty_packing' => $assignment->bs_a_qty_packing,
                        // 'bs_b_qty_packing' => $assignment->bs_b_qty_packing,
                        // 'bs_c_qty_packing' => $assignment->bs_c_qty_packing,
                        // 'majun_gram_packing' => $assignment->majun_gram_packing,
                        // 'warna' => $assignment->warna,
                        // 'ukuran' => $assignment->ukuran,
                        // 'target' => $assignment->target
                    ]);
                }
            }

            // Update plan status
            $plan->status = 'completed';
            $plan->status_note = $request->approval_notes;
            $plan->approved_by = auth()->id();
            $plan->approved_at = now();
            $plan->updated_by = auth()->id();
            $plan->save();

            DB::commit();
            return redirect()->route('planmanufaktureB.index')
                ->with('success', 'SPK Produksi berhasil disetujui dan Work Order telah dibuat.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Plan approval error: ' . $e->getMessage());
            return redirect()->route('planmanufaktureB.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Reject production plan
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function reject(Request $request, $id)
    {
        // Validate request
        $request->validate([
            'rejection_reason' => 'required|string|min:5'
        ]);

        DB::beginTransaction();
        try {
            $plan = PlanManufakture::findOrFail($id);

            // Check if plan is already processed
            if ($plan->status !== 'processing') {
                return response()->json([
                    'success' => false,
                    'message' => 'SPK ini sudah diproses sebelumnya.'
                ], 422);
            }

            // Update plan status
            $plan->status = 'cancelled';
            $plan->status_note = $request->rejection_reason;
            $plan->rejected_by = auth()->id();
            $plan->rejected_at = now();
            $plan->updated_by = auth()->id();
            $plan->save();

            // Log this action
            // activity()
            //     ->performedOn($plan)
            //     ->causedBy(auth()->user())
            //     ->withProperties([
            //         'action' => 'reject',
            //         'reason' => $request->rejection_reason
            //     ])
            //     ->log('SPK Produksi ditolak');

            DB::commit();

            return redirect()->route(' planmanufaktureB.index')
                ->with('success', 'SPK Produksi Telah Ditolak.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Plan rejection error: ' . $e->getMessage());

            return redirect()->route(' planmanufaktureB.index')
                ->with('error', 'Terjadi kesalahan.');
        }
    }

    public function bulkApprove(Request $request)
    {
        // Debug untuk melihat data yang diterima
        Log::info('Bulk approve request data:', $request->all());

        // Validasi dengan pengecekan yang lebih ketat - ganti nama tabel sesuai dengan yang ada di database
        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
            'approval_notes' => 'nullable|string|max:500'
        ]);

        DB::beginTransaction();
        try {
            $successCount = 0;
            $errorMessages = [];

            foreach ($request->ids as $planId) {
                try {
                    // Find the production plan with details loaded
                    $plan = PlanManufakture::with('machineAssignments', 'details')->find($planId);

                    if (!$plan) {
                        $errorMessages[] = "SPK ID {$planId} tidak ditemukan";
                        continue;
                    }

                    // Check if plan is already processed
                    if ($plan->status !== 'processing') {
                        $errorMessages[] = "SPK {$plan->code} sudah diproses sebelumnya";
                        continue;
                    }

                    // Generate unique work order code base
                    $workOrderCodeBase = 'WO-' . $plan->code . '-' . now()->format('Ymd');

                    // Get unique machines from assignments
                    $uniqueMachines = $plan->machineAssignments->pluck('machine_id')->unique();

                    // Prepare first detail (in case of multiple details)
                    $firstDetail = $plan->details->first();

                    // Calculate qty per machine (dividing total qty among machines)
                    $qtyPerMachine = ceil($plan->total_qty / max(1, $uniqueMachines->count()));

                    // Create mapping of machine_id to work_order_id for later updates
                    $machineToWorkOrderMap = [];
                    $machineToWorkOrderMap1 = [];

                    // Create one work order per machine
                    foreach ($uniqueMachines as $machineId) {
                        // Get all PICs for this machine
                        $machinePICs = $plan->machineAssignments
                            ->where('machine_id', $machineId)
                            ->pluck('pic')
                            ->filter()
                            ->implode(', ');

                        // Create work order for this machine
                        $workOrder = WorkOrder::create([
                            'production_plan_id' => $plan->id,
                            'work_order_code' => $workOrderCodeBase . '-M' . $machineId,
                            'total_qty_plan' => $qtyPerMachine,
                            'status' => 'knitting',
                            'id_proses' => 1,
                            'start_date' => $plan->planned_date,
                            'end_date' => $plan->planned_date,
                            'note' => $plan->note . ($machinePICs ? "\nPICs: " . $machinePICs : ""),
                        ]);

                        $workOrderId = DB::table('t_work_orders')->insertGetId([
                            'production_plan_id' => $plan->id,
                            'work_order_code' => $workOrderCodeBase . '-M' . $machineId,
                            'total_qty_plan' => $qtyPerMachine,
                            'status' => 'knitting',
                            'id_proses' => 1,
                            'start_date' => $plan->planned_date,
                            'end_date' => $plan->planned_date,
                            'note' => $plan->note . ($machinePICs ? "\nPICs: " . $machinePICs : ""),
                        ]);

                        // Store the mapping
                        $machineToWorkOrderMap[$machineId] = $workOrder->id;
                        $machineToWorkOrderMap1[$machineId] = $workOrderId;

                        // Create work order details
                        WorkOrderDetail::create([
                            'work_order_id' => $workOrder->id,
                            'product_name' => $firstDetail ? $firstDetail->product_name : null,
                            'id_product' => $firstDetail ? $firstDetail->id_product : null,
                            'product_barcode' => $firstDetail ? $firstDetail->product_barcode : null,
                            'qty_plan' => $qtyPerMachine,
                            'scheduled_date' => $plan->planned_date,
                            'status' => 'knitting',
                            'shift' => 1,
                        ]);

                        DB::table('t_work_order_details')->insert([
                            'work_order_id' => $workOrderId,
                            'product_name' => $firstDetail ? $firstDetail->product_name : null,
                            'id_product' => $firstDetail ? $firstDetail->id_product : null,
                            'product_barcode' => $firstDetail ? $firstDetail->product_barcode : null,
                            'qty_plan' => $qtyPerMachine,
                            'scheduled_date' => $plan->planned_date,
                            'status' => 'knitting',
                            'shift' => 1,
                        ]);
                    }

                    // Update machine assignments with work_id
                    foreach ($plan->machineAssignments as $assignment) {
                        if (isset($machineToWorkOrderMap[$assignment->machine_id])) {
                            $assignment->work_id = $machineToWorkOrderMap[$assignment->machine_id];
                            $assignment->save();

                            // Insert into m_plan_machine table
                            DB::table('m_plan_machine')->insert([
                                'plan_id' => $plan->id,
                                'work_order_id' => $machineToWorkOrderMap1[$assignment->machine_id],
                                'machine_id' => $assignment->machine_id,
                                'pic' => $assignment->pic,
                            ]);
                        }
                    }

                    // Update plan status
                    $plan->status = 'completed';
                    $plan->status_note = $request->approval_notes ?? 'Bulk approval';
                    $plan->approved_by = auth()->id();
                    $plan->approved_at = now();
                    $plan->updated_by = auth()->id();
                    $plan->save();

                    $successCount++;
                } catch (\Exception $e) {
                    Log::error('Individual plan approval error for ID ' . $planId . ': ' . $e->getMessage());
                    $errorMessages[] = "SPK ID {$planId}: " . $e->getMessage();
                }
            }

            DB::commit();

            // Prepare response message
            $message = "{$successCount} SPK berhasil disetujui";
            if (!empty($errorMessages)) {
                $message .= ". Errors: " . implode('; ', $errorMessages);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'approved_count' => $successCount,
                'total_count' => count($request->ids),
                'errors' => $errorMessages
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Bulk approval error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }

    public function bulkReject(Request $request)
    {
        // Debug untuk melihat data yang diterima
        Log::info('Bulk reject request data:', $request->all());

        $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
            'rejection_reason' => 'nullable|string|min:5|max:500'
        ]);

        DB::beginTransaction();
        try {
            $successCount = 0;
            $errorMessages = [];

            foreach ($request->ids as $planId) {
                try {
                    $plan = PlanManufakture::find($planId);

                    if (!$plan) {
                        $errorMessages[] = "SPK ID {$planId} tidak ditemukan";
                        continue;
                    }

                    // Check if plan is already processed
                    if ($plan->status !== 'processing') {
                        $errorMessages[] = "SPK {$plan->code} sudah diproses sebelumnya";
                        continue;
                    }

                    // Update plan status
                    $plan->status = 'cancelled';
                    $plan->status_note = $request->rejection_reason ?? 'Bulk rejection';
                    $plan->rejected_by = auth()->id();
                    $plan->rejected_at = now();
                    $plan->updated_by = auth()->id();
                    $plan->save();

                    $successCount++;
                } catch (\Exception $e) {
                    Log::error('Individual plan rejection error for ID ' . $planId . ': ' . $e->getMessage());
                    $errorMessages[] = "SPK ID {$planId}: " . $e->getMessage();
                }
            }

            DB::commit();

            // Prepare response message
            $message = "{$successCount} SPK berhasil ditolak";
            if (!empty($errorMessages)) {
                $message .= ". Errors: " . implode('; ', $errorMessages);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'rejected_count' => $successCount,
                'total_count' => count($request->ids),
                'errors' => $errorMessages
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Bulk rejection error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        try {
            // Get the plan with its details and machine assignments
            $plan = PlanManufakture::with(['details.mesin', 'machineAssignments'])
                ->findOrFail($id);

            // Get reference data
            $product = Product::where('id_category', 1)
                ->where('status', 'Active')->get();
            $mesin = Mesin::all();
            $mcLines = MesinLine::all();

            // Format plan data for the form
            $planData = [
                'id' => $plan->id,
                'date' => $plan->date,
                'code' => $plan->code,
                'planned_date' => $plan->planned_date,
                'type' => $plan->type,
                'warehouse' => $plan->warehouse,
                'note' => $plan->note,
                'total_qty' => $plan->total_qty,
                'total_hpp' => $plan->total_hpp,
                'status' => $plan->status,
                'parent_id' => $plan->parent_id,
            ];

            // Format items data
            $items = $plan->details->map(function ($detail) {
                return [
                    'id' => $detail->id,
                    'product_id' => $detail->id_product,
                    'product_name' => $detail->product_name,
                    'product_code' => $detail->product_barcode,
                    'quantity' => $detail->quantity,
                    'scheduled_date' => $detail->scheduled_date,
                    'notes' => $detail->notes,
                ];
            });

            // Format machine assignments
            // $machineAssignments = [];
            // $machinePICs = [];

            // foreach ($plan->machineAssignments as $assignment) {
            //     $machineId = $assignment->machine_id;

            //     if (!in_array($machineId, $machineAssignments)) {
            //         $machineAssignments[] = $machineId;
            //     }

            //     if (!isset($machinePICs[$machineId])) {
            //         $machinePICs[$machineId] = [];
            //     }

            //     $machinePICs[$machineId][] = [
            //         'id' => $assignment->id,
            //         'pic' => $assignment->pic,
            //         'pic_order' => $assignment->pic_order
            //     ];
            // }

            // Format machine assignments dari details
            $machineAssignments = [];
            $machinePICs = [];

            foreach ($plan->details as $detail) {
                if ($detail->id_mc) {
                    $machineId = $detail->id_mc;
                    if (!in_array($machineId, $machineAssignments)) {
                        $machineAssignments[] = $machineId;
                    }
                }
            }

            // Handle machine assignments jika ada
            foreach ($plan->machineAssignments as $assignment) {
                $machineId = $assignment->machine_id;
                if (!isset($machinePICs[$machineId])) {
                    $machinePICs[$machineId] = [];
                }
                $machinePICs[$machineId][] = [
                    'id' => $assignment->id,
                    'pic' => $assignment->pic,
                    'pic_order' => $assignment->pic_order
                ];
            }

            // Sort PICs by order
            foreach ($machinePICs as $machineId => $pics) {
                usort($machinePICs[$machineId], function ($a, $b) {
                    return $a['pic_order'] - $b['pic_order'];
                });
            }

            return view('planmanufaktureb::edit', compact(
                'plan',
                'planData',
                'items',
                'machineAssignments',
                'machinePICs',
                'product',
                'mesin',
                'mcLines'
            ));
        } catch (\Exception $e) {
            Log::error('Error in edit function: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading edit form: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'date' => 'required|date',
                'type' => 'required|string',
                'planned_date' => 'required|date',
            ]);

            // Get the existing plan
            $plan = PlanManufakture::findOrFail($id);

            // Check if plan can be updated (only allow certain statuses)
            if (!in_array($plan->status, ['draft', 'processing', 'revisi'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'SPK dengan status ' . $plan->status . ' tidak dapat diubah'
                ], 422);
            }

            // Parse items JSON
            $items = json_decode($request->items, true);
            if (empty($items)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No items selected'
                ], 422);
            }

            // Parse machine IDs and PICs
            $machineIds = json_decode($request->mc_ids, true);
            $machinePICs = json_decode($request->machine_pics, true);

            Log::info('SPK Update Started', [
                'plan_id' => $id,
                'items_count' => count($items),
                'total_qty' => array_sum(array_column($items, 'quantity'))
            ]);

            // Calculate totals
            $totalQty = array_sum(array_column($items, 'quantity'));

            // Update the main plan record
            $plan->update([
                'date' => $request->date,
                'total_qty' => $totalQty,
                'total_hpp' => $request->total_hpp,
                'planned_date' => $request->planned_date,
                'type' => $request->type,
                'warehouse' => $request->warehouse,
                'note' => $request->note,
                'mc_id' => $machineIds[0] ?? null,
                'updated_at' => now(),
            ]);

            // Delete existing machine assignments
            $plan->machineAssignments()->delete();

            // Create new machine assignments and PICs
            if (!empty($machineIds)) {
                foreach ($machineIds as $machineId) {
                    $pics = $machinePICs[$machineId] ?? [];

                    if (is_array($pics) && count($pics) > 0) {
                        foreach ($pics as $index => $pic) {
                            if (!empty($pic)) {
                                $plan->machineAssignments()->create([
                                    'machine_id' => $machineId,
                                    'pic' => $pic,
                                    'pic_order' => $index + 1
                                ]);
                            }
                        }
                    } else if (!empty($pics) && is_string($pics)) {
                        $plan->machineAssignments()->create([
                            'machine_id' => $machineId,
                            'pic' => $pics,
                            'pic_order' => 1
                        ]);
                    }
                }
            }

            // Delete existing plan details
            $plan->details()->delete();

            // Create new plan details
            foreach ($items as $item) {
                $plan->details()->create([
                    'id_product' => $item['product_id'],
                    'id_mc' => $machineIds[0] ?? null,
                    'product_name' => $item['product_name'],
                    'product_barcode' => $item['product_code'],
                    'quantity' => $item['quantity'],
                    'scheduled_date' => $item['scheduled_date'],
                    'notes' => $item['notes'],
                ]);
            }

            DB::commit();

            // ========== NOTIFICATION SECTION ==========
            // Send notifications after successful SPK update
            // try {
            //     $this->sendSpkUpdateNotifications($plan, $request);
            // } catch (\Exception $e) {
            //     // Don't fail the whole operation if notification fails
            //     Log::error('Failed to send SPK update notifications: ' . $e->getMessage());
            //     Log::error('SPK update notification error trace: ' . $e->getTraceAsString());
            // }

            Log::info('SPK Update Completed', [
                'plan_id' => $id,
                'total_qty' => $totalQty
            ]);

            return response()->json([
                'success' => true,
                'message' => 'SPK berhasil diperbarui',
                'data' => $plan->fresh(['details', 'machineAssignments'])
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('SPK update error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Send notifications for SPK updates
     * @param PlanManufakture $plan
     * @param Request $request
     * @return void
     */
    private function sendSpkUpdateNotifications($plan, $request)
    {
        try {
            // Get all PICs from machine assignments
            $pics = $plan->machineAssignments->pluck('pic')->filter()->unique();

            // Prepare notification data
            $notificationData = [
                'title' => 'SPK Diperbarui',
                'message' => "SPK {$plan->code} telah diperbarui",
                'plan_id' => $plan->id,
                'plan_code' => $plan->code,
                'updated_by' => auth()->user()->name ?? 'System',
                'updated_at' => now()->format('Y-m-d H:i:s'),
                'type' => 'spk_update'
            ];

            // Send notifications to PICs
            foreach ($pics as $pic) {
                // Add your notification logic here
                // Example: Notification::send($pic, new SpkUpdateNotification($notificationData));
            }

            Log::info('SPK update notifications sent', [
                'plan_id' => $plan->id,
                'recipients' => $pics->toArray()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send SPK update notifications: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get plan data for editing (AJAX endpoint)
     * @param int $id
     * @return JsonResponse
     */
    public function getPlanData($id)
    {
        try {
            $plan = PlanManufakture::with(['details', 'machineAssignments.machine'])
                ->findOrFail($id);

            $data = [
                'plan' => $plan,
                'items' => $plan->details->map(function ($detail) {
                    return [
                        'id' => $detail->id,
                        'product_id' => $detail->id_product,
                        'product_name' => $detail->product_name,
                        'product_code' => $detail->product_barcode,
                        'quantity' => $detail->quantity,
                        'scheduled_date' => $detail->scheduled_date,
                        'notes' => $detail->notes,
                    ];
                }),
                'machine_assignments' => $plan->machineAssignments->groupBy('machine_id'),
            ];

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error loading plan data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */

    public static function generateFaktur()
    {
        $year = date('y'); // Ambil 2 digit terakhir tahun
        $month = date('m'); // Ambil 2 digit bulan

        // Ambil semua nomor SPK berdasarkan format dengan atau tanpa suffix
        // Pattern akan mencari format: XXXX/MM/YY/SPK atau XXXX/MM/YY/SPK-X
        $latest = PlanManufakture::where('code', 'LIKE', "%/{$month}/{$year}/SPK%")
            ->get()
            ->map(function ($item) {
                // Extract nomor urut dari setiap kode
                $parts = explode('/', $item->code);
                if (count($parts) >= 4) {
                    // Ambil bagian terakhir dan pisahkan dari suffix jika ada
                    $lastPart = $parts[3]; // SPK atau SPK-A, SPK-B, dst
                    $spkPart = explode('-', $lastPart)[0]; // Ambil bagian 'SPK' saja

                    if ($spkPart === 'SPK') {
                        return intval($parts[0]); // Return nomor urut
                    }
                }
                return 0;
            })
            ->filter(function ($value) {
                return $value > 0;
            });

        // Cari nomor urut terbesar
        $maxNumber = $latest->isEmpty() ? 0 : $latest->max();

        // Tentukan nomor urut baru
        $newCode = $maxNumber + 1;

        // Format nomor urut dengan 4 digit (contoh: 0001)
        $formattedCode = sprintf('%04d', $newCode);

        // Buat kode baru dengan format yang diinginkan
        $kodeSPK = "{$formattedCode}/{$month}/{$year}/SPK";

        return response()->json(['code' => $kodeSPK]);
    }

    // Method tambahan untuk generate SPK dengan suffix
    public static function generateFakturWithSuffix($suffix = 'A')
    {
        $year = date('y'); // Ambil 2 digit terakhir tahun
        $month = date('m'); // Ambil 2 digit bulan

        // Ambil semua nomor SPK berdasarkan format dengan atau tanpa suffix
        $latest = PlanManufakture::where('code', 'LIKE', "%/{$month}/{$year}/SPK%")
            ->get()
            ->map(function ($item) {
                $parts = explode('/', $item->code);
                if (count($parts) >= 4) {
                    $lastPart = $parts[3];
                    $spkPart = explode('-', $lastPart)[0];

                    if ($spkPart === 'SPK') {
                        return intval($parts[0]);
                    }
                }
                return 0;
            })
            ->filter(function ($value) {
                return $value > 0;
            });

        // Cari nomor urut terbesar
        $maxNumber = $latest->isEmpty() ? 0 : $latest->max();

        // Tentukan nomor urut baru
        $newCode = $maxNumber + 1;

        // Format nomor urut dengan 4 digit
        $formattedCode = sprintf('%04d', $newCode);

        // Buat kode baru dengan suffix
        $kodeSPK = "{$formattedCode}/{$month}/{$year}/SPK-{$suffix}";

        return response()->json(['code' => $kodeSPK]);
    }

    // Method untuk mendapatkan nomor urut berikutnya berdasarkan SPK yang sudah ada
    public static function getNextSequenceNumber()
    {
        $year = date('y');
        $month = date('m');

        // Ambil semua SPK untuk bulan dan tahun ini
        $existingCodes = PlanManufakture::where('code', 'LIKE', "%/{$month}/{$year}/SPK%")
            ->pluck('code')
            ->map(function ($code) {
                // Extract nomor urut dari format XXXX/MM/YY/SPK atau XXXX/MM/YY/SPK-X
                $parts = explode('/', $code);
                if (count($parts) >= 4 && strpos($parts[3], 'SPK') === 0) {
                    return intval($parts[0]);
                }
                return 0;
            })
            ->filter(function ($value) {
                return $value > 0;
            });

        // Return nomor selanjutnya
        return $existingCodes->isEmpty() ? 1 : $existingCodes->max() + 1;
    }

    // public static function generateFaktur()
    // {
    //     $year = date('y'); // Ambil 2 digit terakhir tahun
    //     $month = date('m'); // Ambil 2 digit bulan

    //     // Ambil nomor urut terbesar berdasarkan format kode baru
    //     $latest = PlanManufakture::where('code', 'LIKE', "%/%/{$year}/SPK")
    //         ->orderByRaw("CAST(SUBSTRING_INDEX(code, '/', 1) AS UNSIGNED) DESC")
    //         ->first();

    //     // Tentukan nomor urut baru
    //     $newCode = $latest ? intval(explode('/', $latest->code)[0]) + 1 : 1;

    //     // Format nomor urut dengan 4 digit (contoh: 0001)
    //     $formattedCode = sprintf('%04d', $newCode);

    //     // Buat kode baru dengan format yang diinginkan
    //     $kodeSPK = "{$formattedCode}/{$month}/{$year}/SPK";

    //     return response()->json(['code' => $kodeSPK]);
    // }

    /**
     * Get product details for the selected product.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getMachineInfo($id)
    {
        // Ambil data mesin dari database
        $machine = DB::table('m_mc')
            ->select('m_mc_line.type_mc', 'm_mc_line.target', 'm_mc_line.rpm', 'm_mc_line.ukuran')
            ->join('m_mc_line', 'm_mc.id_mc_line', '=', 'm_mc_line.id')
            ->where('m_mc.id', $id)
            ->first();

        // Return response JSON
        return response()->json($machine);
    }

    /**
     * Get product details for the selected product.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getProductDetails(Request $request)
    {
        $request->validate([
            'product_id' => 'required|numeric|min:1'
        ]);

        $productId = $request->input('product_id');
        $productDetails = Product::where('id', $productId)->get();

        $html = '';
        foreach ($productDetails as $detail) {
            $html .= '<tr class="detail-row" data-product-id="' . $detail->id . '">';
            $html .= '<td class="align-middle text-center" style="display: none;"><input type="text" name="id_product_detail[]" class="form-control product_id" value="' . $detail->id . '" readonly ></td>';
            $html .= '<td class="align-middle text-center" style="width: 220px;"><input hidden="" type="text" class="form-control" name="product_name_detail[]" value="' . $detail->name . '" readonly >' . $detail->name . '</td>';
            $html .= '<td class="align-middle text-center"><input hidden="" type="text" class="form-control" name="product_barcode_detail[]" value="' . $detail->barcode . '" readonly >' . $detail->barcode . '</td>';
            $html .= '<td class="align-middle text-center" style="width: 150px;">
            <div class="input-group d-flex justify-content-center">
                <input name="quantity_detail[]" type="number" class="form-control" min="1">
            </div></td>';
            $html .= '<td class="align-middle text-center" style="width: 100px;">
            <input type="number" 
                   class="form-control" 
                   name="spk_division[]" 
                   min="1" 
                   step="1" 
                   value="1" 
                   placeholder="Jumlah SPK">
        </td>';
            $html .= '<td class="align-middle text-center">
            <span class="qty-per-spk text-info font-weight-bold">-</span>
        </td>';
            // $html .= '<td class="align-middle text-center"> Lusin </td>';
            $html .= '<td class="align-middle text-center" style="width: 180px;"><input type="text" class="form-control" name="notes_detail[]" ></td>';
            $html .= '<td class="align-middle text-center"><button type="button" class="btn btn-danger btn-remove-detail"><i class="ph-trash"></i></button></td>';
            $html .= '</tr>';
        }

        return response($html);
    }

    // public function getProductDetails(Request $request)
    // {
    //     $request->validate([
    //         'product_id' => 'required|numeric|min:1'
    //     ]);

    //     $productId = $request->input('product_id');
    //     $productDetails = Product::where('id', $productId)->get();

    //     $html = '';
    //     foreach ($productDetails as $detail) {
    //         $html .= '<tr class="detail-row" data-product-id="' . $detail->id . '">';
    //         $html .= '<td class="align-middle text-center" style="display: none;"><input type="text" name="id_product_detail[]" class="form-control product_id" value="' . $detail->id . '" readonly ></td>';
    //         $html .= '<td class="align-middle text-center" style="width: 220px;"><input hidden="" type="text" class="form-control" name="product_name_detail[]" value="' . $detail->name . '" readonly >' . $detail->name . '</td>';
    //         $html .= '<td class="align-middle text-center"><input hidden="" type="text" class="form-control" name="product_barcode_detail[]" value="' . $detail->barcode . '" readonly >' . $detail->barcode . '</td>';
    //         $html .= '<td class="align-middle text-center" style="width: 150px;">
    //         <div class="input-group d-flex justify-content-center">
    //             <input name="quantity_detail[]" type="number" class="form-control" min="1">
    //         </div></td>';
    //         $html .= '<td class="align-middle text-center"> Lusin </td>';
    //         $html .= '<td class="align-middle text-center" style="width: 180px;"><input type="text" class="form-control" name="notes_detail[]" ></td>';
    //         $html .= '<td class="align-middle text-center"><button type="button" class="btn btn-danger btn-remove-detail"><i class="ph-trash"></i></button></td>';
    //         $html .= '</tr>';
    //     }

    //     return response($html);
    // }

    // public function getProductDetails(Request $request)
    // {
    //     $request->validate([
    //         'product_id' => 'required|numeric|min:1'
    //     ]);

    //     $productId = $request->input('product_id');
    //     $productDetails = Product::where('id', $productId)->get();

    //     $html = '';
    //     $counter = 1; // Counter untuk nomor urut

    //     foreach ($productDetails as $detail) {
    //         $html .= '<tr class="product-detail-row" data-product-id="' . $detail->id . '">';
    //         $html .= '<td class="text-center">' . $counter . '</td>';
    //         $html .= '<td>' . htmlspecialchars($detail->name) . '</td>';
    //         $html .= '<td>' . htmlspecialchars($detail->barcode) . '</td>';
    //         $html .= '<td>';
    //         $html .= '<div class="input-group">';
    //         $html .= '<input type="number" class="form-control qty-input" name="quantities[]" value="1" min="1" data-product-id="' . $detail->id . '">';
    //         $html .= '<div class="input-group-append">';
    //         $html .= '<span class="input-group-text">Lusin</span>';
    //         $html .= '</div>';
    //         $html .= '</div>';
    //         $html .= '</td>';
    //         $html .= '<td class="text-center">';
    //         $html .= '<button type="button" class="btn btn-danger btn-sm remove-product" data-product-id="' . $detail->id . '">';
    //         $html .= '<i class="fas fa-trash"></i> Hapus';
    //         $html .= '</button>';
    //         $html .= '</td>';
    //         $html .= '</tr>';

    //         $counter++;
    //     }

    //     return response()->json([
    //         'success' => true,
    //         'html' => $html,
    //         'message' => 'Product details loaded successfully'
    //     ]);
    // }

    /**
     * Get BOM details for the selected product.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getBomDetails(Request $request)
    {
        $request->validate([
            'product_id' => 'required|numeric|min:1'
        ]);

        $productId = $request->input('product_id');

        $bomDetails = BomItem::select(
            'm_bom_items.id',
            'm_bom_items.name as product_name',
            'm_bom_items.type',
            'm_bom_items.quantity',
            'm_bom_items.price_per_unit as price_buy_unit',
            'm_bom_items.total_price as price_buy',
            'm_bom_items.size',
            'm_bom_items.uom',
            'm_bom_items.color',
            'm_bom_items.bom_id',
            'm_bom_headers.product_id',
            'm_bom_headers.brand as kategori',
            'm_bom_headers.total_production_cost',
            'm_bom_headers.production_cost',
            'm_bom_headers.marketing_cost',
            'm_bom_headers.hpp'
        )
            ->leftJoin('m_bom_headers', 'm_bom_items.bom_id', '=', 'm_bom_headers.id')
            ->where('m_bom_headers.product_id', $productId)
            ->get();

        if ($bomDetails->isEmpty()) {
            return response(null);
        }

        $html = '';
        $grandTotal = 0;
        $grandTotalLs = 0;

        foreach ($bomDetails as $detail) {
            $quantity = $detail->quantity;
            $totalPriceLusin = $detail->price_buy_unit;
            $grandTotalLs += $totalPriceLusin;

            // Format number
            // $formattedQuantity = strpos($quantity, '.') 
            //     ? str_replace('.', ',', rtrim(rtrim(number_format($quantity, 2, ',', ''), '0'), ',')) 
            //     : $quantity;
            $formattedQuantity = number_format($quantity, 0, '', '');

            $html .= '<tr class="detailkomponen-row" data-product-id="' . $detail->id . '">';
            $html .= '<input type="text" name="existing_component_id[]" value="' . $detail->id . '">';
            $html .= '<td class="align-middle text-center" style="display: none;"><input type="text" name="id_product_bom_detail[]" class="form-control product_id" value="' . $detail->product_id . '" readonly ></td>';
            $html .= '<td class="align-middle text-center" style="width: 220px;"><input type="hidden" class="form-control" name="product_name_bom_detail[]" value="' . $detail->product_name . '" readonly >' . $detail->product_name . '</td>';

            if ($detail->color === null || $detail->color === '') {
                $html .= '<td class="align-middle text-center">-</td>';
            } else {
                $html .= '<td class="align-middle text-center"><input type="hidden" class="form-control" name="color_bom_detail[]" value="' . $detail->color . '" readonly >' . $detail->color . '</td>';
            }

            if ($detail->size === null || $detail->size === '') {
                $html .= '<td class="align-middle text-center">-</td>';
            } else {
                $html .= '<td class="align-middle text-center"><input type="hidden" class="form-control" name="size_bom_detail[]" value="' . $detail->size . '" readonly >' . $detail->size . '</td>';
            }

            if ($detail->quantity === null || $detail->quantity === '') {
                $html .= '<td class="align-middle text-center">-</td>';
            } else {
                $html .= '<td class="align-middle text-center"><input type="hidden" class="form-control" name="quantity_bom_detail[]" value="' . $detail->quantity . '" readonly ><span class="badge-light-info">' . $detail->quantity . ' </span></td>';
            }

            $html .= '<td class="align-middle text-center" ><input type="hidden" class="form-control" name="uom_bom_detail[]" value="' . $detail->uom . '" readonly > ' . $detail->uom . '</td>';
            $html .= '<td class="align-middle text-center"><input type="hidden" class="form-control" name="price_per_unit_bom_detail[]" value="' . $detail->price_buy_unit . '" readonly >Rp. ' . number_format($detail->price_buy_unit, 0, ',', '.') . '</td>';

            $html .= '<td class="align-middle text-center"><button disabled type="button" class="btn btn-danger btn-remove-detail"><i class="ph-trash"></i></button></td>';
            $html .= '</tr>';
        }

        // Get the last detail for production and marketing costs
        $lastDetail = $bomDetails->last();

        // Biaya Produksi
        $html .= '<tr class="detailkomponen-row">';
        $html .= '<td class="text-center" style="width: 220px;">Biaya Produksi</td>';
        $html .= '<td class="text-center"> - </td>';
        $html .= '<td class="text-center"> - </td>';
        $html .= '<td class="text-center"> - </td>';
        $html .= '<td class="text-center"> - </td>';
        $html .= '<td class="text-center"><input type="hidden" class="form-control" name="production_cost[]" value="' . $lastDetail->production_cost . '" readonly >' . 'Rp. ' . number_format($lastDetail->production_cost, 0, ',', '.') . '</td>';
        $html .= '<td class="align-middle text-center"><button disabled type="button" class="btn btn-danger btn-remove-item"><i class="ph-trash"></i></button></td>';
        $html .= '</tr>';

        // Biaya Marketing
        $html .= '<tr class="detailkomponen-row">';
        $html .= '<td class="text-center" style="width: 220px;">Biaya Marketing (Rak)</td>';
        $html .= '<td class="text-center"> - </td>';
        $html .= '<td class="text-center"> - </td>';
        $html .= '<td class="text-center"> - </td>';
        $html .= '<td class="text-center"> - </td>';
        $html .= '<td class="text-center"><input type="hidden" class="form-control" name="marketing_cost[]" value="' . $lastDetail->marketing_cost . '" readonly >' . 'Rp. ' . number_format($lastDetail->marketing_cost, 0, ',', '.') . '</td>';
        $html .= '<td class="align-middle text-center"><button disabled type="button" class="btn btn-danger btn-remove-item"><i class="ph-trash"></i></button></td>';
        $html .= '</tr>';

        $hppFormatted = 'Rp. ' . number_format($lastDetail->hpp, 0, ',', '.');
        $totalProductionCostFormatted = 'Rp. ' . number_format($lastDetail->total_production_cost, 0, ',', '.');
        $productionCostFormatted = 'Rp. ' . number_format($lastDetail->production_cost, 0, ',', '.');
        $marketingCostFormatted = 'Rp. ' . number_format($lastDetail->marketing_cost, 0, ',', '.');

        $html .= '<tr>';
        $html .= '<td colspan="5" class="text-right"><strong>Hpp / Lusin :</strong></td>';
        $html .= '<td colspan="2" class="text-center"><input type="hidden" class="form-control" id="hpp_bahan_baku" name="hpp_bahan_baku" value="' . $lastDetail->hpp . '" readonly ><strong>' . $hppFormatted . ' (ls) </strong></td>';
        $html .= '</tr>';

        $html .= '<tr>';
        $html .= '<td colspan="5" class="text-right"><strong>Jumlah Produksi:</strong></td>';
        $html .= '<td colspan="2" class="text-center"><span class="badge-light-primary" id="total_qty_display"></span><strong> Lusin</strong></td>';
        $html .= '</tr>';

        $html .= '<tr>';
        $html .= '<td colspan="5" class="text-right"><strong>Total Hpp Bahan Baku:</strong></td>';
        $html .= '<td colspan="2" class="text-center"><strong id="total_hpp_display"></strong></td>';
        $html .= '</tr>';

        return response($html);
    }

    /**
     * Get process list.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getProcess(Request $request)
    {
        $processes = BomProcess::select('id_process', 'name')->get();

        if ($processes->isEmpty()) {
            return response(null);
        }

        $html = '';
        foreach ($processes as $process) {
            $html .= '<tr class="detailkomponen-row" data-id_process="' . $process->id_process . '">';
            $html .= '<input type="text" name="id_process[]" value="' . $process->id_process . '">';
            $html .= '<td class="text-center" style="display: none;"><input type="hidden" name="process_id_component[]" class="form-control product_id" value="' . $process->id_process . '" readonly ></td>';
            $html .= '<td class="text-center" style="width: 80%;"><input type="hidden" class="form-control" name="component_name_process[]" value="' . $process->name . '" readonly >' . $process->name . '</td>';
            $html .= '<td class="align-middle text-center" style="width: 20%;"><button disabled type="button" class="btn btn-danger btn-remove-detail"><i class="ph-trash"></i></button></td>';
            $html .= '</tr>';
        }

        return response($html);
    }

    /**
     * Get BOM material details for the selected product.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getSpecifications(Request $request)
    {
        $productId = $request->input('product_id');

        // Mengambil data spesifikasi dari tabel m_bom_spk berdasarkan product_id
        $specs = DB::table('m_bom_spk')
            ->where('product_id', $productId)
            ->first();

        return response()->json($specs);
    }

    /**
     * Get BOM material details for the selected product.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getBomMaterial(Request $request)
    {
        $request->validate([
            'product_id' => 'required|numeric|min:1'
        ]);

        $productId = $request->input('product_id');
        $bomMaterial = BomSpk::where('product_id', $productId)->get();

        if ($bomMaterial->isEmpty()) {
            return response(null);
        }

        $html = '';
        foreach ($bomMaterial as $value) {
            $html .= '<tr class="detailMaterial-row">';
            $html .= '<td><input type="text" class="form-control" disabled name="jenis[]" value="SPANDEX"></td>';
            $html .= '<td><input type="text" class="form-control" disabled name="warna[]" value="' . $value->spandex_1 . '" placeholder="Warna"></td>';
            $html .= '<td><input type="number" class="form-control" disabled name="jumlah[]" value="' . $value->qty_spandex_1 . '" value="jumlah"></td>';
            $html .= '<td class="text-center">
                            <button type="button" class="btn btn-danger remove-bahan" disabled><i class="ph-trash ph-sm"></i></button>
                        </td>';
            $html .= '</tr>';

            if ($value->spandex_2 !== null) {
                $html .= '<tr class="detailMaterial-row">';
                $html .= '<td><input type="text" class="form-control" disabled name="jenis[]" value="SPANDEX"></td>';
                $html .= '<td><input type="text" class="form-control" disabled name="warna[]" value="' . $value->spandex_2 . '" placeholder="Warna"></td>';
                $html .= '<td><input type="number" class="form-control" disabled name="jumlah[]" value="' . $value->qty_spandex_2 . '" value="jumlah"></td>';
                $html .= '<td class="text-center">
                            <button type="button" class="btn btn-danger remove-bahan" disabled><i class="ph-trash ph-sm"></i></button>
                        </td>';
                $html .= '</tr>';
            }

            $html .= '<tr class="detailMaterial-row">';
            $html .= '<td><input type="text" class="form-control" disabled name="jenis[]" value="KARET"></td>';
            $html .= '<td><input type="text" class="form-control" disabled name="warna[]" value="' . $value->karet . '" placeholder="Warna"></td>';
            $html .= '<td><input type="number" class="form-control" disabled name="jumlah[]" value="' . $value->qty_karet . '" value="jumlah"></td>';
            $html .= '<td class="text-center">
                            <button type="button" class="btn btn-danger remove-bahan" disabled><i class="ph-trash ph-sm"></i></button>
                        </td>';
            $html .= '</tr>';

            // Add other material rows conditionally
            $this->addMaterialRow($html, $value->nylon_1, $value->qty_nylon_1, 'NYLON');
            $this->addMaterialRow($html, $value->pe_1, $value->qty_pe_1, 'PE');
            $this->addMaterialRow($html, $value->pe_2, $value->qty_pe_2, 'PE');
            $this->addMaterialRow($html, $value->pe_3, $value->qty_pe_3, 'PE');
            $this->addMaterialRow($html, $value->nylon_skc_1, $value->qty_nylon_skc_1, 'NYLON SKC');
            $this->addMaterialRow($html, $value->nylon_skc_2, $value->qty_nylon_skc_2, 'NYLON SKC');
            $this->addMaterialRow($html, $value->nylon_skc_3, $value->qty_nylon_skc_3, 'NYLON SKC');
            $this->addMaterialRow($html, $value->nylon_skc_4, $value->qty_nylon_skc_4, 'NYLON SKC');
        }

        return response($html);
    }

    /**
     * Helper method to add material row if material exists
     *
     * @param string &$html HTML string to append to
     * @param mixed $material Material value
     * @param mixed $quantity Quantity value
     * @param string $type Material type
     * @return void
     */
    private function addMaterialRow(&$html, $material, $quantity, $type)
    {
        if ($material !== null) {
            $html .= '<tr class="detailMaterial-row">';
            $html .= '<td><input type="text" class="form-control" disabled name="jenis[]" value="' . $type . '"></td>';
            $html .= '<td><input type="text" class="form-control" disabled name="warna[]" value="' . $material . '" placeholder="Warna"></td>';
            $html .= '<td><input type="number" class="form-control" disabled name="jumlah[]" value="' . $quantity . '" value="jumlah"></td>';
            $html .= '<td class="text-center">
                        <button type="button" class="btn btn-danger remove-bahan" disabled><i class="ph-trash ph-sm"></i></button>
                    </td>';
            $html .= '</tr>';
        }
    }

    // used print single
    public function printPDF($id)
    {
        // Load plan with all required relations
        $plan = PlanManufakture::with([
            'details.product',
            'machineAssignments.mesin.mesinLine'
        ])->findOrFail($id);

        // Get unique machines from assignments
        $uniqueMachines = $plan->machineAssignments->pluck('machine_id')->unique();

        // Calculate qty per machine (dividing total qty among machines)
        $qtyPerMachine = ceil($plan->total_qty / $uniqueMachines->count());

        // Load associated work orders if plan is completed
        $workOrders = collect([]);
        if ($plan->status === 'completed') {
            $workOrders = WorkOrder::where('production_plan_id', $plan->id)->get();

            // Map work orders to machines - distribute evenly
            $workOrdersByMachine = [];
            $machineCount = $uniqueMachines->count();

            if ($machineCount > 0) {
                // Group work orders by machine
                foreach ($uniqueMachines as $index => $machineId) {
                    // Calculate start and end indexes for slicing the work orders
                    $workOrderCount = $workOrders->count();
                    $perMachine = ceil($workOrderCount / $machineCount);
                    $start = $index * $perMachine;
                    $end = min(($index + 1) * $perMachine, $workOrderCount);

                    // Slice the work orders and assign to this machine
                    $machineWorkOrders = $workOrders->slice($start, $end - $start);

                    // Generate QR codes for these work orders
                    $machineWorkOrders = $machineWorkOrders->map(function ($wo) {
                        // Create renderer for QR code
                        $renderer = new ImageRenderer(
                            new RendererStyle(100),
                            new SvgImageBackEnd()
                        );

                        $writer = new Writer($renderer);

                        // PERBAIKAN: Ubah URL QR code ke route yang benar
                        $qrUrl = route('workorders.process.form', [
                            'id' => $wo->id,
                            'process' => 'knitting'
                        ]);

                        // Create QR code dan get as string
                        $qrcode = base64_encode($writer->writeString($qrUrl));

                        $wo->qrcode_base64 = $qrcode;
                        $wo->qr_url = $qrUrl; // Tambahkan property URL
                        return $wo;
                    });

                    $workOrdersByMachine[$machineId] = $machineWorkOrders;
                }
            }
        }

        // Rest of your code remains the same
        $productId = null;
        $productName = null;
        if ($plan->details->isNotEmpty()) {
            $productId = $plan->details->first()->product->id ?? null;
            $productName = $plan->details->first()->product->name ?? '-';
        }

        // If product_id exists, get BOM SPK data
        $bomSpk = null;
        $bomMaterials = collect();
        if ($productId) {
            $bomSpk = DB::table('m_bom_spk')->where('product_id', $productId)->first();
            // Get BOM materials for the product
            $bomMaterials = DB::table('m_bom_spk')->where('product_id', $productId)->get();
        }

        // Prepare detail data for different categories
        $karet1 = $plan->details->where('type', 'karet1')->first();
        $karet2 = $plan->details->where('type', 'karet2')->first();
        $bodi1 = $plan->details->where('type', 'bodi1')->first();
        $bodi2 = $plan->details->where('type', 'bodi2')->first();

        // Get all assigned machines with their PICs grouped by machine_id
        $machineAssignments = $plan->machineAssignments->groupBy('machine_id');

        // Create PDF
        $pdf = Pdf::loadView('planmanufaktureb::print', [
            'plan' => $plan,
            'machineAssignments' => $machineAssignments,
            'bomSpk' => $bomSpk,
            'bomMaterials' => $bomMaterials,
            'karet1' => $karet1,
            'karet2' => $karet2,
            'bodi1' => $bodi1,
            'bodi2' => $bodi2,
            'productName' => $productName,
            'qtyPerMachine' => $qtyPerMachine,
            'uniqueMachinesCount' => $uniqueMachines->count(),
            'workOrdersByMachine' => $workOrdersByMachine ?? [] // Pass the work orders grouped by machine
        ]);

        // Set options
        $pdf->setPaper('a4', 'portrait');
        $pdf->setOption('margin-top', 10);
        $pdf->setOption('margin-bottom', 10);
        $pdf->setOption('margin-left', 10);
        $pdf->setOption('margin-right', 10);
        $pdf->setOption('isRemoteEnabled', true);
        $pdf->setOption('isHtml5ParserEnabled', true);
        $pdf->setOption('isPhpEnabled', true);

        return $pdf->stream('SPK_' . $plan->id . '.pdf');
    }

    public function bulkPrint(Request $request)
    {
        try {
            $ids = $request->input('ids', []);

            if (empty($ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada item yang dipilih untuk dicetak.'
                ]);
            }

            // Validasi bahwa semua ID yang dipilih ada dan bisa dicetak
            $plans = PlanManufakture::whereIn('id', $ids)->get();

            if ($plans->count() !== count($ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Beberapa item tidak ditemukan.'
                ]);
            }

            // Generate URLs untuk PDF yang akan dibuka
            $pdfUrls = [];
            foreach ($plans as $plan) {
                $pdfUrls[] = [
                    'id' => $plan->id,
                    'code' => $plan->code,
                    'url' => route('admin.planmanufaktureB.print', $plan->id)
                ];
            }

            return response()->json([
                'success' => true,
                'message' => count($pdfUrls) . ' SPK berhasil disiapkan untuk dicetak.',
                'pdf_urls' => $pdfUrls
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    // used print bulk
    public function bulkPrintCombined(Request $request)
    {
        try {
            $ids = $request->input('ids', []);

            if (empty($ids)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada item yang dipilih untuk dicetak.'
                ]);
            }

            // Load semua plans dengan relasi yang diperlukan
            $plans = PlanManufakture::with([
                'details.product',
                'machineAssignments.mesin.mesinLine'
            ])->whereIn('id', $ids)->get();

            if ($plans->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak ditemukan.'
                ]);
            }

            // Siapkan data untuk setiap plan
            $planData = [];
            foreach ($plans as $plan) {
                // Get unique machines from assignments
                $uniqueMachines = $plan->machineAssignments->pluck('machine_id')->unique();
                $qtyPerMachine = $uniqueMachines->count() > 0 ? ceil($plan->total_qty / $uniqueMachines->count()) : 0;

                // Get product info
                $productId = null;
                $productName = null;
                if ($plan->details->isNotEmpty()) {
                    $productId = $plan->details->first()->product->id ?? null;
                    $productName = $plan->details->first()->product->name ?? '-';
                }

                // Get BOM data
                $bomSpk = null;
                $bomMaterials = collect();
                if ($productId) {
                    $bomSpk = DB::table('m_bom_spk')->where('product_id', $productId)->first();
                    $bomMaterials = DB::table('m_bom_spk')->where('product_id', $productId)->get();
                }

                // Get spesifikasi data dari relasi details
                $karet1 = $plan->details->where('type', 'karet1')->first();
                $karet2 = $plan->details->where('type', 'karet2')->first();
                $bodi1 = $plan->details->where('type', 'bodi1')->first();
                $bodi2 = $plan->details->where('type', 'bodi2')->first();

                // Group machine assignments by machine_id
                $machineAssignments = $plan->machineAssignments->groupBy('machine_id');

                // Load work orders untuk setiap machine jika plan sudah completed
                $workOrdersByMachine = [];
                if ($plan->status === 'completed') {
                    $workOrders = WorkOrder::where('production_plan_id', $plan->id)->get();

                    if ($uniqueMachines->count() > 0) {
                        foreach ($uniqueMachines as $index => $machineId) {
                            $workOrderCount = $workOrders->count();
                            $perMachine = ceil($workOrderCount / $uniqueMachines->count());
                            $start = $index * $perMachine;
                            $end = min(($index + 1) * $perMachine, $workOrderCount);

                            $machineWorkOrders = $workOrders->slice($start, $end - $start);

                            // Generate QR codes
                            $machineWorkOrders = $machineWorkOrders->map(function ($wo) {
                                $renderer = new ImageRenderer(
                                    new RendererStyle(100),
                                    new SvgImageBackEnd()
                                );
                                $writer = new Writer($renderer);
                                $qrUrl = route('workorders.process.form', [
                                    'id' => $wo->id,
                                    'process' => 'knitting'
                                ]);
                                $qrcode = base64_encode($writer->writeString($qrUrl));
                                $wo->qrcode_base64 = $qrcode;
                                $wo->qr_url = $qrUrl;
                                return $wo;
                            });

                            $workOrdersByMachine[$machineId] = $machineWorkOrders;
                        }
                    }
                }

                $planData[] = [
                    'plan' => $plan,
                    'machineAssignments' => $machineAssignments,
                    'bomSpk' => $bomSpk,
                    'bomMaterials' => $bomMaterials,
                    'karet1' => $karet1,
                    'karet2' => $karet2,
                    'bodi1' => $bodi1,
                    'bodi2' => $bodi2,
                    'productName' => $productName,
                    'qtyPerMachine' => $qtyPerMachine,
                    'uniqueMachinesCount' => $uniqueMachines->count(),
                    'workOrdersByMachine' => $workOrdersByMachine
                ];
            }

            // Generate PDF
            $pdf = Pdf::loadView('planmanufaktureb::print-bulk', [
                'planData' => $planData,
                'totalPlans' => count($planData)
            ]);

            $pdf->setPaper('a4', 'portrait');
            $pdf->setOption('margin-top', 10);
            $pdf->setOption('margin-bottom', 10);
            $pdf->setOption('margin-left', 10);
            $pdf->setOption('margin-right', 10);
            $pdf->setOption('isRemoteEnabled', true);
            $pdf->setOption('isHtml5ParserEnabled', true);
            $pdf->setOption('isPhpEnabled', true);

            $filename = 'SPK_Kaos_Kaki_Bulk_' . date('Y-m-d_H-i-s') . '.pdf';

            // Simpan ke folder temp untuk backup
            $tempPath = storage_path('app/temp/' . $filename);
            if (!file_exists(dirname($tempPath))) {
                mkdir(dirname($tempPath), 0755, true);
            }
            file_put_contents($tempPath, $pdf->output());

            // Return JSON response dengan URL untuk stream dan download
            return response()->json([
                'success' => true,
                'message' => 'PDF berhasil dibuat',
                'stream_url' => route('admin.planmanufaktureB.stream-pdf', ['filename' => $filename]),
                'download_url' => route('admin.planmanufaktureB.download-temp-pdf', ['filename' => $filename])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ]);
        }
    }

    public function streamPdf($filename)
    {
        $tempPath = storage_path('app/temp/' . $filename);

        if (!file_exists($tempPath)) {
            abort(404, 'File tidak ditemukan');
        }

        // Stream PDF untuk ditampilkan di browser (tab baru)
        return response()->file($tempPath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"'
        ]);
    }

    public function downloadTempPdf($filename)
    {
        $tempPath = storage_path('app/temp/' . $filename);

        if (!file_exists($tempPath)) {
            abort(404, 'File tidak ditemukan');
        }

        // Return file download dan hapus file setelah download
        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/pdf',
        ])->deleteFileAfterSend(true);
    }

    // 2. ALTERNATIVE: Jika tetap ingin menggunakan download method terpisah
    // public function downloadBulkPdf(Request $request)
    // {
    //     try {
    //         $idsString = $request->get('ids');
    //         $ids = explode(',', $idsString);

    //         // Load semua plans dengan relasi yang diperlukan
    //         $plans = PlanManufakture::with([
    //             'details.product',
    //             'machineAssignments.mesin.mesinLine'
    //         ])->whereIn('id', $ids)->get();

    //         if ($plans->isEmpty()) {
    //             abort(404, 'Data tidak ditemukan');
    //         }

    //         // Siapkan data untuk setiap plan (sama seperti di atas)
    //         $planData = [];
    //         foreach ($plans as $plan) {
    //             // ... (copy logic dari method bulkPrintCombined di atas)
    //             // Get unique machines from assignments
    //             $uniqueMachines = $plan->machineAssignments->pluck('machine_id')->unique();
    //             $qtyPerMachine = $uniqueMachines->count() > 0 ? ceil($plan->total_qty / $uniqueMachines->count()) : 0;

    //             // Get product info
    //             $productId = null;
    //             $productName = null;
    //             if ($plan->details->isNotEmpty()) {
    //                 $productId = $plan->details->first()->product->id ?? null;
    //                 $productName = $plan->details->first()->product->name ?? '-';
    //             }

    //             // Get BOM data
    //             $bomSpk = null;
    //             $bomMaterials = collect();
    //             if ($productId) {
    //                 $bomSpk = DB::table('m_bom_spk')->where('product_id', $productId)->first();
    //                 $bomMaterials = DB::table('m_bom_spk')->where('product_id', $productId)->get();
    //             }

    //             // Get spesifikasi data dari relasi details
    //             $karet1 = $plan->details->where('type', 'karet1')->first();
    //             $karet2 = $plan->details->where('type', 'karet2')->first();
    //             $bodi1 = $plan->details->where('type', 'bodi1')->first();
    //             $bodi2 = $plan->details->where('type', 'bodi2')->first();

    //             // Group machine assignments by machine_id
    //             $machineAssignments = $plan->machineAssignments->groupBy('machine_id');

    //             // Load work orders
    //             $workOrdersByMachine = [];
    //             if ($plan->status === 'completed') {
    //                 $workOrders = WorkOrder::where('production_plan_id', $plan->id)->get();

    //                 if ($uniqueMachines->count() > 0) {
    //                     foreach ($uniqueMachines as $index => $machineId) {
    //                         $workOrderCount = $workOrders->count();
    //                         $perMachine = ceil($workOrderCount / $uniqueMachines->count());
    //                         $start = $index * $perMachine;
    //                         $end = min(($index + 1) * $perMachine, $workOrderCount);

    //                         $machineWorkOrders = $workOrders->slice($start, $end - $start);

    //                         $machineWorkOrders = $machineWorkOrders->map(function ($wo) {
    //                             $renderer = new ImageRenderer(
    //                                 new RendererStyle(100),
    //                                 new SvgImageBackEnd()
    //                             );
    //                             $writer = new Writer($renderer);
    //                             $qrUrl = route('workorders.process.form', [
    //                                 'id' => $wo->id,
    //                                 'process' => 'knitting'
    //                             ]);
    //                             $qrcode = base64_encode($writer->writeString($qrUrl));
    //                             $wo->qrcode_base64 = $qrcode;
    //                             $wo->qr_url = $qrUrl;
    //                             return $wo;
    //                         });

    //                         $workOrdersByMachine[$machineId] = $machineWorkOrders;
    //                     }
    //                 }
    //             }

    //             $planData[] = [
    //                 'plan' => $plan,
    //                 'machineAssignments' => $machineAssignments,
    //                 'bomSpk' => $bomSpk,
    //                 'bomMaterials' => $bomMaterials,
    //                 'karet1' => $karet1,
    //                 'karet2' => $karet2,
    //                 'bodi1' => $bodi1,
    //                 'bodi2' => $bodi2,
    //                 'productName' => $productName,
    //                 'qtyPerMachine' => $qtyPerMachine,
    //                 'uniqueMachinesCount' => $uniqueMachines->count(),
    //                 'workOrdersByMachine' => $workOrdersByMachine
    //             ];
    //         }

    //         $pdf = Pdf::loadView('planmanufaktureb::print-bulk', [
    //             'planData' => $planData,
    //             'totalPlans' => count($planData)
    //         ]);

    //         $pdf->setPaper('a4', 'portrait');
    //         $pdf->setOption('margin-top', 10);
    //         $pdf->setOption('margin-bottom', 10);
    //         $pdf->setOption('margin-left', 10);
    //         $pdf->setOption('margin-right', 10);
    //         $pdf->setOption('isRemoteEnabled', true);
    //         $pdf->setOption('isHtml5ParserEnabled', true);
    //         $pdf->setOption('isPhpEnabled', true);

    //         $filename = 'SPK_Kaos_Kaki_Bulk_' . date('Y-m-d_H-i-s') . '.pdf';

    //         return $pdf->stream($filename);
    //     } catch (\Exception $e) {
    //         abort(500, 'Error generating PDF: ' . $e->getMessage());
    //     }
    // }

    // Modifikasi fungsi printPDF untuk mendukung single dan bulk print
    // public function printPDF($id = null, Request $request = null)
    // {
    //     try {
    //         // Cek apakah ini bulk print atau single print
    //         $ids = $request ? $request->input('ids', []) : [];

    //         if (!empty($ids)) {
    //             // Bulk print - multiple SPK
    //             $plans = PlanManufakture::with([
    //                 'details.product',
    //                 'machineAssignments.mesin.mesinLine'
    //             ])->whereIn('id', $ids)->get();

    //             if ($plans->isEmpty()) {
    //                 abort(404, 'Data tidak ditemukan');
    //             }

    //             return $this->generateBulkPDF($plans);
    //         } else {
    //             // Single print
    //             if (!$id) {
    //                 abort(404, 'ID tidak ditemukan');
    //             }

    //             $plan = PlanManufakture::with([
    //                 'details.product',
    //                 'machineAssignments.mesin.mesinLine'
    //             ])->findOrFail($id);

    //             return $this->generateSinglePDF($plan);
    //         }
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Error generating PDF: ' . $e->getMessage()
    //         ]);
    //     }
    // }

    // // Fungsi untuk generate single PDF
    // private function generateSinglePDF($plan)
    // {
    //     $planData = $this->preparePlanData($plan);

    //     $pdf = Pdf::loadView('planmanufaktureb::print-single', $planData);

    //     // Set options
    //     $pdf->setPaper('a4', 'portrait');
    //     $pdf->setOption('margin-top', 10);
    //     $pdf->setOption('margin-bottom', 10);
    //     $pdf->setOption('margin-left', 10);
    //     $pdf->setOption('margin-right', 10);
    //     $pdf->setOption('isRemoteEnabled', true);
    //     $pdf->setOption('isHtml5ParserEnabled', true);
    //     $pdf->setOption('isPhpEnabled', true);

    //     return $pdf->stream('SPK_' . $plan->id . '.pdf');
    // }

    // // Fungsi untuk generate bulk PDF
    // private function generateBulkPDF($plans)
    // {
    //     $allPlansData = [];

    //     foreach ($plans as $plan) {
    //         $allPlansData[] = $this->preparePlanData($plan);
    //     }

    //     $pdf = Pdf::loadView('planmanufaktureb::print-bulk', [
    //         'plansData' => $allPlansData
    //     ]);

    //     // Set options
    //     $pdf->setPaper('a4', 'portrait');
    //     $pdf->setOption('margin-top', 10);
    //     $pdf->setOption('margin-bottom', 10);
    //     $pdf->setOption('margin-left', 10);
    //     $pdf->setOption('margin-right', 10);
    //     $pdf->setOption('isRemoteEnabled', true);
    //     $pdf->setOption('isHtml5ParserEnabled', true);
    //     $pdf->setOption('isPhpEnabled', true);

    //     $filename = 'SPK_Bulk_' . date('Y-m-d_H-i-s') . '_' . count($plans) . '_items.pdf';
    //     return $pdf->stream($filename);
    // }

    // // Fungsi helper untuk prepare data plan
    // private function preparePlanData($plan)
    // {
    //     // Get unique machines from assignments
    //     $uniqueMachines = $plan->machineAssignments->pluck('machine_id')->unique();

    //     // Calculate qty per machine (dividing total qty among machines)
    //     $qtyPerMachine = $uniqueMachines->count() > 0 ? ceil($plan->total_qty / $uniqueMachines->count()) : 0;

    //     // Load associated work orders if plan is completed
    //     $workOrders = collect([]);
    //     $workOrdersByMachine = [];

    //     if ($plan->status === 'completed') {
    //         $workOrders = WorkOrder::where('production_plan_id', $plan->id)->get();

    //         // Map work orders to machines - distribute evenly
    //         $machineCount = $uniqueMachines->count();

    //         if ($machineCount > 0 && $workOrders->count() > 0) {
    //             // Group work orders by machine
    //             foreach ($uniqueMachines as $index => $machineId) {
    //                 // Calculate start and end indexes for slicing the work orders
    //                 $workOrderCount = $workOrders->count();
    //                 $perMachine = ceil($workOrderCount / $machineCount);
    //                 $start = $index * $perMachine;
    //                 $end = min(($index + 1) * $perMachine, $workOrderCount);

    //                 // Slice the work orders and assign to this machine
    //                 $machineWorkOrders = $workOrders->slice($start, $end - $start);

    //                 // Generate QR codes for these work orders
    //                 $machineWorkOrders = $machineWorkOrders->map(function ($wo) {
    //                     // Create renderer for QR code
    //                     $renderer = new ImageRenderer(
    //                         new RendererStyle(100),
    //                         new SvgImageBackEnd()
    //                     );

    //                     $writer = new Writer($renderer);

    //                     // Create QR code URL
    //                     $qrUrl = route('workorders.process.form', [
    //                         'id' => $wo->id,
    //                         'process' => 'knitting'
    //                     ]);

    //                     // Create QR code dan get as string
    //                     $qrcode = base64_encode($writer->writeString($qrUrl));

    //                     $wo->qrcode_base64 = $qrcode;
    //                     $wo->qr_url = $qrUrl;
    //                     return $wo;
    //                 });

    //                 $workOrdersByMachine[$machineId] = $machineWorkOrders;
    //             }
    //         }
    //     }

    //     // Get product information
    //     $productId = null;
    //     $productName = null;
    //     if ($plan->details->isNotEmpty()) {
    //         $productId = $plan->details->first()->product->id ?? null;
    //         $productName = $plan->details->first()->product->name ?? '-';
    //     }

    //     // If product_id exists, get BOM SPK data
    //     $bomSpk = null;
    //     $bomMaterials = collect();
    //     if ($productId) {
    //         $bomSpk = DB::table('m_bom_spk')->where('product_id', $productId)->first();
    //         $bomMaterials = DB::table('m_bom_spk')->where('product_id', $productId)->get();
    //     }

    //     // Prepare detail data for different categories
    //     $karet1 = $plan->details->where('type', 'karet1')->first();
    //     $karet2 = $plan->details->where('type', 'karet2')->first();
    //     $bodi1 = $plan->details->where('type', 'bodi1')->first();
    //     $bodi2 = $plan->details->where('type', 'bodi2')->first();

    //     // Get all assigned machines with their PICs grouped by machine_id
    //     $machineAssignments = $plan->machineAssignments->groupBy('machine_id');

    //     return [
    //         'plan' => $plan,
    //         'machineAssignments' => $machineAssignments,
    //         'bomSpk' => $bomSpk,
    //         'bomMaterials' => $bomMaterials,
    //         'karet1' => $karet1,
    //         'karet2' => $karet2,
    //         'bodi1' => $bodi1,
    //         'bodi2' => $bodi2,
    //         'productName' => $productName,
    //         'qtyPerMachine' => $qtyPerMachine,
    //         'uniqueMachinesCount' => $uniqueMachines->count(),
    //         'workOrdersByMachine' => $workOrdersByMachine
    //     ];
    // }

    // Modifikasi fungsi bulkPrint
    // public function bulkPrint(Request $request)
    // {
    //     try {
    //         $ids = $request->input('ids', []);
    //         if (empty($ids)) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Tidak ada item yang dipilih untuk dicetak.'
    //             ]);
    //         }

    //         // Validasi bahwa semua ID yang dipilih ada dan bisa dicetak
    //         $plans = PlanManufakture::whereIn('id', $ids)->get();
    //         if ($plans->count() !== count($ids)) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Beberapa item tidak ditemukan.'
    //             ]);
    //         }

    //         // Filter hanya yang statusnya completed (opsional, sesuaikan dengan kebutuhan)
    //         $completedPlans = $plans->filter(function ($plan) {
    //             return $plan->status === 'completed';
    //         });

    //         // Jika ingin hanya print yang completed
    //         if ($completedPlans->isEmpty()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Tidak ada item dengan status completed yang bisa dicetak.'
    //             ]);
    //         }

    //         // Buat URL untuk bulk print dengan parameter IDs
    //         $bulkPrintUrl = route('admin.planmanufaktureB.print') . '?' . http_build_query([
    //             'ids' => $completedPlans->pluck('id')->toArray()
    //         ]);

    //         return response()->json([
    //             'success' => true,
    //             'message' => $completedPlans->count() . ' SPK berhasil disiapkan untuk dicetak.',
    //             'pdf_url' => $bulkPrintUrl
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Terjadi kesalahan: ' . $e->getMessage()
    //         ]);
    //     }
    // }
}
