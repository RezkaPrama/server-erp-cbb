@extends('layouts.app')
@section('title')Linimasa @endsection
@section('subtitle')Tracking Kunjungan Sales @endsection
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
                        <h5 class="mb-0">Cari Linimasa Sales</h5>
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
                        <div class="ms-sm-3 mb-3 mb-sm-0">
                            <input type="date" id="date" class="form-control" name="date">
                        </div>

                        <div class="ms-sm-3">
                            <button type="submit" class="btn btn-primary">Lihat Kunjungan</button>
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
                    <h2 class="fs-2x fw-bolder mb-5">Linimasa Sales</h2>
                    <p class="text-gray-700 fs-4 fw-bold mb-10">Tracking Histori Kunjungan Sales.</p>
                    <div class="text-center px-4">
                        <img class="mw-100 mh-300px" alt="" src="{{ asset('assets/media/illustrations/sketchy-1/5.png') }}">
                    </div>
                    <p class="text-gray-700 mt-5">Silakan pilih sales dan tanggal pada form di atas untuk melihat linimasa kunjungan.</p>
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
    // Google Maps initialization variables
    let map = null;
    let directionsService = null;
    let directionsRenderer = null;
    let markers = [];
    let mapInitialized = false;
    // Add this at the top level
    function initMap() {
        console.log("Google Maps API loaded and initMap called");
        // Your existing initMap code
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
            , });

            window.directionsService = new google.maps.DirectionsService();
            window.directionsRenderer = new google.maps.DirectionsRenderer({
                suppressMarkers: false
                , preserveViewport: false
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

        // Handle form submission
        document.getElementById('filter-form').addEventListener('submit', function(e) {
            e.preventDefault();

            var salesman_id = document.getElementById('salesman_id').value;
            if (!salesman_id) {
                salesman_id = document.getElementById('sales_select').value;
            }
            var date = document.getElementById('date').value;

            if (!salesman_id || !date) {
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

            console.log('Submitting search with:', salesman_id, date);

            // Make sure map is initialized
            if (!mapInitialized && typeof google !== 'undefined') {
                console.log("Initializing map before fetching data");
                initMap();
            }

            fetchLocationData(salesman_id, date);
        });

        // Handle export button click
        document.getElementById('export-excel').addEventListener('click', function() {
            var salesman_id = document.getElementById('salesman_id').value;
            var date = document.getElementById('date').value;

            if (!salesman_id || !date) {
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

            // Redirect to export URL
            window.location.href = '{{ route("linimasa.exportExcel") }}?salesman_id=' + salesman_id + '&date=' + date;
        });
    }

    function fetchLocationData(salesman_id, date) {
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

        fetch('{{ route("linimasa.getLocationsForMap") }}?salesman_id=' + salesman_id + '&date=' + date)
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

                // Ensure map is shown
                document.getElementById('maps-content').style.display = 'block';

                if (data.length >= 2) {
                    // Clear previous routes and markers
                    if (window.directionsRenderer) {
                        window.directionsRenderer.setMap(null);
                        window.directionsRenderer = new google.maps.DirectionsRenderer();
                        window.directionsRenderer.setMap(window.map);
                    }

                    clearMarkers();

                    var origin = {
                        lat: parseFloat(data[0].latitude)
                        , lng: parseFloat(data[0].longitude)
                    };
                    var destination = {
                        lat: parseFloat(data[data.length - 1].latitude)
                        , lng: parseFloat(data[data.length - 1].longitude)
                    };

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

                    calculateAndDisplayRoute(origin, destination, waypoints, data);
                    // drawStraightLinesAndCalculateDistances(data);
                    historyTrack(data);

                    // Show map and history content
                    document.getElementById('maps-content').style.display = 'block';
                    document.getElementById('history-content').style.display = 'block';
                    document.getElementById('initial_state').style.display = 'none';

                    // Center and zoom map to fit all markers
                    adjustMapBounds(data);

                } else if (data.length == 1) {
                    // Clear previous routes and markers
                    if (window.directionsRenderer) {
                        window.directionsRenderer.setMap(null);
                        window.directionsRenderer = new google.maps.DirectionsRenderer();
                        window.directionsRenderer.setMap(window.map);
                    }

                    clearMarkers();

                    var singleLocation = {
                        lat: parseFloat(data[0].latitude)
                        , lng: parseFloat(data[0].longitude)
                    };

                    window.map.setCenter(singleLocation);
                    window.map.setZoom(15);

                    var marker = new google.maps.Marker({
                        position: singleLocation
                        , map: window.map
                        , title: data[0].name_store
                        , animation: google.maps.Animation.DROP
                    });

                    markers.push(marker);

                    var contentString = '<div style="max-width: 250px;">' +
                        '<h5>' + data[0].name_store + '</h5>' +
                        '<p><strong>Check In:</strong> ' + formatDateTime(data[0].timestamp_checkin) + '</p>' +
                        (data[0].timestamp_checkout ? '<p><strong>Check Out:</strong> ' + formatDateTime(data[0].timestamp_checkout) + '</p>' : '<p><span class="badge bg-danger">Belum checkout</span></p>') +
                        '<p><strong>Hasil:</strong> ' + data[0].result + '</p>' +
                        '</div>';

                    var infowindow = new google.maps.InfoWindow({
                        content: contentString
                    });

                    marker.addListener('click', function() {
                        infowindow.open(window.map, marker);
                    });

                    // Open info window by default for single location
                    infowindow.open(window.map, marker);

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

    function clearMarkers() {
        // Clear all existing markers
        if (markers && markers.length > 0) {
            markers.forEach(marker => {
                marker.setMap(null);
            });
        }
        markers = [];
    }

    function adjustMapBounds(locations) {
        if (!locations || locations.length === 0) return;

        const bounds = new google.maps.LatLngBounds();

        locations.forEach(location => {
            bounds.extend(new google.maps.LatLng(
                parseFloat(location.latitude), parseFloat(location.longitude)
            ));
        });

        window.map.fitBounds(bounds);

        // Add some padding
        const listener = google.maps.event.addListener(window.map, "idle", function() {
            if (window.map.getZoom() > 16) window.map.setZoom(16);
            google.maps.event.removeListener(listener);
        });
    }

    function calculateAndDisplayRoute(origin, destination, waypoints, locations) {
        window.directionsService.route({
            origin: origin
            , destination: destination
            , waypoints: waypoints
            , travelMode: google.maps.TravelMode.DRIVING
            , optimizeWaypoints: false
        }, function(response, status) {
            if (status === 'OK') {
                window.directionsRenderer.setDirections(response);

                // Add info windows for each location
                addInfoWindowsToLocations(locations);
            } else {
                console.log('Directions request failed due to ' + status);
                // Use markers instead of directions
                addMarkersForLocations(locations);
            }
        });
    }

    function addInfoWindowsToLocations(locations) {
        // Create info windows for each location
        locations.forEach((location, index) => {
            const position = {
                lat: parseFloat(location.latitude)
                , lng: parseFloat(location.longitude)
            };

            const contentString =
                '<div style="max-width: 250px;">' +
                '<h5>' + location.name_store + '</h5>' +
                '<p><strong>Kunjungan #:</strong> ' + (index + 1) + '</p>' +
                '<p><strong>Check In:</strong> ' + formatDateTime(location.timestamp_checkin) + '</p>' +
                (location.timestamp_checkout ? '<p><strong>Check Out:</strong> ' + formatDateTime(location.timestamp_checkout) + '</p>' : '<p><span class="badge bg-danger">Belum checkout</span></p>') +
                '</div>';

            const infowindow = new google.maps.InfoWindow({
                content: contentString
            });

            // Create a simple marker that won't be visible normally but will be used for the info window
            const marker = new google.maps.Marker({
                position: position
                , map: window.map
                , visible: false
            });
            markers.push(marker);

            // Store info window and marker to be used when clicking from timeline
            window['infoWindow_' + index] = infowindow;
            window['marker_' + index] = marker;
        });
    }

    function addMarkersForLocations(locations) {
        clearMarkers();

        locations.forEach((location, index) => {
            const position = {
                lat: parseFloat(location.latitude)
                , lng: parseFloat(location.longitude)
            };

            const marker = new google.maps.Marker({
                position: position
                , map: window.map
                , title: location.name_store
                , label: (index + 1).toString()
                , animation: google.maps.Animation.DROP
            });

            markers.push(marker);

            const contentString =
                '<div style="max-width: 250px;">' +
                '<h5>' + location.name_store + '</h5>' +
                '<p><strong>Check In:</strong> ' + formatDateTime(location.timestamp_checkin) + '</p>' +
                (location.timestamp_checkout ? '<p><strong>Check Out:</strong> ' + formatDateTime(location.timestamp_checkout) + '</p>' : '<p><span class="badge bg-danger">Belum checkout</span></p>') +
                '<p><strong>Hasil:</strong> ' + location.result + '</p>' +
                '</div>';

            const infowindow = new google.maps.InfoWindow({
                content: contentString
            });

            marker.addListener('click', () => {
                infowindow.open(window.map, marker);
            });

            // Store reference to marker and info window
            window['marker_' + index] = marker;
            window['infoWindow_' + index] = infowindow;

            // Draw line to next marker
            if (index < locations.length - 1) {
                const nextPos = {
                    lat: parseFloat(locations[index + 1].latitude)
                    , lng: parseFloat(locations[index + 1].longitude)
                };

                const line = new google.maps.Polyline({
                    path: [position, nextPos]
                    , geodesic: true
                    , strokeColor: '#FF0000'
                    , strokeOpacity: 0.7
                    , strokeWeight: 2
                });

                line.setMap(window.map);
            }
        });
    }

    function drawStraightLinesAndCalculateDistances(locations) {
        for (let i = 0; i < locations.length - 1; i++) {
            let point1 = locations[i];
            let point2 = locations[i + 1];

            let lineCoordinates = [{
                lat: parseFloat(point1.latitude)
                , lng: parseFloat(point1.longitude)
            }, {
                lat: parseFloat(point2.latitude)
                , lng: parseFloat(point2.longitude)
            }];

            let polyline = new google.maps.Polyline({
                path: lineCoordinates
                , geodesic: true
                , strokeColor: '#FF0000'
                , strokeOpacity: 0.7
                , strokeWeight: 2
            });

            polyline.setMap(window.map);
        }
    }

    function calculateDistance(point1, point2) {
        var R = 6371;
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
                <div class="d-flex align-items-center mb-6">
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
                                    <a href="" class="text-primary opacity-75-hover fw-bold">${duration}</a>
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
                                    <a href="" class="text-primary opacity-75-hover fw-bold">${location.result}</a>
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
