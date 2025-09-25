<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Master\Product;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function search(Request $request)
    {
        try {
            $query = $request->get('query', '');
            $supplierId = $request->get('supplier_id');

            $products = Product::where('supplier_id', $supplierId)
                ->when($query, function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                        ->orWhere('type', 'like', "%{$query}%");
                })
                // ->where('stock', '>', 0)
                ->get();

            return response()->json([
                'success' => true,
                'data' => $products
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error searching products: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Find a product by barcode
     */
    public function getProducts(Request $request)
    {
        try {
            $products = Product::where('set_buy', 1)
                ->where('status', 'Active')
                ->select('id', 'name', 'type', 'barcode')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $products
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Find a product by barcode
     */
    public function getSellProducts(Request $request)
    {
        try {
            $products = Product::where('set_sell', 1)
                ->where('status', 'Active') 
                ->select('id', 'name', 'type', 'barcode')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $products
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Find a product by barcode
     */
    public function findByBarcode($barcode)
    {
        $product = Product::where('barcode', $barcode)
            ->first();

        if ($product) {
            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'barcode' => $product->barcode,
                    'name' => $product->name,
                    'price' => $product->cogs,
                    'price_sell' => $product->price_sell,
                    'cogs' => $product->cogs,
                    'quantity' => $product->quantity,
                    'stock' => $product->stock
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Produk dengan barcode ' . $barcode . ' tidak ditemukan'
        ]);
    }
}
