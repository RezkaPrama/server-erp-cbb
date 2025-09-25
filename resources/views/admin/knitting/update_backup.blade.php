@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">
    
    <div class="mb-13 text-center">
        <h1 class="mb-3">Perbaharui Proses Knitting</h1>
    </div>
 
    <div class="row">
        <div class="col-6">
            <label for="">Kode :</label>
            <input type="text" class="form-control" value="{{ $workOrder->work_order_code }}" readonly>
        </div>

        <div class="col-6">
            <label for="">Nama Produk :</label>
            @if ($workOrder->details->isNotEmpty())
            @foreach ($workOrder->details as $detail)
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
            <label for="">Tanggal Mulai Knitting :</label>
            <input type="text" class="form-control" 
                   value="{{ \Carbon\Carbon::parse($workOrder->knitting_start_date)->translatedFormat('l, d F Y') }}" 
                   readonly>
        </div>
        <div class="col">
            <label for="">Perkiraan Tanggal Selesai Knitting :</label>
            <input type="text" class="form-control" 
                   value="{{ \Carbon\Carbon::parse($workOrder->knitting_end_date)->translatedFormat('l, d F Y') }}" 
                   readonly>
        </div>
    </div>
    
    <br>

    <div style="display: flex; justify-content: center; margin-top: 20px;">
        <button id="btnSelesaikanQc" class="btn btn-primary">Proses Knitting</button>
    </div>

    <form id="formQc" action="{{ route('knitting.proses', $workOrder->id) }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="production_plan_id" value="{{ $workOrder->production_plan_id }}">
        <input type="hidden" name="work_order_code" value="{{ $workOrder->work_order_code }}">
    
        <div>
            <table class="table table-bordered mt-3">
                <thead style="background-color: #198754; color: white;">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">SPK</th>
                        <th class="text-center">PIC</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Ukuran</th>
                        <th class="text-center">Actual Qty Knitting</th>
                        <th class="text-center">BS A Qty Knitting</th>
                        <th class="text-center">BS B Qty Knitting</th>
                        <th class="text-center">BS C Qty Knitting</th>
                        <th class="text-center">Majun Gram Knitting</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($workOrder->planMachines->take(3) as $index => $pic)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $workOrder->manufacturePlan->code ?? 'Tidak Ada SPK' }}</td>
                        <td>{{ $pic->pic }}</td>
                        <td>{{ $workOrder->manufacturePlan->status ?? 'Tidak Ada Status' }}</td>
                        <td class="text-center align-middle">
                            @php
                                $product_id = null;
                                if ($workOrder && $workOrder->details && $workOrder->details->count() > 0) {
                                    $product_id = $workOrder->details->first()->id_product;
                                }
                                
                                $ukuran = isset($productSizes[$product_id]) ? $productSizes[$product_id] : 'N/A';
                            @endphp
                            {{ $ukuran }}
                        </td>
                        <td>
                            <input type="number" step="0.01" 
                                name="actual_qty_knitting[{{ $pic->id }}]" 
                                class="form-control text-end actual_qty_knitting" 
                                placeholder="0.00" 
                                value="{{ old('actual_qty_knitting.' . $pic->id, $pic->actual_qty_knitting) }}">
                        </td>
                        <td>
                            <input type="number" step="0.01" 
                                name="bs_a_qty[{{ $pic->id }}]" 
                                class="form-control text-end bs_a_qty" 
                                placeholder="0.00" 
                                value="{{ old('bs_a_qty.' . $pic->id, $pic->bs_a_qty) }}">
                        </td>
                        <td>
                            <input type="number" step="0.01" 
                                name="bs_b_qty[{{ $pic->id }}]" 
                                class="form-control text-end bs_b_qty" 
                                placeholder="0.00" 
                                value="{{ old('bs_b_qty.' . $pic->id, $pic->bs_b_qty) }}">
                        </td>
                        <td>
                            <input type="number" step="0.01" 
                                name="bs_c_qty[{{ $pic->id }}]" 
                                class="form-control text-end bs_c_qty" 
                                placeholder="0.00" 
                                value="{{ old('bs_c_qty.' . $pic->id, $pic->bs_c_qty) }}">
                        </td>
                        <td>
                            <input type="number" step="0.01" 
                                name="majun_gram[{{ $pic->id }}]" 
                                class="form-control text-end majun_gram" 
                                placeholder="0.00" 
                                value="{{ old('majun_gram.' . $pic->id, $pic->majun_gram) }}">
                        </td>
                        
                    </tr>
                    @endforeach

                    <tr class="fw-bold text-center table-secondary">
                    <td colspan="5" class="text-end"><strong>Total:</strong></td>

                    <td>
                        <input type="text"
                            id="total_actual_qty"
                            name="total_actual_qty"
                            class="form-control text-end fw-bold"
                            value="{{ number_format($workOrder->total_actual_qty ?? 0, 2) }}"
                            readonly>
                    </td>

                    <td>
                        <input type="text"
                            id="total_bs_a_qty"
                            name="total_bs_a_qty"
                            class="form-control text-end fw-bold"
                            value="{{ number_format($workOrder->total_bs_a_qty ?? 0, 2) }}"
                            readonly>
                    </td>

                    <td>
                        <input type="text"
                            id="total_bs_b_qty"
                            name="total_bs_b_qty"
                            class="form-control text-end fw-bold"
                            value="{{ number_format($workOrder->total_bs_b_qty ?? 0, 2) }}"
                            readonly>
                    </td>

                    <td>
                        <input type="text"
                            id="total_bs_c_qty"
                            name="total_bs_c_qty"
                            class="form-control text-end fw-bold"
                            value="{{ number_format($workOrder->total_bs_c_qty ?? 0, 2) }}"
                            readonly>
                    </td>

                    <td>
                        <input type="text"
                            id="total_majun_gram"
                            name="total_majun_gram"
                            class="form-control text-end fw-bold"
                            value="{{ number_format($workOrder->total_majun_gram ?? 0, 2) }}"
                            readonly>
                    </td>
                </tr>

                    
                </tbody>
            </table>
    
            <a href="{{ url('/admin/knitting_show') }}" class="btn btn-success"><i class="fa fa-undo"></i> Kembali </a>
            <button type="submit" class="btn btn-primary"><i class="fa fa-pen"></i> Update </button>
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
    
        const qtyFields = ["actual_qty_knitting", "bs_a_qty", "bs_b_qty", "bs_c_qty", "majun_gram"];
        qtyFields.forEach(className => {
            document.querySelectorAll("." + className).forEach(input => {
                input.addEventListener("input", function() {
                    calculateTotal("actual_qty_knitting", "total_actual_qty");
                    calculateTotal("bs_a_qty", "total_bs_a_qty");
                    calculateTotal("bs_b_qty", "total_bs_b_qty");
                    calculateTotal("bs_c_qty", "total_bs_c_qty");
                    calculateTotal("majun_gram", "total_majun_gram");
                });
            });
        });
    });
    </script>
    
@endsection