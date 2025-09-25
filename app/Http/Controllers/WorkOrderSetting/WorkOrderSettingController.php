<?php

namespace App\Http\Controllers\WorkOrderSetting;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\WorkOrders\t_work_orders;
use App\Models\MPlanMachine\m_plan_machine;
use App\Models\Perencanaan\m_perencanaan;
use App\Models\WorkOrderSetting\m_work_order_setting;
use Exception;



class WorkOrderSettingController extends Controller
{
   
    public function show()
    {
        return view('admin/setting.detail')->with('m_work_order_setting',m_work_order_setting::all());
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
                    'pic_setting' => '',
                    'ukuran' => $ukuran,
                    'actual_qty_setting' => '0.00',
                    'bs_a_qty_setting' => '0.00',
                    'bs_b_qty_setting' => '0.00',
                    'bs_c_qty_setting' => '0.00',
                    'majun_gram_setting' => '0.00',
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
        $pics = $request->input('pic_setting') ?? [];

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

                $tanggalSetting = $request->input("tanggal_setting.{$machineId}") ?? null;
                $actualQtySetting = $request->input("actual_qty_setting.{$machineId}") ?? 0;
                $bsAQty = $request->input("bs_a_qty_setting.{$machineId}") ?? 0;
                $bsBQty = $request->input("bs_b_qty_setting.{$machineId}") ?? 0;
                $bsCQty = $request->input("bs_c_qty_setting.{$machineId}") ?? 0;
                $majunGram = $request->input("majun_gram_setting.{$machineId}") ?? 0;
                $ukuran = $request->input("ukuran.{$machineId}") ?? '0 x 0';
                $pic = isset($pics[$machineId]) ? $pics[$machineId] : '';

                $isNewRow = is_string($machineId) && strpos($machineId, 'new_') === 0;

                if ($isNewRow) {
                    $newPlanMachine = new m_plan_machine();
                    $newPlanMachine->plan_id = $planId;
                    $newPlanMachine->work_order_id = $workOrderId;
                    $newPlanMachine->machine_id = 0;
                    $newPlanMachine->pic_setting = $pic;
                    $newPlanMachine->tanggal_setting = $tanggalSetting;
                    $newPlanMachine->actual_qty_setting = $actualQtySetting;
                    $newPlanMachine->bs_a_qty_setting = $bsAQty;
                    $newPlanMachine->bs_b_qty_setting = $bsBQty;
                    $newPlanMachine->bs_c_qty_setting = $bsCQty;
                    $newPlanMachine->majun_gram_setting = $majunGram;
                    $newPlanMachine->ukuran = $ukuran;
                    $newPlanMachine->created_at = now();
                    $newPlanMachine->updated_at = now();
                    $newPlanMachine->save();

                    $machineId = $newPlanMachine->id;
                } else {
                    $planMachine = m_plan_machine::find($machineId);
                    if ($planMachine) {
                        $planMachine->pic_setting = $pic;
                        $planMachine->tanggal_setting = $tanggalSetting;
                        $planMachine->actual_qty_setting = $actualQtySetting;
                        $planMachine->bs_a_qty_setting = $bsAQty;
                        $planMachine->bs_b_qty_setting = $bsBQty;
                        $planMachine->bs_c_qty_setting = $bsCQty;
                        $planMachine->majun_gram_setting = $majunGram;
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
                $perencanaan->pic_setting = $pic;
                $perencanaan->tanggal_setting = $tanggalSetting;
                $perencanaan->actual_qty_setting = $actualQtySetting;
                $perencanaan->bs_a_qty_setting = $bsAQty;
                $perencanaan->bs_b_qty_setting = $bsBQty;
                $perencanaan->bs_c_qty_setting = $bsCQty;
                $perencanaan->majun_gram_setting = $majunGram;
                $perencanaan->ukuran = $ukuran;
                $perencanaan->created_at = now();
                $perencanaan->updated_at = now();
                $perencanaan->save();
            }
        }

        // Update total pada work order
        $workOrder->total_actual_qty_setting = $request->total_actual_qty_setting;
        $workOrder->total_bs_a_qty_setting = $request->total_bs_a_qty_setting;
        $workOrder->total_bs_b_qty_setting = $request->total_bs_b_qty_setting;
        $workOrder->total_bs_c_qty_setting = $request->total_bs_c_qty_setting;
        $workOrder->total_majun_gram_setting = $request->total_majun_gram_setting;
        $workOrder->save();

        DB::commit();
        return redirect('/admin/setting_show')->with('success', 'Data Setting berhasil diperbarui.');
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
    
        return view('admin/setting.update', compact('order', 'productSizes'));
    }


    public function view(string $id)
{
            // Ambil data work order beserta relasi
        $workOrder = t_work_orders::where('id', $id)
        ->with(['mPlanMachine', 'mPlan'])
        ->findOrFail($id);

    // Ambil data mesin sesuai PIC yang login & tidak null actual_qty
    $mPlanMesin = m_plan_machine::where('work_order_id', $id)
        ->where('pic_setting', auth()->user()->name)
        ->whereNotNull('actual_qty_setting')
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
    $total_actual_qty_setting = $mPlanMesin->sum('actual_qty_setting');
    $total_bs_a_qty_setting = $mPlanMesin->sum('bs_a_qty_setting');
    $total_bs_b_qty_setting = $mPlanMesin->sum('bs_b_qty_setting');
    $total_bs_c_qty_setting = $mPlanMesin->sum('bs_c_qty_setting');
    $total_majun_gram_setting = $mPlanMesin->sum('majun_gram_setting');
    

    // Kirim semua data ke view
    return view('admin/setting.view', compact(
        'workOrder',
        'productSizes',
        'mPlanMesin',
        'total_actual_qty_setting',
        'total_bs_a_qty_setting',
        'total_bs_b_qty_setting',
        'total_bs_c_qty_setting',
        'total_majun_gram_setting'
    ));
}


    public function inputPerencanaan(Request $request)
    {
        // Validasi input
    $request->validate([
    'status' => 'required|array',
    'status.*' => 'required|string',
    'setting' => 'required|array',
    'setting.*' => 'required|numeric|min:0',
    'work_order_code' => 'required|array',
    'work_order_code.*' => 'required|string',
    'tanggal_perencanaan' => 'required|array',
    'tanggal_perencanaan.*' => 'required|date',
    ]);

    // Hitung total actual qty Setting
    $totalActualQtySetting = array_sum($request->setting);
    $workOrderCodes = $request->work_order_code;
    $settingValues = $request->setting;

    // Simpan data ke dalam m_perencanaan dan update t_work_orders
    foreach ($workOrderCodes as $index => $workOrderCode) {
        $settingQty = (float) $settingValues[$index] ?? 0;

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
        'actual_qty_setting' => $settingQty,
        'total_actual_qty_setting' => $totalActualQtySetting,
        'actual_qty_lipatan' => 0,
        'total_actual_qty_lipatan' => 0,
        'actual_qty_packing' => 0,
        'total_actual_qty_packing' => 0,
            ]);

            // Update total_actual_qty_setting di t_work_orders
            DB::table('t_work_orders')
                ->where('work_order_code', $workOrderCode)
                ->update([
                    'total_actual_qty_setting' => DB::raw("total_actual_qty_setting + $settingQty")
                ]);
        }

        
        return redirect()->route('setting.detail')->with('success', 'Data perencanaan berhasil disimpan.');
    }

    public function store(Request $req)
    {
        // Log untuk memeriksa payload
        Log::info('Payload Setting', $req->all());
    
        // Validasi input
        $validated = $req->validate([
            'work_order_code'       => ['required','string'],
            'production_plan_id'    => ['required','integer'],
            'actual_qty_setting'    => ['required','numeric','min:0'],
            'bs_a_qty_setting'      => ['nullable','numeric','min:0'],
            'bs_b_qty_setting'      => ['nullable','numeric','min:0'],
            'bs_c_qty_setting'      => ['nullable','numeric','min:0'],
            'majun_gram_setting'    => ['nullable','numeric','min:0'],
            'tanggal_setting'       => ['required','date'],
            'pic_setting'           => ['nullable','array'],
            'check_in_setting'      => ['required','date_format:H:i'],
            'check_out_setting'     => ['required','date_format:H:i','after_or_equal:check_in_setting'],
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
                'tanggal_setting'    => $req->tanggal_setting,
                'check_in_setting'   => $req->check_in_setting,
                'check_out_setting'  => $req->check_out_setting,
                'actual_qty_setting' => $req->actual_qty_setting,
                'bs_a_qty_setting'   => $req->bs_a_qty_setting,
                'bs_b_qty_setting'   => $req->bs_b_qty_setting,
                'bs_c_qty_setting'   => $req->bs_c_qty_setting,
                'majun_gram_setting' => $req->majun_gram_setting,
                'pic_setting'        => auth()->user()->name // PIC menggunakan nama user yang login
            ]
        );
    
        // Hitung total untuk WO berdasarkan work_order_code
        $totals = m_plan_machine::where('work_order_code', $req->work_order_code)
            ->selectRaw('
                SUM(actual_qty_setting) as total_actual_qty_setting,
                SUM(bs_a_qty_setting) as total_bs_a_qty_setting,
                SUM(bs_b_qty_setting) as total_bs_b_qty_setting,
                SUM(bs_c_qty_setting) as total_bs_c_qty_setting,
                SUM(majun_gram_setting) as total_majun_gram_setting
            ')
            ->first(); // Mengambil hasil perhitungan total
    
        // Update atau create data pada tabel t_work_orders
        t_work_orders::updateOrCreate(
            ['work_order_code' => $req->work_order_code],
            [
                'plan_id'            => $req->plan_id,
                'production_plan_id' => $req->production_plan_id,
                'total_actual_qty_setting'   => $totals->total_actual_qty_setting,
                'total_bs_a_qty_setting'     => $totals->total_bs_a_qty_setting,
                'total_bs_b_qty_setting'     => $totals->total_bs_b_qty_setting,
                'total_bs_c_qty_setting'     => $totals->total_bs_c_qty_setting,
                'total_majun_gram_setting'   => $totals->total_majun_gram_setting
            ]
        );
    
        // Redirect ke halaman detail setting dengan pesan sukses
        return redirect()->route('setting.detail')->with('success', 'Data Setting berhasil disimpan.');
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

        return view('admin/setting.edit', compact('order', 'productSizes'));
    }


        public function editPerencanaan($id)
{
    // Mengambil data dari tabel t_work_orders
    $t_work_orders = DB::table('t_work_orders')->where('id', $id)->get();

    // Mengambil data dari t_work_order_details berdasarkan work_order_id
    $workOrderDetails = DB::table('t_work_order_details')
        ->where('work_order_id', $id)
        ->get();

    // Mengambil data mesin dan PIC untuk Setting dari m_plan_machine
    $machinePics = DB::table('m_plan_machine')
        ->where('work_order_id', $id)
        ->select('id', 'machine_id', 'pic_setting') // Ganti dengan pic_setting
        ->get();

    // Jika tidak ada data PIC, buat default satu PIC
    if ($machinePics->isEmpty()) {
        $machinePics = collect([
            (object)['id' => null, 'machine_id' => null, 'pic_setting' => 'Tryawan'] // Default PIC untuk Setting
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

    // Menambahkan data ke view setting (ganti dari sewing.create ke setting.create)
    return view('admin/setting.create', compact('t_work_orders', 'productSizes', 'machinePics'));
}



   
    public function updateSewingStatus($id)
    {
        $order = m_work_order_setting::findOrFail($id);
        $order->actual_qty_sewing = $order->total_qty_plan; // Misalnya setelah knitting selesai
        $order->save();

        return redirect()->back()->with('success', 'Proses Sewing selesai.');
    }

    public function update(Request $request, string $id)
    {
        $m_work_order_setting = [
            'qty_plan'=>$request->input('qty_plan'),
            'bs_a_qty_setting'=>$request->input('bs_a_qty_setting'),
            'bs_b_qty_setting'=>$request->input('bs_b_qty_setting'),
            'bs_c_qty_setting'=>$request->input('bs_c_qty_setting'),
            'majun_gram_setting'=>$request->input('majun_gram_setting'),
        ];

        $m_work_order_setting = m_work_order_setting::where('id',$id)->update($m_work_order_setting);
        return redirect()->route('setting.detail')->with('success','Data Berhasil Diubah');
    }

   
}
