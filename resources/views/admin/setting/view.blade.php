@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">

    <div class="mb-13 text-center">
        <h1 class="mb-3">Detail Proses Setting</h1>
    </div>

    {{-- Informasi Utama --}}
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <label><strong>Kode :</strong></label>
            <input type="text" class="form-control" value="{{ $workOrder->work_order_code }}" readonly>
        </div>

        <div class="col-md-6 mb-3">
            <label><strong>Nama Produk :</strong></label>
            @if ($workOrder->details->isNotEmpty())
                @foreach ($workOrder->details as $detail)
                    <input type="text" class="form-control mb-1" value="{{ $detail->product_name }}" readonly>
                @endforeach
            @else
                <input type="text" class="form-control" value="Tidak Ada Produk" readonly>
            @endif
        </div>
    </div>

    {{-- Tanggal --}}
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <label><strong>Tanggal Mulai Setting :</strong></label>
            <input type="text" class="form-control" 
                value="{{ \Carbon\Carbon::parse($workOrder->setting_start_date)->translatedFormat('l, d F Y') }}" readonly>
        </div>
        <div class="col-md-6 mb-3">
            <label><strong>Perkiraan Tanggal Selesai Setting :</strong></label>
            <input type="text" class="form-control" 
                value="{{ \Carbon\Carbon::parse($workOrder->setting_end_date)->translatedFormat('l, d F Y') }}" readonly>
        </div>
    </div>

    {{-- Tabel Plan Mesin --}}
    <div class="table-responsive">
        <table class="table table-bordered mt-3">
            <thead class="text-white text-center" style="background-color: #198754;">
                <tr>
                    <th>No</th>
                    <th>SPK</th>
                    <th>PIC</th>
                    <th>Ukuran</th>
                    <th>Target</th>
                    <th>Tanggal Setting</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Actual Qty</th>
                    <th>BS A</th>
                    <th>BS B</th>
                    <th>BS C</th>
                    <th>Majun Gram</th>
                </tr>
            </thead>
            <tbody>
                @if($mPlanMesin->count() > 0)
                    @foreach($mPlanMesin as $index => $value)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $value->workOrder->manufacturePlan->code ?? 'Tidak Ada SPK' }}</td>
                        <td>{{ $value->pic_setting }}</td>
                        <td class="text-center">
                            @php
                                $product_id = $workOrder->details->first()->id_product ?? null;
                                $ukuran = $productSizes[$product_id] ?? 'N/A';
                            @endphp
                            {{ $ukuran }}
                        </td>
                        <td><input type="number" class="form-control" name="total_qty_plan" value="{{ $workOrder->total_qty_plan }}" readonly></td>
                        <td class="text-center">
                            <input type="date" class="form-control" value="{{ $value->tanggal_setting }}" readonly>
                        </td>
                        <td><input type="time" class="form-control" value="{{ $value->check_in_setting }}" readonly></td>
                        <td><input type="time" class="form-control" value="{{ $value->check_out_setting }}" readonly></td>
                        <td><input type="text" class="form-control text-end" value="{{ number_format($value->actual_qty_setting ?? 0, 2) }}" readonly></td>
                        <td><input type="text" class="form-control text-end" value="{{ number_format($value->bs_a_qty_setting ?? 0, 2) }}" readonly></td>
                        <td><input type="text" class="form-control text-end" value="{{ number_format($value->bs_b_qty_setting ?? 0, 2) }}" readonly></td>
                        <td><input type="text" class="form-control text-end" value="{{ number_format($value->bs_c_qty_setting ?? 0, 2) }}" readonly></td>
                        <td><input type="text" class="form-control text-end" value="{{ number_format($value->majun_gram_setting ?? 0, 2) }}" readonly></td>
                    </tr>
                    @endforeach

                    {{-- Baris Total --}}
                    <tr class="fw-bold text-center table-secondary">
                        <td colspan="8" class="text-end"><strong>Total:</strong></td>
                        <td><input type="text" class="form-control text-end fw-bold" value="{{ number_format($total_actual_qty_setting ?? 0, 2) }}" readonly></td>
                        <td><input type="text" class="form-control text-end fw-bold" value="{{ number_format($total_bs_a_qty_setting ?? 0, 2) }}" readonly></td>
                        <td><input type="text" class="form-control text-end fw-bold" value="{{ number_format($total_bs_b_qty_setting ?? 0, 2) }}" readonly></td>
                        <td><input type="text" class="form-control text-end fw-bold" value="{{ number_format($total_bs_c_qty_setting ?? 0, 2) }}" readonly></td>
                        <td><input type="text" class="form-control text-end fw-bold" value="{{ number_format($total_majun_gram_setting ?? 0, 2) }}" readonly></td>
                    </tr>
                @else
                    <tr>
                        <td colspan="12" class="text-center">Tidak ada data yang cocok untuk user {{ auth()->user()->name }} atau data masih kosong.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    {{-- Tombol Kembali --}}
    <div class="text-center mt-4">
        <a href="{{ url('/admin/setting_show') }}" class="btn btn-success">
            <i class="fa fa-undo"></i> Kembali
        </a>
    </div>

</div>
@endsection
