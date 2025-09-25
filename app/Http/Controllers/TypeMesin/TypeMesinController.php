<?php

namespace App\Http\Controllers\TypeMesin;

use Log;
use Illuminate\Http\Request;
use App\Models\TypeMesin\m_mc_line;
use App\Http\Controllers\Controller;

class TypeMesinController extends Controller
{
    public function index()
    {
        return view('/admin/productionplans.create');
    }

    public function getMachineDetails(Request $request)
    {
       // Debugging: Cek apakah request masuk
       \Log::info('Mesin dipilih: ' . $request->name);

       // Ambil data mesin berdasarkan akronim_product
       $machine = m_mc_line::where('akronim_product', $request->name)->first();

       // Jika data ditemukan, kembalikan sebagai JSON
       if ($machine) {
           return response()->json([
               'type_mesin' => $machine->type_mc,
               'kapasitas_mesin' => $machine->capacity
           ]);
       }

       // Jika tidak ditemukan
       return response()->json(['error' => 'Mesin tidak ditemukan'], 404);
   }
}


