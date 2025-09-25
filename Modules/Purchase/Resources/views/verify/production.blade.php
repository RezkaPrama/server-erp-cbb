@extends('layouts.app')
@section('title')Pengajuan Pembelian Bahan Baku @endsection
@section('subtitle')Verifikasi Direktur Produksi @endsection
@section('menuUtama')Manufacture @endsection
@section('menuItem')Pembelian @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
@endsection

@section('content')

<div class="content d-flex flex-column flex-column-fluid">
    <div class="post d-flex flex-column-fluid">
        <div class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header">
                    <h3 class="card-title">@yield('subtitle') - PO #{{ $purchase->reference }}</h3>
                    <div class="card-toolbar">
                        <span class="badge badge-primary">Menunggu @yield('subtitle')</span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">Supplier</th>
                                    <td>: {{ $purchase->supplier_name }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>: {{ $purchase->date }}</td>
                                </tr>
                                <tr>
                                    <th>Total</th>
                                    <td>: Rp {{ number_format($purchase->total_amount) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="thead-dark">
                                <tr class="bg-dark text-white">
                                    <th class="text-center">Bahan Baku</th>
                                    <th class="text-center">Tipe</th>
                                    <th class="text-center">Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-center">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($purchase->purchaseDetails as $detail)
                                <tr>
                                    <td class="text-center">{{ $detail->product_name }}</td>
                                    <td class="text-center">{{ $detail->product_code }}</td>
                                    <td class="text-end">Rp {{ number_format($detail->price) }}</td>
                                    <td class="text-center">{{ $detail->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($detail->sub_total) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <form action="{{ route('verify.production', $purchase->id) }}" method="POST" class="mt-4">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="verification_note">Catatan Verifikasi</label>
                                    <textarea name="verification_note" id="verification_note" rows="3" class="form-control"></textarea>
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
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Reject Modal --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('reject.production', $purchase->id) }}" method="POST">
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

{{-- @push('scripts')
<script src="{{ asset('assets/js/custom/purchase/verify-logistic.js') }}"></script>
@endpush --}}
