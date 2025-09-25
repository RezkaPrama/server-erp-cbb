@extends('layouts.app')
@section('title')Master Production Schedule @endsection
@section('subtitle')List Master Production Schedule @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Master Production Schedule @endsection

@section('styles')
<style>
    .template-row {
        transition: all 0.3s ease;
    }

    .template-row:hover {
        background-color: #f8f9fa;
    }

    .child-row {
        background-color: #E8FFF3;
        border-left: 4px solid #007bff;
    }

    .child-row:hover {
        background-color: #e8fff317;
    }

    .expand-icon {
        cursor: pointer;
        transition: transform 0.2s;
        color: #007bff;
    }

    .expand-icon.expanded {
        transform: rotate(90deg);
    }

    .form-control-sm {
        min-width: 80px;
    }

    .badge {
        font-size: 0.75rem;
    }

    .table th {
        white-space: nowrap;
    }

    .indicator-progress {
        display: none;
    }

    [data-kt-indicator="on"] .indicator-progress {
        display: inline-block;
    }

    [data-kt-indicator="on"] .indicator-label {
        display: none;
    }

    .artikel-cell {
        position: relative;
    }

    .child-indicator {
        font-size: 0.8em;
        color: #6c757d;
        margin-left: 5px;
    }

    .parent-artikel {
        font-weight: bold;
        color: #007bff;
    }

    .child-artikel {
        font-size: 0.9em;
        color: #6c757d;
        padding-left: 20px;
    }

    .benang-info {
        font-size: 0.8em;
        color: #28a745;
        font-weight: 500;
    }

    .calculated-value {
        font-weight: bold;
        color: #007bff;
    }

    .category-header {
        background-color: #f8f9fa;
        font-weight: bold;
        color: #495057;
    }

    .total-row {
        background-color: #fff3cd;
        font-weight: bold;
        border-top: 2px solid #ffc107;
    }

    /* Independent row styling */
    .independent-row {
        border-left: 3px solid #28a745;
    }

    .child-row.independent-row {
        border-left: 4px solid #28a745;
        background-color: #f0fff4;
    }

    /* Enhanced Sticky Header dengan overflow support */
    .table-sticky-metronic {
        max-height: 70vh;
        overflow-y: auto;
        overflow-x: auto; /* Tambahkan untuk horizontal scroll */
        border-radius: var(--bs-border-radius);
        box-shadow: var(--bs-box-shadow);
        position: relative; /* Penting untuk sticky positioning */
    }

    .table-sticky-metronic thead th {
        position: sticky;
        top: 0;
        z-index: 1021; /* Tingkatkan z-index */
        background: var(--bs-gray-100);
        border-bottom: 2px solid var(--bs-primary);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1); /* Tambahkan shadow langsung */
    }

    /* Tambahkan background gradient yang lebih solid */
    .table-sticky-metronic thead th {
        background: linear-gradient(135deg, 
            #f8f9fa 0%, 
            #e9ecef 100%) !important;
        color: var(--bs-gray-800);
        font-weight: var(--bs-font-weight-semibold);
        white-space: nowrap; /* Pastikan text tidak wrap */
    }

    /* Responsive adjustments */
    @media (max-width: 991.98px) {
        .table-sticky-metronic {
            max-height: 60vh;
        }
        
        .table-sticky-metronic thead th {
            font-size: 0.85rem; /* Kecilkan font pada mobile */
            padding: 0.5rem 0.25rem; /* Kurangi padding */
        }
    }

    /* Tambahan untuk memastikan sticky berfungsi */
    .table-sticky-metronic table {
        margin-bottom: 0;
    }

    .table-sticky-metronic tbody tr {
        background-color: #fff; /* Pastikan background row terlihat */
    }

    /* Jika menggunakan Bootstrap sticky-top class */
    .table-sticky thead.sticky-top th {
        background-color: #495057 !important;
        color: white !important;
        border-bottom: 2px solid #007bff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        z-index: 1020;
    }

    /* Atau untuk light theme */
    .table-sticky thead.sticky-top th {
        background-color: #f8f9fa !important;
        color: #495057 !important;
        border-bottom: 2px solid #007bff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        z-index: 1020;
    }

    .table-sticky-metronic thead.scrolled th {
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        background: rgba(10, 92, 174, 0.95);
    }


    /* CSS untuk Modal Distribusi Kebutuhan */
    #kebutuhanDistributionModal .modal-dialog {
        max-width: 800px;
    }

    #kebutuhanDistributionModal .card {
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    #kebutuhanDistributionModal .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }

    #totalKebutuhanInput {
        font-size: 1.2rem;
        font-weight: 600;
        text-align: center;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }

    #totalKebutuhanInput:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        transform: scale(1.02);
    }

    #distributionPreview .card {
        transition: all 0.3s ease;
        min-height: 80px;
        display: flex;
        align-items: center;
    }

    #distributionPreview .card-body {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    }

    #distributionPreview .fw-bold {
        font-size: 1.1rem;
        color: #28a745;
    }

    /* Animation untuk preview cards */
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    #distributionPreview .card {
        animation: slideInUp 0.3s ease;
    }

    /* Badge styles */
    .badge.bg-dark {
        background-color: #343a40 !important;
    }

    .badge.bg-secondary {
        background-color: #6c757d !important;
    }

    /* Alert info styling */
    #kebutuhanDistributionModal .alert-info {
        border-left: 4px solid #0dcaf0;
        background-color: #e7f6ff;
        border-color: #b6effb;
    }

    /* Modal header gradient */
    #kebutuhanDistributionModal .modal-header.bg-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%) !important;
    }

    /* Input validation states */
    #totalKebutuhanInput.is-invalid {
        border-color: #dc3545;
        animation: shake 0.5s ease-in-out;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        75% { transform: translateX(5px); }
    }

    /* Button hover effects */
    #kebutuhanDistributionModal .btn {
        transition: all 0.3s ease;
    }

    #kebutuhanDistributionModal .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }

    /* Distribution preview responsive */
    @media (max-width: 768px) {
        #kebutuhanDistributionModal .modal-dialog {
            max-width: 95%;
            margin: 1rem;
        }
        
        #distributionPreview .col-md-4 {
            margin-bottom: 1rem;
        }
        
        #totalKebutuhanInput {
            font-size: 1rem;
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
            <form id="kt_mps_create_form" class="form d-flex flex-column flex-lg-row" action="{{ route('master-production-schedule.store') }}" method="POST">
                @csrf

                <!--begin::Main column-->
                <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                    <!--begin::Template selection-->
                    <div class="card shadow-lg card-flush py-4">
                        <div class="card-header">
                            <div class="card-title">
                                <h2>REKAP KEBUTUHAN ARTIKEL PARKER </h2>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row mb-6">
                                <div class="col-md-6">
                                    <label class="form-label required">Period Month</label>
                                    <input type="month" 
                                        class="form-control" 
                                        name="period_month" 
                                        id="period_month"
                                        value="{{ date('Y-m') }}" 
                                        required>
                                    <div class="form-text">Format: YYYY-MM (contoh: {{ date('Y-m') }})</div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label required">Period Date</label>
                                    <input type="date" 
                                        class="form-control" 
                                        name="period_date" 
                                        id="period_date"
                                        value="{{ date('Y-m-d') }}" 
                                        required>
                                    <div class="form-text">Pilih tanggal periode yang akan dijadwalkan</div>
                                </div>
                            </div>
                            
                            <div class="table-responsive table-sticky-metronic" style="max-height: 70vh; overflow-y: auto; position: relative;">
                                <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                    <thead class="sticky-top thead-dark">
                                        <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600">
                                            <th class="min-w-150px text-center">Artikel</th>
                                            <th class="min-w-60px text-center">Kebutuhan</th>
                                            <th class="min-w-60px text-center">Min Stock</th>
                                            <th class="min-w-60px text-center">Berat (gr)</th>
                                            <th class="min-w-60px text-center">Jenis Benang</th>
                                            <th class="min-w-60px text-center">Acuan Berat</th>
                                            <th class="min-w-60px text-center">Warna Benang</th>
                                            <th class="min-w-60px text-center">Berat Benang</th>
                                            <th class="min-w-60px text-center">Spx Putih</th>
                                            <th class="min-w-60px text-center">Spx Hitam</th>
                                            <th class="min-w-60px text-center">Karet Putih</th>
                                            <th class="min-w-60px text-center">Karet Hitam</th>
                                            <th class="min-w-60px text-center">Hangtag</th>
                                            <th class="min-w-60px text-center">Hanger</th>
                                            <th class="min-w-60px text-center">Plastik</th>
                                            <th class="min-w-60px text-center">Pack</th>
                                            <th class="min-w-60px text-center">Struk</th>
                                            <th class="min-w-60px text-center">Penjepit</th>
                                        </tr>
                                    </thead>
                                    <tbody id="templates_table_body">
                                        @foreach($templatesWithChildren as $category => $categoryTemplates)
                                        <!-- Category Header -->
                                        <tr class="category-header">
                                            <td colspan="12" class="text-center py-3">
                                                <h5 class="mb-0">{{ strtoupper($category) }}</h5>
                                            </td>
                                        </tr>
                                        
                                        @foreach($categoryTemplates as $template)
                                        <!-- Parent Row -->
                                        <tr class="template-row border-left-1 border-right-1 parent-row" 
                                            data-category="{{ $category }}" 
                                            data-artikel="{{ $template->artikel_code }}"
                                            data-benang-warna="{{ $template->benang_warna }}">
                                            <td class="artikel-cell">
                                                @if($template->has_children)
                                                <i class="fas fa-chevron-right expand-icon me-2" 
                                                   data-artikel="{{ $template->artikel_code }}"
                                                   data-benang-warna="{{ $template->benang_warna }}"></i>
                                                @endif
                                                <span class="fw-bold {{ $template->has_children ? 'parent-artikel' : '' }}">
                                                    {{ $template->display_name ?? $template->artikel_code }} - {{ $template->benang_warna }}
                                                </span>
                                                @if($template->has_children)
                                                <span class="child-indicator">({{ $template->children->count() + 1 }} variasi benang)</span>
                                                @endif
                                            </td>
                                            <td>
                                                <input type="number" 
                                                    class="form-control form-control-sm kebutuhan-input" 
                                                    name="items[{{ $template->artikel_code }}_{{ $template->benang_warna }}][kebutuhan]" 
                                                    value="{{ $template->kebutuhan_default }}" 
                                                    min="0" 
                                                    step="0.01"
                                                    data-berat="{{ $template->berat_gr }}" />
                                                <input type="hidden" 
                                                       name="items[{{ $template->artikel_code }}_{{ $template->benang_warna }}][artikel_code]" 
                                                       value="{{ $template->artikel_code }}" />
                                                <input type="hidden" 
                                                       name="items[{{ $template->artikel_code }}_{{ $template->benang_warna }}][benang_warna]" 
                                                       value="{{ $template->benang_warna }}" />
                                            </td>
                                            <td>
                                                <input type="number" 
                                                    class="form-control form-control-sm min-stock-input" 
                                                    name="items[{{ $template->artikel_code }}_{{ $template->benang_warna }}][min_stock]" 
                                                    value="{{ $template->min_stock_default }}" 
                                                    min="0"
                                                    step="0.01" />
                                            </td>
                                            <td><span class="berat-value">{{ $template->berat_gr }}</span></td>
                                            <td><span>{{ $template->jenis_benang }}</span></td>
                                            <td><span class="acuan-berat calculated-value">{{ $template->acuan_berat ?: '0.00' }}</span></td>
                                            <td><span class="benang-info">{{ $template->benang_warna }}</span></td>
                                            <td><span class="benang-berat calculated-value">{{ $template->benang_berat ?: '0.00' }}</span></td>
                                            <td><span class="spx-putih calculated-value">{{ $template->spx_pth ?: '0.00' }}</span></td>
                                            <td><span class="spx-hitam calculated-value">{{ $template->spx_htm ?: '0.00' }}</span></td>
                                            <td><span class="karet-putih calculated-value">{{ $template->krt_pth ?: '0.00' }}</span></td>
                                            <td><span class="karet-hitam calculated-value">{{ $template->krt_htm ?: '0.00' }}</span></td>
                                            <!-- Tambahkan setelah kolom karet hitam -->
                                            <td><span class="hangtag calculated-value">{{ $template->hangtag ?: '0.00' }}</span></td>
                                            <td><span class="hanger calculated-value">{{ $template->hanger ?: '0.00' }}</span></td>
                                            <td><span class="plastik calculated-value">{{ $template->plastik ?: '0.00' }}</span></td>
                                            <td><span class="pack calculated-value">{{ $template->pack ?: '0.00' }}</span></td>
                                            <td><span class="struk calculated-value">{{ $template->struk ?: '0.00' }}</span></td>
                                            <td><span class="penjepit-alumunium calculated-value">{{ $template->penjepit_alumunium ?: 'tidak' }}</span></td>
                                        </tr>

                                        <!-- Child Rows (untuk artikel dengan multiple warna benang) -->
                                        @if($template->has_children)
                                        @foreach($template->children as $child)
                                        {{-- <tr class="child-row independent-row" 
                                            data-parent="{{ $template->artikel_code }}" 
                                            data-parent-benang="{{ $template->benang_warna }}" 
                                            style="display: none;"> --}}
                                        <tr class="child-row independent-row" 
                                            data-parent="{{ $template->artikel_code }}" 
                                            data-parent-benang="{{ $template->benang_warna }}" 
                                            data-artikel="{{ $child->artikel_code }}"
                                            data-benang-warna="{{ $child->benang_warna }}"
                                            data-unique-key="{{ $child->artikel_code }}_{{ $child->benang_warna }}"
                                            style="display: none;">
                                            {{-- <td class="artikel-cell">
                                                <span class="child-artikel">{{ $child->display_name ?? $child->artikel_code }}</span>
                                            </td> --}}
                                            <td class="artikel-cell">
                                                <span class="child-artikel text-muted">└ {{ $child->benang_warna }}</span>
                                            </td>
                                            <td>
                                                <input type="number" 
                                                    class="form-control form-control-sm kebutuhan-input child-kebutuhan" 
                                                    name="items[{{ $child->artikel_code }}_{{ $child->benang_warna }}][kebutuhan]" 
                                                    value="{{ $child->kebutuhan_default }}" 
                                                    min="0" 
                                                    step="0.01"
                                                    disabled 
                                                    data-berat="{{ $child->berat_gr }}" />
                                                <input type="hidden" 
                                                       name="items[{{ $child->artikel_code }}_{{ $child->benang_warna }}][artikel_code]" 
                                                       value="{{ $child->artikel_code }}" />
                                                <input type="hidden" 
                                                       name="items[{{ $child->artikel_code }}_{{ $child->benang_warna }}][benang_warna]" 
                                                       value="{{ $child->benang_warna }}" />
                                            </td>
                                            <td>
                                                <input type="number" 
                                                    class="form-control form-control-sm min-stock-input child-min-stock" 
                                                    name="items[{{ $child->artikel_code }}_{{ $child->benang_warna }}][min_stock]" 
                                                    value="{{ $child->min_stock_default }}" 
                                                    min="0"
                                                    step="0.01" 
                                                    disabled />
                                            </td>
                                            <td><span class="berat-value">{{ $child->berat_gr }}</span></td>
                                            <td><span>{{ $child->jenis_benang }}</span></td>
                                            <td><span class="acuan-berat calculated-value">{{ $child->acuan_berat ?: '0.00' }}</span></td>
                                            <td><span class="benang-info">{{ $child->benang_warna }}</span></td>
                                            <td><span class="benang-berat calculated-value">{{ $child->benang_berat ?: '0.00' }}</span></td>
                                            <td><span class="spx-putih calculated-value">{{ $child->spx_pth ?: '0.00' }}</span></td>
                                            <td><span class="spx-hitam calculated-value">{{ $child->spx_htm ?: '0.00' }}</span></td>
                                            <td><span class="karet-putih calculated-value">{{ $child->krt_pth ?: '0.00' }}</span></td>
                                            <td><span class="karet-hitam calculated-value">{{ $child->krt_htm ?: '0.00' }}</span></td>
                                            <!-- Tambahkan setelah kolom karet hitam pada child rows -->
                                            <td><span class="hangtag calculated-value">{{ $child->hangtag ?: '0.00' }}</span></td>
                                            <td><span class="hanger calculated-value">{{ $child->hanger ?: '0.00' }}</span></td>
                                            <td><span class="plastik calculated-value">{{ $child->plastik ?: '0.00' }}</span></td>
                                            <td><span class="pack calculated-value">{{ $child->pack ?: '0.00' }}</span></td>
                                            <td><span class="struk calculated-value">{{ $child->struk ?: '0.00' }}</span></td>
                                            <td><span class="penjepit-alumunium calculated-value">{{ $child->penjepit_alumunium ?: 'tidak' }}</span></td>
                                        </tr>
                                        @endforeach
                                        @endif
                                        @endforeach
                                        
                                        <!-- Total Row per Category -->
                                        {{-- <tr class="total-row">
                                            <td class="fw-bold">TOTAL {{ strtoupper($category) }}</td>
                                            <td><span class="total-kebutuhan-{{ $category }}">0</span></td>
                                            <td><span class="total-min-stock-{{ $category }}">0</span></td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td><span class="total-acuan-berat-{{ $category }}">0.00</span></td>
                                            <td>-</td>
                                            <td><span class="total-benang-berat-{{ $category }}">0.00</span></td>
                                            <td><span class="total-spx-putih-{{ $category }}">0.00</span></td>
                                            <td><span class="total-spx-hitam-{{ $category }}">0.00</span></td>
                                            <td><span class="total-karet-putih-{{ $category }}">0.00</span></td>
                                            <td><span class="total-karet-hitam-{{ $category }}">0.00</span></td>
                                        </tr> --}}
                                        @endforeach
                                        
                                        <!-- Grand Total Row -->
                                        {{-- <tr class="total-row" style="background-color: #d1ecf1; border-top: 3px solid #007bff;">
                                            <td class="fw-bold">GRAND TOTAL</td>
                                            <td><span class="grand-total-kebutuhan">0</span></td>
                                            <td><span class="grand-total-min-stock">0</span></td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td><span class="grand-total-acuan-berat">0.00</span></td>
                                            <td>-</td>
                                            <td><span class="grand-total-benang-berat">0.00</span></td>
                                            <td><span class="grand-total-spx-putih">0.00</span></td>
                                            <td><span class="grand-total-spx-hitam">0.00</span></td>
                                            <td><span class="grand-total-karet-putih">0.00</span></td>
                                            <td><span class="grand-total-karet-hitam">0.00</span></td>
                                        </tr> --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!--end::Template selection-->

                    <!--begin::Actions-->
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('master-production-schedule.index') }}" class="btn btn-light me-5">Cancel</a>
                        <button type="submit" id="kt_mps_submit" class="btn btn-primary">
                            <span class="indicator-label">Simpan</span>
                            <span class="indicator-progress">Please wait...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                    <!--end::Actions-->
                </div>
                <!--end::Main column-->
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Enhanced JavaScript for MPS Create View with Color Percentage Distribution
    document.addEventListener('DOMContentLoaded', function() {
        // Elements
        const form = document.getElementById('kt_mps_create_form');
        const submitButton = document.getElementById('kt_mps_submit');
        const colorPercentages = {
            'HITAM': 50,  // 50%
            'M71': 25,    // 25%
            'M-71': 25,   // Alternative format
            'M81': 25,    // 25%
            'M-81': 25,   // Alternative format
            'PUTIH': 100, // Default untuk warna lain jika tidak ada child
            // Tambahkan warna lain sesuai kebutuhan
        };

        validateColorPercentages();

        // Color selection storage
        let colorSelections = {};

        // Initialize
        initializeEventListeners();
        createColorSelectionModal();
        ensureBeratGrInputs();

        function initializeEventListeners() {
            addBeratGrSyncListener();
            
            // Expand/Collapse functionality
            document.querySelectorAll('.expand-icon').forEach(icon => {
                icon.addEventListener('click', handleRowExpansion);
            });

            initializeKebutuhanDistributionSystem();

            // MODIFIKASI: Kebutuhan input changes with percentage distribution
            document.querySelectorAll('.kebutuhan-input').forEach(input => {
                // Remove direct input listener, biarkan handleKebutuhanInputWithModal yang handle
                input.addEventListener('input', function(event) {
                    const parentRow = input.closest('tr');
                    const parentArtikelCode = parentRow.getAttribute('data-artikel');
                    const parentBenangWarna = parentRow.getAttribute('data-benang-warna');
                    const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
                    
                    if (childRows.length === 0) {
                        // Tidak ada child rows, proses normal dengan auto color selection
                        handleKebutuhanChangeWithColorSelection(event);
                    }
                });
            });

            // Child kebutuhan inputs (disabled for direct editing)
            document.querySelectorAll('.child-kebutuhan').forEach(input => {
                input.addEventListener('input', handleChildKebutuhanChange);
            });

            // Min stock input changes
            document.querySelectorAll('.min-stock-input, .child-min-stock').forEach(input => {
                input.addEventListener('input', updateTotals);
            });

            // Form submission
            form.addEventListener('submit', handleFormSubmit);

            // Add scroll shadow effect
            const tableContainer = document.querySelector('.table-sticky-metronic');
            if (tableContainer) {
                tableContainer.addEventListener('scroll', handleTableScroll);
            }

            setTimeout(() => {
                applyAutoColorSelectionToAllRows();
            }, 500);
        }

        function normalizeWarnaName(warna) {
            if (!warna) return 'PUTIH';
            
            const normalized = warna.toUpperCase().trim();
            
            // Handle variations
            const variations = {
                'M-71': 'M71',
                'M-81': 'M81',
                'M 71': 'M71',
                'M 81': 'M81'
            };
            
            return variations[normalized] || normalized;
        }

        // LAMA: Handle parent kebutuhan change with percentage distribution
        function handleParentKebutuhanChange(event) {
            const input = event.target;
            const parentRow = input.closest('tr');
            const totalKebutuhan = parseFloat(input.value) || 0;
            
            const parentArtikelCode = parentRow.getAttribute('data-artikel');
            const parentBenangWarna = parentRow.getAttribute('data-benang-warna');
            
            // Cek apakah artikel ini memiliki child rows
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
            if (childRows.length > 0) {
                // Jika memiliki child rows, jangan proses di sini
                // Biarkan modal yang handle
                return;
            }
            
            if (totalKebutuhan <= 0) {
                resetRowCalculations(parentRow);
                updateTotals();
                return;
            }

            // Handle parent row color selection and calculation untuk artikel tanpa child
            handleKebutuhanChangeWithColorSelection(event);
            updateTotals();
        }

        // LAMA: Distribute kebutuhan to child rows based on color percentages
        function distributeKebutuhanToChildren(parentArtikelCode, parentBenangWarna, totalKebutuhan) {
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
            if (childRows.length === 0) return;

            // Get parent row to check if it's expanded
            const parentRow = document.querySelector(`tr[data-artikel="${parentArtikelCode}"][data-benang-warna="${parentBenangWarna}"]`);
            const isExpanded = parentRow?.querySelector('.expand-icon.expanded');
            
            if (!isExpanded) return;

            // PERBAIKAN: Parent row juga harus mendapat perhitungan berdasarkan persentase warna benangnya
            const parentPercentage = colorPercentages[parentBenangWarna.toUpperCase()] || 100;
            const parentKebutuhan = (totalKebutuhan * parentPercentage) / 100;
            
            // Update parent row kebutuhan input
            const parentKebutuhanInput = parentRow.querySelector('.kebutuhan-input');
            if (parentKebutuhanInput) {
                parentKebutuhanInput.value = parentKebutuhan;
                
                // Auto-set color selection untuk parent jika belum ada
                const parentUniqueKey = `${parentArtikelCode}_${parentBenangWarna}`;
                if (!colorSelections[parentUniqueKey]) {
                    colorSelections[parentUniqueKey] = getDefaultColorSelection(parentBenangWarna);
                }
                
                // Calculate parent row
                calculateRowValuesWithColors(parentRow, parentKebutuhan, colorSelections[parentUniqueKey]);
                updateColorIndicator(parentUniqueKey, colorSelections[parentUniqueKey]);
            }

            // Distribute to child rows
            childRows.forEach(childRow => {
                if (childRow.style.display === 'none') return;

                const childBenangWarna = childRow.getAttribute('data-benang-warna');
                const childArtikelCode = childRow.getAttribute('data-artikel');
                const childKebutuhanInput = childRow.querySelector('.child-kebutuhan');
                
                if (childKebutuhanInput && childBenangWarna) {
                    const percentage = colorPercentages[childBenangWarna.toUpperCase()] || 0;
                    const childKebutuhan = (totalKebutuhan * percentage) / 100;
                    
                    childKebutuhanInput.value = childKebutuhan;
                    
                    // Auto-set color selection untuk child
                    const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                    if (!colorSelections[childUniqueKey]) {
                        colorSelections[childUniqueKey] = getDefaultColorSelection(childBenangWarna);
                    }
                    
                    // Calculate child row
                    calculateRowValuesWithColors(childRow, childKebutuhan, colorSelections[childUniqueKey]);
                    updateColorIndicator(childUniqueKey, colorSelections[childUniqueKey]);
                }
            });
        }

        // LAMA: Handle child color selection and calculation
        function handleChildColorSelectionAndCalculation(childRow, kebutuhan) {
            const childArtikelCode = childRow.getAttribute('data-artikel');
            const childBenangWarna = childRow.getAttribute('data-benang-warna');
            const uniqueKey = `${childArtikelCode}_${childBenangWarna}`;
            
            if (kebutuhan <= 0) {
                resetRowCalculations(childRow);
                return;
            }

            // MODIFIKASI: Auto-set color selection jika belum ada
            if (!colorSelections[uniqueKey]) {
                colorSelections[uniqueKey] = getDefaultColorSelection(childBenangWarna);
                saveColorSelections();
            }

            // Calculate dengan color selection
            calculateRowValuesWithColors(childRow, kebutuhan, colorSelections[uniqueKey]);
            updateColorIndicator(uniqueKey, colorSelections[uniqueKey]);
        }

        // LAMA: Reset all child rows
        function resetAllChildRows(parentArtikelCode, parentBenangWarna) {
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
            childRows.forEach(childRow => {
                const childKebutuhanInput = childRow.querySelector('.child-kebutuhan');
                if (childKebutuhanInput) {
                    childKebutuhanInput.value = 0;
                }
                resetRowCalculations(childRow);
            });
        }

        // MODIFIKASI: Handle child kebutuhan change (prevent direct editing, show info)
        function handleChildKebutuhanChange(event) {
            const input = event.target;
            const childRow = input.closest('tr');
            
            // Show info that child kebutuhan is auto-calculated
            Swal.fire({
                icon: 'info',
                title: 'Informasi',
                text: 'Kebutuhan child row dihitung otomatis berdasarkan persentase dari parent row.',
                timer: 2000,
                showConfirmButton: false
            });
            
            // Revert to calculated value
            const parentArtikelCode = childRow.getAttribute('data-parent');
            const parentBenangWarna = childRow.getAttribute('data-parent-benang');
            const parentRow = document.querySelector(`tr[data-artikel="${parentArtikelCode}"][data-benang-warna="${parentBenangWarna}"]`);
            
            if (parentRow) {
                const parentKebutuhan = parseFloat(parentRow.querySelector('.kebutuhan-input').value) || 0;
                const childBenangWarna = childRow.getAttribute('data-benang-warna');
                const childArtikelCode = childRow.getAttribute('data-artikel');
                
                // Check if this child is the same as parent
                const isParentColor = (childArtikelCode === parentArtikelCode && childBenangWarna === parentBenangWarna);
                
                if (isParentColor) {
                    input.value = parentKebutuhan;
                } else {
                    const percentage = colorPercentages[childBenangWarna.toUpperCase()] || 0;
                    const calculatedKebutuhan = (parentKebutuhan * percentage) / 100;
                    input.value = calculatedKebutuhan;
                }
            }
        }

        // MODIFIKASI: Handle row expansion with percentage distribution
        function handleRowExpansion(event) {
            const icon = event.target;
            const artikelCode = icon.getAttribute('data-artikel');
            const benangWarna = icon.getAttribute('data-benang-warna');
            const childRows = document.querySelectorAll(`tr[data-parent="${artikelCode}"][data-parent-benang="${benangWarna}"]`);

            if (icon.classList.contains('expanded')) {
                // Collapse
                icon.classList.remove('expanded');
                childRows.forEach(row => {
                    row.style.display = 'none';
                    // Disable child inputs
                    const inputs = row.querySelectorAll('input');
                    inputs.forEach(input => {
                        input.disabled = true;
                    });
                });
            } else {
                // Expand
                icon.classList.add('expanded');
                childRows.forEach(row => {
                    row.style.display = '';
                    // Enable child inputs
                    const inputs = row.querySelectorAll('input');
                    inputs.forEach(input => {
                        input.disabled = false;
                    });
                });

                // Get parent kebutuhan and distribute
                const parentRow = document.querySelector(`tr[data-artikel="${artikelCode}"][data-benang-warna="${benangWarna}"]`);
                const parentKebutuhan = parseFloat(parentRow?.querySelector('.kebutuhan-input')?.value) || 0;
                
                if (parentKebutuhan > 0) {
                    distributeKebutuhanToChildren(artikelCode, benangWarna, parentKebutuhan);
                }
                
                // Add color indicators to child rows if not already added
                setTimeout(() => {
                    addChildColorSelectionIndicators(artikelCode, benangWarna);
                }, 100);
            }
        }

        // MODIFIKASI: Create percentage info display
        function createPercentageInfoDisplay() {
            const infoHTML = `
                <div class="alert alert-info mt-3">
                    <h6><i class="fas fa-info-circle me-2"></i>Pembagian Persentase Kebutuhan Berdasarkan Warna Benang:</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <span class="badge bg-dark me-2">HITAM</span> 50%
                        </div>
                        <div class="col-md-4">
                            <span class="badge bg-secondary me-2">M71</span> 25%
                        </div>
                        <div class="col-md-4">
                            <span class="badge bg-secondary me-2">M81</span> 25%
                        </div>
                    </div>
                    <small class="mt-2 d-block">
                        <strong>Catatan:</strong> Kebutuhan child rows akan dihitung otomatis berdasarkan persentase di atas, 
                        kecuali untuk warna benang yang sama dengan parent row (akan menggunakan nilai penuh).
                    </small>
                </div>
            `;
            
            // Insert after card header
            const cardBody = document.querySelector('.card-body');
            if (cardBody) {
                cardBody.insertAdjacentHTML('afterbegin', infoHTML);
            }
        }

        // MODIFIKASI: Enhanced form validation to handle percentage distribution
        function validateFormBeforeSubmit() {
            const rows = document.querySelectorAll('.parent-row, tr:not(.parent-row):not([style*="display: none"])');
            let hasValidData = false;
            let missingColorSelections = [];
            let zeroKebutuhanItems = [];
            
            rows.forEach(row => {
                const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                let kebutuhanValue = kebutuhanInput?.value;
                
                // Handle null/empty/undefined values - set to 0
                if (kebutuhanValue === null || kebutuhanValue === undefined || kebutuhanValue === '' || kebutuhanValue === 'null') {
                    kebutuhanValue = '0';
                    if (kebutuhanInput) {
                        kebutuhanInput.value = '0';
                    }
                }
                
                const kebutuhan = parseFloat(kebutuhanValue) || 0;
                const artikelCode = row.getAttribute('data-artikel') || row.querySelector('input[name*="[artikel_code]"]')?.value;
                
                // Only process rows that have artikel code (valid items)
                if (artikelCode) {
                    // Accept any kebutuhan >= 0 (including 0)
                    if (kebutuhan >= 0) {
                        hasValidData = true;
                        
                        // Collect items with zero kebutuhan for confirmation
                        if (kebutuhan === 0) {
                            zeroKebutuhanItems.push(artikelCode);
                        }
                        
                        // Check color selection for items with kebutuhan > 0
                        const benangWarna = row.getAttribute('data-benang-warna') || row.querySelector('input[name*="[benang_warna]"]')?.value;
                        
                        if (benangWarna) {
                            const uniqueKey = `${artikelCode}_${benangWarna}`;
                            // Only require color selection for items with kebutuhan > 0
                            if (kebutuhan > 0 && !colorSelections[uniqueKey]) {
                                missingColorSelections.push(`${artikelCode} (${benangWarna})`);
                            }
                        }
                    } else {
                        // If kebutuhan is negative, show error
                        Swal.fire({
                            icon: 'error',
                            title: 'Data Tidak Valid',
                            text: `Artikel ${artikelCode} memiliki nilai kebutuhan negatif (${kebutuhan}). Nilai kebutuhan harus >= 0.`,
                            confirmButtonText: 'OK'
                        });
                        return false;
                    }
                }
            });

            // Validation checks remain the same
            if (!hasValidData) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Tidak Valid',
                    text: 'Tidak ada data valid yang dapat disimpan. Pastikan ada minimal satu artikel dengan data yang lengkap.',
                    confirmButtonText: 'OK'
                });
                return false;
            }

            // Show confirmation for items with zero kebutuhan
            if (zeroKebutuhanItems.length > 0) {
                return new Promise((resolve) => {
                    Swal.fire({
                        icon: 'question',
                        title: 'Konfirmasi Penyimpanan',
                        html: `Artikel berikut memiliki kebutuhan = 0:<br><br><b>${zeroKebutuhanItems.join(', ')}</b><br><br>Tetap simpan data ini?`,
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Simpan',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Check color selections after confirmation
                            if (missingColorSelections.length > 0) {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Pilihan Warna Belum Lengkap',
                                    html: `Artikel berikut belum memiliki pilihan warna:<br><br>${missingColorSelections.join('<br>')}`,
                                    confirmButtonText: 'OK'
                                });
                                resolve(false);
                            } else {
                                resolve(true);
                            }
                        } else {
                            resolve(false);
                        }
                    });
                });
            }

            // Check missing color selections for regular flow
            if (missingColorSelections.length > 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilihan Warna Belum Lengkap',
                    html: `Artikel berikut belum memiliki pilihan warna:<br><br>${missingColorSelections.join('<br>')}`,
                    confirmButtonText: 'OK'
                });
                return false;
            }

            return true;
        }

        // TAMBAHAN: Function to update percentage configuration
        function updateColorPercentage(color, percentage) {
            colorPercentages[color.toUpperCase()] = percentage;
            
            // Recalculate all expanded child rows
            document.querySelectorAll('.expand-icon.expanded').forEach(icon => {
                const artikelCode = icon.getAttribute('data-artikel');
                const benangWarna = icon.getAttribute('data-benang-warna');
                const parentRow = icon.closest('tr');
                const parentKebutuhan = parseFloat(parentRow.querySelector('.kebutuhan-input').value) || 0;
                
                if (parentKebutuhan > 0) {
                    distributeKebutuhanToChildren(artikelCode, benangWarna, parentKebutuhan);
                }
            });
            
            updateTotals();
        }

        // TAMBAHAN: Debug function for percentage distribution
        function debugPercentageDistribution() {
            console.log('Color Percentages:', colorPercentages);
            
            document.querySelectorAll('.parent-row').forEach(parentRow => {
                const artikelCode = parentRow.getAttribute('data-artikel');
                const benangWarna = parentRow.getAttribute('data-benang-warna');
                const kebutuhan = parentRow.querySelector('.kebutuhan-input').value;
                
                console.log(`Parent: ${artikelCode} (${benangWarna}) - Kebutuhan: ${kebutuhan}`);
                
                const childRows = document.querySelectorAll(`tr[data-parent="${artikelCode}"][data-parent-benang="${benangWarna}"]`);
                childRows.forEach(childRow => {
                    const childBenang = childRow.getAttribute('data-benang-warna');
                    const childKebutuhan = childRow.querySelector('.child-kebutuhan')?.value;
                    const percentage = colorPercentages[childBenang?.toUpperCase()] || 0;
                    console.log(`  Child: ${childBenang} - Kebutuhan: ${childKebutuhan} (${percentage}%)`);
                });
            });
        }

        // Initialize percentage info display
        createPercentageInfoDisplay();

        // Make functions globally available
        window.updateColorPercentage = updateColorPercentage;
        window.debugPercentageDistribution = debugPercentageDistribution;

        // ... (rest of the existing functions remain the same)
        // Include all other existing functions here without modification:
        // - handleTableScroll
        // - createColorSelectionModal
        // - addBeratGrSyncListener
        // - handleKebutuhanChangeWithColorSelection
        // - showColorSelectionModal
        // - confirmColorSelection
        // - calculateRowValuesWithColors
        // - resetRowCalculations
        // - handleParentChildSync
        // - syncChildValuesWithParent
        // - updateRowDisplayValues
        // - addCalculatedHiddenInputs
        // - updateTotals
        // - handleFormSubmit
        // - ensureBeratGrInputs
        // - etc.

        function handleTableScroll(event) {
            const container = event.target;
            const thead = container.querySelector('thead');
            
            if (container.scrollTop > 0) {
                thead.classList.add('scrolled');
            } else {
                thead.classList.remove('scrolled');
            }
        }

        function createColorSelectionModal() {
            const modalHTML = `
                <div class="modal fade" id="colorSelectionModal" tabindex="-1" aria-labelledby="colorSelectionModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="colorSelectionModalLabel">Pilih Warna Komponen</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-4">
                                    <h6 class="fw-bold text-primary mb-3">Artikel: <span id="selectedArtikel"></span></h6>
                                    <p class="text-muted mb-3">Pilih Warna Komponen yang akan digunakan untuk artikel ini:</p>
                                </div>
                                
                                <!-- TAMBAHAN: Info auto-selection -->
                                <div class="alert alert-info mb-4">
                                    <h6><i class="fas fa-info-circle me-2"></i>Aturan Auto-Selection:</h6>
                                    <ul class="mb-0">
                                        <li><strong>Benang HITAM</strong> → Komponen Hitam</li>
                                        <li><strong>Benang M71/M81</strong> → Komponen Putih</li>
                                        <li><strong>Benang Lainnya</strong> → Komponen Putih (default)</li>
                                    </ul>
                                </div>
                                
                                <div class="row justify-content-center">
                                    <div class="col-md-8">
                                        <div class="card border-primary">
                                            <div class="card-header bg-light text-center">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-palette text-primary me-2"></i>
                                                    Warna Komponen (Spandex & Karet)
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <div class="col-6">
                                                        <div class="form-check mb-3">
                                                            <input class="form-check-input material-radio" type="radio" name="material_color" value="putih" id="materialPutih">
                                                            <label class="form-check-label d-flex align-items-center" for="materialPutih">
                                                                <div>
                                                                    <div class="fw-semibold">Putih</div>
                                                                    <small class="text-muted">Spandex & Karet Putih</small>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-6">
                                                        <div class="form-check mb-3">
                                                            <input class="form-check-input material-radio" type="radio" name="material_color" value="hitam" id="materialHitam">
                                                            <label class="form-check-label d-flex align-items-center" for="materialHitam">
                                                                <div>
                                                                    <div class="fw-semibold">Hitam</div>
                                                                    <small class="text-muted">Spandex & Karet Hitam</small>
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <strong>Catatan:</strong> Pilihan sudah diatur otomatis berdasarkan warna benang. 
                                        Anda dapat mengubahnya jika diperlukan.
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="button" class="btn btn-primary" id="confirmColorSelection">Konfirmasi</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Insert modal into body
            document.body.insertAdjacentHTML('beforeend', modalHTML);

            // Initialize modal event listeners
            document.getElementById('confirmColorSelection').addEventListener('click', confirmColorSelection);
        }

        function applyAutoColorSelectionToAllRows() {
            const allRows = document.querySelectorAll('.parent-row, tr:not(.parent-row):not([style*="display: none"])');
            
            allRows.forEach(row => {
                const artikelCode = row.getAttribute('data-artikel');
                const benangWarna = row.getAttribute('data-benang-warna');
                
                if (artikelCode && benangWarna) {
                    const uniqueKey = `${artikelCode}_${benangWarna}`;
                    
                    // Auto-set jika belum ada
                    if (!colorSelections[uniqueKey]) {
                        colorSelections[uniqueKey] = getDefaultColorSelection(benangWarna);
                        updateColorIndicator(uniqueKey, colorSelections[uniqueKey]);
                    }
                }
            });
            
            saveColorSelections();
        }

        function addBeratGrSyncListener() {
            // Monitor perubahan pada input yang mungkin mempengaruhi berat_gr
            document.addEventListener('input', function(event) {
                const target = event.target;
                
                // Jika yang berubah adalah kebutuhan input, pastikan berat_gr tetap tersimpan
                if (target.classList.contains('kebutuhan-input') || target.classList.contains('child-kebutuhan')) {
                    const row = target.closest('tr');
                    const beratGrInput = row.querySelector('input[name*="[berat_gr]"]');
                    
                    if (beratGrInput && (!beratGrInput.value || beratGrInput.value === '0')) {
                        // Re-populate berat_gr value
                        const beratValue = parseFloat(target.getAttribute('data-berat')) || 
                                        parseFloat(row.querySelector('.berat-value')?.textContent) ||
                                        parseFloat(row.getAttribute('data-berat-gr')) || 0;
                        
                        if (beratValue > 0) {
                            beratGrInput.value = beratValue;
                        }
                    }
                }
            });
        }

        // Poin-poin yang perlu dimodifikasi pada JavaScript MPS Create View:

        function getDefaultColorSelection(benangWarna) {
            const warna = normalizeWarnaName(benangWarna);
            
            if (warna === 'HITAM') {
                return {
                    spx_putih: false,
                    spx_hitam: true,
                    karet_putih: false,
                    karet_hitam: true
                };
            } else if (warna === 'M71' || warna === 'M81') {
                return {
                    spx_putih: true,
                    spx_hitam: false,
                    karet_putih: true,
                    karet_hitam: false
                };
            }
            
            // Default untuk warna lain (putih)
            return {
                spx_putih: true,
                spx_hitam: false,
                karet_putih: true,
                karet_hitam: false
            };
        }


        // MODIFIKASI 2: Update fungsi handleKebutuhanChangeWithColorSelection untuk auto-set warna
        function handleKebutuhanChangeWithColorSelection(event) {
            const input = event.target;
            const row = input.closest('tr');
            const kebutuhan = parseFloat(input.value) || 0;
            
            if (kebutuhan <= 0) {
                resetRowCalculations(row);
                updateTotals();
                return;
            }

            // Get artikel information
            let artikelCode, benangWarna, uniqueKey;
            
            if (row.classList.contains('parent-row')) {
                const artikelCodeInput = row.querySelector('input[name*="[artikel_code]"]');
                const benangWarnaInput = row.querySelector('input[name*="[benang_warna]"]');
                artikelCode = artikelCodeInput?.value;
                benangWarna = benangWarnaInput?.value;
            } else {
                artikelCode = row.getAttribute('data-artikel');
                benangWarna = row.getAttribute('data-benang-warna');
                
                if (!artikelCode || !benangWarna) {
                    const artikelCodeInput = row.querySelector('input[name*="[artikel_code]"]');
                    const benangWarnaInput = row.querySelector('input[name*="[benang_warna]"]');
                    artikelCode = artikelCodeInput?.value;
                    benangWarna = benangWarnaInput?.value;
                }
            }
            
            if (!artikelCode || !benangWarna) return;

            uniqueKey = `${artikelCode}_${benangWarna}`;

            // MODIFIKASI: Auto-set color selection berdasarkan warna benang
            if (!colorSelections[uniqueKey]) {
                colorSelections[uniqueKey] = getDefaultColorSelection(benangWarna);
                saveColorSelections();
            }

            // Calculate dengan color selection (existing atau auto-set)
            calculateRowValuesWithColors(row, kebutuhan, colorSelections[uniqueKey]);
            updateColorIndicator(uniqueKey, colorSelections[uniqueKey]);
            updateTotals();
        }

        function showColorSelectionModal(artikelCode, benangWarna, kebutuhan, row) {
            const modalElement = document.getElementById('colorSelectionModal');
            const modal = new bootstrap.Modal(modalElement);
            const artikelSpan = document.getElementById('selectedArtikel');
            
            // Set artikel name
            artikelSpan.textContent = `${artikelCode} (${benangWarna})`;
            
            // Reset radio buttons
            document.querySelectorAll('#colorSelectionModal input[type="radio"]').forEach(radio => {
                radio.checked = false;
            });

            // Store current context
            modalElement.currentContext = {
                artikelCode: artikelCode,
                benangWarna: benangWarna,
                kebutuhan: kebutuhan,
                row: row
            };

            // Show modal
            modal.show();
        }

        function confirmColorSelection() {
            const modalElement = document.getElementById('colorSelectionModal');
            const modal = bootstrap.Modal.getInstance(modalElement);
            const context = modalElement.currentContext;
            
            if (!context) return;

            // Get selected color
            const materialColor = document.querySelector('input[name="material_color"]:checked');

            if (!materialColor) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilihan Tidak Valid',
                    text: 'Silakan pilih salah satu Warna Komponen.',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Create color selection object
            const selectedColors = {
                spx_putih: materialColor.value === 'putih',
                spx_hitam: materialColor.value === 'hitam',
                karet_putih: materialColor.value === 'putih',
                karet_hitam: materialColor.value === 'hitam'
            };

            // Store color selection
            const uniqueKey = `${context.artikelCode}_${context.benangWarna}`;
            colorSelections[uniqueKey] = selectedColors;

            // Calculate dengan selected colors
            calculateRowValuesWithColors(context.row, context.kebutuhan, selectedColors);
            
            updateTotals();
            updateColorIndicator(uniqueKey, selectedColors);
            saveColorSelections();

            // Close modal
            closeModalProperly(modal, modalElement);

            // Show success message
            setTimeout(() => {
                showColorSelectionSummary(context.artikelCode, selectedColors);
            }, 300);
        }

        function closeModalProperly(modal, modalElement) {
            // Hide modal
            modal.hide();

            // Wait for modal to hide completely
            modalElement.addEventListener('hidden.bs.modal', function(event) {
                // Remove any remaining backdrop
                const backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(backdrop => backdrop.remove());
                
                // Reset body classes and styles
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
                document.body.style.removeProperty('overflow');
                document.body.style.removeProperty('padding-right');
                
                // Clear context
                modalElement.currentContext = null;
            }, { once: true });
        }

        function showColorSelectionSummary(artikelCode, selectedColors) {
            const selectedColor = selectedColors.spx_putih ? 'Putih' : 'Hitam';

            const toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });

            toast.fire({
                icon: 'success',
                title: `${artikelCode}`,
                html: `<small>Menggunakan Material: ${selectedColor}</small>`
            });
        }

        function calculateRowValuesWithColors(row, kebutuhan, selectedColors) {
            // PERBAIKAN: Cari berat_gr dari berbagai sumber yang mungkin
            const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
            
            // ... existing code untuk mendapatkan beratGr ...
            let beratGr = parseFloat(kebutuhanInput?.getAttribute('data-berat'));
            
            if (!beratGr || beratGr <= 0) {
                const beratSpan = row.querySelector('.berat-value');
                beratGr = parseFloat(beratSpan?.textContent);
            }
            
            if (!beratGr || beratGr <= 0) {
                const beratInput = row.querySelector('input[name*="[berat_gr]"]');
                beratGr = parseFloat(beratInput?.value);
            }
            
            if (!beratGr || beratGr <= 0) {
                beratGr = parseFloat(row.getAttribute('data-berat-gr'));
            }

            if (!beratGr || beratGr <= 0 || kebutuhan <= 0) {
                console.warn(`Invalid berat_gr (${beratGr}) or kebutuhan (${kebutuhan}) for row`, row);
                resetRowCalculations(row);
                return;
            }

            // Calculate base values
            const acuanBerat = ((beratGr * 25.2) * kebutuhan) / 1000;
            const benangBerat = (acuanBerat / 100) * 75;

            // Calculate color-specific values
            const spxPutih = selectedColors.spx_putih ? (acuanBerat / 100) * 20 : 0;
            const spxHitam = selectedColors.spx_hitam ? (acuanBerat / 100) * 20 : 0;
            const karetPutih = selectedColors.karet_putih ? (acuanBerat / 100) * 5 : 0;
            const karetHitam = selectedColors.karet_hitam ? (acuanBerat / 100) * 5 : 0;

            // MODIFIKASI BARU: Hitung field tambahan dengan aturan baru
            let hangtag = 0, hanger = 0, plastik = 0, pack = 0, struk = 0, penjepitAlumunium = 'tidak';

            const isParentRow = row.classList.contains('parent-row');
            const artikelCode = row.getAttribute('data-artikel') || row.querySelector('input[name*="[artikel_code]"]')?.value;

            if (isParentRow) {
                // TAMBAHKAN VALIDASI PSH DI SINI
                const isPSHArtikel = artikelCode && artikelCode.toUpperCase().includes('PSH');
                
                const parentBenangWarna = row.getAttribute('data-benang-warna');
                const childRows = document.querySelectorAll(`tr[data-parent="${artikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
                const hasChildRows = childRows.length > 0;
                
                if (hasChildRows) {
                    const distributionTotal = row.dataset.distributionTotal ? 
                        parseFloat(row.dataset.distributionTotal) : kebutuhan;
                    
                    hangtag = distributionTotal * 12;
                    hanger = distributionTotal * 12;
                    plastik = distributionTotal * 12;
                    pack = distributionTotal;
                    // UBAH BAGIAN INI: Tambahkan kondisi PSH
                    struk = isPSHArtikel ? distributionTotal * 12 : 0;
                } else {
                    hangtag = kebutuhan * 12;
                    hanger = kebutuhan * 12;
                    plastik = kebutuhan * 12;
                    pack = kebutuhan;
                    // UBAH BAGIAN INI: Tambahkan kondisi PSH
                    struk = isPSHArtikel ? kebutuhan * 12 : 0;
                }
                
                penjepitAlumunium = kebutuhan > 0 ? 'tidak' : 'tidak';
            }

            const calculated = {
                acuan_berat: acuanBerat,
                benang_berat: benangBerat,
                spx_pth: spxPutih,
                spx_htm: spxHitam,
                krt_pth: karetPutih,
                krt_htm: karetHitam,
                hangtag: hangtag,
                hanger: hanger,
                plastik: plastik,
                pack: pack,
                struk: struk,
                penjepit_alumunium: penjepitAlumunium
            };

            // Update display values in the row
            updateRowDisplayValues(row, calculated);

            // Store color selection in row data
            row.dataset.colorSelection = JSON.stringify(selectedColors);
        }

        function resetRowCalculations(row) {
            // Cek apakah ini parent-row
            const isParentRow = row.classList.contains('parent-row');
            
            const resetValues = {
                acuan_berat: 0,
                benang_berat: 0,
                spx_pth: 0,
                spx_htm: 0,
                krt_pth: 0,
                krt_htm: 0,
                hangtag: isParentRow ? 0 : 0,
                hanger: isParentRow ? 0 : 0,
                plastik: isParentRow ? 0 : 0,
                pack: isParentRow ? 0 : 0,
                struk: isParentRow ? 0 : 0,
                penjepit_alumunium: isParentRow ? 'tidak' : ''
            };

            updateRowDisplayValues(row, resetValues);
            delete row.dataset.colorSelection;
            // MODIFIKASI BARU: Hapus juga distributionTotal saat reset
            delete row.dataset.distributionTotal;
        }

        function handleParentChildSync(parentRow, kebutuhan) {
            if (!parentRow.classList.contains('parent-row')) return;
            
            const parentArtikelCode = parentRow.getAttribute('data-artikel');
            const parentBenangWarna = parentRow.getAttribute('data-benang-warna');

            // Update child values if expanded
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            childRows.forEach(childRow => {
                if (childRow.style.display !== 'none') {
                    const childKebutuhan = childRow.querySelector('.child-kebutuhan');
                    if (childKebutuhan) {
                        childKebutuhan.value = kebutuhan;
                        
                        const childArtikelCode = childRow.getAttribute('data-artikel');
                        const childBenangWarna = childRow.getAttribute('data-benang-warna');
                        const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                        
                        // Hitung untuk child dengan field tambahan dikosongkan
                        if (colorSelections[childUniqueKey]) {
                            calculateRowValuesWithColors(childRow, kebutuhan, colorSelections[childUniqueKey]);
                            childRow.dataset.colorSelection = JSON.stringify(colorSelections[childUniqueKey]);
                        } else {
                            resetRowCalculations(childRow);
                        }
                    }
                }
            });
        }

        function syncChildValuesWithParent(parentArtikelCode, parentBenangWarna) {
            const parentRow = document.querySelector(`tr[data-artikel="${parentArtikelCode}"][data-benang-warna="${parentBenangWarna}"]`);
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);

            if (parentRow) {
                const parentKebutuhan = parentRow.querySelector('.kebutuhan-input').value;
                const parentMinStock = parentRow.querySelector('.min-stock-input').value;

                childRows.forEach(row => {
                    const childKebutuhan = row.querySelector('.child-kebutuhan');
                    const childMinStock = row.querySelector('.child-min-stock');

                    if (childKebutuhan) {
                        childKebutuhan.value = parentKebutuhan;
                        
                        const childArtikelCode = row.getAttribute('data-artikel');
                        const childBenangWarna = row.getAttribute('data-benang-warna');
                        const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                        
                        // Hitung untuk child-row dengan field tambahan dikosongkan
                        if (colorSelections[childUniqueKey]) {
                            calculateRowValuesWithColors(row, parseFloat(parentKebutuhan), colorSelections[childUniqueKey]);
                            row.dataset.colorSelection = JSON.stringify(colorSelections[childUniqueKey]);
                        } else {
                            resetRowCalculations(row);
                        }
                    }
                    if (childMinStock) childMinStock.value = parentMinStock;
                });
            }
        }

        function updateRowDisplayValues(row, calculated) {
            const isParentRow = row.classList.contains('parent-row');
            const artikelCode = row.getAttribute('data-artikel') || row.querySelector('input[name*="[artikel_code]"]')?.value;
            // TAMBAHKAN VALIDASI PSH
            const isPSHArtikel = artikelCode && artikelCode.toUpperCase().includes('PSH');
            
            
            // Update calculated values with visual indicators
            const updates = {
                'acuan-berat': calculated.acuan_berat,
                'benang-berat': calculated.benang_berat,
                'spx-putih': calculated.spx_pth,
                'spx-hitam': calculated.spx_htm,
                'karet-putih': calculated.krt_pth,
                'karet-hitam': calculated.krt_htm
            };

            // MODIFIKASI: Tambahkan field tambahan dengan kondisi parent/child dan PSH
            if (isParentRow) {
                updates['hangtag'] = calculated.hangtag;
                updates['hanger'] = calculated.hanger;
                updates['plastik'] = calculated.plastik;
                updates['pack'] = calculated.pack;
                // UBAH BAGIAN INI: Kondisional berdasarkan PSH
                updates['struk'] = isPSHArtikel ? calculated.struk : 0;
                updates['penjepit-alumunium'] = calculated.penjepit_alumunium;
            } else {
                // Untuk child-row, kosongkan display
                updates['hangtag'] = 0;
                updates['hanger'] = 0;
                updates['plastik'] = 0;
                updates['pack'] = 0;
                updates['struk'] = 0;
                updates['penjepit-alumunium'] = '';
            }

            Object.entries(updates).forEach(([className, value]) => {
                const span = row.querySelector(`.${className}`);
                if (span) {
                    if (className === 'penjepit-alumunium') {
                        // Handle string values untuk penjepit_alumunium
                        const displayValue = isParentRow ? value : '-';
                        span.textContent = displayValue;
                        
                        if (isParentRow && value === 'ya') {
                            span.classList.add('text-success', 'fw-bold');
                            span.classList.remove('text-muted');
                        } else if (isParentRow && value === 'tidak') {
                            span.classList.add('text-muted');
                            span.classList.remove('text-success', 'fw-bold');
                        } else {
                            span.classList.add('text-muted');
                            span.classList.remove('text-success', 'fw-bold');
                        }
                    } else {
                        // Handle numeric values
                        const numericValue = parseFloat(value) || 0;
                        let displayValue;
                        
                        if (!isParentRow && ['hangtag', 'hanger', 'plastik', 'pack', 'struk'].includes(className)) {
                            displayValue = '-';
                        } else {
                            displayValue = numericValue.toFixed(2);
                        }
                        
                        span.textContent = displayValue;
                        
                        // PERBAIKAN: Hapus kondisi khusus untuk PSH struk
                        // Add visual indicator for active values
                        if (isParentRow && numericValue > 0) {
                            span.classList.add('text-success', 'fw-bold');
                            span.classList.remove('text-muted', 'text-warning');
                        } else {
                            span.classList.add('text-muted');
                            span.classList.remove('text-success', 'fw-bold', 'text-warning');
                        }
                    }
                }
            });

            // Store calculated values in hidden inputs for form submission
            addCalculatedHiddenInputs(row, calculated);
        }

        function addCalculatedHiddenInputs(row, calculated) {
            const artikelInput = row.querySelector('input[name*="[artikel_code]"]');
            if (!artikelInput) return;

            const namePrefix = artikelInput.name.replace('[artikel_code]', '');
            const isParentRow = row.classList.contains('parent-row');
            const artikelCode = row.getAttribute('data-artikel') || row.querySelector('input[name*="[artikel_code]"]')?.value;
            // TAMBAHKAN VALIDASI PSH
            const isPSHArtikel = artikelCode && artikelCode.toUpperCase().includes('PSH');
            
            // Remove existing calculated hidden inputs KECUALI berat_gr
            const existingInputs = row.querySelectorAll(`
                input[name*="[acuan_berat]"], 
                input[name*="[benang_berat]"], 
                input[name*="[spx_pth]"], 
                input[name*="[spx_htm]"], 
                input[name*="[krt_pth]"], 
                input[name*="[krt_htm]"],
                input[name*="[hangtag]"],
                input[name*="[hanger]"],
                input[name*="[plastik]"],
                input[name*="[pack]"],
                input[name*="[struk]"],
                input[name*="[penjepit_alumunium]"]
            `);
            existingInputs.forEach(input => input.remove());

            // Pastikan berat_gr tetap ada
            let beratGrInput = row.querySelector('input[name*="[berat_gr]"]');
            if (!beratGrInput) {
                beratGrInput = document.createElement('input');
                beratGrInput.type = 'hidden';
                beratGrInput.name = `${namePrefix}[berat_gr]`;
                row.appendChild(beratGrInput);
            }
            
            // Set nilai berat_gr
            let beratGrValue = parseFloat(beratGrInput.value);
            if (!beratGrValue || beratGrValue <= 0) {
                const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                beratGrValue = parseFloat(kebutuhanInput?.getAttribute('data-berat')) || 
                            parseFloat(row.querySelector('.berat-value')?.textContent) ||
                            parseFloat(row.getAttribute('data-berat-gr')) || 0;
            }
            beratGrInput.value = beratGrValue;

            // Create hidden inputs dengan kondisi parent/child
           const fields = {
                'acuan_berat': calculated.acuan_berat,
                'benang_berat': calculated.benang_berat,
                'spx_pth': calculated.spx_pth,
                'spx_htm': calculated.spx_htm,
                'krt_pth': calculated.krt_pth,
                'krt_htm': calculated.krt_htm
            };

            // MODIFIKASI: Tambahkan field tambahan hanya untuk parent-row
            if (isParentRow) {
                fields['hangtag'] = calculated.hangtag;
                fields['hanger'] = calculated.hanger;
                fields['plastik'] = calculated.plastik;
                fields['pack'] = calculated.pack;
                // UBAH BAGIAN INI: Kondisional berdasarkan PSH
                fields['struk'] = isPSHArtikel ? calculated.struk : 0;
                fields['penjepit_alumunium'] = calculated.penjepit_alumunium;
            } else {
                // Untuk child-row, set field tambahan ke nilai kosong/default
                fields['hangtag'] = 0;
                fields['hanger'] = 0;
                fields['plastik'] = 0;
                fields['pack'] = 0;
                fields['struk'] = 0;
                fields['penjepit_alumunium'] = '';
            }

            Object.entries(fields).forEach(([key, value]) => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = `${namePrefix}[${key}]`;
                
                // Handle different data types
                if (key === 'penjepit_alumunium') {
                    hiddenInput.value = value; // String value
                } else {
                    hiddenInput.value = parseFloat(value).toFixed(2); // Numeric value
                }
                
                row.appendChild(hiddenInput);
                
                console.log(`Created hidden input: ${hiddenInput.name} = ${hiddenInput.value}`);
            });
        }

        function updateTotals() {
            // Get all categories
            const categories = [...new Set(Array.from(document.querySelectorAll('.parent-row')).map(row => row.getAttribute('data-category')))];
            
            let grandTotals = {
                kebutuhan: 0,
                min_stock: 0,
                acuan_berat: 0,
                benang_berat: 0,
                spx_putih: 0,
                spx_hitam: 0,
                karet_putih: 0,
                karet_hitam: 0,
                // MODIFIKASI: Tambahkan total untuk field LAMA (hanya dari parent-row)
                hangtag: 0,
                hanger: 0,
                plastik: 0,
                pack: 0,
                struk: 0
            };

            categories.forEach(category => {
                // Hanya ambil parent rows untuk perhitungan field tambahan
                const parentRows = document.querySelectorAll(`tr.parent-row[data-category="${category}"]`);
                // Untuk field lain tetap include child rows yang visible
                const childRows = document.querySelectorAll(`tr.child-row[data-parent-category="${category}"]`);
                
                let categoryTotals = {
                    kebutuhan: 0,
                    min_stock: 0,
                    acuan_berat: 0,
                    benang_berat: 0,
                    spx_putih: 0,
                    spx_hitam: 0,
                    karet_putih: 0,
                    karet_hitam: 0,
                    hangtag: 0,
                    hanger: 0,
                    plastik: 0,
                    pack: 0,
                    struk: 0
                };

                // Hitung total dari parent dan child rows untuk field utama
                const allRows = [...parentRows, ...childRows];
                allRows.forEach(row => {
                    if (row.style.display === 'none') return;
                    
                    const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                    const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
                    
                    if (kebutuhan > 0) {
                        const artikelCode = row.getAttribute('data-artikel');
                        const benangWarna = row.getAttribute('data-benang-warna');
                        const uniqueKey = `${artikelCode}_${benangWarna}`;
                        
                        if (colorSelections[uniqueKey]) {
                            // Field utama dari semua rows
                            categoryTotals.kebutuhan += kebutuhan;
                            categoryTotals.min_stock += parseFloat(row.querySelector('.min-stock-input, .child-min-stock')?.value) || 0;
                            categoryTotals.acuan_berat += parseFloat(row.querySelector('.acuan-berat')?.textContent) || 0;
                            categoryTotals.benang_berat += parseFloat(row.querySelector('.benang-berat')?.textContent) || 0;
                            categoryTotals.spx_putih += parseFloat(row.querySelector('.spx-putih')?.textContent) || 0;
                            categoryTotals.spx_hitam += parseFloat(row.querySelector('.spx-hitam')?.textContent) || 0;
                            categoryTotals.karet_putih += parseFloat(row.querySelector('.karet-putih')?.textContent) || 0;
                            categoryTotals.karet_hitam += parseFloat(row.querySelector('.karet-hitam')?.textContent) || 0;
                        }
                    }
                });

                // MODIFIKASI: Hitung field tambahan hanya dari parent rows
                parentRows.forEach(row => {
                    if (row.style.display === 'none') return;
                    
                    const kebutuhanInput = row.querySelector('.kebutuhan-input');
                    const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
                    
                    if (kebutuhan > 0) {
                        const artikelCode = row.getAttribute('data-artikel');
                        const benangWarna = row.getAttribute('data-benang-warna');
                        const uniqueKey = `${artikelCode}_${benangWarna}`;
                        
                        if (colorSelections[uniqueKey]) {
                            categoryTotals.hangtag += parseFloat(row.querySelector('.hangtag')?.textContent) || 0;
                            categoryTotals.hanger += parseFloat(row.querySelector('.hanger')?.textContent) || 0;
                            categoryTotals.plastik += parseFloat(row.querySelector('.plastik')?.textContent) || 0;
                            categoryTotals.pack += parseFloat(row.querySelector('.pack')?.textContent) || 0;
                            categoryTotals.struk += parseFloat(row.querySelector('.struk')?.textContent) || 0;
                        }
                    }
                });

                // Add to grand totals
                Object.entries(categoryTotals).forEach(([key, value]) => {
                    grandTotals[key] += value;
                });
            });

            // Update display totals jika ada elemen display total
            // ... kode untuk update display total ...
        }

        async function handleFormSubmit(event) {
            event.preventDefault();
            
            try {
                // Validate form (this may return a Promise)
                const validationResult = validateFormBeforeSubmit();
                
                // Handle both synchronous and asynchronous validation
                const isValid = validationResult instanceof Promise ? await validationResult : validationResult;
                
                if (!isValid) {
                    return;
                }
                
                // Show loading state
                submitButton.setAttribute('data-kt-indicator', 'on');
                submitButton.disabled = true;

                // Prepare form data
                const formData = new FormData(form);
                
                // PERBAIKAN: Collect all items data dengan lebih teliti untuk berat_gr
                const itemsData = [];
                const rows = document.querySelectorAll('.parent-row, tr:not(.parent-row):not([style*="display: none"])');
                
                rows.forEach((row, index) => {
                    const artikelCode = row.getAttribute('data-artikel') || row.querySelector('input[name*="[artikel_code]"]')?.value;
                    
                    if (artikelCode) {
                        const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                        let kebutuhanValue = kebutuhanInput?.value;
                        
                        // Handle null/empty values
                        if (kebutuhanValue === null || kebutuhanValue === undefined || kebutuhanValue === '' || kebutuhanValue === 'null') {
                            kebutuhanValue = 0;
                        }
                        
                        // PERBAIKAN: Ambil berat_gr dari berbagai sumber dengan prioritas
                        let beratGr = 0;
                        
                        // Priority 1: Dari hidden input
                        const beratGrInput = row.querySelector('input[name*="[berat_gr]"]');
                        if (beratGrInput && beratGrInput.value) {
                            beratGr = parseFloat(beratGrInput.value);
                        }
                        
                        // Priority 2: Dari data attribute di kebutuhan input
                        if (!beratGr || beratGr <= 0) {
                            beratGr = parseFloat(kebutuhanInput?.getAttribute('data-berat'));
                        }
                        
                        // Priority 3: Dari span berat-value
                        if (!beratGr || beratGr <= 0) {
                            const beratSpan = row.querySelector('.berat-value');
                            beratGr = parseFloat(beratSpan?.textContent);
                        }
                        
                        // Priority 4: Dari data attribute di row
                        if (!beratGr || beratGr <= 0) {
                            beratGr = parseFloat(row.getAttribute('data-berat-gr'));
                        }
                        
                        // Priority 5: Dari template data jika ada
                        if (!beratGr || beratGr <= 0) {
                            // Coba cari dari input yang mungkin tersembunyi atau dari originalData
                            const allInputs = row.querySelectorAll('input');
                            allInputs.forEach(input => {
                                if (input.name && input.name.includes('berat') && input.value) {
                                    const val = parseFloat(input.value);
                                    if (!isNaN(val) && val > 0) {
                                        beratGr = val;
                                    }
                                }
                            });
                        }
                        
                        // Debug log
                        console.log(`Item ${artikelCode} berat_gr sources:`, {
                            hiddenInput: beratGrInput?.value,
                            dataAttribute: kebutuhanInput?.getAttribute('data-berat'),
                            spanText: row.querySelector('.berat-value')?.textContent,
                            rowAttribute: row.getAttribute('data-berat-gr'),
                            finalBerat: beratGr
                        });
                        
                        const itemData = {
                            artikel_code: artikelCode,
                            kebutuhan: parseFloat(kebutuhanValue) || 0,
                            min_stock: parseFloat(row.querySelector('input[name*="[min_stock]"]')?.value) || 0,
                            berat_gr: beratGr || 0, // PERBAIKAN: Pastikan berat_gr tidak null
                            jenis_benang: row.querySelector('input[name*="[jenis_benang]"]')?.value || 'PE 20\'S',
                            benang_warna: row.querySelector('input[name*="[benang_warna]"]')?.value || 'PUTIH',
                            acuan_berat: parseFloat(row.querySelector('input[name*="[acuan_berat]"]')?.value) || 0,
                            benang_berat: parseFloat(row.querySelector('input[name*="[benang_berat]"]')?.value) || 0,
                            spx_pth: parseFloat(row.querySelector('input[name*="[spx_pth]"]')?.value) || 0,
                            spx_htm: parseFloat(row.querySelector('input[name*="[spx_htm]"]')?.value) || 0,
                            krt_pth: parseFloat(row.querySelector('input[name*="[krt_pth]"]')?.value) || 0,
                            krt_htm: parseFloat(row.querySelector('input[name*="[krt_htm]"]')?.value) || 0,

                            hangtag: parseFloat(row.querySelector('input[name*="[hangtag]"]')?.value) || 0,
                            hanger: parseFloat(row.querySelector('input[name*="[hanger]"]')?.value) || 0,
                            plastik: parseFloat(row.querySelector('input[name*="[plastik]"]')?.value) || 0,
                            pack: parseFloat(row.querySelector('input[name*="[pack]"]')?.value) || 0,
                            struk: parseFloat(row.querySelector('input[name*="[struk]"]')?.value) || 0,
                            penjepit_alumunium: row.querySelector('input[name*="[penjepit_alumunium]"]')?.value || 'tidak' 
                        };
                        
                        itemsData.push(itemData);
                    }
                });
                
                console.log('Final items data being sent:', itemsData); // Debug log
                
                // Add items data to formData
                formData.append('items', JSON.stringify(itemsData));
                
                // Add color selections to form data
                formData.append('color_selections', JSON.stringify(colorSelections || {}));
                
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Clear stored color selections
                    localStorage.removeItem('mps_color_selections');
                    
                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message || 'Master Production Schedule berhasil disimpan.',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        // Redirect to index
                        window.location.href = data.redirect || "{{ route('master-production-schedule.index') }}";
                    });
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan saat menyimpan data.');
                }
                
            } catch (error) {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: error.message || 'Terjadi kesalahan saat menyimpan data.',
                    confirmButtonText: 'OK'
                });
            } finally {
                // Hide loading state
                submitButton.removeAttribute('data-kt-indicator');
                submitButton.disabled = false;
            }
        }

        function ensureBeratGrInputs() {
            const rows = document.querySelectorAll('.parent-row, tr:not(.parent-row)');
            
            rows.forEach(row => {
                const artikelCode = row.getAttribute('data-artikel');
                if (!artikelCode) return;
                
                // Cek apakah sudah ada input berat_gr
                let beratGrInput = row.querySelector('input[name*="[berat_gr]"]');
                
                if (!beratGrInput) {
                    // Buat input berat_gr
                    beratGrInput = document.createElement('input');
                    beratGrInput.type = 'hidden';
                    
                    // Tentukan name berdasarkan struktur form
                    const artikelInput = row.querySelector('input[name*="[artikel_code]"]');
                    if (artikelInput) {
                        const namePrefix = artikelInput.name.replace('[artikel_code]', '');
                        beratGrInput.name = `${namePrefix}[berat_gr]`;
                    }
                    
                    row.appendChild(beratGrInput);
                }
                
                // Set nilai berat_gr jika belum ada
                if (!beratGrInput.value || beratGrInput.value === '0') {
                    const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                    const beratValue = parseFloat(kebutuhanInput?.getAttribute('data-berat')) || 
                                    parseFloat(row.querySelector('.berat-value')?.textContent) ||
                                    parseFloat(row.getAttribute('data-berat-gr')) || 0;
                    
                    beratGrInput.value = beratValue;
                }
            });
        }

        // Color selection management functions
        function editColorSelection(artikelCode, benangWarna) {
            const uniqueKey = `${artikelCode}_${benangWarna}`;
            const existingSelection = colorSelections[uniqueKey];
            
            // Find the row - improved search logic
            let row = findRowByArtikelAndBenang(artikelCode, benangWarna);
            
            if (!row) {
                console.warn(`Row not found for artikel: ${artikelCode}, benang: ${benangWarna}`);
                return;
            }
            // Show color selection modal with existing values pre-selected
            showColorSelectionModal(artikelCode, benangWarna, null, row, existingSelection);
        }

        function findRowByArtikelAndBenang(artikelCode, benangWarna) {
            // Try to find parent row first
            let row = document.querySelector(`tr.parent-row[data-artikel="${artikelCode}"][data-benang-warna="${benangWarna}"]`);
            
            // If not found, try to find child row
            if (!row) {
                row = document.querySelector(`tr:not(.parent-row)[data-artikel="${artikelCode}"][data-benang-warna="${benangWarna}"]`);
            }
            
            // If still not found, try alternative selectors
            if (!row) {
                row = document.querySelector(`tr[data-parent="${artikelCode}"][data-benang-warna="${benangWarna}"]`);
            }
            
            return row;
        }

        function updateColorIndicator(uniqueKey, selectedColors) {
            const [artikelCode, benangWarna] = uniqueKey.split('_');
            
            // Find all rows that match this artikel and benang combination
            const rows = document.querySelectorAll(`tr[data-artikel="${artikelCode}"][data-benang-warna="${benangWarna}"], tr[data-parent="${artikelCode}"][data-benang-warna="${benangWarna}"]`);
            
            rows.forEach(row => {
                // Remove existing color indicator
                const existingIndicator = row.querySelector('.color-selection-indicator');
                if (existingIndicator) {
                    existingIndicator.remove();
                }
                
                // Create new color indicator
                const colorIndicator = createColorIndicator(selectedColors, artikelCode, benangWarna);
                
                // Find the appropriate cell to append the indicator
                const artikelCell = row.querySelector('.artikel-cell') || row.cells[1]; // Usually second column
                if (artikelCell) {
                    artikelCell.appendChild(colorIndicator);
                }
            });
        }

        function createColorIndicator(selectedColors, artikelCode, benangWarna) {
            const indicator = document.createElement('div');
            indicator.className = 'color-selection-indicator mt-1';
            
            const selectedColor = selectedColors.spx_putih ? 'putih' : 'hitam';
            const colorDisplay = selectedColor === 'putih' ? 'Putih' : 'Hitam';
            const colorClass = selectedColor === 'putih' ? 'text-dark bg-light border border-dark' : 'text-white bg-dark';
            
            indicator.innerHTML = `
                <div class="d-flex align-items-center">
                    <span class="badge ${colorClass} me-2">
                        <i class="fas fa-circle me-1"></i>
                        ${colorDisplay}
                    </span>
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-edit-color" 
                            onclick="editColorSelection('${artikelCode}', '${benangWarna}')"
                            title="Edit pilihan warna">
                        <i class="fas fa-edit"></i>
                    </button>
                </div>
            `;
            
            return indicator;
        }

        function addChildColorSelectionIndicators(parentArtikelCode, parentBenangWarna) {
            // PERBAIKAN: Jangan otomatis assign parent color ke child
            // Biarkan setiap child row memiliki color selection independen
            
            // Find child rows
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
            childRows.forEach(childRow => {
                const childArtikelCode = childRow.getAttribute('data-artikel');
                const childBenangWarna = childRow.getAttribute('data-benang-warna');
                
                if (childArtikelCode && childBenangWarna) {
                    const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                    
                    // Hanya tampilkan indicator jika child sudah memiliki color selection
                    if (colorSelections[childUniqueKey]) {
                        updateColorIndicator(childUniqueKey, colorSelections[childUniqueKey]);
                    }
                }
            });
        }

        function saveColorSelections() {
            try {
                localStorage.setItem('mps_color_selections', JSON.stringify(colorSelections));
            } catch (error) {
                console.warn('Could not save color selections to localStorage:', error);
            }
        }

        function handleIndependentChildColorSelection(childRow, kebutuhan) {
            const childArtikelCode = childRow.getAttribute('data-artikel');
            const childBenangWarna = childRow.getAttribute('data-benang-warna');
            
            if (!childArtikelCode || !childBenangWarna) return;
            
            const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
            
            // Check if this child already has color selection
            if (colorSelections[childUniqueKey]) {
                calculateRowValuesWithColors(childRow, kebutuhan, colorSelections[childUniqueKey]);
            } else {
                // Show modal for this specific child
                showColorSelectionModal(childArtikelCode, childBenangWarna, kebutuhan, childRow);
            }
        }

        function loadColorSelections() {
            try {
                const saved = localStorage.getItem('mps_color_selections');
                if (saved) {
                    colorSelections = JSON.parse(saved);
                    
                    // Apply saved selections to visible rows
                    Object.entries(colorSelections).forEach(([uniqueKey, selectedColors]) => {
                        updateColorIndicator(uniqueKey, selectedColors);
                    });
                }
            } catch (error) {
                console.warn('Could not load color selections from localStorage:', error);
                colorSelections = {};
            }
        }

        function removeColorSelection(uniqueKey) {
            const [artikelCode, benangWarna] = uniqueKey.split('_');
            
            // Remove from storage
            delete colorSelections[uniqueKey];
            saveColorSelections();
            
            // Find and reset the row
            const row = findRowByArtikelAndBenang(artikelCode, benangWarna);
            if (row) {
                resetRowCalculations(row);
                
                // Remove color indicator
                const indicator = row.querySelector('.color-selection-indicator');
                if (indicator) {
                    indicator.remove();
                }
                
                // Clear color selection data
                delete row.dataset.colorSelection;
            }
            
            updateTotals();
        }

        // Enhanced modal show function to handle pre-selection
        function showColorSelectionModal(artikelCode, benangWarna, kebutuhan, row, existingSelection = null) {
            const modalElement = document.getElementById('colorSelectionModal');
            const modal = new bootstrap.Modal(modalElement);
            const artikelSpan = document.getElementById('selectedArtikel');
            
            // Set artikel name
            artikelSpan.textContent = `${artikelCode} (${benangWarna})`;
            
            // Reset radio buttons
            document.querySelectorAll('#colorSelectionModal input[type="radio"]').forEach(radio => {
                radio.checked = false;
            });

            // MODIFIKASI: Auto pre-select berdasarkan warna benang atau existing selection
            let defaultSelection = existingSelection || getDefaultColorSelection(benangWarna);
            const materialColor = defaultSelection.spx_putih ? 'putih' : 'hitam';
            const radio = document.querySelector(`input[name="material_color"][value="${materialColor}"]`);
            if (radio) {
                radio.checked = true;
            }

            // Store current context
            modalElement.currentContext = {
                artikelCode: artikelCode,
                benangWarna: benangWarna,
                kebutuhan: kebutuhan,
                row: row,
                isEdit: !!existingSelection
            };

            // Show modal
            modal.show();
        }

        // Initialize on load
        loadColorSelections();

        // MODIFIKASI: Update event listener untuk parent kebutuhan input
        function initializeKebutuhanInputListeners() {
            // Hapus event listener lama
            document.querySelectorAll('.kebutuhan-input').forEach(input => {
                input.removeEventListener('input', handleParentKebutuhanChange);
            });
            
            // Tambah event listener baru dengan modal
            document.querySelectorAll('.kebutuhan-input').forEach(input => {
                input.addEventListener('focus', handleKebutuhanInputWithModal);
                input.addEventListener('input', function(event) {
                    // Jika input langsung (bukan dari modal), cek apakah ada child rows
                    const parentRow = input.closest('tr');
                    const parentArtikelCode = parentRow.getAttribute('data-artikel');
                    const parentBenangWarna = parentRow.getAttribute('data-benang-warna');
                    const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
                    
                    if (childRows.length === 0) {
                        // Tidak ada child rows, proses normal
                        handleParentKebutuhanChange(event);
                    }
                    // Jika ada child rows, input akan di-handle oleh modal
                });
            });
        }

        // BARU: Inisialisasi modal dan event listeners
        function initializeKebutuhanDistributionSystem() {
            // Create modal
            createKebutuhanDistributionModal();
            
            // Update event listeners
            initializeKebutuhanInputListeners();
            
            console.log('Kebutuhan distribution system initialized');
        }

        // BARU: Fungsi untuk menangani input kebutuhan dengan modal distribusi
        function handleKebutuhanInputWithModal(event) {
            const input = event.target;
            const parentRow = input.closest('tr');
            const parentArtikelCode = parentRow.getAttribute('data-artikel');
            const parentBenangWarna = parentRow.getAttribute('data-benang-warna');
            
            // Cek apakah artikel ini memiliki child rows (variasi benang)
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
            if (childRows.length > 0) {
                // Jika memiliki child rows, tampilkan modal distribusi
                event.preventDefault();
                input.blur(); // Remove focus from input
                showKebutuhanDistributionModal(parentArtikelCode, parentBenangWarna, parentRow);
            } else {
                // Jika tidak memiliki child rows, proses normal
                handleKebutuhanChangeWithColorSelection(event);
            }
        }

        // BARU: Tampilkan modal untuk input kebutuhan dengan distribusi otomatis
        function showKebutuhanDistributionModal(artikelCode, benangWarna, parentRow) {
            const modalElement = document.getElementById('kebutuhanDistributionModal');
            const modal = new bootstrap.Modal(modalElement);
            
            // Set artikel info
            document.getElementById('distributionArtikelInfo').textContent = `${artikelCode} (${benangWarna})`;
            
            // Reset input
            document.getElementById('totalKebutuhanInput').value = '';
            
            // Clear preview
            updateDistributionPreview(0);
            
            // Store context
            modalElement.currentContext = {
                artikelCode: artikelCode,
                benangWarna: benangWarna,
                parentRow: parentRow
            };
            
            // Show modal
            modal.show();
            
            // Focus on input after modal is shown
            modalElement.addEventListener('shown.bs.modal', function() {
                document.getElementById('totalKebutuhanInput').focus();
            }, { once: true });
        }

        // BARU: Update preview distribusi
        function updateDistributionPreview(totalKebutuhan) {
            const previewContainer = document.getElementById('distributionPreview');
            
            if (!totalKebutuhan || totalKebutuhan <= 0) {
                previewContainer.innerHTML = '<p class="text-muted">Masukkan jumlah kebutuhan untuk melihat distribusi</p>';
                return;
            }
            
            const distributions = [
                { color: 'HITAM', percentage: 50, badge: 'bg-dark' },
                { color: 'M71', percentage: 25, badge: 'bg-secondary' },
                { color: 'M81', percentage: 25, badge: 'bg-secondary' }
            ];
            
            let previewHTML = '<div class="row">';
            let totalCheck = 0; // Untuk validasi total persentase
            
            distributions.forEach(dist => {
                const calculatedAmount = (totalKebutuhan * dist.percentage) / 100;
                totalCheck += calculatedAmount;
                
                previewHTML += `
                    <div class="col-md-4 mb-2">
                        <div class="card border-light">
                            <div class="card-body text-center p-2">
                                <span class="badge ${dist.badge} mb-2">${dist.color}</span>
                                <div class="fw-bold">${calculatedAmount.toFixed(2)} lusin</div>
                                <small class="text-muted">${dist.percentage}% dari ${totalKebutuhan}</small>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            previewHTML += '</div>';
            
            // Tambahkan validasi total
            previewHTML += `
                <div class="mt-2">
                    <div class="alert alert-info py-2">
                        <small>
                            <i class="fas fa-calculator me-1"></i>
                            <strong>Total Distribusi:</strong> ${totalCheck.toFixed(2)} lusin 
                            <span class="text-${Math.abs(totalCheck - totalKebutuhan) < 0.01 ? 'success' : 'danger'}">
                                (${totalKebutuhan.toFixed(2)} lusin)
                            </span>
                        </small>
                    </div>
                </div>
            `;
            
            previewContainer.innerHTML = previewHTML;
        }

        // BARU: Konfirmasi distribusi kebutuhan
        function confirmKebutuhanDistribution() {
            const modalElement = document.getElementById('kebutuhanDistributionModal');
            const modal = bootstrap.Modal.getInstance(modalElement);
            const context = modalElement.currentContext;
            const totalKebutuhan = parseFloat(document.getElementById('totalKebutuhanInput').value) || 0;
            
            if (!context || totalKebutuhan <= 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Input Tidak Valid',
                    text: 'Silakan masukkan jumlah kebutuhan yang valid (> 0).',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            // PERBAIKAN: Jangan set nilai total ke parent, tapi distribusikan sesuai persentase
            distributeKebutuhanToChildRowsFromModal(context.artikelCode, context.benangWarna, totalKebutuhan);
            
            // Update totals
            updateTotals();
            
            // Close modal
            modal.hide();
            
            // Show success message
            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Distribusi Berhasil!',
                    text: `Kebutuhan ${totalKebutuhan} lusin telah didistribusikan dan dihitung untuk semua variasi warna benang.`,
                    timer: 3000,
                    showConfirmButton: false
                });
            }, 300);
        }

        // BARU: Distribusi kebutuhan dari modal ke child rows
        function distributeKebutuhanToChildRowsFromModal(parentArtikelCode, parentBenangWarna, totalKebutuhan) {
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
            // Pastikan child rows terlihat (expand jika belum)
            const parentRow = document.querySelector(`tr[data-artikel="${parentArtikelCode}"][data-benang-warna="${parentBenangWarna}"]`);
            const expandIcon = parentRow?.querySelector('.expand-icon');
            
            if (expandIcon && !expandIcon.classList.contains('expanded')) {
                expandIcon.click();
            }
            
            // PERBAIKAN UTAMA: Parent row juga harus dihitung berdasarkan persentase warna benangnya
            const parentPercentage = colorPercentages[parentBenangWarna.toUpperCase()] || 100;
            const parentKebutuhan = (totalKebutuhan * parentPercentage) / 100;
            
            console.log(`Parent ${parentArtikelCode} (${parentBenangWarna}): ${parentPercentage}% dari ${totalKebutuhan} = ${parentKebutuhan}`);
            
            // MODIFIKASI BARU: Simpan total kebutuhan untuk perhitungan aksesoris
            if (parentRow) {
                parentRow.dataset.distributionTotal = totalKebutuhan; // Simpan total untuk aksesoris
            }
            
            // Update parent row dengan nilai yang sudah dihitung berdasarkan persentase
            const parentKebutuhanInput = parentRow.querySelector('.kebutuhan-input');
            if (parentKebutuhanInput) {
                parentKebutuhanInput.value = parentKebutuhan;
                
                // Auto-set dan calculate parent
                const parentUniqueKey = `${parentArtikelCode}_${parentBenangWarna}`;
                if (!colorSelections[parentUniqueKey]) {
                    colorSelections[parentUniqueKey] = getDefaultColorSelection(parentBenangWarna);
                }
                
                calculateRowValuesWithColors(parentRow, parentKebutuhan, colorSelections[parentUniqueKey]);
                updateColorIndicator(parentUniqueKey, colorSelections[parentUniqueKey]);
            }
            
            // Distribusikan ke setiap child row
            childRows.forEach(childRow => {
                const childBenangWarna = childRow.getAttribute('data-benang-warna');
                const childArtikelCode = childRow.getAttribute('data-artikel');
                const childKebutuhanInput = childRow.querySelector('.child-kebutuhan');
                
                if (childKebutuhanInput && childBenangWarna && childArtikelCode) {
                    const percentage = colorPercentages[childBenangWarna.toUpperCase()] || 0;
                    const childKebutuhan = (totalKebutuhan * percentage) / 100;
                    
                    console.log(`Child ${childArtikelCode} (${childBenangWarna}): ${percentage}% dari ${totalKebutuhan} = ${childKebutuhan}`);
                    
                    childKebutuhanInput.value = childKebutuhan;
                    
                    // MODIFIKASI BARU: Child rows tidak perlu menyimpan distributionTotal
                    // karena field aksesoris hanya dihitung di parent row
                    
                    // Auto-set dan calculate child
                    const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                    if (!colorSelections[childUniqueKey]) {
                        colorSelections[childUniqueKey] = getDefaultColorSelection(childBenangWarna);
                    }
                    
                    calculateRowValuesWithColors(childRow, childKebutuhan, colorSelections[childUniqueKey]);
                    updateColorIndicator(childUniqueKey, colorSelections[childUniqueKey]);
                }
            });
            
            // Save color selections
            saveColorSelections();
        }

        function validateColorPercentages() {
            // Pastikan semua warna benang yang digunakan memiliki persentase
            const allBenangWarnas = [...new Set(Array.from(document.querySelectorAll('[data-benang-warna]')).map(el => el.getAttribute('data-benang-warna')))];
            
            allBenangWarnas.forEach(warna => {
                if (!colorPercentages[warna.toUpperCase()]) {
                    console.warn(`Persentase untuk warna benang ${warna} belum didefinisikan. Menggunakan default 100%.`);
                    colorPercentages[warna.toUpperCase()] = 100;
                }
            });
            
            console.log('Color Percentages Configuration:', colorPercentages);
        }


        // BARU: Create modal HTML untuk distribusi kebutuhan
        function createKebutuhanDistributionModal() {
            const modalHTML = `
                <div class="modal fade" id="kebutuhanDistributionModal" tabindex="-1" aria-labelledby="kebutuhanDistributionModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="kebutuhanDistributionModalLabel">
                                    <i class="fas fa-calculator me-2"></i>
                                    Input Kebutuhan - Distribusi Otomatis
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-4">
                                    <h6 class="fw-bold text-primary mb-3">
                                        <i class="fas fa-box me-2"></i>
                                        Artikel: <span id="distributionArtikelInfo"></span>
                                    </h6>
                                    <p class="text-muted mb-3">
                                        Masukkan total kebutuhan, sistem akan mendistribusikan otomatis ke semua variasi warna benang sesuai persentase yang telah ditentukan.
                                    </p>
                                </div>
                                
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="card border-primary">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-edit text-primary me-2"></i>
                                                    Input Total Kebutuhan
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="mb-3">
                                                    <label for="totalKebutuhanInput" class="form-label fw-semibold">
                                                        Total Kebutuhan (lusin)
                                                    </label>
                                                    <input type="number" 
                                                        class="form-control form-control-lg" 
                                                        id="totalKebutuhanInput" 
                                                        placeholder="Contoh: 100"
                                                        min="0"
                                                        step="0.01">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card border-success">
                                            <div class="card-header bg-light">
                                                <h6 class="mb-0">
                                                    <i class="fas fa-chart-pie text-success me-2"></i>
                                                    Persentase Distribusi
                                                </h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="badge bg-dark">HITAM</span>
                                                    <span class="fw-bold">50%</span>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <span class="badge bg-secondary">M71</span>
                                                    <span class="fw-bold">25%</span>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="badge bg-secondary">M81</span>
                                                    <span class="fw-bold">25%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card border-info">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0">
                                            <i class="fas fa-eye text-info me-2"></i>
                                            Preview Distribusi
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="distributionPreview">
                                            <p class="text-muted">Masukkan jumlah kebutuhan untuk melihat distribusi</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Catatan:</strong> Setelah konfirmasi, kebutuhan akan didistribusikan otomatis ke semua variasi warna benang. 
                                        Anda masih perlu memilih warna komponen (spandex & karet) untuk setiap variasi warna benang.
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-2"></i>Batal
                                </button>
                                <button type="button" class="btn btn-primary" onclick="confirmKebutuhanDistribution()">
                                    <i class="fas fa-check me-2"></i>Konfirmasi & Distribusikan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Insert modal into body
            document.body.insertAdjacentHTML('beforeend', modalHTML);
            
            // TAMBAHKAN: Event listener untuk input setelah modal dibuat
            setTimeout(() => {
                const totalKebutuhanInput = document.getElementById('totalKebutuhanInput');
                if (totalKebutuhanInput) {
                    totalKebutuhanInput.addEventListener('input', function(e) {
                        updateDistributionPreview(e.target.value);
                    });
                }
            }, 100);
        }
        
        window.updateDistributionPreview = updateDistributionPreview;
        window.confirmKebutuhanDistribution = confirmKebutuhanDistribution;
    });
</script>
@endpush