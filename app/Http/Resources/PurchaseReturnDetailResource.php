<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PurchaseReturnDetailResource extends JsonResource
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
            'purchase_return_id' => $this->purchase_return_id,
            'product_id' => $this->product_id,
            'product_name' => $this->product_name,
            'product_code' => $this->product_code,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'unit_price' => $this->unit_price,
            'sub_total' => $this->sub_total,
            'product_discount_amount' => $this->product_discount_amount,
            'product_discount_type' => $this->product_discount_type,
            'product_tax_amount' => $this->product_tax_amount
        ];
    }
}
