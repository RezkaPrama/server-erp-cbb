@extends('layouts.app')
@section('title')Work Orders - {{ ucfirst($currentStage) }} @endsection
@section('subtitle')Manage Work Orders in {{ ucfirst($currentStage) }} Stage @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Work Order @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow">
                <div class="card-header">
                    <h3 class="card-title">{{ ucfirst($currentStage) }} Work Orders</h3>
                    <div class="card-toolbar">
                        <!-- Workflow Stage Navigation -->
                        <div class="btn-group me-3">
                            @foreach($statuses as $statusKey => $statusLabel)
                                <a href="{{ route('work-orders.stage', ['status' => $statusKey]) }}" 
                                   class="btn btn-sm {{ $statusKey == $currentStage ? 'btn-primary' : 'btn-outline-primary' }}">
                                    {{ $statusLabel }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filters -->
                    <form action="{{ route('work-orders.stage') }}" method="GET" class="mb-5">
                        <input type="hidden" name="status" value="{{ $currentStage }}">
                        <div class="row mb-3">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>dari Tgl:</label>
                                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>sampai Tgl:</label>
                                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Cari:</label>
                                    <input type="text" name="search" class="form-control" placeholder="Cari kode Work Order..." value="{{ request('search') }}">
                                </div>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-icon btn-primary me-4"><i class="fas fa-search"></i> </button>
                                <a href="{{ route('work-orders.stage', ['status' => $currentStage]) }}" class="btn btn-icon btn-secondary"><i class="fas fa-sync fs-4 me-2"></i></a>
                               
                            </div>
                        </div>
                    </form>

                    <!-- Work Orders Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="workOrderTable">
                            <thead>
                                <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                    <th>Kode Work Order</th>
                                    <th>No SPK</th>
                                    <th>Plan Qty</th>
                                    <th>Actual Qty</th>
                                    <th>Tgl</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($workOrders as $workOrder)
                                <tr>
                                    <td>{{ $workOrder->work_order_code }}</td>
                                    <td>{{ $workOrder->productionPlan->code ?? 'N/A' }}</td>
                                    <td>{{ $workOrder->total_qty_plan }}</td>
                                    <td>
                                        {{ $workOrder->{'actual_qty_' . $currentStage} ?? 0 }} / {{ $workOrder->total_qty_plan }}
                                        <div class="progress mt-1" style="height: 5px;">
                                            <div class="progress-bar" role="progressbar" 
                                                 style="width: {{ (($workOrder->{'actual_qty_' . $currentStage} ?? 0) / max(1, $workOrder->total_qty_plan)) * 100 }}%;" 
                                                 aria-valuenow="{{ $workOrder->{'actual_qty_' . $currentStage} ?? 0 }}" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="{{ $workOrder->total_qty_plan }}">
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <small>
                                            <strong>Start:</strong> {{ date('d M Y', strtotime($workOrder->start_date)) }}<br>
                                            <strong>End:</strong> {{ date('d M Y', strtotime($workOrder->end_date)) }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('work-orders.process.view', [$workOrder->id, $currentStage]) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Process
                                        </a>
                                        
                                        {{-- <a href="{{ route('work-orders.show', $workOrder->id) }}" 
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a> --}}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">No work orders found in {{ ucfirst($currentStage) }} stage.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="d-flex justify-content-end mt-3">
                        {{ $workOrders->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Add any stage-specific JavaScript here
        
        // Process start handler
        $('.btn-start-process').on('click', function(e) {
            e.preventDefault();
            const workOrderId = $(this).data('id');
            const process = '{{ $currentStage }}';
            
            Swal.fire({
                title: 'Start Process',
                text: `Are you sure you want to start the ${process} process for this work order?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, start process',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/work-orders/${workOrderId}/process/${process}/start`,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            Swal.fire({
                                title: 'Success',
                                text: `The ${process} process has been started.`,
                                icon: 'success'
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function(error) {
                            Swal.fire({
                                title: 'Error',
                                text: 'There was an error starting the process.',
                                icon: 'error'
                            });
                        }
                    });
                }
            });
        });
    });
</script>
@endpush