<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Manufaktur\ManufactureSendOnlineResource;
use Illuminate\Http\Request;
use Modules\SendOnlineManufacture\Entities\ManufactureSendOnline;
use Modules\SendOnlineManufacture\Entities\ManufactureSendOnlineDetail;

class SendOnlineController extends Controller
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
            $send = ManufactureSendOnline::with(['details', 'customer', 'employee', 'jenisBarang', 'warehouse'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => new ManufactureSendOnlineResource($send),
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
            $send = ManufactureSendOnline::findOrFail($id);
            $send_details = ManufactureSendOnlineDetail::where('inv_send_id', $id)
                ->join('m_product', 'm_product.id', '=', 't_manufacture_send_online_detail.id_product')
                ->select(
                    't_manufacture_send_online_detail.*',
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
