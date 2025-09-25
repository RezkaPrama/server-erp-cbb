<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Exception;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class RawMaterialsStockService
{
    /**
     * Update stock for receiving raw materials
     */
    public function updateStockReceiving($warehouseId, $products, $receiptNumber = null)
    {
        return $this->updateStock($warehouseId, $products, 'add', $receiptNumber);
    }

    /**
     * Remove stock for updating raw materials receiving
     */
    public function removeStockReceiving($warehouseId, $products, $receiptNumber = null)
    {
        return $this->updateStock($warehouseId, $products, 'subtract', $receiptNumber);
    }

    /**
     * Update stock for shipping or usage of raw materials
     */
    public function updateStockShipping($warehouseId, $products, $shippingNumber = null)
    {
        return $this->updateStock($warehouseId, $products, 'subtract', $shippingNumber);
    }

    /**
     * Core stock update function for raw materials
     */
    // private function updateStock($warehouseId, $products, $type = 'add', $transNumber = null)
    // {
    //     foreach ($products as $product) {
    //         $stockRecord = DB::table('t_inventory_raw_materials_stock_current')
    //             ->where('id_warehouse', $warehouseId)
    //             ->where('id_product', $product['id_product'])
    //             ->first();

    //         $quantity = $product['qty'];
    //         $transType = ($type === 'add') ? 'terima' : 'kirim';

    //         // Determine in1 and out1 values based on type
    //         $in1 = ($type === 'add') ? $quantity : 0;
    //         $out1 = ($type === 'subtract') ? $quantity : 0;

    //         if ($stockRecord) {
    //             // Get current stock quantity
    //             $qtyBefore = $stockRecord->qty;

    //             // Calculate new quantity
    //             $newQuantity = ($type === 'add') ?
    //                 $qtyBefore + $quantity :
    //                 $qtyBefore - $quantity;

    //             // Validate if subtraction would cause negative stock
    //             if ($newQuantity < 0 && $type === 'subtract') {
    //                 throw new Exception("Stok tidak mencukupi untuk bahan baku {$product['product_name']}");
    //             }

    //             // Update stock
    //             DB::table('t_inventory_raw_materials_stock_current')
    //                 ->where('id_warehouse', $warehouseId)
    //                 ->where('id_product', $product['id_product'])
    //                 ->update([
    //                     'qty' => $newQuantity,
    //                     'last_updated' => Carbon::now()
    //                 ]);

    //             // Log stock mutation with latest balance from the mutation table
    //             $this->logStockMutation(
    //                 $product['id_product'],
    //                 $product['barcode'],
    //                 $product['product_name'],
    //                 $quantity,
    //                 $in1,
    //                 $out1,
    //                 $transType,
    //                 $transNumber ?? $product['no_penerimaan'] ?? $product['no_faktur'] ?? $product['no_retur'] ?? null
    //             );
    //         } else {
    //             // Insert new stock record if it doesn't exist
    //             if ($type === 'subtract') {
    //                 throw new Exception("Tidak dapat mengurangi stok bahan baku {$product['product_name']} - stok belum tersedia");
    //             }

    //             DB::table('t_inventory_raw_materials_stock_current')->insert([
    //                 'id_warehouse' => $warehouseId,
    //                 'id_product' => $product['id_product'],
    //                 'barcode' => $product['barcode'],
    //                 'product_name' => $product['product_name'],
    //                 'id_uom' => $product['id_uom'] ?? null,
    //                 'qty' => $quantity,
    //                 'last_updated' => Carbon::now(),
    //                 'bs_a_qty' => $product['bs_a_qty'] ?? null,
    //                 'bs_b_qty' => $product['bs_b_qty'] ?? null,
    //                 'bs_c_qty' => $product['bs_c_qty'] ?? null,
    //                 'majun_gram' => $product['majun_gram'] ?? null,
    //                 'status' => $product['status'] ?? 'active'
    //             ]);

    //             // Log initial stock mutation
    //             $this->logStockMutation(
    //                 $product['id_product'],
    //                 $product['barcode'],
    //                 $product['product_name'],
    //                 $quantity,
    //                 $quantity,
    //                 0,
    //                 $transType,
    //                 $transNumber ?? $product['no_penerimaan'] ?? $product['no_faktur'] ?? $product['no_retur'] ?? null
    //             );
    //         }
    //     }
    //     return true;
    // }

    private function updateStock($warehouseId, $products, $type = 'add', $transNumber = null)
    {
        foreach ($products as $product) {
            $stockRecord = DB::table('t_inventory_raw_materials_stock_current')
                ->where('id_warehouse', $warehouseId)
                ->where('id_product', $product['id_product'])
                ->first();

            $quantity = $product['qty'];
            $conesQuantity = $product['cones_quantity'] ?? null;
            $transType = ($type === 'add') ? 'terima' : 'kirim';

            // Determine in1 and out1 values based on type
            $in1 = ($type === 'add') ? $quantity : 0;
            $out1 = ($type === 'subtract') ? $quantity : 0;

            if ($stockRecord) {
                // Get current stock quantity
                $qtyBefore = $stockRecord->qty;

                // Calculate new quantity
                $newQuantity = ($type === 'add') ?
                    $qtyBefore + $quantity :
                    $qtyBefore - $quantity;

                // Handle cones quantity (if available)
                $newConesQuantity = null;
                if (isset($conesQuantity)) {
                    $conesQtyBefore = $stockRecord->cones_quantity ?? 0;
                    $newConesQuantity = ($type === 'add') ?
                        $conesQtyBefore + $conesQuantity :
                        $conesQtyBefore - $conesQuantity;

                    // Validate if subtraction would cause negative cones
                    if ($newConesQuantity < 0 && $type === 'subtract') {
                        throw new Exception("Jumlah cones tidak mencukupi untuk bahan baku {$product['product_name']}");
                    }
                }

                // Validate if subtraction would cause negative stock
                if ($newQuantity < 0 && $type === 'subtract') {
                    throw new Exception("Stok tidak mencukupi untuk bahan baku {$product['product_name']}");
                }

                // Prepare update data
                $updateData = [
                    'qty' => $newQuantity,
                    'last_updated' => Carbon::now()
                ];

                // Add cones_quantity to update data if it exists
                if ($newConesQuantity !== null) {
                    $updateData['cones_quantity'] = $newConesQuantity;
                }

                // Update stock
                DB::table('t_inventory_raw_materials_stock_current')
                    ->where('id_warehouse', $warehouseId)
                    ->where('id_product', $product['id_product'])
                    ->update($updateData);

                // Log stock mutation with latest balance from the mutation table
                $this->logStockMutation(
                    $product['id_product'],
                    $product['barcode'],
                    $product['product_name'],
                    $quantity,
                    $in1,
                    $out1,
                    $transType,
                    $transNumber ?? $product['no_penerimaan'] ?? $product['no_faktur'] ?? $product['no_retur'] ?? null,
                    $conesQuantity
                );
            } else {
                // Insert new stock record if it doesn't exist
                if ($type === 'subtract') {
                    throw new Exception("Tidak dapat mengurangi stok bahan baku {$product['product_name']} - stok belum tersedia");
                }

                // Prepare insert data
                $insertData = [
                    'id_warehouse' => $warehouseId,
                    'id_product' => $product['id_product'],
                    'barcode' => $product['barcode'],
                    'product_name' => $product['product_name'],
                    'id_uom' => $product['id_uom'] ?? null,
                    'qty' => $quantity,
                    'last_updated' => Carbon::now(),
                    'bs_a_qty' => $product['bs_a_qty'] ?? null,
                    'bs_b_qty' => $product['bs_b_qty'] ?? null,
                    'bs_c_qty' => $product['bs_c_qty'] ?? null,
                    'majun_gram' => $product['majun_gram'] ?? null,
                    'status' => $product['status'] ?? 'active'
                ];

                // Add cones_quantity to insert data if it exists
                if ($conesQuantity !== null) {
                    $insertData['cones_quantity'] = $conesQuantity;
                }

                DB::table('t_inventory_raw_materials_stock_current')->insert($insertData);

                // Log initial stock mutation
                $this->logStockMutation(
                    $product['id_product'],
                    $product['barcode'],
                    $product['product_name'],
                    $quantity,
                    $quantity,
                    0,
                    $transType,
                    $transNumber ?? $product['no_penerimaan'] ?? $product['no_faktur'] ?? $product['no_retur'] ?? null,
                    $conesQuantity
                );
            }
        }
        return true;
    }

    /**
     * Log raw materials stock mutation
     */
    private function logStockMutation($idProduct, $barcode, $productName, $qty, $in1, $out1, $transType, $transNo, $conesQuantity = null)
    {
        try {
            // Find the latest mutation from the mutation table for this product
            $lastMutation = DB::table('t_inventory_raw_materials_stock_mutasi')
                ->where('id_product', $idProduct)
                ->orderBy('id', 'desc')
                ->first();

            // Determine previous quantity and new balance
            $qtyBefore = $lastMutation ? $lastMutation->saldo : 0;
            $saldo = ($transType === 'terima') ? $qtyBefore + $in1 : $qtyBefore - $out1;

            // Prepare insertion data
            $mutationData = [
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
            ];

            // Add cones_quantity if provided
            if ($conesQuantity !== null) {
                $mutationData['cones_quantity'] = $conesQuantity;
            }

            DB::table('t_inventory_raw_materials_stock_mutasi')->insert($mutationData);
        } catch (\Exception $e) {
            // Log error but don't stop the main process
            Log::error('Gagal mencatat mutasi stok bahan baku: ' . $e->getMessage());
        }
    }

    /**
     * Log raw materials stock mutation
     */
    // private function logStockMutation($idProduct, $barcode, $productName, $qty, $in1, $out1, $transType, $transNo)
    // {
    //     try {
    //         // Find the latest mutation from the mutation table for this product
    //         $lastMutation = DB::table('t_inventory_raw_materials_stock_mutasi')
    //             ->where('id_product', $idProduct)
    //             ->orderBy('id', 'desc')
    //             ->first();

    //         // Determine previous quantity and new balance
    //         $qtyBefore = $lastMutation ? $lastMutation->saldo : 0;
    //         $saldo = ($transType === 'terima') ? $qtyBefore + $in1 : $qtyBefore - $out1;

    //         DB::table('t_inventory_raw_materials_stock_mutasi')->insert([
    //             'id_product' => $idProduct,
    //             'barcode' => $barcode,
    //             'product_name' => $productName,
    //             'qty_before' => $qtyBefore,
    //             'qty' => $qty,
    //             'in1' => $in1,
    //             'out1' => $out1,
    //             'saldo' => $saldo,
    //             'trans_type' => $transType,
    //             'trans_no' => $transNo,
    //             'created_by' => auth()->user()->username ?? 'system',
    //             'create_date' => Carbon::now(),
    //             'created_at' => Carbon::now()
    //         ]);
    //     } catch (\Exception $e) {
    //         // Log error but don't stop the main process
    //         Log::error('Gagal mencatat mutasi stok bahan baku: ' . $e->getMessage());
    //     }
    // }

    /**
     * Validate raw materials stock availability
     */
    public function validateStock($warehouseId, $products)
    {
        foreach ($products as $product) {
            $stock = DB::table('t_inventory_raw_materials_stock_current')
                ->where('id_warehouse', $warehouseId)
                ->where('id_product', $product['id_product'])
                ->first();

            if (!$stock) {
                throw new Exception("Bahan baku {$product['product_name']} tidak tersedia di gudang ini");
            }

            if ($stock->qty < $product['qty']) {
                throw new Exception("Stok tidak mencukupi untuk bahan baku {$product['product_name']}. " .
                    "Tersedia: {$stock->qty}, Dibutuhkan: {$product['qty']}");
            }
        }
        return true;
    }

    /**
     * Get current raw materials stock for a product
     */
    public function getCurrentStock($warehouseId, $productId)
    {
        $stock = DB::table('t_inventory_raw_materials_stock_current')
            ->where('id_warehouse', $warehouseId)
            ->where('id_product', $productId)
            ->first();

        return $stock ? $stock->qty : 0;
    }

    /**
     * Process stock update for updating received raw materials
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
                    'id_uom' => $product['id_uom'] ?? null,
                    'qty' => $product['qty'],
                    'bs_a_qty' => $product['bs_a_qty'] ?? null,
                    'bs_b_qty' => $product['bs_b_qty'] ?? null,
                    'bs_c_qty' => $product['bs_c_qty'] ?? null,
                    'majun_gram' => $product['majun_gram'] ?? null,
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
     * Process stock update for updating shipped/used raw materials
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
                    'id_uom' => $product['id_uom'] ?? null,
                    'qty' => $product['qty'],
                    'bs_a_qty' => $product['bs_a_qty'] ?? null,
                    'bs_b_qty' => $product['bs_b_qty'] ?? null,
                    'bs_c_qty' => $product['bs_c_qty'] ?? null,
                    'majun_gram' => $product['majun_gram'] ?? null,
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
     * Process stock update for return of received raw materials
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
                    'id_uom' => $product['id_uom'] ?? null,
                    'qty' => $product['qty'],
                    'bs_a_qty' => $product['bs_a_qty'] ?? null,
                    'bs_b_qty' => $product['bs_b_qty'] ?? null,
                    'bs_c_qty' => $product['bs_c_qty'] ?? null,
                    'majun_gram' => $product['majun_gram'] ?? null,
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
     * Process stock update for return of shipped/used raw materials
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
                    'id_uom' => $product['id_uom'] ?? null,
                    'qty' => $product['qty'],
                    'bs_a_qty' => $product['bs_a_qty'] ?? null,
                    'bs_b_qty' => $product['bs_b_qty'] ?? null,
                    'bs_c_qty' => $product['bs_c_qty'] ?? null,
                    'majun_gram' => $product['majun_gram'] ?? null,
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

    /**
     * Update specific grade properties (bs_a_qty, bs_b_qty, bs_c_qty, majun_gram)
     */
    public function updateGradeProperties($warehouseId, $productId, $properties)
    {
        return DB::table('t_inventory_raw_materials_stock_current')
            ->where('id_warehouse', $warehouseId)
            ->where('id_product', $productId)
            ->update([
                'bs_a_qty' => $properties['bs_a_qty'] ?? DB::raw('bs_a_qty'),
                'bs_b_qty' => $properties['bs_b_qty'] ?? DB::raw('bs_b_qty'),
                'bs_c_qty' => $properties['bs_c_qty'] ?? DB::raw('bs_c_qty'),
                'majun_gram' => $properties['majun_gram'] ?? DB::raw('majun_gram'),
                'last_updated' => Carbon::now()
            ]);
    }

    /**
     * Get stock history (mutations) for a specific product
     */
    public function getStockHistory($productId, $startDate = null, $endDate = null)
    {
        $query = DB::table('t_inventory_raw_materials_stock_mutasi')
            ->where('id_product', $productId)
            ->orderBy('id', 'desc');

        if ($startDate) {
            $query->where('create_date', '>=', $startDate);
        }

        if ($endDate) {
            $query->where('create_date', '<=', $endDate);
        }

        return $query->get();
    }
}
