@extends('layouts.app')
@section('content')
<div class="modal-body scroll-y px-10 px-lg-15 pt-0 pb-15">

    <div class="mb-13 text-center">
        <h1 class="mb-3">Detail Proses QC</h1>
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
            <label for="">Tanggal Mulai QC :</label>
            <input type="text" class="form-control"
                   value="{{ \Carbon\Carbon::parse($workOrder->qc_start_date)->translatedFormat('l, d F Y') }}"
                   readonly>
        </div>
        <div class="col">
            <label for="">Perkiraan Tanggal Selesai QC :</label>
            <input type="text" class="form-control"
                   value="{{ \Carbon\Carbon::parse($workOrder->qc_end_date)->translatedFormat('l, d F Y') }}"
                   readonly>
        </div>
    </div>

    <br>

    {{-- Tabel hasil proses QC --}}
    <table class="table table-bordered mt-3">
        <thead style="background-color: #198754; color: white;">
            <tr class="text-center">
                <th>No</th>
                <th>SPK</th>
                <th>PIC</th>
                <th>Status</th>
                <th>Ukuran</th>
                <th>Actual Qty QC</th>
                <th>BS A Qty QC</th>
                <th>BS B Qty QC</th>
                <th>BS C Qty QC</th>
                <th>Majun Gram QC</th>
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
                    <td class="text-center align-middle">
                        <input type="text" class="form-control border-0 border-bottom text-center"
                               value="{{ number_format($pic->actual_qty_qc ?? 0, 2) }}" readonly>
                    </td>
                    <td class="text-center align-middle">
                        <input type="text" class="form-control border-0 border-bottom text-center"
                               value="{{ number_format($pic->bs_a_qty_qc ?? 0, 2) }}" readonly>
                    </td>
                    <td class="text-center align-middle">
                        <input type="text" class="form-control border-0 border-bottom text-center"
                               value="{{ number_format($pic->bs_b_qty_qc ?? 0, 2) }}" readonly>
                    </td>
                    <td class="text-center align-middle">
                        <input type="text" class="form-control border-0 border-bottom text-center"
                               value="{{ number_format($pic->bs_c_qty_qc ?? 0, 2) }}" readonly>
                    </td>
                    <td class="text-center align-middle">
                        <input type="text" class="form-control border-0 border-bottom text-center"
                               value="{{ number_format($pic->majun_gram_qc ?? 0, 2) }}" readonly>
                    </td>
                </tr>
            @endforeach

            <tr class="fw-bold table-secondary text-center align-middle" style="border-bottom: 2px solid #000;">
                <td colspan="5" class="text-end"><strong>Total QC:</strong></td>
                <td class="text-center align-middle">
                    {{ number_format($workOrder->total_actual_qty_qc ?? 0, 2) }}
                </td>
                <td class="text-center align-middle">
                    {{ number_format($workOrder->total_bs_a_qty_qc ?? 0, 2) }}
                </td>
                <td class="text-center align-middle">
                    {{ number_format($workOrder->total_bs_b_qty_qc ?? 0, 2) }}
                </td>
                <td class="text-center align-middle">
                    {{ number_format($workOrder->total_bs_c_qty_qc ?? 0, 2) }}
                </td>
                <td class="text-center align-middle">
                    {{ number_format($workOrder->total_majun_gram_qc ?? 0, 2) }}
                </td>
            </tr>
        </tbody>
    </table>

    <div style="display: flex; justify-content: center; margin-top: 20px;">
        <a href="{{ url('/admin/qc_show') }}" class="btn btn-success">
            <i class="fa fa-undo"></i> Kembali
        </a>
    </div>

</div>
@endsection
