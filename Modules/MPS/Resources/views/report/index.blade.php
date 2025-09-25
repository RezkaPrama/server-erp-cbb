@extends('layouts.app')
@section('title')Master Production Schedule @endsection
@section('subtitle')Report Master Production Schedule @endsection
@section('menuUtama')Manufacture @endsection
@section('menuItem')Master Production Schedule @endsection

@section('styles')
<style>
    #map {
        height: 500px;
        width: 100%;
    }

    .map-loading {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.7);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10;
    }

    /* Styles untuk location history */
    .location-timeline {
        margin-top: 20px;
    }

    .location-item {
        border-left: 2px solid #26A69A;
        padding: 15px;
        position: relative;
        margin-bottom: 20px;
    }

    .location-item:before {
        content: '';
        width: 12px;
        height: 12px;
        background-color: #26A69A;
        border-radius: 50%;
        position: absolute;
        left: -7px;
        top: 10px;
    }

    .location-connector {
        display: flex;
        align-items: center;
        padding-left: 18px;
        margin: 10px 0;
        color: #5E6278;
    }

    .visit-number {
        background-color: #26A69A;
        color: white;
        padding: 2px 8px;
        border-radius: 4px;
        margin-right: 10px;
        font-size: 12px;
    }

    .timestamp {
        color: #5E6278;
        margin-bottom: 5px;
    }

    .location-coordinates {
        font-size: 12px;
        color: #7E8299;
        margin-bottom: 8px;
    }

    .result-container {
        background-color: #F5F8FA;
        padding: 10px;
        border-radius: 4px;
        margin-top: 10px;
    }

    /* Make sure map container is visible and displays properly */
    #maps-content {
        position: relative;
    }

    /* Add loading overlay for map */
    .map-loading {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.7);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10;
    }

</style>
@endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div class="container-xxl" id="kt_content_container">
            <!-- Search Card -->
            <div class="card shadow-lg">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h5 class="mb-0">Report Master Production Schedule</h5>
                    </div>
                </div>

                <div class="card-body">

                    <form action="{{ route('report-mps.report') }}" method="GET" class="d-sm-flex align-items-center">
                        <div class="form-control-feedback form-control-feedback-start flex-grow-1 mb-3 mb-sm-0">
                            {{-- <select class="form-select form-select-solid select" name="id_user" id="sales_select" required>
                                <option value="">Pilih Sales ...</option>
                            </select> --}}
                            <select name="period_month" id="period_month" class="form-select form-select-solid select" required>
                                <option value="">Pilih Periode</option>
                                @foreach($periods as $period)
                                <option value="{{ $period }}" {{ request('period_month') == $period ? 'selected' : '' }}>
                                    {{ Carbon\Carbon::createFromFormat('Y-m', $period)->format('F Y') }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        {{-- <div class="ms-sm-3 mb-3 mb-sm-0" style="display: none;">
                            <input type="text" id="salesman_id" class="form-control" name="salesman_id">
                        </div>
                        <div class="ms-sm-3 mb-3 mb-sm-0">
                            <input type="date" id="date" class="form-control" name="date">
                        </div> --}}

                        <div class="ms-sm-3">
                            <button type="submit" class="btn btn-primary">Lihat Report</button>
                        </div>
                    </form>

                    {{-- <form action="{{ route('report-mps.report') }}" method="GET" class="mb-4">
                        <div class="row align-items-end">
                            <div class="col-md-4">
                                <label for="period_month" class="form-label">Pilih Period</label>
                                <select name="period_month" id="period_month" class="form-select" required>
                                    <option value="">-- Pilih Period --</option>
                                    @foreach($periods as $period)
                                    <option value="{{ $period }}" {{ request('period_month') == $period ? 'selected' : '' }}>
                                        {{ Carbon\Carbon::createFromFormat('Y-m', $period)->format('F Y') }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="ms-sm-3">
                                <button type="submit" class="btn btn-primary">Lihat Kunjungan</button>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> View Report
                                </button>
                            </div>
                        </div>
                    </form> --}}

                    {{-- <div class="text-center mt-5 mb-5">
                        <i class="fas fa-chart-line fa-5x text-muted mb-3"></i>
                        <h4 class="text-muted">Select a period to view MPS report</h4>
                        <p class="text-muted">Choose a month and year from the dropdown above to display the Master Production Schedule report.</p>
                    </div> --}}

                </div>
            </div>

            <div class="card shadow-lg mt-10" id="maps-content" style="display: none;">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h5 class="mb-0">MPS report</h5>
                    </div>
                </div>

                <div class="card-body">
                    <div id="map" style="width: 100%; height: 500px;"></div>
                    <div class="map-loading" id="map-loading" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <button type="button" id="export-excel" class="btn btn-success">Export ke Excel</button>
                </div>
            </div>

            <div class="card shadow-lg mt-10" id="history-content" style="display: none;">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h5 class="mb-0">Histori Kunjungan</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div id="location-list" class="location-timeline">
                        <!-- History content will be loaded here -->
                    </div>

                </div>
            </div>

            <div id="initial_state" class="card shadow-lg mt-5">
                <div class="card-body text-center py-10">
                    <h2 class="fs-2x fw-bolder mb-5">Master Production Schedule</h2>
                    <p class="text-gray-700 fs-4 fw-bold mb-10">Report Master Production Schedule.</p>
                    <div class="text-center px-4">
                        <img class="mw-100 mh-300px" alt="" src="{{ asset('assets/media/illustrations/sketchy-1/5.png') }}">
                    </div>
                    <p class="text-gray-700 mt-5">Silakan pilih Periode MPS pada form di atas untuk melihat Report Kebutuhan.</p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')

@endpush
