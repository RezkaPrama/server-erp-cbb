@extends('layouts.app')
@section('title')WIP Packing @endsection
@section('subtitle')Edit WIP Packing @endsection
@section('menuUtama')Manufakture @endsection
@section('menuItem')WIP @endsection

@section('content')
<!-- CSS untuk styling tabel dan input number -->
<style>
    /* Hide input number arrows */
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input[type=number] {
        -moz-appearance: textfield;
    }

    /* WIP Packing Table Styles */
    .wip-qc-container {
        background-color: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        margin-top: 20px;
    }

    .wip-qc-header {
        text-align: center;
        margin-bottom: 10px;
        font-weight: bold;
        font-size: 18px;
        color: #1a1a27;
    }

    .wip-qc-date {
        text-align: left;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 500;
    }

    .wip-qc-table-container {
        overflow-x: auto;
        border: 2px solid #000;
        border-radius: 4px;
    }

    .wip-qc-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        margin: 0;
    }

    .wip-qc-table th,
    .wip-qc-table td {
        border: 1px solid #000;
        padding: 4px 6px;
        text-align: center;
        vertical-align: middle;
    }

    .wip-qc-table th {
        background-color: #f0f0f0;
        font-weight: bold;
        font-size: 11px;
    }

    .wip-qc-header-group {
        background-color: #e0e0e0;
        font-weight: bold;
    }

    .wip-qc-artikel-column {
        text-align: left;
        font-size: 11px;
    }

    .wip-qc-number-column {
        text-align: right;
        font-size: 11px;
    }

    .wip-qc-no-column {
        width: 40px;
    }

    .wip-qc-artikel-column-header {
        width: 100px;
    }

    .wip-qc-value-column {
        width: 60px;
    }

    .wip-qc-table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .wip-qc-loading {
        text-align: center;
        padding: 20px;
        font-style: italic;
    }

    /* Footer totals styling */
    .wip-qc-table tfoot {
        background-color: #d4e6f1;
        font-weight: bold;
    }

    .wip-qc-table tfoot td {
        background-color: #d4e6f1;
        font-weight: bold;
        font-size: 12px;
    }

    /* Input styling dalam tabel */
    .wip-qc-table input[type="number"] {
        width: 100%;
        border: 1px solid #ddd;
        padding: 2px 4px;
        font-size: 11px;
        text-align: right;
    }

    .wip-qc-table input[type="number"]:focus {
        border-color: #007bff;
        outline: none;
    }

    .wip-qc-table input[type="text"] {
        width: 100%;
        border: 1px solid #ddd;
        padding: 2px 4px;
        font-size: 11px;
    }

    .wip-qc-table input[type="text"]:focus {
        border-color: #007bff;
        outline: none;
    }

    .editable-cell {
        padding: 2px !important;
    }

    /* Special styling for PSG inputs (no decimal) */
    .psg-input {
        background-color: #f8f9fa;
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
                    <h4>Form Edit WIP Packing</h4>
                    <div>
                        <span class="badge badge-info me-2">{{ $monitoringQc->no_monitoring }}</span>
                        <a href="{{ route('monitoring-packing-manufacture.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form id="stockOpnameMnfForm" method="POST" action="{{ route('monitoring-packing-manufacture.update', $monitoringQc->id_opname) }}">
                    @csrf
                    @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_warehouse">Gudang <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg form-select-solid select2-hidden-accessible @error('id_warehouse') is-invalid @enderror" data-control="select2" id="id_warehouse" name="id_warehouse" data-placeholder="Pilih Gudang" data-allow-clear="false" tabindex="-1" aria-hidden="true" disabled>
                                        @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id_warehouse }}" selected>
                                            {{ $warehouse->code }} - {{ $warehouse->name }}
                                        </option>
                                        @endforeach
                                    </select>

                                    <!-- Hidden input untuk memastikan value tetap terkirim saat form disabled -->
                                    <input type="hidden" name="id_warehouse" value="{{ $monitoringQc->id_warehouse }}">

                                    @error('id_warehouse')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="opname_date">Tgl StockOpname <span class="text-danger">*</span></label>
                                    <input type="date" id="opname_date" name="opname_date" class="form-control @error('opname_date') is-invalid @enderror" value="{{ old('opname_date', $monitoringQc->tanggal_monitoring) }}" required>
                                    @error('opname_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mt-3">
                            <button type="button" id="getStockBtn" class="btn btn-info">
                                <i class="fas fa-sync"></i> Tampilkan Data WIP Packing
                            </button>
                        </div>

                        <div id="stockIllustration" class="row">
                            <div class="text-center px-4">
                                <img class="mw-100 mh-300px" alt="" src="{{ asset('assets/media/illustrations/sketchy-1/5.png') }}" />
                            </div>
                        </div>

                        <!-- Container untuk hidden inputs yang akan diisi via JavaScript -->
                        <div id="hiddenInputsContainer"></div>

                        <!-- WIP Packing Table Container -->
                        <div id="stockMnfTableContainer" class="wip-qc-container mt-4" style="display: none;">
                            <div class="wip-qc-header">LAPORAN WIP Packing</div>
                            <div class="wip-qc-date">
                                <span id="reportDate">HARI/TANGGAL : <span id="currentDate"></span></span>
                            </div>

                            <div class="input-group mb-5">
                                <label for="product-select">Produk <span class="text-danger">*</span></label>
                                <select class="form-select form-select-solid" data-control="select2" name="product-select" id="product-select">
                                    <option value="">Pilih produk...</option>
                                </select>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle-fill me-2"></i>
                                        <strong>Petunjuk Pengisian:</strong><br>
                                        - Untuk kolom DZ (Dozen): gunakan koma desimal dengan titik (contoh: 2.5)<br>
                                        - Untuk kolom PSG (Pasang): masukkan angka bulat tanpa desimal (contoh: 6)<br>
                                        - Konversi: 1 DZ = 12 PSG
                                    </div>
                                </div>
                            </div>

                            <div class="wip-qc-table-container">
                                <table class="wip-qc-table" id="stockMnfTable">
                                    <thead>
                                        <tr>
                                            <th rowspan="2" class="wip-qc-no-column">NO</th>
                                            <th rowspan="2" class="wip-qc-artikel-column-header">ARTIKEL</th>
                                            <th rowspan="2" class="wip-qc-value-column">SALDO AWAL</th>
                                            <th colspan="2" class="wip-qc-header-group">KNITTING</th>
                                            <th colspan="2" class="wip-qc-header-group">PROSES BAGUS</th>
                                            <th colspan="2" class="wip-qc-header-group">PROSES SP</th>
                                            <th rowspan="2" class="wip-qc-value-column">SALDO AKHIR</th>
                                            <th rowspan="2" class="wip-qc-value-column">BS C</th>
                                            <th rowspan="2" class="wip-qc-value-column">MAJUN</th>
                                            <th rowspan="2" class="wip-qc-value-column">SISA BAGUS</th>
                                            <th rowspan="2" class="wip-qc-value-column">KETERANGAN</th>
                                            <th rowspan="2" class="wip-qc-value-column">AKSI</th>
                                        </tr>
                                        <tr>
                                            <th class="wip-qc-value-column">DZ</th>
                                            <th class="wip-qc-value-column">PSG</th>
                                            <th class="wip-qc-value-column">DZ</th>
                                            <th class="wip-qc-value-column">PSG</th>
                                            <th class="wip-qc-value-column">DZ</th>
                                            <th class="wip-qc-value-column">PSG</th>
                                        </tr>
                                    </thead>
                                    <tbody id="stockMnfTableBody">
                                        <tr>
                                            <td colspan="14" class="wip-qc-loading">Klik "Tampilkan Data WIP Packing" untuk memuat data</td>
                                        </tr>
                                    </tbody>
                                    <tfoot id="stockMnfTableFooter" style="display: none;">
                                        <tr>
                                            <td colspan="2" class="wip-qc-artikel-column" style="text-align: left;"><strong>TOTAL:</strong></td>
                                            <td class="wip-qc-number-column" id="total-saldo-awal-dz">0,00</td>
                                            <td class="wip-qc-number-column" id="total-masuk-dz">0,00</td>
                                            <td class="wip-qc-number-column" id="total-masuk-psg">0</td>
                                            <td class="wip-qc-number-column" id="total-proses-bagus-dz">0,00</td>
                                            <td class="wip-qc-number-column" id="total-proses-bagus-psg">0</td>
                                            <td class="wip-qc-number-column" id="total-proses-sp-dz">0,00</td>
                                            <td class="wip-qc-number-column" id="total-proses-sp-psg">0</td>
                                            <td class="wip-qc-number-column" id="total-saldo-akhir-dz">0,00</td>
                                            <td class="wip-qc-number-column" id="total-bs-dz">0,00</td>
                                            <td class="wip-qc-number-column" id="total-sisa-bagus-dz">0,00</td>
                                            <td colspan="2"></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="form-group mt-4 text-center" id="submitBtnContainer" style="display: none;">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Update WIP Packing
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    const getStock = "{{ route('monitoring-packing-manufacture.get-stock') }}";
    const getArtikel = "{{ route('monitoring-packing-manufacture.search-product') }}";
    const monitoringQcData = @json($monitoringQc->details);
</script>
<script>
    $(document).ready(function() {
        // Update tanggal saat ini
        function updateDate() {
            const now = new Date();
            const days = ['MINGGU', 'SENIN', 'SELASA', 'RABU', 'KAMIS', 'JUMAT', 'SABTU'];
            const months = ['JANUARI', 'FEBRUARI', 'MARET', 'APRIL', 'MEI', 'JUNI', 'JULI', 'AGUSTUS', 'SEPTEMBER', 'OKTOBER', 'NOVEMBER', 'DESEMBER'];

            const dayName = days[now.getDay()];
            const date = now.getDate().toString().padStart(2, '0');
            const month = months[now.getMonth()];
            const year = now.getFullYear();

            document.getElementById('currentDate').textContent = `${dayName}, ${date} ${month} ${year}`;
        }

        // Initialize date on page load
        updateDate();

        // Global variable to store existing stock data
        let existingStockData = [];
        let nextRowIndex = 0;

        // Initialize on page load since warehouse is already selected
        const warehouseId = $('#id_warehouse').val();
        if (warehouseId) {
            $('#getStockBtn').prop('disabled', false);
            loadProductOptions(warehouseId);
        }

        // Handle get stock button click
        $('#getStockBtn').click(function() {
            const warehouseId = $('#id_warehouse').val();

            if (!warehouseId) {
                Swal.fire({
                    title: 'Peringatan'
                    , text: 'Silakan pilih gudang terlebih dahulu.'
                    , icon: 'warning'
                    , confirmButtonText: 'OK'
                });
                return;
            }

            loadWipQcData(warehouseId);
        });

        // Function to load product options from API
        function loadProductOptions(warehouseId) {
            $.ajax({
                url: '/api/v1/products/getSellProducts'
                , type: 'GET'
                , headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
                , data: {
                    set_sell: 1
                    , status: 'Active'
                    , id_warehouse: warehouseId
                }
                , beforeSend: function() {
                    $('#product-select').empty();
                    $('#product-select').append('<option value="">Loading products...</option>');
                    $('#product-select').prop('disabled', true);
                    $('#product-select').trigger('change.select2');
                }
                , success: function(response) {
                    if (response.success) {
                        $('#product-select').empty();
                        $('#product-select').append('<option value="">Pilih produk...</option>');

                        if (response.data && response.data.length > 0) {
                            response.data.forEach(function(product) {
                                $('#product-select').append(`<option value="${product.id}">${product.name} </option>`);
                            });
                        } else {
                            $('#product-select').append('<option value="" disabled>Tidak ada produk tersedia</option>');
                        }
                    } else {
                        console.error('Failed to load products:', response.message);
                        $('#product-select').empty();
                        $('#product-select').append('<option value="">Error loading products</option>');
                    }
                }
                , error: function(xhr) {
                    console.error('AJAX error loading products:', xhr);
                    $('#product-select').empty();
                    $('#product-select').append('<option value="">Error loading products</option>');
                }
                , complete: function() {
                    $('#product-select').prop('disabled', false);
                    $('#product-select').trigger('change.select2');
                }
            });
        }

        // Handle product selection change
        $('#product-select').change(function() {
            const selectedProductId = $(this).val();
            const selectedProductText = $(this).find('option:selected').text();

            console.log('Product selected:', { id: selectedProductId, text: selectedProductText });

            if (selectedProductId && selectedProductId !== '') {
                // Validate that we have actual product data
                if (selectedProductText === 'Pilih produk...' || selectedProductText === 'Loading products...' || selectedProductText === 'Error loading products') {
                    Swal.fire({
                        title: 'Error',
                        text: 'Silakan pilih produk yang valid!',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                addProductRow(selectedProductId, selectedProductText);
                // Reset select to default
                $(this).val('').trigger('change.select2');
            }
        });

        // Function to add new product row - ENHANCED WITH PSG INPUTS
        function addProductRow(productId, productText) {
            // Validate productId
            if (!productId || productId === '') {
                Swal.fire({
                    title: 'Error',
                    text: 'ID produk tidak valid!',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Check if product already exists in table
            const existingRow = $(`#stockMnfTableBody tr[data-product-id="${productId}"]`);
            if (existingRow.length > 0) {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Produk sudah ada dalam tabel!',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Get current row count for numbering
            const currentRowCount = $('#stockMnfTableBody tr:not([data-product-id])').length;
            const rowNumber = currentRowCount + 1;

            // Create new row HTML dengan semua field yang diperlukan
            const newRow = `
                <tr data-index="${nextRowIndex}" data-product-id="${productId}">
                    <td class="wip-qc-no-column">${rowNumber}</td>
                    <td class="wip-qc-artikel-column">${productText}</td>
                    <td class="editable-cell">
                        <input type="number" step="0.01" min="0" 
                            name="stock_data[${nextRowIndex}][saldo_awal_dz]" 
                            value="0.00"
                            class="calculation-input"
                            data-field="saldo_awal_dz">
                    </td>
                    <td class="editable-cell">
                        <input type="number" step="0.01" min="0" 
                            name="stock_data[${nextRowIndex}][masuk_dz]" 
                            value="0.00"
                            class="calculation-input"
                            data-field="masuk_dz">
                    </td>
                    <td class="editable-cell">
                        <input type="number" step="1" min="0" 
                            name="stock_data[${nextRowIndex}][masuk_psg]" 
                            value="0"
                            class="calculation-input psg-input"
                            data-field="masuk_psg">
                    </td>
                    <td class="editable-cell">
                        <input type="number" step="0.01" min="0" 
                            name="stock_data[${nextRowIndex}][proses_bagus_dz]" 
                            value="0.00"
                            class="calculation-input"
                            data-field="proses_bagus_dz">
                    </td>
                    <td class="editable-cell">
                        <input type="number" step="1" min="0" 
                            name="stock_data[${nextRowIndex}][proses_bagus_psg]" 
                            value="0"
                            class="calculation-input psg-input"
                            data-field="proses_bagus_psg">
                    </td>
                    <td class="editable-cell">
                        <input type="number" step="0.01" min="0" 
                            name="stock_data[${nextRowIndex}][proses_sp_dz]" 
                            value="0.00"
                            class="calculation-input"
                            data-field="proses_sp_dz">
                    </td>
                    <td class="editable-cell">
                        <input type="number" step="1" min="0" 
                            name="stock_data[${nextRowIndex}][proses_sp_psg]" 
                            value="0"
                            class="calculation-input psg-input"
                            data-field="proses_sp_psg">
                    </td>
                    <td class="wip-qc-number-column saldo-akhir-display">0,00</td>
                    <td class="editable-cell">
                        <input type="number" step="0.01" min="0" 
                            name="stock_data[${nextRowIndex}][bs_dz]" 
                            value="0.00"
                            class="calculation-input"
                            data-field="bs_dz">
                    </td>
                    <td class="wip-qc-number-column sisa-bagus-display">0,00</td>
                    <td class="editable-cell">
                        <input type="text" 
                            name="stock_data[${nextRowIndex}][keterangan]" 
                            value=""
                            placeholder="Keterangan">
                    </td>
                    <td class="editable-cell">
                        <button type="button" class="btn btn-sm btn-danger remove-row" title="Hapus baris">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;

            // Add hidden inputs for the new row - LENGKAP SEMUA FIELD
            const hiddenInputs = `
                <input type="hidden" name="stock_data[${nextRowIndex}][id_product]" value="${productId}">
                <input type="hidden" name="stock_data[${nextRowIndex}][product_name]" value="${productText}">
                <input type="hidden" name="stock_data[${nextRowIndex}][barcode]" value="">
                <input type="hidden" name="stock_data[${nextRowIndex}][saldo_awal_psg]" value="0">
                <input type="hidden" name="stock_data[${nextRowIndex}][bs_psg]" value="0">
                <input type="hidden" name="stock_data[${nextRowIndex}][saldo_akhir_dz]" value="0.00">
                <input type="hidden" name="stock_data[${nextRowIndex}][saldo_akhir_psg]" value="0">
                <input type="hidden" name="stock_data[${nextRowIndex}][sisa_bagus_dz]" value="0.00">
                <input type="hidden" name="stock_data[${nextRowIndex}][sisa_bagus_psg]" value="0">
                <input type="hidden" name="stock_data[${nextRowIndex}][wip_status]" value="">
                <input type="hidden" name="stock_data[${nextRowIndex}][is_new]" value="1">
            `;

            // If table is empty or has loading message, replace it
            if ($('#stockMnfTableBody tr').length === 1 && $('#stockMnfTableBody tr:first td').attr('colspan')) {
                $('#stockMnfTableBody').html(newRow);
            } else {
                // Append to existing rows
                $('#stockMnfTableBody').append(newRow);
            }

            // Add hidden inputs
            $('#hiddenInputsContainer').append(hiddenInputs);

            // Show containers
            $('#stockMnfTableContainer').show();
            $('#stockMnfTableFooter').show();
            $('#submitBtnContainer').show();
            $('#stockIllustration').hide();

            // Add event listeners for the new row
            addCalculationListeners();
            addRemoveRowListeners();

            // Increment row index for next row
            nextRowIndex++;

            // Update row numbers
            updateRowNumbers();

            // Calculate initial values for the new row
            const newRowElement = $(`#stockMnfTableBody tr[data-index="${nextRowIndex-1}"]`);
            calculateRow(newRowElement, nextRowIndex-1);

            // Update totals
            updateTotals();

            console.log(`Added new product row: ID=${productId}, Name=${productText}, Index=${nextRowIndex-1}`);
        }

        // Function to add remove row functionality
        function addRemoveRowListeners() {
            $('.remove-row').off('click').on('click', function() {
                const row = $(this).closest('tr');
                const index = row.data('index');

                Swal.fire({
                    title: 'Konfirmasi'
                    , text: 'Apakah Anda yakin ingin menghapus baris ini?'
                    , icon: 'question'
                    , showCancelButton: true
                    , confirmButtonText: 'Ya, Hapus'
                    , cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Remove row
                        row.remove();

                        // Remove corresponding hidden inputs
                        $(`input[name^="stock_data[${index}]"]`).remove();

                        // Update row numbers
                        updateRowNumbers();

                        // Update totals
                        updateTotals();

                        // Hide containers if no rows left
                        if ($('#stockMnfTableBody tr').length === 0) {
                            $('#stockMnfTableBody').html('<tr><td colspan="14" class="wip-qc-loading">Tidak ada data</td></tr>');
                            $('#stockMnfTableContainer').hide();
                            $('#stockMnfTableFooter').hide();
                            $('#submitBtnContainer').hide();
                            $('#stockIllustration').show();
                        }
                    }
                });
            });
        }

        // Function to update row numbers
        function updateRowNumbers() {
            $('#stockMnfTableBody tr').each(function(index) {
                if (!$(this).find('td').attr('colspan')) {
                    $(this).find('.wip-qc-no-column').text(index + 1);
                }
            });
        }

        // Function to load WIP Packing data (existing data from database)
        function loadWipQcData(warehouseId) {
            $.ajax({
                url: getStock
                , type: "POST"
                , headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
                , data: {
                    id_warehouse: warehouseId
                }
                , beforeSend: function() {
                    $('#getStockBtn').html('<i class="fas fa-spinner fa-spin"></i> Loading...');
                    $('#getStockBtn').prop('disabled', true);
                    $('#stockMnfTableBody').html('<tr><td colspan="14" class="wip-qc-loading">Memuat data WIP Packing...</td></tr>');
                }
                , success: function(response) {
                    console.log('Response:', response);

                    if (response.success) {
                        // Store existing data
                        existingStockData = response.data || [];

                        // Show containers
                        $('#stockMnfTableContainer').show();
                        $('#stockMnfTableFooter').show();
                        $('#submitBtnContainer').show();
                        $('#stockIllustration').hide();
                        // Load existing data into table
                        loadExistingData();

                        // Add event listeners
                        addCalculationListeners();
                        addRemoveRowListeners();

                        // Update totals
                        updateTotals();

                        console.log('WIP Packing data loaded successfully');
                    } else {
                        console.error('Failed to load WIP Packing data:', response.message);
                        $('#stockMnfTableBody').html(`
                            <tr>
                                <td colspan="14" class="wip-qc-loading text-danger">
                                    Error: ${response.message || 'Gagal memuat data WIP Packing'}
                                </td>
                            </tr>
                        `);
                    }
                }
                , error: function(xhr) {
                    console.error('AJAX error loading WIP Packing data:', xhr);
                    let errorMessage = 'Terjadi kesalahan saat memuat data WIP Packing';
                    
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    
                    $('#stockMnfTableBody').html(`
                        <tr>
                            <td colspan="14" class="wip-qc-loading text-danger">
                                Error: ${errorMessage}
                            </td>
                        </tr>
                    `);
                }
                , complete: function() {
                    $('#getStockBtn').html('<i class="fas fa-sync"></i> Tampilkan Data WIP Packing');
                    $('#getStockBtn').prop('disabled', false);
                }
            });
        }

        // Function to load existing data from database
        function loadExistingData() {
            if (!monitoringQcData || monitoringQcData.length === 0) {
                $('#stockMnfTableBody').html('<tr><td colspan="14" class="wip-qc-loading">Tidak ada data WIP Packing</td></tr>');
                return;
            }

            let tableHTML = '';
            let hiddenInputsHTML = '';

            monitoringQcData.forEach(function(item, index) {
                nextRowIndex = index;
                
                // Create table row
                tableHTML += `
                    <tr data-index="${index}" data-product-id="${item.id_product}">
                        <td class="wip-qc-no-column">${index + 1}</td>
                        <td class="wip-qc-artikel-column">${item.product_name || ''}</td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][saldo_awal_dz]" 
                                value="${parseFloat(item.saldo_awal_dz || 0).toFixed(2)}"
                                class="calculation-input"
                                data-field="saldo_awal_dz">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][masuk_dz]" 
                                value="${parseFloat(item.masuk_dz || 0).toFixed(2)}"
                                class="calculation-input"
                                data-field="masuk_dz">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="1" min="0" 
                                name="stock_data[${index}][masuk_psg]" 
                                value="${parseInt(item.masuk_psg || 0)}"
                                class="calculation-input psg-input"
                                data-field="masuk_psg">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][proses_bagus_dz]" 
                                value="${parseFloat(item.proses_bagus_dz || 0).toFixed(2)}"
                                class="calculation-input"
                                data-field="proses_bagus_dz">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="1" min="0" 
                                name="stock_data[${index}][proses_bagus_psg]" 
                                value="${parseInt(item.proses_bagus_psg || 0)}"
                                class="calculation-input psg-input"
                                data-field="proses_bagus_psg">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][proses_sp_dz]" 
                                value="${parseFloat(item.proses_sp_dz || 0).toFixed(2)}"
                                class="calculation-input"
                                data-field="proses_sp_dz">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="1" min="0" 
                                name="stock_data[${index}][proses_sp_psg]" 
                                value="${parseInt(item.proses_sp_psg || 0)}"
                                class="calculation-input psg-input"
                                data-field="proses_sp_psg">
                        </td>
                        <td class="wip-qc-number-column saldo-akhir-display">
                            ${formatNumber(item.saldo_akhir_dz || 0)}
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][bs_dz]" 
                                value="${parseFloat(item.bs_dz || 0).toFixed(2)}"
                                class="calculation-input"
                                data-field="bs_dz">
                        </td>
                        <td class="wip-qc-number-column sisa-bagus-display">
                            ${formatNumber(item.sisa_bagus_dz || 0)}
                        </td>
                        <td class="editable-cell">
                            <input type="text" 
                                name="stock_data[${index}][keterangan]" 
                                value="${item.keterangan || ''}"
                                placeholder="Keterangan">
                        </td>
                        <td class="editable-cell">
                            <button type="button" class="btn btn-sm btn-danger remove-row" title="Hapus baris">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;

                // Create hidden inputs for existing data
                hiddenInputsHTML += `
                    <input type="hidden" name="stock_data[${index}][id_product]" value="${item.id_product || ''}">
                    <input type="hidden" name="stock_data[${index}][product_name]" value="${item.product_name || ''}">
                    <input type="hidden" name="stock_data[${index}][barcode]" value="${item.barcode || ''}">
                    <input type="hidden" name="stock_data[${index}][saldo_awal_psg]" value="${item.saldo_awal_psg || 0}">
                    <input type="hidden" name="stock_data[${index}][bs_psg]" value="${item.bs_psg || 0}">
                    <input type="hidden" name="stock_data[${index}][saldo_akhir_dz]" value="${item.saldo_akhir_dz || 0}">
                    <input type="hidden" name="stock_data[${index}][saldo_akhir_psg]" value="${item.saldo_akhir_psg || 0}">
                    <input type="hidden" name="stock_data[${index}][sisa_bagus_dz]" value="${item.sisa_bagus_dz || 0}">
                    <input type="hidden" name="stock_data[${index}][sisa_bagus_psg]" value="${item.sisa_bagus_psg || 0}">
                    <input type="hidden" name="stock_data[${index}][wip_status]" value="${item.wip_status || ''}">
                    <input type="hidden" name="stock_data[${index}][is_new]" value="0">
                `;
            });

            // Update DOM
            $('#stockMnfTableBody').html(tableHTML);
            $('#hiddenInputsContainer').html(hiddenInputsHTML);

            // Set next row index
            nextRowIndex = monitoringQcData.length;
        }

        // Function to add calculation listeners
        function addCalculationListeners() {
            $('.calculation-input').off('input change').on('input change', function() {
                const row = $(this).closest('tr');
                const index = row.data('index');
                
                // Validate input
                validateInput($(this));
                
                // Calculate row values
                calculateRow(row, index);
                
                // Update totals
                updateTotals();
            });
        }

        // Function to validate input
        function validateInput(input) {
            let value = parseFloat(input.val()) || 0;
            
            // Ensure non-negative
            if (value < 0) {
                value = 0;
                input.val(value);
            }
            
            // Format for PSG inputs (no decimal)
            if (input.hasClass('psg-input')) {
                value = Math.floor(value);
                input.val(value);
            } else {
                // Format for DZ inputs (2 decimal places)
                input.val(value.toFixed(2));
            }
        }

        // Function to calculate row values
        function calculateRow(row, index) {
            // Get input values
            const saldoAwalDz = parseFloat(row.find('input[data-field="saldo_awal_dz"]').val()) || 0;
            const masukDz = parseFloat(row.find('input[data-field="masuk_dz"]').val()) || 0;
            const masukPsg = parseInt(row.find('input[data-field="masuk_psg"]').val()) || 0;
            const prosesBagusDz = parseFloat(row.find('input[data-field="proses_bagus_dz"]').val()) || 0;
            const prosesBagusPsg = parseInt(row.find('input[data-field="proses_bagus_psg"]').val()) || 0;
            const prosesSpDz = parseFloat(row.find('input[data-field="proses_sp_dz"]').val()) || 0;
            const prosesSpPsg = parseInt(row.find('input[data-field="proses_sp_psg"]').val()) || 0;
            const bsDz = parseFloat(row.find('input[data-field="bs_dz"]').val()) || 0;

            // Convert PSG to DZ (1 DZ = 12 PSG)
            const masukPsgToDz = masukPsg / 12;
            const prosesBagusPsgToDz = prosesBagusPsg / 12;
            const prosesSpPsgToDz = prosesSpPsg / 12;

            // Calculate Saldo Akhir DZ
            // Saldo Akhir = Saldo Awal + Masuk - Proses Bagus - Proses SP
            const saldoAkhirDz = saldoAwalDz + masukDz + masukPsgToDz - prosesBagusDz - prosesBagusPsgToDz - prosesSpDz - prosesSpPsgToDz;

            // Calculate Sisa Bagus DZ
            // Sisa Bagus = Saldo Akhir - BS
            const sisaBagusDz = saldoAkhirDz - bsDz;

            // Update display
            row.find('.saldo-akhir-display').text(formatNumber(saldoAkhirDz));
            row.find('.sisa-bagus-display').text(formatNumber(sisaBagusDz));

            // Update hidden inputs
            $(`input[name="stock_data[${index}][saldo_awal_psg]"]`).val(Math.round(saldoAwalDz * 12));
            $(`input[name="stock_data[${index}][bs_psg]"]`).val(Math.round(bsDz * 12));
            $(`input[name="stock_data[${index}][saldo_akhir_dz]"]`).val(saldoAkhirDz.toFixed(2));
            $(`input[name="stock_data[${index}][saldo_akhir_psg]"]`).val(Math.round(saldoAkhirDz * 12));
            $(`input[name="stock_data[${index}][sisa_bagus_dz]"]`).val(sisaBagusDz.toFixed(2));
            $(`input[name="stock_data[${index}][sisa_bagus_psg]"]`).val(Math.round(sisaBagusDz * 12));
        }

        // Function to update totals
        function updateTotals() {
            let totals = {
                saldoAwalDz: 0,
                masukDz: 0,
                masukPsg: 0,
                prosesBagusDz: 0,
                prosesBagusPsg: 0,
                prosesSpDz: 0,
                prosesSpPsg: 0,
                saldoAkhirDz: 0,
                bsDz: 0,
                sisaBagusDz: 0
            };

            $('#stockMnfTableBody tr').each(function() {
                if (!$(this).find('td').attr('colspan')) {
                    totals.saldoAwalDz += parseFloat($(this).find('input[data-field="saldo_awal_dz"]').val()) || 0;
                    totals.masukDz += parseFloat($(this).find('input[data-field="masuk_dz"]').val()) || 0;
                    totals.masukPsg += parseInt($(this).find('input[data-field="masuk_psg"]').val()) || 0;
                    totals.prosesBagusDz += parseFloat($(this).find('input[data-field="proses_bagus_dz"]').val()) || 0;
                    totals.prosesBagusPsg += parseInt($(this).find('input[data-field="proses_bagus_psg"]').val()) || 0;
                    totals.prosesSpDz += parseFloat($(this).find('input[data-field="proses_sp_dz"]').val()) || 0;
                    totals.prosesSpPsg += parseInt($(this).find('input[data-field="proses_sp_psg"]').val()) || 0;
                    totals.bsDz += parseFloat($(this).find('input[data-field="bs_dz"]').val()) || 0;
                    
                    // Calculate saldo akhir and sisa bagus from hidden inputs
                    const index = $(this).data('index');
                    totals.saldoAkhirDz += parseFloat($(`input[name="stock_data[${index}][saldo_akhir_dz]"]`).val()) || 0;
                    totals.sisaBagusDz += parseFloat($(`input[name="stock_data[${index}][sisa_bagus_dz]"]`).val()) || 0;
                }
            });

            // Update footer totals
            $('#total-saldo-awal-dz').text(formatNumber(totals.saldoAwalDz));
            $('#total-masuk-dz').text(formatNumber(totals.masukDz));
            $('#total-masuk-psg').text(totals.masukPsg.toString());
            $('#total-proses-bagus-dz').text(formatNumber(totals.prosesBagusDz));
            $('#total-proses-bagus-psg').text(totals.prosesBagusPsg.toString());
            $('#total-proses-sp-dz').text(formatNumber(totals.prosesSpDz));
            $('#total-proses-sp-psg').text(totals.prosesSpPsg.toString());
            $('#total-saldo-akhir-dz').text(formatNumber(totals.saldoAkhirDz));
            $('#total-bs-dz').text(formatNumber(totals.bsDz));
            $('#total-sisa-bagus-dz').text(formatNumber(totals.sisaBagusDz));
        }

        // Function to format number with Indonesian locale
        function formatNumber(num) {
            return parseFloat(num).toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        // Form submission handler
        $('#stockOpnameMnfForm').on('submit', function(e) {
            e.preventDefault();
            
            // Validate form
            if (!validateForm()) {
                return;
            }

            // Show confirmation
            Swal.fire({
                title: 'Konfirmasi Update',
                text: 'Apakah Anda yakin ingin mengupdate data WIP Packing ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Update',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    submitForm();
                }
            });
        });

        // Function to validate form
        function validateForm() {
            // Check if warehouse is selected
            if (!$('#id_warehouse').val()) {
                Swal.fire({
                    title: 'Validasi Error',
                    text: 'Silakan pilih gudang!',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            // Check if date is selected
            if (!$('#opname_date').val()) {
                Swal.fire({
                    title: 'Validasi Error',
                    text: 'Silakan pilih tanggal stock opname!',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            // Check if there are any rows
            const dataRows = $('#stockMnfTableBody tr').not(':has(td[colspan])');
            if (dataRows.length === 0) {
                Swal.fire({
                    title: 'Validasi Error',
                    text: 'Tidak ada data WIP Packing untuk diupdate!',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            return true;
        }

        // Function to submit form
        function submitForm() {
            const formData = new FormData($('#stockOpnameMnfForm')[0]);
            
            $.ajax({
                url: $('#stockOpnameMnfForm').attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    Swal.fire({
                        title: 'Menyimpan...',
                        text: 'Mohon tunggu, sedang mengupdate data WIP Packing',
                        icon: 'info',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: response.message || 'Data WIP Packing berhasil diupdate',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Redirect to index page
                            window.location.href = "{{ route('monitoring-packing-manufacture.index') }}";
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message || 'Gagal mengupdate data WIP Packing',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr) {
                    let errorMessage = 'Terjadi kesalahan saat mengupdate data WIP Packing';
                    
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON.errors) {
                            const errors = xhr.responseJSON.errors;
                            errorMessage = Object.values(errors).flat().join('<br>');
                        }
                    }
                    
                    Swal.fire({
                        title: 'Error!',
                        html: errorMessage,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        }

        // Auto-load data if this is edit mode
        if (monitoringQcData && monitoringQcData.length > 0) {
            $('#getStockBtn').click();
        }
    });
</script>