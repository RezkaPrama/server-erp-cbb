@extends('layouts.app')
@section('title')Rekap Absen Sales @endsection
@section('subtitle')Histori Absen Sales @endsection
@section('menuUtama')CRM @endsection
@section('menuItem')Rekap Absen Sales @endsection

@section('styles')
<style>
    .fullcalendar-absen {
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

                        <div class="ms-sm-3">
                            <button type="submit" class="btn btn-primary">Rekap Absen</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Initial state card -->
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

            <!-- Calendar content -->
            <div class="card shadow-lg mt-5" id="calendar-content" style="display: none;">
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <h5 class="mb-0">Rekap Absensi Sales</h5>
                    </div>
                </div>

                <div class="card-body">
                    <div class="form-check form-switch d-flex align-items-center mb-4">
                        <input class="form-check-input" type="checkbox" id="viewSwitch">
                        <label class="form-check-label ms-2" for="viewSwitch">Lihat List</label>
                    </div>

                    @if (session('error'))
                        <div class="alert alert-danger d-flex align-items-center">
                            <span class="svg-icon svg-icon-2hx svg-icon-danger me-3">
                                <i class="ki-duotone ki-shield-tick fs-1"><span class="path1"></span><span class="path2"></span></i>
                            </span>
                            <div class="d-flex flex-column">
                                <h4 class="mb-1 text-dark">Error</h4>
                                <span>{{ session('error') }}</span>
                            </div>
                            <button type="button" class="position-absolute position-sm-relative m-2 m-sm-0 top-0 end-0 btn btn-icon ms-sm-auto" data-bs-dismiss="alert">
                                <i class="ki-duotone ki-cross fs-1 text-danger"><span class="path1"></span><span class="path2"></span></i>
                            </button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success d-flex align-items-center">
                            <span class="svg-icon svg-icon-2hx svg-icon-success me-3">
                                <i class="ki-duotone ki-shield-tick fs-1"><span class="path1"></span><span class="path2"></span></i>
                            </span>
                            <div class="d-flex flex-column">
                                <h4 class="mb-1 text-dark">Success</h4>
                                <span>{{ session('success') }}</span>
                            </div>
                            <button type="button" class="position-absolute position-sm-relative m-2 m-sm-0 top-0 end-0 btn btn-icon ms-sm-auto" data-bs-dismiss="alert">
                                <i class="ki-duotone ki-cross fs-1 text-success"><span class="path1"></span><span class="path2"></span></i>
                            </button>
                        </div>
                    @endif

                    <!-- Calendar View -->
                    <div id="calendar_list">
                        <div class="fullcalendar-absen"></div>
                    </div>

                    <!-- List View -->
                    <div id="view_list" class="mb-4" style="display:none;">
                        <table id="table_absen_sales" class="table table-striped table-row-bordered gy-5 gs-7">
                            <thead>
                                <tr class="fw-bold fs-6 text-gray-800 px-7">
                                    <th>Nama Sales</th>
                                    <th>Tanggal</th>
                                    <th>Waktu Masuk</th>
                                    <th>Waktu Selesai</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment-timezone/0.5.34/moment-timezone-with-data.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        initializeComponents();
        initializeEventListeners();
    });

    function initializeComponents() {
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

        // Initialize DataTable
        let table = $('#table_absen_sales').DataTable({
            "scrollX": true,
            "scrollY": "500px",
            "scrollCollapse": true,
            "paging": true,
            'searching': true,
            'ordering': true,
            'filtering': true,
            'lengthChange': true,
            "bDestroy": true,
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            "buttons": [
                'excel',
                'pdf',
                'print'
            ],
            "ajax": {
                url: '{{ route("rekapAbsensiSales.getData") }}',
                type: 'GET',
                data: function(d) {
                    d.salesman_id = $('#sales_select').val();
                },
                dataSrc: function(json) {
                    return json.data;
                }
            },
            columns: [
                { data: 'employee_name' },
                { data: 'date' },
                { data: 'timestamp_checkin' },
                { data: 'timestamp_checkout' }
            ],
            columnDefs: [
                {
                    targets: '_all',
                    className: 'text-center'
                }
            ]
        });
    }

    function initializeEventListeners() {
        // Handle sales select change
        $('#sales_select').on('select2:select', function(e) {
            var selectedData = e.params.data;
            $('#salesman_id').val(selectedData.id);
        });

        // Handle form submission
        $('#filter-form').on('submit', function(e) {
            e.preventDefault();

            var salesman_id = $('#sales_select').val();
            if (!salesman_id) {
                alert('Silakan pilih sales terlebih dahulu');
                return;
            }

            // Hide initial state and show calendar
            $('#initial_state').hide();
            $('#calendar-content').show();

            // Fetch data and create calendar
            $.ajax({
                url: '{{ route("rekapAbsensiSales.getRecap") }}',
                method: 'GET',
                data: {
                    salesman_id: salesman_id
                },
                dataType: 'json',
                success: function(response) {
                    const datas = response;
                    const calendarElement = document.querySelector('.fullcalendar-absen');
                    
                    // Clear any existing calendar
                    while (calendarElement.firstChild) {
                        calendarElement.removeChild(calendarElement.firstChild);
                    }

                    const calendar = new FullCalendar.Calendar(calendarElement, {
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth,timeGridWeek,timeGridDay'
                        },
                        initialDate: new Date(),
                        navLinks: true,
                        nowIndicator: true,
                        weekNumberCalculation: 'ISO',
                        editable: true,
                        selectable: true,
                        direction: document.dir == 'rtl' ? 'rtl' : 'ltr',
                        dayMaxEvents: true,
                        events: datas,
                        eventContent: function(arg) {
                            const employee_name = arg.event.extendedProps.employee_name;
                            const timestamp_checkin = arg.event.extendedProps.timestamp_checkin;
                            const timestamp_checkout = arg.event.extendedProps.timestamp_checkout;

                            const customEventContent = document.createElement('div');
                            customEventContent.className = 'text-white';
                            customEventContent.innerHTML = `
                                <strong>${employee_name || 'No Name'}</strong><br>
                                <i class="ki-duotone ki-entrance-left"></i> <strong>${timestamp_checkin || 'N/A'}</strong><br>
                                <i class="ki-duotone ki-entrance-right"></i> <strong>${timestamp_checkout || 'N/A'}</strong>
                            `;

                            return {
                                domNodes: [customEventContent]
                            };
                        }
                    });

                    calendar.render();
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching data:', error);
                    console.error(xhr.responseText);
                    alert('Gagal mengambil data. Silakan coba lagi.');
                }
            });

            // Reload DataTable
            $('#table_absen_sales').DataTable().ajax.reload();
        });

        // Handle view switch
        $('#viewSwitch').on('change', function() {
            if ($(this).is(':checked')) {
                $('#calendar_list').hide();
                $('#view_list').show();
                $('#table_absen_sales').DataTable().ajax.reload();
            } else {
                $('#calendar_list').show();
                $('#view_list').hide();
            }
        });
    }
</script>
@endpush