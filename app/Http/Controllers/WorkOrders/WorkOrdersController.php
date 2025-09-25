<?php

namespace App\Http\Controllers\WorkOrders;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\WorkOrders\t_work_orders;
use App\Models\MPlanMachine\m_plan_machine;

class WorkOrdersController extends Controller
{
    public function index()
    {
        $workOrders = DB::table('t_work_orders')->get();
       return view('admin/workorders.detail', compact('workOrders'));
    }

  
    public function show()
    {
        $t_work_orders = t_work_orders::with('planMachine')->get();
        return view('admin/workorders.detail', compact('t_work_orders'));
    }

    public function tampil($id)
    {
        $workOrder = DB::table('t_work_orders')->where('id', $id)->first();
        return view('admin/knitting.edit', compact('workOrder'));
    }

    public function updateTotals(Request $request)
    {
    $request->validate([
        'work_order_code' => 'required|string|exists:t_work_orders,work_order_code',
        'total_actual_qty' => 'required|numeric',
        'total_bs_a_qty' => 'required|numeric',
        'total_bs_b_qty' => 'required|numeric',
        'total_bs_c_qty' => 'required|numeric',
        'total_majun_gram' => 'required|numeric',
    ]);

    // Update data di t_work_orders
    $workOrder = t_work_orders::where('work_order_code', $request->work_order_code)->first();
    if ($workOrder) {
        $workOrder->update([
            'total_actual_qty' => $request->total_actual_qty,
            'total_bs_a_qty' => $request->total_bs_a_qty,
            'total_bs_b_qty' => $request->total_bs_b_qty,
            'total_bs_c_qty' => $request->total_bs_c_qty,
            'total_majun_gram' => $request->total_majun_gram,
        ]);
    } else {
        return response()->json(['error' => 'Work Order tidak ditemukan'], 404);
    }

    return response()->json(['message' => 'Total berhasil diperbarui']);
    }

    public function ukuran($id)
    {
    
               $t_work_orders = t_work_orders::with(['manufacturePlan', 'details'])->findOrFail($id);
               $m_plan_machine = m_plan_machine::where('work_id', $id)->get();
       
               // Get product IDs from work order details
               $productIds = $t_work_orders->details->pluck('id_product')->toArray();
       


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

                   return view('admin/knitting.create', [
                    't_work_orders' => $t_work_orders,
                    'm_plan_machine' => $m_plan_machine,
                    'productSizes' => $productSizes
                ]);
    }
   
}
