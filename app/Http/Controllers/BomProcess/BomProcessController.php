<?php

namespace App\Http\Controllers\BomProcess;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class BomProcessController extends Controller
{
    public function index()
    {
        return view('admin/productionplans.create');
    }

    public function getBOMProcess(Request $request)
    {
        $productName = $request->input('name');

        if (!$productName) {
            return response()->json(['error' => 'Produk tidak ditemukan'], 400);
        }

        $bomProcesses = DB::table('m_bom_process')
            ->join('m_bom_items', 'm_bom_process.id_process', '=', 'm_bom_items.id')
            ->where('m_bom_items.name', $productName)
            ->select('m_bom_process.name')
            ->get();

        return response()->json(['processes' => $bomProcesses]);
    }
}
