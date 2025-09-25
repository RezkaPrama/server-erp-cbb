<?php

namespace App\Http\Controllers\WorkOrderDetails;

use App\Http\Controllers\Controller;
use App\Models\WorkOrderDetails\t_work_order_details;
use Illuminate\Http\Request;

class WorkOrderDetailsController extends Controller
{
   public function index()
   {
    return view('admin/workorderdetails.detail');
   }

   public function store(Request $request)
   {
    $t_work_order_details = [
        'work_order_id'=>$request->input('work_order_id'),
        'product_name'=>$request->input('product_name'),
        'id_product'=>$request->input('id_product'),
        'product_barcode'=>$request->input('product_barcode'),
        'qty_plan'=>$request->input('qty_plan'),
        'qty_knitting'=>$request->input('qty_knitting'),
        'qty_qc'=>$request->input('qty_qc'),
        'qty_sewing'=>$request->input('qty_sewing'),
        'qty_setting'=>$request->input('qty_setting'),
        'qty_lipatan'=>$request->input('qty_lipatan'),
        'qty_packing'=>$request->input('qty_packing'),
        'scheduled_date'=>$request->input('scheduled_date'),
        'status'=>$request->input('status'),
        'notes'=>$request->input('notes'),
        'shift'=>$request->input('shift'),
        'bs_a_qty'=>$request->input('bs_a_qty'),
        'bs_b_qty'=>$request->input('bs_b_qty'),
        'bs_c_qty'=>$request->input('bs_c_qty'),
        'majun_gram'=>$request->input('majun_gram'),
        'bs_a_qty_qc'=>$request->input('bs_a_qty_qc'),
        'bs_b_qty_qc'=>$request->input('bs_b_qty_qc'),
        'bs_c_qty_qc'=>$request->input('bs_c_qty_qc'),
        'maju_gram_qc'=>$request->input('maju_gram_qc'),
    ];

    $t_work_order_details = t_work_order_details::create($t_work_order_details);
    return redirect()->route('workorderdetails.detail')->with('success','Data Berhasil Disimpan');
   }

   public function show()
   {
    return view('admin/workorderdetails.detail')->with('t_work_order_details', t_work_order_details::all());
   }

   public function edit(Request $request, string $id)
   {
    return view('admin/workorderdetails.edit')->with('t_work_order_details', t_work_order_details::find($id));
   }

   public function update(Request $request, string $id)
   {
    $t_work_order_details = [
        'work_order_id'=>$request->input('work_order_id'),
        'product_name'=>$request->input('product_name'),
        'id_product'=>$request->input('id_product'),
        'product_barcode'=>$request->input('product_barcode'),
        'qty_plan'=>$request->input('qty_plan'),
        'qty_knitting'=>$request->input('qty_knitting'),
        'qty_qc'=>$request->input('qty_qc'),
        'qty_sewing'=>$request->input('qty_sewing'),
        'qty_setting'=>$request->input('qty_setting'),
        'qty_lipatan'=>$request->input('qty_lipatan'),
        'qty_packing'=>$request->input('qty_packing'),
        'scheduled_date'=>$request->input('scheduled_date'),
        'status'=>$request->input('status'),
        'notes'=>$request->input('notes'),
        'shift'=>$request->input('shift'),
        'bs_a_qty'=>$request->input('bs_a_qty'),
        'bs_b_qty'=>$request->input('bs_b_qty'),
        'bs_c_qty'=>$request->input('bs_c_qty'),
        'majun_gram'=>$request->input('majun_gram'),
        'bs_a_qty_qc'=>$request->input('bs_a_qty_qc'),
        'bs_b_qty_qc'=>$request->input('bs_b_qty_qc'),
        'bs_c_qty_qc'=>$request->input('bs_c_qty_qc'),
        'maju_gram_qc'=>$request->input('maju_gram_qc'),
    ];

    $t_work_order_details = t_work_order_details::where('id',$id)->update($t_work_order_details);
    return redirect()->route('knitting.detail')->with('success','Data Berhasil Diubah');
   }

   public function destroy(string $id)
   {
    $t_work_order_details = t_work_order_details::where('id',$id)->delete();
    return redirect()->route('knitting.detail')->with('success','Data Berhasil Dihapus');
   }
}
