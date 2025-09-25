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
                                <h2>REKAP KEBUTUHAN ARTIKEL PARKER DAN SEKOLAHAN</h2>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="table-responsive">
                                <table class="table table-striped table-row-dashed table-row-gray-600 gy-7">
                                    <thead>
                                        <tr class="fw-bold fs-6 text-gray-800 border-bottom-1 border-gray-600">
                                            <th class="min-w-150px">Artikel</th>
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
                                            <td><span>{{ $template->jenis_benang }}</span></td>
                                            <td><span class="acuan-berat calculated-value">{{ $template->acuan_berat ?: '0.00' }}</span></td>
                                            <td><span class="benang-info">{{ $template->benang_warna }}</span></td>
                                            <td><span class="benang-berat calculated-value">{{ $template->benang_berat ?: '0.00' }}</span></td>
                                            <td><span class="spx-putih calculated-value">{{ $template->spx_pth ?: '0.00' }}</span></td>
                                            <td><span class="spx-hitam calculated-value">{{ $template->spx_htm ?: '0.00' }}</span></td>
                                            <td><span class="karet-putih calculated-value">{{ $template->krt_pth ?: '0.00' }}</span></td>
                                            <td><span class="karet-hitam calculated-value">{{ $template->krt_htm ?: '0.00' }}</span></td>
                                        </tr>

                                        <!-- Child Rows (untuk artikel dengan multiple warna benang) -->
                                        @if($template->has_children)
                                        @foreach($template->children as $child)
                                        <tr class="child-row" 
                                            data-parent="{{ $template->artikel_code }}" 
                                            data-parent-benang="{{ $template->benang_warna }}" 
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
                                            <td><span>{{ $child->jenis_benang }}</span></td>
                                            <td><span class="acuan-berat calculated-value">{{ $child->acuan_berat ?: '0.00' }}</span></td>
                                            <td><span class="benang-info">{{ $child->benang_warna }}</span></td>
                                            <td><span class="benang-berat calculated-value">{{ $child->benang_berat ?: '0.00' }}</span></td>
                                            <td><span class="spx-putih calculated-value">{{ $child->spx_pth ?: '0.00' }}</span></td>
                                            <td><span class="spx-hitam calculated-value">{{ $child->spx_htm ?: '0.00' }}</span></td>
                                            <td><span class="karet-putih calculated-value">{{ $child->krt_pth ?: '0.00' }}</span></td>
                                            <td><span class="karet-hitam calculated-value">{{ $child->krt_htm ?: '0.00' }}</span></td>
                                        </tr>
                                        @endforeach
                                        @endif
                                        @endforeach
                                        
                                        <!-- Total Row per Category -->
                                        <tr class="total-row">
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
                                        </tr>
                                        @endforeach
                                        
                                        <!-- Grand Total Row -->
                                        <tr class="total-row" style="background-color: #d1ecf1; border-top: 3px solid #007bff;">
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
                                        </tr>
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

            // Min stock input changes
            document.querySelectorAll('.min-stock-input, .child-min-stock').forEach(input => {
                input.addEventListener('input', updateTotals);
            });

            // Form submission
            form.addEventListener('submit', handleFormSubmit);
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

        function handleKebutuhanChangeWithColorSelection(event) {
            const input = event.target;
            const row = input.closest('tr');
            const kebutuhan = parseFloat(input.value) || 0;
            
            if (kebutuhan <= 0) {
                // Reset calculations if kebutuhan is 0 or invalid
                resetRowCalculations(row);
                updateTotals();
                return;
            }

            // Get artikel information - handle both parent and child rows
            let artikelCodeInput, benangWarnaInput, artikelCode, benangWarna, uniqueKey;
            
            if (row.classList.contains('parent-row')) {
                artikelCodeInput = row.querySelector('input[name*="[artikel_code]"]');
                benangWarnaInput = row.querySelector('input[name*="[benang_warna]"]');
                artikelCode = artikelCodeInput?.value;
                benangWarna = benangWarnaInput?.value;
            } else {
                // Child row - get from data attributes and hidden inputs
                artikelCode = row.getAttribute('data-parent') || row.getAttribute('data-artikel');
                benangWarna = row.getAttribute('data-parent-benang') || row.getAttribute('data-benang-warna');
                
                // If not in attributes, try to find from hidden inputs
                if (!artikelCode || !benangWarna) {
                    artikelCodeInput = row.querySelector('input[name*="[artikel_code]"]');
                    benangWarnaInput = row.querySelector('input[name*="[benang_warna]"]');
                    artikelCode = artikelCodeInput?.value;
                    benangWarna = benangWarnaInput?.value;
                }
            }
            
            if (!artikelCode || !benangWarna) return;

            uniqueKey = `${artikelCode}_${benangWarna}`;

            // Check if color selection already exists
            if (colorSelections[uniqueKey]) {
                // Use existing color selection
                calculateRowValuesWithColors(row, kebutuhan, colorSelections[uniqueKey]);
                if (row.classList.contains('parent-row')) {
                    handleParentChildSync(row, kebutuhan);
                }
                updateTotals();
            } else {
                // Show color selection modal
                showColorSelectionModal(artikelCode, benangWarna, kebutuhan, row);
            }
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

            // Store color selection
            const uniqueKey = `${context.artikelCode}_${context.benangWarna}`;
            colorSelections[uniqueKey] = selectedColors;

            // Calculate with selected colors
            calculateRowValuesWithColors(context.row, context.kebutuhan, selectedColors);
            
            if (context.row.classList.contains('parent-row')) {
                handleParentChildSync(context.row, context.kebutuhan);
            }
            
            updateTotals();

            // Update color indicator for both parent and child rows
            updateColorIndicator(uniqueKey, selectedColors);
            
            // Update child row indicators if this is a parent row
            if (context.row.classList.contains('parent-row')) {
                const childRows = document.querySelectorAll(`tr[data-parent="${context.artikelCode}"][data-parent-benang="${context.benangWarna}"]`);
                childRows.forEach(childRow => {
                    const childArtikelCode = childRow.getAttribute('data-artikel') || context.artikelCode;
                    const childBenangWarna = childRow.getAttribute('data-benang-warna');
                    if (childBenangWarna) {
                        const childUniqueKey = `${childArtikelCode}_${childBenangWarna}`;
                        updateColorIndicator(childUniqueKey, selectedColors);
                        colorSelections[childUniqueKey] = selectedColors;
                    }
                });
            }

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
            // Get berat from data attribute or span
            const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
            const beratGr = parseFloat(kebutuhanInput?.getAttribute('data-berat')) || 
                        parseFloat(row.querySelector('.berat-value')?.textContent) || 0;

            if (beratGr <= 0 || kebutuhan <= 0) {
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

            const calculated = {
                acuan_berat: acuanBerat,
                benang_berat: benangBerat,
                spx_pth: spxPutih,
                spx_htm: spxHitam,
                krt_pth: karetPutih,
                krt_htm: karetHitam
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
                krt_htm: 0
            };

            updateRowDisplayValues(row, resetValues);
            delete row.dataset.colorSelection;
        }

        function handleParentChildSync(row, kebutuhan) {
            if (row.classList.contains('parent-row')) {
                const artikelCode = row.getAttribute('data-artikel');
                const benangWarna = row.getAttribute('data-benang-warna');
                const uniqueKey = `${artikelCode}_${benangWarna}`;

                // Update child values if expanded
                const childRows = document.querySelectorAll(`tr[data-parent="${artikelCode}"][data-parent-benang="${benangWarna}"]`);
                childRows.forEach(childRow => {
                    if (childRow.style.display !== 'none') {
                        const childKebutuhan = childRow.querySelector('.child-kebutuhan');
                        if (childKebutuhan) {
                            childKebutuhan.value = kebutuhan;
                            
                            // Use same color selection for child but with its own benang warna
                            if (colorSelections[uniqueKey]) {
                                const childBenangWarna = childRow.getAttribute('data-benang-warna');
                                const childUniqueKey = `${artikelCode}_${childBenangWarna}`;
                                colorSelections[childUniqueKey] = colorSelections[uniqueKey];
                                
                                calculateRowValuesWithColors(childRow, kebutuhan, colorSelections[uniqueKey]);
                                childRow.dataset.colorSelection = JSON.stringify(colorSelections[uniqueKey]);
                            }
                        }
                    }
                });
            }
        }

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

                // Sync child values with parent
                syncChildValuesWithParent(artikelCode, benangWarna);
                
                // Add color indicators to child rows if not already added
                setTimeout(() => {
                    addChildColorSelectionIndicators(artikelCode, benangWarna);
                }, 100);
            }
        }

        function syncChildValuesWithParent(parentArtikelCode, parentBenangWarna) {
            const parentRow = document.querySelector(`tr[data-artikel="${parentArtikelCode}"][data-benang-warna="${parentBenangWarna}"]`);
            const childRows = document.querySelectorAll(`tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`);

            if (parentRow) {
                const parentKebutuhan = parentRow.querySelector('.kebutuhan-input').value;
                const parentMinStock = parentRow.querySelector('.min-stock-input').value;
                const parentColorSelection = parentRow.dataset.colorSelection;

                childRows.forEach(row => {
                    const childKebutuhan = row.querySelector('.child-kebutuhan');
                    const childMinStock = row.querySelector('.child-min-stock');

                    if (childKebutuhan) {
                        childKebutuhan.value = parentKebutuhan;
                        
                        // Apply same color selection to child but with its own unique key
                        if (parentColorSelection) {
                            const colorSelection = JSON.parse(parentColorSelection);
                            const childBenangWarna = row.getAttribute('data-benang-warna');
                            const childUniqueKey = `${parentArtikelCode}_${childBenangWarna}`;
                            
                            colorSelections[childUniqueKey] = colorSelection;
                            calculateRowValuesWithColors(row, parseFloat(parentKebutuhan), colorSelection);
                            row.dataset.colorSelection = parentColorSelection;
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
                'karet-hitam': calculated.krt_htm
            };

            Object.entries(updates).forEach(([className, value]) => {
                const span = row.querySelector(`.${className}`);
                if (span) {
                    span.textContent = value.toFixed(2);
                    
                    // Add visual indicator for active colors
                    if (value > 0) {
                        span.classList.add('text-success', 'fw-bold');
                        span.classList.remove('text-muted');
                    } else {
                        span.classList.add('text-muted');
                        span.classList.remove('text-success', 'fw-bold');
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
            const existingInputs = row.querySelectorAll('input[name*="[acuan_berat]"], input[name*="[benang_berat]"], input[name*="[spx_pth]"], input[name*="[spx_htm]"], input[name*="[krt_pth]"], input[name*="[krt_htm]"]');
            existingInputs.forEach(input => input.remove());

            // Create new hidden inputs
            const fields = {
                'acuan_berat': calculated.acuan_berat,
                'benang_berat': calculated.benang_berat,
                'spx_pth': calculated.spx_pth,
                'spx_htm': calculated.spx_htm,
                'krt_pth': calculated.krt_pth,
                'krt_htm': calculated.krt_htm
            };

            Object.entries(fields).forEach(([key, value]) => {
                const hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = `${namePrefix}[${key}]`;
                hiddenInput.value = value.toFixed(2);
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
                // Include both parent and child rows in calculation
                const allRows = document.querySelectorAll(`tr[data-category="${category}"], tr[data-parent-category="${category}"]`);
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
                });

                // Update category totals
                const categoryTotalElements = {
                    kebutuhan: document.querySelector(`.total-kebutuhan-${category}`),
                    min_stock: document.querySelector(`.total-min-stock-${category}`),
                    acuan_berat: document.querySelector(`.total-acuan-berat-${category}`),
                    benang_berat: document.querySelector(`.total-benang-berat-${category}`),
                    spx_putih: document.querySelector(`.total-spx-putih-${category}`),
                    spx_hitam: document.querySelector(`.total-spx-hitam-${category}`),
                    karet_putih: document.querySelector(`.total-karet-putih-${category}`),
                    karet_hitam: document.querySelector(`.total-karet-hitam-${category}`)
                };

                Object.entries(categoryTotals).forEach(([key, value]) => {
                    const element = categoryTotalElements[key];
                    if (element) {
                        if (key === 'kebutuhan' || key === 'min_stock') {
                            element.textContent = Math.round(value);
                        } else {
                            element.textContent = value.toFixed(2);
                        }
                    }
                });

                // Add to grand totals
                Object.entries(categoryTotals).forEach(([key, value]) => {
                    grandTotals[key] += value;
                });
            });

            // Update grand totals
            const grandTotalElements = {
                kebutuhan: document.querySelector('.grand-total-kebutuhan'),
                min_stock: document.querySelector('.grand-total-min-stock'),
                acuan_berat: document.querySelector('.grand-total-acuan-berat'),
                benang_berat: document.querySelector('.grand-total-benang-berat'),
                spx_putih: document.querySelector('.grand-total-spx-putih'),
                spx_hitam: document.querySelector('.grand-total-spx-hitam'),
                karet_putih: document.querySelector('.grand-total-karet-putih'),
                karet_hitam: document.querySelector('.grand-total-karet-hitam')
            };

            Object.entries(grandTotals).forEach(([key, value]) => {
                const element = grandTotalElements[key];
                if (element) {
                    if (key === 'kebutuhan' || key === 'min_stock') {
                        element.textContent = Math.round(value);
                    } else {
                        element.textContent = value.toFixed(2);
                    }
                }
            });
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
                        window.location.href = data.redirect || "{{ route('master-production-schedule.index') }}";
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
            const [artikelCode, benangWarna] = uniqueKey.split('_', 2); // Limit split to 2 parts
            
            console.log('Updating color indicator for:', artikelCode, benangWarna); // Debug log
            
            // Find all rows that match this artikel and benang combination
            // Improved selector to catch all possible row types
            const selectors = [
                `tr.parent-row[data-artikel="${artikelCode}"][data-benang-warna="${benangWarna}"]`,
                `tr.child-row[data-parent="${artikelCode}"][data-benang-warna="${benangWarna}"]`,
                `tr[data-artikel="${artikelCode}"][data-benang-warna="${benangWarna}"]`,
                // Fallback untuk row yang mungkin tidak memiliki class khusus
                `tr[data-parent="${artikelCode}"][data-parent-benang="${benangWarna}"]`
            ];
            
            let foundRows = [];
            selectors.forEach(selector => {
                const rows = document.querySelectorAll(selector);
                rows.forEach(row => {
                    if (!foundRows.includes(row)) {
                        foundRows.push(row);
                    }
                });
            });
            
            console.log('Found rows:', foundRows.length); // Debug log
            
            foundRows.forEach(row => {
                // Remove existing color indicator
                const existingIndicator = row.querySelector('.color-selection-indicator');
                if (existingIndicator) {
                    existingIndicator.remove();
                }
                
                // Create new color indicator
                const colorIndicator = createColorIndicator(selectedColors, artikelCode, benangWarna);
                
                // Find the appropriate cell to append the indicator
                // Try multiple approaches to find the artikel cell
                let artikelCell = row.querySelector('.artikel-cell');
                if (!artikelCell) {
                    // Fallback: use first cell that contains artikel information
                    artikelCell = row.cells[0]; // Usually first column contains artikel
                }
                
                if (artikelCell) {
                    artikelCell.appendChild(colorIndicator);
                    console.log('Color indicator added to row:', row); // Debug log
                } else {
                    console.warn('Could not find artikel cell in row:', row);
                }
            });
            
            // If no rows found with the exact match, try alternative approach for child rows
            if (foundRows.length === 0) {
                console.warn('No rows found with standard selectors, trying alternative approach');
                tryAlternativeRowSearch(artikelCode, benangWarna, selectedColors);
            }
        }

        function tryAlternativeRowSearch(artikelCode, benangWarna, selectedColors) {
            // Try to find rows by input names or other attributes
            const allRows = document.querySelectorAll('tr');
            
            allRows.forEach(row => {
                // Check if row contains inputs with matching artikel_code and benang_warna
                const artikelInput = row.querySelector('input[name*="[artikel_code]"]');
                const benangInput = row.querySelector('input[name*="[benang_warna]"]');
                
                if (artikelInput && benangInput) {
                    if (artikelInput.value === artikelCode && benangInput.value === benangWarna) {
                        console.log('Found row via input search:', row);
                        
                        // Remove existing indicator
                        const existingIndicator = row.querySelector('.color-selection-indicator');
                        if (existingIndicator) {
                            existingIndicator.remove();
                        }
                        
                        // Add new indicator
                        const colorIndicator = createColorIndicator(selectedColors, artikelCode, benangWarna);
                        const artikelCell = row.querySelector('.artikel-cell') || row.cells[0];
                        
                        if (artikelCell) {
                            artikelCell.appendChild(colorIndicator);
                        }
                    }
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
                <div class="d-flex align-items-center justify-content-start">
                    <span class="badge ${colorClass} me-2" style="font-size: 0.7rem;">
                        <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i>
                        ${colorDisplay}
                    </span>
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-edit-color" 
                            onclick="editColorSelection('${artikelCode}', '${benangWarna}')"
                            title="Edit pilihan warna"
                            style="padding: 2px 6px; font-size: 0.7rem;">
                        <i class="fas fa-edit" style="font-size: 0.6rem;"></i>
                    </button>
                </div>
            `;
            
            return indicator;
        }

        function addChildColorSelectionIndicators(parentArtikelCode, parentBenangWarna) {
            const parentUniqueKey = `${parentArtikelCode}_${parentBenangWarna}`;
            const parentColorSelection = colorSelections[parentUniqueKey];
            
            console.log('Adding child indicators for:', parentArtikelCode, parentBenangWarna); // Debug
            console.log('Parent color selection:', parentColorSelection); // Debug
            
            if (!parentColorSelection) return;
            
            // Find child rows with multiple selector approaches
            const childSelectors = [
                `tr[data-parent="${parentArtikelCode}"][data-parent-benang="${parentBenangWarna}"]`,
                `tr.child-row[data-parent="${parentArtikelCode}"]`
            ];
            
            let childRows = [];
            childSelectors.forEach(selector => {
                const rows = document.querySelectorAll(selector);
                rows.forEach(row => {
                    if (!childRows.includes(row)) {
                        childRows.push(row);
                    }
                });
            });
            
            console.log('Found child rows:', childRows.length); // Debug
            
            childRows.forEach(childRow => {
                // Get child benang warna from multiple sources
                let childBenangWarna = childRow.getAttribute('data-benang-warna');
                
                if (!childBenangWarna) {
                    // Try to get from hidden input
                    const benangInput = childRow.querySelector('input[name*="[benang_warna]"]');
                    childBenangWarna = benangInput?.value;
                }
                
                if (!childBenangWarna) {
                    // Try to get from the visible text in artikel cell
                    const artikelCell = childRow.querySelector('.artikel-cell');
                    if (artikelCell) {
                        const textContent = artikelCell.textContent;
                        // Extract benang warna from text like "Artikel Name - Benang Warna"
                        const match = textContent.match(/- (.+)$/);
                        if (match) {
                            childBenangWarna = match[1].trim();
                        }
                    }
                }
                
                if (childBenangWarna) {
                    const childUniqueKey = `${parentArtikelCode}_${childBenangWarna}`;
                    
                    console.log('Processing child:', childUniqueKey); // Debug
                    
                    // Apply parent color selection to child
                    colorSelections[childUniqueKey] = parentColorSelection;
                    updateColorIndicator(childUniqueKey, parentColorSelection);
                } else {
                    console.warn('Could not determine benang_warna for child row:', childRow);
                }
            });
        }

        function ensureAllRowsHaveColorIndicators() {
            console.log('Ensuring all rows have color indicators...');
            
            // Check all rows with kebutuhan > 0
            const allRows = document.querySelectorAll('tr:not(.category-header):not(.total-row)');
            
            allRows.forEach(row => {
                const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
                
                if (kebutuhan > 0) {
                    // Check if this row has color selection and indicator
                    const hasIndicator = row.querySelector('.color-selection-indicator');
                    
                    if (!hasIndicator) {
                        // Try to get artikel and benang info
                        let artikelCode, benangWarna;
                        
                        // Method 1: From data attributes
                        artikelCode = row.getAttribute('data-artikel');
                        benangWarna = row.getAttribute('data-benang-warna');
                        
                        // Method 2: From input values
                        if (!artikelCode || !benangWarna) {
                            const artikelInput = row.querySelector('input[name*="[artikel_code]"]');
                            const benangInput = row.querySelector('input[name*="[benang_warna]"]');
                            artikelCode = artikelInput?.value;
                            benangWarna = benangInput?.value;
                        }
                        
                        // Method 3: From parent data attributes (for child rows)
                        if (!artikelCode) {
                            artikelCode = row.getAttribute('data-parent');
                        }
                        if (!benangWarna) {
                            benangWarna = row.getAttribute('data-parent-benang');
                        }
                        
                        if (artikelCode && benangWarna) {
                            const uniqueKey = `${artikelCode}_${benangWarna}`;
                            
                            // Check if color selection exists
                            if (colorSelections[uniqueKey]) {
                                console.log('Adding missing indicator for:', uniqueKey);
                                updateColorIndicator(uniqueKey, colorSelections[uniqueKey]);
                            } else {
                                console.log('No color selection found for:', uniqueKey);
                            }
                        }
                    }
                }
            });
        }

        function refreshAllColorIndicators() {
            console.log('Refreshing all color indicators...');
            
            // Clear all existing indicators first
            document.querySelectorAll('.color-selection-indicator').forEach(indicator => {
                indicator.remove();
            });
            
            // Recreate all indicators based on current color selections
            Object.entries(colorSelections).forEach(([uniqueKey, selectedColors]) => {
                updateColorIndicator(uniqueKey, selectedColors);
            });
            
            // Ensure any missing indicators are added
            ensureAllRowsHaveColorIndicators();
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

            rows.forEach(row => {
                const kebutuhanInput = row.querySelector('.kebutuhan-input') || row.querySelector('.child-kebutuhan');
                const kebutuhan = parseFloat(kebutuhanInput?.value) || 0;
                
                if (kebutuhan > 0) {
                    hasValidData = true;
                    
                    // Check if color selection exists
                    const artikelCode = row.getAttribute('data-artikel') || row.querySelector('input[name*="[artikel_code]"]')?.value;
                    const benangWarna = row.getAttribute('data-benang-warna') || row.querySelector('input[name*="[benang_warna]"]')?.value;
                    
                    if (artikelCode && benangWarna) {
                        const uniqueKey = `${artikelCode}_${benangWarna}`;
                        if (!colorSelections[uniqueKey]) {
                            missingColorSelections.push(`${artikelCode} (${benangWarna})`);
                        }
                    }
                }
            });

            if (!hasValidData) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Tidak Valid',
                    text: 'Minimal harus ada satu item dengan kebutuhan > 0',
                    confirmButtonText: 'OK'
                });
                return false;
            }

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

        // Update form submit handler to include validation
        function handleFormSubmit(event) {
            event.preventDefault();
            
            // Validate form
            if (!validateFormBeforeSubmit()) {
                return;
            }
            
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
                        window.location.href = data.redirect || "{{ route('master-production-schedule.index') }}";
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