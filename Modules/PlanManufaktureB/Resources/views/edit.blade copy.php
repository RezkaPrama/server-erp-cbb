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

    @media (max-width: 768px) {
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
        // Pre-populate form with existing data
        populateExistingData();
        
        // Set readonly fields for certain statuses
        setFieldsReadonly();
    });

    function populateExistingData() {
        // Set date picker
        $('#date_plan').val(existingPlan.date);
        
        // Set product selection and trigger change to load details
        if (existingPlan.product_id) {
            $('#product_id').val(existingPlan.product_id).trigger('change');
        }
        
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
            existingDetails.forEach((detail, index) => {
                // Find the corresponding row in the detail table
                const row = $(`#table_detail tbody tr[data-size="${detail.size}"]`);
                if (row.length > 0) {
                    row.find('input[name="qty[]"]').val(detail.qty);
                    row.find('input[name="qty_per_spk[]"]').val(detail.qty_per_spk);
                    row.find('input[name="total_spk[]"]').val(detail.total_spk);
                    row.find('input[name="note_detail[]"]').val(detail.note_detail);
                }
            });
            
            // Recalculate totals
            calculateTotals();
        }
    }

    function setFieldsReadonly() {
        // Disable certain fields based on status
        const restrictedStatuses = ['production_approved', 'processing', 'completed'];
        
        if (restrictedStatuses.includes(existingPlan.status)) {
            $('#product_id').prop('disabled', true);
            $('#mc_id').prop('disabled', true);
            $('#type').prop('disabled', true);
            $('#warehouse').prop('disabled', true);
            
            // Add readonly styling
            $('#product_id, #mc_id, #type, #warehouse').addClass('readonly-field');
            
            // Show warning
            $('<div class="alert alert-warning mt-3">' +
                '<i class="bi bi-exclamation-triangle-fill me-2"></i>' +
                'Beberapa field tidak dapat diubah karena status perencanaan.' +
                '</div>').insertAfter('.card-body .mb-12:last');
        }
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
        
        $('#total_qty').text(totalQty);
        $('#total_spk').text(totalSpk);
    }

    // Override form submission to handle edit mode
    $('#plan-form').on('submit', function(e) {
        e.preventDefault();
        
        // Validate form
        if (!validateForm()) {
            return false;
        }
        
        // Show confirmation
        if (confirm('Apakah Anda yakin ingin mengupdate perencanaan ini?')) {
            // Submit form
            this.submit();
        }
    });

    function validateForm() {
        let isValid = true;
        
        // Check required fields
        if (!$('#product_id').val()) {
            alert('Silakan pilih artikel');
            isValid = false;
        }
        
        if (!$('#mc_id').val() || $('#mc_id').val().length === 0) {
            alert('Silakan pilih mesin');
            isValid = false;
        }
        
        if (!$('#type').val()) {
            alert('Silakan pilih tipe');
            isValid = false;
        }
        
        // Check if at least one detail has quantity
        let hasQty = false;
        $('#table_detail tbody tr').each(function() {
            const qty = parseFloat($(this).find('input[name="qty[]"]').val()) || 0;
            if (qty > 0) {
                hasQty = true;
                return false;
            }
        });
        
        if (!hasQty) {
            alert('Silakan masukkan quantity untuk minimal satu ukuran');
            isValid = false;
        }
        
        return isValid;
    }
</script>

<script src="{{ asset('assets/js/custom/planB/edit.js') }}"></script>
@endpush