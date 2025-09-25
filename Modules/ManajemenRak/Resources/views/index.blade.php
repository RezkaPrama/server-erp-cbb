@extends('layouts.app')
@section('title')Manajemen Rak @endsection
@section('subtitle')List Manajemen Rak @endsection
@section('menuUtama')CRM @endsection
@section('menuItem')Rak @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
@endsection

@push('styles')
<style>
    #rack-table {
        width: 100% !important;
    }

    #rack-table th,
    #rack-table td {
        min-width: 80px !important;
        /* Force minimum width */
        white-space: nowrap !important;
        /* Prevent text wrapping */
    }

    /* Specific columns that need different widths */
    #rack-table th:nth-child(1),
    #rack-table td:nth-child(1) {
        min-width: 50px !important;
        /* Index column */
    }

    #rack-table th:nth-child(2),
    #rack-table td:nth-child(2) {
        min-width: 100px !important;
        /* Action column */
    }

    /* For larger columns like customer name */
    #rack-table th:nth-child(7),
    #rack-table td:nth-child(7) {
        min-width: 100px !important;
        /* Customer name column */
    }

    /* Ensure horizontal scrolling container is wide enough */
    .dataTables_scrollBody {
        overflow-x: auto !important;
        width: 100% !important;
    }

</style>

@endpush

@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">

    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Card-->
            <div class="card shadow-lg">
                <!--begin::Card header-->
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor"></rect>
                                    <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor"></path>
                                </svg>
                            </span>
                            <input type="text" data-kt-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="Cari" />
                        </div>
                        <div id="kt_datatable_example_1_export" class="d-none"></div>
                    </div>

                    <!--begin::Card toolbar-->
                    <div class="card-toolbar">
                        <!--begin::Toolbar-->
                        <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                            <!--begin::Add user-->
                            @can('pembelian manufaktur.create')
                            <a href="{{ route('rack.create') }}" class="btn btn-primary me-2">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="currentColor" />
                                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="currentColor" />
                                    </svg>
                                </span>Rak
                            </a>
                            @endcan

                            <button type="button" class="btn btn-info" onclick="showRackMap()">
                                <i class="fas fa-map-marker-alt me-1"></i>
                                <span class="d-none d-lg-inline-block ms-2">Lihat Map Semua Rak</span>
                            </button>

                            <!--end::Add user-->
                        </div>
                        <!--end::Toolbar-->
                        <!--begin::Group actions-->
                        <div class="d-flex justify-content-end align-items-center d-none" data-kt-user-table-toolbar="selected">
                            <div class="fw-bolder me-5">
                                <span class="me-2" data-kt-user-table-select="selected_count"></span>Selected</div>
                            <button type="button" class="btn btn-danger" data-kt-user-table-select="delete_selected">Delete Selected</button>
                        </div>
                        <!--end::Group actions-->
                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="rack-table">
                            <thead>
                                <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                    <th class="text-center">#</th>
                                    <th class="text-center">Action</th>
                                    <th class="text-center">Qr Code</th>
                                    <th class="text-center">Serial Number</th>
                                    <th class="text-center">Jenis rak</th>
                                    <th class="text-center">Sales</th>
                                    <th class="text-center">Nama Pelanggan</th>
                                    <th class="text-center">Ukuran rak</th>
                                    <th class="text-center">Brand Rak</th>
                                    <th class="text-center">Kondisi Rak</th>
                                    <th class="text-center">Approval</th>
                                    <th class="text-center">longitude</th>
                                    <th class="text-center">latitude</th>
                                    <th class="text-center">Tahun pembuatan rak</th>
                                    <th class="text-center">Kapasitas</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- DataTables akan mengisi ini secara dinamis -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::Post-->

        <!-- Map Modal -->
        <div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="mapModalLabel">Peta Lokasi Semua Rak</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <span id="totalRacks" class="badge bg-info">Total Rak: 0 lokasi</span>
                        </div>
                        <div id="map-modal" style="width: 100%; height: 500px;"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @endsection

    @push('scripts')
    <script>
        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit'
                , month: 'long'
                , year: 'numeric'
            });
        }

        let map;
        let markers = [];
        let infoWindows = [];

        function initMap() {
            console.log("Google Maps API loaded successfully");
        }

        window.showRackMap = function() {
            $('#mapModal').modal('show');

            $('#mapModal').on('shown.bs.modal', function() {
                map = new google.maps.Map(document.getElementById('map-modal'), {
                    zoom: 5
                    , center: {
                        lat: -2.548926
                        , lng: 118.014863
                    } // Center of Indonesia
                });

                // Get rack data
                $.ajax({
                    url: '{{ route("rack.getAllLocations") }}'
                    , method: 'GET'
                    , success: function(racks) {
                        console.log("Rack data received:", racks);

                        var bounds = new google.maps.LatLngBounds();

                        // Clear existing markers if any
                        markers.forEach(marker => marker.setMap(null));
                        markers = [];
                        infoWindows = [];

                        // Calculate total racks with valid coordinates
                        var validRacks = racks.filter(rack => rack.latitude && rack.longitude);

                        // Update text total racks
                        $('#totalRacks').html(`Total Rak: ${validRacks.length} lokasi`);

                        // Add marker for each rack
                        racks.forEach(function(rack) {
                            if (rack.latitude && rack.longitude) {
                                var lat = parseFloat(rack.latitude);
                                var lng = parseFloat(rack.longitude);

                                // Skip invalid coordinates
                                if (isNaN(lat) || isNaN(lng)) {
                                    console.warn("Invalid coordinates for rack ID:", rack.rack_id);
                                    return;
                                }

                                var position = new google.maps.LatLng(lat, lng);
                                var marker = new google.maps.Marker({
                                    position: position
                                    , map: map
                                    , title: 'Rack ID: ' + rack.rack_id
                                });

                                // Info window for each marker
                                var infoWindow = new google.maps.InfoWindow({
                                    content: `
                                <div class="p-2">
                                    <h6 class="mb-2">Serial Number Rak: ${rack.serial_number || 'N/A'}</h6>
                                    <p class="mb-1"><strong>Nama Toko:</strong> ${rack.store || 'N/A'}</p>
                                    <p class="mb-1"><strong>Jenis Rak:</strong> ${rack.type_rack || 'N/A'}</p>
                                    <p class="mb-1"><strong>Tanggal:</strong> ${formatDate(rack.timestamp)}</p>
                                    ${rack.photo ?
                                        `<img src="{{ asset('uploads/rack/') }}/${rack.photo}" class="img-fluid mt-2" style="max-width: 200px">` :
                                        '<p class="text-muted">No photo available</p>'}
                                </div>`
                                });

                                // Close other info windows when opening a new one
                                marker.addListener('click', function() {
                                    infoWindows.forEach(iw => iw.close());
                                    infoWindow.open(map, marker);
                                });

                                markers.push(marker);
                                infoWindows.push(infoWindow);
                                bounds.extend(position);
                            }
                        });

                        // Fit map to show all markers if markers exist
                        if (markers.length > 0) {
                            map.fitBounds(bounds);

                            // If only one marker, zoom out a bit
                            if (markers.length === 1) {
                                google.maps.event.addListenerOnce(map, 'bounds_changed', function() {
                                    map.setZoom(Math.min(15, map.getZoom()));
                                });
                            }
                        }
                    }
                    , error: function(xhr, status, error) {
                        console.error('Error fetching rack locations:', error);
                        alert('Failed to load rack locations. Please try again.');
                    }
                });
            });

            // Prevent multiple event handlers
            $('#mapModal').off('hidden.bs.modal').on('hidden.bs.modal', function() {
                // Clean up resources when modal is closed
                markers.forEach(marker => marker.setMap(null));
                markers = [];
                infoWindows = [];
            });
        }

    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            "use strict";

            var KTDatatablesRackButtons = function() {
                // Shared variables
                var table;
                var datatable;

                // Private functions
                const initDatatable = function() {
                    datatable = $(table).DataTable({
                        processing: true
                        , serverSide: true
                        , scrollX: true
                        , ajax: "{{ route('rack.index') }}"
                        , columns: [{
                                data: 'DT_RowIndex'
                                , name: 'DT_RowIndex'
                                , orderable: false
                                , searchable: false
                            }
                            , {
                                data: 'action'
                                , name: 'action'
                                , orderable: false
                                , searchable: false
                            }
                            , {
                                data: 'qrcode'
                                , name: 'qrcode'
                                , orderable: false
                                , searchable: false
                            }
                            , {
                                data: 'serial_number'
                                , name: 'serial_number'
                            }
                            , {
                                data: 'type_rack'
                                , name: 'type_rack'
                            }
                            , {
                                data: 'salesman_name'
                                , name: 'salesman_name'
                            }
                            , {
                                data: 'store'
                                , name: 'store'
                            }
                            , {
                                data: 'size_rack'
                                , name: 'size_rack'
                            }
                            , {
                                data: 'brand_rack'
                                , name: 'brand_rack'
                            }
                            , {
                                data: 'status'
                                , name: 'status'
                            }
                            , {
                                data: 'approval'
                                , name: 'approval'
                            }
                            , {
                                data: 'longitude'
                                , name: 'longitude'
                            }
                            , {
                                data: 'latitude'
                                , name: 'latitude'
                            }
                            , {
                                data: 'production_year'
                                , name: 'production_year'
                            }
                            , {
                                data: 'quota'
                                , name: 'quota'
                            }
                        ]
                        , 'order': []
                        , 'pageLength': 10
                    });

                    datatable.on('draw', function() {
                        KTMenu.createInstances();
                        handleDeleteRows();
                    });
                }

                // Search Datatable
                const handleSearchDatatable = () => {
                    const filterSearch = document.querySelector('[data-kt-filter="search"]');
                    filterSearch.addEventListener('keyup', function(e) {
                        datatable.search(e.target.value).draw();
                    });
                }

                // Delete handler
                const handleDeleteRows = () => {
                    document.querySelectorAll('[data-kt-customer-table-filter="delete_row"]').forEach(element => {
                        element.addEventListener('click', e => {
                            e.preventDefault();

                            const rackId = element.getAttribute('data-id');
                            const token = element.getAttribute('data-token');

                            Swal.fire({
                                text: "Apakah Anda yakin akan menghapus rak ini?"
                                , icon: "warning"
                                , showCancelButton: true
                                , buttonsStyling: false
                                , confirmButtonText: "Ya, hapus!"
                                , cancelButtonText: "Tidak, batal"
                                , customClass: {
                                    confirmButton: "btn fw-bold btn-danger"
                                    , cancelButton: "btn fw-bold btn-active-light-primary"
                                }
                            }).then(function(result) {
                                if (result.value) {
                                    // Show loading indication
                                    element.setAttribute('disabled', 'disabled');

                                    // Create form element
                                    const form = document.createElement('form');
                                    form.method = 'POST';
                                    form.action = `/rack/${rackId}`;

                                    // Add CSRF token
                                    const csrfInput = document.createElement('input');
                                    csrfInput.type = 'hidden';
                                    csrfInput.name = '_token';
                                    csrfInput.value = token;
                                    form.appendChild(csrfInput);

                                    // Add method override
                                    const methodInput = document.createElement('input');
                                    methodInput.type = 'hidden';
                                    methodInput.name = '_method';
                                    methodInput.value = 'DELETE';
                                    form.appendChild(methodInput);

                                    // Add form to document and submit
                                    document.body.appendChild(form);

                                    // Submit form using fetch
                                    fetch(form.action, {
                                            method: 'POST'
                                            , body: new FormData(form)
                                            , headers: {
                                                'Accept': 'application/json'
                                            }
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            // Remove loading indication
                                            element.removeAttribute('disabled');

                                            if (data.success) {
                                                Swal.fire({
                                                    text: data.message || "Rak berhasil dihapus!"
                                                    , icon: "success"
                                                    , buttonsStyling: false
                                                    , confirmButtonText: "Ok!"
                                                    , customClass: {
                                                        confirmButton: "btn fw-bold btn-primary"
                                                    }
                                                }).then(function() {
                                                    // Refresh datatable
                                                    datatable.ajax.reload();
                                                });
                                            } else {
                                                Swal.fire({
                                                    text: data.message || "Gagal menghapus rak!"
                                                    , icon: "error"
                                                    , buttonsStyling: false
                                                    , confirmButtonText: "Ok!"
                                                    , customClass: {
                                                        confirmButton: "btn fw-bold btn-primary"
                                                    }
                                                });
                                            }
                                        })
                                        .catch(error => {
                                            // Remove loading indication
                                            element.removeAttribute('disabled');

                                            console.error('Error:', error);
                                            Swal.fire({
                                                text: "Terjadi kesalahan saat menghapus rak!"
                                                , icon: "error"
                                                , buttonsStyling: false
                                                , confirmButtonText: "Ok!"
                                                , customClass: {
                                                    confirmButton: "btn fw-bold btn-primary"
                                                }
                                            });
                                        })
                                        .finally(() => {
                                            // Clean up the form
                                            document.body.removeChild(form);
                                        });
                                }
                            });
                        });
                    });
                };

                // Public methods
                return {
                    init: function() {
                        table = document.querySelector('#rack-table');

                        if (!table) {
                            return;
                        }

                        initDatatable();
                        handleSearchDatatable();
                        handleDeleteRows();
                    }
                };
            }();

            // On document ready
            KTUtil.onDOMContentLoaded(function() {
                KTDatatablesRackButtons.init();
            });
        });

    </script>
    <!-- Load Google Maps API with proper callback -->
    <script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&callback=initMap" async defer></script>
    @endpush
