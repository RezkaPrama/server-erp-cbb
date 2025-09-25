<?php

namespace App\Http\Resources\Manufaktur;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ManufactureReceivingResource extends JsonResource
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
            'no_penerimaan' => $this->no_penerimaan,
            'tgl_terima' => $this->tgl_terima,
            'periode' => $this->periode,
            'penyerah' => $this->penyerah,
            'j_transaksi' => $this->j_transaksi,
            'j_barang' => $this->j_barang,
            'id_warehouse_to' => $this->id_warehouse_to,
            'type' => $this->type,
            'status' => $this->status,
            'bruto_amount' => $this->bruto_amount,
            'discounts' => [
                'discount_percentage' => $this->discount_percentage,
                'discount_percentage_2' => $this->discount_percentage_2,
                'discount_percentage_3' => $this->discount_percentage_3,
                'discount_amount' => $this->discount_amount,
                'discount_amount_2' => $this->discount_amount_2,
                'discount_amount_3' => $this->discount_amount_3,
                'total_discount_amount' => $this->total_discount_amount,
            ],
            'netto_amount' => $this->netto_amount,
            'hpp_amount' => $this->hpp_amount,
            'total_pack' => $this->total_pack,
            'total_pasang' => $this->total_pasang,
            'total_terima' => $this->total_terima,
            'id_jenis_barang' => $this->id_jenis_barang,
            'status_faktur' => $this->status_faktur,
            'status_payment' => $this->status_payment,
            'note' => $this->note,
            'no_pengiriman' => $this->no_pengiriman,
            'update_date' => $this->update_date,
            'create_by' => $this->create_by,
            'created_at' => $this->created_at,
            'update_by' => $this->update_by,
            'manufacture_receiving_details' => ManufactureReceivingDetailResource::collection($this->whenLoaded('details')),
        ];
    }
}
