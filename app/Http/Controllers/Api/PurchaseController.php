<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PurchaseResource;
use Illuminate\Http\Request;
use Modules\Purchase\Entities\Purchase;
use Modules\Purchase\Entities\PurchaseDetail;

class PurchaseController extends Controller
{
    /**
     * Get purchase details by ID
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $purchase = Purchase::with(['purchaseDetails', 'supplier'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => new PurchaseResource($purchase),
                'message' => 'Purchase data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving purchase data: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getDetails($id)
    {
        try {
            $purchase = Purchase::findOrFail($id);
            $purchase_details = PurchaseDetail::where('purchase_id', $id)
                ->join('m_product', 'm_product.id', '=', 't_manufacture_purchases_details.product_id')
                ->select(
                    't_manufacture_purchases_details.*',
                    'm_product.stock',
                    'm_product.id_uom as unit'
                )
                ->get();

            return response()->json([
                'success' => true,
                'purchase' => $purchase,
                'purchase_details' => $purchase_details
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving purchase details: ' . $e->getMessage()
            ], 500);
        }
    }
}
