@extends('layouts.app')
@section('title')Accounting @endsection
@section('subtitle')Aging Report @endsection
@section('menuUtama')Accounting @endsection
@section('menuItem')Daftar Hutang @endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Aging Report</h3>
    </div>
    <div class="card-body">
        {{-- <form method="GET" action="{{ route('admin.accounting.debt.aging') }}" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="date">Tanggal Perhitungan</label>
                        <input type="date" class="form-control" id="date" name="date" value="{{ $date }}">
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form> --}}
        
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th>Current</th>
                        <th>1-30 Hari</th>
                        <th>31-60 Hari</th>
                        <th>61-90 Hari</th>
                        <th>>90 Hari</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                    <tr>
                        <td>{{ $item['supplier']->name }}</td>
                        <td>{{ number_format($item['current'], 0, ',', '.') }}</td>
                        <td>{{ number_format($item['days_30'], 0, ',', '.') }}</td>
                        <td>{{ number_format($item['days_60'], 0, ',', '.') }}</td>
                        <td>{{ number_format($item['days_90'], 0, ',', '.') }}</td>
                        <td>{{ number_format($item['over_90'], 0, ',', '.') }}</td>
                        <td>{{ number_format($item['total'], 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                    
                    @if(count($data) == 0)
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data</td>
                    </tr>
                    @endif
                </tbody>
                <tfoot>
                    <tr>
                        <th>Total</th>
                        <th>{{ number_format(collect($data)->sum('current'), 0, ',', '.') }}</th>
                        <th>{{ number_format(collect($data)->sum('days_30'), 0, ',', '.') }}</th>
                        <th>{{ number_format(collect($data)->sum('days_60'), 0, ',', '.') }}</th>
                        <th>{{ number_format(collect($data)->sum('days_90'), 0, ',', '.') }}</th>
                        <th>{{ number_format(collect($data)->sum('over_90'), 0, ',', '.') }}</th>
                        <th>{{ number_format(collect($data)->sum('total'), 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function() {
        // Jika perlu tambahkan script tambahan di sini
    });
</script>
@endpush