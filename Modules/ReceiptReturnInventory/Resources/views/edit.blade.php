@extends('layouts.app')
@section('title')Retur Penerimaan Gudang Jadi @endsection
@section('subtitle')Edit Retur Penerimaan Gudang Jadi @endsection
@section('menuUtama')Inventory @endsection
@section('menuItem')Penerimaan @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">

<style>
    /* Existing styles */
    .position-relative {
        position: relative;
    }

    #search-results {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1000;
        margin-top: 5px;
    }

    .list-group-item-action:hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }

    .spinner-border {
        width: 1.5rem;
        height: 1.5rem;
    }

    #product-search:focus {
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
    }

    .badge {
        padding: 0.5em 0.8em;
        margin-left: 0.5rem;
    }

    .badge-info {
        background-color: #17a2b8;
        color: white;
    }

    .badge-success {
        background-color: #28a745;
        color: white;
    }

    .badge-warning {
        background-color: #ffc107;
        color: black;
    }

    /* New Animation Styles */
    @keyframes highlight-new-item {
        0% {
            background-color: #fffacd;
        }

        50% {
            background-color: #fffde7;
        }

        100% {
            background-color: transparent;
        }
    }

    @keyframes highlight-updated-item {
        0% {
            background-color: #e8f5e9;
        }

        50% {
            background-color: #f1f8e9;
        }

        100% {
            background-color: transparent;
        }
    }

    .new-item-highlight {
        animation: highlight-new-item 2s ease-out;
        background-color: #fffacd;
    }

    .updated-item-highlight {
        animation: highlight-updated-item 2s ease-out;
        background-color: #e8f5e9;
    }

    /* Barcode scanner UI enhancements */
    .barcode-scanner-container {
        background-color: #f9f9f9;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
        border: 1px solid #ddd;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .scanner-icon {
        color: #3f51b5;
        margin-right: 10px;
    }

    /* Cart table enhancements */
    .table th {
        background-color: #34495e;
        color: white;
        font-weight: 500;
    }

    .product-qty {
        width: 60px;
        text-align: center;
    }

    .qty-increase,
    .qty-decrease {
        cursor: pointer;
    }

    .remove-item {
        transition: all 0.2s;
    }

    .remove-item:hover {
        transform: scale(1.1);
    }

    .input-group-sm .form-control,
    .input-group-sm .input-group-text {
        height: calc(1.5em + 0.5rem + 2px);
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

</style>
@endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Toolbar-->
            @include('partials.toolbar')
            <!--end::Toolbar-->
            @include('utils.alerts')
            <form id="receipt-return-edit-form" action="{{ route('receipt-return.update', $receivingReturn->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-12">
                        <div class="position-relative">
                            <div class="card mb-0 border-0 shadow-lg">

                                <div class="card-header">
                                    <h3 class="card-title">Form Edit Retur Penerimaan Barang</h3>
                                    <div class="card-toolbar">
                                        <span class="badge badge-warning">Edit</span>
                                    </div>
                                </div>

                                <div class="card-body">

                                    <div class="input-group mb-5">
                                        <label for="id_warehouse_to">Gudang Tujuan <span class="text-danger">*</span></label>
                                        <select class="form-select form-select-solid" data-control="select2" name="id_warehouse_to" id="id_warehouse_to" required>
                                            <option value="">Pilih Gudang</option>
                                            @foreach($warehouses as $warehouse)
                                            <option value="{{ $warehouse->id_warehouse }}" {{ $receivingReturn->id_warehouse_to == $warehouse->id_warehouse ? 'selected' : '' }}>
                                                {{ $warehouse->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" class="form-control" id="id" name="id" value="{{ $receivingReturn->id }}" readonly>
                                    </div>

                                    {{-- @include('partials.scan-barcode') --}}

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label for="no_retur_penerimaan">No Retur Penerimaan <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input id="no_retur_penerimaan" type="text" class="form-control" name="no_retur_penerimaan" value="{{ $receivingReturn->no_retur_penerimaan }}" required readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group ">
                                                <label for="tgl_retur_penerimaan">Tanggal <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" name="tgl_retur_penerimaan" required value="{{ $receivingReturn->tgl_retur_penerimaan ?? date('Y-m-d') }}">
                                            </div>
                                        </div>
                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label for="penerima">Nama Penerima <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input id="penerima" type="text" class="form-control" name="penerima" value="{{ $receivingReturn->penerima }}" required>
                                                </div>
                                            </div>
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
                        <div class="card shadow-lg">
                            <div class="card-header">
                                <h3 class="card-title">Detail Artikel</h3>
                            </div>
                            <div class="card-body">

                                @include('partials.scan-barcode')

                                @include('partials.detail-table-receipt')

                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                    <div class="flex-row-fluid" style="display: none">
                                        <div class="form-group">
                                            <label for="status">Status <span class="text-danger">*</span></label>
                                            <select class="form-control" name="status" id="status">
                                                <option value="Pending">Pending</option>
                                                <option value="Ordered">Ordered</option>
                                                <option value="Completed">Completed</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid" style="display: none;">
                                        <div class="form-group">
                                            <label for="payment_method">Metode Pembayaran <span class="text-danger">*</span></label>
                                            <select class="form-select form-select-solid" data-control="select2" name="payment_method" id="payment_method">
                                                <option value="">Pilih Metode Pembayaran</option>
                                                <option value="Cash">Cash</option>
                                                <option value="Giro">Giro</option>
                                                <option value="Bank Transfer">Bank Transfer</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="fv-row flex-row-fluid" style="display: none;">
                                        <div class="form-group">
                                            <label for="paid_amount">Total yang Dibayar <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input id="paid_amount" type="number" class="form-control" name="paid_amount">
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
                                    <textarea class="form-control" id="notes" name="notes" rows="3">{{ $receivingReturn->notes }}</textarea>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        Update <i class="bi bi-check"></i>
                                    </button>
                                    <a href="{{ route('receipt-return.index') }}" class="btn btn-info">
                                        Kembali<i class="bi bi-backspace"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- <script>
    const generateSendNumberUrl = "{{ route('admin.send-return.generateFaktur') }}";
</script> --}}

<script src="{{ asset('assets/js/custom/receipt-return/edit.js') }}"></script>
@endpush
