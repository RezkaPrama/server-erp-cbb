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

    #table_detail_qc {
        min-width: 1200px;
        /* Adjust this value based on your table's content */
    }

</style>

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
                        {{ ucfirst($process) == 'Qc' ? 'Proses Qc' : 'Proses ' . ucfirst($process) }} - {{ $workOrder->work_order_code }}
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

                    <form action="{{ route('workorders.process.update', ['id' => $workOrder->id, 'process' => $process]) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @if($process == 'qc' && isset($machineAssignments) && $machineAssignments->count() > 0)
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="mb-0">Input Per PIC QC</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped" id="table_detail_qc">
                                        <thead class="thead-dark">
                                            <tr class="bg-dark text-white">
                                                <th class="text-center align-middle">PIC</th>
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
                                            @foreach($machineAssignments as $index => $machine)
                                            @php
                                            // Get product name from work order details
                                            $productName = '';
                                            $workOrderId = $machine->work_id;

                                            // Check if this is a transferred/partial workorder
                                            $originalWorkOrderId = $workOrder->parent_id ?: $workOrder->id;

                                            // First try to get product name from current workorder details
                                            foreach($workOrder->workOrderDetails as $detail) {

                                            if($detail->work_order_id == $workOrderId) {
                                            $productName = $detail->product_name;
                                            break;
                                            }
                                            }

                                            // If not found and this is a child workorder, try to match with the parent
                                            if(empty($productName) && $workOrder->parent_id) {
                                            // Try to find product in parent workorder details
                                            $parentWorkOrder = Modules\WorkOrders\Entities\WorkOrder::with('workOrderDetails')->find($workOrder->parent_id);
                                            if($parentWorkOrder) {
                                            foreach($parentWorkOrder->workOrderDetails as $detail) {
                                            // Match either by work_id or by product characteristics
                                            if($detail->work_order_id == $workOrderId ||
                                            (isset($machine->product_id) && $detail->id_product == $machine->product_id)) {
                                            $productName = $detail->product_name;
                                            break;
                                            }
                                            }
                                            }
                                            }

                                            // Default fallback
                                            if(empty($productName)) {
                                            $productName = 'Produk ' . ($index + 1);
                                            }
                                            @endphp
                                            {{-- @php
                                            // Get product name from work order details
                                            $productName = '';
                                            foreach($workOrder->workOrderDetails as $detail) {
                                            if($detail->work_order_id == $machine->work_id) {
                                            $productName = $detail->product_name;
                                            break;
                                            }
                                            }
                                            if(empty($productName)) {
                                            $productName = 'Produk ' . ($index + 1);
                                            }
                                            @endphp --}}
                                            <tr>
                                                <td class="text-center align-middle">{{ $machine->pic ?? 'PIC ' . ($index + 1) }}</td>
                                                <td class="text-center align-middle">{{ $productName }}</td>
                                                <td class="text-center align-middle">
                                                    <input type="text" class="form-control" name="machine_assignments[{{ $index }}][size_qc]" value="{{ old('machine_assignments.' . $index . '.size_qc', $machine->size_qc ?? '') }}">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="text" class="form-control" name="machine_assignments[{{ $index }}][color_qc]" value="{{ old('machine_assignments.' . $index . '.color_qc', $machine->color_qc ?? '') }}">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="number" class="form-control" name="machine_assignments[{{ $index }}][target_qc]" value="{{ old('machine_assignments.' . $index . '.target_qc', $machine->target_qc ?? 0) }}" min="0" step="0.01">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="hidden" name="machine_assignments[{{ $index }}][machine_id]" value="{{ $machine->id }}">
                                                    <input type="hidden" name="work_order_id" value="{{ $workOrder->id }}">
                                                    <input type="number" class="form-control machine-qty" name="machine_assignments[{{ $index }}][actual_qty_qc]" value="{{ old('machine_assignments.' . $index . '.actual_qty_qc', $machine->actual_qty_qc ?? 0) }}" min="0" step="0.1" data-index="{{ $index }}">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="number" class="form-control bs-a-qty" name="machine_assignments[{{ $index }}][bs_a_qty_qc]" value="{{ old('machine_assignments.' . $index . '.bs_a_qty_qc', $machine->bs_a_qty_qc ?? 0) }}" min="0" step="0.1">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="number" class="form-control bs-b-qty" name="machine_assignments[{{ $index }}][bs_b_qty_qc]" value="{{ old('machine_assignments.' . $index . '.bs_b_qty_qc', $machine->bs_b_qty_qc ?? 0) }}" min="0" step="0.1">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="number" class="form-control bs-c-qty" name="machine_assignments[{{ $index }}][bs_c_qty_qc]" value="{{ old('machine_assignments.' . $index . '.bs_c_qty_qc', $machine->bs_c_qty_qc ?? 0) }}" min="0" step="0.1">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="number" class="form-control majun-gram" name="machine_assignments[{{ $index }}][majun_gram_qc]" value="{{ old('machine_assignments.' . $index . '.majun_gram_qc', $machine->majun_gram_qc ?? 0) }}" min="0" step="0.01">
                                                </td>
                                                <td class="text-center align-middle">
                                                    <input type="text" class="form-control" name="machine_assignments[{{ $index }}][note_qc]" value="{{ old('machine_assignments.' . $index . '.note_qc', $machine->note_qc ?? '') }}">
                                                </td>
                                            </tr>
                                            @endforeach
                                            <tr class="table-info">
                                                <td class="text-center align-middle" colspan="5"><strong>Total</strong></td>
                                                <td>
                                                    <input type="number" class="form-control" id="total_processed_qty" name="processed_qty" value="{{ old('processed_qty', 0) }}" step="0.1" readonly>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control" id="total_bs_a_qty" name="bs_a_qty" value="{{ old('bs_a_qty', 0) }}" step="0.1" readonly>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control" id="total_bs_b_qty" name="bs_b_qty" value="{{ old('bs_b_qty', 0) }}" step="0.1" readonly>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control" id="total_bs_c_qty" name="bs_c_qty" value="{{ old('bs_c_qty', 0) }}" step="0.1" readonly>
                                                </td>
                                                <td>
                                                    <input type="number" class="form-control" id="total_majun_gram" name="majun_gram" value="{{ old('majun_gram', 0) }}" step="0.01" readonly>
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
                        @endif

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
                                @if($process == 'knitting')
                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Proses Knitting adalah proses pertama dalam alur produksi. Pastikan jumlah yang diinput adalah akurat.
                                </div>
                                @elseif($process == 'qc')
                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Lakukan pemeriksaan kualitas dengan teliti. Catat semua BS dan defect yang ditemukan.
                                </div>
                                @elseif($process == 'sewing')
                                <div class="alert alert-info mt-3">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Proses jahit dilakukan setelah QC. Pastikan kualitas jahitan sesuai standar.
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
                                    Proses packing adalah tahap akhir. Pastikan semua produk dikemas dengan baik dan rapi.
                                </div>
                                @endif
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
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#transferModal">
                                    <i class="fas fa-share-square me-1"></i> Transfer ke {{ ucfirst($nextStage) }}
                                </button>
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

    <div class="modal fade" id="transferModal" tabindex="-1" aria-labelledby="transferModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('workorders.process.formQc', ['id' => $workOrder->id]) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="transferModalLabel">Transfer ke {{ ucfirst($nextStage) }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="transfer_qty" class="form-label">Jumlah untuk ditransfer</label>
                            <input type="number" class="form-control" id="transfer_qty" name="transfer_qty" min="0.01" step="0.01" required>
                            <small class="text-muted" id="max-transfer-hint"></small>
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan Transfer</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Transfer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @endsection

    @push('scripts')
    <script>
        $(document).ready(function() {
            // Define workflow stages
            const stages = ['knitting', 'qc', 'sewing', 'setting', 'lipatan', 'packing'];
            const currentStage = '{{ $workOrder->status }}';
            const nextStage = '{{ $nextStage }}';

            // Transfer modal validation and confirmation
            $('#btnTransferNext').on('click', function() {
                // Gunakan nilai dari PHP variable yang sudah dimodifikasi
                const availableQty = parseFloat('{{ $availableQty }}');

                if (availableQty <= 0) {
                    alert('Tidak ada item yang tersedia untuk ditransfer. Proses terlebih dahulu di tahap {{ ucfirst($workOrder->status) }}.');
                    return;
                }

                $('#transferModal').modal('show');
            });

            // Sesuaikan nilai transfer_qty saat modal dibuka
            $('#btnTransferNext, [data-bs-toggle="modal"][data-bs-target="#transferModal"]').on('click', function() {
                // Untuk proses qc, gunakan total_processed_qty sebagai nilai default
                if ('{{ $workOrder->status }}' === 'qc') {
                    const totalProcessed = parseFloat($('#total_processed_qty').val()) || 0;
                    $('#transfer_qty').val(totalProcessed.toFixed(2));
                    $('#transfer_qty').attr('max', totalProcessed);
                    $('#max-transfer-hint').text('Maksimum: ' + totalProcessed.toFixed(2));
                } else {
                    // Untuk proses lain, bisa menggunakan logika yang sudah ada
                    const processedField = 'actual_qty_{{ $workOrder->status }}';
                    const processedQty = parseFloat('{{ $workOrder->$processedField ?? 0 }}') || 0;
                    $('#transfer_qty').val(processedQty.toFixed(2));
                    $('#transfer_qty').attr('max', processedQty);
                    $('#max-transfer-hint').text('Maksimum: ' + processedQty.toFixed(2));
                }
            });

            // Sesuaikan nilai transfer_qty saat modal dibuka
            // $('#btnTransferNext, [data-bs-toggle="modal"][data-bs-target="#transferModal"]').on('click', function() {
            //     // Untuk proses qc, gunakan total_processed_qty sebagai nilai default
            //     if ('{{ $workOrder->status }}' === 'qc') {
            //         const totalProcessed = parseFloat($('#total_processed_qty').val()) || 0;
            //         const transferredQty = parseFloat('{{ $workOrder->workOrderDetails->sum("transferred_qty") ?? 0 }}') || 0;
            //         const availableQty = totalProcessed - transferredQty;

            //         if (availableQty <= 0) {
            //             alert('Tidak ada item yang tersedia untuk ditransfer. Proses terlebih dahulu di tahap {{ ucfirst($workOrder->status) }}.');
            //             return false;
            //         }

            //         $('#transfer_qty').val(availableQty.toFixed(2));
            //         $('#transfer_qty').attr('max', availableQty);
            //         $('#max-transfer-hint').text('Maksimum: ' + availableQty.toFixed(2));
            //     } else {
            //         // Untuk proses lain, gunakan logika yang sudah ada
            //         const processedField = 'actual_qty_{{ $workOrder->status }}';
            //         const processedQty = parseFloat('{{ $workOrder->$processedField ?? 0 }}') || 0;
            //         const transferredQty = parseFloat('{{ $workOrder->workOrderDetails->sum("transferred_qty") ?? 0 }}') || 0;
            //         const availableQty = processedQty - transferredQty;

            //         if (availableQty <= 0) {
            //             alert('Tidak ada item yang tersedia untuk ditransfer. Proses terlebih dahulu di tahap {{ ucfirst($workOrder->status) }}.');
            //             return false;
            //         }

            //         $('#transfer_qty').val(availableQty.toFixed(2));
            //         $('#transfer_qty').attr('max', availableQty);
            //         $('#max-transfer-hint').text('Maksimum: ' + availableQty.toFixed(2));
            //     }
            // });

            // Tambahkan validasi pada form transfer
            $('#transfer_qty').on('input', function() {
                const transferQty = parseFloat($(this).val()) || 0;
                const maxQty = parseFloat($(this).attr('max')) || 0;

                if (transferQty > maxQty) {
                    $(this).addClass('is-invalid');
                    $(this).next('.invalid-feedback').remove();
                    $(this).after('<div class="invalid-feedback">Jumlah transfer tidak boleh melebihi ' + maxQty.toFixed(2) + '</div>');
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).next('.invalid-feedback').remove();
                }
            });

            // Mengatur maksimum yang dapat diinput pada processed_qty
            const maxQty = {{ $remainingQty }};
            $('#processed_qty').attr('max', maxQty);

            // Fungsi untuk menghitung total semua field
            // Fungsi untuk menghitung total semua field
            function calculateTotals() {
                let totalProcessed = 0;
                let totalBsA = 0;
                let totalBsB = 0;
                let totalBsC = 0;
                let totalMajun = 0;

                // Hitung total untuk setiap field
                $('.machine-qty').each(function() {
                    totalProcessed += parseFloat($(this).val()) || 0;
                });

                $('.bs-a-qty').each(function() {
                    totalBsA += parseFloat($(this).val()) || 0;
                });

                $('.bs-b-qty').each(function() {
                    totalBsB += parseFloat($(this).val()) || 0;
                });

                $('.bs-c-qty').each(function() {
                    totalBsC += parseFloat($(this).val()) || 0;
                });

                $('.majun-gram').each(function() {
                    totalMajun += parseFloat($(this).val()) || 0;
                });

                // Update field total
                $('#total_processed_qty').val(totalProcessed.toFixed(2));
                $('#total_bs_a_qty').val(totalBsA.toFixed(2));
                $('#total_bs_b_qty').val(totalBsB.toFixed(2));
                $('#total_bs_c_qty').val(totalBsC.toFixed(2));
                $('#total_majun_gram').val(totalMajun.toFixed(2));

                // Validate against maximum remaining quantity
                const maxQty = parseFloat($('#processed_qty').attr('max')) || 0;
                if (totalProcessed > maxQty) {
                    $('#total_processed_qty').addClass('is-invalid');
                    $('#btnSubmit').prop('disabled', true);
                    $('#quantityError').show();
                } else {
                    $('#total_processed_qty').removeClass('is-invalid');
                    $('#btnSubmit').prop('disabled', false);
                    $('#quantityError').hide();
                }
            }

            // Panggil fungsi pertama kali untuk inisialisasi
            calculateTotals();

            // Tambahkan event listener untuk semua input field
            $('.machine-qty, .bs-a-qty, .bs-b-qty, .bs-c-qty, .majun-gram').on('input', function() {
                calculateTotals();
            });

            // Validasi form sebelum submit
            $('form').submit(function(e) {
                const processedQty = parseInt($('#processed_qty').val());

                if (processedQty <= 0) {
                    e.preventDefault();
                    alert('Jumlah yang diproses harus lebih dari 0');
                    return false;
                }

                if (processedQty > maxQty) {
                    e.preventDefault();
                    alert('Jumlah yang diproses tidak boleh melebihi sisa qty (' + maxQty + ')');
                    return false;
                }

                return true;
            });
        });

    </script>
    @endpush
