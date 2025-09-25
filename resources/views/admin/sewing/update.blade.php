@extends('layouts.app')

@section('styles')
<style>
    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    #sewingTable {
        min-width: 1200px;
        width: 100%;
        table-layout: auto;
    }

    #sewingTable thead th {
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
        <h1 class="mb-3">Perbaharui Proses Sewing</h1>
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
            <label for="">Tanggal Mulai Sewing :</label>
            <input type="text" class="form-control"
                value="{{ \Carbon\Carbon::parse($order->sewing_start_date)->translatedFormat('l, d F Y') ?? '-' }}"
                readonly>
        </div>
        <div class="col">
            <label for="">Perkiraan Tanggal Selesai Sewing :</label>
            <input type="text" class="form-control"
                value="{{ \Carbon\Carbon::parse($order->sewing_end_date)->translatedFormat('l, d F Y') ?? '-' }}"
                readonly>
        </div>
    </div>

    <br>

    <div style="display: flex; justify-content: center; margin-top: 20px;">
        <button id="btnSelesaikanSewing" class="btn btn-primary">Proses Sewing</button>
    </div>

    <form id="formSewing" action="{{ route('sewing.proses') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="production_plan_id" value="{{ $order->production_plan_id ?? '' }}">
        <input type="hidden" name="work_order_id" value="{{ $order->id ?? '' }}">
        <input type="hidden" name="work_order_code" value="{{ $order->work_order_code ?? '' }}">

        <div>
            <div class="table-responsive">
                <table class="table table-bordered mt-3" id="sewingTable">
                    <thead style="background-color: #198754; color: white;">
                        <tr>
                            <th class="text-center">No</th>
                            <th class="text-center">SPK</th>
                            <th class="text-center">PIC</th>
                            <th class="text-center">Tanggal Sewing</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Ukuran</th>
                            <th class="text-center">Actual Qty Sewing</th>
                            <th class="text-center">BS A Qty Sewing</th>
                            <th class="text-center">BS B Qty Sewing</th>
                            <th class="text-center">BS C Qty Sewing</th>
                            <th class="text-center">Majun Gram Sewing</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->planMachines->where('work_order_id', $order->id) as $index => $pic)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ $order->manufacturePlan->code ?? 'Tidak Ada SPK' }}</td>
                            <td>
                                <input type="hidden" name="plan_machine_id[]" value="{{ $pic->id }}">
                                <input type="text" name="pic_sewing[{{ $pic->id }}]" class="form-control"
                                    value="{{ $pic->pic_sewing ?? '-' }}">
                            </td>
                            <td>
                                <input type="date" class="form-control" name="tanggal_sewing[{{ $pic->id }}]"
                                    value="{{ $pic->tanggal_sewing ?? '' }}">
                            </td>
                            <td>{{ $order->manufacturePlan->status ?? 'Tidak Ada Status' }}</td>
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
                            <td><input type="number" step="0.01" name="actual_qty_sewing[{{ $pic->id }}]" class="form-control text-end actual_qty_sewing" value="{{ $pic->actual_qty_sewing ?? '0.00' }}"></td>
                            <td><input type="number" step="0.01" name="bs_a_qty_sewing[{{ $pic->id }}]" class="form-control text-end bs_a_qty_sewing" value="{{ $pic->bs_a_qty_sewing ?? '0.00' }}"></td>
                            <td><input type="number" step="0.01" name="bs_b_qty_sewing[{{ $pic->id }}]" class="form-control text-end bs_b_qty_sewing" value="{{ $pic->bs_b_qty_sewing ?? '0.00' }}"></td>
                            <td><input type="number" step="0.01" name="bs_c_qty_sewing[{{ $pic->id }}]" class="form-control text-end bs_c_qty_sewing" value="{{ $pic->bs_c_qty_sewing ?? '0.00' }}"></td>
                            <td><input type="number" step="0.01" name="majun_gram_sewing[{{ $pic->id }}]" class="form-control text-end majun_gram_sewing" value="{{ $pic->majun_gram_sewing ?? '0.00' }}"></td>
                        </tr>
                        @endforeach
                        <tr class="fw-bold text-center table-secondary" id="totalRow">
                            <td colspan="6" class="text-end"><strong>Total:</strong></td>
                            <td><input type="text" id="total_actual_qty_sewing" name="total_actual_qty_sewing" class="form-control text-end fw-bold" readonly></td>
                            <td><input type="text" id="total_bs_a_qty_sewing" name="total_bs_a_qty_sewing" class="form-control text-end fw-bold" readonly></td>
                            <td><input type="text" id="total_bs_b_qty_sewing" name="total_bs_b_qty_sewing" class="form-control text-end fw-bold" readonly></td>
                            <td><input type="text" id="total_bs_c_qty_sewing" name="total_bs_c_qty_sewing" class="form-control text-end fw-bold" readonly></td>
                            <td><input type="text" id="total_majun_gram_sewing" name="total_majun_gram_sewing" class="form-control text-end fw-bold" readonly></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <a href="{{ url('/admin/sewing_show') }}" class="btn btn-success"><i class="fa fa-undo"></i> Kembali</a>
        <button type="button" id="addRow" class="btn btn-warning"><i class="fa fa-plus"></i> Tambah Data</button>
        <button type="submit" class="btn btn-primary"><i class="fa fa-pen"></i> Update</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("btnSelesaikanSewing").addEventListener("click", function () {
        document.getElementById("formSewing").style.display = "block";
    });

    function calculateTotals() {
        let totalActual = 0, totalA = 0, totalB = 0, totalC = 0, totalMajun = 0;
        document.querySelectorAll('.actual_qty_sewing').forEach(el => totalActual += parseFloat(el.value) || 0);
        document.querySelectorAll('.bs_a_qty_sewing').forEach(el => totalA += parseFloat(el.value) || 0);
        document.querySelectorAll('.bs_b_qty_sewing').forEach(el => totalB += parseFloat(el.value) || 0);
        document.querySelectorAll('.bs_c_qty_sewing').forEach(el => totalC += parseFloat(el.value) || 0);
        document.querySelectorAll('.majun_gram_sewing').forEach(el => totalMajun += parseFloat(el.value) || 0);

        document.getElementById("total_actual_qty_sewing").value = totalActual.toFixed(2);
        document.getElementById("total_bs_a_qty_sewing").value = totalA.toFixed(2);
        document.getElementById("total_bs_b_qty_sewing").value = totalB.toFixed(2);
        document.getElementById("total_bs_c_qty_sewing").value = totalC.toFixed(2);
        document.getElementById("total_majun_gram_sewing").value = totalMajun.toFixed(2);
    }

    document.querySelectorAll('.actual_qty_sewing, .bs_a_qty_sewing, .bs_b_qty_sewing, .bs_c_qty_sewing, .majun_gram_sewing')
        .forEach(el => el.addEventListener('input', calculateTotals));

    calculateTotals();
});
</script>
@endpush
