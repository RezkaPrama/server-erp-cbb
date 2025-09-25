@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">

    <div class="mb-13 text-center">
        <h1 class="mb-3">Ubah Proses QC</h1>
    </div>

    <div class="row">
        <div class="col-6">
            <label for="">Kode :</label>
            <input type="text" class="form-control" value="{{ $order->work_order_code }}" readonly>
        </div>

        <div class="col-6">
            <label for="">Nama Produk :</label>
            @if ($order->details->isNotEmpty())
            @foreach ($order->details as $detail)
                <input type="text" class="form-control" value="{{ $detail->product_name }}" readonly>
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
                   value="{{ \Carbon\Carbon::parse($order->qc_start_date)->translatedFormat('l, d F Y') }}" 
                   readonly>
        </div>
        <div class="col">
            <label for="">Perkiraan Tanggal Selesai QC :</label>
            <input type="text" class="form-control" 
                   value="{{ \Carbon\Carbon::parse($order->qc_end_date)->translatedFormat('l, d F Y') }}" 
                   readonly>
        </div>
    </div>

    <br>

    <div style="display: flex; justify-content: center; margin-top: 20px;">
        <button id="btnSelesaikanQc" class="btn btn-primary">Proses QC</button>
    </div>

    <form id="formQc" action="{{ route('qc.simpan') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="production_plan_id" value="{{ $order->production_plan_id }}">
        <input type="hidden" name="work_order_code" value="{{ $order->work_order_code }}">
    
        <div>
            <table class="table table-bordered mt-3">
                <thead style="background-color: #198754; color: white;">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">SPK</th>
                        <th class="text-center">PIC</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Ukuran</th>
                        <th class="text-center">Actual Qty QC</th>
                        <th class="text-center">BS A Qty QC</th>
                        <th class="text-center">BS B Qty QC</th>
                        <th class="text-center">BS C Qty QC</th>
                        <th class="text-center">Majun Gram QC</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->planMachines->take(3) as $index => $pic)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $order->manufacturePlan->code ?? 'Tidak Ada SPK' }}</td>
                        <td>
                            <input type="text" name="pic_qc[{{ $pic->id }}]" class="form-control" placeholder="Nama PIC QC" value="{{ $pic->pic }}">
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
                            {{ $ukuran }}
                        </td>
                        <td><input type="number" step="0.01" name="actual_qty_qc[{{ $pic->id }}]" class="form-control text-end actual_qty_qc" placeholder="0.00"></td>
                        <td><input type="number" step="0.01" name="bs_a_qty_qc[{{ $pic->id }}]" class="form-control text-end bs_a_qty_qc" placeholder="0.00"></td>
                        <td><input type="number" step="0.01" name="bs_b_qty_qc[{{ $pic->id }}]" class="form-control text-end bs_b_qty_qc" placeholder="0.00"></td>
                        <td><input type="number" step="0.01" name="bs_c_qty_qc[{{ $pic->id }}]" class="form-control text-end bs_c_qty_qc" placeholder="0.00"></td>
                        <td><input type="number" step="0.01" name="majun_gram_qc[{{ $pic->id }}]" class="form-control text-end majun_gram_qc" placeholder="0.00"></td>
                    </tr>
                    @endforeach
    
                    <tr class="fw-bold text-center table-secondary">
                        <td colspan="5" class="text-end"><strong>Total:</strong></td>
                        <td><input type="text" id="total_actual_qty_qc" name="total_actual_qty_qc" class="form-control text-end fw-bold" readonly></td>
                        <td><input type="text" id="total_bs_a_qty_qc" name="total_bs_a_qty_qc" class="form-control text-end fw-bold" readonly></td>
                        <td><input type="text" id="total_bs_b_qty_qc" name="total_bs_b_qty_qc" class="form-control text-end fw-bold" readonly></td>
                        <td><input type="text" id="total_bs_c_qty_qc" name="total_bs_c_qty_qc" class="form-control text-end fw-bold" readonly></td>
                        <td><input type="text" id="total_majun_gram_qc" name="total_majun_gram_qc" class="form-control text-end fw-bold" readonly></td>
                    </tr>
                </tbody>
            </table>
    
            <a href="{{ url('/admin/qc_show') }}" class="btn btn-success"><i class="fa fa-undo"></i> Kembali </a>
            <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Simpan </button>
        </div>
    </form>
    
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.getElementById("btnSelesaikanQc").addEventListener("click", function() {
        document.getElementById("formQc").style.display = "block";
        this.style.display = "none";
    });

    function calculateTotal(className, totalId) {
        let total = 0;
        document.querySelectorAll("." + className).forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        document.getElementById(totalId).value = total.toFixed(2);
    }

    document.querySelectorAll("input[type=number]").forEach(input => {
        input.addEventListener("input", function() {
            calculateTotal("actual_qty_qc", "total_actual_qty_qc");
            calculateTotal("bs_a_qty_qc", "total_bs_a_qty_qc");
            calculateTotal("bs_b_qty_qc", "total_bs_b_qty_qc");
            calculateTotal("bs_c_qty_qc", "total_bs_c_qty_qc");
            calculateTotal("majun_gram_qc", "total_majun_gram_qc");
        });
    });
});
</script>
@endsection
