@extends('layouts.app')
@section('title')Knitting @endsection
@section('subtitle')Proses Work Order @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Work Order @endsection

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title">{{ ucfirst($process) }} Process - {{ $workOrder->work_order_code }}</h5>
        </div>
        <div class="card-body">
            <form id="processForm" action="{{ route('work-orders.update-process', ['id' => $workOrder->id, 'process' => $process]) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label>Total Qty Rencana</label>
                        <input type="text" class="form-control" value="{{ $workOrder->total_qty_plan }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label>Qty Tersisa</label>
                        <input type="text" class="form-control" value="{{ $workOrder->total_qty_plan - $workOrder->{'actual_qty_' . $process} }}" readonly>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered" id="processTable">
                        <thead>
                            <tr>
                                <th>Shift</th>
                                <th>Produk</th>
                                <th>Qty Rencana</th>
                                <th>Qty Aktual</th>
                                @if($process == 'knitting')
                                    <th>BS A</th>
                                    <th>BS B</th>
                                    <th>BS C</th>
                                    <th>Majun (Gram)</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($workOrderDetails as $detail)
                            <tr>
                                <td>
                                    <select name="shift[]" class="form-control">
                                        <option value="1" {{ $detail->shift == 1 ? 'selected' : '' }}>Shift 1</option>
                                        <option value="2" {{ $detail->shift == 2 ? 'selected' : '' }}>Shift 2</option>
                                        <option value="3" {{ $detail->shift == 3 ? 'selected' : '' }}>Shift 3</option>
                                    </select>
                                </td>
                                <td>{{ $detail->product_name }}</td>
                                <td>{{ $detail->qty_plan }}</td>
                                <td>
                                    <input type="number" 
                                           name="qty_{{ $process }}[]" 
                                           class="form-control qty-input" 
                                           value="{{ $detail->{'qty_' . $process} }}"
                                           max="{{ $detail->qty_plan }}">
                                </td>
                                @if($process == 'knitting')
                                    <td>
                                        <input type="number" 
                                               name="bs_a_qty[]" 
                                               class="form-control" 
                                               value="{{ $detail->bs_a_qty }}">
                                    </td>
                                    <td>
                                        <input type="number" 
                                               name="bs_b_qty[]" 
                                               class="form-control" 
                                               value="{{ $detail->bs_b_qty }}">
                                    </td>
                                    <td>
                                        <input type="number" 
                                               name="bs_c_qty[]" 
                                               class="form-control" 
                                               value="{{ $detail->bs_c_qty }}">
                                    </td>
                                    <td>
                                        <input type="number" 
                                               name="majun_gram[]" 
                                               class="form-control" 
                                               step="0.01" 
                                               value="{{ $detail->majun_gram }}">
                                    </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="form-group mt-3">
                    <label>Catatan</label>
                    <textarea name="notes" class="form-control" rows="3">{{ $workOrder->note }}</textarea>
                </div>

                <div class="mt-3 text-right">
                    <button type="button" id="startProcessBtn" class="btn btn-success">
                        <i class="fas fa-play-circle mr-1"></i> Mulai Proses
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#startProcessBtn').on('click', function() {
            // AJAX call to start process and log start time
            $.ajax({
                url: '{{ route("work-orders.start-process", ["id" => $workOrder->id, "process" => $process]) }}',
                method: 'POST',
                success: function(response) {
                    Swal.fire({
                        title: 'Proses Dimulai',
                        text: 'Proses ' + '{{ ucfirst($process) }}' + ' telah dimulai.',
                        icon: 'success'
                    });
                }
            });
        });

        $('.qty-input').on('change', function() {
            let totalQty = 0;
            $('.qty-input').each(function() {
                totalQty += parseFloat($(this).val()) || 0;
            });

            // Optional: Add validation to prevent exceeding total planned quantity
        });
    });
</script>
@endpush