@extends('layouts.app')
@section('title')StockOpname Gudang Online @endsection
@section('subtitle')Edit StockOpname Gudang Online @endsection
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
                    <a href="{{ route('stock-opname-online.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form id="stockOpnameForm" method="POST" action="{{ route('stock-opname-online.update', $stockOpname->id_opname) }}">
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

                        <div class="row mb-3 mt-10">
                            <div class="col-md-12">
                                <div class="alert alert-warning">
                                    <i class="bi bi-info-circle-fill me-2"></i>
                                    Ini akan mengganti semua Stok saat ini dengan data baru
                                </div>
                            </div>
                        </div>

                        <div class="separator separator-content border-dark my-10"><span class="w-250px fw-bolder">Artikel Stok Detail</span></div>

                        <!-- Add Barcode Scanner input here -->
                        <div class="input-group mb-5">
                            <span class="input-group-text" id="basic-addon1">
                                <!--begin::Svg Icon | path: icons/duotune/communication/com006.svg-->
                                <span class="svg-icon svg-icon-3x">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M3 6C2.4 6 2 5.6 2 5V3C2 2.4 2.4 2 3 2H5C5.6 2 6 2.4 6 3C6 3.6 5.6 4 5 4H4V5C4 5.6 3.6 6 3 6ZM22 5V3C22 2.4 21.6 2 21 2H19C18.4 2 18 2.4 18 3C18 3.6 18.4 4 19 4H20V5C20 5.6 20.4 6 21 6C21.6 6 22 5.6 22 5ZM6 21C6 20.4 5.6 20 5 20H4V19C4 18.4 3.6 18 3 18C2.4 18 2 18.4 2 19V21C2 21.6 2.4 22 3 22H5C5.6 22 6 21.6 6 21ZM22 21V19C22 18.4 21.6 18 21 18C20.4 18 20 18.4 20 19V20H19C18.4 20 18 20.4 18 21C18 21.6 18.4 22 19 22H21C21.6 22 22 21.6 22 21Z" fill="currentColor" />
                                        <path d="M3 16C2.4 16 2 15.6 2 15V9C2 8.4 2.4 8 3 8C3.6 8 4 8.4 4 9V15C4 15.6 3.6 16 3 16ZM13 15V9C13 8.4 12.6 8 12 8C11.4 8 11 8.4 11 9V15C11 15.6 11.4 16 12 16C12.6 16 13 15.6 13 15ZM17 15V9C17 8.4 16.6 8 16 8C15.4 8 15 8.4 15 9V15C15 15.6 15.4 16 16 16C16.6 16 17 15.6 17 15ZM9 15V9C9 8.4 8.6 8 8 8H7C6.4 8 6 8.4 6 9V15C6 15.6 6.4 16 7 16H8C8.6 16 9 15.6 9 15ZM22 15V9C22 8.4 21.6 8 21 8H20C19.4 8 19 8.4 19 9V15C19 15.6 19.4 16 20 16H21C21.6 16 22 15.6 22 15Z" fill="currentColor" />
                                    </svg>
                                </span>
                                <!--end::Svg Icon-->
                            </span>
                            <input id="product-search" type="text" class="form-control form-control-solid w-250px ps-14" placeholder="Scan Barcode atau cari nama Bahan Baku.">
                        </div>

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
                                                <input type="hidden" name="products[{{ $index }}][barcode]" value="{{ $detail->barcode ?? '' }}">
                                                <input type="hidden" name="products[{{ $index }}][product_name]" value="{{ $detail->product_name ?? '' }}">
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
    const getStock = "{{ route('stock-opname-online.get-stock') }}";
    const getArtikel = "{{ route('stock-opname-online.search-product') }}";
</script>
<script>
    $(document).ready(function() {
        // Initialize DataTable with a variable to access it later
        let stockTable;

        // Initialize DataTable
        function initializeDataTable() {
            // Destroy existing DataTable if it exists
            if ($.fn.DataTable.isDataTable('#stockTable')) {
                $('#stockTable').DataTable().destroy();
            }

            // Initialize a new DataTable
            stockTable = $('#stockTable').DataTable({
                responsive: true,
                language: {
                    paginate: {
                        previous: '<i class="fas fa-chevron-left"></i>',
                        next: '<i class="fas fa-chevron-right"></i>'
                    }
                },
                destroy: true
            });
        }

        // Initialize DataTable on page load
        initializeDataTable();
        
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
                url: getStock,
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id_warehouse: warehouseId
                },
                beforeSend: function() {
                    // Show loading indicator
                    $('#getStockBtn').html('<i class="fas fa-spinner fa-spin"></i> Loading...');
                    $('#getStockBtn').prop('disabled', true);
                },
                success: function(response) {
                    if (response.success) {
                        loadStockItems(response.data);
                        // Initialize DataTable after loading items
                        initializeDataTable();
                    } else {
                        alert('Failed to get stock data.');
                    }
                },
                error: function(xhr) {
                    alert('Error: ' + xhr.responseText);
                },
                complete: function() {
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
                            <input type="hidden" name="products[${index}][barcode]" value="${item.barcode || ''}">
                            <input type="hidden" name="products[${index}][product_name]" value="${item.product_name || ''}">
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

        // Product search functionality - Using keydown to prevent form submission
        $('#product-search').on('keydown', function(e) {
            const searchValue = $(this).val().trim();

            // If Enter key is pressed and the input has sufficient length
            if ((e.key === 'Enter' || e.keyCode === 13) && searchValue.length > 2) {
                e.preventDefault(); // Prevent form submission
                searchProduct(searchValue);
                return false; // Extra safety to prevent submission
            }
        });

        // Function to search for a product by barcode or name
        function searchProduct(search) {
            const warehouseId = $('#id_warehouse').val();
            if (!warehouseId) {
                Swal.fire({
                    text: 'Silahkan pilih gudang terlebih dahulu.',
                    icon: 'warning',
                    toast: true,
                    showConfirmButton: false,
                    position: 'top-end',
                    timer: 3000
                });
                return;
            }

            $.ajax({
                url: getArtikel,
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id_warehouse: warehouseId,
                    search: search
                },
                beforeSend: function() {
                    $('#product-search').addClass('spinner spinner-sm spinner-primary');
                },
                success: function(response) {
                    if (response.success && response.data) {
                        addProductToTable(response.data);
                        $('#product-search').val(''); // Clear the search input
                    } else {
                        Swal.fire({
                            text: 'Barcode tidak terdaftar.',
                            icon: 'warning',
                            toast: true,
                            showConfirmButton: false,
                            position: 'top-end',
                            timer: 3000
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        text: 'Error: ' + xhr.responseText,
                        icon: 'error',
                        toast: true,
                        showConfirmButton: false,
                        position: 'top-end',
                        timer: 3000
                    });
                },
                complete: function() {
                    $('#product-search').removeClass('spinner spinner-sm spinner-primary');
                }
            });
        }

        // Function to add a product to the table
        function addProductToTable(product) {
            // First, destroy DataTable if it exists
            if ($.fn.DataTable.isDataTable('#stockTable')) {
                $('#stockTable').DataTable().destroy();
            }

            // Check if product already exists in the table
            const existingRow = $(`input[name^="products"][name$="[id_product]"][value="${product.id_product}"]`).closest('tr');

            if (existingRow.length > 0) {
                // Product already exists, increment the quantity by 1
                const physicalPackInput = existingRow.find('input[name$="[physical_pack]"]');
                const currentQuantity = parseFloat(physicalPackInput.val()) || 0;
                physicalPackInput.val(currentQuantity + 1);

                // Highlight the row to show it was updated
                existingRow.addClass('bg-light-warning');
                setTimeout(() => {
                    existingRow.removeClass('bg-light-warning');
                }, 2000);
            } else {
                // If product doesn't exist in table, add it with quantity 1
                const rowCount = $('#stockTableBody tr').length;

                // Ensure barcode and product_name are defined
                const barcode = product.barcode || '';
                const productName = product.product_name || '';

                // Create a new row
                const row = `
                <tr>
                    <td class="text-center">${rowCount + 1}</td>
                    <td class="text-center align-middle">${barcode || '-'}</td>
                    <td class="text-center align-middle">${productName || '-'}</td>
                    <td class="text-center align-middle">
                        ${product.current_quantity_pack || 0}
                        <input type="hidden" name="products[${rowCount}][id_product]" value="${product.id_product}">
                        <input type="hidden" name="products[${rowCount}][system_quantity]" value="${product.current_quantity_pack || 0}">
                        <input type="hidden" name="products[${rowCount}][barcode]" value="${barcode}">
                        <input type="hidden" name="products[${rowCount}][product_name]" value="${productName}">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" class="form-control" 
                            name="products[${rowCount}][physical_pack]" 
                            value="1" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" class="form-control" 
                            name="products[${rowCount}][physical_pcs]" 
                            value="${product.current_quantity_pcs || 0}" required>
                    </td>
                    <td>
                        <input type="text" class="form-control" 
                            name="products[${rowCount}][notes]" 
                            placeholder="Notes">
                    </td>
                </tr>
            `;

                // Add the row to the table
                $('#stockTableBody').append(row);
            }

            // Reinitialize DataTable
            initializeDataTable();
        }

        // Form submission validation
        $('#stockOpnameForm').submit(function(e) {
            if ($('#stockTableBody tr').length === 0 || ($('#stockTableBody tr').length === 1 && $('#stockTableBody tr:first td').length === 1)) {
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

            // Important: Destroy DataTable before form submission to prevent interference
            if ($.fn.DataTable.isDataTable('#stockTable')) {
                $('#stockTable').DataTable().destroy();
            }

            // Renumber form indices before submission to ensure proper ordering
            renumberFormIndices();

            return true;
        });

        // Function to renumber form indices to ensure proper order
        function renumberFormIndices() {
            const rows = $('#stockTableBody tr').toArray();

            rows.forEach((row, index) => {
                $(row).find('input[name^="products"]').each(function() {
                    const name = $(this).attr('name');
                    const newName = name.replace(/products\[\d+\]/, `products[${index}]`);
                    $(this).attr('name', newName);
                });
            });
        }
    });
</script>
@endpush