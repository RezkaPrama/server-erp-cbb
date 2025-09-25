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
            <form id="kt_mps_create_form" class="form d-flex flex-column flex-lg-row" action="{{ route('mps-isock-muslim.store') }}" method="POST">
                @csrf

                <!--begin::Main column-->
                <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                    <!--begin::Template selection-->
                    <div class="card shadow-lg card-flush py-4">
                        <div class="card-header">
                            <div class="card-title">
                                <h2>REKAP KEBUTUHAN ARTIKEL ISOCK MUSLIM </h2>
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
                                <table class="table align-middle table-row-dashed fs-6 gy-5" id="mps_table">
                                    <thead class="sticky-top thead-dark">
                                        <tr class="text-start bg-dark text-white fw-bold fs-7 text-uppercase gs-0">
                                            <th class="min-w-120px">Artikel</th>
                                            <th class="min-w-60px">Kebutuhan</th>
                                            <th class="min-w-60px">Min Stock</th>
                                            <th class="min-w-60px">Berat (gr)</th>
                                            <th class="min-w-60px">Jenis Benang</th>
                                            <th class="min-w-60px">Acuan Berat</th>
                                            <th class="min-w-60px">Warna Benang</th>
                                            <th class="min-w-60px">Berat Benang</th>
                                            <th class="min-w-60px">Spx Putih</th>
                                            <th class="min-w-60px">Spx Hitam</th>
                                            <th class="min-w-60px">Karet Putih</th>
                                            <th class="min-w-60px">Karet Hitam</th>

                                            <th class="min-w-60px">Hangtag</th>
                                            <th class="min-w-60px">Hanger</th>
                                            <th class="min-w-60px">OPP</th>
                                            <th class="min-w-60px">Pack</th>
                                            <th class="min-w-60px">Struk</th>
                                            <th class="min-w-80px">Penjepit</th>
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

                                            <!-- Setelah kolom karet hitam, tambahkan: -->
                                            <td><span class="hangtag calculated-value">{{ $template->hangtag ?: '0.00' }}</span></td>
                                            <td><span class="hanger calculated-value">{{ $template->hanger ?: '0.00' }}</span></td>
                                            <td><span class="plastik calculated-value">{{ $template->plastik ?: '0.00' }}</span></td>
                                            <td><span class="pack calculated-value">{{ $template->pack ?: '0.00' }}</span></td>
                                            <td><span class="struk calculated-value">0.00</span></td>
                                            {{-- <td><span class="struk calculated-value">{{ $template->struk ?: '0.00' }}</span></td> --}}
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
                                            <td class="artikel-cell">
                                                <span class="child-artikel">{{ $child->display_name ?? $child->artikel_code }}</span>
                                            </td>
                                            <td>
                                                <input type="number" 
                                                       class="form-control form-control-sm kebutuhan-input child-kebutuhan" 
                                                       name="items[{{ $child->artikel_code }}_{{ $child->benang_warna }}][kebutuhan]" 
                                                       value="{{ $child->kebutuhan_default }}" 
                                                       min="0" 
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

                                            <!-- Setelah kolom karet hitam di child row, tambahkan: -->
                                            <td><span class="hangtag calculated-value">{{ $child->hangtag ?: '0.00' }}</span></td>
                                            <td><span class="hanger calculated-value">{{ $child->hanger ?: '0.00' }}</span></td>
                                            <td><span class="plastik calculated-value">{{ $child->plastik ?: '0.00' }}</span></td>
                                            <td><span class="pack calculated-value">{{ $child->pack ?: '0.00' }}</span></td>
                                            <td><span class="struk calculated-value">0.00</span></td>
                                            {{-- <td><span class="struk calculated-value">{{ $child->struk ?: '0.00' }}</span></td> --}}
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
                        <a href="{{ route('mps-isock-muslim.index') }}" class="btn btn-light me-5">Cancel</a>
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

        function initializeEventListeners() {
            // Expand/Collapse functionality
            document.querySelectorAll('.expand-icon').forEach(icon => {
                icon.addEventListener('click', handleRowExpansion);
            });

            // Kebutuhan input changes with color selection
            document.querySelectorAll('.kebutuhan-input, .child-kebutuhan').forEach(input => {
                input.addEventListener('input', handleKebutuhanChangeWithColorSelection);
            });

            // TAMBAHAN: Event listener khusus untuk child kebutuhan
            document.querySelectorAll('.child-kebutuhan').forEach(input => {
                input.addEventListener('input', function(event) {
                    // Handle child kebutuhan change
                    handleKebutuhanChangeWithColorSelection(event);
                    
                    // Recalculate parent row
                    const childRow = event.target.closest('tr');
                    const parentArtikelCode = childRow.getAttribute('data-parent');
                    const parentBenangWarna = childRow.getAttribute('data-parent-benang');
                    
                    if (parentArtikelCode && parentBenangWarna) {
                        const parentRow = document.querySelector(`tr[data-artikel="${parentArtikelCode}"][data-benang-warna="${parentBenangWarna}"]`);
                        if (parentRow) {
                            setTimeout(() => {
                                recalculateParentFromChildren(parentRow);
                                updateTotals();
                            }, 50);
                        }
                    }
                });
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
            document.getElementById('confirmColorSelection').addEventListener('click', confirmColorSelection);
        }

        // Poin-poin yang perlu dimodifikasi pada JavaScript MPS Create View:

        // 1. Modifikasi fungsi handleKebutuhanChangeWithColorSelection untuk child rows
        function handleKebutuhanChangeWithColorSelection(event) {
            const input = event.target;
            const row = input.closest('tr');
            const kebutuhan = parseFloat(input.value) || 0;
            
            if (kebutuhan < 0) {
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

            // BARU: Auto-determine color based on artikel code
            const selectedColors = determineColorByArtikelCode(artikelCode);
            colorSelections[uniqueKey] = selectedColors;

            // Calculate with auto-determined colors
            if (kebutuhan > 0) {
                calculateRowValuesWithColors(row, kebutuhan, selectedColors);
                if (row.classList.contains('parent-row')) {
                    handleParentChildSync(row, kebutuhan);
                }
            } else {
                resetCalculatedValuesOnly(row);
            }
            
            updateTotals();
            
            // Update color indicator
            updateColorIndicator(uniqueKey, selectedColors);
            
            // Save to localStorage
            saveColorSelections();
        }

        function determineColorByArtikelCode(artikelCode) {
            // Check if artikel contains AG, HT, or NV - case insensitive
            const blackKeywords = ['AG', 'HT', 'NV'];
            const upperArtikelCode = artikelCode.toUpperCase();
            
            const isBlack = blackKeywords.some(keyword => upperArtikelCode.includes(keyword));
            
            if (isBlack) {
                // Use black components
                return {
                    spx_putih: false,
                    spx_hitam: true,
                    karet_putih: false,
                    karet_hitam: true
                };
            } else {
                // Use white components (default)
                return {
                    spx_putih: true,
                    spx_hitam: false,
                    karet_putih: true,
                    karet_hitam: false
                };
            }
        }

        function resetCalculatedValuesOnly(row) {
            // BARU: Reset hanya nilai calculated, jangan ubah berat_gr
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
                struk: 0, // ← TAMBAHKAN INI
                penjepit_alumunium: "tidak"
            };

            updateRowDisplayValues(row, resetValues);
            // Jangan hapus colorSelection data, hanya reset nilai calculated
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

            // Validate selection
            if (!materialColor) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilihan Tidak Valid',
                    text: 'Silakan pilih salah satu Warna Komponen.',
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Create color selection object - both spandex and karet same color
            const selectedColors = {
                spx_putih: materialColor.value === 'putih',
                spx_hitam: materialColor.value === 'hitam',
                karet_putih: materialColor.value === 'putih',
                karet_hitam: materialColor.value === 'hitam'
            };

            // Store color selection for THIS specific row
            const uniqueKey = `${context.artikelCode}_${context.benangWarna}`;
            colorSelections[uniqueKey] = selectedColors;

            // Calculate with selected colors
            calculateRowValuesWithColors(context.row, context.kebutuhan, selectedColors);
            
            // PERBAIKAN: Jangan sync child ke parent jika ini adalah child row
            if (context.row.classList.contains('parent-row')) {
                handleParentChildSync(context.row, context.kebutuhan);
            }
            
            updateTotals();

            // Update color indicator for this specific row
            updateColorIndicator(uniqueKey, selectedColors);

            // Save to localStorage
            saveColorSelections();

            // Close modal properly for Metronic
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
            // Get berat from data attribute or span - PASTIKAN ini tidak 0
            const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
            const beratGr = parseFloat(kebutuhanInput?.getAttribute('data-berat')) || 
                        parseFloat(row.querySelector('.berat-value')?.textContent) || 0;

            // UBAH: Izinkan perhitungan meskipun kebutuhan = 0, asalkan berat_gr > 0
            if (beratGr <= 0) {
                resetRowCalculations(row);
                return;
            }

            // UBAH: Perhitungan tetap dilakukan meskipun kebutuhan = 0
            const acuanBerat = kebutuhan > 0 ? ((beratGr * 25.2) * kebutuhan) / 1000 : 0;
            const benangBerat = kebutuhan > 0 ? (acuanBerat / 100) * 75 : 0;

            // Calculate color-specific values - hanya jika kebutuhan > 0
            const spxPutih = kebutuhan > 0 && selectedColors.spx_putih ? (acuanBerat / 100) * 20 : 0;
            const spxHitam = kebutuhan > 0 && selectedColors.spx_hitam ? (acuanBerat / 100) * 20 : 0;
            const karetPutih = kebutuhan > 0 && selectedColors.karet_putih ? (acuanBerat / 100) * 5 : 0;
            const karetHitam = kebutuhan > 0 && selectedColors.karet_hitam ? (acuanBerat / 100) * 5 : 0;

            // MODIFIKASI: Cek apakah ini parent-row atau child-row
            const isParentRow = row.classList.contains('parent-row');
            const isChildRow = row.classList.contains('child-row');
            
            let hangtag = 0, hanger = 0, plastik = 0, pack = 0, struk = 0;
            let penjepitAlumunium = "tidak";
            
            if (isParentRow) {
                // Parent row: hitung berdasarkan kebutuhan parent + semua child yang visible
                const artikelCode = row.getAttribute('data-artikel');
                const benangWarna = row.getAttribute('data-benang-warna');
                const childRows = document.querySelectorAll(`tr[data-parent="${artikelCode}"][data-parent-benang="${benangWarna}"]`);
                
                let totalKebutuhan = kebutuhan;
                
                // Tambahkan kebutuhan dari child rows yang visible
                childRows.forEach(childRow => {
                    if (childRow.style.display !== 'none') {
                        const childKebutuhanInput = childRow.querySelector('.child-kebutuhan');
                        const childKebutuhan = parseFloat(childKebutuhanInput?.value) || 0;
                        totalKebutuhan += childKebutuhan;
                    }
                });
                
                // Hitung berdasarkan total kebutuhan (parent + children)
                if (totalKebutuhan > 0) {
                    hangtag = totalKebutuhan * 12;
                    hanger = totalKebutuhan * 12;
                    plastik = totalKebutuhan * 12;
                    pack = totalKebutuhan;
                    // struk = totalKebutuhan * 12;
                    struk = 0;
                }
            } else if (isChildRow) {
                // Child row: set ke 0 karena sudah dihitung di parent
                hangtag = 0;
                hanger = 0;
                plastik = 0;
                pack = 0;
                struk = 0;
            } else {
                // Row biasa (bukan parent-child): hitung normal
                if (kebutuhan > 0) {
                    hangtag = kebutuhan * 12;
                    hanger = kebutuhan * 12;
                    plastik = kebutuhan * 12;
                    pack = kebutuhan;
                    // struk = kebutuhan * 12;
                    struk = 0;
                }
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
            };

            // Update display values in the row
            updateRowDisplayValues(row, calculated);

            // Store color selection in row data
            row.dataset.colorSelection = JSON.stringify(selectedColors);
        }

        function resetRowCalculations(row) {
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
            const parentUniqueKey = `${parentArtikelCode}_${parentBenangWarna}`;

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
                        
                        // Hitung ulang child dengan hangtag = 0
                        if (colorSelections[childUniqueKey]) {
                            calculateRowValuesWithColors(childRow, kebutuhan, colorSelections[childUniqueKey]);
                            childRow.dataset.colorSelection = JSON.stringify(colorSelections[childUniqueKey]);
                        } else {
                            resetRowCalculations(childRow);
                        }
                    }
                }
            });
            
            // TAMBAHAN: Recalculate parent row untuk update hangtag berdasarkan total
            if (colorSelections[parentUniqueKey]) {
                calculateRowValuesWithColors(parentRow, kebutuhan, colorSelections[parentUniqueKey]);
            }
        }

        function recalculateParentFromChildren(parentRow) {
            if (!parentRow.classList.contains('parent-row')) return;
            
            const parentArtikelCode = parentRow.getAttribute('data-artikel');
            const parentBenangWarna = parentRow.getAttribute('data-benang-warna');
            const parentUniqueKey = `${parentArtikelCode}_${parentBenangWarna}`;
            
            // Ambil kebutuhan parent
            const parentKebutuhanInput = parentRow.querySelector('.kebutuhan-input');
            const parentKebutuhan = parseFloat(parentKebutuhanInput?.value) || 0;
            
            // Recalculate parent dengan mempertimbangkan child yang visible
            if (colorSelections[parentUniqueKey]) {
                calculateRowValuesWithColors(parentRow, parentKebutuhan, colorSelections[parentUniqueKey]);
            }
        }

        function handleRowExpansion(event) {
            const icon = event.target;
            const artikelCode = icon.getAttribute('data-artikel');
            const benangWarna = icon.getAttribute('data-benang-warna');
            const childRows = document.querySelectorAll(`tr[data-parent="${artikelCode}"][data-parent-benang="${benangWarna}"]`);
            
            const parentRow = icon.closest('tr');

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

                // Sync child values with parent
                syncChildValuesWithParent(artikelCode, benangWarna);
                
                // Add color indicators to child rows if not already added
                setTimeout(() => {
                    addChildColorSelectionIndicators(artikelCode, benangWarna);
                }, 100);
            }
            
            // TAMBAHAN: Recalculate parent setelah expand/collapse
            setTimeout(() => {
                recalculateParentFromChildren(parentRow);
                updateTotals();
            }, 100);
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
                        
                        // PERBAIKAN: Setiap child row independen untuk color selection
                        const childArtikelCode = row.getAttribute('data-artikel');
                        const childBenangWarna = row.getAttribute('data-benang-warna');
                        const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                        
                        // Hanya hitung jika child sudah memiliki color selection
                        if (colorSelections[childUniqueKey]) {
                            calculateRowValuesWithColors(row, parseFloat(parentKebutuhan), colorSelections[childUniqueKey]);
                            row.dataset.colorSelection = JSON.stringify(colorSelections[childUniqueKey]);
                        } else {
                            // Reset jika belum ada color selection
                            resetRowCalculations(row);
                        }
                    }
                    if (childMinStock) childMinStock.value = parentMinStock;
                });
            }
        }

        function updateRowDisplayValues(row, calculated) {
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
                        span.textContent = value.toFixed(2);
                        
                        if (value > 0) {
                            span.classList.add('text-success', 'fw-bold');
                            span.classList.remove('text-muted');
                        } else {
                            span.classList.add('text-muted');
                            span.classList.remove('text-success', 'fw-bold');
                        }
                    } else {
                        // Handle string values (untuk penjepit_alumunium)
                        span.textContent = value;
                        span.classList.add('text-info');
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
            
            // Remove existing calculated hidden inputs for this item (KECUALI berat_gr)
            const existingInputs = row.querySelectorAll('input[name*="[acuan_berat]"], input[name*="[benang_berat]"], input[name*="[spx_pth]"], input[name*="[spx_htm]"], input[name*="[krt_pth]"], input[name*="[krt_htm]"]');
            existingInputs.forEach(input => input.remove());

            // UBAH: Jangan buat hidden input untuk berat_gr karena sudah ada dari template
            // Get jenis_benang from row
            const jenisBenangSpan = row.querySelector('td:nth-child(5) span');
            const jenisBenang = jenisBenangSpan ? jenisBenangSpan.textContent.trim() : 'PE 20\'S';

            const fields = {
                'acuan_berat': calculated.acuan_berat,
                'benang_berat': calculated.benang_berat,
                'jenis_benang': jenisBenang, // Tambah ini
                'spx_pth': calculated.spx_pth,
                'spx_htm': calculated.spx_htm,
                'krt_pth': calculated.krt_pth,
                'krt_htm': calculated.krt_htm,
                'hangtag': calculated.hangtag,
                'hanger': calculated.hanger,
                'plastik': calculated.plastik,
                'pack': calculated.pack,
                'struk': calculated.struk,
                'penjepit_alumunium': calculated.penjepit_alumunium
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
                hangtag: 0,      // TAMBAHAN
                hanger: 0,       // TAMBAHAN
                plastik: 0,      // TAMBAHAN
                pack: 0,         // TAMBAHAN
                struk: 0         // TAMBAHAN
            };

            categories.forEach(category => {
                // MODIFIKASI: Hanya include parent rows dan standalone rows (bukan child)
                const parentRows = document.querySelectorAll(`tr.parent-row[data-category="${category}"]`);
                const standaloneRows = document.querySelectorAll(`tr:not(.parent-row):not(.child-row)[data-category="${category}"]`);
                const allRows = [...parentRows, ...standaloneRows];
                
                let categoryTotals = {
                    kebutuhan: 0,
                    min_stock: 0,
                    acuan_berat: 0,
                    benang_berat: 0,
                    spx_putih: 0,
                    spx_hitam: 0,
                    karet_putih: 0,
                    karet_hitam: 0,
                    hangtag: 0,      // TAMBAHAN
                    hanger: 0,       // TAMBAHAN
                    plastik: 0,      // TAMBAHAN
                    pack: 0,         // TAMBAHAN
                    struk: 0         // TAMBAHAN
                };

                allRows.forEach(row => {
                    // Skip hidden rows
                    if (row.style.display === 'none') return;
                    
                    const kebutuhanInput = row.querySelector('.kebutuhan-input');
                    const minStockInput = row.querySelector('.min-stock-input');
                    
                    const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
                    const minStock = parseFloat(minStockInput?.value) || 0;
                    
                    // Include dalam total jika sudah ada color selection atau kebutuhan = 0
                    if (kebutuhan >= 0) {
                        const artikelCode = row.getAttribute('data-artikel');
                        const benangWarna = row.getAttribute('data-benang-warna');
                        const uniqueKey = `${artikelCode}_${benangWarna}`;
                        
                        // Include jika kebutuhan = 0 atau sudah ada color selection
                        if (kebutuhan === 0 || colorSelections[uniqueKey]) {
                            const acuanBerat = parseFloat(row.querySelector('.acuan-berat')?.textContent) || 0;
                            const benangBerat = parseFloat(row.querySelector('.benang-berat')?.textContent) || 0;
                            const spxPutih = parseFloat(row.querySelector('.spx-putih')?.textContent) || 0;
                            const spxHitam = parseFloat(row.querySelector('.spx-hitam')?.textContent) || 0;
                            const karetPutih = parseFloat(row.querySelector('.karet-putih')?.textContent) || 0;
                            const karetHitam = parseFloat(row.querySelector('.karet-hitam')?.textContent) || 0;
                            
                            // TAMBAHAN: Ambil nilai hangtag, hanger, dll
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
                            
                            // TAMBAHAN: Tambahkan ke total
                            categoryTotals.hangtag += hangtag;
                            categoryTotals.hanger += hanger;
                            categoryTotals.plastik += plastik;
                            categoryTotals.pack += pack;
                            categoryTotals.struk += struk;
                        }
                    }
                });

                // Add to grand totals
                Object.entries(categoryTotals).forEach(([key, value]) => {
                    grandTotals[key] += value;
                });
            });
            
            // Update display totals jika ada elemen untuk menampilkannya
            // (implementasi update display sesuai kebutuhan Anda)
        }

        function handleFormSubmit(event) {
            event.preventDefault();
            
            // Show loading state
            submitButton.setAttribute('data-kt-indicator', 'on');
            submitButton.disabled = true;

            // Submit form with color selections
            const formData = new FormData(form);
            
            // Add color selections to form data
            formData.append('color_selections', JSON.stringify(colorSelections));
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Clear stored color selections
                    localStorage.removeItem('mps_color_selections');
                    
                    // Show success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Master Production Schedule berhasil disimpan.',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        // Redirect to index
                        window.location.href = data.redirect || "{{ route('mps-isock-muslim.index') }}";
                    });
                } else {
                    throw new Error(data.message || 'Terjadi kesalahan saat menyimpan data.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: error.message || 'Terjadi kesalahan saat menyimpan data.',
                    confirmButtonText: 'OK'
                });
            })
            .finally(() => {
                // Hide loading state
                submitButton.removeAttribute('data-kt-indicator');
                submitButton.disabled = false;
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
            
            const rows = document.querySelectorAll(`tr[data-artikel="${artikelCode}"][data-benang-warna="${benangWarna}"], tr[data-parent="${artikelCode}"][data-benang-warna="${benangWarna}"]`);
            
            rows.forEach(row => {
                // Remove existing color indicator
                const existingIndicator = row.querySelector('.color-selection-indicator');
                if (existingIndicator) {
                    existingIndicator.remove();
                }
                
                // Create new auto color indicator
                const colorIndicator = createAutoColorIndicator(selectedColors, artikelCode);
                
                const artikelCell = row.querySelector('.artikel-cell') || row.cells[1];
                if (artikelCell) {
                    artikelCell.appendChild(colorIndicator);
                }
            });
        }

        function createAutoColorIndicator(selectedColors, artikelCode) {
            const indicator = document.createElement('div');
            indicator.className = 'color-selection-indicator mt-1';
            
            const selectedColor = selectedColors.spx_putih ? 'putih' : 'hitam';
            const colorDisplay = selectedColor === 'putih' ? 'Putih' : 'Hitam';
            const colorClass = selectedColor === 'putih' ? 'text-dark bg-light border border-dark' : 'text-white bg-dark';
            
            // Determine if color was auto-assigned
            const blackKeywords = ['AG', 'HT', 'NV'];
            const upperArtikelCode = artikelCode.toUpperCase();
            const isAutoBlack = blackKeywords.some(keyword => upperArtikelCode.includes(keyword));
            const autoText = isAutoBlack ? ' (Auto: Hitam)' : ' (Auto: Putih)';
            
            indicator.innerHTML = `
                <div class="d-flex align-items-center">
                    <span class="badge ${colorClass} me-2">
                        <i class="fas fa-circle me-1"></i>
                        ${colorDisplay}${autoText}
                    </span>
                    <small class="text-muted">Otomatis</small>
                </div>
            `;
            
            return indicator;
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

            // Pre-select existing selection if available
            if (existingSelection) {
                const materialColor = existingSelection.spx_putih ? 'putih' : 'hitam';
                const radio = document.querySelector(`input[name="material_color"][value="${materialColor}"]`);
                if (radio) {
                    radio.checked = true;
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

        // Initialize on load
        loadColorSelections();

        // Make functions globally available for inline onclick handlers
        window.editColorSelection = editColorSelection;
        window.removeColorSelection = removeColorSelection;

        // Enhanced form validation before submit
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

            // Validation checks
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


        // Modified submit handler to handle async validation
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
                
                // Collect all items data and ensure kebutuhan is not null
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
                        
                        const itemData = {
                            artikel_code: artikelCode,
                            kebutuhan: parseFloat(kebutuhanValue) || 0,
                            min_stock: parseFloat(row.querySelector('input[name*="[min_stock]"]')?.value) || 0,
                            // UBAH: Pastikan berat_gr diambil dari data asli template, bukan dari input yang mungkin ter-reset
                            berat_gr: parseFloat(row.querySelector('input[name*="[berat_gr]"]')?.value) || 
                                    parseFloat(row.querySelector('.berat-value')?.textContent) ||
                                    parseFloat(row.getAttribute('data-berat')) || 0,
                            jenis_benang: row.querySelector('input[name*="[jenis_benang]"]')?.value || row.querySelector('td:nth-child(5) span')?.textContent?.trim() || 'PE 20\'S',
                            benang_warna: row.querySelector('input[name*="[benang_warna]"]')?.value || 'PUTIH',
                            acuan_berat: parseFloat(row.querySelector('input[name*="[acuan_berat]"]')?.value) || 0,
                            benang_berat: parseFloat(row.querySelector('input[name*="[benang_berat]"]')?.value) || 0,
                            spx_pth: parseFloat(row.querySelector('input[name*="[spx_pth]"]')?.value) || 0,
                            spx_htm: parseFloat(row.querySelector('input[name*="[spx_htm]"]')?.value) || 0,
                            krt_pth: parseFloat(row.querySelector('input[name*="[krt_pth]"]')?.value) || 0,
                            krt_htm: parseFloat(row.querySelector('input[name*="[krt_htm]"]')?.value) || 0,

                            hangtag: parseFloat(row.querySelector('.hangtag')?.textContent) || 0,
                            hanger: parseFloat(row.querySelector('.hanger')?.textContent) || 0,
                            plastik: parseFloat(row.querySelector('.plastik')?.textContent) || 0,
                            pack: parseFloat(row.querySelector('.pack')?.textContent) || 0,
                            struk: parseFloat(row.querySelector('.struk')?.textContent) || 0,
                            penjepit_alumunium: row.querySelector('.penjepit-alumunium')?.textContent || 'tidak'
                        };
                        
                        itemsData.push(itemData);
                    }
                });
                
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
                        window.location.href = data.redirect || "{{ route('mps-isock-muslim.index') }}";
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

        // Debug function for development
        function debugColorSelections() {
            console.log('Current Color Selections:', colorSelections);
            console.log('LocalStorage:', localStorage.getItem('mps_color_selections'));
        }

        // Make debug function available globally
        window.debugColorSelections = debugColorSelections;

    }); // End of DOMContentLoaded

</script>
@endpush