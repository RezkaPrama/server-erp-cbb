<?php

namespace App\Http\Controllers\ProductionPlans;


use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\Mesin\m_mc;
use Endroid\QrCode\QrCode;
use Illuminate\Http\Request;
use App\Models\Produk\m_product;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\BomItems\m_bom_items;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;
use App\Models\BomProcess\m_bom_process;
use App\Models\ProductionPlans\t_production_plans;


class ProductionPlansController extends Controller
{
   
    public function index()
    {   
        // Ambil record terakhir berdasarkan ID tertinggi
        $latestProductionPlan = t_production_plans::latest('id')->first();
        // Jika tidak ada data, set nilai default
        $latestCode = $latestProductionPlan ? $latestProductionPlan->code : 'Tidak ada data';
        $t_production_plans = m_product::where('status','Active')->where('set_sell',1)->get();
        $mesins = m_mc::all();

        return view('/admin/productionplans.create', compact('t_production_plans','latestCode', 'mesins'));
    }

    public function store(Request $request)
    {
        
        $t_production_plans = [
            'date'=>$request->input('date'),
            'code'=>$request->input('code'),
            'id_sales_order'=>$request->input('id_sales_order'),
            'id_contact'=>$request->input('id_contact'),
            'total_qty'=>$request->input('total_qty'),
            'total_hpp'=>$request->input('total_hpp'),
            'planned_date'=>$request->input('planned_date'),
            'status'=>$request->input('status'),
            'note'=>$request->input('note')
        ];

        $t_production_plans =  t_production_plans::create($t_production_plans);
        return redirect()->route('production.detail')->with('success', 'Data Berhasil Disimpan');

    }


    public function materials()
    {
        return view('/admin/productionplans.materials');
    }

    public function mesin()
    {
        return view('/admin/productionplans.mesin');
    }
    
    public function workOrder()
    {
        return view('/admin/productionplans.workorder');
    }
    
    public function spesifikasi()
    {
        return view('/admin/productionplans.spesifikasi');
    }

    public function bahanBaku()
    {
        return view('/admin/productionplans.bahanbaku');
    }

    public function table()
    {
        return view('/admin/productionplans.table');
    }

    public function javascript()
    {
        return view('/admin/productionplans.js');
    }

    public function show()
    {
        return view('/admin/productionplans.detail')->with('t_production_plans',t_production_plans::all());
    }

    public function style()
    {
        return view('/admin/productionplans.css');
    }

    public function notes(Request $request)

    {
        $t_production_plans = [
            'note'=>$request->input('note')
        ];

        $t_production_plans = t_production_plans::create($t_production_plans);
        return redirect()->route('knitting.detail')->with('success','Data Berhasil Disimpan');
    }

    public function inputProduction(Request $request)
    {
        $t_production_plans = [
            'code'=>$request->input('code'),
            'date'=>$request->input('date'),
            'planned_date'=>$request->input('planned_date'),
        ];

        $t_production_plans = t_production_plans::create($t_production_plans);
        return redirect()->route('knitting.detail')->with('success','Data Berhasil Disimpan');
    }
}
