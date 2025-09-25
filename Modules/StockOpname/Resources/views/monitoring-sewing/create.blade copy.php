@extends('layouts.app')
@section('title')WIP Sewing @endsection
@section('subtitle')Tambah WIP Sewing @endsection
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

    /* WIP Sewing Table Styles */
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

    /* Footer styling */
    .wip-qc-table tfoot td {
        background-color: #f8f9fa;
        font-weight: bold;
        font-size: 11px;
        border-top: 2px solid #000;
    }

    .wip-qc-table tfoot .total-label {
        text-align: center;
        background-color: #e9ecef;
    }

    .wip-qc-table tfoot .total-value {
        text-align: right;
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
                    <h4>Form Tambah WIP Sewing</h4>
                    <a href="{{ route('monitoring-sewing-manufacture.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <form id="stockOpnameMnfForm" method="POST" action="{{ route('monitoring-sewing-manufacture.store') }}">
                        @csrf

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
                                    @if($warehouses->count() > 0)
                                    <input type="hidden" name="id_warehouse" value="{{ $warehouses->first()->id_warehouse }}">
                                    @endif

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
                            <button type="button" id="getStockBtn" class="btn btn-info">
                                <i class="fas fa-sync"></i> Tampilkan Data WIP Sewing
                            </button>
                        </div>

                        <div id="stockIllustration" class="row">
                            <div class="text-center px-4">
                                <img class="mw-100 mh-300px" alt="" src="{{ asset('assets/media/illustrations/sketchy-1/5.png') }}" />
                            </div>
                        </div>

                        <!-- Container untuk hidden inputs yang akan diisi via JavaScript -->
                        <div id="hiddenInputsContainer"></div>

                        <!-- WIP Sewing Table Container -->
                        <div id="stockMnfTableContainer" class="wip-qc-container mt-4" style="display: none;">
                            <div class="wip-qc-header">LAPORAN WIP Sewing</div>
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
                                        Perhatian: Untuk pengisian data DZ gunakan koma dengan titik (contoh: 2.5). Untuk data PSG gunakan bilangan bulat (contoh: 6). Konversi: 1 DZ = 12 PSG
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
                                            <td colspan="14" class="wip-qc-loading">Klik "Tampilkan Data WIP Sewing" untuk memuat data</td>
                                        </tr>
                                    </tbody>
                                    <tfoot id="stockMnfTableFooter" style="display: none;">
                                        <tr>
                                            <td colspan="2" class="total-label">TOTAL</td>
                                            <td class="total-value" id="total-saldo-awal">0,00</td>
                                            <td class="total-value" id="total-masuk-dz">0,00</td>
                                            <td class="total-value" id="total-masuk-psg">0</td>
                                            <td class="total-value" id="total-proses-bagus-dz">0,00</td>
                                            <td class="total-value" id="total-proses-bagus-psg">0</td>
                                            <td class="total-value" id="total-proses-sp-dz">0,00</td>
                                            <td class="total-value" id="total-proses-sp-psg">0</td>
                                            <td class="total-value" id="total-saldo-akhir">0,00</td>
                                            <td class="total-value" id="total-bs">0,00</td>
                                            <td class="total-value" id="total-sisa-bagus">0,00</td>
                                            <td class="total-label">-</td>
                                            <td class="total-label">-</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <div class="form-group mt-4 text-center" id="submitBtnContainer" style="display: none;">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Simpan WIP Sewing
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
    const getStock = "{{ route('monitoring-sewing-manufacture.get-stock') }}";
    const getArtikel = "{{ route('monitoring-sewing-manufacture.search-product') }}";
    const DOZEN_TO_PSG = 12; // Konversi 1 DZ = 12 PSG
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
                    title: 'Peringatan',
                    text: 'Silakan pilih gudang terlebih dahulu.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }

            loadWipQcData(warehouseId);
        });

        // Function to load product options from API
        function loadProductOptions(warehouseId) {
            $.ajax({
                url: '/api/v1/products/getSellProducts',
                type: 'GET',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    set_sell: 1,
                    status: 'Active',
                    id_warehouse: warehouseId
                },
                beforeSend: function() {
                    $('#product-select').empty();
                    $('#product-select').append('<option value="">Loading products...</option>');
                    $('#product-select').prop('disabled', true);
                    $('#product-select').trigger('change.select2');
                },
                success: function(response) {
                    if (response.success) {
                        $('#product-select').empty();
                        $('#product-select').append('<option value="">Pilih produk...</option>');

                        if (response.data && response.data.length > 0) {
                            response.data.forEach(function(product) {
                                $('#product-select').append(`<option value="${product.id}">${product.name}</option>`);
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

        // Handle product selection change
        $('#product-select').change(function() {
            const selectedProductId = $(this).val();
            const selectedProductText = $(this).find('option:selected').text();

            if (selectedProductId) {
                addProductRow(selectedProductId, selectedProductText);
                // Reset select to default
                $(this).val('').trigger('change.select2');
            }
        });

        // Function to add new product row - UPDATED VERSION
        function addProductRow(productId, productText) {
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
            const currentRowCount = $('#stockMnfTableBody tr').length;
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

            // Add hidden inputs for the new row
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
        }

        // Function to add remove row functionality
        function addRemoveRowListeners() {
            $('.remove-row').off('click').on('click', function() {
                const row = $(this).closest('tr');
                const index = row.data('index');

                Swal.fire({
                    title: 'Konfirmasi',
                    text: 'Apakah Anda yakin ingin menghapus baris ini?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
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

        // Function to load WIP Sewing data (existing data from database)
        function loadWipQcData(warehouseId) {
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
                    $('#getStockBtn').html('<i class="fas fa-spinner fa-spin"></i> Loading...');
                    $('#getStockBtn').prop('disabled', true);
                    $('#stockMnfTableBody').html('<tr><td colspan="14" class="wip-qc-loading">Memuat data WIP Sewing...</td></tr>');
                },
                success: function(response) {
                    console.log('Response:', response);

                    if (response.success) {
                        // Store existing data
                        existingStockData = response.data || [];

                        // Show containers
                        $('#stockMnfTableContainer').show();
                        $('#stockMnfTableFooter').show();
                        $('#submitBtnContainer').show();
                        $('#stockIllustration').hide();

                        if (existingStockData.length === 0) {
                            $('#stockMnfTableBody').html('<tr><td colspan="14" class="wip-qc-loading">Tidak ada data WIP Sewing. Silakan pilih produk untuk menambah data.</td></tr>');
                        } else {
                            displayWipQcData(existingStockData);
                        }
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: 'Gagal memuat data WIP Sewing: ' + (response.message || ''),
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr) {
                    console.error("AJAX error:", xhr);
                    let errorMessage = 'Unknown error';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        errorMessage = xhr.responseText;
                    }

                    Swal.fire({
                        title: 'Error',
                        text: 'Error: ' + errorMessage,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                },
                complete: function() {
                    $('#getStockBtn').html('<i class="fas fa-sync"></i> Tampilkan Data WIP Sewing');
                    $('#getStockBtn').prop('disabled', false);
                }
            });
        }

        // Function to display WIP Sewing data in table (existing data) - UPDATED VERSION
        function displayWipQcData(data) {
            const tableBody = $('#stockMnfTableBody');
            const hiddenContainer = $('#hiddenInputsContainer');
            
            // Clear existing content
            tableBody.empty();
            hiddenContainer.empty();
            
            // Reset row index
            nextRowIndex = 0;
            
            data.forEach(function(item, index) {
                const rowNumber = index + 1;
                const rowIndex = nextRowIndex++;
                
                // Create table row
                const row = `
                    <tr data-index="${rowIndex}" data-product-id="${item.id_product}">
                        <td class="wip-qc-no-column">${rowNumber}</td>
                        <td class="wip-qc-artikel-column">${item.product_name || item.barcode}</td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${rowIndex}][saldo_awal_dz]" 
                                value="${parseFloat(item.saldo_awal_dz || 0).toFixed(2)}"
                                class="calculation-input"
                                data-field="saldo_awal_dz">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${rowIndex}][masuk_dz]" 
                                value="${parseFloat(item.masuk_dz || 0).toFixed(2)}"
                                class="calculation-input"
                                data-field="masuk_dz">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="1" min="0" 
                                name="stock_data[${rowIndex}][masuk_psg]" 
                                value="${parseInt(item.masuk_psg || 0)}"
                                class="calculation-input psg-input"
                                data-field="masuk_psg">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${rowIndex}][proses_bagus_dz]" 
                                value="${parseFloat(item.proses_bagus_dz || 0).toFixed(2)}"
                                class="calculation-input"
                                data-field="proses_bagus_dz">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="1" min="0" 
                                name="stock_data[${rowIndex}][proses_bagus_psg]" 
                                value="${parseInt(item.proses_bagus_psg || 0)}"
                                class="calculation-input psg-input"
                                data-field="proses_bagus_psg">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${rowIndex}][proses_sp_dz]" 
                                value="${parseFloat(item.proses_sp_dz || 0).toFixed(2)}"
                                class="calculation-input"
                                data-field="proses_sp_dz">
                        </td>
                        <td class="editable-cell">
                            <input type="number" step="1" min="0" 
                                name="stock_data[${rowIndex}][proses_sp_psg]" 
                                value="${parseInt(item.proses_sp_psg || 0)}"
                                class="calculation-input psg-input"
                                data-field="proses_sp_psg">
                        </td>
                        <td class="wip-qc-number-column saldo-akhir-display">${formatNumber(item.saldo_akhir_dz || 0)}</td>
                        <td class="editable-cell">
                            <input type="number" step="0.01" min="0" 
                                name="stock_data[${rowIndex}][bs_dz]" 
                                value="${parseFloat(item.bs_dz || 0).toFixed(2)}"
                                class="calculation-input"
                                data-field="bs_dz">
                        </td>
                        <td class="wip-qc-number-column sisa-bagus-display">${formatNumber(item.sisa_bagus_dz || 0)}</td>
                        <td class="editable-cell">
                            <input type="text" 
                                name="stock_data[${rowIndex}][keterangan]" 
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
                
                // Add hidden inputs for the row
                const hiddenInputs = `
                    <input type="hidden" name="stock_data[${rowIndex}][id_product]" value="${item.id_product}">
                    <input type="hidden" name="stock_data[${rowIndex}][product_name]" value="${item.product_name || ''}">
                    <input type="hidden" name="stock_data[${rowIndex}][barcode]" value="${item.barcode || ''}">
                    <input type="hidden" name="stock_data[${rowIndex}][saldo_awal_psg]" value="${parseInt(item.saldo_awal_psg || 0)}">
                    <input type="hidden" name="stock_data[${rowIndex}][bs_psg]" value="${parseInt(item.bs_psg || 0)}">
                    <input type="hidden" name="stock_data[${rowIndex}][saldo_akhir_dz]" value="${parseFloat(item.saldo_akhir_dz || 0).toFixed(2)}">
                    <input type="hidden" name="stock_data[${rowIndex}][saldo_akhir_psg]" value="${parseInt(item.saldo_akhir_psg || 0)}">
                    <input type="hidden" name="stock_data[${rowIndex}][sisa_bagus_dz]" value="${parseFloat(item.sisa_bagus_dz || 0).toFixed(2)}">
                    <input type="hidden" name="stock_data[${rowIndex}][sisa_bagus_psg]" value="${parseInt(item.sisa_bagus_psg || 0)}">
                    <input type="hidden" name="stock_data[${rowIndex}][wip_status]" value="${item.wip_status || ''}">
                `;
                
                tableBody.append(row);
                hiddenContainer.append(hiddenInputs);
            });
            
            // Add event listeners
            addCalculationListeners();
            addRemoveRowListeners();
            
            // Calculate all rows
            $('#stockMnfTableBody tr').each(function(index) {
                if (!$(this).find('td').attr('colspan')) {
                    const rowIndex = $(this).data('index');
                    calculateRow($(this), rowIndex);
                }
            });
            
            // Update totals
            updateTotals();
        }

        // Function to add calculation listeners
        function addCalculationListeners() {
            $('.calculation-input').off('input change').on('input change', function() {
                const row = $(this).closest('tr');
                const rowIndex = row.data('index');
                calculateRow(row, rowIndex);
                updateTotals();
            });
        }

        // Function to calculate values for a row
        function calculateRow(row, rowIndex) {
            // Get input values
            const saldoAwalDz = parseFloat(row.find('input[data-field="saldo_awal_dz"]').val()) || 0;
            const masukDz = parseFloat(row.find('input[data-field="masuk_dz"]').val()) || 0;
            const masukPsg = parseInt(row.find('input[data-field="masuk_psg"]').val()) || 0;
            const prosesBagusDz = parseFloat(row.find('input[data-field="proses_bagus_dz"]').val()) || 0;
            const prosesBagusPsg = parseInt(row.find('input[data-field="proses_bagus_psg"]').val()) || 0;
            const prosesSpDz = parseFloat(row.find('input[data-field="proses_sp_dz"]').val()) || 0;
            const prosesSpPsg = parseInt(row.find('input[data-field="proses_sp_psg"]').val()) || 0;
            const bsDz = parseFloat(row.find('input[data-field="bs_dz"]').val()) || 0;

            // Convert PSG to DZ for calculations
            const saldoAwalPsg = Math.round(saldoAwalDz * DOZEN_TO_PSG);
            const masukDzFromPsg = masukPsg / DOZEN_TO_PSG;
            const prosesBagusDzFromPsg = prosesBagusPsg / DOZEN_TO_PSG;
            const prosesSpDzFromPsg = prosesSpPsg / DOZEN_TO_PSG;
            const bsPsg = Math.round(bsDz * DOZEN_TO_PSG);

            // Calculate saldo akhir
            const totalMasukDz = masukDz + masukDzFromPsg;
            const totalProsesKeluarDz = prosesBagusDz + prosesBagusDzFromPsg + prosesSpDz + prosesSpDzFromPsg;
            const saldoAkhirDz = saldoAwalDz + totalMasukDz - totalProsesKeluarDz;
            const saldoAkhirPsg = Math.round(saldoAkhirDz * DOZEN_TO_PSG);

            // Calculate sisa bagus
            const sisaBagusDz = saldoAkhirDz - bsDz;
            const sisaBagusPsg = Math.round(sisaBagusDz * DOZEN_TO_PSG);

            // Update display
            row.find('.saldo-akhir-display').text(formatNumber(saldoAkhirDz));
            row.find('.sisa-bagus-display').text(formatNumber(sisaBagusDz));

            // Update hidden inputs
            $(`input[name="stock_data[${rowIndex}][saldo_awal_psg]"]`).val(saldoAwalPsg);
            $(`input[name="stock_data[${rowIndex}][bs_psg]"]`).val(bsPsg);
            $(`input[name="stock_data[${rowIndex}][saldo_akhir_dz]"]`).val(saldoAkhirDz.toFixed(2));
            $(`input[name="stock_data[${rowIndex}][saldo_akhir_psg]"]`).val(saldoAkhirPsg);
            $(`input[name="stock_data[${rowIndex}][sisa_bagus_dz]"]`).val(sisaBagusDz.toFixed(2));
            $(`input[name="stock_data[${rowIndex}][sisa_bagus_psg]"]`).val(sisaBagusPsg);
        }

        // Function to update totals
        function updateTotals() {
            let totalSaldoAwal = 0;
            let totalMasukDz = 0;
            let totalMasukPsg = 0;
            let totalProsesBagusDz = 0;
            let totalProsesBagusPsg = 0;
            let totalProsesSpDz = 0;
            let totalProsesSpPsg = 0;
            let totalSaldoAkhir = 0;
            let totalBs = 0;
            let totalSisaBagus = 0;

            $('#stockMnfTableBody tr').each(function() {
                if (!$(this).find('td').attr('colspan')) {
                    totalSaldoAwal += parseFloat($(this).find('input[data-field="saldo_awal_dz"]').val()) || 0;
                    totalMasukDz += parseFloat($(this).find('input[data-field="masuk_dz"]').val()) || 0;
                    totalMasukPsg += parseInt($(this).find('input[data-field="masuk_psg"]').val()) || 0;
                    totalProsesBagusDz += parseFloat($(this).find('input[data-field="proses_bagus_dz"]').val()) || 0;
                    totalProsesBagusPsg += parseInt($(this).find('input[data-field="proses_bagus_psg"]').val()) || 0;
                    totalProsesSpDz += parseFloat($(this).find('input[data-field="proses_sp_dz"]').val()) || 0;
                    totalProsesSpPsg += parseInt($(this).find('input[data-field="proses_sp_psg"]').val()) || 0;
                    totalBs += parseFloat($(this).find('input[data-field="bs_dz"]').val()) || 0;
                    
                    // Get calculated values from hidden inputs
                    const rowIndex = $(this).data('index');
                    totalSaldoAkhir += parseFloat($(`input[name="stock_data[${rowIndex}][saldo_akhir_dz]"]`).val()) || 0;
                    totalSisaBagus += parseFloat($(`input[name="stock_data[${rowIndex}][sisa_bagus_dz]"]`).val()) || 0;
                }
            });

            // Update footer totals
            $('#total-saldo-awal').text(formatNumber(totalSaldoAwal));
            $('#total-masuk-dz').text(formatNumber(totalMasukDz));
            $('#total-masuk-psg').text(totalMasukPsg);
            $('#total-proses-bagus-dz').text(formatNumber(totalProsesBagusDz));
            $('#total-proses-bagus-psg').text(totalProsesBagusPsg);
            $('#total-proses-sp-dz').text(formatNumber(totalProsesSpDz));
            $('#total-proses-sp-psg').text(totalProsesSpPsg);
            $('#total-saldo-akhir').text(formatNumber(totalSaldoAkhir));
            $('#total-bs').text(formatNumber(totalBs));
            $('#total-sisa-bagus').text(formatNumber(totalSisaBagus));
        }

        // Function to format numbers for display
        function formatNumber(num) {
            return parseFloat(num).toFixed(2).replace(/\.00$/, '');
        }

        // Form submission handler
        $('#stockOpnameMnfForm').submit(function(e) {
            e.preventDefault();
            
            // Validate that there's at least one row
            const rowCount = $('#stockMnfTableBody tr').length;
            if (rowCount === 0 || $('#stockMnfTableBody tr:first td').attr('colspan')) {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan tambahkan minimal satu produk sebelum menyimpan.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Validate required fields
            let hasErrors = false;
            const requiredFields = ['opname_date', 'id_warehouse'];
            
            requiredFields.forEach(function(field) {
                const input = $(`[name="${field}"]`);
                if (!input.val()) {
                    hasErrors = true;
                    input.addClass('is-invalid');
                } else {
                    input.removeClass('is-invalid');
                }
            });

            if (hasErrors) {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan lengkapi semua field yang wajib diisi.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Show confirmation
            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin menyimpan data WIP Sewing ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Menyimpan...',
                        text: 'Sedang menyimpan data WIP Sewing',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Submit form
                    this.submit();
                }
            });
        });

        // Auto-save functionality (optional)
        let autoSaveTimeout;
        $(document).on('input', '.calculation-input', function() {
            clearTimeout(autoSaveTimeout);
            autoSaveTimeout = setTimeout(function() {
                // Auto-save logic here if needed
                console.log('Auto-save triggered');
            }, 2000); // 2 seconds delay
        });

        // Initialize Select2 for product selection
        $('#product-select').select2({
            placeholder: 'Pilih produk...',
            allowClear: true,
            width: '100%'
        });

        // Keyboard shortcuts
        $(document).keydown(function(e) {
            // Ctrl+S to save
            if (e.ctrlKey && e.which === 83) {
                e.preventDefault();
                $('#stockOpnameMnfForm').submit();
            }
            
            // Escape to cancel/go back
            if (e.which === 27) {
                window.location.href = "{{ route('monitoring-sewing-manufacture.index') }}";
            }
        });

        // Handle input validation
        $(document).on('input', 'input[type="number"]', function() {
            const value = parseFloat($(this).val());
            const min = parseFloat($(this).attr('min'));
            const max = parseFloat($(this).attr('max'));

            if (value < min && min !== undefined) {
                $(this).val(min);
            }
            if (value > max && max !== undefined) {
                $(this).val(max);
            }
        });

        // Handle decimal places for PSG inputs
        $(document).on('input', '.psg-input', function() {
            const value = $(this).val();
            // Remove any decimal places for PSG inputs
            if (value.includes('.')) {
                $(this).val(Math.floor(parseFloat(value)));
            }
        });

        // Focus management for better UX
        $(document).on('keydown', '.calculation-input', function(e) {
            if (e.which === 13) { // Enter key
                e.preventDefault();
                const inputs = $('.calculation-input:visible');
                const currentIndex = inputs.index(this);
                const nextIndex = currentIndex + 1;
                
                if (nextIndex < inputs.length) {
                    inputs.eq(nextIndex).focus().select();
                }
            }
        });

        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
</script>

<!-- Additional script for form validation -->
<script>
    // Client-side validation before form submission
    function validateForm() {
        const errors = [];
        
        // Check if warehouse is selected
        if (!$('#id_warehouse').val()) {
            errors.push('Silakan pilih gudang');
        }
        
        // Check if date is selected
        if (!$('#opname_date').val()) {
            errors.push('Silakan pilih tanggal stock opname');
        }
        
        // Check if there are any product rows
        const productRows = $('#stockMnfTableBody tr').length;
        if (productRows === 0 || $('#stockMnfTableBody tr:first td').attr('colspan')) {
            errors.push('Silakan tambahkan minimal satu produk');
        }
        
        // Validate each row
        $('#stockMnfTableBody tr').each(function(index) {
            if (!$(this).find('td').attr('colspan')) {
                const rowNumber = index + 1;
                
                // Check for negative saldo akhir
                const rowIndex = $(this).data('index');
                const saldoAkhir = parseFloat($(`input[name="stock_data[${rowIndex}][saldo_akhir_dz]"]`).val()) || 0;
                
                if (saldoAkhir < 0) {
                    errors.push(`Baris ${rowNumber}: Saldo akhir tidak boleh negatif`);
                }
                
                // Check for negative sisa bagus
                const sisaBagus = parseFloat($(`input[name="stock_data[${rowIndex}][sisa_bagus_dz]"]`).val()) || 0;
                
                if (sisaBagus < 0) {
                    errors.push(`Baris ${rowNumber}: Sisa bagus tidak boleh negatif`);
                }
            }
        });
        
        if (errors.length > 0) {
            Swal.fire({
                title: 'Validasi Error',
                html: errors.join('<br>'),
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return false;
        }
        
        return true;
    }

    // Print functionality
    function printWipQc() {
        const printContent = $('#stockMnfTableContainer').html();
        const printWindow = window.open('', '', 'height=600,width=800');
        
        printWindow.document.write(`
            <html>
                <head>
                    <title>WIP Sewing Report</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        table { border-collapse: collapse; width: 100%; font-size: 10px; }
                        th, td { border: 1px solid #000; padding: 4px; text-align: center; }
                        th { background-color: #f0f0f0; font-weight: bold; }
                        .wip-qc-header { text-align: center; font-weight: bold; font-size: 16px; margin-bottom: 10px; }
                        .wip-qc-date { margin-bottom: 20px; }
                        .total-label { background-color: #e9ecef; }
                        .total-value { background-color: #f8f9fa; }
                        @media print {
                            body { margin: 0; }
                            .no-print { display: none; }
                        }
                    </style>
                </head>
                <body>
                    ${printContent}
                </body>
            </html>
        `);
        
        printWindow.document.close();
        printWindow.print();
    }

    // Export to Excel functionality
    function exportToExcel() {
        const table = $('#stockMnfTable')[0];
        const wb = XLSX.utils.table_to_book(table, {sheet: "WIP Sewing"});
        const filename = `WIP_QC_${$('#opname_date').val()}.xlsx`;
        XLSX.writeFile(wb, filename);
    }
</script>