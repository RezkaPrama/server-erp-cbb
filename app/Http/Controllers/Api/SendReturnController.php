<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InventorySendReturnResource;
use Illuminate\Http\Request;
use Modules\SendReturnInventory\Entities\InventorySendReturn;
use Modules\SendReturnInventory\Entities\InventorySendReturnDetail;

class SendReturnController extends Controller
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
            $sendReturn = InventorySendReturn::with(['details', 'customer', 'employee', 'jenisBarang'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => new InventorySendReturnResource($sendReturn),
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
            $send_return = InventorySendReturn::findOrFail($id);
            $send_return_details = InventorySendReturnDetail::where('inv_send_return_id', $id)
                ->join('m_product', 'm_product.id', '=', 't_inventory_send_return_detail.id_product')
                ->select(
                    't_inventory_send_return_detail.*',
                    'm_product.quantity AS quantity'
                )
                ->get();

            return response()->json([
                'success' => true,
                'send_return' => $send_return,
                'send_return_details' => $send_return_details
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving purchase details: ' . $e->getMessage()
            ], 500);
        }
    }
}
