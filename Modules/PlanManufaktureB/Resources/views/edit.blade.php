@extends('layouts.app')
@section('title')Edit Perencanaan Produksi @endsection
@section('subtitle')Edit Perencanaan Produksi @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Perencanaan Produksi @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
<style>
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

    .badge-danger {
        background-color: #dc3545;
        color: white;
    }

    .badge-primary {
        background-color: #007bff;
        color: white;
    }

    .plan-extension-badge {
        background-color: #8950FC;
        color: white;
        padding: 0.5em 0.8em;
        margin-left: 0.5rem;
    }

    .related-plan-info {
        background-color: #E1F0FF;
        border-left: 4px solid #3699FF;
        padding: 1rem;
        margin-bottom: 1rem;
    }

    .qty-per-spk {
        display: block;
        font-size: 0.9em;
        margin-top: 2px;
    }

    #spk-preview-container {
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
    }

    #spk-preview-container .border {
        background-color: #f8f9fc;
    }

    .text-primary {
        color: #5a5c69 !important;
    }

    .detail-row input[type="number"] {
        text-align: center;
    }

    .detail-row .form-control {
        font-size: 0.875rem;
    }

    .status-badge {
        font-size: 0.875rem;
        padding: 0.5rem 1rem;
    }

    .readonly-field {
        background-color: #f8f9fa;
        opacity: 0.8;
    }

    /* Loading styles */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.8);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .loading-spinner {
        text-align: center;
    }

    .loading-spinner .spinner-border {
        width: 3rem;
        height: 3rem;
    }

    /* Product info display */
    .product-info-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .product-info-card h4 {
        margin-bottom: 15px;
        font-weight: 600;
    }

    .product-info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .product-info-item {
        background: rgba(255, 255, 255, 0.1);
        padding: 12px;
        border-radius: 8px;
        backdrop-filter: blur(10px);
    }

    .product-info-item label {
        display: block;
        font-size: 0.85rem;
        opacity: 0.9;
        margin-bottom: 5px;
    }

    .product-info-item span {
        font-size: 1rem;
        font-weight: 500;
    }

    /* BOM and Process info */
    .bom-process-container {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .info-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        border: 1px solid #e3e6f0;
    }

    .info-card h5 {
        color: #5a5c69;
        margin-bottom: 15px;
        font-weight: 600;
        border-bottom: 2px solid #3699FF;
        padding-bottom: 8px;
    }

    .material-list {
        max-height: 200px;
        overflow-y: auto;
    }

    .material-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid #f1f3f4;
    }

    .material-item:last-child {
        border-bottom: none;
    }

    .process-step {
        background: #f8f9fc;
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 10px;
        border-left: 4px solid #3699FF;
    }

    .process-step h6 {
        margin: 0 0 5px 0;
        color: #5a5c69;
    }

    .process-step p {
        margin: 0;
        font-size: 0.9rem;
        color: #6c757d;
    }

    .specifications-container {
        background: #fff5f5;
        border: 1px solid #feb2b2;
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .specifications-container h5 {
        color: #c53030;
        margin-bottom: 10px;
    }

    .spec-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 5px;
        font-size: 0.9rem;
    }

    @media (max-width: 768px) {
        .bom-process-container {
            grid-template-columns: 1fr;
        }
        
        .product-info-grid {
            grid-template-columns: 1fr;
        }

        #table_detail {
            font-size: 0.8rem;
        }

        #table_detail th,
        #table_detail td {
            padding: 0.5rem 0.25rem;
        }

        .detail-row input {
            font-size: 0.75rem;
            padding: 0.25rem;
        }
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
            
            <!-- Loading Overlay -->
            <div id="loading-overlay" class="loading-overlay" style="display: none;">
                <div class="loading-spinner">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <div class="mt-3">
                        <h5>Memuat data produk...</h5>
                        <p class="text-muted">Mohon tunggu sebentar</p>
                    </div>
                </div>
            </div>
            
            <form id="plan-form" action="{{ route('planmanufaktureB.update', $plan->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-12">
                        <div class="position-relative">
                            <div class="card mb-0 border-0 shadow-lg">
                                <div class="card-header">
                                    <h3 class="card-title">Edit Perencanaan Produksi</h3>
                                    <div class="card-toolbar">
                                        @php
                                            $statusClass = match($plan->status) {
                                                'processing' => 'badge-primary',
                                                'completed' => 'badge-success',
                                                'cancelled' => 'badge-danger',
                                                'production_pending' => 'badge-warning',
                                                'production_approved' => 'badge-info',
                                                'rejected' => 'badge-danger',
                                                'revisi' => 'badge-warning',
                                                default => 'badge-secondary'
                                            };
                                        @endphp
                                        <span class="badge status-badge {{ $statusClass }}">{{ ucfirst($plan->status) }}</span>
                                        @if($plan->is_extension)
                                            <span class="plan-extension-badge">Extension</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="card-body">
                                    @if($plan->is_extension && $plan->original_code)
                                        <div class="related-plan-info">
                                            <h4 class="mb-3">Info SPK Yang Dilanjutkan</h4>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>No SPK Asli:</strong> {{ $plan->original_code }}</p>
                                                    <p><strong>Tipe Extension:</strong> <span class="badge badge-info">Lanjutan</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Purchase Header -->
                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label for="code">No SPK <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control readonly-field" name="code" id="code" 
                                                       value="{{ $plan->code }}" required readonly>
                                            </div>
                                        </div>

                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label for="date">Tanggal <span class="text-danger">*</span></label>
                                                <input class="form-control form-control-solid" placeholder="Pick date rage" 
                                                       id="date_plan" value="{{ $plan->date }}" />
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label for="type">Tipe <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-solid" data-control="select2" name="type" id="type" required>
                                                    <option value="">Pilih Tipe</option>
                                                    <option value="Online" {{ $plan->type == 'Online' ? 'selected' : '' }}>Online</option>
                                                    <option value="Offline" {{ $plan->type == 'Offline' ? 'selected' : '' }}>Offline</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label for="warehouse">Gudang Online</label>
                                                <select class="form-select form-select-solid" data-control="select2" name="warehouse" id="warehouse" required>
                                                    <option value="">Pilih Gudang Online</option>
                                                    <option value="Fatiya" {{ $plan->warehouse == 'Fatiya' ? 'selected' : '' }}>Fatiya</option>
                                                    <option value="Salma" {{ $plan->warehouse == 'Salma' ? 'selected' : '' }}>Salma</option>
                                                    <option value="Hawra" {{ $plan->warehouse == 'Hawra' ? 'selected' : '' }}>Hawra</option>
                                                    <option value="Iloyya" {{ $plan->warehouse == 'Iloyya' ? 'selected' : '' }}>Iloyya</option>
                                                    <option value="Ame" {{ $plan->warehouse == 'Ame' ? 'selected' : '' }}>Ame</option>
                                                </select>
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
                                <div class="mb-10">
                                    <label for="" class="form-label">Artikel</label>
                                    <div class="input-group flex-nowrap">
                                        <span class="input-group-text">
                                            <i class="bi bi-bookmarks-fill fs-4"></i>
                                        </span>
                                        <div class="flex-grow-1">
                                            <select class="form-select rounded-start-0" data-control="select2" name="product_id" id="product_id" data-placeholder="Pilih Artikel">
                                                <option value="">Pilih Artikel</option>
                                                @foreach($product as $item)
                                                <option value="{{ $item->id }}" {{ $plan->product_id == $item->id ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Product Information Display -->
                                <div id="product-info-display" style="display: none;">
                                    <div class="product-info-card">
                                        <h4><i class="bi bi-info-circle me-2"></i>Informasi Produk</h4>
                                        <div class="product-info-grid">
                                            <div class="product-info-item">
                                                <label>Nama Produk</label>
                                                <span id="product-name">-</span>
                                            </div>
                                            <div class="product-info-item">
                                                <label>Kode Produk</label>
                                                <span id="product-code">-</span>
                                            </div>
                                            <div class="product-info-item">
                                                <label>Kategori</label>
                                                <span id="product-category">-</span>
                                            </div>
                                            <div class="product-info-item">
                                                <label>Status</label>
                                                <span id="product-status">-</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Specifications Display -->
                                    <div id="specifications-display" class="specifications-container" style="display: none;">
                                        <h5><i class="bi bi-gear-fill me-2"></i>Spesifikasi Produk</h5>
                                        <div id="specifications-content">
                                            <!-- Specifications will be loaded here -->
                                        </div>
                                    </div>

                                    <!-- BOM and Process Information -->
                                    <div class="bom-process-container">
                                        <div class="info-card">
                                            <h5><i class="bi bi-list-ul me-2"></i>Bill of Material (BOM)</h5>
                                            <div id="bom-materials" class="material-list">
                                                <!-- BOM materials will be loaded here -->
                                            </div>
                                        </div>

                                        <div class="info-card">
                                            <h5><i class="bi bi-gear-wide-connected me-2"></i>Proses Produksi</h5>
                                            <div id="process-steps">
                                                <!-- Process steps will be loaded here -->
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                    <div class="flex-row-fluid">
                                        <div class="form-group">
                                            <label for="" class="form-label">Mesin</label>
                                            <select class="form-select form-select-lg form-select-solid" data-control="select2" name="mc_id" id="mc_id" data-placeholder="Pilih Mesin" data-allow-clear="true" multiple="">
                                                @foreach($mesin as $item)
                                                <option value="{{ $item->id }}" 
                                                    {{ in_array($item->id, explode(',', $plan->mc_id ?? '')) ? 'selected' : '' }}>
                                                    {{ $item->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" class="form-control" name="type_mc" id="type_mc" 
                                                   value="{{ $plan->type_mc }}" required readonly>
                                        </div>
                                    </div>
                                </div>

                                @include('partials.detail-plan')

                                <div class="form-group mb-4">
                                    <label for="note">Catatan (Jika diperlukan)</label>
                                    <textarea name="note" id="note" rows="5" class="form-control">{{ $plan->note }}</textarea>
                                </div>

                                <!-- Status Information -->
                                @if($plan->status !== 'draft')
                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">
                                            <i class="bi bi-info-circle-fill me-2"></i>
                                            <strong>Status Saat Ini:</strong> {{ ucfirst($plan->status) }}
                                            <br>
                                            @if($plan->status === 'production_pending')
                                                Perencanaan sedang menunggu persetujuan Direktur Produksi
                                            @elseif($plan->status === 'production_approved')
                                                Perencanaan telah disetujui dan siap untuk produksi
                                            @elseif($plan->status === 'processing')
                                                Perencanaan sedang dalam proses produksi
                                            @elseif($plan->status === 'completed')
                                                Perencanaan telah selesai
                                            @elseif($plan->status === 'rejected')
                                                Perencanaan ditolak. Silakan periksa kembali data yang diinput.
                                            @elseif($plan->status === 'revisi')
                                                Perencanaan perlu direvisi. Silakan perbaiki sesuai catatan.
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <div class="alert alert-warning">
                                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                            <strong>Perhatian:</strong> Perubahan pada perencanaan ini akan mempengaruhi proses produksi yang sedang berjalan.
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        Update Perencanaan <i class="bi bi-check"></i>
                                    </button>
                                    <a href="{{ route('planmanufaktureB.index') }}" class="btn btn-secondary">
                                        Kembali <i class="bi bi-arrow-left"></i>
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
<script>
    const generateSPK = "{{ route('admin.planmanufaktureB.generateFaktur') }}";
    const getDetails = "{{ route('admin.plan.get-product-details') }}";
    const getBomDetail = "{{ route('admin.plan.get-bom-details') }}";
    const getProcess = "{{ route('admin.plan.get-process') }}";
    const getMaterial = "{{ route('admin.plan.get-bom-material') }}";
    const getSpecifications = "{{ route('admin.plan.specifications') }}";

    // Data existing plan untuk mode edit
    const existingPlan = @json($plan);
    const existingDetails = @json($plan->details ?? []);
    const isEditMode = true;

    document.addEventListener('DOMContentLoaded', function() {
        // Show loading overlay
        showLoadingOverlay();
        
        // Initialize form first
        initializeForm();
        
        // Load all initial data
        loadInitialData();
    });

    function showLoadingOverlay() {
        $('#loading-overlay').show();
    }

    function hideLoadingOverlay() {
        $('#loading-overlay').hide();
    }

    function loadInitialData() {
        if (existingPlan.product_id) {
            // Load all data sequentially
            Promise.all([
                loadProductDetailsInitial(existingPlan.product_id),
                loadBomDetailsInitial(existingPlan.product_id),
                loadProcessDetailsInitial(existingPlan.product_id),
                loadMaterialDetailsInitial(existingPlan.product_id),
                loadSpecificationsInitial(existingPlan.product_id)
            ]).then(() => {
                // All data loaded, populate form
                populateExistingData();
                setFieldsReadonly();
                hideLoadingOverlay();
            }).catch(error => {
                console.error('Error loading initial data:', error);
                hideLoadingOverlay();
                toastr.error('Gagal memuat data produk');
            });
        } else {
            hideLoadingOverlay();
        }
    }

    function loadProductDetailsInitial(productId) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: getDetails,
                method: 'POST',
                data: {
                    product_id: productId,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        displayProductInfo(response.data);
                        resolve(response.data);
                    } else {
                        reject(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    reject(error);
                }
            });
        });
    }

    function loadBomDetailsInitial(productId) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: getBomDetail,
                method: 'GET',
                data: { product_id: productId },
                success: function(response) {
                    if (response.success) {
                        buildDetailTable(response.data);
                        resolve(response.data);
                    } else {
                        reject(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    reject(error);
                }
            });
        });
    }

    function loadProcessDetailsInitial(productId) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: getProcess,
                method: 'GET',
                data: { product_id: productId },
                success: function(response) {
                    if (response.success) {
                        displayProcessInfo(response.data);
                        resolve(response.data);
                    } else {
                        reject(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    reject(error);
                }
            });
        });
    }

    function loadMaterialDetailsInitial(productId) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: getMaterial,
                method: 'GET',
                data: { product_id: productId },
                success: function(response) {
                    if (response.success) {
                        displayBomMaterials(response.data);
                        resolve(response.data);
                    } else {
                        reject(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    reject(error);
                }
            });
        });
    }

    function loadSpecificationsInitial(productId) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: getSpecifications,
                method: 'GET',
                data: { product_id: productId },
                success: function(response) {
                    if (response.success) {
                        displaySpecifications(response.data);
                        resolve(response.data);
                    } else {
                        reject(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    reject(error);
                }
            });
        });
    }

    function displayProductInfo(productData) {
        $('#product-name').text(productData.name || '-');
        $('#product-code').text(productData.code || '-');
        $('#product-category').text(productData.category || '-');
        $('#product-status').text(productData.status || '-');
        $('#product-info-display').show();
    }

    function displayBomMaterials(materials) {
        const container = $('#bom-materials');
        container.empty();

        if (materials && materials.length > 0) {
            materials.forEach(material => {
                const materialHtml = `
                    <div class="material-item">
                        <div>
                            <strong>${material.name}</strong>
                            <small class="text-muted d-block">${material.code || ''}</small>
                        </div>
                        <div class="text-end">
                            <span class="badge badge-primary">${material.quantity || 0} ${material.unit || ''}</span>
                        </div>
                    </div>
                `;
                container.append(materialHtml);
            });
        } else {
            container.append('<div class="text-muted text-center py-3">Tidak ada material BOM</div>');
        }
    }

    function displayProcessInfo(processes) {
        const container = $('#process-steps');
        container.empty();

        if (processes && processes.length > 0) {
            processes.forEach((process, index) => {
                const processHtml = `
                    <div class="process-step">
                        <h6>Step ${index + 1}: ${process.name}</h6>
                        <p>${process.description || 'Tidak ada deskripsi'}</p>
                        ${process.duration ? `<small class="text-muted">Durasi: ${process.duration}</small>` : ''}
                    </div>
                `;
                container.append(processHtml);
            });
        } else {
            container.append('<div class="text-muted text-center py-3">Tidak ada proses produksi</div>');
        }
    }

    function displaySpecifications(specifications) {
        const container = $('#specifications-content');
        container.empty();

        if (specifications && Object.keys(specifications).length > 0) {
            Object.entries(specifications).forEach(([key, value]) => {
                const specHtml = `
                    <div class="spec-item">
                        <strong>${key}:</strong>
                        <span>${value}</span>
                    </div>
                `;
                container.append(specHtml);
            });
            $('#specifications-display').show();
        } else {
            $('#specifications-display').hide();
        }
    }

    function populateExistingData() {
        // Set date picker
        $('#date_plan').val(existingPlan.date);
        
        // Set machine selection
        if (existingPlan.mc_id) {
            const machineIds = existingPlan.mc_id.split(',');
            $('#mc_id').val(machineIds).trigger('change');
        }
        
        // Set type_mc
        $('#type_mc').val(existingPlan.type_mc);
        
        // Populate detail table with existing details
        setTimeout(() => {
            populateDetailTable();
        }, 1000);
    }

    function populateDetailTable() {
        if (existingDetails && existingDetails.length > 0) {
            existingDetails.forEach(detail => {
                const row = $(`#table_detail tbody tr[data-size="${detail.size}"]`);
                if (row.length > 0) {
                    row.find('input[name="qty[]"]').val(detail.qty || 0);
                    row.find('input[name="qty_per_spk[]"]').val(detail.qty_per_spk || 1);
                    row.find('input[name="total_spk[]"]').val(detail.total_spk || 0);
                    row.find('input[name="note_detail[]"]').val(detail.note_detail || '');
                }
            });

            // Recalculate totals after populating
            setTimeout(() => {
                calculateTotals();
            }, 100);
        }
    }

    function setFieldsReadonly() {
        // Set readonly fields based on plan status
        const restrictedStatuses = ['production_approved', 'processing', 'completed'];
        
        if (restrictedStatuses.includes(existingPlan.status)) {
            $('#product_id').prop('disabled', true);
            $('#mc_id').prop('disabled', true);
            $('#type').prop('disabled', true);
            $('#warehouse').prop('disabled', true);
            
            // Add readonly styling
            $('#product_id, #mc_id, #type, #warehouse').addClass('readonly-field');
            
            // Show warning message
            const warningHtml = `
                <div class="alert alert-warning mt-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Perhatian:</strong> Beberapa field tidak dapat diubah karena status perencanaan saat ini adalah "${existingPlan.status}".
                </div>
            `;
            $('.card-body').prepend(warningHtml);
        }

        // If completed, make most fields readonly
        if (existingPlan.status === 'completed') {
            $('input[name="qty[]"], input[name="qty_per_spk[]"]').prop('readonly', true);
            $('input[name="note_detail[]"]').prop('readonly', true);
        }
    }

    function initializeForm() {
        // Initialize Select2
        $('#product_id').select2({
            placeholder: 'Pilih Artikel',
            allowClear: true
        });

        $('#mc_id').select2({
            placeholder: 'Pilih Mesin',
            allowClear: true
        });

        $('#type').select2({
            placeholder: 'Pilih Tipe',
            allowClear: true
        });

        $('#warehouse').select2({
            placeholder: 'Pilih Gudang Online',
            allowClear: true
        });

        // Initialize date picker
        $("#date_plan").daterangepicker({
            singleDatePicker: true,
            showDropdowns: true,
            minYear: 2020,
            maxYear: parseInt(moment().format("YYYY")) + 1,
            locale: {
                format: 'YYYY-MM-DD'
            }
        });

        // Set up event listeners
        setupEventListeners();
    }

    function setupEventListeners() {
        // Product selection change
        $('#product_id').on('change', function() {
            const productId = $(this).val();
            if (productId) {
                showLoadingOverlay();
                loadProductData(productId);
            } else {
                clearProductData();
            }
        });

        // Machine selection change
        $('#mc_id').on('change', function() {
            const selectedMachines = $(this).val();
            if (selectedMachines && selectedMachines.length > 0) {
                updateMachineType(selectedMachines);
            }
        });

        // Type selection change
        $('#type').on('change', function() {
            const type = $(this).val();
            toggleWarehouseField(type);
        });

        // Quantity input changes
        $(document).on('input', 'input[name="qty[]"]', function() {
            const row = $(this).closest('tr');
            calculateRowSpk(row);
            calculateTotals();
        });

        $(document).on('input', 'input[name="qty_per_spk[]"]', function() {
            const row = $(this).closest('tr');
            calculateRowSpk(row);
            calculateTotals();
        });

        // Form submission
        $('#plan-form').on('submit', function(e) {
            e.preventDefault();
            handleFormSubmission();
        });
    }

    function loadProductData(productId) {
        Promise.all([
            loadProductDetails(productId),
            loadBomDetails(productId),
            loadProcessDetails(productId),
            loadMaterialDetails(productId),
            loadSpecifications(productId)
        ]).then(() => {
            hideLoadingOverlay();
        }).catch(error => {
            console.error('Error loading product data:', error);
            hideLoadingOverlay();
            toastr.error('Gagal memuat data produk');
        });
    }

    function loadProductDetails(productId) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: getDetails,
                method: 'POST',
                data: {
                    product_id: productId,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        displayProductInfo(response.data);
                        resolve(response.data);
                    } else {
                        reject(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    reject(error);
                }
            });
        });
    }

    function loadBomDetails(productId) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: getBomDetail,
                method: 'GET',
                data: { product_id: productId },
                success: function(response) {
                    if (response.success) {
                        buildDetailTable(response.data);
                        resolve(response.data);
                    } else {
                        reject(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    reject(error);
                }
            });
        });
    }

    function loadProcessDetails(productId) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: getProcess,
                method: 'GET',
                data: { product_id: productId },
                success: function(response) {
                    if (response.success) {
                        displayProcessInfo(response.data);
                        resolve(response.data);
                    } else {
                        reject(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    reject(error);
                }
            });
        });
    }

    function loadMaterialDetails(productId) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: getMaterial,
                method: 'GET',
                data: { product_id: productId },
                success: function(response) {
                    if (response.success) {
                        displayBomMaterials(response.data);
                        resolve(response.data);
                    } else {
                        reject(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    reject(error);
                }
            });
        });
    }

    function loadSpecifications(productId) {
        return new Promise((resolve, reject) => {
            $.ajax({
                url: getSpecifications,
                method: 'GET',
                data: { product_id: productId },
                success: function(response) {
                    if (response.success) {
                        displaySpecifications(response.data);
                        resolve(response.data);
                    } else {
                        reject(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    reject(error);
                }
            });
        });
    }

    function buildDetailTable(bomData) {
        const tbody = $('#table_detail tbody');
        tbody.empty();

        if (bomData && bomData.length > 0) {
            bomData.forEach((item, index) => {
                const row = `
                    <tr class="detail-row" data-size="${item.size}">
                        <td class="text-center">${index + 1}</td>
                        <td>${item.size}</td>
                        <td class="text-center">
                            <input type="number" class="form-control text-center" 
                                   name="qty[]" min="0" step="1" value="0">
                            <input type="hidden" name="size[]" value="${item.size}">
                        </td>
                        <td class="text-center">
                            <input type="number" class="form-control text-center" 
                                   name="qty_per_spk[]" min="1" step="1" value="1">
                        </td>
                        <td class="text-center">
                            <input type="number" class="form-control text-center" 
                                   name="total_spk[]" readonly value="0">
                        </td>
                        <td>
                            <input type="text" class="form-control" 
                                   name="note_detail[]" placeholder="Catatan...">
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });
        } else {
            tbody.append('<tr><td colspan="6" class="text-center">Tidak ada data BOM</td></tr>');
        }
    }

    function updateMachineType(selectedMachines) {
        const machineTypes = selectedMachines.map(id => {
            const option = $(`#mc_id option[value="${id}"]`);
            return option.text();
        });

        $('#type_mc').val(machineTypes.join(', '));
    }

    function toggleWarehouseField(type) {
        const warehouseGroup = $('#warehouse').closest('.flex-row-fluid');
        if (type === 'Online') {
            warehouseGroup.show();
            $('#warehouse').prop('required', true);
        } else {
            warehouseGroup.hide();
            $('#warehouse').prop('required', false);
            $('#warehouse').val('');
        }
    }

    function calculateRowSpk(row) {
        const qty = parseFloat(row.find('input[name="qty[]"]').val()) || 0;
        const qtyPerSpk = parseFloat(row.find('input[name="qty_per_spk[]"]').val()) || 1;

        const totalSpk = qtyPerSpk > 0 ? Math.ceil(qty / qtyPerSpk) : 0;
        row.find('input[name="total_spk[]"]').val(totalSpk);
    }

    function calculateTotals() {
        let totalQty = 0;
        let totalSpk = 0;

        $('#table_detail tbody tr').each(function() {
            const qty = parseFloat($(this).find('input[name="qty[]"]').val()) || 0;
            const spk = parseFloat($(this).find('input[name="total_spk[]"]').val()) || 0;

            totalQty += qty;
            totalSpk += spk;
        });

        // Update total display if elements exist
        if ($('#total_qty').length) {
            $('#total_qty').text(totalQty.toLocaleString());
        }
        if ($('#total_spk').length) {
            $('#total_spk').text(totalSpk.toLocaleString());
        }
    }

    function clearProductData() {
        $('#product-info-display').hide();
        $('#specifications-display').hide();
        $('#bom-materials').empty();
        $('#process-steps').empty();
        $('#table_detail tbody').empty();
        calculateTotals();
    }

    function validateForm() {
        let isValid = true;
        const errors = [];

        // Check required fields
        if (!$('#product_id').val()) {
            errors.push('Silakan pilih artikel');
            isValid = false;
        }

        if (!$('#mc_id').val() || $('#mc_id').val().length === 0) {
            errors.push('Silakan pilih mesin');
            isValid = false;
        }

        if (!$('#type').val()) {
            errors.push('Silakan pilih tipe');
            isValid = false;
        }

        if ($('#type').val() === 'Online' && !$('#warehouse').val()) {
            errors.push('Silakan pilih gudang online');
            isValid = false;
        }

        if (!$('#date_plan').val()) {
            errors.push('Silakan pilih tanggal');
            isValid = false;
        }

        // Check if at least one detail has quantity
        let hasQty = false;
        $('#table_detail tbody tr').each(function() {
            const qty = parseFloat($(this).find('input[name="qty[]"]').val()) || 0;
            if (qty > 0) {
                hasQty = true;
                return false; // break loop
            }
        });

        if (!hasQty) {
            errors.push('Silakan masukkan quantity untuk minimal satu ukuran');
            isValid = false;
        }

        if (!isValid) {
            const errorMessage = errors.join('\n');
            toastr.error(errorMessage);
        }

        return isValid;
    }

    function handleFormSubmission() {
        if (!validateForm()) {
            return false;
        }

        // Show confirmation dialog
        const confirmMessage = 'Apakah Anda yakin ingin mengupdate perencanaan produksi ini?';

        if (confirm(confirmMessage)) {
            const submitBtn = $('#plan-form button[type="submit"]');
            const originalText = submitBtn.html();

            submitBtn.prop('disabled', true);
            submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...');

            // Collect form data
            const formData = new FormData($('#plan-form')[0]);
            formData.set('date', $('#date_plan').val());

            // Submit form via AJAX
            $.ajax({
                url: $('#plan-form').attr('action'),
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message || 'Perencanaan berhasil diupdate');
                        setTimeout(() => {
                            window.location.href = response.redirect || '/planmanufaktureB';
                        }, 1500);
                    } else {
                        toastr.error(response.message || 'Gagal mengupdate perencanaan');
                        submitBtn.prop('disabled', false);
                        submitBtn.html(originalText);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error updating plan:', error);
                    let errorMessage = 'Gagal mengupdate perencanaan';

                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = Object.values(xhr.responseJSON.errors).flat();
                        errorMessage = errors.join('\n');
                    }

                    toastr.error(errorMessage);
                    submitBtn.prop('disabled', false);
                    submitBtn.html(originalText);
                }
            });
        }
    }

    // Initialize tooltips and other UI enhancements
    function initializeUIEnhancements() {
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();

        // Add input formatting for number fields
        $('input[type="number"]').on('input', function() {
            let value = $(this).val();
            if (value < 0) {
                $(this).val(0);
            }
        });

        // Add keyboard shortcuts
        $(document).keydown(function(e) {
            // Ctrl+S to save
            if (e.ctrlKey && e.keyCode === 83) {
                e.preventDefault();
                $('#plan-form').trigger('submit');
            }
        });
    }

    // Call UI enhancements after DOM is ready
    setTimeout(() => {
        initializeUIEnhancements();
    }, 1000);

    // Handle page refresh/leave confirmation
    window.addEventListener('beforeunload', function(e) {
        const hasUnsavedChanges = checkForUnsavedChanges();
        if (hasUnsavedChanges) {
            e.preventDefault();
            e.returnValue = 'Anda memiliki perubahan yang belum disimpan. Yakin ingin meninggalkan halaman?';
        }
    });

    function checkForUnsavedChanges() {
        // Simple check - can be enhanced for more thorough validation
        const form = document.getElementById('plan-form');
        const formData = new FormData(form);
        
        // Check if any quantities have been changed
        let hasChanges = false;
        $('#table_detail tbody tr').each(function() {
            const qty = parseInt($(this).find('input[name="qty[]"]').val()) || 0;
            if (qty > 0) {
                hasChanges = true;
                return false; // break loop
            }
        });

        return hasChanges;
    }

</script>
@endpush