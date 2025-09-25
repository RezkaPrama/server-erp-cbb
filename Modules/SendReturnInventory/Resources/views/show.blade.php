@extends('layouts.app')
@section('title')Retur Pengiriman @endsection
@section('subtitle')Detail Retur Pengiriman @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Pengiriman @endsection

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
                                <h3 class="card-title">Detail - PO #{{ $sendReturn->no_faktur }}</h3>
                                <div class="card-toolbar">
                                    {{-- <span class="badge badge-primary">{{ $send->status }}</span> --}}
                                    <a href="#" class="btn btn-icon btn-success me-2"><i class="bi bi-download"></i></a>
                                    <a href="{{ route('admin.send-return.print', $sendReturn->id) }}" class="btn btn-icon btn-danger me-2 disabled"><i class="bi bi-printer"></i></a>

                                </div>
                            </div>
                            <div class="card-body">

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="30%">Tanggal</th>
                                                <td>: {{ $sendReturn->tgl_faktur }}</td>
                                            </tr>
                                            <tr>
                                                <th>No Faktur</th>
                                                <td>: {{ $sendReturn->no_faktur }}</td>
                                            </tr>
                                            <tr>
                                                <th>No PO</th>
                                                <td>: {{ $sendReturn->no_po }}</td>
                                            </tr>
                                            <tr>
                                                <th>Sales</th>
                                                <td>: {{ $sendReturn->employee->nama }}</td>
                                            </tr>
                                            <tr>
                                                <th>J. Trans</th>
                                                <td>: {{ $sendReturn->j_transaksi }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <h5>Kepada Yth,</h5>
                                        <strong>{{ $sendReturn->customer->nama }}</strong><br>
                                        {{ $sendReturn->customer->alamat }}<br>
                                        <strong>{{ $sendReturn->id_cust }}</strong>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        {{-- <thead class="table-light"> --}}
                                        <thead class="thead-dark">
                                            <tr class="bg-dark text-white">
                                                <th class="text-center">Barcode</th>
                                                <th class="text-center">Artikel</th>
                                                <th class="text-center">Qty (Pack)</th>
                                                <th class="text-center">Harga</th>
                                                <th class="text-center">Jumlah (Pack)</th>
                                                <th class="text-center">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($sendReturn->details as $detail)
                                            <tr>
                                                <td class="text-center">{{ $detail->barcode }}</td>
                                                <td class="text-center">{{ $detail->product_name }}</td>
                                                <td class="text-center">{{ $detail->qty }}</td>
                                                <td class="text-end">{{ moneyFormat($detail->price_pack) }}</td>
                                                <td class="text-center">{{ $detail->quantity_pack }}</td>
                                                <td class="text-end">{{ moneyFormat($detail->sub_total) }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="row justify-content-md-end">
                                    <div class="col-md-4">
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <tr>
                                                    <th>Hpp </th>
                                                    <td id="hpp-amount">(+) {{ moneyFormat($sendReturn->hpp_amount) }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Bruto</th>
                                                    <td id="bruto-amount">(+) {{ moneyFormat($sendReturn->bruto_amount) }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Diskon 1 <span class="badge badge-success fs-base">
                                                            <span class="svg-icon svg-icon-5 svg-icon-white ms-n1" id="discount_percentage_disp"></span>{{ $sendReturn->discount_percentage }} %</span></th>
                                                    <td id="discount-amount">(-) {{ moneyFormat($sendReturn->discount_amount) }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Diskon 2 <span class="badge badge-success fs-base">
                                                            <span class="svg-icon svg-icon-5 svg-icon-white ms-n1" id="discount_percentage_disp2"></span>{{ $sendReturn->discount_percentage_2 }} %</span></th>
                                                    <td id="discount-amount2">(-) {{ moneyFormat($sendReturn->discount_amount_2) }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Diskon 3 <span class="badge badge-success fs-base">
                                                            <span class="svg-icon svg-icon-5 svg-icon-white ms-n1" id="discount_percentage_disp3"></span>{{ $sendReturn->discount_percentage_3 }} %</span></th>
                                                    <td id="discount-amount3">(-) {{ moneyFormat($sendReturn->discount_amount_3) }}</td>
                                                </tr>
                                                <tr>
                                                    <th>Netto</th>
                                                    <td id="netto-amount">{{ moneyFormat($sendReturn->netto_amount) }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end mt-4">
                                    <a href="{{ route('send-return.index') }}" class="btn btn-primary">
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
