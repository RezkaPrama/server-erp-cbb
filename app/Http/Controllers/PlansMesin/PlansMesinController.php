<?php

namespace App\Http\Controllers\PlansMesin;

use App\Http\Controllers\Controller;
use App\Models\PlansMesin\t_plans_mesin;
use Illuminate\Http\Request;

class PlansMesinController extends Controller
{
    public function index()
    {
        return view('admin/productionplans.create');
    }

    public function store(Request $request)
    {
        $t_plans_mesin = [
            'nama_mesin'=>$request->input('nama_mesin'),
            'pic_mesin'=>$request->input('pic_mesin'),
        ];

        $t_plans_mesin = t_plans_mesin::create($t_plans_mesin);
        return redirect()->route('knitting.detail')->with('success','Data Berhasil Disimpan');
    }

}
