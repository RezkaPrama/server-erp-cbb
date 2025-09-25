@extends('layouts.app')
@section('title')Retur Penerimaan Gudang Jadi @endsection
@section('subtitle')Lihat Retur Penerimaan Gudang Jadi (Manual) @endsection
@section('menuUtama')Inventory @endsection
@section('menuItem')Penerimaan @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
@endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Toolbar-->
            @include('partials.toolbar')
            <!--end::Toolbar-->

            <div class="content d-flex flex-column flex-column-fluid">
                <div class="post d-flex flex-column-fluid">
                    <div class="container-xxl">
                        <div class="card shadow-lg card-dashed">
                            <div class="card-header">
                                <h3 class="card-title">Detail - No Retur Penerimaan #{{ $receivingReturn->no_retur_penerimaan }}</h3>
                                <div class="card-toolbar">
                                    {{-- <span class="badge badge-primary">{{ $send->status }}</span> --}}
                                    <a href="#" class="btn btn-icon btn-success me-2"><i class="bi bi-download"></i></a>
                                    {{-- <a href="{{ route('admin.send-manual.print', $send->id) }}" class="btn btn-icon btn-danger me-2"><i class="bi bi-printer"></i></a> --}}
                                    
                                </div>
                            </div>
                            <div class="card-body">

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="30%">Tanggal</th>
                                                <td>: {{ $receivingReturn->tgl_retur_penerimaan }}</td>
                                            </tr>
                                            <tr>
                                                <th>No Retur Penerimaan</th>
                                                <td>: {{ $receivingReturn->no_retur_penerimaan }}</td>
                                            </tr>
                                            {{-- <tr>
                                                <th>No PO</th>
                                                <td>: {{ $receivingReturn->no_po }}</td>
                                            </tr> --}}
                                            {{-- <tr>
                                                <th>Sales</th>
                                                <td>: {{ $receivingReturn->employee->nama }}</td>
                                            </tr> --}}
                                            <tr>
                                                <th>No Referensi</th>
                                                <td>: {{ $receivingReturn->noreferensi }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                    {{-- <div class="col-md-6 text-end">
                                        <h5>Kepada Yth,</h5>
                                        <strong>{{ $receivingReturn->customer->nama }}</strong><br>
                                        {{ $receivingReturn->customer->alamat }}<br>
                                        <strong>{{ $receivingReturn->id_cust }}</strong>
                                    </div> --}}
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        {{-- <thead class="table-light"> --}}
                                        <thead class="thead-dark">
                                            <tr class="bg-dark text-white">
                                                <th class="text-center">Barcode</th>
                                                <th class="text-center">Artikel</th>
                                                <th class="text-center">Qty</th>
                                                <th class="text-center">Harga</th>
                                                <th class="text-center">Jumlah (Pack)</th>
                                                <th class="text-center">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($receivingReturn->details as $detail)
                                            <tr>
                                                <td class="text-center">{{ $detail->barcode }}</td>
                                                <td class="text-center">{{ $detail->product_name }}</td>
                                                <td class="text-center">{{ $detail->product->quantity }} Lusin </td>
                                                <td class="text-end">Rp {{ number_format($detail->price_pack) }}</td>
                                                <td class="text-center">{{ $detail->quantity_pack }} Pack</td>
                                                <td class="text-end">Rp {{ number_format($detail->sub_total) }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="fw-bold">
                                                <td colspan="4" class="text-end">Total:</td>
                                                <td class="text-center">{{ $receivingReturn->total_pack }}</td>
                                                <td style="display: none;"></td>
                                                <td class="text-end">{{ moneyFormat($receivingReturn->netto_amount) }}</td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <div class="row justify-content-md-end">
                                    <div class="col-md-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <tr style="display: none;">
                                                    <th>Hpp </th>
                                                    <td id="hpp-amount">(+) {{ moneyFormat($receivingReturn->hpp_amount) }}</td>
                                                </tr>
                                                <tr style="display: none;">
                                                    <th>Bruto</th>
                                                    <td id="bruto-amount">(+) {{ moneyFormat($receivingReturn->bruto_amount) }}</td>
                                                </tr>
                                                <tr style="display: none;">
                                                    <th>Diskon 1 <span class="badge badge-success fs-base">
                                                            <span class="svg-icon svg-icon-5 svg-icon-white ms-n1" id="discount_percentage_disp"></span>{{ $receivingReturn->discount_percentage }} %</span></th>
                                                    <td id="discount-amount">(-) {{ moneyFormat($receivingReturn->discount_amount) }}</td>
                                                </tr>
                                                <tr style="display: none;">
                                                    <th>Diskon 2 <span class="badge badge-success fs-base">
                                                            <span class="svg-icon svg-icon-5 svg-icon-white ms-n1" id="discount_percentage_disp2"></span>{{ $receivingReturn->discount_percentage_2 }} %</span></th>
                                                    <td id="discount-amount2">(-) {{ moneyFormat($receivingReturn->discount_amount_2) }}</td>
                                                </tr>
                                                <tr style="display: none;">
                                                    <th>Diskon 3 <span class="badge badge-success fs-base">
                                                            <span class="svg-icon svg-icon-5 svg-icon-white ms-n1" id="discount_percentage_disp3"></span>{{ $receivingReturn->discount_percentage_3 }} %</span></th>
                                                    <td id="discount-amount3">(-) {{ moneyFormat($receivingReturn->discount_amount_3) }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Total</th>
                                                    <td id="netto-amount">{{ moneyFormat($receivingReturn->netto_amount) }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end mt-4">
                                    <a href="{{ route('receipt-manual.index') }}" class="btn btn-primary">
                                        Kembali <i class="bi bi-back"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            @endsection
        </div>
    </div>
</div>
