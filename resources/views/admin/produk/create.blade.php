@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Input Produk</h1>
    </div>

        <form action="{{ route('produk.simpan') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col">
                    <span class="required d-block text-start ms-1">Image</span>
                    <input class="form-control" type="file" id="image" name="image">
                </div>
                <div class="col">
                    <span class="required d-block text-start ms-1">Nama Produk</span>
                  <input type="text" class="form-control" name="name" value="{{ old('name') }}" aria-label="Last name">
                </div>
            </div>


            <div class="row g-3">
                <div class="col">
                    <span class="required d-block text-start ms-1">Id Brand</span>
                    <input class="form-control" type="number" id="id_brand" name="id_brand" value="{{ old('id_brand') }}">
                </div>
                <div class="col">
                    <span class="required d-block text-start ms-1">Type</span>
                    <select id="type" name="type" class="form-select">
                      <option selected>Select...</option>
                      <option value="Layanan">Layanan</option>
                      <option value="Barang persediaan">Barang persediaan</option>
                      <option value="Barang Habis Pakai">Barang Habis Pakai</option>
                      <option value="Hantag">Hantag</option>
                      <option value="Sticker">Sticker</option>
                      <option value="Band">Band</option>
                      <option value="Hanger">Hanger</option>
                      <option value="Benang">Benang</option>
                      <option value="Plastik">Plastik</option>
                      <option value="Struk">Struk</option>
                      <option value="Spandek">Spandek</option>
                      <option value="Karpet">Karpet</option>                    
                    </select>
                  </div>
            </div>



              <div class="row g-3">
                <div class="col">
                    <span class="required d-block text-start ms-1">Barcode</span>
                    <input type="text" class="form-control" name="barcode" value="{{ old('barcode') }}" aria-label="Last name">
                </div>
                <div class="col">
                    <span class="required d-block text-start ms-1">Cogs</span>
                    <input type="text" name="cogs" class="form-control" value="{{ old('cogs') }}">
                </div>
                </div>

                <div class="row g-3">
                    <div class="col">
                        <span class="required d-block text-start ms-1">Harga Beli</span>
                        <input type="number" class="form-control" name="price_buy" value="{{ old('price_buy') }}" aria-label="Last name">
                    </div>
                    <div class="col">
                        <span class="required d-block text-start ms-1">Harga Beli Per Unit</span>
                        <input type="number" name="price_buy_unit" class="form-control" value="{{ old('price_buy_unit') }}">
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col">
                        <span class="required d-block text-start ms-1">Harga Jual</span>
                        <input type="number" class="form-control" name="price_sell" value="{{ old('price_sell') }}" aria-label="Last name">
                    </div>
                    <div class="col">
                        <span class="required d-block text-start ms-1">Margin</span>
                        <input type="number" name="margin" class="form-control" value="{{ old('margin') }}">
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col">
                        <span class="required d-block text-start ms-1">Set Sell</span>
                        <input type="number" class="form-control" name="set_sell" value="{{ old('set_sell') }}" aria-label="Last name">
                    </div>
                    <div class="col">
                        <span class="required d-block text-start ms-1">Status</span>
                        <select name="status" id="status" class="form-select">
                            <option selected>Select...</option>
                            <option value="Active">Active</option>
                            <option value="Non Active">Non Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>                    
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col">
                        <span class="required d-block text-start ms-1">Weight</span>
                        <input type="number" class="form-control" name="weight" value="{{ old('weight') }}" aria-label="Last name">
                    </div>
                    <div class="col">
                        <span class="required d-block text-start ms-1">Id Uom</span>
                        <input type="number" name="id_uom" class="form-control" value="{{ old('id_uom') }}">
                    </div>
                </div>

            
                <div class="row g-3">
                    <div class="col">
                        <span class="required d-block text-start ms-1">Volume</span>
                        <input type="number" class="form-control" name="volume" value="{{ old('volume') }}" aria-label="Last name">
                    </div>
                    <div class="col">
                        <span class="required d-block text-start ms-1">Account Inventory</span>
                        <input type="number" name="account_inventory" class="form-control" value="{{ old('account_inventory') }}">
                    </div>
                </div>


                <div class="row g-3">
                    <div class="col">
                        <span class="required d-block text-start ms-1">Account Sale</span>
                        <input type="number" class="form-control" name="account_sale" value="{{ old('account_sale') }}" aria-label="Last name">
                    </div>
                    <div class="col">
                        <span class="required d-block text-start ms-1">Account Cogs</span>
                        <input type="number" name="account_cogs" class="form-control" value="{{ old('account_cogs') }}">
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col">
                        <span class="required d-block text-start ms-1">Account Expense</span>
                        <input type="number" class="form-control" name="account_expense" value="{{ old('account_expense') }}" aria-label="Last name">
                    </div>
                    <div class="col">
                        <span class="required d-block text-start ms-1">Akronim</span>
                        <input type="number" name="akronim" class="form-control" value="{{ old('akronim') }}">
                    </div>
                </div>


                <div class="row g-3">
                    <div class="col">
                        <span class="required d-block text-start ms-1">Art</span>
                        <input type="text" class="form-control" name="art" value="{{ old('art') }}" aria-label="Last name">
                    </div>
                    <div class="col">
                        <span class="required d-block text-start ms-1">Id Color</span>
                        <input type="number" name="id_color" class="form-control" value="{{ old('id_color') }}">
                    </div>
                </div>

            <div class="row g-3">
                <div class="col">
                    <span class="required d-block text-start ms-1">Id Size</span>
                    <input type="number" class="form-control" name="id_size" value="{{ old('id_size') }}" aria-label="Last name">
                </div>
                <div class="col">
                    <span class="required d-block text-start ms-1">Nama Supplier</span>
                    <select name="supplier_name" id="supplier_name" class="form-select">
                        <option selected>Select...</option>
                        <option value="Mitra Plastik">Mitra Plastik</option>
                        <option value="Akiong">Akiong</option>
                        <option value="Aliong">Aliong</option>
                        <option value="Apollo">Apollo</option>
                        <option value="Charmor">Charmor</option>
                        <option value="PT. Sinle">PT. Sinle</option>
                        <option value="Hong Fu Hua">Hong Fu Hua</option>
                        <option value="Indowarna">Indowarna</option>
                        <option value="TMJP">TMJP</option>
                        <option value="Nirwana">Nirwana</option>
                        <option value="Raziq ATK">Raziq ATK</option>
                        <option value="Textfibre">Textfibre</option>
                        <option value="PT. Central Mandiri">PT. Central Mandiri</option>
                        <option value="Yuniko">Yuniko</option>
                    </select>                
                </div>
            </div>


            <div class="row g-3">
                <div class="col">
                    <span class="required d-block text-start ms-1">Color</span>
                    <input type="text" class="form-control" name="color" value="{{ old('color') }}" aria-label="Last name">
                </div>
                <div class="col">
                    <span class="required d-block text-start ms-1">Size</span>
                    <input type="number" name="size" class="form-control" value="{{ old('size') }}">
                </div>
            </div>

            <div class="row g-3">
                <div class="col">
                    <span class="required d-block text-start ms-1">Quantity</span>
                    <input type="number" class="form-control" name="quantity" value="{{ old('quantity') }}" aria-label="Last name">
                </div>
                <div class="col">
                    <span class="required d-block text-start ms-1">Harga Per Unit</span>
                    <input type="number" name="price_per_unit" class="form-control" value="{{ old('price_per_unit') }}">
                </div>
            </div>


            <div class="row g-3">
                <div class="col">
                    <span class="required d-block text-start ms-1">Total Harga</span>
                    <input type="number" class="form-control" name="total_price" value="{{ old('total_price') }}" aria-label="Last name">
                </div>
                <div class="col">
                    <span class="required d-block text-start ms-1">Normal</span>
                    <input type="number" name="normal" class="form-control" value="{{ old('normal') }}">
                </div>
            </div>


            <div class="row g-3">
                <div class="col">
                    <span class="required d-block text-start ms-1">Counter</span>
                    <input type="number" class="form-control" name="counter" value="{{ old('counter') }}" aria-label="Last name">
                </div>
                <div class="col">
                    <span class="required d-block text-start ms-1">Netto</span>
                    <input type="number" name="netto" class="form-control" value="{{ old('netto') }}">
                </div>
            </div>

            <div class="row g-3">
                <div class="col">
                    <span class="required d-block text-start ms-1">Khusus</span>
                    <input type="number" class="form-control" name="khusus" value="{{ old('khusus') }}" aria-label="Last name">
                </div>
                <div class="col">
                    <span class="required d-block text-start ms-1">Obral</span>
                    <input type="number" name="obral" class="form-control" value="{{ old('obral') }}">
                </div>
            </div>

            <div class="row g-3">
                <div class="col">
                    <span class="required d-block text-start ms-1">Laba</span>
                    <input type="number" class="form-control" name="laba" value="{{ old('laba') }}" aria-label="Last name">
                </div>
                <div class="col">
                    <span class="required d-block text-start ms-1">Id Kategori</span>
                    <input type="number" name="idkategori" class="form-control" value="{{ old('idkategori') }}">
                </div>
            </div>


            <div class="row g-3">
                <div class="col">
                    <span class="required d-block text-start ms-1">Group Trans</span>
                    <select name="group_trans" id="group_trans" class="form-select">
                        <option selected>Select...</option>
                        <option value="Normal">Normal</option>
                        <option value="Counter">Counter</option>
                        <option value="Netto">Netto</option>
                        <option value="Khusus">Khusus</option>
                        <option value="Obral">Obral</option>
                    </select>
                </div>

                <div class="col">
                    <span class="required d-block text-start ms-1">Id Jenis Barang</span>
                    <input type="text" name="id_jenis_barang" class="form-control" value="{{ old('id_jenis_barang') }}">
                </div>
            </div>


            <div class="row g-3">
                <div class="col">
                    <span class="required d-block text-start ms-1">Id Merk</span>
                    <input type="text" class="form-control" name="idmerk" value="{{ old('idmerk') }}" aria-label="Last name">
                </div>
                <div class="col">
                    <span class="required d-block text-start ms-1">Deskripsi</span>
                    <input type="text" name="description" class="form-control" value="{{ old('description') }}">
                </div>
            </div>

            <br>
            <div class="col-12 d-flex justify-content-start">
                <button type="reset" class="btn btn-danger"><i class="fas fa-undo"></i> Reset </button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Simpan </button>
            </div>


        <!--end::Actions-->
    </form>
    <!--end:Form-->
</div>
@endsection


