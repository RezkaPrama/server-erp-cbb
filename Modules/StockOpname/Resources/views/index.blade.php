@extends('layouts.app')
@section('title')StockOpname Gudang Jadi @endsection
@section('subtitle')List StockOpname Gudang Jadi @endsection
@section('menuUtama')Inventory @endsection
@section('menuItem')StockOpname @endsection

@section('content')

<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Stock Opname List</h4>
                    <div>
                        <a href="{{ route('stock-opname.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus-circle mr-1"></i> Buat Stock Opname
                        </a>
                    </div>
                </div>
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="stockOpnameTable">
                            <thead>
                                <tr class="text-start text-dark fw-bolder fs-7 gs-0">
                                    <th>No</th>
                                    <th>No Opname</th>
                                    <th>Gudang</th>
                                    <th>Tgl SO</th>
                                    <th>Status</th>
                                    <th>Created By</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stockOpnameList as $index => $opname)
                                <tr>
                                    <td>{{ $index + $stockOpnameList->firstItem() }}</td>
                                    <td>{{ $opname->no_opname }}</td>
                                    <td>{{ $opname->warehouse->name ?? 'N/A' }}</td>
                                    <td>{{ date('d/m/Y', strtotime($opname->opname_date)) }}</td>
                                    <td>
                                        @if($opname->status == 'Draft')
                                        <span class="badge badge-warning">Draft</span>
                                        @elseif($opname->status == 'Completed')
                                        <span class="badge badge-success">Completed</span>
                                        @elseif($opname->status == 'Verified')
                                        <span class="badge badge-info">Verified</span>
                                        @endif
                                    </td>
                                    <td>{{ $opname->created_by }}</td>
                                    <td>{{ date('d/m/Y H:i', strtotime($opname->created_at)) }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('stock-opname.show', $opname->id_opname) }}" class="btn btn-icon btn-info btn-sm" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($opname->status == 'Draft')
                                            <a href="{{ route('stock-opname.edit', $opname->id_opname) }}" class="btn btn-icon btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-success btn-sm" title="Complete" onclick="confirmComplete('{{ route('stock-opname.complete', $opname->id_opname) }}')">
                                                <i class="fas fa-check-double"></i>
                                            </button>
                                            {{-- <button type="button" class="btn btn-sm btn-success btn-sm" title="Complete" onclick="confirmComplete('{{ route('stock-opname.complete', $opname->id_opname) }}')">
                                            <i class="fas fa-check-double"></i>
                                            </button> --}}
                                            <button type="button" class="btn btn-sm btn-danger btn-sm" title="Delete" onclick="confirmDelete('{{ route('stock-opname.destroy', $opname->id_opname) }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            {{-- @elseif($opname->status == 'Completed')
                                            <button type="button" class="btn btn-sm btn-primary btn-sm" title="Verify" onclick="confirmVerify('{{ route('stock-opname.verify', $opname->id_opname) }}')">
                                            <i class="fas fa-check-double"></i>
                                            </button> --}}
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">No stock opname records found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $stockOpnameList->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">Delete Confirmation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus Stock Opname ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Complete Confirmation Modal -->
<div class="modal fade" id="completeModal" tabindex="-1" role="dialog" aria-labelledby="completeModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="completeModalLabel">Complete Confirmation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin melengkapi Stock Opname ini? Ini akan memperbarui jumlah stok saat ini dalam sistem.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="completeForm" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-success">Complete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Verify Confirmation Modal -->
<div class="modal fade" id="verifyModal" tabindex="-1" role="dialog" aria-labelledby="verifyModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="verifyModalLabel">Verify Confirmation</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin memverifikasi Stock Opname ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <form id="verifyForm" method="POST">
                    @csrf
                    @method('PUT')
                    <button type="submit" class="btn btn-primary">Verify</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function confirmDelete(url) {
        $('#deleteForm').attr('action', url);
        $('#deleteModal').modal('show');
    }

    function confirmComplete(url) {
        $('#completeForm').attr('action', url);
        $('#completeModal').modal('show');
    }

    function confirmVerify(url) {
        $('#verifyForm').attr('action', url);
        $('#verifyModal').modal('show');
    }

    $(document).ready(function() {
        $('#stockOpnameTable').DataTable({
            responsive: true
            , language: {
                paginate: {
                    previous: '<i class="fas fa-chevron-left"></i>'
                    , next: '<i class="fas fa-chevron-right"></i>'
                }
            }
        });
    });

</script>
@endpush
