@extends('layouts.app')
@section('title')Knitting @endsection
@section('subtitle')Lihat Work Order @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Work Order @endsection

@section('content')
<!--begin::Content-->
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <!--begin::Entry-->
    <div class="d-flex flex-column-fluid">
        <!--begin::Container-->
        <div class="container">
            <!--begin::Row-->
            <div class="row">
                <div class="col-xl-12">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b shadow-lg">

                        {{-- <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    Work Order #{{ $workOrder->work_order_code }}
                                    <small>Created at {{ $workOrder->created_at->format('d M Y, H:i') }}</small>
                                </h3>
                            </div>
                            <a href="{{ route('work-orders.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                            <a href="{{ route('work-orders.index') }}" class="btn btn-light-danger font-weight-bolder btn-sm">
                                <i class="flaticon2-back"></i>Back
                            </a>
                            <div class="card-toolbar">
                                <span class="label label-lg label-inline 
                                    @if($workOrder->status == 'completed') label-light-success
                                    @elseif($workOrder->status == 'in_progress') label-light-primary
                                    @elseif($workOrder->status == 'pending') label-light-warning
                                    @else label-light-danger @endif">
                                    {{ ucfirst(str_replace('_', ' ', $workOrder->status)) }}
                                </span>
                            </div>
                            
                        </div> --}}

                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="card-title">
                                <h3 class="card-label">
                                    Work Order #{{ $workOrder->work_order_code }}
                                    <small>Created at {{ $workOrder->created_at->format('d M Y, H:i') }}</small>
                                </h3>
                            </div>
                            <a href="{{ route('work-orders.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-1"></i> Kembali
                            </a>
                        </div>

                        <div class="card-body">
                            <!-- Work Order Progress Timeline -->
                            @include('workorders::partials.timeline', ['workOrder' => $workOrder])
                            
                            <div class="row mt-8">
                                <div class="col-md-6">
                                    <!--begin::Info-->
                                    <div class="d-flex align-items-center mb-5">
                                        <div class="d-flex flex-column">
                                            <span class="text-muted font-weight-bold">No SPK</span>
                                            <span class="text-dark-75 font-weight-bolder">{{ $workOrder->productionPlan->code ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-5">
                                        <div class="d-flex flex-column">
                                            <span class="text-muted font-weight-bold">Work Order Code</span>
                                            <span class="text-dark-75 font-weight-bolder">{{ $workOrder->work_order_code }}</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center mb-5">
                                        <div class="d-flex flex-column">
                                            <span class="text-muted font-weight-bold">Total Qty Plan</span>
                                            <span class="text-dark-75 font-weight-bolder">{{ number_format($workOrder->total_qty_plan, 2) }} pcs</span>
                                        </div>
                                    </div>
                                    @if($workOrder->qr_code)
                                    <div class="d-flex align-items-center mb-5">
                                        <div class="d-flex flex-column">
                                            <span class="text-muted font-weight-bold">QR Code</span>
                                            <span class="text-dark-75 font-weight-bolder">
                                                <img src="data:image/png;base64,{{ DNS2D::getBarcodePNG($workOrder->qr_code, 'QRCODE') }}" alt="QR Code" style="width: 120px;">
                                            </span>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-5">
                                        <div class="d-flex flex-column">
                                            <span class="text-muted font-weight-bold">Start Date</span>
                                            <span class="text-dark-75 font-weight-bolder">{{ $workOrder->start_date ? date('d M Y', strtotime($workOrder->start_date)) : 'N/A' }}</span>
                                        </div>
                                    </div>
                                    {{-- <div class="d-flex align-items-center mb-5">
                                        <div class="d-flex flex-column">
                                            <span class="text-muted font-weight-bold">End Date</span>
                                            <span class="text-dark-75 font-weight-bolder">{{ $workOrder->end_date ? date('d M Y', strtotime($workOrder->end_date)) : 'N/A' }}</span>
                                        </div>
                                    </div> --}}
                                    {{-- <div class="d-flex align-items-center mb-5">
                                        <div class="d-flex flex-column">
                                            <span class="text-muted font-weight-bold">Current Process</span>
                                            <span class="text-dark-75 font-weight-bolder">{{ $workOrder->getCurrentProcessName() }}</span>
                                        </div>
                                    </div> --}}
                                    <div class="d-flex align-items-center mb-5">
                                        <div class="d-flex flex-column">
                                            <span class="text-muted font-weight-bold">Proses Saat Ini</span>
                                            <span class="badge badge-{{ $workOrder->status == 'completed' ? 'success' : ($workOrder->status == 'in_progress' ? 'primary' : 'warning') }} font-weight-bold">
                                                {{ ucfirst($workOrder->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if($workOrder->note)
                            <div class="separator separator-dashed my-8"></div>
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="font-weight-bold mb-6">Notes</h5>
                                    <div class="text-dark-75">
                                        {{ $workOrder->note }}
                                    </div>
                                </div>
                            </div>
                            @endif

                            <div class="separator separator-dashed my-8"></div>
                            <div class="row">
                                <div class="col-md-12">
                                    <h5 class="font-weight-bold mb-6">Work Order Detail</h5>
                                    <div class="table-responsive">
                                        <table class="table table-striped" id="wo_detail">
                                            <thead class="thead-dark">
                                                <tr class="bg-dark text-white">
                                                    <th class="text-center align-middle">Process</th>
                                                    <th>Actual Qty</th>
                                                    <th>BS A Qty</th>
                                                    <th>BS B Qty</th>
                                                    <th>BS C Qty</th>
                                                    <th>Majun (gram)</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $processes = [
                                                        'knitting' => 'Knitting',
                                                        'qc' => 'QC',
                                                        'sewing' => 'Sewing',
                                                        'setting' => 'Setting',
                                                        'lipatan' => 'Lipatan',
                                                        'packing' => 'Packing'
                                                    ];
                                                @endphp

                                                @foreach($processes as $processKey => $processName)
                                                    <tr>
                                                        <td class="text-center align-middle">{{ $processName }}</td>
                                                        <td class="text-center align-middle">{{ number_format($workOrder->{"actual_qty_$processKey"} ?? 0, 2) }}</td>
                                                        <td class="text-center align-middle">{{ number_format($workOrder->{"bs_a_qty" . ($processKey == 'knitting' ? '' : "_$processKey")} ?? 0, 2) }}</td>
                                                        <td class="text-center align-middle">{{ number_format($workOrder->{"bs_b_qty" . ($processKey == 'knitting' ? '' : "_$processKey")} ?? 0, 2) }}</td>
                                                        <td class="text-center align-middle">{{ number_format($workOrder->{"bs_c_qty" . ($processKey == 'knitting' ? '' : "_$processKey")} ?? 0, 2) }}</td>
                                                        <td class="text-center align-middle">{{ number_format($workOrder->{"majun_gram" . ($processKey == 'knitting' ? '' : "_$processKey")} ?? 0, 2) }}</td>
                                                        <td>
                                                            @php
                                                                $processStatus = '';
                                                                if ($workOrder->id_proses > array_search($processKey, array_keys($processes)) + 1) {
                                                                    $processStatus = 'completed';
                                                                } elseif ($workOrder->id_proses == array_search($processKey, array_keys($processes)) + 1) {
                                                                    $processStatus = 'in_progress';
                                                                } else {
                                                                    $processStatus = 'pending';
                                                                }
                                                            @endphp
                                                            
                                                            @if($processStatus == 'completed')
                                                                <span class="label label-lg label-light-success label-inline">Completed</span>
                                                            @elseif($processStatus == 'in_progress')
                                                                <span class="label label-lg label-light-primary label-inline">In Progress</span>
                                                            @else
                                                                <span class="label label-lg label-light-warning label-inline">Pending</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::Entry-->
</div>
<!--end::Content-->
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Any additional JavaScript for the work order show page
    });
</script>
@endsection