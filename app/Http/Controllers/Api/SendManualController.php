<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InventorySendResource;
use Illuminate\Http\Request;
use Modules\SendManualInventory\Entities\InventorySend;
use Modules\SendManualInventory\Entities\InventorySendDetails;

class SendManualController extends Controller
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
            $send = InventorySend::with(['details', 'customer', 'employee', 'jenisBarang'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => new InventorySendResource($send),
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
            $send = InventorySend::findOrFail($id);
            $send_details = InventorySendDetails::where('inv_send_id', $id)
                ->join('m_product', 'm_product.id', '=', 't_inventory_send_detail.id_product')
                ->select(
                    't_inventory_send_detail.*',
                    'm_product.quantity AS quantity'
                )
                ->get();

            return response()->json([
                'success' => true,
                'send' => $send,
                'send_details' => $send_details
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving purchase details: ' . $e->getMessage()
            ], 500);
        }
    }
}
