@extends('layouts.app')
@section('title')
    Process {{ ucfirst($process) }}
@endsection
@section('subtitle')
    Work Order
@endsection
@section('menuUtama')
    Manufaktur
@endsection
@section('menuItem')
    Process {{ ucfirst($process) }}
@endsection

@push('styles')
    <style>
        .table-responsive {
            overflow-x: auto;
            width: 100%;
            -webkit-overflow-scrolling: touch;
        }

        #table_detail {
            min-width: 1500px;
            /* Increase from 1200px */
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

        .table-secondary input {
            background-color: #f8f9fa !important;
            color: #6c757d !important;
            border-color: #dee2e6 !important;
            cursor: not-allowed !important;
        }

        .table-secondary {
            background-color: #f8f9fa !important;
        }

        /* Highlight untuk input aktif vs histori */
        .card.border-info {
            border-color: #0dcaf0 !important;
            border-width: 2px !important;
        }

        .card.border-info .card-header {
            background-color: #0dcaf0 !important;
            border-color: #0dcaf0 !important;
        }

        /* Styling untuk form input aktif */
        .pic-specific-row.show input:not(:disabled) {
            background-color: #ffffff !important;
            border-color: #ced4da !important;
            color: #495057 !important;
        }

        /* Hover effect untuk input aktif */
        .pic-specific-row.show input:not(:disabled):hover {
            border-color: #80bdff !important;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25) !important;
        }

        /* Focus effect untuk input aktif */
        .pic-specific-row.show input:not(:disabled):focus {
            border-color: #80bdff !important;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25) !important;
            outline: 0 !important;
        }

        .autocomplete-wrapper {
            position: relative;
            width: 100%;
        }

        .autocomplete-dropdown {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            max-height: 200px;
            overflow-y: auto;
            z-index: 1050;
            margin-top: 1px;
        }

        .autocomplete-item {
            padding: 8px 12px;
            cursor: pointer;
            border-bottom: 1px solid #f8f9fa;
            transition: background-color 0.15s ease-in-out;
            font-size: 0.875rem;
        }

        .autocomplete-item:last-child {
            border-bottom: none;
        }

        .autocomplete-item:hover,
        .autocomplete-item.selected {
            background-color: #f8f9fa;
            color: #495057;
        }

        .autocomplete-item.active {
            background-color: #007bff;
            color: white;
        }

        .autocomplete-no-results {
            padding: 8px 12px;
            color: #6c757d;
            font-style: italic;
            font-size: 0.875rem;
        }

        /* Override z-index untuk table responsive */
        .table-responsive {
            position: static;
        }

        /* Ensure dropdown appears above other elements */
        .autocomplete-dropdown {
            z-index: 9999 !important;
        }

        /* Tambahkan ke CSS existing */
        .pic-specific-row:not(.show) {
            opacity: 0.3;
            pointer-events: none;
        }

        .pic-specific-row.show {
            opacity: 1;
            background-color: #f8f9fa;
            /* border-left: 3px solid #007bff; */
        }

        .pic-specific-row.show input {
            background-color: white !important;
            /* border-color: #007bff !important; */
        }

        /* Menghilangkan spinner/panah pada input type number */

        /* Untuk browser Webkit (Chrome, Safari, Edge) */
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Untuk Firefox */
        input[type="number"] {
            -moz-appearance: textfield;
        }

        /* Optional: Jika ingin styling khusus untuk input number */
        input[type="number"] {
            appearance: textfield;
        }

        /* Atau jika ingin menerapkan hanya pada form tertentu */
        #processForm input[type="number"]::-webkit-outer-spin-button,
        #processForm input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        #processForm input[type="number"] {
            -moz-appearance: textfield;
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
            foreach ($workOrder->workOrderDetails as $detail) {
                $availableQty = $detail->{'actual_qty_' . $workOrder->status} - ($detail->transferred_qty ?? 0);
                if ($availableQty > 0) {
                    $canTransfer = true;
                    break;
                }
            }
        }

        // Get unique PICs for the select dropdown
        $uniquePics = collect();
        if (isset($machineAssignments) && $machineAssignments->count() > 0) {
            $uniquePics = $machineAssignments->pluck('pic')->unique()->filter();
        }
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
                            {{ ucfirst($process) == 'Knitting' ? 'Proses Knitting' : 'Proses ' . ucfirst($process) }} -
                            {{ substr($workOrder->productionPlan->code, 0, -2) }}
                        </h5>
                        <a href="{{ route('workorders.process', ['process' => $process]) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                    <div class="card-body">

                        <div class="row mb-4">
                            <div class="col-md-6">
                                {{-- <div class="mb-3">
                                <strong>Kode Work Order:</strong> {{ $workOrder->work_order_code }}
                            </div> --}}
                                {{-- <div class="mb-3">
                                <strong>No SPK:</strong> {{ $workOrder->productionPlan->code ?? 'N/A' }}
                            </div> --}}
                                <div class="mb-3">
                                    <strong>No SPK:</strong>
                                    {{ isset($workOrder->productionPlan->code) ? substr($workOrder->productionPlan->code, 0, -2) : 'N/A' }}
                                </div>

                                <div class="mb-3">
                                    <strong>Status:</strong>
                                    <span
                                        class="badge 
                                 @if ($workOrder->status == 'draft') badge-secondary
                                 @elseif($workOrder->status == 'knitting') badge-info
                                 @elseif($workOrder->status == 'qc') badge-warning
                                 @elseif($workOrder->status == 'sewing') badge-primary
                                 @elseif($workOrder->status == 'setting') badge-success
                                 @elseif($workOrder->status == 'lipatan') badge-dark
                                 @elseif($workOrder->status == 'packing') badge-success
                                 @elseif($workOrder->status == 'completed') badge-success @endif">
                                        {{ ucfirst($workOrder->status) }}
                                    </span>
                                </div>
                                <div class="mb-3">
                                    <strong>PIC Terpilih:</strong>
                                    <span id="selected-pic-display">Belum dipilih</span>
                                    <button type="button" class="btn btn-sm btn-outline-primary ms-2" id="changePicBtn">
                                        <i class="fas fa-exchange-alt"></i> Ganti PIC
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <strong>Total Qty Rencana:</strong> {{ $workOrder->total_qty_plan }}
                                </div>
                                <div class="mb-3">
                                    <strong>Qty yang Sudah Diproses:</strong>
                                    @php
                                        $processedField = 'actual_qty_' . $process;
                                        $processed = $workOrder->$processedField ?? 0;
                                    @endphp
                                    {{ $processed }}
                                </div>
                                <div class="mb-3">
                                    <strong>Sisa Qty untuk Diproses:</strong> {{ $remainingQty }}
                                </div>
                            </div>
                        </div>

                        {{-- Replace the existing history section with this --}}
                        @if (isset($historyByDate) && $historyByDate->count() > 0)
                            <div class="card mb-4 border-info">
                                <div class="card-header bg-secondary text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-history me-2 mt-8"></i>
                                        Histori Inputan Per Tanggal - SPK {{ isset($workOrder->productionPlan->code) ? substr($workOrder->productionPlan->code, 0, -2) : 'N/A' }}
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle-fill me-2"></i>
                                        Data inputan per tanggal (hanya untuk referensi - tidak dapat diedit)
                                    </div>

                                    @foreach ($historyByDate as $date => $assignments)
                                        <div class="mb-4">
                                            <h6 class="text-primary border-bottom pb-2">
                                                <i class="fas fa-calendar me-2"></i>
                                                Tanggal: {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                                            </h6>
                                            
                                            <div class="table-responsive">
                                                <table class="table table-striped table-sm">
                                                    <thead class="thead-dark">
                                                        <tr class="bg-dark text-white">
                                                            <th class="text-center align-middle">Nama PIC</th>
                                                            <th class="text-center align-middle">Tgl Input</th>
                                                            <th class="text-center align-middle">Mesin</th>
                                                            <th class="text-center align-middle">Ukuran</th>
                                                            <th class="text-center align-middle">Warna</th>
                                                            <th class="text-center align-middle">Jumlah Diproses (Dz)</th>
                                                            <th class="text-center align-middle">Jumlah Diproses (Pcs)</th>
                                                            <th class="text-center align-middle">BS A (Pcs)</th>
                                                            <th class="text-center align-middle">BS C (Pcs)</th>
                                                            <th class="text-center align-middle">Majun (Kg)</th>
                                                            
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($assignments as $assignment)
                                                            <tr class="table-light">
                                                                <td class="text-center align-middle">{{ $assignment->pic ?? 'N/A' }}</td>
                                                                <td class="text-center align-middle">
                                                                    <small class="text-muted">
                                                                        {{-- {{ $assignment->input_date ? \Carbon\Carbon::parse($assignment->input_date) : 'N/A' }} --}}
                                                                        {{ $assignment->input_date }}
                                                                    </small>
                                                                </td>
                                                                <td class="text-center align-middle">{{ $assignment->mesin->name ?? 'N/A' }}</td>
                                                                <td class="text-center align-middle">
                                                                    <input type="text" class="form-control form-control-sm"
                                                                        value="{{ $assignment->ukuran ?? 'N/A' }}" readonly disabled>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="text" class="form-control form-control-sm"
                                                                        value="{{ $assignment->warna_input ?? '' }}" readonly disabled>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="number" class="form-control form-control-sm"
                                                                        value="{{ $assignment->actual_qty_knitting_dz ?? 0 }}" readonly disabled>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="number" class="form-control form-control-sm"
                                                                        value="{{ $assignment->actual_qty_knitting_pcs ?? 0 }}" readonly disabled>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="number" class="form-control form-control-sm"
                                                                        value="{{ $assignment->bs_a_qty_knitting ?? 0 }}" readonly disabled>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="number" class="form-control form-control-sm"
                                                                        value="{{ $assignment->bs_c_qty_knitting ?? 0 }}" readonly disabled>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="number" class="form-control form-control-sm"
                                                                        value="{{ $assignment->majun_gram_knitting ?? 0 }}" step="0.01" readonly disabled>
                                                                </td>
                                                                
                                                            </tr>
                                                        @endforeach

                                                        {{-- Total per tanggal --}}
                                                        <tr class="table-warning">
                                                            <td class="text-center align-middle" colspan="5">
                                                                <strong>Total Tanggal {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</strong>
                                                            </td>
                                                            <td>
                                                                <input type="number" class="form-control form-control-sm fw-bold"
                                                                    value="{{ $totalsByDate[$date]['dz'] ?? 0 }}" readonly disabled>
                                                            </td>
                                                            <td>
                                                                <input type="number" class="form-control form-control-sm fw-bold"
                                                                    value="{{ $totalsByDate[$date]['pcs'] ?? 0 }}" readonly disabled>
                                                            </td>
                                                            <td>
                                                                <input type="number" class="form-control form-control-sm fw-bold"
                                                                    value="{{ $totalsByDate[$date]['bs_a'] ?? 0 }}" readonly disabled>
                                                            </td>
                                                            <td>
                                                                <input type="number" class="form-control form-control-sm fw-bold"
                                                                    value="{{ $totalsByDate[$date]['bs_c'] ?? 0 }}" readonly disabled>
                                                            </td>
                                                            <td>
                                                                <input type="number" class="form-control form-control-sm fw-bold"
                                                                    value="{{ number_format($totalsByDate[$date]['majun'] ?? 0, 2) }}" readonly disabled>
                                                            </td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endforeach

                                    {{-- Grand Total --}}
                                    <div class="mt-4">
                                        <h6 class="text-success border-bottom pb-2">
                                            <i class="fas fa-calculator me-2"></i>
                                            Grand Total Keseluruhan
                                        </h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr class="bg-success text-white">
                                                        <th class="text-center align-middle" colspan="4">GRAND TOTAL</th>
                                                        <th class="text-center align-middle">Total Dz</th>
                                                        <th class="text-center align-middle">Total Pcs</th>
                                                        <th class="text-center align-middle">Total BS A</th>
                                                        <th class="text-center align-middle">Total BS C</th>
                                                        <th class="text-center align-middle">Total Majun (Kg)</th>
                                                        <th></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="table-success">
                                                        <td class="text-center align-middle" colspan="4">
                                                            <strong>TOTAL SEMUA INPUTAN</strong>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control form-control-sm fw-bold text-success"
                                                                value="{{ $grandTotal['dz'] }}" readonly disabled>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control form-control-sm fw-bold text-success"
                                                                value="{{ $grandTotal['pcs'] }}" readonly disabled>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control form-control-sm fw-bold text-success"
                                                                value="{{ $grandTotal['bs_a'] }}" readonly disabled>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control form-control-sm fw-bold text-success"
                                                                value="{{ $grandTotal['bs_c'] }}" readonly disabled>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control form-control-sm fw-bold text-success"
                                                                value="{{ number_format($grandTotal['majun'], 2) }}" readonly disabled>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <form
                            action="{{ route('workorders.process.update', ['id' => $workOrder->id, 'process' => $process]) }}"
                            method="POST" id="processForm">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="selected_pic" id="selected-pic-input" value="">
                            <input type="hidden" name="is_replacement_pic" id="is-replacement-pic" value="0">
                            <input type="hidden" name="replacement_pic_name" id="replacement-pic-name" value="">

                            {{-- @if ($process == 'knitting' && isset($machineAssignments) && $machineAssignments->count() > 0) --}}
                                
                            <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0">Input Per PIC Mesin</h5>
                                    </div>

                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <div class="row mb-4">
                                                <div class="col-md-12">
                                                    <div class="alert alert-info">
                                                        <i class="bi bi-info-circle-fill me-2"></i>
                                                        Perhatian untuk Pengisian Data koma siskan dengan titik (cth: 2.5)
                                                    </div>
                                                </div>
                                            </div>
                                            <table class="table table-striped" id="table_detail">
                                                <thead class="thead-dark">
                                                    <tr class="bg-dark text-white">
                                                        <th class="text-center align-middle" style="width: 10%;">Nama PIC
                                                        </th>
                                                        <th class="text-center align-middle">Mesin</th>
                                                        <th class="text-center align-middle">Ukuran</th>
                                                        <th class="text-center align-middle">Warna</th> 
                                                        <th class="text-center align-middle">Jumlah Diproses (Dz)</th>
                                                        <th class="text-center align-middle">Jumlah Diproses (Pcs)</th>
                                                        <th class="text-center align-middle">BS A (Pcs)</th>
                                                        <th class="text-center align-middle">BS C (Pcs)</th>
                                                        <th class="text-center align-middle">Majun (Kg)</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {{-- @php $totalProcessed = 0; @endphp
                                                    @foreach ($machineAssignments as $index => $machine)
                                                        @php
                                                            $picClass =
                                                                'pic-specific-row pic-' .
                                                                md5($machine->pic ?? 'undefined');
                                                        @endphp
                                                        <tr class="{{ $picClass }}">
                                                            <td class="text-center align-middle">
                                                                {{ $machine->pic ?? 'PIC ' . ($index + 1) }}</td>
                                                            <td class="text-center align-middle">
                                                                {{ $machine->mesin->name }}
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                @php
                                                                    $product_id = null;
                                                                    if (
                                                                        $workOrder &&
                                                                        $workOrder->workOrderDetails &&
                                                                        $workOrder->workOrderDetails->count() > 0
                                                                    ) {
                                                                        $product_id = $workOrder->workOrderDetails->first()
                                                                            ->id_product;
                                                                    }
                                                                    $ukuran = isset($productSizes[$product_id])
                                                                        ? $productSizes[$product_id]
                                                                        : 'N/A';
                                                                @endphp
                                                                {{ $ukuran }}

                                                                <input type="hidden" class="form-control form-control-sm"
                                                                name="machine_assignments[{{ $index }}][ukuran]"
                                                                    value="{{ $ukuran ?? 'N/A' }}" readonly disabled>
                                                                <input type="hidden" class="form-control form-control-sm"
                                                                name="machine_assignments[{{ $index }}][plan_id]"
                                                                    value="{{ $machine->plan_id }}" readonly disabled>
                                                            </td>

                                                            <td class="text-center align-middle">
                                                                <div class="autocomplete-wrapper position-relative">
                                                                    <input type="text"
                                                                        class="form-control warna-input warna-autocomplete"
                                                                        name="machine_assignments[{{ $index }}][warna_input]"
                                                                        value="{{ old('machine_assignments.' . $index . '.warna_input', $machine->warna_input ?? '') }}"
                                                                        placeholder="Masukkan warna"
                                                                        data-index="{{ $index }}"
                                                                        autocomplete="off">
                                                                    <div class="autocomplete-dropdown"
                                                                        id="autocomplete-dropdown-{{ $index }}"
                                                                        style="display: none;"></div>
                                                                </div>
                                                            </td>

                                                            <td class="text-center align-middle">
                                                                <input type="hidden"
                                                                    name="machine_assignments[{{ $index }}][machine_id]"
                                                                    value="{{ $machine->id }}">
                                                                <input type="hidden"
                                                                    name="machine_assignments[{{ $index }}][pic]"
                                                                    value="{{ $machine->pic }}">
                                                                <input type="hidden" name="work_order_id"
                                                                    value="{{ $workOrder->id }}">
                                                                <input type="number" class="form-control machine-qty-dz"
                                                                    name="machine_assignments[{{ $index }}][actual_qty_knitting_dz]"
                                                                    value="{{ old('machine_assignments.' . $index . '.actual_qty_knitting_dz', $machine->actual_qty_knitting_dz ?? 0) }}"
                                                                    min="0" step="0.1"
                                                                    data-index="{{ $index }}">
                                                            </td>

                                                            <td class="text-center align-middle">
                                                                <input type="number" class="form-control machine-qty-pcs"
                                                                    name="machine_assignments[{{ $index }}][actual_qty_knitting_pcs]"
                                                                    value="{{ old('machine_assignments.' . $index . '.actual_qty_knitting_pcs', $machine->actual_qty_knitting_pcs ?? 0) }}"
                                                                    min="0" step="1"
                                                                    data-index="{{ $index }}">
                                                            </td>

                                                            <td class="text-center align-middle">
                                                                <input type="number" class="form-control bs-a-qty"
                                                                    name="machine_assignments[{{ $index }}][bs_a_qty]"
                                                                    value="{{ old('machine_assignments.' . $index . '.bs_a_qty', $machine->bs_a_qty ?? 0) }}"
                                                                    min="0" step="1">
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <input type="number" class="form-control bs-c-qty"
                                                                    name="machine_assignments[{{ $index }}][bs_c_qty]"
                                                                    value="{{ old('machine_assignments.' . $index . '.bs_c_qty', $machine->bs_c_qty ?? 0) }}"
                                                                    min="0" step="1">
                                                            </td>

                                                            <td class="text-center align-middle">
                                                                <input type="number" class="form-control majun-gram"
                                                                    name="machine_assignments[{{ $index }}][majun_gram]"
                                                                    value="{{ old('machine_assignments.' . $index . '.majun_gram', $machine->majun_gram ?? 0) }}"
                                                                    min="0" step="0.01">
                                                            </td>
                                                        </tr>
                                                    @endforeach --}}
                                                    <tr class="table-info" style="display: none;">
                                                        <td class="text-center align-middle" colspan="4">
                                                            <strong>Total</strong></td> 
                                                        <td>
                                                            <input type="number" class="form-control"
                                                                id="total_processed_qty" name="processed_qty"
                                                                value="{{ old('processed_qty', 0) }}" step="0.1"
                                                                readonly>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control"
                                                                id="total_processed_qty_dz" name="processed_qty_dz"
                                                                value="{{ old('processed_qty_dz', 0) }}" step="0.1"
                                                                readonly>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control"
                                                                id="total_processed_qty_pcs" name="processed_qty_pcs"
                                                                value="{{ old('processed_qty_pcs', 0) }}" step="1"
                                                                readonly>
                                                        </td>

                                                        <td>
                                                            <input type="number" class="form-control"
                                                                id="total_bs_a_qty" name="bs_a_qty"
                                                                value="{{ old('bs_a_qty', 0) }}" step="1" readonly>
                                                        </td>

                                                        <td>
                                                            <input type="number" class="form-control"
                                                                id="total_bs_c_qty" name="bs_c_qty"
                                                                value="{{ old('bs_c_qty', 0) }}" step="1" readonly>
                                                        </td>

                                                        <td>
                                                            <input type="number" class="form-control"
                                                                id="total_majun_gram" name="majun_gram"
                                                                value="{{ old('majun_gram', 0) }}" step="0.01"
                                                                readonly>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="mt-2">
                                                <small class="text-muted">Total yang diproses tidak boleh melebihi sisa qty
                                                    ({{ $remainingQty }})</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            {{-- @elseif($process == 'qc' && isset($machineAssignments) && $machineAssignments->count() > 0) --}}
                                {{-- <div class="card mb-4">
                                    <div class="card-header">
                                        <h5 class="mb-0">Input Per PIC QC</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="table_detail">
                                                <thead class="thead-dark">
                                                    <tr class="bg-dark text-white">
                                                        <th class="text-center align-middle" style="width: 10%;">Nama PIC
                                                        </th>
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
                                                    @foreach ($machineAssignments as $index => $machine)
                                                        @php
                                                            // Get product name from work order details
                                                            $productName = '';
                                                            $workOrderId = $machine->work_id;

                                                            // Check if this is a transferred/partial workorder
                                                            $originalWorkOrderId =
                                                                $workOrder->parent_id ?: $workOrder->id;

                                                            // First try to get product name from current workorder details
                                                            foreach ($workOrder->workOrderDetails as $detail) {
                                                                if ($detail->work_order_id == $workOrderId) {
                                                                    $productName = $detail->product_name;
                                                                    break;
                                                                }
                                                            }

                                                            // If not found and this is a child workorder, try to match with the parent
                                                            if (empty($productName) && $workOrder->parent_id) {
                                                                // Try to find product in parent workorder details
                                                                $parentWorkOrder = Modules\WorkOrders\Entities\WorkOrder::with(
                                                                    'workOrderDetails',
                                                                )->find($workOrder->parent_id);
                                                                if ($parentWorkOrder) {
                                                                    foreach (
                                                                        $parentWorkOrder->workOrderDetails
                                                                        as $detail
                                                                    ) {
                                                                        // Match either by work_id or by product characteristics
                                                                        if (
                                                                            $detail->work_order_id == $workOrderId ||
                                                                            (isset($machine->product_id) &&
                                                                                $detail->id_product ==
                                                                                    $machine->product_id)
                                                                        ) {
                                                                            $productName = $detail->product_name;
                                                                            break;
                                                                        }
                                                                    }
                                                                }
                                                            }

                                                            // Default fallback
                                                            if (empty($productName)) {
                                                                $productName = 'Produk ' . ($index + 1);
                                                            }

                                                            $picClass =
                                                                'pic-specific-row pic-' .
                                                                md5($machine->pic ?? 'undefined');
                                                        @endphp

                                                        <tr class="{{ $picClass }}">
                                                            <td class="text-center align-middle">
                                                                {{ $machine->pic ?? 'PIC ' . ($index + 1) }}</td>
                                                            <td class="text-center align-middle">{{ $productName }}</td>
                                                            <td class="text-center align-middle">
                                                                <input type="text" class="form-control"
                                                                    name="machine_assignments[{{ $index }}][size_qc]"
                                                                    value="{{ old('machine_assignments.' . $index . '.size_qc', $machine->size_qc ?? '') }}">
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <input type="text" class="form-control"
                                                                    name="machine_assignments[{{ $index }}][color_qc]"
                                                                    value="{{ old('machine_assignments.' . $index . '.color_qc', $machine->color_qc ?? '') }}">
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <input type="number" class="form-control"
                                                                    name="machine_assignments[{{ $index }}][target_qc]"
                                                                    value="{{ old('machine_assignments.' . $index . '.target_qc', $machine->target_qc ?? 0) }}"
                                                                    min="0" step="0.01">
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <input type="hidden"
                                                                    name="machine_assignments[{{ $index }}][machine_id]"
                                                                    value="{{ $machine->id }}">
                                                                <input type="hidden"
                                                                    name="machine_assignments[{{ $index }}][pic]"
                                                                    value="{{ $machine->pic }}">
                                                                <input type="hidden" name="work_order_id"
                                                                    value="{{ $workOrder->id }}">
                                                                <input type="number" class="form-control machine-qty"
                                                                    name="machine_assignments[{{ $index }}][actual_qty_qc]"
                                                                    value="{{ old('machine_assignments.' . $index . '.actual_qty_qc', $machine->actual_qty_qc ?? 0) }}"
                                                                    min="0" step="0.1"
                                                                    data-index="{{ $index }}">
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <input type="number" class="form-control bs-a-qty"
                                                                    name="machine_assignments[{{ $index }}][bs_a_qty_qc]"
                                                                    value="{{ old('machine_assignments.' . $index . '.bs_a_qty_qc', $machine->bs_a_qty_qc ?? 0) }}"
                                                                    min="0" step="0.1">
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <input type="number" class="form-control bs-b-qty"
                                                                    name="machine_assignments[{{ $index }}][bs_b_qty_qc]"
                                                                    value="{{ old('machine_assignments.' . $index . '.bs_b_qty_qc', $machine->bs_b_qty_qc ?? 0) }}"
                                                                    min="0" step="0.1">
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <input type="number" class="form-control bs-c-qty"
                                                                    name="machine_assignments[{{ $index }}][bs_c_qty_qc]"
                                                                    value="{{ old('machine_assignments.' . $index . '.bs_c_qty_qc', $machine->bs_c_qty_qc ?? 0) }}"
                                                                    min="0" step="0.1">
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <input type="number" class="form-control majun-gram"
                                                                    name="machine_assignments[{{ $index }}][majun_gram_qc]"
                                                                    value="{{ old('machine_assignments.' . $index . '.majun_gram_qc', $machine->majun_gram_qc ?? 0) }}"
                                                                    min="0" step="0.01">
                                                            </td>
                                                            <td class="text-center align-middle">
                                                                <input type="text" class="form-control"
                                                                    name="machine_assignments[{{ $index }}][note_qc]"
                                                                    value="{{ old('machine_assignments.' . $index . '.note_qc', $machine->note_qc ?? '') }}">
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    <tr class="table-info">
                                                        <td class="text-center align-middle" colspan="5">
                                                            <strong>Total</strong></td>
                                                        <td>
                                                            <input type="number" class="form-control"
                                                                id="total_processed_qty" name="processed_qty"
                                                                value="{{ old('processed_qty', 0) }}" step="0.1"
                                                                readonly>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control"
                                                                id="total_bs_a_qty" name="bs_a_qty"
                                                                value="{{ old('bs_a_qty', 0) }}" step="0.1" readonly>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control"
                                                                id="total_bs_b_qty" name="bs_b_qty"
                                                                value="{{ old('bs_b_qty', 0) }}" step="0.1" readonly>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control"
                                                                id="total_bs_c_qty" name="bs_c_qty"
                                                                value="{{ old('bs_c_qty', 0) }}" step="0.1" readonly>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control"
                                                                id="total_majun_gram" name="majun_gram"
                                                                value="{{ old('majun_gram', 0) }}" step="0.01"
                                                                readonly>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="mt-2">
                                                <small class="text-muted">Total yang diproses tidak boleh melebihi sisa qty
                                                    ({{ $remainingQty }})</small>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                            {{-- @endif --}}

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="process_start_date" class="form-label">Waktu Mulai Proses</label>
                                        <div class="input-group">
                                            <input type="date"
                                                class="form-control @error('process_start_time') is-invalid @enderror"
                                                id="process_start_date" name="process_start_date"
                                                value="{{ old('process_start_date', date('Y-m-d')) }}">
                                            <input type="time"
                                                class="form-control @error('process_start_time') is-invalid @enderror"
                                                id="process_start_time_input" name="process_start_time_input"
                                                value="{{ old('process_start_time_input', date('H:i')) }}">
                                            <input type="hidden" id="process_start_time" name="process_start_time"
                                                value="{{ old('process_start_time', date('Y-m-d H:i:s')) }}">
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
                                            <input type="date"
                                                class="form-control @error('process_end_time') is-invalid @enderror"
                                                id="process_end_date" name="process_end_date"
                                                value="{{ old('process_end_date', date('Y-m-d')) }}">
                                            <input type="time"
                                                class="form-control @error('process_end_time') is-invalid @enderror"
                                                id="process_end_time_input" name="process_end_time_input"
                                                value="{{ old('process_end_time_input', date('H:i')) }}">
                                            <input type="hidden" id="process_end_time" name="process_end_time"
                                                value="{{ old('process_end_time', date('Y-m-d H:i:s')) }}">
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
                                        <select class="form-control @error('shift') is-invalid @enderror" id="shift"
                                            name="shift">
                                            <option value="">Pilih Shift</option>
                                            <option value="1" {{ old('shift') == '1' ? 'selected' : '' }}>Shift 1
                                            </option>
                                            <option value="2" {{ old('shift') == '2' ? 'selected' : '' }}>Shift 2
                                            </option>
                                            <option value="3" {{ old('shift') == '3' ? 'selected' : '' }}>Shift 3
                                            </option>
                                        </select>
                                        @error('shift')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="notes" class="form-label">Catatan</label>
                                        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="5">{{ old('note', $workOrder->note) }}</textarea>
                                        @error('notes')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    @if ($process == 'knitting')
                                        <div class="alert alert-info mt-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Proses Knitting adalah proses pertama dalam alur produksi. Pastikan jumlah yang
                                            diinput adalah akurat.
                                        </div>
                                    @elseif($process == 'qc')
                                        <div class="alert alert-info mt-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Lakukan pemeriksaan kualitas dengan teliti. Catat semua BS dan defect yang
                                            ditemukan.
                                        </div>
                                    @elseif($process == 'sewing')
                                        <div class="alert alert-info mt-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Proses Sewing dilakukan setelah QC. Pastikan kualitas jahitan sesuai standar.
                                        </div>
                                    @elseif($process == 'setting')
                                        <div class="alert alert-info mt-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Proses setting untuk menyesuaikan ukuran dan bentuk produk.
                                        </div>
                                    @elseif($process == 'lipatan')
                                        <div class="alert alert-info mt-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Proses lipatan untuk merapikan produk sebelum packing.
                                        </div>
                                    @elseif($process == 'packing')
                                        <div class="alert alert-info mt-3">
                                            <i class="fas fa-info-circle me-2"></i>
                                            Proses packing adalah tahap akhir. Pastikan semua produk dikemas dengan baik dan
                                            rapi.
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label for="operator" class="form-label">Operator</label>
                                        <input type="text" class="form-control" id="operator" name="operator"
                                            value="{{ old('operator', auth()->user()->name) }}" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#transferModal" style="display: none;">
                                        <i class="fas fa-share-square me-1"></i> Transfer ke {{ ucfirst($nextStage) }}
                                    </button>
                                </div>
                                <div class="col-md-6 text-end">
                                    <button type="submit" class="btn btn-success" style="display: none;">
                                        <i class="fas fa-save me-1"></i> Simpan Proses
                                    </button>
                                    <a href="{{ route('workorders.process', ['process' => $process]) }}"
                                        class="btn btn-secondary ms-2">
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

    <!-- PIC Selection Modal -->
    <div class="modal fade" id="picSelectionModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="picSelectionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="picSelectionModalLabel">Pilih PIC</h5>
                </div>
                <div class="modal-body">
                    <p class="text-muted">Pilih PIC yang akan melakukan proses ini:</p>

                    <div class="list-group mt-3" id="picList">
                        @foreach ($uniquePics as $pic)
                            <div class="list-group-item pic-option d-flex justify-content-between align-items-center"
                                data-pic="{{ $pic }}">
                                <span>{{ $pic }}</span>
                                <i class="fas fa-check text-success" style="display: none;"></i>
                            </div>
                        @endforeach
                        <div class="list-group-item pic-option d-flex justify-content-between align-items-center"
                            data-pic="other">
                            <span>PIC Pengganti</span>
                            <i class="fas fa-check text-success" style="display: none;"></i>
                        </div>
                    </div>

                    <div id="replacementPicForm" style="display: none;" class="mt-3">
                        <div class="form-group">
                            <label for="replacementPicName">Nama PIC Pengganti</label>
                            <input type="text" class="form-control" id="replacementPicName"
                                placeholder="Masukkan nama PIC pengganti">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="confirmPicSelection" disabled>Konfirmasi</button>
                </div>
            </div>
        </div>
    </div>
    {{-- 
<!-- Setelah PIC Selection Modal, tambahkan ini: -->
<div class="modal fade" id="startWorkModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="startWorkModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="startWorkModalLabel">Mulai Bekerja</h5>
            </div>
            <div class="modal-body">
                <p>Apakah Anda siap untuk mulai bekerja sekarang?</p>
                <div class="form-group mb-3">
                    <label for="modalShift" class="form-label">Pilih Shift</label>
                    <select class="form-control" id="modalShift" name="shift">
                        <option value="1">Shift 1</option>
                        <option value="2">Shift 2</option>
                        <option value="3">Shift 3</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="confirmStartWork">Mulai Bekerja</button>
            </div>
        </div>
    </div>
</div> --}}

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
                            <input type="number" class="form-control" id="transfer_qty" name="transfer_qty"
                                min="1" max="{{ $canTransfer ? 'available_qty' : 0 }}"
                                value="{{ old('transfer_qty') }}" required>
                            <small class="form-text text-muted">Jumlah maksimum yang dapat ditransfer akan ditampilkan
                                berdasarkan item yang dipilih</small>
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
                                        @foreach ($workOrder->workOrderDetails as $detail)
                                            @php
                                                $availableQty =
                                                    $detail->{'actual_qty_' . $workOrder->status} -
                                                    ($detail->transferred_qty ?? 0);
                                            @endphp
                                            @if ($availableQty > 0)
                                                <tr>
                                                    <td class="text-center">
                                                        <div class="form-check">
                                                            <input class="form-check-input transfer-item-check"
                                                                type="checkbox"
                                                                name="transfer_items[{{ $detail->id }}][selected]"
                                                                id="transfer_item_{{ $detail->id }}"
                                                                data-available="{{ $availableQty }}">
                                                        </div>
                                                    </td>
                                                    <td>{{ $detail->product_name }}</td>
                                                    <td>{{ $availableQty }}</td>
                                                    <td>
                                                        <input type="number"
                                                            class="form-control form-control-sm transfer-item-qty"
                                                            name="transfer_items[{{ $detail->id }}][qty]"
                                                            min="1" max="{{ $availableQty }}" value="0"
                                                            disabled>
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
            if (!datetime) return {
                date: '',
                time: ''
            };

            // Parse the datetime string
            const dt = new Date(datetime);
            if (isNaN(dt.getTime())) return {
                date: '',
                time: ''
            };

            // Format date as YYYY-MM-DD
            const date = dt.getFullYear() + '-' +
                String(dt.getMonth() + 1).padStart(2, '0') + '-' +
                String(dt.getDate()).padStart(2, '0');

            // Format time as HH:MM
            const time = String(dt.getHours()).padStart(2, '0') + ':' +
                String(dt.getMinutes()).padStart(2, '0');

            return {
                date,
                time
            };
        }

        let autocompleteTimeout;
        let currentActiveIndex = -1;
        let currentDropdown = null;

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
            $('#process_start_date, #process_start_time_input, #process_end_date, #process_end_time_input').on(
                'change',
                function() {
                    updateHiddenDatetimeFields();
                });

            // Run once on page load to initialize hidden fields
            updateHiddenDatetimeFields();

            // TAMBAHAN BARU: Selalu tampilkan modal PIC selection untuk proses lanjutan
            function initializePicSelection() {
                // Cek apakah ini adalah proses lanjutan (sudah ada data sebelumnya)
                const isExistingProcess = {{ ($workOrder->actual_qty_knitting ?? 0) > 0 ? 'true' : 'false' }};

                // Ambil data PIC yang tersimpan sebelumnya (jika ada)
                let selectedPic = localStorage.getItem('selected_pic_{{ $workOrder->id }}');
                let isReplacementPic = localStorage.getItem('is_replacement_pic_{{ $workOrder->id }}');
                let replacementPicName = localStorage.getItem('replacement_pic_name_{{ $workOrder->id }}');

                if (isExistingProcess && selectedPic) {
                    // Jika proses lanjutan dan ada PIC tersimpan, tampilkan info dan berikan opsi untuk ganti
                    showExistingPicInfo(selectedPic, isReplacementPic, replacementPicName);
                } else {
                    // Jika proses baru atau tidak ada PIC tersimpan, langsung tampilkan modal
                    $('#picSelectionModal').modal('show');
                }
            }

            // TAMBAHAN BARU: Function untuk menampilkan info PIC existing
            function showExistingPicInfo(selectedPic, isReplacementPic, replacementPicName) {
                // Set PIC display
                if (isReplacementPic === '1' && replacementPicName) {
                    $('#selected-pic-display').text(replacementPicName + ' (Pengganti) - Lanjutan');
                } else {
                    $('#selected-pic-display').text(selectedPic + ' - Lanjutan');
                }

                // Set hidden inputs
                $('#selected-pic-input').val(selectedPic);
                $('#is-replacement-pic').val(isReplacementPic || '0');
                $('#replacement-pic-name').val(replacementPicName || '');

                // Show rows sesuai PIC sebelumnya
                showPicRows(selectedPic, isReplacementPic, replacementPicName);

                // PERBAIKAN: Pastikan semua form fields dapat diedit
                enableAllFormFields();

                // Show buttons
                $('button[type="submit"]').show();
                if ('{{ $canTransfer }}' === '1' && '{{ $nextStage }}') {
                    $('button[data-bs-toggle="modal"][data-bs-target="#transferModal"]').show();
                }

                // Show notification untuk user bahwa mereka bisa ganti PIC
                showContinuationNotice();

                // Calculate totals
                calculateTotals();
            }

            // 2. TAMBAHKAN function baru untuk memastikan semua field dapat diedit
            function enableAllFormFields() {
                // Remove readonly dan disabled attributes dari semua input dalam form
                $('.pic-specific-row input').prop('readonly', false).prop('disabled', false);
                $('.machine-qty, .bs-a-qty, .bs-b-qty, .bs-c-qty, .majun-gram').prop('readonly', false).prop(
                    'disabled', false);

                // Pastikan input yang visible dapat diedit
                $('.pic-specific-row.show input').prop('readonly', false).prop('disabled', false);

                // Enable event handlers untuk calculation
                $('.machine-qty, .bs-a-qty, .bs-b-qty, .bs-c-qty, .majun-gram').off('input.calculation').on(
                    'input.calculation',
                    function() {
                        calculateTotals();
                    });
            }

            // TAMBAHAN BARU: Function untuk menampilkan notice continuation
            // 4. MODIFIKASI showContinuationNotice untuk memberi informasi yang benar
            function showContinuationNotice() {
                // Tambahkan alert info di atas form
                const alertHtml = `
                <div id="continuation-alert" class="alert alert-info alert-dismissible fade show mb-3" role="alert">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Melanjutkan proses:</strong> Data inputan sebelumnya sudah dimuat. 
                    Anda dapat mengedit semua field, menambah jumlah, atau mengubah nilai yang sudah ada.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;

                // Insert alert sebelum form
                if ($('#continuation-alert').length === 0) {
                    $('#processForm').before(alertHtml);
                }
            }

            function showPicRows(selectedPic, isReplacementPic, replacementPicName) {
                if (isReplacementPic === '1' && replacementPicName) {
                    // Show all rows for replacement PIC
                    $('.pic-specific-row').addClass('show');

                    // Update display names
                    $('.pic-specific-row').each(function() {
                        const originalName = $(this).find('td:first-child').text().trim();
                        $(this).attr('data-original-pic', originalName);
                        $(this).find('td:first-child').text(replacementPicName + ' (Pengganti)');
                    });
                } else {
                    // Show only rows for the selected PIC
                    $('.pic-specific-row').removeClass('show');

                    // Restore original PIC names if needed
                    $('.pic-specific-row').each(function() {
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
                
                // PERBAIKAN 5: Reset values untuk input yang tidak visible
                $('.pic-specific-row:not(.show) input[type="number"]').val('0');
                $('.pic-specific-row:not(.show) input[type="text"]:not([name*="ukuran"]):not([name*="plan_id"])').val('');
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

            // MODIFIKASI: Update PIC confirmation handler
            $('#confirmPicSelection').click(function() {
                let selectedPic = $('.pic-option.selected').data('pic');
                let isReplacementPic = '0';
                let replacementPicName = '';

                if (selectedPic === 'other') {
                    isReplacementPic = '1';
                    replacementPicName = $('#replacementPicName').val();

                    if (!replacementPicName) {
                        alert('Harap masukkan nama PIC pengganti');
                        return;
                    }
                }

                // Update display
                if (isReplacementPic === '1') {
                    $('#selected-pic-display').text(replacementPicName + ' (Pengganti)');
                } else {
                    $('#selected-pic-display').text(selectedPic);
                }

                // Set hidden inputs
                $('#selected-pic-input').val(selectedPic);
                $('#is-replacement-pic').val(isReplacementPic);
                $('#replacement-pic-name').val(replacementPicName);

                // TAMBAHAN BARU: Tambahkan row baru berdasarkan PIC yang dipilih
                addNewRowsForPIC(selectedPic, isReplacementPic, replacementPicName);

                // Clear form untuk entry baru
                clearFormForNewEntry();
                
                // Pastikan semua field dapat diedit setelah memilih PIC
                enableAllFormFields();

                // AUTO-SET START TIME to current time when PIC is selected
                if (!$('#process_start_time_input').val()) {
                    const now = new Date();
                    const dateStr = now.getFullYear() + '-' +
                        String(now.getMonth() + 1).padStart(2, '0') + '-' +
                        String(now.getDate()).padStart(2, '0');
                    const timeStr = String(now.getHours()).padStart(2, '0') + ':' +
                        String(now.getMinutes()).padStart(2, '0');

                    $('#process_start_date').val(dateStr);
                    $('#process_start_time_input').val(timeStr);
                    updateHiddenDatetimeFields();
                }

                // Save selection to localStorage
                localStorage.setItem('selected_pic_{{ $workOrder->id }}', selectedPic);
                localStorage.setItem('is_replacement_pic_{{ $workOrder->id }}', isReplacementPic);
                localStorage.setItem('replacement_pic_name_{{ $workOrder->id }}', replacementPicName);

                // Close modal
                $('#picSelectionModal').modal('hide');

                // Show buttons
                $('button[type="submit"]').show();
                if ('{{ $canTransfer }}' === '1' && '{{ $nextStage }}') {
                    $('button[data-bs-toggle="modal"][data-bs-target="#transferModal"]').show();
                }

                // Remove continuation alert if exists
                $('#continuation-alert').remove();

                // Calculate totals
                calculateTotals();
            });

            function addNewRowsForPIC(selectedPic, isReplacementPic, replacementPicName) {
                const tbody = $('#table_detail tbody');
                const existingRows = tbody.find('.pic-specific-row');
                
                // Sembunyikan semua row yang ada
                existingRows.hide().removeClass('show');
                
                if (isReplacementPic === '1') {
                    // Untuk PIC pengganti, tampilkan semua existing rows dan update nama
                    existingRows.each(function(index) {
                        const row = $(this);
                        row.show().addClass('show');
                        
                        // Update nama PIC
                        row.find('td:first-child').text(replacementPicName + ' (Pengganti)');
                        
                        // Update input names untuk memastikan unique
                        updateRowInputNames(row, index);
                    });
                } else {
                    // Untuk PIC spesifik, filter dan tampilkan row yang sesuai
                    let matchingRowsFound = false;
                    
                    existingRows.each(function() {
                        const row = $(this);
                        const originalPicName = row.find('input[name*="[pic]"]').val() || 
                                            row.find('td:first-child').text().trim();
                        
                        if (originalPicName === selectedPic) {
                            row.show().addClass('show');
                            matchingRowsFound = true;
                        }
                    });
                    
                    // Jika tidak ada row yang matching, buat row baru
                    if (!matchingRowsFound) {
                        addNewRowForSelectedPIC(selectedPic);
                    }
                }
                
                // Tambah row baru kosong untuk input tambahan jika diperlukan
                addAdditionalInputRow(isReplacementPic === '1' ? replacementPicName : selectedPic, isReplacementPic);
            }

            // FUNCTION BARU: Menambahkan row baru untuk PIC yang dipilih
            function addNewRowForSelectedPIC(selectedPic) {
                const tbody = $('#table_detail tbody');
                const totalRow = tbody.find('.table-info'); // Row total
                const existingRows = tbody.find('.pic-specific-row');
                const newIndex = existingRows.length;
                
                // Ambil data template dari server (ukuran produk, dll)
                const productSize = '{{ $ukuran ?? "N/A" }}'; // Sesuaikan dengan data dari controller
                const planId = '{{ $workOrder->id }}'; // Atau sesuai kebutuhan
                
                // Buat row baru
                const newRowHtml = `
                    <tr class="pic-specific-row pic-${md5(selectedPic)} show">
                        <td class="text-center align-middle">${selectedPic}</td>
                        <td class="text-center align-middle">-</td> <!-- Mesin akan diisi manual atau dari data -->
                        <td class="text-center align-middle">
                            ${productSize}
                            <input type="hidden" class="form-control form-control-sm"
                                name="machine_assignments[${newIndex}][ukuran]"
                                value="${productSize}" readonly disabled>
                            <input type="hidden" class="form-control form-control-sm"
                                name="machine_assignments[${newIndex}][plan_id]"
                                value="${planId}" readonly disabled>
                        </td>
                        <td class="text-center align-middle">
                            <div class="autocomplete-wrapper position-relative">
                                <input type="text"
                                    class="form-control warna-input warna-autocomplete"
                                    name="machine_assignments[${newIndex}][warna_input]"
                                    value=""
                                    placeholder="Masukkan warna"
                                    data-index="${newIndex}"
                                    autocomplete="off">
                                <div class="autocomplete-dropdown"
                                    id="autocomplete-dropdown-${newIndex}"
                                    style="display: none;"></div>
                            </div>
                        </td>
                        <td class="text-center align-middle">
                            <input type="hidden" name="machine_assignments[${newIndex}][machine_id]" value="new_${newIndex}">
                            <input type="hidden" name="machine_assignments[${newIndex}][pic]" value="${selectedPic}">
                            <input type="hidden" name="work_order_id" value="{{ $workOrder->id }}">
                            <input type="number" class="form-control machine-qty-dz"
                                name="machine_assignments[${newIndex}][actual_qty_knitting_dz]"
                                value="0" min="0" step="0.1" data-index="${newIndex}">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control machine-qty-pcs"
                                name="machine_assignments[${newIndex}][actual_qty_knitting_pcs]"
                                value="0" min="0" step="1" data-index="${newIndex}">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control bs-a-qty"
                                name="machine_assignments[${newIndex}][bs_a_qty]"
                                value="0" min="0" step="1">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control bs-c-qty"
                                name="machine_assignments[${newIndex}][bs_c_qty]"
                                value="0" min="0" step="1">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control majun-gram"
                                name="machine_assignments[${newIndex}][majun_gram]"
                                value="0" min="0" step="0.01">
                        </td>
                    </tr>
                `;
                
                // Insert sebelum total row
                if (totalRow.length > 0) {
                    totalRow.before(newRowHtml);
                } else {
                    tbody.append(newRowHtml);
                }
            }

            // FUNCTION BARU: Menambahkan row tambahan untuk input baru
            function addAdditionalInputRow(picName, isReplacement) {
                const tbody = $('#table_detail tbody');
                const existingRows = tbody.find('.pic-specific-row.show');
                const newIndex = tbody.find('.pic-specific-row').length;
                
                // Tentukan class dan nama untuk row baru
                const picClass = isReplacement ? 'pic-replacement' : `pic-${md5(picName)}`;
                const displayName = isReplacement ? picName + ' (Pengganti)' : picName;
                
                const additionalRowHtml = `
                    <tr class="pic-specific-row ${picClass} show additional-input-row">
                        <td class="text-center align-middle">${displayName}</td>
                        <td class="text-center align-middle">
                            <input type="text" class="form-control form-control-sm" 
                                placeholder="Nama mesin"
                                name="machine_assignments[${newIndex}][machine_name]">
                        </td>
                        <td class="text-center align-middle">
                            {{ $ukuran ?? "N/A" }}
                            <input type="hidden" name="machine_assignments[${newIndex}][ukuran]" 
                                value="{{ $ukuran ?? 'N/A' }}">
                            <input type="hidden" name="machine_assignments[${newIndex}][plan_id]" 
                                value="{{ $workOrder->id }}">
                        </td>
                        <td class="text-center align-middle">
                            <div class="autocomplete-wrapper position-relative">
                                <input type="text"
                                    class="form-control warna-input warna-autocomplete"
                                    name="machine_assignments[${newIndex}][warna_input]"
                                    placeholder="Masukkan warna"
                                    data-index="${newIndex}"
                                    autocomplete="off">
                                <div class="autocomplete-dropdown"
                                    id="autocomplete-dropdown-${newIndex}"
                                    style="display: none;"></div>
                            </div>
                        </td>
                        <td class="text-center align-middle">
                            <input type="hidden" name="machine_assignments[${newIndex}][machine_id]" value="new_${newIndex}">
                            <input type="hidden" name="machine_assignments[${newIndex}][pic]" value="${picName}">
                            <input type="number" class="form-control machine-qty-dz"
                                name="machine_assignments[${newIndex}][actual_qty_knitting_dz]"
                                value="0" min="0" step="0.1" data-index="${newIndex}">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control machine-qty-pcs"
                                name="machine_assignments[${newIndex}][actual_qty_knitting_pcs]"
                                value="0" min="0" step="1" data-index="${newIndex}">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control bs-a-qty"
                                name="machine_assignments[${newIndex}][bs_a_qty]"
                                value="0" min="0" step="1">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control bs-c-qty"
                                name="machine_assignments[${newIndex}][bs_c_qty]"
                                value="0" min="0" step="1">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control majun-gram"
                                name="machine_assignments[${newIndex}][majun_gram]"
                                value="0" min="0" step="0.01">
                        </td>
                    </tr>
                `;
                
                const totalRow = tbody.find('.table-info');
                if (totalRow.length > 0) {
                    totalRow.before(additionalRowHtml);
                } else {
                    tbody.append(additionalRowHtml);
                }
            }

            // FUNCTION HELPER: Update nama input untuk memastikan unique
            function updateRowInputNames(row, index) {
                row.find('input[name*="machine_assignments"]').each(function() {
                    const input = $(this);
                    let currentName = input.attr('name');
                    
                    // Replace index dalam nama input
                    if (currentName) {
                        const newName = currentName.replace(/\[\d+\]/, `[${index}]`);
                        input.attr('name', newName);
                    }
                });
                
                // Update data-index untuk calculation
                row.find('input[data-index]').attr('data-index', index);
            }

            // MD5 helper function (simplified version)
            function md5(string) {
                let hash = 0;
                for (let i = 0; i < string.length; i++) {
                    const char = string.charCodeAt(i);
                    hash = ((hash << 5) - hash) + char;
                    hash = hash & hash;
                }
                return Math.abs(hash).toString();
            }

            $(document).on('input', '.machine-qty-dz, .machine-qty-pcs, .bs-a-qty, .bs-c-qty, .majun-gram', function() {
                // Mark bahwa user sedang mengisi data
                $(this).addClass('user-modified');
                calculateTotals();
            });

            // AUTO-SET END TIME when form is submitted
           // Modifikasi form submission untuk hanya mengirim data PIC aktif
            $('#processForm').on('submit', function(e) {
                // PERBAIKAN 1: Clear semua input yang tidak visible dan tidak ada datanya
                $('.pic-specific-row:not(.show) input').each(function() {
                    $(this).prop('disabled', true).val('');
                });
                
                // PERBAIKAN 2: Clear input yang visible tapi tidak ada nilainya
                $('.pic-specific-row.show input').each(function() {
                    const inputType = $(this).attr('type');
                    const inputValue = $(this).val();
                    
                    if (inputType === 'number' && (!inputValue || parseFloat(inputValue) === 0)) {
                        $(this).prop('disabled', true);
                    } else if (inputType === 'text' && !inputValue.trim()) {
                        // Untuk text input seperti warna, jika kosong disable
                        // Kecuali untuk field yang memang boleh kosong seperti ukuran dan plan_id
                        const fieldName = $(this).attr('name');
                        if (!fieldName.includes('ukuran') && !fieldName.includes('plan_id')) {
                            $(this).prop('disabled', true);
                        }
                    }
                });
                
                // PERBAIKAN 3: Validasi sebelum submit - pastikan ada data yang akan dikirim
                let hasValidData = false;
                $('.pic-specific-row.show input[type="number"]:not(:disabled)').each(function() {
                    const value = parseFloat($(this).val()) || 0;
                    if (value > 0) {
                        hasValidData = true;
                        return false; // break dari loop
                    }
                });
                
                if (!hasValidData) {
                    e.preventDefault();
                    alert('Harap isi minimal satu field jumlah diproses sebelum menyimpan.');
                    
                    // Re-enable semua input untuk editing
                    $('.pic-specific-row input').prop('disabled', false);
                    return false;
                }
                
                // Set end time ke current time
                const now = new Date();
                const dateStr = now.getFullYear() + '-' + 
                    String(now.getMonth() + 1).padStart(2, '0') + '-' + 
                    String(now.getDate()).padStart(2, '0');
                const timeStr = String(now.getHours()).padStart(2, '0') + ':' + 
                    String(now.getMinutes()).padStart(2, '0');

                $('#process_end_date').val(dateStr);
                $('#process_end_time_input').val(timeStr);
                updateHiddenDatetimeFields();
                
                // Form akan submit dengan hanya data yang enabled
            });

            // MODIFIKASI: Update change PIC button handler
            $('#changePicBtn').click(function() {
                // Reset modal state
                $('.pic-option').removeClass('selected');
                $('.pic-option .fas.fa-check').hide();
                $('#confirmPicSelection').prop('disabled', true);
                $('#replacementPicForm').hide();
                $('#replacementPicName').val('');

                // Show modal
                $('#picSelectionModal').modal('show');
            });

            // TAMBAHAN BARU: Pre-select PIC in modal if continuing process
            $('#picSelectionModal').on('show.bs.modal', function() {
                const currentSelectedPic = $('#selected-pic-input').val();
                const isCurrentReplacement = $('#is-replacement-pic').val() === '1';

                if (currentSelectedPic && !isCurrentReplacement) {
                    // Pre-select the current PIC in the modal
                    $(`.pic-option[data-pic="${currentSelectedPic}"]`).addClass('selected');
                    $(`.pic-option[data-pic="${currentSelectedPic}"] .fas.fa-check`).show();
                    $('#confirmPicSelection').prop('disabled', false);
                } else if (isCurrentReplacement) {
                    // Pre-select "other" option for replacement PIC
                    $('.pic-option[data-pic="other"]').addClass('selected');
                    $('.pic-option[data-pic="other"] .fas.fa-check').show();
                    $('#replacementPicForm').show();
                    $('#replacementPicName').val($('#replacement-pic-name').val());
                    $('#confirmPicSelection').prop('disabled', false);
                }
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
                let totalProcessedDz = 0;
                let totalProcessedPcs = 0;
                let totalBsA = 0;
                let totalBsB = 0;
                let totalBsC = 0;
                let totalMajun = 0;

                // Only count visible rows (selected PIC) dengan data yang valid
                $('.pic-specific-row.show').each(function() {
                    // PERBAIKAN: Hanya hitung jika input tidak disabled dan ada nilainya
                    const qtyInput = $(this).find('.machine-qty');
                    const qtyDzInput = $(this).find('.machine-qty-dz');
                    const qtyPcsInput = $(this).find('.machine-qty-pcs');
                    const bsAInput = $(this).find('.bs-a-qty');
                    const bsBInput = $(this).find('.bs-b-qty');
                    const bsCInput = $(this).find('.bs-c-qty');
                    const majunInput = $(this).find('.majun-gram');
                    
                    let processedQty = (!qtyInput.prop('disabled') && qtyInput.val()) ? parseFloat(qtyInput.val()) || 0 : 0;
                    let processedQtyDz = (!qtyDzInput.prop('disabled') && qtyDzInput.val()) ? parseFloat(qtyDzInput.val()) || 0 : 0;
                    let processedQtyPcs = (!qtyPcsInput.prop('disabled') && qtyPcsInput.val()) ? parseInt(qtyPcsInput.val()) || 0 : 0;
                    let bsAQty = (!bsAInput.prop('disabled') && bsAInput.val()) ? parseInt(bsAInput.val()) || 0 : 0;
                    let bsBQty = (!bsBInput.prop('disabled') && bsBInput.val()) ? parseFloat(bsBInput.val()) || 0 : 0;
                    let bsCQty = (!bsCInput.prop('disabled') && bsCInput.val()) ? parseInt(bsCInput.val()) || 0 : 0;
                    let majunGram = (!majunInput.prop('disabled') && majunInput.val()) ? parseFloat(majunInput.val()) || 0 : 0;

                    totalProcessed += processedQty;
                    totalProcessedDz += processedQtyDz;
                    totalProcessedPcs += processedQtyPcs;
                    totalBsA += bsAQty;
                    totalBsB += bsBQty;
                    totalBsC += bsCQty;
                    totalMajun += majunGram;
                });

                // Update total fields
                $('#total_processed_qty').val(totalProcessed.toFixed(1));
                $('#total_processed_qty_dz').val(totalProcessedDz.toFixed(1));
                $('#total_processed_qty_pcs').val(Math.round(totalProcessedPcs));
                $('#total_bs_a_qty').val(Math.round(totalBsA));
                $('#total_bs_b_qty').val(totalBsB.toFixed(1));
                $('#total_bs_c_qty').val(Math.round(totalBsC));
                $('#total_majun_gram').val(totalMajun.toFixed(2));
            }

            function clearFormForNewEntry() {
                // Clear semua input yang bisa diedit
                $('.pic-specific-row input[type="number"]').val('0');
                $('.pic-specific-row input[type="text"]:not([name*="ukuran"]):not([name*="plan_id"])').val('');
                
                // Recalculate totals
                calculateTotals();
            }

            $(document).on('input', '.bs-a-qty, .bs-c-qty', function() {
                let value = $(this).val();
                // Hilangkan karakter non-digit
                value = value.replace(/[^\d]/g, '');
                $(this).val(value);
                calculateTotals();
            });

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
            // Update event handlers to include new fields
            $(document).on('input',
                '.machine-qty, .machine-qty-dz, .machine-qty-pcs, .bs-a-qty, .bs-b-qty, .bs-c-qty, .majun-gram, .warna-input',
                function() {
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

            // Initialize the PIC selection logic
            initializePicSelection();
            initializeAutocomplete();

            // Pastikan semua field dapat diedit saat halaman dimuat
            setTimeout(function() {
                enableAllFormFields();
            }, 100);

            // Event handler untuk memastikan field tetap dapat diedit
            $(document).on('focus', '.machine-qty, .bs-a-qty, .bs-b-qty, .bs-c-qty, .majun-gram', function() {
                $(this).prop('readonly', false).prop('disabled', false);
            });
        });

        function initializeAutocomplete() {
            // Event handler for warna autocomplete inputs
            $(document).on('input', '.warna-autocomplete', function() {
                const input = $(this);
                const query = input.val().trim();
                const index = input.data('index');
                const dropdown = $('#autocomplete-dropdown-' + index);

                // Clear previous timeout
                if (autocompleteTimeout) {
                    clearTimeout(autocompleteTimeout);
                }

                if (query.length < 2) {
                    dropdown.hide().empty();
                    return;
                }

                // Debounce the search
                autocompleteTimeout = setTimeout(() => {
                    searchWarna(query, dropdown, input);
                }, 300);
            });

            // Handle keyboard navigation
            $(document).on('keydown', '.warna-autocomplete', function(e) {
                const dropdown = $(this).siblings('.autocomplete-dropdown');
                const items = dropdown.find('.autocomplete-item');

                if (!dropdown.is(':visible') || items.length === 0) {
                    return;
                }

                switch (e.keyCode) {
                    case 38: // Up arrow
                        e.preventDefault();
                        currentActiveIndex = currentActiveIndex <= 0 ? items.length - 1 : currentActiveIndex - 1;
                        updateActiveItem(items);
                        break;

                    case 40: // Down arrow
                        e.preventDefault();
                        currentActiveIndex = currentActiveIndex >= items.length - 1 ? 0 : currentActiveIndex + 1;
                        updateActiveItem(items);
                        break;

                    case 13: // Enter
                        e.preventDefault();
                        if (currentActiveIndex >= 0) {
                            items.eq(currentActiveIndex).click();
                        }
                        break;

                    case 27: // Escape
                        dropdown.hide();
                        currentActiveIndex = -1;
                        break;
                }
            });

            // Handle item selection
            $(document).on('click', '.autocomplete-item', function() {
                const item = $(this);
                const dropdown = item.closest('.autocomplete-dropdown');
                const input = dropdown.siblings('.warna-autocomplete');

                input.val(item.text().trim());
                dropdown.hide();
                currentActiveIndex = -1;

                // Trigger change event for any additional processing
                input.trigger('change');
            });

            // Hide dropdown when clicking outside
            $(document).on('click', function(e) {
                if (!$(e.target).hasClass('warna-autocomplete') &&
                    !$(e.target).closest('.autocomplete-dropdown').length) {
                    $('.autocomplete-dropdown').hide();
                    currentActiveIndex = -1;
                }
            });

            // Hide dropdown when input loses focus (with delay to allow clicks)
            $(document).on('blur', '.warna-autocomplete', function() {
                const dropdown = $(this).siblings('.autocomplete-dropdown');
                setTimeout(() => {
                    dropdown.hide();
                    currentActiveIndex = -1;
                }, 200);
            });

            // Show dropdown when input gains focus (if has value)
            $(document).on('focus', '.warna-autocomplete', function() {
                const input = $(this);
                const query = input.val().trim();

                if (query.length >= 2) {
                    const index = input.data('index');
                    const dropdown = $('#autocomplete-dropdown-' + index);
                    searchWarna(query, dropdown, input);
                }
            });
        }

        function searchWarna(query, dropdown, input) {
            // Show loading indicator
            dropdown.html('<div class="autocomplete-no-results">Mencari...</div>').show();

            // Make AJAX request
            $.ajax({
                url: '{{ route('api.warna.autocomplete') }}', // Sesuaikan dengan route name
                method: 'GET',
                data: {
                    query: query
                },
                success: function(data) {
                    console.log(data);

                    displayAutocompleteResults(data, dropdown, query);
                },
                error: function(xhr, status, error) {
                    console.error('Autocomplete error:', error);
                    dropdown.html('<div class="autocomplete-no-results">Error loading data</div>');
                }
            });
        }

        function displayAutocompleteResults(data, dropdown, query) {
            if (!data || data.length === 0) {
                dropdown.html('<div class="autocomplete-no-results">Tidak ada hasil ditemukan</div>');
                return;
            }

            let html = '';
            data.forEach(function(item, index) {
                // Highlight matching text
                const highlightedText = highlightMatch(item, query);
                html += `<div class="autocomplete-item" data-value="${item}">${highlightedText}</div>`;
            });

            dropdown.html(html);
            currentActiveIndex = -1; // Reset active index
        }

        function highlightMatch(text, query) {
            const regex = new RegExp(`(${escapeRegExp(query)})`, 'gi');
            return text.replace(regex, '<strong>$1</strong>');
        }

        function escapeRegExp(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function updateActiveItem(items) {
            items.removeClass('active');
            if (currentActiveIndex >= 0 && currentActiveIndex < items.length) {
                items.eq(currentActiveIndex).addClass('active');

                // Scroll to active item if needed
                const activeItem = items.eq(currentActiveIndex);
                const dropdown = activeItem.closest('.autocomplete-dropdown');
                const itemTop = activeItem.position().top;
                const itemHeight = activeItem.outerHeight();
                const dropdownHeight = dropdown.height();
                const scrollTop = dropdown.scrollTop();

                if (itemTop < 0) {
                    dropdown.scrollTop(scrollTop + itemTop);
                } else if (itemTop + itemHeight > dropdownHeight) {
                    dropdown.scrollTop(scrollTop + itemTop + itemHeight - dropdownHeight);
                }
            }
        }

        // Alternative: Client-side filtering jika data tidak terlalu banyak
        function initializeClientSideAutocomplete(warnaData) {
            $(document).on('input', '.warna-autocomplete', function() {
                const input = $(this);
                const query = input.val().trim().toLowerCase();
                const index = input.data('index');
                const dropdown = $('#autocomplete-dropdown-' + index);

                if (query.length < 2) {
                    dropdown.hide().empty();
                    return;
                }

                // Filter data locally
                const filtered = warnaData.filter(item =>
                    item.toLowerCase().includes(query)
                ).slice(0, 10); // Limit to 10 results

                displayAutocompleteResults(filtered, dropdown, query);
                dropdown.show();
            });
        }
    </script>
@endpush
