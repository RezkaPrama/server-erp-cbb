<?php

namespace Modules\StockOpname\Http\Controllers;

use App\Models\Master\InventoryRawMaterialsStockCurrent;
use App\Models\Master\Product;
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

class StockOpnameManufactureController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        abort_if(Gate::denies('stockopname manufacture.index'), 403);

        $stockOpnameList = StockOpname::with('warehouse')
            ->whereHas('warehouse', function ($query) {
                $query->where('warehouse_produksi', 1);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);


        return view('stockopname::manufacture.index', compact('stockOpnameList'));
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        abort_if(Gate::denies('stockopname manufacture.create'), 403);

        $warehouses = Warehouse::where('warehouse_produksi', 1)->get();
        $products = Product::where('set_buy', 1)->where('status', 'Active')->get();

        return view('stockopname::manufacture.create', compact('warehouses', 'products'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function getStockCurrent(Request $request)
    {
        $warehouseId = $request->id_warehouse;
        $currentStocks = InventoryRawMaterialsStockCurrent::where('id_warehouse', $warehouseId)->get();

        // Get product names for each stock item
        $currentStocks = $currentStocks->map(function ($item) {
            // Mengambil nama produk dari model Product
            $product = Product::find($item->id_product);
            if ($product) {
                $item->product_name = $product->name;
            } else {
                $item->product_name = 'Produk tidak ditemukan';
            }
            return $item;
        });

        return response()->json([
            'success' => true,
            'data' => $currentStocks
        ]);
    }
    // public function getStockCurrent(Request $request)
    // {
    //     $warehouseId = $request->id_warehouse;
    //     $currentStocks = InventoryRawMaterialsStockCurrent::where('id_warehouse', $warehouseId)->get();

    //     return response()->json([
    //         'success' => true,
    //         'data' => $currentStocks
    //     ]);
    // }

    /**
     * Search for a product by barcode or name
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function searchProduct(Request $request)
    {
        $warehouseId = $request->id_warehouse;
        $id = $request->id;

        // First search in the master product table
        $masterProduct = Product::where(function ($query) use ($id) {
            $query->where('id', $id);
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
        $currentStock = InventoryRawMaterialsStockCurrent::where('id_warehouse', $warehouseId)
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
            'qty' => 0,
            'bs_a_qty' => 0,
            'bs_b_qty' => 0,
            'bs_c_qty' => 0,
            'majun_gram' => 0,
            'cones_quantity' => 0,
        ];

        return response()->json([
            'success' => true,
            'data' => $newStockItem,
            'message' => 'New product added to stock opname'
        ]);
    }

    public function getProduct()
    {
        $products = Product::where('set_buy', 1)
            ->where('status', 'Active')
            ->get();

        return response()->json($products);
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
            'products.*.physical_qty' => 'required|numeric',
            'products.*.bs_a_qty' => 'required|numeric',
            'products.*.bs_b_qty' => 'required|numeric',
            'products.*.bs_c_qty' => 'required|numeric',
            'products.*.majun_gram' => 'required|numeric',
            'products.*.cones_quantity' => 'required|numeric',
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
                'type' => 'manufacture',
            ]);

            // Process each product
            foreach ($request->products as $product) {
                // Get current stock from the raw materials stock table
                $currentStock = DB::table('t_inventory_raw_materials_stock_current')
                    ->where('id_warehouse', $request->id_warehouse)
                    ->where('id_product', $product['id_product'])
                    ->first();

                $physicalQty = (float)$product['physical_qty'];
                $systemQuantity = (float)($currentStock->qty ?? 0);
                $difference = $physicalQty - $systemQuantity;

                // Create new stock record if not exists
                if (!$currentStock) {
                    $currentStock = DB::table('t_inventory_raw_materials_stock_current')->insert([
                        'id_warehouse' => $request->id_warehouse,
                        'id_product' => $product['id_product'],
                        'barcode' => $product['barcode'] ?? null,
                        'product_name' => $product['product_name'] ?? null,
                        'qty' => 0,
                        'bs_a_qty' => 0,
                        'bs_b_qty' => 0,
                        'bs_c_qty' => 0,
                        'majun_gram' => 0,
                        'cones_quantity' => 0,
                        'last_updated' => now()
                    ]);

                    $currentStock = DB::table('t_inventory_raw_materials_stock_current')
                        ->where('id_warehouse', $request->id_warehouse)
                        ->where('id_product', $product['id_product'])
                        ->first();
                }

                // Create stock opname detail record
                $stockOpnameDetail = new StockOpnameDetail();
                $stockOpnameDetail->id_opname = $stockOpname->id_opname;
                $stockOpnameDetail->id_product = $product['id_product'];
                $stockOpnameDetail->product_name = $product['product_name'] ?? $currentStock->product_name ?? null;
                $stockOpnameDetail->barcode = $product['barcode'] ?? $currentStock->barcode ?? null;
                $stockOpnameDetail->system_quantity = $systemQuantity;
                $stockOpnameDetail->physical_pack = $physicalQty;
                $stockOpnameDetail->physical_pcs = 0;
                $stockOpnameDetail->physical_all_pcs = 0;
                $stockOpnameDetail->difference_quantity = $difference;
                $stockOpnameDetail->notes = $product['notes'] ?? null;
                // Additional raw material specific fields
                $stockOpnameDetail->bs_a_qty = $product['bs_a_qty'] ?? 0;
                $stockOpnameDetail->bs_b_qty = $product['bs_b_qty'] ?? 0;
                $stockOpnameDetail->bs_c_qty = $product['bs_c_qty'] ?? 0;
                $stockOpnameDetail->majun_gram = $product['majun_gram'] ?? 0;
                $stockOpnameDetail->cones_quantity = $product['cones_quantity'] ?? 0;
                $stockOpnameDetail->save();

                // If you want to actually update the stock immediately (optional)
                // Usually stock opname requires approval before updating actual stock
                /*
            DB::table('t_inventory_raw_materials_stock_current')
                ->where('id_warehouse', $request->id_warehouse)
                ->where('id_product', $product['id_product'])
                ->update([
                    'qty' => $physicalQty,
                    'bs_a_qty' => $product['bs_a_qty'] ?? 0,
                    'bs_b_qty' => $product['bs_b_qty'] ?? 0,
                    'bs_c_qty' => $product['bs_c_qty'] ?? 0,
                    'majun_gram' => $product['majun_gram'] ?? 0,
                    'cones_quantity' => $product['cones_quantity'] ?? 0,
                    'last_updated' => now()
                ]);

            // Record stock mutation if needed
            DB::table('t_inventory_raw_materials_stock_mutasi')->insert([
                'id_product' => $product['id_product'],
                'barcode' => $product['barcode'] ?? null,
                'product_name' => $product['product_name'] ?? null,
                'qty_before' => $systemQuantity,
                'qty' => $difference,
                'in1' => $difference > 0 ? abs($difference) : 0,
                'out1' => $difference < 0 ? abs($difference) : 0,
                'id_warehouse' => $request->id_warehouse,
                'reference_id' => $stockOpname->id_opname,
                'reference_number' => $opnameNumber,
                'reference_type' => 'stock_opname',
                'notes' => 'Stock Opname Adjustment',
                'created_at' => now(),
                'created_by' => Auth::user()->name ?? 'System'
            ]);
            */
            }

            DB::commit();
            return redirect()->route('stock-opname-manufacture.index')->with('success', 'Stock Opname Berhasil Diperbaharui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error creating Stock Opname: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function show($id)
    {
        $stockOpname = StockOpname::with(['warehouse', 'details'])->findOrFail($id);

        return view('stockopname::manufacture.show', compact('stockOpname'));
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('stockopname::edit');
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function complete($id)
    {
        $stockOpname = StockOpname::with('details')->findOrFail($id);
        if ($stockOpname->status != 'Draft') {
            return redirect()->route('stock-opname-manufacture.index')->with('error', 'Only draft Stock Opname can be completed.');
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
                $currentStock = DB::table('t_inventory_raw_materials_stock_current')
                    ->where('id_warehouse', $stockOpname->id_warehouse)
                    ->where('id_product', $detail->id_product)
                    ->first();

                // Current quantity before change
                $oldQuantity = $currentStock ? $currentStock->qty : 0;

                // New quantities from form
                $newQuantity = $detail->physical_all_pcs; // Assuming this is the total quantity

                if ($currentStock) {
                    // Update existing stock record
                    DB::table('t_inventory_raw_materials_stock_current')
                        ->where('id_warehouse', $stockOpname->id_warehouse)
                        ->where('id_product', $detail->id_product)
                        ->update([
                            'qty' => $detail->physical_pack,
                            'bs_a_qty' => $detail->bs_a_qty,
                            'bs_b_qty' => $detail->bs_b_qty,
                            'bs_c_qty' => $detail->bs_c_qty,
                            'majun_gram' => $detail->majun_gram,
                            'cones_quantity' => $detail->cones_quantity,
                            'status' => 'Active',
                            'last_updated' => now()
                        ]);
                } else {
                    // Insert new stock record
                    DB::table('t_inventory_raw_materials_stock_current')->insert([
                        'id_warehouse' => $stockOpname->id_warehouse,
                        'id_product' => $detail->id_product,
                        'barcode' => $detail->barcode,
                        'product_name' => $detail->product_name,
                        'qty' => $newQuantity,
                        'bs_a_qty' => $detail->bs_a_qty,
                        'bs_b_qty' => $detail->bs_b_qty,
                        'bs_c_qty' => $detail->bs_c_qty,
                        'majun_gram' => $detail->majun_gram,
                        'cones_quantity' => $detail->cones_quantity,
                        'status' => 'Active',
                        'last_updated' => now()
                    ]);
                }

                // Calculate in/out quantities
                $inQty = 0;
                $outQty = 0;
                if ($newQuantity > $oldQuantity) {
                    $inQty = $newQuantity - $oldQuantity;
                } else if ($oldQuantity > $newQuantity) {
                    $outQty = $oldQuantity - $newQuantity;
                }

                // Create mutation record
                DB::table('t_inventory_raw_materials_stock_mutasi')->insert([
                    'id_product' => $detail->id_product,
                    'barcode' => $detail->barcode,
                    'product_name' => $detail->product_name,
                    'qty_before' => $oldQuantity,
                    'qty' => $newQuantity,
                    'in1' => $inQty,
                    'out1' => $outQty,
                    'saldo' => $newQuantity,
                    'trans_type' => 'STOCK_OPNAME',
                    'trans_no' => $stockOpname->no_opname,
                    'created_by' => Auth::user()->name ?? 'System',
                    'create_date' => now(),
                    'created_at' => now(),
                    'cones_quantity' => $detail->cones_quantity
                ]);
            }

            DB::commit();
            return redirect()->route('stock-opname-manufacture.index')->with('success', 'Stock Opname completed successfully.');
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
        abort_if(Gate::denies('stockopname manufacture.delete'), 403);

        $stockOpname = StockOpname::findOrFail($id);

        if ($stockOpname->status != 'Draft') {
            return redirect()->route('stock-opname-manufacture.index')->with('error', 'Only draft Stock Opname can be deleted.');
        }

        DB::beginTransaction();
        try {
            // Delete details first
            StockOpnameDetail::where('id_opname', $stockOpname->id_opname)->delete();

            // Delete header
            $stockOpname->delete();

            DB::commit();
            return redirect()->route('stock-opname-manufacture.index')->with('success', 'Stock Opname deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error deleting Stock Opname: ' . $e->getMessage());
        }
    }
}
