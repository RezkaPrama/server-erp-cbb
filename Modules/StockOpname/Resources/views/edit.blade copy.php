@extends('layouts.app')
@section('title')StockOpname Gudang Jadi @endsection
@section('subtitle')Edit StockOpname Gudang Jadi @endsection
@section('menuUtama')Inventory @endsection
@section('menuItem')StockOpname @endsection

@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Edit Stock Opname</h4>
                    <a href="{{ route('stock-opname.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form id="stockOpnameForm" method="POST" action="{{ route('stock-opname.update', $stockOpname->id_opname) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>No StockOpname</label>
                                    <input type="text" class="form-control" value="{{ $stockOpname->no_opname }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="id_warehouse">Gudang <span class="text-danger">*</span></label>
                                    <select id="id_warehouse" name="id_warehouse" class="form-control @error('id_warehouse') is-invalid @enderror" required>
                                        <option value="">-- Select Warehouse --</option>
                                        @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id_warehouse }}" {{ old('id_warehouse', $stockOpname->id_warehouse) == $warehouse->id_warehouse ? 'selected' : '' }}>
                                            {{ $warehouse->code }} - {{ $warehouse->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('id_warehouse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="opname_date">Tgl SO <span class="text-danger">*</span></label>
                                    <input type="date" id="opname_date" name="opname_date" class="form-control @error('opname_date') is-invalid @enderror" value="{{ old('opname_date', date('Y-m-d', strtotime($stockOpname->opname_date))) }}" required>
                                    @error('opname_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <button type="button" id="getStockBtn" class="btn btn-info">
                                <i class="fas fa-sync"></i> Reload Stok Saat ini
                            </button>
                        </div>

                        <div class="row mb- mt-10">
                            <div class="col-md-12">
                                <div class="alert alert-warning">
                                    <i class="bi bi-info-circle-fill me-2"></i>
                                    Ini akan mengganti semua Stok saat ini dengan data baru
                                </div>
                            </div>
                        </div>

                        <div class="separator separator-content border-dark my-10"><span class="w-250px fw-bolder">Artikel Stok Detail</span></div>

                        <div id="stockTableContainer" class="mt-4">
                            <div class="table-responsive">
                                <table class="table table-striped" id="stockTable">
                                    <thead class="thead-dark">
                                        <tr class="bg-dark text-white">
                                            <th class="text-center" width="7%">No</th>
                                            <th class="text-center" width="15%">Barcode</th>
                                            <th class="text-center" width="25%">Artikel</th>
                                            <th class="text-center" width="15%">Qty Sistem (Pack)</th>
                                            <th class="text-center" width="15%">Qty Fisik (Pack)</th>
                                            <th class="text-center" width="15%">Qty Fisik (Pcs)</th>
                                            <th class="text-center" width="10%">Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody id="stockTableBody">
                                        @foreach($stockOpname->details as $index => $detail)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $detail->barcode ?? '-' }}</td>
                                            <td>{{ $detail->product_name ?? '-' }}</td>
                                            <td>
                                                {{ $detail->system_quantity }}
                                                <input type="hidden" name="products[{{ $index }}][id_product]" value="{{ $detail->id_product }}">
                                                <input type="hidden" name="products[{{ $index }}][system_quantity]" value="{{ $detail->system_quantity }}">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0" class="form-control" name="products[{{ $index }}][physical_pack]" value="{{ $detail->physical_pack }}" required>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" min="0" class="form-control" name="products[{{ $index }}][physical_pcs]" value="{{ $detail->physical_pcs }}" required>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" name="products[{{ $index }}][notes]" value="{{ $detail->notes }}" placeholder="Notes">
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="form-group mt-4 text-center" id="submitBtnContainer">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Update Stock Opname
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#stockTable').DataTable({
            responsive: true
            , language: {
                paginate: {
                    previous: '<i class="fas fa-chevron-left"></i>'
                    , next: '<i class="fas fa-chevron-right"></i>'
                }
            }
        });
        
        // Get Current Stock button click handler
        $('#getStockBtn').click(function() {
            const warehouseId = $('#id_warehouse').val();
            if (!warehouseId) {
                alert('Please select a warehouse first.');
                return;
            }

            // Confirm before reloading
            if (!confirm('This will replace all current entries. Continue?')) {
                return;
            }

            $.ajax({
                url: "{{ route('stock-opname.get-stock') }}"
                , type: "POST"
                , data: {
                    _token: "{{ csrf_token() }}"
                    , id_warehouse: warehouseId
                }
                , beforeSend: function() {
                    // Show loading indicator
                    $('#getStockBtn').html('<i class="fas fa-spinner fa-spin"></i> Loading...');
                    $('#getStockBtn').prop('disabled', true);
                }
                , success: function(response) {
                    if (response.success) {
                        loadStockItems(response.data);
                    } else {
                        alert('Failed to get stock data.');
                    }
                }
                , error: function(xhr) {
                    alert('Error: ' + xhr.responseText);
                }
                , complete: function() {
                    // Reset button
                    $('#getStockBtn').html('<i class="fas fa-sync"></i> Reload Stok saat ini');
                    $('#getStockBtn').prop('disabled', false);
                }
            });
        });

        // Function to load stock items into the table
        function loadStockItems(items) {
            const tableBody = $('#stockTableBody');
            tableBody.empty();

            if (items.length === 0) {
                tableBody.html('<tr><td colspan="7" class="text-center">No stock items found for this warehouse.</td></tr>');
                return;
            }

            items.forEach((item, index) => {
                const row = `
                    <tr>
                        <td class="text-center align-middle">${index + 1}</td>
                        <td class="text-center align-middle">${item.barcode || '-'}</td>
                        <td class="text-center align-middle">${item.product_name || '-'}</td>
                        <td class="text-center align-middle">
                            ${item.current_quantity_pack || 0}
                            <input type="hidden" name="products[${index}][id_product]" value="${item.id_product}">
                            <input type="hidden" name="products[${index}][system_quantity]" value="${item.current_quantity_pack || 0}">
                        </td>
                        <td>
                            <input type="number" step="0.01" min="0" class="form-control" 
                                name="products[${index}][physical_pack]" 
                                value="${item.current_quantity_pack || 0}" required>
                        </td>
                        <td>
                            <input type="number" step="0.01" min="0" class="form-control" 
                                name="products[${index}][physical_pcs]" 
                                value="${item.current_quantity_pcs || 0}" required>
                        </td>
                        <td>
                            <input type="text" class="form-control" 
                                name="products[${index}][notes]" 
                                placeholder="Notes">
                        </td>
                    </tr>
                `;
                tableBody.append(row);
            });
        }

        // Form submission validation
        $('#stockOpnameForm').submit(function(e) {
            if ($('#stockTableBody tr').length === 0 || $('#stockTableBody tr:first td').length === 1) {
                e.preventDefault();
                alert('Please load stock items before saving.');
                return false;
            }

            // Check if warehouse and date are selected
            if (!$('#id_warehouse').val() || !$('#opname_date').val()) {
                e.preventDefault();
                alert('Please select warehouse and opname date.');
                return false;
            }

            return true;
        });
    });

</script>
@endpush
