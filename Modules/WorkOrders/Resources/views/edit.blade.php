@extends('layouts.app')
@section('title')Edit Work Order @endsection
@section('subtitle'){{ $workOrder->work_order_code }} @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Work Order @endsection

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
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title">Edit Work Order: {{ $workOrder->work_order_code }}</h5>
                    <div>
                        <a href="{{ route('work-orders.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('work-orders.update', $workOrder->id) }}" method="POST" id="workOrderForm">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>No SPK:</label>
                                    <input type="text" class="form-control" value="{{ $workOrder->productionPlan->code ?? 'N/A' }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Kode Work Order:</label>
                                    <input type="text" class="form-control" value="{{ $workOrder->work_order_code }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Status:</label>
                                    <input type="text" class="form-control" value="{{ ucfirst($workOrder->status) }}" readonly>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Data PIC Mesin</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="text-center">No</th>
                                                <th class="text-center">Nama PIC</th>
                                                <th class="text-center">Urutan</th>
                                                {{-- <th class="text-center">Jumlah Produksi</th> --}}

                                                <th class="text-center">Actual Qty</th>
                                                <th class="text-center">BS A</th>
                                                <th class="text-center">BS B</th>
                                                <th class="text-center">BS C</th>
                                                <th class="text-center">Majun (gram)</th>
                                                <th class="text-center">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($machinePICs as $index => $pic)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>{{ $pic->pic }}</td>
                                                <td class="text-center">{{ $pic->pic_order }}</td>
                                                <td>
                                                    <input type="number" name="pic_production[{{ $pic->id }}]" class="form-control" 
                                                           value="{{ old('pic_production.' . $pic->id, $pic->production_qty) }}" 
                                                           placeholder="Jumlah produksi">
                                                </td>
                                                <td>
                                                    <input type="number" name="pic_production[{{ $pic->id }}]" class="form-control" 
                                                           value="{{ old('pic_production.' . $pic->id, $pic->production_qty) }}" 
                                                           placeholder="Jumlah produksi">
                                                </td>
                                                <td>
                                                    <input type="number" name="pic_production[{{ $pic->id }}]" class="form-control" 
                                                           value="{{ old('pic_production.' . $pic->id, $pic->production_qty) }}" 
                                                           placeholder="Jumlah produksi">
                                                </td>
                                                <td>
                                                    <input type="number" name="pic_production[{{ $pic->id }}]" class="form-control" 
                                                           value="{{ old('pic_production.' . $pic->id, $pic->production_qty) }}" 
                                                           placeholder="Jumlah produksi">
                                                </td>
                                                <td>
                                                    <input type="number" name="pic_production[{{ $pic->id }}]" class="form-control" 
                                                           value="{{ old('pic_production.' . $pic->id, $pic->production_qty) }}" 
                                                           placeholder="Jumlah produksi">
                                                </td>
                                                <td>
                                                    <input type="text" name="pic_notes[{{ $pic->id }}]" class="form-control" 
                                                           value="{{ old('pic_notes.' . $pic->id, $pic->notes) }}" 
                                                           placeholder="Keterangan">
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center">Tidak ada data PIC untuk mesin ini</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        {{-- <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">Detail Work Order</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="thead-light">
                                            <tr>
                                                <th class="text-center">Produk</th>
                                                <th class="text-center">Barcode</th>
                                                <th class="text-center">Qty Rencana</th>
                                                <th class="text-center">Actual Qty</th>
                                                <th class="text-center">BS A</th>
                                                <th class="text-center">BS B</th>
                                                <th class="text-center">BS C</th>
                                                <th class="text-center">Majun (gram)</th>
                                                @if($workOrder->status != 'packing' && $nextStage)
                                                <th class="text-center">Transfer ke {{ ucfirst($nextStage) }}</th>
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($workOrder->workOrderDetails as $detail)
                                            <tr>
                                                <td>{{ $detail->product_name }}</td>
                                                <td>{{ $detail->product_barcode }}</td>
                                                <td class="text-center">{{ $detail->qty_plan }}</td>
                                                <td>
                                                    <input type="number" 
                                                           name="workOrderDetails[{{ $detail->id }}][actual_qty_{{ $workOrder->status }}]" 
                                                           class="form-control actual-qty" 
                                                           value="{{ old('workOrderDetails.' . $detail->id . '.actual_qty_' . $workOrder->status, $detail->{'actual_qty_' . $workOrder->status}) }}" 
                                                           placeholder="Actual Qty">
                                                </td>
                                                <td>
                                                    <input type="number" 
                                                           name="workOrderDetails[{{ $detail->id }}][bs_a_qty{{ $workOrder->status == 'qc' ? '_qc' : '' }}]" 
                                                           class="form-control bs-qty" 
                                                           value="{{ old('workOrderDetails.' . $detail->id . '.bs_a_qty' . ($workOrder->status == 'qc' ? '_qc' : ''), $detail->{'bs_a_qty' . ($workOrder->status == 'qc' ? '_qc' : '')}) }}" 
                                                           placeholder="BS A">
                                                </td>
                                                <td>
                                                    <input type="number" 
                                                           name="workOrderDetails[{{ $detail->id }}][bs_b_qty{{ $workOrder->status == 'qc' ? '_qc' : '' }}]" 
                                                           class="form-control bs-qty" 
                                                           value="{{ old('workOrderDetails.' . $detail->id . '.bs_b_qty' . ($workOrder->status == 'qc' ? '_qc' : ''), $detail->{'bs_b_qty' . ($workOrder->status == 'qc' ? '_qc' : '')}) }}" 
                                                           placeholder="BS B">
                                                </td>
                                                <td>
                                                    <input type="number" 
                                                           name="workOrderDetails[{{ $detail->id }}][bs_c_qty{{ $workOrder->status == 'qc' ? '_qc' : '' }}]" 
                                                           class="form-control bs-qty" 
                                                           value="{{ old('workOrderDetails.' . $detail->id . '.bs_c_qty' . ($workOrder->status == 'qc' ? '_qc' : ''), $detail->{'bs_c_qty' . ($workOrder->status == 'qc' ? '_qc' : '')}) }}" 
                                                           placeholder="BS C">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" 
                                                           name="workOrderDetails[{{ $detail->id }}][majun_gram{{ $workOrder->status == 'qc' ? '_qc' : '' }}]" 
                                                           class="form-control" 
                                                           value="{{ old('workOrderDetails.' . $detail->id . '.majun_gram' . ($workOrder->status == 'qc' ? '_qc' : ''), $detail->{'majun_gram' . ($workOrder->status == 'qc' ? '_qc' : '')}) }}" 
                                                           placeholder="Majun">
                                                </td>
                                                @if($workOrder->status != 'packing' && $nextStage)
                                                <td>
                                                    <input type="number" 
                                                           name="workOrderDetails[{{ $detail->id }}][transfer_qty]" 
                                                           class="form-control transfer-qty" 
                                                           value="{{ old('workOrderDetails.' . $detail->id . '.transfer_qty', 0) }}" 
                                                           placeholder="Qty Transfer" 
                                                           data-max="{{ $detail->{'actual_qty_' . $workOrder->status} - ($detail->transferred_qty ?? 0) }}">
                                                    <small class="text-muted">Max: {{ $detail->{'actual_qty_' . $workOrder->status} - ($detail->transferred_qty ?? 0) }} tersedia</small>
                                                </td>
                                                @endif
                                                <input type="hidden" name="workOrderDetails[{{ $detail->id }}][previous_actual]" 
                                                       value="{{ $detail->{'actual_qty_' . $workOrder->status} }}">
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div> --}}
                        
                        <div class="form-group mb-4">
                            <label for="note">Catatan:</label>
                            <textarea name="note" id="note" class="form-control" rows="3">{{ old('note', $workOrder->note) }}</textarea>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            @if($workOrder->status != 'packing' && $nextStage)
                            <div>
                                <button type="button" id="btnTransferNext" class="btn btn-success" {{ $canTransfer ? '' : 'disabled' }}>
                                    <i class="fas fa-arrow-right mr-1"></i> Transfer ke {{ ucfirst($nextStage) }}
                                    <input type="hidden" name="transfer_next" id="transferNext" value="0">
                                </button>
                            </div>
                            @endif
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save mr-1"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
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
        
        // Handle Transfer to Next Stage button
        $('#btnTransferNext').on('click', function() {
            $('#transferNext').val(1);
            
            // Confirm before transferring using SweetAlert
            confirmTransfer().then(result => {
                if (result.isConfirmed) {
                    $('#workOrderForm').submit();
                } else {
                    $('#transferNext').val(0);
                }
            });
        });
        
        // Validate transfer quantities with SweetAlert
        function confirmTransfer() {
            let valid = true;
            let hasTransferItems = false;
            
            $('.transfer-qty').each(function() {
                const qty = parseInt($(this).val()) || 0;
                const max = parseInt($(this).data('max')) || 0;
                
                if(qty > max) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Jumlah transfer tidak boleh melebihi jumlah yang tersedia.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                    valid = false;
                    return false;
                }
                
                if(qty > 0) {
                    hasTransferItems = true;
                }
            });
            
            if(!hasTransferItems && valid) {
                return Swal.fire({
                    title: 'Peringatan',
                    text: 'Silakan masukkan jumlah barang yang akan ditransfer ke tahap berikutnya.',
                    icon: 'warning',
                    confirmButtonText: 'OK'
                }).then(() => ({ isConfirmed: false }));
            }
            
            if(valid) {
                return Swal.fire({
                    title: 'Konfirmasi Transfer',
                    text: 'Apakah Anda yakin ingin mentransfer item-item yang dipilih ke tahap berikutnya?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Transfer',
                    cancelButtonText: 'Batal'
                });
            }
            
            return Promise.resolve({ isConfirmed: false });
        }
        
        // Update available quantities based on input
        $('.actual-qty, .bs-qty').on('change', function() {
            updateAvailableQuantities();
        });
        
        function updateAvailableQuantities() {
            if(currentStage === 'packing') return;
            
            $('.transfer-qty').each(function(index, element) {
                const row = $(element).closest('tr');
                const actualQty = parseInt(row.find('.actual-qty').val()) || 0;
                const bsAQty = parseInt(row.find('.bs-qty:eq(0)').val()) || 0;
                const bsBQty = parseInt(row.find('.bs-qty:eq(1)').val()) || 0;
                const bsCQty = parseInt(row.find('.bs-qty:eq(2)').val()) || 0;
                
                // Calculate available quantity (actual minus BS items)
                const available = actualQty - (bsAQty + bsBQty + bsCQty);
                
                $(element).attr('data-max', available);
                row.find('small').text(`Max: ${available} tersedia`);
                
                if(parseInt($(element).val()) > available) {
                    $(element).val(available);
                    Swal.fire({
                        title: 'Informasi',
                        text: 'Jumlah transfer disesuaikan dengan jumlah yang tersedia.',
                        icon: 'info',
                        confirmButtonText: 'OK'
                    });
                }
            });
            
            // Check if any items can be transferred
            let canTransfer = false;
            $('.transfer-qty').each(function() {
                if(parseInt($(this).attr('data-max')) > 0) {
                    canTransfer = true;
                    return false;
                }
            });
            
            if(canTransfer) {
                $('#btnTransferNext').prop('disabled', false);
            } else {
                $('#btnTransferNext').prop('disabled', true);
            }
        }
        
        // Initialize available quantities
        updateAvailableQuantities();
    });
</script>
@endpush