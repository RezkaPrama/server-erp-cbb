@extends('layouts.app')
@section('title')StockOpname Pabrik @endsection
@section('subtitle')Lihat StockOpname Pabrik @endsection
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
                    <h4>Stock Opname Detail</h4>
                    <div>
                        <a href="{{ route('stock-opname-manufacture.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        @if($stockOpname->status == 'Draft')
                        <a href="{{ route('stock-opname-manufacture.edit', $stockOpname->id_opname) }}" class="btn btn-warning disabled">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button type="button" class="btn btn-success " onclick="confirmComplete('{{ route('stock-opname-manufacture.complete', $stockOpname->id_opname) }}')">
                            <i class="fas fa-check"></i> Sesuaikan
                        </button>
                        @elseif($stockOpname->status == 'Completed')
                        <button type="button" class="btn btn-primary" onclick="confirmVerify('{{ route('stock-opname-manufacture.verify', $stockOpname->id_opname) }}')">
                            <i class="fas fa-check-double"></i> Verifikasi
                        </button>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold">No StockOpname:</label>
                                <p>{{ $stockOpname->no_opname }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold">Gudang:</label></br>
                                <span class="badge badge-success">{{ $stockOpname->warehouse->name ?? 'N/A' }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold">Tgl SO:</label>
                                <p>{{ date('d/m/Y', strtotime($stockOpname->opname_date)) }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold">Status:</label>
                                <p>
                                    @if($stockOpname->status == 'Draft')
                                    <span class="badge badge-warning">Draft</span>
                                    @elseif($stockOpname->status == 'Completed')
                                    <span class="badge badge-success">Completed</span>
                                    @elseif($stockOpname->status == 'Verified')
                                    <span class="badge badge-info">Verified</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold">Created By:</label>
                                <p>{{ $stockOpname->created_by }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold">Created At:</label>
                                <p>{{ date('d/m/Y H:i', strtotime($stockOpname->created_at)) }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="separator separator-content border-dark my-10"><span class="w-250px fw-bolder">Artikel Stok Detail</span></div>

                    <div class="table-responsive">
                        <table class="table table-striped" id="stockShowTable">
                            <thead class="thead-dark">
                                <tr class="bg-dark text-white">
                                    <th class="text-center" width="5%">No</th>
                                    <th class="text-center" width="15%">Barcode</th>
                                    <th class="text-center" width="30%">Artikel</th>
                                    <th class="text-center" width="10%">Qty Sistem (Pack)</th>
                                    <th class="text-center" width="10%">Qty Fisik (Pack)</th>
                                    <th class="text-center" width="10%">Qty Fisik (Pcs)</th>
                                    <th class="text-center" width="10%">Total Qty Fisik</th>
                                    <th class="text-center" width="10%">Selisih</th>
                                    <th class="text-center" width="10%">Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stockOpname->details as $index => $detail)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $detail->barcode ?? '-' }}</td>
                                    <td>{{ $detail->product_name ?? '-' }}</td>
                                    <td class="text-center">{{ number_format($detail->system_quantity, 0) }}</td>
                                    <td class="text-center">{{ number_format($detail->physical_pack, 0) }}</td>
                                    <td class="text-center">{{ number_format($detail->physical_pcs, 0) }}</td>
                                    <td class="text-center">{{ number_format($detail->physical_all_pcs, 0) }}</td>
                                    <td class="text-center {{ $detail->difference_quantity < 0 ? 'text-danger' : ($detail->difference_quantity > 0 ? 'text-success' : '') }}">
                                        {{ number_format($detail->difference_quantity, 2) }}
                                    </td>
                                    <td>{{ $detail->notes ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">No stock opname details found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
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
    function confirmComplete(url) {
        $('#completeForm').attr('action', url);
        $('#completeModal').modal('show');
    }

    function confirmVerify(url) {
        $('#verifyForm').attr('action', url);
        $('#verifyModal').modal('show');
    }

    $(document).ready(function() {
        $('#stockShowTable').DataTable({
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
