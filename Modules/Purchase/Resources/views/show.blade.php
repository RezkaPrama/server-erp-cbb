@extends('layouts.app')
@section('title')Pengajuan Pembelian Bahan Baku @endsection
@section('subtitle')Lihat Pembelian Bahan Baku @endsection
@section('menuUtama')Manufacture @endsection
@section('menuItem')Pembelian @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
<style>
    .text-excess {
        color: #0d9c45 !important;
        font-weight: bold;
    }
    .text-shortage {
        color: #dc3545 !important;
        font-weight: bold;
    }
</style>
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
                                <h3 class="card-title">Detail - PO #{{ $purchase->reference }}</h3>
                                <div class="card-toolbar">
                                    <span class="badge badge-primary">{{ $purchase->status }}</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <table class="table table-borderless">
                                            <tr>
                                                <th width="30%">Supplier</th>
                                                <td>: {{ $purchase->supplier_name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Tanggal</th>
                                                <td>: {{ $purchase->date }}</td>
                                            </tr>
                                            @if($purchase->status == 'received')
                                            <tr>
                                                <th>Tanggal Penerimaan</th>
                                                <td>: {{ $purchase->date_received }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <th>Total</th>
                                                <td>: Rp {{ number_format($purchase->total_amount) }}</td>
                                            </tr>
                                            @if($purchase->has_difference && isset($purchase->original_total_amount))
                                            <tr>
                                                <th>Total Original</th>
                                                <td>: Rp {{ number_format($purchase->original_total_amount) }}</td>
                                            </tr>
                                            <tr>
                                                <th>Selisih</th>
                                                @php
                                                    $diff = $purchase->total_amount - $purchase->original_total_amount;
                                                @endphp
                                                <td class="{{ $diff > 0 ? 'text-excess' : 'text-shortage' }}">
                                                    : Rp {{ number_format(abs($diff)) }} 
                                                    ({{ $diff > 0 ? 'Kelebihan' : 'Kekurangan' }})
                                                </td>
                                            </tr>
                                            @endif
                                        </table>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="thead-dark">
                                            <tr class="bg-dark text-white">
                                                <th class="text-center">Bahan Baku</th>
                                                <th class="text-center">Tipe</th>
                                                <th class="text-center">Harga</th>
                                                <th class="text-center">Qty Pesanan</th>
                                                @if($purchase->status == 'received')
                                                <th class="text-center">Qty Diterima</th>
                                                <th class="text-center">Selisih</th>
                                                @endif
                                                <th class="text-center">Jml Cones</th>
                                                <th class="text-center">Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($purchase->purchaseDetails as $detail)
                                            <tr>
                                                <td class="text-center">{{ $detail->product_name }}</td>
                                                <td class="text-center">{{ $detail->product_code }}</td>
                                                <td class="text-end">Rp {{ number_format($detail->price) }}</td>
                                                <td class="text-center">{{ $detail->quantity }}</td>
                                                @if($purchase->status == 'received')
                                                <td class="text-center">{{ $detail->received_quantity ?? $detail->quantity }}</td>
                                                <td class="text-center">
                                                    @php
                                                        $diff = isset($detail->received_quantity) ? 
                                                                $detail->received_quantity - $detail->quantity : 0;
                                                    @endphp
                                                    @if($diff != 0)
                                                        <span class="{{ $diff > 0 ? 'text-excess' : 'text-shortage' }}">
                                                            {{ $diff > 0 ? '+' : '' }}{{ $diff }}
                                                        </span>
                                                    @else
                                                        0
                                                    @endif
                                                </td>
                                                @endif
                                                <td class="text-end"><span class="badge-light-info">{{ number_format($detail->cones_quantity, 0) }} cones</span></td>
                                                <td class="text-end">Rp {{ number_format($detail->sub_total) }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="fw-bold">
                                                <td colspan="{{ $purchase->status == 'received' ? '6' : '4' }}" class="text-end">Total:</td>
                                                <td class="text-end">Rp {{ number_format($purchase->total_amount) }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                @if($purchase->note)
                                <div class="card mt-4">
                                    <div class="card-header">
                                        <h4 class="card-title">Catatan</h4>
                                    </div>
                                    <div class="card-body">
                                        {!! nl2br(e($purchase->note)) !!}
                                    </div>
                                </div>
                                @endif

                                <div class="text-end mt-4">
                                    <a href="{{ route('purchases.index') }}" class="btn btn-primary">
                                        Kembali <i class="bi bi-back"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection