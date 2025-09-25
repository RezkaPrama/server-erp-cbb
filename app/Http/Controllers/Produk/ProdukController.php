<?php

namespace App\Http\Controllers\Produk;

use Illuminate\Http\Request;
use App\Models\Produk\m_product;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Master\Supplier;
use App\Models\BomItems\m_bom_items;
use Illuminate\Support\Facades\File;
use App\Models\BomProcess\m_bom_process;

class ProdukController extends Controller
{
    public function index()
    {
       
        $m_product = m_product::all();//Ambil semua produk dari database
        return view('admin/produk.create', compact('m_product'));
    }

    public function store(Request $request)
    {
        $m_product = m_product::all();//Ambil semua produk dari database

        $image_file = $request->file('image');
        $image_ekstensi = $image_file->extension();
        $image_nama = date('ymdhis').".".$image_ekstensi;
        $image_file->move(public_path('image'),$image_nama);

        $m_product = [
            'image'=>$image_nama,
            'name'=>$request->input('name'),
            'id_brand'=>$request->input('id_brand'),
            'type'=>$request->input('type'),
            'description'=>$request->input('description'),
            'barcode'=>$request->input('barcode'),
            'cogs'=>$request->input('cogs'),
            'price_buy'=>$request->input('price_buy'),
            'price_buy_unit'=>$request->input('price_buy_unit'),
            'price_sell'=>$request->input('price_sell'),
            'margin'=>$request->input('margin'),
            'discount'=>$request->input('discount'),
            'set_buy'=>$request->input('set_buy'),
            'set_sell'=>$request->input('set_sell'),
            'status'=>$request->input('status'),
            'weight'=>$request->input('weight'),
            'id_uom'=>$request->input('id_uom'),
            'volume'=>$request->input('volume'),
            'account_inventory'=>$request->input('account_inventory'),
            'account_sale'=>$request->input('account_sale'),
            'account_cogs'=>$request->input('account_cogs'),
            'account_expense'=>$request->input('account_expense'),
            'akronim'=>$request->input('akronim'),
            'art'=>$request->input('art'),
            'id_color'=>$request->input('id_color'),
            'id_size'=>$request->input('id_size'),
            'supplier_name'=>$request->input('supplier_name'),
            'color'=>$request->input('color'),
            'size'=>$request->input('size'),
            'quantity'=>$request->input('quantity'),
            'price_per_unit'=>$request->input('price_per_unit'),
            'total_price'=>$request->input('total_price'),
            'normal'=>$request->input('normal'),
            'counter'=>$request->input('counter'),
            'netto'=>$request->input('netto'),
            'khusus'=>$request->input('khusus'),
            'obral'=>$request->input('obral'),
            'laba'=>$request->input('laba'),
            'idkategori'=>$request->input('idkategori'),
            'group_trans'=>$request->input('group_trans'),
            'id_jenis_barang'=>$request->input('id_jenis_barang'),
            'idmerk'=>$request->input('idmerk'),
        ];
        
        m_product::create($m_product);
        return redirect()->route('produk.detail')->with('success','Produk Berhasil Disimpan');
    }

    
    public function show()
    {
        return view('admin/produk.detail')->with('m_product', m_product::all());
    }

   
    public function edit(string $id_product)
    {
        return view('admin/produk.edit')->with('m_product', m_product::find($id_product));
    }

    public function getData()
    {
        $products = m_product::all();
        $components = m_bom_items::all();
        $workOrders = m_bom_process::all();

        return response()->json([
            'products' => $products,
            'components' => $components,
            'workOrders' => $workOrders
        ]);
    }

    public function getProductData($productId)
    {
        // Ambil data produk dari tabel m_product
        $product = m_product::where('id', $productId)->first();

        // Join tabel m_bom_items untuk mendapatkan komponen produk
        $components = DB::table('m_bom_items')
            ->join('m_products', 'm_bom_items.bom_id', '=', 'm_products.id')
            ->select('m_bom_items.*')
            ->where('m_bom_items.bom_id', $productId)
            ->get();

        // Join tabel m_bom_process untuk mendapatkan work order
        $workOrders = DB::table('m_bom_process')
            ->join('m_products', 'm_bom_process.bom_id', '=', 'm_products.id')
            ->select('m_bom_process.*')
            ->where('m_bom_process.bom_id', $productId)
            ->get();

        return response()->json([
            'product' => $product,
            'components' => $components,
            'workOrders' => $workOrders
        ]);
    }

   
    public function update(Request $request, string $id_product)
    {
       $m_product = [
            'name'=>$request->input('name'),
            'id_brand'=>$request->input('id_brand'),
            'type'=>$request->input('type'),
            'description'=>$request->input('description'),
            'barcode'=>$request->input('barcode'),
            'cogs'=>$request->input('cogs'),
            'price_buy'=>$request->input('price_buy'),
            'price_buy_unit'=>$request->input('price_buy_unit'),
            'price_sell'=>$request->input('price_sell'),
            'margin'=>$request->input('margin'),
            'discount'=>$request->input('discount'),
            'set_buy'=>$request->input('set_buy'),
            'set_sell'=>$request->input('set_sell'),
            'status'=>$request->input('status'),
            'weight'=>$request->input('weight'),
            'id_uom'=>$request->input('id_uom'),
            'volume'=>$request->input('volume'),
            'account_inventory'=>$request->input('account_inventory'),
            'account_sale'=>$request->input('account_sale'),
            'account_cogs'=>$request->input('account_cogs'),
            'account_expense'=>$request->input('account_expense'),
            'akronim'=>$request->input('akronim'),
            'art'=>$request->input('art'),
            'id_color'=>$request->input('id_color'),
            'id_size'=>$request->input('id_size'),
            'supplier_name'=>$request->input('supplier_name'),
            'color'=>$request->input('color'),
            'size'=>$request->input('size'),
            'quantity'=>$request->input('quantity'),
            'price_per_unit'=>$request->input('price_per_unit'),
            'total_price'=>$request->input('total_price'),
            'normal'=>$request->input('normal'),
            'counter'=>$request->input('counter'),
            'netto'=>$request->input('netto'),
            'khusus'=>$request->input('khusus'),
            'obral'=>$request->input('obral'),
            'laba'=>$request->input('laba'),
            'idkategori'=>$request->input('idkategori'),
            'group_trans'=>$request->input('group_trans'),
            'id_jenis_barang'=>$request->input('id_jenis_barang'),
            'idmerk'=>$request->input('idmerk'),
        ];

        if($request->hasFile('image')){
            $request->validate([
                'image'=>'mimes:jpeg,jpg,png,gif'
            ],[
                'image.mimes'=>'Foto yang diupload hanya berekstensi JPEG,JPG,PNG dan GIF'
            ]);
            $image_file = $request->file('image');
            $image_ekstensi = $image_file->extension();
            $image_nama = date('ymdhis').".".$image_ekstensi;
            $image_file->move(public_path('image'),$image_nama);     
            
            $m_product_image = m_product::where('id_product',$id_product)->first();
            File::delete(public_path('image').'/'.$m_product_image->image);
            
            $m_product['image'] = $image_nama;
        }
        

        m_product::where('id_product',$id_product)->update($m_product);
        return redirect()->route('produk.detail')->with('success','Data Berhasil Diubah'); 
    }

   
    public function destroy(string $id_product)
    {
        m_product::where('id_product',$id_product)->delete();
        return redirect()->route('produk.detail')->with('success','Produk Berhasil Dihapus');
    }
}
