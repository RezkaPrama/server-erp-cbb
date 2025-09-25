@extends('layouts.app')
@section('title')Jurnal Umum @endsection
@section('subtitle')Akunting @endsection
@section('menuUtama')Jurnal Umum @endsection
@section('menuItem') Akunting @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title">
                        Jurnal Umum
                    </h5>
                    <div>
                        <a href="{{ route('journals.create') }}" class="btn btn-primary">
                            <i class="ph-plus-circle me-1"></i> Jurnal Baru
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter Section -->
                    <div class="mb-5 border p-3 rounded">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="date_from">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tanggal Akhir</label>
                                <input type="date" class="form-control" id="date_to">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="status">
                                    <option value="">Semua Status</option>
                                    <option value="Posted">Posted</option>
                                    <option value="Draft">Draft</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <div class="d-flex gap-2">
                                    <button id="filterBtn" class="btn btn-primary">Filter</button>
                                    <button id="resetBtn" class="btn btn-secondary">Reset</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="journals-table">
                            <thead>
                                <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                    <th width="5%">No</th>
                                    <th width="10%">Aksi</th>
                                    <th width="15%">No. Jurnal</th>
                                    <th width="15%">Tanggal</th>
                                    <th width="20%">Deskripsi</th>
                                    <th width="15%">Referensi</th>
                                    <th width="10%">Pembuat</th>
                                    <th width="10%">Status</th>
                                </tr>
                            </thead>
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
    document.addEventListener('DOMContentLoaded', function() {
        "use strict";

        // Initialize datatable
        let journalsTable = $('#journals-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('journals.index') }}",
                data: function(d) {
                    d.date_from = $('#date_from').val();
                    d.date_to = $('#date_to').val();
                    d.status = $('#status').val();
                }
            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                {data: 'action', name: 'action', orderable: false, searchable: false},
                {data: 'journal_number', name: 'journal_number'},
                {data: 'date', name: 'date'},
                {data: 'description', name: 'description'},
                {data: 'reference', name: 'reference'},
                {data: 'creator_name', name: 'creator_name', orderable: false},
                {data: 'status_badge', name: 'status', orderable: true}
            ],
            order: [[2, 'desc']],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                zeroRecords: 'Tidak ada data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data yang ditampilkan',
                infoFiltered: '(difilter dari _MAX_ total data)',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Selanjutnya',
                    previous: 'Sebelumnya'
                }
            }
        });

        // Handle filter button click
        $('#filterBtn').on('click', function() {
            journalsTable.ajax.reload();
        });

        // Handle reset button click
        $('#resetBtn').on('click', function() {
            $('#date_from').val('');
            $('#date_to').val('');
            $('#status').val('');
            journalsTable.ajax.reload();
        });

        // Setup delete confirmation
        $(document).on('click', '.delete-btn', function() {
            const form = $(this).closest('form');
            
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data jurnal akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        // Display success message if exists
        @if(session('success'))
        Swal.fire({
            text: "{{ session('success') }}",
            icon: "success",
            buttonsStyling: false,
            confirmButtonText: "Ok",
            customClass: {
                confirmButton: "btn btn-primary"
            }
        });
        @endif

        // Display error message if exists
        @if(session('error'))
        Swal.fire({
            text: "{{ session('error') }}",
            icon: "error",
            buttonsStyling: false,
            confirmButtonText: "Ok",
            customClass: {
                confirmButton: "btn btn-primary"
            }
        });
        @endif
    });
</script>
@endpush