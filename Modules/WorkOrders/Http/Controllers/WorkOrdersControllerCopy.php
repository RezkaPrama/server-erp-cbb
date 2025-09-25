<?php

namespace Modules\WorkOrders\Http\Controllers;

use App\Models\WorkOrderTransferHistory;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Modules\PlanManufakture\Entities\PlanMachineAssignment;
use Modules\WorkOrders\Entities\WorkOrder;
use Modules\WorkOrders\Entities\WorkOrderDetail;
use Modules\WorkOrders\Entities\WorkOrderProcessHistory;
use Modules\WorkOrders\Entities\WorkProcessTime;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Yajra\DataTables\Facades\DataTables;

class WorkOrdersController extends Controller
{
    // Common stages in the workflow
    protected $stages = [
        'knitting',
        'qc',
        'sewing',
        'setting',
        'lipatan',
        'packing'
    ];

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index(Request $request)
    {
        // Prepare filter options for the view
        $statuses = [
            'draft' => 'Draft',
            'knitting' => 'Knitting',
            'qc' => 'Quality Control',
            'sewing' => 'Sewing',
            'setting' => 'Setting',
            'lipatan' => 'Lipatan',
            'packing' => 'Packing',
            'completed' => 'Completed'
        ];

        if ($request->ajax()) {
            $query = WorkOrder::with(['productionPlan', 'productionPlan.machineAssignments.mesin'])
                ->orderBy('created_at', 'desc');

            // Filter berdasarkan status jika ada
            if ($request->has('status') && $request->status) {
                $query->where('status', $request->status);
            }

            // Filter by date range
            if ($request->has('start_date') && $request->start_date != '') {
                $query->whereDate('start_date', '>=', $request->start_date);
            }

            if ($request->has('end_date') && $request->end_date != '') {
                $query->whereDate('end_date', '<=', $request->end_date);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($workOrder) {
                    $actionBtn = '<div class="btn-group" role="group">';
                    $actionBtn .= '<a href="' . route('work-orders.show', $workOrder->id) . '" class="btn btn-icon btn-info" title="Lihat Detail">';
                    $actionBtn .= '<i class="fas fa-eye fs-4"></i></a>';
                    // $actionBtn .= '<i class="bi bi-chat-square-text-fill fs-4"></i></a>';

                    // if ($workOrder->status != 'completed') {
                    //     $currentProcess = $workOrder->status;
                    //     $actionBtn .= '<a href="' . route('work-orders.edit', $workOrder->id) . '" class="btn btn-icon btn-primary" title="Proses ' . ucfirst($currentProcess) . '">';
                    //     $actionBtn .= '<i class="fas fa-play fs-4"></i></a>';
                    // }

                    // Add preview button
                    // $actionBtn .= '<a href="' . route('work-orders.preview', $workOrder->id) . '" class="btn btn-icon btn-warning" title="Preview Progress">';
                    // $actionBtn .= '<i class="fas fa-eye fs-4"></i></a>';

                    $actionBtn .= '</div>';
                    return $actionBtn;
                })
                ->addColumn('qrcode', function ($workOrder) {
                    return QrCode::size(50)->generate($workOrder->work_order_code);
                })
                ->addColumn('spk_code', function ($workOrder) {
                    return $workOrder->productionPlan->code ?? 'N/A';
                })
                ->addColumn('machine', function ($workOrder) {
                    // Extract machine ID from work order code
                    $machineId = null;
                    if (preg_match('/\-M(\d+)$/', $workOrder->work_order_code, $matches)) {
                        $machineId = $matches[1];
                    }

                    // Find the machine assignments for this machine
                    $machineAssignments = $workOrder->productionPlan->machineAssignments->where('machine_id', $machineId);

                    // Get machine name if available
                    $machineName = $machineAssignments->first()->mesin->name ?? "Mesin #$machineId";
                    return $machineName;
                })
                ->addColumn('pic', function ($workOrder) {
                    // Extract machine ID from work order code
                    $machineId = null;
                    if (preg_match('/\-M(\d+)$/', $workOrder->work_order_code, $matches)) {
                        $machineId = $matches[1];
                    }

                    // Find the machine assignments for this machine
                    $machineAssignments = $workOrder->productionPlan->machineAssignments->where('machine_id', $machineId);

                    // Get PICs for this machine
                    $pics = $machineAssignments->pluck('pic')->filter()->implode(', ');
                    return $pics ?: 'Tidak ada PIC';
                })
                ->addColumn('status', function ($workOrder) {
                    $badgeClass = 'badge-secondary';
                    switch ($workOrder->status) {
                        case 'knitting':
                            $badgeClass = 'badge-info';
                            break;
                        case 'qc':
                            $badgeClass = 'badge-warning';
                            break;
                        case 'sewing':
                            $badgeClass = 'badge-primary';
                            break;
                        case 'setting':
                            $badgeClass = 'badge-success';
                            break;
                        case 'lipatan':
                            $badgeClass = 'badge-dark';
                            break;
                        case 'packing':
                            $badgeClass = 'badge-success';
                            break;
                        case 'completed':
                            $badgeClass = 'badge-success';
                            break;
                    }
                    return '<span class="badge ' . $badgeClass . '">' . ucfirst($workOrder->status) . '</span>';
                })
                ->addColumn('progress_icons', function ($workOrder) {
                    $processes = ['knitting', 'qc', 'sewing', 'setting', 'lipatan', 'packing', 'completed'];
                    $icons = '';

                    $currentProcessIndex = array_search($workOrder->status, $processes);
                    if ($currentProcessIndex === false) $currentProcessIndex = -1; // For draft status

                    foreach ($processes as $index => $process) {
                        if ($index == 6) continue; // Skip 'completed' as it's a final state

                        $isCompleted = $index < $currentProcessIndex;
                        $isCurrent = $index == $currentProcessIndex;

                        // Determine icon class and color
                        $iconClass = '';
                        $iconColor = '';

                        switch ($process) {
                            case 'knitting':
                                $iconClass = 'fa-cogs';
                                break;
                            case 'qc':
                                $iconClass = 'fa-search';
                                break;
                            case 'sewing':
                                $iconClass = 'fa-cut';
                                break;
                            case 'setting':
                                $iconClass = 'fa-sliders-h';
                                break;
                            case 'lipatan':
                                $iconClass = 'fa-folder';
                                break;
                            case 'packing':
                                $iconClass = 'fa-box';
                                break;
                        }

                        if ($isCompleted) {
                            $iconColor = 'text-success';
                        } elseif ($isCurrent) {
                            $iconColor = 'text-primary';
                        } else {
                            $iconColor = 'text-muted';
                        }

                        // Build the icon element
                        $quantity = '';

                        // Add actual quantity if available
                        $qtyProperty = 'actual_qty_' . $process;
                        if ($workOrder->$qtyProperty) {
                            $quantity = ' (' . $workOrder->$qtyProperty . ')';
                        }

                        $icons .= '<span class="me-2" title="' . ucfirst($process) . $quantity . '">';
                        $icons .= '<i class="fas ' . $iconClass . ' ' . $iconColor . '"></i>';
                        $icons .= '</span>';
                    }

                    return $icons;
                })
                ->rawColumns(['action', 'qrcode', 'status', 'progress_icons'])
                ->make(true);
        }

        return view('workorders::index', [
            'statuses' => $statuses,
            'request' => $request,
            'status' => $request->status
        ]);
    }

    /**
     * Preview work order progress
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function preview($id)
    {
        $workOrder = WorkOrder::with(['productionPlan', 'productionPlan.machineAssignments.mesin'])
            ->findOrFail($id);

        // Extract machine ID from work order code
        $machineId = null;
        if (preg_match('/\-M(\d+)$/', $workOrder->work_order_code, $matches)) {
            $machineId = $matches[1];
        }

        // Find the machine assignments for this machine
        $machineAssignments = $workOrder->productionPlan->machineAssignments
            ->where('machine_id', $machineId)
            ->first();

        // Get machine name if available
        $machineName = $machineAssignments && isset($machineAssignments->mesin)
            ? $machineAssignments->mesin->name
            : "Mesin #$machineId";

        // Status HTML for display
        $badgeClass = 'badge-secondary';
        switch ($workOrder->status) {
            case 'knitting':
                $badgeClass = 'badge-info';
                break;
            case 'qc':
                $badgeClass = 'badge-warning';
                break;
            case 'sewing':
                $badgeClass = 'badge-primary';
                break;
            case 'setting':
                $badgeClass = 'badge-success';
                break;
            case 'lipatan':
                $badgeClass = 'badge-dark';
                break;
            case 'packing':
                $badgeClass = 'badge-success';
                break;
            case 'completed':
                $badgeClass = 'badge-success';
                break;
        }
        $statusHtml = '<span class="badge ' . $badgeClass . '">' . ucfirst($workOrder->status) . '</span>';

        // Collect PIC data from machine assignments
        $picKnitting = $machineAssignments->pic ?? '-';
        $picQc = $machineAssignments->pic_qc ?? '-';
        $picSewing = $machineAssignments->pic_sewing ?? '-';
        $picSetting = $machineAssignments->pic_setting ?? '-';
        $picLipatan = $machineAssignments->pic_lipatan ?? '-';
        $picPacking = $machineAssignments->pic_packing ?? '-';

        // Prepare response data
        $responseData = [
            'id' => $workOrder->id,
            'work_order_code' => $workOrder->work_order_code,
            'spk_code' => $workOrder->productionPlan->code ?? 'N/A',
            'machine' => $machineName,
            'status' => ucfirst($workOrder->status),
            'status_html' => $statusHtml,
            'total_qty_plan' => $workOrder->total_qty_plan,
            'notes' => $workOrder->notes,

            // Process quantities and BS data
            'actual_qty_knitting' => $workOrder->actual_qty_knitting,
            'actual_qty_qc' => $workOrder->actual_qty_qc,
            'actual_qty_sewing' => $workOrder->actual_qty_sewing,
            'actual_qty_setting' => $workOrder->actual_qty_setting,
            'actual_qty_lipatan' => $workOrder->actual_qty_lipatan,
            'actual_qty_packing' => $workOrder->actual_qty_packing,

            // BS A data
            'bs_a_qty_knitting' => $workOrder->bs_a_qty,
            'bs_a_qty_qc' => $workOrder->bs_a_qty_qc,
            'bs_a_qty_sewing' => $workOrder->bs_a_qty_sewing,
            'bs_a_qty_setting' => $workOrder->bs_a_qty_setting,
            'bs_a_qty_lipatan' => $workOrder->bs_a_qty_lipatan,
            'bs_a_qty_packing' => $workOrder->bs_a_qty_packing,

            // BS B data
            'bs_b_qty_knitting' => $workOrder->bs_b_qty,
            'bs_b_qty_qc' => $workOrder->bs_b_qty_qc,
            'bs_b_qty_sewing' => $workOrder->bs_b_qty_sewing,
            'bs_b_qty_setting' => $workOrder->bs_b_qty_setting,
            'bs_b_qty_lipatan' => $workOrder->bs_b_qty_lipatan,
            'bs_b_qty_packing' => $workOrder->bs_b_qty_packing,

            // BS C data
            'bs_c_qty_knitting' => $workOrder->bs_c_qty,
            'bs_c_qty_qc' => $workOrder->bs_c_qty_qc,
            'bs_c_qty_sewing' => $workOrder->bs_c_qty_sewing,
            'bs_c_qty_setting' => $workOrder->bs_c_qty_setting,
            'bs_c_qty_lipatan' => $workOrder->bs_c_qty_lipatan,
            'bs_c_qty_packing' => $workOrder->bs_c_qty_packing,

            // Majun data
            'majun_gram_knitting' => $workOrder->majun_gram,
            'majun_gram_qc' => $workOrder->majun_gram_qc,
            'majun_gram_sewing' => $workOrder->majun_gram_sewing,
            'majun_gram_setting' => $workOrder->majun_gram_setting,
            'majun_gram_lipatan' => $workOrder->majun_gram_lipatan,
            'majun_gram_packing' => $workOrder->majun_gram_packing,

            // PIC data
            'pic_knitting' => $picKnitting,
            'pic_qc' => $picQc,
            'pic_sewing' => $picSewing,
            'pic_setting' => $picSetting,
            'pic_lipatan' => $picLipatan,
            'pic_packing' => $picPacking,

            // Date data
            'start_date' => $workOrder->start_date,
            'end_date' => $workOrder->end_date,
        ];

        return response()->json($responseData);
    }

    // batas view progress all work orders
    /**
     * Display the specified work order.
     *
     * @param  \App\Models\WorkOrder  $workOrder
     * @return \Illuminate\Http\Response
     */
    public function show(WorkOrder $workOrder)
    {
        // $this->authorize('view', $workOrder);
        return view('workorders::show', compact('workOrder'));
    }

    /**
     * Update a specific stage of the work order.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\WorkOrder  $workOrder
     * @return \Illuminate\Http\Response
     */
    public function updateStage(Request $request, WorkOrder $workOrder)
    {
        $this->authorize('update', $workOrder);

        $validated = $request->validate([
            'stage' => 'required|in:knitting,qc,sewing,setting,lipatan,packing',
            'status' => 'required|in:not_started,pending,in_progress,completed',
            'assigned_to' => 'nullable|exists:users,id',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'notes' => 'nullable|string|max:500'
        ]);

        $stage = $validated['stage'];

        // Set up field names based on stage
        $statusField = $stage . '_status';
        $assignedToField = $stage . '_assigned_to';
        $startDateField = $stage . '_start_date';
        $endDateField = $stage . '_end_date';
        $notesField = $stage . '_notes';

        // Update work order fields
        $workOrder->{$statusField} = $validated['status'];
        $workOrder->{$assignedToField} = $validated['assigned_to'];

        if (isset($validated['start_date'])) {
            $workOrder->{$startDateField} = $validated['start_date'];
        }

        if (isset($validated['end_date'])) {
            $workOrder->{$endDateField} = $validated['end_date'];
        }

        if (isset($validated['notes'])) {
            $workOrder->{$notesField} = $validated['notes'];
        }

        // Update overall status based on stages
        $this->updateOverallStatus($workOrder);

        $workOrder->save();

        // Create activity log
        activity()
            ->performedOn($workOrder)
            ->causedBy(Auth::user())
            ->withProperties([
                'stage' => $stage,
                'status' => $validated['status'],
                'assigned_to' => $validated['assigned_to'] ?? null
            ])
            ->log('Updated work order stage status');

        return redirect()->route('workorders.show', $workOrder)
            ->with('success', ucfirst($stage) . ' stage has been updated successfully.');
    }

    /**
     * Update the overall status of the work order based on stages.
     *
     * @param  \App\Models\WorkOrder  $workOrder
     * @return void
     */
    private function updateOverallStatus(WorkOrder $workOrder)
    {
        $stages = ['knitting', 'qc', 'sewing', 'setting', 'lipatan', 'packing'];
        $completedStages = 0;
        $inProgressStages = 0;
        $pendingStages = 0;

        foreach ($stages as $stage) {
            $statusField = $stage . '_status';

            if ($workOrder->{$statusField} === 'completed') {
                $completedStages++;
            } elseif ($workOrder->{$statusField} === 'in_progress') {
                $inProgressStages++;
            } elseif ($workOrder->{$statusField} === 'pending') {
                $pendingStages++;
            }
        }

        // All stages are completed
        if ($completedStages === count($stages)) {
            $workOrder->status = 'completed';
            $workOrder->completed_at = now();
        }
        // At least one stage is in progress
        elseif ($inProgressStages > 0) {
            $workOrder->status = 'in_progress';
        }
        // At least one stage is pending and none are in progress
        elseif ($pendingStages > 0 && $inProgressStages === 0) {
            $workOrder->status = 'pending';
        }
        // All stages are not started
        else {
            $workOrder->status = 'not_started';
        }
    }
    // batas view progress all work orders

    // KNITTING PROSES
    public function knittingProcess(Request $request)
    {
        if ($request->ajax()) {
            $query = WorkOrder::with(['productionPlan', 'productionPlan.machineAssignments.mesin'])
                ->where('status', 'knitting')
                ->where(function ($q) {
                    $q->whereColumn('actual_qty_knitting', '<', 'total_qty_plan')
                        ->orWhereNull('actual_qty_knitting');
                });

            // Filter berdasarkan kode work order jika ada
            if ($request->has('search_work_order_code') && !empty($request->search_work_order_code)) {
                $query->where('work_order_code', 'like', '%' . $request->search_work_order_code . '%');
            }

            // Filter berdasarkan kode SPK jika ada
            if ($request->has('search_spk_code') && !empty($request->search_spk_code)) {
                $query->whereHas('productionPlan', function ($q) use ($request) {
                    $q->where('code', 'like', '%' . $request->search_spk_code . '%');
                });
            }

            // Filter berdasarkan mesin jika ada
            if ($request->has('search_machine') && !empty($request->search_machine)) {
                $machineSearch = $request->search_machine;
                $query->where(function ($q) use ($machineSearch) {
                    $q->where('work_order_code', 'like', '%M' . $machineSearch . '%')
                        ->orWhereHas('productionPlan.machineAssignments.mesin', function ($q) use ($machineSearch) {
                            $q->where('name', 'like', '%' . $machineSearch . '%');
                        });
                });
            }

            $query = $query->orderByRaw('created_at DESC')->get();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($workOrder) {
                    return '<a href="' . route('workorders.process.form', ['id' => $workOrder->id, 'process' => 'knitting']) . '"
           class="btn btn-primary btn-sm">
            <i class="fas fa-play me-1"></i> Mulai Proses Knitting
        </a>';
                })
                ->addColumn('qrcode', function ($workOrder) {
                    return QrCode::size(50)->generate($workOrder->work_order_code);
                })
                ->addColumn('spk_code', function ($workOrder) {
                    return $workOrder->productionPlan->code ?? 'N/A';
                })
                ->addColumn('machine', function ($workOrder) {
                    // Handle case when productionPlan is null
                    if (!$workOrder->productionPlan) {
                        return 'N/A';
                    }

                    // Extract machine ID from work order code
                    $machineId = null;
                    if (preg_match('/\-M(\d+)$/', $workOrder->work_order_code, $matches)) {
                        $machineId = $matches[1];
                    }

                    // Check if machineAssignments exists
                    if (!$workOrder->productionPlan->machineAssignments) {
                        return "Mesin #$machineId";
                    }

                    // Find the machine assignments for this machine
                    $machineAssignments = $workOrder->productionPlan->machineAssignments->where('machine_id', $machineId);

                    // Get machine name if available
                    if ($machineAssignments->isEmpty()) {
                        return "Mesin #$machineId";
                    }

                    $firstAssignment = $machineAssignments->first();
                    return $firstAssignment->mesin->name ?? "Mesin #$machineId";
                })
                ->addColumn('pic', function ($workOrder) {
                    // Handle case when productionPlan is null
                    if (!$workOrder->productionPlan) {
                        return 'Tidak ada PIC';
                    }

                    // Extract machine ID from work order code
                    $machineId = null;
                    if (preg_match('/\-M(\d+)$/', $workOrder->work_order_code, $matches)) {
                        $machineId = $matches[1];
                    }

                    // Check if machineAssignments exists
                    if (!$workOrder->productionPlan->machineAssignments) {
                        return 'Tidak ada PIC';
                    }

                    // Find the machine assignments for this machine
                    $machineAssignments = $workOrder->productionPlan->machineAssignments->where('machine_id', $machineId);

                    // Get PICs for this machine
                    $pics = $machineAssignments->pluck('pic')->filter()->implode(', ');
                    return $pics ?: 'Tidak ada PIC';
                })
                ->editColumn('actual_qty_knitting', function ($workOrder) {
                    return $workOrder->actual_qty_knitting ?? 0;
                })
                ->addColumn('qty_transferred', function ($workOrder) {
                    // Get the next stage based on the current stage
                    $nextStage = $this->getNextStage('knitting'); // Assuming 'dyeing' is next
                    $nextStageField = "actual_qty_" . $nextStage;
                    return $workOrder->$nextStageField ?? 0;
                })
                ->addColumn('remaining_qty', function ($workOrder) {
                    // Get the next stage based on the current stage
                    $nextStage = $this->getNextStage('knitting');
                    $nextStageField = "actual_qty_" . $nextStage;
                    $transferredQty = $workOrder->$nextStageField ?? 0;

                    // Calculate remaining qty as total plan minus transferred
                    return $workOrder->total_qty_plan - $transferredQty;
                })
                ->addColumn('status', function ($workOrder) {
                    $badgeClass = 'badge-secondary';
                    switch ($workOrder->status) {
                        case 'knitting':
                            $badgeClass = 'badge-info';
                            break;
                        case 'draft':
                            $badgeClass = 'badge-secondary';
                            break;
                    }
                    return '<span class="badge ' . $badgeClass . '">' . ucfirst($workOrder->status) . '</span>';
                })
                ->rawColumns(['action', 'qrcode', 'status'])
                ->make(true);
        }
        return view('workorders::process.knitting');
    }

    // action update knitting proses
    public function showProcessForm($id, $process)
    {
        $workOrder = WorkOrder::with(['productionPlan', 'workOrderDetails'])->findOrFail($id);
        $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
        // Get product IDs from work order details
        $productIds = $workOrder->workOrderDetails->pluck('id_product')->toArray();
        // In your controller:
        $productSizes = DB::table('m_bom_spk')
            ->whereIn('product_id', $productIds)
            ->select(
                'product_id',
                'body_2_panjang_HT_168',
                'body_1_panjang_HT_168',
                'body_2_panjang_DK_168',
                'body_1_panjang_DK_168'
            )
            ->get()
            ->mapWithKeys(function ($item) {
                // Choose HT_168 or fallback to DK_168 if null or '0.00'
                $body2Value = $item->body_2_panjang_HT_168;
                if ($body2Value === null || trim($body2Value) == '0.00') {
                    $body2Value = $item->body_2_panjang_DK_168;
                }
                $body1Value = $item->body_1_panjang_HT_168;
                if ($body1Value === null || trim($body1Value) == '0.00') {
                    $body1Value = $item->body_1_panjang_DK_168;
                }

                // Format values (remove trailing zeros)
                $formatValue = function ($value) {
                    if ($value === null || trim($value) == '0.00') return null;
                    $value = floatval($value);
                    return $value == floor($value) ? (string)intval($value) : (string)$value;
                };

                $body2 = $formatValue($body2Value);
                $body1 = $formatValue($body1Value);

                // Conditional display logic
                $sizeString = '';
                if ($body2 !== null && $body1 !== null) {
                    $sizeString = "{$body2}x{$body1}";
                } elseif ($body2 !== null) {
                    $sizeString = $body2;
                } elseif ($body1 !== null) {
                    $sizeString = $body1;
                } else {
                    $sizeString = 'N/A'; // Only if both are null
                }

                return [
                    $item->product_id => $sizeString
                ];
            })
            ->toArray();
        // Calculate remaining quantities to process
        $remainingQty = 0;
        if ($process == 'knitting') {
            $remainingQty = $workOrder->total_qty_plan - ($workOrder->actual_qty_knitting ?? 0);
        } else {
            $previousStage = $this->getPreviousStage($process);
            $previousStageField = "actual_qty_$previousStage";
            $currentStageField = "actual_qty_$process";
            $processedInPrevious = $workOrder->$previousStageField ?? 0;
            $processedInCurrent = $workOrder->$currentStageField ?? 0;
            $remainingQty = $processedInPrevious - $processedInCurrent;
        }
        return view("workorders::process.form", [
            'workOrder' => $workOrder,
            'machineAssignments' => $machineAssignments,
            'process' => $process,
            'remainingQty' => $remainingQty,
            'productSizes' => $productSizes
        ]);
    }

    public function processWorkOrder(Request $request, $id, $process)
    {
        // Check if this is a transfer request
        $isTransfer = $request->has('is_transfer') && $request->is_transfer == 1;
        if ($isTransfer) {
            return $this->transferToNextStage($request, $id);
        }

        // Validate process
        if (!in_array($process, $this->stages)) {
            return redirect()->back()->with('error', 'Invalid process stage');
        }

        // Validate the request data
        $rules = [
            'processed_qty' => 'required|decimal:0,2|min:1',
            'bs_a_qty' => 'nullable|decimal:0,2|min:0',
            'bs_b_qty' => 'nullable|decimal:0,2|min:0',
            'bs_c_qty' => 'nullable|decimal:0,2|min:0',
            'majun_gram' => 'nullable|decimal:0,2|min:0',
            'notes' => 'nullable|string',
            // Add validation for process start and end times
            'process_start_time' => 'nullable|date_format:Y-m-d H:i:s',
            'process_end_time' => 'nullable|date_format:Y-m-d H:i:s',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $workOrder = WorkOrder::findOrFail($id);
            $now = now();
            $processStartTime = $request->process_start_time ?? $now;
            $processEndTime = $request->process_end_time ?? $now;

            // Check if this is a valid operation based on the current status
            if ($process == 'knitting') {
                // For knitting, check if remaining qty to process
                $remainingQty = $workOrder->total_qty_plan - ($workOrder->actual_qty_knitting ?? 0);
                if ($remainingQty < $request->processed_qty) {
                    return redirect()->back()->with('error', "Cannot process more than remaining quantity ($remainingQty)");
                }

                // Handle machine assignments for knitting process
                if ($request->has('machine_assignments')) {
                    foreach ($request->machine_assignments as $index => $machineData) {
                        $machineId = $machineData['machine_id'] ?? null;
                        $processedQty = $machineData['actual_qty_knitting'] ?? 0;

                        if ($machineId && $processedQty > 0) {
                            $machineAssignment = PlanMachineAssignment::findOrFail($machineId);
                            $machineAssignment->actual_qty_knitting = ($machineAssignment->actual_qty_knitting ?? 0) + $processedQty;
                            $machineAssignment->bs_a_qty_knitting = ($machineAssignment->bs_a_qty_knitting ?? 0) + ($machineData['bs_a_qty'] ?? 0);
                            $machineAssignment->bs_b_qty_knitting = ($machineAssignment->bs_b_qty_knitting ?? 0) + ($machineData['bs_b_qty'] ?? 0);
                            $machineAssignment->bs_c_qty_knitting = ($machineAssignment->bs_c_qty_knitting ?? 0) + ($machineData['bs_c_qty'] ?? 0);
                            $machineAssignment->majun_gram_knitting = ($machineAssignment->majun_gram_knitting ?? 0) + ($machineData['majun_gram'] ?? 0);
                            $machineAssignment->notes = $request->notes;
                            $machineAssignment->save();
                        }
                    }
                }
            } else {
                // For other stages, check if previous stage has processed enough
                $previousStage = $this->getPreviousStage($process);
                $previousStageField = "actual_qty_$previousStage";
                $currentStageField = "actual_qty_$process";

                $processedInPrevious = $workOrder->$previousStageField ?? 0;
                $processedInCurrent = $workOrder->$currentStageField ?? 0;
                $remainingQty = $processedInPrevious - $processedInCurrent;

                if ($remainingQty < $request->processed_qty) {
                    return redirect()->back()->with('error', "Cannot process more than received from previous stage ($remainingQty)");
                }

                // Update machine assignments for other processes
                $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
                if ($machineAssignments->count() > 0) {
                    foreach ($machineAssignments as $assignment) {
                        $assignment->{"actual_qty_$process"} = ($assignment->{"actual_qty_$process"} ?? 0) + $request->processed_qty / $machineAssignments->count();

                        if ($process == 'qc') {
                            $assignment->bs_a_qty_qc = ($assignment->bs_a_qty_qc ?? 0) + ($request->bs_a_qty ?? 0) / $machineAssignments->count();
                            $assignment->bs_b_qty_qc = ($assignment->bs_b_qty_qc ?? 0) + ($request->bs_b_qty ?? 0) / $machineAssignments->count();
                            $assignment->bs_c_qty_qc = ($assignment->bs_c_qty_qc ?? 0) + ($request->bs_c_qty ?? 0) / $machineAssignments->count();
                            $assignment->majun_gram_qc = ($assignment->majun_gram_qc ?? 0) + ($request->majun_gram ?? 0) / $machineAssignments->count();
                        }

                        $assignment->save();
                    }
                }
            }

            // Update the work order
            $currentStageField = "actual_qty_$process";
            $workOrder->$currentStageField = ($workOrder->$currentStageField ?? 0) + $request->processed_qty;

            // Update BS and majun fields based on the process
            if ($process == 'knitting' || $process == 'qc') {
                $bsASuffix = $process == 'qc' ? '_qc' : '';
                $bsBSuffix = $process == 'qc' ? '_qc' : '';
                $bsCSuffix = $process == 'qc' ? '_qc' : '';
                $majunSuffix = $process == 'qc' ? '_qc' : '';

                $workOrder->{"bs_a_qty$bsASuffix"} = ($workOrder->{"bs_a_qty$bsASuffix"} ?? 0) + ($request->bs_a_qty ?? 0);
                $workOrder->{"bs_b_qty$bsBSuffix"} = ($workOrder->{"bs_b_qty$bsBSuffix"} ?? 0) + ($request->bs_b_qty ?? 0);
                $workOrder->{"bs_c_qty$bsCSuffix"} = ($workOrder->{"bs_c_qty$bsCSuffix"} ?? 0) + ($request->bs_c_qty ?? 0);
                $workOrder->{"majun_gram$majunSuffix"} = ($workOrder->{"majun_gram$majunSuffix"} ?? 0) + ($request->majun_gram ?? 0);
            }

            // Update operator and notes
            $workOrder->notes = $request->notes;
            // $workOrder->operator = $request->operator;

            // Update status if needed
            $nextStage = $this->getNextStage($process);

            // Set status to next stage if this is first processing for this stage
            if ($workOrder->status != $nextStage) {
                $workOrder->status = $nextStage ?? $process;
            }

            // If fully processed at the final stage (packing), mark as completed
            if ($process == 'packing' && $workOrder->actual_qty_packing >= $workOrder->actual_qty_lipatan) {
                $workOrder->status = 'completed';
            }

            $workOrder->save();

            // Also update workorder detail for traceability
            $workOrderDetail = WorkOrderDetail::where('work_order_id', $id)->first();
            if ($workOrderDetail) {
                $workOrderDetail->{"qty_$process"} = ($workOrderDetail->{"qty_$process"} ?? 0) + $request->processed_qty;

                if ($process == 'knitting' || $process == 'qc') {
                    $bsASuffix = $process == 'qc' ? '_qc' : '';
                    $bsBSuffix = $process == 'qc' ? '_qc' : '';
                    $bsCSuffix = $process == 'qc' ? '_qc' : '';
                    $majunSuffix = $process == 'qc' ? '_qc' : '';

                    $workOrderDetail->{"bs_a_qty$bsASuffix"} = ($workOrderDetail->{"bs_a_qty$bsASuffix"} ?? 0) + ($request->bs_a_qty ?? 0);
                    $workOrderDetail->{"bs_b_qty$bsBSuffix"} = ($workOrderDetail->{"bs_b_qty$bsBSuffix"} ?? 0) + ($request->bs_b_qty ?? 0);
                    $workOrderDetail->{"bs_c_qty$bsCSuffix"} = ($workOrderDetail->{"bs_c_qty$bsCSuffix"} ?? 0) + ($request->bs_c_qty ?? 0);
                    $workOrderDetail->{"majun_gram$majunSuffix"} = ($workOrderDetail->{"majun_gram$majunSuffix"} ?? 0) + ($request->majun_gram ?? 0);
                }

                $workOrderDetail->status = $workOrder->status;
                $workOrderDetail->save();
            }

            // Add process history record
            $historyId = $this->createProcessHistory($workOrder->id, $process, $request);

            // Record process time
            $this->recordProcessTime($workOrder->id, $process, $processStartTime, $processEndTime, $request->shift ?? 1);

            DB::commit();

            return redirect()->route('workorders.process', ['process' => $process])
                ->with('success', "Work order Berhasil Di Proses. Pindah ke Work order $nextStage.");
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Error processing work order: ' . $e->getMessage());
        }
    }

    // Create process history record - Updated to return the ID of the created record
    private function createProcessHistory($workOrderId, $process, $request)
    {
        $history = WorkOrderProcessHistory::create([
            'work_order_id' => $workOrderId,
            'process' => $process,
            'processed_qty' => $request->processed_qty,
            'bs_a_qty' => $request->bs_a_qty ?? 0,
            'bs_b_qty' => $request->bs_b_qty ?? 0,
            'bs_c_qty' => $request->bs_c_qty ?? 0,
            'majun_gram' => $request->majun_gram ?? 0,
            'notes' => $request->notes,
            'processed_by' => auth()->id(),
            'processed_at' => now()
        ]);

        return $history->id;
    }

    // New method to record process time
    private function recordProcessTime($workOrderId, $process, $startTime, $endTime, $shift)
    {
        // Get the BOM process ID for this process (you might need to implement this lookup)
        $bomProcessId = $this->getBomProcessIdByName($process);

        // Calculate duration
        $start = new \DateTime($startTime);
        $end = new \DateTime($endTime);
        $interval = $start->diff($end);

        // Format the duration as time (H:i:s)
        $duration = sprintf(
            '%02d:%02d:%02d',
            $interval->h + ($interval->days * 24),
            $interval->i,
            $interval->s
        );

        // Create the record
        return DB::table('t_manufacture_work_process_time')->insert([
            'id_bom_process' => $bomProcessId,
            'id_work_order' => $workOrderId,
            'shift' => $shift,
            'name_process_start' => $startTime,
            'name_process_end' => $endTime,
            'duration' => $duration,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    // Helper method to get BOM process ID by process name
    private function getBomProcessIdByName($processName)
    {
        // You'll need to implement this method based on your data structure
        // This is a placeholder - replace with actual implementation
        $processMap = [
            'knitting' => 1,
            'qc' => 2,
            'sewing' => 3,
            'setting' => 4,
            'lipatan' => 5,
            'packing' => 6
        ];

        return $processMap[$processName] ?? 1; // Default to 1 if not found
    }

    // KNITTING PROSES

    // QC PROSES
    public function qcProcess(Request $request)
    {
        if ($request->ajax()) {
            $query = WorkOrder::with(['productionPlan', 'productionPlan.machineAssignments.mesin'])
                ->where('status', 'qc')
                ->where(function ($q) {
                    $q->whereColumn('actual_qty_qc', '<', 'total_qty_plan')
                        ->orWhereNull('actual_qty_qc');
                });

            // Filter berdasarkan kode work order jika ada
            if ($request->has('search_work_order_code') && !empty($request->search_work_order_code)) {
                $query->where('work_order_code', 'like', '%' . $request->search_work_order_code . '%');
            }

            // Filter berdasarkan kode SPK jika ada
            if ($request->has('search_spk_code') && !empty($request->search_spk_code)) {
                $query->whereHas('productionPlan', function ($q) use ($request) {
                    $q->where('code', 'like', '%' . $request->search_spk_code . '%');
                });
            }

            // Filter berdasarkan mesin jika ada
            if ($request->has('search_machine') && !empty($request->search_machine)) {
                $machineSearch = $request->search_machine;
                $query->where(function ($q) use ($machineSearch) {
                    $q->where('work_order_code', 'like', '%M' . $machineSearch . '%')
                        ->orWhereHas('productionPlan.machineAssignments.mesin', function ($q) use ($machineSearch) {
                            $q->where('name', 'like', '%' . $machineSearch . '%');
                        });
                });
            }

            // Filter berdasarkan PIC QC jika ada
            if ($request->has('search_pic_qc') && !empty($request->search_pic_qc)) {
                $query->whereHas('productionPlan.machineAssignments', function ($q) use ($request) {
                    $q->where('pic_qc', 'like', '%' . $request->search_pic_qc . '%');
                });
            }

            // Filter berdasarkan total_qty_plan jika ada
            if ($request->has('search_total_qty') && !empty($request->search_total_qty)) {
                $query->where('actual_qty_qc', '=', $request->search_total_qty);
            }

            // Filter berdasarkan actual_qty_qc jika ada
            if ($request->has('search_actual_qty_qc') && !empty($request->search_actual_qty_qc)) {
                $query->where('actual_qty_qc', '=', $request->search_actual_qty_qc);
            }

            // Filter berdasarkan status jika ada
            if ($request->has('search_status') && !empty($request->search_status)) {
                $query->where('status', '=', $request->search_status);
            }

            $query = $query->orderByRaw('created_at DESC')->get();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($workOrder) {
                    return '<a href="' . route('workorders.process.formQc', ['id' => $workOrder->id, 'process' => 'qc']) . '" 
                class="btn btn-primary btn-sm">
                <i class="fas fa-play me-1"></i> Mulai Proses Qc
            </a>';
                })
                ->addColumn('qrcode', function ($workOrder) {
                    return QrCode::size(50)->generate($workOrder->work_order_code);
                })
                ->addColumn('spk_code', function ($workOrder) {
                    return $workOrder->productionPlan->code ?? 'N/A';
                })
                ->addColumn('pic', function ($workOrder) {
                    // Mengambil PIC umum dari machine assignment
                    $machineAssignment = $workOrder->productionPlan->machineAssignments->first();
                    return $machineAssignment->pic ?? 'N/A';
                })
                ->addColumn('remaining_qty', function ($workOrder) {
                    return $workOrder->total_qty_plan - ($workOrder->actual_qty_qc ?? 0);
                })
                ->addColumn('status', function ($workOrder) {
                    $badgeClass = 'badge-secondary';
                    switch ($workOrder->status) {
                        case 'knitting':
                            $badgeClass = 'badge-info';
                            break;
                        case 'draft':
                            $badgeClass = 'badge-secondary';
                            break;
                        case 'qc':
                            $badgeClass = 'badge-success';
                            break;
                    }
                    return '<span class="badge ' . $badgeClass . '">' . ucfirst($workOrder->status) . '</span>';
                })
                ->rawColumns(['action', 'qrcode', 'status'])
                ->make(true);
        }

        return view('workorders::process.qc');
    }

    public function showProcessQcForm($id, $process)
    {
        $workOrder = WorkOrder::with(['productionPlan', 'workOrderDetails'])->findOrFail($id);
        $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
        // Get product IDs from work order details
        $productIds = $workOrder->workOrderDetails->pluck('id_product')->toArray();
        // In your controller:
        $productSizes = DB::table('m_bom_spk')
            ->whereIn('product_id', $productIds)
            ->select(
                'product_id',
                'body_2_panjang_HT_168',
                'body_1_panjang_HT_168',
                'body_2_panjang_DK_168',
                'body_1_panjang_DK_168'
            )
            ->get()
            ->mapWithKeys(function ($item) {
                // Choose HT_168 or fallback to DK_168 if null or '0.00'
                $body2Value = $item->body_2_panjang_HT_168;
                if ($body2Value === null || trim($body2Value) == '0.00') {
                    $body2Value = $item->body_2_panjang_DK_168;
                }
                $body1Value = $item->body_1_panjang_HT_168;
                if ($body1Value === null || trim($body1Value) == '0.00') {
                    $body1Value = $item->body_1_panjang_DK_168;
                }

                // Format values (remove trailing zeros)
                $formatValue = function ($value) {
                    if ($value === null || trim($value) == '0.00') return null;
                    $value = floatval($value);
                    return $value == floor($value) ? (string)intval($value) : (string)$value;
                };

                $body2 = $formatValue($body2Value);
                $body1 = $formatValue($body1Value);

                // Conditional display logic
                $sizeString = '';
                if ($body2 !== null && $body1 !== null) {
                    $sizeString = "{$body2}x{$body1}";
                } elseif ($body2 !== null) {
                    $sizeString = $body2;
                } elseif ($body1 !== null) {
                    $sizeString = $body1;
                } else {
                    $sizeString = 'N/A'; // Only if both are null
                }

                return [
                    $item->product_id => $sizeString
                ];
            })
            ->toArray();
        // Calculate remaining quantities to process
        $remainingQty = 0;
        if ($process == 'knitting') {
            $remainingQty = $workOrder->total_qty_plan - ($workOrder->actual_qty_knitting ?? 0);
        } else {
            $previousStage = $this->getPreviousStage($process);
            $previousStageField = "actual_qty_$previousStage";
            $currentStageField = "actual_qty_$process";
            $processedInPrevious = $workOrder->$previousStageField ?? 0;
            $processedInCurrent = $workOrder->$currentStageField ?? 0;
            $remainingQty = $processedInPrevious - $processedInCurrent;
        }
        return view("workorders::process.formQc", [
            'workOrder' => $workOrder,
            'machineAssignments' => $machineAssignments,
            'process' => $process,
            'remainingQty' => $remainingQty,
            'productSizes' => $productSizes
        ]);
    }

    // public function processQcWorkOrder(Request $request, $id, $process)
    // {
    //     try {
    //         // Check if this is a transfer request
    //         $isTransfer = $request->has('is_transfer') && $request->is_transfer == 1;
    //         if ($isTransfer) {
    //             return $this->transferToNextStage($request, $id);
    //         }

    //         // Validate process
    //         if ($process !== 'qc') {
    //             return redirect()->back()->with('error', 'Invalid process stage for QC');
    //         }

    //         // PERBAIKAN: Tambahkan logging untuk debug
    //         Log::info('QC Process Request Data:', $request->all());

    //         // Validate the request - PERBAIKAN: Sesuaikan validasi dengan nama field di form
    //         $rules = [
    //             'qc_pic' => 'required|string|max:255',
    //             'process_start_time' => 'required|date_format:Y-m-d H:i:s',
    //             'process_end_time' => 'required|date_format:Y-m-d H:i:s',
    //             'total_processed_qty' => 'required|numeric|min:0',
    //             'total_bs_a_qty' => 'nullable|numeric|min:0',
    //             'total_bs_b_qty' => 'nullable|numeric|min:0',
    //             'total_bs_c_qty' => 'nullable|numeric|min:0',
    //             'total_sp_qty' => 'nullable|numeric|min:0', // BARU
    //             'total_majun_gram' => 'nullable|numeric|min:0',
    //             'qc_details' => 'required|array',
    //             'qc_details.*.detail_id' => 'required|numeric',
    //             'qc_details.*.processed_qty' => 'required|numeric|min:0',
    //             'qc_details.*.bs_a_qty' => 'nullable|numeric|min:0',
    //             'qc_details.*.bs_b_qty' => 'nullable|numeric|min:0',
    //             'qc_details.*.bs_c_qty' => 'nullable|numeric|min:0',
    //             'qc_details.*.sp_qty' => 'nullable|numeric|min:0', // BARU
    //             'qc_details.*.majun_gram' => 'nullable|numeric|min:0',
    //             'qc_details.*.qty_from_knitting' => 'nullable|numeric|min:0', // BARU
    //             'notes' => 'nullable|string',
    //         ];

    //         $validator = Validator::make($request->all(), $rules);

    //         if ($validator->fails()) {
    //             Log::error('QC Validation Failed:', $validator->errors()->toArray());
    //             return redirect()->back()
    //                 ->withErrors($validator)
    //                 ->withInput()
    //                 ->with('error', 'Data tidak valid: ' . implode(', ', $validator->errors()->all()));
    //         }

    //         // Retrieve the work order
    //         $workOrder = WorkOrder::findOrFail($id);

    //         // Verify the work order status is appropriate for QC
    //         if ($workOrder->status !== 'qc') {
    //             return redirect()->back()->with('error', 'Work order is not in QC status.');
    //         }

    //         // Check if previous stage (knitting) has processed enough
    //         $processedInKnitting = $workOrder->actual_qty_knitting ?? 0;
    //         $processedInQc = $workOrder->actual_qty_qc ?? 0;
    //         $remainingQty = $processedInKnitting - $processedInQc;

    //         // PERBAIKAN: Gunakan nama field yang benar dari form
    //         $requestProcessedQty = $request->total_processed_qty;

    //         if ($remainingQty < $requestProcessedQty) {
    //             return redirect()->back()->with('error', "Cannot process more than received from knitting stage ($remainingQty)");
    //         }

    //         // Start a database transaction
    //         DB::beginTransaction();

    //         // PERBAIKAN: Calculate totals from form data dengan nama field yang benar
    //         $totalProcessed = floatval($request->total_processed_qty ?? 0);
    //         $totalBsA = floatval($request->total_bs_a_qty ?? 0);
    //         $totalBsB = floatval($request->total_bs_b_qty ?? 0);
    //         $totalBsC = floatval($request->total_bs_c_qty ?? 0);
    //         $totalSp = floatval($request->total_sp_qty ?? 0); // BARU
    //         $totalMajun = floatval($request->total_majun_gram ?? 0);

    //         Log::info('QC Totals Calculated:', [
    //             'totalProcessed' => $totalProcessed,
    //             'totalBsA' => $totalBsA,
    //             'totalBsB' => $totalBsB,
    //             'totalBsC' => $totalBsC,
    //             'totalMajun' => $totalMajun
    //         ]);

    //         // Process each QC detail
    //         foreach ($request->qc_details as $index => $qcDetail) {
    //             $detailId = $qcDetail['detail_id'];

    //             $workOrderDetail = WorkOrderDetail::where('id', $detailId)
    //                 ->where('work_order_id', $id)
    //                 ->first();

    //             if (!$workOrderDetail) {
    //                 DB::rollBack();
    //                 return redirect()->back()
    //                     ->withInput()
    //                     ->with('error', 'Invalid work order detail ID: ' . $detailId);
    //             }

    //             // Update the detail with QC information
    //             $workOrderDetail->bs_a_qty_qc = floatval($qcDetail['bs_a_qty'] ?? 0);
    //             $workOrderDetail->bs_b_qty_qc = floatval($qcDetail['bs_b_qty'] ?? 0);
    //             $workOrderDetail->bs_c_qty_qc = floatval($qcDetail['bs_c_qty'] ?? 0);
    //             $workOrderDetail->sp_qty_qc = floatval($qcDetail['sp_qty'] ?? 0); // BARU
    //             $workOrderDetail->majun_gram_qc = floatval($qcDetail['majun_gram'] ?? 0);
    //             $workOrderDetail->color = $qcDetail['color'] ?? null;
    //             $workOrderDetail->notes = $qcDetail['notes'] ?? null;
    //             $workOrderDetail->status = 'sewing';

    //             $workOrderDetail->save();
    //         }

    //         // Update machine assignments for QC process
    //         $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
    //         if ($machineAssignments->count() > 0) {
    //             $qtyPerMachine = $totalProcessed / $machineAssignments->count();
    //             $bsAPerMachine = $totalBsA / $machineAssignments->count();
    //             $bsBPerMachine = $totalBsB / $machineAssignments->count();
    //             $bsCPerMachine = $totalBsC / $machineAssignments->count();
    //             $majunPerMachine = $totalMajun / $machineAssignments->count();

    //             foreach ($machineAssignments as $assignment) {
    //                 $assignment->actual_qty_qc = ($assignment->actual_qty_qc ?? 0) + $qtyPerMachine;
    //                 $assignment->bs_a_qty_qc = ($assignment->bs_a_qty_qc ?? 0) + $bsAPerMachine;
    //                 $assignment->bs_b_qty_qc = ($assignment->bs_b_qty_qc ?? 0) + $bsBPerMachine;
    //                 $assignment->bs_c_qty_qc = ($assignment->bs_c_qty_qc ?? 0) + $bsCPerMachine;
    //                 $assignment->majun_gram_qc = ($assignment->majun_gram_qc ?? 0) + $majunPerMachine;
    //                 $assignment->notes = $request->notes;
    //                 $assignment->save();
    //             }
    //         }

    //         // Update work order with QC process information
    //         $workOrder->actual_qty_qc = ($workOrder->actual_qty_qc ?? 0) + $totalProcessed;
    //         $workOrder->bs_a_qty_qc = ($workOrder->bs_a_qty_qc ?? 0) + $totalBsA;
    //         $workOrder->bs_b_qty_qc = ($workOrder->bs_b_qty_qc ?? 0) + $totalBsB;
    //         $workOrder->bs_c_qty_qc = ($workOrder->bs_c_qty_qc ?? 0) + $totalBsC;
    //         $workOrder->sp_qty_qc = ($workOrder->sp_qty_qc ?? 0) + $totalSp;
    //         $workOrder->majun_gram_qc = ($workOrder->majun_gram_qc ?? 0) + $totalMajun;
    //         $workOrder->notes = $request->notes;
    //         $workOrder->qc_pic = $request->qc_pic;

    //         // Update status to next stage (sewing)
    //         $nextStage = $this->getNextStage('qc'); // Should return 'sewing'
    //         $workOrder->status = $nextStage ?? 'sewing';

    //         $workOrderSaved = $workOrder->save();
    //         Log::info('Work Order save result:', ['saved' => $workOrderSaved]);

    //         // Add process history record
    //         $historyId = $this->createProcessHistory($workOrder->id, 'qc', $request);
    //         Log::info('Process History created:', ['id' => $historyId]);

    //         // Record process time
    //         $this->recordProcessTime(
    //             $workOrder->id,
    //             'qc',
    //             $request->process_start_time,
    //             $request->process_end_time,
    //             // $request->shift
    //             '1'
    //         );

    //         // Commit the transaction
    //         DB::commit();

    //         Log::info('QC Process completed successfully for Work Order:', ['id' => $workOrder->id]);

    //         return redirect()->route('workorders.process', ['process' => 'qc'])
    //             ->with('success', 'QC process berhasil tersimpan. pindah ke tahap Sewing.');
    //     } catch (\Exception $e) {
    //         // Rollback the transaction in case of error
    //         DB::rollBack();

    //         // Log the error for debugging
    //         Log::error('QC Process Error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
    //         Log::error('QC Process Stack Trace:', ['trace' => $e->getTraceAsString()]);

    //         return redirect()->back()
    //             ->withInput()
    //             ->with('error', 'Error processing QC data: ' . $e->getMessage());
    //     }
    // }

    public function processQcWorkOrder(Request $request, $id, $process)
    {
        try {
            // Check if this is a transfer request
            $isTransfer = $request->has('is_transfer') && $request->is_transfer == 1;
            if ($isTransfer) {
                return $this->transferToNextStage($request, $id);
            }

            // Validate process
            if ($process !== 'qc') {
                return redirect()->back()->with('error', 'Invalid process stage for QC');
            }

            // PERBAIKAN: Tambahkan logging untuk debug
            Log::info('QC Process Request Data:', $request->all());

            // Validate the request - PERBAIKAN: Tambahkan validasi untuk qty_from_knitting
            $rules = [
                'qc_pic' => 'required|string|max:255',
                'process_start_time' => 'required|date_format:Y-m-d H:i:s',
                'process_end_time' => 'required|date_format:Y-m-d H:i:s',
                'total_processed_qty' => 'required|numeric|min:0',
                'total_bs_a_qty' => 'nullable|numeric|min:0',
                'total_bs_b_qty' => 'nullable|numeric|min:0',
                'total_bs_c_qty' => 'nullable|numeric|min:0',
                'total_sp_qty' => 'nullable|numeric|min:0',
                'total_majun_gram' => 'nullable|numeric|min:0',
                'qc_details' => 'required|array',
                'qc_details.*.detail_id' => 'required|numeric',
                'qc_details.*.processed_qty' => 'required|numeric|min:0',
                'qc_details.*.bs_a_qty' => 'nullable|numeric|min:0',
                'qc_details.*.bs_b_qty' => 'nullable|numeric|min:0',
                'qc_details.*.bs_c_qty' => 'nullable|numeric|min:0',
                'qc_details.*.sp_qty' => 'nullable|numeric|min:0',
                'qc_details.*.majun_gram' => 'nullable|numeric|min:0',
                'qc_details.*.qty_from_knitting' => 'required|numeric|min:0', // BARU: Wajib diisi
                'notes' => 'nullable|string',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                Log::error('QC Validation Failed:', $validator->errors()->toArray());
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Data tidak valid: ' . implode(', ', $validator->errors()->all()));
            }

            // Retrieve the work order
            $workOrder = WorkOrder::findOrFail($id);

            // Verify the work order status is appropriate for QC
            if ($workOrder->status !== 'qc') {
                return redirect()->back()->with('error', 'Work order is not in QC status.');
            }

            // PERBAIKAN: Validasi qty_from_knitting tidak melebihi actual_qty_knitting
            // foreach ($request->qc_details as $index => $qcDetail) {
            //     $detailId = $qcDetail['detail_id'];
            //     $qtyFromKnittingInput = floatval($qcDetail['qty_from_knitting'] ?? 0);

            //     $workOrderDetail = WorkOrderDetail::where('id', $detailId)
            //         ->where('work_order_id', $id)
            //         ->first();

            //     if (!$workOrderDetail) {
            //         return redirect()->back()
            //             ->withInput()
            //             ->with('error', 'Invalid work order detail ID: ' . $detailId);
            //     }

            //     // Validasi: qty dari knitting yang diinput tidak boleh melebihi actual_qty_knitting
            //     $actualQtyKnitting = $workOrderDetail->actual_qty_knitting ?? 0;
            //     if ($qtyFromKnittingInput > $actualQtyKnitting) {
            //         return redirect()->back()
            //             ->withInput()
            //             ->with('error', "Qty dari Knitting untuk produk {$workOrderDetail->product_name} tidak boleh melebihi {$actualQtyKnitting}");
            //     }
            // }

            // PERBAIKAN: Hitung total qty dari knitting berdasarkan input user
            $totalQtyFromKnittingInput = 0;
            foreach ($request->qc_details as $qcDetail) {
                $totalQtyFromKnittingInput += floatval($qcDetail['qty_from_knitting'] ?? 0);
            }

            // Validasi: processed qty tidak boleh melebihi total qty dari knitting yang diinput
            $requestProcessedQty = $request->total_processed_qty;
            if ($totalQtyFromKnittingInput < $requestProcessedQty) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "Jumlah yang diproses ({$requestProcessedQty}) tidak boleh melebihi total qty dari knitting ({$totalQtyFromKnittingInput})");
            }

            // Start a database transaction
            DB::beginTransaction();

            // PERBAIKAN: Calculate totals from form data dengan nama field yang benar
            $totalProcessed = floatval($request->total_processed_qty ?? 0);
            $totalBsA = floatval($request->total_bs_a_qty ?? 0);
            $totalBsB = floatval($request->total_bs_b_qty ?? 0);
            $totalBsC = floatval($request->total_bs_c_qty ?? 0);
            $totalSp = floatval($request->total_sp_qty ?? 0);
            $totalMajun = floatval($request->total_majun_gram ?? 0);

            Log::info('QC Totals Calculated:', [
                'totalProcessed' => $totalProcessed,
                'totalBsA' => $totalBsA,
                'totalBsB' => $totalBsB,
                'totalBsC' => $totalBsC,
                'totalSp' => $totalSp,
                'totalMajun' => $totalMajun,
                'totalQtyFromKnittingInput' => $totalQtyFromKnittingInput
            ]);

            // Process each QC detail
            foreach ($request->qc_details as $index => $qcDetail) {
                $detailId = $qcDetail['detail_id'];

                $workOrderDetail = WorkOrderDetail::where('id', $detailId)
                    ->where('work_order_id', $id)
                    ->first();

                if (!$workOrderDetail) {
                    DB::rollBack();
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Invalid work order detail ID: ' . $detailId);
                }

                // Update the detail with QC information
                $workOrderDetail->bs_a_qty_qc = floatval($qcDetail['bs_a_qty'] ?? 0);
                $workOrderDetail->bs_b_qty_qc = floatval($qcDetail['bs_b_qty'] ?? 0);
                $workOrderDetail->bs_c_qty_qc = floatval($qcDetail['bs_c_qty'] ?? 0);
                $workOrderDetail->sp_qty_qc = floatval($qcDetail['sp_qty'] ?? 0);
                $workOrderDetail->majun_gram_qc = floatval($qcDetail['majun_gram'] ?? 0);
                $workOrderDetail->qty_from_knitting_manual = floatval($qcDetail['qty_from_knitting'] ?? 0); // BARU: Simpan qty dari knitting yang diinput manual
                $workOrderDetail->color = $qcDetail['color'] ?? null;
                $workOrderDetail->notes = $qcDetail['notes'] ?? null;
                $workOrderDetail->status = 'sewing';

                $workOrderDetail->save();
            }

            // Update machine assignments for QC process
            $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
            if ($machineAssignments->count() > 0) {
                $qtyPerMachine = $totalProcessed / $machineAssignments->count();
                $bsAPerMachine = $totalBsA / $machineAssignments->count();
                $bsBPerMachine = $totalBsB / $machineAssignments->count();
                $bsCPerMachine = $totalBsC / $machineAssignments->count();
                $majunPerMachine = $totalMajun / $machineAssignments->count();

                foreach ($machineAssignments as $assignment) {
                    $assignment->actual_qty_qc = ($assignment->actual_qty_qc ?? 0) + $qtyPerMachine;
                    $assignment->bs_a_qty_qc = ($assignment->bs_a_qty_qc ?? 0) + $bsAPerMachine;
                    $assignment->bs_b_qty_qc = ($assignment->bs_b_qty_qc ?? 0) + $bsBPerMachine;
                    $assignment->bs_c_qty_qc = ($assignment->bs_c_qty_qc ?? 0) + $bsCPerMachine;
                    $assignment->majun_gram_qc = ($assignment->majun_gram_qc ?? 0) + $majunPerMachine;
                    $assignment->notes = $request->notes;
                    $assignment->save();
                }
            }

            // Update work order with QC process information
            $workOrder->actual_qty_qc = ($workOrder->actual_qty_qc ?? 0) + $totalProcessed;
            $workOrder->bs_a_qty_qc = ($workOrder->bs_a_qty_qc ?? 0) + $totalBsA;
            $workOrder->bs_b_qty_qc = ($workOrder->bs_b_qty_qc ?? 0) + $totalBsB;
            $workOrder->bs_c_qty_qc = ($workOrder->bs_c_qty_qc ?? 0) + $totalBsC;
            $workOrder->sp_qty_qc = ($workOrder->sp_qty_qc ?? 0) + $totalSp;
            $workOrder->majun_gram_qc = ($workOrder->majun_gram_qc ?? 0) + $totalMajun;
            $workOrder->notes = $request->notes;
            $workOrder->qc_pic = $request->qc_pic;

            // Update status to next stage (sewing)
            $nextStage = $this->getNextStage('qc'); // Should return 'sewing'
            $workOrder->status = $nextStage ?? 'sewing';

            $workOrderSaved = $workOrder->save();
            Log::info('Work Order save result:', ['saved' => $workOrderSaved]);

            // Add process history record
            $historyId = $this->createProcessHistory($workOrder->id, 'qc', $request);
            Log::info('Process History created:', ['id' => $historyId]);

            // Record process time
            $this->recordProcessTime(
                $workOrder->id,
                'qc',
                $request->process_start_time,
                $request->process_end_time,
                '1'
            );

            // Commit the transaction
            DB::commit();

            Log::info('QC Process completed successfully for Work Order:', ['id' => $workOrder->id]);

            return redirect()->route('workorders.process', ['process' => 'qc'])
                ->with('success', 'QC process berhasil tersimpan. pindah ke tahap Sewing.');
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            // Log the error for debugging
            Log::error('QC Process Error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            Log::error('QC Process Stack Trace:', ['trace' => $e->getTraceAsString()]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Error processing QC data: ' . $e->getMessage());
        }
    }
    // QC PROSES

    // SEWING PROSES
    public function sewingProcess(Request $request)
    {
        if ($request->ajax()) {
            $query = WorkOrder::with(['productionPlan', 'productionPlan.machineAssignments.mesin'])
                ->where('status', 'sewing')
                ->where(function ($q) {
                    $q->whereColumn('actual_qty_sewing', '<', 'total_qty_plan')
                        ->orWhereNull('actual_qty_sewing');
                });

            // Filter berdasarkan kode work order jika ada
            if ($request->has('search_work_order_code') && !empty($request->search_work_order_code)) {
                $query->where('work_order_code', 'like', '%' . $request->search_work_order_code . '%');
            }

            // Filter berdasarkan kode SPK jika ada
            if ($request->has('search_spk_code') && !empty($request->search_spk_code)) {
                $query->whereHas('productionPlan', function ($q) use ($request) {
                    $q->where('code', 'like', '%' . $request->search_spk_code . '%');
                });
            }

            // Filter berdasarkan mesin jika ada
            if ($request->has('search_machine') && !empty($request->search_machine)) {
                $machineSearch = $request->search_machine;
                $query->where(function ($q) use ($machineSearch) {
                    $q->where('work_order_code', 'like', '%M' . $machineSearch . '%')
                        ->orWhereHas('productionPlan.machineAssignments.mesin', function ($q) use ($machineSearch) {
                            $q->where('name', 'like', '%' . $machineSearch . '%');
                        });
                });
            }

            // Filter berdasarkan total_qty_plan jika ada
            if ($request->has('search_total_qty') && !empty($request->search_total_qty)) {
                $query->where('actual_qty_sewing', '=', $request->search_total_qty);
            }

            // Filter berdasarkan actual_qty_sewing jika ada
            if ($request->has('search_actual_qty_sewing') && !empty($request->search_actual_qty_sewing)) {
                $query->where('actual_qty_sewing', '=', $request->search_actual_qty_sewing);
            }

            // Filter berdasarkan status jika ada
            if ($request->has('search_status') && !empty($request->search_status)) {
                $query->where('status', '=', $request->search_status);
            }

            $query = $query->orderByRaw('created_at DESC')->get();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($workOrder) {
                    return '<a href="' . route('workorders.process.formSewing', ['id' => $workOrder->id, 'process' => 'sewing']) . '" 
                class="btn btn-primary btn-sm">
                <i class="fas fa-play me-1"></i> Mulai Proses Sewing
            </a>';
                })
                ->addColumn('qrcode', function ($workOrder) {
                    return QrCode::size(50)->generate($workOrder->work_order_code);
                })
                ->addColumn('spk_code', function ($workOrder) {
                    return $workOrder->productionPlan->code ?? 'N/A';
                })
                ->addColumn('remaining_qty', function ($workOrder) {
                    return $workOrder->total_qty_plan - ($workOrder->actual_qty_sewing ?? 0);
                })
                ->addColumn('status', function ($workOrder) {
                    $badgeClass = 'badge-secondary';
                    switch ($workOrder->status) {
                        case 'knitting':
                            $badgeClass = 'badge-info';
                            break;
                        case 'draft':
                            $badgeClass = 'badge-secondary';
                            break;
                        case 'qc':
                            $badgeClass = 'badge-success';
                            break;
                    }
                    return '<span class="badge ' . $badgeClass . '">' . ucfirst($workOrder->status) . '</span>';
                })
                ->rawColumns(['action', 'qrcode', 'status'])
                ->make(true);
        }

        return view('workorders::process.sewing');
    }

    public function showProcessSewingForm($id, $process)
    {
        $workOrder = WorkOrder::with(['productionPlan', 'workOrderDetails'])->findOrFail($id);
        $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
        // Get product IDs from work order details
        $productIds = $workOrder->workOrderDetails->pluck('id_product')->toArray();
        // In your controller:
        $productSizes = DB::table('m_bom_spk')
            ->whereIn('product_id', $productIds)
            ->select(
                'product_id',
                'body_2_panjang_HT_168',
                'body_1_panjang_HT_168',
                'body_2_panjang_DK_168',
                'body_1_panjang_DK_168'
            )
            ->get()
            ->mapWithKeys(function ($item) {
                // Choose HT_168 or fallback to DK_168 if null or '0.00'
                $body2Value = $item->body_2_panjang_HT_168;
                if ($body2Value === null || trim($body2Value) == '0.00') {
                    $body2Value = $item->body_2_panjang_DK_168;
                }
                $body1Value = $item->body_1_panjang_HT_168;
                if ($body1Value === null || trim($body1Value) == '0.00') {
                    $body1Value = $item->body_1_panjang_DK_168;
                }

                // Format values (remove trailing zeros)
                $formatValue = function ($value) {
                    if ($value === null || trim($value) == '0.00') return null;
                    $value = floatval($value);
                    return $value == floor($value) ? (string)intval($value) : (string)$value;
                };

                $body2 = $formatValue($body2Value);
                $body1 = $formatValue($body1Value);

                // Conditional display logic
                $sizeString = '';
                if ($body2 !== null && $body1 !== null) {
                    $sizeString = "{$body2}x{$body1}";
                } elseif ($body2 !== null) {
                    $sizeString = $body2;
                } elseif ($body1 !== null) {
                    $sizeString = $body1;
                } else {
                    $sizeString = 'N/A'; // Only if both are null
                }

                return [
                    $item->product_id => $sizeString
                ];
            })
            ->toArray();
        // Calculate remaining quantities to process
        $remainingQty = 0;
        if ($process == 'knitting') {
            $remainingQty = $workOrder->total_qty_plan - ($workOrder->actual_qty_knitting ?? 0);
        } else {
            $previousStage = $this->getPreviousStage($process);
            $previousStageField = "actual_qty_$previousStage";
            $currentStageField = "actual_qty_$process";
            $processedInPrevious = $workOrder->$previousStageField ?? 0;
            $processedInCurrent = $workOrder->$currentStageField ?? 0;
            $remainingQty = $processedInPrevious - $processedInCurrent;
        }
        return view("workorders::process.formSewing", [
            'workOrder' => $workOrder,
            'machineAssignments' => $machineAssignments,
            'process' => $process,
            'remainingQty' => $remainingQty,
            'productSizes' => $productSizes
        ]);
    }

    public function processSewingWorkOrder(Request $request, $id, $process)
    {
        try {
            // Check if this is a transfer request
            $isTransfer = $request->has('is_transfer') && $request->is_transfer == 1;
            if ($isTransfer) {
                return $this->transferToNextStage($request, $id);
            }

            // Validate process
            if ($process !== 'sewing') {
                return redirect()->back()->with('error', 'Invalid process stage for sewing');
            }

            // PERBAIKAN: Tambahkan logging untuk debug
            Log::info('sewing Process Request Data:', $request->all());

            // Validate the request - PERBAIKAN: Sesuaikan validasi dengan nama field di form
            $rules = [
                'sewing_pic' => 'required|string|max:255',
                'process_start_time' => 'required|date_format:Y-m-d H:i:s',
                'process_end_time' => 'required|date_format:Y-m-d H:i:s',
                'shift' => 'required|in:1,2,3',
                // PERBAIKAN: Ubah dari processed_qty ke total_processed_qty sesuai form
                'total_processed_qty' => 'required|numeric|min:0',
                'total_bs_a_qty' => 'nullable|numeric|min:0',
                'total_bs_b_qty' => 'nullable|numeric|min:0',
                'total_bs_c_qty' => 'nullable|numeric|min:0',
                'total_majun_gram' => 'nullable|numeric|min:0',
                'sewing_details' => 'required|array',
                'sewing_details.*.detail_id' => 'required|numeric',
                'sewing_details.*.processed_qty' => 'required|numeric|min:0',
                'sewing_details.*.bs_a_qty' => 'nullable|numeric|min:0',
                'sewing_details.*.bs_b_qty' => 'nullable|numeric|min:0',
                'sewing_details.*.bs_c_qty' => 'nullable|numeric|min:0',
                'sewing_details.*.majun_gram' => 'nullable|numeric|min:0',
                'notes' => 'nullable|string',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                Log::error('sewing Validation Failed:', $validator->errors()->toArray());
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Data tidak valid: ' . implode(', ', $validator->errors()->all()));
            }

            // Retrieve the work order
            $workOrder = WorkOrder::findOrFail($id);

            // Verify the work order status is appropriate for sewing
            if ($workOrder->status !== 'sewing') {
                return redirect()->back()->with('error', 'Work order is not in sewing status.');
            }

            // Check if previous stage (knitting) has processed enough
            $processedInKnitting = $workOrder->actual_qty_knitting ?? 0;
            $processedInsewing = $workOrder->actual_qty_sewing ?? 0;
            $remainingQty = $processedInKnitting - $processedInsewing;

            // PERBAIKAN: Gunakan nama field yang benar dari form
            $requestProcessedQty = $request->total_processed_qty;

            if ($remainingQty < $requestProcessedQty) {
                return redirect()->back()->with('error', "Cannot process more than received from knitting stage ($remainingQty)");
            }

            // Start a database transaction
            DB::beginTransaction();

            // PERBAIKAN: Calculate totals from form data dengan nama field yang benar
            $totalProcessed = floatval($request->total_processed_qty ?? 0);
            $totalBsA = floatval($request->total_bs_a_qty ?? 0);
            $totalBsB = floatval($request->total_bs_b_qty ?? 0);
            $totalBsC = floatval($request->total_bs_c_qty ?? 0);
            $totalMajun = floatval($request->total_majun_gram ?? 0);

            Log::info('sewing Totals Calculated:', [
                'totalProcessed' => $totalProcessed,
                'totalBsA' => $totalBsA,
                'totalBsB' => $totalBsB,
                'totalBsC' => $totalBsC,
                'totalMajun' => $totalMajun
            ]);

            // Process each sewing detail
            foreach ($request->sewing_details as $index => $sewingDetail) {
                $detailId = $sewingDetail['detail_id'];

                Log::info("Processing sewing Detail {$index}:", $sewingDetail);

                // Find the work order detail
                $workOrderDetail = WorkOrderDetail::where('id', $detailId)
                    ->where('work_order_id', $id)
                    ->first();

                if (!$workOrderDetail) {
                    DB::rollBack();
                    Log::error("Invalid work order detail ID: {$detailId}");
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Invalid work order detail ID: ' . $detailId);
                }

                // Update the detail with sewing information
                // $workOrderDetail->actual_qty_sewing = floatval($sewingDetail['processed_qty']);
                $workOrderDetail->bs_a_qty_sewing = floatval($sewingDetail['bs_a_qty'] ?? 0);
                $workOrderDetail->bs_b_qty_sewing = floatval($sewingDetail['bs_b_qty'] ?? 0);
                $workOrderDetail->bs_c_qty_sewing = floatval($sewingDetail['bs_c_qty'] ?? 0);
                $workOrderDetail->majun_gram_sewing = floatval($sewingDetail['majun_gram'] ?? 0);
                $workOrderDetail->color = $sewingDetail['color'] ?? null;
                $workOrderDetail->notes = $sewingDetail['notes'] ?? null;
                $workOrderDetail->status = 'sewing'; // Next stage after sewing

                $saved = $workOrderDetail->save();
                Log::info("Work Order Detail {$detailId} save result:", ['saved' => $saved]);
            }

            // Update machine assignments for sewing process
            $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
            if ($machineAssignments->count() > 0) {
                $qtyPerMachine = $totalProcessed / $machineAssignments->count();
                $bsAPerMachine = $totalBsA / $machineAssignments->count();
                $bsBPerMachine = $totalBsB / $machineAssignments->count();
                $bsCPerMachine = $totalBsC / $machineAssignments->count();
                $majunPerMachine = $totalMajun / $machineAssignments->count();

                foreach ($machineAssignments as $assignment) {
                    $assignment->actual_qty_sewing = ($assignment->actual_qty_sewing ?? 0) + $qtyPerMachine;
                    $assignment->bs_a_qty_sewing = ($assignment->bs_a_qty_sewing ?? 0) + $bsAPerMachine;
                    $assignment->bs_b_qty_sewing = ($assignment->bs_b_qty_sewing ?? 0) + $bsBPerMachine;
                    $assignment->bs_c_qty_sewing = ($assignment->bs_c_qty_sewing ?? 0) + $bsCPerMachine;
                    $assignment->majun_gram_sewing = ($assignment->majun_gram_sewing ?? 0) + $majunPerMachine;
                    $assignment->notes = $request->notes;
                    $assignment->save();
                }
            }

            // Update work order with sewing process information
            $workOrder->actual_qty_sewing = ($workOrder->actual_qty_sewing ?? 0) + $totalProcessed;
            $workOrder->bs_a_qty_sewing = ($workOrder->bs_a_qty_sewing ?? 0) + $totalBsA;
            $workOrder->bs_b_qty_sewing = ($workOrder->bs_b_qty_sewing ?? 0) + $totalBsB;
            $workOrder->bs_c_qty_sewing = ($workOrder->bs_c_qty_sewing ?? 0) + $totalBsC;
            $workOrder->majun_gram_sewing = ($workOrder->majun_gram_sewing ?? 0) + $totalMajun;
            $workOrder->notes = $request->notes;
            $workOrder->sewing_pic = $request->sewing_pic;

            // Update status to next stage (sewing)
            $nextStage = $this->getNextStage('sewing'); // Should return 'sewing'
            $workOrder->status = $nextStage ?? 'setting';

            $workOrderSaved = $workOrder->save();
            Log::info('Work Order save result:', ['saved' => $workOrderSaved]);

            // Add process history record
            $historyId = $this->createProcessHistory($workOrder->id, 'sewing', $request);
            Log::info('Process History created:', ['id' => $historyId]);

            // Record process time
            $this->recordProcessTime(
                $workOrder->id,
                'sewing',
                $request->process_start_time,
                $request->process_end_time,
                $request->shift
            );

            // Commit the transaction
            DB::commit();

            Log::info('sewing Process completed successfully for Work Order:', ['id' => $workOrder->id]);

            return redirect()->route('workorders.process', ['process' => 'sewing'])
                ->with('success', 'sewing process berhasil tersimpan. pindah ke tahap Sewing.');
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            // Log the error for debugging
            Log::error('sewing Process Error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            Log::error('sewing Process Stack Trace:', ['trace' => $e->getTraceAsString()]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Error processing sewing data: ' . $e->getMessage());
        }
    }
    // SEWING PROSES

    // SETTING PROSES
    public function settingProcess(Request $request)
    {
        if ($request->ajax()) {
            $query = WorkOrder::with(['productionPlan', 'productionPlan.machineAssignments.mesin'])
                ->where('status', 'setting')
                ->where(function ($q) {
                    $q->whereColumn('actual_qty_setting', '<', 'total_qty_plan')
                        ->orWhereNull('actual_qty_setting');
                });

            // Filter berdasarkan kode work order jika ada
            if ($request->has('search_work_order_code') && !empty($request->search_work_order_code)) {
                $query->where('work_order_code', 'like', '%' . $request->search_work_order_code . '%');
            }

            // Filter berdasarkan kode SPK jika ada
            if ($request->has('search_spk_code') && !empty($request->search_spk_code)) {
                $query->whereHas('productionPlan', function ($q) use ($request) {
                    $q->where('code', 'like', '%' . $request->search_spk_code . '%');
                });
            }

            // Filter berdasarkan mesin jika ada
            if ($request->has('search_machine') && !empty($request->search_machine)) {
                $machineSearch = $request->search_machine;
                $query->where(function ($q) use ($machineSearch) {
                    $q->where('work_order_code', 'like', '%M' . $machineSearch . '%')
                        ->orWhereHas('productionPlan.machineAssignments.mesin', function ($q) use ($machineSearch) {
                            $q->where('name', 'like', '%' . $machineSearch . '%');
                        });
                });
            }

            // Filter berdasarkan total_qty_plan jika ada
            if ($request->has('search_total_qty') && !empty($request->search_total_qty)) {
                $query->where('actual_qty_setting', '=', $request->search_total_qty);
            }

            // Filter berdasarkan actual_qty_setting jika ada
            if ($request->has('search_actual_qty_setting') && !empty($request->search_actual_qty_setting)) {
                $query->where('actual_qty_setting', '=', $request->search_actual_qty_setting);
            }

            // Filter berdasarkan status jika ada
            if ($request->has('search_status') && !empty($request->search_status)) {
                $query->where('status', '=', $request->search_status);
            }

            $query = $query->orderByRaw('created_at DESC')->get();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($workOrder) {
                    return '<a href="' . route('workorders.process.formSetting', ['id' => $workOrder->id, 'process' => 'setting']) . '" 
                class="btn btn-primary btn-sm">
                <i class="fas fa-play me-1"></i> Mulai Proses setting
            </a>';
                })
                ->addColumn('qrcode', function ($workOrder) {
                    return QrCode::size(50)->generate($workOrder->work_order_code);
                })
                ->addColumn('spk_code', function ($workOrder) {
                    return $workOrder->productionPlan->code ?? 'N/A';
                })
                ->addColumn('remaining_qty', function ($workOrder) {
                    return $workOrder->total_qty_plan - ($workOrder->actual_qty_setting ?? 0);
                })
                ->addColumn('status', function ($workOrder) {
                    $badgeClass = 'badge-secondary';
                    switch ($workOrder->status) {
                        case 'knitting':
                            $badgeClass = 'badge-info';
                            break;
                        case 'draft':
                            $badgeClass = 'badge-secondary';
                            break;
                        case 'qc':
                            $badgeClass = 'badge-success';
                            break;
                    }
                    return '<span class="badge ' . $badgeClass . '">' . ucfirst($workOrder->status) . '</span>';
                })
                ->rawColumns(['action', 'qrcode', 'status'])
                ->make(true);
        }

        return view('workorders::process.setting');
    }

    public function showProcessSettingForm($id, $process)
    {
        $workOrder = WorkOrder::with(['productionPlan', 'workOrderDetails'])->findOrFail($id);
        $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
        // Get product IDs from work order details
        $productIds = $workOrder->workOrderDetails->pluck('id_product')->toArray();
        // In your controller:
        $productSizes = DB::table('m_bom_spk')
            ->whereIn('product_id', $productIds)
            ->select(
                'product_id',
                'body_2_panjang_HT_168',
                'body_1_panjang_HT_168',
                'body_2_panjang_DK_168',
                'body_1_panjang_DK_168'
            )
            ->get()
            ->mapWithKeys(function ($item) {
                // Choose HT_168 or fallback to DK_168 if null or '0.00'
                $body2Value = $item->body_2_panjang_HT_168;
                if ($body2Value === null || trim($body2Value) == '0.00') {
                    $body2Value = $item->body_2_panjang_DK_168;
                }
                $body1Value = $item->body_1_panjang_HT_168;
                if ($body1Value === null || trim($body1Value) == '0.00') {
                    $body1Value = $item->body_1_panjang_DK_168;
                }

                // Format values (remove trailing zeros)
                $formatValue = function ($value) {
                    if ($value === null || trim($value) == '0.00') return null;
                    $value = floatval($value);
                    return $value == floor($value) ? (string)intval($value) : (string)$value;
                };

                $body2 = $formatValue($body2Value);
                $body1 = $formatValue($body1Value);

                // Conditional display logic
                $sizeString = '';
                if ($body2 !== null && $body1 !== null) {
                    $sizeString = "{$body2}x{$body1}";
                } elseif ($body2 !== null) {
                    $sizeString = $body2;
                } elseif ($body1 !== null) {
                    $sizeString = $body1;
                } else {
                    $sizeString = 'N/A'; // Only if both are null
                }

                return [
                    $item->product_id => $sizeString
                ];
            })
            ->toArray();
        // Calculate remaining quantities to process
        $remainingQty = 0;
        if ($process == 'knitting') {
            $remainingQty = $workOrder->total_qty_plan - ($workOrder->actual_qty_knitting ?? 0);
        } else {
            $previousStage = $this->getPreviousStage($process);
            $previousStageField = "actual_qty_$previousStage";
            $currentStageField = "actual_qty_$process";
            $processedInPrevious = $workOrder->$previousStageField ?? 0;
            $processedInCurrent = $workOrder->$currentStageField ?? 0;
            $remainingQty = $processedInPrevious - $processedInCurrent;
        }
        return view("workorders::process.formSetting", [
            'workOrder' => $workOrder,
            'machineAssignments' => $machineAssignments,
            'process' => $process,
            'remainingQty' => $remainingQty,
            'productSizes' => $productSizes
        ]);
    }

    public function processSettingWorkOrder(Request $request, $id, $process)
    {
        try {
            // Check if this is a transfer request
            $isTransfer = $request->has('is_transfer') && $request->is_transfer == 1;
            if ($isTransfer) {
                return $this->transferToNextStage($request, $id);
            }

            // Validate process
            if ($process !== 'setting') {
                return redirect()->back()->with('error', 'Invalid process stage for setting');
            }

            // PERBAIKAN: Tambahkan logging untuk debug
            Log::info('setting Process Request Data:', $request->all());

            // Validate the request - PERBAIKAN: Sesuaikan validasi dengan nama field di form
            $rules = [
                'setting_pic' => 'required|string|max:255',
                'process_start_time' => 'required|date_format:Y-m-d H:i:s',
                'process_end_time' => 'required|date_format:Y-m-d H:i:s',
                'shift' => 'required|in:1,2,3',
                // PERBAIKAN: Ubah dari processed_qty ke total_processed_qty sesuai form
                'total_processed_qty' => 'required|numeric|min:0',
                'total_bs_a_qty' => 'nullable|numeric|min:0',
                'total_bs_b_qty' => 'nullable|numeric|min:0',
                'total_bs_c_qty' => 'nullable|numeric|min:0',
                'total_majun_gram' => 'nullable|numeric|min:0',
                'setting_details' => 'required|array',
                'setting_details.*.detail_id' => 'required|numeric',
                'setting_details.*.processed_qty' => 'required|numeric|min:0',
                'setting_details.*.bs_a_qty' => 'nullable|numeric|min:0',
                'setting_details.*.bs_b_qty' => 'nullable|numeric|min:0',
                'setting_details.*.bs_c_qty' => 'nullable|numeric|min:0',
                'setting_details.*.majun_gram' => 'nullable|numeric|min:0',
                'notes' => 'nullable|string',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                Log::error('setting Validation Failed:', $validator->errors()->toArray());
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Data tidak valid: ' . implode(', ', $validator->errors()->all()));
            }

            // Retrieve the work order
            $workOrder = WorkOrder::findOrFail($id);

            // Verify the work order status is appropriate for setting
            if ($workOrder->status !== 'setting') {
                return redirect()->back()->with('error', 'Work order is not in setting status.');
            }

            // Check if previous stage (knitting) has processed enough
            $processedInKnitting = $workOrder->actual_qty_knitting ?? 0;
            $processedInsetting = $workOrder->actual_qty_setting ?? 0;
            $remainingQty = $processedInKnitting - $processedInsetting;

            // PERBAIKAN: Gunakan nama field yang benar dari form
            $requestProcessedQty = $request->total_processed_qty;

            if ($remainingQty < $requestProcessedQty) {
                return redirect()->back()->with('error', "Cannot process more than received from knitting stage ($remainingQty)");
            }

            // Start a database transaction
            DB::beginTransaction();

            // PERBAIKAN: Calculate totals from form data dengan nama field yang benar
            $totalProcessed = floatval($request->total_processed_qty ?? 0);
            $totalBsA = floatval($request->total_bs_a_qty ?? 0);
            $totalBsB = floatval($request->total_bs_b_qty ?? 0);
            $totalBsC = floatval($request->total_bs_c_qty ?? 0);
            $totalMajun = floatval($request->total_majun_gram ?? 0);

            Log::info('setting Totals Calculated:', [
                'totalProcessed' => $totalProcessed,
                'totalBsA' => $totalBsA,
                'totalBsB' => $totalBsB,
                'totalBsC' => $totalBsC,
                'totalMajun' => $totalMajun
            ]);

            // Process each setting detail
            foreach ($request->setting_details as $index => $settingDetail) {
                $detailId = $settingDetail['detail_id'];

                Log::info("Processing setting Detail {$index}:", $settingDetail);

                // Find the work order detail
                $workOrderDetail = WorkOrderDetail::where('id', $detailId)
                    ->where('work_order_id', $id)
                    ->first();

                if (!$workOrderDetail) {
                    DB::rollBack();
                    Log::error("Invalid work order detail ID: {$detailId}");
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Invalid work order detail ID: ' . $detailId);
                }

                // Update the detail with setting information
                // $workOrderDetail->actual_qty_setting = floatval($settingDetail['processed_qty']);
                $workOrderDetail->bs_a_qty_setting = floatval($settingDetail['bs_a_qty'] ?? 0);
                $workOrderDetail->bs_b_qty_setting = floatval($settingDetail['bs_b_qty'] ?? 0);
                $workOrderDetail->bs_c_qty_setting = floatval($settingDetail['bs_c_qty'] ?? 0);
                $workOrderDetail->majun_gram_setting = floatval($settingDetail['majun_gram'] ?? 0);
                $workOrderDetail->color = $settingDetail['color'] ?? null;
                $workOrderDetail->notes = $settingDetail['notes'] ?? null;
                $workOrderDetail->status = 'setting'; // Next stage after setting

                $saved = $workOrderDetail->save();
                Log::info("Work Order Detail {$detailId} save result:", ['saved' => $saved]);
            }

            // Update machine assignments for setting process
            $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
            if ($machineAssignments->count() > 0) {
                $qtyPerMachine = $totalProcessed / $machineAssignments->count();
                $bsAPerMachine = $totalBsA / $machineAssignments->count();
                $bsBPerMachine = $totalBsB / $machineAssignments->count();
                $bsCPerMachine = $totalBsC / $machineAssignments->count();
                $majunPerMachine = $totalMajun / $machineAssignments->count();

                foreach ($machineAssignments as $assignment) {
                    $assignment->actual_qty_setting = ($assignment->actual_qty_setting ?? 0) + $qtyPerMachine;
                    $assignment->bs_a_qty_setting = ($assignment->bs_a_qty_setting ?? 0) + $bsAPerMachine;
                    $assignment->bs_b_qty_setting = ($assignment->bs_b_qty_setting ?? 0) + $bsBPerMachine;
                    $assignment->bs_c_qty_setting = ($assignment->bs_c_qty_setting ?? 0) + $bsCPerMachine;
                    $assignment->majun_gram_setting = ($assignment->majun_gram_setting ?? 0) + $majunPerMachine;
                    $assignment->notes = $request->notes;
                    $assignment->save();
                }
            }

            // Update work order with setting process information
            $workOrder->actual_qty_setting = ($workOrder->actual_qty_setting ?? 0) + $totalProcessed;
            $workOrder->bs_a_qty_setting = ($workOrder->bs_a_qty_setting ?? 0) + $totalBsA;
            $workOrder->bs_b_qty_setting = ($workOrder->bs_b_qty_setting ?? 0) + $totalBsB;
            $workOrder->bs_c_qty_setting = ($workOrder->bs_c_qty_setting ?? 0) + $totalBsC;
            $workOrder->majun_gram_setting = ($workOrder->majun_gram_setting ?? 0) + $totalMajun;
            $workOrder->notes = $request->notes;
            $workOrder->setting_pic = $request->setting_pic;

            // Update status to next stage (setting)
            $nextStage = $this->getNextStage('setting'); // Should return 'setting'
            $workOrder->status = $nextStage ?? 'lipatan';

            $workOrderSaved = $workOrder->save();
            Log::info('Work Order save result:', ['saved' => $workOrderSaved]);

            // Add process history record
            $historyId = $this->createProcessHistory($workOrder->id, 'setting', $request);
            Log::info('Process History created:', ['id' => $historyId]);

            // Record process time
            $this->recordProcessTime(
                $workOrder->id,
                'setting',
                $request->process_start_time,
                $request->process_end_time,
                $request->shift
            );

            // Commit the transaction
            DB::commit();

            Log::info('setting Process completed successfully for Work Order:', ['id' => $workOrder->id]);

            return redirect()->route('workorders.process', ['process' => 'setting'])
                ->with('success', 'setting process berhasil tersimpan. pindah ke tahap Lipatan.');
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            // Log the error for debugging
            Log::error('setting Process Error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            Log::error('setting Process Stack Trace:', ['trace' => $e->getTraceAsString()]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Error processing setting data: ' . $e->getMessage());
        }
    }
    // SETTING PROSES

    // LIPATAN PROSES
    public function lipatanProcess(Request $request)
    {
        if ($request->ajax()) {
            $query = WorkOrder::with(['productionPlan', 'productionPlan.machineAssignments.mesin'])
                ->where('status', 'lipatan')
                ->where(function ($q) {
                    $q->whereColumn('actual_qty_lipatan', '<', 'total_qty_plan')
                        ->orWhereNull('actual_qty_lipatan');
                });

            // Filter berdasarkan kode work order jika ada
            if ($request->has('search_work_order_code') && !empty($request->search_work_order_code)) {
                $query->where('work_order_code', 'like', '%' . $request->search_work_order_code . '%');
            }

            // Filter berdasarkan kode SPK jika ada
            if ($request->has('search_spk_code') && !empty($request->search_spk_code)) {
                $query->whereHas('productionPlan', function ($q) use ($request) {
                    $q->where('code', 'like', '%' . $request->search_spk_code . '%');
                });
            }

            // Filter berdasarkan mesin jika ada
            if ($request->has('search_machine') && !empty($request->search_machine)) {
                $machineSearch = $request->search_machine;
                $query->where(function ($q) use ($machineSearch) {
                    $q->where('work_order_code', 'like', '%M' . $machineSearch . '%')
                        ->orWhereHas('productionPlan.machineAssignments.mesin', function ($q) use ($machineSearch) {
                            $q->where('name', 'like', '%' . $machineSearch . '%');
                        });
                });
            }

            // Filter berdasarkan total_qty_plan jika ada
            if ($request->has('search_total_qty') && !empty($request->search_total_qty)) {
                $query->where('actual_qty_lipatan', '=', $request->search_total_qty);
            }

            // Filter berdasarkan actual_qty_lipatan jika ada
            if ($request->has('search_actual_qty_lipatan') && !empty($request->search_actual_qty_lipatan)) {
                $query->where('actual_qty_lipatan', '=', $request->search_actual_qty_lipatan);
            }

            // Filter berdasarkan status jika ada
            if ($request->has('search_status') && !empty($request->search_status)) {
                $query->where('status', '=', $request->search_status);
            }

            $query = $query->orderByRaw('created_at DESC')->get();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($workOrder) {
                    return '<a href="' . route('workorders.process.formLipatan', ['id' => $workOrder->id, 'process' => 'lipatan']) . '" 
                class="btn btn-primary btn-sm">
                <i class="fas fa-play me-1"></i> Mulai Proses Lipatan
            </a>';
                })
                ->addColumn('qrcode', function ($workOrder) {
                    return QrCode::size(50)->generate($workOrder->work_order_code);
                })
                ->addColumn('spk_code', function ($workOrder) {
                    return $workOrder->productionPlan->code ?? 'N/A';
                })
                ->addColumn('remaining_qty', function ($workOrder) {
                    return $workOrder->total_qty_plan - ($workOrder->actual_qty_lipatan ?? 0);
                })
                ->addColumn('status', function ($workOrder) {
                    $badgeClass = 'badge-secondary';
                    switch ($workOrder->status) {
                        case 'knitting':
                            $badgeClass = 'badge-info';
                            break;
                        case 'draft':
                            $badgeClass = 'badge-secondary';
                            break;
                        case 'qc':
                            $badgeClass = 'badge-success';
                            break;
                    }
                    return '<span class="badge ' . $badgeClass . '">' . ucfirst($workOrder->status) . '</span>';
                })
                ->rawColumns(['action', 'qrcode', 'status'])
                ->make(true);
        }

        return view('workorders::process.lipatan');
    }

    public function showProcessLipatanForm($id, $process)
    {
        $workOrder = WorkOrder::with(['productionPlan', 'workOrderDetails'])->findOrFail($id);
        $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
        // Get product IDs from work order details
        $productIds = $workOrder->workOrderDetails->pluck('id_product')->toArray();
        // In your controller:
        $productSizes = DB::table('m_bom_spk')
            ->whereIn('product_id', $productIds)
            ->select(
                'product_id',
                'body_2_panjang_HT_168',
                'body_1_panjang_HT_168',
                'body_2_panjang_DK_168',
                'body_1_panjang_DK_168'
            )
            ->get()
            ->mapWithKeys(function ($item) {
                // Choose HT_168 or fallback to DK_168 if null or '0.00'
                $body2Value = $item->body_2_panjang_HT_168;
                if ($body2Value === null || trim($body2Value) == '0.00') {
                    $body2Value = $item->body_2_panjang_DK_168;
                }
                $body1Value = $item->body_1_panjang_HT_168;
                if ($body1Value === null || trim($body1Value) == '0.00') {
                    $body1Value = $item->body_1_panjang_DK_168;
                }

                // Format values (remove trailing zeros)
                $formatValue = function ($value) {
                    if ($value === null || trim($value) == '0.00') return null;
                    $value = floatval($value);
                    return $value == floor($value) ? (string)intval($value) : (string)$value;
                };

                $body2 = $formatValue($body2Value);
                $body1 = $formatValue($body1Value);

                // Conditional display logic
                $sizeString = '';
                if ($body2 !== null && $body1 !== null) {
                    $sizeString = "{$body2}x{$body1}";
                } elseif ($body2 !== null) {
                    $sizeString = $body2;
                } elseif ($body1 !== null) {
                    $sizeString = $body1;
                } else {
                    $sizeString = 'N/A'; // Only if both are null
                }

                return [
                    $item->product_id => $sizeString
                ];
            })
            ->toArray();
        // Calculate remaining quantities to process
        $remainingQty = 0;
        if ($process == 'knitting') {
            $remainingQty = $workOrder->total_qty_plan - ($workOrder->actual_qty_knitting ?? 0);
        } else {
            $previousStage = $this->getPreviousStage($process);
            $previousStageField = "actual_qty_$previousStage";
            $currentStageField = "actual_qty_$process";
            $processedInPrevious = $workOrder->$previousStageField ?? 0;
            $processedInCurrent = $workOrder->$currentStageField ?? 0;
            $remainingQty = $processedInPrevious - $processedInCurrent;
        }
        return view("workorders::process.formLipatan", [
            'workOrder' => $workOrder,
            'machineAssignments' => $machineAssignments,
            'process' => $process,
            'remainingQty' => $remainingQty,
            'productSizes' => $productSizes
        ]);
    }

    public function processLipatanWorkOrder(Request $request, $id, $process)
    {
        try {
            // Check if this is a transfer request
            $isTransfer = $request->has('is_transfer') && $request->is_transfer == 1;
            if ($isTransfer) {
                return $this->transferToNextStage($request, $id);
            }

            // Validate process
            if ($process !== 'lipatan') {
                return redirect()->back()->with('error', 'Invalid process stage for lipatan');
            }

            // PERBAIKAN: Tambahkan logging untuk debug
            Log::info('lipatan Process Request Data:', $request->all());

            // Validate the request - PERBAIKAN: Sesuaikan validasi dengan nama field di form
            $rules = [
                'lipatan_pic' => 'required|string|max:255',
                'process_start_time' => 'required|date_format:Y-m-d H:i:s',
                'process_end_time' => 'required|date_format:Y-m-d H:i:s',
                'shift' => 'required|in:1,2,3',
                // PERBAIKAN: Ubah dari processed_qty ke total_processed_qty sesuai form
                'total_processed_qty' => 'required|numeric|min:0',
                'total_bs_a_qty' => 'nullable|numeric|min:0',
                'total_bs_b_qty' => 'nullable|numeric|min:0',
                'total_bs_c_qty' => 'nullable|numeric|min:0',
                'total_majun_gram' => 'nullable|numeric|min:0',
                'lipatan_details' => 'required|array',
                'lipatan_details.*.detail_id' => 'required|numeric',
                'lipatan_details.*.processed_qty' => 'required|numeric|min:0',
                'lipatan_details.*.bs_a_qty' => 'nullable|numeric|min:0',
                'lipatan_details.*.bs_b_qty' => 'nullable|numeric|min:0',
                'lipatan_details.*.bs_c_qty' => 'nullable|numeric|min:0',
                'lipatan_details.*.majun_gram' => 'nullable|numeric|min:0',
                'notes' => 'nullable|string',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                Log::error('lipatan Validation Failed:', $validator->errors()->toArray());
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Data tidak valid: ' . implode(', ', $validator->errors()->all()));
            }

            // Retrieve the work order
            $workOrder = WorkOrder::findOrFail($id);

            // Verify the work order status is appropriate for lipatan
            if ($workOrder->status !== 'lipatan') {
                return redirect()->back()->with('error', 'Work order is not in lipatan status.');
            }

            // Check if previous stage (knitting) has processed enough
            $processedInKnitting = $workOrder->actual_qty_knitting ?? 0;
            $processedInlipatan = $workOrder->actual_qty_lipatan ?? 0;
            $remainingQty = $processedInKnitting - $processedInlipatan;

            // PERBAIKAN: Gunakan nama field yang benar dari form
            $requestProcessedQty = $request->total_processed_qty;

            if ($remainingQty < $requestProcessedQty) {
                return redirect()->back()->with('error', "Cannot process more than received from knitting stage ($remainingQty)");
            }

            // Start a database transaction
            DB::beginTransaction();

            // PERBAIKAN: Calculate totals from form data dengan nama field yang benar
            $totalProcessed = floatval($request->total_processed_qty ?? 0);
            $totalBsA = floatval($request->total_bs_a_qty ?? 0);
            $totalBsB = floatval($request->total_bs_b_qty ?? 0);
            $totalBsC = floatval($request->total_bs_c_qty ?? 0);
            $totalMajun = floatval($request->total_majun_gram ?? 0);

            Log::info('lipatan Totals Calculated:', [
                'totalProcessed' => $totalProcessed,
                'totalBsA' => $totalBsA,
                'totalBsB' => $totalBsB,
                'totalBsC' => $totalBsC,
                'totalMajun' => $totalMajun
            ]);

            // Process each lipatan detail
            foreach ($request->lipatan_details as $index => $lipatanDetail) {
                $detailId = $lipatanDetail['detail_id'];

                Log::info("Processing lipatan Detail {$index}:", $lipatanDetail);

                // Find the work order detail
                $workOrderDetail = WorkOrderDetail::where('id', $detailId)
                    ->where('work_order_id', $id)
                    ->first();

                if (!$workOrderDetail) {
                    DB::rollBack();
                    Log::error("Invalid work order detail ID: {$detailId}");
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Invalid work order detail ID: ' . $detailId);
                }

                // Update the detail with lipatan information
                // $workOrderDetail->actual_qty_lipatan = floatval($lipatanDetail['processed_qty']);
                $workOrderDetail->bs_a_qty_lipatan = floatval($lipatanDetail['bs_a_qty'] ?? 0);
                $workOrderDetail->bs_b_qty_lipatan = floatval($lipatanDetail['bs_b_qty'] ?? 0);
                $workOrderDetail->bs_c_qty_lipatan = floatval($lipatanDetail['bs_c_qty'] ?? 0);
                $workOrderDetail->majun_gram_lipatan = floatval($lipatanDetail['majun_gram'] ?? 0);
                $workOrderDetail->color = $lipatanDetail['color'] ?? null;
                $workOrderDetail->notes = $lipatanDetail['notes'] ?? null;
                $workOrderDetail->status = 'lipatan'; // Next stage after lipatan

                $saved = $workOrderDetail->save();
                Log::info("Work Order Detail {$detailId} save result:", ['saved' => $saved]);
            }

            // Update machine assignments for lipatan process
            $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
            if ($machineAssignments->count() > 0) {
                $qtyPerMachine = $totalProcessed / $machineAssignments->count();
                $bsAPerMachine = $totalBsA / $machineAssignments->count();
                $bsBPerMachine = $totalBsB / $machineAssignments->count();
                $bsCPerMachine = $totalBsC / $machineAssignments->count();
                $majunPerMachine = $totalMajun / $machineAssignments->count();

                foreach ($machineAssignments as $assignment) {
                    $assignment->actual_qty_lipatan = ($assignment->actual_qty_lipatan ?? 0) + $qtyPerMachine;
                    $assignment->bs_a_qty_lipatan = ($assignment->bs_a_qty_lipatan ?? 0) + $bsAPerMachine;
                    $assignment->bs_b_qty_lipatan = ($assignment->bs_b_qty_lipatan ?? 0) + $bsBPerMachine;
                    $assignment->bs_c_qty_lipatan = ($assignment->bs_c_qty_lipatan ?? 0) + $bsCPerMachine;
                    $assignment->majun_gram_lipatan = ($assignment->majun_gram_lipatan ?? 0) + $majunPerMachine;
                    $assignment->notes = $request->notes;
                    $assignment->save();
                }
            }

            // Update work order with lipatan process information
            $workOrder->actual_qty_lipatan = ($workOrder->actual_qty_lipatan ?? 0) + $totalProcessed;
            $workOrder->bs_a_qty_lipatan = ($workOrder->bs_a_qty_lipatan ?? 0) + $totalBsA;
            $workOrder->bs_b_qty_lipatan = ($workOrder->bs_b_qty_lipatan ?? 0) + $totalBsB;
            $workOrder->bs_c_qty_lipatan = ($workOrder->bs_c_qty_lipatan ?? 0) + $totalBsC;
            $workOrder->majun_gram_lipatan = ($workOrder->majun_gram_lipatan ?? 0) + $totalMajun;
            $workOrder->notes = $request->notes;
            $workOrder->lipatan_pic = $request->lipatan_pic;

            // Update status to next stage (lipatan)
            $nextStage = $this->getNextStage('lipatan'); // Should return 'lipatan'
            $workOrder->status = $nextStage ?? 'packing';

            $workOrderSaved = $workOrder->save();
            Log::info('Work Order save result:', ['saved' => $workOrderSaved]);

            // Add process history record
            $historyId = $this->createProcessHistory($workOrder->id, 'lipatan', $request);
            Log::info('Process History created:', ['id' => $historyId]);

            // Record process time
            $this->recordProcessTime(
                $workOrder->id,
                'lipatan',
                $request->process_start_time,
                $request->process_end_time,
                $request->shift
            );

            // Commit the transaction
            DB::commit();

            Log::info('lipatan Process completed successfully for Work Order:', ['id' => $workOrder->id]);

            return redirect()->route('workorders.process', ['process' => 'lipatan'])
                ->with('success', 'lipatan process berhasil tersimpan. pindah ke tahap Packing.');
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            // Log the error for debugging
            Log::error('lipatan Process Error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            Log::error('lipatan Process Stack Trace:', ['trace' => $e->getTraceAsString()]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Error processing lipatan data: ' . $e->getMessage());
        }
    }
    // SETTING PROSES

    // PACKING PROSES
    public function packingProcess(Request $request)
    {
        if ($request->ajax()) {
            $query = WorkOrder::with(['productionPlan', 'productionPlan.machineAssignments.mesin'])
                ->where('status', 'packing')
                ->where(function ($q) {
                    $q->whereColumn('actual_qty_packing', '<', 'total_qty_plan')
                        ->orWhereNull('actual_qty_packing');
                });

            // Filter berdasarkan kode work order jika ada
            if ($request->has('search_work_order_code') && !empty($request->search_work_order_code)) {
                $query->where('work_order_code', 'like', '%' . $request->search_work_order_code . '%');
            }

            // Filter berdasarkan kode SPK jika ada
            if ($request->has('search_spk_code') && !empty($request->search_spk_code)) {
                $query->whereHas('productionPlan', function ($q) use ($request) {
                    $q->where('code', 'like', '%' . $request->search_spk_code . '%');
                });
            }

            // Filter berdasarkan mesin jika ada
            if ($request->has('search_machine') && !empty($request->search_machine)) {
                $machineSearch = $request->search_machine;
                $query->where(function ($q) use ($machineSearch) {
                    $q->where('work_order_code', 'like', '%M' . $machineSearch . '%')
                        ->orWhereHas('productionPlan.machineAssignments.mesin', function ($q) use ($machineSearch) {
                            $q->where('name', 'like', '%' . $machineSearch . '%');
                        });
                });
            }

            // Filter berdasarkan total_qty_plan jika ada
            if ($request->has('search_total_qty') && !empty($request->search_total_qty)) {
                $query->where('actual_qty_packing', '=', $request->search_total_qty);
            }

            // Filter berdasarkan actual_qty_packing jika ada
            if ($request->has('search_actual_qty_packing') && !empty($request->search_actual_qty_packing)) {
                $query->where('actual_qty_packing', '=', $request->search_actual_qty_packing);
            }

            // Filter berdasarkan status jika ada
            if ($request->has('search_status') && !empty($request->search_status)) {
                $query->where('status', '=', $request->search_status);
            }

            $query = $query->orderByRaw('created_at DESC')->get();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($workOrder) {
                    return '<a href="' . route('workorders.process.formPacking', ['id' => $workOrder->id, 'process' => 'packing']) . '" 
                class="btn btn-primary btn-sm">
                <i class="fas fa-play me-1"></i> Mulai Proses packing
            </a>';
                })
                ->addColumn('qrcode', function ($workOrder) {
                    return QrCode::size(50)->generate($workOrder->work_order_code);
                })
                ->addColumn('spk_code', function ($workOrder) {
                    return $workOrder->productionPlan->code ?? 'N/A';
                })
                ->addColumn('remaining_qty', function ($workOrder) {
                    return $workOrder->total_qty_plan - ($workOrder->actual_qty_packing ?? 0);
                })
                ->addColumn('status', function ($workOrder) {
                    $badgeClass = 'badge-secondary';
                    switch ($workOrder->status) {
                        case 'knitting':
                            $badgeClass = 'badge-info';
                            break;
                        case 'draft':
                            $badgeClass = 'badge-secondary';
                            break;
                        case 'qc':
                            $badgeClass = 'badge-success';
                            break;
                    }
                    return '<span class="badge ' . $badgeClass . '">' . ucfirst($workOrder->status) . '</span>';
                })
                ->rawColumns(['action', 'qrcode', 'status'])
                ->make(true);
        }

        return view('workorders::process.packing');
    }

    public function showProcessPackingForm($id, $process)
    {
        $workOrder = WorkOrder::with(['productionPlan', 'workOrderDetails'])->findOrFail($id);
        $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
        // Get product IDs from work order details
        $productIds = $workOrder->workOrderDetails->pluck('id_product')->toArray();
        // In your controller:
        $productSizes = DB::table('m_bom_spk')
            ->whereIn('product_id', $productIds)
            ->select(
                'product_id',
                'body_2_panjang_HT_168',
                'body_1_panjang_HT_168',
                'body_2_panjang_DK_168',
                'body_1_panjang_DK_168'
            )
            ->get()
            ->mapWithKeys(function ($item) {
                // Choose HT_168 or fallback to DK_168 if null or '0.00'
                $body2Value = $item->body_2_panjang_HT_168;
                if ($body2Value === null || trim($body2Value) == '0.00') {
                    $body2Value = $item->body_2_panjang_DK_168;
                }
                $body1Value = $item->body_1_panjang_HT_168;
                if ($body1Value === null || trim($body1Value) == '0.00') {
                    $body1Value = $item->body_1_panjang_DK_168;
                }

                // Format values (remove trailing zeros)
                $formatValue = function ($value) {
                    if ($value === null || trim($value) == '0.00') return null;
                    $value = floatval($value);
                    return $value == floor($value) ? (string)intval($value) : (string)$value;
                };

                $body2 = $formatValue($body2Value);
                $body1 = $formatValue($body1Value);

                // Conditional display logic
                $sizeString = '';
                if ($body2 !== null && $body1 !== null) {
                    $sizeString = "{$body2}x{$body1}";
                } elseif ($body2 !== null) {
                    $sizeString = $body2;
                } elseif ($body1 !== null) {
                    $sizeString = $body1;
                } else {
                    $sizeString = 'N/A'; // Only if both are null
                }

                return [
                    $item->product_id => $sizeString
                ];
            })
            ->toArray();
        // Calculate remaining quantities to process
        $remainingQty = 0;
        if ($process == 'knitting') {
            $remainingQty = $workOrder->total_qty_plan - ($workOrder->actual_qty_knitting ?? 0);
        } else {
            $previousStage = $this->getPreviousStage($process);
            $previousStageField = "actual_qty_$previousStage";
            $currentStageField = "actual_qty_$process";
            $processedInPrevious = $workOrder->$previousStageField ?? 0;
            $processedInCurrent = $workOrder->$currentStageField ?? 0;
            $remainingQty = $processedInPrevious - $processedInCurrent;
        }
        return view("workorders::process.formPacking", [
            'workOrder' => $workOrder,
            'machineAssignments' => $machineAssignments,
            'process' => $process,
            'remainingQty' => $remainingQty,
            'productSizes' => $productSizes
        ]);
    }

    public function processPackingWorkOrder(Request $request, $id, $process)
    {
        try {
            // Check if this is a transfer request
            $isTransfer = $request->has('is_transfer') && $request->is_transfer == 1;
            if ($isTransfer) {
                return $this->transferToNextStage($request, $id);
            }

            // Validate process
            if ($process !== 'packing') {
                return redirect()->back()->with('error', 'Invalid process stage for packing');
            }

            // PERBAIKAN: Tambahkan logging untuk debug
            Log::info('packing Process Request Data:', $request->all());

            // Validate the request - PERBAIKAN: Sesuaikan validasi dengan nama field di form
            $rules = [
                'packing_pic' => 'required|string|max:255',
                'process_start_time' => 'required|date_format:Y-m-d H:i:s',
                'process_end_time' => 'required|date_format:Y-m-d H:i:s',
                'shift' => 'required|in:1,2,3',
                // PERBAIKAN: Ubah dari processed_qty ke total_processed_qty sesuai form
                'total_processed_qty' => 'required|numeric|min:0',
                'total_bs_a_qty' => 'nullable|numeric|min:0',
                'total_bs_b_qty' => 'nullable|numeric|min:0',
                'total_bs_c_qty' => 'nullable|numeric|min:0',
                'total_majun_gram' => 'nullable|numeric|min:0',
                'packing_details' => 'required|array',
                'packing_details.*.detail_id' => 'required|numeric',
                'packing_details.*.processed_qty' => 'required|numeric|min:0',
                'packing_details.*.bs_a_qty' => 'nullable|numeric|min:0',
                'packing_details.*.bs_b_qty' => 'nullable|numeric|min:0',
                'packing_details.*.bs_c_qty' => 'nullable|numeric|min:0',
                'packing_details.*.majun_gram' => 'nullable|numeric|min:0',
                'notes' => 'nullable|string',
            ];

            $validator = Validator::make($request->all(), $rules);

            if ($validator->fails()) {
                Log::error('packing Validation Failed:', $validator->errors()->toArray());
                return redirect()->back()
                    ->withErrors($validator)
                    ->withInput()
                    ->with('error', 'Data tidak valid: ' . implode(', ', $validator->errors()->all()));
            }

            // Retrieve the work order
            $workOrder = WorkOrder::findOrFail($id);

            // Verify the work order status is appropriate for packing
            if ($workOrder->status !== 'packing') {
                return redirect()->back()->with('error', 'Work order is not in packing status.');
            }

            // Check if previous stage (knitting) has processed enough
            $processedInKnitting = $workOrder->actual_qty_knitting ?? 0;
            $processedInpacking = $workOrder->actual_qty_packing ?? 0;
            $remainingQty = $processedInKnitting - $processedInpacking;

            // PERBAIKAN: Gunakan nama field yang benar dari form
            $requestProcessedQty = $request->total_processed_qty;

            if ($remainingQty < $requestProcessedQty) {
                return redirect()->back()->with('error', "Cannot process more than received from knitting stage ($remainingQty)");
            }

            // Start a database transaction
            DB::beginTransaction();

            // PERBAIKAN: Calculate totals from form data dengan nama field yang benar
            $totalProcessed = floatval($request->total_processed_qty ?? 0);
            $totalBsA = floatval($request->total_bs_a_qty ?? 0);
            $totalBsB = floatval($request->total_bs_b_qty ?? 0);
            $totalBsC = floatval($request->total_bs_c_qty ?? 0);
            $totalMajun = floatval($request->total_majun_gram ?? 0);

            Log::info('packing Totals Calculated:', [
                'totalProcessed' => $totalProcessed,
                'totalBsA' => $totalBsA,
                'totalBsB' => $totalBsB,
                'totalBsC' => $totalBsC,
                'totalMajun' => $totalMajun
            ]);

            // Process each packing detail
            foreach ($request->packing_details as $index => $packingDetail) {
                $detailId = $packingDetail['detail_id'];

                Log::info("Processing packing Detail {$index}:", $packingDetail);

                // Find the work order detail
                $workOrderDetail = WorkOrderDetail::where('id', $detailId)
                    ->where('work_order_id', $id)
                    ->first();

                if (!$workOrderDetail) {
                    DB::rollBack();
                    Log::error("Invalid work order detail ID: {$detailId}");
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Invalid work order detail ID: ' . $detailId);
                }

                // Update the detail with packing information
                // $workOrderDetail->actual_qty_packing = floatval($packingDetail['processed_qty']);
                $workOrderDetail->bs_a_qty_packing = floatval($packingDetail['bs_a_qty'] ?? 0);
                $workOrderDetail->bs_b_qty_packing = floatval($packingDetail['bs_b_qty'] ?? 0);
                $workOrderDetail->bs_c_qty_packing = floatval($packingDetail['bs_c_qty'] ?? 0);
                $workOrderDetail->majun_gram_packing = floatval($packingDetail['majun_gram'] ?? 0);
                $workOrderDetail->color = $packingDetail['color'] ?? null;
                $workOrderDetail->notes = $packingDetail['notes'] ?? null;
                $workOrderDetail->status = 'packing'; // Next stage after packing

                $saved = $workOrderDetail->save();
                Log::info("Work Order Detail {$detailId} save result:", ['saved' => $saved]);
            }

            // Update machine assignments for packing process
            $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
            if ($machineAssignments->count() > 0) {
                $qtyPerMachine = $totalProcessed / $machineAssignments->count();
                $bsAPerMachine = $totalBsA / $machineAssignments->count();
                $bsBPerMachine = $totalBsB / $machineAssignments->count();
                $bsCPerMachine = $totalBsC / $machineAssignments->count();
                $majunPerMachine = $totalMajun / $machineAssignments->count();

                foreach ($machineAssignments as $assignment) {
                    $assignment->actual_qty_packing = ($assignment->actual_qty_packing ?? 0) + $qtyPerMachine;
                    $assignment->bs_a_qty_packing = ($assignment->bs_a_qty_packing ?? 0) + $bsAPerMachine;
                    $assignment->bs_b_qty_packing = ($assignment->bs_b_qty_packing ?? 0) + $bsBPerMachine;
                    $assignment->bs_c_qty_packing = ($assignment->bs_c_qty_packing ?? 0) + $bsCPerMachine;
                    $assignment->majun_gram_packing = ($assignment->majun_gram_packing ?? 0) + $majunPerMachine;
                    $assignment->notes = $request->notes;
                    $assignment->save();
                }
            }

            // Update work order with packing process information
            $workOrder->actual_qty_packing = ($workOrder->actual_qty_packing ?? 0) + $totalProcessed;
            $workOrder->bs_a_qty_packing = ($workOrder->bs_a_qty_packing ?? 0) + $totalBsA;
            $workOrder->bs_b_qty_packing = ($workOrder->bs_b_qty_packing ?? 0) + $totalBsB;
            $workOrder->bs_c_qty_packing = ($workOrder->bs_c_qty_packing ?? 0) + $totalBsC;
            $workOrder->majun_gram_packing = ($workOrder->majun_gram_packing ?? 0) + $totalMajun;
            $workOrder->notes = $request->notes;
            $workOrder->packing_pic = $request->packing_pic;

            // Update status to next stage (packing)
            $nextStage = $this->getNextStage('packing'); // Should return 'packing'
            $workOrder->status = $nextStage ?? 'completed';

            $workOrderSaved = $workOrder->save();
            Log::info('Work Order save result:', ['saved' => $workOrderSaved]);

            // Add process history record
            $historyId = $this->createProcessHistory($workOrder->id, 'packing', $request);
            Log::info('Process History created:', ['id' => $historyId]);

            // Record process time
            $this->recordProcessTime(
                $workOrder->id,
                'packing',
                $request->process_start_time,
                $request->process_end_time,
                $request->shift
            );

            // Commit the transaction
            DB::commit();

            Log::info('packing Process completed successfully for Work Order:', ['id' => $workOrder->id]);

            return redirect()->route('workorders.process', ['process' => 'packing'])
                ->with('success', 'packing process berhasil tersimpan. pindah ke tahap Packing.');
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();

            // Log the error for debugging
            Log::error('packing Process Error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            Log::error('packing Process Stack Trace:', ['trace' => $e->getTraceAsString()]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Error processing packing data: ' . $e->getMessage());
        }
    }
    // PACKING PROSES

    public function transferToNextStage(Request $request, $id)
    {
        // Validasi request
        $validator = Validator::make($request->all(), [
            'transfer_qty' => 'required|decimal:0,2|min:0.01',
            'notes' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $workOrder = WorkOrder::findOrFail($id);

            // Mendapatkan tahap saat ini dan tahap berikutnya
            $currentStage = $workOrder->status;
            $nextStage = $this->getNextStage($currentStage);

            if (!$nextStage) {
                return redirect()->back()->with('error', 'Tidak ada tahap berikutnya yang tersedia');
            }

            // Track how much is being transferred vs. remaining
            $transferQty = $request->transfer_qty;
            $currentStageField = "actual_qty_" . $currentStage;
            $nextStageField = "actual_qty_" . $nextStage;
            $processedQty = $workOrder->$currentStageField ?? 0;

            // Khusus untuk proses knitting, skip validasi availableQty
            if ($currentStage !== 'knitting') {
                // Validasi untuk proses selain knitting
                $transferredToNext = $workOrder->$nextStageField ?? 0;
                $availableQty = $processedQty - $transferredToNext;

                if ($availableQty < $transferQty) {
                    return redirect()->back()->with('error', "Tidak dapat mentransfer lebih dari jumlah yang tersedia ($availableQty)");
                }
            }

            // Cek apakah transfer sebagian atau keseluruhan
            $isPartial = $transferQty < $processedQty;

            // Update transferred_qty di workorder saat ini
            $workOrder->transferred_qty = ($workOrder->transferred_qty ?? 0) + $transferQty;

            // If everything is transferred, mark this stage as completed for this work order
            if ($workOrder->transferred_qty >= $workOrder->$currentStageField) {
                $workOrder->stage_completed = true;
            }

            $workOrder->save();

            // Membuat atau memperbarui work order untuk tahap berikutnya
            $nextWorkOrder = WorkOrder::where('parent_id', $workOrder->id)
                ->where('status', $nextStage)
                ->first();

            if (!$nextWorkOrder) {
                // Buat work order baru untuk tahap berikutnya
                $nextWorkOrder = new WorkOrder();
                $nextWorkOrder->parent_id = $workOrder->id;
                $nextWorkOrder->production_plan_id = $workOrder->production_plan_id;
                $nextWorkOrder->work_order_code = $workOrder->work_order_code . '-' . strtoupper($nextStage);
                $nextWorkOrder->status = $nextStage;
                $nextWorkOrder->total_qty_plan = $transferQty;
                $nextWorkOrder->start_date = now();
                $nextWorkOrder->end_date = $workOrder->end_date;
                // $nextWorkOrder->operator = $request->operator;
                $nextWorkOrder->notes = $request->notes;
                // $nextWorkOrder->created_by = auth()->id();

                // Menyalin informasi quantity dari tahap sebelumnya
                foreach ($this->stages as $stage) {
                    if (array_search($stage, $this->stages) < array_search($currentStage, $this->stages)) {
                        $fieldName = "actual_qty_" . $stage;
                        $nextWorkOrder->$fieldName = $workOrder->$fieldName;
                    }
                }

                // Copy BS and Majun values if applicable
                if ($currentStage == 'knitting' || $currentStage == 'qc') {
                    $bsASuffix = $currentStage == 'qc' ? '_qc' : '';
                    $bsBSuffix = $currentStage == 'qc' ? '_qc' : '';
                    $bsCSuffix = $currentStage == 'qc' ? '_qc' : '';
                    $majunSuffix = $currentStage == 'qc' ? '_qc' : '';

                    $nextWorkOrder->{"bs_a_qty$bsASuffix"} = $workOrder->{"bs_a_qty$bsASuffix"};
                    $nextWorkOrder->{"bs_b_qty$bsBSuffix"} = $workOrder->{"bs_b_qty$bsBSuffix"};
                    $nextWorkOrder->{"bs_c_qty$bsCSuffix"} = $workOrder->{"bs_c_qty$bsCSuffix"};
                    $nextWorkOrder->{"majun_gram$majunSuffix"} = $workOrder->{"majun_gram$majunSuffix"};
                }

                $nextWorkOrder->save();

                // Salin detail work order
                foreach ($workOrder->workOrderDetails as $detail) {
                    $newDetail = $detail->replicate();
                    $newDetail->work_order_id = $nextWorkOrder->id;
                    $newDetail->qty_plan = $transferQty * ($detail->qty_plan / $workOrder->total_qty_plan);
                    $newDetail->status = $nextStage;
                    $newDetail->save();
                }
            } else {
                // Update work order yang sudah ada
                $nextWorkOrder->total_qty_plan += $transferQty;
                $nextWorkOrder->save();

                // Update detail work order
                foreach ($workOrder->workOrderDetails as $detail) {
                    $nextDetail = WorkOrderDetail::where('work_order_id', $nextWorkOrder->id)
                        ->where('id_product', $detail->id_product)
                        ->first();

                    if ($nextDetail) {
                        $nextDetail->qty_plan += $transferQty * ($detail->qty_plan / $workOrder->total_qty_plan);
                        $nextDetail->save();
                    } else {
                        $newDetail = $detail->replicate();
                        $newDetail->work_order_id = $nextWorkOrder->id;
                        $newDetail->qty_plan = $transferQty * ($detail->qty_plan / $workOrder->total_qty_plan);
                        $newDetail->status = $nextStage;
                        $newDetail->save();
                    }
                }
            }

            // Update data transfer pada work order asli
            $workOrder->$nextStageField = ($workOrder->$nextStageField ?? 0) + $transferQty;

            // Update machine assignments table to reflect the transfer
            $machineAssignments = PlanMachineAssignment::where('work_id', $workOrder->id)->get();
            if ($machineAssignments->count() > 0) {
                foreach ($machineAssignments as $assignment) {
                    $assignment->transferred_qty = ($assignment->transferred_qty ?? 0) +
                        ($transferQty / $machineAssignments->count()); // Distribute evenly or using your business logic
                    $assignment->save();
                }
            }

            // Catat riwayat transfer
            WorkOrderTransferHistory::create([
                'work_order_id' => $workOrder->id,
                'to_work_order_id' => $nextWorkOrder->id,
                'from_stage' => $currentStage,
                'to_stage' => $nextStage,
                'qty' => $transferQty,
                'notes' => $request->notes,
                'transferred_by' => auth()->id(),
                'transferred_at' => now()
            ]);

            DB::commit();

            // Update based on the approach from the second file
            if ($isPartial) {
                return redirect()->route('workorders.process', ['process' => $currentStage])
                    ->with('success', "Berhasil mentransfer {$transferQty} unit ke tahap " . ucfirst($nextStage));
            } else {
                return redirect()->route('workorders.process', ['process' => $nextStage])
                    ->with('success', "Berhasil mentransfer keseluruhan ke proses " . ucfirst($nextStage));
            }
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Error pada proses transfer: ' . $e->getMessage());
        }
    }

    // Get the previous stage in the workflow
    private function getPreviousStage($currentStage)
    {
        $index = array_search($currentStage, $this->stages);
        if ($index > 0) {
            return $this->stages[$index - 1];
        }
        return null;
    }

    // Get the next stage in the workflow
    private function getNextStage($currentStage)
    {
        $index = array_search($currentStage, $this->stages);
        if ($index !== false && $index < count($this->stages) - 1) {
            return $this->stages[$index + 1];
        }
        return null;
    }

    // Get work orders for a specific process stage
    public function getProcessWorkOrders($process)
    {
        // Validate process
        if (!in_array($process, $this->stages)) {
            return redirect()->back()->with('error', 'Invalid process stage');
        }

        $query = WorkOrder::with(['productionPlan', 'workOrderDetails']);

        // Filter based on process
        if ($process == 'knitting') {
            $query->where(function ($q) {
                $q->where('status', 'draft')
                    ->orWhere('status', 'knitting');
            })->whereColumn('actual_qty_knitting', '<', 'total_qty_plan');
        } else {

            $previousStage = $this->getPreviousStage($process);
            $currentStageField = "actual_qty_$process";
            $previousStageField = "actual_qty_$previousStage";

            $query->where('status', $process)
                ->whereNotNull($previousStageField)
                ->where(function ($q) use ($currentStageField, $previousStageField) {
                    $q->whereColumn($currentStageField, '<', $previousStageField)
                        ->orWhereNull($currentStageField);
                });
        }

        $workOrders = $query->paginate(15);

        return view("workorders::process.$process", [
            'workOrders' => $workOrders,
            'process' => $process
        ]);
    }

    // Handle HTTP update method - acts as router to appropriate handler methods
    public function update(Request $request, $id, $process)
    {
        // Check if this is a transfer request
        $isTransfer = $request->has('is_transfer') && $request->is_transfer == 1;

        if ($isTransfer) {
            return $this->transferToNextStage($request, $id);
        } else {
            return $this->processWorkOrder($request, $id, $process);
        }
    }

    private function createTransferHistory($workOrderId, $fromStage, $toStage, $qty, $notes = null)
    {
        WorkOrderTransferHistory::create([
            'work_order_id' => $workOrderId,
            'from_stage' => $fromStage,
            'to_stage' => $toStage,
            'qty' => $qty,
            'notes' => $notes,
            'transferred_by' => auth()->id(),
            'transferred_at' => now()
        ]);
    }

    public function generate(Request $request)
    {
        $url = urldecode($request->get('url'));

        // Generate QR code as SVG
        $qrCode = QrCode::size(200)
            ->margin(2)
            ->generate($url);

        return response($qrCode)
            ->header('Content-Type', 'image/svg+xml');
    }

    // Atau method untuk generate sebagai PNG
    public function generatePng(Request $request)
    {
        $url = urldecode($request->get('url'));

        $qrCode = QrCode::format('png')
            ->size(200)
            ->margin(2)
            ->generate($url);

        return response($qrCode)
            ->header('Content-Type', 'image/png');
    }
}
