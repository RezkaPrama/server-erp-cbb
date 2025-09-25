<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Crm\CrmSendReturn;
use App\Models\Crm\CrmSendReturnDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ReturController extends Controller
{
    /**
     * Menyimpan transaksi retur baru
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // Validasi request
            $validator = Validator::make($request->all(), [
                'tgl_terima' => 'required|date',
                'idemployee' => 'required|string|max:11',
                'id_cust' => 'required|string|max:11',
                'j_transaksi' => 'required|string|max:50',
                'j_barang' => 'required|string|max:50',
                'id_warehouse_from' => 'required|integer',
                'type' => 'required|in:kirim,terima',
                'status' => 'required|in:pending,processing,shipped,completed,canceled',
                'bruto_amount' => 'required|integer',
                'id_jenis_barang' => 'required|string|max:5',
                'status_faktur' => 'nullable|string|max:10',
                'status_payment' => 'nullable|in:Lunas,Belum Lunas',
                'note' => 'nullable|string',
                'no_faktur' => 'nullable|string|max:255',
                'items' => 'required|array',
                'items.*.id_product' => 'required|integer',
                'items.*.barcode' => 'required|string|max:25',
                'items.*.product_name' => 'required|string|max:50',
                'items.*.qty' => 'required|integer',
                'items.*.quantity_pack' => 'nullable|integer',
                'items.*.price_pack' => 'nullable|integer',
                'items.*.quantity_pcs' => 'nullable|integer',
                'items.*.price_pcs' => 'nullable|integer',
                'items.*.sub_total' => 'required|integer',
                'items.*.subtotal_ps_detail' => 'nullable|integer',
                'items.*.hpp' => 'required|integer',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Generate nomor retur
            $no_retur = $this->generateNoRetur();
            $periode = date('ym'); // periode dalam format tahun-bulan (YYMM)

            // Hitung total discount dan netto amount
            $bruto_amount = $request->bruto_amount;
            $discount_percentage = $request->discount_percentage ?? 0;
            $discount_percentage_2 = $request->discount_percentage_2 ?? 0;
            $discount_percentage_3 = $request->discount_percentage_3 ?? 0;
            $discount_amount = $request->discount_amount ?? 0;
            $discount_amount_2 = $request->discount_amount_2 ?? 0;
            $discount_amount_3 = $request->discount_amount_3 ?? 0;

            // Hitung total discount amount
            $total_discount_amount = $discount_amount + $discount_amount_2 + $discount_amount_3;
            
            // Hitung netto amount
            $netto_amount = $bruto_amount - $total_discount_amount;

            // Hitung total pack, pasang dan hpp
            $items = $request->items;
            $total_pack = 0;
            $total_pasang = 0;
            $hpp_amount = 0;

            foreach ($items as $item) {
                $total_pack += ($item['quantity_pack'] ?? 0);
                $total_pasang += ($item['quantity_pcs'] ?? 0);
                $hpp_amount += $item['hpp'] * $item['qty'];
            }

            // Simpan header retur
            $retur = new CrmSendReturn();
            $retur->no_retur = $no_retur;
            $retur->tgl_terima = $request->tgl_terima;
            $retur->periode = $periode;
            $retur->idemployee = $request->idemployee;
            $retur->id_cust = $request->id_cust;
            $retur->j_transaksi = $request->j_transaksi;
            $retur->j_barang = $request->j_barang;
            $retur->id_warehouse_from = $request->id_warehouse_from;
            $retur->type = $request->type;
            $retur->status = $request->status;
            $retur->bruto_amount = $bruto_amount;
            $retur->discount_percentage = $discount_percentage;
            $retur->discount_percentage_2 = $discount_percentage_2;
            $retur->discount_percentage_3 = $discount_percentage_3;
            $retur->discount_amount = $discount_amount;
            $retur->discount_amount_2 = $discount_amount_2;
            $retur->discount_amount_3 = $discount_amount_3;
            $retur->total_discount_amount = $total_discount_amount;
            $retur->netto_amount = $netto_amount;
            $retur->hpp_amount = $hpp_amount;
            $retur->total_pack = $total_pack;
            $retur->total_pasang = $total_pasang;
            $retur->id_jenis_barang = $request->id_jenis_barang;
            $retur->status_faktur = $request->status_faktur;
            $retur->status_payment = $request->status_payment;
            $retur->note = $request->note;
            $retur->no_faktur = $request->no_faktur;
            $retur->create_by = $request->user()->id ?? 'system';
            $retur->created_at = Carbon::now();
            
            $retur->save();

            // Simpan detail retur
            foreach ($items as $item) {
                $detail = new CrmSendReturnDetail();
                $detail->inv_send_return_id = $retur->id;
                $detail->no_retur = $no_retur;
                $detail->id_product = $item['id_product'];
                $detail->barcode = $item['barcode'];
                $detail->product_name = $item['product_name'];
                $detail->qty = $item['qty'];
                $detail->quantity_pack = $item['quantity_pack'] ?? 0;
                $detail->price_pack = $item['price_pack'] ?? 0;
                $detail->quantity_pcs = $item['quantity_pcs'] ?? 0;
                $detail->price_pcs = $item['price_pcs'] ?? 0;
                $detail->sub_total = $item['sub_total'];
                $detail->subtotal_ps_detail = $item['subtotal_ps_detail'] ?? 0;
                $detail->hpp = $item['hpp'];
                
                $detail->save();
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi retur berhasil disimpan',
                'data' => [
                    'id' => $retur->id,
                    'no_retur' => $retur->no_retur,
                    'tgl_terima' => $retur->tgl_terima,
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data retur',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mengambil daftar transaksi retur
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        try {
            $query = CrmSendReturn::query();

            // Filter berdasarkan status
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            // Filter berdasarkan type
            if ($request->has('type')) {
                $query->where('type', $request->type);
            }

            // Filter berdasarkan periode
            if ($request->has('periode')) {
                $query->where('periode', $request->periode);
            }

            // Filter berdasarkan tanggal
            if ($request->has('start_date') && $request->has('end_date')) {
                $query->whereBetween('tgl_terima', [$request->start_date, $request->end_date]);
            }

            // Filter berdasarkan id_cust
            if ($request->has('id_cust')) {
                $query->where('id_cust', $request->id_cust);
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            // Pagination
            $perPage = $request->get('per_page', 15);
            $returs = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $returs,
                'meta' => [
                    'current_page' => $returs->currentPage(),
                    'last_page' => $returs->lastPage(),
                    'per_page' => $returs->perPage(),
                    'total' => $returs->total()
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data retur',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mengambil detail transaksi retur berdasarkan ID
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $retur = CrmSendReturn::findOrFail($id);
            $details = CrmSendReturnDetail::where('inv_send_return_id', $id)->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'header' => $retur,
                    'details' => $details
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil detail retur',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update status transaksi retur
     * 
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'status' => 'required|in:pending,processing,shipped,completed,canceled',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $retur = CrmSendReturn::findOrFail($id);
            $retur->status = $request->status;
            $retur->update_by = $request->user()->id ?? 'system';
            $retur->updated_at = Carbon::now();
            $retur->save();

            return response()->json([
                'success' => true,
                'message' => 'Status retur berhasil diperbarui',
                'data' => [
                    'id' => $retur->id,
                    'no_retur' => $retur->no_retur,
                    'status' => $retur->status
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui status retur',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate nomor retur
     * 
     * @return string
     */
    private function generateNoRetur()
    {
        $prefix = 'RTR';
        $date = date('ymd');
        
        // Cari nomor retur terakhir pada hari ini
        $lastRetur = CrmSendReturn::where('no_retur', 'like', "{$prefix}{$date}%")
            ->orderBy('no_retur', 'desc')
            ->first();
        
        if ($lastRetur) {
            // Ambil nomor urut dari nomor retur terakhir
            $lastNumber = substr($lastRetur->no_retur, 9);
            $nextNumber = intval($lastNumber) + 1;
        } else {
            $nextNumber = 1;
        }
        
        // Format nomor dengan padding 8 digit
        $formattedNumber = str_pad($nextNumber, 8, '0', STR_PAD_LEFT);
        
        // Gabungkan semua komponen
        $noRetur = "{$prefix}{$date}{$formattedNumber}";
        
        return $noRetur;
    }
}
