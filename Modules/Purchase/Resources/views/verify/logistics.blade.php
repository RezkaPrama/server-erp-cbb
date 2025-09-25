@extends('layouts.app')
@section('title')Pengajuan Pembelian Bahan Baku @endsection
@section('subtitle')Verifikasi Logistik @endsection
@section('menuUtama')Manufacture @endsection
@section('menuItem')Pembelian @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
@endsection

@section('content')
{{-- <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Toolbar-->
            @include('partials.toolbar')
            <!--end::Toolbar-->

            <div class="row">
                <div class="col-12">
                    <div class="position-relative">
                        <div class="card mb-0 border-0 shadow-sm">

                            <div class="card-header">
                                <h3 class="card-title">Form Pengajuan Pembelian Bahan Baku</h3>
                                <div class="card-toolbar">
                                    <span class="badge badge-warning">Draft</span>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="form-group mb-0">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text" style="height: 60px;">
                                                <i class="bi bi-search text-primary"></i>
                                            </div>
                                        </div>
                                        <input id="product-search" type="text" class="form-control form-control-solid w-250px ps-14" placeholder="Scan Barcode atau cari nama Bahan Baku.">
                                    </div>
                                </div>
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
                            <form id="purchase-form" action="{{ route('purchases.store') }}" method="POST">
                                @csrf
                                <!-- Purchase Header -->
                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                    <div class="flex-row-fluid">
                                        <div class="form-group">
                                            <label for="reference">Kode Pembelian <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="reference" required readonly value="PR">
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label for="supplier_id">Supplier <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-solid" data-control="select2" name="supplier_id" id="supplier_id" required>
                                                <option value="">Pilih Supplier</option>
                                                @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}">{{ $supplier->nama }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label for="date">Tanggal <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="date" required value="{{ now()->format('Y-m-d') }}">
                                        </div>
                                    </div>
                                </div>

                                @include('purchase::partials.detail-table')

                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                    <div class="flex-row-fluid" style="display: none">
                                        <div class="form-group">
                                            <label for="status">Status <span class="text-danger">*</span></label>
                                            <select class="form-control" name="status" id="status" >
                                                <option value="Pending">Pending</option>
                                                <option value="Ordered">Ordered</option>
                                                <option value="Completed">Completed</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label for="payment_method">Metode Pembayaran <span class="text-danger">*</span></label>
                                            <select class="form-control" name="payment_method" id="payment_method" >
                                                <option value="Cash">Cash</option>
                                                <option value="Credit Card">Credit Card</option>
                                                <option value="Bank Transfer">Bank Transfer</option>
                                                <option value="Cheque">Cheque</option>
                                                <option value="Other">Other</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid">
                                        <div class="form-group">
                                            <label for="paid_amount">Total yang Dibayar <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input id="paid_amount" type="number" class="form-control" name="paid_amount" >
                                                <div class="input-group-append">
                                                    <button id="getTotalAmount" class="btn btn-primary" type="button">
                                                        <i class="bi bi-check-square"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group mb-4">
                                    <label for="note">Catatan (Jika diperlukan)</label>
                                    <textarea name="note" id="note" rows="5" class="form-control"></textarea>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">
                                            <i class="bi bi-info-circle-fill me-2"></i>
                                            Pengajuan akan melalui proses verifikasi oleh:
                                            <ul class="mb-0 mt-2">
                                                <li>Verifikasi Logistik</li>
                                                <li>Verifikasi Direktur Produksi</li>
                                                <li>Verifikasi Direktur Keuangan</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        Buat Pengajuan <i class="bi bi-check"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}

<div class="content d-flex flex-column flex-column-fluid">
    <div class="post d-flex flex-column-fluid">
        <div class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header">
                    <h3 class="card-title">Verifikasi Logistik - PO #{{ $purchase->reference }}</h3>
                    <div class="card-toolbar">
                        <span class="badge badge-primary">Menunggu Verifikasi Logistik</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">Supplier</th>
                                    <td>: {{ $purchase->supplier_name }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>: {{ $purchase->date }}</td>
                                </tr>
                                <tr>
                                    <th>Total</th>
                                    <td>: Rp {{ number_format($purchase->total_amount) }}</td>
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
                                @foreach($purchase->purchaseDetails as $detail)
                                <tr>
                                    <td class="text-center">{{ $detail->product_name }}</td>
                                    <td class="text-center">{{ $detail->product_code }}</td>
                                    <td class="text-end">Rp {{ number_format($detail->price) }}</td>
                                    <td class="text-center">{{ $detail->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($detail->sub_total) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <form action="{{ route('verify.logistics', $purchase->id) }}" method="POST" class="mt-4">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="verification_note">Catatan Verifikasi</label>
                                    <textarea name="verification_note" id="verification_note" rows="3" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="button" class="btn btn-danger me-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                Tolak <i class="bi bi-x"></i>
                            </button>
                            <button type="submit" class="btn btn-success">
                                Setujui <i class="bi bi-check"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Reject Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('reject.logistics', $purchase->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Alasan Penolakan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="rejection_reason">Alasan Penolakan <span class="text-danger">*</span></label>
                        <select class="form-control" name="rejection_reason" id="rejection_reason">
                            <option value="Barang tidak Sesuai">Barang tidak Sesuai</option>
                            <option value="Supplier tidak Sesuai">Supplier tidak Sesuai</option>
                            <option value="Harga tidak Sesuai">Harga tidak Sesuai</option>
                            <option value="Cancel">Cancel</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Konfirmasi Penolakan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

{{-- @push('scripts')
<script src="{{ asset('assets/js/custom/purchase/verify-logistic.js') }}"></script>
@endpush --}}
