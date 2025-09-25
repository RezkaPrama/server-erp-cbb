<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Manufaktur\ManufactureReceivingResource;
use Illuminate\Http\Request;
use Modules\ReceiptOnlineManufacture\Entities\ManufactureReceivingOnline;
use Modules\ReceiptOnlineManufacture\Entities\ManufactureReceivingOnlineDetail;

class ReceiptOnlineController extends Controller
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
            $inventoryReceiving = ManufactureReceivingOnline::with(['details'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => new ManufactureReceivingResource($inventoryReceiving),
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
            $inventory_receiving = ManufactureReceivingOnline::findOrFail($id);
            $inventory_receiving_detail = ManufactureReceivingOnlineDetail::where('inv_receiving_id', $id)
                ->join('m_product', 'm_product.id', '=', 't_manufacture_receiving_online_detail.id_product')
                ->select(
                    't_manufacture_receiving_online_detail.*',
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
