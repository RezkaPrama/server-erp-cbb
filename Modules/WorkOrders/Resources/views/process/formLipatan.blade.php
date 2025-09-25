@extends('layouts.app')
@section('title')Process {{ ucfirst($process) }} @endsection
@section('subtitle')Work Order @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Process {{ ucfirst($process) }} @endsection

@push('styles')
<style>
    .table-responsive {
        overflow-x: auto;
        width: 100%;
        -webkit-overflow-scrolling: touch;
    }

    #table_detail {
        min-width: 1200px;
        /* Adjust this value based on your table's content */
    }

    #table_knitting_detail {
        min-width: 1200px;
        /* Adjust this value based on your table's content */
    }

    /* Styles for PIC selection modal */
    #picSelectionModal .modal-dialog {
        max-width: 500px;
    }

    #picSelectionModal .pic-option {
        cursor: pointer;
        transition: all 0.2s;
    }

    #picSelectionModal .pic-option:hover {
        background-color: #f8f9fa;
    }

    #picSelectionModal .pic-option.selected {
        background-color: #e9f5ff;
        border-color: #0d6efd;
    }

    /* Hide all rows by default */
    .pic-specific-row {
        display: none;
    }

    /* Show only selected PIC rows */
    .pic-specific-row.show {
        display: table-row;
    }

    /* QC process specific styles */
    .qc-pic-input {
        font-weight: bold;
        background-color: #f8f9fa;
    }

</style>
@endpush

@section('content')
@php
// Define workflow stages
$stages = ['knitting', 'qc', 'sewing', 'setting', 'lipatan', 'packing'];

// Get next stage
$currentIndex = array_search($workOrder->status, $stages);
$nextStage = isset($stages[$currentIndex + 1]) ? $stages[$currentIndex + 1] : null;

// Calculate if any items can be transferred
$canTransfer = false;
if ($workOrder->status != 'packing') {
foreach($workOrder->workOrderDetails as $detail) {
$availableQty = $detail->{'actual_qty_' . $workOrder->status} - ($detail->transferred_qty ?? 0);
if ($availableQty > 0) {
$canTransfer = true;
break;
}
}
}

// Get unique PICs for the QC process - this will be empty initially for manual entry
$uniquePics = collect();
@endphp

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title">
                        Proses {{ ucfirst($process) }} - {{ $workOrder->work_order_code }}
                    </h5>
                    <a href="{{ route('workorders.process', ['process' => $process]) }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Kode Work Order:</strong> {{ $workOrder->work_order_code }}
                            </div>
                            <div class="mb-3">
                                <strong>No SPK:</strong> {{ $workOrder->productionPlan->code ?? 'N/A' }}
                            </div>
                            <div class="mb-3">
                                <strong>Status:</strong>
                                <span class="badge 
                                 @if($workOrder->status == 'draft') badge-secondary
                                 @elseif($workOrder->status == 'knitting') badge-info
                                 @elseif($workOrder->status == 'qc') badge-warning
                                 @elseif($workOrder->status == 'sewing') badge-primary
                                 @elseif($workOrder->status == 'setting') badge-success
                                 @elseif($workOrder->status == 'lipatan') badge-dark
                                 @elseif($workOrder->status == 'packing') badge-success
                                 @elseif($workOrder->status == 'completed') badge-success
                                 @endif">
                                    {{ ucfirst($workOrder->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <strong>Total Qty Rencana:</strong> {{ $workOrder->total_qty_plan }}
                            </div>
                            <div class="mb-3">
                                <strong>Qty yang Sudah Diproses:</strong>
                                @php
                                $processedField = "actual_qty_" . $process;
                                $processed = $workOrder->$processedField ?? 0;
                                @endphp
                                {{ $processed }}
                            </div>
                            <div class="mb-3">
                                <strong>Sisa Qty untuk Diproses:</strong> {{ $remainingQty }}
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('workorders.processLipatan.update', ['id' => $workOrder->id, 'process' => $process]) }}" method="POST" id="processForm">
                        @csrf
                        @method('PUT')

                        <!-- QC Process Section -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Input Lipatan Process</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info mb-4">
                                    <i class="bi bi-info-circle-fill me-2"></i>
                                    Perhatian untuk Pengisian Data koma siskan dengan titik (cth: 2.5)
                                </div>

                                <!-- QC PIC Input Section -->
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="lipatan_pic" class="form-label">PIC Lipatan <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control qc-pic-input" id="lipatan_pic" name="lipatan_pic" value="{{ old('lipatan_pic') }}" required placeholder="Masukkan nama PIC LIPATAN">
                                            <small class="text-muted">PIC Lipatan berbeda dengan PIC Knitting, silakan masukkan nama PIC Lipatan.</small>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-striped" id="table_detail">
                                        <thead class="thead-dark">
                                            <tr class="bg-dark text-white">
                                                <th class="text-center align-middle">Produk</th>
                                                <th class="text-center align-middle">Ukuran</th>
                                                <th class="text-center align-middle">Warna</th>
                                                <th class="text-center align-middle">Target</th>
                                                <th class="text-center align-middle">Jumlah Diproses</th>
                                                <th class="text-center align-middle">BS A</th>
                                                <th class="text-center align-middle">BS B</th>
                                                <th class="text-center align-middle">BS C</th>
                                                <th class="text-center align-middle">Majun (gram)</th>
                                                <th class="text-center align-middle">Catatan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $totalProcessed = 0; @endphp
                                            @foreach($workOrder->workOrderDetails as $index => $detail)
                                            <tr>
                                                <td class="text-center align-middle">{{ $detail->product_name }}</td>
                                                <td class="text-center align-middle">
                                                    @php
                                                        $product_id = null;
                                                        if ($workOrder && $workOrder->workOrderDetails && $workOrder->workOrderDetails->count() > 0) {
                                                            $product_id = $workOrder->workOrderDetails->first()->id_product;
                                                        }
                                                        
                                                        $ukuran = isset($productSizes[$product_id]) ? $productSizes[$product_id] : 'N/A';
                                                    @endphp
                                                    {{ $ukuran }}
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="text" class="form-control" name="lipatan_details[{{ $index }}][color]" value="{{ old('lipatan_details.' . $index . '.color', $detail->color ?? '') }}">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="number" class="form-control" name="lipatan_details[{{ $index }}][target]" value="{{ old('lipatan_details.' . $index . '.target', $detail->qty_plan ?? 0) }}" min="0" step="0.01" readonly>
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="hidden" name="lipatan_details[{{ $index }}][detail_id]" value="{{ $detail->id }}">
                                                    <input type="number" class="form-control qc-qty" name="lipatan_details[{{ $index }}][processed_qty]" value="{{ old('lipatan_details.' . $index . '.processed_qty', 0) }}" min="0" step="0.1" data-index="{{ $index }}">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="number" class="form-control bs-a-qty" name="lipatan_details[{{ $index }}][bs_a_qty]" value="{{ old('lipatan_details.' . $index . '.bs_a_qty', 0) }}" min="0" step="0.1">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="number" class="form-control bs-b-qty" name="lipatan_details[{{ $index }}][bs_b_qty]" value="{{ old('lipatan_details.' . $index . '.bs_b_qty', 0) }}" min="0" step="0.1">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="number" class="form-control bs-c-qty" name="lipatan_details[{{ $index }}][bs_c_qty]" value="{{ old('lipatan_details.' . $index . '.bs_c_qty', 0) }}" min="0" step="0.1">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="number" class="form-control majun-gram" name="lipatan_details[{{ $index }}][majun_gram]" value="{{ old('lipatan_details.' . $index . '.majun_gram', 0) }}" min="0" step="0.01">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="text" class="form-control" name="lipatan_details[{{ $index }}][note]" value="{{ old('lipatan_details.' . $index . '.note', '') }}">
                                                </td>
                                            </tr>
                                            @endforeach
                                            <tr class="table-info">
                                                <td class="text-center align-middle" colspan="4"><strong>Total</strong></td>
                                                <td>
                                                    <input type="number" 
                                                           class="form-control total-field" 
                                                           id="total_processed_qty" 
                                                           name="processed_qty"
                                                           value="0" 
                                                           step="0.1" 
                                                           readonly 
                                                           style="background-color: #f8f9fa; font-weight: bold;">
                                                    <!-- TAMBAHAN: Hidden input untuk memastikan data terkirim -->
                                                    <input type="hidden" name="total_processed_qty" id="hidden_total_processed_qty" value="0">
                                                </td>
                                                <td>
                                                    <input type="number" 
                                                           class="form-control total-field" 
                                                           id="total_bs_a_qty" 
                                                           name="bs_a_qty"
                                                           value="0" 
                                                           step="0.1" 
                                                           readonly 
                                                           style="background-color: #f8f9fa; font-weight: bold;">
                                                    <!-- TAMBAHAN: Hidden input untuk memastikan data terkirim -->
                                                    <input type="hidden" name="total_bs_a_qty" id="hidden_total_bs_a_qty" value="0">
                                                </td>
                                                <td>
                                                    <input type="number" 
                                                           class="form-control total-field" 
                                                           id="total_bs_b_qty" 
                                                           name="bs_b_qty"
                                                           value="0" 
                                                           step="0.1" 
                                                           readonly 
                                                           style="background-color: #f8f9fa; font-weight: bold;">
                                                    <!-- TAMBAHAN: Hidden input untuk memastikan data terkirim -->
                                                    <input type="hidden" name="total_bs_b_qty" id="hidden_total_bs_b_qty" value="0">
                                                </td>
                                                <td>
                                                    <input type="number" 
                                                           class="form-control total-field" 
                                                           id="total_bs_c_qty" 
                                                           name="bs_c_qty"
                                                           value="0" 
                                                           step="0.1" 
                                                           readonly 
                                                           style="background-color: #f8f9fa; font-weight: bold;">
                                                    <!-- TAMBAHAN: Hidden input untuk memastikan data terkirim -->
                                                    <input type="hidden" name="total_bs_c_qty" id="hidden_total_bs_c_qty" value="0">
                                                </td>
                                                <td>
                                                    <input type="number" 
                                                           class="form-control total-field" 
                                                           id="total_majun_gram" 
                                                           name="majun_gram"
                                                           value="0" 
                                                           step="0.01" 
                                                           readonly 
                                                           style="background-color: #f8f9fa; font-weight: bold;">
                                                    <!-- TAMBAHAN: Hidden input untuk memastikan data terkirim -->
                                                    <input type="hidden" name="total_majun_gram" id="hidden_total_majun_gram" value="0">
                                                </td>
                                                <td></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="mt-2">
                                        <small class="text-muted">Total yang diproses tidak boleh melebihi sisa qty ({{ $remainingQty }})</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="process_start_date" class="form-label">Waktu Mulai Proses</label>
                                    <div class="input-group">
                                        <input type="date" class="form-control @error('process_start_time') is-invalid @enderror" id="process_start_date" name="process_start_date" value="{{ old('process_start_date', date('Y-m-d')) }}">
                                        <input type="time" class="form-control @error('process_start_time') is-invalid @enderror" id="process_start_time_input" name="process_start_time_input" value="{{ old('process_start_time_input', date('H:i')) }}">
                                        <input type="hidden" id="process_start_time" name="process_start_time" value="{{ old('process_start_time', date('Y-m-d H:i:s')) }}">
                                    </div>
                                    @error('process_start_time')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="process_end_date" class="form-label">Waktu Selesai Proses</label>
                                    <div class="input-group">
                                        <input type="date" class="form-control @error('process_end_time') is-invalid @enderror" id="process_end_date" name="process_end_date" value="{{ old('process_end_date', date('Y-m-d')) }}">
                                        <input type="time" class="form-control @error('process_end_time') is-invalid @enderror" id="process_end_time_input" name="process_end_time_input" value="{{ old('process_end_time_input', date('H:i')) }}">
                                        <input type="hidden" id="process_end_time" name="process_end_time" value="{{ old('process_end_time', date('Y-m-d H:i:s')) }}">
                                    </div>
                                    @error('process_end_time')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="shift" class="form-label">Shift</label>
                                    <select class="form-control @error('shift') is-invalid @enderror" id="shift" name="shift">
                                        <option value="">Pilih Shift</option>
                                        <option value="1" {{ old('shift') == '1' ? 'selected' : '' }}>Shift 1</option>
                                        <option value="2" {{ old('shift') == '2' ? 'selected' : '' }}>Shift 2</option>
                                        <option value="3" {{ old('shift') == '3' ? 'selected' : '' }}>Shift 3</option>
                                    </select>
                                    @error('shift')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6" style="display: none;">
                                <div class="mb-3">
                                    <label for="notes" class="form-label">Catatan</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="5">{{ old('notes', $workOrder->note) }}</textarea>
                                    @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Lakukan pemeriksaan kualitas dengan teliti. Catat semua BS dan cacat yang ditemukan.
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="operator" class="form-label">Operator</label>
                                    <input type="text" class="form-control" id="operator" name="operator" value="{{ old('operator', auth()->user()->name) }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                @if($canTransfer && $nextStage)
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#transferModal">
                                    <i class="fas fa-share-square me-1"></i> Transfer ke {{ ucfirst($nextStage) }}
                                </button>
                                @endif
                            </div>
                            <div class="col-md-6 text-end">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-1"></i> Simpan Proses
                                </button>
                                <a href="{{ route('workorders.process', ['process' => $process]) }}" class="btn btn-secondary ms-2">
                                    <i class="fas fa-times me-1"></i> Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transfer Modal -->
<div class="modal fade" id="transferModal" tabindex="-1" aria-labelledby="transferModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('workorders.transfer', ['id' => $workOrder->id]) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="transferModalLabel">Transfer ke {{ ucfirst($nextStage) }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="transfer_qty" class="form-label">Jumlah untuk ditransfer</label>
                        <input type="number" class="form-control" id="transfer_qty" name="transfer_qty" min="1" max="{{ $canTransfer ? 'available_qty' : 0 }}" value="{{ old('transfer_qty') }}" required>
                        <small class="form-text text-muted">Jumlah maksimum yang dapat ditransfer akan ditampilkan berdasarkan item yang dipilih</small>
                    </div>

                    <div class="mb-3">
                        <p class="fw-bold mb-2">Item yang akan ditransfer:</p>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr class="bg-light">
                                        <th class="text-center">Pilih</th>
                                        <th>Produk</th>
                                        <th>Jumlah Tersedia</th>
                                        <th>Jumlah Transfer</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($workOrder->workOrderDetails as $detail)
                                    @php
                                    $availableQty = $detail->{'actual_qty_' . $workOrder->status} - ($detail->transferred_qty ?? 0);
                                    @endphp
                                    @if($availableQty > 0)
                                    <tr>
                                        <td class="text-center">
                                            <div class="form-check">
                                                <input class="form-check-input transfer-item-check" type="checkbox" name="transfer_items[{{ $detail->id }}][selected]" id="transfer_item_{{ $detail->id }}" data-available="{{ $availableQty }}">
                                            </div>
                                        </td>
                                        <td>{{ $detail->product_name }}</td>
                                        <td>{{ $availableQty }}</td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm transfer-item-qty" name="transfer_items[{{ $detail->id }}][qty]" min="1" max="{{ $availableQty }}" value="0" disabled>
                                        </td>
                                    </tr>
                                    @endif
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <input type="hidden" name="next_stage" value="{{ $nextStage }}">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="transferSubmitBtn" disabled>Transfer</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>

    // Format datetime functions
    function formatDatetime(date, time) {
        // Check if valid inputs are provided
        if (!date || !time) return '';
        
        // Combine date and time into Y-m-d H:i:s format
        return `${date} ${time}:00`;
    }

    // Convert datetime to date and time parts
    function splitDatetime(datetime) {
        if (!datetime) return { date: '', time: '' };
        
        // Parse the datetime string
        const dt = new Date(datetime);
        if (isNaN(dt.getTime())) return { date: '', time: '' };
        
        // Format date as YYYY-MM-DD
        const date = dt.getFullYear() + '-' + 
                    String(dt.getMonth() + 1).padStart(2, '0') + '-' + 
                    String(dt.getDate()).padStart(2, '0');
        
        // Format time as HH:MM
        const time = String(dt.getHours()).padStart(2, '0') + ':' + 
                    String(dt.getMinutes()).padStart(2, '0');
        
        return { date, time };
    }

    $(document).ready(function() {

        // Initialize datetime fields
        function updateHiddenDatetimeFields() {
            // Start time
            const startDate = $('#process_start_date').val();
            const startTime = $('#process_start_time_input').val();
            $('#process_start_time').val(formatDatetime(startDate, startTime));
            
            // End time
            const endDate = $('#process_end_date').val();
            const endTime = $('#process_end_time_input').val();
            $('#process_end_time').val(formatDatetime(endDate, endTime));
        }
        
        // Update hidden fields when date/time inputs change
        $('#process_start_date, #process_start_time_input, #process_end_date, #process_end_time_input').on('change', function() {
            updateHiddenDatetimeFields();
        });
        
        // Run once on page load to initialize hidden fields
        updateHiddenDatetimeFields();

        // Check if PIC Selection Modal should be shown
        let selectedPic = localStorage.getItem('selected_pic_{{ $workOrder->id }}');
        let isReplacementPic = localStorage.getItem('is_replacement_pic_{{ $workOrder->id }}');
        let replacementPicName = localStorage.getItem('replacement_pic_name_{{ $workOrder->id }}');
        
        // Show PIC Selection Modal if no PIC is selected
        if (!selectedPic) {
            $('#picSelectionModal').modal('show');
        } else {
            // Set the selected PIC
            $('#selected-pic-input').val(selectedPic);
            $('#is-replacement-pic').val(isReplacementPic || '0');
            $('#replacement-pic-name').val(replacementPicName || '');
            
            // Update the display and show only rows for the selected PIC
            if (isReplacementPic === '1' && replacementPicName) {
                $('#selected-pic-display').text(replacementPicName + ' (Pengganti)');
                
                // For replacement PIC, show all rows
                $('.pic-specific-row').addClass('show');
            } else {
                $('#selected-pic-display').text(selectedPic);
                
                // For regular PIC, show only rows matching the PIC name
                $('.pic-specific-row').removeClass('show');
                
                // Find rows that match the selected PIC name
                $('.pic-specific-row').each(function() {
                    const picName = $(this).find('td:first-child').text().trim();
                    if (picName === selectedPic) {
                        $(this).addClass('show');
                    }
                });
            }
            
            // Show submit button
            $('button[type="submit"]').show();
            
            // Show transfer button if applicable
            if ('{{ $canTransfer }}' === '1' && '{{ $nextStage }}') {
                $('button[data-bs-toggle="modal"][data-bs-target="#transferModal"]').show();
            }
        }
        
        // PIC Selection
        $('.pic-option').click(function() {
            // Clear previous selection
            $('.pic-option').removeClass('selected');
            $('.pic-option .fas.fa-check').hide();
            
            // Mark as selected
            $(this).addClass('selected');
            $(this).find('.fas.fa-check').show();
            
            // Enable confirm button
            $('#confirmPicSelection').prop('disabled', false);
            
            // Show/hide replacement PIC form
            if ($(this).data('pic') === 'other') {
                $('#replacementPicForm').show();
            } else {
                $('#replacementPicForm').hide();
            }
        });
        
        $('#confirmPicSelection').click(function() {
            let selectedPic = $('.pic-option.selected').data('pic');
            let isReplacementPic = '0';
            let replacementPicName = '';
            
            if (selectedPic === 'other') {
                // This is a replacement PIC scenario
                isReplacementPic = '1';
                replacementPicName = $('#replacementPicName').val();
                
                if (!replacementPicName) {
                    alert('Harap masukkan nama PIC pengganti');
                    return;
                }
                
                // Set the selected PIC display
                $('#selected-pic-display').text(replacementPicName + ' (Pengganti)');
                
                // Show all rows for replacement PIC
                $('.pic-specific-row').addClass('show');
                
                // Temporarily store original PIC names to restore later
                $('.pic-specific-row').each(function() {
                    const originalName = $(this).find('td:first-child').text().trim();
                    $(this).attr('data-original-pic', originalName);
                    $(this).find('td:first-child').text(replacementPicName + ' (Pengganti)');
                });
            } else {
                // Regular PIC selection scenario
                // Set the selected PIC display
                $('#selected-pic-display').text(selectedPic);
                
                // Show only rows for the selected PIC
                $('.pic-specific-row').removeClass('show');
                
                // Find and show only rows for the selected PIC
                $('.pic-specific-row').each(function() {
                    // If we have a data-original-pic attribute, restore the original PIC name
                    if ($(this).attr('data-original-pic')) {
                        $(this).find('td:first-child').text($(this).attr('data-original-pic'));
                        $(this).removeAttr('data-original-pic');
                    }
                    
                    const picName = $(this).find('td:first-child').text().trim();
                    if (picName === selectedPic) {
                        $(this).addClass('show');
                    }
                });
            }
            
            // Set hidden inputs
            $('#selected-pic-input').val(selectedPic);
            $('#is-replacement-pic').val(isReplacementPic);
            $('#replacement-pic-name').val(replacementPicName);
            
            // AUTO-SET START TIME to current time when PIC is selected
            const now = new Date();
            
            // Format date as YYYY-MM-DD
            const dateStr = now.getFullYear() + '-' + 
                        String(now.getMonth() + 1).padStart(2, '0') + '-' + 
                        String(now.getDate()).padStart(2, '0');
            
            // Format time as HH:MM
            const timeStr = String(now.getHours()).padStart(2, '0') + ':' + 
                        String(now.getMinutes()).padStart(2, '0');
            
            // Set the date and time fields for process start
            $('#process_start_date').val(dateStr);
            $('#process_start_time_input').val(timeStr);
            
            // Update the hidden field with the formatted datetime
            updateHiddenDatetimeFields();
            
            // Save selection to localStorage
            localStorage.setItem('selected_pic_{{ $workOrder->id }}', selectedPic);
            localStorage.setItem('is_replacement_pic_{{ $workOrder->id }}', isReplacementPic);
            localStorage.setItem('replacement_pic_name_{{ $workOrder->id }}', replacementPicName);
            
            // Close modal
            $('#picSelectionModal').modal('hide');
            
            // Show submit button
            $('button[type="submit"]').show();
            
            // Show transfer button if applicable
            if ('{{ $canTransfer }}' === '1' && '{{ $nextStage }}') {
                $('button[data-bs-toggle="modal"][data-bs-target="#transferModal"]').show();
            }
            
            // Calculate totals after showing/hiding rows
            calculateTotals();
        });

        // AUTO-SET END TIME when form is submitted
        $('#processForm').on('submit', function(e) {
            // Hitung ulang total sebelum submit
            calculateTotals();
            
            // Set end time to current time when submitting
            const now = new Date();
            const dateStr = now.getFullYear() + '-' + 
                        String(now.getMonth() + 1).padStart(2, '0') + '-' + 
                        String(now.getDate()).padStart(2, '0');
            const timeStr = String(now.getHours()).padStart(2, '0') + ':' + 
                        String(now.getMinutes()).padStart(2, '0');
            
            $('#process_end_date').val(dateStr);
            $('#process_end_time_input').val(timeStr);
            updateHiddenDatetimeFields();
            
            // DEBUGGING: Log form data sebelum submit
            console.log('Form Data Before Submit:', {
                lipatan_pic: $('#lipatan_pic').val(),
                process_start_time: $('#process_start_time').val(),
                process_end_time: $('#process_end_time').val(),
                shift: $('#shift').val(),
                total_processed_qty: $('#hidden_total_processed_qty').val(),
                total_bs_a_qty: $('#hidden_total_bs_a_qty').val(),
                sewing_details_count: $('input[name$="[detail_id]"]').length
            });
            
            // Validasi data sebelum submit
            let hasError = false;
            let errorMessage = '';
            
            // Cek PIC QC
            if (!$('#lipatan_pic').val()) {
                hasError = true;
                errorMessage += 'PIC QC harus diisi. ';
            }
            
            // Cek shift
            if (!$('#shift').val()) {
                hasError = true;
                errorMessage += 'Shift harus dipilih. ';
            }
            
            // Cek apakah ada data yang diproses
            const totalProcessed = parseFloat($('#hidden_total_processed_qty').val()) || 0;
            if (totalProcessed <= 0) {
                hasError = true;
                errorMessage += 'Jumlah yang diproses harus lebih dari 0. ';
            }
            
            if (hasError) {
                e.preventDefault();
                alert('Error: ' + errorMessage);
                return false;
            }
        });
        
        // Change PIC button click
        $('#changePicBtn').click(function() {
            $('#picSelectionModal').modal('show');
        });
        
        // Add Cancel/Back button handlers to clear localStorage
        $('.btn-secondary').click(function(e) {
            // Check if this is a cancel button (not the modal dismiss)
            if ($(this).text().trim().includes('Batal') || $(this).text().trim().includes('Kembali')) {
                // Clear localStorage for this work order
                localStorage.removeItem('selected_pic_{{ $workOrder->id }}');
                localStorage.removeItem('is_replacement_pic_{{ $workOrder->id }}');
                localStorage.removeItem('replacement_pic_name_{{ $workOrder->id }}');
            }
        });
        
        // Calculate totals for knitting/QC process
        function calculateTotals() {
            let totalProcessed = 0;
            let totalBsA = 0;
            let totalBsB = 0;
            let totalBsC = 0;
            let totalMajun = 0;
            
            // Loop melalui semua baris data berdasarkan class yang sesuai dengan HTML
            $('tbody tr:not(.table-info)').each(function() {
                // Ambil nilai berdasarkan class yang ada di HTML
                let processedQty = parseFloat($(this).find('.qc-qty').val()) || 0;
                let bsAQty = parseFloat($(this).find('.bs-a-qty').val()) || 0;
                let bsBQty = parseFloat($(this).find('.bs-b-qty').val()) || 0;
                let bsCQty = parseFloat($(this).find('.bs-c-qty').val()) || 0;
                let majunGram = parseFloat($(this).find('.majun-gram').val()) || 0;
                
                totalProcessed += processedQty;
                totalBsA += bsAQty;
                totalBsB += bsBQty;
                totalBsC += bsCQty;
                totalMajun += majunGram;
            });
            
            // Update total fields yang terlihat
            $('#total_processed_qty').val(totalProcessed.toFixed(1));
            $('#total_bs_a_qty').val(totalBsA.toFixed(1));
            $('#total_bs_b_qty').val(totalBsB.toFixed(1));
            $('#total_bs_c_qty').val(totalBsC.toFixed(1));
            $('#total_majun_gram').val(totalMajun.toFixed(2));
            
            // PERBAIKAN: Update hidden fields juga
            $('#hidden_total_processed_qty').val(totalProcessed.toFixed(1));
            $('#hidden_total_bs_a_qty').val(totalBsA.toFixed(1));
            $('#hidden_total_bs_b_qty').val(totalBsB.toFixed(1));
            $('#hidden_total_bs_c_qty').val(totalBsC.toFixed(1));
            $('#hidden_total_majun_gram').val(totalMajun.toFixed(2));
            
            // DEBUGGING: Log nilai total untuk memastikan kalkulasi benar
            console.log('Calculated Totals:', {
                totalProcessed: totalProcessed,
                totalBsA: totalBsA,
                totalBsB: totalBsB,
                totalBsC: totalBsC,
                totalMajun: totalMajun
            });
        }

    // Event listener saat dokumen siap
    $(document).ready(function() {
        // Hitung total saat halaman dimuat
        calculateTotals();
        
        // Event listener untuk input changes
        $(document).on('input', '.qc-qty, .bs-a-qty, .bs-b-qty, .bs-c-qty, .majun-gram', function() {
            calculateTotals();
        });
        
        // Event listener untuk semua input number dalam tbody (backup)
        $(document).on('input', 'tbody input[type="number"]', function() {
            calculateTotals();
        });
    });

    // Fungsi alternatif menggunakan vanilla JavaScript (jika tidak menggunakan jQuery)
    function calculateTotalsVanilla() {
        let totalProcessed = 0;
        let totalBsA = 0;
        let totalBsB = 0;
        let totalBsC = 0;
        let totalMajun = 0;
        
        // Loop melalui semua baris data kecuali baris total
        document.querySelectorAll('tbody tr:not(.table-info)').forEach(function(row) {
            const processedInput = row.querySelector('.qc-qty');
            const bsAInput = row.querySelector('.bs-a-qty');
            const bsBInput = row.querySelector('.bs-b-qty');
            const bsCInput = row.querySelector('.bs-c-qty');
            const majunInput = row.querySelector('.majun-gram');
            
            if (processedInput) totalProcessed += parseFloat(processedInput.value) || 0;
            if (bsAInput) totalBsA += parseFloat(bsAInput.value) || 0;
            if (bsBInput) totalBsB += parseFloat(bsBInput.value) || 0;
            if (bsCInput) totalBsC += parseFloat(bsCInput.value) || 0;
            if (majunInput) totalMajun += parseFloat(majunInput.value) || 0;
        });
        
        // Update total fields
        const totalProcessedField = document.getElementById('total_processed_qty');
        const totalBsAField = document.getElementById('total_bs_a_qty');
        const totalBsBField = document.getElementById('total_bs_b_qty');
        const totalBsCField = document.getElementById('total_bs_c_qty');
        const totalMajunField = document.getElementById('total_majun_gram');
        
        if (totalProcessedField) totalProcessedField.value = totalProcessed.toFixed(1);
        if (totalBsAField) totalBsAField.value = totalBsA.toFixed(1);
        if (totalBsBField) totalBsBField.value = totalBsB.toFixed(1);
        if (totalBsCField) totalBsCField.value = totalBsC.toFixed(1);
        if (totalMajunField) totalMajunField.value = totalMajun.toFixed(2);
    }

    // Event listener vanilla JavaScript
    if (typeof jQuery === 'undefined') {
        document.addEventListener('DOMContentLoaded', function() {
            // Hitung total saat halaman dimuat
            calculateTotalsVanilla();
            
            // Event listener untuk perubahan input
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('qc-qty') || 
                    e.target.classList.contains('bs-a-qty') || 
                    e.target.classList.contains('bs-b-qty') || 
                    e.target.classList.contains('bs-c-qty') || 
                    e.target.classList.contains('majun-gram')) {
                    calculateTotalsVanilla();
                }
            });
        });
    }
        
        // Add md5 function for consistent hashing
        function md5(string) {
            // This is a simplified version for our purpose - it generates a consistent hash for a string
            // In production, you might want to use a proper md5 library or another approach
            let hash = 0;
            for (let i = 0; i < string.length; i++) {
                const char = string.charCodeAt(i);
                hash = ((hash << 5) - hash) + char;
                hash = hash & hash; // Convert to 32bit integer
            }
            return hash.toString().replace('-', 'n');
        }
        
        // Recalculate totals when quantity fields change
        $(document).on('input', '.machine-qty, .bs-a-qty, .bs-b-qty, .bs-c-qty, .majun-gram', function() {
            calculateTotals();
        });
        
        // Initial calculation
        calculateTotals();
        
        // Transfer modal logic
        $('.transfer-item-check').change(function() {
            const checkbox = $(this);
            const qtyInput = checkbox.closest('tr').find('.transfer-item-qty');
            
            if (checkbox.is(':checked')) {
                qtyInput.prop('disabled', false);
                qtyInput.val(qtyInput.attr('max'));
            } else {
                qtyInput.prop('disabled', true);
                qtyInput.val(0);
            }
            
            // Check if any item is selected
            const anySelected = $('.transfer-item-check:checked').length > 0;
            $('#transferSubmitBtn').prop('disabled', !anySelected);
        });
        
        // Validate transfer quantities
        $('.transfer-item-qty').on('input', function() {
            const input = $(this);
            const max = parseInt(input.attr('max'));
            const val = parseInt(input.val()) || 0;
            
            if (val > max) {
                input.val(max);
            } else if (val < 1) {
                input.val(1);
            }
        });
    });
</script>
@endpush