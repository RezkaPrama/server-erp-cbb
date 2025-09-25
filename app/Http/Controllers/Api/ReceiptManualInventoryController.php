<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InventoryReceivingResource;
use Illuminate\Http\Request;
use Modules\ReceiptManualInventory\Entities\InventoryReceiving;
use Modules\ReceiptManualInventory\Entities\InventoryReceivingDetails;

class ReceiptManualInventoryController extends Controller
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
            $inventoryReceiving = InventoryReceiving::with(['details'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => new InventoryReceivingResource($inventoryReceiving),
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
            $inventory_receiving = InventoryReceiving::findOrFail($id);
            $inventory_receiving_detail = InventoryReceivingDetails::where('inv_receiving_id', $id)
                ->join('m_product', 'm_product.id', '=', 't_inventory_receiving_detail.id_product')
                ->select(
                    't_inventory_receiving_detail.*',
                    'm_product.stock',
                    'm_product.id_uom as unit'
                )
                ->get();

            return response()->json([
                'success' => true,
                'inventory_receiving' => $inventory_receiving,
                'inventory_receiving_detail' => $inventory_receiving_detail
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving purchase details: ' . $e->getMessage()
            ], 500);
        }
    }
}
