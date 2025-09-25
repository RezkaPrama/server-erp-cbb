@extends('layouts.app')
@section('title')Tracking Mapping Sales @endsection
@section('subtitle')Tracking Mapping Sales @endsection
@section('menuUtama')CRM @endsection
@section('menuItem')Linimasa @endsection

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

    .mode-button {
        background: none;
        border: none;
        cursor: pointer;
    }

    .mode-button img {
        width: 30px;
        height: 30px;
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
                        <h5 class="mb-0">Tracking Mapping Sales</h5>
                    </div>
                </div>

                <div class="card-body">
                    <form id="filter-form" class="d-sm-flex align-items-center">
                        <div class="col-lg-3 me-3">
                            <div class="form-group">
                                <label for="sales_select" class="control-label">Pilih Sales :</label>
                                <div class="form-control-feedback form-control-feedback-start flex-grow-1 mb-3 mb-sm-0">
                                    <select class="form-select form-select-solid select" name="id_user" id="sales_select" required>
                                        <option value="">Pilih Sales ...</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div style="display: none;">
                            <input type="text" id="salesman_id" class="form-control" name="salesman_id">
                        </div>

                        <div class="col-lg-3 me-3">
                            <div class="form-group">
                                <label for="date_from" class="control-label">Dari Tanggal :</label>
                                <input type="date" id="date_from" class="form-control" name="date_from">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label for="date_to" class="control-label">Sampai Tanggal :</label>
                                <input type="date" id="date_to" class="form-control" name="date_to">
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-lg-8 ms-lg-auto text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ph-check me-1"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-lg mt-10" id="maps-content" style="display: none;">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h5 class="mb-0">Linimasa Tracking Map</h5>
                    </div>
                </div>

                <div class="card-body">
                    <p class="mb-3">Histori Linimasa Anda</p>
                    <div id="map" style="width: 100%; height: 500px;"></div>
                    <div class="map-loading" id="map-loading" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                @can('tracking mapping sales.maps')
                <div class="card-footer d-flex justify-content-end">
                    <button type="button" id="show-mapping" class="btn btn-success">Tampilkan Mapping RSM & ASUP</button>
                </div>
                @endcan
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
                    <h2 class="fs-2x fw-bolder mb-5">Tracking Mapping Sales</h2>
                    <p class="text-gray-700 fs-4 fw-bold mb-10">Lihat Mapping Toko yang dilakukan Supervisor anda.</p>
                    <div class="text-center px-4">
                        <img class="mw-100 mh-300px" alt="" src="{{ asset('assets/media/illustrations/dozzy-1/17.png') }}">
                    </div>
                    <p class="text-gray-700 mt-5">Silakan pilih sales dan tanggal pada form di atas untuk melihat Histori kunjungan anda & klik tampilkan mapping untuk lihat track mapping SPV.</p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>

<script>
    // Google Maps initialization variables
    let map = null;
    let directionsService = null;
    let directionsRenderer = null;
    let markers = [];
    let salesMarkers = [];
    let mappingMarkers = [];
    let mapInitialized = false;

    function initMap() {
        console.log("Google Maps API loaded and initMap called");
        try {
            const mapElement = document.getElementById('map');
            if (!mapElement) {
                console.error('Map element not found');
                return;
            }

            window.map = new google.maps.Map(mapElement, {
                center: {
                    lat: -6.2088
                    , lng: 106.8456
                }, // Jakarta center
                zoom: 8
                , mapTypeControl: true
                , streetViewControl: false
                , fullscreenControl: true
            });

            window.directionsService = new google.maps.DirectionsService();
            window.directionsRenderer = new google.maps.DirectionsRenderer({
                suppressMarkers: true
            });
            window.directionsRenderer.setMap(window.map);

            mapInitialized = true;
            console.log("Map initialized successfully");
        } catch (error) {
            console.error("Error initializing map:", error);
        }
    }

</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log("DOM loaded");
        initializeComponents();
        initializeEventListeners();

        // Add event listener for show-mapping button
        if (document.getElementById('show-mapping')) {
            document.getElementById('show-mapping').addEventListener('click', function() {
                showMappingData();
            });
        }

    });

    function initializeComponents() {
        console.log("Initializing components");
        // Initialize Select2 for sales selection
        $('#sales_select').select2({
            ajax: {
                url: '{{ route("trackingSales.getSales") }}'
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

        // Set default dates
        const today = new Date();
        document.getElementById('date_from').valueAsDate = today;
        document.getElementById('date_to').valueAsDate = today;
    }

    function initializeEventListeners() {
        console.log("Initializing event listeners");
        // Handle sales select change
        $('#sales_select').on('select2:select', function(e) {
            var selectedData = e.params.data;
            document.getElementById('salesman_id').value = selectedData.id;
            console.log('Salesman ID set to:', selectedData.id);
        });

        // Handle form submission
        document.getElementById('filter-form').addEventListener('submit', function(e) {
            e.preventDefault();

            var salesman_id = document.getElementById('salesman_id').value;
            if (!salesman_id) {
                salesman_id = document.getElementById('sales_select').value;
            }
            var date_from = document.getElementById('date_from').value;
            var date_to = document.getElementById('date_to').value;

            if (!salesman_id || !date_from || !date_to) {
                Swal.fire({
                    text: 'Silakan pilih sales dan tanggal terlebih dahulu'
                    , icon: 'warning'
                    , toast: true
                    , showConfirmButton: false
                    , position: 'top-end'
                    , timer: 3000
                });
                return;
            }

            console.log('Submitting search with:', salesman_id, date_from, date_to);

            // Make sure map is initialized
            if (!mapInitialized && typeof google !== 'undefined') {
                console.log("Initializing map before fetching data");
                initMap();
            }

            fetchLocationData(salesman_id, date_from, date_to);
        });

        
    }

    function fetchLocationData(salesman_id, date_from, date_to) {
        // Show loading indicator
        Swal.fire({
            title: 'Loading...'
            , text: 'Mengambil data tracking sales'
            , allowOutsideClick: false
            , showConfirmButton: false
            , willOpen: () => {
                Swal.showLoading();
            }
        });

        // Show map and history containers but with loading indicator
        document.getElementById('maps-content').style.display = 'block';
        document.getElementById('map-loading').style.display = 'flex';
        document.getElementById('history-content').style.display = 'block';
        document.getElementById('location-list').innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-3">Memuat data...</p></div>';
        document.getElementById('initial_state').style.display = 'none';

        // Update the URL to include date_from and date_to parameters
        fetch('{{ route("trackingSales.getLocations") }}?salesman_id=' + salesman_id + '&date_from=' + date_from + '&date_to=' + date_to)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Received data:', data);
                Swal.close();
                document.getElementById('map-loading').style.display = 'none';

                // Clear previous markers
                clearMarkers();

                // Ensure map is shown
                document.getElementById('maps-content').style.display = 'block';

                if (data.length >= 2) {
                    displayRouteWithWaypointLimit(data);
                    addGreenMarkers(data);
                    historyTrack(data);

                    // Show map and history content
                    document.getElementById('maps-content').style.display = 'block';
                    document.getElementById('history-content').style.display = 'block';
                    document.getElementById('initial_state').style.display = 'none';
                } else if (data.length == 1) {
                    addSingleGreenMarker(data[0]);
                    historyTrack(data);

                    document.getElementById('maps-content').style.display = 'block';
                    document.getElementById('history-content').style.display = 'block';
                    document.getElementById('initial_state').style.display = 'none';
                } else {
                    Swal.fire({
                        text: 'Data Kosong pada tanggal tersebut'
                        , icon: 'warning'
                        , toast: true
                        , showConfirmButton: false
                        , position: 'top-end'
                        , timer: 3000
                    });
                    document.getElementById('maps-content').style.display = 'none';
                    document.getElementById('history-content').style.display = 'none';
                    document.getElementById('initial_state').style.display = 'block';
                }
            })
            .catch(error => {
                Swal.close();
                document.getElementById('map-loading').style.display = 'none';
                console.error('Error fetching locations:', error);
                Swal.fire({
                    text: 'Error fetching locations from server: ' + error.message
                    , icon: 'error'
                    , toast: true
                    , showConfirmButton: false
                    , position: 'top-end'
                    , timer: 3000
                });
                document.getElementById('maps-content').style.display = 'none';
                document.getElementById('history-content').style.display = 'none';
                document.getElementById('initial_state').style.display = 'block';
            });
    }

    function displayRouteWithWaypointLimit(locations) {
        const MAX_WAYPOINTS = 25;
        let routeSegments = [];

        for (let i = 0; i < locations.length; i += MAX_WAYPOINTS) {
            let end = Math.min(i + MAX_WAYPOINTS, locations.length - 1);
            routeSegments.push(locations.slice(i, end + 1));
        }

        routeSegments.forEach((segment, index) => {
            let origin = {
                lat: parseFloat(segment[0].latitude)
                , lng: parseFloat(segment[0].longitude)
            };
            let destination = {
                lat: parseFloat(segment[segment.length - 1].latitude)
                , lng: parseFloat(segment[segment.length - 1].longitude)
            };
            let waypoints = segment.slice(1, -1).map(location => ({
                location: {
                    lat: parseFloat(location.latitude)
                    , lng: parseFloat(location.longitude)
                }
                , stopover: true
            }));

            calculateAndDisplayRoute(origin, destination, waypoints);
        });
    }

    function calculateAndDisplayRoute(origin, destination, waypoints) {
        window.directionsService.route({
            origin: origin
            , destination: destination
            , waypoints: waypoints
            , travelMode: google.maps.TravelMode.DRIVING
            , optimizeWaypoints: false
        }, function(response, status) {
            if (status === 'OK') {
                window.directionsRenderer.setDirections(response);
            } else {
                console.log('Directions request failed due to ' + status);
                Swal.fire({
                    text: 'Terdeteksi Sales tidak melakukan Check Out'
                    , icon: 'warning'
                    , toast: true
                    , showConfirmButton: false
                    , position: 'top-end'
                    , timer: 3000
                });
                // Use straight lines instead
                drawStraightLinesAndCalculateDistances(waypoints.map(wp => wp.location));
            }
        });
    }

    // Function to show mapping data
    function showMappingData() {
        // Show loading indicator
        Swal.fire({
            title: 'Loading...'
            , text: 'Mengambil data mapping'
            , allowOutsideClick: false
            , showConfirmButton: false
            , willOpen: () => {
                Swal.showLoading();
            }
        });

        fetch('{{ route("trackingSales.getMapping") }}')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Received mapping data:', data);
                Swal.close();

                if (data.length === 0) {
                    Swal.fire({
                        text: 'Data Mapping Toko masih Kosong !'
                        , icon: 'warning'
                        , toast: true
                        , showConfirmButton: false
                        , position: 'top-end'
                        , timer: 3000
                    });
                } else {
                    // Clear mapping markers before adding new ones
                    clearMappingMarkers();
                    addRedMarkers(data);
                }
            })
            .catch(error => {
                Swal.close();
                console.error('Error fetching mapping data:', error);
                Swal.fire({
                    text: 'Error fetching mapping data: ' + error.message
                    , icon: 'error'
                    , toast: true
                    , showConfirmButton: false
                    , position: 'top-end'
                    , timer: 3000
                });
            });
    }

    // Function to clear mapping markers
    function clearMappingMarkers() {
        for (let i = 0; i < mappingMarkers.length; i++) {
            mappingMarkers[i].setMap(null);
        }
        mappingMarkers = [];
    }

    // Function to add red markers for mapping data
    function addRedMarkers(locations) {
        locations.forEach(location => {
            let marker = new google.maps.Marker({
                position: {
                    lat: parseFloat(location.latitude)
                    , lng: parseFloat(location.longitude)
                }
                , map: window.map
                , icon: createMarkerIcon('#EF4444')
                , title: location.name || location.name_store
            });

            let contentString = '<div>' +
                '<strong>Nama: ' + (location.name || location.name_store) + '</strong><br>' +
                '<div>Alamat: ' + (location.address || location.address_store) + '</div><br>' +
                '</div>';

            let infowindow = new google.maps.InfoWindow({
                content: contentString
            });

            marker.addListener('click', function() {
                infowindow.open(window.map, marker);
            });

            mappingMarkers.push(marker);
        });
    }

    function clearMarkers() {
        // Clear all existing markers
        for (let i = 0; i < salesMarkers.length; i++) {
            salesMarkers[i].setMap(null);
        }
        salesMarkers = [];

        for (let i = 0; i < mappingMarkers.length; i++) {
            mappingMarkers[i].setMap(null);
        }
        mappingMarkers = [];

        if (window.directionsRenderer) {
            window.directionsRenderer.setMap(null);
            window.directionsRenderer = new google.maps.DirectionsRenderer({
                suppressMarkers: true
            });
            window.directionsRenderer.setMap(window.map);
        }
    }

    function createMarkerIcon(color) {
        return {
            path: google.maps.SymbolPath.CIRCLE
            , fillColor: color
            , fillOpacity: 1
            , strokeColor: '#FFFFFF'
            , strokeWeight: 1
            , scale: 8
        };
    }

    function addGreenMarkers(locations) {
        locations.forEach((location, index) => {
            let marker = new google.maps.Marker({
                position: {
                    lat: parseFloat(location.latitude)
                    , lng: parseFloat(location.longitude)
                }
                , map: window.map
                , icon: createMarkerIcon('#059669')
                , title: location.name_store
            });

            let contentString = '<div>' +
                '<strong>Nama Toko: ' + location.name_store + '</strong><br>' +
                '<div>Waktu Check In Toko: ' + formatDateTime(location.timestamp_checkin) + '</div><br>' +
                '<div>Waktu Check Out Toko: ' + (location.timestamp_checkout ? formatDateTime(location.timestamp_checkout) : 'Belum checkout') + '</div><br>' +
                '<div>Hasil: ' + location.result + '</div><br>' +
                '</div>';

            let infowindow = new google.maps.InfoWindow({
                content: contentString
            });

            marker.addListener('click', function() {
                infowindow.open(window.map, marker);
            });

            salesMarkers.push(marker);
            window['marker_' + index] = marker;
            window['infoWindow_' + index] = infowindow;
        });
    }

    function addSingleGreenMarker(location) {
        let marker = new google.maps.Marker({
            position: {
                lat: parseFloat(location.latitude)
                , lng: parseFloat(location.longitude)
            }
            , map: window.map
            , icon: createMarkerIcon('#059669')
            , title: location.name_store
        });

        let contentString = '<div>' +
            '<strong>Nama Toko: ' + location.name_store + '</strong><br>' +
            '<div>Waktu Check In Toko: ' + formatDateTime(location.timestamp_checkin) + '</div><br>' +
            '<div>Waktu Check Out Toko: ' + (location.timestamp_checkout ? formatDateTime(location.timestamp_checkout) : 'Belum checkout') + '</div><br>' +
            '<div>Hasil: ' + location.result + '</div><br>' +
            '</div>';

        let infowindow = new google.maps.InfoWindow({
            content: contentString
        });

        // Center map on the single location
        window.map.setCenter({
            lat: parseFloat(location.latitude)
            , lng: parseFloat(location.longitude)
        });
        window.map.setZoom(15);

        infowindow.open(window.map, marker);
        salesMarkers.push(marker);
    }

    function drawStraightLinesAndCalculateDistances(locations) {
        for (let i = 0; i < locations.length - 1; i++) {
            let point1 = locations[i];
            let point2 = locations[i + 1];

            let polyline = new google.maps.Polyline({
                path: [point1, point2]
                , geodesic: true
                , strokeColor: '#FF0000'
                , strokeOpacity: 0.7
                , strokeWeight: 2
            });

            polyline.setMap(window.map);
        }
    }

    function calculateDistance(point1, point2) {
        var R = 6371; // Radius of the earth in km
        var dLat = deg2rad(parseFloat(point2.latitude) - parseFloat(point1.latitude));
        var dLng = deg2rad(parseFloat(point2.longitude) - parseFloat(point1.longitude));
        var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(deg2rad(parseFloat(point1.latitude))) * Math.cos(deg2rad(parseFloat(point2.latitude))) *
            Math.sin(dLng / 2) * Math.sin(dLng / 2);
        var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        var distance = R * c;
        return distance;
    }

    function deg2rad(deg) {
        return deg * (Math.PI / 180);
    }

    function formatDateTime(dateTimeStr) {
        if (!dateTimeStr) return 'N/A';
        return moment(dateTimeStr).format('DD MMM YYYY HH:mm');
    }

    function historyTrack(locations) {
        var locationList = document.getElementById('location-list');
        var htmlToAdd = '';

        locations.forEach(function(location, index) {
            // Calculate time difference if both checkin and checkout exist
            let duration = '';
            if (location.timestamp_checkin && location.timestamp_checkout) {
                const checkin = moment(location.timestamp_checkin);
                const checkout = moment(location.timestamp_checkout);
                const diff = moment.duration(checkout.diff(checkin));
                const hours = Math.floor(diff.asHours());
                const minutes = diff.minutes();
                duration = `${hours}h ${minutes}m`;
            }

            // Calculate distance to next location
            let distanceText = '';
            if (index < locations.length - 1) {
                const nextLoc = locations[index + 1];
                const distance = calculateDistance(location, nextLoc);
                distanceText = `${distance.toFixed(2)} km`;
            }

            // Create timeline item
            htmlToAdd += `
                <div class="d-flex align-items-center mb-6 location-item" data-index="${index}">
                        <span data-kt-element="bullet" class="bullet bullet-vertical d-flex align-items-center min-h-70px mh-100 me-4 bg-success"></span>
                        <div class="flex-grow-1 me-5">
                            <div class="text-gray-800 fw-bold fs-2"># ${index + 1} ${location.name_store}</div>
                            <div class="text-gray-800 fw-bold fs-2"> <i class="ph-clock me-1"></i> 
                                ${formatDateTime(location.timestamp_checkin)} - 
                                ${location.timestamp_checkout ? 
                                        `${formatDateTime(location.timestamp_checkout)}
                                        ` : 
                                        `-`
                                    }
                                <span class="text-gray-400 fw-bold fs-7">(Check in -Check out Kunjungan Toko)</span>
                            </div>

                            ${location.timestamp_checkout ? 
                                `<div class="text-gray-400 fw-bold fs-7"><i class="ph-timer me-1"></i> Durasi: 
                                    <a href="javascript:void(0)" class="text-primary opacity-75-hover fw-bold">${duration}</a>
                                </div>` : 
                                `<div class="timestamp">
                                    <span class="badge badge-danger">Belum checkout</span>
                                </div>`
                            }
                            
                            <div class="text-gray-700 fw-bold fs-6"> <i class="ph-map-pin me-1"></i> 
                                ${location.latitude}, ${location.longitude}
                            </div>

                            ${location.result ? 
                                `<div class="text-gray-400 fw-bold fs-7">Hasil Kunjungan:
                                    <a href="javascript:void(0)" class="text-primary opacity-75-hover fw-bold">${location.result}</a>
                                </div>` : ''
                            }

                        </div>
                    </div>
                `;

            // Add connector between locations
            if (index < locations.length - 1) {
                htmlToAdd += `
                <div class="separator separator-content border-danger my-15 location-connector">
                    <i class="ph-car"></i>  <div>${distanceText} ke lokasi berikutnya</div>
                </div>`;
            }
        });

        locationList.innerHTML = htmlToAdd;

        // Add click handler to location items to highlight on map
        document.querySelectorAll('.location-item').forEach((item) => {
            item.addEventListener('click', () => {
                const index = item.getAttribute('data-index');
                const location = locations[index];
                const position = {
                    lat: parseFloat(location.latitude)
                    , lng: parseFloat(location.longitude)
                };

                // Center map on this location
                window.map.setCenter(position);
                window.map.setZoom(16);

                // If we have stored info windows, use them
                if (window['infoWindow_' + index] && window['marker_' + index]) {
                    const infoWindow = window['infoWindow_' + index];
                    const marker = window['marker_' + index];

                    // Close all other info windows first
                    for (let i = 0; i < locations.length; i++) {
                        if (i != index && window['infoWindow_' + i]) {
                            window['infoWindow_' + i].close();
                        }
                    }

                    infoWindow.open(window.map, marker);

                    // Highlight the timeline item
                    document.querySelectorAll('.location-item').forEach(el => {
                        el.style.backgroundColor = '';
                    });
                    item.style.backgroundColor = '#f1faf9';
                }
            });
        });
    }

</script>

<script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsApiKey }}&callback=initMap" async defer></script>
@endpush
