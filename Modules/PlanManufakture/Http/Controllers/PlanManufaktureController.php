<?php

namespace Modules\PlanManufakture\Http\Controllers;

use App\Models\Master\BomItem;
use App\Models\Master\BomProcess;
use App\Models\Master\BomSpk;
use App\Models\Master\Mesin;
use App\Models\Master\MesinLine;
use App\Models\Master\Product;
use Barryvdh\DomPDF\Facade\Pdf;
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
use Illuminate\Support\Str;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\ImagickImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\Image\GdImageBackEnd;

class PlanManufaktureController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        abort_if(Gate::denies('perencanaan manufaktur.index'), 403);

        if ($request->ajax()) {

            $data = PlanManufakture::select([
                'id',
                'date',
                'code',
                'id_sales_order',
                'id_contact',
                'total_qty',
                'total_hpp',
                'planned_date',
                'status',
                'type',
                'note'
            ])
                ->orderByRaw('CASE 
                WHEN updated_at IS NOT NULL THEN updated_at 
                ELSE created_at 
            END DESC')
                ->get();
            return DataTables::of($data)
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
                    return '<span class="badge-light-info">' . $row->type . ' </span>';
                })
                ->rawColumns(['action', 'status', 'total_qty', 'type'])
                ->make(true);
        }

        return view('planmanufakture::index');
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
                <a href="' . route('admin.planmanufakture.verify', $purchase->id) . '" class="menu-link px-3">Lihat</a>
            </div>';

        // Tombol Edit
        if (Auth::check() && Auth::user()->can('perencanaan manufaktur.edit') && $purchase->rejection_production_note !== 'Cancel' && $purchase->rejection_finance_note !== 'Cancel' && $purchase->status !== 'received') {
            $buttons .= '<div class="menu-item px-3">
                <a href="' . route('planmanufakture.edit', $purchase->id) . '" class="menu-link px-3" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
            </div>';
        } else {
            $buttons .= '<div class="menu-item px-3">
                <a href="#" class="menu-link px-3 text-muted" style="cursor: not-allowed; opacity: 0.6;">Edit</a>
            </div>';
        }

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
                    <a href="' . route('admin.planmanufakture.verify', $purchase->id) . '" class="menu-link px-3">Verifikasi </a>
                </div>';
                }
                break;

            case 'completed':
                // Tombol Print
                $buttons .= '<div class="menu-item px-3">
                    <a href="' . route('admin.planmanufakture.print', $purchase->id) . '" class="menu-link px-3">Print</a>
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

        return view('planmanufakture::create', compact('product', 'mesin', 'mcLines'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */

    // public function store(Request $request)
    // {
    //     DB::beginTransaction();
    //     try {
    //         $request->validate([
    //             'date' => 'required|date',
    //             'type' => 'required|string',
    //             'planned_date' => 'required|date',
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
    //         // Create the main plan record
    //         $plan = PlanManufakture::create([
    //             'date' => $request->date,
    //             'code' => $request->code,
    //             'total_qty' => $request->total_qty,
    //             'total_hpp' => $request->total_hpp,
    //             'planned_date' => $request->planned_date,
    //             'status' => 'processing',
    //             'type' => $request->type,
    //             'warehouse' => $request->warehouse,
    //             'note' => $request->note,
    //             'mc_id' => $machineIds[0] ?? null
    //         ]);

    //         // Generate work order code base
    //         $workOrderCodeBase = 'WO-' . $plan->code . '-' . now()->format('Ymd');

    //         // Calculate qty per machine (dividing total qty among machines)
    //         $qtyPerMachine = ceil($plan->total_qty / count($machineIds));

    //         // Create mapping of machine_id to work_order_id
    //         $machineToWorkOrderMap = [];

    //         // Create one work order per machine
    //         foreach ($machineIds as $machineId) {
    //             // Get PICs for this machine for note
    //             $pics = $machinePICs[$machineId] ?? [];
    //             $picNotes = '';

    //             if (is_array($pics) && count($pics) > 0) {
    //                 $picNotes = "\nPICs: " . implode(', ', array_filter($pics));
    //             } else if (!empty($pics) && is_string($pics)) {
    //                 $picNotes = "\nPICs: " . $pics;
    //             }

    //             // Create work order for this machine
    //             $workOrder = WorkOrder::create([
    //                 'production_plan_id' => $plan->id,
    //                 'work_order_code' => $workOrderCodeBase . '-M' . $machineId,
    //                 'total_qty_plan' => $qtyPerMachine,
    //                 'status' => 'knitting',
    //                 'id_proses' => 1,
    //                 'start_date' => $request->planned_date,
    //                 'end_date' => $request->planned_date,
    //                 'note' => $request->note . $picNotes,
    //             ]);

    //             // Store the mapping of machine_id to work_order_id
    //             $machineToWorkOrderMap[$machineId] = $workOrder->id;

    //             // Create work order details based on the first item
    //             if (!empty($items)) {
    //                 $firstItem = $items[0];
    //                 WorkOrderDetail::create([
    //                     'work_order_id' => $workOrder->id,
    //                     'product_name' => $firstItem['product_name'],
    //                     'id_product' => $firstItem['product_id'],
    //                     'product_barcode' => $firstItem['product_code'],
    //                     'qty_plan' => $qtyPerMachine,
    //                     'scheduled_date' => $request->planned_date,
    //                     'status' => 'knitting',
    //                     'shift' => 1,
    //                 ]);
    //             }
    //         }

    //         // Store machine assignments and PICs with work_id
    //         foreach ($machineIds as $machineId) {
    //             // Get the PICs for this machine
    //             $pics = $machinePICs[$machineId] ?? [];
    //             // Get work_id for this machine
    //             $workId = $machineToWorkOrderMap[$machineId] ?? null;

    //             // If PICs are provided as array
    //             if (is_array($pics) && count($pics) > 0) {
    //                 foreach ($pics as $index => $pic) {
    //                     if (!empty($pic)) {
    //                         $plan->machineAssignments()->create([
    //                             'machine_id' => $machineId,
    //                             'pic' => $pic,
    //                             'pic_order' => $index + 1, // Order of PIC (1, 2, 3)
    //                             'work_id' => $workId // Set work_id here
    //                         ]);
    //                     }
    //                 }
    //             }
    //             // If PIC is provided as string (backward compatibility)
    //             else if (!empty($pics) && is_string($pics)) {
    //                 $plan->machineAssignments()->create([
    //                     'machine_id' => $machineId,
    //                     'pic' => $pics,
    //                     'pic_order' => 1,
    //                     'work_id' => $workId // Set work_id here
    //                 ]);
    //             }
    //         }

    //         // Create plan details
    //         foreach ($items as $item) {
    //             $plan->details()->create([
    //                 'id_product' => $item['product_id'],
    //                 'id_mc' => $machineIds[0] ?? null, // Primary machine or first in list
    //                 'product_name' => $item['product_name'],
    //                 'product_barcode' => $item['product_code'],
    //                 'quantity' => $item['quantity'],
    //                 'scheduled_date' => $item['scheduled_date'],
    //                 'notes' => $item['notes'],
    //             ]);
    //         }

    //         DB::commit();
    //         return response()->json([
    //             'success' => true,
    //             'message' => 'SPK Berhasil Di ajukan',
    //             'data' => $plan
    //         ]);
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         Log::error('Purchase creation error: ' . $e->getMessage());
    //         return response()->json([
    //             'success' => false,
    //             'message' => $e->getMessage()
    //         ], 500);
    //     }
    // }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'date' => 'required|date',
                'type' => 'required|string',
                'planned_date' => 'required|date',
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

            // Create the main plan record
            $plan = PlanManufakture::create([
                'date' => $request->date,
                'code' => $request->code,
                'total_qty' => $request->total_qty,
                'total_hpp' => $request->total_hpp,
                'planned_date' => $request->planned_date,
                'status' => 'processing',
                'type' => $request->type,
                'warehouse' => $request->warehouse,
                'note' => $request->note,
                'mc_id' => $machineIds[0] ?? null
            ]);

            // Store machine assignments and PICs
            foreach ($machineIds as $machineId) {
                // Get the PICs for this machine
                $pics = $machinePICs[$machineId] ?? [];

                // If PICs are provided as array
                if (is_array($pics) && count($pics) > 0) {
                    foreach ($pics as $index => $pic) {
                        if (!empty($pic)) {
                            $plan->machineAssignments()->create([
                                'machine_id' => $machineId,
                                'pic' => $pic,
                                'pic_order' => $index + 1 // Order of PIC (1, 2, 3)
                            ]);
                        }
                    }
                }
                // If PIC is provided as string (backward compatibility)
                else if (!empty($pics) && is_string($pics)) {
                    $plan->machineAssignments()->create([
                        'machine_id' => $machineId,
                        'pic' => $pics,
                        'pic_order' => 1
                    ]);
                }
            }

            // Create plan details
            foreach ($items as $item) {
                $plan->details()->create([
                    'id_product' => $item['product_id'],
                    'id_mc' => $machineIds[0] ?? null, // Primary machine or first in list
                    'product_name' => $item['product_name'],
                    'product_barcode' => $item['product_code'],
                    'quantity' => $item['quantity'],
                    'scheduled_date' => $item['scheduled_date'],
                    'notes' => $item['notes'],
                ]);
            }

            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'SPK Berhasil Di ajukan',
                'data' => $plan
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Purchase creation error: ' . $e->getMessage());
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
    public function show($id)
    {
        return view('planmanufakture::show');
    }

    /**
     * Show verification page for production plan
     * 
     * @param int $id
     * @return \Illuminate\View\View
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

        return view('planmanufakture::verify-plan', compact('plan', 'bomItems', 'productId'));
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
            return redirect()->route('planmanufakture.index')
                ->with('success', 'SPK Produksi berhasil disetujui dan Work Order telah dibuat.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Plan approval error: ' . $e->getMessage());
            return redirect()->route('planmanufakture.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // public function approve(Request $request, $id)
    // {
    //     DB::beginTransaction();
    //     try {
    //         // Find the production plan with details loaded
    //         $plan = PlanManufakture::with('machineAssignments', 'details')->findOrFail($id);

    //         // Check if plan is already processed
    //         if ($plan->status !== 'processing') {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'SPK ini sudah diproses sebelumnya.'
    //             ], 422);
    //         }

    //         // Generate unique work order code base
    //         $workOrderCodeBase = 'WO-' . $plan->code . '-' . now()->format('Ymd');

    //         // Get unique machines from assignments
    //         $uniqueMachines = $plan->machineAssignments->pluck('machine_id')->unique();

    //         // Prepare first detail (in case of multiple details)
    //         $firstDetail = $plan->details->first();

    //         // Count total active PICs (filled PIC fields) across all machines
    //         $totalActivePics = 0;
    //         $machineActivePicCount = [];

    //         foreach ($uniqueMachines as $machineId) {
    //             // Get assignments for this machine
    //             $machineAssignments = $plan->machineAssignments->where('machine_id', $machineId);

    //             // Count non-empty PICs for this machine
    //             $activePicCount = 0;
    //             foreach ($machineAssignments as $assignment) {
    //                 if (!empty($assignment->pic)) {
    //                     $activePicCount++;
    //                 }
    //             }

    //             // Store the count for this machine
    //             $machineActivePicCount[$machineId] = $activePicCount > 0 ? $activePicCount : 1;

    //             // Add to total active PICs
    //             $totalActivePics += $machineActivePicCount[$machineId];
    //         }

    //         // Make sure we have at least one PIC to prevent division by zero
    //         $totalActivePics = $totalActivePics > 0 ? $totalActivePics : 1;

    //         // Calculate qty per PIC (dividing total qty among active PICs)
    //         $qtyPerPic = ceil($plan->total_qty / $totalActivePics);

    //         // Create mapping of machine_id to work_order_id for later updates
    //         $machineToWorkOrderMap = [];
    //         $machineToWorkOrderMap1 = [];

    //         // Create one work order per machine
    //         foreach ($uniqueMachines as $machineId) {
    //             // Get all PICs for this machine (for reference only)
    //             $machinePICs = $plan->machineAssignments
    //                 ->where('machine_id', $machineId)
    //                 ->pluck('pic')
    //                 ->filter()
    //                 ->implode(', ');

    //             // Calculate quantity for this machine based on active PIC count
    //             $machineQty = $qtyPerPic * $machineActivePicCount[$machineId];

    //             // Create work order for this machine
    //             $workOrder = WorkOrder::create([
    //                 'production_plan_id' => $plan->id,
    //                 'work_order_code' => $workOrderCodeBase . '-M' . $machineId,
    //                 'total_qty_plan' => $machineQty,  // Assign quantity based on PIC count
    //                 'status' => 'knitting',
    //                 'id_proses' => 1,
    //                 'start_date' => $plan->planned_date,
    //                 'end_date' => $plan->planned_date,
    //                 'note' => $plan->note . ($machinePICs ? "\nPICs: " . $machinePICs : ""),
    //             ]);

    //             $workOrderId = DB::table('t_work_orders')->insertGetId([
    //                 'production_plan_id' => $plan->id,
    //                 'work_order_code' => $workOrderCodeBase . '-M' . $machineId,
    //                 'total_qty_plan' => $machineQty,  // Assign quantity based on PIC count
    //                 'status' => 'knitting',
    //                 'id_proses' => 1,
    //                 'start_date' => $plan->planned_date,
    //                 'end_date' => $plan->planned_date,
    //                 'note' => $plan->note . ($machinePICs ? "\nPICs: " . $machinePICs : ""),
    //             ]);

    //             // Store the mapping of machine_id to work_order_id
    //             $machineToWorkOrderMap[$machineId] = $workOrder->id;
    //             $machineToWorkOrderMap1[$machineId] = $workOrderId;

    //             // Create work order details
    //             $workOrderDetail = WorkOrderDetail::create([
    //                 'work_order_id' => $workOrder->id,
    //                 'product_name' => $firstDetail ? $firstDetail->product_name : null,
    //                 'id_product' => $firstDetail ? $firstDetail->id_product : null,
    //                 'product_barcode' => $firstDetail ? $firstDetail->product_barcode : null,
    //                 'qty_plan' => $machineQty,  // Assign quantity based on PIC count
    //                 'scheduled_date' => $plan->planned_date,
    //                 'status' => 'knitting',
    //                 'shift' => 1,
    //             ]);

    //             DB::table('t_work_order_details')->insert([
    //                 'work_order_id' => $workOrderId,
    //                 'product_name' => $firstDetail ? $firstDetail->product_name : null,
    //                 'id_product' => $firstDetail ? $firstDetail->id_product : null,
    //                 'product_barcode' => $firstDetail ? $firstDetail->product_barcode : null,
    //                 'qty_plan' => $machineQty,  // Assign quantity based on PIC count
    //                 'scheduled_date' => $plan->planned_date,
    //                 'status' => 'knitting',
    //                 'shift' => 1,
    //             ]);
    //         }

    //         // Update machine assignments with work_id based on machine_id
    //         foreach ($plan->machineAssignments as $assignment) {
    //             if (isset($machineToWorkOrderMap[$assignment->machine_id])) {
    //                 $assignment->work_id = $machineToWorkOrderMap[$assignment->machine_id];
    //                 $assignment->save();
    //             }
    //         }

    //         // After creating $machineToWorkOrderMap
    //         foreach ($plan->machineAssignments as $assignment) {
    //             if (isset($machineToWorkOrderMap[$assignment->machine_id])) {
    //                 // Directly insert into m_plan_machine table
    //                 DB::table('m_plan_machine')->insert([
    //                     'plan_id' => $plan->id,
    //                     'work_order_id' => $machineToWorkOrderMap1[$assignment->machine_id],
    //                     'machine_id' => $assignment->machine_id,
    //                     'pic' => $assignment->pic,
    //                 ]);
    //             }
    //         }

    //         // Update plan status
    //         $plan->status = 'completed';
    //         $plan->status_note = $request->approval_notes;
    //         $plan->approved_by = auth()->id();
    //         $plan->approved_at = now();
    //         $plan->updated_by = auth()->id();
    //         $plan->save();

    //         DB::commit();
    //         return redirect()->route('planmanufakture.index')
    //             ->with('success', 'SPK Produksi berhasil disetujui dan Work Order telah dibuat.');
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         Log::error('Plan approval error: ' . $e->getMessage());
    //         return redirect()->route('planmanufakture.index')
    //             ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    //     }
    // }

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

            return redirect()->route(' planmanufakture.index')
                ->with('success', 'SPK Produksi Telah Ditolak.');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Plan rejection error: ' . $e->getMessage());

            return redirect()->route(' planmanufakture.index')
                ->with('error', 'Terjadi kesalahan.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('planmanufakture::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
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

        // Ambil nomor urut terbesar berdasarkan format kode baru
        $latest = PlanManufakture::where('code', 'LIKE', "%/%/{$year}/SPK")
            ->orderByRaw("CAST(SUBSTRING_INDEX(code, '/', 1) AS UNSIGNED) DESC")
            ->first();

        // Tentukan nomor urut baru
        $newCode = $latest ? intval(explode('/', $latest->code)[0]) + 1 : 1;

        // Format nomor urut dengan 4 digit (contoh: 0001)
        $formattedCode = sprintf('%04d', $newCode);

        // Buat kode baru dengan format yang diinginkan
        $kodeSPK = "{$formattedCode}/{$month}/{$year}/SPK";

        return response()->json(['code' => $kodeSPK]);
    }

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
            $html .= '<td class="align-middle text-center"> Lusin </td>';
            $html .= '<td class="align-middle text-center" style="width: 180px;"><input type="text" class="form-control" name="notes_detail[]" ></td>';
            $html .= '<td class="align-middle text-center"><button type="button" class="btn btn-danger btn-remove-detail"><i class="ph-trash"></i></button></td>';
            $html .= '</tr>';
        }

        return response($html);
    }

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
                        // Create QR code and get as string
                        $qrcode = base64_encode($writer->writeString($wo->work_order_code));

                        $wo->qrcode_base64 = $qrcode;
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
        $pdf = Pdf::loadView('planmanufakture::print', [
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

    // public function printPDF($id)
    // {
    //     // Load plan with all required relations
    //     $plan = PlanManufakture::with([
    //         'details.product',
    //         'machineAssignments.mesin'
    //     ])->findOrFail($id);

    //     // Get unique machines from assignments
    //     $uniqueMachines = $plan->machineAssignments->pluck('machine_id')->unique();

    //     // Calculate qty per machine (dividing total qty among machines)
    //     $qtyPerMachine = ceil($plan->total_qty / $uniqueMachines->count());

    //     // Load associated work orders if plan is completed
    //     $workOrders = collect([]);
    //     if ($plan->status === 'completed') {
    //         $workOrders = WorkOrder::where('production_plan_id', $plan->id)->get();
    //         $workOrders = $workOrders->map(function($wo) {
    //             // Buat renderer untuk QR code
    //             $renderer = new ImageRenderer(
    //                 new RendererStyle(100),
    //                 new SvgImageBackEnd()
    //             );

    //             $writer = new Writer($renderer);
    //             // Buat QR code dan dapatkan sebagai string
    //             $qrcode = base64_encode($writer->writeString($wo->work_order_code));

    //             $wo->qrcode_base64 = $qrcode;
    //             return $wo;
    //         });
    //     }

    //     // Rest of your code remains the same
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
    //         // Get BOM materials for the product
    //         $bomMaterials = DB::table('m_bom_spk')->where('product_id', $productId)->get();
    //     }

    //     // Prepare detail data for different categories
    //     $karet1 = $plan->details->where('type', 'karet1')->first();
    //     $karet2 = $plan->details->where('type', 'karet2')->first();
    //     $bodi1 = $plan->details->where('type', 'bodi1')->first();
    //     $bodi2 = $plan->details->where('type', 'bodi2')->first();

    //     // Get all assigned machines with their PICs grouped by machine_id
    //     $machineAssignments = $plan->machineAssignments->groupBy('machine_id');

    //     // Create PDF
    //     $pdf = Pdf::loadView('planmanufakture::print', [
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
    //         'workOrders' => $workOrders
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

    //     return $pdf->stream('SPK_' . $plan->id . '.pdf');
    // }
}
