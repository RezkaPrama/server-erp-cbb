<?php

namespace App\Http\Controllers\Admin\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\InventoryRawMaterialsStockCurrent;
use App\Models\Master\InventoryStockCurrent;
use App\Models\Master\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class WarehouseController extends Controller
{

    /**
     * __construct
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['permission:master gudang.index|master gudang.create|master gudang.edit|master gudang.delete']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // First, let's collect all warehouses
        $warehouses = DB::table('m_warehouse as w')->get();

        // Process each warehouse to get the correct stock data
        foreach ($warehouses as $warehouse) {
            if ($warehouse->warehouse_produksi == 1) {
                // For production warehouses, get data from raw materials stock
                $stockData = DB::table('t_inventory_raw_materials_stock_current')
                    ->select(
                        DB::raw('COALESCE(SUM(qty), 0) as total_stock'),
                        DB::raw('COUNT(DISTINCT id_product) as total_products')
                    )
                    ->where('id_warehouse', $warehouse->id_warehouse)
                    ->first();
            } else {
                // For regular warehouses, get data from inventory stock
                $stockData = DB::table('t_inventory_stock_current')
                    ->select(
                        DB::raw('COALESCE(SUM(current_quantity_pack), 0) as total_stock'),
                        DB::raw('COUNT(DISTINCT id_product) as total_products')
                    )
                    ->where('id_warehouse', $warehouse->id_warehouse)
                    ->first();
            }

            // Add the stock data to warehouse object
            $warehouse->total_stock = $stockData->total_stock;
            $warehouse->total_products = $stockData->total_products;
        }

        return view('admin.master.warehouse.index', compact('warehouses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Get warehouse information
        $warehouse = Warehouse::where('id_warehouse', $id)->first();

        if (!$warehouse) {
            return redirect()->route('admin.master.warehouse.index')->with('error', 'Gudang tidak ditemukan');
        }

        // Determine which stock table to use based on warehouse_produksi flag
        if ($warehouse->warehouse_produksi == 1) {
            // For production warehouses, get data from raw materials stock
            $stocks = InventoryRawMaterialsStockCurrent::with('product')
                ->where('id_warehouse', $id)
                ->orderBy('product_name')
                ->get();

            $totalStock = $stocks->sum('qty');
        } else {
            // For regular warehouses, get data from inventory stock
            $stocks = InventoryStockCurrent::with('product')
                ->where('id_warehouse', $id)
                ->orderBy('product_name')
                ->get();

            // Use current_quantity_pack instead of qty for regular warehouses
            $totalStock = $stocks->sum('current_quantity_pack');
        }

        // Calculate summary
        $totalProducts = $stocks->count();
        $isProductionWarehouse = $warehouse->warehouse_produksi == 1;

        return view('admin.master.warehouse.show', compact(
            'warehouse',
            'stocks',
            'totalStock',
            'totalProducts',
            'isProductionWarehouse'
        ));
    }
    // public function show(string $id)
    // {
    //     // Get warehouse information
    //     $warehouse = DB::table('m_warehouse')->where('id_warehouse', $id)->first();

    //     if (!$warehouse) {
    //         return redirect()->route('admin.master.warehouse.index')->with('error', 'Gudang tidak ditemukan');
    //     }

    //     $stocks = InventoryRawMaterialsStockCurrent::where('id_warehouse', $id)
    //         ->orderBy('product_name')
    //         ->get();

    //     // Calculate summary
    //     $totalStock = $stocks->sum('qty');
    //     $totalProducts = $stocks->count();

    //     return view('admin.master.warehouse.show', compact('warehouse', 'stocks', 'totalStock', 'totalProducts'));
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
