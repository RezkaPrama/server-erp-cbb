@extends('layouts.app')
@section('title')Perencanaan Produksi @endsection
@section('subtitle')List Perencanaan Produksi @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Perencanaan Produksi @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
{{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> --}}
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

    /* Add shadow on focus */
    #product-search:focus {
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, .25);
    }

    /* Style badges */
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

    /* Add additional styles for the extension feature */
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

    /* Responsive adjustments */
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
            <form id="plan-form" action="{{ route('planmanufaktureB.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-12">
                        <div class="position-relative">
                            <div class="card mb-0 border-0 shadow-lg">

                                <div class="card-header">
                                    <h3 class="card-title">Form Perencanaan Produksi</h3>
                                    <div class="card-toolbar">
                                        <span class="badge badge-warning">Draft</span>
                                    </div>
                                </div>

                                <div class="card-body">

                                    <!-- New section for extending an existing plan -->
                                    {{-- <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label for="extend_existing mb-5">Ekstensi SPK Yang Ada?</label>
                                                <div class="form-check form-switch form-check-custom form-check-solid">
                                                    <input class="form-check-input" type="checkbox" id="extend_existing" />
                                                    <label class="form-check-label" for="extend_existing">
                                                        Ya, lanjutkan SPK yang sudah ada
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex-row-fluid" id="existing_plan_container" style="display:none;">
                                            <div class="form-group">
                                                <label for="existing_plan">Pilih SPK Yang Akan Dilanjutkan</label>
                                                <select class="form-select form-select-solid" data-control="select2" name="existing_plan_id" id="existing_plan">
                                                    <option value="">Pilih SPK</option>
                                                    <!-- This will be populated via AJAX -->
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="related_plan_info" class="related-plan-info" style="display:none;">
                                        <h4 class="mb-3">Info SPK Yang Dilanjutkan</h4>
                                        <div id="related_plan_details"></div>
                                    </div> --}}

                                    <!-- Purchase Header -->
                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label for="code">No SPK <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="code" id="code" required readonly>
                                            </div>
                                        </div>

                                        <div class="fv-row flex-row-fluid">
                                            <div class="form-group">
                                                <label for="date">Tanggal <span class="text-danger">*</span></label>
                                                <input class="form-control form-control-solid" placeholder="Pick date rage" id="date_plan" />
                                                {{-- <input type="date" class="form-control" name="date" id="date_plan" required value="{{ now()->format('Y-m-d') }}"> --}}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label for="type">Tipe </label>
                                                <select class="form-select form-select-solid" data-control="select2" name="type" id="type" required>
                                                    <option value="">Pilih Tipe </option>
                                                    <option value="Online">Online</option>
                                                    <option value="Offline">Offline</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="flex-row-fluid">
                                            <div class="form-group">
                                                <label for="warehouse">Gudang Online </label>
                                                <select class="form-select form-select-solid" data-control="select2" name="warehouse" id="warehouse" required>
                                                    <option value="">Pilih Gudang Online </option>
                                                    <option value="Fatiya">Fatiya</option>
                                                    <option value="Salma">Salma</option>
                                                    <option value="Hawra">Hawra</option>
                                                    <option value="Ilaya">Ilaya</option>
                                                    <option value="Ame">Ame</option>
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

                                 <div class="mb-10" data-select2-id="select2-data-115-leu7">
                                    <label for="" class="form-label">Artikel</label>
                                    <div class="input-group flex-nowrap">
                                        <span class="input-group-text">
                                            <i class="bi bi-bookmarks-fill fs-4"></i>
                                        </span>
                                        <div class="flex-grow-1" data-select2-id="select2-data-114-tbo6">
                                            <select class="form-select rounded-start-0 select2-hidden-accessible" data-control="select2" name="product_id" id="product_id" data-placeholder="Pilih Artikel" data-select2-id="select2-data-22-nx5e" tabindex="-1" aria-hidden="true">
                                                <option value="">Pilih Artikel</option>
                                                @foreach($product as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <!--end::Default example-->
                                </div>

                                <div class="d-flex flex-column flex-md-row gap-5 mb-12">
                                    <div class="flex-row-fluid">
                                        <div class="form-group">
                                            <label for="" class="form-label">Mesin</label>
                                            <select class="form-select form-select-lg form-select-solid select2-hidden-accessible" data-control="select2" name="mc_id" id="mc_id" data-placeholder="Pilih Mesin" data-allow-clear="true" multiple="" data-select2-id="select2-data-44-l126" tabindex="-1" aria-hidden="true">
                                                @foreach($mesin as $item)
                                                <option value=""></option>
                                                <option value="{{ $item->id }}" data-select2-id="{{ $item->id }}">{{ $item->name }}</option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" class="form-control" name="type_mc" id="type_mc" required readonly>
                                        </div>
                                    </div>
                                </div>

                                @include('partials.detail-plan')

                                <div class="form-group mb-4">
                                    <label for="note">Catatan (Jika diperlukan)</label>
                                    <textarea name="note" id="note" rows="5" class="form-control"></textarea>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-12">
                                        <div class="alert alert-info">
                                            <i class="bi bi-info-circle-fill me-2"></i>
                                            Pengajuan akan melalui proses verifikasi oleh:
                                            <ul class="mb-0 mt-2">
                                                <li>Verifikasi Direktur Produksi</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">
                                        Simpan Pengajuan <i class="bi bi-check"></i>
                                    </button>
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

    const getExistingPlans = "{{ route('planmanufaktureB.get-existing-plans') }}";
    const getPlanDetails = "{{ route('admin.plan.get-plan-details', ['id' => ':id']) }}";
    const generateExtensionCode = "{{ route('admin.plan.generate-extension-code') }}";

    // Add this to your existing create.js file or add it here
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle existing plan selection
        $('#extend_existing').on('change', function() {
            if ($(this).is(':checked')) {
                $('#existing_plan_container').show();
                $('#is_extension').val('1');
                // Load existing plans
                loadExistingPlans();
            } else {
                $('#existing_plan_container').hide();
                $('#related_plan_info').hide();
                $('#is_extension').val('0');
                $('#original_code').val('');
                $('#code_extension_badge').hide();

                // Reset to normal code generation
                fetchNewCode();
            }
        });

        // When an existing plan is selected
        $('#existing_plan').on('change', function() {
            const planId = $(this).val();
            if (planId) {
                // Get plan details and display
                fetchPlanDetails(planId);
            } else {
                $('#related_plan_info').hide();
                $('#code_extension_badge').hide();
                $('#original_code').val('');
            }
        });

        function loadExistingPlans() {
            $.ajax({
                url: getExistingPlans
                , type: 'GET'
                , dataType: 'json'
                , success: function(response) {
                    console.log(response);

                    let options = '<option value="">Pilih SPK</option>';
                    if (response.success) {
                        response.data.forEach(plan => {
                            options += `<option value="${plan.id}" data-code="${plan.code}">${plan.code} - ${plan.date}</option>`;
                        });
                    }
                    $('#existing_plan').html(options);
                }
                , error: function(error) {
                    console.error("Error loading existing plans:", error);
                    toastr.error('Gagal memuat daftar SPK');
                }
            });
        }

        function fetchPlanDetails(planId) {
            // Gunakan konstanta dan ganti placeholder :id dengan planId yang sebenarnya
            const url = getPlanDetails.replace(':id', planId);

            $.ajax({
                url: url
                , type: 'GET'
                , dataType: 'json'
                , success: function(response) {
                    if (response.success) {
                        const plan = response.data;

                        // Store original code
                        $('#original_code').val(plan.code);

                        // Set SPK code with extension
                        updateCodeWithExtension(plan.code);

                        // Show extension badge
                        $('#code_extension_badge').show();

                        // Display related plan info
                        let detailsHtml = `
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>No SPK:</strong> ${plan.code}</p>
                                    <p><strong>Tanggal:</strong> ${plan.date}</p>
                                    <p><strong>Status:</strong> <span class="badge badge-${getBadgeClass(plan.status)}">${plan.status}</span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Tipe:</strong> ${plan.type || '-'}</p>
                                    <p><strong>Gudang Online:</strong> ${plan.warehouse || '-'}</p>
                                    <p><strong>Total Qty:</strong> ${plan.total_qty || '0'}</p>
                                </div>
                            </div>
                        `;

                        $('#related_plan_details').html(detailsHtml);
                        $('#related_plan_info').show();

                        // Pre-fill form fields if needed
                        $('#type').val(plan.type).trigger('change');
                        $('#warehouse').val(plan.warehouse).trigger('change');

                        // You can also pre-fill other fields if needed
                    } else {
                        toastr.error('Gagal memuat detail SPK');
                    }
                }
                , error: function(error) {
                    console.error("Error fetching plan details:", error);
                    toastr.error('Gagal memuat detail SPK');
                }
            });
        }

        function updateCodeWithExtension(originalCode) {
            $.ajax({
                url: generateExtensionCode
                , type: 'POST'
                , data: {
                    _token: '{{ csrf_token() }}'
                    , original_code: originalCode
                }
                , dataType: 'json'
                , success: function(response) {
                    if (response.success) {
                        $('#code').val(response.data.code);
                    } else {
                        toastr.error('Gagal membuat kode ekstensi');
                    }
                }
                , error: function(error) {
                    console.error("Error generating extension code:", error);
                    toastr.error('Gagal membuat kode ekstensi');
                }
            });
        }

        function getBadgeClass(status) {
            switch (status) {
                case 'processing':
                    return 'primary';
                case 'completed':
                    return 'success';
                case 'cancelled':
                    return 'danger';
                case 'production_pending':
                    return 'warning';
                case 'production_approved':
                    return 'info';
                case 'rejected':
                    return 'danger';
                case 'revisi':
                    return 'warning';
                default:
                    return 'secondary';
            }
        }
    });
</script>

<script src="{{ asset('assets/js/custom/planB/create.js') }}"></script>
@endpush