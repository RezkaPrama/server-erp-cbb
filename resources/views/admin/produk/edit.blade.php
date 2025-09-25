@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <!--begin:Form-->
    
        @csrf
        <!--begin::Heading-->
        <div class="mb-13 text-center">
            <!--begin::Title-->
            <h1 class="mb-3">Edit Produk</h1>
            <!--end::Title-->
            <!--begin::Description-->
            <div class="text-muted fw-bold fs-5">
            <!--end::Description-->
        </div>
        <!--end::Heading-->
        <!--begin::Input group-->
        <form action="{{ route('produk.ubah', $m_product->id ) }}" method="POST" enctype="multipart/form-data">
            @csrf
        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Image</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="file" name="image" class="form-control form-control-solid" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Nama Produk</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="text" name="name" class="form-control form-control-solid" value="{{ $m_product->name }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">ID Brand</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="id_brand" class="form-control form-control-solid" value="{{ $m_product->id_brand }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Type</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
             <select name="type" id="type" class="form-control">
                <option value="Layanan" {{ $m_product->type == 'Layanan'?'selected':'' }}>Layanan</option>
                <option value="Barang persediaan" {{ $m_product->type == 'Barang persediaan'?'selected':'' }}>Barang persediaan</option>
                <option value="Barang Habis Pakai" {{ $m_product->type == 'Barang Habis Pakai'?'selected':'' }}>Barang Habis Pakai</option>
                <option value="Hantag" {{ $m_product->type == 'Hantag'?'selected':'' }}>Hantag</option>
                <option value="Sticker" {{ $m_product->type == 'Sticker'?'selected':'' }}>Sticker</option>
                <option value="Band" {{ $m_product->type == 'Band'?'selected':'' }}>Band</option>
                <option value="Hanger" {{ $m_product->type == 'Hanger'?'selected':'' }}>Hanger</option>
                <option value="Benang" {{ $m_product->type == 'Benang'?'selected':'' }}>Benang</option>
                <option value="Plastik" {{ $m_product->type == 'Plastik'?'selected':'' }}>Plastik</option>
                <option value="Struk" {{ $m_product->type == 'Struk'?'selected':'' }}>Struk</option>
                <option value="Spandek" {{ $m_product->type == 'Spandek'?'selected':'' }}>Spandek</option>
                <option value="Karpet" {{ $m_product->type == 'Karpet'?'selected':'' }}>Karpet</option>
            </select>
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Deskripsi</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="text" name="description" class="form-control form-control-solid" value="{{ $m_product->description }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Barcode</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="text" name="barcode" class="form-control form-control-solid" value="{{ $m_product->barcode }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Cogs</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="text" name="cogs" class="form-control form-control-solid" value="{{ $m_product->cogs }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Harga Beli</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="price_buy" class="form-control form-control-solid" value="{{ $m_product->price_buy }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Harga Beli Per Unit</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="price_buy_unit" class="form-control form-control-solid" value="{{ $m_product->price_buy_unit }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Harga Jual</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="price_sell" class="form-control form-control-solid" value="{{ $m_product->price_sell }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Margin</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="margin" class="form-control form-control-solid" value="{{ $m_product->margin }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Diskon</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="discount" class="form-control form-control-solid" value="{{ $m_product->discount }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Set Buy</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="set_buy" class="form-control form-control-solid" value="{{ $m_product->set_buy }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Set Sell</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="set_sell" class="form-control form-control-solid" value="{{ $m_product->set_sell }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Status</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <select name="status" id="status" class="form-control">
                <option value="Active" {{ $m_product->status == 'Active'?'selected':'' }}>Active</option>
                <option value="Non Active" {{ $m_product->status == 'Non Active'?'selected':'' }}>Non Active</option>
                <option value="Inactive" {{ $m_product->status == 'Inactive'?'selected':'' }}>Inactive</option>
            </select>
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Weight</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="weight" class="form-control form-control-solid" value="{{ $m_product->weight }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">ID Uom</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="id_uom" id="id_uom" class="form-control form-control-solid" value="{{ $m_product->id_uom }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Volume</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="volume" class="form-control form-control-solid" value="{{ $m_product->volume }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Account Inventory</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="account_inventory" class="form-control form-control-solid" value="{{ $m_product->account_inventory }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Account Sale</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="account_sale" class="form-control form-control-solid" value="{{ $m_product->account_sale }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Account Cogs</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="account_cogs" class="form-control form-control-solid" value="{{ $m_product->account_cogs }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Account Expense</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="account_expense" class="form-control form-control-solid" value="{{ $m_product->account_expense }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Akronim</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="text" name="akronim" class="form-control form-control-solid" value="{{ $m_product->akronim }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Art</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="text" name="art" class="form-control form-control-solid" value="{{ $m_product->art }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">ID Color</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="id_color" class="form-control form-control-solid" value="{{ $m_product->id_color }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">ID Size</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="id_size" class="form-control form-control-solid" value="{{ $m_product->id_size }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Nama Supplier</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <select name="supplier_name" id="supplier_name" class="form-control">
                <option value="Mitra Plastik" {{ $m_product->supplier_name == 'Mitra Plastik'?'selected':'' }}>Mitra Plastik</option>
                <option value="Akiong" {{ $m_product->supplier_name == 'Akiong'?'selected':'' }}>Akiong</option>
                <option value="Aliong" {{ $m_product->supplier_name == 'Aliong'?'selected':'' }}>Aliong</option>
                <option value="Apollo" {{ $m_product->supplier_name == 'Apollo'?'selected':'' }}>Apollo</option>
                <option value="Charmor" {{ $m_product->supplier_name == 'Charmor'?'selected':'' }}>Charmor</option>
                <option value="PT. Sinle" {{ $m_product->supplier_name == 'PT. Sinle'?'selected':'' }}>PT. Sinle</option>
                <option value="Hong Fu Hua" {{ $m_product->supplier_name == 'Hong Fu Hua'?'selected':'' }}>Hong Fu Hua</option>
                <option value="Indowarna" {{ $m_product->supplier_name == 'Indowarna'?'selected':'' }} >Indowarna</option>
                <option value="TMJP" {{ $m_product->supplier_name == 'TMJP'?'selected':'' }}>TMJP</option>
                <option value="Nirwana" {{ $m_product->supplier_name == 'Nirwana'?'selected':'' }}>Nirwana</option>
                <option value="Raziq ATK" {{ $m_product->supplier_name == 'Raziq ATK'?'selected':'' }}>Raziq ATK</option>
                <option value="Textfibre" {{ $m_product->supplier_name == 'Textfibre'?'selected':'' }}>Textfibre</option>
                <option value="PT. Central Mandiri" {{ $m_product->supplier_name == 'PT. Central Mandiri'?'selected':'' }}>PT. Central Mandiri</option>
                <option value="Yuniko" {{ $m_product->supplier_name == 'Yuniko'?'selected':'' }}>Yuniko</option>
            </select>
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Color</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="text" name="color" class="form-control form-control-solid" value="{{ $m_product->color }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Size</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="size" class="form-control form-control-solid" value="{{ $m_product->size }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Quantity</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="quantity" class="form-control form-control-solid" value="{{ $m_product->quantity }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Harga Per Unit</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="price_per_unit" class="form-control form-control-solid" value="{{ $m_product->price_per_unit }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Total Harga</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="total_price" class="form-control form-control-solid" value="{{ $m_product->total_price }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Normal</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="normal" class="form-control form-control-solid" value="{{ $m_product->normal }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Counter</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="counter" class="form-control form-control-solid" value="{{ $m_product->counter }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Netto</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="netto" class="form-control form-control-solid" value="{{ $m_product->netto }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Khusus</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="khusus" class="form-control form-control-solid" value="{{ $m_product->khusus }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Obral</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="obral" class="form-control form-control-solid" value="{{ $m_product->obral }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Laba</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="laba" class="form-control form-control-solid" value="{{ $m_product->laba }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">ID Kategori</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="number" name="idkategori" class="form-control form-control-solid" value="{{ $m_product->idkategori }}" />
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">Group Trans</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <select name="group_trans" id="group_trans" class="form-control">
                <option value="Normal" {{ $m_product->group_trans == 'Normal'?'selected':'' }}>Normal</option>
                <option value="Counter" {{ $m_product->group_trans == 'Counter'?'selected':'' }}>Counter</option>
                <option value="Netto" {{ $m_product->group_trans == 'Netto'?'selected':'' }}>Netto</option>
                <option value="Khusus" {{ $m_product->group_trans == 'Khusus'?'selected':'' }}>Khusus</option>
                <option value="Obral" {{ $m_product->group_trans == 'Obral'?'selected':'' }}>Obral</option>
            </select>
        </div>


        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">ID Jenis Barang</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="text" name="id_jenis_barang" class="form-control form-control-solid" value="{{ $m_product->id_jenis_barang }}" />
        </div>

        <div class="d-flex flex-column mb-8 fv-row">
            <!--begin::Label-->
            <label class="d-flex align-items-center fs-6 fw-bold mb-2">
                <span class="required">ID Merk</span>
                <i class="fas fa-exclamation-circle ms-2 fs-7" data-bs-toggle="tooltip" title="Specify a target name for future usage and reference"></i>
            </label>
            <!--end::Label-->
            <input type="text" name="idmerk" class="form-control form-control-solid" value="{{ $m_product->idmerk }}" />
        </div>

        <div class="text-center">
            <a href="{{ url('/admin/produk_show') }}" class="btn btn-warning"><i class="fa fa-undo"></i>Kembali</a>
            <button type="submit" class="btn btn-success"><i class="fa fa-pencil"></i>Ubah</button>
        </div>
        <!--end::Actions-->
    </form>
    <!--end:Form-->
</div>
@endsection


