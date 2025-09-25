<?php

namespace Modules\StockOpname\Http\Controllers;

use App\Models\Master\InventoryStockCurrent;
use App\Models\Master\InventoryStockMutasi;
use App\Models\Master\Warehouse;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Modules\StockOpname\Entities\StockOpname;
use Modules\StockOpname\Entities\StockOpnameDetail;

class StockOpnameController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        abort_if(Gate::denies('stockopname inventory.index'), 403);

        $stockOpnameList = StockOpname::with('warehouse')
            ->whereHas('warehouse', function ($query) {
                $query->where('warehouse_produksi', 0);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('stockopname::index', compact('stockOpnameList'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        abort_if(Gate::denies('stockopname inventory.create'), 403);

        $warehouses = Warehouse::where('warehouse_produksi', 0)->get();

        return view('stockopname::create', compact('warehouses'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function getStockCurrent(Request $request)
    {
        $warehouseId = $request->id_warehouse;
        $currentStocks = InventoryStockCurrent::where('id_warehouse', $warehouseId)->get();

        return response()->json([
            'success' => true,
            'data' => $currentStocks
        ]);
    }
    
    /**
     * Search for a product by barcode or name
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchProduct(Request $request)
    {
        $warehouseId = $request->id_warehouse;
        $search = $request->search;

        // First search in the master product table
        $masterProduct = DB::table('m_product')
            ->where(function ($query) use ($search) {
                $query->where('barcode', $search)
                    ->orWhere('name', 'LIKE', "%{$search}%");
            })
            // ->where('status', 'Active')
            ->first();

        if (!$masterProduct) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ]);
        }

        // Check if this product exists in the warehouse's current stock
        $currentStock = InventoryStockCurrent::where('id_warehouse', $warehouseId)
            ->where('id_product', $masterProduct->id)
            ->first();

        // If product exists in current stock, return that data
        if ($currentStock) {
            return response()->json([
                'success' => true,
                'data' => $currentStock
            ]);
        }

        // If product doesn't exist in current stock, create a new stock entry object
        // (Note: This doesn't save to database, just creates an object to return)
        $newStockItem = [
            'id_product' => $masterProduct->id,
            'id_warehouse' => $warehouseId,
            'barcode' => $masterProduct->barcode,
            'product_name' => $masterProduct->name,
            'current_quantity_pack' => 0,
            'current_quantity_pcs' => 0
        ];

        return response()->json([
            'success' => true,
            'data' => $newStockItem,
            'message' => 'New product added to stock opname'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_warehouse' => 'required|exists:m_warehouse,id_warehouse',
            'opname_date' => 'required|date',
            'products' => 'required|array',
            'products.*.id_product' => 'required|integer',
            'products.*.physical_pack' => 'required|numeric',
            'products.*.physical_pcs' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            // Generate opname number
            $today = Carbon::now()->format('Ymd');
            $countToday = StockOpname::whereDate('created_at', Carbon::today())->count() + 1;
            $opnameNumber = 'SO-' . $today . '-' . str_pad($countToday, 4, '0', STR_PAD_LEFT);

            // Create stock opname header
            $stockOpname = StockOpname::create([
                'no_opname' => $opnameNumber,
                'id_warehouse' => $request->id_warehouse,
                'opname_date' => $request->opname_date,
                'status' => 'Draft',
                'created_by' => Auth::user()->name ?? 'System',
            ]);

            // Process each product
            foreach ($request->products as $product) {
                $currentStock = InventoryStockCurrent::where('id_warehouse', $request->id_warehouse)
                    ->where('id_product', $product['id_product'])
                    ->first();

                $physicalPack = (float)$product['physical_pack'];
                $physicalPcs = (float)$product['physical_pcs'];
                $physicalAllPcs = $physicalPack + $physicalPcs;
                $systemQuantity = (float)($currentStock->current_quantity_pack ?? 0) + (float)($currentStock->current_quantity_pcs ?? 0);
                $difference = $physicalAllPcs - $systemQuantity;

                if (!$currentStock) {
                    $currentStock = new InventoryStockCurrent();
                    $currentStock->id_warehouse = $request->id_warehouse;
                    $currentStock->id_product = $product['id_product'];
                    $currentStock->barcode = $product['barcode'] ?? null;
                    $currentStock->product_name = $product['product_name'] ?? null;
                    $currentStock->current_quantity_pack = 0;
                    $currentStock->current_quantity_pcs = 0;
                    $currentStock->last_updated = now();
                    $currentStock->save();
                }

                $stockOpnameDetail = new StockOpnameDetail();
                $stockOpnameDetail->id_opname = $stockOpname->id_opname;
                $stockOpnameDetail->id_product = $product['id_product'];
                $stockOpnameDetail->product_name = $product['product_name'] ?? $currentStock->product_name ?? null;
                $stockOpnameDetail->barcode = $product['barcode'] ?? $currentStock->barcode ?? null;
                $stockOpnameDetail->system_quantity = $systemQuantity;
                $stockOpnameDetail->physical_pack = $physicalPack;
                $stockOpnameDetail->physical_pcs = $physicalPcs;
                $stockOpnameDetail->physical_all_pcs = $physicalAllPcs;
                $stockOpnameDetail->difference_quantity = $difference;
                $stockOpnameDetail->notes = $product['notes'] ?? null;
                $stockOpnameDetail->save();
            }

            DB::commit();
            return redirect()->route('stock-opname.index')->with('success', 'Stock Opname Berhasil Diperbaharui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error creating Stock Opname: ' . $e->getMessage())->withInput();
        }
    }
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'id_warehouse' => 'required|exists:m_warehouse,id_warehouse',
    //         'opname_date' => 'required|date',
    //         'products' => 'required|array',
    //         'products.*.id_product' => 'required|integer',
    //         'products.*.physical_pack' => 'required|numeric',
    //         'products.*.physical_pcs' => 'required|numeric',
    //     ]);

    //     DB::beginTransaction();
    //     try {
    //         // Generate opname number
    //         $today = Carbon::now()->format('Ymd');
    //         $countToday = StockOpname::whereDate('created_at', Carbon::today())->count() + 1;
    //         $opnameNumber = 'SO-' . $today . '-' . str_pad($countToday, 4, '0', STR_PAD_LEFT);

    //         // Create stock opname header
    //         $stockOpname = StockOpname::create([
    //             'no_opname' => $opnameNumber,
    //             'id_warehouse' => $request->id_warehouse,
    //             'opname_date' => $request->opname_date,
    //             'status' => 'Draft',
    //             'created_by' => Auth::user()->name ?? 'System',
    //         ]);

    //         // Process each product
    //         foreach ($request->products as $product) {
    //             // Get current stock information
    //             $currentStock = InventoryStockCurrent::where('id_warehouse', $request->id_warehouse)
    //                 ->where('id_product', $product['id_product'])
    //                 ->first();

    //             // If product doesn't exist in current stock, create a new entry
    //             if (!$currentStock) {
    //                 // Create new stock entry for this product
    //                 $currentStock = new InventoryStockCurrent([
    //                     'id_warehouse' => $request->id_warehouse,
    //                     'id_product' => $product['id_product'],
    //                     'barcode' => $product['barcode'] ?? null, // You need to ensure this is in your form
    //                     'product_name' => $product['product_name'] ?? null, // You need to ensure this is in your form
    //                     'current_quantity_pack' => 0,
    //                     'current_quantity_pcs' => 0,
    //                     'last_updated' => now(),
    //                 ]);
    //                 $currentStock->save();
    //             }

    //             // Calculate physical total and difference
    //             $physicalPack = (float)$product['physical_pack'];
    //             $physicalPcs = (float)$product['physical_pcs'];
    //             $physicalAllPcs = $physicalPack + $physicalPcs;
    //             $systemQuantity = (float)($currentStock->current_quantity_pack ?? 0) + (float)($currentStock->current_quantity_pcs ?? 0);
    //             $difference = $physicalAllPcs - $systemQuantity;

    //             // Create stock opname detail
    //             StockOpnameDetail::create([
    //                 'id_opname' => $stockOpname->id_opname,
    //                 'id_product' => $product['id_product'],
    //                 'product_name' => $currentStock->product_name ?? $product['product_name'] ?? null,
    //                 'barcode' => $currentStock->barcode ?? $product['barcode'] ?? null,
    //                 'system_quantity' => $systemQuantity,
    //                 'physical_pack' => $physicalPack,
    //                 'physical_pcs' => $physicalPcs,
    //                 'physical_all_pcs' => $physicalAllPcs,
    //                 'difference_quantity' => $difference,
    //                 'notes' => $product['notes'] ?? null,
    //             ]);
    //         }

    //         DB::commit();
    //         return redirect()->route('stock-opname.index')->with('success', 'Stock Opname Berhasil Diperbaharui.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return redirect()->back()->with('error', 'Error creating Stock Opname: ' . $e->getMessage())->withInput();
    //     }
    // }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        $stockOpname = StockOpname::with(['warehouse', 'details'])->findOrFail($id);

        return view('stockopname::online.show', compact('stockOpname'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        abort_if(Gate::denies('stockopname inventory.edit'), 403);

        $stockOpname = StockOpname::with(['warehouse', 'details'])->findOrFail($id);

        if ($stockOpname->status != 'Draft') {
            return redirect()->route('stock-opname.index')->with('error', 'Hanya draf Opname Stock dapat diedit.');
        }

        $warehouses = Warehouse::where('status', 'Active')->get();

        return view('stockopname::edit', compact('stockOpname', 'warehouses'));
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_warehouse' => 'required|exists:m_warehouse,id_warehouse',
            'opname_date' => 'required|date',
            'products' => 'required|array',
            'products.*.id_product' => 'required|integer',
            'products.*.physical_pack' => 'required|numeric',
            'products.*.physical_pcs' => 'required|numeric',
        ]);

        $stockOpname = StockOpname::findOrFail($id);
        if ($stockOpname->status != 'Draft') {
            return redirect()->route('stock-opname.index')->with('error', 'Only draft Stock Opname can be updated.');
        }

        DB::beginTransaction();
        try {
            // Update stock opname header
            $stockOpname->update([
                'id_warehouse' => $request->id_warehouse,
                'opname_date' => $request->opname_date,
            ]);

            // Delete existing details
            StockOpnameDetail::where('id_opname', $stockOpname->id_opname)->delete();

            // Process each product
            foreach ($request->products as $product) {
                // Get current stock information
                $currentStock = InventoryStockCurrent::where('id_warehouse', $request->id_warehouse)
                    ->where('id_product', $product['id_product'])
                    ->first();

                $physicalPack = (float)$product['physical_pack'];
                $physicalPcs = (float)$product['physical_pcs'];
                $physicalAllPcs = $physicalPack + $physicalPcs;

                // Create or update inventory record if it doesn't exist
                if (!$currentStock) {
                    $currentStock = new InventoryStockCurrent();
                    $currentStock->id_warehouse = $request->id_warehouse;
                    $currentStock->id_product = $product['id_product'];
                    $currentStock->barcode = $product['barcode'] ?? null;
                    $currentStock->product_name = $product['product_name'] ?? null;
                    $currentStock->current_quantity_pack = 0;
                    $currentStock->current_quantity_pcs = 0;
                    $currentStock->last_updated = now();
                    $currentStock->save();

                    $systemQuantity = 0;
                } else {
                    $systemQuantity = (float)$currentStock->current_quantity_pack + (float)$currentStock->current_quantity_pcs;
                }

                $difference = $physicalAllPcs - $systemQuantity;

                // Create new stock opname detail
                StockOpnameDetail::create([
                    'id_opname' => $stockOpname->id_opname,
                    'id_product' => $product['id_product'],
                    'product_name' => $product['product_name'] ?? $currentStock->product_name ?? null,
                    'barcode' => $product['barcode'] ?? $currentStock->barcode ?? null,
                    'system_quantity' => $systemQuantity,
                    'physical_pack' => $physicalPack,
                    'physical_pcs' => $physicalPcs,
                    'physical_all_pcs' => $physicalAllPcs,
                    'difference_quantity' => $difference,
                    'notes' => $product['notes'] ?? null,
                ]);
            }

            DB::commit();
            return redirect()->route('stock-opname.index')->with('success', 'Stock Opname updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error updating Stock Opname: ' . $e->getMessage())->withInput();
        }
    }
    // public function update(Request $request, $id)
    // {
    //     $request->validate([
    //         'id_warehouse' => 'required|exists:m_warehouse,id_warehouse',
    //         'opname_date' => 'required|date',
    //         'products' => 'required|array',
    //         'products.*.id_product' => 'required|integer',
    //         'products.*.physical_pack' => 'required|numeric',
    //         'products.*.physical_pcs' => 'required|numeric',
    //     ]);

    //     $stockOpname = StockOpname::findOrFail($id);

    //     if ($stockOpname->status != 'Draft') {
    //         return redirect()->route('stock-opname.index')->with('error', 'Only draft Stock Opname can be updated.');
    //     }

    //     DB::beginTransaction();
    //     try {
    //         // Update stock opname header
    //         $stockOpname->update([
    //             'id_warehouse' => $request->id_warehouse,
    //             'opname_date' => $request->opname_date,
    //         ]);

    //         // Delete existing details
    //         StockOpnameDetail::where('id_opname', $stockOpname->id_opname)->delete();

    //         // Process each product
    //         foreach ($request->products as $product) {
    //             // Get current stock information
    //             $currentStock = InventoryStockCurrent::where('id_warehouse', $request->id_warehouse)
    //                 ->where('id_product', $product['id_product'])
    //                 ->first();

    //             if (!$currentStock) {
    //                 continue; // Skip if product not found in inventory
    //             }

    //             // Calculate physical total and difference
    //             $physicalPack = (float)$product['physical_pack'];
    //             $physicalPcs = (float)$product['physical_pcs'];
    //             $physicalAllPcs = $physicalPack + $physicalPcs;
    //             $systemQuantity = (float)$currentStock->current_quantity_pack + (float)$currentStock->current_quantity_pcs;
    //             $difference = $physicalAllPcs - $systemQuantity;

    //             // Create new stock opname detail
    //             StockOpnameDetail::create([
    //                 'id_opname' => $stockOpname->id_opname,
    //                 'id_product' => $product['id_product'],
    //                 'product_name' => $currentStock->product_name,
    //                 'barcode' => $currentStock->barcode,
    //                 'system_quantity' => $systemQuantity,
    //                 'physical_pack' => $physicalPack,
    //                 'physical_pcs' => $physicalPcs,
    //                 'physical_all_pcs' => $physicalAllPcs,
    //                 'difference_quantity' => $difference,
    //                 'notes' => $product['notes'] ?? null,
    //             ]);
    //         }

    //         DB::commit();
    //         return redirect()->route('stock-opname.index')->with('success', 'Stock Opname updated successfully.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return redirect()->back()->with('error', 'Error updating Stock Opname: ' . $e->getMessage())->withInput();
    //     }
    // }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function complete($id)
    {
        $stockOpname = StockOpname::with('details')->findOrFail($id);

        if ($stockOpname->status != 'Draft') {
            return redirect()->route('stock-opname.index')->with('error', 'Only draft Stock Opname can be completed.');
        }

        DB::beginTransaction();
        try {
            // Update stock opname status
            $stockOpname->update([
                'status' => 'Completed'
            ]);

            // Process each product from the details
            foreach ($stockOpname->details as $detail) {
                // Get current stock
                $currentStock = InventoryStockCurrent::where('id_warehouse', $stockOpname->id_warehouse)
                    ->where('id_product', $detail->id_product)
                    ->first();

                if (!$currentStock) {
                    continue; // Skip if product not found
                }

                // Current quantities before change
                $oldQuantityPack = $currentStock->current_quantity_pack;
                $oldQuantityPcs = $currentStock->current_quantity_pcs;
                $oldTotalQuantity = $oldQuantityPack + $oldQuantityPcs;

                // New quantities
                $newQuantityPack = $detail->physical_pack;
                $newQuantityPcs = $detail->physical_pcs;
                $newTotalQuantity = $newQuantityPack + $newQuantityPcs;

                // Update current stock
                $currentStock->update([
                    'current_quantity_pack' => $newQuantityPack,
                    'current_quantity_pcs' => $newQuantityPcs,
                    'last_updated' => now()
                ]);

                // Create mutation record
                $inQty = 0;
                $outQty = 0;

                if ($newTotalQuantity > $oldTotalQuantity) {
                    $inQty = $newTotalQuantity - $oldTotalQuantity;
                } else if ($oldTotalQuantity > $newTotalQuantity) {
                    $outQty = $oldTotalQuantity - $newTotalQuantity;
                }

                InventoryStockMutasi::create([
                    'id_product' => $detail->id_product,
                    'barcode' => $detail->barcode,
                    'product_name' => $detail->product_name,
                    'qty_before' => $oldTotalQuantity,
                    'qty' => $newTotalQuantity,
                    'in1' => $inQty,
                    'out1' => $outQty,
                    'saldo' => $newTotalQuantity,
                    'trans_type' => 'STOCK_OPNAME',
                    'trans_no' => $stockOpname->no_opname,
                    'created_by' => Auth::user()->name ?? 'System',
                    'create_date' => now(),
                    'created_at' => now()
                ]);
            }

            DB::commit();
            return redirect()->route('stock-opname.index')->with('success', 'Stock Opname completed successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error completing Stock Opname: ' . $e->getMessage());
        }
    }

    public function verify($id)
    {
        $stockOpname = StockOpname::findOrFail($id);

        if ($stockOpname->status != 'Completed') {
            return redirect()->route('stock-opname.index')->with('error', 'Only completed Stock Opname can be verified.');
        }

        $stockOpname->update([
            'status' => 'Verified'
        ]);

        return redirect()->route('stock-opname.index')->with('success', 'Stock Opname verified successfully.');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        abort_if(Gate::denies('stockopname inventory.delete'), 403);

        $stockOpname = StockOpname::findOrFail($id);

        if ($stockOpname->status != 'Draft') {
            return redirect()->route('stock-opname.index')->with('error', 'Only draft Stock Opname can be deleted.');
        }

        DB::beginTransaction();
        try {
            // Delete details first
            StockOpnameDetail::where('id_opname', $stockOpname->id_opname)->delete();

            // Delete header
            $stockOpname->delete();

            DB::commit();
            return redirect()->route('stock-opname.index')->with('success', 'Stock Opname deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error deleting Stock Opname: ' . $e->getMessage());
        }
    }
}
