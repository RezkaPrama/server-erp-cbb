@extends('layouts.app')
@section('title')Accounting @endsection
@section('subtitle')Aging Report @endsection
@section('menuUtama')Accounting @endsection
@section('menuItem')Reports @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    @include('partials.toolbar')
    
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h3>Aging Report</h3>
                    </div>
                    <div class="card-toolbar">
                        <form action="{{ route('reports.aging') }}" method="GET" class="d-flex">
                            <input type="date" name="date" class="form-control me-2" value="{{ $date }}">
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </form>
                    </div>
                </div>
                
                <div class="card-body pt-0">
                    <table class="table table-rounded table-striped border gy-7 gs-7">
                        <thead>
                            <tr class="fw-bold fs-6 text-gray-800 border-bottom border-gray-200">
                                <th>Supplier</th>
                                <th>Current</th>
                                <th>1-30 Days</th>
                                <th>31-60 Days</th>
                                <th>61-90 Days</th>
                                <th>>90 Days</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $item)
                            <tr>
                                <td>{{ $item['supplier']->name }}</td>
                                <td>Rp {{ number_format($item['current'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item['days_30'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item['days_60'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item['days_90'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item['over_90'], 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($item['total'], 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td>Total</td>
                                <td>Rp {{ number_format(array_sum(array_column($data, 'current')), 0, ',', '.') }}</td>
                                <td>Rp {{ number_format(array_sum(array_column($data, 'days_30')), 0, ',', '.') }}</td>
                                <td>Rp {{ number_format(array_sum(array_column($data, 'days_60')), 0, ',', '.') }}</td>
                                <td>Rp {{ number_format(array_sum(array_column($data, 'days_90')), 0, ',', '.') }}</td>
                                <td>Rp {{ number_format(array_sum(array_column($data, 'over_90')), 0, ',', '.') }}</td>
                                <td>Rp {{ number_format(array_sum(array_column($data, 'total')), 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection