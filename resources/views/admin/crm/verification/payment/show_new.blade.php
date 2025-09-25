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
            <!-- Alert Messages -->
            @if(session('success'))
            <div class="alert alert-success d-flex align-items-center p-5 mb-10">
                <span class="svg-icon svg-icon-2hx svg-icon-success me-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path opacity="0.3" d="M20.5543 4.37824L12.1798 2.02473C12.0626 1.99176 11.9376 1.99176 11.8203 2.02473L3.44572 4.37824C3.18118 4.45258 3 4.6807 3 4.93945V13.569C3 14.6914 3.48509 15.8404 4.4417 16.984C5.17231 17.8575 6.18314 18.7345 7.446 19.5909C9.56752 21.0295 11.6566 21.912 11.7445 21.9488C11.8258 21.9829 11.9129 21.9829 11.9941 21.9488C12.0820 21.912 14.1711 21.0295 16.2927 19.5909C17.5555 18.7345 18.5663 17.8575 19.2969 16.984C20.2535 15.8404 20.7386 14.6914 20.7386 13.569V4.93945C20.7386 4.6807 20.5574 4.45258 20.2929 4.37824L20.5543 4.37824Z" fill="currentColor"/>
                        <path d="M10.5606 11.3042L9.57283 10.3018C9.28174 10.0065 8.80522 10.0065 8.51412 10.3018C8.22897 10.5912 8.22897 11.0559 8.51412 11.3452L10.4182 13.2773C10.8099 13.6747 11.451 13.6747 11.8427 13.2773L15.4859 9.58051C15.771 9.29117 15.771 8.82648 15.4859 8.53714C15.1948 8.24176 14.7183 8.24176 14.4272 8.53714L11.7002 11.3042C11.3869 11.6221 10.874 11.6221 10.5606 11.3042Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="d-flex flex-column">
                    <h4 class="mb-1 text-success">Berhasil</h4>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger d-flex align-items-center p-5 mb-10">
                <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor"/>
                        <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-45 11 14)" fill="currentColor"/>
                        <rect x="8" y="12" width="2" height="7" rx="1" transform="rotate(45 8 12)" fill="currentColor"/>
                    </svg>
                </span>
                <div class="d-flex flex-column">
                    <h4 class="mb-1 text-danger">Error</h4>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
            @endif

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
                            <!-- Show buttons based on status -->
                            @if($payment->status_posting == 'REJECTED')
                                <!-- Tombol Edit Total untuk status REJECTED -->
                                @can('payment verification.edit')
                                <a href="#" class="btn btn-sm btn-primary me-2 edit-total-btn" 
                                   data-id="{{ $payment->id }}" 
                                   data-total="{{ $payment->total }}"
                                   data-bs-toggle="tooltip" 
                                   title="Edit total pembayaran yang ditolak">
                                    <span class="svg-icon svg-icon-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor" />
                                            <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor" />
                                        </svg>
                                    </span>
                                    Edit Total
                                </a>
                                @endcan
                            @elseif($payment->status_posting == 'POSTING')
                                <!-- No actions for POSTING status -->
                                <span class="badge badge-light-success fs-6 fw-bold">Sudah Diverifikasi</span>
                            @else
                                <!-- BELUM POSTING status - show edit, verify, and reject buttons -->
                                @can('payment verification.edit')
                                <a href="#" class="btn btn-sm btn-primary me-2 edit-total-btn" 
                                   data-id="{{ $payment->id }}" 
                                   data-total="{{ $payment->total }}"
                                   data-bs-toggle="tooltip" 
                                   title="Edit total pembayaran">
                                    <span class="svg-icon svg-icon-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="currentColor" />
                                            <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="currentColor" />
                                        </svg>
                                    </span>
                                    Edit Total
                                </a>
                                @endcan

                                <a href="#" class="btn btn-sm btn-success me-2 verify-payment" 
                                   data-id="{{ $payment->id }}" 
                                   data-token="{{ csrf_token() }}"
                                   data-bs-toggle="tooltip" 
                                   title="Verifikasi pembayaran">
                                    <span class="svg-icon svg-icon-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <path opacity="0.3" d="M10.3 14.3L11 13.6L7.70002 10.3C7.30002 9.9 6.7 9.9 6.3 10.3C5.9 10.7 5.9 11.3 6.3 11.7L10.3 15.7C10.7 16.1 11.3 16.1 11.7 15.7L17.7 9.70001C18.1 9.30001 18.1 8.69999 17.7 8.29999C17.3 7.89999 16.7 7.89999 16.3 8.29999L11 13.6L10.3 14.3Z" fill="currentColor" />
                                            <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" fill="currentColor" />
                                        </svg>
                                    </span>
                                    Verifikasi
                                </a>

                                <a href="#" class="btn btn-sm btn-danger reject-payment" 
                                   data-id="{{ $payment->id }}" 
                                   data-token="{{ csrf_token() }}"
                                   data-bs-toggle="tooltip" 
                                   title="Tolak pembayaran">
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
                            <span class="badge badge-light-success fs-6 px-4 py-2">POSTING</span>
                            @elseif($payment->status_posting == 'BELUM POSTING')
                            <span class="badge badge-light-warning fs-6 px-4 py-2">BELUM POSTING</span>
                            @else
                            <span class="badge badge-light-danger fs-6 px-4 py-2">REJECTED</span>
                            @endif
                        </div>
                    </div>

                    <!-- Show rejection reason if rejected -->
                    @if($payment->status_posting == 'REJECTED' && isset($payment->reject_reason))
                    <div class="alert alert-danger d-flex align-items-center p-5 mb-8">
                        <span class="svg-icon svg-icon-2hx svg-icon-danger me-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor"/>
                                <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-45 11 14)" fill="currentColor"/>
                                <rect x="8" y="12" width="2" height="7" rx="1" transform="rotate(45 8 12)" fill="currentColor"/>
                            </svg>
                        </span>
                        <div class="d-flex flex-column">
                            <h4 class="mb-1 text-danger">Pembayaran Ditolak</h4>
                            <span><strong>Alasan:</strong> {{ $payment->reject_reason }}</span>
                            @if(isset($payment->rejected_at))
                            <small class="text-muted mt-1">Ditolak pada: {{ \Carbon\Carbon::parse($payment->rejected_at)->format('d-m-Y H:i') }}</small>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Show edit history if exists -->
                    @if(isset($payment->edit_reason) && $payment->edit_reason)
                    <div class="alert alert-info d-flex align-items-center p-5 mb-8">
                        <span class="svg-icon svg-icon-2hx svg-icon-info me-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M2 4V16C2 16.6 2.4 17 3 17H13L16.6 20.6C17.1 21.1 18 20.8 18 20V17H20C20.6 17 21 16.6 21 16V4C21 3.4 20.6 3 20 3H3C2.4 3 2 3.4 2 4Z" fill="currentColor"/>
                                <path d="M18 9H6C5.4 9 5 8.6 5 8C5 7.4 5.4 7 6 7H18C18.6 7 19 7.4 19 8C19 8.6 18.6 9 18 9ZM16 12C16 11.4 15.6 11 15 11H6C5.4 11 5 11.4 5 12C5 12.6 5.4 13 6 13H15C15.6 13 16 12.6 16 12Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <div class="d-flex flex-column">
                            <h4 class="mb-1 text-info">Riwayat Edit</h4>
                            <span><strong>Alasan:</strong> {{ $payment->edit_reason }}</span>
                            @if(isset($payment->edited_at))
                            <small class="text-muted mt-1">Diedit pada: {{ \Carbon\Carbon::parse($payment->edited_at)->format('d-m-Y H:i') }}</small>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Payment Information -->
                    <div class="row g-6 g-xl-9 mb-10">
                        <div class="col-md-6 col-lg-4">
                            <div class="card card-flush h-md-50 mb-5 mb-xl-10">
                                <div class="card-header pt-5">
                                    <div class="card-title d-flex flex-column">
                                        <div class="d-flex align-items-center">
                                            <span class="fs-4 fw-bold text-gray-600 me-1 align-self-start">Rp</span>
                                            <span class="fs-2hx fw-bold text-dark me-2 lh-1 ls-n2">{{ number_format($payment->total, 0, ',', '.') }}</span>
                                        </div>
                                        <span class="text-gray-500 pt-1 fw-semibold fs-6">Total Pembayaran</span>
                                    </div>
                                </div>
                                <div class="card-body pt-2 pb-4 d-flex align-items-center">
                                    <div class="d-flex align-items-center me-2">
                                        <div class="symbol symbol-50px me-2">
                                            <div class="symbol-label bg-light-success">
                                                <span class="svg-icon svg-icon-2x svg-icon-success">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="5" fill="currentColor"/>
                                                        <path d="M10.4343 12.4343L8.75 10.75C8.33579 10.3358 7.66421 10.3358 7.25 10.75C6.83579 11.1642 6.83579 11.8358 7.25 12.25L10.2929 15.2929C10.6834 15.6834 11.3166 15.6834 11.7071 15.2929L17.25 9.75C17.6642 9.33579 17.6642 8.66421 17.25 8.25C16.8358 7.83579 16.1642 7.83579 15.75 8.25L11.5657 12.4343C11.2533 12.7467 10.7467 12.7467 10.4343 12.4343Z" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card card-flush h-md-50 mb-5 mb-xl-10">
                                <div class="card-header pt-5">
                                    <div class="card-title d-flex flex-column">
                                        <span class="fs-2hx fw-bold text-dark me-2 lh-1 ls-n2">{{ $payment->no_bayar }}</span>
                                        <span class="text-gray-500 pt-1 fw-semibold fs-6">Nomor Pembayaran</span>
                                    </div>
                                </div>
                                <div class="card-body pt-2 pb-4 d-flex align-items-center">
                                    <div class="d-flex align-items-center me-2">
                                        <div class="symbol symbol-50px me-2">
                                            <div class="symbol-label bg-light-primary">
                                                <span class="svg-icon svg-icon-2x svg-icon-primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <path opacity="0.3" d="M4.425 20.525C2.525 18.625 2.525 15.525 4.425 13.525L7.825 10.125C9.725 8.225 12.825 8.225 14.725 10.125C16.425 11.825 16.625 14.425 15.325 16.325L13.925 14.925C14.525 14.025 14.425 12.825 13.725 12.125C13.025 11.425 11.825 11.325 10.925 11.925L7.525 15.325C6.825 16.025 6.825 17.225 7.525 17.925C8.225 18.625 9.425 18.625 10.125 17.925L11.525 16.525C12.425 17.025 13.625 16.925 14.325 16.225C15.025 15.525 15.125 14.325 14.625 13.425L16.025 12.025C17.925 14.125 17.725 17.225 15.825 19.125L12.425 22.525C10.525 24.425 7.425 24.425 5.525 22.525L4.425 20.525Z" fill="currentColor"/>
                                                        <path d="M8.42499 20.525L7.02499 19.125C5.12499 17.225 5.32499 14.125 7.22499 12.225L10.625 8.82498C12.525 6.92498 15.625 6.92498 17.525 8.82498L18.925 10.225C20.825 12.125 20.625 15.225 18.725 17.125L15.325 20.525C13.425 22.425 10.325 22.425 8.42499 20.525ZM9.32499 18.025C10.025 18.725 11.225 18.725 11.925 18.025L15.325 14.625C16.025 13.925 16.025 12.725 15.325 12.025C14.625 11.325 13.425 11.325 12.725 12.025L9.32499 15.425C8.62499 16.125 8.62499 17.325 9.32499 18.025Z" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-lg-4">
                            <div class="card card-flush h-md-50 mb-5 mb-xl-10">
                                <div class="card-header pt-5">
                                    <div class="card-title d-flex flex-column">
                                        <span class="fs-2hx fw-bold text-dark me-2 lh-1 ls-n2">{{ \Carbon\Carbon::parse($payment->tgl_bayar)->format('d/m/Y') }}</span>
                                        <span class="text-gray-500 pt-1 fw-semibold fs-6">Tanggal Pembayaran</span>
                                    </div>
                                </div>
                                <div class="card-body pt-2 pb-4 d-flex align-items-center">
                                    <div class="d-flex align-items-center me-2">
                                        <div class="symbol symbol-50px me-2">
                                            <div class="symbol-label bg-light-warning">
                                                <span class="svg-icon svg-icon-2x svg-icon-warning">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                        <path opacity="0.3" d="M21 22H3C2.4 22 2 21.6 2 21V5C2 4.4 2.4 4 3 4H21C21.6 4 22 4.4 22 5V21C22 21.6 21.6 22 21 22Z" fill="currentColor"/>
                                                        <path d="M6 6C5.4 6 5 5.6 5 5V3C5 2.4 5.4 2 6 2C6.6 2 7 2.4 7 3V5C7 5.6 6.6 6 6 6ZM11 5V3C11 2.4 10.6 2 10 2C9.4 2 9 2.4 9 3V5C9 5.6 9.4 6 10 6C10.6 6 11 5.6 11 5ZM15 5V3C15 2.4 14.6 2 14 2C13.4 2 13 2.4 13 3V5C13 5.6 13.4 6 14 6C14.6 6 15 5.6 15 5ZM19 5V3C19 2.4 18.6 2 18 2C17.4 2 17 2.4 17 3V5C17 5.6 17.4 6 18 6C18.6 6 19 5.6 19 5Z" fill="currentColor"/>
                                                        <path d="M8.8 13.1C9.2 13.1 9.5 13 9.7 12.8C9.9 12.6 10.1 12.3 10.1 11.9C10.1 11.6 10 11.3 9.8 11.1C9.6 10.9 9.3 10.8 9 10.8C8.8 10.8 8.59999 10.8 8.39999 10.9C8.19999 11 8.1 11.1 8 11.2C7.9 11.3 7.8 11.4 7.7 11.6C7.6 11.8 7.5 11.9 7.5 12.1C7.5 12.2 7.4 12.2 7.3 12.3C7.2 12.4 7.09999 12.4 6.89999 12.4C6.69999 12.4 6.6 12.3 6.5 12.2C6.4 12.1 6.3 11.9 6.3 11.7C6.3 11.5 6.4 11.3 6.5 11.1C6.6 10.9 6.8 10.7 7 10.5C7.2 10.3 7.49999 10.1 7.89999 10C8.29999 9.90003 8.60001 9.80003 9.10001 9.80003C9.50001 9.80003 9.80001 9.90003 10.1 10C10.4 10.1 10.7 10.3 10.9 10.4C11.1 10.5 11.3 10.8 11.4 11.1C11.5 11.4 11.6 11.6 11.6 11.9C11.6 12.3 11.5 12.6 11.3 12.9C11.1 13.2 10.9 13.5 10.6 13.7C10.9 13.9 11.2 14.1 11.4 14.3C11.6 14.5 11.8 14.7 11.9 15C12 15.3 12.1 15.5 12.1 15.8C12.1 16.2 12 16.5 11.9 16.8C11.8 17.1 11.5 17.4 11.3 17.7C11.1 18 10.7 18.2 10.3 18.3C9.9 18.4 9.5 18.5 9 18.5C8.5 18.5 8.1 18.4 7.7 18.2C7.3 18 7 17.8 6.8 17.6C6.6 17.4 6.4 17.1 6.3 16.8C6.2 16.5 6.10001 16.3 6.10001 16C6.10001 15.9 6.2 15.7 6.3 15.6C6.4 15.5 6.6 15.4 6.8 15.4C6.9 15.4 7.00001 15.4 7.10001 15.5C7.20001 15.6 7.3 15.6 7.3 15.7C7.5 16.2 7.7 16.6 8 16.9C8.3 17.2 8.6 17.3 9 17.3C9.2 17.3 9.5 17.2 9.7 17.1C9.9 17 10.1 16.8 10.3 16.6C10.5 16.4 10.5 16.1 10.5 15.8C10.5 15.3 10.4 15 10.1 14.7C9.80001 14.4 9.50001 14.3 9.10001 14.3C9.00001 14.3 8.9 14.3 8.7 14.3C8.5 14.3 8.39999 14.3 8.39999 14.3C8.19999 14.3 7.99999 14.2 7.89999 14.1C7.79999 14 7.7 13.8 7.7 13.7C7.7 13.5 7.79999 13.4 7.89999 13.2C7.99999 13 8.2 13 8.5 13H8.8V13.1ZM15.3 17.5V12.2C14.3 13 13.6 13.3 13.3 13.3C13.1 13.3 13 13.2 12.9 13.1C12.8 13 12.7 12.8 12.7 12.6C12.7 12.4 12.8 12.3 12.9 12.2C13 12.1 13.2 12 13.6 11.8C14.1 11.6 14.5 11.3 14.7 11.1C14.9 10.9 15.2 10.6 15.5 10.3C15.8 10 15.9 9.80003 15.9 9.70003C15.9 9.60003 16.1 9.60004 16.3 9.60004C16.5 9.60004 16.7 9.70003 16.8 9.80003C16.9 9.90003 17 10.2 17 10.5V17.2C17 18 16.7 18.4 16.2 18.4C16 18.4 15.8 18.3 15.6 18.2C15.4 18.1 15.3 17.8 15.3 17.5Z" fill="currentColor"/>
                                                    </svg>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Details Table -->
                    <div class="card mb-10">
                        <div class="card-header">
                            <div class="card-title">
                                <h3>Informasi Detail Pembayaran</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3">
                                    <tbody>
                                        <tr>
                                            <td class="fw-bold text-muted min-w-100px">No. Pembayaran</td>
                                            <td class="text-dark fw-bold">{{ $payment->no_bayar }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold text-muted">Tanggal Pembayaran</td>
                                            <td class="text-dark fw-bold">{{ \Carbon\Carbon::parse($payment->tgl_bayar)->format('d F Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td class="fw-bold text-muted">Total Pembayaran</td>
                                            <td class="text-dark fw-bold">Rp {{ number_format($payment->total, 0, ',', '.') }}</td>
                                        </tr>
                                        @if(isset($payment->description))
                                        <tr>
                                            <td class="fw-bold text-muted">Keterangan</td>
                                            <td class="text-dark">{{ $payment->description }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td class="fw-bold text-muted">Status</td>
                                            <td>
                                                @if($payment->status_posting == 'POSTING')
                                                <span class="badge badge-light-success">POSTING</span>
                                                @elseif($payment->status_posting == 'BELUM POSTING')
                                                <span class="badge badge-light-warning">BELUM POSTING</span>
                                                @else
                                                <span class="badge badge-light-danger">REJECTED</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @if(isset($payment->created_at))
                                        <tr>
                                            <td class="fw-bold text-muted">Dibuat Pada</td>
                                            <td class="text-dark">{{ \Carbon\Carbon::parse($payment->created_at)->format('d F Y H:i') }}</td>
                                        </tr>
                                        @endif
                                        @if(isset($payment->verified_at) && $payment->verified_at)
                                        <tr>
                                            <td class="fw-bold text-muted">Diverifikasi Pada</td>
                                            <td class="text-dark">{{ \Carbon\Carbon::parse($payment->verified_at)->format('d F Y H:i') }}</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Attachment if exists -->
                    @if(isset($payment->attachment) && $payment->attachment)
                    <div class="card mb-10">
                        <div class="card-header">
                            <div class="card-title">
                                <h3>Lampiran Pembayaran</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="symbol symbol-50px me-5">
                                    <div class="symbol-label bg-light-primary">
                                        <span class="svg-icon svg-icon-2x svg-icon-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                <path opacity="0.3" d="M10 4H21C21.6 4 22 4.4 22 5V7H10V4Z" fill="currentColor"/>
                                                <path d="M10.4 3.60001L12 6H21C21.6 6 22 6.4 22 7V19C22 19.6 21.6 20 21 20H3C2.4 20 2 19.6 2 19V4C2 3.4 2.4 3 3 3H9.20001C9.70001 3 10.2 3.20001 10.4 3.60001ZM16 11.6L12.7 8.29999C12.3 7.89999 11.7 7.89999 11.3 8.29999L8 11.6H11V17C11 17.6 11.4 18 12 18C12.6 18 13 17.6 13 17V11.6H16Z" fill="currentColor"/>
                                            </svg>
                                        </span>
                                    </div>
                                </div>
                                <div class="ms-5">
                                    <a href="{{ asset('storage/payments/' . $payment->attachment) }}" target="_blank" class="fs-5 fw-bold text-gray-900 text-hover-primary mb-2 d-block">{{ $payment->attachment }}</a>
                                    <div class="fs-7 text-muted">Klik untuk melihat lampiran</div>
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

<!-- Edit Total Modal -->
<div class="modal fade" id="editTotalModal" tabindex="-1" aria-labelledby="editTotalModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editTotalModalLabel">Edit Total Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editTotalForm" method="POST" action="{{ route('payment-verification.updateTotal', $payment->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="total" class="form-label">Total Pembayaran</label>
                        <input type="number" class="form-control" id="total" name="total" value="{{ $payment->total }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_reason" class="form-label">Alasan Edit</label>
                        <textarea class="form-control" id="edit_reason" name="edit_reason" rows="3" required placeholder="Masukkan alasan edit total pembayaran"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Reject Reason Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rejectModalLabel">Tolak Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Perhatian!</strong> Pembayaran yang ditolak dapat diedit kembali dan diajukan ulang untuk diverifikasi.
                    </div>
                    <div class="mb-3">
                        <label for="reject_reason" class="form-label">Alasan Penolakan</label>
                        <textarea class="form-control" id="reject_reason" name="reject_reason" rows="4" required placeholder="Masukkan alasan mengapa pembayaran ini ditolak"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit Total Button
    const editTotalBtns = document.querySelectorAll('.edit-total-btn');
    const editTotalModal = new bootstrap.Modal(document.getElementById('editTotalModal'));
    
    editTotalBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const paymentId = this.dataset.id;
            const currentTotal = this.dataset.total;
            
            document.getElementById('total').value = currentTotal;
            editTotalModal.show();
        });
    });

    // Verify Payment
    const verifyBtns = document.querySelectorAll('.verify-payment');
    
    verifyBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const paymentId = this.dataset.id;
            const token = this.dataset.token;
            
            Swal.fire({
                title: 'Verifikasi Pembayaran?',
                text: "Apakah Anda yakin ingin memverifikasi pembayaran ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Verifikasi!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`{{ route('payment-verification.verify', '') }}/${paymentId}`, {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire('Berhasil!', 'Pembayaran berhasil diverifikasi.', 'success')
                            .then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', data.message || 'Terjadi kesalahan.', 'error');
                        }
                    })
                    .catch(error => {
                        Swal.fire('Error!', 'Terjadi kesalahan saat memverifikasi.', 'error');
                    });
                }
            });
        });
    });

    // Reject Payment
    const rejectBtns = document.querySelectorAll('.reject-payment');
    const rejectModal = new bootstrap.Modal(document.getElementById('rejectModal'));
    
    rejectBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const paymentId = this.dataset.id;
            
            document.getElementById('rejectForm').action = `{{ route('payment-verification.reject', '') }}/${paymentId}`;
            rejectModal.show();
        });
    });

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush