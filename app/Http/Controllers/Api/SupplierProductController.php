<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Master\Product;
use Illuminate\Http\Request;

class SupplierProductController extends Controller
{
    public function products($supplierId)
    {
        try {
            $products = Product::where('supplier_id', $supplierId)->get();

            return response()->json([
                'success' => true,
                'data' => $products
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error fetching supplier products: ' . $e->getMessage()
            ], 500);
        }
    }
}
