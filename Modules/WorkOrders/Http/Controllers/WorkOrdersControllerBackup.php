<?php

namespace Modules\WorkOrders\Http\Controllers;

use App\Exports\KnittingReportExport;
use App\Models\WorkOrderTransferHistory;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Modules\PlanManufakture\Entities\PlanMachineAssignment;
use Modules\WorkOrders\Entities\WorkOrder;
use Modules\WorkOrders\Entities\WorkOrderDetail;
use Modules\WorkOrders\Entities\WorkOrderKnittingProgress;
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

    // ================================ KNITTING PROSES ============================================================================
    public function knittingProcess(Request $request)
    {
        if ($request->ajax()) {
            // $query = WorkOrder::with(['productionPlan', 'productionPlan.machineAssignments.mesin'])
            // ->where('status', 'knitting')
            // // MODIFIKASI: Tampilkan jika masih ada sisa qty untuk diproses
            // ->where(function ($q) {
            //     $q->whereRaw('COALESCE(actual_qty_knitting, 0) < total_qty_plan');
            // });
            $query = WorkOrder::with([
                'productionPlan',
                'productionPlan.machineAssignments.mesin',
                'productionPlan.details' // Tambahkan ini
            ])

                ->where(function ($q) {
                    $q->where('status', 'knitting')
                        ->orWhere('status', 'complete knitting'); // TAMBAHAN INI
                })
                // MODIFIKASI: Tampilkan jika masih ada sisa qty untuk diproses ATAU sudah complete
                ->where(function ($q) {
                    $q->whereRaw('COALESCE(actual_qty_knitting, 0) < total_qty_plan')
                        ->orWhereRaw('COALESCE(actual_qty_knitting, 0) >= total_qty_plan'); // TAMBAHAN INI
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

            // TAMBAHAN: Filter untuk partial flow
            if ($request->has('search_status') && !empty($request->search_status)) {
                $status = $request->search_status;
                $query->where(function ($q) use ($status) {
                    switch ($status) {
                        case 'pending':
                            $q->whereRaw('COALESCE(actual_qty_knitting, 0) = 0')
                                ->where('status', 'knitting');
                            break;
                        case 'in_progress':
                            $q->whereRaw('COALESCE(actual_qty_knitting, 0) > 0')
                                ->whereRaw('COALESCE(actual_qty_knitting, 0) < total_qty_plan')
                                ->where('status', 'knitting');
                            break;
                        case 'completed':
                            $q->whereRaw('COALESCE(actual_qty_knitting, 0) >= total_qty_plan')
                                ->where('status', 'complete knitting'); // UBAH INI
                            break;
                    }
                });
            }

            if ($request->has('search_availability') && !empty($request->search_availability)) {
                $availability = $request->search_availability;
                $query->where(function ($q) use ($availability) {
                    switch ($availability) {
                        case 'available':
                            $q->whereRaw('(total_qty_plan - COALESCE(actual_qty_knitting, 0)) > 0');
                            break;
                        case 'waiting':
                            $q->whereRaw('(total_qty_plan - COALESCE(actual_qty_knitting, 0)) <= 0')
                                ->whereRaw('COALESCE(actual_qty_knitting, 0) < total_qty_plan');
                            break;
                    }
                });
            }

            if ($request->has('search_progress') && !empty($request->search_progress)) {
                $progress = $request->search_progress;
                $query->where(function ($q) use ($progress) {
                    switch ($progress) {
                        case 'not_started':
                            $q->whereRaw('COALESCE(actual_qty_knitting, 0) = 0');
                            break;
                        case 'in_progress':
                            $q->whereRaw('COALESCE(actual_qty_knitting, 0) > 0')
                                ->whereRaw('COALESCE(actual_qty_knitting, 0) < total_qty_plan');
                            break;
                        case 'completed':
                            $q->whereRaw('COALESCE(actual_qty_knitting, 0) >= total_qty_plan');
                            break;
                    }
                });
            }

            $query = $query->orderByRaw('created_at DESC')->get();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($workOrder) {
                    $actualQty = $workOrder->actual_qty_knitting ?? 0;
                    $remaining = $workOrder->total_qty_plan - $actualQty;

                    $buttons = '';

                    // TAMBAHAN: Check jika status complete knitting
                    if ($workOrder->status == 'complete knitting') {
                        $buttons .= '<span class="badge badge-success">
                                        <i class="fas fa-check"></i> Selesai
                                    </span>';
                    } elseif ($actualQty == 0) {
                        // Belum mulai - tombol mulai proses
                        $buttons .= '<a href="' . route('workorders.process.form', ['id' => $workOrder->id, 'process' => 'knitting']) . '"
                                        class="btn btn-primary btn-sm">
                                        <i class="fas fa-play"></i> Mulai
                                    </a>';
                    } elseif ($remaining > 0) {
                        // Sedang berjalan - tombol update progress
                        $buttons .= '<a href="' . route('workorders.process.form', ['id' => $workOrder->id, 'process' => 'knitting']) . '"
                                        class="btn btn-primary btn-sm">
                                        <i class="fas fa-play"></i> Lanjutkan
                                    </a>';
                    }

                    return $buttons;
                })
                ->addColumn('qrcode', function ($workOrder) {
                    return QrCode::size(50)->generate($workOrder->work_order_code);
                })
                ->addColumn('spk_code', function ($workOrder) {
                    return $workOrder->productionPlan->code ?? 'N/A';
                })
                // ->addColumn('spk_code', function ($workOrder) {
                //     $code = $workOrder->productionPlan->code ?? 'N/A';
                //     return $code !== 'N/A' ? substr($code, 0, -2) : $code;
                // })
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
                ->addColumn('product_name', function ($workOrder) {
                    // Pastikan productionPlan ada
                    if (!$workOrder->productionPlan) {
                        return 'N/A';
                    }

                    // Ambil product names dari production plan details
                    $productNames = collect();

                    if ($workOrder->productionPlan->details) {
                        foreach ($workOrder->productionPlan->details as $detail) {
                            if (!empty($detail->product_name)) {
                                $productNames->push($detail->product_name);
                            }
                        }
                    }

                    // Return unique product names
                    $uniqueProducts = $productNames->unique();

                    if ($uniqueProducts->isEmpty()) {
                        return 'N/A';
                    } elseif ($uniqueProducts->count() == 1) {
                        return $uniqueProducts->first();
                    } else {
                        // Jika ada multiple products, tampilkan dengan separator
                        return $uniqueProducts->join('<br>');
                    }
                })
                // ->editColumn('actual_qty_knitting', function ($workOrder) {
                //     return $workOrder->actual_qty_knitting ?? 0;
                // })
                ->editColumn('actual_qty_knitting', function ($workOrder) {
                    $qtyDz = $workOrder->actual_qty_knitting_dz ?? 0;
                    $qtyPcs = $workOrder->actual_qty_knitting_pcs ?? 0;
                    $totalQty = $qtyDz + ($qtyPcs / 24);
                    return number_format($totalQty, 1);
                })
                // PERBAIKAN: Tambahkan kolom yang diminta frontend
                ->addColumn('qty_available_for_knitting', function ($workOrder) {
                    // Qty yang tersedia untuk diproses (sisa yang belum diproses)
                    $processed = $workOrder->actual_qty_knitting ?? 0;
                    $remaining = $workOrder->total_qty_plan - $processed;
                    return max(0, $remaining);
                })
                ->addColumn('qty_transferred', function ($workOrder) {
                    // Qty yang sudah ditransfer ke proses selanjutnya
                    // Asumsikan actual_qty_knitting adalah yang sudah selesai diknitting
                    return $workOrder->actual_qty_knitting ?? 0;
                })
                ->addColumn('remaining_qty', function ($workOrder) {
                    // Sisa qty yang belum diproses sama sekali
                    $processed = $workOrder->actual_qty_knitting ?? 0;
                    return max(0, $workOrder->total_qty_plan - $processed);
                })
                // Kolom yang sudah ada sebelumnya
                ->addColumn('qty_ready_for_qc', function ($workOrder) {
                    return $workOrder->actual_qty_knitting ?? 0;
                })
                ->addColumn('remaining_qty_knitting', function ($workOrder) {
                    return $workOrder->total_qty_plan - ($workOrder->actual_qty_knitting ?? 0);
                })
                ->addColumn('status', function ($workOrder) {
                    $actualQty = $workOrder->actual_qty_knitting ?? 0;
                    $totalPlan = $workOrder->total_qty_plan;

                    // TAMBAHAN: Check status dari database terlebih dahulu
                    if ($workOrder->status == 'complete knitting') {
                        $badgeClass = 'badge-success';
                        $statusText = 'Complete Knitting';
                    } elseif ($actualQty == 0) {
                        $badgeClass = 'badge-secondary';
                        $statusText = 'Pending';
                    } elseif ($actualQty < $totalPlan) {
                        $badgeClass = 'badge-warning';
                        $statusText = 'In Progress';
                    } elseif ($actualQty >= $totalPlan) {
                        $badgeClass = 'badge-success';
                        $statusText = 'Completed';
                    } else {
                        $badgeClass = 'badge-info';
                        $statusText = ucfirst($workOrder->status);
                    }

                    return '<span class="badge ' . $badgeClass . '">' . $statusText . '</span>';
                })
                ->rawColumns(['action', 'qrcode', 'status', 'product_name'])
                ->make(true);
        }
        return view('workorders::process.knitting');
    }

    // public function showProcessForm($id, $process)
    // {
    //     $workOrder = WorkOrder::with(['productionPlan', 'workOrderDetails'])->findOrFail($id);
    //     // $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();

    //     // // SESUDAH (mengambil hanya 1 data pertama):
    //     // $machineAssignments = PlanMachineAssignment::where('work_id', $id)->limit(1)->get();

    //     // ATAU jika ingin mengambil berdasarkan kriteria tertentu:
    //     $machineAssignments = PlanMachineAssignment::where('work_id', $id)
    //         ->where('pic', '!=', null) // contoh: yang ada PIC-nya
    //         ->limit(1)
    //         ->get();

    //     // TAMBAHAN: Ambil data histori dari process history
    //     $processHistory = DB::table('t_manufacture_work_order_process_history')
    //         ->where('work_order_id', $id)
    //         ->where('process', $process)
    //         ->orderBy('processed_at', 'asc')
    //         ->get();

    //     // MODIFIKASI: Ambil history records berdasarkan tanggal
    //     $previousAssignments = PlanMachineAssignment::with(['mesin'])
    //         ->where('work_id', $id)
    //         ->where('is_summary', true) // Hanya history records
    //         ->whereNotNull('input_date')
    //         ->whereNotNull('actual_qty_' . $process . '_dz') // Pastikan ada data yang diinput
    //         ->where('actual_qty_' . $process . '_dz', '>', 0)
    //         ->orderBy('input_date', 'asc')
    //         ->orderBy('created_at', 'asc')
    //         ->get();

    //     // Group history by date
    //     $historyByDate = $previousAssignments->groupBy('input_date');

    //     // Calculate totals per date dan grand total
    //     $totalsByDate = [];
    //     $grandTotal = [
    //         'dz' => 0,
    //         'pcs' => 0,
    //         'bs_a' => 0,
    //         'bs_c' => 0,
    //         'majun' => 0
    //     ];

    //     foreach ($historyByDate as $date => $assignments) {
    //         $dateTotal = [
    //             'dz' => $assignments->sum('actual_qty_' . $process . '_dz'),
    //             'pcs' => $assignments->sum('actual_qty_' . $process . '_pcs'),
    //             'bs_a' => $assignments->sum('bs_a_qty_' . $process),
    //             'bs_c' => $assignments->sum('bs_c_qty_' . $process),
    //             'majun' => $assignments->sum('majun_gram_' . $process)
    //         ];

    //         $totalsByDate[$date] = $dateTotal;

    //         // Add to grand total
    //         $grandTotal['dz'] += $dateTotal['dz'];
    //         $grandTotal['pcs'] += $dateTotal['pcs'];
    //         $grandTotal['bs_a'] += $dateTotal['bs_a'];
    //         $grandTotal['bs_c'] += $dateTotal['bs_c'];
    //         $grandTotal['majun'] += $dateTotal['majun'];
    //     }

    //     // EXISTING: Process history (keep existing code)
    //     $processHistory = DB::table('t_manufacture_work_order_process_history')
    //         ->where('work_order_id', $id)
    //         ->where('process', $process)
    //         ->orderBy('processed_at', 'asc')
    //         ->get();

    //     $previousProcessHistory = DB::table('t_manufacture_work_order_process_history as ph')
    //         ->join('t_manufacture_work_orders as wo', 'ph.work_order_id', '=', 'wo.id')
    //         ->join('users as u', 'ph.processed_by', '=', 'u.id')
    //         ->leftJoin('t_manufacture_machine_assignments as ma', function ($join) use ($process) {
    //             $join->on('ma.work_id', '=', 'ph.work_order_id')
    //                 ->where('ma.pic', '!=', null); // Pastikan ada PIC
    //         })
    //         ->where('wo.production_plan_id', $workOrder->production_plan_id)
    //         ->where('ph.process', $process)
    //         ->where('ph.work_order_id', '!=', $workOrder->id)
    //         ->select(
    //             'ph.*',
    //             'u.name as processed_by_name',
    //             'wo.work_order_code',
    //             'ma.pic as machine_pic', // Ambil PIC dari machine assignments
    //             'ma.warna_input'
    //         )
    //         ->orderBy('ph.processed_at', 'desc')
    //         ->get();


    //     // $processHistoryData = $workOrder->getProcessHistory($process);

    //     $processHistoryData = DB::table('t_manufacture_work_order_process_history as ph')
    //         ->leftJoin('t_manufacture_machine_assignments as ma', function ($join) use ($workOrder) {
    //             $join->on('ma.work_id', '=', 'ph.work_order_id')
    //                 ->where('ma.plan_id', '=', $workOrder->production_plan_id);
    //         })
    //         ->leftJoin('t_manufacture_machine_assignments as m', 'm.id', '=', 'ma.machine_id')
    //         ->where('ph.work_order_id', $workOrder->ID) // atau sesuai relasi yang benar
    //         ->where('ph.process', $process)
    //         ->select(
    //             'ph.*',
    //             'ma.pic',
    //             'ma.warna_input'
    //             // 'm.name as machine_name'
    //         )
    //         ->orderBy('ph.processed_at', 'desc')
    //         ->get();

    //     // Get product IDs from work order details
    //     $productIds = $workOrder->workOrderDetails->pluck('id_product')->toArray();

    //     // Product sizes logic (existing code)
    //     $productSizes = DB::table('m_bom_spk')
    //         ->whereIn('product_id', $productIds)
    //         ->select(
    //             'product_id',
    //             'body_2_panjang_HT_168',
    //             'body_1_panjang_HT_168',
    //             'body_2_panjang_DK_168',
    //             'body_1_panjang_DK_168'
    //         )
    //         ->get()
    //         ->mapWithKeys(function ($item) {
    //             // Choose HT_168 or fallback to DK_168 if null or '0.00'
    //             $body2Value = $item->body_2_panjang_HT_168;
    //             if ($body2Value === null || trim($body2Value) == '0.00') {
    //                 $body2Value = $item->body_2_panjang_DK_168;
    //             }
    //             $body1Value = $item->body_1_panjang_HT_168;
    //             if ($body1Value === null || trim($body1Value) == '0.00') {
    //                 $body1Value = $item->body_1_panjang_DK_168;
    //             }

    //             // Format values (remove trailing zeros)
    //             $formatValue = function ($value) {
    //                 if ($value === null || trim($value) == '0.00') return null;
    //                 $value = floatval($value);
    //                 return $value == floor($value) ? (string)intval($value) : (string)$value;
    //             };

    //             $body2 = $formatValue($body2Value);
    //             $body1 = $formatValue($body1Value);

    //             // Conditional display logic
    //             $sizeString = '';
    //             if ($body2 !== null && $body1 !== null) {
    //                 $sizeString = "{$body2}x{$body1}";
    //             } elseif ($body2 !== null) {
    //                 $sizeString = $body2;
    //             } elseif ($body1 !== null) {
    //                 $sizeString = $body1;
    //             } else {
    //                 $sizeString = 'N/A';
    //             }

    //             return [
    //                 $item->product_id => $sizeString
    //             ];
    //         })
    //         ->toArray();

    //     // MODIFIKASI: Calculate remaining quantities untuk partial processing
    //     $remainingQty = 0;
    //     if ($process == 'knitting') {
    //         // Untuk knitting: sisa dari total plan dikurangi yang sudah diproses
    //         $remainingQty = $workOrder->total_qty_plan - ($workOrder->actual_qty_knitting ?? 0);
    //     } else {
    //         // Untuk stage lain: yang tersedia dari stage sebelumnya dikurangi yang sudah diproses di stage ini
    //         $previousStage = $this->getPreviousStage($process);
    //         $previousStageField = "actual_qty_$previousStage";
    //         $currentStageField = "actual_qty_$process";

    //         $processedInPrevious = $workOrder->$previousStageField ?? 0;
    //         $processedInCurrent = $workOrder->$currentStageField ?? 0;
    //         $remainingQty = $processedInPrevious - $processedInCurrent;
    //     }

    //     $warnaData = $this->getWarnaData();

    //     return view("workorders::process.form", [
    //         'workOrder' => $workOrder,
    //         'machineAssignments' => $machineAssignments,
    //         'process' => $process,
    //         'remainingQty' => $remainingQty,
    //         'productSizes' => $productSizes,
    //         'processHistory' => $processHistory,
    //         'previousProcessHistory' => $previousProcessHistory, // GANTI nama variable
    //         'previousAssignments' => $previousAssignments,
    //         'historyByDate' => $historyByDate, // NEW: History grouped by date
    //         'totalsByDate' => $totalsByDate,   // NEW: Totals per date
    //         'grandTotal' => $grandTotal,
    //         'warnaData' => $warnaData
    //     ]);
    // }

    public function showProcessForm($id, $process)
    {
        $workOrder = WorkOrder::with(['productionPlan', 'workOrderDetails'])->findOrFail($id);

        // PERBAIKAN: Hapus limit(1) untuk mengambil semua data PIC
        $machineAssignments = PlanMachineAssignment::where('work_id', $id)
            ->where('pic', '!=', null) 
            ->get(); 

        // $machineAssignmentInput = PlanMachineAssignment::where('work_id', $id)
        //     ->where('pic', '!=', null) // contoh: yang ada PIC-nya
        //     ->limit(1)
        //     ->get();      
        // $machineAssignmentInput = PlanMachineAssignment::where('work_id', $id)->limit(1)->get();      

        $machineAssignmentInput = PlanMachineAssignment::where('work_id', $id)
            ->where('pic', '!=', null) 
            ->limit(1)
            ->get();

        // TAMBAHAN: Ambil data histori dari process history
        $processHistory = DB::table('t_manufacture_work_order_process_history')
            ->where('work_order_id', $id)
            ->where('process', $process)
            ->orderBy('processed_at', 'asc')
            ->get();

        // MODIFIKASI: Ambil history records berdasarkan tanggal
        $previousAssignments = PlanMachineAssignment::with(['mesin'])
            ->where('work_id', $id)
            ->where('is_summary', true) // Hanya history records
            ->whereNotNull('input_date')
            ->whereNotNull('actual_qty_' . $process . '_dz') // Pastikan ada data yang diinput
            ->where('actual_qty_' . $process . '_dz', '>', 0)
            ->orderBy('input_date', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        // Group history by date
        $historyByDate = $previousAssignments->groupBy('input_date');

        // Calculate totals per date dan grand total
        $totalsByDate = [];
        $grandTotal = [
            'dz' => 0,
            'pcs' => 0,
            'bs_a' => 0,
            'bs_c' => 0,
            'majun' => 0
        ];

        foreach ($historyByDate as $date => $assignments) {
            $dateTotal = [
                'dz' => $assignments->sum('actual_qty_' . $process . '_dz'),
                'pcs' => $assignments->sum('actual_qty_' . $process . '_pcs'),
                'bs_a' => $assignments->sum('bs_a_qty_' . $process),
                'bs_c' => $assignments->sum('bs_c_qty_' . $process),
                'majun' => $assignments->sum('majun_gram_' . $process)
            ];

            $totalsByDate[$date] = $dateTotal;

            // Add to grand total
            $grandTotal['dz'] += $dateTotal['dz'];
            $grandTotal['pcs'] += $dateTotal['pcs'];
            $grandTotal['bs_a'] += $dateTotal['bs_a'];
            $grandTotal['bs_c'] += $dateTotal['bs_c'];
            $grandTotal['majun'] += $dateTotal['majun'];
        }

        // EXISTING: Process history (keep existing code)
        $processHistory = DB::table('t_manufacture_work_order_process_history')
            ->where('work_order_id', $id)
            ->where('process', $process)
            ->orderBy('processed_at', 'asc')
            ->get();

        $previousProcessHistory = DB::table('t_manufacture_work_order_process_history as ph')
            ->join('t_manufacture_work_orders as wo', 'ph.work_order_id', '=', 'wo.id')
            ->join('users as u', 'ph.processed_by', '=', 'u.id')
            ->leftJoin('t_manufacture_machine_assignments as ma', function ($join) use ($process) {
                $join->on('ma.work_id', '=', 'ph.work_order_id')
                    ->where('ma.pic', '!=', null); // Pastikan ada PIC
            })
            ->where('wo.production_plan_id', $workOrder->production_plan_id)
            ->where('ph.process', $process)
            ->where('ph.work_order_id', '!=', $workOrder->id)
            ->select(
                'ph.*',
                'u.name as processed_by_name',
                'wo.work_order_code',
                'ma.pic as machine_pic', // Ambil PIC dari machine assignments
                'ma.warna_input'
            )
            ->orderBy('ph.processed_at', 'desc')
            ->get();

        $processHistoryData = DB::table('t_manufacture_work_order_process_history as ph')
            ->leftJoin('t_manufacture_machine_assignments as ma', function ($join) use ($workOrder) {
                $join->on('ma.work_id', '=', 'ph.work_order_id')
                    ->where('ma.plan_id', '=', $workOrder->production_plan_id);
            })
            ->leftJoin('t_manufacture_machine_assignments as m', 'm.id', '=', 'ma.machine_id')
            ->where('ph.work_order_id', $workOrder->ID) // atau sesuai relasi yang benar
            ->where('ph.process', $process)
            ->select(
                'ph.*',
                'ma.pic',
                'ma.warna_input'
                // 'm.name as machine_name'
            )
            ->orderBy('ph.processed_at', 'desc')
            ->get();

        // Get product IDs from work order details
        $productIds = $workOrder->workOrderDetails->pluck('id_product')->toArray();

        // Product sizes logic (existing code)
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
                    $sizeString = 'N/A';
                }

                return [
                    $item->product_id => $sizeString
                ];
            })
            ->toArray();

        // MODIFIKASI: Calculate remaining quantities untuk partial processing
        $remainingQty = 0;
        if ($process == 'knitting') {
            // Untuk knitting: sisa dari total plan dikurangi yang sudah diproses
            $remainingQty = $workOrder->total_qty_plan - ($workOrder->actual_qty_knitting ?? 0);
        } else {
            // Untuk stage lain: yang tersedia dari stage sebelumnya dikurangi yang sudah diproses di stage ini
            $previousStage = $this->getPreviousStage($process);
            $previousStageField = "actual_qty_$previousStage";
            $currentStageField = "actual_qty_$process";

            $processedInPrevious = $workOrder->$previousStageField ?? 0;
            $processedInCurrent = $workOrder->$currentStageField ?? 0;
            $remainingQty = $processedInPrevious - $processedInCurrent;
        }

        $warnaData = $this->getWarnaData();

        // $availableMachines = DB::table('m_mc')
        //     ->where('status', 'Aktif')
        //     ->select('id', 'name')
        //     ->get();

        return view("workorders::process.form", [
            'workOrder' => $workOrder,
            'machineAssignments' => $machineAssignments,
            'machineAssignmentInput' => $machineAssignmentInput,
            'process' => $process,
            'remainingQty' => $remainingQty,
            'productSizes' => $productSizes,
            'processHistory' => $processHistory,
            'previousProcessHistory' => $previousProcessHistory, // GANTI nama variable
            'previousAssignments' => $previousAssignments,
            'historyByDate' => $historyByDate, // NEW: History grouped by date
            'totalsByDate' => $totalsByDate,   // NEW: Totals per date
            'grandTotal' => $grandTotal,
            'warnaData' => $warnaData,
            // 'availableMachines' => $availableMachines,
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

        // Tambahkan di awal method processWorkOrder
        $selectedPic = $request->selected_pic;
        $isReplacementPic = $request->is_replacement_pic == '1';

        // Validasi: pastikan ada data untuk PIC yang dipilih
        $hasDataForSelectedPic = false;
        $totalInputData = 0;

        foreach ($request->machine_assignments as $machineData) {
            $machinePic = $machineData['pic'] ?? null;
            $processedQtyDz = (float) ($machineData['actual_qty_knitting_dz'] ?? 0);
            $processedQtyPcs = (float) ($machineData['actual_qty_knitting_pcs'] ?? 0);

            // PERBAIKAN: Hitung hanya data yang akan diproses
            if ($isReplacementPic) {
                if ($processedQtyDz > 0 || $processedQtyPcs > 0) {
                    $hasDataForSelectedPic = true;
                    $totalInputData += $processedQtyDz + $processedQtyPcs;
                }
            } else {
                if ($machinePic === $selectedPic && ($processedQtyDz > 0 || $processedQtyPcs > 0)) {
                    $hasDataForSelectedPic = true;
                    $totalInputData += $processedQtyDz + $processedQtyPcs;
                }
            }
        }

        if (!$hasDataForSelectedPic || $totalInputData == 0) {
            return redirect()->back()
                ->with('error', 'Tidak ada data yang diinput untuk PIC yang dipilih')
                ->withInput();
        }

        // Updated validation rules untuk field baru (termasuk ukuran)
        $rules = [
            'processed_qty_dz' => 'nullable|numeric|min:0',
            'processed_qty_pcs' => 'nullable|numeric|min:0',
            'bs_a_qty' => 'nullable|numeric|min:0',
            'bs_c_qty' => 'nullable|numeric|min:0',
            'majun_gram' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'process_start_time' => 'nullable|date_format:Y-m-d H:i:s',
            'process_end_time' => 'nullable|date_format:Y-m-d H:i:s',
            'shift' => 'nullable|integer|in:1,2,3',
            'selected_pic' => 'required|string',
            'machine_assignments' => 'required|array|min:1',
            'machine_assignments.*.actual_qty_knitting_dz' => 'nullable|numeric|min:0',
            'machine_assignments.*.actual_qty_knitting_pcs' => 'nullable|numeric|min:0',
            'machine_assignments.*.warna_input' => 'nullable|string|max:100',
            'machine_assignments.*.ukuran' => 'nullable|string|max:255', // Tambahan untuk ukuran
            'machine_assignments.*.bs_a_qty' => 'nullable|numeric|min:0',
            'machine_assignments.*.bs_c_qty' => 'nullable|numeric|min:0',
            'machine_assignments.*.majun_gram' => 'nullable|numeric|min:0',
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
                // Calculate total processed quantities from machine assignments
                $totalProcessedDz = 0;
                $totalProcessedPcs = 0;
                $totalBsA = 0;
                $totalBsC = 0;
                $totalMajun = 0;

                // Handle machine assignments for knitting process
                // Di dalam processWorkOrder method, bagian handling machine assignments
                if ($request->has('machine_assignments')) {
                    $selectedPic = $request->selected_pic;
                    $isReplacementPic = $request->is_replacement_pic == '1';
                    $replacementPicName = $request->replacement_pic_name;

                    foreach ($request->machine_assignments as $index => $machineData) {
                        $machineId = $machineData['machine_id'] ?? null;
                        $machinePic = $machineData['pic'] ?? null;

                        // PERBAIKAN: FILTER yang lebih ketat untuk mencegah double insert
                        $shouldProcess = false;

                        if ($isReplacementPic) {
                            // Jika replacement PIC, hanya proses jika ada input qty yang > 0
                            $processedQtyDz = (float) ($machineData['actual_qty_knitting_dz'] ?? 0);
                            $processedQtyPcs = (float) ($machineData['actual_qty_knitting_pcs'] ?? 0);

                            $shouldProcess = ($processedQtyDz > 0 || $processedQtyPcs > 0);
                        } else {
                            // Jika bukan replacement, hanya proses PIC yang dipilih DAN ada input
                            $processedQtyDz = (float) ($machineData['actual_qty_knitting_dz'] ?? 0);
                            $processedQtyPcs = (float) ($machineData['actual_qty_knitting_pcs'] ?? 0);

                            $shouldProcess = ($machinePic === $selectedPic) && ($processedQtyDz > 0 || $processedQtyPcs > 0);
                        }

                        // SKIP jika tidak perlu diproses
                        if (!$shouldProcess) {
                            continue;
                        }

                        $processedQtyDz = (float) ($machineData['actual_qty_knitting_dz'] ?? 0);
                        $processedQtyPcs = (float) ($machineData['actual_qty_knitting_pcs'] ?? 0);
                        $bsAQty = (float) ($machineData['bs_a_qty'] ?? 0);
                        $bsCQty = (float) ($machineData['bs_c_qty'] ?? 0);
                        $majunGram = (float) ($machineData['majun_gram'] ?? 0);
                        $ukuran = $machineData['ukuran'] ?? '';
                        $warnaInput = $machineData['warna_input'] ?? '';
                        $planId = $machineData['plan_id'] ?? '';

                        // Accumulate totals
                        $totalProcessedDz += $processedQtyDz;
                        $totalProcessedPcs += $processedQtyPcs;
                        $totalBsA += $bsAQty;
                        $totalBsC += $bsCQty;
                        $totalMajun += $majunGram;

                        // PERBAIKAN 2: Validasi ganda untuk memastikan machineId valid dan ada qty
                        if ($machineId && ($processedQtyDz > 0 || $processedQtyPcs > 0)) {
                            // PERBAIKAN 3: Cek apakah original assignment ada
                            $originalAssignment = PlanMachineAssignment::find($machineId);

                            if (!$originalAssignment) {
                                Log::warning("Machine assignment not found: {$machineId}");
                                continue;
                            }

                            // Create new record untuk history (TIDAK MENGUBAH LOGIC INI)
                            $newAssignment = new PlanMachineAssignment();
                            $newAssignment->work_id = $originalAssignment->work_id;
                            $newAssignment->machine_id = $originalAssignment->machine_id;
                            $newAssignment->pic = $isReplacementPic ? $replacementPicName : $machinePic;

                            // Set data input baru
                            $newAssignment->actual_qty_knitting_dz = $processedQtyDz;
                            $newAssignment->actual_qty_knitting_pcs = $processedQtyPcs;
                            $newAssignment->ukuran = $ukuran;
                            $newAssignment->warna_input = $warnaInput;
                            $newAssignment->plan_id = $planId;
                            $newAssignment->bs_a_qty_knitting = $bsAQty;
                            $newAssignment->bs_c_qty_knitting = $bsCQty;
                            $newAssignment->majun_gram_knitting = $majunGram;
                            $newAssignment->last_processed_at = $now;
                            $newAssignment->notes = $request->notes;
                            $newAssignment->pic_order = $request->shift;
                            $newAssignment->is_summary = 1;
                            $newAssignment->process_end = $processEndTime;
                            $newAssignment->input_date = $now->toDateString();
                            $newAssignment->created_by = auth()->id();

                            $newAssignment->save();

                            // Update original assignment untuk summary total
                            $originalAssignment->actual_qty_knitting_dz = ($originalAssignment->actual_qty_knitting_dz ?? 0) + $processedQtyDz;
                            $originalAssignment->actual_qty_knitting_pcs = ($originalAssignment->actual_qty_knitting_pcs ?? 0) + $processedQtyPcs;
                            $originalAssignment->bs_a_qty_knitting = ($originalAssignment->bs_a_qty_knitting ?? 0) + $bsAQty;
                            $originalAssignment->bs_c_qty_knitting = ($originalAssignment->bs_c_qty_knitting ?? 0) + $bsCQty;
                            $originalAssignment->majun_gram_knitting = ($originalAssignment->majun_gram_knitting ?? 0) + $majunGram;
                            $originalAssignment->last_processed_at = $now;
                            $originalAssignment->save();
                        }
                    }
                }

                // Check remaining quantity (berdasarkan Dz atau bisa disesuaikan)
                // $remainingQty = $workOrder->total_qty_plan - ($workOrder->actual_qty_knitting_dz ?? 0);
                // if ($remainingQty < $totalProcessedDz && $remainingQty > 0) {
                //     return redirect()->back()->with('error', "Cannot process more than remaining quantity ($remainingQty Dz)");
                // }
            } else {
                // For other stages, check if previous stage has processed enough
                $previousStage = $this->getPreviousStage($process);
                $previousStageField = "actual_qty_$previousStage";
                $currentStageField = "actual_qty_$process";

                $processedInPrevious = $workOrder->$previousStageField ?? 0;
                $processedInCurrent = $workOrder->$currentStageField ?? 0;
                $remainingQty = $processedInPrevious - $processedInCurrent;

                $requestedQty = $request->processed_qty ?? 0;
                if ($remainingQty < $requestedQty) {
                    return redirect()->back()->with('error', "Cannot process more than received from previous stage ($remainingQty)");
                }

                // Update machine assignments for other processes
                $machineAssignments = PlanMachineAssignment::where('work_id', $id)->get();
                if ($machineAssignments->count() > 0) {
                    foreach ($machineAssignments as $assignment) {
                        $assignment->{"actual_qty_$process"} = ($assignment->{"actual_qty_$process"} ?? 0) + $requestedQty / $machineAssignments->count();

                        if ($process == 'qc') {
                            $assignment->bs_a_qty_qc = ($assignment->bs_a_qty_qc ?? 0) + ($request->bs_a_qty ?? 0) / $machineAssignments->count();
                            $assignment->bs_c_qty_qc = ($assignment->bs_c_qty_qc ?? 0) + ($request->bs_c_qty ?? 0) / $machineAssignments->count();
                            $assignment->majun_gram_qc = ($assignment->majun_gram_qc ?? 0) + ($request->majun_gram ?? 0) / $machineAssignments->count();
                        }

                        $assignment->last_processed_at = $now;
                        $assignment->save();
                    }
                }
            }

            // Update the work order dengan field baru
            if ($process == 'knitting') {
                $workOrder->actual_qty_knitting_dz = ($workOrder->actual_qty_knitting_dz ?? 0) + $totalProcessedDz;
                $workOrder->actual_qty_knitting_pcs = ($workOrder->actual_qty_knitting_pcs ?? 0) + $totalProcessedPcs;

                // Update BS and majun fields
                $workOrder->bs_a_qty = ($workOrder->bs_a_qty ?? 0) + $totalBsA;
                $workOrder->bs_c_qty = ($workOrder->bs_c_qty ?? 0) + $totalBsC;
                $workOrder->majun_gram = ($workOrder->majun_gram ?? 0) + $totalMajun;

                // Update legacy field jika masih digunakan (bisa dihitung dari Dz)
                $workOrder->actual_qty_knitting = ($workOrder->actual_qty_knitting ?? 0) + $totalProcessedDz;
            } else {
                // Untuk stage lain, tetap menggunakan processed_qty
                $currentStageField = "actual_qty_$process";
                $workOrder->$currentStageField = ($workOrder->$currentStageField ?? 0) + ($request->processed_qty ?? 0);

                if ($process == 'qc') {
                    $workOrder->bs_a_qty_qc = ($workOrder->bs_a_qty_qc ?? 0) + ($request->bs_a_qty ?? 0);
                    $workOrder->bs_c_qty_qc = ($workOrder->bs_c_qty_qc ?? 0) + ($request->bs_c_qty ?? 0);
                    $workOrder->majun_gram_qc = ($workOrder->majun_gram_qc ?? 0) + ($request->majun_gram ?? 0);
                }
            }

            // Update operator and notes
            $workOrder->notes = $request->notes;

            // Update status logic untuk partial processing
            $nextStage = $this->getNextStage($process);

            if ($process == 'knitting') {
                // Cek berdasarkan Dz processing
                if ($workOrder->actual_qty_knitting_dz >= $workOrder->total_qty_plan) {
                    $workOrder->status = $nextStage ?? 'completed';
                } else {
                    $workOrder->status = 'knitting'; // Tetap di knitting
                    $this->createQcReadyStatus($workOrder, $totalProcessedDz);
                }
            } else {
                if ($workOrder->status != $nextStage) {
                    $workOrder->status = $nextStage ?? $process;
                }
            }

            // If fully processed at the final stage (packing), mark as completed
            if ($process == 'packing' && $workOrder->actual_qty_packing >= $workOrder->actual_qty_lipatan) {
                $workOrder->status = 'completed';
            }

            $workOrder->save();

            // Update workorder detail untuk traceability
            $workOrderDetail = WorkOrderDetail::where('work_order_id', $id)->first();
            if ($workOrderDetail) {
                if ($process == 'knitting') {
                    $workOrderDetail->qty_knitting_dz = ($workOrderDetail->qty_knitting_dz ?? 0) + $totalProcessedDz;
                    $workOrderDetail->qty_knitting_pcs = ($workOrderDetail->qty_knitting_pcs ?? 0) + $totalProcessedPcs;
                    $workOrderDetail->qty_knitting = ($workOrderDetail->qty_knitting ?? 0) + $totalProcessedDz; // Legacy field

                    $workOrderDetail->bs_a_qty = ($workOrderDetail->bs_a_qty ?? 0) + $totalBsA;
                    $workOrderDetail->bs_c_qty = ($workOrderDetail->bs_c_qty ?? 0) + $totalBsC;
                    $workOrderDetail->majun_gram = ($workOrderDetail->majun_gram ?? 0) + $totalMajun;
                } else {
                    $workOrderDetail->{"qty_$process"} = ($workOrderDetail->{"qty_$process"} ?? 0) + ($request->processed_qty ?? 0);

                    if ($process == 'qc') {
                        $workOrderDetail->bs_a_qty_qc = ($workOrderDetail->bs_a_qty_qc ?? 0) + ($request->bs_a_qty ?? 0);
                        $workOrderDetail->bs_c_qty_qc = ($workOrderDetail->bs_c_qty_qc ?? 0) + ($request->bs_c_qty ?? 0);
                        $workOrderDetail->majun_gram_qc = ($workOrderDetail->majun_gram_qc ?? 0) + ($request->majun_gram ?? 0);
                    }
                }

                $workOrderDetail->status = $workOrder->status;
                $workOrderDetail->save();
            }

            // Add process history record dengan field baru
            $historyData = [
                'processed_qty' => $process == 'knitting' ? $totalProcessedDz : ($request->processed_qty ?? 0),
                'processed_qty_dz' => $process == 'knitting' ? $totalProcessedDz : null,
                'processed_qty_pcs' => $process == 'knitting' ? $totalProcessedPcs : null,
                'bs_a_qty' => $process == 'knitting' ? $totalBsA : ($request->bs_a_qty ?? 0),
                'bs_c_qty' => $process == 'knitting' ? $totalBsC : ($request->bs_c_qty ?? 0),
                'majun_gram' => $process == 'knitting' ? $totalMajun : ($request->majun_gram ?? 0),
                'notes' => $request->notes
            ];

            $historyId = $this->createProcessHistory($workOrder->id, $process, (object) $historyData);

            // Record process time
            $this->recordProcessTime($workOrder->id, $process, $processStartTime, $processEndTime, $request->shift ?? 1);

            DB::commit();

            // Success message
            if ($process == 'knitting') {
                $remaining = $workOrder->total_qty_plan - $workOrder->actual_qty_knitting_dz;
                if ($remaining > 0) {
                    return redirect()->route('workorders.process', ['process' => $process])
                        ->with('success', "Berhasil memproses {$totalProcessedDz} Dz ({$totalProcessedPcs} Pcs). Tersisa {$remaining} Dz untuk diproses di knitting. {$totalProcessedDz} Dz siap untuk QC.");
                } else {
                    return redirect()->route('workorders.process', ['process' => $process])
                        ->with('success', "Work order knitting selesai. Pindah ke tahap $nextStage.");
                }
            } else {
                return redirect()->route('workorders.process', ['process' => $process])
                    ->with('success', "Work order berhasil diproses. Pindah ke tahap $nextStage.");
            }
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error processing work order: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error processing work order: ' . $e->getMessage())
                ->withInput();
        }
    }

    private function createQcReadyStatus($workOrder, $processedQty)
    {
        // Cek apakah sudah ada record di tabel untuk tracking QC ready
        // Atau bisa menggunakan field existing untuk tracking

        // Opsi 1: Update field existing
        $workOrder->actual_qty_qc = 0; // Reset QC counter jika perlu

        // Opsi 2: Atau bisa membuat sistem tracking terpisah jika diperlukan
        // Implementasi sesuai kebutuhan bisnis
    }

    // Create process history record - Updated to return the ID of the created record
    private function createProcessHistory($workOrderId, $process, $requestData)
    {
        // Ambil PIC dari request
        $selectedPic = request()->selected_pic;
        $isReplacementPic = request()->is_replacement_pic == '1';
        $replacementPicName = request()->replacement_pic_name;

        // Tentukan PIC yang akan disimpan
        $picToSave = $isReplacementPic ? $replacementPicName : $selectedPic;

        $history = WorkOrderProcessHistory::create([
            'work_order_id' => $workOrderId,
            'process' => $process,
            'pic' => $picToSave, // TAMBAHAN BARU
            'processed_qty' => $requestData->processed_qty ?? 0,
            'processed_qty_dz' => $requestData->processed_qty_dz ?? null,
            'processed_qty_pcs' => $requestData->processed_qty_pcs ?? null,
            'bs_a_qty' => $requestData->bs_a_qty ?? 0,
            'bs_b_qty' => 0,
            'bs_c_qty' => $requestData->bs_c_qty ?? 0,
            'majun_gram' => $requestData->majun_gram ?? 0,
            'notes' => $requestData->notes,
            'processed_by' => auth()->id(),
            'processed_at' => now()
        ]);

        return $history->id;
    }

    /**
     * Update inventory stock current table
     * 
     * @param WorkOrder $workOrder
     * @param float $totalProcessedDz
     * @param float $totalProcessedPcs
     * @param float $totalBsA
     * @param float $totalBsC
     * @param float $totalMajun
     * @return void
     */
    private function updateInventoryStockCurrent($workOrder, $totalProcessedDz, $totalProcessedPcs, $totalBsA, $totalBsC, $totalMajun)
    {
        // Get product information from work order details
        $workOrderDetails = $workOrder->workOrderDetails;

        foreach ($workOrderDetails as $detail) {
            // Get product information
            $product = DB::table('m_product')->where('id', $detail->id_product)->first();

            if (!$product) {
                Log::warning("Product not found for id: {$detail->id_product}");
                continue;
            }

            // Check if inventory record exists for warehouse 3
            $inventoryStock = DB::table('t_inventory_stock_current')
                ->where('id_warehouse', 3)
                ->where('product_name', $product->name)
                ->first();

            if ($inventoryStock) {
                // Update existing record
                DB::table('t_inventory_stock_current')
                    ->where('id', $inventoryStock->id_stock)
                    ->update([
                        'saldo_awal_dz' => $inventoryStock->saldo_awal_dz + $totalProcessedDz,
                        'saldo_awal_psg' => $inventoryStock->saldo_awal_psg + $totalProcessedPcs,
                        'masuk_dz' => $inventoryStock->masuk_dz + $totalProcessedDz,
                        'masuk_psg' => $inventoryStock->masuk_psg + $totalProcessedPcs,
                        'current_quantity_pack' => $inventoryStock->current_quantity_pack + ($totalProcessedDz / 12), // Assuming 1 pack = 12 dz
                        'current_quantity_pcs' => $inventoryStock->current_quantity_pcs + $totalProcessedPcs,
                        'bs_a_qty' => ($inventoryStock->bs_a_qty ?? 0) + $totalBsA,
                        'bs_c_qty' => ($inventoryStock->bs_c_qty ?? 0) + $totalBsC,
                        'majun_gram' => ($inventoryStock->majun_gram ?? 0) + $totalMajun,
                        'saldo_akhir_dz' => ($inventoryStock->saldo_awal_dz + $totalProcessedDz),
                        'saldo_akhir_psg' => ($inventoryStock->saldo_awal_psg + $totalProcessedPcs),
                        'bs_dz' => ($inventoryStock->bs_dz ?? 0) + ($totalBsA + $totalBsC) / 12, // Convert pcs to dz
                        'bs_psg' => ($inventoryStock->bs_psg ?? 0) + ($totalBsA + $totalBsC),
                        'sisa_bagus_dz' => ($inventoryStock->saldo_awal_dz + $totalProcessedDz) - (($inventoryStock->bs_dz ?? 0) + ($totalBsA + $totalBsC) / 12),
                        'sisa_bagus_psg' => ($inventoryStock->saldo_awal_psg + $totalProcessedPcs) - (($inventoryStock->bs_psg ?? 0) + ($totalBsA + $totalBsC)),
                        'wip_status' => 'WIP',
                        'status' => 'knitting_processed',
                        'updated_by' => auth()->id(),
                        'updated_at' => now()
                    ]);

                Log::info("Updated inventory stock for product: {$product->name} in warehouse 3");
            } else {
                // Insert new record
                DB::table('t_inventory_stock_current')->insert([
                    'id_warehouse' => 3,
                    'id_product' => $product->id,
                    'barcode' => $product->barcode,
                    'product_name' => $product->name,
                    'saldo_awal_dz' => $totalProcessedDz,
                    'saldo_awal_psg' => $totalProcessedPcs,
                    'masuk_dz' => $totalProcessedDz,
                    'masuk_psg' => $totalProcessedPcs,
                    'proses_bagus_dz' => $totalProcessedDz - (($totalBsA + $totalBsC) / 12),
                    'proses_bagus_psg' => $totalProcessedPcs - ($totalBsA + $totalBsC),
                    'current_quantity_pack' => $totalProcessedDz / 12, // Assuming 1 pack = 12 dz
                    'current_quantity_pcs' => $totalProcessedPcs,
                    'saldo_akhir_dz' => $totalProcessedDz,
                    'saldo_akhir_psg' => $totalProcessedPcs,
                    'bs_a_qty' => $totalBsA,
                    'bs_c_qty' => $totalBsC,
                    'majun_gram' => $totalMajun,
                    'bs_dz' => ($totalBsA + $totalBsC) / 12, // Convert pcs to dz
                    'bs_psg' => $totalBsA + $totalBsC,
                    'sisa_bagus_dz' => $totalProcessedDz - (($totalBsA + $totalBsC) / 12),
                    'sisa_bagus_psg' => $totalProcessedPcs - ($totalBsA + $totalBsC),
                    'wip_status' => 'WIP',
                    'status' => 'knitting_processed',
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);

                Log::info("Inserted new inventory stock for product: {$product->name} in warehouse 3");
            }
        }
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

    /**
     * Check material availability for knitting process
     */
    public function checkKnittingAvailability(Request $request)
    {
        try {
            // Get work orders yang memiliki material baru dari dyeing
            $newAvailableWorkOrders = WorkOrder::whereHas('dyeingOutputs', function ($query) {
                $query->where('created_at', '>=', now()->subMinutes(5)) // Material baru dalam 5 menit terakhir
                    ->where('status', 'completed');
            })
                ->where('status', '!=', 'completed')
                ->count();

            // Check for work orders yang statusnya berubah
            $updatedWorkOrders = WorkOrder::where('updated_at', '>=', now()->subMinutes(2))
                ->whereIn('status', ['in_progress', 'partially_completed'])
                ->count();

            return response()->json([
                'newMaterialAvailable' => $newAvailableWorkOrders > 0,
                'count' => $newAvailableWorkOrders,
                'updated_count' => $updatedWorkOrders,
                'timestamp' => now()->toISOString()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error checking availability: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update knitting progress for specific work order
     */
    public function updateKnittingProgress(Request $request, $id)
    {
        $request->validate([
            'processed_qty' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:500'
        ]);

        DB::beginTransaction();

        try {
            $workOrder = WorkOrder::findOrFail($id);

            // Validate processed qty tidak melebihi available qty
            $availableQty = $this->getAvailableQtyForStage($workOrder, 'knitting');

            if ($request->processed_qty > $availableQty) {
                return response()->json([
                    'success' => false,
                    'message' => "Cannot process more than available quantity ({$availableQty})"
                ], 400);
            }

            // Update knitting progress
            $knittingProgress = WorkOrderKnittingProgress::updateOrCreate(
                ['work_order_id' => $id],
                [
                    'processed_qty' => $request->processed_qty,
                    'notes' => $request->notes,
                    'updated_by' => auth()->id(),
                    'updated_at' => now()
                ]
            );

            // Update work order status
            $this->updateWorkOrderStatus($workOrder);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Knitting progress updated successfully',
                'data' => $knittingProgress
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error updating progress: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Batch process multiple work orders
     */
    public function batchProcessKnitting(Request $request)
    {
        $request->validate([
            'work_order_ids' => 'required|array',
            'work_order_ids.*' => 'exists:work_orders,id',
            'action' => 'required|in:start_process,complete_process,transfer'
        ]);

        DB::beginTransaction();

        try {
            $processedCount = 0;
            $errors = [];

            foreach ($request->work_order_ids as $workOrderId) {
                try {
                    $workOrder = WorkOrder::findOrFail($workOrderId);

                    switch ($request->action) {
                        case 'start_process':
                            $workOrder->update(['status' => 'in_progress']);
                            break;
                        case 'complete_process':
                            $this->completeKnittingProcess($workOrder);
                            break;
                        case 'transfer':
                            $this->transferToNextStage($workOrder, 'knitting');
                            break;
                    }

                    $processedCount++;
                } catch (\Exception $e) {
                    $errors[] = "Work Order {$workOrder->work_order_code}: " . $e->getMessage();
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'processed_count' => $processedCount,
                'total_count' => count($request->work_order_ids),
                'errors' => $errors
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Batch process failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper method to complete knitting process
     */
    private function completeKnittingProcess($workOrder)
    {
        $availableQty = $this->getAvailableQtyForStage($workOrder, 'knitting');

        WorkOrderKnittingProgress::updateOrCreate(
            ['work_order_id' => $workOrder->id],
            [
                'processed_qty' => $availableQty,
                'status' => 'completed',
                'completed_at' => now(),
                'updated_by' => auth()->id()
            ]
        );

        $this->updateWorkOrderStatus($workOrder);
    }

    /**
     * Helper method to transfer to next stage
     */
    private function transferToNextStage($workOrder, $currentStage)
    {
        $processedQty = $this->getProcessedQtyForStage($workOrder, $currentStage);

        if ($processedQty > 0) {
            WorkOrderTransferHistory::create([
                'work_order_id' => $workOrder->id,
                'from_stage' => $currentStage,
                'to_stage' => $this->getNextStage($currentStage),
                'qty' => $processedQty,
                'transferred_by' => auth()->id(),
                'transferred_at' => now()
            ]);

            $this->updateWorkOrderStatus($workOrder);
        }
    }

    /**
     * Helper method to get processed qty for specific stage
     */
    private function getProcessedQtyForStage($workOrder, $stage)
    {
        switch ($stage) {
            case 'knitting':
                return $workOrder->knittingProgress->processed_qty ?? 0;
            default:
                return 0;
        }
    }

    /**
     * Helper method to get next stage
     */
    private function getNextStage($currentStage)
    {
        $stageFlow = [
            'dyeing' => 'knitting',
            'knitting' => 'complete knitting',
            'complete knitting' => 'packing'
        ];

        return $stageFlow[$currentStage] ?? null;
    }

    // Existing methods...
    public function getAvailableQty($id, $stage)
    {
        $workOrder = WorkOrder::findOrFail($id);
        $availableQty = $this->getAvailableQtyForStage($workOrder, $stage);

        return response()->json([
            'available_qty' => $availableQty,
            'work_order_code' => $workOrder->work_order_code,
            'stage' => $stage
        ]);
    }

    public function partialTransfer(Request $request, $id)
    {
        $request->validate([
            'from_stage' => 'required|string',
            'to_stage' => 'required|string',
            'transfer_qty' => 'required|numeric|min:1'
        ]);

        $workOrder = WorkOrder::findOrFail($id);
        $fromStage = $request->from_stage;
        $toStage = $request->to_stage;
        $transferQty = $request->transfer_qty;

        // Validate available qty
        $availableQty = $this->getAvailableQtyForStage($workOrder, $fromStage);

        if ($transferQty > $availableQty) {
            return response()->json([
                'success' => false,
                'message' => "Cannot transfer more than available quantity ({$availableQty})"
            ], 400);
        }

        DB::beginTransaction();

        try {
            // Create transfer history
            WorkOrderTransferHistory::create([
                'work_order_id' => $id,
                'from_stage' => $fromStage,
                'to_stage' => $toStage,
                'qty' => $transferQty,
                'transferred_by' => auth()->id(),
                'transferred_at' => now()
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Successfully transferred {$transferQty} units from {$fromStage} to {$toStage}"
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error during transfer: ' . $e->getMessage()
            ], 500);
        }
    }

    // ================================ REPORT KNITTING PROSES ============================================================================

    // public function printKnittingReportByPIC(Request $request)
    // {
    //     $startDate = $request->input('start_date');
    //     $endDate = $request->input('end_date');
    //     $pic = $request->input('pic');

    //     if (!$startDate || !$endDate || !$pic) {
    //         return redirect()->back()->with('error', 'Parameter tanggal dan PIC wajib diisi');
    //     }

    //     if ($pic === 'all') {
    //         // Get all PICs that have data in the given date range
    //         $activePics = DB::table('t_manufacture_work_order_process_history as history')
    //             ->join('t_manufacture_work_orders as wo', 'history.work_order_id', '=', 'wo.id')
    //             ->join('t_manufacture_machine_assignments as machine', 'wo.id', '=', 'machine.work_id')
    //             ->where('history.process', 'knitting')
    //             ->whereBetween(DB::raw('DATE(history.processed_at)'), [$startDate, $endDate])
    //             ->whereNotNull('machine.pic')
    //             ->where('machine.pic', '!=', '')
    //             ->distinct()
    //             ->pluck('machine.pic')
    //             ->sort()
    //             ->values();

    //         if ($activePics->isEmpty()) {
    //             return redirect()->back()->with('error', 'Tidak ada data PIC untuk periode yang dipilih');
    //         }

    //         // Generate reports for all PICs
    //         $allReports = [];
    //         foreach ($activePics as $currentPic) {
    //             $reportData = $this->getReportDataForPic($currentPic, $startDate, $endDate);
    //             if ($reportData['groupedData']->count() > 0) {
    //                 $allReports[] = [
    //                     'pic' => $currentPic,
    //                     'groupedData' => $reportData['groupedData'],
    //                     'totals' => $reportData['totals']
    //                 ];
    //             }
    //         }

    //         return view('workorders::reports.knitting-print-report-all', compact(
    //             'allReports',
    //             'startDate',
    //             'endDate',
    //             'activePics'
    //         ));
    //     } else {
    //         // Single PIC report (existing logic)
    //         $reportData = $this->getReportDataForPic($pic, $startDate, $endDate);

    //         if ($reportData['groupedData']->count() == 0) {
    //             return redirect()->back()->with('error', 'Tidak ada data untuk PIC dan periode yang dipilih');
    //         }

    //         return view('workorders::reports.knitting-print-report', [
    //             'groupedData' => $reportData['groupedData'],
    //             'pic' => $pic,
    //             'startDate' => $startDate,
    //             'endDate' => $endDate,
    //             'totals' => $reportData['totals']
    //         ]);
    //     }
    // }

    // private function getReportDataForPic($pic, $startDate, $endDate)
    // {
    //     // Query data berdasarkan PIC dan tanggal
    //     $reportData = DB::table('t_manufacture_work_order_process_history as history')
    //         ->join('t_manufacture_work_orders as wo', 'history.work_order_id', '=', 'wo.id')
    //         ->join('t_manufacture_production_plans as plan', 'wo.production_plan_id', '=', 'plan.id')
    //         ->join('t_manufacture_machine_assignments as machine', 'wo.id', '=', 'machine.work_id')
    //         ->leftJoin('t_manufacture_work_order_details as detail', 'wo.id', '=', 'detail.work_order_id')
    //         ->leftJoin('m_mc as mc', 'machine.machine_id', '=', 'mc.id')
    //         ->where('history.process', 'knitting')
    //         ->where('machine.pic', $pic)
    //         ->whereBetween(DB::raw('DATE(history.processed_at)'), [$startDate, $endDate])
    //         ->select([
    //             'history.processed_at',
    //             'wo.work_order_code',
    //             'plan.code as spk_code',
    //             'detail.product_name',
    //             'detail.color',
    //             'mc.name as nama_mesin',
    //             'machine.pic',
    //             'machine.actual_qty_knitting_dz',
    //             'machine.actual_qty_knitting_pcs',
    //             'machine.bs_a_qty_knitting',
    //             'machine.bs_c_qty_knitting',
    //             'machine.majun_gram_knitting',
    //             'machine.warna_input',
    //             'machine.ukuran',
    //             'history.processed_qty',
    //             'history.bs_a_qty',
    //             'history.bs_b_qty',
    //             'history.bs_c_qty',
    //             'history.majun_gram',
    //             'history.notes',
    //             'wo.total_qty_plan',
    //             DB::raw('DATE(history.processed_at) as tanggal'),
    //             DB::raw('(history.bs_a_qty + history.bs_b_qty + history.bs_c_qty) as total_bs')
    //         ])
    //         ->orderBy('history.processed_at')
    //         ->get();

    //     // Group by date untuk memudahkan tampilan
    //     $groupedData = $reportData->groupBy('tanggal');

    //     // Calculate totals
    //     $totals = [
    //         'qty_produksi' => $reportData->sum('processed_qty'),
    //         'bs_a' => $reportData->sum('bs_a_qty'),
    //         'bs_b' => $reportData->sum('bs_b_qty'),
    //         'bs_c' => $reportData->sum('bs_c_qty'),
    //         'total_bs' => $reportData->sum('total_bs'),
    //         'majun' => $reportData->sum('majun_gram')
    //     ];

    //     return [
    //         'groupedData' => $groupedData,
    //         'totals' => $totals
    //     ];
    // }

    public function printKnittingReportByPIC(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $pic = $request->input('pic');

        if (!$startDate || !$endDate || !$pic) {
            return redirect()->back()->with('error', 'Parameter tanggal dan PIC wajib diisi');
        }

        if ($pic === 'all') {
            // Get all PICs that have data in the given date range
            $activePics = DB::table('t_manufacture_machine_assignments as machine')
                ->whereNotNull('machine.pic')
                ->where('machine.pic', '!=', '')
                ->whereNotNull('machine.last_processed_at')
                ->whereBetween(DB::raw('DATE(machine.last_processed_at)'), [$startDate, $endDate])
                ->distinct()
                ->pluck('machine.pic')
                ->sort()
                ->values();

            if ($activePics->isEmpty()) {
                return redirect()->back()->with('error', 'Tidak ada data PIC untuk periode yang dipilih');
            }

            // Generate reports for all PICs
            $allReports = [];
            foreach ($activePics as $currentPic) {
                $reportData = $this->getReportDataForPic($currentPic, $startDate, $endDate);
                if ($reportData['groupedData']->count() > 0) {
                    $allReports[] = [
                        'pic' => $currentPic,
                        'groupedData' => $reportData['groupedData'],
                        'totals' => $reportData['totals']
                    ];
                }
            }

            return view('workorders::reports.knitting-print-report-all', compact(
                'allReports',
                'startDate',
                'endDate',
                'activePics'
            ));
        } else {
            // Single PIC report
            $reportData = $this->getReportDataForPic($pic, $startDate, $endDate);

            if ($reportData['groupedData']->count() == 0) {
                return redirect()->back()->with('error', 'Tidak ada data untuk PIC dan periode yang dipilih');
            }

            return view('workorders::reports.knitting-print-report', [
                'groupedData' => $reportData['groupedData'],
                'pic' => $pic,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'totals' => $reportData['totals']
            ]);
        }
    }

    private function getReportDataForPic($pic, $startDate, $endDate)
    {
        // PENDEKATAN BARU: Query langsung dari machine assignments untuk menghindari duplikasi
        $reportData = DB::table('t_manufacture_machine_assignments as machine')
            ->join('t_manufacture_work_orders as wo', 'machine.work_id', '=', 'wo.id')
            ->join('t_manufacture_production_plans as plan', 'wo.production_plan_id', '=', 'plan.id')
            ->leftJoin('t_manufacture_work_order_details as detail', 'wo.id', '=', 'detail.work_order_id')
            ->leftJoin('m_mc as mc', 'machine.machine_id', '=', 'mc.id')
            ->where('machine.pic', $pic)
            ->whereNotNull('machine.last_processed_at')
            ->whereBetween(DB::raw('DATE(machine.last_processed_at)'), [$startDate, $endDate])
            ->where(function ($query) {
                // Hanya ambil data yang ada input (minimal salah satu field ada nilai > 0)
                $query->where('machine.actual_qty_knitting_dz', '>', 0)
                    ->orWhere('machine.actual_qty_knitting_pcs', '>', 0);
            })
            ->select([
                'machine.last_processed_at as processed_at',
                'wo.work_order_code',
                'plan.code as spk_code',
                'detail.product_name',
                'detail.color',
                'mc.name as machine_name',
                'machine.pic',
                'machine.actual_qty_knitting_dz',
                'machine.actual_qty_knitting_pcs',
                'machine.bs_a_qty_knitting',
                'machine.bs_c_qty_knitting',
                'machine.majun_gram_knitting',
                'machine.warna_input',
                'machine.ukuran',
                'machine.target',
                'machine.notes',
                'wo.total_qty_plan',
                DB::raw('DATE(machine.last_processed_at) as tanggal'),
                DB::raw('(machine.bs_a_qty_knitting + machine.bs_c_qty_knitting) as total_bs')
            ])
            ->orderBy('machine.last_processed_at')
            ->get();

        // Group by date untuk memudahkan tampilan
        $groupedData = $reportData->groupBy('tanggal');

        // Calculate totals berdasarkan data yang sudah unique
        $totals = [
            'qty_produksi_dz' => $reportData->sum('actual_qty_knitting_dz'),
            'qty_produksi_pcs' => $reportData->sum('actual_qty_knitting_pcs'),
            'bs_a' => $reportData->sum('bs_a_qty_knitting'),
            'bs_c' => $reportData->sum('bs_c_qty_knitting'),
            'total_bs' => $reportData->sum('total_bs'),
            'majun' => $reportData->sum('majun_gram_knitting')
        ];

        return [
            'groupedData' => $groupedData,
            'totals' => $totals
        ];
    }

    public function knittingPrintForm()
    {
        // Ambil daftar PIC yang tersedia
        $picList = DB::table('t_manufacture_machine_assignments')
            ->whereNotNull('pic')
            ->where('pic', '!=', '')
            ->distinct()
            ->pluck('pic')
            ->sort()
            ->values();

        return view('workorders::reports.knitting-print-form', compact('picList'));
    }

    /**
     * Show knitting production report
     */
    public function knittingReport(Request $request)
    {
        return view('workorders::reports.knitting');
    }

    /**
     * Get knitting report data
     */
    public function knittingReportData(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Query untuk mendapatkan data report
        $query = DB::table('t_manufacture_work_process_time as pt')
            ->join('t_manufacture_work_orders as wo', 'pt.id_work_order', '=', 'wo.id')
            ->join('t_manufacture_production_plans as pp', 'wo.production_plan_id', '=', 'pp.id')
            ->join('t_manufacture_work_order_details as wod', 'wo.id', '=', 'wod.work_order_id')
            ->leftJoin('t_manufacture_machine_assignments as ma', function ($join) {
                $join->on('wo.id', '=', 'ma.work_id');
            })
            ->leftJoin('m_mc as m', 'ma.machine_id', '=', 'm.id')
            ->leftJoin('t_manufacture_work_order_process_history as ph', function ($join) {
                $join->on('wo.id', '=', 'ph.work_order_id')
                    ->where('ph.process', '=', 'knitting');
            })
            ->select([
                'pt.name_process_start',
                'pt.name_process_end',
                'pt.duration',
                'pt.shift',
                'wo.work_order_code',
                'pp.code as spk_code',
                'wod.product_name',
                'wod.color',
                'wod.qty_plan',
                'ph.processed_qty',
                'ph.bs_a_qty',
                'ph.bs_b_qty',
                'ph.bs_c_qty',
                'ph.majun_gram',
                'ma.pic',
                'm.name as machine_name',
                'ph.notes',
                DB::raw('DATE(pt.name_process_start) as process_date'),
                DB::raw('TIME(pt.name_process_start) as start_time'),
                DB::raw('TIME(pt.name_process_end) as end_time')
            ])
            ->whereDate('pt.name_process_start', '>=', $startDate)
            ->whereDate('pt.name_process_start', '<=', $endDate)
            ->where('pt.id_bom_process', 1) // Assuming 1 is knitting process ID
            ->orderBy('pt.name_process_start', 'desc');

        if ($request->ajax()) {
            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('process_date', function ($row) {
                    return \Carbon\Carbon::parse($row->process_date)->format('d/m/Y');
                })
                ->editColumn('start_time', function ($row) {
                    return \Carbon\Carbon::parse($row->start_time)->format('H:i');
                })
                ->editColumn('end_time', function ($row) {
                    return \Carbon\Carbon::parse($row->end_time)->format('H:i');
                })
                ->editColumn('duration', function ($row) {
                    return $row->duration;
                })
                ->editColumn('processed_qty', function ($row) {
                    return number_format($row->processed_qty, 0);
                })
                ->editColumn('bs_a_qty', function ($row) {
                    return number_format($row->bs_a_qty ?? 0, 2);
                })
                ->editColumn('bs_b_qty', function ($row) {
                    return number_format($row->bs_b_qty ?? 0, 2);
                })
                ->editColumn('bs_c_qty', function ($row) {
                    return number_format($row->bs_c_qty ?? 0, 2);
                })
                ->editColumn('majun_gram', function ($row) {
                    return number_format($row->majun_gram ?? 0, 2);
                })
                ->addColumn('total_bs', function ($row) {
                    $total = ($row->bs_a_qty ?? 0) + ($row->bs_b_qty ?? 0) + ($row->bs_c_qty ?? 0);
                    return number_format($total, 2);
                })
                ->make(true);
        }

        return $query->get();
    }

    /**
     * Export knitting report to Excel
     */
    public function exportKnittingReport(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $data = $this->knittingReportData($request);

        return Excel::download(
            new KnittingReportExport($data, $startDate, $endDate),
            'laporan-knitting-' . date('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Get summary data for dashboard
     */
    public function knittingReportSummary(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $summary = DB::table('t_manufacture_work_process_time as pt')
            ->join('t_manufacture_work_orders as wo', 'pt.id_work_order', '=', 'wo.id')
            ->join('t_manufacture_work_order_process_history as ph', function ($join) {
                $join->on('wo.id', '=', 'ph.work_order_id')
                    ->where('ph.process', '=', 'knitting');
            })
            ->whereDate('pt.name_process_start', '>=', $startDate)
            ->whereDate('pt.name_process_start', '<=', $endDate)
            ->where('pt.id_bom_process', 1)
            ->selectRaw('
            COUNT(DISTINCT wo.id) as total_wo,
            SUM(ph.processed_qty) as total_qty,
            SUM(ph.bs_a_qty) as total_bs_a,
            SUM(ph.bs_b_qty) as total_bs_b,
            SUM(ph.bs_c_qty) as total_bs_c,
            SUM(ph.majun_gram) as total_majun,
            AVG(TIME_TO_SEC(pt.duration)) as avg_duration_seconds
        ')
            ->first();

        // Convert average duration back to readable format
        if ($summary->avg_duration_seconds) {
            $hours = floor($summary->avg_duration_seconds / 3600);
            $minutes = floor(($summary->avg_duration_seconds % 3600) / 60);
            $summary->avg_duration_formatted = sprintf('%02d:%02d', $hours, $minutes);
        } else {
            $summary->avg_duration_formatted = '00:00';
        }

        return response()->json($summary);
    }
    // ================================ AUTOCOMPLETE KNITTING  ============================================================================
    public function getWarnaAutocomplete(Request $request)
    {
        $query = $request->get('query', '');

        // Daftar tabel template yang memiliki field benang_warna
        $tables = [
            't_mnf_mps_fatiya_templates',
            't_mnf_mps_hawra_templates',
            't_mnf_mps_isock_muslim_templates',
            't_mnf_mps_isock_templates',
            't_mnf_mps_myfoot_templates',
            't_mnf_mps_nayla_templates',
            't_mnf_mps_parker_templates',
            't_mnf_mps_salma_templates',
            't_mnf_mps_walton_templates'
        ];

        $warnaList = collect();

        foreach ($tables as $table) {
            $data = DB::table($table)
                ->select('benang_warna')
                ->whereNotNull('benang_warna')
                ->where('benang_warna', '!=', '')
                ->where('benang_warna', 'LIKE', '%' . $query . '%')
                // ->where('is_active', 1)
                ->pluck('benang_warna');

            $warnaList = $warnaList->merge($data);
        }

        // Hilangkan duplikasi dan ambil 10 hasil teratas
        $uniqueWarna = $warnaList->unique()->filter()->take(10)->values();

        return response()->json($uniqueWarna);
    }

    private function getWarnaData()
    {
        $tables = [
            't_mnf_mps_fatiya_templates',
            't_mnf_mps_hawra_templates',
            't_mnf_mps_isock_muslim_templates',
            't_mnf_mps_isock_templates',
            't_mnf_mps_myfoot_templates',
            't_mnf_mps_nayla_templates',
            't_mnf_mps_parker_templates',
            't_mnf_mps_salma_templates',
            't_mnf_mps_walton_templates'
        ];

        $warnaList = collect();

        foreach ($tables as $table) {
            $data = DB::table($table)
                ->select('benang_warna')
                ->whereNotNull('benang_warna')
                ->where('benang_warna', '!=', '')
                ->where('is_active', 1)
                ->pluck('benang_warna');

            $warnaList = $warnaList->merge($data);
        }

        return $warnaList->unique()->filter()->sort()->values();
    }
    // ================================ AUTOCOMPLETE KNITTING  ============================================================================

    // ================================ REPORT KNITTING PROSES ============================================================================

    // ================================ KNITTING PROSES ============================================================================

    // QC PROSES

    // Method untuk QC Process - tambahkan atau modifikasi yang existing
    // public function qcProcess(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $query = WorkOrder::with(['productionPlan', 'productionPlan.machineAssignments.mesin'])
    //             ->where(function ($q) {
    //                 // Tampilkan work order yang:
    //                 // 1. Statusnya QC, atau
    //                 // 2. Statusnya knitting tapi sudah ada qty yang ready untuk QC
    //                 $q->where('status', 'qc')
    //                     ->orWhere(function ($subQ) {
    //                         $subQ->where('status', 'knitting')
    //                             ->orWhere('status', 'complete knitting')
    //                             ->whereRaw('COALESCE(actual_qty_knitting, 0) > COALESCE(actual_qty_qc, 0)');
    //                     });
    //             })
    //             // Hanya tampilkan yang masih ada qty untuk diproses di QC
    //             ->whereRaw('COALESCE(actual_qty_knitting, 0) > COALESCE(actual_qty_qc, 0)');

    //         // Filter berdasarkan kode work order jika ada
    //         if ($request->has('search_work_order_code') && !empty($request->search_work_order_code)) {
    //             $query->where('work_order_code', 'like', '%' . $request->search_work_order_code . '%');
    //         }

    //         // Filter berdasarkan kode SPK jika ada
    //         if ($request->has('search_spk_code') && !empty($request->search_spk_code)) {
    //             $query->whereHas('productionPlan', function ($q) use ($request) {
    //                 $q->where('code', 'like', '%' . $request->search_spk_code . '%');
    //             });
    //         }

    //         $query = $query->orderByRaw('created_at DESC')->get();

    //         return DataTables::of($query)
    //             ->addIndexColumn()
    //             ->addColumn('action', function ($workOrder) {
    //                 return '<a href="' . route('workorders.process.form', ['id' => $workOrder->id, 'process' => 'qc']) . '"
    //    class="btn btn-primary btn-sm">
    //     <i class="fas fa-play me-1"></i> Mulai Proses QC
    // </a>';
    //             })
    //             ->addColumn('qrcode', function ($workOrder) {
    //                 return QrCode::size(50)->generate($workOrder->work_order_code);
    //             })
    //             ->addColumn('spk_code', function ($workOrder) {
    //                 return $workOrder->productionPlan->code ?? 'N/A';
    //             })
    //             ->addColumn('machine', function ($workOrder) {
    //                 // Extract machine ID from work order code
    //                 $machineId = null;
    //                 if (preg_match('/\-M(\d+)$/', $workOrder->work_order_code, $matches)) {
    //                     $machineId = $matches[1];
    //                 }

    //                 if (!$workOrder->productionPlan || !$workOrder->productionPlan->machineAssignments) {
    //                     return "Mesin #$machineId";
    //                 }

    //                 $machineAssignments = $workOrder->productionPlan->machineAssignments->where('machine_id', $machineId);
    //                 if ($machineAssignments->isEmpty()) {
    //                     return "Mesin #$machineId";
    //                 }

    //                 $firstAssignment = $machineAssignments->first();
    //                 return $firstAssignment->mesin->name ?? "Mesin #$machineId";
    //             })
    //             ->editColumn('actual_qty_qc', function ($workOrder) {
    //                 return $workOrder->actual_qty_qc ?? 0;
    //             })
    //             ->addColumn('available_from_knitting', function ($workOrder) {
    //                 $fromKnitting = $workOrder->actual_qty_knitting ?? 0;
    //                 $processedInQc = $workOrder->actual_qty_qc ?? 0;
    //                 return $fromKnitting - $processedInQc;
    //             })
    //             ->addColumn('remaining_qty_qc', function ($workOrder) {
    //                 $fromKnitting = $workOrder->actual_qty_knitting ?? 0;
    //                 $processedInQc = $workOrder->actual_qty_qc ?? 0;
    //                 return $fromKnitting - $processedInQc;
    //             })
    //             ->addColumn('status', function ($workOrder) {
    //                 $badgeClass = 'badge-secondary';
    //                 $statusText = ucfirst($workOrder->status);

    //                 $availableQty = ($workOrder->actual_qty_knitting ?? 0) - ($workOrder->actual_qty_qc ?? 0);
    //                 if ($workOrder->status == 'knitting' && $availableQty > 0) {
    //                     // $statusText = "Ready for QC ($availableQty available)";
    //                     $statusText = "Tersedia dari knitting ($availableQty Lusin)";
    //                     $badgeClass = 'badge-success';
    //                 } elseif ($workOrder->status == 'qc') {
    //                     $badgeClass = 'badge-warning';
    //                 }

    //                 return '<span class="badge ' . $badgeClass . '">' . $statusText . '</span>';
    //             })
    //             ->rawColumns(['action', 'qrcode', 'status'])
    //             ->make(true);
    //     }
    //     return view('workorders::process.qc');
    // }

    public function qcProcess(Request $request)
    {
        if ($request->ajax()) {
            // Query berdasarkan machine assignments dengan relasi ke work order details
            $query = PlanMachineAssignment::with([
                'plan',
                'mesin',
                'plan.workOrders.workOrderDetails' // Tambah relasi ke work order details
            ])
                ->whereHas('plan.workOrders', function ($q) {
                    // Hanya tampilkan yang statusnya QC atau knitting dengan qty tersedia
                    $q->where(function ($subQ) {
                        $subQ->where('status', 'qc')
                            ->orWhere('status', 'complete knitting')
                            ->orWhere(function ($knittingQ) {
                                $knittingQ->where('status', 'knitting')
                                    ->whereRaw('COALESCE(actual_qty_knitting_dz, 0) > COALESCE(actual_qty_qc, 0)');
                            });
                    });
                })
                // Hanya tampilkan yang masih ada qty untuk diproses di QC
                ->whereRaw('COALESCE(actual_qty_knitting_dz, 0) > COALESCE(actual_qty_qc, 0)')
                // Hanya tampilkan yang ada PIC nya
                ->whereNotNull('pic');

            // Filter berdasarkan kode work order jika ada
            if ($request->has('search_work_order_code') && !empty($request->search_work_order_code)) {
                $query->whereHas('plan.workOrders', function ($q) use ($request) {
                    $q->where('work_order_code', 'like', '%' . $request->search_work_order_code . '%');
                });
            }

            // Filter berdasarkan kode SPK jika ada
            if ($request->has('search_spk_code') && !empty($request->search_spk_code)) {
                $query->whereHas('plan', function ($q) use ($request) {
                    $q->where('code', 'like', '%' . $request->search_spk_code . '%');
                });
            }

            // Filter berdasarkan PIC jika ada
            if ($request->has('search_pic') && !empty($request->search_pic)) {
                $query->where('pic', 'like', '%' . $request->search_pic . '%');
            }

            // Filter berdasarkan mesin jika ada
            if ($request->has('search_machine') && !empty($request->search_machine)) {
                $query->whereHas('mesin', function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search_machine . '%');
                });
            }

            // Filter berdasarkan product name jika ada
            if ($request->has('search_product_name') && !empty($request->search_product_name)) {
                $query->whereHas('plan.workOrders.workOrderDetails', function ($q) use ($request) {
                    $q->where('product_name', 'like', '%' . $request->search_product_name . '%');
                });
            }

            $query = $query->orderByRaw('created_at DESC')->get();

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('action', function ($machineAssignment) {
                    // Ambil work order pertama yang sesuai untuk link
                    $workOrder = $machineAssignment->plan->workOrders()
                        ->where(function ($q) {
                            $q->where('status', 'qc')
                                ->orWhere('status', 'complete knitting')
                                ->orWhere(function ($subQ) {
                                    $subQ->where('status', 'knitting')
                                        ->whereRaw('COALESCE(actual_qty_knitting_dz, 0) > COALESCE(actual_qty_qc, 0)');
                                });
                        })
                        ->first();

                    if (!$workOrder) return 'N/A';

                    return '<a href="' . route('workorders.process.formQc', ['id' => $workOrder->id, 'process' => 'qc']) . '"
                    class="btn btn-primary btn-sm">
                        <i class="fas fa-play me-1"></i> Mulai Proses QC
                    </a>';
                })
                ->addColumn('qrcode', function ($machineAssignment) {
                    $workOrder = $machineAssignment->plan->workOrders()->first();
                    if (!$workOrder) return 'N/A';
                    return QrCode::size(50)->generate($workOrder->work_order_code);
                })
                ->addColumn('spk_code', function ($machineAssignment) {
                    return $machineAssignment->plan->code ?? 'N/A';
                })
                ->addColumn('work_order_code', function ($machineAssignment) {
                    $workOrders = $machineAssignment->plan->workOrders()
                        ->where('work_order_code', 'like', '%-M' . $machineAssignment->machine_id)
                        ->get();

                    return $workOrders->pluck('work_order_code')->join('<br>');
                })
                ->addColumn('machine_name', function ($machineAssignment) {
                    return $machineAssignment->mesin->name ?? "Mesin #{$machineAssignment->machine_id}";
                })
                ->addColumn('pic', function ($machineAssignment) {
                    return $machineAssignment->pic ?? 'N/A';
                })
                // Tambah kolom product name / artikel
                ->addColumn('product_name', function ($machineAssignment) {
                    // Ambil semua product name dari work order details yang terkait
                    $productNames = collect();

                    foreach ($machineAssignment->plan->workOrders as $workOrder) {
                        foreach ($workOrder->workOrderDetails as $detail) {
                            if (!empty($detail->product_name)) {
                                $productNames->push($detail->product_name);
                            }
                        }
                    }

                    // Return unique product names, jika lebih dari 1 produk
                    $uniqueProducts = $productNames->unique();

                    if ($uniqueProducts->isEmpty()) {
                        return 'N/A';
                    } elseif ($uniqueProducts->count() == 1) {
                        return $uniqueProducts->first();
                    } else {
                        // Jika ada multiple products, tampilkan dengan separator
                        return $uniqueProducts->join('<br>');
                    }
                })
                ->editColumn('actual_qty_knitting_dz', function ($machineAssignment) {
                    return $machineAssignment->actual_qty_knitting_dz ?? 0;
                })
                ->editColumn('actual_qty_qc', function ($machineAssignment) {
                    return $machineAssignment->actual_qty_qc ?? 0;
                })
                ->addColumn('available_from_knitting', function ($machineAssignment) {
                    $fromKnitting = $machineAssignment->actual_qty_knitting_dz ?? 0;
                    $processedInQc = $machineAssignment->actual_qty_qc ?? 0;
                    return $fromKnitting - $processedInQc;
                })
                ->addColumn('status', function ($machineAssignment) {
                    $badgeClass = 'badge-success';
                    $statusText = 'Complete Knitting';

                    $availableQty = ($machineAssignment->actual_qty_knitting_dz ?? 0) - ($machineAssignment->actual_qty_qc ?? 0);

                    // Cek status dari work order terkait
                    $hasQcStatus = $machineAssignment->plan->workOrders()
                        ->where('status', 'qc')->exists();
                    $hasKnittingWithQty = $machineAssignment->plan->workOrders()
                        ->where('status', 'knitting')
                        ->whereRaw('COALESCE(actual_qty_knitting_dz, 0) > COALESCE(actual_qty_qc, 0)')
                        ->exists();

                    if ($hasQcStatus) {
                        $statusText = "QC";
                        $badgeClass = 'badge-warning';
                    } elseif ($hasKnittingWithQty && $availableQty > 0) {
                        $statusText = "Partial dari knitting ($availableQty Lusin)";
                        $badgeClass = 'badge-secondary';
                    }

                    return '<span class="badge ' . $badgeClass . '">' . $statusText . '</span>';
                })
                ->rawColumns(['action', 'qrcode', 'status', 'work_order_code', 'product_name']) // Tambah product_name ke rawColumns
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

    // public function transferToNextStage(Request $request, $id)
    // {
    //     // Validasi request
    //     $validator = Validator::make($request->all(), [
    //         'transfer_qty' => 'required|decimal:0,2|min:0.01',
    //         'notes' => 'nullable|string'
    //     ]);

    //     if ($validator->fails()) {
    //         return redirect()->back()->withErrors($validator)->withInput();
    //     }

    //     DB::beginTransaction();

    //     try {
    //         $workOrder = WorkOrder::findOrFail($id);

    //         // Mendapatkan tahap saat ini dan tahap berikutnya
    //         $currentStage = $workOrder->status;
    //         $nextStage = $this->getNextStage($currentStage);

    //         if (!$nextStage) {
    //             return redirect()->back()->with('error', 'Tidak ada tahap berikutnya yang tersedia');
    //         }

    //         // Track how much is being transferred vs. remaining
    //         $transferQty = $request->transfer_qty;
    //         $currentStageField = "actual_qty_" . $currentStage;
    //         $nextStageField = "actual_qty_" . $nextStage;
    //         $processedQty = $workOrder->$currentStageField ?? 0;

    //         // Khusus untuk proses knitting, skip validasi availableQty
    //         if ($currentStage !== 'knitting') {
    //             // Validasi untuk proses selain knitting
    //             $transferredToNext = $workOrder->$nextStageField ?? 0;
    //             $availableQty = $processedQty - $transferredToNext;

    //             if ($availableQty < $transferQty) {
    //                 return redirect()->back()->with('error', "Tidak dapat mentransfer lebih dari jumlah yang tersedia ($availableQty)");
    //             }
    //         }

    //         // Cek apakah transfer sebagian atau keseluruhan
    //         $isPartial = $transferQty < $processedQty;

    //         // Update transferred_qty di workorder saat ini
    //         $workOrder->transferred_qty = ($workOrder->transferred_qty ?? 0) + $transferQty;

    //         // If everything is transferred, mark this stage as completed for this work order
    //         if ($workOrder->transferred_qty >= $workOrder->$currentStageField) {
    //             $workOrder->stage_completed = true;
    //         }

    //         $workOrder->save();

    //         // Membuat atau memperbarui work order untuk tahap berikutnya
    //         $nextWorkOrder = WorkOrder::where('parent_id', $workOrder->id)
    //             ->where('status', $nextStage)
    //             ->first();

    //         if (!$nextWorkOrder) {
    //             // Buat work order baru untuk tahap berikutnya
    //             $nextWorkOrder = new WorkOrder();
    //             $nextWorkOrder->parent_id = $workOrder->id;
    //             $nextWorkOrder->production_plan_id = $workOrder->production_plan_id;
    //             $nextWorkOrder->work_order_code = $workOrder->work_order_code . '-' . strtoupper($nextStage);
    //             $nextWorkOrder->status = $nextStage;
    //             $nextWorkOrder->total_qty_plan = $transferQty;
    //             $nextWorkOrder->start_date = now();
    //             $nextWorkOrder->end_date = $workOrder->end_date;
    //             // $nextWorkOrder->operator = $request->operator;
    //             $nextWorkOrder->notes = $request->notes;
    //             // $nextWorkOrder->created_by = auth()->id();

    //             // Menyalin informasi quantity dari tahap sebelumnya
    //             foreach ($this->stages as $stage) {
    //                 if (array_search($stage, $this->stages) < array_search($currentStage, $this->stages)) {
    //                     $fieldName = "actual_qty_" . $stage;
    //                     $nextWorkOrder->$fieldName = $workOrder->$fieldName;
    //                 }
    //             }

    //             // Copy BS and Majun values if applicable
    //             if ($currentStage == 'knitting' || $currentStage == 'qc') {
    //                 $bsASuffix = $currentStage == 'qc' ? '_qc' : '';
    //                 $bsBSuffix = $currentStage == 'qc' ? '_qc' : '';
    //                 $bsCSuffix = $currentStage == 'qc' ? '_qc' : '';
    //                 $majunSuffix = $currentStage == 'qc' ? '_qc' : '';

    //                 $nextWorkOrder->{"bs_a_qty$bsASuffix"} = $workOrder->{"bs_a_qty$bsASuffix"};
    //                 $nextWorkOrder->{"bs_b_qty$bsBSuffix"} = $workOrder->{"bs_b_qty$bsBSuffix"};
    //                 $nextWorkOrder->{"bs_c_qty$bsCSuffix"} = $workOrder->{"bs_c_qty$bsCSuffix"};
    //                 $nextWorkOrder->{"majun_gram$majunSuffix"} = $workOrder->{"majun_gram$majunSuffix"};
    //             }

    //             $nextWorkOrder->save();

    //             // Salin detail work order
    //             foreach ($workOrder->workOrderDetails as $detail) {
    //                 $newDetail = $detail->replicate();
    //                 $newDetail->work_order_id = $nextWorkOrder->id;
    //                 $newDetail->qty_plan = $transferQty * ($detail->qty_plan / $workOrder->total_qty_plan);
    //                 $newDetail->status = $nextStage;
    //                 $newDetail->save();
    //             }
    //         } else {
    //             // Update work order yang sudah ada
    //             $nextWorkOrder->total_qty_plan += $transferQty;
    //             $nextWorkOrder->save();

    //             // Update detail work order
    //             foreach ($workOrder->workOrderDetails as $detail) {
    //                 $nextDetail = WorkOrderDetail::where('work_order_id', $nextWorkOrder->id)
    //                     ->where('id_product', $detail->id_product)
    //                     ->first();

    //                 if ($nextDetail) {
    //                     $nextDetail->qty_plan += $transferQty * ($detail->qty_plan / $workOrder->total_qty_plan);
    //                     $nextDetail->save();
    //                 } else {
    //                     $newDetail = $detail->replicate();
    //                     $newDetail->work_order_id = $nextWorkOrder->id;
    //                     $newDetail->qty_plan = $transferQty * ($detail->qty_plan / $workOrder->total_qty_plan);
    //                     $newDetail->status = $nextStage;
    //                     $newDetail->save();
    //                 }
    //             }
    //         }

    //         // Update data transfer pada work order asli
    //         $workOrder->$nextStageField = ($workOrder->$nextStageField ?? 0) + $transferQty;

    //         // Update machine assignments table to reflect the transfer
    //         $machineAssignments = PlanMachineAssignment::where('work_id', $workOrder->id)->get();
    //         if ($machineAssignments->count() > 0) {
    //             foreach ($machineAssignments as $assignment) {
    //                 $assignment->transferred_qty = ($assignment->transferred_qty ?? 0) +
    //                     ($transferQty / $machineAssignments->count()); // Distribute evenly or using your business logic
    //                 $assignment->save();
    //             }
    //         }

    //         // Catat riwayat transfer
    //         WorkOrderTransferHistory::create([
    //             'work_order_id' => $workOrder->id,
    //             'to_work_order_id' => $nextWorkOrder->id,
    //             'from_stage' => $currentStage,
    //             'to_stage' => $nextStage,
    //             'qty' => $transferQty,
    //             'notes' => $request->notes,
    //             'transferred_by' => auth()->id(),
    //             'transferred_at' => now()
    //         ]);

    //         DB::commit();

    //         // Update based on the approach from the second file
    //         if ($isPartial) {
    //             return redirect()->route('workorders.process', ['process' => $currentStage])
    //                 ->with('success', "Berhasil mentransfer {$transferQty} unit ke tahap " . ucfirst($nextStage));
    //         } else {
    //             return redirect()->route('workorders.process', ['process' => $nextStage])
    //                 ->with('success', "Berhasil mentransfer keseluruhan ke proses " . ucfirst($nextStage));
    //         }
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return redirect()->back()->with('error', 'Error pada proses transfer: ' . $e->getMessage());
    //     }
    // }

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
    // private function getNextStage($currentStage)
    // {
    //     $index = array_search($currentStage, $this->stages);
    //     if ($index !== false && $index < count($this->stages) - 1) {
    //         return $this->stages[$index + 1];
    //     }
    //     return null;
    // }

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
