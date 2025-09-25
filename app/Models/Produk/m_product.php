<?php

namespace App\Models\Produk;

use App\Models\BomItems\m_bom_items;
use App\Models\BomProcess\m_bom_process;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class m_product extends Model
{
    use HasFactory;
    protected $table = 'm_product';
    protected $primaryKey = 'id';
    protected $fillable = ['image','name','id_brand','type','id_category','description','barcode','cogs',
    'price_buy','price_buy_unit','price_sell','margin','discount','set_buy','set_sell','status','weight',
    'id_uom','volume','account_inventory','account_sale','account_cogs','account_expense','akronim','art',
    'id_color','id_size','supplier_name','color','size','quantity','price_per_unit','total_price','normal',
    'counter','netto','khusus','obral','laba','idkategori','group_trans','id_jenis_barang','idmerk'];


}
