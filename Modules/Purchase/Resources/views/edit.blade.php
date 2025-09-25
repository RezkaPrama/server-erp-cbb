@extends('layouts.app')
@section('title')Pengajuan Pembelian Bahan Baku @endsection
@section('subtitle')Edit Pengajuan @endsection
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

            <div class="row">
                <div class="col-12">
                    <div class="position-relative">
                        <div class="card mb-0 border-0 shadow-sm">
                            <div class="card-body">

                                <div class="input-group mb-5">
                                    <label for="supplier_id">Supplier <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid" data-control="select2" name="supplier_id" id="supplier_id" required>
                                        <option value="">Pilih Supplier</option>
                                        @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ $supplier->id == $purchase->supplier_id ? 'selected' : '' }}>
                                            {{ $supplier->nama }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="input-group mb-5">
                                    <label for="product-select">Produk <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-solid" data-control="select2" name="product-select" id="product-select">
                                        <option value="">Pilih produk...</option>
                                    </select>
                                </div>

                                {{-- <div class="input-group mb-5">

                                    <span class="input-group-text" id="basic-addon1">
                                        <!--begin::Svg Icon | path: icons/duotune/communication/com006.svg-->
                                        <span class="svg-icon svg-icon-3x">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor"></rect>
                                                <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor"></path>
                                            </svg>
                                        </span>
                                        <!--end::Svg Icon-->
                                    </span>
                                    <input id="product-search" type="text" class="form-control form-control-solid w-250px ps-14" placeholder="Scan Barcode atau cari nama Bahan Baku.">
                                </div> --}}

                            </div>
                        </div>
                        <div id="search-results" class="position-absolute mt-1 w-100" style="z-index: 999;"></div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            @include('utils.alerts')
                            <form id="purchase-form" action="{{ route('purchases.update', $purchase->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <!-- Purchase Header -->
                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                    <div class="flex-row-fluid">
                                        <div class="form-group">
                                            <label for="reference">Kode Pembelian <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="reference" required readonly value="{{ $purchase->reference }}">
                                        </div>
                                    </div>
                                    
                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label>Term of Payment (Hari)</label>
                                            <input type="number" class="form-control" name="top" id="top" required value="{{ $purchase->top }}">
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label for="date">Tanggal <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="date" required value="{{ $purchase->date }}">
                                        </div>
                                    </div>
                                </div>

                                @include('purchase::partials.detail-table')

                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                    <div class="flex-row-fluid" style="display: none">
                                        <div class="form-group">
                                            <label for="status">Status <span class="text-danger">*</span></label>
                                            <select class="form-control" name="status" id="status" required>
                                                <option value="Pending" {{ $purchase->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="Ordered" {{ $purchase->status == 'Ordered' ? 'selected' : '' }}>Ordered</option>
                                                <option value="Completed" {{ $purchase->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label for="payment_method">Metode Pembayaran <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-solid" data-control="select2" name="payment_method" id="payment_method" required>
                                                <option value="">Pilih Metode Pembayaran</option>
                                                <option value="Cash" {{ $purchase->payment_method == 'Cash' ? 'selected' : '' }}>Cash</option>
                                                <option value="Giro" {{ $purchase->payment_method == 'Giro' ? 'selected' : '' }}>Giro</option>
                                                <option value="Bank Transfer" {{ $purchase->payment_method == 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                                
                                            </select>
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid" style="display: none;">
                                        <div class="form-group">
                                            <label for="paid_amount">Total yang Dibayar <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input id="paid_amount" type="number" class="form-control" name="paid_amount" required value="{{ $purchase->paid_amount }}">
                                                <div class="input-group-append">
                                                    <button id="getTotalAmount" class="btn btn-primary" type="button">
                                                        <i class="bi bi-check-square"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="note">Catatan (Jika diperlukan)</label>
                                    <textarea name="note" id="note" rows="5" class="form-control">{{ $purchase->note }}</textarea>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        Update Pengajuan <i class="bi bi-check"></i>
                                    </button>
                                    <a href="{{ route('purchases.index') }}" class="btn btn-info">
                                        Batal <i class="bi bi-backspace-fill"></i>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/custom/purchase/edit.js') }}"></script>
@endpush