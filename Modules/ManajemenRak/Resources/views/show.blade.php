@extends('layouts.app')
@section('title')Manajemen Rak @endsection
@section('subtitle')Lihat Histori Manajemen Rak @endsection
@section('menuUtama')CRM @endsection
@section('menuItem')Rak @endsection

@section('styles')
<style>
    #map {
        height: 500px;
        width: 100%;
    }

    .mode-button {
        background: none;
        border: none;
        cursor: pointer;
    }

    .mode-button img {
        width: 30px;
        height: 30px;
    }

    .center-container {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .card-img-actions {
        width: 400px;
        height: 400px;
    }

    .card-img {
        object-fit: cover;
        width: 100%;
        height: 100%;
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
                        <h5 class="mb-0">Histori Manajemen Rak</h5>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-8">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th class="ps-0 fw-bold" width="150">Jenis Rak</th>
                                    <td>{{ $rack->type_rack }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0 fw-bold">Brand Rak</th>
                                    <td><span class="badge badge-secondary">
                                            {{ ucfirst($rack->brand_rack) }}
                                        </span></td>
                                </tr>
                                <tr>
                                    <th class="ps-0 fw-bold">Ukuran Rak</th>
                                    <td>{{ $rack->size_rack }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0 fw-bold">Kondisi Rak</th>
                                    <td>
                                        <span class="badge badge-secondary">
                                            {{ ucfirst($rack->status) }}
                                        </span>
                                    </td>
                                </tr>

                                {{-- @if($plan->type == 'Online')
                                <tr>
                                    <th class="ps-0 fw-bold">Toko Online</th>
                                    <td>
                                        <span class="badge badge-light-primary">
                                            {{ $plan->warehouse }}
                                </span>
                                </td>
                                </tr>
                                @endif --}}
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th class="ps-0 fw-bold">Kuota Rak</th>
                                    <td><span class="badge badge-secondary">
                                            {{ ucfirst($rack->quota) }}
                                        </span></td>
                                </tr>
                                <tr>
                                    <th class="ps-0 fw-bold">Tahun Pembuatan Rak</th>
                                    <td><span class="badge badge-secondary">
                                            {{ ucfirst($rack->production_year) }}
                                        </span></td>
                                </tr>
                                <tr>
                                    <th class="ps-0 fw-bold">Status</th>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ ucfirst($rack->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card shadow-lg mt-10" id="history-content">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h5 class="mb-0">Foto Rak</h5>
                    </div>
                </div>
                <div class="card-body">
                    @if ($rack->photo)
                    <div class="card-img-actions mb-3" style="width: 300px; height: 300px;">
                        <img class="card-img img-fluid" src="{{ asset('uploads/rack/' . $rack->photo) }}" alt="">
                    </div>
                    @endif
                </div>
            </div>

            <div class="card shadow-lg mt-10" id="maps-content">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h5 class="mb-0">Track Rak</h5>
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
                <div class="mb-3">
                    <div class="border p-3 rounded">
                        <div class="list-feed list-feed-solid">
                            @php
                            // Menghitung jumlah baris
                            $location_count = count($rakTimeline);
                            @endphp

                            <div id="location-list">
                                @if ($location_count > 0)
                                @php $counter = 1; @endphp
                                @foreach ($rakTimeline as $location)
                                <div class="list-feed-item border-teal" data-lat="{{ $location->latitude }}" data-lng="{{ $location->longitude }}">
                                    <strong>#{{ $counter }}</strong>
                                    <div class="place-name"></div>
                                    Lokasi <strong>{{ $location->store }}</strong> - Latitude: {{ $location->latitude }}, Longitude: {{ $location->longitude }}
                                </div>
                                @php $counter++; @endphp
                                @endforeach
                                @else
                                <div class="alert alert-warning alert-dismissible fade show">
                                    <span class="fw-semibold">Info!</span> Data Lokasi Rak Masih kosong.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-end">
                    <a href="{{ route('rack.index') }}" type="button" class="btn btn-primary waves-effect mr-2"><i class="icon-circle-left2 mr-2"></i> Kembali</a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')

<script>
    // Fungsi global untuk diakses oleh callback Google Maps API
    function initMap() {
        console.log("initMap function executed");

        // Inisialisasi peta
        var map = new google.maps.Map(document.getElementById('map'), {
            center: {
                lat: -6.2088
                , lng: 106.8456
            }, // Default ke Jakarta
            zoom: 8
        });

        // Inisialisasi DirectionsService dan DirectionsRenderer
        var directionsService = new google.maps.DirectionsService();
        var directionsRenderer = new google.maps.DirectionsRenderer();
        directionsRenderer.setMap(map);

        // Ambil ID rak dari URL saat ini
        var pathParts = window.location.pathname.split('/');
        var rackId = pathParts[pathParts.length - 1];

        console.log("Requesting rack locations for ID:", rackId);

        // Tampilkan loading
        $('#map-loading').show();

        // Ambil data lokasi rak dari server
        $.ajax({
            url: '{{ route("rack.getLocationsForMap", "") }}/' + rackId
            , method: 'GET'
            , dataType: 'json'
            , success: function(data) {
                console.log("Received location data:", data);
                $('#map-loading').hide();

                if (data.length >= 2) {
                    // Jika ada minimal 2 lokasi, buat rute
                    var origin = {
                        lat: parseFloat(data[0].latitude)
                        , lng: parseFloat(data[0].longitude)
                    };

                    var destination = {
                        lat: parseFloat(data[data.length - 1].latitude)
                        , lng: parseFloat(data[data.length - 1].longitude)
                    };

                    // Buat array waypoints dari lokasi antara
                    var waypoints = [];
                    for (var i = 1; i < data.length - 1; i++) {
                        waypoints.push({
                            location: {
                                lat: parseFloat(data[i].latitude)
                                , lng: parseFloat(data[i].longitude)
                            }
                            , stopover: true
                        });
                    }

                    // Hitung dan tampilkan rute
                    directionsService.route({
                        origin: origin
                        , destination: destination
                        , waypoints: waypoints
                        , travelMode: google.maps.TravelMode.DRIVING
                    }, function(response, status) {
                        if (status === 'OK') {
                            directionsRenderer.setDirections(response);
                        } else {
                            console.error('Directions request failed due to ' + status);
                            showError('Gagal menampilkan rute: ' + status);
                        }
                    });

                } else if (data.length === 1) {
                    // Jika hanya ada 1 lokasi, tampilkan marker
                    var location = data[0];
                    var position = new google.maps.LatLng(
                        parseFloat(location.latitude)
                        , parseFloat(location.longitude)
                    );

                    // Set center dan zoom
                    map.setCenter(position);
                    map.setZoom(14);

                    // Tambahkan marker
                    var marker = new google.maps.Marker({
                        position: position
                        , map: map
                        , label: 'A'
                    });

                    // Tambahkan info window
                    var infoWindow = new google.maps.InfoWindow({
                        content: '<div><strong>Lokasi Rak</strong><br>' + location.store + '</div>'
                    });

                    marker.addListener('click', function() {
                        infoWindow.open(map, marker);
                    });

                } else {
                    // Jika tidak ada data lokasi
                    console.warn("No location data available");
                    showError('Data Lokasi Rak Masih kosong');
                }
            }
            , error: function(xhr, status, error) {
                $('#map-loading').hide();
                console.error("Error fetching locations:", error);
                showError('Error mengambil data lokasi: ' + error);
            }
        });

        // Fungsi untuk menampilkan error
        function showError(message) {
            swalInit.fire({
                text: message
                , icon: 'warning'
                , toast: true
                , showConfirmButton: false
                , position: 'top-end'
                , timer: 3000
            });
        }
    }

    // Script yang berjalan saat dokumen siap
    $(document).ready(function() {
        console.log("Document ready");

        // Inisialisasi SweetAlert
        var swalInit = swal.mixin({
            buttonsStyling: false
            , customClass: {
                confirmButton: 'btn btn-primary'
                , cancelButton: 'btn btn-light'
                , denyButton: 'btn btn-light'
                , input: 'form-control'
            }
        });

        // Fungsi untuk mendapatkan nama tempat berdasarkan koordinat
        function getPlaceName(lat, lng, callback) {
            var geocoder = new google.maps.Geocoder();
            var latlng = {
                lat: parseFloat(lat)
                , lng: parseFloat(lng)
            };

            geocoder.geocode({
                'location': latlng
            }, function(results, status) {
                if (status === 'OK') {
                    if (results[0]) {
                        callback(results[0].formatted_address);
                    } else {
                        callback('Tidak ada nama tempat ditemukan');
                    }
                } else {
                    callback('Geocoder failed due to: ' + status);
                }
            });
        }

        // Panggil getPlaceName untuk setiap item lokasi
        $('#location-list .list-feed-item').each(function() {
            var $item = $(this);
            var lat = $item.data('lat');
            var lng = $item.data('lng');

            if (lat && lng) {
                getPlaceName(lat, lng, function(placeName) {
                    $item.find('.place-name').text('Nama Tempat: ' + placeName);
                });
            }
        });

        // Fungsi print QR Code
        window.printQRCode = function(rakId) {
            var printWindow = window.open('/admin/crm/rack/print-qrcode/' + rakId, '_blank');
            printWindow.onload = function() {
                printWindow.print();
            };
        };
    });

</script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&callback=initMap" async defer></script>
@endpush
