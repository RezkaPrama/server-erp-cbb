<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Master\BomItem;
use App\Models\Master\BomProcess;
use App\Models\Master\BomSpk;
use Illuminate\Http\Request;
use Modules\PlanManufakture\Entities\PlanManufakture;

class PlanManufaktureController extends Controller
{
    public function getProductionPlanDetails($id)
    {
        try {
            $plan = PlanManufakture::with(['details', 'machineAssignments'])->findOrFail($id);

            $bomDetails = BomItem::select(
                'm_bom_items.*',
                'm_bom_headers.production_cost',
                'm_bom_headers.marketing_cost',
                'm_bom_headers.hpp'
            )
                ->leftJoin('m_bom_headers', 'm_bom_items.bom_id', '=', 'm_bom_headers.id')
                ->where('m_bom_headers.product_id', $plan->details->first()->id_product)
                ->get();

            $processes = BomProcess::select('id_process', 'name')->get();

            $materials = BomSpk::where('product_id', $plan->details->first()->id_product)
                ->get()
                ->flatMap(function ($bomSpk) {
                    $materials = [];

                    // Tambahkan material yang tidak null
                    $materialTypes = [
                        ['type' => 'SPANDEX', 'color' => $bomSpk->spandex_1, 'quantity' => $bomSpk->qty_spandex_1],
                        ['type' => 'SPANDEX', 'color' => $bomSpk->spandex_2, 'quantity' => $bomSpk->qty_spandex_2],
                        ['type' => 'KARET', 'color' => $bomSpk->karet, 'quantity' => $bomSpk->qty_karet],
                        // Tambahkan material lain sesuai kebutuhan
                    ];

                    return array_filter($materialTypes, function ($material) {
                        return $material['color'] !== null;
                    });
                });

            $spec = BomSpk::where('product_id', $plan->details->first()->id_product)
            ->get();

            return response()->json([
                'success' => true,
                'plan' => $plan,
                'plan_details' => $plan->details,
                'bom_details' => $bomDetails,
                'processes' => $processes,
                'materials' => $materials,
                'spec' => $spec,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
