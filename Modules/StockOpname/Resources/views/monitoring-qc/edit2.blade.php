@extends('layouts.app')
@section('title')WIP QC @endsection
@section('subtitle')Edit WIP QC @endsection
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

    /* WIP QC Table Styles */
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
        width: 120px;
    }

    .wip-qc-value-column {
        width: 80px;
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

    .wip-qc-table select {
        width: 100%;
        border: 1px solid #ddd;
        padding: 2px 4px;
        font-size: 11px;
        background-color: white;
    }

    .wip-qc-table select:focus {
        border-color: #007bff;
        outline: none;
    }

    .editable-cell {
        padding: 2px !important;
    }

    .btn-remove-row {
        background-color: #dc3545;
        color: white;
        border: none;
        padding: 2px 6px;
        font-size: 10px;
        border-radius: 3px;
        cursor: pointer;
    }

    .btn-remove-row:hover {
        background-color: #c82333;
    }

    .action-buttons {
        margin-bottom: 20px;
    }

    .action-buttons .btn {
        margin-right: 10px;
        margin-bottom: 5px;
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
                    <h4>Form Edit WIP QC</h4>
                    <div>
                        <span class="badge badge-info me-2">{{ $monitoringQc->no_monitoring }}</span>
                        <a href="{{ route('monitoring-qc-manufacture.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form id="stockOpnameMnfForm" method="POST" action="{{ route('monitoring-qc-manufacture.update', $monitoringQc->id_opname) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_warehouse">Gudang <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg form-select-solid select2-hidden-accessible @error('id_warehouse') is-invalid @enderror" 
                                            data-control="select2" id="id_warehouse" name="id_warehouse" 
                                            data-placeholder="Pilih Gudang" data-allow-clear="false" tabindex="-1" aria-hidden="true">
                                        @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id_warehouse }}" selected>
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
                                    <input type="date" id="opname_date" name="opname_date" class="form-control @error('opname_date') is-invalid @enderror" value="{{ old('opname_date', $monitoringQc->tanggal_monitoring) }}" required>
                                    @error('opname_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="action-buttons mt-3">
                            <button type="button" id="getStockBtn" class="btn btn-info">
                                <i class="fas fa-sync"></i> Load Data dari Stock
                            </button>
                            <button type="button" id="addRowBtn" class="btn btn-success">
                                <i class="fas fa-plus"></i> Tambah Baris
                            </button>
                            <button type="button" id="clearTableBtn" class="btn btn-warning">
                                <i class="fas fa-trash"></i> Clear Table
                            </button>
                        </div>

                        <div id="stockIllustration" class="row" style="display: none;">
                            <div class="text-center px-4">
                                <img class="mw-100 mh-300px" alt="" src="{{ asset('assets/media/illustrations/sketchy-1/5.png') }}" />
                            </div>
                        </div>

                        <!-- Container untuk hidden inputs yang akan diisi via JavaScript -->
                        <div id="hiddenInputsContainer"></div>

                        <!-- WIP QC Table Container -->
                        <div id="stockMnfTableContainer" class="wip-qc-container mt-4">
                            <div class="wip-qc-header">LAPORAN WIP QC</div>
                            <div class="wip-qc-date">
                                <span id="reportDate">HARI/TANGGAL : <span id="currentDate"></span></span>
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
                                            <th rowspan="2" class="wip-qc-value-column">ACTION</th>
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
                                        <!-- Rows akan diisi oleh JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="form-group mt-4 text-center" id="submitBtnContainer">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Update WIP QC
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
    const getStock = "{{ route('monitoring-qc-manufacture.get-stock') }}";
    const getArtikel = "{{ route('monitoring-qc-manufacture.search-product') }}";
    const monitoringQcData = @json($monitoringQc->details);
    const productsData = @json($products);
    let rowIndex = 0;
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

        // Load existing data on page load
        loadExistingData();

        // Initialize on page load since warehouse is already selected
        const warehouseId = {{ $monitoringQc->id_warehouse }};
        if (warehouseId) {
            $('#getStockBtn').prop('disabled', false);
        }

        // Handle get stock button click
        $('#getStockBtn').click(function() {
            const warehouseId = {{ $monitoringQc->id_warehouse }};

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

        // Handle add row button click
        $('#addRowBtn').click(function() {
            addNewRow();
        });

        // Handle clear table button click
        $('#clearTableBtn').click(function() {
            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin menghapus semua data?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    clearAllRows();
                }
            });
        });

        // Function to load existing data
        function loadExistingData() {
            if (monitoringQcData && monitoringQcData.length > 0) {
                displayExistingData(monitoringQcData);
            } else {
                addNewRow(); // Add one empty row if no existing data
            }
        }

        // Function to display existing data
        function displayExistingData(data) {
            const tableBody = $('#stockMnfTableBody');
            tableBody.empty();
            rowIndex = 0;

            data.forEach((item, index) => {
                addRowWithData(item);
            });

            // Attach event listeners
            attachEventListeners();
        }

        // Function to load WIP QC data from stock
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
                },
                success: function(response) {
                    console.log('Response:', response);

                    if (response.success) {
                        if (!response.data || response.data.length === 0) {
                            Swal.fire({
                                title: 'Info',
                                text: 'Tidak ada data WIP QC dari stock',
                                icon: 'info',
                                confirmButtonText: 'OK'
                            });
                        } else {
                            // Clear existing rows and add new ones from stock
                            clearAllRows();
                            response.data.forEach((item, index) => {
                                addRowWithStockData(item);
                            });
                            attachEventListeners();
                        }
                    } else {
                        Swal.fire({
                            title: 'Error',
                            text: 'Gagal memuat data WIP QC: ' + (response.message || ''),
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
                        text: 'Gagal memuat data WIP QC: ' + errorMessage,
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                },
                complete: function() {
                    $('#getStockBtn').html('<i class="fas fa-sync"></i> Load Data dari Stock');
                    $('#getStockBtn').prop('disabled', false);
                }
            });
        }

        // Function to add new empty row
        function addNewRow() {
            const tableBody = $('#stockMnfTableBody');
            const newRow = createRowHtml();
            tableBody.append(newRow);
            rowIndex++;
            attachEventListeners();
        }

        // Function to add row with existing data
        function addRowWithData(data) {
            const tableBody = $('#stockMnfTableBody');
            const newRow = createRowHtml(data);
            tableBody.append(newRow);
            rowIndex++;
        }

        // Function to add row with stock data
        function addRowWithStockData(data) {
            const tableBody = $('#stockMnfTableBody');
            const stockData = {
                id_product: data.id_product,
                product_name: data.product_name,
                saldo_awal: data.saldo_awal || 0,
                masuk_dz: 0,
                masuk_psg: 0,
                proses_bagus_dz: 0,
                proses_bagus_psg: 0,
                proses_sp_dz: 0,
                proses_sp_psg: 0,
                saldo_akhir: data.saldo_awal || 0,
                bs: 0,
                sisa_bagus: data.saldo_awal || 0,
                keterangan: ''
            };
            const newRow = createRowHtml(stockData);
            tableBody.append(newRow);
            rowIndex++;
        }

        // Function to create row HTML
        function createRowHtml(data = null) {
            const currentIndex = rowIndex;
            const rowData = data || {
                id_product: '',
                product_name: '',
                saldo_awal: 0,
                masuk_dz: 0,
                masuk_psg: 0,
                proses_bagus_dz: 0,
                proses_bagus_psg: 0,
                proses_sp_dz: 0,
                proses_sp_psg: 0,
                saldo_akhir: 0,
                bs: 0,
                sisa_bagus: 0,
                keterangan: ''
            };

            return `
                <tr data-row-index="${currentIndex}">
                    <td class="wip-qc-no-column">${currentIndex + 1}</td>
                    <td class="wip-qc-artikel-column editable-cell">
                        <select class="form-control product-select" name="items[${currentIndex}][id_product]" data-row="${currentIndex}">
                            <option value="">Pilih Produk</option>
                            ${productsData.map(product => 
                                `<option value="${product.id_product}" ${rowData.id_product == product.id_product ? 'selected' : ''}>${product.name}</option>`
                            ).join('')}
                        </select>
                    </td>
                    <td class="wip-qc-number-column editable-cell">
                        <input type="number" class="form-control number-input" name="items[${currentIndex}][saldo_awal]" 
                               value="${rowData.saldo_awal}" step="0.01" min="0">
                    </td>
                    <td class="wip-qc-number-column editable-cell">
                        <input type="number" class="form-control number-input masuk-dz" name="items[${currentIndex}][masuk_dz]" 
                               value="${rowData.masuk_dz}" step="0.01" min="0" data-row="${currentIndex}">
                    </td>
                    <td class="wip-qc-number-column editable-cell">
                        <input type="number" class="form-control number-input masuk-psg" name="items[${currentIndex}][masuk_psg]" 
                               value="${rowData.masuk_psg}" step="0.01" min="0" data-row="${currentIndex}">
                    </td>
                    <td class="wip-qc-number-column editable-cell">
                        <input type="number" class="form-control number-input proses-bagus-dz" name="items[${currentIndex}][proses_bagus_dz]" 
                               value="${rowData.proses_bagus_dz}" step="0.01" min="0" data-row="${currentIndex}">
                    </td>
                    <td class="wip-qc-number-column editable-cell">
                        <input type="number" class="form-control number-input proses-bagus-psg" name="items[${currentIndex}][proses_bagus_psg]" 
                               value="${rowData.proses_bagus_psg}" step="0.01" min="0" data-row="${currentIndex}">
                    </td>
                    <td class="wip-qc-number-column editable-cell">
                        <input type="number" class="form-control number-input proses-sp-dz" name="items[${currentIndex}][proses_sp_dz]" 
                               value="${rowData.proses_sp_dz}" step="0.01" min="0" data-row="${currentIndex}">
                    </td>
                    <td class="wip-qc-number-column editable-cell">
                        <input type="number" class="form-control number-input proses-sp-psg" name="items[${currentIndex}][proses_sp_psg]" 
                               value="${rowData.proses_sp_psg}" step="0.01" min="0" data-row="${currentIndex}">
                    </td>
                    <td class="wip-qc-number-column editable-cell">
                        <input type="number" class="form-control number-input saldo-akhir" name="items[${currentIndex}][saldo_akhir]" 
                               value="${rowData.saldo_akhir}" step="0.01" min="0" readonly>
                    </td>
                    <td class="wip-qc-number-column editable-cell">
                        <input type="number" class="form-control number-input bs" name="items[${currentIndex}][bs]" 
                               value="${rowData.bs}" step="0.01" min="0" data-row="${currentIndex}">
                    </td>
                    <td class="wip-qc-number-column editable-cell">
                        <input type="number" class="form-control number-input sisa-bagus" name="items[${currentIndex}][sisa_bagus]" 
                               value="${rowData.sisa_bagus}" step="0.01" min="0" readonly>
                    </td>
                    <td class="wip-qc-artikel-column editable-cell">
                        <input type="text" class="form-control" name="items[${currentIndex}][keterangan]" 
                               value="${rowData.keterangan}" maxlength="255">
                    </td>
                    <td class="wip-qc-value-column">
                        <button type="button" class="btn-remove-row" onclick="removeRow(${currentIndex})">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        }

        // Function to attach event listeners
        function attachEventListeners() {
            // Remove existing event listeners to prevent duplicates
            $('.number-input').off('input change');
            $('.product-select').off('change');

            // Add event listeners for calculation
            $('.number-input').on('input change', function() {
                const row = $(this).closest('tr');
                calculateRow(row);
            });

            // Add event listener for product selection
            $('.product-select').on('change', function() {
                const row = $(this).closest('tr');
                const productId = $(this).val();
                
                if (productId) {
                    // Find product data and update saldo awal if needed
                    const product = productsData.find(p => p.id_product == productId);
                    if (product) {
                        // You can add logic here to update saldo awal based on product selection
                        calculateRow(row);
                    }
                }
            });
        }

        // Function to calculate row values
        function calculateRow(row) {
            const rowIndex = row.data('row-index');
            
            // Get all input values
            const saldoAwal = parseFloat(row.find('input[name*="[saldo_awal]"]').val()) || 0;
            const masukDz = parseFloat(row.find('input[name*="[masuk_dz]"]').val()) || 0;
            const masukPsg = parseFloat(row.find('input[name*="[masuk_psg]"]').val()) || 0;
            const prosesBagusDz = parseFloat(row.find('input[name*="[proses_bagus_dz]"]').val()) || 0;
            const prosesBagusPsg = parseFloat(row.find('input[name*="[proses_bagus_psg]"]').val()) || 0;
            const prosesSpDz = parseFloat(row.find('input[name*="[proses_sp_dz]"]').val()) || 0;
            const prosesSpPsg = parseFloat(row.find('input[name*="[proses_sp_psg]"]').val()) || 0;
            const bs = parseFloat(row.find('input[name*="[bs]"]').val()) || 0;

            // Calculate saldo akhir
            // Saldo Akhir = Saldo Awal + Masuk - Proses Bagus - Proses SP - BS
            const totalMasuk = masukDz + masukPsg;
            const totalProsesBagus = prosesBagusDz + prosesBagusPsg;
            const totalProsesSp = prosesSpDz + prosesSpPsg;
            const saldoAkhir = saldoAwal + totalMasuk - totalProsesBagus - totalProsesSp - bs;

            // Calculate sisa bagus
            // Sisa Bagus = Saldo Akhir (jika positif, 0 jika negatif)
            const sisaBagus = Math.max(0, saldoAkhir);

            // Update calculated fields
            row.find('input[name*="[saldo_akhir]"]').val(saldoAkhir.toFixed(2));
            row.find('input[name*="[sisa_bagus]"]').val(sisaBagus.toFixed(2));
        }

        // Function to remove row
        window.removeRow = function(rowIndex) {
            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin menghapus baris ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $(`tr[data-row-index="${rowIndex}"]`).remove();
                    reorderRows();
                }
            });
        };

        // Function to clear all rows
        function clearAllRows() {
            $('#stockMnfTableBody').empty();
            rowIndex = 0;
            addNewRow(); // Add one empty row
        }

        // Function to reorder rows after deletion
        function reorderRows() {
            $('#stockMnfTableBody tr').each(function(index) {
                $(this).find('td:first').text(index + 1);
                $(this).attr('data-row-index', index);
                
                // Update all input names
                $(this).find('input, select').each(function() {
                    const name = $(this).attr('name');
                    if (name) {
                        const newName = name.replace(/\[\d+\]/, `[${index}]`);
                        $(this).attr('name', newName);
                    }
                    
                    const dataRow = $(this).attr('data-row');
                    if (dataRow !== undefined) {
                        $(this).attr('data-row', index);
                    }
                });
                
                // Update remove button onclick
                $(this).find('.btn-remove-row').attr('onclick', `removeRow(${index})`);
            });
            
            // Update rowIndex to the next available index
            rowIndex = $('#stockMnfTableBody tr').length;
        }

        // Form submission handler
        $('#stockOpnameMnfForm').on('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const tableRows = $('#stockMnfTableBody tr');
            
            if (tableRows.length === 0) {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Tidak ada data untuk disimpan.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Validate that at least one row has a product selected
            let hasValidData = false;
            tableRows.each(function() {
                const productId = $(this).find('select[name*="[id_product]"]').val();
                if (productId) {
                    hasValidData = true;
                    return false; // break the loop
                }
            });

            if (!hasValidData) {
                Swal.fire({
                    title: 'Peringatan',
                    text: 'Minimal harus ada satu produk yang dipilih.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Show confirmation dialog
            Swal.fire({
                title: 'Konfirmasi',
                text: 'Apakah Anda yakin ingin menyimpan data WIP QC?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal',
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-primary',
                    cancelButton: 'btn btn-secondary'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form
                    $.ajax({
                        url: $(this).attr('action'),
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        beforeSend: function() {
                            $('#submitBtnContainer button').html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
                            $('#submitBtnContainer button').prop('disabled', true);
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    text: response.message || 'Data WIP QC berhasil diupdate.',
                                    icon: 'success',
                                    confirmButtonText: 'OK'
                                }).then(() => {
                                    window.location.href = "{{ route('monitoring-qc-manufacture.index') }}";
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error',
                                    text: response.message || 'Terjadi kesalahan saat menyimpan data.',
                                    icon: 'error',
                                    confirmButtonText: 'OK'
                                });
                            }
                        },
                        error: function(xhr) {
                            let errorMessage = 'Terjadi kesalahan saat menyimpan data.';
                            
                            if (xhr.responseJSON) {
                                if (xhr.responseJSON.errors) {
                                    const errors = xhr.responseJSON.errors;
                                    errorMessage = Object.values(errors).flat().join('<br>');
                                } else if (xhr.responseJSON.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }
                            }
                            
                            Swal.fire({
                                title: 'Error',
                                html: errorMessage,
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        },
                        complete: function() {
                            $('#submitBtnContainer button').html('<i class="fas fa-save"></i> Update WIP QC');
                            $('#submitBtnContainer button').prop('disabled', false);
                        }
                    });
                }
            });
        });

        // Initialize tooltips (if using Bootstrap tooltips)
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
</script>

@endpush