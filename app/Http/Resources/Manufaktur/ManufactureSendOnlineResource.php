<?php

namespace App\Http\Resources\Manufaktur;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ManufactureSendOnlineResource extends JsonResource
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
            'no_faktur' => $this->no_faktur,
            'tgl_faktur' => $this->tgl_faktur,
            'periode' => $this->periode,
            'idemployee' => $this->idemployee,
            'id_sales_order' => $this->id_sales_order,
            'cust_name' => $this->cust_name,
            'cust_phone' => $this->cust_phone,
            'cust_address' => $this->cust_address,
            'cust_rt_rw' => $this->cust_rt_rw,
            'cust_kel' => $this->cust_kel,
            'cust_kec' => $this->cust_kec,
            'cust_kota_kab' => $this->cust_kota_kab,
            'cust_kota_provinsi' => $this->cust_kota_provinsi,
            'j_transaksi' => $this->j_transaksi,
            'j_barang' => $this->j_barang,
            'no_po' => $this->no_po,
            'id_warehouse_from' => $this->id_warehouse_from,
            'id_warehouse_to' => $this->id_warehouse_to,
            'type' => $this->type,
            'status' => $this->status,
            'bruto_amount' => $this->bruto_amount,
            'discount_percentage' => $this->discount_percentage,
            'discount_amount' => $this->discount_amount,
            'discount_percentage_2' => $this->discount_percentage_2,
            'discount_amount_2' => $this->discount_amount_2,
            'discount_percentage_3' => $this->discount_percentage_3,
            'discount_amount_3' => $this->discount_amount_3,
            'total_discount_amount' => $this->total_discount_amount,
            'netto_amount' => $this->netto_amount,
            'hpp_amount' => $this->hpp_amount,
            'shipping_amount' => $this->shipping_amount,
            'tax_amount' => $this->tax_amount,
            'total_pack' => $this->total_pack,
            'total_pasang' => $this->total_pasang,
            'id_jenis_barang' => $this->id_jenis_barang,
            'status_faktur' => $this->status_faktur,
            'status_active' => $this->status_active,
            'status_payment' => $this->status_payment,
            'status_pengiriman' => $this->status_pengiriman,
            'update_date' => $this->update_date,
            'tgl_janji_bayar' => $this->tgl_janji_bayar,
            'rekening_pembayaran' => $this->rekening_pembayaran,
            'note' => $this->note,
            'create_by' => $this->create_by,
            'created_at' => $this->created_at,
            'update_by' => $this->update_by,
            'updated_at' => $this->updated_at,
            'inventory_details' => ManufactureSendOnlineDetailResource::collection($this->whenLoaded('inventoryDetails')),
        ];
    }
}
