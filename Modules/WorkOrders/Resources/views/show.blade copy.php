@extends('layouts.app')
@section('title')Knitting @endsection
@section('subtitle')Lihat Work Order @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Work Order @endsection

@section('content')
@include('partials.toolbar')

<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Detail Work Order</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-bordered">
                        <tr>
                            <th>Kode Work Order</th>
                            <td>{{ $workOrder->work_order_code }}</td>
                        </tr>
                        <tr>
                            <th>Total Qty Rencana</th>
                            <td>{{ $workOrder->total_qty_plan }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Mulai</th>
                            <td>{{ $workOrder->start_date }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Selesai</th>
                            <td>{{ $workOrder->end_date }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge 
                                    @switch($workOrder->status)
                                        @case('knitting') badge-primary @break
                                        @case('qc') badge-warning @break
                                        @case('sewing') badge-info @break
                                        @case('setting') badge-secondary @break
                                        @case('lipatan') badge-dark @break
                                        @case('packing') badge-success @break
                                        @case('completed') badge-success @break
                                        @default badge-secondary
                                    @endswitch
                                ">
                                    {{ ucfirst($workOrder->status) }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5>Catatan</h5>
                    <p>{{ $workOrder->note ?? 'Tidak ada catatan' }}</p>
                </div>
            </div>

            <h4 class="mt-4">Proses Work Order</h4>
            <div class="row">
                @php
                    $processes = [
                        'knitting' => 'Knitting', 
                        'qc' => 'Quality Control', 
                        'sewing' => 'Sewing', 
                        'setting' => 'Setting', 
                        'lipatan' => 'Lipatan', 
                        'packing' => 'Packing'
                    ];
                @endphp
                @foreach($processes as $processKey => $processName)
                    <div class="col-md-2 text-center">
                        <a href="{{ route('work-orders.process', ['id' => $workOrder->id, 'process' => $processKey]) }}" 
                           class="btn btn-lg 
                           @if($workOrder->status == $processKey) btn-primary 
                           @elseif(in_array($processKey, array_keys($processes)) && 
                                   array_search($processKey, array_keys($processes)) < 
                                   array_search($workOrder->status, array_keys($processes))) 
                                   btn-success 
                           @else btn-secondary @endif w-100 mb-2">
                            {{ $processName }}
                        </a>
                        <p>
                            Qty: {{ $workOrder->{'actual_qty_' . $processKey} ?? 0 }} / 
                            {{ $workOrder->total_qty_plan }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection