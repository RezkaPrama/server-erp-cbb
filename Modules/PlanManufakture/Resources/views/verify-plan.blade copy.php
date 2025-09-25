@extends('layouts.app')
@section('title')Verifikasi Perencanaan Produksi @endsection
@section('subtitle')Verifikasi SPK Produksi @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Verifikasi Perencanaan Produksi @endsection

@section('styles')
<style>
    .status-badge {
        padding: 0.5em 0.8em;
        border-radius: 4px;
        font-weight: 500;
    }

    .status-processing {
        background-color: #FFF4DE;
        color: #FFA800;
    }

    .status-completed {
        background-color: #E8FFF3;
        color: #50CD89;
    }

    .status-cancelled {
        background-color: #FFF5F8;
        color: #F1416C;
    }

    .detail-section {
        background-color: #F5F8FA;
        border-radius: 8px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .approval-box {
        border: 1px solid #E4E6EF;
        border-radius: 8px;
        padding: 1.5rem;
        margin-top: 1.5rem;
    }

    .approval-box textarea {
        min-height: 100px;
    }

</style>
@endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <!--begin::Toolbar-->
            @include('partials.toolbar')
            <!--end::Toolbar-->
            @include('utils.alerts')

            <div class="card shadow-lg">
                <div class="card-header">
                    <h3 class="card-title">Verifikasi SPK Produksi - {{ $plan->code }}</h3>
                    <div class="card-toolbar">
                        <span class="badge badge-primary">
                            {{ ucfirst($plan->status) }}
                        </span>
                        <input type="hidden" class="form-control" name="productId" id="productId" value="{{ $productId }}">
                    </div>
                </div>

                <div class="card-body">
                    <!-- Header Information -->
                    <div class="row mb-8">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th class="ps-0 fw-bold" width="150">No SPK</th>
                                    <td>{{ $plan->code }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0 fw-bold">Tanggal Mulai Perencanaan</th>
                                    <td>{{ \Carbon\Carbon::parse($plan->date)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0 fw-bold">Tanggal Rencana Selesai</th>
                                    <td>{{ \Carbon\Carbon::parse($plan->planned_date)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0 fw-bold">Tipe</th>
                                    <td>
                                        <span class="badge badge-secondary">
                                            {{ ucfirst($plan->type) }}
                                        </span>
                                    </td>
                                </tr>

                                @if($plan->type == 'Online')
                                <tr>
                                    <th class="ps-0 fw-bold">Toko Online</th>
                                    <td>
                                        <span class="badge badge-light-primary">
                                            {{ $plan->warehouse }}
                                        </span>
                                    </td>
                                </tr>
                                @endif
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                {{-- <tr>
                                    <th class="ps-0 fw-bold" width="150">Mesin</th>
                                    <td>{{ $plan->machine->name ?? 'N/A' }}</td>
                                </tr> --}}
                                <tr>
                                    <th class="ps-0 fw-bold">Total Qty</th>
                                    <td>{{ number_format($plan->total_qty, 0) }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0 fw-bold">Total HPP</th>
                                    <td>Rp. {{ number_format($plan->total_hpp, 0) }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0 fw-bold">Status</th>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ ucfirst($plan->status) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="separator separator-content border-dark my-10"><span class="w-250px fw-bolder">Penugasan Mesin</span></div>
                    <!-- Machine Assignments Section -->
                    <div class="detail-section mb-5">
                        {{-- <h4 class="mb-4">Penugasan Mesin</h4> --}}
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="thead-dark">
                                    <tr class="bg-dark text-white">
                                        <th class="text-center">Nama Mesin</th>
                                        <th class="text-center">Penanggung Jawab (PIC)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($plan->machineAssignments as $assignment)
                                    <tr>
                                        <td class="text-center">{{ $assignment->mesin->name ?? 'N/A' }}</td>
                                        <td class="text-center">{{ $assignment->pic ?? '-' }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">Tidak ada penugasan mesin</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="separator separator-content border-dark my-10"><span class="w-250px fw-bolder">Detail Artikel</span></div>
                    <!-- Detail Items -->
                    <div class="detail-section">
                        {{-- <h4 class="mb-4">Detail Artikel</h4> --}}
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead class="thead-dark">
                                    <tr class="bg-dark text-white">
                                        <th class="text-center">Artikel</th>
                                        <th class="text-center">Barcode</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-center">Tanggal Produksi</th>
                                        <th class="text-center">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($plan->details as $detail)
                                    <tr>
                                        <td class="text-center">{{ $detail->product_name }}</td>
                                        <td class="text-center">{{ $detail->product_barcode }}</td>
                                        <td class="text-center">{{ number_format($detail->quantity, 0) }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($detail->scheduled_date)->format('d M Y') }}</td>
                                        <td class="text-center">{{ $detail->notes }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- BOM Component Section -->
                    <!-- Add these sections to your view file, replacing or modifying the existing tables -->
                    @include('partials.detail-show-plan')

                    <!-- Notes Section -->
                    @if($plan->note)
                    <div class="detail-section">
                        <h4 class="mb-4">Catatan</h4>
                        <p>{{ $plan->note }}</p>
                    </div>
                    @endif

                    <!-- Verification Forms -->
                    @if($plan->status == 'processing')
                    <form action="{{ route('admin.planmanufakture.approve', $plan->id) }}" method="POST" class="mt-4">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="approval_notes">Catatan Verifikasi</label>
                                    <textarea name="approval_notes" id="approval_notes" rows="3" class="form-control"></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="button" class="btn btn-danger me-2" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                Tolak <i class="bi bi-x"></i>
                            </button>
                            <button type="submit" class="btn btn-success">
                                Setujui <i class="bi bi-check"></i>
                            </button>
                            <a href="{{ route('planmanufakture.index') }}" class="btn btn-primary">
                                Kembali <i class="bi bi-back"></i>
                            </a>
                        </div>
                    </form>

                    @else

                    <div class="detail-section mt-8">
                        <h4 class="mb-4">Riwayat Verifikasi</h4>
                        <div class="table-responsive">
                            <table class="table table-striped" id="table_detail">
                                <thead class="thead-dark">
                                    <tr class="bg-dark text-white">
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        <th>Verifikator</th>
                                        <th>Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($plan->updated_at)->format('d M Y H:i') }}</td>
                                        <td>
                                            <span class="status-badge status-{{ $plan->status }}">
                                                {{ ucfirst($plan->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $plan->updated_by_name ?? 'System' }}</td>
                                        <td>{{ $plan->status_note ?? '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="verify-plan-form" action="{{ route('admin.planmanufakture.reject', $plan->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Alasan Penolakan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="rejection_reason">Alasan Penolakan <span class="text-danger">*</span></label>
                        <select class="form-control" name="rejection_reason" id="rejection_reason">
                            <option value="Barang tidak Sesuai">Barang tidak Sesuai</option>
                            <option value="Supplier tidak Sesuai">Supplier tidak Sesuai</option>
                            <option value="Harga tidak Sesuai">Harga tidak Sesuai</option>
                            <option value="Cancel">Cancel</option>
                        </select>
                        {{-- <textarea name="rejection_reason" id="rejection_reason" rows="3" class="form-control" required></textarea> --}}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Konfirmasi Penolakan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const getBomDetail = "{{ route('planmanufakture.verification.get-bom-details') }}";
    const getProcess = "{{ route('planmanufakture.verification.get-process') }}";
    const getMaterial = "{{ route('planmanufakture.verification.get-material') }}";

</script>

<script src="{{ asset('assets/js/custom/plan/verify.js') }}"></script>
@endpush
