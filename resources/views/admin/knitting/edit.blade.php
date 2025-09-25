@extends('layouts.app')

@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Ups! Data tidak valid:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
        </ul>
    </div>
    @endif

    <div class="mb-13 text-center">
        <h1 class="mb-3">Ubah Proses Knitting</h1>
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
            <label for="">Tanggal Mulai Knitting :</label>
            <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($order->knitting_start_date)->translatedFormat('l, d F Y') }}" readonly>
        </div>
        <div class="col">
            <label for="">Perkiraan Tanggal Selesai Knitting :</label>
            <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($order->knitting_end_date)->translatedFormat('l, d F Y') }}" readonly>
        </div>
    </div>

    <br>


    <div style="display: flex; justify-content: center; margin-top: 20px;">
        <button id="btnSelesaikanKnitting" class="btn btn-primary">Proses Knitting</button>
    </div>

    <form id="formKnitting" action="{{ route('knitting.simpan') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="production_plan_id" value="{{ $order->production_plan_id }}">
        <input type="hidden" name="work_order_code" value="{{ $order->work_order_code }}">
        <input type="hidden" name="row_id" value="{{ $planMachine->id ?? '' }}">
        <input type="hidden" name="plan_id" value="{{ $plans[0]->plan_id }}">
        <input type="hidden" name="work_order_id" value="{{ $order->id }}">
        <input type="hidden" name="machine_id" value="{{ $plans[0]->machine_id }}">

        <div>
            <table class="table table-bordered mt-3">
                <thead style="background-color: #198754; color: white;">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">SPK</th>
                        <th class="text-center">PIC</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Ukuran</th>
                        <th class="text-center">Target</th>
                        <th class="text-center">Tanggal Inputan</th>
                        <th class="text-center">Check In</th>
                        <th class="text-center">Check Out</th>
                        <th class="text-center">Actual Qty</th>
                        <th class="text-center">BS A Qty</th>
                        <th class="text-center">BS B Qty</th>
                        <th class="text-center">BS C Qty</th>
                        <th class="text-center">Majun Gram</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td>{{ $order->manufacturePlan->code ?? 'Tidak Ada SPK' }}</td>
                        <td>{{ auth()->user()->name }}</td>
                        <td>{{ $order->manufacturePlan->status ?? 'Tidak Ada Status' }}</td>
                        <td class="text-center align-middle">
                            @php
                            $product_id = $order->details->first()->id_product ?? null;
                            $ukuran = $productSizes[$product_id] ?? 'N/A';
                            @endphp
                            {{ $ukuran }}
                        </td>
                        <td><input type="number" class="form-control" name="total_qty_plan" value="{{ $order->total_qty_plan }}" readonly></td>
                        <td><input type="date" class="form-control" name="tanggal_knitting" value="{{ old('tanggal_knitting', date('Y-m-d')) }}" required readonly></td>
                        <td><input type="time" class="form-control" id="check_in_knitting" name="check_in_knitting" value="{{ old('check_in_knitting') }}" required readonly></td>
                        <td><input type="time" class="form-control" id="check_out_knitting" name="check_out_knitting" value="{{ old('check_out_knitting') }}" required readonly></td>
                        <td><input type="number" step="0.01" name="actual_qty_knitting" class="form-control text-end actual_qty_knitting" placeholder="0.00" value="{{ old('actual_qty_knitting') }}"></td>
                        <td><input type="number" step="0.01" name="bs_a_qty" class="form-control text-end bs_a_qty" placeholder="0.00" value="{{ old('bs_a_qty') }}"></td>
                        <td><input type="number" step="0.01" name="bs_b_qty" class="form-control text-end bs_b_qty" placeholder="0.00" value="{{ old('bs_b_qty') }}"></td>
                        <td><input type="number" step="0.01" name="bs_c_qty" class="form-control text-end bs_c_qty" placeholder="0.00" value="{{ old('bs_c_qty') }}"></td>
                        <td><input type="number" step="0.01" name="majun_gram" class="form-control text-end majun_gram" placeholder="0.00" value="{{ old('majun_gram') }}"></td>
                    </tr>
                    <tr class="fw-bold text-center table-secondary">
                        <td colspan="9" class="text-end"><strong>Total:</strong></td>
                        <td><input type="text" id="total_actual_qty_knitting" name="total_actual_qty_knitting" class="form-control text-end fw-bold" readonly></td>
                        <td><input type="text" id="total_bs_a_qty" name="total_bs_a_qty" class="form-control text-end fw-bold" readonly></td>
                        <td><input type="text" id="total_bs_b_qty" name="total_bs_b_qty" class="form-control text-end fw-bold" readonly></td>
                        <td><input type="text" id="total_bs_c_qty" name="total_bs_c_qty" class="form-control text-end fw-bold" readonly></td>
                        <td><input type="text" id="total_majun_gram" name="total_majun_gram" class="form-control text-end fw-bold" readonly></td>
                    </tr>
                </tbody>
            </table>

            <a href="{{ url('/admin/knitting_show') }}" class="btn btn-success"><i class="fa fa-undo"></i> Kembali </a>
            <button type="submit" class="btn btn-primary"><i class="fa fa-plus"></i> Simpan </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById("btnSelesaikanKnitting").addEventListener("click", function() {
            document.getElementById("formKnitting").style.display = "block";
            this.style.display = "none";

            const now = new Date();
            const timeNow = now.toTimeString().substring(0, 5);
            document.getElementById('check_in_knitting').value = timeNow;
        });

        document.getElementById("formKnitting").addEventListener("submit", function(e) {
            const now = new Date();
            const timeNow = now.toTimeString().substring(0, 5);
            document.getElementById('check_out_knitting').value = timeNow;
        });

        function calculateTotal(className, totalId) {
            let total = 0;
            document.querySelectorAll("." + className).forEach(input => {
                total += parseFloat(input.value) || 0;
            });
            document.getElementById(totalId).value = total.toFixed(2);
        }

        const qtyFields = ["actual_qty_knitting", "bs_a_qty", "bs_b_qty", "bs_c_qty", "majun_gram"];

        qtyFields.forEach(field => {
            document.querySelector(`.${field}`).addEventListener('input', function() {
                calculateTotal(field, `total_${field}`);
            });
        });

        document.querySelector('.tanggal-knitting').value = new Date().toISOString().split('T')[0];
    });

</script>

@endsection
