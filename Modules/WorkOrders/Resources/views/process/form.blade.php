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

        /* Enhanced Autocomplete Styles */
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
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
            max-height: 250px;
            overflow-y: auto;
            z-index: 9999;
            margin-top: 2px;
            opacity: 0;
            transform: translateY(-10px);
            transition: all 0.2s ease-in-out;
        }

        .autocomplete-dropdown:not([style*="display: none"]) {
            opacity: 1;
            transform: translateY(0);
        }

        .autocomplete-item {
            padding: 10px 15px;
            cursor: pointer;
            border-bottom: 1px solid #f8f9fa;
            transition: all 0.15s ease-in-out;
            font-size: 0.875rem;
            line-height: 1.4;
            display: flex;
            align-items: center;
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

        .autocomplete-item mark {
            background-color: #fff3cd;
            color: #856404;
            padding: 1px 3px;
            border-radius: 2px;
            font-weight: 600;
        }

        .autocomplete-item.active mark {
            background-color: rgba(255, 255, 255, 0.3);
            color: white;
        }

        .autocomplete-no-results {
            padding: 10px 15px;
            color: #6c757d;
            font-style: italic;
            font-size: 0.875rem;
            text-align: center;
            background-color: #f8f9fa;
        }

        /* Loading state */
        .autocomplete-loading {
            padding: 10px 15px;
            color: #6c757d;
            font-size: 0.875rem;
            text-align: center;
            background-color: #f8f9fa;
            position: relative;
        }

        .autocomplete-loading::after {
            content: '';
            width: 16px;
            height: 16px;
            border: 2px solid #6c757d;
            border-top: 2px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            display: inline-block;
            margin-left: 8px;
            vertical-align: middle;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Input focus state when dropdown is open */
        .warna-autocomplete:focus+.autocomplete-dropdown,
        .warna-autocomplete.dropdown-open {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .autocomplete-dropdown {
                max-height: 200px;
                font-size: 0.8rem;
            }

            .autocomplete-item {
                padding: 8px 12px;
            }
        }

        /* Scrollbar styling for dropdown */
        .autocomplete-dropdown::-webkit-scrollbar {
            width: 6px;
        }

        .autocomplete-dropdown::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .autocomplete-dropdown::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .autocomplete-dropdown::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        /* Override z-index untuk table responsive */
        .table-responsive {
            position: static;
        }

        /* Ensure dropdown appears above other elements */
        .autocomplete-dropdown {
            z-index: 9999 !important;
        }

        /* Error state */
        .autocomplete-error {
            padding: 10px 15px;
            color: #dc3545;
            font-size: 0.875rem;
            text-align: center;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        /* Success/info indicators */
        .autocomplete-item::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #28a745;
            margin-right: 8px;
            flex-shrink: 0;
        }

        /* Highlight untuk input yang sedang digunakan autocomplete */
        .warna-autocomplete.loading {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-search' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px;
            padding-right: 35px;
        }

        /* Animation untuk smooth appearance */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .autocomplete-dropdown {
            animation: fadeInUp 0.2s ease-out;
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
                            <div class="card mb-4 shadow-lg">
                                <div class="card-header bg-secondary text-white">
                                    <h5 class="mb-0">
                                        <i class="fas fa-history me-2 mt-8"></i>
                                        Histori Inputan Per Tanggal - SPK
                                        {{ isset($workOrder->productionPlan->code) ? substr($workOrder->productionPlan->code, 0, -2) : 'N/A' }}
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
                                                                <td class="text-center align-middle">
                                                                    {{ $assignment->pic ?? 'N/A' }}</td>
                                                                <td class="text-center align-middle">
                                                                    <small class="text-muted">
                                                                        {{-- {{ $assignment->input_date ? \Carbon\Carbon::parse($assignment->input_date) : 'N/A' }} --}}
                                                                        {{ $assignment->input_date }}
                                                                    </small>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    {{ $assignment->mesin->name ?? 'N/A' }}</td>
                                                                <td class="text-center align-middle">
                                                                    <input type="text"
                                                                        class="form-control form-control-sm"
                                                                        value="{{ $assignment->ukuran ?? 'N/A' }}" readonly
                                                                        disabled>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="text"
                                                                        class="form-control form-control-sm"
                                                                        value="{{ $assignment->warna_input ?? '' }}"
                                                                        readonly disabled>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="number"
                                                                        class="form-control form-control-sm"
                                                                        value="{{ $assignment->actual_qty_knitting_dz ?? 0 }}"
                                                                        readonly disabled>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="number"
                                                                        class="form-control form-control-sm"
                                                                        value="{{ $assignment->actual_qty_knitting_pcs ?? 0 }}"
                                                                        readonly disabled>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="number"
                                                                        class="form-control form-control-sm"
                                                                        value="{{ $assignment->bs_a_qty_knitting ?? 0 }}"
                                                                        readonly disabled>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="number"
                                                                        class="form-control form-control-sm"
                                                                        value="{{ $assignment->bs_c_qty_knitting ?? 0 }}"
                                                                        readonly disabled>
                                                                </td>
                                                                <td class="text-center align-middle">
                                                                    <input type="number"
                                                                        class="form-control form-control-sm"
                                                                        value="{{ $assignment->majun_gram_knitting ?? 0 }}"
                                                                        step="0.01" readonly disabled>
                                                                </td>

                                                            </tr>
                                                        @endforeach

                                                        {{-- Total per tanggal --}}
                                                        <tr class="table-warning">
                                                            <td class="text-center align-middle" colspan="5">
                                                                <strong>Total Tanggal
                                                                    {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</strong>
                                                            </td>
                                                            <td>
                                                                <input type="number"
                                                                    class="form-control form-control-sm fw-bold"
                                                                    value="{{ $totalsByDate[$date]['dz'] ?? 0 }}" readonly
                                                                    disabled>
                                                            </td>
                                                            <td>
                                                                <input type="number"
                                                                    class="form-control form-control-sm fw-bold"
                                                                    value="{{ $totalsByDate[$date]['pcs'] ?? 0 }}"
                                                                    readonly disabled>
                                                            </td>
                                                            <td>
                                                                <input type="number"
                                                                    class="form-control form-control-sm fw-bold"
                                                                    value="{{ $totalsByDate[$date]['bs_a'] ?? 0 }}"
                                                                    readonly disabled>
                                                            </td>
                                                            <td>
                                                                <input type="number"
                                                                    class="form-control form-control-sm fw-bold"
                                                                    value="{{ $totalsByDate[$date]['bs_c'] ?? 0 }}"
                                                                    readonly disabled>
                                                            </td>
                                                            <td>
                                                                <input type="number"
                                                                    class="form-control form-control-sm fw-bold"
                                                                    value="{{ number_format($totalsByDate[$date]['majun'] ?? 0, 2) }}"
                                                                    readonly disabled>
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
                                                        <th class="text-center align-middle" colspan="4">GRAND TOTAL
                                                        </th>
                                                        <th class="text-center align-middle">Total Gabungan</th>
                                                        {{-- <th class="text-center align-middle">Total Dz</th>
                                                        <th class="text-center align-middle">Total Pcs</th> --}}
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
                                                        <td><input type="number" class="form-control form-control-sm fw-bold text-success" value="{{ number_format($grandTotal['total_gabungan'], 2) }}" readonly disabled></td>
                                                        {{-- <td>
                                                            <input type="number"
                                                                class="form-control form-control-sm fw-bold text-success"
                                                                value="{{ $grandTotal['dz'] }}" readonly disabled>
                                                        </td>
                                                        <td>
                                                            <input type="number"
                                                                class="form-control form-control-sm fw-bold text-success"
                                                                value="{{ $grandTotal['pcs'] }}" readonly disabled>
                                                        </td> --}}
                                                        <td>
                                                            <input type="number"
                                                                class="form-control form-control-sm fw-bold text-success"
                                                                value="{{ $grandTotal['bs_a'] }}" readonly disabled>
                                                        </td>
                                                        <td>
                                                            <input type="number"
                                                                class="form-control form-control-sm fw-bold text-success"
                                                                value="{{ $grandTotal['bs_c'] }}" readonly disabled>
                                                        </td>
                                                        <td>
                                                            <input type="number"
                                                                class="form-control form-control-sm fw-bold text-success"
                                                                value="{{ number_format($grandTotal['majun'], 2) }}"
                                                                readonly disabled>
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

                            <!-- Modifikasi tabel di view form.blade.php -->
                            <div class="card mb-4 shadow-lg">
                                <div class="card-header">
                                    <h5 class="mb-0 mt-8">Input Per PIC Mesin</h5>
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
                                                    <th class="text-center align-middle" style="width: 10%;">Nama PIC</th>
                                                    <th class="text-center align-middle">Mesin</th>
                                                    <th class="text-center align-middle">Ukuran</th>
                                                    <th class="text-center align-middle">Warna</th>
                                                    <th class="text-center align-middle">Jumlah Diproses (Dz)</th>
                                                    <th class="text-center align-middle">Jumlah Diproses (Pcs)</th>
                                                    <th class="text-center align-middle">BS A (Pcs)</th>
                                                    <th class="text-center align-middle">BS C (Pcs)</th>
                                                    <th class="text-center align-middle">Majun (Kg)</th>
                                                    <th class="text-center align-middle">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Row akan ditambahkan secara dinamis via JavaScript -->
                                                <!-- Tidak menggunakan foreach loop -->

                                                <!-- Total row (initially hidden) -->
                                                <tr class="table-info" style="display: none;">
                                                    <td class="text-center align-middle" colspan="4">
                                                        <strong>Total</strong>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control"
                                                            id="total_processed_qty_dz" name="processed_qty_dz"
                                                            value="0" step="0.1" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control"
                                                            id="total_processed_qty_pcs" name="processed_qty_pcs"
                                                            value="0" step="1" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control" id="total_bs_a_qty"
                                                            name="bs_a_qty" value="0" step="1" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control" id="total_bs_c_qty"
                                                            name="bs_c_qty" value="0" step="1" readonly>
                                                    </td>
                                                    <td>
                                                        <input type="number" class="form-control" id="total_majun_gram"
                                                            name="majun_gram" value="0" step="0.01" readonly>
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
                            </div>

                            <div class="card mb-4 shadow-lg">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="process_start_date" class="form-label">Waktu Mulai
                                                        Proses</label>
                                                    <div class="input-group">
                                                        <input type="date"
                                                            class="form-control @error('process_start_time') is-invalid @enderror"
                                                            id="process_start_date" name="process_start_date"
                                                            value="{{ old('process_start_date', date('Y-m-d')) }}">
                                                        <input type="time"
                                                            class="form-control @error('process_start_time') is-invalid @enderror"
                                                            id="process_start_time_input" name="process_start_time_input"
                                                            value="{{ old('process_start_time_input', date('H:i')) }}">
                                                        <input type="hidden" id="process_start_time"
                                                            name="process_start_time"
                                                            value="{{ old('process_start_time', date('Y-m-d H:i:s')) }}">
                                                    </div>
                                                    @error('process_start_time')
                                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="process_end_date" class="form-label">Waktu Selesai
                                                        Proses</label>
                                                    <div class="input-group">
                                                        <input type="date"
                                                            class="form-control @error('process_end_time') is-invalid @enderror"
                                                            id="process_end_date" name="process_end_date"
                                                            value="{{ old('process_end_date', date('Y-m-d')) }}">
                                                        <input type="time"
                                                            class="form-control @error('process_end_time') is-invalid @enderror"
                                                            id="process_end_time_input" name="process_end_time_input"
                                                            value="{{ old('process_end_time_input', date('H:i')) }}">
                                                        <input type="hidden" id="process_end_time"
                                                            name="process_end_time"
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
                                                    <select class="form-control @error('shift') is-invalid @enderror"
                                                        id="shift" name="shift">
                                                        <option value="">Pilih Shift</option>
                                                        <option value="1"
                                                            {{ old('shift') == '1' ? 'selected' : '' }}>Shift 1
                                                        </option>
                                                        <option value="2"
                                                            {{ old('shift') == '2' ? 'selected' : '' }}>Shift 2
                                                        </option>
                                                        <option value="3"
                                                            {{ old('shift') == '3' ? 'selected' : '' }}>Shift 3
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
                                                        Proses Knitting adalah proses pertama dalam alur produksi. Pastikan
                                                        jumlah
                                                        yang
                                                        diinput adalah akurat.
                                                    </div>
                                                @elseif($process == 'qc')
                                                    <div class="alert alert-info mt-3">
                                                        <i class="fas fa-info-circle me-2"></i>
                                                        Lakukan pemeriksaan kualitas dengan teliti. Catat semua BS dan
                                                        defect yang
                                                        ditemukan.
                                                    </div>
                                                @elseif($process == 'sewing')
                                                    <div class="alert alert-info mt-3">
                                                        <i class="fas fa-info-circle me-2"></i>
                                                        Proses Sewing dilakukan setelah QC. Pastikan kualitas jahitan sesuai
                                                        standar.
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
                                                        Proses packing adalah tahap akhir. Pastikan semua produk dikemas
                                                        dengan baik
                                                        dan
                                                        rapi.
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <div class="mb-3">
                                                    <label for="operator" class="form-label">Operator</label>
                                                    <input type="text" class="form-control" id="operator"
                                                        name="operator"
                                                        value="{{ old('operator', auth()->user()->name) }}" readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col-md-6">
                                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                                    data-bs-target="#transferModal" style="display: none;">
                                                    <i class="fas fa-share-square me-1"></i> Transfer ke
                                                    {{ ucfirst($nextStage) }}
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
                                    </div>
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
        function searchWarna(query, dropdown, input) {
            // Add loading class to input
            input.addClass('loading');

            // Show loading indicator dengan animation
            dropdown.html('<div class="autocomplete-loading">Mencari warna...</div>').show();

            // Make AJAX request
            $.ajax({
                url: '{{ route('api.warna.autocomplete') }}',
                method: 'GET',
                data: {
                    query: query,
                    limit: 15 // Tambah limit untuk hasil lebih banyak
                },
                timeout: 10000,
                success: function(response) {
                    console.log('Autocomplete response:', response);

                    // Remove loading state
                    input.removeClass('loading');

                    if (response.success && response.data) {
                        displayAutocompleteResults(response.data, dropdown, query);
                    } else {
                        dropdown.html('<div class="autocomplete-no-results">Tidak ada hasil ditemukan</div>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Autocomplete error:', error);

                    // Remove loading state
                    input.removeClass('loading');

                    let errorMessage = 'Terjadi kesalahan';
                    let errorClass = 'autocomplete-error';

                    if (status === 'timeout') {
                        errorMessage = 'Request timeout - coba ketik ulang';
                    } else if (xhr.status === 404) {
                        errorMessage = 'Layanan tidak tersedia';
                    } else if (xhr.status === 500) {
                        errorMessage = 'Server bermasalah - coba lagi nanti';
                    } else if (status === 'error' && xhr.status === 0) {
                        errorMessage = 'Tidak ada koneksi internet';
                    }

                    dropdown.html(`<div class="${errorClass}">${errorMessage}</div>`);

                    // Auto-hide error setelah 5 detik
                    setTimeout(function() {
                        if (dropdown.is(':visible')) {
                            dropdown.fadeOut(300);
                        }
                    }, 5000);
                }
            });
        }

        // Function untuk display hasil autocomplete dengan highlighting
        function displayAutocompleteResults(data, dropdown, query) {
            let html = '';

            if (data && data.length > 0) {
                data.forEach(function(item, index) {
                    let displayText = item.display || item.name || item;
                    let value = item.name || item;
                    let source = item.source || '';

                    // Highlight matching text
                    if (typeof displayText === 'string') {
                        const regex = new RegExp(`(${escapeRegex(query)})`, 'gi');
                        displayText = displayText.replace(regex, '<mark>$1</mark>');
                    }

                    // Add source indicator
                    let sourceIndicator = '';
                    if (source === 'used') {
                        sourceIndicator = '<small class="text-muted ms-2">(pernah dipakai)</small>';
                    } else if (source === 'master') {
                        sourceIndicator = '<small class="text-success ms-2">(master data)</small>';
                    } else if (source === 'common') {
                        sourceIndicator = '<small class="text-info ms-2">(umum)</small>';
                    }

                    html += `<div class="autocomplete-item" data-value="${escapeHtml(value)}" data-index="${index}">
                    ${displayText}${sourceIndicator}
                </div>`;
                });

                // Tambahkan info footer jika ada banyak hasil
                if (data.length >= 15) {
                    html +=
                        '<div class="autocomplete-no-results" style="border-top: 1px solid #dee2e6; background: #e9ecef; font-weight: 500;">Ketik lebih spesifik untuk hasil lebih akurat</div>';
                }
            } else {
                html = '<div class="autocomplete-no-results">Tidak ada warna yang cocok dengan "<strong>' + escapeHtml(
                    query) + '</strong>"</div>';
            }

            dropdown.html(html).show();

            // Auto-focus first item
            dropdown.find('.autocomplete-item:first').addClass('active');

            // Auto-hide setelah 15 detik jika tidak ada interaksi
            setTimeout(function() {
                if (dropdown.is(':visible') && !dropdown.is(':hover') && !dropdown.closest('.autocomplete-wrapper')
                    .find('input').is(':focus')) {
                    dropdown.fadeOut(300);
                }
            }, 15000);
        }

        // Helper functions untuk security
        function escapeRegex(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\');
        }
        // Modifikasi JavaScript untuk PIC Selection dan Dynamic Row
        // Modifikasi JavaScript untuk menggunakan machine assignments yang sudah ada
        $(document).ready(function() {
            let machineAssignmentsData = {!! json_encode($machineAssignments) !!}; // Data dari controller

            // Format datetime functions (tetap sama)
            function formatDatetime(date, time) {
                if (!date || !time) return '';
                return `${date} ${time}:00`;
            }

            function updateHiddenDatetimeFields() {
                const startDate = $('#process_start_date').val();
                const startTime = $('#process_start_time_input').val();
                $('#process_start_time').val(formatDatetime(startDate, startTime));

                const endDate = $('#process_end_date').val();
                const endTime = $('#process_end_time_input').val();
                $('#process_end_time').val(formatDatetime(endDate, endTime));
            }

            // Initialize datetime fields
            $('#process_start_date, #process_start_time_input, #process_end_date, #process_end_time_input').on(
                'change',
                function() {
                    updateHiddenDatetimeFields();
                });
            updateHiddenDatetimeFields();

            // Selalu tampilkan modal PIC selection saat load
            $('#picSelectionModal').modal('show');

            // PIC Selection
            $('.pic-option').click(function() {
                $('.pic-option').removeClass('selected');
                $('.pic-option .fas.fa-check').hide();

                $(this).addClass('selected');
                $(this).find('.fas.fa-check').show();
                $('#confirmPicSelection').prop('disabled', false);

                if ($(this).data('pic') === 'other') {
                    $('#replacementPicForm').show();
                } else {
                    $('#replacementPicForm').hide();
                }
            });

            // Confirm PIC Selection - MODIFIKASI: Langsung load existing machine assignments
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
                    $('#selected-pic-display').text(replacementPicName + ' (Pengganti)');
                } else {
                    $('#selected-pic-display').text(selectedPic);
                }

                // Set hidden inputs
                $('#selected-pic-input').val(selectedPic);
                $('#is-replacement-pic').val(isReplacementPic);
                $('#replacement-pic-name').val(replacementPicName);

                // MODIFIKASI: Load existing machine assignments berdasarkan PIC yang dipilih
                loadExistingMachineAssignments(selectedPic, isReplacementPic, replacementPicName);

                // Auto-set start time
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

                // Close modal
                $('#picSelectionModal').modal('hide');

                // Show buttons
                $('button[type="submit"]').show();
                if ('{{ $canTransfer ?? false }}' === '1' && '{{ $nextStage ?? '' }}') {
                    $('button[data-bs-toggle="modal"][data-bs-target="#transferModal"]').show();
                }

                calculateTotals();
            });

            // MODIFIKASI: Function untuk load existing machine assignments
            function loadExistingMachineAssignments(selectedPic, isReplacementPic, replacementPicName) {
                // Clear existing rows
                $('#table_detail tbody tr:not(.table-info)').remove();

                // Filter machine assignments berdasarkan PIC yang dipilih
                let filteredAssignments = machineAssignmentsData.filter(function(assignment) {
                    return assignment.pic === selectedPic || (isReplacementPic === '1' && assignment.pic);
                });

                // Jika tidak ada assignment untuk PIC tersebut, ambil semua
                if (filteredAssignments.length === 0) {
                    filteredAssignments = machineAssignmentsData;
                }

                // Add rows untuk setiap machine assignment
                filteredAssignments.forEach(function(assignment, index) {
                    const picName = isReplacementPic === '1' ? replacementPicName : selectedPic;
                    const machineName = assignment.mesin ? assignment.mesin.name : 'N/A';
                    const ukuran = getProductSize(); // Function untuk mendapatkan ukuran produk

                    const rowHtml = `
                    <tr class="pic-specific-row show">
                        <td class="text-center align-middle">${picName}</td>
                        <td class="text-center align-middle">${machineName}</td>
                        <td class="text-center align-middle">
                            ${ukuran}
                            <input type="hidden" name="machine_assignments[${index}][ukuran]" value="${ukuran}">
                            <input type="hidden" name="machine_assignments[${index}][plan_id]" value="{{ $workOrder->production_plan_id }}">
                            <input type="hidden" name="machine_assignments[${index}][assignment_id]" value="${assignment.id}">
                            <input type="hidden" name="machine_assignments[${index}][machine_id]" value="${assignment.machine_id}">
                        </td>
                        <td class="text-center align-middle">
                            <div class="autocomplete-wrapper position-relative">
                                <input type="text" class="form-control warna-input warna-autocomplete"
                                    name="machine_assignments[${index}][warna_input]"
                                    placeholder="Masukkan warna" data-index="${index}" autocomplete="off">
                                <div class="autocomplete-dropdown" id="autocomplete-dropdown-${index}" style="display: none;"></div>
                            </div>
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control machine-qty-dz"
                                name="machine_assignments[${index}][actual_qty_knitting_dz]"
                                value="0" min="0" step="0.1" data-index="${index}">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control machine-qty-pcs"
                                name="machine_assignments[${index}][actual_qty_knitting_pcs]"
                                value="0" min="0" step="1" data-index="${index}">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control bs-a-qty"
                                name="machine_assignments[${index}][bs_a_qty]"
                                value="0" min="0" step="1">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control bs-c-qty"
                                name="machine_assignments[${index}][bs_c_qty]"
                                value="0" min="0" step="1">
                        </td>
                        <td class="text-center align-middle">
                            <input type="number" class="form-control majun-gram"
                                name="machine_assignments[${index}][majun_gram]"
                                value="0" min="0" step="0.01">
                        </td>
                        <td class="text-center align-middle">
                            <span class="text-muted">Existing</span>
                        </td>
                    </tr>
                `;

                    // Add row sebelum total row
                    $('#table_detail tbody tr.table-info').before(rowHtml);
                });

                // Show total row jika ada data
                // if (filteredAssignments.length > 0) {
                //     $('#table_detail tbody tr.table-info').show();
                // }

                // Initialize autocomplete untuk semua row baru
                initializeAutocomplete();
            }

            // Function untuk mendapatkan ukuran produk
            function getProductSize() {
                const productSizes = {!! json_encode($productSizes ?? []) !!};
                const productId = {{ $workOrder->workOrderDetails->first()->id_product ?? 'null' }};
                return productSizes[productId] || 'N/A';
            }

            // Modified Calculate totals function
            function calculateTotals() {
                let totalProcessedDz = 0;
                let totalProcessedPcs = 0;
                let totalBsA = 0;
                let totalBsC = 0;
                let totalMajun = 0;

                $('.pic-specific-row.show').each(function() {
                    const qtyDzInput = $(this).find('.machine-qty-dz');
                    const qtyPcsInput = $(this).find('.machine-qty-pcs');
                    const bsAInput = $(this).find('.bs-a-qty');
                    const bsCInput = $(this).find('.bs-c-qty');
                    const majunInput = $(this).find('.majun-gram');

                    totalProcessedDz += parseFloat(qtyDzInput.val()) || 0;
                    totalProcessedPcs += parseInt(qtyPcsInput.val()) || 0;
                    totalBsA += parseInt(bsAInput.val()) || 0;
                    totalBsC += parseInt(bsCInput.val()) || 0;
                    totalMajun += parseFloat(majunInput.val()) || 0;
                });

                $('#total_processed_qty').val(totalProcessedDz.toFixed(1));
                $('#total_processed_qty_dz').val(totalProcessedDz.toFixed(1));
                $('#total_processed_qty_pcs').val(Math.round(totalProcessedPcs));
                $('#total_bs_a_qty').val(Math.round(totalBsA));
                $('#total_bs_c_qty').val(Math.round(totalBsC));
                $('#total_majun_gram').val(totalMajun.toFixed(2));
            }

            // Event handlers untuk calculation
            $(document).on('input', '.machine-qty-dz, .machine-qty-pcs, .bs-a-qty, .bs-c-qty, .majun-gram',
                function() {
                    calculateTotals();
                });

            // Change PIC button - MODIFIKASI: Reset dan reload data
            $('#changePicBtn').click(function() {
                // Reset modal state
                $('.pic-option').removeClass('selected');
                $('.pic-option .fas.fa-check').hide();
                $('#confirmPicSelection').prop('disabled', true);
                $('#replacementPicForm').hide();
                $('#replacementPicName').val('');

                // Clear existing rows
                $('#table_detail tbody tr:not(.table-info)').remove();
                $('#table_detail tbody tr.table-info').hide();

                // Show modal
                $('#picSelectionModal').modal('show');
            });

            // Form submission validation
            $('#processForm').on('submit', function(e) {
                // Validasi apakah ada data yang diinput
                let hasValidData = false;
                $('.pic-specific-row.show input[type="number"]').each(function() {
                    const value = parseFloat($(this).val()) || 0;
                    if (value > 0) {
                        hasValidData = true;
                        return false;
                    }
                });

                if (!hasValidData) {
                    e.preventDefault();
                    alert('Harap isi minimal satu field jumlah diproses sebelum menyimpan.');
                    return false;
                }

                // Auto-set end time HANYA jika belum diisi
                if (!$('#process_end_date').val() || !$('#process_end_time_input').val()) {
                    const now = new Date();
                    const dateStr = now.getFullYear() + '-' +
                        String(now.getMonth() + 1).padStart(2, '0') + '-' +
                        String(now.getDate()).padStart(2, '0');
                    const timeStr = String(now.getHours()).padStart(2, '0') + ':' +
                        String(now.getMinutes()).padStart(2, '0');

                    if (!$('#process_end_date').val()) {
                        $('#process_end_date').val(dateStr);
                    }
                    if (!$('#process_end_time_input').val()) {
                        $('#process_end_time_input').val(timeStr);
                    }
                }
                
                updateHiddenDatetimeFields();
            });

            // Initialize autocomplete function dengan AJAX
            function initializeAutocomplete() {
                $('.warna-autocomplete').each(function() {
                    const input = $(this);
                    const dropdown = input.siblings('.autocomplete-dropdown');
                    let searchTimeout;

                    input.on('input', function() {
                        const query = $(this).val().trim();

                        // Clear previous timeout
                        if (searchTimeout) {
                            clearTimeout(searchTimeout);
                        }

                        if (query.length >= 2) { // Minimum 2 karakter untuk search
                            // Debounce search - tunggu 300ms setelah user stop typing
                            searchTimeout = setTimeout(function() {
                                searchWarna(query, dropdown, input);
                            }, 300);
                        } else if (query.length === 0) {
                            dropdown.hide();
                        } else {
                            dropdown.html(
                                '<div class="autocomplete-no-results">Ketik minimal 2 karakter</div>'
                            ).show();
                        }
                    });

                    // Handle click pada item dropdown
                    $(document).on('click', '.autocomplete-item', function() {
                        const value = $(this).data('value');
                        input.val(value);
                        dropdown.hide();
                    });

                    // Hide dropdown when clicking outside
                    $(document).on('click', function(e) {
                        if (!input.is(e.target) && !dropdown.is(e.target) && dropdown.has(e.target)
                            .length === 0) {
                            dropdown.hide();
                        }
                    });

                    // Handle keyboard navigation
                    input.on('keydown', function(e) {
                        const items = dropdown.find('.autocomplete-item');
                        const activeItem = dropdown.find('.autocomplete-item.active');

                        if (e.key === 'ArrowDown') {
                            e.preventDefault();
                            if (activeItem.length === 0) {
                                items.first().addClass('active');
                            } else {
                                const nextItem = activeItem.next('.autocomplete-item');
                                activeItem.removeClass('active');
                                if (nextItem.length > 0) {
                                    nextItem.addClass('active');
                                } else {
                                    items.first().addClass('active');
                                }
                            }
                        } else if (e.key === 'ArrowUp') {
                            e.preventDefault();
                            if (activeItem.length === 0) {
                                items.last().addClass('active');
                            } else {
                                const prevItem = activeItem.prev('.autocomplete-item');
                                activeItem.removeClass('active');
                                if (prevItem.length > 0) {
                                    prevItem.addClass('active');
                                } else {
                                    items.last().addClass('active');
                                }
                            }
                        } else if (e.key === 'Enter') {
                            e.preventDefault();
                            if (activeItem.length > 0) {
                                const value = activeItem.data('value');
                                input.val(value);
                                dropdown.hide();
                            }
                        } else if (e.key === 'Escape') {
                            dropdown.hide();
                        }
                    });
                });
            }

            // Function untuk search warna via AJAX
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
                    timeout: 10000, // 10 second timeout
                    success: function(data) {
                        console.log('Autocomplete response:', data);
                        displayAutocompleteResults(data, dropdown, query);
                    },
                    error: function(xhr, status, error) {
                        console.error('Autocomplete error:', error);
                        let errorMessage = 'Error loading data';

                        if (status === 'timeout') {
                            errorMessage = 'Request timeout - coba lagi';
                        } else if (xhr.status === 404) {
                            errorMessage = 'API endpoint tidak ditemukan';
                        } else if (xhr.status === 500) {
                            errorMessage = 'Server error - coba lagi nanti';
                        }

                        dropdown.html(`<div class="autocomplete-no-results">${errorMessage}</div>`);

                        // Hide error after 3 seconds
                        setTimeout(function() {
                            dropdown.hide();
                        }, 3000);
                    }
                });
            }

            // Function untuk display hasil autocomplete
            function displayAutocompleteResults(data, dropdown, query) {
                let html = '';

                if (data && data.length > 0) {
                    data.forEach(function(item) {
                        // Highlight matching text
                        let displayText = item.name || item.warna || item;
                        if (typeof displayText === 'string') {
                            const regex = new RegExp(`(${query})`, 'gi');
                            displayText = displayText.replace(regex, '<mark>$1</mark>');
                        }

                        const value = item.name || item.warna || item;
                        html += `<div class="autocomplete-item" data-value="${value}">${displayText}</div>`;
                    });
                } else {
                    html = '<div class="autocomplete-no-results">Tidak ada hasil ditemukan</div>';
                }

                dropdown.html(html).show();

                // Auto-hide after 10 seconds if no interaction
                setTimeout(function() {
                    if (dropdown.is(':visible') && !dropdown.is(':hover')) {
                        dropdown.hide();
                    }
                }, 10000);
            }

            // Initial calculation
            calculateTotals();
        });
    </script>
@endpush
