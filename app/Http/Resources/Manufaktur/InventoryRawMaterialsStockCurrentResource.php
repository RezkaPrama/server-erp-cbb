<?php

namespace App\Http\Resources\Manufaktur;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryRawMaterialsStockCurrentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id_stock' => $this->id_stock,
            'id_warehouse' => $this->id_warehouse,
            'id_product' => $this->id_product,
            'barcode' => $this->barcode,
            'product_name' => $this->product_name,
            'id_uom' => $this->id_uom,
            'qty' => $this->qty,
            'last_updated' => $this->last_updated,
            'bs_a_qty' => $this->bs_a_qty,
            'bs_b_qty' => $this->bs_b_qty,
            'bs_c_qty' => $this->bs_c_qty,
            'majun_gram' => $this->majun_gram,
            'status' => $this->status,
        ];
    }
}
