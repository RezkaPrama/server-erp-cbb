<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InventoryReceivingReturnResource extends JsonResource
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
            'no_retur_penerimaan' => $this->no_retur_penerimaan,
            'tgl_retur_penerimaan' => $this->tgl_retur_penerimaan,
            'periode' => $this->periode,
            'penerima' => $this->penerima,
            'j_transaksi' => $this->j_transaksi,
            'j_barang' => $this->j_barang,
            'id_warehouse_from' => $this->id_warehouse_from,
            'type' => $this->type,
            'status' => $this->status,
            'bruto_amount' => $this->bruto_amount,
            'discount_percentage' => $this->discount_percentage,
            'discount_percentage_2' => $this->discount_percentage_2,
            'discount_percentage_3' => $this->discount_percentage_3,
            'discount_amount' => $this->discount_amount,
            'discount_amount_2' => $this->discount_amount_2,
            'discount_amount_3' => $this->discount_amount_3,
            'total_discount_amount' => $this->total_discount_amount,
            'netto_amount' => $this->netto_amount,
            'hpp_amount' => $this->hpp_amount,
            'total_pack' => $this->total_pack,
            'total_pasang' => $this->total_pasang,
            'total_retur_terima' => $this->total_retur_terima,
            'id_jenis_barang' => $this->id_jenis_barang,
            'status_faktur' => $this->status_faktur,
            'note' => $this->note,
            'noreferensi' => $this->noreferensi,
            'update_date' => $this->update_date,
            'create_by' => $this->create_by,
            'create_date' => $this->create_date,
            'updated_at' => $this->updated_at,
            'update_by' => $this->update_by,
            'details' => InventoryReceivingReturnDetailResource::collection($this->whenLoaded('details')),
        ];
    }
}
