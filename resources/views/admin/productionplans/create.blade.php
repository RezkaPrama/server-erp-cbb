@extends('layouts.app')
@section('content')



<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled Table</title>
    @include('/admin/productionplans.css')
    </head>
<body>
<form action="{{ route('produk.simpan') }}" method="POST">
    @csrf
    <div class="mb-13 text-center">
        <h1 class="mb-3">Tambah Perencanaan Produksi</h1>
    </div>    

<div class="container mt-5">
    <label for="produk">Produk :</label>
    <div class="col-md-12 text-start"> <!-- Batasi lebar form & posisi kiri -->
    <div class="input-group mb-3">
        <label class="input-group-text" for="name">Select</label>
        <select class="form-select" id="name" name="name">
            <option selected value="">Pilih Produk...</option>
            @foreach ($t_production_plans as $product)
                <option value="{{ $product->name }}" 
                        data-id="{{ $product->id }}"
                        data-barcode="{{ $product->barcode }}"
                        data-quantity="{{ $product->quantity }}"
                        data-color="{{ $product->color }}"
                        data-size="{{ $product->size }}"
                        data-uom="{{ $product->uom }}"
                        data-price_per_unit="{{ $product->price_per_unit }}">
                    {{ $product->name }}
                </option>
            @endforeach
        </select>
    </div>
</div>
</div>

<div class="container mt-5">
    <div class="row">
        <!-- Pilihan Mesin -->
        <div class="col-md-12 text-start">
            <label for="name">Mesin :</label>
            <div class="input-group mb-3">
                <label class="input-group-text" for="mesin">Select</label>
                <select class="form-select" id="mesin">
                    <option selected value="">Pilih Mesin...</option>
                    @foreach ($mesins as $mesin)
                        <option value="{{ $mesin->name }}" 
                                data-type="{{ $mesin->mcLine->type_mc ?? 'Data Tidak Diketahui' }}" 
                                data-kapasitas="{{ $mesin->mcLine->capacity ?? 'Data Tidak Diketahui' }}">
                            {{ $mesin->name }}
                        </option>
                    @endforeach
                </select>   
            </div>
        </div>
    </div>

    @include('/admin/productionplans.inputproduction')
</div>

<div class="container mt-5">
    <div class="col-md-3 text-start"> <!-- Batasi lebar form & posisi kiri -->
    <div class="input-group mb-5">
</div>
  </div>

    <!--Tabel-->
    @include('/admin/productionplans.table')
    <!--Mesin-->
    @include('/admin/productionplans.mesin')
    <!--Konten Tab-->
    @include('/admin/productionplans.materials')
    <!--Notes-->
    @include('/admin/productionplans.notes')

    <div class="container mt-4 text-end">
        <a href="{{ url('/admin/production_show') }}" class="btn btn-secondary"><i class="fa fa-undo"></i> Batal </a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</body>
</form>

<!--Javascript-->
@include('/admin/productionplans.js')
@endsection

