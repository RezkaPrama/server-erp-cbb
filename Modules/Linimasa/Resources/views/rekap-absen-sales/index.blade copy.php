@extends('layouts.app')
@section('title')Rekap Absen Sales @endsection
@section('subtitle')Histori Absen Sales @endsection
@section('menuUtama')CRM @endsection
@section('menuItem')Rekap Absen Sales @endsection

@section('styles')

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
                        <h5 class="mb-0">Rekap Absensi Sales</h5>
                    </div>
                </div>

                <div class="card-body">
                    <form id="filter-form" class="d-sm-flex align-items-center">
                        <div class="form-control-feedback form-control-feedback-start flex-grow-1 mb-3 mb-sm-0">
                            <select class="form-select form-select-solid select" name="id_user" id="sales_select" required>
                                <option value="">Pilih Sales ...</option>
                            </select>
                        </div>
                        <div class="ms-sm-3 mb-3 mb-sm-0" style="display: none;">
                            <input type="text" id="salesman_id" class="form-control" name="salesman_id">
                        </div>
                        {{-- <div class="ms-sm-3 mb-3 mb-sm-0">
                            <input type="date" id="date" class="form-control" name="date">
                        </div> --}}

                        <div class="ms-sm-3">
                            <button type="submit" class="btn btn-primary">Lihat Absen</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- <div class="card shadow-lg mt-10" id="maps-content" style="display: none;">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h5 class="mb-0">Linimasa Tracking Map</h5>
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
            </div> --}}

            <div id="initial_state" class="card shadow-lg mt-5">
                <div class="card-body text-center py-10">
                    <h2 class="fs-2x fw-bolder mb-5">Rekap Absen Sales</h2>
                    <p class="text-gray-700 fs-4 fw-bold mb-10">Histori Absen Sales.</p>
                    <div class="text-center px-4">
                        <img class="mw-100 mh-300px" alt="" src="{{ asset('assets/media/illustrations/sketchy-1/2.png') }}">
                    </div>
                    <p class="text-gray-700 mt-5">Silakan pilih sales pada form di atas untuk melihat Rekap Absen kunjungan.</p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Import Google Maps API with your API key -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log("DOM loaded");
        initializeComponents();
        initializeEventListeners();
    });

    function initializeComponents() {
        console.log("Initializing components");
        // Initialize Select2 for sales selection
        $('#sales_select').select2({
            ajax: {
                url: '{{ route("linimasa.getSales") }}'
                , dataType: 'json'
                , delay: 250
                , processResults: function(data) {
                    return {
                        results: $.map(data, function(item) {
                            return {
                                id: item.id_user
                                , text: item.name
                            };
                        })
                    };
                }
                , cache: true
            }
            , placeholder: 'Pilih Sales ...'
            , minimumInputLength: 0
        });

        // Set today's date as default
        document.getElementById('date').valueAsDate = new Date();
    }

    function initializeEventListeners() {
        console.log("Initializing event listeners");
        // Handle sales select change
        $('#sales_select').on('select2:select', function(e) {
            var selectedData = e.params.data;
            document.getElementById('salesman_id').value = selectedData.id;
            console.log('Salesman ID set to:', selectedData.id);
        });
    }
</script>
@endpush
