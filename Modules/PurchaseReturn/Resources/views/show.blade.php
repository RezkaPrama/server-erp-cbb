@extends('layouts.app')
@section('title')Retur Pembelian Bahan Baku @endsection
@section('subtitle')Lihat Retur Pembelian Bahan Baku @endsection
@section('menuUtama')Manufacture @endsection
@section('menuItem')Pembelian @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
@endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Toolbar-->
            @include('partials.toolbar')
            <!--end::Toolbar-->

            <div class="content d-flex flex-column flex-column-fluid">
                <div class="post d-flex flex-column-fluid">
                    <div class="container-xxl">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Detail - No Retur #{{ $purchaseReturn->reference }}</h3>
                                <div class="card-toolbar">
                                    <span class="badge badge-succes">{{ $purchaseReturn->status }}</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="30%">Supplier</th>
                                                <td>: {{ $purchaseReturn->supplier_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Tanggal</th>
                                                <td>: {{ $purchaseReturn->date }}</td>
                                            </tr>
                                            <tr>
                                                <th>Total</th>
                                                <td>: Rp {{ number_format($purchaseReturn->total_amount) }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        {{-- <thead class="table-light"> --}}
                                        <thead class="thead-dark">
                                            <tr class="bg-dark text-white">
                                                <th class="text-center">Bahan Baku</th>
                                                <th class="text-center">Tipe</th>
                                                <th class="text-center">Harga</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-center">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($purchaseReturn->purchaseReturnDetails as $detail)
                                            <tr>
                                                <td class="text-center">{{ $detail->product_name }}</td>
                                                <td class="text-center">{{ $detail->product_code }}</td>
                                                <td class="text-end">Rp {{ number_format($detail->price) }}</td>
                                                <td class="text-center">{{ $detail->quantity }} {{ $detail->product->id_uom }}</td>
                                                <td class="text-end">Rp {{ number_format($detail->sub_total) }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="text-end mt-4">
                                    <a href="{{ route('purchases-return.index') }}" class="btn btn-primary">
                                        Kembali <i class="bi bi-back"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            
            @endsection
        </div>
    </div>
</div>