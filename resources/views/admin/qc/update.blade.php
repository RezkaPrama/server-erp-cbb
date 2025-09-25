@extends('layouts.app')

@section('styles')
<style>
    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    #qcTable {
        min-width: 1200px;
        width: 100%;
        table-layout: auto;
    }

    #qcTable thead th {
        position: sticky;
        top: 0;
        background-color: #198754;
        z-index: 1;
    }
</style>
@endsection

@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    <div class="mb-13 text-center">
        <h1 class="mb-3">Perbaharui Proses QC</h1>
    </div>

    <div class="row">
        <div class="col-6">
            <label for="">Kode :</label>
            <input type="text" class="form-control" value="{{ $order->work_order_code ?? '-' }}" readonly>
        </div>

        <div class="col-6">
            <label for="">Nama Produk :</label>
            @if (!empty($order->details) && $order->details->isNotEmpty())
            @foreach ($order->details as $detail)
            <input type="text" class="form-control" value="{{ $detail->product_name ?? '-' }}" readonly>
            @endforeach
            @else
            <input type="text" class="form-control" value="Tidak Ada Produk" readonly>
            @endif
        </div>
    </div>

    <br>

    <div class="row">
        <div class="col">
            <label for="">Tanggal Mulai QC :</label>
            <input type="text" class="form-control"
                value="{{ \Carbon\Carbon::parse($order->qc_start_date)->translatedFormat('l, d F Y') ?? '-' }}"
                readonly>
        </div>
        <div class="col">
            <label for="">Perkiraan Tanggal Selesai QC :</label>
            <input type="text" class="form-control"
                value="{{ \Carbon\Carbon::parse($order->qc_end_date)->translatedFormat('l, d F Y') ?? '-' }}" readonly>
        </div>
    </div>

    <br>

    <div style="display: flex; justify-content: center; margin-top: 20px;">
        <button id="btnSelesaikanQc" class="btn btn-primary">Proses QC</button>
    </div>

    <form id="formQc" action="{{ route('qc.proses') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="production_plan_id" value="{{ $order->production_plan_id ?? '' }}">
        <input type="hidden" name="work_order_id" value="{{ $order->id ?? '' }}">
        <input type="hidden" name="work_order_code" value="{{ $order->work_order_code ?? '' }}">

        <div>
            <div class="table-responsive" style="overflow-x: auto; max-width: 100%; width: 100%;">
                <table class="table table-bordered mt-3" id="knittingTable" style="min-width: 1200px;">
                    <thead style="background-color: #198754; color: white;">

                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">SPK</th>
                            <th class="text-center">PIC</th>
                            <th class="text-center">Tanggal QC</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Ukuran</th>
                            <th class="text-center">Actual Qty QC</th>
                            <th class="text-center">BS A Qty QC</th>
                            <th class="text-center">BS B Qty QC</th>
                            <th class="text-center">BS C Qty QC</th>
                            <th class="text-center">Majun Gram QC</th>
                        </tr>
                    </thead>
                    <tbody id="qcTableBody">
                        @foreach ($order->planMachines->where('work_order_id', $order->id) as $index => $pic)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $order->manufacturePlan->code ?? 'Tidak Ada SPK' }}</td>
                            <td>
                                <input type="hidden" name="plan_machine_id[]" value="{{ $pic->id }}">
                                <input type="text" name="pic_qc[{{ $pic->id }}]" class="form-control"
                                    value="{{ $pic->pic_qc ?? '-' }}">
                            </td>
                            <td>
                                <input type="date" class="form-control" name="tanggal_qc[{{ $pic->id }}]"
                                    value="{{ $pic->tanggal_qc ?? '' }}">
                            </td>
                            <td>{{ $order->manufacturePlan->status ?? 'Tidak Ada Status' }}</td>
                            {{-- <td class="text-center align-middle">
                                <input type="hidden" name="ukuran[{{ $pic->id }}]"
                                    value="{{ $pic->ukuran ?? '0 x 0' }}">
                                {{ $pic->ukuran ?? '0 x 0' }}
                            </td> --}}
                            <td class="text-center align-middle">
                                @php
                                $product_id = null;
                                if ($order && $order->details && $order->details->count() > 0) {
                                $product_id = $order->details->first()->id_product;
                                }
    
                                $ukuran = isset($productSizes[$product_id]) ? $productSizes[$product_id] : 'N/A';
                                @endphp
                                <input type="hidden" name="ukuran[{{ $pic->id }}]" value="{{ $ukuran }}">
                                {{ $ukuran }}
                            </td>
                            {{-- <td><input type="number" name="actual_qty_qc[{{ $pic->id }}]" step="0.01" class="form-control text-end actual_qty_qc"
                                    placeholder="0.00" value="{{ number_format($pic->actual_qty_qc ?? 0, 2) }}"></td> --}}
                            <td><input type="number" step="0.01" name="actual_qty_qc[{{ $pic->id }}]" class="form-control text-end actual_qty_qc" value="{{ $pic->actual_qty_qc ?? '0.00' }}"></td>
                            <td><input type="number" step="0.01" name="bs_a_qty_qc[{{ $pic->id }}]"
                                    class="form-control text-end bs_a_qty_qc" placeholder="0.00"
                                    value="{{ $pic->bs_a_qty_qc ?? '0.00' }}"></td>
                            <td><input type="number" step="0.01" name="bs_b_qty_qc[{{ $pic->id }}]"
                                    class="form-control text-end bs_b_qty_qc" placeholder="0.00"
                                    value="{{ $pic->bs_b_qty_qc ?? '0.00' }}"></td>
                            <td><input type="number" step="0.01" name="bs_c_qty_qc[{{ $pic->id }}]"
                                    class="form-control text-end bs_c_qty_qc" placeholder="0.00"
                                    value="{{ $pic->bs_c_qty_qc ?? '0.00' }}"></td>
                            <td><input type="number" step="0.01" name="majun_gram_qc[{{ $pic->id }}]"
                                    class="form-control text-end majun_gram_qc" placeholder="0.00"
                                    value="{{ $pic->majun_gram_qc ?? '0.00' }}"></td>
                        </tr>
                        @endforeach
                        <tr class="fw-bold text-center table-secondary" id="totalRow">
                            <td colspan="6" class="text-end"><strong>Total:</strong></td>
                            <td><input type="text" id="total_actual_qty_qc" name="total_actual_qty_qc"
                                    class="form-control text-end fw-bold" readonly></td>
                            <td><input type="text" id="total_bs_a_qty_qc" name="total_bs_a_qty_qc"
                                    class="form-control text-end fw-bold" readonly></td>
                            <td><input type="text" id="total_bs_b_qty_qc" name="total_bs_b_qty_qc"
                                    class="form-control text-end fw-bold" readonly></td>
                            <td><input type="text" id="total_bs_c_qty_qc" name="total_bs_c_qty_qc"
                                    class="form-control text-end fw-bold" readonly></td>
                            <td><input type="text" id="total_majun_gram_qc" name="total_majun_gram_qc"
                                    class="form-control text-end fw-bold" readonly></td>
                        </tr>
                    </tbody>

                </table>
            </div>
        </div>


        <a href="{{ url('/admin/qc_show') }}" class="btn btn-success"><i class="fa fa-undo"></i> Kembali </a>
        <button type="button" id="addRow" class="btn btn-warning"><i class="fa fa-plus"></i> Tambah Data </button>
        <button type="submit" class="btn btn-primary"><i class="fa fa-pen"></i> Update </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("formQc");

    function calculateAllTotals() {
        let totalActualQty = 0, totalBsAQty = 0, totalBsBQty = 0, totalBsCQty = 0, totalMajunGram = 0;
        document.querySelectorAll('.actual_qty_qc').forEach(el => totalActualQty += parseFloat(el.value) || 0);
        document.querySelectorAll('.bs_a_qty_qc').forEach(el => totalBsAQty += parseFloat(el.value) || 0);
        document.querySelectorAll('.bs_b_qty_qc').forEach(el => totalBsBQty += parseFloat(el.value) || 0);
        document.querySelectorAll('.bs_c_qty_qc').forEach(el => totalBsCQty += parseFloat(el.value) || 0);
        document.querySelectorAll('.majun_gram_qc').forEach(el => totalMajunGram += parseFloat(el.value) || 0);

        document.getElementById("total_actual_qty_qc").value = totalActualQty.toFixed(2);
        document.getElementById("total_bs_a_qty_qc").value = totalBsAQty.toFixed(2);
        document.getElementById("total_bs_b_qty_qc").value = totalBsBQty.toFixed(2);
        document.getElementById("total_bs_c_qty_qc").value = totalBsCQty.toFixed(2);
        document.getElementById("total_majun_gram_qc").value = totalMajunGram.toFixed(2);
    }

    function bindAutoSumEvents() {
        const inputs = document.querySelectorAll('.actual_qty_qc, .bs_a_qty_qc, .bs_b_qty_qc, .bs_c_qty_qc, .majun_gram_qc');
        inputs.forEach(input => {
            input.removeEventListener('input', calculateAllTotals);
            input.addEventListener('input', calculateAllTotals);
        });
    }

    document.getElementById("btnSelesaikanQc").addEventListener("click", function () {
        const workOrderId = "{{ $order->id }}";
        fetch("{{ route('qc.getPerencanaan') }}?work_order_id=" + workOrderId, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.perencanaan) {
                data.perencanaan.forEach(item => {
                    const machineId = item.machine_id;
                    const fieldActualQty = document.querySelector(`input[name="actual_qty_qc[${machineId}]"]`);
                    if (fieldActualQty) {
                        fieldActualQty.value = item.actual_qty_qc || '0.00';
                    }
                });
            } else {
                console.error('Data perencanaan tidak ditemukan atau gagal diproses');
            }

            form.style.display = "block";
            document.getElementById("btnSelesaikanQc").style.display = "none";
            calculateAllTotals();
            bindAutoSumEvents();
        })
        .catch(error => {
            console.error('Terjadi kesalahan saat mengambil data perencanaan:', error);
        });
    });

    // Add new row functionality
    document.getElementById("addRow").addEventListener("click", function () {
        const tableBody = document.getElementById("qcTableBody");

        const newRow = tableBody.rows[0].cloneNode(true);
        const rowCount = tableBody.rows.length + 1;

                const newId = "new_" + Date.now(); 
        
        const hiddenInput = newRow.querySelector('input[name="plan_machine_id[]"]');
        if (hiddenInput) {
            hiddenInput.value = newId;
        }
        
        newRow.querySelectorAll('input').forEach(input => {
            const name = input.getAttribute('name');
            if (name && name.includes('[') && name.includes(']')) {
                input.setAttribute('name', name.replace(/\[.*?\]/, `[${newId}]`));
            }
        });
        
        Array.from(newRow.querySelectorAll("input")).forEach(input => {
            if (!input.name.includes('plan_machine_id')) {
                input.value = '';
            }
        });
        
        newRow.cells[0].textContent = rowCount;
        
        const totalRow = document.getElementById("totalRow");
        tableBody.insertBefore(newRow, totalRow);
        
        calculateAllTotals();
        bindAutoSumEvents();
    });

    bindAutoSumEvents();
});

</script>
@endpush