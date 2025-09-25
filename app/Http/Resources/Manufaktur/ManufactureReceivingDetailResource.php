<?php

namespace App\Http\Resources\Manufaktur;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ManufactureReceivingDetailResource extends JsonResource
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
            'inv_receiving_id' => $this->inv_receiving_id,
            'no_penerimaan' => $this->no_penerimaan,
            'id_product' => $this->id_product,
            'barcode' => $this->barcode,
            'product_name' => $this->product_name,
            'qty' => $this->qty,
            'quantity_pack' => $this->quantity_pack,
            'price_pack' => $this->price_pack,
            'quantity_pcs' => $this->quantity_pcs,
            'price_pcs' => $this->price_pcs,
            'sub_total' => $this->sub_total,
            'subtotal_ps_detail' => $this->subtotal_ps_detail,
            'hpp' => $this->hpp,
        ];
    }
}
