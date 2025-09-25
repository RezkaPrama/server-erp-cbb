<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\Master\InventoryStockMutasi;

class InventoryStockService
{
    /**
     * Update stock for receiving
     */
    public function updateStockReceiving($warehouseId, $products, $receiptNumber = null)
    {
        return $this->updateStock($warehouseId, $products, 'add', $receiptNumber);
    }

    /**
     * Remove stock for updating receiving
     */
    public function removeStockReceiving($warehouseId, $products, $receiptNumber = null)
    {
        return $this->updateStock($warehouseId, $products, 'subtract', $receiptNumber);
    }

    /**
     * Update stock for shipping
     */
    public function updateStockShipping($warehouseId, $products, $shippingNumber = null)
    {
        return $this->updateStock($warehouseId, $products, 'subtract', $shippingNumber);
    }

    /**
     * Core stock update function
     */
    private function updateStock($warehouseId, $products, $type = 'add', $transNumber = null)
    {
        foreach ($products as $product) {
            $stockRecord = DB::table('t_inventory_stock_current')
                ->where('id_warehouse', $warehouseId)
                ->where('id_product', $product['id_product'])
                ->first();

            $quantity = $product['qty'];
            $transType = ($type === 'add') ? 'terima' : 'kirim';

            // Menentukan nilai in1 dan out1 berdasarkan tipe
            $in1 = ($type === 'add') ? $quantity : 0;
            $out1 = ($type === 'subtract') ? $quantity : 0;

            if ($stockRecord) {
                // Mendapatkan jumlah stock sebelumnya
                $qtyBefore = $stockRecord->current_quantity_pack;

                // Menghitung jumlah baru
                $newQuantity = ($type === 'add') ?
                    $qtyBefore + $quantity :
                    $qtyBefore - $quantity;

                // Validasi jika pengurangan menyebabkan stok negatif
                if ($newQuantity < 0 && $type === 'subtract') {
                    throw new Exception("Stok tidak mencukupi untuk produk {$product['product_name']}");
                }

                // Update stok
                DB::table('t_inventory_stock_current')
                    ->where('id_warehouse', $warehouseId)
                    ->where('id_product', $product['id_product'])
                    ->update([
                        'current_quantity_pack' => $newQuantity,
                        'last_updated' => Carbon::now()
                    ]);

                // Catat mutasi stok dengan saldo terbaru dari tabel mutasi
                $this->logStockMutation(
                    $product['id_product'],
                    $product['barcode'],
                    $product['product_name'],
                    $quantity,
                    $in1,
                    $out1,
                    $transType,
                    $transNumber ?? $product['no_penerimaan'] ?? $product['no_faktur'] ?? $product['no_retur'] ?? null
                );
            } else {
                // Insert new stock record jika belum ada
                if ($type === 'subtract') {
                    throw new Exception("Tidak dapat mengurangi stok produk {$product['product_name']} - stok belum tersedia");
                }

                DB::table('t_inventory_stock_current')->insert([
                    'id_warehouse' => $warehouseId,
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'current_quantity_pack' => $quantity,
                    'last_updated' => Carbon::now()
                ]);

                // Catat mutasi stok awal
                $this->logStockMutation(
                    $product['id_product'],
                    $product['barcode'],
                    $product['product_name'],
                    $quantity,
                    $quantity,
                    0,
                    $transType,
                    $transNumber ?? $product['no_penerimaan'] ?? $product['no_faktur'] ?? $product['no_faktur'] ?? null
                );
            }
        }
        return true;
    }

    private function logStockMutation($idProduct, $barcode, $productName, $qty, $in1, $out1, $transType, $transNo)
    {
        try {
            // Cari saldo terakhir dari tabel mutasi untuk produk ini
            $lastMutation = DB::table('t_inventory_stock_mutasi')
                ->where('id_product', $idProduct)
                ->orderBy('id', 'desc')
                ->first();
            
            // Tentukan qty_before dan saldo baru
            $qtyBefore = $lastMutation ? $lastMutation->saldo : 0;
            $saldo = ($transType === 'terima') ? $qtyBefore + $in1 : $qtyBefore - $out1;
            
            DB::table('t_inventory_stock_mutasi')->insert([
                'id_product' => $idProduct,
                'barcode' => $barcode,
                'product_name' => $productName,
                'qty_before' => $qtyBefore,
                'qty' => $qty,
                'in1' => $in1,
                'out1' => $out1,
                'saldo' => $saldo,
                'trans_type' => $transType,
                'trans_no' => $transNo,
                'created_by' => auth()->user()->username ?? 'system',
                'create_date' => Carbon::now(),
                'created_at' => Carbon::now()
            ]);
        } catch (\Exception $e) {
            // Log error tapi jangan menghentikan proses utama
            Log::error('Gagal mencatat mutasi stok: ' . $e->getMessage());
        }
    }

    /**
     * Validate stock availability
     */
    public function validateStock($warehouseId, $products)
    {
        foreach ($products as $product) {
            $stock = DB::table('t_inventory_stock_current')
                ->where('id_warehouse', $warehouseId)
                ->where('id_product', $product['id_product'])
                ->first();
            
            if (!$stock) {
                throw new Exception("Produk {$product['product_name']} tidak tersedia di gudang ini");
            }
            
            if ($stock->current_quantity_pack < $product['qty']) {
                throw new Exception("Stok tidak mencukupi untuk produk {$product['product_name']}. " .
                                   "Tersedia: {$stock->current_quantity_pack}, Dibutuhkan: {$product['qty']}");
            }
        }
        return true;
    }

    /**
     * Get current stock for a product
     */
    public function getCurrentStock($warehouseId, $productId)
    {
        $stock = DB::table('t_inventory_stock_current')
            ->where('id_warehouse', $warehouseId)
            ->where('id_product', $productId)
            ->first();

        return $stock ? $stock->current_quantity_pack : 0;
    }

    /**
     * Process stock update for updating received items
     * This method ensures operations are recorded in correct order
     */
    public function processStockUpdateForReceiving($warehouseId, $oldProducts, $newProducts, $receiptNumber)
    {
        // First, handle stock reduction for old products
        if (!empty($oldProducts)) {
            $revertProducts = array_map(function ($product) use ($receiptNumber) {
                return [
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'qty' => $product['qty'],
                    'no_penerimaan' => $receiptNumber
                ];
            }, $oldProducts);

            $this->removeStockReceiving($warehouseId, $revertProducts, $receiptNumber . '-reverted');
        }

        // Then, add stock for new products
        if (!empty($newProducts)) {
            $addProducts = array_map(function ($product) use ($receiptNumber) {
                $product['no_penerimaan'] = $receiptNumber;
                return $product;
            }, $newProducts);

            $this->updateStockReceiving($warehouseId, $addProducts, $receiptNumber . '-updated');
        }

        return true;
    }

    /**
     * Process stock update for updating shipped items
     * This method ensures operations are recorded in correct order
     */
    public function processStockUpdateForShipping($warehouseId, $oldProducts, $newProducts, $shippingNumber)
    {
        // First, add back stock for old products (reverse the earlier shipping)
        if (!empty($oldProducts)) {
            $revertProducts = array_map(function ($product) use ($shippingNumber) {
                return [
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'qty' => $product['qty'],
                    'no_pengiriman' => $shippingNumber
                ];
            }, $oldProducts);

            $this->updateStockReceiving($warehouseId, $revertProducts, $shippingNumber . '-reverted');
        }

        // Then, remove stock for new products (apply the new shipping)
        if (!empty($newProducts)) {
            $subtractProducts = array_map(function ($product) use ($shippingNumber) {
                $product['no_pengiriman'] = $shippingNumber;
                return $product;
            }, $newProducts);

            $this->updateStockShipping($warehouseId, $subtractProducts, $shippingNumber . '-updated');
        }

        return true;
    }

    /**
     * Process stock update for return of received goods
     * When we return goods that were previously received, we need to subtract from inventory
     */
    public function processStockUpdateForReceivingReturn($warehouseId, $oldProducts, $newProducts, $returnNumber)
    {
        // First, add back the stock for previously returned items (cancel old return)
        if (!empty($oldProducts)) {
            $revertProducts = array_map(function ($product) use ($returnNumber) {
                return [
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'qty' => $product['qty'],
                    'no_retur' => $returnNumber
                ];
            }, $oldProducts);

            $this->updateStockReceiving($warehouseId, $revertProducts, $returnNumber . '-reverted');
        }

        // Then, subtract stock for the new return items
        if (!empty($newProducts)) {
            $returnProducts = array_map(function ($product) use ($returnNumber) {
                $product['no_retur'] = $returnNumber;
                return $product;
            }, $newProducts);

            $this->updateStockShipping($warehouseId, $returnProducts, $returnNumber . '-updated');
        }

        return true;
    }

    /**
     * Process stock update for return of shipped goods
     * When customers return goods that were previously shipped, we need to add to inventory
     */
    public function processStockUpdateForShippingReturn($warehouseId, $oldProducts, $newProducts, $returnNumber)
    {
        // First, subtract the stock for previously returned items (cancel old return)
        if (!empty($oldProducts)) {
            $revertProducts = array_map(function ($product) use ($returnNumber) {
                return [
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'qty' => $product['qty'],
                    'no_retur' => $returnNumber
                ];
            }, $oldProducts);

            $this->updateStockShipping($warehouseId, $revertProducts, $returnNumber . '-reverted');
        }

        // Then, add stock for the new return items
        if (!empty($newProducts)) {
            $returnProducts = array_map(function ($product) use ($returnNumber) {
                $product['no_retur'] = $returnNumber;
                return $product;
            }, $newProducts);

            $this->updateStockReceiving($warehouseId, $returnProducts, $returnNumber . '-updated');
        }

        return true;
    }
}
