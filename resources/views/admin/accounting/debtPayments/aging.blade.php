@extends('layouts.app')
@section('title')Accounting @endsection
@section('subtitle')Aging Report @endsection
@section('menuUtama')Accounting @endsection
@section('menuItem')Daftar Hutang @endsection

@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header">
                    <h3 class="card-title">Aging Report Hutang</h3>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.accounting.debt.aging') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="date">Tanggal Perhitungan</label>
                                    <input type="date" class="form-control" id="date" name="date" value="{{ $date }}">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="vendor">Vendor</label>
                                    <select class="form-control" id="vendor" name="vendor">
                                        <option value=""> Semua Vendor </option>
                                        @foreach($vendors as $vendor)
                                            <option value="{{ $vendor->vendor_value }}" 
                                                {{ $vendorFilter == $vendor->vendor_value ? 'selected' : '' }}>
                                                {{ $vendor->vendor_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">Filter</button>
                                <a href="{{ route('admin.accounting.debt.aging') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    <div class="card-body py-4">
                        <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100">
                            <thead>
                                <tr>
                                    <th>Akun</th>
                                    <th>Vendor</th>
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
                                    <td>{{ $item['coa']->code }} - {{ $item['coa']->name }}</td>
                                    <td>{{ $item['vendor'] }}</td>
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
                                    <td colspan="8" class="text-center">Tidak ada data</td>
                                </tr>
                                @endif
                            </tbody>
                            <tfoot>
                                <tr class="table-info">
                                    <td class="text-center align-middle" colspan="2"><strong>Total</strong></td>
                                    <td>
                                        {{ number_format(collect($data)->sum('current'), 0, ',', '.') }}
                                    </td>
                                    <td>
                                        {{ number_format(collect($data)->sum('days_30'), 0, ',', '.') }}
                                    </td>
                                    <td>
                                        {{ number_format(collect($data)->sum('days_60'), 0, ',', '.') }}
                                    </td>
                                    <td>
                                        {{ number_format(collect($data)->sum('days_90'), 0, ',', '.') }}
                                    </td>
                                    <td>
                                        {{ number_format(collect($data)->sum('over_90'), 0, ',', '.') }}
                                    </td>
                                    <td>
                                        {{ number_format(collect($data)->sum('total'), 0, ',', '.') }}
                                    </td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    $(function() {
        // Tambahan script jika diperlukan
    });
</script>
@endpush