<?php

namespace App\Http\Controllers\WorkOrderKnitting;

use Exception;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Models\BomSPK\m_bom_spk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Schema;
use App\Models\WorkOrders\t_work_orders;
use Illuminate\Support\Facades\Response;
use App\Models\Perencanaan\m_perencanaan;
use App\Models\MPlanMachine\m_plan_machine;
use App\Models\WorkOrderQC\m_work_order_qc;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\WorkOrderDetails\t_work_order_details;
use App\Models\WorkOrderKnitting\m_work_order_knitting;

class WorkOrderKnittingController extends Controller
{

    public function index()
    {
        $m_work_order_knitting = m_work_order_knitting::with('manufacturePlan')->get();
        return view('admin/knitting.detail', compact('m_work_order_knitting'));
    }

    public function getAdditionalMachines(Request $request)
    {
        $workOrderId = $request->input('work_order_id');
        $newRow = $request->input('new_row', false);

        if (!$workOrderId) {
            return response()->json([
                'success' => false,
                'message' => 'Work order ID is required'
            ]);
        }

        if ($newRow) {
            // Return a blank machine template for a new row
            $workOrder = t_work_orders::with('details')->find($workOrderId);
            $productId = null;

            if ($workOrder && $workOrder->details && $workOrder->details->count() > 0) {
                $productId = $workOrder->details->first()->id_product;
            }

            $ukuran = 'N/A';
            if ($productId) {
                $productSize = DB::table('m_bom_spk')
                    ->where('product_id', $productId)
                    ->select(
                        'body_2_panjang_HT_168',
                        'body_1_panjang_HT_168',
                        'body_2_panjang_DK_168',
                        'body_1_panjang_DK_168'
                    )
                    ->first();

                if ($productSize) {
                    $body2Value = $productSize->body_2_panjang_HT_168;
                    if ($body2Value === null || trim($body2Value) == '0.00') {
                        $body2Value = $productSize->body_2_panjang_DK_168;
                    }

                    $body1Value = $productSize->body_1_panjang_HT_168;
                    if ($body1Value === null || trim($body1Value) == '0.00') {
                        $body1Value = $productSize->body_1_panjang_DK_168;
                    }

                    $formatValue = function ($value) {
                        if ($value === null || trim($value) == '0.00') return 'N/A';
                        $value = floatval($value);
                        return $value == floor($value) ? (string)intval($value) : (string)$value;
                    };

                    $body2 = $formatValue($body2Value);
                    $body1 = $formatValue($body1Value);
                    $ukuran = "{$body2}x{$body1}";
                }
            }

            return response()->json([
                'success' => true,
                'machines' => [
                    [
                        'id' => 'new_' . time(), // Temporary ID for new row
                        'pic' => '', // Empty PIC that needs to be filled
                        'ukuran' => $ukuran,
                        'actual_qty_knitting' => '0.00',
                        'bs_a_qty' => '0.00',
                        'bs_b_qty' => '0.00',
                        'bs_c_qty' => '0.00',
                        'majun_gram' => '0.00',
                    ]
                ]
            ]);
        }

        $existingMachines = m_plan_machine::where('work_order_id', $workOrderId)
            ->pluck('id');

        // Get additional machines
        $additionalMachines = m_plan_machine::where('work_order_id', $workOrderId)
            // ->whereNotIn('id', $existingMachines)
            ->get();

        // Get product sizes for these machines
        $workOrder = t_work_orders::with('details')->find($workOrderId);
        $productId = null;

        if ($workOrder && $workOrder->details && $workOrder->details->count() > 0) {
            $productId = $workOrder->details->first()->id_product;
        }

        $ukuran = 'N/A';
        if ($productId) {
            $productSize = DB::table('m_bom_spk')
                ->where('product_id', $productId)
                ->select(
                    'body_2_panjang_HT_168',
                    'body_1_panjang_HT_168',
                    'body_2_panjang_DK_168',
                    'body_1_panjang_DK_168'
                )
                ->first();

            if ($productSize) {
                $body2Value = $productSize->body_2_panjang_HT_168;
                if ($body2Value === null || trim($body2Value) == '0.00') {
                    $body2Value = $productSize->body_2_panjang_DK_168;
                }

                $body1Value = $productSize->body_1_panjang_HT_168;
                if ($body1Value === null || trim($body1Value) == '0.00') {
                    $body1Value = $productSize->body_1_panjang_DK_168;
                }

                $formatValue = function ($value) {
                    if ($value === null || trim($value) == '0.00') return 'N/A';
                    $value = floatval($value);
                    return $value == floor($value) ? (string)intval($value) : (string)$value;
                };

                $body2 = $formatValue($body2Value);
                $body1 = $formatValue($body1Value);
                $ukuran = "{$body2}x{$body1}";
            }
        }

        // Add ukuran to each machine
        foreach ($additionalMachines as $machine) {
            $machine->ukuran = $ukuran;
        }

        return response()->json([
            'success' => true,
            'machines' => $additionalMachines
        ]);
    }

    public function view(string $id)
    {
                // Ambil data work order beserta relasi
            $workOrder = t_work_orders::where('id', $id)
            ->with(['mPlanMachine', 'mPlan'])
            ->findOrFail($id);

        // Ambil data mesin sesuai PIC yang login & tidak null actual_qty
        $mPlanMesin = m_plan_machine::where('work_order_id', $id)
            ->where('pic', auth()->user()->name)
            ->whereNotNull('actual_qty_knitting')
            ->get();

        // Ambil detail work order
        $workOrderDetails = DB::table('t_work_order_details')
            ->where('work_order_id', $id)
            ->get();

        // Ambil semua product_id dari detail
        $productIds = collect($workOrderDetails)->pluck('id_product')->toArray();

        // Ambil ukuran dari m_bom_spk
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
                $body2Value = $item->body_2_panjang_HT_168 ?: $item->body_2_panjang_DK_168;
                $body1Value = $item->body_1_panjang_HT_168 ?: $item->body_1_panjang_DK_168;

                $formatValue = function ($value) {
                    if ($value === null || trim($value) == '0.00') return 'N/A';
                    $value = floatval($value);
                    return $value == floor($value) ? (string)intval($value) : (string)$value;
                };

                $body2 = $formatValue($body2Value);
                $body1 = $formatValue($body1Value);

                return [
                    $item->product_id => "{$body2}x{$body1}"
                ];
            })
            ->toArray();

        // Hitung total masing-masing nilai
        $total_actual_qty = $mPlanMesin->sum('actual_qty_knitting');
        $total_bs_a_qty = $mPlanMesin->sum('bs_a_qty');
        $total_bs_b_qty = $mPlanMesin->sum('bs_b_qty');
        $total_bs_c_qty = $mPlanMesin->sum('bs_c_qty');
        $total_majun_gram = $mPlanMesin->sum('majun_gram');
        

        // Kirim semua data ke view
        return view('admin/knitting.view', compact(
            'workOrder',
            'productSizes',
            'mPlanMesin',
            'total_actual_qty',
            'total_bs_a_qty',
            'total_bs_b_qty',
            'total_bs_c_qty',
            'total_majun_gram'
        ));
    }
    

    public function tambahPerencanaan()
    {
        $t_work_orders = t_work_orders::with('details')->get();

        return view('admin/knitting.create', compact('t_work_orders'));
    }


    public function perbaharui($id)
    {
        $order = t_work_orders::with(['details', 'planMachines', 'manufacturePlan'])->findOrFail($id);
        $workOrderDetails = DB::table('t_work_order_details')
            ->where('work_order_id', $id)
            ->get();
        $productIds = collect($workOrderDetails)->pluck('id_product')->toArray();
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
                $body2Value = $item->body_2_panjang_HT_168;
                if ($body2Value === null || trim($body2Value) == '0.00') {
                    $body2Value = $item->body_2_panjang_DK_168;
                }
                $body1Value = $item->body_1_panjang_HT_168;
                if ($body1Value === null || trim($body1Value) == '0.00') {
                    $body1Value = $item->body_1_panjang_DK_168;
                }
                $formatValue = function ($value) {
                    if ($value === null || trim($value) == '0.00') return 'N/A';
                    $value = floatval($value);
                    return $value == floor($value) ? (string)intval($value) : (string)$value;
                };
                $body2 = $formatValue($body2Value);
                $body1 = $formatValue($body1Value);
                return [
                    $item->product_id => "{$body2}x{$body1}"
                ];
            })
            ->toArray();
        return view('admin/knitting.update', compact('order', 'productSizes'));
    }


    

    public function prosesPerbaharui(Request $request)
    {
        DB::beginTransaction();
        try {
            $workOrderId = $request->input('work_order_id');
            $planMachineIds = $request->input('plan_machine_id');
            $pics = $request->input('pic');

            // Hapus data yang sudah ada di t_perencanaan untuk work_order_id ini
            m_perencanaan::where('work_order_id', $workOrderId)->delete();

            // Array untuk menyimpan total per PIC
            $picTotals = [];

            // Total untuk work order
            $totalActualQty = 0;
            $totalBsAQty = 0;
            $totalBsBQty = 0;
            $totalBsCQty = 0;
            $totalMajunGram = 0;

            // Get the work order for additional info
            $workOrder = t_work_orders::findOrFail($workOrderId);
            $planId = 0;

            // Try to get the plan_id from existing plan machines
            $existingPlanMachine = m_plan_machine::where('work_order_id', $workOrderId)->first();
            if ($existingPlanMachine) {
                $planId = $existingPlanMachine->plan_id;
            }

            // Simpan semua data baru ke t_perencanaan dan m_plan_machine
            foreach ($planMachineIds as $index => $machineId) {
                $tanggalKnitting = $request->input("tanggal_knitting.{$machineId}");
                $actualQtyKnitting = $request->input("actual_qty_knitting.{$machineId}") ?? 0;
                $bsAQty = $request->input("bs_a_qty.{$machineId}") ?? 0;
                $bsBQty = $request->input("bs_b_qty.{$machineId}") ?? 0;
                $bsCQty = $request->input("bs_c_qty.{$machineId}") ?? 0;
                $majunGram = $request->input("majun_gram.{$machineId}") ?? 0;
                $ukuran = $request->input("ukuran.{$machineId}");
                $pic = $pics[$machineId];

                // Check if this is a new row (ID starts with "new_")
                $isNewRow = strpos($machineId, 'new_') === 0;

                if ($isNewRow) {
                    // Create a new plan_machine record for the new row
                    $newPlanMachine = new m_plan_machine();
                    $newPlanMachine->plan_id = $planId;
                    $newPlanMachine->work_order_id = $workOrderId;
                    $newPlanMachine->machine_id = 0; // Default or placeholder value
                    $newPlanMachine->pic = $pic;
                    $newPlanMachine->tanggal_knitting = $tanggalKnitting;
                    $newPlanMachine->actual_qty_knitting = $actualQtyKnitting;
                    $newPlanMachine->bs_a_qty = $bsAQty;
                    $newPlanMachine->bs_b_qty = $bsBQty;
                    $newPlanMachine->bs_c_qty = $bsCQty;
                    $newPlanMachine->majun_gram = $majunGram;
                    $newPlanMachine->ukuran = $ukuran;
                    $newPlanMachine->created_at = now();
                    $newPlanMachine->updated_at = now();
                    $newPlanMachine->save();

                    // Use the new machine id for the perencanaan
                    $machineId = $newPlanMachine->id;
                } else {
                    // Update existing plan_machine record
                    $planMachine = m_plan_machine::find($machineId);
                    if ($planMachine) {
                        $planMachine->pic = $pic;
                        $planMachine->tanggal_knitting = $tanggalKnitting;
                        $planMachine->actual_qty_knitting = $actualQtyKnitting;
                        $planMachine->bs_a_qty = $bsAQty;
                        $planMachine->bs_b_qty = $bsBQty;
                        $planMachine->bs_c_qty = $bsCQty;
                        $planMachine->majun_gram = $majunGram;
                        $planMachine->ukuran = $ukuran;
                        $planMachine->updated_at = now();
                        $planMachine->save();

                        // Use plan_id from existing record
                        $planId = $planMachine->plan_id;
                    }
                }

                // Simpan ke t_perencanaan
                $perencanaan = new m_perencanaan();
                $perencanaan->plan_id = $planId;
                $perencanaan->work_order_id = $workOrderId;
                $perencanaan->machine_id = $machineId;
                $perencanaan->pic = $pic;
                $perencanaan->tanggal_knitting = $tanggalKnitting;
                $perencanaan->actual_qty_knitting = $actualQtyKnitting;
                $perencanaan->bs_a_qty = $bsAQty;
                $perencanaan->bs_b_qty = $bsBQty;
                $perencanaan->bs_c_qty = $bsCQty;
                $perencanaan->majun_gram = $majunGram;
                $perencanaan->ukuran = $ukuran;
                $perencanaan->created_at = now();
                $perencanaan->updated_at = now();
                $perencanaan->save();

                // Tracking total per PIC
                if (!isset($picTotals[$pic])) {
                    $picTotals[$pic] = [
                        'actual_qty_knitting' => 0,
                        'bs_a_qty' => 0,
                        'bs_b_qty' => 0,
                        'bs_c_qty' => 0,
                        'majun_gram' => 0
                    ];
                }

                $picTotals[$pic]['actual_qty_knitting'] += (float)$actualQtyKnitting;
                $picTotals[$pic]['bs_a_qty'] += (float)$bsAQty;
                $picTotals[$pic]['bs_b_qty'] += (float)$bsBQty;
                $picTotals[$pic]['bs_c_qty'] += (float)$bsCQty;
                $picTotals[$pic]['majun_gram'] += (float)$majunGram;

                // Update total untuk work order
                $totalActualQty += (float)$actualQtyKnitting;
                $totalBsAQty += (float)$bsAQty;
                $totalBsBQty += (float)$bsBQty;
                $totalBsCQty += (float)$bsCQty;
                $totalMajunGram += (float)$majunGram;
            }

            // Update m_plan_machine dengan total per PIC
            foreach ($picTotals as $pic => $totals) {
                // Ambil semua mesin untuk PIC dan work order ini
                $planMachines = m_plan_machine::where('work_order_id', $workOrderId)
                    ->where('pic', $pic)
                    ->get();

                foreach ($planMachines as $planMachine) {
                    $planMachine->actual_qty_knitting = $totals['actual_qty_knitting'];
                    $planMachine->bs_a_qty = $totals['bs_a_qty'];
                    $planMachine->bs_b_qty = $totals['bs_b_qty'];
                    $planMachine->bs_c_qty = $totals['bs_c_qty'];
                    $planMachine->majun_gram = $totals['majun_gram'];
                    $planMachine->save();
                }
            }

            // Update work order dengan total keseluruhan
            $workOrder = t_work_orders::findOrFail($workOrderId);
            $workOrder->total_actual_qty = $totalActualQty;
            $workOrder->total_bs_a_qty = $totalBsAQty;
            $workOrder->total_bs_b_qty = $totalBsBQty;
            $workOrder->total_bs_c_qty = $totalBsCQty;
            $workOrder->total_majun_gram = $totalMajunGram;
            //$workOrder->date_knitting = now()->format('Y-m-d');
            $workOrder->save();

            DB::commit();
            return redirect('/admin/knitting_show')->with('success', 'Data berhasil diperbarui.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function getPerencanaan(Request $request)
    {
        $workOrderId = $request->input('work_order_id');

        if (!$workOrderId) {
            return response()->json([
                'success' => false,
                'message' => 'Work order ID diperlukan'
            ]);
        }

        // Cek apakah data ada di t_perencanaan
        $perencanaan = m_perencanaan::where('work_order_id', $workOrderId)->get();

        if ($perencanaan->isEmpty()) {
            // Jika tidak ada data, ambil dari m_plan_machine
            $planMachines = m_plan_machine::where('work_order_id', $workOrderId)->get();

            return response()->json([
                'success' => true,
                'message' => 'Data diambil dari m_plan_machine',
                'perencanaan' => [],
                'planMachines' => $planMachines,
                'source' => 'plan_machine'
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data ditemukan di t_perencanaan',
            'perencanaan' => $perencanaan,
            'source' => 'perencanaan'
        ]);
    }

    public function show()
    {

        $m_work_order_knitting = m_work_order_knitting::with(['planMachines.machine', 'manufacturePlan'])->get();
        return view('admin/knitting.detail', compact('m_work_order_knitting'));
    }

    public function sisa()
    {
        $m_work_order_knitting = t_work_orders::all();
        return view('admin/knitting.detail', compact('m_work_order_knitting'));
    }


    public function ubah($id)
    {
        $order = t_work_orders::find($id);

        if (!$order) {
            dd('Data tidak ditemukan');
        }

        // Debugging sebelum update
        dd('Sebelum update:', $order->actual_qty_knitting);

        $order->actual_qty_knitting = 1;
        $order->save();

        // Debugging setelah update
        dd('Setelah update:', t_work_orders::find($id)->actual_qty_knitting);

        return redirect()->route('knitting.detail', $order->id)->with('success', 'Knitting berhasil diselesaikan.');
    }


    public function inputPerencanaan(Request $request)
    {
        // Validasi input
        $request->validate([
            'status' => 'required|array',
            'status.*' => 'required|string',
            'knitting' => 'required|array',
            'plan_id' => 'required|integer', // Validasi plan_id
            'knitting.*' => 'required|numeric|min:0',
            'work_order_code' => 'required|array',
            'work_order_code.*' => 'required|string',
            'tanggal_perencanaan' => 'required|array',
            'tanggal_perencanaan.*' => 'required|date',
            'bs_a_qty.*' => 'numeric',
            'bs_b_qty.*' => 'numeric',
            'bs_c_qty.*' => 'numeric',
            'majun_gram.*' => 'numeric',
        ]);

        // Hitung total actual qty knitting
        $totalActualQtyKnitting = array_sum($request->knitting);
        $workOrderCodes = $request->work_order_code;
        $knittingValues = $request->knitting;

        // Simpan data ke dalam m_perencanaan dan update t_work_orders
        foreach ($workOrderCodes as $index => $workOrderCode) {
            $knittingQty = (float) $knittingValues[$index] ?? 0;

            // Simpan ke dalam m_perencanaan
            m_perencanaan::create([
                'plan_id' => $request->plan_id, // Pastikan nilai plan_id dikirimkan dan disimpan
                'production_plan_id' => 1, // Sesuaikan dengan data yang benar
                'status' => $request->status[$index],
                'tanggal_perencanaan' => $request->tanggal_perencanaan[$index], // Tambahkan ini!
                'actual_qty_knitting' => $knittingQty,
                'total_actual_qty_knitting' => $totalActualQtyKnitting,
                'work_order_code' => $request->work_order_code,  // Menyimpan work_order_code
                'actual_qty_qc' => 0,
                'total_actual_qty_qc' => 0,
                'actual_qty_sewing' => 0,
                'total_actual_qty_sewing' => 0,
                'actual_qty_setting' => 0,
                'total_actual_qty_setting' => 0,
                'actual_qty_lipatan' => 0,
                'total_actual_qty_lipatan' => 0,
                'actual_qty_packing' => 0,
                'total_actual_qty_packing' => 0,
            ]);

            // Update total_actual_qty di t_work_orders
            DB::table('t_work_orders')
                ->where('work_order_code', $workOrderCode)
                ->update([
                    'total_actual_qty' => DB::raw("total_actual_qty + $knittingQty")
                ]);
        }

        return redirect()->route('knitting.detail')->with('success', 'Data perencanaan berhasil disimpan.');
    }


    public function store(Request $req)
        {
            // Log untuk memeriksa payload
            Log::info('Payload Knitting', $req->all());

            // Validasi input
            $validated = $req->validate([
                'work_order_code'       => ['required','string'],
                'production_plan_id'    => ['required','integer'],
                'actual_qty_knitting'   => ['required','numeric','min:0'],
                'bs_a_qty'              => ['nullable','numeric','min:0'],
                'bs_b_qty'              => ['nullable','numeric','min:0'],
                'bs_c_qty'              => ['nullable','numeric','min:0'],
                'majun_gram'            => ['nullable','numeric','min:0'],
                'tanggal_knitting'      => ['required','date'],
                'pic'                   => ['nullable','array'],
                'check_in_knitting'     => ['required','date_format:H:i'],
                'check_out_knitting'    => ['required','date_format:H:i','after_or_equal:check_in_knitting'],
            ]);

            // Simpan atau update data pada tabel m_plan_machine
            m_plan_machine::updateOrCreate(
                ['id' => $req->row_id], // Jika ada row_id, maka update
                [
                    'plan_id' => $req->plan_id,
                    'work_order_id' => $req->work_order_id,
                    'production_plan_id' => $req->production_plan_id,
                    'work_order_code'    => $req->work_order_code,
                    'machine_id'         => $req->machine_id,
                    'tanggal_knitting'   => $req->tanggal_knitting,
                    'check_in_knitting'  => $req->check_in_knitting,
                    'check_out_knitting' => $req->check_out_knitting,
                    'actual_qty_knitting' => $req->actual_qty_knitting,
                    'bs_a_qty'           => $req->bs_a_qty,          // Pastikan data ini masuk
                    'bs_b_qty'           => $req->bs_b_qty,          // Pastikan data ini masuk
                    'bs_c_qty'           => $req->bs_c_qty,          // Pastikan data ini masuk
                    'majun_gram'         => $req->majun_gram,        // Pastikan data ini masuk
                    'pic'                => auth()->user()->name
                        // PIC menggunakan nama user yang login
                ]
            );

            // Hitung total untuk WO berdasarkan work_order_code
            $totals = m_plan_machine::where('work_order_code', $req->work_order_code)
                ->selectRaw('
                    SUM(actual_qty_knitting) as total_actual_qty,
                    SUM(bs_a_qty) as total_bs_a_qty,
                    SUM(bs_b_qty) as total_bs_b_qty,
                    SUM(bs_c_qty) as total_bs_c_qty,
                    SUM(majun_gram) as total_majun_gram
                ')
                ->first(); // Mengambil hasil perhitungan total

            // Update atau create data pada tabel t_work_orders
            t_work_orders::updateOrCreate(
                ['work_order_code' => $req->work_order_code],
                [
                    'plan_id'            => $req->plan_id,
                    'production_plan_id' => $req->production_plan_id,
                    'total_actual_qty'   => $totals->total_actual_qty,
                    'total_bs_a_qty'     => $totals->total_bs_a_qty,   // Memasukkan total bs_a_qty
                    'total_bs_b_qty'     => $totals->total_bs_b_qty,   // Memasukkan total bs_b_qty
                    'total_bs_c_qty'     => $totals->total_bs_c_qty,   // Memasukkan total bs_c_qty
                    'total_majun_gram'   => $totals->total_majun_gram  // Memasukkan total majun_gram
                ]
            );

            // Redirect ke halaman detail knitting dengan pesan sukses
            return redirect()->route('knitting.detail')->with('success', 'Data Knitting berhasil disimpan.');
        }

    public function namaProduk($id)
    {
        $order = t_work_orders::with('details')->find($id);
        return view('admin/knitting.edit', compact('order'));
    }


    public function editPerencanaan($id)
    {
        $t_work_orders = DB::table('t_work_orders')->where('id', $id)->get();
        $workOrderDetails = DB::table('t_work_order_details')
            ->where('work_order_id', $id)
            ->get();

        // Get machine PICs for this work order
        $machinePics = DB::table('m_plan_machine')
            ->where('work_order_id', $id)
            ->select('id', 'machine_id', 'pic', 'actual_qty_knitting')
            ->get();

        // Jika tidak ada data PIC, buat default satu PIC
        if ($machinePics->isEmpty()) {
            $machinePics = collect([
                (object)['id' => null, 'machine_id' => null, 'pic' => 'Tryawan', 'actual_qty_knitting' => null]
            ]);
        }

        $productIds = collect($workOrderDetails)->pluck('id_product')->toArray();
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
                $body2Value = $item->body_2_panjang_HT_168;
                if ($body2Value === null || trim($body2Value) == '0.00') {
                    $body2Value = $item->body_2_panjang_DK_168;
                }
                $body1Value = $item->body_1_panjang_HT_168;
                if ($body1Value === null || trim($body1Value) == '0.00') {
                    $body1Value = $item->body_1_panjang_DK_168;
                }

                $formatValue = function ($value) {
                    if ($value === null || trim($value) == '0.00') return 'N/A';
                    $value = floatval($value);
                    return $value == floor($value) ? (string)intval($value) : (string)$value;
                };
                $body2 = $formatValue($body2Value);
                $body1 = $formatValue($body1Value);
                return [
                    'body2' => $body2,
                    'body1' => $body1,
                ];
            })
            ->toArray();

        return view('admin/knitting.create', compact('t_work_orders', 'productSizes', 'machinePics'));
    }

    public function edit($id)
    {
        $order = t_work_orders::with(['mPlanMachine', 'mPlan'])->findOrFail($id);
        $plans = m_plan_machine::where('work_order_id', $id)
        ->where('pic', auth()->user()->name)
        ->get();
          // Replace with your actual query to fetch plans
        $workOrderDetails = DB::table('t_work_order_details')
            ->where('work_order_id', $id)
            ->get();

        $productIds = collect($workOrderDetails)->pluck('id_product')->toArray();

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
                $body2Value = $item->body_2_panjang_HT_168;
                if ($body2Value === null || trim($body2Value) == '0.00') {
                    $body2Value = $item->body_2_panjang_DK_168;
                }
                $body1Value = $item->body_1_panjang_HT_168;
                if ($body1Value === null || trim($body1Value) == '0.00') {
                    $body1Value = $item->body_1_panjang_DK_168;
                }

                $formatValue = function ($value) {
                    if ($value === null || trim($value) == '0.00') return 'N/A';
                    $value = floatval($value);
                    return $value == floor($value) ? (string)intval($value) : (string)$value;
                };
                $body2 = $formatValue($body2Value);
                $body1 = $formatValue($body1Value);
                return [
                    $item->product_id => "{$body2}x{$body1}"
                ];
            })
            ->toArray();

        return view('admin/knitting.edit', compact('order', 'productSizes','plans'));
    }

    

    public function updateKnitting($id)
    {
        // Ambil data WorkOrder berdasarkan ID
        $order = t_work_orders::with(['mPlanMachine', 'mPlan'])->findOrFail($id);

        // Kirim data ke view
        return view('admin/knitting.detail', compact('order'));
    }


    public function updateKnittingStatus(Request $request, $id)
    {
        $order = t_work_orders::findOrFail($id);

        // Validasi input
        $request->validate([
            'actual_qty_knitting' => 'required|array',
            'bs_a_qty' => 'required|array',
            'bs_b_qty' => 'required|array',
            'bs_c_qty' => 'required|array',
            'majun_gram' => 'required|array',
        ]);

        // Simpan total ke dalam WorkOrder
        $order->actual_qty_knitting = array_sum($request->actual_qty_knitting);
        $order->bs_a_qty = array_sum($request->bs_a_qty);
        $order->bs_b_qty = array_sum($request->bs_b_qty);
        $order->bs_c_qty = array_sum($request->bs_c_qty);
        $order->majun_gram = array_sum($request->majun_gram);
        $order->save();

        return redirect()->route('knitting.detail', $id)->with('success', 'Knitting berhasil diperbarui.');
    }



    public function update(Request $request, string $id)
    {
        $order = t_work_orders::findOrFail($request->production_plan_id);

        $order->update([
            'actual_qty_knitting' => $request->total_actual_qty,
            'total_bs_a_qty' => $request->total_bs_a_qty,
            'total_bs_b_qty' => $request->total_bs_b_qty,
            'total_bs_c_qty' => $request->total_bs_c_qty,
            'total_majun_gram' => $request->total_majun_gram,
        ]);

        return redirect()->route('knitting.detail')->with('success', 'Knitting berhasil diselesaikan!');
    }


    public function generateQrCode($code)
    {
        $qrCode = QrCode::format('png')->size(200)->generate($code);

        return Response::make($qrCode, 200, ['Content-Type' => 'image/png']);
    }

    public function hitung()
    {
        $orders = DB::table('t_work_orders as wo')
            ->leftJoin('t_perencanaan as p', 'wo.work_order_code', '=', 'p.work_order_code')
            ->select(
                'wo.work_order_code',
                'wo.total_qty_plan',
                DB::raw('COALESCE(SUM(p.actual_qty_knitting), 0) as total_actual_qty_knitting'),
                DB::raw('wo.total_qty_plan - COALESCE(SUM(p.actual_qty_knitting), 0) as selisih_qty')
            )
            ->groupBy('wo.work_order_code', 'wo.total_qty_plan')
            ->get();

        // Debugging: Cek hasil query sebelum dikirim ke Blade
        dd($orders);

        return view('admin/knitting.detail', compact('orders'));
    }

    public function size($id)
    {
        $workOrder = t_work_orders::with(['productionPlan', 'workOrderDetails'])->findOrFail($id);
        $machineAssignments = m_plan_machine::where('work_id', $id)->get();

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
                    if ($value === null || trim($value) == '0.00') return 'N/A';
                    $value = floatval($value);
                    return $value == floor($value) ? (string)intval($value) : (string)$value;
                };

                $body2 = $formatValue($body2Value);
                $body1 = $formatValue($body1Value);

                return [
                    $item->product_id => "{$body2}x{$body1}"
                ];
            })
            ->toArray();
    }
}
