@extends('layouts.app')
@section('title')Manajemen Pelanggan @endsection
@section('subtitle')List Pelanggan @endsection
@section('menuUtama')Pengaturan & Master @endsection
@section('menuItem')Gudang @endsection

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
                {{-- <div class="card-header">
                    <h3 class="card-title">List Gudang</h3>
                </div> --}}

                <div class="post d-flex flex-column-fluid" id="kt_post">

                    <div id="kt_content_container" class="container-xxl">

                        <div class="card mb-6">
                            <div class="card-body pt-9 pb-0">

                                <div class="d-flex flex-wrap flex-sm-nowrap">

                                    {{-- <div class="me-7 mb-4">
                                        <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                                            <img src="assets/media/avatars/300-1.jpg" alt="image" />
                                            <div class="position-absolute translate-middle bottom-0 start-100 mb-6 bg-success rounded-circle border border-4 border-white h-20px w-20px"></div>
                                        </div>
                                    </div> --}}

                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                            <div class="d-flex flex-column">
                                                <div class="d-flex align-items-center mb-2">
                                                    <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bolder me-1">Menu List Gudang & Stock</a>
                                                    <a href="#">
                                                        <span class="svg-icon svg-icon-1 svg-icon-primary">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                                                <path d="M10.0813 3.7242C10.8849 2.16438 13.1151 2.16438 13.9187 3.7242V3.7242C14.4016 4.66147 15.4909 5.1127 16.4951 4.79139V4.79139C18.1663 4.25668 19.7433 5.83365 19.2086 7.50485V7.50485C18.8873 8.50905 19.3385 9.59842 20.2758 10.0813V10.0813C21.8356 10.8849 21.8356 13.1151 20.2758 13.9187V13.9187C19.3385 14.4016 18.8873 15.491 19.2086 16.4951V16.4951C19.7433 18.1663 18.1663 19.7433 16.4951 19.2086V19.2086C15.491 18.8873 14.4016 19.3385 13.9187 20.2758V20.2758C13.1151 21.8356 10.8849 21.8356 10.0813 20.2758V20.2758C9.59842 19.3385 8.50905 18.8873 7.50485 19.2086V19.2086C5.83365 19.7433 4.25668 18.1663 4.79139 16.4951V16.4951C5.1127 15.491 4.66147 14.4016 3.7242 13.9187V13.9187C2.16438 13.1151 2.16438 10.8849 3.7242 10.0813V10.0813C4.66147 9.59842 5.1127 8.50905 4.79139 7.50485V7.50485C4.25668 5.83365 5.83365 4.25668 7.50485 4.79139V4.79139C8.50905 5.1127 9.59842 4.66147 10.0813 3.7242V3.7242Z" fill="#00A3FF" />
                                                                <path class="permanent" d="M14.8563 9.1903C15.0606 8.94984 15.3771 8.9385 15.6175 9.14289C15.858 9.34728 15.8229 9.66433 15.6185 9.9048L11.863 14.6558C11.6554 14.9001 11.2876 14.9258 11.048 14.7128L8.47656 12.4271C8.24068 12.2174 8.21944 11.8563 8.42911 11.6204C8.63877 11.3845 8.99996 11.3633 9.23583 11.5729L11.3706 13.4705L14.8563 9.1903Z" fill="white" />
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </div>

                                            </div>
                                            <!--end::User-->

                                            <!--begin::Actions-->
                                            <div class="d-flex my-4">
                                                <a href="#" class="btn btn-sm btn-light me-2" id="kt_user_follow_button">
                                                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr012.svg-->
                                                    <span class="svg-icon svg-icon-3 d-none">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                            <path opacity="0.3" d="M10 18C9.7 18 9.5 17.9 9.3 17.7L2.3 10.7C1.9 10.3 1.9 9.7 2.3 9.3C2.7 8.9 3.29999 8.9 3.69999 9.3L10.7 16.3C11.1 16.7 11.1 17.3 10.7 17.7C10.5 17.9 10.3 18 10 18Z" fill="currentColor" />
                                                            <path d="M10 18C9.7 18 9.5 17.9 9.3 17.7C8.9 17.3 8.9 16.7 9.3 16.3L20.3 5.3C20.7 4.9 21.3 4.9 21.7 5.3C22.1 5.7 22.1 6.30002 21.7 6.70002L10.7 17.7C10.5 17.9 10.3 18 10 18Z" fill="currentColor" />
                                                        </svg>
                                                    </span>
                                                    <!--end::Svg Icon-->
                                                    <!--begin::Indicator-->
                                                    <span class="indicator-label">Detail</span>
                                                    <span class="indicator-progress">Please wait...
                                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                                    <!--end::Indicator-->
                                                </a>
                                            </div>
                                            <!--end::Actions-->
                                        </div>
                                        <!--end::Title-->
                                        <div class="separator separator-dashed border-dark my-10"></div>

                                        <!--begin::Stats-->
                                        <div class="d-flex flex-wrap flex-stack">
                                            <div class="d-flex flex-column flex-grow-1 pe-8">
                                                <div class="d-flex flex-wrap">
                                                    <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                    <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
                                                                    <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                            <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="4500" data-kt-countup-prefix="$">0</div>
                                                        </div>
                                                        <div class="fw-bold fs-6 text-gray-400">Stok Semua Gudang</div>
                                                    </div>

                                                    <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                                        <div class="d-flex align-items-center">
                                                            <span class="svg-icon svg-icon-3 svg-icon-danger me-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                    <rect opacity="0.5" x="11" y="18" width="13" height="2" rx="1" transform="rotate(-90 11 18)" fill="currentColor" />
                                                                    <path d="M11.4343 15.4343L7.25 11.25C6.83579 10.8358 6.16421 10.8358 5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75L11.2929 18.2929C11.6834 18.6834 12.3166 18.6834 12.7071 18.2929L18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25C17.8358 10.8358 17.1642 10.8358 16.75 11.25L12.5657 15.4343C12.2533 15.7467 11.7467 15.7467 11.4343 15.4343Z" fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                            <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="80">0</div>
                                                        </div>

                                                        <div class="fw-bold fs-6 text-gray-400">Projects</div>

                                                    </div>

                                                    <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">

                                                        <div class="d-flex align-items-center">

                                                            <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                                    <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor" />
                                                                    <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor" />
                                                                </svg>
                                                            </span>

                                                            <div class="fs-2 fw-bolder" data-kt-countup="true" data-kt-countup-value="60" data-kt-countup-prefix="%">0</div>
                                                        </div>


                                                        <div class="fw-bold fs-6 text-gray-400">Success Rate</div>

                                                    </div>

                                                </div>

                                            </div>
                                            <!--end::Wrapper-->

                                            <!--begin::Progress-->
                                            {{-- <div class="d-flex align-items-center w-200px w-sm-300px flex-column mt-3">
                                                <div class="d-flex justify-content-between w-100 mt-auto mb-2">
                                                    <span class="fw-bold fs-6 text-gray-400">Profile Compleation</span>
                                                    <span class="fw-bolder fs-6">50%</span>
                                                </div>
                                                <div class="h-5px mx-3 w-100 bg-light mb-3">
                                                    <div class="bg-success rounded h-5px" role="progressbar" style="width: 50%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                            </div> --}}
                                            <!--end::Progress-->
                                        </div>
                                        <!--end::Stats-->

                                    </div>
                                    <!--end::Info-->
                                </div>
                                <!--end::Details-->

                            </div>
                        </div>
                        <!--end::Navbar-->
                        <!--begin::Toolbar-->
                        <div class="d-flex flex-wrap flex-stack mb-6">
                            <!--begin::Heading-->
                            <h3 class="fw-bolder my-2">List Projects</h3>
                            <div class="d-flex flex-wrap my-2">
                                <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#kt_modal_create_project">Tambah Gudang</a>
                            </div>
                            <!--end::Actions-->
                        </div>
                        <!--end::Toolbar-->

                    </div>
                    <!--end::Container-->
                </div>
                <!--end::Post-->

            </div>
            <!--end::Card-->

            <!--begin::Row-->
           
            <div class="row g-6 g-xl-9 mt-10">
                @foreach ($warehouse as $no => $item)

                <div class="col-md-6 col-xxl-4">
                    <!--begin::Card-->
                    <div class="card shadow-sm">
                        <!--begin::Card body-->
                        <div class="card-body d-flex flex-center flex-column p-9">
                            <div class="symbol symbol-65px symbol-circle mb-5">
                                <img src="{{ asset('assets/media//avatars/300-11.jpg') }}" alt="image">
                                <div class="bg-success position-absolute rounded-circle translate-middle start-100 top-100 border border-4 border-white h-15px w-15px ms-n3 mt-n3"></div>
                            </div>
                            
                            <a href="#" class="fs-4 text-gray-800 text-hover-primary fw-bolder mb-0">{{ $item->name }}</a>
                            <div class="fw-bold text-gray-400 mb-6">Gudang Pabrik</div>
                            <div class="d-flex flex-center flex-wrap mb-5">
                                <div class="border border-dashed rounded min-w-125px py-3 px-4 mx-3 mb-3">
                                    <div class="fs-6 fw-bolder text-gray-800">$14,560</div>
                                    <div class="fw-bold text-gray-700">Avg. Earnings</div>
                                </div>

                                {{-- <div class="border border-dashed rounded min-w-125px py-3 px-4 mx-3 mb-3">
                                    <div class="fs-6 fw-bolder text-gray-700">$236,400</div>
                                    <div class="fw-bold text-gray-400">Total Sales</div>
                                </div>
                                <div class="border border-dashed rounded min-w-125px py-3 px-4 mx-3 mb-3">
                                    <div class="fs-6 fw-bolder text-gray-700">$236,400</div>
                                    <div class="fw-bold text-gray-400">Total Sales</div>
                                </div>
                                <div class="border border-dashed rounded min-w-125px py-3 px-4 mx-3 mb-3">
                                    <div class="fs-6 fw-bolder text-gray-700">$236,400</div>
                                    <div class="fw-bold text-gray-400">Total Sales</div>
                                </div> --}}

                            </div>
                            <a href="#" class="btn btn-sm btn-light-primary">
                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr012.svg-->
                            <span class="svg-icon svg-icon-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.3" d="M10 18C9.7 18 9.5 17.9 9.3 17.7L2.3 10.7C1.9 10.3 1.9 9.7 2.3 9.3C2.7 8.9 3.29999 8.9 3.69999 9.3L10.7 16.3C11.1 16.7 11.1 17.3 10.7 17.7C10.5 17.9 10.3 18 10 18Z" fill="currentColor"></path>
                                    <path d="M10 18C9.7 18 9.5 17.9 9.3 17.7C8.9 17.3 8.9 16.7 9.3 16.3L20.3 5.3C20.7 4.9 21.3 4.9 21.7 5.3C22.1 5.7 22.1 6.30002 21.7 6.70002L10.7 17.7C10.5 17.9 10.3 18 10 18Z" fill="currentColor"></path>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->Lihat Detail</a>
                            <!--end::Follow-->
                        </div>
                    </div>
                    <!--begin::Card-->
                </div>
                @endforeach
            </div>
         
            <!--end::Row-->

        </div>
        <!--end::Container-->
    </div>
    <!--end::Post-->
</div>

@endsection

@push('scripts')
{{-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        "use strict";

        var KTDatatablesButtons = function() {
            // Shared variables
            var table;
            var datatable;

            // Private functions
            const initDatatable = function() { // Ubah ke const atau var
                datatable = $(table).DataTable({
                    processing: true
                    , serverSide: true
                    , scrollX: true
                    , ajax: "{{ route('admin.customer.data') }}"
, columns: [{
data: 'idcust'
, name: 'idcust'
}
, {
data: 'nama'
, name: 'nama'
, render: function(data) {
return data;
}
}
, {
data: 'alamat'
, name: 'alamat'
}
, {
data: 'telepon'
, name: 'telepon'
, render: function(data) {
return data;
}
}
, {
data: 'nama_pemilik'
, name: 'nama_pemilik'
}
, {
data: 'status'
, name: 'status'
, render: function(data) {
return data;
}
}
, {
data: 'create_date'
, name: 'create_date'
, render: function(data) {
return data;
}
}
, {
data: 'action'
, name: 'action'
, orderable: false
, searchable: false
}
]
, "info": false
, 'order': []
, 'pageLength': 10
, });

datatable.on('draw', function() {
KTMenu.createInstances();
handleDeleteRows();
});
}

// Hook export buttons
const exportButtons = () => {
const documentTitle = 'Customers Report';
var buttons = new $.fn.dataTable.Buttons(table, {
buttons: [{
extend: 'copyHtml5'
, title: documentTitle
}
, {
extend: 'excelHtml5'
, title: documentTitle
}
, {
extend: 'csvHtml5'
, title: documentTitle
}
, {
extend: 'pdfHtml5'
, title: documentTitle
}
]
}).container().appendTo($('#datatable_customers_export'));

const exportButtons = document.querySelectorAll('#datatable_customers_export_menu [data-kt-export]');
exportButtons.forEach(exportButton => {
exportButton.addEventListener('click', e => {
e.preventDefault();
const exportValue = e.target.getAttribute('data-kt-export');
const target = document.querySelector('.dt-buttons .buttons-' + exportValue);
target.click();
});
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
// Modifikasi handleDeleteRows pada KTDatatablesButtons
const handleDeleteRows = () => {
document.querySelectorAll('[data-kt-customer-table-filter="delete_row"]').forEach(element => {
element.addEventListener('click', e => {
e.preventDefault();

const customerId = element.getAttribute('data-id');
const token = element.getAttribute('data-token');

Swal.fire({
text: "Apakah Anda yakin akan menghapus pelanggan ini?"
, icon: "warning"
, showCancelButton: true
, buttonsStyling: false
, confirmButtonText: "Yes, delete!"
, cancelButtonText: "No, cancel"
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
form.action = `/admin/customer/${customerId}`;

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
text: data.message || "Customer has been deleted!"
, icon: "success"
, buttonsStyling: false
, confirmButtonText: "Ok, got it!"
, customClass: {
confirmButton: "btn fw-bold btn-primary"
}
}).then(function() {
// Refresh datatable
datatable.ajax.reload();
});
} else {
Swal.fire({
text: data.message || "Failed to delete customer!"
, icon: "error"
, buttonsStyling: false
, confirmButtonText: "Ok, got it!"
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
text: "An error occurred while deleting the customer!"
, icon: "error"
, buttonsStyling: false
, confirmButtonText: "Ok, got it!"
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
table = document.querySelector('#datatable_customers');

if (!table) {
return;
}

initDatatable();
exportButtons();
handleSearchDatatable();
handleDeleteRows();
}
};
}();

// On document ready
KTUtil.onDOMContentLoaded(function() {
KTDatatablesButtons.init();
});
});

</script> --}}
@endpush
