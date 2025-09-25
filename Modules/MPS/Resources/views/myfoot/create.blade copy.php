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
        padding-left: 10px; /* Kurangi padding karena tidak ada icon */
        font-style: italic;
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
            <form id="kt_mps_create_form" class="form d-flex flex-column flex-lg-row" action="{{ route('mps-myfoot.store') }}" method="POST">
                @csrf

                <!--begin::Main column-->
                <div class="d-flex flex-column flex-row-fluid gap-7 gap-lg-10">
                    <!--begin::Template selection-->
                    <div class="card shadow-lg card-flush py-4">
                        <div class="card-header">
                            <div class="card-title">
                                <h2>REKAP KEBUTUHAN ARTIKEL MY FOOT </h2>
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
                                            <th class="min-w-140px text-center">Artikel</th>
                                            <th class="min-w-60px text-center">Kebutuhan</th>
                                            <th class="min-w-80px text-center">Min Stock</th>
                                            <th class="min-w-60px text-center">Berat (gr)</th>
                                            <th class="min-w-60px text-center">Jenis Benang</th>
                                            <th class="min-w-60px text-center">Acuan Berat</th>
                                            <th class="min-w-60px text-center">Warna Benang</th>
                                            <th class="min-w-60px text-center">Berat Benang</th>
                                            <th class="min-w-60px text-center">Spx Putih</th>
                                            <th class="min-w-60px text-center">Spx Hitam</th>
                                            <th class="min-w-60px text-center">Karet Putih</th>
                                            <th class="min-w-60px text-center">Karet Hitam</th>

                                            <!-- TAMBAHAN KOLOM BARU -->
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
                                            <td colspan="18" class="text-center py-3">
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
                                                <span class="fw-bold {{ $template->has_children ? 'parent-artikel' : '' }}">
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
                                            <td><span>{{ $template->jenis_benang }}</span></td>
                                            <td><span class="acuan-berat calculated-value">{{ $template->acuan_berat ?: '0.00' }}</span></td>
                                            <td><span class="benang-info">{{ $template->benang_warna }}</span></td>
                                            <td><span class="benang-berat calculated-value">{{ $template->benang_berat ?: '0.00' }}</span></td>
                                            <td><span class="spx-putih calculated-value">{{ $template->spx_pth ?: '0.00' }}</span></td>
                                            <td><span class="spx-hitam calculated-value">{{ $template->spx_htm ?: '0.00' }}</span></td>
                                            <td><span class="karet-putih calculated-value">{{ $template->krt_pth ?: '0.00' }}</span></td>
                                            <td><span class="karet-hitam calculated-value">{{ $template->krt_htm ?: '0.00' }}</span></td>

                                            <td><span class="hangtag calculated-value">{{ $template->hangtag ?: '0.00' }}</span></td>
                                            <td><span class="hanger calculated-value">{{ $template->hanger ?: '0.00' }}</span></td>
                                            <td><span class="plastik calculated-value">{{ $template->plastik ?: '0.00' }}</span></td>
                                            <td><span class="pack calculated-value">{{ $template->pack ?: '0.00' }}</span></td>
                                            <td><span class="struk calculated-value">{{ $template->struk ?: '0.00' }}</span></td>
                                            <td><span class="penjepit-alumunium">{{ $template->penjepit_alumunium ?: 'Tidak' }}</span></td>
                                        </tr>

                                        <!-- Child Rows (untuk artikel dengan multiple warna benang) -->
                                        @if($template->has_children)
                                        @foreach($template->children as $child)
                                        <tr class="child-row independent-row" 
                                            data-parent="{{ $template->artikel_code }}" 
                                            data-parent-benang="{{ $template->benang_warna }}" 
                                            data-artikel="{{ $child->artikel_code }}"
                                            data-benang-warna="{{ $child->benang_warna }}"
                                            data-unique-key="{{ $child->artikel_code }}_{{ $child->benang_warna }}"
                                            style="display: none;">
                                            <td class="artikel-cell">
                                                <span class="child-artikel">{{ $child->benang_warna }}</span>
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
                                            <td><span>{{ $child->jenis_benang }}</span></td>
                                            <td><span class="acuan-berat calculated-value">{{ $child->acuan_berat ?: '0.00' }}</span></td>
                                            <td><span class="benang-info">{{ $child->benang_warna }}</span></td>
                                            <td><span class="benang-berat calculated-value">{{ $child->benang_berat ?: '0.00' }}</span></td>
                                            <td><span class="spx-putih calculated-value">{{ $child->spx_pth ?: '0.00' }}</span></td>
                                            <td><span class="spx-hitam calculated-value">{{ $child->spx_htm ?: '0.00' }}</span></td>
                                            <td><span class="karet-putih calculated-value">{{ $child->krt_pth ?: '0.00' }}</span></td>
                                            <td><span class="karet-hitam calculated-value">{{ $child->krt_htm ?: '0.00' }}</span></td>
                                            
                                            <td><span class="hangtag text-muted">-</span></td>
                                            <td><span class="hanger text-muted">-</span></td>
                                            <td><span class="plastik text-muted">-</span></td>
                                            <td><span class="pack text-muted">-</span></td>
                                            <td><span class="struk text-muted">-</span></td>
                                            <td><span class="penjepit-alumunium text-muted">-</span></td>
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
                        <a href="{{ route('mps-myfoot.index') }}" class="btn btn-light me-5">Cancel</a>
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
        // createColorSelectionModal();
        autoPopulateColorSelectionsFromTemplate();
        loadColorSelections();
        setTimeout(ensureBeratGrFromTemplate, 100);
        window.debugChildCalculationCategories = debugChildCalculationCategories;
        window.validateChildCalculations = validateChildCalculations;

        function autoPopulateColorSelectionsFromTemplate() {
            console.log('🎨 Auto-populating color selections from template...');
            
            // Process all parent rows to set default colors
            document.querySelectorAll('.parent-row').forEach(row => {
                const artikelCode = row.getAttribute('data-artikel');
                const benangWarna = row.getAttribute('data-benang-warna');
                
                if (artikelCode && benangWarna) {
                    const uniqueKey = `${artikelCode}_${benangWarna}`;
                    
                    // Determine color based on benang_warna from template
                    const selectedColors = determineColorFromBenangWarna(benangWarna);
                    
                    // Store the auto-selected colors
                    colorSelections[uniqueKey] = selectedColors;
                    
                    // Update color indicator immediately
                    updateColorIndicator(uniqueKey, selectedColors);
                    
                    console.log(`✓ Auto-selected colors for ${uniqueKey}:`, selectedColors);
                }
            });
            
            // Also process child rows
            document.querySelectorAll('.child-row').forEach(row => {
                const artikelCode = row.getAttribute('data-artikel');
                const benangWarna = row.getAttribute('data-benang-warna');
                
                if (artikelCode && benangWarna) {
                    const uniqueKey = `${artikelCode}_${benangWarna}`;
                    
                    // Determine color based on benang_warna from template
                    const selectedColors = determineColorFromBenangWarna(benangWarna);
                    
                    // Store the auto-selected colors
                    colorSelections[uniqueKey] = selectedColors;
                    
                    console.log(`✓ Auto-selected colors for child ${uniqueKey}:`, selectedColors);
                }
            });
            
            // Save to localStorage
            saveColorSelections();
            
            console.log('✅ Finished auto-populating color selections');
        }

        function determineColorFromBenangWarna(benangWarna) {
            // Convert to lowercase for case-insensitive comparison
            const warna = benangWarna.toLowerCase();
            
            // Default logic: if benang_warna contains 'hitam', use hitam; otherwise use putih
            const useHitam = warna.includes('hitam') || warna.includes('black');
            
            return {
                spx_putih: !useHitam,   // true if not hitam
                spx_hitam: useHitam,    // true if hitam
                karet_putih: !useHitam, // same as spandex
                karet_hitam: useHitam   // same as spandex
            };
        }

        function initializeEventListeners() {
            addBeratGrSyncListener();
            
            // MODIFIED: Simplified kebutuhan input changes - no more modal popup
            document.querySelectorAll('.kebutuhan-input, .child-kebutuhan').forEach(input => {
                input.addEventListener('input', handleKebutuhanChangeAutoColor); // NEW function name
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
        
        function handleKebutuhanChangeAutoColor(event) {
            const input = event.target;
            const row = input.closest('tr');
            
            // SKIP jika ini adalah child kebutuhan input (karena sudah disabled)
            if (input.classList.contains('child-kebutuhan')) {
                return; // Tidak perlu proses apapun untuk child kebutuhan
            }
            
            const kebutuhan = parseFloat(input.value) || 0;
            
            if (kebutuhan <= 0) {
                // Reset calculations if kebutuhan is 0 or invalid
                resetRowCalculations(row);
                
                // Sembunyikan child rows jika kebutuhan parent = 0
                if (row.classList.contains('parent-row')) {
                    hideChildRows(row);
                }
                
                updateTotals();
                return;
            }

            // Get artikel information - handle hanya parent row
            let artikelCode, benangWarna, uniqueKey;
            
            if (row.classList.contains('parent-row')) {
                const artikelCodeInput = row.querySelector('input[name*="[artikel_code]"]');
                const benangWarnaInput = row.querySelector('input[name*="[benang_warna]"]');
                artikelCode = artikelCodeInput?.value;
                benangWarna = benangWarnaInput?.value;
                
                // Tampilkan dan calculate child rows setelah parent kebutuhan diisi
                showChildRowsAfterParentInput(row, kebutuhan);
                
            } else {
                // Ini tidak akan terjadi karena child kebutuhan disabled
                return;
            }
            
            if (!artikelCode || !benangWarna) return;

            uniqueKey = `${artikelCode}_${benangWarna}`;

            // MODIFIED: Use auto-selected colors instead of showing modal
            if (colorSelections[uniqueKey]) {
                // Colors already auto-selected, just calculate
                calculateRowValuesWithColors(row, kebutuhan, colorSelections[uniqueKey]);
            } else {
                // Auto-determine colors if somehow not set
                const autoSelectedColors = determineColorFromBenangWarna(benangWarna);
                colorSelections[uniqueKey] = autoSelectedColors;
                calculateRowValuesWithColors(row, kebutuhan, autoSelectedColors);
                updateColorIndicator(uniqueKey, autoSelectedColors);
                saveColorSelections();
            }
            
            updateTotals();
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

        // 1. Modifikasi fungsi handleKebutuhanChangeWithColorSelection untuk child rows
        function handleKebutuhanChangeWithColorSelection(event) {
            const input = event.target;
            const row = input.closest('tr');
            
            // SKIP jika ini adalah child kebutuhan input (karena sudah disabled)
            if (input.classList.contains('child-kebutuhan')) {
                return; // Tidak perlu proses apapun untuk child kebutuhan
            }
            
            const kebutuhan = parseFloat(input.value) || 0;
            
            if (kebutuhan <= 0) {
                // Reset calculations if kebutuhan is 0 or invalid
                resetRowCalculations(row);
                
                // Sembunyikan child rows jika kebutuhan parent = 0
                if (row.classList.contains('parent-row')) {
                    hideChildRows(row);
                }
                
                updateTotals();
                return;
            }

            // Get artikel information - handle hanya parent row
            let artikelCode, benangWarna, uniqueKey;
            
            if (row.classList.contains('parent-row')) {
                const artikelCodeInput = row.querySelector('input[name*="[artikel_code]"]');
                const benangWarnaInput = row.querySelector('input[name*="[benang_warna]"]');
                artikelCode = artikelCodeInput?.value;
                benangWarna = benangWarnaInput?.value;
                
                // Tampilkan dan calculate child rows setelah parent kebutuhan diisi
                showChildRowsAfterParentInput(row, kebutuhan);
                
            } else {
                // Ini tidak akan terjadi karena child kebutuhan disabled
                return;
            }
            
            if (!artikelCode || !benangWarna) return;

            uniqueKey = `${artikelCode}_${benangWarna}`;

            // Proses color selection hanya untuk parent row
            if (colorSelections[uniqueKey]) {
                calculateRowValuesWithColors(row, kebutuhan, colorSelections[uniqueKey]);
                updateTotals();
            } else {
                showColorSelectionModal(artikelCode, benangWarna, kebutuhan, row);
            }
        }

        function showChildRowsAfterParentInput(parentRow, kebutuhan) {
            const parentArtikelCode = parentRow.getAttribute('data-artikel');
            const parentBenangWarna = parentRow.getAttribute('data-benang-warna');
            
            // Cari child rows
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
            if (childRows.length > 0) {
                console.log(`🔄 Processing ${childRows.length} child rows for parent ${parentArtikelCode}`);
                
                childRows.forEach((childRow, index) => {
                    // Tampilkan child row
                    childRow.style.display = '';
                    
                    // Enable inputs kecuali kebutuhan
                    const inputs = childRow.querySelectorAll('input');
                    inputs.forEach(input => {
                        if (input.classList.contains('child-kebutuhan')) {
                            // DISABLE input kebutuhan pada child
                            input.disabled = true;
                        } else {
                            input.disabled = false;
                        }
                    });
                    
                    // Auto fill kebutuhan dari parent ke child
                    const childKebutuhanInput = childRow.querySelector('.child-kebutuhan');
                    if (childKebutuhanInput) {
                        childKebutuhanInput.value = kebutuhan;
                    }
                    
                    // Sync min stock dari parent ke child
                    const parentMinStock = parentRow.querySelector('.min-stock-input').value;
                    const childMinStockInput = childRow.querySelector('.child-min-stock');
                    if (childMinStockInput) {
                        childMinStockInput.value = parentMinStock;
                    }
                    
                    // AUTO CALCULATE child row dengan kategori yang tepat
                    calculateChildRowWithoutColorSelection(childRow, kebutuhan);
                    
                    // Debug log untuk child hitam
                    const childBenangWarna = childRow.getAttribute('data-benang-warna');
                    if (childBenangWarna && childBenangWarna.toLowerCase().includes('hitam')) {
                        console.log(`🎯 Child hitam detected: ${parentArtikelCode} - ${childBenangWarna}`);
                    }
                });
            }
        }

        function validateChildCalculations() {
            const issues = [];
            const childRows = document.querySelectorAll('tr.child-row:not([style*="display: none"])');
            
            childRows.forEach((row, index) => {
                const artikelCode = row.getAttribute('data-artikel');
                const benangWarna = row.getAttribute('data-benang-warna');
                const benangBeratSpan = row.querySelector('.benang-berat');
                
                if (artikelCode && benangWarna && benangBeratSpan) {
                    const benangBerat = parseFloat(benangBeratSpan.textContent) || 0;
                    const isHitam = benangWarna.toLowerCase().includes('hitam');
                    const isMT = artikelCode.includes('MT');
                    const parentArtikel = row.getAttribute('data-parent');
                    const childCount = getChildVariationCount(parentArtikel || artikelCode);
                    const totalVariations = childCount + 1;
                    
                    // Validasi khusus untuk child hitam pada artikel 3 variasi
                    if (totalVariations === 3 && isHitam) {
                        const expectedLowBerat = benangBerat < 1; // Dengan 5%, seharusnya lebih kecil
                        if (!expectedLowBerat) {
                            issues.push({
                                artikelCode,
                                benangWarna,
                                issue: `Child hitam pada artikel 3 variasi seharusnya memiliki benang_berat rendah (5%), actual: ${benangBerat}`,
                                row: row
                            });
                        }
                    }
                    
                    // Validasi khusus untuk MT child hitam pada artikel 2 variasi
                    if (totalVariations === 2 && isMT && isHitam) {
                        const kategori = getCalculationCategory(artikelCode, null, row);
                        if (kategori.benang_persen !== 35) {
                            issues.push({
                                artikelCode,
                                benangWarna,
                                issue: `MT child hitam pada artikel 2 variasi seharusnya menggunakan 35%, actual: ${kategori.benang_persen}%`,
                                row: row
                            });
                        }
                    }
                }
            });
            
            if (issues.length > 0) {
                console.warn('Child calculation validation issues:', issues);
            } else {
                console.log('✅ All child calculations validated successfully');
            }
            
            return issues;
        }

        function calculateChildRowWithoutColorSelection(row, kebutuhan) {
            // Get berat_gr untuk child row
            const kebutuhanInput = row.querySelector('.child-kebutuhan');
            let beratGr = 0;
            
            // Prioritas pengambilan berat_gr untuk child:
            if (kebutuhanInput?.getAttribute('data-berat')) {
                beratGr = parseFloat(kebutuhanInput.getAttribute('data-berat'));
            } else if (row.querySelector('input[name*="[berat_gr]"]')) {
                beratGr = parseFloat(row.querySelector('input[name*="[berat_gr]"]').value);
            } else if (row.querySelector('.berat-value')) {
                beratGr = parseFloat(row.querySelector('.berat-value').textContent);
            } else if (row.getAttribute('data-berat')) {
                beratGr = parseFloat(row.getAttribute('data-berat'));
            }

            console.log(`Child row calculation - Artikel: ${row.getAttribute('data-artikel')}, Berat: ${beratGr}, Kebutuhan: ${kebutuhan}`);

            if (beratGr <= 0 || kebutuhan <= 0) {
                resetChildRowCalculations(row);
                return;
            }

            // Get calculation category - PERBAIKAN: Pass row untuk deteksi child hitam
            const artikelCode = row.getAttribute('data-artikel');
            const jenisBarang = row.querySelector('input[name*="[jenis_barang]"]')?.value || row.getAttribute('data-jenis-barang');
            
            // PENTING: Pass row parameter untuk deteksi child hitam
            const kategori = getCalculationCategory(artikelCode, jenisBarang, row);

            // Calculate menggunakan kategori yang sesuai
            const acuanBerat = ((beratGr * kategori.multiplier) * kebutuhan) / 1000;
            const benangBerat = (acuanBerat / 100) * kategori.benang_persen;

            // Child row calculation: Spx dan Karet = 0 (kecuali untuk kondisi khusus tertentu)
            const calculated = {
                acuan_berat: acuanBerat,
                benang_berat: benangBerat,
                spx_pth: 0,        // SELALU 0 untuk child
                spx_htm: 0,        // SELALU 0 untuk child
                krt_pth: 0,        // SELALU 0 untuk child
                krt_htm: 0,        // SELALU 0 untuk child
                berat_gr: beratGr,
                kategori_rumus: kategori
            };

            // Update display values untuk child row
            updateChildRowDisplayValues(row, calculated);

            console.log(`Child calculated values for ${artikelCode} (${kategori.benang_persen}% benang):`, calculated);
        }


        function debugChildCalculationCategories() {
            console.log('=== CHILD CALCULATION CATEGORIES DEBUG ===');
            
            // Debug semua child rows yang visible
            const childRows = document.querySelectorAll('tr.child-row:not([style*="display: none"])');
            
            childRows.forEach((row, index) => {
                const artikelCode = row.getAttribute('data-artikel');
                const benangWarna = row.getAttribute('data-benang-warna');
                const parentArtikel = row.getAttribute('data-parent');
                
                if (artikelCode && benangWarna) {
                    const childCount = getChildVariationCount(parentArtikel || artikelCode);
                    const totalVariations = childCount + 1;
                    const kategori = getCalculationCategory(artikelCode, null, row);
                    const isHitam = benangWarna.toLowerCase().includes('hitam');
                    const isMT = artikelCode.includes('MT');
                    
                    let kategoriType = 'STANDARD';
                    if (totalVariations === 3 && isHitam) {
                        kategoriType = 'CHILD_HITAM_VARIASI_3 (5%)';
                    } else if (totalVariations === 2 && isMT && isHitam) {
                        kategoriType = 'MT_CHILD_HITAM_VARIASI_2 (35%)';
                    } else if (totalVariations === 2 && isMT) {
                        kategoriType = 'MT_VARIASI_2 (40%)';
                    } else if (totalVariations === 3) {
                        kategoriType = 'VARIASI_3 (35%)';
                    }
                    
                    console.log(`Child Row ${index + 1}:`, {
                        artikelCode: artikelCode,
                        benangWarna: benangWarna,
                        parentArtikel: parentArtikel,
                        totalVariations: totalVariations,
                        isHitam: isHitam,
                        isMT: isMT,
                        benang_persen: kategori.benang_persen,
                        spx_persen: kategori.spx_persen,
                        karet_persen: kategori.karet_persen,
                        multiplier: kategori.multiplier,
                        kategoriType: kategoriType
                    });
                }
            });
            
            console.log('=== END CHILD DEBUG ===');
        }

        function updateChildRowDisplayValues(row, calculated) {
            // Update calculated values - child row tidak memiliki warna indicator
            const updates = {
                'acuan-berat': calculated.acuan_berat,
                'benang-berat': calculated.benang_berat,
                'spx-putih': 0,      // Selalu 0
                'spx-hitam': 0,      // Selalu 0
                'karet-putih': 0,    // Selalu 0
                'karet-hitam': 0     // Selalu 0
            };

            Object.entries(updates).forEach(([className, value]) => {
                const span = row.querySelector(`.${className}`);
                if (span) {
                    span.textContent = value.toFixed(2);
                    
                    // Styling khusus untuk child - semua selain acuan-berat dan benang-berat dibuat muted
                    if (className === 'acuan-berat' || className === 'benang-berat') {
                        if (value > 0) {
                            span.classList.add('text-success', 'fw-bold');
                            span.classList.remove('text-muted');
                        }
                    } else {
                        // Spx dan Karet selalu muted karena = 0
                        span.classList.add('text-muted');
                        span.classList.remove('text-success', 'fw-bold');
                    }
                }
            });

            // Store calculated values in hidden inputs untuk form submission
            addCalculatedHiddenInputsForChild(row, calculated);
        }

        // UBAH fungsi addCalculatedHiddenInputsForChild di sekitar baris 693
        function addCalculatedHiddenInputsForChild(row, calculated) {
            const artikelInput = row.querySelector('input[name*="[artikel_code]"]');
            if (!artikelInput) return;

            const namePrefix = artikelInput.name.replace('[artikel_code]', '');
            
            // Remove existing calculated hidden inputs
            const existingInputs = row.querySelectorAll('input[name*="[acuan_berat]"], input[name*="[benang_berat]"], input[name*="[spx_pth]"], input[name*="[spx_htm]"], input[name*="[krt_pth]"], input[name*="[krt_htm]"], input[name*="[berat_gr]"], input[name*="[hangtag]"], input[name*="[hanger]"], input[name*="[plastik]"], input[name*="[pack]"], input[name*="[struk]"], input[name*="[penjepit_alumunium]"]');
            existingInputs.forEach(input => input.remove());

            // Create new hidden inputs dengan nilai child-specific
            const fields = {
                'acuan_berat': calculated.acuan_berat,
                'benang_berat': calculated.benang_berat,
                'spx_pth': 0,        // Child selalu 0
                'spx_htm': 0,        // Child selalu 0
                'krt_pth': 0,        // Child selalu 0
                'krt_htm': 0,        // Child selalu 0
                'berat_gr': calculated.berat_gr || 0,
                // Field baru selalu 0 untuk child
                'hangtag': 0,
                'hanger': 0,
                'plastik': 0,
                'pack': 0,
                'struk': 0,
                'penjepit_alumunium': 'Tidak'
            };

            Object.entries(fields).forEach(([key, value]) => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = `${namePrefix}[${key}]`;
                
                // PERBAIKAN: Handle nilai 0 dengan benar untuk child
                if (key === 'penjepit_alumunium') {
                    hiddenInput.value = value;
                } else if (['hangtag', 'hanger', 'plastik', 'pack', 'struk'].includes(key)) {
                    // Child selalu 0 untuk field ini - simpan sebagai "0"
                    hiddenInput.value = "0";
                } else if (key === 'berat_gr') {
                    hiddenInput.value = value.toString();
                } else {
                    // Field lama (decimal) dengan toFixed(2)
                    hiddenInput.value = (value || 0).toFixed(2);
                }
                
                row.appendChild(hiddenInput);
            });
        }

        function debugCalculationCategories() {
            const allArtikelCodes = [...new Set(Array.from(document.querySelectorAll('[data-artikel]')).map(el => el.getAttribute('data-artikel')))];
            
            console.log('=== CALCULATION CATEGORIES DEBUG ===');
            allArtikelCodes.forEach(artikelCode => {
                if (artikelCode) {
                    const childCount = getChildVariationCount(artikelCode);
                    const totalVariations = childCount + 1;
                    const kategori = getCalculationCategory(artikelCode);
                    
                    console.log(`${artikelCode}:`, {
                        totalVariations: totalVariations,
                        childCount: childCount,
                        benang_persen: kategori.benang_persen,
                        spx_persen: kategori.spx_persen,
                        karet_persen: kategori.karet_persen,
                        multiplier: kategori.multiplier
                    });
                }
            });
            console.log('=== END DEBUG ===');
        }

        // UBAH fungsi addCalculatedHiddenInputs di sekitar baris 742
        function addCalculatedHiddenInputs(row, calculated) {
            const artikelInput = row.querySelector('input[name*="[artikel_code]"]');
            if (!artikelInput) return;

            const namePrefix = artikelInput.name.replace('[artikel_code]', '');
            
            // Remove existing calculated hidden inputs for this item
            const existingInputs = row.querySelectorAll('input[name*="[acuan_berat]"], input[name*="[benang_berat]"], input[name*="[spx_pth]"], input[name*="[spx_htm]"], input[name*="[krt_pth]"], input[name*="[krt_htm]"], input[name*="[berat_gr]"], input[name*="[hangtag]"], input[name*="[hanger]"], input[name*="[plastik]"], input[name*="[pack]"], input[name*="[struk]"], input[name*="[penjepit_alumunium]"]');
            existingInputs.forEach(input => input.remove());

            // Create new hidden inputs
            const fields = {
                'acuan_berat': calculated.acuan_berat,
                'benang_berat': calculated.benang_berat,
                'spx_pth': calculated.spx_pth,
                'spx_htm': calculated.spx_htm,
                'krt_pth': calculated.krt_pth,
                'krt_htm': calculated.krt_htm,
                'berat_gr': calculated.berat_gr || 0,
                'hangtag': calculated.hangtag || 0,
                'hanger': calculated.hanger || 0,
                'plastik': calculated.plastik || 0,
                'pack': calculated.pack || 0,
                'struk': calculated.struk || 0,
                'penjepit_alumunium': calculated.penjepit_alumunium || 'Tidak'
            };

            Object.entries(fields).forEach(([key, value]) => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = `${namePrefix}[${key}]`;
                
                // PERBAIKAN: Beda handling untuk tipe data yang berbeda
                if (key === 'penjepit_alumunium') {
                    hiddenInput.value = value;
                } else if (['hangtag', 'hanger', 'plastik', 'pack', 'struk'].includes(key)) {
                    // Field baru sebagai INTEGER - tidak pakai toFixed
                    // hiddenInput.value = Math.round(value || 0).toString();
                    hiddenInput.value = (value || 0).toFixed(2);
                } else {
                    // Field lama (decimal) dengan toFixed(2)
                    hiddenInput.value = (value || 0).toFixed(2);
                }
                
                row.appendChild(hiddenInput);
            });
        }
        
        function resetChildRowCalculations(row) {
            const resetValues = {
                acuan_berat: 0,
                benang_berat: 0,
                spx_pth: 0,
                spx_htm: 0,
                krt_pth: 0,
                krt_htm: 0,
                // TAMBAHAN: field baru untuk child selalu 0/kosong
                hangtag: 0,
                hanger: 0,
                plastik: 0,
                pack: 0,
                struk: 0,
                penjepit_alumunium: '-'
            };

            updateChildRowDisplayValues(row, resetValues);
        }

        function hideChildRows(parentRow) {
            const parentArtikelCode = parentRow.getAttribute('data-artikel');
            const parentBenangWarna = parentRow.getAttribute('data-benang-warna');
            
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
            childRows.forEach(childRow => {
                // Sembunyikan child row
                childRow.style.display = 'none';
                
                // Disable semua inputs pada child
                const inputs = childRow.querySelectorAll('input');
                inputs.forEach(input => {
                    input.disabled = true;
                });
                
                // Reset child calculations
                resetChildRowCalculations(childRow);
            });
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

        function getCalculationCategory(artikelCode, jenisBarang, row = null) {
            // Hitung jumlah total variasi benang untuk artikel ini
            const childCount = getChildVariationCount(artikelCode);
            const totalVariations = childCount + 1; // +1 untuk parent row
            
            console.log(`Artikel ${artikelCode} memiliki ${totalVariations} variasi benang (${childCount} child + 1 parent)`);
            
            // TAMBAHAN: Deteksi apakah ini child row dengan warna benang hitam dan artikel MT
            let isChildRowHitam = false;
            let isArtikelMT = false;
            
            if (row && row.classList.contains('child-row')) {
                const benangWarna = row.getAttribute('data-benang-warna') || 
                                row.querySelector('input[name*="[benang_warna]"]')?.value;
                if (benangWarna && benangWarna.toLowerCase().includes('hitam')) {
                    isChildRowHitam = true;
                }
            }
            
            // Deteksi artikel MT
            if (artikelCode?.includes('MT')) {
                isArtikelMT = true;
            }
            
            // Definisi kategori berdasarkan jumlah variasi dan artikel code
            const kategoriRumus = {
                // BARU: Khusus untuk child row hitam pada artikel 3 variasi
                'CHILD_HITAM_VARIASI_3': {
                    benang_persen: 5,      // Khusus child hitam = 5%
                    spx_persen: 0,         // Child tidak ada spx
                    karet_persen: 0,       // Child tidak ada karet
                    multiplier: 25.2
                },
                
                // BARU: Khusus untuk child row hitam pada artikel MT dengan 2 variasi
                'MT_CHILD_HITAM_VARIASI_2': {
                    benang_persen: 35,     // Khusus MT child hitam = 35%
                    spx_persen: 0,         // Child tidak ada spx
                    karet_persen: 0,       // Child tidak ada karet
                    multiplier: 25.2
                },
                
                // Untuk artikel dengan 3 variasi benang (2 child + 1 parent) - PARENT/CHILD NON-HITAM
                'VARIASI_3': {
                    benang_persen: 35,     // Berubah dari 75 ke 35
                    spx_persen: 20,        // Tetap 20 (hanya untuk parent)
                    karet_persen: 5,       // Tetap 5 (hanya untuk parent)
                    multiplier: 25.2
                },
                
                // Untuk artikel MT dengan 2 variasi benang (1 child + 1 parent) - PARENT/CHILD NON-HITAM
                'MT_VARIASI_2': {
                    benang_persen: 40,     // Khusus MT dengan 2 variasi
                    spx_persen: 35,        // Berubah dari 20 ke 35 (hanya untuk parent)
                    karet_persen: 5,       // Berubah dari 10 ke 5 (hanya untuk parent)
                    multiplier: 25.2
                },
                
                // Untuk artikel MT dengan 1 variasi (tidak ada child)
                'MT_SINGLE': {
                    benang_persen: 35,     // MT single variasi
                    spx_persen: 30,
                    karet_persen: 10,
                    multiplier: 25.2
                },
                
                // Untuk artikel non-MT dengan 2 variasi
                'NON_MT_VARIASI_2': {
                    benang_persen: 75,     // Default untuk non-MT 2 variasi
                    spx_persen: 20,        // Hanya untuk parent
                    karet_persen: 5,       // Hanya untuk parent
                    multiplier: 25.2
                },
                
                // Default untuk artikel dengan 1 variasi (tidak ada child)
                'DEFAULT_SINGLE': {
                    benang_persen: 75,
                    spx_persen: 20,
                    karet_persen: 5,
                    multiplier: 25.2
                }
            };
            
            // Logic penentuan kategori berdasarkan artikel dan jumlah variasi
            if (totalVariations === 3) {
                // KONDISI KHUSUS: Child row hitam pada artikel 3 variasi
                if (isChildRowHitam) {
                    console.log(`🎯 Using CHILD_HITAM_VARIASI_3 for ${artikelCode} child hitam`);
                    return kategoriRumus['CHILD_HITAM_VARIASI_3'];
                }
                
                // Artikel dengan 3 variasi benang (parent atau child non-hitam)
                return kategoriRumus['VARIASI_3'];
                
            } else if (totalVariations === 2) {
                // KONDISI KHUSUS: Child row hitam pada artikel MT dengan 2 variasi
                if (isArtikelMT && isChildRowHitam) {
                    console.log(`🎯 Using MT_CHILD_HITAM_VARIASI_2 for ${artikelCode} MT child hitam`);
                    return kategoriRumus['MT_CHILD_HITAM_VARIASI_2'];
                }
                
                // Artikel dengan 2 variasi benang (parent atau child non-hitam)
                if (isArtikelMT) {
                    return kategoriRumus['MT_VARIASI_2'];
                } else {
                    return kategoriRumus['NON_MT_VARIASI_2'];
                }
                
            } else {
                // Artikel dengan 1 variasi (single)
                if (isArtikelMT) {
                    return kategoriRumus['MT_SINGLE'];
                } else {
                    return kategoriRumus['DEFAULT_SINGLE'];
                }
            }
        }

        function getChildVariationCount(artikelCode) {
            if (!artikelCode) return 0;
            
            // Cari parent row untuk artikel ini
            const parentRows = document.querySelectorAll(`tr.parent-row[data-artikel="${artikelCode}"]`);
            
            let maxChildCount = 0;
            
            parentRows.forEach(parentRow => {
                const parentBenangWarna = parentRow.getAttribute('data-benang-warna');
                
                // Hitung child rows untuk parent ini
                const childRows = document.querySelectorAll(`tr[data-parent="${artikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
                const childCount = childRows.length;
                
                if (childCount > maxChildCount) {
                    maxChildCount = childCount;
                }
            });
            
            return maxChildCount;
        }

        function calculateRowValuesWithColors(row, kebutuhan, selectedColors) {
            // PERBAIKAN: Ambil berat dari berbagai kemungkinan sumber
            const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
            let beratGr = 0; // PASTIKAN variabel beratGr dideklarasikan dengan let/const
            
            // Prioritas pengambilan berat_gr:
            // 1. Dari data attribute pada input kebutuhan
            if (kebutuhanInput?.getAttribute('data-berat')) {
                beratGr = parseFloat(kebutuhanInput.getAttribute('data-berat'));
            }
            // 2. Dari hidden input berat_gr
            else if (row.querySelector('input[name*="[berat_gr]"]')) {
                beratGr = parseFloat(row.querySelector('input[name*="[berat_gr]"]').value);
            }
            // 3. Dari span dengan class berat-value
            else if (row.querySelector('.berat-value')) {
                beratGr = parseFloat(row.querySelector('.berat-value').textContent);
            }
            // 4. Dari data attribute pada row
            else if (row.getAttribute('data-berat')) {
                beratGr = parseFloat(row.getAttribute('data-berat'));
            }
            // 5. Dari cell yang berisi informasi berat (misal kolom ke-3 atau ke-4)
            else if (row.cells && row.cells.length > 3) {
                // Coba ambil dari cell yang mungkin berisi berat
                for (let i = 2; i < Math.min(row.cells.length, 6); i++) {
                    const cellText = row.cells[i].textContent.trim();
                    const cellValue = parseFloat(cellText);
                    if (!isNaN(cellValue) && cellValue > 0) {
                        beratGr = cellValue;
                        break;
                    }
                }
            }

            console.log(`Debug berat_gr untuk row:`, {
                artikelCode: row.getAttribute('data-artikel'),
                beratGr: beratGr,
                kebutuhan: kebutuhan
            });

            // PERBAIKAN: Pisahkan validasi berat_gr dan kebutuhan
            if (beratGr <= 0) {
                console.warn(`Invalid berat_gr (${beratGr}) for row`);
                resetRowCalculations(row);
                return;
            }

            if (kebutuhan <= 0) {
                console.log(`Kebutuhan is 0, resetting calculations but keeping berat_gr`);
                const calculated = {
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
                    penjepit_alumunium: 'Tidak',
                    berat_gr: beratGr
                };
                updateRowDisplayValues(row, calculated);
                row.dataset.beratGr = beratGr;
                return;
            }

            // Get artikel info for categorization
            const artikelCode = row.getAttribute('data-artikel') || 
                            row.querySelector('input[name*="[artikel_code]"]')?.value;
            const jenisBarang = row.querySelector('input[name*="[jenis_barang]"]')?.value || 
                            row.getAttribute('data-jenis-barang');
            
            // Get calculation category and percentages
            const kategori = getCalculationCategory(artikelCode, jenisBarang, row);

            console.log(`Calculation for ${artikelCode}:`, {
                beratGr,
                kebutuhan,
                kategori: kategori,
                multiplier: kategori.multiplier,
                benang_persen: kategori.benang_persen
            });

            // Calculate base values menggunakan kategori yang sesuai
            const acuanBerat = ((beratGr * kategori.multiplier) * kebutuhan) / 1000;
            const benangBerat = (acuanBerat / 100) * kategori.benang_persen;

            // Calculate color-specific values dengan persentase dinamis
            const spxPutih = selectedColors.spx_putih ? (acuanBerat / 100) * kategori.spx_persen : 0;
            const spxHitam = selectedColors.spx_hitam ? (acuanBerat / 100) * kategori.spx_persen : 0;
            const karetPutih = selectedColors.karet_putih ? (acuanBerat / 100) * kategori.karet_persen : 0;
            const karetHitam = selectedColors.karet_hitam ? (acuanBerat / 100) * kategori.karet_persen : 0;

            // PERBAIKAN: Perhitungan untuk kolom baru (hanya untuk parent row)
            let hangtag = 0, hanger = 0, plastik = 0, pack = 0, struk = 0;
            let penjepitAlumunium = 'Tidak';
            
            if (row.classList.contains('parent-row') && kebutuhan > 0) {
                // PENTING: Pastikan perhitungan menggunakan nilai kebutuhan yang benar
                hangtag = kebutuhan * 12;
                hanger = kebutuhan * 12;
                plastik = kebutuhan * 12;
                pack = kebutuhan * 1;
                struk = kebutuhan * 12;
                penjepitAlumunium = 'Tidak'; // default value
                
                // Debug log untuk memastikan perhitungan benar
                console.log(`Field calculations for kebutuhan ${kebutuhan}:`, {
                    hangtag: hangtag,
                    hanger: hanger,
                    plastik: plastik,
                    pack: pack,
                    struk: struk
                });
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
                kategori_rumus: kategori,
                berat_gr: beratGr
            };

            // Update display values in the row
            updateRowDisplayValues(row, calculated);

            // Store color selection and category in row data
            row.dataset.colorSelection = JSON.stringify(selectedColors);
            row.dataset.kategoriRumus = JSON.stringify(kategori);
            row.dataset.beratGr = beratGr;
        }

        function debugCalculation(artikelCode, beratGr, kebutuhan) {
            const kategori = getCalculationCategory(artikelCode);
            const acuanBerat = ((beratGr * kategori.multiplier) * kebutuhan) / 1000;
            const benangBerat = (acuanBerat / 100) * kategori.benang_persen;
            
            console.log(`Debug ${artikelCode}:`, {
                beratGr,
                kebutuhan,
                multiplier: kategori.multiplier,
                benang_persen: kategori.benang_persen,
                acuanBerat,
                benangBerat
            });
        }

        function resetRowCalculations(row) {
            const resetValues = {
                acuan_berat: 0,
                benang_berat: 0,
                spx_pth: 0,
                spx_htm: 0,
                krt_pth: 0,
                krt_htm: 0,
                // TAMBAHAN: field baru
                hangtag: 0,
                hanger: 0,
                plastik: 0,
                pack: 0,
                struk: 0,
                penjepit_alumunium: 'Tidak'
            };

            updateRowDisplayValues(row, resetValues);
            delete row.dataset.colorSelection;
        }

        function handleParentChildSync(parentRow, kebutuhan) {
            if (!parentRow.classList.contains('parent-row')) return;
            
            const parentArtikelCode = parentRow.getAttribute('data-artikel');
            const parentBenangWarna = parentRow.getAttribute('data-benang-warna');

            // Update child values yang sudah visible
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            childRows.forEach(childRow => {
                if (childRow.style.display !== 'none') {
                    const childKebutuhan = childRow.querySelector('.child-kebutuhan');
                    if (childKebutuhan) {
                        // Update kebutuhan child (tetap disabled)
                        childKebutuhan.value = kebutuhan;
                        
                        // Recalculate child dengan nilai baru
                        calculateChildRowWithoutColorSelection(childRow, kebutuhan);
                    }
                }
            });
        }

        function addColorSelectionRequiredIndicator(row) {
            // Remove existing indicator
            const existingIndicator = row.querySelector('.color-required-indicator');
            if (existingIndicator) {
                existingIndicator.remove();
            }
            
            // Add indicator that color selection is required
            const indicator = document.createElement('div');
            indicator.className = 'color-required-indicator mt-1';
            indicator.innerHTML = `
                <span class="badge bg-warning text-dark">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Pilih Warna
                </span>
            `;
            
            const artikelCell = row.querySelector('.artikel-cell') || row.cells[1];
            if (artikelCell) {
                artikelCell.appendChild(indicator);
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
                        // PERBAIKAN: Field baru tampilkan sebagai integer (tanpa desimal) tapi simpan nilai asli
                        if (['hangtag', 'hanger', 'plastik', 'pack', 'struk'].includes(className)) {
                            // Tampilkan sebagai integer di UI
                            span.textContent = Math.round(value).toString();
                        } else {
                            // Field lama tetap dengan 2 desimal
                            span.textContent = value.toFixed(2);
                        }
                        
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
            
            // Remove existing calculated hidden inputs for this item
            const existingInputs = row.querySelectorAll('input[name*="[acuan_berat]"], input[name*="[benang_berat]"], input[name*="[spx_pth]"], input[name*="[spx_htm]"], input[name*="[krt_pth]"], input[name*="[krt_htm]"], input[name*="[berat_gr]"], input[name*="[hangtag]"], input[name*="[hanger]"], input[name*="[plastik]"], input[name*="[pack]"], input[name*="[struk]"], input[name*="[penjepit_alumunium]"]');
            existingInputs.forEach(input => input.remove());

            // Create new hidden inputs
            const fields = {
                'acuan_berat': calculated.acuan_berat,
                'benang_berat': calculated.benang_berat,
                'spx_pth': calculated.spx_pth,
                'spx_htm': calculated.spx_htm,
                'krt_pth': calculated.krt_pth,
                'krt_htm': calculated.krt_htm,
                'berat_gr': calculated.berat_gr || 0,
                'hangtag': calculated.hangtag || 0,
                'hanger': calculated.hanger || 0,
                'plastik': calculated.plastik || 0,
                'pack': calculated.pack || 0,
                'struk': calculated.struk || 0,
                'penjepit_alumunium': calculated.penjepit_alumunium || 'Tidak'
            };

            Object.entries(fields).forEach(([key, value]) => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = `${namePrefix}[${key}]`;
                
                // PERBAIKAN: Semua field numeric menggunakan nilai asli (tidak dibulatkan)
                if (key === 'penjepit_alumunium') {
                    hiddenInput.value = value;
                } else {
                    // PENTING: Jangan gunakan toFixed(2) untuk field yang seharusnya integer besar
                    // Gunakan nilai asli untuk hangtag, hanger, plastik, pack, struk
                    if (['hangtag', 'hanger', 'plastik', 'pack', 'struk'].includes(key)) {
                        // Simpan sebagai nilai desimal penuh (tidak dipotong)
                        hiddenInput.value = (value || 0).toString();
                    } else {
                        // Field lama tetap menggunakan toFixed(2)
                        hiddenInput.value = (value || 0).toFixed(2);
                    }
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
                karet_hitam: 0
            };

            categories.forEach(category => {
                // Include both parent and visible child rows
                const parentRows = document.querySelectorAll(`tr.parent-row[data-category="${category}"]`);
                const childRows = document.querySelectorAll(`tr.child-row`); // Semua child rows
                const allRows = [...parentRows, ...childRows];
                
                let categoryTotals = {
                    kebutuhan: 0,
                    min_stock: 0,
                    acuan_berat: 0,
                    benang_berat: 0,
                    spx_putih: 0,
                    spx_hitam: 0,
                    karet_putih: 0,
                    karet_hitam: 0
                };

                allRows.forEach(row => {
                    // Skip hidden child rows
                    if (row.style.display === 'none') return;
                    
                    const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                    const minStockInput = row.querySelector('.min-stock-input') || row.querySelector('.child-min-stock');
                    
                    const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
                    const minStock = parseFloat(minStockInput?.value) || 0;
                    
                    if (kebutuhan > 0) {
                        // Untuk parent row, cek color selection
                        if (row.classList.contains('parent-row')) {
                            const artikelCode = row.getAttribute('data-artikel');
                            const benangWarna = row.getAttribute('data-benang-warna');
                            const uniqueKey = `${artikelCode}_${benangWarna}`;
                            
                            // Hanya include dalam total jika sudah ada color selection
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
                            }
                        } else if (row.classList.contains('child-row')) {
                            // Untuk child row, langsung include (tidak perlu color selection)
                            const acuanBerat = parseFloat(row.querySelector('.acuan-berat')?.textContent) || 0;
                            const benangBerat = parseFloat(row.querySelector('.benang-berat')?.textContent) || 0;
                            // Child row: spx dan karet selalu 0

                            categoryTotals.kebutuhan += kebutuhan;
                            categoryTotals.min_stock += minStock;
                            categoryTotals.acuan_berat += acuanBerat;
                            categoryTotals.benang_berat += benangBerat;
                            // spx dan karet tidak ditambah karena child = 0
                        }
                    }
                });

                // Add to grand totals
                Object.entries(categoryTotals).forEach(([key, value]) => {
                    grandTotals[key] += value;
                });
            });
        }        

        function ensureBeratGrFromTemplate() {
            console.log('🔍 Scanning template for berat_gr values...');
            
            // Jalankan setelah DOM fully loaded dan data template ter-render
            document.querySelectorAll('.parent-row, tr:not(.parent-row)').forEach((row, index) => {
                const artikelCode = row.getAttribute('data-artikel') || row.querySelector('input[name*="[artikel_code]"]')?.value;
                
                if (artikelCode) {
                    let beratGr = 0;
                    let source = '';
                    
                    // Cari berat_gr dari berbagai sumber yang mungkin ada di template
                    const possibleSources = [
                        { 
                            element: row.querySelector('input[name*="[berat_gr]"]'), 
                            type: 'hidden_input_berat_gr',
                            getValue: (el) => parseFloat(el.value) 
                        },
                        { 
                            element: row.querySelector('.berat-value'), 
                            type: 'span_berat_value',
                            getValue: (el) => parseFloat(el.textContent) 
                        },
                        { 
                            element: row.querySelector('[data-berat]'), 
                            type: 'data_berat_attribute',
                            getValue: (el) => parseFloat(el.getAttribute('data-berat')) 
                        },
                        { 
                            element: row.querySelector('.kebutuhan-input[data-berat]'), 
                            type: 'kebutuhan_input_data_berat',
                            getValue: (el) => parseFloat(el.getAttribute('data-berat')) 
                        },
                        { 
                            element: row.querySelector('.child-kebutuhan[data-berat]'), 
                            type: 'child_kebutuhan_data_berat',
                            getValue: (el) => parseFloat(el.getAttribute('data-berat')) 
                        }
                    ];
                    
                    // Tambahan: Cari dari semua input yang name-nya mengandung 'berat'
                    const beratInputs = row.querySelectorAll('input[name*="berat"]');
                    beratInputs.forEach(input => {
                        possibleSources.push({
                            element: input,
                            type: `input_${input.name}`,
                            getValue: (el) => parseFloat(el.value)
                        });
                    });
                    
                    // Tambahan: Cari dari cells yang mungkin berisi angka (berat)
                    if (row.cells) {
                        Array.from(row.cells).forEach((cell, cellIndex) => {
                            const cellText = cell.textContent.trim();
                            const cellValue = parseFloat(cellText);
                            if (!isNaN(cellValue) && cellValue > 0 && cellValue < 10000) { // reasonable range for berat
                                possibleSources.push({
                                    element: cell,
                                    type: `cell_${cellIndex}`,
                                    getValue: () => cellValue
                                });
                            }
                        });
                    }
                    
                    // Coba semua sumber sampai dapat nilai yang valid
                    possibleSources.forEach(sourceObj => {
                        if (sourceObj.element && !beratGr) {
                            try {
                                const value = sourceObj.getValue(sourceObj.element);
                                if (!isNaN(value) && value > 0) {
                                    beratGr = value;
                                    source = sourceObj.type;
                                }
                            } catch (e) {
                                // ignore error, try next source
                            }
                        }
                    });
                    
                    // Simpan ke dataset row untuk referensi nanti
                    if (beratGr > 0) {
                        row.dataset.beratGr = beratGr;
                        console.log(`✓ Loaded berat_gr for ${artikelCode}: ${beratGr} (from: ${source})`);
                        
                        // TAMBAHAN: Buat/update hidden input untuk memastikan ter-submit
                        let hiddenInput = row.querySelector('input[name*="[berat_gr]"]');
                        if (!hiddenInput) {
                            hiddenInput = document.createElement('input');
                            hiddenInput.type = 'hidden';
                            // Cari pattern name yang tepat dari input lain di row yang sama
                            const otherInput = row.querySelector('input[name*="[artikel_code]"]');
                            if (otherInput) {
                                const namePrefix = otherInput.name.replace('[artikel_code]', '');
                                hiddenInput.name = `${namePrefix}[berat_gr]`;
                            } else {
                                hiddenInput.name = `items[${index}][berat_gr]`;
                            }
                            row.appendChild(hiddenInput);
                        }
                        hiddenInput.value = beratGr;
                        
                    } else {
                        console.error(`❌ Could not find berat_gr for artikel: ${artikelCode}`, {
                            row: row,
                            rowHTML: row.outerHTML.substring(0, 200) + '...',
                            availableInputs: Array.from(row.querySelectorAll('input')).map(inp => ({
                                name: inp.name, 
                                value: inp.value
                            }))
                        });
                    }
                }
            });
            
            console.log('✅ Finished scanning template for berat_gr values');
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
                
                // Create new simplified color indicator (without edit button)
                const colorIndicator = createSimpleColorIndicator(selectedColors);
                
                // Find the appropriate cell to append the indicator
                const artikelCell = row.querySelector('.artikel-cell') || row.cells[1];
                if (artikelCell) {
                    artikelCell.appendChild(colorIndicator);
                }
            });
        }

        function createSimpleColorIndicator(selectedColors) {
            const indicator = document.createElement('div');
            indicator.className = 'color-selection-indicator mt-1';
            
            const selectedColor = selectedColors.spx_putih ? 'putih' : 'hitam';
            const colorDisplay = selectedColor === 'putih' ? 'Putih' : 'Hitam';
            const colorClass = selectedColor === 'putih' ? 'text-dark bg-light border border-dark' : 'text-white bg-dark';
            
            indicator.innerHTML = ``;
            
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

        // function addChildColorSelectionIndicators(parentArtikelCode, parentBenangWarna) {
        //     // PERBAIKAN: Jangan otomatis assign parent color ke child
        //     // Biarkan setiap child row memiliki color selection independen
            
        //     // Find child rows
        //     const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);
            
        //     childRows.forEach(childRow => {
        //         const childArtikelCode = childRow.getAttribute('data-artikel');
        //         const childBenangWarna = childRow.getAttribute('data-benang-warna');
                
        //         if (childArtikelCode && childBenangWarna) {
        //             const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                    
        //             // Hanya tampilkan indicator jika child sudah memiliki color selection
        //             if (colorSelections[childUniqueKey]) {
        //                 updateColorIndicator(childUniqueKey, colorSelections[childUniqueKey]);
        //             }
        //         }
        //     });
        // }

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
                } else {
                    // If no saved selections, auto-populate from template
                    autoPopulateColorSelectionsFromTemplate();
                }
            } catch (error) {
                console.warn('Could not load color selections from localStorage:', error);
                colorSelections = {};
                // Fallback to auto-populate
                autoPopulateColorSelectionsFromTemplate();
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
            let invalidCategories = [];
            
            rows.forEach(row => {
                const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
                const artikelCode = row.getAttribute('data-artikel') || row.querySelector('input[name*="[artikel_code]"]')?.value;
                
                if (artikelCode && kebutuhan > 0) {
                    hasValidData = true;
                    
                    // Validate calculation category
                    const jenisBarang = row.querySelector('input[name*="[jenis_barang]"]')?.value;
                    const kategori = getCalculationCategory(artikelCode, jenisBarang, row);
                    
                    if (!kategori || !kategori.benang_persen) {
                        invalidCategories.push(artikelCode);
                    }
                }
            });

            // Check for validation errors
            if (!hasValidData) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Tidak Valid',
                    text: 'Tidak ada data valid yang dapat disimpan. Minimal satu artikel harus memiliki kebutuhan > 0.',
                    confirmButtonText: 'OK'
                });
                return false;
            }
            
            if (invalidCategories.length > 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Kategori Perhitungan Tidak Ditemukan',
                    html: `Artikel berikut tidak memiliki kategori perhitungan yang valid:<br><br>${invalidCategories.join('<br>')}`,
                    confirmButtonText: 'OK'
                });
                return false;
            }

            return true; // No need to check for color selections anymore
        }

        // Modified submit handler to handle async validation
        async function handleFormSubmit(event) {
            event.preventDefault();
            
            try {
                // Validate form
                const validationResult = validateFormBeforeSubmit();
                const isValid = validationResult instanceof Promise ? await validationResult : validationResult;
                
                if (!isValid) {
                    return;
                }
                
                // Show loading state
                submitButton.setAttribute('data-kt-indicator', 'on');
                submitButton.disabled = true;

                // Prepare form data
                const formData = new FormData(form);
                
                // Collect all items data dengan improved berat_gr detection
                const itemsData = [];
                const rows = document.querySelectorAll('.parent-row, tr:not(.parent-row):not([style*="display: none"])');
                
                rows.forEach((row, index) => {
                    const artikelCode = row.getAttribute('data-artikel') || row.querySelector('input[name*="[artikel_code]"]')?.value;
                    
                    if (artikelCode) {
                        const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                        let kebutuhanValue = kebutuhanInput?.value;
                        
                        // Handle null/empty values untuk kebutuhan
                        if (kebutuhanValue === null || kebutuhanValue === undefined || kebutuhanValue === '' || kebutuhanValue === 'null') {
                            kebutuhanValue = 0;
                        }

                        // PERBAIKAN: Improved berat_gr detection dengan multiple fallback
                        let beratGr = 0; // PASTIKAN dideklarasikan dengan let
                        
                        // 1. Dari dataset yang sudah disimpan saat calculation
                        if (row.dataset.beratGr) {
                            beratGr = parseFloat(row.dataset.beratGr);
                        }
                        // 2. Dari hidden input yang mungkin sudah ada
                        else if (row.querySelector('input[name*="[berat_gr]"]')) {
                            beratGr = parseFloat(row.querySelector('input[name*="[berat_gr]"]').value);
                        }
                        // 3. Dari data attribute pada kebutuhan input
                        else if (kebutuhanInput?.getAttribute('data-berat')) {
                            beratGr = parseFloat(kebutuhanInput.getAttribute('data-berat'));
                        }
                        // 4. Dari span berat-value
                        else if (row.querySelector('.berat-value')) {
                            beratGr = parseFloat(row.querySelector('.berat-value').textContent);
                        }
                        // 5. Dari data attribute pada row
                        else if (row.getAttribute('data-berat')) {
                            beratGr = parseFloat(row.getAttribute('data-berat'));
                        }
                        // 6. TAMBAHAN: Fallback ke nilai default jika tidak ditemukan
                        else {
                            console.warn(`beratGr not found for ${artikelCode}, using default value 0`);
                            beratGr = 0;
                        }

                        // PERBAIKAN: Pastikan beratGr tidak NaN
                        if (isNaN(beratGr)) {
                            console.warn(`beratGr is NaN for ${artikelCode}, setting to 0`);
                            beratGr = 0;
                        }

                        console.log(`Final data for ${artikelCode}:`, {
                            kebutuhan: parseFloat(kebutuhanValue),
                            beratGr: beratGr
                        });

                        const itemData = {
                            artikel_code: artikelCode,
                            kebutuhan: parseFloat(kebutuhanValue) || 0,
                            min_stock: parseFloat(row.querySelector('input[name*="[min_stock]"]')?.value) || 0,
                            berat_gr: beratGr || 0, // PERBAIKAN: Gunakan berat_gr yang sudah di-detect
                            jenis_benang: row.querySelector('input[name*="[jenis_benang]"]')?.value || 'PE 20\'S',
                            benang_warna: row.querySelector('input[name*="[benang_warna]"]')?.value || 'PUTIH',
                            acuan_berat: parseFloat(row.querySelector('input[name*="[acuan_berat]"]')?.value) || 0,
                            benang_berat: parseFloat(row.querySelector('input[name*="[benang_berat]"]')?.value) || 0,
                            spx_pth: parseFloat(row.querySelector('input[name*="[spx_pth]"]')?.value) || 0,
                            spx_htm: parseFloat(row.querySelector('input[name*="[spx_htm]"]')?.value) || 0,
                            krt_pth: parseFloat(row.querySelector('input[name*="[krt_pth]"]')?.value) || 0,
                            krt_htm: parseFloat(row.querySelector('input[name*="[krt_htm]"]')?.value) || 0,
                            // TAMBAHAN: field baru
                            hangtag: parseFloat(row.querySelector('input[name*="[hangtag]"]')?.value) || 0,
                            hanger: parseFloat(row.querySelector('input[name*="[hanger]"]')?.value) || 0,
                            plastik: parseFloat(row.querySelector('input[name*="[plastik]"]')?.value) || 0,
                            pack: parseFloat(row.querySelector('input[name*="[pack]"]')?.value) || 0,
                            struk: parseFloat(row.querySelector('input[name*="[struk]"]')?.value) || 0,
                            penjepit_alumunium: row.querySelector('input[name*="[penjepit_alumunium]"]')?.value || 'Tidak'
                        };
                        
                        // TAMBAHAN: Log untuk debugging
                        if (beratGr === 0) {
                            console.warn(`Warning: berat_gr is 0 for artikel ${artikelCode}`);
                        } else {
                            console.log(`✓ Successfully found berat_gr for ${artikelCode}: ${beratGr}`);
                        }

                        console.log(`Item data for ${artikelCode}:`, {
                            kebutuhan: itemData.kebutuhan,
                            hangtag: itemData.hangtag,
                            hanger: itemData.hanger,
                            plastik: itemData.plastik,
                            pack: itemData.pack,
                            struk: itemData.struk
                        });
                        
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
                    localStorage.removeItem('mps_color_selections');
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message || 'Master Production Schedule berhasil disimpan.',
                        showConfirmButton: false,
                        timer: 2000
                    }).then(() => {
                        window.location.href = data.redirect || "/mps-myfoot"; // sesuaikan route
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