{{-- resources/views/manufacture-work-orders/partials/timeline.blade.php --}}

<div class="card card-custom gutter-b">
    <div class="card-header">
        <div class="card-title">
            <h3 class="card-label">Timeline Kerja SPK</h3>
        </div>
        <div class="card-toolbar">
            <span class="label label-lg label-inline 
                @if($workOrder->status == 'completed') label-light-success
                @elseif($workOrder->status == 'in_progress') label-light-primary
                @elseif($workOrder->status == 'pending') label-light-warning
                @else label-light-danger @endif">
                {{ ucfirst(str_replace('_', ' ', $workOrder->status)) }}
            </span>
        </div>
    </div>
    <div class="card-body">
        <!--begin::Timeline-->
        {{-- <div class="timeline timeline-6 mt-3">
            @php
                $processes = [
                    'knitting' => [
                        'title' => 'Knitting',
                        'icon' => 'flaticon2-lorry text-primary',
                        'order' => 1
                    ],
                    'qc' => [
                        'title' => 'Quality Control',
                        'icon' => 'flaticon2-check-mark text-success',
                        'order' => 2
                    ],
                    'sewing' => [
                        'title' => 'Sewing',
                        'icon' => 'flaticon2-layers text-warning',
                        'order' => 3
                    ],
                    'setting' => [
                        'title' => 'Setting',
                        'icon' => 'flaticon2-settings text-info',
                        'order' => 4
                    ],
                    'lipatan' => [
                        'title' => 'Lipatan',
                        'icon' => 'flaticon2-expand text-danger',
                        'order' => 5
                    ],
                    'packing' => [
                        'title' => 'Packing',
                        'icon' => 'flaticon2-box text-dark',
                        'order' => 6
                    ]
                ];
                
                // Current process based on id_proses field
                $currentProcess = $workOrder->id_proses;
                
                // Calculate progress percentage based on current process
                $totalProcesses = count($processes);
                $completedProcesses = max(0, min($currentProcess - 1, $totalProcesses));
                $progress = ($completedProcesses / $totalProcesses) * 100;
                
                // Get current process key based on id_proses
                $currentProcessKey = array_keys($processes)[min($currentProcess - 1, $totalProcesses - 1)];
            @endphp

            <div class="progress progress-modal mb-5">
                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $progress }}%" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>

            <div class="d-flex justify-content-between mb-8">
                <span class="font-weight-bold">Overall Progress: {{ round($progress) }}%</span>
                @if($workOrder->status == 'completed')
                    <span class="badge badge-success">Completed</span>
                @else
                    <span class="badge badge-primary">Current process: {{ $processes[$currentProcessKey]['title'] }}</span>
                @endif
            </div>

            @foreach($processes as $processKey => $processData)
                <!--begin::Item-->
                <div class="timeline-item">
                    <!--begin::Label-->
                    <div class="timeline-label">
                        @if($workOrder->created_at)
                            {{ $workOrder->created_at->format('d M') }}
                        @else
                            <span class="text-muted">--</span>
                        @endif
                    </div>
                    <!--end::Label-->
                    
                    <!--begin::Badge-->
                    <div class="timeline-badge">
                        <i class="{{ $processData['icon'] }}"></i>
                    </div>
                    <!--end::Badge-->
                    
                    <!--begin::Content-->
                    <div class="timeline-content d-flex">
                        <span class="font-weight-bolder text-dark-75 pl-3 font-size-lg">{{ $processData['title'] }}</span>
                        
                        @php
                            // Determine status of this process based on id_proses
                            $processOrder = $processData['order'];
                            $processStatus = '';
                            
                            if ($workOrder->id_proses > $processOrder) {
                                $processStatus = 'completed';
                            } elseif ($workOrder->id_proses == $processOrder) {
                                $processStatus = 'in_progress';
                            } else {
                                $processStatus = 'pending';
                            }
                            
                            // Get actual quantity for this process
                            $actualQty = $workOrder->{"actual_qty_$processKey"};
                        @endphp
                        
                        @if($processStatus == 'completed')
                            <span class="label label-light-success label-inline ml-2">Completed</span>
                            @if($actualQty)
                                <span class="text-muted ml-2">
                                    Output: {{ number_format($actualQty, 2) }} pcs
                                </span>
                            @endif
                        @elseif($processStatus == 'in_progress')
                            <span class="label label-light-primary label-inline ml-2"> In Progress</span>
                        @else
                            <span class="label label-light-warning label-inline ml-2"> Pending</span>
                        @endif
                    </div>
                    <!--end::Content-->
                </div>
                <!--end::Item-->
            @endforeach
        </div> --}}
        <!--end::Timeline-->

        <div class="timeline-label">
            @php
                $processes = [
                    'knitting' => [
                        'title' => 'Knitting',
                        'icon' => 'fa fa-genderless text-primary fs-1',
                        'order' => 1
                    ],
                    'qc' => [
                        'title' => 'Quality Control',
                        'icon' => 'fa fa-genderless text-success fs-1',
                        'order' => 2
                    ],
                    'sewing' => [
                        'title' => 'Sewing',
                        'icon' => 'fa fa-genderless text-warning fs-1',
                        'order' => 3
                    ],
                    'setting' => [
                        'title' => 'Setting',
                        'icon' => 'fa fa-genderless text-info fs-1',
                        'order' => 4
                    ],
                    'lipatan' => [
                        'title' => 'Lipatan',
                        'icon' => 'fa fa-genderless text-danger fs-1',
                        'order' => 5
                    ],
                    'packing' => [
                        'title' => 'Packing',
                        'icon' => 'fa fa-genderless text-dark fs-1',
                        'order' => 6
                    ]
                ];
                
                // Current process based on id_proses field
                $currentProcess = $workOrder->id_proses;
                
                // Calculate progress percentage based on current process
                $totalProcesses = count($processes);
                $completedProcesses = max(0, min($currentProcess - 1, $totalProcesses));
                $progress = ($completedProcesses / $totalProcesses) * 100;
                
                // Get current process key based on id_proses
                $currentProcessKey = array_keys($processes)[min($currentProcess - 1, $totalProcesses - 1)];
            @endphp
        
            <div class="progress progress-modal mb-5">
                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $progress }}%" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        
            <div class="d-flex justify-content-between mb-8">
                <span class="fw-bolder text-gray-800">Overall Progress: {{ round($progress) }}%</span>
                @if($workOrder->status == 'completed')
                    <span class="badge badge-success">Completed</span>
                @else
                    <span class="badge badge-primary">Current process: {{ $processes[$currentProcessKey]['title'] }}</span>
                @endif
            </div>
        
            @foreach($processes as $processKey => $processData)
                <!--begin::Item-->
                <div class="timeline-item {{ $loop->last ? 'mb-9' : '' }}">
                    <!--begin::Label-->
                    <div class="timeline-label fw-bolder text-gray-800 fs-6">
                        @if($workOrder->created_at)
                            {{ $workOrder->created_at->format('d M') }}
                        @else
                            <span class="text-muted">--</span>
                        @endif
                    </div>
                    <!--end::Label-->
                    
                    <!--begin::Badge-->
                    <div class="timeline-badge">
                        <i class="{{ $processData['icon'] }}"></i>
                    </div>
                    <!--end::Badge-->
                    
                    @php
                        // Determine status of this process based on id_proses
                        $processOrder = $processData['order'];
                        $processStatus = '';
                        
                        if ($workOrder->id_proses > $processOrder) {
                            $processStatus = 'completed';
                        } elseif ($workOrder->id_proses == $processOrder) {
                            $processStatus = 'in_progress';
                        } else {
                            $processStatus = 'pending';
                        }
                        
                        // Get actual quantity for this process
                        $actualQty = $workOrder->{"actual_qty_$processKey"};
                    @endphp
                    
                    @if($processStatus == 'completed')
                        <!--begin::Content-->
                        <div class="timeline-content d-flex">
                            <span class="fw-bolder text-gray-800 ps-3">{{ $processData['title'] }}</span>
                            <span class="badge badge-light-success ms-2">Completed</span>
                            @if($actualQty)
                                <span class="text-muted ms-2">
                                    Output: {{ number_format($actualQty, 2) }} pcs
                                </span>
                            @endif
                        </div>
                        <!--end::Content-->
                    @elseif($processStatus == 'in_progress')
                        <!--begin::Content-->
                        <div class="timeline-content d-flex">
                            <span class="fw-bolder text-gray-800 ps-3">{{ $processData['title'] }}</span>
                            <span class="badge badge-light-primary ms-2">In Progress</span>
                        </div>
                        <!--end::Content-->
                    @else
                        <!--begin::Text-->
                        <div class="timeline-content d-flex">
                            <span class="fw-bolder text-gray-800 ps-3">{{ $processData['title'] }}</span>
                            <span class="badge badge-light-warning ms-2">Pending</span>
                        </div>
                        <!--end::Text-->
                    @endif
                </div>
                <!--end::Item-->
            @endforeach
        </div>

    </div>
</div>

@if(auth()->user()->can('update', $workOrder))
<div class="card card-custom gutter-b">
    <div class="card-header">
        <div class="card-title">
            <h3 class="card-label">Update Process Status</h3>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('manufacture-work-orders.update-process', $workOrder->id) }}" method="post" class="form" id="update_process_form">
            @csrf
            @method('PUT')
            <div class="form-group row">
                <div class="col-lg-4">
                    <label>Select Process:</label>
                    <select class="form-control" name="process_id" id="process_select">
                        @foreach($processes as $processKey => $processData)
                            <option value="{{ $processData['order'] }}" {{ $workOrder->id_proses == $processData['order'] ? 'selected' : '' }}>
                                {{ $processData['title'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-4">
                    <label>Actual Quantity:</label>
                    <input type="number" step="0.01" class="form-control" name="actual_qty" id="actual_qty" value="" placeholder="Enter actual quantity">
                </div>
                <div class="col-lg-4">
                    <label>Status:</label>
                    <select class="form-control" name="status" id="status_select">
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="completed">Completed</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group row">
                <div class="col-lg-3">
                    <label>BS A Quantity:</label>
                    <input type="number" step="0.01" class="form-control" name="bs_a_qty" id="bs_a_qty" value="" placeholder="Enter BS A quantity">
                </div>
                <div class="col-lg-3">
                    <label>BS B Quantity:</label>
                    <input type="number" step="0.01" class="form-control" name="bs_b_qty" id="bs_b_qty" value="" placeholder="Enter BS B quantity">
                </div>
                <div class="col-lg-3">
                    <label>BS C Quantity:</label>
                    <input type="number" step="0.01" class="form-control" name="bs_c_qty" id="bs_c_qty" value="" placeholder="Enter BS C quantity">
                </div>
                <div class="col-lg-3">
                    <label>Majun (gram):</label>
                    <input type="number" step="0.01" class="form-control" name="majun_gram" id="majun_gram" value="" placeholder="Enter majun in gram">
                </div>
            </div>
            
            <div class="form-group">
                <label>Notes:</label>
                <textarea class="form-control" name="note" id="note" rows="3">{{ $workOrder->note }}</textarea>
            </div>
            
            <div class="form-group text-right">
                <button type="submit" class="btn btn-primary mr-2">Update Process</button>
                <button type="reset" class="btn btn-secondary">Cancel</button>
            </div>
        </form>
    </div>
</div>
@endif

@section('page_scripts')
<script>
    $(document).ready(function() {
        // When process changes, update the form with current data
        $('#process_select').change(function() {
            var process = $(this).val();
            var processKey = getProcessKey(process);
            updateProcessForm(processKey);
        });
        
        // Initial load - set data for the current selected process
        var currentProcess = $('#process_select').val();
        var currentProcessKey = getProcessKey(currentProcess);
        updateProcessForm(currentProcessKey);
        
        function getProcessKey(processId) {
            const processes = ['knitting', 'qc', 'sewing', 'setting', 'lipatan', 'packing'];
            return processes[processId - 1] || 'knitting';
        }
        
        function updateProcessForm(processKey) {
            var bsPrefix = processKey === 'knitting' ? '' : '_' + processKey;
            
            // Set values based on the selected process
            $('#actual_qty').val('{{ $workOrder->actual_qty_knitting ?? 0 }}'.replace(/knitting/g, processKey));
            $('#bs_a_qty').val('{{ $workOrder->bs_a_qty ?? 0 }}'.replace(/\s/g, '') + (processKey === 'knitting' ? '' : '{{ $workOrder->bs_a_qty_qc ?? 0 }}'.replace(/qc/g, processKey)));
            $('#bs_b_qty').val('{{ $workOrder->bs_b_qty ?? 0 }}'.replace(/\s/g, '') + (processKey === 'knitting' ? '' : '{{ $workOrder->bs_b_qty_qc ?? 0 }}'.replace(/qc/g, processKey)));
            $('#bs_c_qty').val('{{ $workOrder->bs_c_qty ?? 0 }}'.replace(/\s/g, '') + (processKey === 'knitting' ? '' : '{{ $workOrder->bs_c_qty_qc ?? 0 }}'.replace(/qc/g, processKey)));
            $('#majun_gram').val('{{ $workOrder->majun_gram ?? 0 }}'.replace(/\s/g, '') + (processKey === 'knitting' ? '' : '{{ $workOrder->majun_gram_qc ?? 0 }}'.replace(/qc/g, processKey)));
            
            // Set the status based on the current process
            var processOrder = parseInt($('#process_select').val());
            var workOrderProcess = {{ $workOrder->id_proses ?? 1 }};
            
            if (workOrderProcess > processOrder) {
                $('#status_select').val('completed');
            } else if (workOrderProcess === processOrder) {
                $('#status_select').val('in_progress');
            } else {
                $('#status_select').val('pending');
            }
        }
    });
</script>
@endsection