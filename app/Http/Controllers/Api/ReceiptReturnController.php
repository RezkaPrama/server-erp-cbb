<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InventoryReceivingResource;
use App\Http\Resources\InventoryReceivingReturnResource;
use Illuminate\Http\Request;
use Modules\ReceiptManualInventory\Entities\InventoryReceiving;
use Modules\ReceiptManualInventory\Entities\InventoryReceivingDetails;
use Modules\ReceiptReturnInventory\Entities\InventoryReceivingReturn;
use Modules\ReceiptReturnInventory\Entities\InventoryReceivingReturnDetails;

class ReceiptReturnController extends Controller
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
            $receiptReturn = InventoryReceivingReturn::with(['details', 'warehouse'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => new InventoryReceivingReturnResource($receiptReturn),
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
            $receipt_return = InventoryReceivingReturn::findOrFail($id);
            $receipt_return_details = InventoryReceivingReturnDetails::where('inv_receiving_return_id', $id)
                ->join('m_product', 'm_product.id', '=', 't_inventory_receiving_return_detail.id_product')
                ->select(
                    't_inventory_receiving_return_detail.*',
                    'm_product.quantity AS quantity'
                )
                ->get();

            return response()->json([
                'success' => true,
                'receipt_return' => $receipt_return,
                'receipt_return_details' => $receipt_return_details
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving purchase details: ' . $e->getMessage()
            ], 500);
        }
    }
}
