<?php

namespace App\Http\Controllers\WorkOrderPacking;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\WorkOrders\t_work_orders;
use App\Models\MPlanMachine\m_plan_machine;
use App\Models\Perencanaan\m_perencanaan;
use App\Models\WorkOrderPacking\m_work_order_packing;
use Exception;



class WorkOrderPackingController extends Controller
{
   
    public function show()
    {
        return view('admin/packing.detail')->with('m_work_order_packing',m_work_order_packing::all());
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
                $body2Value = $productSize->body_2_panjang_HT_168 ?: $productSize->body_2_panjang_DK_168;
                $body1Value = $productSize->body_1_panjang_HT_168 ?: $productSize->body_1_panjang_DK_168;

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
                    'id' => 'new_' . time(),
                    'pic_packing' => '', // Mengganti PIC lipatan dengan PIC packing
                    'ukuran' => $ukuran,
                    'actual_qty_packing' => '0.00', // Mengganti qty lipatan dengan qty packing
                    'bs_a_qty_packing' => '0.00',
                    'bs_b_qty_packing' => '0.00',
                    'bs_c_qty_packing' => '0.00',
                    'majun_gram_packing' => '0.00',
                ]
            ]
        ]);
    }

    $additionalMachines = m_plan_machine::where('work_order_id', $workOrderId)->get();

    $workOrder = t_work_orders::with('details')->find($workOrderId);
    $productId = $workOrder?->details->first()?->id_product;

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
            $body2Value = $productSize->body_2_panjang_HT_168 ?: $productSize->body_2_panjang_DK_168;
            $body1Value = $productSize->body_1_panjang_HT_168 ?: $productSize->body_1_panjang_DK_168;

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

    public function prosesPerbaharui(Request $request)
{
    DB::beginTransaction();
    try {
        $workOrderId = $request->input('work_order_id');
        $planMachineIds = $request->input('plan_machine_id');
        $pics = $request->input('pic_packing') ?? [];

        // Hapus data perencanaan yang lama
        m_perencanaan::where('work_order_id', $workOrderId)->delete();

        $workOrder = t_work_orders::findOrFail($workOrderId);
        $planId = 0;

        $existingPlanMachine = m_plan_machine::where('work_order_id', $workOrderId)->first();
        if ($existingPlanMachine) {
            $planId = $existingPlanMachine->plan_id;
        }

        if (!empty($planMachineIds)) {
            foreach ($planMachineIds as $index => $machineId) {
                if (empty($machineId)) continue;

                $tanggalPacking = $request->input("tanggal_packing.{$machineId}") ?? null;
                $actualQtyPacking = $request->input("actual_qty_packing.{$machineId}") ?? 0;
                $bsAQty = $request->input("bs_a_qty_packing.{$machineId}") ?? 0;
                $bsBQty = $request->input("bs_b_qty_packing.{$machineId}") ?? 0;
                $bsCQty = $request->input("bs_c_qty_packing.{$machineId}") ?? 0;
                $majunGram = $request->input("majun_gram_packing.{$machineId}") ?? 0;
                $ukuran = $request->input("ukuran.{$machineId}") ?? '0 x 0';
                $pic = isset($pics[$machineId]) ? $pics[$machineId] : '';

                $isNewRow = is_string($machineId) && strpos($machineId, 'new_') === 0;

                if ($isNewRow) {
                    $newPlanMachine = new m_plan_machine();
                    $newPlanMachine->plan_id = $planId;
                    $newPlanMachine->work_order_id = $workOrderId;
                    $newPlanMachine->machine_id = 0;
                    $newPlanMachine->pic_packing = $pic;
                    $newPlanMachine->tanggal_packing = $tanggalPacking;
                    $newPlanMachine->actual_qty_packing = $actualQtyPacking;
                    $newPlanMachine->bs_a_qty_packing = $bsAQty;
                    $newPlanMachine->bs_b_qty_packing = $bsBQty;
                    $newPlanMachine->bs_c_qty_packing = $bsCQty;
                    $newPlanMachine->majun_gram_packing = $majunGram;
                    $newPlanMachine->ukuran = $ukuran;
                    $newPlanMachine->created_at = now();
                    $newPlanMachine->updated_at = now();
                    $newPlanMachine->save();

                    $machineId = $newPlanMachine->id;
                } else {
                    $planMachine = m_plan_machine::find($machineId);
                    if ($planMachine) {
                        $planMachine->pic_packing = $pic;
                        $planMachine->tanggal_packing = $tanggalPacking;
                        $planMachine->actual_qty_packing = $actualQtyPacking;
                        $planMachine->bs_a_qty_packing = $bsAQty;
                        $planMachine->bs_b_qty_packing = $bsBQty;
                        $planMachine->bs_c_qty_packing = $bsCQty;
                        $planMachine->majun_gram_packing = $majunGram;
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
                $perencanaan->pic_packing = $pic;
                $perencanaan->tanggal_packing = $tanggalPacking;
                $perencanaan->actual_qty_packing = $actualQtyPacking;
                $perencanaan->bs_a_qty_packing = $bsAQty;
                $perencanaan->bs_b_qty_packing = $bsBQty;
                $perencanaan->bs_c_qty_packing = $bsCQty;
                $perencanaan->majun_gram_packing = $majunGram;
                $perencanaan->ukuran = $ukuran;
                $perencanaan->created_at = now();
                $perencanaan->updated_at = now();
                $perencanaan->save();
            }
        }

        // Update total pada work order
        $workOrder->total_actual_qty_packing = $request->total_actual_qty_packing;
        $workOrder->total_bs_a_qty_packing = $request->total_bs_a_qty_packing;
        $workOrder->total_bs_b_qty_packing = $request->total_bs_b_qty_packing;
        $workOrder->total_bs_c_qty_packing = $request->total_bs_c_qty_packing;
        $workOrder->total_majun_gram_packing = $request->total_majun_gram_packing;
        $workOrder->save();

        DB::commit();
        return redirect('/admin/packing_show')->with('success', 'Data Packing berhasil diperbarui.');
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
    
        return view('admin/packing.update', compact('order', 'productSizes'));
    }



    public function view(string $id)
    {
                // Ambil data work order beserta relasi
            $workOrder = t_work_orders::where('id', $id)
            ->with(['mPlanMachine', 'mPlan'])
            ->findOrFail($id);
    
        // Ambil data mesin sesuai PIC yang login & tidak null actual_qty
        $mPlanMesin = m_plan_machine::where('work_order_id', $id)
            ->where('pic_packing', auth()->user()->name)
            ->whereNotNull('actual_qty_packing')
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
        $total_actual_qty_packing = $mPlanMesin->sum('actual_qty_packing');
        $total_bs_a_qty_packing = $mPlanMesin->sum('bs_a_qty_packing');
        $total_bs_b_qty_packing = $mPlanMesin->sum('bs_b_qty_packing');
        $total_bs_c_qty_packing = $mPlanMesin->sum('bs_c_qty_packing');
        $total_majun_gram_packing = $mPlanMesin->sum('majun_gram_packing');
        
    
        // Kirim semua data ke view
        return view('admin/packing.view', compact(
            'workOrder',
            'productSizes',
            'mPlanMesin',
            'total_actual_qty_packing',
            'total_bs_a_qty_packing',
            'total_bs_b_qty_packing',
            'total_bs_c_qty_packing',
            'total_majun_gram_packing'
        ));
    }
  


    public function inputPerencanaan(Request $request)
    {
            // Validasi input
        $request->validate([
            'status' => 'required|array',
            'status.*' => 'required|string',
            'packing' => 'required|array',
            'packing.*' => 'required|numeric|min:0',
            'work_order_code' => 'required|array',
            'work_order_code.*' => 'required|string',
            'tanggal_perencanaan' => 'required|array',
            'tanggal_perencanaan.*' => 'required|date',
        ]);

        // Hitung total actual qty Packing
        $totalActualQtyPacking = array_sum($request->packing);
        $workOrderCodes = $request->work_order_code;
        $packingValues = $request->packing;

        // Simpan data ke dalam m_perencanaan dan update t_work_orders
        foreach ($workOrderCodes as $index => $workOrderCode) {
            $packingQty = (float) $packingValues[$index] ?? 0;

            // Simpan ke dalam m_perencanaan
            m_perencanaan::create([
                'production_plan_id' => 1, // Sesuaikan jika dinamis
                'status' => $request->status[$index],
                'tanggal_perencanaan' => $request->tanggal_perencanaan[$index],
                'actual_qty_knitting' => 0,
                'total_actual_qty_knitting' => 0,
                'actual_qty_qc' => 0,
                'total_actual_qty_qc' => 0,
                'actual_qty_sewing' => 0,
                'total_actual_qty_sewing' => 0,
                'actual_qty_setting' => 0,
                'total_actual_qty_setting' => 0,
                'actual_qty_lipatan' => 0,
                'total_actual_qty_lipatan' => 0,
                'actual_qty_packing' => $packingQty,
                'total_actual_qty_packing' => $totalActualQtyPacking,
            ]);

            // Update total_actual_qty_packing di t_work_orders
            DB::table('t_work_orders')
                ->where('work_order_code', $workOrderCode)
                ->update([
                    'total_actual_qty_packing' => DB::raw("total_actual_qty_packing + $packingQty")
                ]);
        }


        return redirect()->route('packing.detail')->with('success', 'Data perencanaan berhasil disimpan.');
    }

    public function store(Request $req)
{
    // Log untuk memeriksa payload
    Log::info('Payload Packing', $req->all());

    // Validasi input
    $validated = $req->validate([
        'work_order_code'       => ['required','string'],
        'production_plan_id'    => ['required','integer'],
        'actual_qty_packing'    => ['required','numeric','min:0'],
        'bs_a_qty_packing'      => ['nullable','numeric','min:0'],
        'bs_b_qty_packing'      => ['nullable','numeric','min:0'],
        'bs_c_qty_packing'      => ['nullable','numeric','min:0'],
        'majun_gram_packing'    => ['nullable','numeric','min:0'],
        'tanggal_packing'       => ['required','date'],
        'pic_packing'           => ['nullable','array'],
        'check_in_packing'      => ['required','date_format:H:i'],
        'check_out_packing'     => ['required','date_format:H:i','after_or_equal:check_in_packing'],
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
            'tanggal_packing'    => $req->tanggal_packing,
            'check_in_packing'   => $req->check_in_packing,
            'check_out_packing'  => $req->check_out_packing,
            'actual_qty_packing' => $req->actual_qty_packing,
            'bs_a_qty_packing'   => $req->bs_a_qty_packing,
            'bs_b_qty_packing'   => $req->bs_b_qty_packing,
            'bs_c_qty_packing'   => $req->bs_c_qty_packing,
            'majun_gram_packing' => $req->majun_gram_packing,
            'pic_packing'        => auth()->user()->name // PIC menggunakan nama user yang login
        ]
    );

    // Hitung total untuk WO berdasarkan work_order_code
    $totals = m_plan_machine::where('work_order_code', $req->work_order_code)
        ->selectRaw('
            SUM(actual_qty_packing) as total_actual_qty_packing,
            SUM(bs_a_qty_packing) as total_bs_a_qty_packing,
            SUM(bs_b_qty_packing) as total_bs_b_qty_packing,
            SUM(bs_c_qty_packing) as total_bs_c_qty_packing,
            SUM(majun_gram_packing) as total_majun_gram_packing
        ')
        ->first(); // Mengambil hasil perhitungan total

    // Update atau create data pada tabel t_work_orders
    t_work_orders::updateOrCreate(
        ['work_order_code' => $req->work_order_code],
        [
            'plan_id'            => $req->plan_id,
            'production_plan_id' => $req->production_plan_id,
            'total_actual_qty_packing'   => $totals->total_actual_qty_packing,
            'total_bs_a_qty_packing'     => $totals->total_bs_a_qty_packing,
            'total_bs_b_qty_packing'     => $totals->total_bs_b_qty_packing,
            'total_bs_c_qty_packing'     => $totals->total_bs_c_qty_packing,
            'total_majun_gram_packing'   => $totals->total_majun_gram_packing
        ]
    );

    // Redirect ke halaman detail packing dengan pesan sukses
    return redirect()->route('packing.detail')->with('success', 'Data Packing berhasil disimpan.');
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

        return view('admin/packing.edit', compact('order', 'productSizes'));
    }


        public function editPerencanaan($id)
        {
            // Mengambil data dari tabel t_work_orders
            $t_work_orders = DB::table('t_work_orders')->where('id', $id)->get();
        
            // Mengambil data dari t_work_order_details berdasarkan work_order_id
            $workOrderDetails = DB::table('t_work_order_details')
                ->where('work_order_id', $id)
                ->get();
        
            // Mengambil data mesin dan PIC untuk Packing dari m_plan_machine
            $machinePics = DB::table('m_plan_machine')
                ->where('work_order_id', $id)
                ->select('id', 'machine_id', 'pic_packing') // Ganti dengan pic_packing
                ->get();
        
            // Jika tidak ada data PIC, buat default satu PIC
            if ($machinePics->isEmpty()) {
                $machinePics = collect([
                    (object)['id' => null, 'machine_id' => null, 'pic_packing' => 'Tryawan'] // Default PIC untuk Packing
                ]);
            }
        
            // Mengambil daftar product_id dari work_order_details
            $productIds = collect($workOrderDetails)->pluck('id_product')->toArray();
        
            // Mengambil ukuran produk dari m_bom_spk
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
        
            // Menambahkan data ke view packing
            return view('admin/packing.create', compact('t_work_orders', 'productSizes', 'machinePics'));
        }
        
        

    public function updateLipatanStatus($id)
    {
        $order = m_work_order_packing::findOrFail($id);
        $order->actual_qty_setting = $order->total_qty_plan; // Misalnya setelah knitting selesai
        $order->save();

        return redirect()->back()->with('success', 'Proses Setting selesai.');
    }   

}
