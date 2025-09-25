<?php

namespace App\Http\Controllers\ProductionDetails;

use App\Http\Controllers\Controller;
use App\Models\ProductionPlansDetails\t_production_plans_details;
use Illuminate\Http\Request;

class ProductionDetailsController extends Controller
{
    public function index()
    {
        return view('admin/productionplans.create');
    }

    public function store(Request $request)
    {
        $t_production_plans_details = [
            'product_name'=>$request->input('product_name'),
            'product_barcode'=>$request->input('product_barcode'),
            'quantity'=>$request->input('quantity'),
            'notes'=>$request->input('notes'),
        ];

        $t_production_plans_details = t_production_plans_details::create($t_production_plans_details);
        return redirect()->route('knitting.detail')->with('success','Data Berhasil Disimpan');
    }

   
}
