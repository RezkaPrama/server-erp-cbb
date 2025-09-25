<?php

namespace App\Http\Controllers\BomItems;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\BomItems\m_bom_items;

class BomItemsController extends Controller
{
    public function index()
    {
        return view('admin/productionplans.create');
    }

    public function getBomItems($productId)
    {
        $bomItems = DB::table('m_bom_items')
            ->where('product_id', $productId)
            ->get();

        return response()->json($bomItems);
    }
}
