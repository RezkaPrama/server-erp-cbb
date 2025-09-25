<?php

namespace App\Http\Controllers\Spesifikasi;

use App\Http\Controllers\Controller;
use App\Models\Spesifikasi\t_bom_spk;
use Illuminate\Http\Request;

class SpesifikasiController extends Controller
{
    public function index()
    {
        return view('admin/productionplans.create');
    }

    public function store(Request $request)
    {
        $t_bom_spk = [
        'id_prod_plan'=>$request->input('id_prod_plan'),
        'karet_1_panjang'=>$request->input('karet_1_panjang'),
        'karet_1_putaran'=>$request->input('karet_1_putaran'),
        'karet_1_lebar'=>$request->input('karet_1_lebar'),
        'karet_1_tarikan'=>$request->input('karet_1_tarikan'),
        'karet_2_panjang'=>$request->input('karet_2_panjang'),
        'karet_2_putaran'=>$request->input('karet_2_putaran'),
        'karet_2_lebar'=>$request->input('karet_2_lebar'),
        'karet_2_tarikan'=>$request->input('karet_2_lebar'),
        'body_1_panjang'=>$request->input('karet_2_lebar'),
        'body_1_putaran'=>$request->input('body_1_putaran'),
        'body_1_lebar'=>$request->input('body_1_lebar'),
        'body_1_tarikan'=>$request->input('body_1_tarikan'),
        'body_2_panjang'=>$request->input('body_2_panjang'),
        'body_2_putaran'=>$request->input('body_2_putaran'),
        'body_2_lebar'=>$request->input('body_2_lebar'),
        'body_2_tarikan'=>$request->input('body_2_lebar'),
        ];

        $t_bom_spk = t_bom_spk::create($t_bom_spk);
        return redirect()->route('knitting.detail')->with('success','Data Berhasil Disimpan');
    }
}
