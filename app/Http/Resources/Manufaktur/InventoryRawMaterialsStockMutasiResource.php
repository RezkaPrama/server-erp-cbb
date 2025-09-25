<?php

namespace App\Http\Resources\Manufaktur;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryRawMaterialsStockMutasiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'id_product' => $this->id_product,
            'barcode' => $this->barcode,
            'product_name' => $this->product_name,
            'qty_before' => $this->qty_before,
            'qty' => $this->qty,
            'in1' => $this->in1,
            'out1' => $this->out1,
            'saldo' => $this->saldo,
            'trans_type' => $this->trans_type,
            'trans_no' => $this->trans_no,
            'created_by' => $this->created_by,
            'create_date' => $this->create_date,
            'created_at' => $this->created_at,
        ];
    }
}
