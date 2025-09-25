@extends('layouts.app')

@section('styles')
<style>
    .table-responsive {
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch;
    }

    #lipatanTable {
        min-width: 1200px;
        width: 100%;
        table-layout: auto;
    }

    #lipatanTable thead th {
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
        <h1 class="mb-3">Perbaharui Proses Lipatan</h1>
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
            <label for="">Tanggal Mulai Lipatan :</label>
            <input type="text" class="form-control"
                value="{{ \Carbon\Carbon::parse($order->lipatan_start_date)->translatedFormat('l, d F Y') ?? '-' }}"
                readonly>
        </div>
        <div class="col">
            <label for="">Perkiraan Tanggal Selesai Lipatan :</label>
            <input type="text" class="form-control"
                value="{{ \Carbon\Carbon::parse($order->lipatan_end_date)->translatedFormat('l, d F Y') ?? '-' }}"
                readonly>
        </div>
    </div>

    <br>

    <div style="display: flex; justify-content: center; margin-top: 20px;">
        <button id="btnSelesaikanLipatan" class="btn btn-primary">Proses Lipatan</button>
    </div>

    <form id="formLipatan" action="{{ route('lipatan.proses') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="production_plan_id" value="{{ $order->production_plan_id ?? '' }}">
        <input type="hidden" name="work_order_id" value="{{ $order->id ?? '' }}">
        <input type="hidden" name="work_order_code" value="{{ $order->work_order_code ?? '' }}">

        <div class="table-responsive">
            <table class="table table-bordered mt-3" id="lipatanTable">
                <thead style="background-color: #198754; color: white;">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">SPK</th>
                        <th class="text-center">PIC</th>
                        <th class="text-center">Tanggal Lipatan</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Ukuran</th>
                        <th class="text-center">Actual Qty Lipatan</th>
                        <th class="text-center">BS A Qty Lipatan</th>
                        <th class="text-center">BS B Qty Lipatan</th>
                        <th class="text-center">BS C Qty Lipatan</th>
                        <th class="text-center">Majun Gram Lipatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->planMachines->where('work_order_id', $order->id) as $index => $pic)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $order->manufacturePlan->code ?? 'Tidak Ada SPK' }}</td>
                        <td>
                            <input type="hidden" name="plan_machine_id[]" value="{{ $pic->id }}">
                            <input type="text" name="pic_lipatan[{{ $pic->id }}]" class="form-control"
                                value="{{ $pic->pic_lipatan ?? '-' }}">
                        </td>
                        <td>
                            <input type="date" class="form-control" name="tanggal_lipatan[{{ $pic->id }}]"
                                value="{{ $pic->tanggal_lipatan ?? '' }}">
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
                        <td><input type="number" step="0.01" name="actual_qty_lipatan[{{ $pic->id }}]" class="form-control text-end actual_qty_lipatan" value="{{ $pic->actual_qty_lipatan ?? '0.00' }}"></td>
                        <td><input type="number" step="0.01" name="bs_a_qty_lipatan[{{ $pic->id }}]" class="form-control text-end bs_a_qty_lipatan" value="{{ $pic->bs_a_qty_lipatan ?? '0.00' }}"></td>
                        <td><input type="number" step="0.01" name="bs_b_qty_lipatan[{{ $pic->id }}]" class="form-control text-end bs_b_qty_lipatan" value="{{ $pic->bs_b_qty_lipatan ?? '0.00' }}"></td>
                        <td><input type="number" step="0.01" name="bs_c_qty_lipatan[{{ $pic->id }}]" class="form-control text-end bs_c_qty_lipatan" value="{{ $pic->bs_c_qty_lipatan ?? '0.00' }}"></td>
                        <td><input type="number" step="0.01" name="majun_gram_lipatan[{{ $pic->id }}]" class="form-control text-end majun_gram_lipatan" value="{{ $pic->majun_gram_lipatan ?? '0.00' }}"></td>
                    </tr>
                    @endforeach
                    <tr class="fw-bold text-center table-secondary" id="totalRow">
                        <td colspan="6" class="text-end"><strong>Total:</strong></td>
                        <td><input type="text" id="total_actual_qty_lipatan" name="total_actual_qty_lipatan" class="form-control text-end fw-bold" readonly></td>
                        <td><input type="text" id="total_bs_a_qty_lipatan" name="total_bs_a_qty_lipatan" class="form-control text-end fw-bold" readonly></td>
                        <td><input type="text" id="total_bs_b_qty_lipatan" name="total_bs_b_qty_lipatan" class="form-control text-end fw-bold" readonly></td>
                        <td><input type="text" id="total_bs_c_qty_lipatan" name="total_bs_c_qty_lipatan" class="form-control text-end fw-bold" readonly></td>
                        <td><input type="text" id="total_majun_gram_lipatan" name="total_majun_gram_lipatan" class="form-control text-end fw-bold" readonly></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <a href="{{ url('/admin/lipatan_show') }}" class="btn btn-success"><i class="fa fa-undo"></i> Kembali</a>
        <button type="button" id="addRow" class="btn btn-warning"><i class="fa fa-plus"></i> Tambah Data</button>
        <button type="submit" class="btn btn-primary"><i class="fa fa-pen"></i> Update</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("btnSelesaikanLipatan").addEventListener("click", function () {
        document.getElementById("formLipatan").style.display = "block";
    });

    function calculateTotals() {
        let totalActual = 0, totalA = 0, totalB = 0, totalC = 0, totalMajun = 0;
        document.querySelectorAll('.actual_qty_lipatan').forEach(el => totalActual += parseFloat(el.value) || 0);
        document.querySelectorAll('.bs_a_qty_lipatan').forEach(el => totalA += parseFloat(el.value) || 0);
        document.querySelectorAll('.bs_b_qty_lipatan').forEach(el => totalB += parseFloat(el.value) || 0);
        document.querySelectorAll('.bs_c_qty_lipatan').forEach(el => totalC += parseFloat(el.value) || 0);
        document.querySelectorAll('.majun_gram_lipatan').forEach(el => totalMajun += parseFloat(el.value) || 0);

        document.getElementById("total_actual_qty_lipatan").value = totalActual.toFixed(2);
        document.getElementById("total_bs_a_qty_lipatan").value = totalA.toFixed(2);
        document.getElementById("total_bs_b_qty_lipatan").value = totalB.toFixed(2);
        document.getElementById("total_bs_c_qty_lipatan").value = totalC.toFixed(2);
        document.getElementById("total_majun_gram_lipatan").value = totalMajun.toFixed(2);
    }

    document.querySelectorAll('.actual_qty_lipatan, .bs_a_qty_lipatan, .bs_b_qty_lipatan, .bs_c_qty_lipatan, .majun_gram_lipatan')
        .forEach(el => el.addEventListener('input', calculateTotals));

    calculateTotals();
});
</script>
@endpush
