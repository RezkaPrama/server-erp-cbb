@extends('layouts.app')
@section('title')Penerimaan Gudang Jadi @endsection
@section('subtitle')Tambah Penerimaan Gudang Jadi (Manual) @endsection
@section('menuUtama')Inventory @endsection
@section('menuItem')Penerimaan @endsection

@push('styles')
<style>
    .new-item-highlight {
        animation: highlight-new 2s;
    }
    
    .updated-item-highlight {
        animation: highlight-update 2s;
    }
    
    @keyframes highlight-new {
        0% { background-color: #d4edda; }
        100% { background-color: transparent; }
    }
    
    @keyframes highlight-update {
        0% { background-color: #fff3cd; }
        100% { background-color: transparent; }
    }
    
    /* Fix table alignment */
    .table th, .table td {
        vertical-align: middle;
    }
    
    /* Focus style for barcode input */
    #product-search:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Penerimaan Manual</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="{{ route('inventory.receipt-manual.index') }}">Penerimaan Manual</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-edit me-1"></i>
            Edit Penerimaan
        </div>
        <div class="card-body">
            <form id="receipt-edit-form" action="{{ route('inventory.receipt-manual.update', $receipt->id) }}" method="POST">
                @csrf
                <input type="hidden" name="id_receipt" value="{{ $receipt->id }}">
                
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="no_penerimaan" class="form-label">Nomor Penerimaan</label>
                            <input type="text" class="form-control" id="no_penerimaan" name="no_penerimaan" value="{{ $receipt->no_penerimaan }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="id_warehouse_from" class="form-label">Gudang Asal <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_warehouse_from" name="id_warehouse_from" data-control="select2" data-placeholder="Pilih Gudang">
                                <option value="">Pilih Gudang</option>
                                @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}" data-code="{{ $warehouse->code }}" {{ $receipt->id_warehouse_from == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group mb-3">
                            <label for="date" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="date" name="date" value="{{ $receipt->date ?? date('Y-m-d') }}">
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">Cari Produk</h5>
                            </div>
                            <div class="card-body">
                                <div class="input-group mb-3">
                                    <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                                    <input type="text" class="form-control" id="product-search" placeholder="Scan Barcode atau Ketik Nama Produk" autocomplete="off">
                                </div>
                                <div id="search-results"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Item Penerimaan</h5>
                                <div>
                                    <span class="fw-bold me-2">Total: <span id="total-amount">Rp 0</span></span>
                                    <input type="hidden" id="total_amount_input" name="total_amount" value="0">
                                    <input type="hidden" id="price_no_tax_input" name="price_no_tax" value="0">
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-center" style="width: 15%">Barcode</th>
                                                <th class="text-center" style="width: 30%">Nama Produk</th>
                                                <th class="text-center" style="width: 15%">Harga</th>
                                                <th class="text-center" style="width: 15%">Qty</th>
                                                <th class="text-center" style="width: 15%">Subtotal</th>
                                                <th class="text-center" style="width: 10%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody id="cart-body">
                                            <tr id="empty-cart-row">
                                                <td colspan="6" class="text-center">
                                                    <div class="alert alert-info">
                                                        Memuat data item...
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="notes" class="form-label">Catatan</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3">{{ $receipt->notes }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('inventory.receipt-manual.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Update Penerimaan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // URL untuk generate nomor penerimaan
    const generateReceiptNumberUrl = "{{ route('inventory.receipt-manual.generate-number') }}";
</script>
<script src="{{ asset('js/inventory/receipt-manual-edit.js') }}"></script>
@endpush
