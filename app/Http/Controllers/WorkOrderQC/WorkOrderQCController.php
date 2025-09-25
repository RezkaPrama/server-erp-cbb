<?php

namespace App\Http\Controllers\WorkOrderQC;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\WorkOrders\t_work_orders;
use App\Models\MPlanMachine\m_plan_machine;
use App\Models\Perencanaan\m_perencanaan;
use App\Models\WorkOrderQC\m_work_order_qc;
use Exception;


class WorkOrderQCController extends Controller
{

    public function show()
    {
        return view('admin/qc.detail')->with('m_work_order_qc', m_work_order_qc::all());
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
                        'pic_qc' => '', // Empty PIC that needs to be filled
                        'ukuran' => $ukuran,
                        'actual_qty_qc' => '0.00',
                        'bs_a_qty_qc' => '0.00',
                        'bs_b_qty_qc' => '0.00',
                        'bs_c_qty_qc' => '0.00',
                        'majun_gram_qc' => '0.00',
                    ]
                ]
            ]);
        }

        $existingMachines = m_plan_machine::where('work_order_id', $workOrderId)
            ->pluck('id');

        $additionalMachines = m_plan_machine::where('work_order_id', $workOrderId)
            ->get();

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

        foreach ($additionalMachines as $machine) {
            $machine->ukuran = $ukuran;
        }

        return response()->json([
            'success' => true,
            'machines' => $additionalMachines
        ]);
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

    public function view(string $id)
    {
        // $value = t_work_orders::with(['mPlanMachine', 'mPlan'])->findOrFail($id);

                // Ambil data work order beserta relasi
            $workOrder = t_work_orders::where('id', $id)
            ->with(['mPlanMachine', 'mPlan'])
            ->findOrFail($id);

        // Ambil data mesin sesuai PIC yang login & tidak null actual_qty
        $mPlanMesin = m_plan_machine::where('work_order_id', $id)
            ->where('pic_qc', auth()->user()->name)
            ->whereNotNull('actual_qty_qc')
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
        $total_actual_qty_qc = $mPlanMesin->sum('actual_qty_qc');
        $total_bs_a_qty_qc = $mPlanMesin->sum('bs_a_qty_qc');
        $total_bs_b_qty_qc = $mPlanMesin->sum('bs_b_qty_qc');
        $total_bs_c_qty_qc = $mPlanMesin->sum('bs_c_qty_qc');
        $total_majun_gram_qc = $mPlanMesin->sum('majun_gram_qc');
        

        // Kirim semua data ke view
        return view('admin/qc.view', compact(
            'workOrder',
            'productSizes',
            'mPlanMesin',
            'total_actual_qty_qc',
            'total_bs_a_qty_qc',
            'total_bs_b_qty_qc',
            'total_bs_c_qty_qc',
            'total_majun_gram_qc'
        ));
    }
    

    public function prosesPerbaharui(Request $request)
    {
        DB::beginTransaction();
        try {
            $workOrderId = $request->input('work_order_id');
            $planMachineIds = $request->input('plan_machine_id');
            $pics = $request->input('pic_qc') ?? [];

            // Hapus data perencanaan yang lama
            m_perencanaan::where('work_order_id', $workOrderId)->delete();

            $picTotals = [];
            $totalActualQty = 0;
            $totalBsAQty = 0;
            $totalBsBQty = 0;
            $totalBsCQty = 0;
            $totalMajunGram = 0;

            $workOrder = t_work_orders::findOrFail($workOrderId);
            $planId = 0;

            $existingPlanMachine = m_plan_machine::where('work_order_id', $workOrderId)->first();
            if ($existingPlanMachine) {
                $planId = $existingPlanMachine->plan_id;
            }

            if (!empty($planMachineIds)) {
                foreach ($planMachineIds as $index => $machineId) {
                    if (empty($machineId)) continue;

                    $tanggalQc = $request->input("tanggal_qc.{$machineId}") ?? null;
                    $actualQtyQc = $request->input("actual_qty_qc.{$machineId}") ?? 0;
                    $bsAQty = $request->input("bs_a_qty_qc.{$machineId}") ?? 0;
                    $bsBQty = $request->input("bs_b_qty_qc.{$machineId}") ?? 0;
                    $bsCQty = $request->input("bs_c_qty_qc.{$machineId}") ?? 0;
                    $majunGram = $request->input("majun_gram_qc.{$machineId}") ?? 0;
                    $ukuran = $request->input("ukuran.{$machineId}") ?? '0 x 0';
                    $pic = isset($pics[$machineId]) ? $pics[$machineId] : '';

                    $isNewRow = is_string($machineId) && strpos($machineId, 'new_') === 0;

                    if ($isNewRow) {
                        $newPlanMachine = new m_plan_machine();
                        $newPlanMachine->plan_id = $planId;
                        $newPlanMachine->work_order_id = $workOrderId;
                        $newPlanMachine->machine_id = 0;
                        $newPlanMachine->pic_qc = $pic;
                        $newPlanMachine->tanggal_qc = $tanggalQc;
                        $newPlanMachine->actual_qty_qc = $actualQtyQc;
                        $newPlanMachine->bs_a_qty_qc = $bsAQty;
                        $newPlanMachine->bs_b_qty_qc = $bsBQty;
                        $newPlanMachine->bs_c_qty_qc = $bsCQty;
                        $newPlanMachine->majun_gram_qc = $majunGram;
                        $newPlanMachine->ukuran = $ukuran;
                        $newPlanMachine->created_at = now();
                        $newPlanMachine->updated_at = now();
                        $newPlanMachine->save();

                        // Use the new ID for further operations
                        $machineId = $newPlanMachine->id;
                    } else {
                        // Update existing plan_machine
                        $planMachine = m_plan_machine::find($machineId);
                        if ($planMachine) {
                            $planMachine->pic_qc = $pic;
                            $planMachine->tanggal_qc = $tanggalQc;
                            $planMachine->actual_qty_qc = $actualQtyQc;
                            $planMachine->bs_a_qty_qc = $bsAQty;
                            $planMachine->bs_b_qty_qc = $bsBQty;
                            $planMachine->bs_c_qty_qc = $bsCQty;
                            $planMachine->majun_gram_qc = $majunGram;
                            $planMachine->ukuran = $ukuran;
                            $planMachine->updated_at = now();
                            $planMachine->save();

                            $planId = $planMachine->plan_id;
                        }
                    }

                    $perencanaan = new m_perencanaan();
                    $perencanaan->plan_id = $planId;
                    $perencanaan->work_order_id = $workOrderId;
                    $perencanaan->machine_id = $machineId;
                    $perencanaan->pic_qc = $pic;
                    $perencanaan->tanggal_qc = $tanggalQc;
                    $perencanaan->actual_qty_qc = $actualQtyQc;
                    $perencanaan->bs_a_qty_qc = $bsAQty;
                    $perencanaan->bs_b_qty_qc = $bsBQty;
                    $perencanaan->bs_c_qty_qc = $bsCQty;
                    $perencanaan->majun_gram_qc = $majunGram;
                    $perencanaan->ukuran = $ukuran;
                    $perencanaan->created_at = now();
                    $perencanaan->updated_at = now();
                    $perencanaan->save();
                }
            }

            // Update total pada work order
            $workOrder = t_work_orders::findOrFail($workOrderId);
            $workOrder->total_actual_qty_qc = $request->total_actual_qty_qc;
            $workOrder->total_bs_a_qty_qc = $request->total_bs_a_qty_qc;
            $workOrder->total_bs_b_qty_qc = $request->total_bs_b_qty_qc;
            $workOrder->total_bs_c_qty_qc = $request->total_bs_c_qty_qc;
            $workOrder->total_majun_gram_qc = $request->total_majun_gram_qc;
            $workOrder->save();


            DB::commit();
            return redirect('/admin/qc_show')->with('success', 'Data QC berhasil diperbarui.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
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

        return view('admin/qc.update', compact('order', 'productSizes'));
    }





    public function inputPerencanaan(Request $request)
    {
        // Validasi input
        $request->validate([
            'status' => 'required|array',
            'status.*' => 'required|string',
            'qc' => 'required|array',
            'qc.*' => 'required|numeric|min:0',
            'work_order_code' => 'required|array',
            'work_order_code.*' => 'required|string',
            'tanggal_perencanaan' => 'required|array',
            'tanggal_perencanaan.*' => 'required|date',
        ]);

        // Hitung total actual qty QC
        $totalActualQtyQC = array_sum($request->qc);
        $workOrderCodes = $request->work_order_code;
        $qcValues = $request->qc;

        // Simpan data ke dalam m_perencanaan dan update t_work_orders
        foreach ($workOrderCodes as $index => $workOrderCode) {
            $qcQty = (float) $qcValues[$index] ?? 0;

            // Simpan ke dalam m_perencanaan
            m_perencanaan::create([
                'production_plan_id' => 1, // Sesuaikan dengan data yang benar
                'status' => $request->status[$index],
                'tanggal_perencanaan' => $request->tanggal_perencanaan[$index],
                'actual_qty_knitting' => 0,
                'total_actual_qty_knitting' => 0,
                'actual_qty_qc' => $qcQty,
                'total_actual_qty_qc' => $totalActualQtyQC,
                'actual_qty_sewing' => 0,
                'total_actual_qty_sewing' => 0,
                'actual_qty_setting' => 0,
                'total_actual_qty_setting' => 0,
                'actual_qty_lipatan' => 0,
                'total_actual_qty_lipatan' => 0,
                'actual_qty_packing' => 0,
                'total_actual_qty_packing' => 0,
            ]);

            // Update total_actual_qty_qc di t_work_orders
            DB::table('t_work_orders')
                ->where('work_order_code', $workOrderCode)
                ->update([
                    'total_actual_qty_qc' => DB::raw("total_actual_qty_qc + $qcQty")
                ]);
        }


        return redirect()->route('qc.detail')->with('success', 'Data perencanaan berhasil disimpan.');
    }

    public function store(Request $req)
        {
            // Log untuk memeriksa payload
            Log::info('Payload Qc', $req->all());

            // Validasi input
            $validated = $req->validate([
                'work_order_code'       => ['required','string'],
                'production_plan_id'    => ['required','integer'],
                'actual_qty_qc'   => ['required','numeric','min:0'],
                'bs_a_qty_qc'              => ['nullable','numeric','min:0'],
                'bs_b_qty_qc'              => ['nullable','numeric','min:0'],
                'bs_c_qty_qc'              => ['nullable','numeric','min:0'],
                'majun_gram_qc'            => ['nullable','numeric','min:0'],
                'tanggal_qc'      => ['required','date'],
                'pic'                   => ['nullable','array'],
                'check_in_qc'     => ['required','date_format:H:i'],
                'check_out_qc'    => ['required','date_format:H:i','after_or_equal:check_in_qc'],
            ]);

            // Simpan atau update data pada tabel m_plan_machine
            m_plan_machine::updateOrCreate(
                ['id' => $req->row_id], // Jika ada row_id, maka update
                [
                    'plan_id'            => $req->plan_id,
                    'production_plan_id' => $req->production_plan_id,
                    'work_order_code'    => $req->work_order_code,
                    'work_order_id'      => $req->work_order_id,
                    'machine_id'         => $req->machine_id,
                    'tanggal_qc'   => $req->tanggal_qc,
                    'check_in_qc'  => $req->check_in_qc,
                    'check_out_qc' => $req->check_out_qc,
                    'actual_qty_qc' => $req->actual_qty_qc,
                    'bs_a_qty_qc'           => $req->bs_a_qty_qc,          // Pastikan data ini masuk
                    'bs_b_qty_qc'           => $req->bs_b_qty_qc,          // Pastikan data ini masuk
                    'bs_c_qty_qc'           => $req->bs_c_qty_qc,          // Pastikan data ini masuk
                    'majun_gram_qc'         => $req->majun_gram_qc,        // Pastikan data ini masuk
                    'pic_qc'                => auth()->user()->name
                        // PIC menggunakan nama user yang login
                ]
            );

            // Hitung total untuk WO berdasarkan work_order_code
            $totals = m_plan_machine::where('work_order_code', $req->work_order_code)
                ->selectRaw('
                    SUM(actual_qty_qc) as total_actual_qty_qc,
                    SUM(bs_a_qty_qc) as total_bs_a_qty_qc,
                    SUM(bs_b_qty_qc) as total_bs_b_qty_qc,
                    SUM(bs_c_qty_qc) as total_bs_c_qty_qc,
                    SUM(majun_gram_qc) as total_majun_gram_qc
                ')
                ->first(); // Mengambil hasil perhitungan total

            // Update atau create data pada tabel t_work_orders
            t_work_orders::updateOrCreate(
                ['work_order_code' => $req->work_order_code],
                [
                    'plan_id'            => $req->plan_id,
                    'production_plan_id' => $req->production_plan_id,
                    'total_actual_qty_qc'   => $totals->total_actual_qty_qc,
                    'total_bs_a_qty_qc'     => $totals->total_bs_a_qty_qc,   // Memasukkan total bs_a_qty
                    'total_bs_b_qty_qc'     => $totals->total_bs_b_qty_qc,   // Memasukkan total bs_b_qty
                    'total_bs_c_qty_qc'     => $totals->total_bs_c_qty_qc,   // Memasukkan total bs_c_qty
                    'total_majun_gram_qc'   => $totals->total_majun_gram_qc  // Memasukkan total majun_gram
                ]
            );

            // Redirect ke halaman detail knitting dengan pesan sukses
            return redirect()->route('qc.detail')->with('success', 'Data QC berhasil disimpan.');
        }

        public function edit($id)
        {
            $order = t_work_orders::with(['mPlanMachine', 'mPlan'])->findOrFail($id);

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
    
            return view('admin/qc.edit', compact('order', 'productSizes'));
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
            ->select('id', 'machine_id', 'pic', 'actual_qty_qc') // ganti actual_qty_knitting ke qc
            ->get();

        // Jika tidak ada data PIC, buat default satu PIC
        if ($machinePics->isEmpty()) {
            $machinePics = collect([
                (object)[
                    'id' => null,
                    'machine_id' => null,
                    'pic' => 'Tryawan',
                    'actual_qty_qc' => null // sesuaikan juga disini
                ]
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
                    'body2' => $body2,
                    'body1' => $body1,
                ];
            })
            ->toArray();

        return view('admin/qc.create', compact('t_work_orders', 'productSizes', 'machinePics'));
    }

    public function updateKnittingStatus($id)
    {
        $order = m_work_order_qc::findOrFail($id);
        $order->actual_qty_knitting = $order->total_qty_plan; // Misalnya setelah knitting selesai
        $order->save();

        return redirect()->back()->with('success', 'Proses Knitting selesai.');
    }

    public function update(Request $request, string $id)
    {
        $m_work_order_qc = [
            'qty_plan' => $request->input('qty_plan'),
            'bs_a_qty_qc' => $request->input('bs_a_qty_qc'),
            'bs_b_qty_qc' => $request->input('bs_b_qty_qc'),
            'bs_c_qty_qc' => $request->input('bs_c_qty_qc'),
            'majun_gram_qc' => $request->input('majun_gram_qc'),
        ];

        $m_work_order_qc = m_work_order_qc::where('id', $id)->update($m_work_order_qc);
        return redirect()->route('qc.detail')->with('success', 'Data Berhasil Diubah');
    }

    public function size($id, $process)
    {

        return view('admin/knitting.create', compact('t_work_orders'));
    }
}
