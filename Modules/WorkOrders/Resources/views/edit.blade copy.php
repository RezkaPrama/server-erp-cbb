@extends('layouts.app')
@section('title')Knitting @endsection
@section('subtitle')Proses Work Order @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Work Order @endsection

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                Proses Knitting - Work Order {{ $workOrder->work_order_code }}
            </h3>
        </div>
        <div class="card-body">
            @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            {{-- <form action="{{ route('work-orders.update-process', $workOrder->id) }}" method="POST"> --}}
            <form action="{{ route('work-orders.process', $workOrder->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th class="text-center align-middle">Nama Produk</th>
                                <th class="text-center align-middle">Barcode</th>
                                <th class="text-center align-middle">Qty Rencana</th>
                                <th class="text-center align-middle">Qty Knitting</th>

                                {{-- @if($process == 'knitting') --}}
                                <th class="text-center align-middle">BS A Qty</th>
                                <th class="text-center align-middle">BS B Qty</th>
                                <th class="text-center align-middle">BS C Qty</th>
                                <th class="text-center align-middle">Majun (gram)</th>
                                {{-- @endif --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($workOrderDetails as $index => $detail)
                            <tr>
                                <td>{{ $detail->product_name }}</td>
                                <td>{{ $detail->product_barcode }}</td>
                                <td>{{ $detail->qty_plan }}</td>
                                <td>
                                    {{-- <input type="number" name="qty_{{ $process }}[{{ $index }}]" class="form-control" value="{{ $detail->{'qty_' . $process} ?? '' }}" max="{{ $detail->qty_plan }}" min="0"> --}}
                                    <input type="number" name="qty_knitting[{{ $index }}]" class="form-control" value="{{ $detail->{'qty_knitting'} ?? '' }}" max="{{ $detail->qty_plan }}" min="0">
                                </td>

                                {{-- @if($process == 'knitting') --}}
                                <td>
                                    <input type="number" name="bs_a_qty[{{ $index }}]" class="form-control" value="{{ $detail->bs_a_qty ?? '' }}" min="0">
                                </td>
                                <td>
                                    <input type="number" name="bs_b_qty[{{ $index }}]" class="form-control" value="{{ $detail->bs_b_qty ?? '' }}" min="0">
                                </td>
                                <td>
                                    <input type="number" name="bs_c_qty[{{ $index }}]" class="form-control" value="{{ $detail->bs_c_qty ?? '' }}" min="0">
                                </td>
                                <td>
                                    <input type="number" name="majun_gram[{{ $index }}]" class="form-control" step="0.01" value="{{ $detail->majun_gram ?? '' }}" min="0">
                                </td>
                                {{-- @endif --}}
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        Update Proses knitting
                    </button>
                    <a href="{{ route('work-orders.show', $workOrder->id) }}" class="btn btn-secondary ml-2">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Optional: Add client-side validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const inputs = form.querySelectorAll('input[type="number"]');
            let isValid = true;

            inputs.forEach(input => {
                const max = parseInt(input.getAttribute('max'));
                const value = parseInt(input.value);

                if (max !== null && value > max) {
                    isValid = false;
                    input.classList.add('is-invalid');
                } else {
                    input.classList.remove('is-invalid');
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert('Pastikan kuantitas tidak melebihi rencana');
            }
        });
    });

</script>
@endsection
