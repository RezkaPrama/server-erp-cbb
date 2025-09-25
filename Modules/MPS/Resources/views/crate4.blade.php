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

    /* Color selection indicator styles */
    .color-selection-indicator {
        margin-top: 5px;
    }

    .color-selection-indicator .badge {
        font-size: 0.7rem;
        padding: 0.25rem 0.5rem;
    }

    .btn-edit-color, .btn-select-color {
        font-size: 0.7rem;
        padding: 0.2rem 0.4rem;
        line-height: 1;
    }

    .color-status-none {
        color: #dc3545;
        font-size: 0.8rem;
        font-style: italic;
    }

    .color-status-selected {
        color: #28a745;
        font-size: 0.8rem;
        font-weight: 500;
    }

    /* Independent row styling */
    .independent-row {
        border-left: 3px solid #28a745;
    }

    .child-row.independent-row {
        border-left: 4px solid #28a745;
        background-color: #f0fff4;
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
                                            <th class="min-w-180px">Artikel</th>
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
                                            data-benang-warna="{{ $template->benang_warna }}"
                                            data-unique-key="{{ $template->artikel_code }}_{{ $template->benang_warna }}">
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
                                                
                                                <!-- Color Selection Status and Button -->
                                                <div class="color-selection-status mt-2" data-unique-key="{{ $template->artikel_code }}_{{ $template->benang_warna }}">
                                                    <div class="d-flex align-items-center">
                                                        <span class="color-status color-status-none me-2">Belum dipilih</span>
                                                        <button type="button" class="btn btn-sm btn-outline-primary btn-select-color" 
                                                                data-artikel="{{ $template->artikel_code }}"
                                                                data-benang-warna="{{ $template->benang_warna }}"
                                                                data-unique-key="{{ $template->artikel_code }}_{{ $template->benang_warna }}"
                                                                title="Pilih warna komponen">
                                                            <i class="fas fa-palette me-1"></i>Pilih Warna
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="number" 
                                                       class="form-control form-control-sm kebutuhan-input" 
                                                       name="items[{{ $template->artikel_code }}_{{ $template->benang_warna }}][kebutuhan]" 
                                                       value="{{ $template->kebutuhan_default }}" 
                                                       min="0" 
                                                       data-berat="{{ $template->berat_gr }}"
                                                       data-unique-key="{{ $template->artikel_code }}_{{ $template->benang_warna }}" />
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
                                        <tr class="child-row independent-row" 
                                            data-parent="{{ $template->artikel_code }}" 
                                            data-parent-benang="{{ $template->benang_warna }}" 
                                            data-artikel="{{ $child->artikel_code }}"
                                            data-benang-warna="{{ $child->benang_warna }}"
                                            data-unique-key="{{ $child->artikel_code }}_{{ $child->benang_warna }}"
                                            style="display: none;">
                                            <td class="artikel-cell">
                                                <span class="child-artikel">{{ $child->display_name ?? $child->artikel_code }} - {{ $child->benang_warna }}</span>
                                                
                                                <!-- Independent Color Selection for Child -->
                                                <div class="color-selection-status mt-2" data-unique-key="{{ $child->artikel_code }}_{{ $child->benang_warna }}">
                                                    <div class="d-flex align-items-center">
                                                        <span class="color-status color-status-none me-2">Belum dipilih</span>
                                                        <button type="button" class="btn btn-sm btn-outline-success btn-select-color" 
                                                                data-artikel="{{ $child->artikel_code }}"
                                                                data-benang-warna="{{ $child->benang_warna }}"
                                                                data-unique-key="{{ $child->artikel_code }}_{{ $child->benang_warna }}"
                                                                title="Pilih warna komponen">
                                                            <i class="fas fa-palette me-1"></i>Pilih Warna
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="number" 
                                                       class="form-control form-control-sm kebutuhan-input child-kebutuhan" 
                                                       name="items[{{ $child->artikel_code }}_{{ $child->benang_warna }}][kebutuhan]" 
                                                       value="{{ $child->kebutuhan_default }}" 
                                                       min="0" 
                                                       data-berat="{{ $child->berat_gr }}"
                                                       data-unique-key="{{ $child->artikel_code }}_{{ $child->benang_warna }}" />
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
                                                       min="0" />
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
    // Enhanced JavaScript for MPS Create View with Independent Color Selection
    document.addEventListener('DOMContentLoaded', function() {
        // Elements
        const form = document.getElementById('kt_mps_create_form');
        const submitButton = document.getElementById('kt_mps_submit');

        // Independent color selection storage for each row
        let colorSelections = {};

        // Initialize
        initializeEventListeners();
        createColorSelectionModal();

        function initializeEventListeners() {
            // Expand/Collapse functionality
            document.querySelectorAll('.expand-icon').forEach(icon => {
                icon.addEventListener('click', handleRowExpansion);
            });

            // Color selection buttons - independent for each row
            document.querySelectorAll('.btn-select-color').forEach(button => {
                button.addEventListener('click', handleColorSelectionClick);
            });

            // Kebutuhan input changes - independent calculation
            document.querySelectorAll('.kebutuhan-input').forEach(input => {
                input.addEventListener('input', handleKebutuhanChange);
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

        function handleColorSelectionClick(event) {
            const button = event.target.closest('.btn-select-color');
            const artikelCode = button.getAttribute('data-artikel');
            const benangWarna = button.getAttribute('data-benang-warna');
            const uniqueKey = button.getAttribute('data-unique-key');

            // Show color selection modal for this specific row
            showColorSelectionModal(artikelCode, benangWarna, uniqueKey);
        }

        function showColorSelectionModal(artikelCode, benangWarna, uniqueKey, existingSelection = null) {
            const modalElement = document.getElementById('colorSelectionModal');
            const modal = new bootstrap.Modal(modalElement);
            const artikelSpan = document.getElementById('selectedArtikel');
            
            // Set artikel name
            artikelSpan.textContent = `${artikelCode} - ${benangWarna}`;
            
            // Reset radio buttons
            document.querySelectorAll('#colorSelectionModal input[type="radio"]').forEach(radio => {
                radio.checked = false;
            });

            // Pre-select existing selection if available
            if (existingSelection || colorSelections[uniqueKey]) {
                const selection = existingSelection || colorSelections[uniqueKey];
                const materialColor = selection.spx_putih ? 'putih' : 'hitam';
                const radio = document.querySelector(`input[name="material_color"][value="${materialColor}"]`);
                if (radio) {
                    radio.checked = true;
                }
            }

            // Store current context
            modalElement.currentContext = {
                artikelCode: artikelCode,
                benangWarna: benangWarna,
                uniqueKey: uniqueKey,
                isEdit: !!(existingSelection || colorSelections[uniqueKey])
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

            // Store color selection for this specific row
            colorSelections[context.uniqueKey] = selectedColors;

            // Update the specific row's color status and button
            updateColorSelectionStatus(context.uniqueKey, selectedColors);

            // Recalculate values for this specific row only
            recalculateRowValues(context.uniqueKey);

            // Update totals
            updateTotals();

            // Save to localStorage
            saveColorSelections();

            // Close modal properly
            closeModalProperly(modal, modalElement);

            // Show success message
            setTimeout(() => {
                showColorSelectionSummary(context.artikelCode, context.benangWarna, selectedColors);
            }, 300);
        }

        function updateColorSelectionStatus(uniqueKey, selectedColors) {
            const statusContainer = document.querySelector(`.color-selection-status[data-unique-key="${uniqueKey}"]`);
            if (!statusContainer) return;

            const statusSpan = statusContainer.querySelector('.color-status');
            const button = statusContainer.querySelector('.btn-select-color');

            const selectedColor = selectedColors.spx_putih ? 'Putih' : 'Hitam';
            
            // Update status
            statusSpan.textContent = `Material: ${selectedColor}`;
            statusSpan.className = 'color-status color-status-selected me-2';

            // Update button
            button.innerHTML = '<i class="fas fa-edit me-1"></i>Edit Warna';
            button.className = 'btn btn-sm btn-outline-info btn-select-color';
            button.title = 'Edit pilihan warna komponen';

            // Add color indicator badge
            let colorBadge = statusContainer.querySelector('.color-indicator-badge');
            if (!colorBadge) {
                colorBadge = document.createElement('div');
                colorBadge.className = 'color-indicator-badge mt-1';
                statusContainer.appendChild(colorBadge);
            }

            const colorClass = selectedColor === 'Putih' ? 'text-dark bg-light border border-dark' : 'text-white bg-dark';
            colorBadge.innerHTML = `
                <span class="badge ${colorClass}">
                    <i class="fas fa-circle me-1"></i>
                    ${selectedColor}
                </span>
            `;
        }

        function recalculateRowValues(uniqueKey) {
            const row = document.querySelector(`tr[data-unique-key="${uniqueKey}"]`);
            if (!row) return;

            const kebutuhanInput = row.querySelector('.kebutuhan-input');
            const beratValue = parseFloat(kebutuhanInput?.getAttribute('data-berat') || 0);
            const kebutuhan = parseFloat(kebutuhanInput?.value || 0);

            // Get color selection for this specific row
            const colors = colorSelections[uniqueKey];
            if (!colors) return;

            // Calculate values based on selection
            const acuanBerat = (kebutuhan * beratValue).toFixed(2);
            const benangBerat = (kebutuhan * beratValue * 0.8).toFixed(2); // Assuming 80% is thread weight

            // Calculate component values based on color selection
            const spxPutih = colors.spx_putih ? (kebutuhan * 2.5).toFixed(2) : '0.00';
            const spxHitam = colors.spx_hitam ? (kebutuhan * 2.5).toFixed(2) : '0.00';
            const karetPutih = colors.karet_putih ? (kebutuhan * 1.8).toFixed(2) : '0.00';
            const karetHitam = colors.karet_hitam ? (kebutuhan * 1.8).toFixed(2) : '0.00';

            // Update display values in the row
            const acuanBeratSpan = row.querySelector('.acuan-berat');
            const benangBeratSpan = row.querySelector('.benang-berat');
            const spxPutihSpan = row.querySelector('.spx-putih');
            const spxHitamSpan = row.querySelector('.spx-hitam');
            const karetPutihSpan = row.querySelector('.karet-putih');
            const karetHitamSpan = row.querySelector('.karet-hitam');

            if (acuanBeratSpan) acuanBeratSpan.textContent = acuanBerat;
            if (benangBeratSpan) benangBeratSpan.textContent = benangBerat;
            if (spxPutihSpan) spxPutihSpan.textContent = spxPutih;
            if (spxHitamSpan) spxHitamSpan.textContent = spxHitam;
            if (karetPutihSpan) karetPutihSpan.textContent = karetPutih;
            if (karetHitamSpan) karetHitamSpan.textContent = karetHitam;
        }

        function handleKebutuhanChange(event) {
            const input = event.target;
            const uniqueKey = input.getAttribute('data-unique-key');
            
            if (!uniqueKey) return;

            // Recalculate for this specific row
            recalculateRowValues(uniqueKey);
            
            // Update totals
            updateTotals();
        }

        function handleRowExpansion(event) {
            const icon = event.target;
            const artikelCode = icon.getAttribute('data-artikel');
            const benangWarna = icon.getAttribute('data-benang-warna');
            
            // Find all child rows for this parent
            const childRows = document.querySelectorAll(`tr[data-parent="${artikelCode}"][data-parent-benang="${benangWarna}"]`);
            
            // Toggle visibility
            const isExpanded = icon.classList.contains('expanded');
            
            childRows.forEach(row => {
                row.style.display = isExpanded ? 'none' : '';
            });
            
            // Toggle icon state
            icon.classList.toggle('expanded');
        }

        function updateTotals() {
            // Get all categories
            const categories = ['parker', 'sekolahan']; // Adjust based on your actual categories
            
            // Initialize grand totals
            let grandTotals = {
                kebutuhan: 0,
                minStock: 0,
                acuanBerat: 0,
                benangBerat: 0,
                spxPutih: 0,
                spxHitam: 0,
                karetPutih: 0,
                karetHitam: 0
            };

            categories.forEach(category => {
                const categoryRows = document.querySelectorAll(`tr[data-category="${category}"]`);
                let categoryTotals = {
                    kebutuhan: 0,
                    minStock: 0,
                    acuanBerat: 0,
                    benangBerat: 0,
                    spxPutih: 0,
                    spxHitam: 0,
                    karetPutih: 0,
                    karetHitam: 0
                };

                categoryRows.forEach(row => {
                    // Skip if row is hidden (child row not expanded)
                    if (row.style.display === 'none') return;

                    const kebutuhanInput = row.querySelector('.kebutuhan-input');
                    const minStockInput = row.querySelector('.min-stock-input');
                    const acuanBeratSpan = row.querySelector('.acuan-berat');
                    const benangBeratSpan = row.querySelector('.benang-berat');
                    const spxPutihSpan = row.querySelector('.spx-putih');
                    const spxHitamSpan = row.querySelector('.spx-hitam');
                    const karetPutihSpan = row.querySelector('.karet-putih');
                    const karetHitamSpan = row.querySelector('.karet-hitam');

                    if (kebutuhanInput) {
                        categoryTotals.kebutuhan += parseFloat(kebutuhanInput.value || 0);
                    }
                    if (minStockInput) {
                        categoryTotals.minStock += parseFloat(minStockInput.value || 0);
                    }
                    if (acuanBeratSpan) {
                        categoryTotals.acuanBerat += parseFloat(acuanBeratSpan.textContent || 0);
                    }
                    if (benangBeratSpan) {
                        categoryTotals.benangBerat += parseFloat(benangBeratSpan.textContent || 0);
                    }
                    if (spxPutihSpan) {
                        categoryTotals.spxPutih += parseFloat(spxPutihSpan.textContent || 0);
                    }
                    if (spxHitamSpan) {
                        categoryTotals.spxHitam += parseFloat(spxHitamSpan.textContent || 0);
                    }
                    if (karetPutihSpan) {
                        categoryTotals.karetPutih += parseFloat(karetPutihSpan.textContent || 0);
                    }
                    if (karetHitamSpan) {
                        categoryTotals.karetHitam += parseFloat(karetHitamSpan.textContent || 0);
                    }
                });

                // Update category totals
                updateCategoryTotalDisplay(category, categoryTotals);

                // Add to grand totals
                Object.keys(grandTotals).forEach(key => {
                    grandTotals[key] += categoryTotals[key];
                });
            });

            // Update grand totals display
            updateGrandTotalDisplay(grandTotals);
        }

        function updateCategoryTotalDisplay(category, totals) {
            const elements = {
                kebutuhan: document.querySelector(`.total-kebutuhan-${category}`),
                minStock: document.querySelector(`.total-min-stock-${category}`),
                acuanBerat: document.querySelector(`.total-acuan-berat-${category}`),
                benangBerat: document.querySelector(`.total-benang-berat-${category}`),
                spxPutih: document.querySelector(`.total-spx-putih-${category}`),
                spxHitam: document.querySelector(`.total-spx-hitam-${category}`),
                karetPutih: document.querySelector(`.total-karet-putih-${category}`),
                karetHitam: document.querySelector(`.total-karet-hitam-${category}`)
            };

            if (elements.kebutuhan) elements.kebutuhan.textContent = totals.kebutuhan;
            if (elements.minStock) elements.minStock.textContent = totals.minStock;
            if (elements.acuanBerat) elements.acuanBerat.textContent = totals.acuanBerat.toFixed(2);
            if (elements.benangBerat) elements.benangBerat.textContent = totals.benangBerat.toFixed(2);
            if (elements.spxPutih) elements.spxPutih.textContent = totals.spxPutih.toFixed(2);
            if (elements.spxHitam) elements.spxHitam.textContent = totals.spxHitam.toFixed(2);
            if (elements.karetPutih) elements.karetPutih.textContent = totals.karetPutih.toFixed(2);
            if (elements.karetHitam) elements.karetHitam.textContent = totals.karetHitam.toFixed(2);
        }

        function updateGrandTotalDisplay(totals) {
            const elements = {
                kebutuhan: document.querySelector('.grand-total-kebutuhan'),
                minStock: document.querySelector('.grand-total-min-stock'),
                acuanBerat: document.querySelector('.grand-total-acuan-berat'),
                benangBerat: document.querySelector('.grand-total-benang-berat'),
                spxPutih: document.querySelector('.grand-total-spx-putih'),
                spxHitam: document.querySelector('.grand-total-spx-hitam'),
                karetPutih: document.querySelector('.grand-total-karet-putih'),
                karetHitam: document.querySelector('.grand-total-karet-hitam')
            };

            if (elements.kebutuhan) elements.kebutuhan.textContent = totals.kebutuhan;
            if (elements.minStock) elements.minStock.textContent = totals.minStock;
            if (elements.acuanBerat) elements.acuanBerat.textContent = totals.acuanBerat.toFixed(2);
            if (elements.benangBerat) elements.benangBerat.textContent = totals.benangBerat.toFixed(2);
            if (elements.spxPutih) elements.spxPutih.textContent = totals.spxPutih.toFixed(2);
            if (elements.spxHitam) elements.spxHitam.textContent = totals.spxHitam.toFixed(2);
            if (elements.karetPutih) elements.karetPutih.textContent = totals.karetPutih.toFixed(2);
            if (elements.karetHitam) elements.karetHitam.textContent = totals.karetHitam.toFixed(2);
        }

        function showColorSelectionSummary(artikelCode, benangWarna, selectedColors) {
            const selectedColor = selectedColors.spx_putih ? 'Putih' : 'Hitam';
            
            Swal.fire({
                icon: 'success',
                title: 'Warna Komponen Dipilih',
                html: `
                    <div class="text-start">
                        <p><strong>Artikel:</strong> ${artikelCode} - ${benangWarna}</p>
                        <p><strong>Warna Komponen:</strong> ${selectedColor}</p>
                        <hr>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Spandex dan Karet akan menggunakan warna ${selectedColor}
                        </small>
                    </div>
                `,
                confirmButtonText: 'OK',
                timer: 3000,
                timerProgressBar: true
            });
        }

        function closeModalProperly(modal, modalElement) {
            // Clear context
            modalElement.currentContext = null;
            
            // Hide modal
            modal.hide();
            
            // Clean up backdrop
            setTimeout(() => {
                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) {
                    backdrop.remove();
                }
                document.body.classList.remove('modal-open');
                document.body.style.removeProperty('padding-right');
            }, 150);
        }

        function saveColorSelections() {
            try {
                // Since we can't use localStorage in artifacts, we'll store in a global variable
                window.mpsColorSelections = colorSelections;
            } catch (error) {
                console.warn('Could not save color selections:', error);
            }
        }

        function loadColorSelections() {
            try {
                // Load from global variable if available
                if (window.mpsColorSelections) {
                    colorSelections = window.mpsColorSelections;
                    
                    // Apply loaded selections
                    Object.keys(colorSelections).forEach(uniqueKey => {
                        updateColorSelectionStatus(uniqueKey, colorSelections[uniqueKey]);
                        recalculateRowValues(uniqueKey);
                    });
                    
                    updateTotals();
                }
            } catch (error) {
                console.warn('Could not load color selections:', error);
            }
        }

        function handleFormSubmit(event) {
            event.preventDefault();
            
            // Validate that all rows have color selections
            const allRows = document.querySelectorAll('tr[data-unique-key]');
            const missingSelections = [];
            
            allRows.forEach(row => {
                const uniqueKey = row.getAttribute('data-unique-key');
                if (!colorSelections[uniqueKey] && row.style.display !== 'none') {
                    const artikelCell = row.querySelector('.artikel-cell span');
                    if (artikelCell) {
                        missingSelections.push(artikelCell.textContent.trim());
                    }
                }
            });

            if (missingSelections.length > 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Pilihan Warna Belum Lengkap',
                    html: `
                        <p>Beberapa artikel belum memilih warna komponen:</p>
                        <ul class="text-start">
                            ${missingSelections.map(artikel => `<li>${artikel}</li>`).join('')}
                        </ul>
                        <p class="mt-3">Silakan lengkapi pilihan warna sebelum menyimpan.</p>
                    `,
                    confirmButtonText: 'OK'
                });
                return;
            }

            // Add color selections to form data
            Object.keys(colorSelections).forEach(uniqueKey => {
                const colors = colorSelections[uniqueKey];
                const formKey = uniqueKey;
                
                // Create hidden inputs for color selections
                const colorInputs = [
                    { name: `items[${formKey}][spx_putih]`, value: colors.spx_putih ? 1 : 0 },
                    { name: `items[${formKey}][spx_hitam]`, value: colors.spx_hitam ? 1 : 0 },
                    { name: `items[${formKey}][karet_putih]`, value: colors.karet_putih ? 1 : 0 },
                    { name: `items[${formKey}][karet_hitam]`, value: colors.karet_hitam ? 1 : 0 }
                ];
                
                colorInputs.forEach(inputData => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = inputData.name;
                    input.value = inputData.value;
                    form.appendChild(input);
                });
            });

            // Show loading state
            submitButton.setAttribute('data-kt-indicator', 'on');
            submitButton.disabled = true;

            // Submit form
            form.submit();
        }

        // Initialize totals on load
        updateTotals();
        
        // Load saved color selections
        loadColorSelections();
        
        console.log('MPS Create script initialized successfully');
    });
</script>

@endpush