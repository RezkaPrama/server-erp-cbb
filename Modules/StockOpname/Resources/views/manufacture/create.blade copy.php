@extends('layouts.app')
@section('title')StockOpname Pabrik @endsection
@section('subtitle')Tambah StockOpname Pabrik @endsection
@section('menuUtama')Inventory @endsection
@section('menuItem')StockOpname @endsection

@section('content')
<!-- CSS untuk styling tabel dan input number -->
<style>
    /* Make table scrollable vertically */
    /* .table-responsive {
        overflow-y: auto;
        overflow-x: auto;
        max-height: 500px;
    }

    #stockMnfTable thead tr {
        position: sticky;
        top: 0;
        z-index: 1;
    }

    #stockMnfTable thead th {
        background-color: #1a1a27;  
    } */

    /* Hide input number arrows */
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type=number] {
        -moz-appearance: textfield;
    }
</style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Form Tambah Stock Opname Pabrik</h4>
                    <a href="{{ route('stock-opname-manufacture.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    {{-- @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}
                </div>
                @endif --}}

                <form id="stockOpnameMnfForm" method="POST" action="{{ route('stock-opname-manufacture.store') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="id_warehouse">Gudang <span class="text-danger">*</span></label>

                                <select class="form-select form-select-lg form-select-solid select2-hidden-accessible @error('id_warehouse') is-invalid @enderror" data-control="select2" id="id_warehouse" name="id_warehouse" data-placeholder="Pilih Gudang" data-allow-clear="true" tabindex="-1" aria-hidden="true">
                                    <option value="">-- Pilih Gudang --</option>
                                    @foreach($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id_warehouse }}" {{ old('id_warehouse') == $warehouse->id_warehouse ? 'selected' : '' }}>
                                        {{ $warehouse->code }} - {{ $warehouse->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('id_warehouse')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="opname_date">Tgl StockOpname <span class="text-danger">*</span></label>
                                <input type="date" id="opname_date" name="opname_date" class="form-control @error('opname_date') is-invalid @enderror" value="{{ old('opname_date', date('Y-m-d')) }}" required>
                                @error('opname_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <button type="button" id="getStockBtn" class="btn btn-info" disabled>
                            <i class="fas fa-sync"></i> Tampilkan Stok saat ini
                        </button>
                    </div>

                    <div id="stockIllustration" class="row">
                        <div class="text-center px-4">
                            <img class="mw-100 mh-300px" alt="" src="{{ asset('assets/media/illustrations/sketchy-1/5.png') }}" />
                        </div>
                    </div>

                    <div id="stockMnfTableContainer" class="mt-10" style="display: none;">
                        <div class="separator separator-content border-dark my-10 mt-15"><span class="w-250px fw-bolder">Detail Bahan Baku</span></div>

                        <div class="input-group mb-5">
                            <label for="product-select">Produk <span class="text-danger">*</span></label>
                            <select class="form-select form-select-solid" data-control="select2" name="product-select" id="product-select">
                                <option value="">Pilih produk...</option>
                            </select>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped" id="stockMnfTable">
                                <thead class="thead-dark">
                                    <tr class="bg-dark text-white">
                                        <th class="text-center" width="5%">No</th>
                                        <th class="text-center" width="20%">Bahan Baku</th>
                                        <th class="text-center" width="10%">Qty Sistem</th>
                                        <th class="text-center" width="10%">Qty Fisik</th>
                                        <th class="text-center" width="10%">BS A</th>
                                        <th class="text-center" width="10%">BS B</th>
                                        <th class="text-center" width="10%">BS C</th>
                                        <th class="text-center" width="10%">Majun (gram)</th>
                                        <th class="text-center" width="10%">Cones</th>
                                    </tr>
                                </thead>
                                <tbody id="stockMnfTableBody">
                                    <!-- Stock items will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="form-group mt-4 text-center" id="submitBtnContainer" style="display: none;">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Simpan Stock Opname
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
    const getStock = "{{ route('stock-opname-manufacture.get-stock') }}";
    const getArtikel = "{{ route('stock-opname-manufacture.search-product') }}";
</script>
<script>
    $(document).ready(function() {
        // Initialize DataTable with a variable to access it later
        let stockMnfTable;

        // Make sure SweetAlert is available
        if (typeof Swal === 'undefined') {
            console.warn('SweetAlert not loaded. Please include SweetAlert library.');
        }

        function initializeDataTable() {
            try {
                // Destroy existing DataTable if it exists
                if ($.fn.DataTable.isDataTable('#stockMnfTable')) {
                    $('#stockMnfTable').DataTable().destroy();
                }

                // Check if the table element exists before initializing
                if ($('#stockMnfTable').length === 0) {
                    console.error("Table element #stockMnfTable not found");
                    return;
                }

                // Initialize with minimal settings for better compatibility
                stockMnfTable = $('#stockMnfTable').DataTable({
                    responsive: true,
                    searching: false,
                    ordering: false,
                    paging: false,
                    info: false,
                    language: {
                        emptyTable: "Tidak ada data yang tersedia"
                    }
                });
            } catch (error) {
                console.error("DataTable initialization error:", error);
                // Don't rethrow - just log and continue
            }
        }

        // Enable/disable Get Stock button based on warehouse selection
        $('#id_warehouse').change(function() {
            if ($(this).val()) {
                $('#getStockBtn').prop('disabled', false);
                // Load products for selected warehouse
                loadProductOptions($(this).val());
            } else {
                $('#getStockBtn').prop('disabled', true);
                hideStockMnfTable();
                // Clear product options
                $('#product-select').empty().append('<option value="">Pilih produk...</option>');
                $('#product-select').trigger('change.select2');
            }
        });

        $('#getStockBtn').click(function() {
            const warehouseId = $('#id_warehouse').val();
            if (!warehouseId) return;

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
                    try {
                        if (response.success) {
                            // Show containers first
                            $('#stockMnfTableContainer').show();
                            $('#submitBtnContainer').show();
                            $('#stockIllustration').hide();

                            if (!response.data || response.data.length === 0) {
                                // Show SweetAlert for empty data
                                Swal.fire({
                                    title: 'Info',
                                    text: 'Data stok masih kosong di gudang ini. Anda tetap dapat menambahkan produk secara manual.',
                                    icon: 'info',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    try {
                                        // Prepare an empty table after SweetAlert is closed
                                        const tableBody = $('#stockMnfTableBody');
                                        tableBody.empty();
                                        tableBody.html('<tr><td colspan="9" class="text-center">Tidak ada data stok. Silakan pilih produk dari dropdown untuk menambahkan.</td></tr>');

                                        // Don't initialize DataTable for empty table
                                    } catch (e) {
                                        console.error("Error showing empty table:", e);
                                    }
                                });
                            } else {
                                // We have data, load it and initialize DataTable
                                loadStockItems(response.data);
                                setTimeout(() => {
                                    try {
                                        initializeDataTable();
                                    } catch (e) {
                                        console.error("Error initializing DataTable:", e);
                                    }
                                }, 100);
                            }
                        } else {
                            Swal.fire({
                                title: 'Error',
                                text: 'Gagal mendapatkan data stok: ' + (response.message || ''),
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    } catch (e) {
                        console.error("Error in success handler:", e);
                    }
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr);
                    Swal.fire({
                        title: 'Error',
                        text: 'Error: ' + (xhr.responseText || 'Unknown error'),
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                },
                complete: function() {
                    // Reset button
                    $('#getStockBtn').html('<i class="fas fa-sync"></i> Tampilkan Stok saat ini');
                    $('#getStockBtn').prop('disabled', false);
                }
            });
        });

        // Function to show empty table
        function showEmptyTable() {
            const tableBody = $('#stockMnfTableBody');
            tableBody.empty();
            tableBody.html('<tr><td colspan="9" class="text-center">Tidak ada data stok. Silakan tambahkan produk secara manual.</td></tr>');
        }

        function loadStockItems(items) {
            const tableBody = $('#stockMnfTableBody');
            tableBody.empty();

            if (items.length === 0) {
                showEmptyTable();
                return;
            }

            // Create a map to track products that have been added
            const addedProducts = new Map();

            items.forEach((item, index) => {
                // Get product name from the item, fallback to fetching it if needed
                const productName = item.product_name || getProductNameById(item.id_product) || '-';
                const productId = item.id_product;

                // Skip if this product ID has already been added
                if (addedProducts.has(productId)) {
                    console.log(`Skipping duplicate product ID: ${productId}`);
                    return;
                }

                // Mark this product as added
                addedProducts.set(productId, true);

                const row = `
            <tr>
                <td class="text-center">${addedProducts.size}</td>
                <td class="text-center align-middle">${productName}</td>
                <td class="text-center align-middle">
                    ${item.qty || 0}
                    <input type="hidden" name="products[${addedProducts.size - 1}][id_product]" value="${productId}">
                    <input type="hidden" name="products[${addedProducts.size - 1}][system_quantity]" value="${item.qty || 0}">
                    <input type="hidden" name="products[${addedProducts.size - 1}][barcode]" value="${item.barcode || ''}">
                    <input type="hidden" name="products[${addedProducts.size - 1}][product_name]" value="${productName}">
                </td>
                <td>
                    <input type="number" step="0.01" min="0" class="form-control" 
                        name="products[${addedProducts.size - 1}][physical_qty]" 
                        value="${item.qty || 0}" required>
                </td>
                <td>
                    <input type="number" min="0" class="form-control" 
                        name="products[${addedProducts.size - 1}][bs_a_qty]" 
                        value="${item.bs_a_qty || 0}" required>
                </td>
                <td>
                    <input type="number" min="0" class="form-control" 
                        name="products[${addedProducts.size - 1}][bs_b_qty]" 
                        value="${item.bs_b_qty || 0}" required>
                </td>
                <td>
                    <input type="number" min="0" class="form-control" 
                        name="products[${addedProducts.size - 1}][bs_c_qty]" 
                        value="${item.bs_c_qty || 0}" required>
                </td>
                <td>
                    <input type="number" step="0.01" min="0" class="form-control" 
                        name="products[${addedProducts.size - 1}][majun_gram]" 
                        value="${item.majun_gram || 0}" required>
                </td>
                <td>
                    <input type="number" step="0.01" min="0" class="form-control" 
                        name="products[${addedProducts.size - 1}][cones_quantity]" 
                        value="${item.cones_quantity || 0}" required>
                </td>
            </tr>
        `;
                tableBody.append(row);
            });
        }

        // Helper function to get product name by ID if not provided
        function getProductNameById(productId) {
            // This is a placeholder. Implement as needed based on your data structure
            // You could make an AJAX call here to get the product name
            return '';
        }

        // Function to hide the stock table and submit button
        function hideStockMnfTable() {
            $('#stockMnfTableContainer').hide();
            $('#submitBtnContainer').hide();
            $('#stockIllustration').show();
        }

        // Form submission validation
        $('#stockOpnameMnfForm').submit(function(e) {
            if ($('#stockMnfTableBody tr').length === 0) {
                e.preventDefault();
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan tambahkan produk sebelum menyimpan.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            // Check if there are actual products (not just the empty message row)
            const hasOnlyEmptyMessage = $('#stockMnfTableBody tr').length === 1 &&
                $('#stockMnfTableBody tr:first td').length === 1;

            if (hasOnlyEmptyMessage && $('#product-select').val() === '') {
                e.preventDefault();
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan tambahkan minimal satu produk sebelum menyimpan.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            // Check if warehouse and date are selected
            if (!$('#id_warehouse').val() || !$('#opname_date').val()) {
                e.preventDefault();
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan pilih gudang dan tanggal opname.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            // Important: Destroy DataTable before form submission to prevent interference
            if ($.fn.DataTable.isDataTable('#stockMnfTable')) {
                $('#stockMnfTable').DataTable().destroy();
            }

            // Renumber form indices before submission to ensure proper ordering
            renumberFormIndices();

            return true;
        });

        // Function to renumber form indices to ensure proper order
        function renumberFormIndices() {
            const rows = $('#stockMnfTableBody tr').toArray();

            // Skip if there's only the empty message row
            if (rows.length === 1 && $(rows[0]).find('td').attr('colspan')) {
                return;
            }

            rows.forEach((row, index) => {
                $(row).find('input[name^="products"]').each(function() {
                    const name = $(this).attr('name');
                    const newName = name.replace(/products\[\d+\]/, `products[${index}]`);
                    $(this).attr('name', newName);
                });
            });
        }

        // Function to load product options from API - This is the new function
        function loadProductOptions(warehouseId) {
            $.ajax({
                url: '/api/v1/products/getProducts',
                type: 'GET',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    set_buy: 1,
                    status: 'Active',
                    id_warehouse: warehouseId // Add warehouse ID if needed for filtering
                },
                beforeSend: function() {
                    // Clear existing options and add a loading option
                    $('#product-select').empty();
                    $('#product-select').append('<option value="">Loading products...</option>');
                    $('#product-select').prop('disabled', true);
                    $('#product-select').trigger('change.select2');
                },
                success: function(response) {
                    if (response.success) {
                        // Clear existing options
                        $('#product-select').empty();

                        // Add default option
                        $('#product-select').append('<option value="">Pilih produk...</option>');

                        // Add product options
                        if (response.data && response.data.length > 0) {
                            response.data.forEach(function(product) {
                                $('#product-select').append(`<option value="${product.id}">${product.name} - ${product.type || ''}</option>`);
                            });
                        } else {
                            $('#product-select').append('<option value="" disabled>Tidak ada produk tersedia</option>');
                        }
                    } else {
                        console.error('Failed to load products:', response.message);
                        $('#product-select').empty();
                        $('#product-select').append('<option value="">Error loading products</option>');
                    }
                },
                error: function(xhr) {
                    console.error('AJAX error loading products:', xhr);
                    $('#product-select').empty();
                    $('#product-select').append('<option value="">Error loading products</option>');
                },
                complete: function() {
                    $('#product-select').prop('disabled', false);
                    $('#product-select').trigger('change.select2');
                }
            });
        }

        // Initialize Select2 for product select box
        $('#product-select').select2({
            placeholder: 'Pilih produk...',
            allowClear: true,
            width: '100%'
        });

        // Handle product selection change
        $('#product-select').change(function() {
            const productId = $(this).val();
            const warehouseId = $('#id_warehouse').val();

            if (!productId) return;

            // Make AJAX call to get product details
            $.ajax({
                url: getArtikel,
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: productId,
                    id_warehouse: warehouseId
                },
                beforeSend: function() {
                    // Disable the select box while processing
                    $('#product-select').prop('disabled', true);
                },
                success: function(response) {
                    if (response.success) {
                        // console.log("Product data received:", response.data);

                        // Ensure we're getting the selected product
                        if (response.data.id != productId) {
                            console.warn("Warning: Selected product ID doesn't match returned data");
                        }

                        // Format the product data for the addProductToTable function
                        const product = {
                            id: response.data.id_product,
                            barcode: response.data.barcode || '',
                            product_name: response.data.product_name || '',
                            qty: 0,
                            bs_a_qty: 0,
                            bs_b_qty: 0,
                            bs_c_qty: 0,
                            majun_gram: 0,
                            cones_quantity: 0
                        };

                        // Add product to table without reinitializing DataTable yet
                        addProductToTable(product);

                        // Reset the select box
                        $('#product-select').val('').trigger('change.select2');
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: 'Gagal mendapatkan data produk: ' + (response.message || ''),
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr);
                    Swal.fire({
                        title: 'Error',
                        text: 'Error: ' + (xhr.responseText || 'Failed to get product data'),
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                },
                complete: function() {
                    // Re-enable the select box
                    $('#product-select').prop('disabled', false);
                }
            });
        });

        function addProductToTable(product) {
            try {
                // Make sure product.id is used correctly
                const productId = product.id || product.id_product;

                if (!productId) {
                    console.error("Invalid product data:", product);
                    return;
                }

                // Destroy DataTable if it exists
                if ($.fn.DataTable.isDataTable('#stockMnfTable')) {
                    $('#stockMnfTable').DataTable().destroy();
                }

                // Remove the empty message row if it exists
                if ($('#stockMnfTableBody tr').length === 1 && $('#stockMnfTableBody tr:first td').attr('colspan')) {
                    $('#stockMnfTableBody').empty();
                }

                // Check if product already exists in the table
                // Modified this line to ensure we're checking both possible attribute patterns
                const existingRow = $(`input[name^="products"][name$="[id_product]"][value="${productId}"]`).closest('tr');

                if (existingRow.length > 0) {
                    // Product already exists, increment the quantity by 1
                    const physicalQtyInput = existingRow.find('input[name$="[physical_qty]"]');
                    const currentQuantity = parseFloat(physicalQtyInput.val()) || 0;
                    physicalQtyInput.val(currentQuantity + 1);

                    // Highlight the row to show it was updated
                    existingRow.addClass('bg-light-warning');
                    setTimeout(() => {
                        existingRow.removeClass('bg-light-warning');
                    }, 2000);
                } else {
                    // If product doesn't exist in table, add it with quantity 1
                    const rowCount = $('#stockMnfTableBody tr').length;

                    // Create a new row that matches your table structure
                    const row = `
                <tr>
                    <td class="text-center">${rowCount + 1}</td>
                    <td class="text-center align-middle">${product.product_name || 'Unknown Product'}</td>
                    <td class="text-center align-middle">
                        ${product.qty || 0}
                        <input type="hidden" name="products[${rowCount}][id_product]" value="${productId}">
                        <input type="hidden" name="products[${rowCount}][system_quantity]" value="${product.qty || 0}">
                        <input type="hidden" name="products[${rowCount}][barcode]" value="${product.barcode || ''}">
                        <input type="hidden" name="products[${rowCount}][product_name]" value="${product.product_name || 'Unknown Product'}">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" class="form-control" 
                            name="products[${rowCount}][physical_qty]" 
                            value="1" required>
                    </td>
                    <td>
                        <input type="number" min="0" class="form-control" 
                            name="products[${rowCount}][bs_a_qty]" 
                            value="${product.bs_a_qty || 0}" required>
                    </td>
                    <td>
                        <input type="number" min="0" class="form-control" 
                            name="products[${rowCount}][bs_b_qty]" 
                            value="${product.bs_b_qty || 0}" required>
                    </td>
                    <td>
                        <input type="number" min="0" class="form-control" 
                            name="products[${rowCount}][bs_c_qty]" 
                            value="${product.bs_c_qty || 0}" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" class="form-control" 
                            name="products[${rowCount}][majun_gram]" 
                            value="${product.majun_gram || 0}" required>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" class="form-control" 
                            name="products[${rowCount}][cones_quantity]" 
                            value="${product.cones_quantity || 0}" required>
                    </td>
                </tr>
            `;

                    // Add the row to the table
                    $('#stockMnfTableBody').append(row);
                }

                // Show the table and submit button if they were hidden
                $('#stockMnfTableContainer').show();
                $('#submitBtnContainer').show();
                $('#stockIllustration').hide();

                // Reinitialize DataTable (with a small delay to ensure DOM is ready)
                setTimeout(() => {
                    try {
                        initializeDataTable();
                    } catch (e) {
                        console.error("Failed to initialize DataTable after adding product:", e);
                    }
                }, 100);
            } catch (error) {
                console.error("Error in addProductToTable:", error);
            }
        }

        // Call this function once on document ready to initialize Select2 and load 
        // products if a warehouse is already selected
        function initializeProductSelect() {
            // Initialize Select2
            $('#product-select').select2({
                placeholder: 'Pilih produk...',
                allowClear: true,
                width: '100%'
            });

            // Check if a warehouse is already selected
            const warehouseId = $('#id_warehouse').val();
            if (warehouseId) {
                loadProductOptions(warehouseId);
            }
        }

        // Initialize the product select on document ready
        initializeProductSelect();
    });
</script>
@endpush