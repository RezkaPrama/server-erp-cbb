@extends('layouts.app')
@section('content')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled Table</title>
    <style>
        /* Warna dan garis pada judul tabel */
        .table thead th {
            background-color: #0d6efd !important; /* Warna biru */
            color: white !important; /* Warna teks putih */
            border: 2px solid white !important; /* Garis putih di setiap header */
            text-align: center;
            padding: 12px;
        }

        /* Garis pada seluruh tabel */
        .table-bordered {
            border: 2px solid #ff150007 !important;
        }

        /* Garis pada sel dalam tabel */
        .table-bordered td, 
        .table-bordered th {
            border: 2px solid #007bff00 !important;
        }
    </style>
</head>
<div class="docs-content d-flex flex-column flex-column-fluid" id="kt_docs_content">
    <!--begin::Container-->
    <div class="container d-flex flex-column flex-lg-row" id="kt_docs_content_container">
        <!--begin::Card-->
        <div class="card card-docs flex-row-fluid mb-2">
            <!--begin::Card Body-->
            <div class="card-body fs-6 py-15 px-10 py-lg-15 px-lg-15 text-gray-700">
                <!--begin::Section-->
                <div class="py-0">
                    <!--begin::Heading-->
                    <h1 class="text-center">Daftar Perencanaan Produksi</h1>
                    <!--end::Heading-->
                    <!--begin::Block-->
                    <div class="py-5">
                    <!--end::Block-->
                    <!--begin::Block-->
                    <div class="py-5">
                        <!--begin::Card-->
                        <div class="card card-p-0 card-flush">
                            <!--begin::Card header-->
                            <div class="card-header align-items-center py-5 gap-2 gap-md-5">
                                <!--begin::Card title-->
                                <div class="card-title">
                                    <!--begin::Search-->
                                    <div class="d-flex align-items-center position-relative my-1">
                                        <!--begin::Svg Icon | path: icons/duotune/general/gen021.svg-->
                                     
                                        <!--end::Svg Icon-->
                                        <input type="text" data-kt-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="Search" />
                                    </div>
                                    <!--end::Search-->
                                    <!--begin::Export buttons-->
                                    <div id="kt_datatable_example_1_export" class="d-none"></div>
                                    <!--end::Export buttons-->
                                </div>
                                <!--end::Card title-->
                                <!--begin::Card toolbar-->
                                <a href="{{ url('/admin/production_create') }}" class="btn btn-secondary"><i class="fa fa-plus"></i>Tambah Data</a>
                                <!--end::Card toolbar-->
                            </div>
                            <!--end::Card header-->
                            <!--begin::Card body-->
                            <div class="card-body">
                                <!--begin::Table-->
                                <table class="table table-bordered align-middle rounded fs-6 g-5" id="kt_datatable_example_1">
                                    <thead class="table-light">
                                        <tr>
                                            <th>No.</th>
                                            <th>Tanggal</th>
                                            <th>SPK</th>
                                            <th>Total Barang</th>
                                            <th>Tanggal Selesai</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-bold text-gray-600">
                                        @foreach ($t_production_plans as $t_production_plans)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ \Carbon\Carbon::parse($t_production_plans->date)->translatedFormat('l, j F Y') }}</td>
                                            <td>{{ $t_production_plans->code }}</td>
                                            <td>{{ $t_production_plans->total_qty }}</td>
                                            <td>{{ \Carbon\Carbon::parse($t_production_plans->planned_date)->translatedFormat('l, j F Y') }}</td>
                                            <td>
                                                @if ($t_production_plans->status == 'processing')
                                                <span class="badge bg-warning text-dark">Processing</span>
                                                @elseif($t_production_plans->status == 'draft')
                                                <span class="badge bg-danger text-dark">Draft</span> 
                                                 @elseif($t_production_plans->status == 'completed')
                                                <span class="badge bg-success text-dark">Completed</span>
                                                @elseif($t_production_plans->status == 'cancelled')
                                                <span class="badge bg-primary text-dark">Cancelled</span>
                                                @else
                                                <span class="badge bg-secondary text-dark">{{ $t_production_plans->status }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-warning"><i class="fa fa-pen"></i></button>
                                                <button class="btn btn-danger"><i class="fa fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <!--end::Table-->
                            </div>
                            
                            
                            <!--end::Card body-->
                        </div>
                        <!--end::Card-->
                    </div>
                    <!--end::Block-->
                    <!--begin::Code-->
                    
                                <div class="tab-pane fade" id="kt_highlight_624475977f10f" role="tabpanel">
                                    <div class="highlight-code">
                                        <pre class="language-javascript" style="height:400px">
<code class="language-javascript">"use strict";

// Class definition
var KTDatatablesButtons = function () {
// Shared variables
var table;
var datatable;

// Private functions
var initDatatable = function () {
// Set date data order
const tableRows = table.querySelectorAll('tbody tr');

tableRows.forEach(row =&gt; {
const dateRow = row.querySelectorAll('td');
const realDate = moment(dateRow[3].innerHTML, "DD MMM YYYY, LT").format(); // select date from 4th column in table
dateRow[3].setAttribute('data-order', realDate);
});

// Init datatable --- more info on datatables: https://datatables.net/manual/
datatable = $(table).DataTable({
"info": false,
'order': [],
'pageLength': 10,
});
}

// Hook export buttons
var exportButtons = () =&gt; {
const documentTitle = 'Customer Orders Report';
var buttons = new $.fn.dataTable.Buttons(table, {
buttons: [
{
extend: 'copyHtml5',
title: documentTitle
},
{
extend: 'excelHtml5',
title: documentTitle
},
{
extend: 'csvHtml5',
title: documentTitle
},
{
extend: 'pdfHtml5',
title: documentTitle
}
]
}).container().appendTo($('#kt_datatable_example_1_export'));

// Hook dropdown menu click event to datatable export buttons
const exportButtons = document.querySelectorAll('#kt_datatable_example_1_export_menu [data-kt-export]');
exportButtons.forEach(exportButton =&gt; {
exportButton.addEventListener('click', e =&gt; {
e.preventDefault();

// Get clicked export value
const exportValue = e.target.getAttribute('data-kt-export');
const target = document.querySelector('.dt-buttons .buttons-' + exportValue);

// Trigger click event on hidden datatable export buttons
target.click();
});
});
}

// Search Datatable --- official docs reference: https://datatables.net/reference/api/search()
var handleSearchDatatable = () =&gt; {
const filterSearch = document.querySelector('[data-kt-filter="search"]');
filterSearch.addEventListener('keyup', function (e) {
datatable.search(e.target.value).draw();
});
}

// Public methods
return {
init: function () {
table = document.querySelector('#kt_datatable_example_1');

if ( !table ) {
return;
}

initDatatable();
exportButtons();
handleSearchDatatable();
}
};
}();

// On document ready
KTUtil.onDOMContentLoaded(function () {
KTDatatablesButtons.init();
});</code>
</pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end::Highlight-->
                    </div>
                    <!--end::Code-->
                </div>
                <!--end::Section-->
            </div>
            <!--end::Card Body-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Container-->
</div>

@endsection

