@extends('layouts.app')
@section('title')Verifikasi Pembayaran @endsection
@section('subtitle')Detail Verifikasi Pembayaran @endsection
@section('menuUtama')Crm @endsection
@section('menuItem')Verifikasi Pembayaran @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                <div class="card-header pt-6">
                    <div class="card-title">
                        <h2>Detail Pembayaran #{{ $payment->no_bayar }}</h2>
                    </div>
                    <div class="card-toolbar">
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('payment-verification.index') }}" class="btn btn-sm btn-secondary me-5">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                    </svg>
                                </span>
                                Kembali
                            </a>

                            @can('payment verification.verifikasi')
                            @if($payment->status_posting == 'REJECTED')

                            <!-- Tombol Edit Total -->
                            @can('payment verification.edit')
                            <a href="#" class="btn btn-sm btn-primary me-2 edit-total-btn" data-id="{{ $payment->id }}" data-total="{{ $payment->total }}">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor" />
                                        <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor" />
                                    </svg>
                                </span>
                                Edit Total
                            </a>
                            @endcan

                            @endif
                            @if($payment->status_posting != 'POSTING' && $payment->status_posting != 'REJECTED')

                            <!-- Tombol Edit Total -->
                            @can('payment verification.edit')
                            <a href="#" class="btn btn-sm btn-primary me-2 edit-total-btn" data-id="{{ $payment->id }}" data-total="{{ $payment->total }}">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor" />
                                        <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor" />
                                    </svg>
                                </span>
                                Edit Total
                            </a>
                            @endcan

                            <a href="#" class="btn btn-sm btn-success me-2 verify-payment" data-id="{{ $payment->id }}" data-token="{{ csrf_token() }}">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M10.3 14.3L11 13.6L7.70002 10.3C7.30002 9.9 6.7 9.9 6.3 10.3C5.9 10.7 5.9 11.3 6.3 11.7L10.3 15.7C10.7 16.1 11.3 16.1 11.7 15.7L17.7 9.70001C18.1 9.30001 18.1 8.69999 17.7 8.29999C17.3 7.89999 16.7 7.89999 16.3 8.29999L11 13.6L10.3 14.3Z" fill="currentColor" />
                                        <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="currentColor" />
                                    </svg>
                                </span>
                                Verifikasi
                            </a>
                            @endif

                            @if($payment->status_posting != 'REJECTED'&& $payment->status_posting != 'POSTING')
                            <a href="#" class="btn btn-sm btn-danger reject-payment" data-id="{{ $payment->id }}" data-token="{{ csrf_token() }}">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M12 10.6L14.8 7.8C15.2 7.4 15.8 7.4 16.2 7.8C16.6 8.2 16.6 8.80002 16.2 9.20002L13.4 12L16.2 14.8C16.6 15.2 16.6 15.8 16.2 16.2C15.8 16.6 15.2 16.6 14.8 16.2L12 13.4L9.2 16.2C8.8 16.6 8.2 16.6 7.8 16.2C7.4 15.8 7.4 15.2 7.8 14.8L10.6 12L7.8 9.2C7.4 8.8 7.4 8.2 7.8 7.8C8.2 7.4 8.8 7.4 9.2 7.8L12 10.6Z" fill="currentColor" />
                                        <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="currentColor" />
                                    </svg>
                                </span>
                                Tolak
                            </a>
                            @endif
                            @endcan

                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <!-- Status Badge -->
                    <div class="d-flex justify-content-between align-items-center mb-6 mt-10">
                        <div>
                            <span class="fs-7 text-gray-500">Tanggal Pembayaran:</span>
                            <span class="fs-6 fw-bold text-dark">{{ \Carbon\Carbon::parse($payment->tgl_bayar)->format('d-m-Y') }}</span>
                        </div>
                        <div>
                            @if($payment->status_posting == 'POSTING')
                            <span class="badge badge-light-success">POSTING</span>
                            @elseif($payment->status_posting == 'BELUM POSTING')
                            <span class="badge badge-light-warning">BELUM POSTING</span>
                            @else
                            <span class="badge badge-light-danger">REJECTED</span>
                            @endif
                        </div>
                    </div>

                    <!-- Detail Informasi -->
                    <div class="row mb-8">
                        <div class="col-lg-6">
                            <div class="card card-flush h-lg-100">
                                <div class="card-header">
                                    <h3 class="card-title">Informasi Pembayaran</h3>
                                </div>
                                <div class="card-body pt-3">
                                    <div class="mb-5">
                                        <div class="d-flex flex-stack mb-2">
                                            <div class="text-gray-700 fs-7 fw-bold">No. Pembayaran</div>
                                            <div class="fs-6 fw-bold">{{ $payment->no_bayar }}</div>
                                        </div>
                                        <div class="d-flex flex-stack mb-2">
                                            <div class="text-gray-700 fs-7 fw-bold">No. Piutang</div>
                                            <div class="fs-6 fw-bold">{{ $payment->no_piutang }}</div>
                                        </div>
                                        <div class="d-flex flex-stack mb-2">
                                            <div class="text-gray-700 fs-7 fw-bold">No. Penjualan</div>
                                            <div class="fs-6 fw-bold">{{ $payment->no_penjualan }}</div>
                                        </div>
                                        <div class="d-flex flex-stack mb-2">
                                            <div class="text-gray-700 fs-7 fw-bold">Jenis Pembayaran</div>
                                            <div class="fs-6 fw-bold">
                                                <span class="badge badge-light-info">{{ $payment->jenis_pembayaran }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="card card-flush h-lg-100">
                                <div class="card-header">
                                    <h3 class="card-title">Informasi Pelanggan</h3>
                                </div>
                                <div class="card-body pt-3">
                                    <div class="mb-5">
                                        <div class="d-flex flex-stack mb-2">
                                            <div class="text-gray-700 fs-7 fw-bold">Nama Pelanggan</div>
                                            <div class="fs-6 fw-bold">{{ $payment->nama_pelanggan }}</div>
                                        </div>
                                        <div class="d-flex flex-stack mb-2">
                                            <div class="text-gray-700 fs-7 fw-bold">Cabang</div>
                                            <div class="fs-6 fw-bold">{{ $payment->cabang }}</div>
                                        </div>
                                        <div class="d-flex flex-stack mb-2">
                                            <div class="text-gray-700 fs-7 fw-bold">PIC Penagihan</div>
                                            <div class="fs-6 fw-bold">{{ $payment->pic_penagihan }}</div>
                                        </div>
                                        <div class="d-flex flex-stack mb-2">
                                            <div class="text-gray-700 fs-7 fw-bold">Piutang Fisik</div>
                                            <div class="fs-6 fw-bold">Rp {{ number_format($payment->piutang_fisik, 0, ',', '.') }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detail Pembayaran -->
                    <div class="card card-flush mb-8">
                        <div class="card-header">
                            <h3 class="card-title">Rincian Pembayaran</h3>
                        </div>
                        <div class="card-body pt-3">
                            <div class="row mb-5">
                                <div class="col-lg-6">
                                    <div class="d-flex flex-stack mb-2">
                                        <div class="text-gray-700 fs-7 fw-bold">Tunai</div>
                                        <div class="fs-6 fw-bold">{{ $payment->tunai ? 'Rp ' . number_format($payment->tunai, 0, ',', '.') : '-' }}</div>
                                    </div>
                                    <div class="d-flex flex-stack mb-2">
                                        <div class="text-gray-700 fs-7 fw-bold">Transfer</div>
                                        <div class="fs-6 fw-bold">{{ $payment->transfer ? 'Rp ' . number_format($payment->transfer, 0, ',', '.') : '-' }}</div>
                                    </div>
                                    <div class="d-flex flex-stack mb-2">
                                        <div class="text-gray-700 fs-7 fw-bold">Giro</div>
                                        <div class="fs-6 fw-bold">{{ $payment->jml_giro ? 'Rp ' . number_format($payment->jml_giro, 0, ',', '.') : '-' }}</div>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="d-flex flex-stack mb-2">
                                        <div class="text-gray-700 fs-7 fw-bold">Retur</div>
                                        <div class="fs-6 fw-bold">{{ $payment->jml_retur ? 'Rp ' . number_format($payment->jml_retur, 0, ',', '.') : '-' }}</div>
                                    </div>
                                    <div class="d-flex flex-stack mb-2">
                                        <div class="text-gray-700 fs-7 fw-bold">Credit Memo</div>
                                        <div class="fs-6 fw-bold">{{ $payment->jml_cm ? 'Rp ' . number_format($payment->jml_cm, 0, ',', '.') : '-' }}</div>
                                    </div>
                                    <div class="d-flex flex-stack mb-2">
                                        <div class="text-gray-700 fs-7 fw-bold">Debit Memo</div>
                                        <div class="fs-6 fw-bold">{{ $payment->jml_dm ? 'Rp ' . number_format($payment->jml_dm, 0, ',', '.') : '-' }}</div>
                                    </div>
                                </div>
                            </div>

                            <div class="separator separator-dashed my-5"></div>

                            <div class="d-flex justify-content-end">
                                <div class="d-flex flex-stack">
                                    <div class="text-gray-700 fs-5 fw-bolder me-10">TOTAL PEMBAYARAN</div>
                                    <div class="fs-4 fw-bolder text-primary" id="total-amount">Rp {{ number_format($payment->total, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bukti Transfer -->
                    @if($payment->bukti_transfer)
                    <div class="card card-flush">
                        <div class="card-header">
                            <h3 class="card-title">Bukti Transfer</h3>
                        </div>
                        <div class="card-body pt-3">
                            <div class="text-center">
                                {{-- <img src="{{ Storage::url($payment->bukti_transfer) }}" alt="Bukti Transfer" class="img-fluid" style="max-height: 400px;"> --}}
                                <img src="{{ asset('Backend/storage/app/public/' . $payment->bukti_transfer) }}" alt="Bukti Transfer" class="img-fluid" style="max-height: 400px;">
                                <div class="mt-4">
                                    <a href="{{ asset('Backend/storage/app/public/' . $payment->bukti_transfer) }}" class="btn btn-light-primary" target="_blank">
                                        <span class="svg-icon svg-icon-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z" fill="currentColor" />
                                                <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor" />
                                            </svg>
                                        </span>
                                        Lihat Ukuran Penuh
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Total -->
<div class="modal fade" id="editTotalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Total Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info d-flex align-items-center p-5 mb-5">
                    <span class="svg-icon svg-icon-2hx svg-icon-info me-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path opacity="0.3" d="M12 22C13.6569 22 15 20.6569 15 19C15 17.3431 13.6569 16 12 16C10.3431 16 9 17.3431 9 19C9 20.6569 10.3431 22 12 22Z" fill="currentColor"></path>
                            <path d="M19 15V18C19 18.6 18.6 19 18 19H6C5.4 19 5 18.6 5 18V15C6.1 15 7 14.1 7 13V10C7 7.6 8.7 5.6 11 5.1V3C11 2.4 11.4 2 12 2C12.6 2 13 2.4 13 3V5.1C15.3 5.6 17 7.6 17 10V13C17 14.1 17.9 15 19 15ZM11 10C11 9.4 11.4 9 12 9C12.6 9 13 8.6 13 8C13 7.4 12.6 7 12 7C10.3 7 9 8.3 9 10C9 10.6 9.4 11 10 11C10.6 11 11 10.6 11 10Z" fill="currentColor"></path>
                        </svg>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="fw-bold fs-6">Perubahan total akan tercatat dalam sistem.</span>
                    </div>
                </div>
                <form id="editTotalForm">
                    <input type="hidden" id="payment_id" name="payment_id">
                    <div class="mb-5">
                        <label for="current_total" class="form-label">Total Pembayaran Saat Ini</label>
                        <input type="text" class="form-control" id="current_total" readonly>
                    </div>
                    <div class="mb-5">
                        <label for="new_total" class="form-label">Total Pembayaran Aktual</label>
                        <input type="number" class="form-control" id="new_total" name="new_total" required>
                    </div>
                    <div class="mb-5">
                        <label for="edit_reason" class="form-label">Alasan Perubahan</label>
                        <textarea class="form-control" id="edit_reason" name="edit_reason" rows="3" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="saveEditBtn">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Definisi routes menggunakan Laravel route() helper

    // Vanilla JavaScript untuk menggantikan script jQuery
    document.addEventListener('DOMContentLoaded', function() {
        // Fungsi untuk mendapatkan URL lengkap dengan ID menggunakan route
            function getVerifyUrl(id) {
            return "{{ route('payment-verification.verify', ['id' => ':id']) }}".replace(':id', id);
        }
        
        function getRejectUrl(id) {
            return "{{ route('payment-verification.reject', ['id' => ':id']) }}".replace(':id', id);
        }
        
        function getUpdateTotalUrl(id) {
            return "{{ route('payment-verification.updateTotal', ['id' => ':id']) }}".replace(':id', id);
        }

        // Format currency helper
        function formatCurrency(amount) {
            return new Intl.NumberFormat('id-ID').format(amount);
        }

        // Get modal elements
        const editTotalModal = document.getElementById('editTotalModal');
        let editTotalModalObj = new bootstrap.Modal(editTotalModal);

        // Edit Total button click
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('edit-total-btn') || 
                (e.target.closest && e.target.closest('.edit-total-btn'))) {
                
                e.preventDefault();
                const button = e.target.classList.contains('edit-total-btn') ? e.target : e.target.closest('.edit-total-btn');
                const id = button.dataset.id;
                const total = button.dataset.total;
                
                document.getElementById('payment_id').value = id;
                document.getElementById('current_total').value = 'Rp ' + formatCurrency(total);
                document.getElementById('new_total').value = total;
                document.getElementById('edit_reason').value = ''; // Reset reason field
                
                editTotalModalObj.show();
            }
        });

         // Save Edit Button click
        document.getElementById('saveEditBtn').addEventListener('click', function() {
            const id = document.getElementById('payment_id').value;
            const newTotal = document.getElementById('new_total').value;
            const editReason = document.getElementById('edit_reason').value;
            
            if (!newTotal || !editReason) {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Semua field harus diisi!',
                });
                return;
            }
            
            const completeUpdateUrl = getUpdateTotalUrl(id);
            console.log('Sending update to URL:', completeUpdateUrl); // Debug URL
            
            const xhr = new XMLHttpRequest();
            xhr.open('POST', completeUpdateUrl, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            
            xhr.onload = function() {
                console.log('Response status:', xhr.status);
                console.log('Response text:', xhr.responseText);
                
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: 'Total pembayaran berhasil diperbarui.',
                            }).then(() => {
                                // Update UI total if there's an element with this ID
                                const totalAmountEl = document.getElementById('total-amount-' + id);
                                if (totalAmountEl) {
                                    totalAmountEl.textContent = 'Rp ' + formatCurrency(newTotal);
                                }
                                
                                // Update any other UI elements showing the total
                                const totalElements = document.querySelectorAll('.payment-total-' + id);
                                totalElements.forEach(el => {
                                    el.textContent = 'Rp ' + formatCurrency(newTotal);
                                });
                                
                                // Update the edit button's data-total attribute
                                const editButtons = document.querySelectorAll('.edit-total-btn');
                                editButtons.forEach(btn => {
                                    if (btn.dataset.id === id) {
                                        btn.dataset.total = newTotal;
                                    }
                                });
                                
                                // Close modal
                                editTotalModalObj.hide();
                                
                                // Optional: Reload page to reflect all changes
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message || 'Terjadi kesalahan saat memperbarui total pembayaran.',
                            });
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: 'Terjadi kesalahan saat memproses respons.',
                        });
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat memperbarui total pembayaran. Status: ' + xhr.status,
                    });
                }
            };
            
            xhr.onerror = function() {
                console.error('XHR error occurred');
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Terjadi kesalahan saat memperbarui total pembayaran.',
                });
            };
            
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const postData = '_token=' + encodeURIComponent(token) + 
                    '&new_total=' + encodeURIComponent(newTotal) + 
                    '&edit_reason=' + encodeURIComponent(editReason);
            
            console.log('Sending data:', postData); // Debug data being sent
            xhr.send(postData);
        });

        // Verifikasi Pembayaran
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('verify-payment') ||
                (e.target.closest && e.target.closest('.verify-payment'))) {

                e.preventDefault();
                const button = e.target.classList.contains('verify-payment') ? e.target : e.target.closest('.verify-payment');
                const id = button.dataset.id;
                const token = button.dataset.token;
                const completeVerifyUrl = getVerifyUrl(id);

                Swal.fire({
                    title: 'Verifikasi Pembayaran'
                    , text: "Apakah Anda yakin ingin memverifikasi pembayaran ini?"
                    , icon: 'question'
                    , showCancelButton: true
                    , confirmButtonColor: '#3085d6'
                    , cancelButtonColor: '#d33'
                    , confirmButtonText: 'Ya, Verifikasi!'
                    , cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const xhr = new XMLHttpRequest();
                        xhr.open('POST', completeVerifyUrl, true);
                        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

                        xhr.onload = function() {
                            if (xhr.status >= 200 && xhr.status < 300) {
                                Swal.fire(
                                    'Berhasil!'
                                    , 'Pembayaran telah diverifikasi.'
                                    , 'success'
                                ).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                Swal.fire(
                                    'Gagal!'
                                    , 'Terjadi kesalahan saat memverifikasi pembayaran.'
                                    , 'error'
                                );
                            }
                        };

                        xhr.onerror = function() {
                            Swal.fire(
                                'Gagal!'
                                , 'Terjadi kesalahan saat melakukan permintaan.'
                                , 'error'
                            );
                        };

                        xhr.send('_token=' + encodeURIComponent(token));
                    }
                });
            }
        });

        // Reject Payment
        document.addEventListener('click', function(e) {
            if (e.target && e.target.classList.contains('reject-payment') ||
                (e.target.closest && e.target.closest('.reject-payment'))) {

                e.preventDefault();
                const button = e.target.classList.contains('reject-payment') ? e.target : e.target.closest('.reject-payment');
                const id = button.dataset.id;
                const token = button.dataset.token;
                const completeRejectUrl = getRejectUrl(id);

                Swal.fire({
                    title: 'Tolak Pembayaran'
                    , text: "Apakah Anda yakin ingin menolak pembayaran ini?"
                    , input: 'textarea'
                    , inputPlaceholder: 'Masukkan alasan penolakan...'
                    , inputAttributes: {
                        'aria-label': 'Masukkan alasan penolakan'
                    }
                    , icon: 'warning'
                    , showCancelButton: true
                    , confirmButtonColor: '#d33'
                    , cancelButtonColor: '#3085d6'
                    , confirmButtonText: 'Ya, Tolak!'
                    , cancelButtonText: 'Batal'
                    , inputValidator: (value) => {
                        if (!value) {
                            return 'Anda harus memasukkan alasan penolakan!'
                        }
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const rejectReason = result.value;

                        const xhr = new XMLHttpRequest();
                        xhr.open('POST', completeRejectUrl, true);
                        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');

                        xhr.onload = function() {
                            if (xhr.status >= 200 && xhr.status < 300) {
                                try {
                                    const response = JSON.parse(xhr.responseText);
                                    if (response.success) {
                                        Swal.fire(
                                            'Ditolak!'
                                            , 'Pembayaran telah ditolak.'
                                            , 'success'
                                        ).then(() => {
                                            window.location.reload();
                                        });
                                    } else {
                                        Swal.fire(
                                            'Gagal!'
                                            , response.message || 'Terjadi kesalahan saat menolak pembayaran.'
                                            , 'error'
                                        );
                                    }
                                } catch (e) {
                                    Swal.fire(
                                        'Gagal!'
                                        , 'Terjadi kesalahan saat memproses respons.'
                                        , 'error'
                                    );
                                }
                            } else {
                                Swal.fire(
                                    'Gagal!'
                                    , 'Terjadi kesalahan saat menolak pembayaran.'
                                    , 'error'
                                );
                            }
                        };

                        xhr.onerror = function() {
                            Swal.fire(
                                'Gagal!'
                                , 'Terjadi kesalahan saat melakukan permintaan.'
                                , 'error'
                            );
                        };

                        xhr.send('_token=' + encodeURIComponent(token) +
                            '&reject_reason=' + encodeURIComponent(rejectReason));
                    }
                });
            }
        });
    });

</script>
@endpush
