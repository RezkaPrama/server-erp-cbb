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

    .parent-row.has-children {
        position: relative;
    }

    .parent-row.has-children::before {
        content: "📋";
        position: absolute;
        left: -20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 12px;
        opacity: 0.6;
    }

    .auto-show-child {
        transition: all 0.3s ease;
    }

    .auto-show-child.showing {
        background-color: #f0fff4;
        border-left: 3px solid #28a745;
    }

    .color-selection-indicator.auto-selected {
        background: linear-gradient(45deg, #e8f5e8, #d4edda) !important;
        border: 1px solid #28a745 !important;
        box-shadow: 0 1px 3px rgba(40, 167, 69, 0.2);
    }

    .color-selection-indicator.auto-selected::before {
        content: "AUTO";
        position: absolute;
        top: -8px;
        right: -8px;
        background: #28a745;
        color: white;
        font-size: 7px;
        padding: 1px 3px;
        border-radius: 2px;
        font-weight: bold;
    }

    .color-selection-indicator:hover {
        transform: scale(1.05);
        transition: transform 0.2s;
    }

    .child-artikel.benang-only {
        font-size: 0.85em;
        color: #6c757d;
        padding-left: 10px;
        font-style: italic;
    }

    .child-kebutuhan:readonly {
        background-color: #f8f9fa !important;
        cursor: not-allowed !important;
        opacity: 0.7;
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

    .table-sticky-metronic thead.scrolled th {
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        background: rgba(248, 249, 250, 0.95);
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
            <form id="kt_mps_create_form" class="form d-flex flex-column flex-lg-row" action="{{ route('mps-walton.store') }}" method="POST">
                @csrf

                <!--begin::Main column-->
                <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                    <!--begin::Template selection-->
                    <div class="card shadow-lg card-flush py-4">
                        <div class="card-header">
                            <div class="card-title">
                                <h2>REKAP KEBUTUHAN ARTIKEL WALTON </h2>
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
                            
                            <div class="table-responsive table-sticky-metronic"style="max-height: 70vh; overflow-y: auto; position: relative;">>
                                <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                    <thead class="sticky-top thead-dark">
                                        <tr class="fw-bold fs-6 bg-dark text-white border-bottom-1 border-gray-600">
                                            <th class="min-w-120px text-center">Artikel</th>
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
                                            <th class="min-w-60px text-center">OPP</th>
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
                                                <span class="fw-bold">
                                                    {{ $template->display_name ?? $template->artikel_code }} - {{ $template->benang_warna }}
                                                </span>
                                            </td>
                                            <td>
                                                <input type="number" 
                                                       class="form-control form-control-sm kebutuhan-input" 
                                                       name="items[{{ $template->artikel_code }}_{{ $template->benang_warna }}][kebutuhan]" 
                                                       value="{{ $template->kebutuhan_default }}" 
                                                       min="0" 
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
                                                       min="0" />
                                            </td>
                                            <td><span class="berat-value">{{ $template->berat_gr }}</span></td>
                                            <td>
                                                <span>{{ $template->jenis_benang }}</span>
                                                <input type="hidden" 
                                                    name="items[{{ $template->artikel_code }}_{{ $template->benang_warna }}][jenis_benang]" 
                                                    value="{{ $template->jenis_benang }}" />
                                            </td>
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
                                        <tr class="child-row independent-row auto-show-child" 
                                            data-parent="{{ $template->artikel_code }}" 
                                            data-parent-benang="{{ $template->benang_warna }}" 
                                            data-artikel="{{ $child->artikel_code }}"
                                            data-benang-warna="{{ $child->benang_warna }}"
                                            data-unique-key="{{ $child->artikel_code }}_{{ $child->benang_warna }}"
                                            style="display: none;">
                                            <td class="artikel-cell">
                                                <span class="child-artikel text-muted">└ {{ $child->benang_warna }}</span>
                                            </td>
                                            <td>
                                                <input type="number" 
                                                        class="form-control form-control-sm kebutuhan-input child-kebutuhan" 
                                                        name="items[{{ $child->artikel_code }}_{{ $child->benang_warna }}][kebutuhan]" 
                                                        value="{{ $child->kebutuhan_default }}" 
                                                        min="0" 
                                                        readonly
                                                        style="background-color: #f8f9fa; cursor: not-allowed;"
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
                                                       disabled />
                                            </td>
                                            <td><span class="berat-value">{{ $child->berat_gr }}</span></td>
                                            <td>
                                                <span>{{ $child->jenis_benang }}</span>
                                                <input type="hidden" 
                                                    name="items[{{ $child->artikel_code }}_{{ $child->benang_warna }}][jenis_benang]" 
                                                    value="{{ $child->jenis_benang }}" />
                                            </td>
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
                        <a href="{{ route('mps-walton.index') }}" class="btn btn-light me-5">Cancel</a>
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
    // Enhanced JavaScript for MPS Create View with Simplified Color Selection
    document.addEventListener('DOMContentLoaded', function() {
        // Elements
        const form = document.getElementById('kt_mps_create_form');
        const submitButton = document.getElementById('kt_mps_submit');

        // Color selection storage
        let colorSelections = {};

        // Initialize
        initializeEventListeners();
        createColorSelectionModal();
        loadColorSelections();

        // Tambahkan event listener untuk modal
        const modalElement = document.getElementById('colorSelectionModal');
        if (modalElement) {
            // Handle ESC key
            modalElement.addEventListener('keydown', function(event) {
                if (event.key === 'Escape') {
                    const modal = bootstrap.Modal.getInstance(modalElement);
                    if (modal) {
                        modal.hide();
                    }
                }
            });
            
            // Handle backdrop click
            modalElement.addEventListener('click', function(event) {
                if (event.target === modalElement) {
                    const modal = bootstrap.Modal.getInstance(modalElement);
                    if (modal) {
                        modal.hide();
                    }
                }
            });
        }

        function initializeEventListeners() {
            // Kebutuhan input changes with color selection
            document.addEventListener('input', function(event) {
                if (event.target.matches('.kebutuhan-input, .child-kebutuhan')) {
                    handleKebutuhanChangeWithColorSelection(event);
                }
            });

            // Min stock input changes
            document.addEventListener('input', function(event) {
                if (event.target.matches('.min-stock-input, .child-min-stock')) {
                    updateTotals();
                }
            });

            // Form submission
            if (form) {
                form.addEventListener('submit', handleFormSubmit);
            }

            // Add scroll shadow effect
            const tableContainer = document.querySelector('.table-sticky-metronic');
            if (tableContainer) {
                tableContainer.addEventListener('scroll', handleTableScroll);
            }
        }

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
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Catatan:</strong> Pemilihan warna akan berlaku untuk spandex dan karet secara bersamaan.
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
            const confirmButton = document.getElementById('confirmColorSelection');
            if (confirmButton) {
                confirmButton.addEventListener('click', confirmColorSelection);
            }
        }

        function handleKebutuhanChangeWithColorSelection(event) {
            const input = event.target;
            const row = input.closest('tr');
            const kebutuhan = parseFloat(input.value) || 0;

            // AUTO-SHOW CHILD ROWS LOGIC (existing)
            if (row.classList.contains('parent-row') && kebutuhan > 0) {
                autoShowChildRows(row);
                setTimeout(() => {
                    ensureChildRowsCalculated(row);
                    forceRecalculateVisibleChildren(row);
                    updateTotals();
                }, 300);
            } else if (row.classList.contains('parent-row') && kebutuhan <= 0) {
                autoHideChildRows(row);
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

            // === SPECIAL HANDLING UNTUK ARTIKEL PM DENGAN M-81 ===
            if (artikelCode && artikelCode.includes('PM') && benangWarna) {
                const benangWarnaLower = benangWarna.toLowerCase();
                if (benangWarnaLower.includes('m-81')) {
                    const emptyColorSelection = {
                        spx_putih: false,
                        spx_hitam: false,
                        karet_putih: false,
                        karet_hitam: false
                    };
                    
                    colorSelections[uniqueKey] = emptyColorSelection;
                    calculateRowValuesWithColors(row, kebutuhan, emptyColorSelection);
                    updateTotals();
                    
                    updateColorIndicator(uniqueKey, emptyColorSelection);
                    saveColorSelections();
                    
                    if (typeof Swal !== 'undefined') {
                        const toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });

                        toast.fire({
                            icon: 'info',
                            title: `${artikelCode}`,
                            html: `<small>PM + m-81: SPX & Karet = 0, Benang = 25%</small>`
                        });
                    }
                    
                    return;
                }
            }

            // Check for T-article with black thread logic (existing)
            if (artikelCode?.includes('T') && benangWarna) {
                const benangWarnaLower = benangWarna.toLowerCase();
                if (benangWarnaLower.includes('hitam') || benangWarnaLower.includes('black')) {
                    const emptyColorSelection = {
                        spx_putih: false,
                        spx_hitam: false,
                        karet_putih: false,
                        karet_hitam: false
                    };
                    
                    colorSelections[uniqueKey] = emptyColorSelection;
                    calculateRowValuesWithColors(row, kebutuhan, emptyColorSelection);
                    updateTotals();
                    
                    updateColorIndicator(uniqueKey, emptyColorSelection);
                    saveColorSelections();
                    
                    if (typeof Swal !== 'undefined') {
                        const toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });

                        toast.fire({
                            icon: 'info',
                            title: `${artikelCode}`,
                            html: `<small>Artikel T dengan benang hitam: SPX & Karet tidak dihitung</small>`
                        });
                    }
                    
                    return;
                }
                
                if (benangWarnaLower.includes('putih') || benangWarnaLower.includes('white')) {
                    const specialColorSelection = {
                        spx_putih: true,
                        spx_hitam: true,
                        karet_putih: true,
                        karet_hitam: false
                    };
                    
                    colorSelections[uniqueKey] = specialColorSelection;
                    calculateRowValuesWithColors(row, kebutuhan, specialColorSelection);
                    updateTotals();
                    
                    updateColorIndicator(uniqueKey, specialColorSelection);
                    saveColorSelections();
                    
                    if (typeof Swal !== 'undefined') {
                        const toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true
                        });

                        toast.fire({
                            icon: 'info',
                            title: `${artikelCode}`,
                            html: `<small>Artikel T dengan benang putih: Auto-set dengan aturan khusus</small>`
                        });
                    }
                    
                    return;
                }
            }

            // Check if color selection already exists for this specific combination
            if (colorSelections[uniqueKey]) {
                calculateRowValuesWithColors(row, kebutuhan, colorSelections[uniqueKey]);
                updateTotals();
            } else {
                // Auto-set default color based on benang warna
                const defaultColorSelection = getDefaultColorSelection(benangWarna);
                
                colorSelections[uniqueKey] = defaultColorSelection;
                calculateRowValuesWithColors(row, kebutuhan, defaultColorSelection);
                updateTotals();
                
                updateColorIndicator(uniqueKey, defaultColorSelection);
                saveColorSelections();
                
                // Show notification about auto-selection with category info
                showAutoColorSelectionNotification(artikelCode, benangWarna, defaultColorSelection);
            }
        }

        function forceRecalculateVisibleChildren(parentRow) {
            const parentArtikelCode = parentRow.getAttribute('data-artikel');
            const parentBenangWarna = parentRow.getAttribute('data-benang-warna');
            const parentKebutuhanInput = parentRow.querySelector('.kebutuhan-input');
            const parentKebutuhan = parseFloat(parentKebutuhanInput?.value) || 0;
            
            if (parentKebutuhan <= 0) return;
            
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
            childRows.forEach(childRow => {
                if (childRow.style.display !== 'none') {
                    const childArtikelCode = childRow.getAttribute('data-artikel');
                    const childBenangWarna = childRow.getAttribute('data-benang-warna');
                    const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                    
                    console.log(`Force recalculating child: ${childUniqueKey}`);
                    
                    // Pastikan color selection ada
                    if (!colorSelections[childUniqueKey]) {
                        const defaultColorSelection = getDefaultColorSelection(childBenangWarna);
                        colorSelections[childUniqueKey] = defaultColorSelection;
                        updateColorIndicator(childUniqueKey, defaultColorSelection, childRow);
                        console.log(`Auto-generated color selection for ${childUniqueKey}:`, defaultColorSelection);
                    }
                    
                    // Force update kebutuhan value
                    const childKebutuhanInput = childRow.querySelector('.child-kebutuhan');
                    if (childKebutuhanInput) {
                        childKebutuhanInput.value = parentKebutuhan;
                    }
                    
                    // Force recalculate dengan color selection
                    if (colorSelections[childUniqueKey]) {
                        calculateRowValuesWithColors(childRow, parentKebutuhan, colorSelections[childUniqueKey]);
                        console.log(`Calculated values for ${childUniqueKey} with kebutuhan: ${parentKebutuhan}`);
                    }
                }
            });
            
            // Save perubahan
            saveColorSelections();
        }

        function getDefaultColorSelection(benangWarna) {
            // Normalize benang warna to lowercase for comparison
            const benangWarnaLower = benangWarna ? benangWarna.toLowerCase() : '';
            
            // Define default color selection based on benang warna
            let defaultSelection = {
                spx_putih: false,
                spx_hitam: false,
                karet_putih: false,
                karet_hitam: false
            };
            
            // Check for white thread variations
            const isWhiteThread = benangWarnaLower.includes('putih') || 
                                benangWarnaLower.includes('white') || 
                                benangWarnaLower.includes('pth');
            
            // Check for black thread variations
            const isBlackThread = benangWarnaLower.includes('hitam') || 
                                benangWarnaLower.includes('black') || 
                                benangWarnaLower.includes('htm');
            
            if (isWhiteThread) {
                // Default to white components for white thread
                defaultSelection = {
                    spx_putih: true,
                    spx_hitam: false,
                    karet_putih: true,
                    karet_hitam: false
                };
            } else if (isBlackThread) {
                // Default to black components for black thread
                defaultSelection = {
                    spx_putih: false,
                    spx_hitam: true,
                    karet_putih: false,
                    karet_hitam: true
                };
            } else {
                // For other colors or unclear naming, default to white
                defaultSelection = {
                    spx_putih: true,
                    spx_hitam: false,
                    karet_putih: true,
                    karet_hitam: false
                };
            }
            
            console.log(`Auto-selected color for benang ${benangWarna}:`, defaultSelection);
            return defaultSelection;
        }

        function showAutoColorSelectionNotification(artikelCode, benangWarna, selectedColors) {
            // Get calculation category for enhanced notification
            const kategori = getCalculationCategory(artikelCode, null, benangWarna);
            let additionalInfo = '';
            
            // Special notifications berdasarkan kategori
            if (artikelCode?.includes('PM')) {
                if (benangWarna?.toLowerCase().includes('m-81')) {
                    additionalInfo = `<br><small>PM + m-81: Benang = 25%, SPX & Karet = 0</small>`;
                } else if (benangWarna?.toLowerCase().includes('putih')) {
                    additionalInfo = `<br><small>PM + putih: Benang = 50%</small>`;
                } else {
                    additionalInfo = `<br><small>PM default: Benang = 40%</small>`;
                }
            } else if (artikelCode?.includes('AH') || artikelCode?.includes('PH')) {
                if (benangWarna?.toLowerCase().includes('hitam')) {
                    additionalInfo = `<br><small>AH/PH + hitam: Benang = 25%</small>`;
                } else {
                    additionalInfo = `<br><small>AH/PH + non-hitam: Benang = 50%</small>`;
                }
            } else if (artikelCode && /^WA2-A6(201|202|209)$/.test(artikelCode)) {
                additionalInfo = `<br><small>WA2-A6xxx special: Benang = 50%</small>`;
            }
            
            const selectedColor = selectedColors.spx_putih ? 'Putih' : 'Hitam';
            
            if (typeof Swal !== 'undefined') {
                const toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 4000,
                    timerProgressBar: true
                });

                toast.fire({
                    icon: 'success',
                    title: `${artikelCode}`,
                    html: `<small>Auto-set Material: <strong>${selectedColor}</strong>${additionalInfo}</small>`
                });
            }
        }

        function autoShowChildRows(parentRow) {
            const artikelCode = parentRow.getAttribute('data-artikel');
            const benangWarna = parentRow.getAttribute('data-benang-warna');
            const childRows = document.querySelectorAll(`tr[data-parent="${artikelCode}"][data-parent-benang="${benangWarna}"]`);
            
            if (childRows.length > 0) {
                console.log(`Showing ${childRows.length} child rows for ${artikelCode}`);
                
                childRows.forEach((row, index) => {
                    // Show the row
                    row.style.display = '';
                    
                    // Enable child inputs
                    const inputs = row.querySelectorAll('input');
                    inputs.forEach(input => {
                        // Jangan enable kebutuhan input untuk child row
                        if (!input.classList.contains('child-kebutuhan')) {
                            input.disabled = false;
                        }
                    });
                    
                    // **PERBAIKAN:** Generate color selection dengan delay bertahap untuk setiap child
                    setTimeout(() => {
                        const childArtikelCode = row.getAttribute('data-artikel');
                        const childBenangWarna = row.getAttribute('data-benang-warna');
                        const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                        
                        console.log(`Processing child ${index + 1}/${childRows.length}: ${childUniqueKey}`);
                        
                        // Auto-generate color selection jika belum ada
                        if (!colorSelections[childUniqueKey]) {
                            const defaultColorSelection = getDefaultColorSelection(childBenangWarna);
                            colorSelections[childUniqueKey] = defaultColorSelection;
                            
                            // Update indicator
                            updateColorIndicator(childUniqueKey, defaultColorSelection, row);
                            console.log(`Generated color selection for ${childUniqueKey}:`, defaultColorSelection);
                        }
                    }, index * 50); // Delay bertahap: 0ms, 50ms, 100ms, dst
                });
                
                // **PERBAIKAN:** Sync values dengan delay setelah semua child diproses
                setTimeout(() => {
                    syncChildValuesWithParent(artikelCode, benangWarna);
                }, childRows.length * 50 + 100);
                
                // **PERBAIKAN:** Pastikan semua child ter-calculate dengan delay tambahan
                setTimeout(() => {
                    const parentKebutuhanInput = parentRow.querySelector('.kebutuhan-input');
                    const parentKebutuhan = parseFloat(parentKebutuhanInput?.value) || 0;
                    
                    if (parentKebutuhan > 0) {
                        childRows.forEach(row => {
                            const childArtikelCode = row.getAttribute('data-artikel');
                            const childBenangWarna = row.getAttribute('data-benang-warna');
                            const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                            
                            if (colorSelections[childUniqueKey]) {
                                calculateRowValuesWithColors(row, parentKebutuhan, colorSelections[childUniqueKey]);
                                console.log(`Final calculation for ${childUniqueKey}`);
                            }
                        });
                        
                        updateTotals();
                    }
                }, childRows.length * 50 + 200);
                
                // Save ke localStorage
                setTimeout(() => {
                    saveColorSelections();
                }, childRows.length * 50 + 300);
                
                // Show notification
                if (typeof Swal !== 'undefined') {
                    const toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    });
                    
                    toast.fire({
                        icon: 'success',
                        title: 'Variasi Artikel Ditampilkan',
                        html: `<small>${childRows.length} variasi dengan auto-kalkulasi</small>`
                    });
                }
                
                // Add visual class
                childRows.forEach(row => {
                    row.classList.add('showing');
                    setTimeout(() => row.classList.remove('showing'), 3000);
                });
            }
        }

        function autoHideChildRows(parentRow) {
            const artikelCode = parentRow.getAttribute('data-artikel');
            const benangWarna = parentRow.getAttribute('data-benang-warna');
            const childRows = document.querySelectorAll(`tr[data-parent="${artikelCode}"][data-parent-benang="${benangWarna}"]`);
            
            childRows.forEach(row => {
                // Hide the row
                row.style.display = 'none';
                
                // Disable child inputs
                const inputs = row.querySelectorAll('input');
                inputs.forEach(input => {
                    input.disabled = true;
                });
                
                // Reset calculations for hidden rows
                resetRowCalculations(row);
            });
            
            // Update totals after hiding
            updateTotals();
        }

        function showColorSelectionModal(artikelCode, benangWarna, kebutuhan, row, existingSelection = null) {
            const modalElement = document.getElementById('colorSelectionModal');
            if (!modalElement) return;

            const modal = new bootstrap.Modal(modalElement);
            const artikelSpan = document.getElementById('selectedArtikel');
            
            // Set artikel name
            if (artikelSpan) {
                artikelSpan.textContent = `${artikelCode} (${benangWarna})`;
            }
            
            // Reset radio buttons
            document.querySelectorAll('#colorSelectionModal input[type="radio"]').forEach(radio => {
                radio.checked = false;
            });

            // Pre-select existing selection if available
            if (existingSelection) {
                const materialColor = existingSelection.spx_putih ? 'putih' : 'hitam';
                const radio = document.querySelector(`input[name="material_color"][value="${materialColor}"]`);
                if (radio) {
                    radio.checked = true;
                }
            }

            // Add special info for T articles with white thread
            const modalBody = modalElement.querySelector('.modal-body');
            const existingInfo = modalBody.querySelector('.t-article-info');
            if (existingInfo) {
                existingInfo.remove();
            }

            if (artikelCode?.includes('T') && benangWarna) {
                const benangWarnaLower = benangWarna.toLowerCase();
                if (benangWarnaLower.includes('putih') || benangWarnaLower.includes('white')) {
                    const infoDiv = document.createElement('div');
                    infoDiv.className = 't-article-info mt-3';
                    infoDiv.innerHTML = `
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Artikel T dengan Benang Putih:</strong><br>
                            <small>• SPX menggunakan persentase 10% (bukan 20%)</small><br>
                            <small>• KRT HTM tidak akan dihitung</small>
                        </div>
                    `;
                    modalBody.appendChild(infoDiv);
                }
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

        function confirmColorSelection() {
            const modalElement = document.getElementById('colorSelectionModal');
            if (!modalElement) {
                console.error('Modal element not found');
                return;
            }

            const context = modalElement.currentContext;
            
            if (!context) {
                console.error('No context found');
                return;
            }

            // Get selected color
            const materialColor = document.querySelector('input[name="material_color"]:checked');

            // Validate selection
            if (!materialColor) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Pilihan Tidak Valid',
                        text: 'Silakan pilih salah satu Warna Komponen.',
                        confirmButtonText: 'OK'
                    });
                } else {
                    alert('Silakan pilih salah satu Warna Komponen.');
                }
                return;
            }

            // Create color selection object - both spandex and karet same color
            const selectedColors = {
                spx_putih: materialColor.value === 'putih',
                spx_hitam: materialColor.value === 'hitam',
                karet_putih: materialColor.value === 'putih',
                karet_hitam: materialColor.value === 'hitam'
            };

            // Store color selection for this specific combination
            const uniqueKey = `${context.artikelCode}_${context.benangWarna}`;
            colorSelections[uniqueKey] = selectedColors;

            // Calculate with selected colors
            calculateRowValuesWithColors(context.row, context.kebutuhan, selectedColors);
            
            // Handle parent-child synchronization if needed
            if (context.row.classList.contains('parent-row')) {
                handleParentChildSync(context.row, context.kebutuhan);
            }
            
            updateTotals();

            // Update color indicator for this specific combination
            updateColorIndicator(uniqueKey, selectedColors);

            // Save to localStorage
            saveColorSelections();

            // Close modal properly - PERBAIKAN INI
            const modal = bootstrap.Modal.getInstance(modalElement);
            if (modal) {
                // Hide modal immediately
                modal.hide();
                
                // Clean up modal state
                setTimeout(() => {
                    // Remove any remaining backdrops
                    const backdrops = document.querySelectorAll('.modal-backdrop');
                    backdrops.forEach(backdrop => backdrop.remove());
                    
                    // Reset body classes and styles
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                    
                    // Clear context
                    modalElement.currentContext = null;
                    
                    // Show success message after modal is closed
                    showColorSelectionSummary(context.artikelCode, selectedColors);
                }, 150);
            } else {
                console.error('Modal instance not found');
                // Fallback: force close modal
                modalElement.style.display = 'none';
                modalElement.classList.remove('show');
                document.body.classList.remove('modal-open');
                document.querySelector('.modal-backdrop')?.remove();
                
                // Clear context
                modalElement.currentContext = null;
                
                // Show success message
                showColorSelectionSummary(context.artikelCode, selectedColors);
            }
        }

        function closeModalProperly(modal, modalElement) {
            try {
                // Hide modal
                modal.hide();

                // Set timeout untuk cleanup
                setTimeout(() => {
                    // Remove any remaining backdrop
                    const backdrops = document.querySelectorAll('.modal-backdrop');
                    backdrops.forEach(backdrop => {
                        if (backdrop && backdrop.parentNode) {
                            backdrop.parentNode.removeChild(backdrop);
                        }
                    });
                    
                    // Reset body classes and styles
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                    
                    // Clear context
                    if (modalElement) {
                        modalElement.currentContext = null;
                    }
                }, 200);
            } catch (error) {
                console.error('Error closing modal:', error);
                
                // Fallback cleanup
                if (modalElement) {
                    modalElement.style.display = 'none';
                    modalElement.classList.remove('show');
                    modalElement.currentContext = null;
                }
                
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
                
                const backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(backdrop => backdrop.remove());
            }
        }

        function showColorSelectionSummary(artikelCode, selectedColors) {
            const selectedColor = selectedColors.spx_putih ? 'Putih' : 'Hitam';

            if (typeof Swal !== 'undefined') {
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
        }

        function getCalculationCategory(artikelCode, jenisBarang, benangWarna = null, row = null) {
            // Define calculation categories based on article code or item type
            const kategoriRumus = {
                // === KATEGORI UNTUK ARTIKEL PM ===
                'KATEGORI_PM_PUTIH': { 
                    benang_persen: 50,     // PM + putih = 50%
                    spx_persen: 20,        // Normal SPX calculation
                    karet_persen: 5,       // Normal Karet calculation
                    multiplier: 25.2,
                    name: 'PM_PUTIH',
                    spx_putih_enabled: true,
                    spx_hitam_enabled: true,
                    karet_putih_enabled: true,
                    karet_hitam_enabled: true
                },
                'KATEGORI_PM_M81': { 
                    benang_persen: 25,     // PM + m-81 = 25%
                    spx_persen: 0,         // SPX tidak dihitung
                    karet_persen: 0,       // Karet tidak dihitung
                    multiplier: 25.2,
                    name: 'PM_M81',
                    spx_putih_enabled: false,
                    spx_hitam_enabled: false,
                    karet_putih_enabled: false,
                    karet_hitam_enabled: false
                },
                'KATEGORI_PM_DEFAULT': { 
                    benang_persen: 40,     // PM + warna lain = default
                    spx_persen: 20,
                    karet_persen: 5,
                    multiplier: 25.2,
                    name: 'PM_DEFAULT',
                    spx_putih_enabled: true,
                    spx_hitam_enabled: true,
                    karet_putih_enabled: true,
                    karet_hitam_enabled: true
                },

                // === KATEGORI UNTUK ARTIKEL AH/PH ===
                'KATEGORI_AH_PH_HITAM': { 
                    benang_persen: 25,     // AH/PH + hitam = 25%
                    spx_persen: 20,
                    karet_persen: 5,
                    multiplier: 25.2,
                    name: 'AH_PH_HITAM',
                    spx_putih_enabled: false,
                    spx_hitam_enabled: false,
                    karet_putih_enabled: false,
                    karet_hitam_enabled: false
                },
                'KATEGORI_AH_PH_NON_HITAM': { 
                    benang_persen: 50,     // AH/PH + selain hitam = 50%
                    spx_persen: 20,
                    karet_persen: 5,
                    multiplier: 25.2,
                    name: 'AH_PH_NON_HITAM',
                    spx_putih_enabled: true,
                    spx_hitam_enabled: true,
                    karet_putih_enabled: true,
                    karet_hitam_enabled: true
                },

                // === KATEGORI UNTUK WA2-A6xxx KHUSUS ===
                'KATEGORI_WA2_A6_SPECIAL': { 
                    benang_persen: 75,     // WA2-A6201, WA2-A6202, WA2-A6209 = 50%
                    spx_persen: 20,
                    karet_persen: 5,
                    multiplier: 25.2,
                    name: 'WA2_A6_SPECIAL',
                    spx_putih_enabled: true,
                    spx_hitam_enabled: true,
                    karet_putih_enabled: true,
                    karet_hitam_enabled: true
                },

                // === KATEGORI EXISTING LAINNYA ===
                'KATEGORI_CHILD_HITAM_T2501': { 
                    benang_persen: 40,
                    spx_persen: 0,
                    karet_persen: 0,
                    multiplier: 25.2,
                    name: 'CHILD_HITAM_T2501',
                    spx_putih_enabled: false,
                    spx_hitam_enabled: false,
                    karet_putih_enabled: false,
                    karet_hitam_enabled: false
                },
                'KATEGORI_CHILD_HITAM_T2502': { 
                    benang_persen: 50,
                    spx_persen: 0,
                    karet_persen: 0,
                    multiplier: 25.2,
                    name: 'CHILD_HITAM_T2502',
                    spx_putih_enabled: false,
                    spx_hitam_enabled: false,
                    karet_putih_enabled: false,
                    karet_hitam_enabled: false
                },
                'KATEGORI_CHILD_HITAM': { 
                    benang_persen: 40,
                    spx_persen: 0,
                    karet_persen: 0,
                    multiplier: 25.2,
                    name: 'CHILD_HITAM',
                    spx_putih_enabled: false,
                    spx_hitam_enabled: false,
                    karet_putih_enabled: false,
                    karet_hitam_enabled: false
                },
                'KATEGORI_IS_T2501_PUTIH': { 
                    benang_persen: 35,
                    spx_persen: 10,
                    karet_persen: 5,
                    multiplier: 25.2,
                    name: 'IS_T2501_PUTIH',
                    spx_putih_enabled: true,
                    spx_hitam_enabled: true,
                    karet_putih_enabled: true,
                    karet_hitam_enabled: true
                },
                'KATEGORI_IS_T2501_HITAM': { 
                    benang_persen: 40,
                    spx_persen: 20,
                    karet_persen: 5,
                    multiplier: 25.2,
                    name: 'IS_T2501_HITAM',
                    spx_putih_enabled: true,
                    spx_hitam_enabled: true,
                    karet_putih_enabled: true,
                    karet_hitam_enabled: true
                },
                'KATEGORI_IS_T2502_PUTIH': { 
                    benang_persen: 25,
                    spx_persen: 10,
                    karet_persen: 5,
                    multiplier: 25.2,
                    name: 'IS_T2502_PUTIH',
                    spx_putih_enabled: true,
                    spx_hitam_enabled: true,
                    karet_putih_enabled: true,
                    karet_hitam_enabled: true
                },
                'KATEGORI_IS_T2502_HITAM': { 
                    benang_persen: 50,
                    spx_persen: 20,
                    karet_persen: 5,
                    multiplier: 25.2,
                    name: 'IS_T2502_HITAM',
                    spx_putih_enabled: true,
                    spx_hitam_enabled: true,
                    karet_putih_enabled: true,
                    karet_hitam_enabled: true
                },
                'KATEGORI_T_PUTIH': { 
                    benang_persen: 35,
                    spx_persen: 10,
                    karet_persen: 5,
                    multiplier: 25.2,
                    name: 'T_PUTIH',
                    spx_putih_enabled: true,
                    spx_hitam_enabled: true,
                    karet_putih_enabled: true,
                    karet_hitam_enabled: true
                },
                'KATEGORI_T_HITAM': { 
                    benang_persen: 35,
                    spx_persen: 0,
                    karet_persen: 0,
                    multiplier: 25.2,
                    name: 'T_HITAM',
                    spx_putih_enabled: false,
                    spx_hitam_enabled: false,
                    karet_putih_enabled: false,
                    karet_hitam_enabled: false
                },
                'KATEGORI_T_DEFAULT': { 
                    benang_persen: 35,
                    spx_persen: 20,
                    karet_persen: 5,
                    multiplier: 25.2,
                    name: 'T_DEFAULT',
                    spx_putih_enabled: true,
                    spx_hitam_enabled: true,
                    karet_putih_enabled: true,
                    karet_hitam_enabled: true
                },
                'KATEGORI_A': { 
                    benang_persen: 75,
                    spx_persen: 20,
                    karet_persen: 5,
                    multiplier: 25.2,
                    name: 'KATEGORI_A',
                    spx_putih_enabled: true,
                    spx_hitam_enabled: true,
                    karet_putih_enabled: true,
                    karet_hitam_enabled: true
                },
                'DEFAULT': {
                    benang_persen: 75,
                    spx_persen: 20,
                    karet_persen: 5,
                    multiplier: 25.2,
                    name: 'DEFAULT',
                    spx_putih_enabled: true,
                    spx_hitam_enabled: true,
                    karet_putih_enabled: true,
                    karet_hitam_enabled: true
                }
            };
            
            console.log(`Evaluating artikel: ${artikelCode}, benang: ${benangWarna}`);

            // === PRIORITAS 1: WA2-A6xxx SPECIAL CASES ===
            if (artikelCode && /^WA2-A6(201|202|209)$/.test(artikelCode)) {
                console.log('Using KATEGORI_WA2_A6_SPECIAL for special WA2-A6xxx articles');
                return kategoriRumus['KATEGORI_WA2_A6_SPECIAL'];
            }

            // === PRIORITAS 2: ARTIKEL PM ===
            if (artikelCode && artikelCode.includes('PM') && benangWarna) {
                const benangWarnaLower = benangWarna.toLowerCase();
                
                if (benangWarnaLower.includes('m-81')) {
                    console.log('Using KATEGORI_PM_M81 for PM article with m-81 thread');
                    return kategoriRumus['KATEGORI_PM_M81'];
                } else if (benangWarnaLower.includes('putih') || benangWarnaLower.includes('white')) {
                    console.log('Using KATEGORI_PM_PUTIH for PM article with white thread');
                    return kategoriRumus['KATEGORI_PM_PUTIH'];
                } else {
                    console.log('Using KATEGORI_PM_DEFAULT for PM article with other thread color');
                    return kategoriRumus['KATEGORI_PM_DEFAULT'];
                }
            }

            // === PRIORITAS 3: ARTIKEL AH/PH ===
            if (artikelCode && (artikelCode.includes('AH') || artikelCode.includes('PH')) && benangWarna) {
                const benangWarnaLower = benangWarna.toLowerCase();
                
                if (benangWarnaLower.includes('hitam') || benangWarnaLower.includes('black') || benangWarnaLower.includes('htm')) {
                    console.log('Using KATEGORI_AH_PH_HITAM for AH/PH article with black thread');
                    return kategoriRumus['KATEGORI_AH_PH_HITAM'];
                } else {
                    console.log('Using KATEGORI_AH_PH_NON_HITAM for AH/PH article with non-black thread');
                    return kategoriRumus['KATEGORI_AH_PH_NON_HITAM'];
                }
            }

            // === PRIORITAS 4: CHILD ROWS DENGAN BENANG HITAM ===
            const isChildRow = row && row.classList.contains('child-row');
            if (isChildRow && benangWarna) {
                const benangWarnaLower = benangWarna.toLowerCase();
                if (benangWarnaLower.includes('hitam') || benangWarnaLower.includes('black')) {
                    // Special handling for IS articles with child row and black thread
                    if (artikelCode && /^IS[1-4]-T250[12]$/.test(artikelCode)) {
                        const lastTwoDigits = artikelCode.slice(-2);
                        
                        if (lastTwoDigits === '01') { // T2501
                            console.log('Using KATEGORI_CHILD_HITAM_T2501');
                            return kategoriRumus['KATEGORI_CHILD_HITAM_T2501'];
                        } else if (lastTwoDigits === '02') { // T2502
                            console.log('Using KATEGORI_CHILD_HITAM_T2502');
                            return kategoriRumus['KATEGORI_CHILD_HITAM_T2502'];
                        }
                    }
                    
                    // For non-IS articles, use standard child hitam category
                    console.log('Using KATEGORI_CHILD_HITAM for child row with black thread');
                    return kategoriRumus['KATEGORI_CHILD_HITAM'];
                }
            }
            
            // === PRIORITAS 5: IS*-T250X PATTERNS ===
            if (artikelCode && /^IS[1-4]-T250[12]$/.test(artikelCode)) {
                const lastTwoDigits = artikelCode.slice(-2);
                console.log(`IS artikel detected: ${artikelCode}, last digits: ${lastTwoDigits}`);
                
                if (benangWarna) {
                    const benangWarnaLower = benangWarna.toLowerCase();
                    const isPutih = benangWarnaLower.includes('putih') || benangWarnaLower.includes('white');
                    const isHitam = benangWarnaLower.includes('hitam') || benangWarnaLower.includes('black');
                    
                    if (lastTwoDigits === '01') { // T2501
                        if (isPutih) {
                            console.log('Using KATEGORI_IS_T2501_PUTIH');
                            return kategoriRumus['KATEGORI_IS_T2501_PUTIH'];
                        } else if (isHitam) {
                            console.log('Using KATEGORI_IS_T2501_HITAM');
                            return kategoriRumus['KATEGORI_IS_T2501_HITAM'];
                        }
                    } else if (lastTwoDigits === '02') { // T2502
                        if (isPutih) {
                            console.log('Using KATEGORI_IS_T2502_PUTIH');
                            return kategoriRumus['KATEGORI_IS_T2502_PUTIH'];
                        } else if (isHitam) {
                            console.log('Using KATEGORI_IS_T2502_HITAM');
                            return kategoriRumus['KATEGORI_IS_T2502_HITAM'];
                        }
                    }
                }
                
                // Fallback to default if benang warna not specified for IS articles
                console.log('IS artikel but using DEFAULT category');
                return kategoriRumus['DEFAULT'];
            }
            
            // === PRIORITAS 6: T ARTICLES (NON-IS) ===
            if (artikelCode?.includes('T') && !artikelCode.startsWith('IS')) {
                console.log('Regular T artikel detected');
                // Special handling for T articles based on benang warna
                if (benangWarna) {
                    const benangWarnaLower = benangWarna.toLowerCase();
                    if (benangWarnaLower.includes('putih') || benangWarnaLower.includes('white')) {
                        console.log('Using KATEGORI_T_PUTIH');
                        return kategoriRumus['KATEGORI_T_PUTIH'];
                    } else if (benangWarnaLower.includes('hitam') || benangWarnaLower.includes('black')) {
                        console.log('Using KATEGORI_T_HITAM');
                        return kategoriRumus['KATEGORI_T_HITAM'];
                    }
                }
                // Default for T articles when benang warna not specified or doesn't match
                console.log('Using KATEGORI_T_DEFAULT');
                return kategoriRumus['KATEGORI_T_DEFAULT'];
            } else if (artikelCode?.includes('SPECIFIC_PREFIX')) {
                console.log('Using KATEGORI_A');
                return kategoriRumus['KATEGORI_A'];
            } else if (artikelCode?.includes('OTHER_PREFIX')) {
                // Can add other categories as needed
                console.log('Using KATEGORI_A (other prefix)');
                return kategoriRumus['KATEGORI_A'];
            }
            
            console.log('Using DEFAULT category');
            return kategoriRumus['DEFAULT'];
        }

        function calculateRowValuesWithColors(row, kebutuhan, selectedColors) {
            // Get weight from data attribute or span
            const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
            const beratGr = parseFloat(kebutuhanInput?.getAttribute('data-berat')) || 
                        parseFloat(row.querySelector('.berat-value')?.textContent) || 0;

            if (beratGr <= 0 || kebutuhan <= 0) {
                resetRowCalculations(row);
                return;
            }

            // Get article info for categorization
            const artikelCode = row.getAttribute('data-artikel') || 
                            row.querySelector('input[name*="[artikel_code]"]')?.value;
            const jenisBarang = row.querySelector('input[name*="[jenis_barang]"]')?.value || 
                            row.getAttribute('data-jenis-barang');
            
            // Get benang warna for T-article special handling
            const benangWarna = row.getAttribute('data-benang-warna') || 
                            row.querySelector('input[name*="[benang_warna]"]')?.value;
            
            // Get calculation category with benang warna parameter
            const kategori = getCalculationCategory(artikelCode, jenisBarang, benangWarna, row);

            // Calculate base values using dynamic multiplier
            const acuanBerat = ((beratGr * kategori.multiplier) * kebutuhan) / 1000;
            
            // Use dynamic percentages based on category
            const benangBerat = (acuanBerat / 100) * kategori.benang_persen;

            // Calculate color-specific values with special T-article rules
            let spxPutih = 0;
            let spxHitam = 0;
            let karetPutih = 0;
            let karetHitam = 0;

            // Apply special rules based on category flags
            if (kategori.spx_putih_enabled && selectedColors.spx_putih) {
                spxPutih = (acuanBerat / 100) * kategori.spx_persen;
            }
            
            if (kategori.spx_hitam_enabled && selectedColors.spx_hitam) {
                spxHitam = (acuanBerat / 100) * kategori.spx_persen;
            }
            
            if (kategori.karet_putih_enabled && selectedColors.karet_putih) {
                karetPutih = (acuanBerat / 100) * kategori.karet_persen;
            }
            
            if (kategori.karet_hitam_enabled && selectedColors.karet_hitam) {
                karetHitam = (acuanBerat / 100) * kategori.karet_persen;
            }

            // === MODIFIKASI: Kalkulasi field tambahan berdasarkan tipe row dan artikel code ===
            let hangtag = 0;
            let hanger = 0;
            let plastik = 0;
            let struk = 0;
            let pack = 0;
            let penjepitAlumunium = "tidak";

            // Cek apakah ini parent-row atau child-row
            const isParentRow = row.classList.contains('parent-row');
            const isChildRow = row.classList.contains('child-row');

            // === TAMBAHAN: Daftar artikel yang menggunakan penjepit alumunium ===
            const artikelDenganPenjepitAlumunium = [
                'WA2-A6200',
                'WA2-AH620', 
                'WA2-H6200',
                'WA2-M6200',
                'WA2-P6200',
                'WA2-PH620',
                'WA2-PM620'
            ];

            const menggunakanPenjepitAlumunium = artikelDenganPenjepitAlumunium.includes(artikelCode);

            if (isParentRow) {
                // Untuk parent-row: hitung normal
                hangtag = kebutuhan * 12;
                hanger = kebutuhan * 12;
                plastik = kebutuhan * 12;
                
                // Logika untuk struk (existing)
                if (artikelCode && /^.*[0-9]+(01|02|09)$/.test(artikelCode)) {
                    struk = kebutuhan * 12;
                } else {
                    struk = 0;
                }
                
                pack = kebutuhan;
                
                // === MODIFIKASI: Set penjepit alumunium berdasarkan artikel ===
                penjepitAlumunium = menggunakanPenjepitAlumunium ? "ya" : "tidak";
                
            } else if (isChildRow) {
                // Untuk child-row: kosongkan semua field tambahan
                hangtag = 0;
                hanger = 0;
                plastik = 0;
                struk = 0;
                pack = 0;
                penjepitAlumunium = "tidak"; // Child row tetap "tidak"
                
            } else {
                // Untuk row biasa (non-parent, non-child): hitung berdasarkan artikel
                hangtag = kebutuhan * 12;
                hanger = kebutuhan * 12;
                plastik = kebutuhan * 12;
                
                // Logika untuk struk (existing)
                if (artikelCode && /^.*[0-9]+(01|02|09)$/.test(artikelCode)) {
                    struk = kebutuhan * 12;
                } else {
                    struk = 0;
                }
                
                pack = kebutuhan;
                
                // === MODIFIKASI: Set penjepit alumunium berdasarkan artikel ===
                penjepitAlumunium = menggunakanPenjepitAlumunium ? "ya" : "tidak";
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
                penjepit_alumunium: penjepitAlumunium,
                kategori_rumus: kategori
            };

            // Update display values in the row
            updateRowDisplayValues(row, calculated);

            // Store color selection and category in row data
            row.dataset.colorSelection = JSON.stringify(selectedColors);
            row.dataset.kategoriRumus = JSON.stringify(kategori);
        }

        function resetRowCalculations(row) {
            // Cek apakah ini child-row
            const isChildRow = row.classList.contains('child-row');
            
            const resetValues = {
                acuan_berat: 0,
                benang_berat: 0,
                spx_pth: 0,
                spx_htm: 0,
                krt_pth: 0,
                krt_htm: 0,
                hangtag: 0,
                hanger: 0,
                plastik: 0,
                pack: 0,
                struk: 0,
                penjepit_alumunium: "tidak"
            };

            updateRowDisplayValues(row, resetValues);
            delete row.dataset.colorSelection;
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
                        
                        // Each child row has its own unique key
                        const childArtikelCode = childRow.getAttribute('data-artikel');
                        const childBenangWarna = childRow.getAttribute('data-benang-warna');
                        const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                        
                        // **MODIFIKASI:** Pastikan child punya color selection
                        if (!colorSelections[childUniqueKey] && kebutuhan > 0) {
                            // Auto-generate color selection
                            const defaultColorSelection = getDefaultColorSelection(childBenangWarna);
                            colorSelections[childUniqueKey] = defaultColorSelection;
                            
                            // Update indicator
                            updateColorIndicator(childUniqueKey, defaultColorSelection, childRow);
                            
                            // Calculate dengan color selection baru
                            calculateRowValuesWithColors(childRow, kebutuhan, defaultColorSelection);
                            
                            // Save ke localStorage
                            saveColorSelections();
                        } else if (colorSelections[childUniqueKey]) {
                            // Jika sudah ada, recalculate
                            calculateRowValuesWithColors(childRow, kebutuhan, colorSelections[childUniqueKey]);
                        } else {
                            // Reset calculations jika tidak ada color selection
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
                const parentKebutuhan = parseFloat(parentRow.querySelector('.kebutuhan-input')?.value) || 0;
                const parentMinStock = parseFloat(parentRow.querySelector('.min-stock-input')?.value) || 0;

                console.log(`Syncing ${childRows.length} children with parent kebutuhan: ${parentKebutuhan}`);

                childRows.forEach((row, index) => {
                    const childKebutuhan = row.querySelector('.child-kebutuhan');
                    const childMinStock = row.querySelector('.child-min-stock');

                    if (childKebutuhan) {
                        childKebutuhan.value = parentKebutuhan;
                        
                        // **PERBAIKAN:** Process dengan delay bertahap
                        setTimeout(() => {
                            const childArtikelCode = row.getAttribute('data-artikel');
                            const childBenangWarna = row.getAttribute('data-benang-warna');
                            const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                            
                            console.log(`Syncing child ${index + 1}: ${childUniqueKey}`);
                            
                            // Generate color selection jika belum ada
                            if (!colorSelections[childUniqueKey] && parentKebutuhan > 0) {
                                const defaultColorSelection = getDefaultColorSelection(childBenangWarna);
                                colorSelections[childUniqueKey] = defaultColorSelection;
                                
                                // Update indicator
                                updateColorIndicator(childUniqueKey, defaultColorSelection, row);
                                console.log(`Sync: Generated color selection for ${childUniqueKey}:`, defaultColorSelection);
                            }
                            
                            // Kalkulasi dengan color selection
                            if (colorSelections[childUniqueKey] && parentKebutuhan > 0) {
                                calculateRowValuesWithColors(row, parentKebutuhan, colorSelections[childUniqueKey]);
                                console.log(`Sync: Calculated values for ${childUniqueKey}`);
                            }
                        }, index * 30); // Delay bertahap untuk setiap child
                    }
                    
                    if (childMinStock) {
                        childMinStock.value = parentMinStock;
                    }
                });
                
                // Save setelah semua sync selesai
                setTimeout(() => {
                    saveColorSelections();
                }, childRows.length * 30 + 100);
            }
        }

        // **FUNGSI BARU:** Pastikan semua child rows ter-calculate
        function ensureChildRowsCalculated(parentRow) {
            const parentArtikelCode = parentRow.getAttribute('data-artikel');
            const parentBenangWarna = parentRow.getAttribute('data-benang-warna');
            const parentKebutuhanInput = parentRow.querySelector('.kebutuhan-input');
            const parentKebutuhan = parseFloat(parentKebutuhanInput?.value) || 0;
            
            if (parentKebutuhan <= 0) return;
            
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
            console.log(`Ensuring calculation for ${childRows.length} child rows`);
            
            childRows.forEach((childRow, index) => {
                if (childRow.style.display !== 'none') {
                    // **PERBAIKAN:** Process dengan delay untuk memastikan urutan yang benar
                    setTimeout(() => {
                        const childArtikelCode = childRow.getAttribute('data-artikel');
                        const childBenangWarna = childRow.getAttribute('data-benang-warna');
                        const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                        
                        console.log(`Ensuring calculation for child ${index + 1}: ${childUniqueKey}`);
                        
                        // Pastikan child punya color selection
                        if (!colorSelections[childUniqueKey]) {
                            const defaultColorSelection = getDefaultColorSelection(childBenangWarna);
                            colorSelections[childUniqueKey] = defaultColorSelection;
                            updateColorIndicator(childUniqueKey, defaultColorSelection, childRow);
                            console.log(`Ensure: Generated color selection for ${childUniqueKey}:`, defaultColorSelection);
                        }
                        
                        // Pastikan kebutuhan ter-sync
                        const childKebutuhanInput = childRow.querySelector('.child-kebutuhan');
                        if (childKebutuhanInput && childKebutuhanInput.value != parentKebutuhan) {
                            childKebutuhanInput.value = parentKebutuhan;
                            console.log(`Ensure: Updated kebutuhan for ${childUniqueKey} to ${parentKebutuhan}`);
                        }
                        
                        // Calculate dengan color selection
                        if (colorSelections[childUniqueKey]) {
                            calculateRowValuesWithColors(childRow, parentKebutuhan, colorSelections[childUniqueKey]);
                            console.log(`Ensure: Final calculation for ${childUniqueKey}`);
                            
                            // Verify hasil kalkulasi
                            const acuanBerat = parseFloat(childRow.querySelector('.acuan-berat')?.textContent) || 0;
                            const benangBerat = parseFloat(childRow.querySelector('.benang-berat')?.textContent) || 0;
                            console.log(`Ensure: Results for ${childUniqueKey} - Acuan: ${acuanBerat}, Benang: ${benangBerat}`);
                        }
                    }, index * 40); // Delay bertahap
                }
            });
            
            // Save dan update totals setelah semua selesai
            setTimeout(() => {
                saveColorSelections();
                updateTotals();
            }, childRows.length * 40 + 100);
        }

        function debugChildRowCalculation(parentRow) {
            const parentArtikelCode = parentRow.getAttribute('data-artikel');
            const parentBenangWarna = parentRow.getAttribute('data-benang-warna');
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
            console.log('=== DEBUG CHILD CALCULATION ===');
            console.log('Parent:', parentArtikelCode, parentBenangWarna);
            console.log('Child rows found:', childRows.length);
            
            childRows.forEach((row, index) => {
                const childArtikelCode = row.getAttribute('data-artikel');
                const childBenangWarna = row.getAttribute('data-benang-warna');
                const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                const kebutuhanInput = row.querySelector('.child-kebutuhan');
                const acuanBerat = row.querySelector('.acuan-berat')?.textContent;
                const benangBerat = row.querySelector('.benang-berat')?.textContent;
                
                console.log(`Child ${index + 1}:`, {
                    artikel: childArtikelCode,
                    benang: childBenangWarna,
                    uniqueKey: childUniqueKey,
                    kebutuhan: kebutuhanInput?.value,
                    colorSelection: colorSelections[childUniqueKey],
                    acuanBerat: acuanBerat,
                    benangBerat: benangBerat,
                    visible: row.style.display !== 'none'
                });
            });
        }

        function updateRowDisplayValues(row, calculated) {
            // Cek apakah ini child-row
            const isChildRow = row.classList.contains('child-row');
            
            // Update calculated values with visual indicators
            const updates = {
                'acuan-berat': calculated.acuan_berat,
                'benang-berat': calculated.benang_berat,
                'spx-putih': calculated.spx_pth,
                'spx-hitam': calculated.spx_htm,
                'karet-putih': calculated.krt_pth,
                'karet-hitam': calculated.krt_htm,
                'hangtag': calculated.hangtag,
                'hanger': calculated.hanger,
                'plastik': calculated.plastik,
                'pack': calculated.pack,
                'struk': calculated.struk,
                'penjepit-alumunium': calculated.penjepit_alumunium
            };

            Object.entries(updates).forEach(([className, value]) => {
                const span = row.querySelector(`.${className}`);
                if (span) {
                    // Handle numeric values
                    if (typeof value === 'number') {
                        // === EXISTING CODE untuk field lainnya ===
                        if (isChildRow && ['hangtag', 'hanger', 'plastik', 'pack', 'struk'].includes(className)) {
                            span.textContent = '-';
                            span.classList.add('text-muted');
                            span.classList.remove('text-success', 'fw-bold');
                        } else {
                            span.textContent = value.toFixed(2);
                            
                            if (value > 0) {
                                span.classList.add('text-success', 'fw-bold');
                                span.classList.remove('text-muted');
                            } else {
                                span.classList.add('text-muted');
                                span.classList.remove('text-success', 'fw-bold');
                            }
                        }
                    } else {
                        // Handle string values (untuk penjepit_alumunium)
                        if (isChildRow && className === 'penjepit-alumunium') {
                            span.textContent = '-';
                            span.classList.add('text-muted');
                        } else {
                            span.textContent = value;
                            
                            // === MODIFIKASI: Style khusus untuk penjepit alumunium ===
                            if (className === 'penjepit-alumunium') {
                                if (value === 'ya') {
                                    span.classList.add('text-success', 'fw-bold');
                                    span.classList.remove('text-muted', 'text-info');
                                } else {
                                    span.classList.add('text-muted');
                                    span.classList.remove('text-success', 'fw-bold', 'text-info');
                                }
                            } else {
                                span.classList.add('text-info');
                            }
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
            
            // Remove existing calculated hidden inputs for this item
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

            // Get jenis_benang from row
            const jenisBenangSpan = row.querySelector('td:nth-child(5) span');
            const jenisBenang = jenisBenangSpan ? jenisBenangSpan.textContent.trim() : 'PE 20\'S';

            // === MODIFIKASI: Cek apakah ini child-row ===
            const isChildRow = row.classList.contains('child-row');
    
            const fields = {
                'acuan_berat': calculated.acuan_berat,
                'benang_berat': calculated.benang_berat,
                'jenis_benang': jenisBenang,
                'spx_pth': calculated.spx_pth,
                'spx_htm': calculated.spx_htm,
                'krt_pth': calculated.krt_pth,
                'krt_htm': calculated.krt_htm,
                'hangtag': isChildRow ? 0 : calculated.hangtag,
                'hanger': isChildRow ? 0 : calculated.hanger,
                'plastik': isChildRow ? 0 : calculated.plastik,
                'pack': isChildRow ? 0 : calculated.pack,
                'struk': isChildRow ? 0 : calculated.struk,
                // === MODIFIKASI: Penjepit alumunium tetap menggunakan nilai calculated ===
                'penjepit_alumunium': isChildRow ? 'tidak' : calculated.penjepit_alumunium
            };

            Object.entries(fields).forEach(([key, value]) => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = `${namePrefix}[${key}]`;
                
                // Handle different data types
                if (typeof value === 'number') {
                    hiddenInput.value = value.toFixed(2);
                } else {
                    hiddenInput.value = value;
                }
                
                row.appendChild(hiddenInput);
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
        // === TAMBAHAN: Total untuk field baru (hanya dari parent-row) ===
        hangtag: 0,
        hanger: 0,
        plastik: 0,
        pack: 0,
        struk: 0
    };

    categories.forEach(category => {
        // === MODIFIKASI: Pisahkan parent dan child rows untuk total yang berbeda ===
        const parentRows = document.querySelectorAll(`tr.parent-row[data-category="${category}"]`);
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

        // Hitung total dari parent rows (termasuk field tambahan)
        parentRows.forEach(row => {
            if (row.style.display === 'none') return;
            
            const kebutuhanInput = row.querySelector('.kebutuhan-input');
            const minStockInput = row.querySelector('.min-stock-input');
            
            const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
            const minStock = parseFloat(minStockInput?.value) || 0;
            
            if (kebutuhan > 0) {
                const artikelCode = row.getAttribute('data-artikel');
                const benangWarna = row.getAttribute('data-benang-warna');
                const uniqueKey = `${artikelCode}_${benangWarna}`;
                
                if (colorSelections[uniqueKey]) {
                    const acuanBerat = parseFloat(row.querySelector('.acuan-berat')?.textContent) || 0;
                    const benangBerat = parseFloat(row.querySelector('.benang-berat')?.textContent) || 0;
                    const spxPutih = parseFloat(row.querySelector('.spx-putih')?.textContent) || 0;
                    const spxHitam = parseFloat(row.querySelector('.spx-hitam')?.textContent) || 0;
                    const karetPutih = parseFloat(row.querySelector('.karet-putih')?.textContent) || 0;
                    const karetHitam = parseFloat(row.querySelector('.karet-hitam')?.textContent) || 0;
                    
                    // === TAMBAHAN: Hitung field baru dari parent rows saja ===
                    const hangtag = parseFloat(row.querySelector('.hangtag')?.textContent) || 0;
                    const hanger = parseFloat(row.querySelector('.hanger')?.textContent) || 0;
                    const plastik = parseFloat(row.querySelector('.plastik')?.textContent) || 0;
                    const pack = parseFloat(row.querySelector('.pack')?.textContent) || 0;
                    const struk = parseFloat(row.querySelector('.struk')?.textContent) || 0;

                    categoryTotals.kebutuhan += kebutuhan;
                    categoryTotals.min_stock += minStock;
                    categoryTotals.acuan_berat += acuanBerat;
                    categoryTotals.benang_berat += benangBerat;
                    categoryTotals.spx_putih += spxPutih;
                    categoryTotals.spx_hitam += spxHitam;
                    categoryTotals.karet_putih += karetPutih;
                    categoryTotals.karet_hitam += karetHitam;
                    
                    // Field tambahan hanya dari parent
                    categoryTotals.hangtag += hangtag;
                    categoryTotals.hanger += hanger;
                    categoryTotals.plastik += plastik;
                    categoryTotals.pack += pack;
                    categoryTotals.struk += struk;
                }
            }
        });

        // Hitung total dari child rows (tanpa field tambahan)
            childRows.forEach(row => {
                if (row.style.display === 'none') return;
                
                const kebutuhanInput = row.querySelector('.child-kebutuhan');
                const minStockInput = row.querySelector('.child-min-stock');
                
                const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
                const minStock = parseFloat(minStockInput?.value) || 0;
                
                if (kebutuhan > 0) {
                    const artikelCode = row.getAttribute('data-artikel');
                    const benangWarna = row.getAttribute('data-benang-warna');
                    const uniqueKey = `${artikelCode}_${benangWarna}`;
                    
                    if (colorSelections[uniqueKey]) {
                        const acuanBerat = parseFloat(row.querySelector('.acuan-berat')?.textContent) || 0;
                        const benangBerat = parseFloat(row.querySelector('.benang-berat')?.textContent) || 0;
                        const spxPutih = parseFloat(row.querySelector('.spx-putih')?.textContent) || 0;
                        const spxHitam = parseFloat(row.querySelector('.spx-hitam')?.textContent) || 0;
                        const karetPutih = parseFloat(row.querySelector('.karet-putih')?.textContent) || 0;
                        const karetHitam = parseFloat(row.querySelector('.karet-hitam')?.textContent) || 0;

                        categoryTotals.kebutuhan += kebutuhan;
                        categoryTotals.min_stock += minStock;
                        categoryTotals.acuan_berat += acuanBerat;
                        categoryTotals.benang_berat += benangBerat;
                        categoryTotals.spx_putih += spxPutih;
                        categoryTotals.spx_hitam += spxHitam;
                        categoryTotals.karet_putih += karetPutih;
                        categoryTotals.karet_hitam += karetHitam;
                        
                        // CATATAN: Field tambahan TIDAK ditambahkan dari child rows
                    }
                }
            });

            // Add to grand totals
            Object.entries(categoryTotals).forEach(([key, value]) => {
                grandTotals[key] += value;
            });
        });

        // Update grand totals display (implement as needed)
        // updateGrandTotalsDisplay(grandTotals);
    }

        function validateFormBeforeSubmit() {
            const rows = document.querySelectorAll('.parent-row, tr:not(.parent-row):not([style*="display: none"])');
            let hasValidData = false;
            let missingColorSelections = [];
            let invalidCategories = [];
            
            rows.forEach(row => {
                const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
                const artikelCode = row.getAttribute('data-artikel') || row.querySelector('input[name*="[artikel_code]"]')?.value;
                
                if (artikelCode && kebutuhan > 0) {
                    hasValidData = true;
                    
                    // Check color selection
                    const benangWarna = row.getAttribute('data-benang-warna') || row.querySelector('input[name*="[benang_warna]"]')?.value;
                    const uniqueKey = `${artikelCode}_${benangWarna}`;
                    
                    if (!colorSelections[uniqueKey]) {
                        missingColorSelections.push(`${artikelCode} (${benangWarna})`);
                    }
                    
                    // Validate calculation category
                    const jenisBarang = row.querySelector('input[name*="[jenis_barang]"]')?.value;
                    const kategori = getCalculationCategory(artikelCode, jenisBarang);
                    
                    if (!kategori || !kategori.benang_persen) {
                        invalidCategories.push(artikelCode);
                    }
                }
            });

            // Check for validation errors
            if (!hasValidData) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data Tidak Valid',
                        text: 'Tidak ada data valid yang dapat disimpan.',
                        confirmButtonText: 'OK'
                    });
                } else {
                    alert('Tidak ada data valid yang dapat disimpan.');
                }
                return false;
            }

            if (missingColorSelections.length > 0) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Pemilihan Warna Belum Lengkap',
                        html: `<p>Artikel berikut belum memilih warna komponen:</p><ul class="text-start">${missingColorSelections.map(item => `<li>${item}</li>`).join('')}</ul>`,
                        confirmButtonText: 'OK'
                    });
                } else {
                    alert(`Artikel berikut belum memilih warna komponen:\n${missingColorSelections.join('\n')}`);
                }
                return false;
            }

            if (invalidCategories.length > 0) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Kategori Perhitungan Tidak Valid',
                        html: `<p>Artikel berikut memiliki kategori perhitungan yang tidak valid:</p><ul class="text-start">${invalidCategories.map(item => `<li>${item}</li>`).join('')}</ul>`,
                        confirmButtonText: 'OK'
                    });
                } else {
                    alert(`Artikel berikut memiliki kategori perhitungan yang tidak valid:\n${invalidCategories.join('\n')}`);
                }
                return false;
            }

            return true;
        }

        function handleFormSubmit(event) {
            event.preventDefault();

            // Validate form
            if (!validateFormBeforeSubmit()) {
                return false;
            }

            // Show loading state
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
            }

            // Collect all form data properly
            const formData = new FormData();
            
            // Add basic form fields
            const periodMonth = document.querySelector('input[name="period_month"]')?.value;
            const periodDate = document.querySelector('input[name="period_date"]')?.value;
            const status = document.querySelector('select[name="status"]')?.value || 'Draft';
            
            if (periodMonth) formData.append('period_month', periodMonth);
            if (periodDate) formData.append('period_date', periodDate);
            formData.append('status', status);

            // Collect items data from table rows
            const itemsData = [];
            const rows = document.querySelectorAll('.parent-row, tr.child-row:not([style*="display: none"])');
            
            rows.forEach((row, index) => {
                const artikelInput = row.querySelector('input[name*="[artikel_code]"]');
                const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                const minStockInput = row.querySelector('.min-stock-input') || row.querySelector('.child-min-stock');
                
                if (!artikelInput || !artikelInput.value.trim()) return;

                // Skip kategori entries
                const artikelCode = artikelInput.value.trim();
                if (artikelCode.includes('KATEGORI_')) return;

                // Get values with proper defaults
                const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
                const minStock = parseFloat(minStockInput?.value) || 0;
                
                // Get berat_gr from data attribute or input
                let beratGr = 0;
                const beratInput = row.querySelector('input[name*="[berat_gr]"]');
                const beratSpan = row.querySelector('.berat-value');
                const beratDataAttr = kebutuhanInput?.getAttribute('data-berat');
                
                if (beratInput && beratInput.value) {
                    beratGr = parseFloat(beratInput.value) || 0;
                } else if (beratSpan && beratSpan.textContent) {
                    beratGr = parseFloat(beratSpan.textContent) || 0;
                } else if (beratDataAttr) {
                    beratGr = parseFloat(beratDataAttr) || 0;
                }

                // Get other inputs with defaults
                const jenisBerangInput = row.querySelector('input[name*="[jenis_benang]"]');
                const benangWarnaInput = row.querySelector('input[name*="[benang_warna]"]');
                
                const jenis_benang = row.querySelector('input[name*="[jenis_benang]"]')?.value || row.querySelector('td:nth-child(5) span')?.textContent?.trim() || 'PE 20\'S';
                const benangWarna = benangWarnaInput?.value || 'PUTIH';

                // Get calculated values from spans or hidden inputs
                const acuanBeratSpan = row.querySelector('.acuan-berat');
                const benangBeratSpan = row.querySelector('.benang-berat');
                const spxPutihSpan = row.querySelector('.spx-putih');
                const spxHitamSpan = row.querySelector('.spx-hitam');
                const karetPutihSpan = row.querySelector('.karet-putih');
                const karetHitamSpan = row.querySelector('.karet-hitam');

                const acuanBerat = parseFloat(acuanBeratSpan?.textContent) || 0;
                const benangBerat = parseFloat(benangBeratSpan?.textContent) || 0;
                const spxPth = parseFloat(spxPutihSpan?.textContent) || 0;
                const spxHtm = parseFloat(spxHitamSpan?.textContent) || 0;
                const krtPth = parseFloat(karetPutihSpan?.textContent) || 0;
                const krtHtm = parseFloat(karetHitamSpan?.textContent) || 0;

                const isChildRow = row.classList.contains('child-row');

                const itemData = {
                    artikel_code: artikelCode,
                    kebutuhan: kebutuhan,
                    min_stock: minStock,
                    berat_gr: beratGr,
                    jenis_benang: jenis_benang,
                    benang_warna: benangWarna,
                    acuan_berat: acuanBerat,
                    benang_berat: benangBerat,
                    spx_pth: spxPth,
                    spx_htm: spxHtm,
                    krt_pth: krtPth,
                    krt_htm: krtHtm,
                    // Field tambahan: 0 untuk child-row, nilai normal untuk parent-row
                    hangtag: isChildRow ? 0 : (parseFloat(row.querySelector('.hangtag')?.textContent) || 0),
                    hanger: isChildRow ? 0 : (parseFloat(row.querySelector('.hanger')?.textContent) || 0),
                    plastik: isChildRow ? 0 : (parseFloat(row.querySelector('.plastik')?.textContent) || 0),
                    pack: isChildRow ? 0 : (parseFloat(row.querySelector('.pack')?.textContent) || 0),
                    struk: isChildRow ? 0 : (parseFloat(row.querySelector('.struk')?.textContent) || 0),
                    // === MODIFIKASI: Pastikan penjepit alumunium ter-submit dengan benar ===
                    penjepit_alumunium: isChildRow ? 'tidak' : (row.querySelector('.penjepit-alumunium')?.textContent || 'tidak')
                };

                itemsData.push(itemData);
            });

            console.log('Collected items data:', itemsData);

            // Add items data to form
            formData.append('items', JSON.stringify(itemsData));
            
            // Add color selections to form data
            formData.append('color_selections', JSON.stringify(colorSelections));

            // Add CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (csrfToken) {
                formData.append('_token', csrfToken);
            }

            // Submit form
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: data.message || 'Data berhasil disimpan.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Redirect or refresh
                            if (data.redirect) {
                                window.location.href = data.redirect;
                            } else {
                                window.location.reload();
                            }
                        });
                    } else {
                        alert(data.message || 'Data berhasil disimpan.');
                        if (data.redirect) {
                            window.location.href = data.redirect;
                        } else {
                            window.location.reload();
                        }
                    }
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan saat menyimpan data.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.message || 'Terjadi kesalahan saat menyimpan data.',
                        confirmButtonText: 'OK'
                    });
                } else {
                    alert(error.message || 'Terjadi kesalahan saat menyimpan data.');
                }
            })
            .finally(() => {
                // Reset button state
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="fas fa-save me-2"></i>Simpan';
                }
            });
        }

        function ensureBeratGrValues() {
            const rows = document.querySelectorAll('.parent-row, tr.child-row');
            
            rows.forEach(row => {
                const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                const beratInput = row.querySelector('input[name*="[berat_gr]"]');
                const beratSpan = row.querySelector('.berat-value');
                
                if (kebutuhanInput && !beratInput?.value) {
                    // Coba ambil dari data attribute
                    const beratFromData = kebutuhanInput.getAttribute('data-berat');
                    if (beratFromData && beratInput) {
                        beratInput.value = beratFromData;
                    }
                    
                    // Atau dari span display
                    if (beratSpan?.textContent && beratInput) {
                        beratInput.value = beratSpan.textContent;
                    }
                }
            });
        }

        function debugFormData() {
            console.log('=== DEBUGGING FORM DATA ===');
            
            const rows = document.querySelectorAll('.parent-row, tr.child-row:not([style*="display: none"])');
            console.log('Total rows found:', rows.length);
            
            rows.forEach((row, index) => {
                const artikelInput = row.querySelector('input[name*="[artikel_code]"]');
                const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                const beratInput = row.querySelector('input[name*="[berat_gr]"]');
                const beratSpan = row.querySelector('.berat-value');
                const beratDataAttr = kebutuhanInput?.getAttribute('data-berat');
                
                console.log(`Row ${index}:`, {
                    artikel: artikelInput?.value,
                    kebutuhan: kebutuhanInput?.value,
                    berat_input: beratInput?.value,
                    berat_span: beratSpan?.textContent,
                    berat_data_attr: beratDataAttr,
                    row_html: row.outerHTML.substring(0, 200) + '...'
                });
            });
        }

        // Panggil fungsi ini sebelum submit untuk memastikan data lengkap
        function prepareFormData() {
            ensureBeratGrValues();
            debugFormData();
        }


        function addChildColorSelectionIndicators(parentArtikelCode, parentBenangWarna) {
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
            childRows.forEach(row => {
                const childArtikelCode = row.getAttribute('data-artikel');
                const childBenangWarna = row.getAttribute('data-benang-warna');
                const uniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                
                if (colorSelections[uniqueKey]) {
                    updateColorIndicator(uniqueKey, colorSelections[uniqueKey], row);
                }
            });
        }

        function updateColorIndicator(uniqueKey, selectedColors, specificRow = null) {
            // Find all rows with this unique key
            const rows = specificRow ? [specificRow] : 
                        document.querySelectorAll(`tr[data-artikel="${uniqueKey.split('_')[0]}"][data-benang-warna="${uniqueKey.split('_').slice(1).join('_')}"]`);
            
            rows.forEach(row => {
                // Remove existing indicators
                const existingIndicator = row.querySelector('.color-selection-indicator');
                if (existingIndicator) {
                    existingIndicator.remove();
                }

                // Create new indicator
                const indicator = document.createElement('div');
                indicator.className = 'color-selection-indicator auto-selected';
                indicator.style.cssText = `
                    display: inline-flex;
                    align-items: center;
                    gap: 4px;
                    margin-left: 8px;
                    padding: 2px 6px;
                    border-radius: 4px;
                    font-size: 11px;
                    background: #e8f5e8;
                    border: 1px solid #28a745;
                    color: #155724;
                    position: relative;
                    cursor: pointer;
                `;

                const colorName = selectedColors.spx_putih ? 'Putih' : 'Hitam';
                indicator.innerHTML = `
                    <i class="fas fa-magic" style="font-size: 10px;"></i>
                    <span>${colorName}</span>
                    <i class="fas fa-edit" style="font-size: 8px; opacity: 0.6; margin-left: 2px;"></i>
                `;

                // Add click handler to edit color selection
                indicator.title = 'Klik untuk mengubah warna komponen (Auto-set berdasarkan benang)';
                indicator.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const artikelCode = row.getAttribute('data-artikel');
                    const benangWarna = row.getAttribute('data-benang-warna');
                    const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                    const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
                    
                    // Show modal with current selection for manual override
                    showColorSelectionModal(artikelCode, benangWarna, kebutuhan, row, selectedColors);
                });

                // Add to artikel cell
                const artikelCell = row.querySelector('td:first-child') || row.querySelector('.artikel-cell');
                if (artikelCell) {
                    artikelCell.appendChild(indicator);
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

        function loadColorSelections() {
            try {
                const saved = localStorage.getItem('mps_color_selections');
                if (saved) {
                    colorSelections = JSON.parse(saved);
                    
                    // Apply saved selections to current rows
                    Object.entries(colorSelections).forEach(([uniqueKey, selectedColors]) => {
                        const [artikelCode, ...benangWarnaArray] = uniqueKey.split('_');
                        const benangWarna = benangWarnaArray.join('_');
                        
                        // Find rows with this combination
                        const rows = document.querySelectorAll(`tr[data-artikel="${artikelCode}"][data-benang-warna="${benangWarna}"]`);
                        rows.forEach(row => {
                            // Update color indicator
                            updateColorIndicator(uniqueKey, selectedColors, row);
                            
                            // Recalculate if there's a kebutuhan value
                            const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                            const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
                            
                            if (kebutuhan > 0) {
                                calculateRowValuesWithColors(row, kebutuhan, selectedColors);
                                
                                // AUTO-SHOW CHILD ROWS IF PARENT HAS VALUE - TAMBAHKAN INI
                                if (row.classList.contains('parent-row')) {
                                    autoShowChildRows(row);
                                }
                            }
                        });
                    });
                    
                    // Update totals after applying saved selections
                    updateTotals();
                }
            } catch (error) {
                console.warn('Could not load color selections from localStorage:', error);
                colorSelections = {};
            }
        }

        function clearColorSelections() {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus Semua Pilihan Warna?',
                    text: 'Semua pilihan warna komponen akan dihapus dan perhitungan akan direset.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        performClearColorSelections();
                        Swal.fire('Dihapus!', 'Semua pilihan warna telah dihapus.', 'success');
                    }
                });
            } else {
                if (confirm('Hapus semua pilihan warna komponen?')) {
                    performClearColorSelections();
                    alert('Semua pilihan warna telah dihapus.');
                }
            }
        }

        function performClearColorSelections() {
            // Clear color selections
            colorSelections = {};
            
            // Remove from localStorage
            try {
                localStorage.removeItem('mps_color_selections');
            } catch (error) {
                console.warn('Could not clear localStorage:', error);
            }
            
            // Reset all row calculations
            const allRows = document.querySelectorAll('tr.parent-row, tr.child-row');
            allRows.forEach(row => {
                resetRowCalculations(row);
                
                // Remove color indicators
                const indicator = row.querySelector('.color-selection-indicator');
                if (indicator) {
                    indicator.remove();
                }
            });
            
            // Update totals
            updateTotals();
        }

        // Export functions for external use
        window.MPSCreateView = {
            clearColorSelections,
            updateTotals,
            saveColorSelections,
            loadColorSelections,
            validateFormBeforeSubmit
        };

        // Add clear button to page if needed
        function addClearButton() {
            const clearButton = document.createElement('button');
            clearButton.type = 'button';
            clearButton.className = 'btn btn-outline-danger btn-sm';
            clearButton.innerHTML = '<i class="fas fa-eraser me-1"></i>Reset Warna';
            clearButton.addEventListener('click', clearColorSelections);
            
            // Add to appropriate container
            const buttonContainer = document.querySelector('.form-actions') || 
                                  document.querySelector('.card-footer') || 
                                  document.querySelector('.d-flex.justify-content-end');
            
            if (buttonContainer) {
                buttonContainer.appendChild(clearButton);
            }
        }

        // Initialize clear button
        addClearButton();

        // Add keyboard shortcuts
        document.addEventListener('keydown', function(event) {
            // Ctrl+S to save
            if (event.ctrlKey && event.key === 's') {
                event.preventDefault();
                if (form && submitButton && !submitButton.disabled) {
                    form.dispatchEvent(new Event('submit'));
                }
            }
            
            // Escape to close modal
            if (event.key === 'Escape') {
                const modal = document.querySelector('.modal.show');
                if (modal) {
                    const modalInstance = bootstrap.Modal.getInstance(modal);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                }
            }
        });

        // Auto-save color selections on page unload
        window.addEventListener('beforeunload', function() {
            saveColorSelections();
        });

        // Periodic auto-save (every 30 seconds)
        setInterval(saveColorSelections, 30000);

        console.log('MPS Create View JavaScript initialized successfully');
    });
</script>
@endpush