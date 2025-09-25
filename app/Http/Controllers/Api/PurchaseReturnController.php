<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PurchaseReturnResource;
use Illuminate\Http\Request;
use Modules\PurchaseReturn\Entities\PurchaseReturn;
use Modules\PurchaseReturn\Entities\PurchaseReturnDetails;

class PurchaseReturnController extends Controller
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
            $purchaseReturn = PurchaseReturn::with(['purchaseReturnDetails', 'supplier'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => new PurchaseReturnResource($purchaseReturn),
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
            $purchase_return = PurchaseReturn::findOrFail($id);
            $purchase_return_details = PurchaseReturnDetails::where('purchase_return_id', $id)
                ->join('m_product', 'm_product.id', '=', 't_manufacture_purchase_return_details.product_id')
                ->select(
                    't_manufacture_purchase_return_details.*',
                    'm_product.stock',
                    'm_product.id_uom as unit'
                )
                ->get();

            return response()->json([
                'success' => true,
                'purchase' => $purchase_return,
                'purchase_details' => $purchase_return_details
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving purchase details: ' . $e->getMessage()
            ], 500);
        }
    }
}
