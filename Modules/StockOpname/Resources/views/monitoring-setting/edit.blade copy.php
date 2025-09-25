@extends('layouts.app')
@section('title')WIP Setting @endsection
@section('subtitle')Edit WIP Setting @endsection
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

    /* WIP Setting Table Styles */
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

</style>

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Form Edit WIP Setting</h4>
                    <div>
                        <span class="badge badge-info me-2">{{ $monitoringQc->no_monitoring }}</span>
                        <a href="{{ route('monitoring-setting-manufacture.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form id="stockOpnameMnfForm" method="POST" action="{{ route('monitoring-setting-manufacture.update', $monitoringQc->id_opname) }}">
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
                                <i class="fas fa-sync"></i> Tampilkan Data WIP Setting
                            </button>
                        </div>

                        <div id="stockIllustration" class="row">
                            <div class="text-center px-4">
                                <img class="mw-100 mh-300px" alt="" src="{{ asset('assets/media/illustrations/sketchy-1/5.png') }}" />
                            </div>
                        </div>

                        <!-- Container untuk hidden inputs yang akan diisi via JavaScript -->
                        <div id="hiddenInputsContainer"></div>

                        <!-- WIP Setting Table Container -->
                        <div id="stockMnfTableContainer" class="wip-qc-container mt-4" style="display: none;">
                            <div class="wip-qc-header">LAPORAN WIP Setting</div>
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
                                        Perhatian untuk Pengisian Data koma siskan dengan titik (cth: 2.5)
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
                                            <th colspan="2" class="wip-qc-header-group">MASUK</th>
                                            <th colspan="2" class="wip-qc-header-group">PROSES BAGUS</th>
                                            <th colspan="2" class="wip-qc-header-group">PROSES SP</th>
                                            <th rowspan="2" class="wip-qc-value-column">SALDO AKHIR</th>
                                            <th rowspan="2" class="wip-qc-value-column">BS</th>
                                            <th rowspan="2" class="wip-qc-value-column">SISA BAGUS</th>
                                            <th rowspan="2" class="wip-qc-value-column">KETERANGAN</th>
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
                                            <td colspan="13" class="wip-qc-loading">Klik "Tampilkan Data WIP Setting" untuk memuat data</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="form-group mt-4 text-center" id="submitBtnContainer" style="display: none;">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Update WIP Setting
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
    const getStock = "{{ route('monitoring-setting-manufacture.get-stock') }}";
    const getArtikel = "{{ route('monitoring-setting-manufacture.search-product') }}";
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

        // Function to add new product row - FIXED VERSION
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
                        <input type="number" step="0.01" min="0" 
                            name="stock_data[${nextRowIndex}][masuk_psg]" 
                            value="0.00">
                    </td>
                    <td class="editable-cell">
                        <input type="number" step="0.01" min="0" 
                            name="stock_data[${nextRowIndex}][proses_bagus_dz]" 
                            value="0.00"
                            class="calculation-input"
                            data-field="proses_bagus_dz">
                    </td>
                    <td class="editable-cell">
                        <input type="number" step="0.01" min="0" 
                            name="stock_data[${nextRowIndex}][proses_bagus_psg]" 
                            value="0.00">
                    </td>
                    <td class="editable-cell">
                        <input type="number" step="0.01" min="0" 
                            name="stock_data[${nextRowIndex}][proses_sp_dz]" 
                            value="0.00"
                            class="calculation-input"
                            data-field="proses_sp_dz">
                    </td>
                    <td class="editable-cell">
                        <input type="number" step="0.01" min="0" 
                            name="stock_data[${nextRowIndex}][proses_sp_psg]" 
                            value="0.00">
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
                <input type="hidden" name="stock_data[${nextRowIndex}][saldo_awal_psg]" value="0.00">
                <input type="hidden" name="stock_data[${nextRowIndex}][bs_psg]" value="0.00">
                <input type="hidden" name="stock_data[${nextRowIndex}][saldo_akhir_dz]" value="0.00">
                <input type="hidden" name="stock_data[${nextRowIndex}][saldo_akhir_psg]" value="0.00">
                <input type="hidden" name="stock_data[${nextRowIndex}][sisa_bagus_dz]" value="0.00">
                <input type="hidden" name="stock_data[${nextRowIndex}][sisa_bagus_psg]" value="0.00">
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

                        // Hide containers if no rows left
                        if ($('#stockMnfTableBody tr').length === 0) {
                            $('#stockMnfTableBody').html('<tr><td colspan="14" class="wip-qc-loading">Tidak ada data</td></tr>');
                            $('#stockMnfTableContainer').hide();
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

        // Function to load WIP Setting data (existing data from database)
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
                    $('#stockMnfTableBody').html('<tr><td colspan="14" class="wip-qc-loading">Memuat data WIP Setting...</td></tr>');
                }
                , success: function(response) {
                    console.log('Response:', response);

                    if (response.success) {
                        // Store existing data
                        existingStockData = response.data || [];

                        // Show containers
                        $('#stockMnfTableContainer').show();
                        $('#submitBtnContainer').show();
                        $('#stockIllustration').hide();

                        if (existingStockData.length === 0) {
                            $('#stockMnfTableBody').html('<tr><td colspan="14" class="wip-qc-loading">Tidak ada data WIP Setting. Silakan pilih produk untuk menambah data.</td></tr>');
                        } else {
                            displayWipQcData(existingStockData);
                        }
                    } else {
                        Swal.fire({
                            title: 'Error'
                            , text: 'Gagal memuat data WIP Setting: ' + (response.message || '')
                            , icon: 'error'
                            , confirmButtonText: 'OK'
                        });
                    }
                }
                , error: function(xhr) {
                    console.error("AJAX error:", xhr);
                    let errorMessage = 'Unknown error';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        errorMessage = xhr.responseText;
                    }

                    Swal.fire({
                        title: 'Error'
                        , text: 'Error: ' + errorMessage
                        , icon: 'error'
                        , confirmButtonText: 'OK'
                    });
                }
                , complete: function() {
                    $('#getStockBtn').html('<i class="fas fa-sync"></i> Tampilkan Data WIP Setting');
                    $('#getStockBtn').prop('disabled', false);
                }
            });
        }

        // Function to display WIP Setting data in table (existing data)
        function displayWipQcData(data) {
            const tableBody = $('#stockMnfTableBody');
            const hiddenContainer = $('#hiddenInputsContainer');

            tableBody.empty();
            hiddenContainer.empty();

            if (!data || data.length === 0) {
                tableBody.html('<tr><td colspan="14" class="wip-qc-loading">Tidak ada data</td></tr>');
                return;
            }

            let rows = '';
            let hiddenInputs = '';

            data.forEach((item, index) => {
                const artikel = item.product_name || 'N/A';
                const keterangan = item.wip_status;

                // Calculate initial values
                const saldoAwal = parseFloat(item.saldo_awal_dz) || 0;
                const masukDz = parseFloat(item.masuk_dz) || 0;
                const prosesBagusDz = parseFloat(item.proses_bagus_dz) || 0;
                const prosesSpDz = parseFloat(item.proses_sp_dz) || 0;
                const bsDz = parseFloat(item.bs_dz) || 0;

                // Calculate saldo akhir and sisa bagus
                const saldoAkhir = saldoAwal + masukDz - prosesBagusDz - prosesSpDz;
                const sisaBagus = saldoAkhir - bsDz;

                rows += `
                    <tr data-index="${index}" data-product-id="${item.id_product}">
                        <td class="wip-qc-no-column">${index + 1}</td>
                        <td class="wip-qc-artikel-column">${artikel}</td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][saldo_awal_dz]" 
                                value="${saldoAwal}"
                                class="calculation-input"
                                data-field="saldo_awal_dz">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][masuk_dz]" 
                                value="${masukDz}"
                                class="calculation-input"
                                data-field="masuk_dz">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][masuk_psg]" 
                                value="${item.masuk_psg || 0}">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][proses_bagus_dz]" 
                                value="${prosesBagusDz}"
                                class="calculation-input"
                                data-field="proses_bagus_dz">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][proses_bagus_psg]" 
                                value="${item.proses_bagus_psg || 0}">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][proses_sp_dz]" 
                                value="${prosesSpDz}"
                                class="calculation-input"
                                data-field="proses_sp_dz">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][proses_sp_psg]" 
                                value="${item.proses_sp_psg || 0}">
                        </td>
                        <td class="wip-qc-number-column saldo-akhir-display">${formatNumber(saldoAkhir)}</td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${index}][bs_dz]" 
                                value="${bsDz}"
                                class="calculation-input"
                                data-field="bs_dz">
                        </td>
                        <td class="wip-qc-number-column sisa-bagus-display">${formatNumber(sisaBagus)}</td>
                        <td class="editable-cell">
                            <input type="text" 
                                name="stock_data[${index}][keterangan]" 
                                value="${keterangan}">
                        </td>
                        <td class="editable-cell">
                            <button type="button" class="btn btn-sm btn-danger remove-row" title="Hapus baris">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;

                // Hidden inputs untuk data yang tidak diedit
                hiddenInputs += `
                    <input type="hidden" name="stock_data[${index}][id_stock]" value="${item.id_stock || ''}">
                    <input type="hidden" name="stock_data[${index}][id_product]" value="${item.id_product || ''}">
                    <input type="hidden" name="stock_data[${index}][barcode]" value="${item.barcode || ''}">
                    <input type="hidden" name="stock_data[${index}][product_name]" value="${item.product_name || ''}">
                    <input type="hidden" name="stock_data[${index}][saldo_awal_psg]" value="${item.saldo_awal_psg || 0}">
                `;
            });

            tableBody.html(rows);
            hiddenContainer.html(hiddenInputs);

            // Set next row index
            nextRowIndex = data.length;

            // Add event listeners for real-time calculation and remove buttons
            addCalculationListeners();
            addRemoveRowListeners();
        }

        // Add this function to sync keterangan with wip_status
        function addKeteranganListeners() {
            // Event listener untuk keterangan field
            $('input[name*="[keterangan]"]').off('input').on('input', function() {
                const row = $(this).closest('tr');
                const index = row.data('index');
                const keterangan = $(this).val() || '';
                
                // Update wip_status hidden input
                updateOrCreateHiddenInput(`stock_data[${index}][wip_status]`, keterangan);
                
                console.log(`Updated wip_status for row ${index}: ${keterangan}`);
            });
        }

        // Modified addCalculationListeners function
        function addCalculationListeners() {
            $('.calculation-input').off('input').on('input', function() {
                const row = $(this).closest('tr');
                const index = row.data('index');
                calculateRow(row, index);
            });
            
            // Add keterangan listeners
            addKeteranganListeners();
        }

        // Function to calculate row values
        function calculateRow(row, index) {
            const saldoAwal = parseFloat(row.find('input[data-field="saldo_awal_dz"]').val()) || 0;
            const masukDz = parseFloat(row.find('input[data-field="masuk_dz"]').val()) || 0;
            const prosesBagusDz = parseFloat(row.find('input[data-field="proses_bagus_dz"]').val()) || 0;
            const prosesSpDz = parseFloat(row.find('input[data-field="proses_sp_dz"]').val()) || 0;
            const bsDz = parseFloat(row.find('input[data-field="bs_dz"]').val()) || 0;

            // Calculate saldo akhir: saldo awal + masuk - proses bagus - proses SP
            const saldoAkhir = saldoAwal + masukDz - prosesBagusDz - prosesSpDz;

            // Calculate sisa bagus: saldo akhir - BS
            const sisaBagus = saldoAkhir - bsDz;

            // Update display
            row.find('.saldo-akhir-display').text(formatNumber(saldoAkhir));
            row.find('.sisa-bagus-display').text(formatNumber(sisaBagus));

            // Update hidden inputs for calculated values
            updateOrCreateHiddenInput(`stock_data[${index}][saldo_akhir_dz]`, saldoAkhir.toFixed(2));
            updateOrCreateHiddenInput(`stock_data[${index}][sisa_bagus_dz]`, sisaBagus.toFixed(2));
            
            // Update wip_status dari input keterangan
            const keterangan = row.find('input[name*="[keterangan]"]').val() || '';
            updateOrCreateHiddenInput(`stock_data[${index}][wip_status]`, keterangan);

            // Update missing PSG values
            updateOrCreateHiddenInput(`stock_data[${index}][saldo_akhir_psg]`, '0.00');
            updateOrCreateHiddenInput(`stock_data[${index}][sisa_bagus_psg]`, '0.00');
            updateOrCreateHiddenInput(`stock_data[${index}][bs_psg]`, '0.00');

            // Log for debugging
            console.log('Row calculation:', {
                index: index,
                saldoAwal: saldoAwal,
                masukDz: masukDz,
                prosesBagusDz: prosesBagusDz,
                prosesSpDz: prosesSpDz,
                bsDz: bsDz,
                saldoAkhir: saldoAkhir,
                sisaBagus: sisaBagus,
                keterangan: keterangan
            });
        }

        function updateOrCreateHiddenInput(name, value) {
            let input = $(`input[name="${name}"]`);
            if (input.length === 0) {
                // Create new hidden input if doesn't exist
                $('#hiddenInputsContainer').append(`<input type="hidden" name="${name}" value="${value}">`);
                console.log(`Created hidden input: ${name} = ${value}`);
            } else {
                // Update existing hidden input
                input.val(value);
                console.log(`Updated hidden input: ${name} = ${value}`);
            }
        }

        // Format number helper
        function formatNumber(value) {
            if (!value || value === 0) return '0,00';
            return parseFloat(value).toLocaleString('id-ID', {
                minimumFractionDigits: 2
                , maximumFractionDigits: 2
            });
        }

        // Form submission dengan debug logging
        $('#stockOpnameMnfForm').submit(function(e) {
            console.log('Form submitted');
            
            // Log all form data before submission
            const formData = new FormData(this);
            console.log('=== FORM DATA DEBUG ===');
            
            // Group by stock_data index
            const stockDataGroups = {};
            for (let [key, value] of formData.entries()) {
                if (key.startsWith('stock_data[')) {
                    const match = key.match(/stock_data\[(\d+)\]\[([^\]]+)\]/);
                    if (match) {
                        const index = match[1];
                        const field = match[2];
                        
                        if (!stockDataGroups[index]) {
                            stockDataGroups[index] = {};
                        }
                        stockDataGroups[index][field] = value;
                    }
                }
                console.log(`${key}: ${value}`);
            }
            
            console.log('=== GROUPED STOCK DATA ===');
            console.log(stockDataGroups);
            
            // Continue with existing validation...
            const hasData = $('#stockMnfTableBody tr').length > 0 &&
                !$('#stockMnfTableBody tr:first td').attr('colspan');

            if (!hasData) {
                e.preventDefault();
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan muat data WIP Setting atau tambah produk terlebih dahulu.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            // Validation untuk required fields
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

            // Final calculation and sync for all rows before submit
            $('#stockMnfTableBody tr').each(function(index) {
                if (!$(this).find('td').attr('colspan')) {
                    const rowIndex = $(this).data('index');
                    calculateRow($(this), rowIndex);
                    
                    // Sync keterangan to wip_status
                    const keterangan = $(this).find('input[name*="[keterangan]"]').val() || '';
                    updateOrCreateHiddenInput(`stock_data[${rowIndex}][wip_status]`, keterangan);
                }
            });

            // Show loading state
            const submitBtn = $(this).find('button[type="submit"]');
            submitBtn.prop('disabled', true);
            submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');

            return true;
        });

    });
</script>
@endpush