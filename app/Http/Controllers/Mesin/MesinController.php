<?php

namespace App\Http\Controllers\Mesin;


use Illuminate\Support\Facades\Log;
use App\Models\Mesin\m_mc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\TypeMesin\m_mc_line;
use App\Http\Controllers\Controller;

class MesinController extends Controller
{
    public function index()
    {
       
        $mesins = m_mc::with('mcLine')->get();
        return view('admin/productionplans.create');
    }

    public function getMesinDetails(Request $request)
        {
            $mesinId = $request->input('mesin_id');

            if (!$mesinId) {
                return response()->json(['error' => 'ID mesin tidak ditemukan'], 400);
            }

            $mesin = DB::table('m_mc')
                ->join('m_mc_line', 'm_mc.id_mc_line', '=', 'm_mc_line.id')
                ->where('m_mc.id', $mesinId)
                ->select('m_mc.name', 'm_mc_line.type_mc', 'm_mc_line.capacity', 'm_mc_line.rpm', 'm_mc_line.target')
                ->first();

            Log::info($mesin); // LOG DATA KE STORAGE/LOGS

            if (!$mesin) {
                return response()->json(['error' => 'Mesin tidak ditemukan'], 404);
            }

            return response()->json(['mesin' => $mesin]);
        }

        public function getMesinData()
        {
            $mesinData = DB::table('m_mc')
                ->join('m_mc_line', 'm_mc.id_mc_line', '=', 'm_mc_line.id')
                ->select('m_mc.name as nama_mesin', 'm_mc_line.type_mc', 'm_mc_line.capacity', 'm_mc_line.rpm', 'm_mc_line.target')
                ->get();
        
            return response()->json($mesinData);
        }

        public function show()
        {
            $mesins = DB::table('m_mc')
            ->join('m_mc_line', 'm_mc.id_mc_line', '=', 'm_mc_line.id')
            ->select('m_mc.name', 'm_mc_line.type_mc', 'm_mc_line.capacity', 'm_mc_line.rpm', 'm_mc_line.target')
            ->get();
    
            dd($mesins->toArray()); // Cek apakah data sudah ada
        
            return view('admin/productionplans.create', compact('mesins'));
        }

   
    

}
