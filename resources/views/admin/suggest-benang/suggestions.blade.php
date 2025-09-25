@extends('layouts.app')
@section('title')Rekomendasi Artikel @endsection
@section('subtitle')Saran Artikel Berdasarkan Stock Benang @endsection
@section('menuUtama')Manufacture @endsection
@section('menuItem')Rekomendasi Artikel @endsection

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
            <!--begin::Card header-->
            <div class="card-header border-0 pt-6">
                <!--begin::Card title-->
                <div class="card-title">
                    <div class="d-flex align-items-center position-relative my-1">
                        <span class="svg-icon svg-icon-1 position-absolute ms-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor"/>
                                <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <input type="text" id="kt_filter_search" class="form-control form-control-solid w-250px ps-15" placeholder="Cari artikel..." />
                    </div>
                </div>
                <!--end::Card title-->
                <!--begin::Card toolbar-->
                <div class="card-toolbar">
                    <a href="{{ route('suggest-benang.index') }}" class="btn btn-light">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M11.2657 11.4343L15.45 7.25C15.8642 6.83579 15.8642 6.16421 15.45 5.75C15.0358 5.33579 14.3642 5.33579 13.95 5.75L8.40712 11.2929C8.01659 11.6834 8.01659 12.3166 8.40712 12.7071L13.95 18.25C14.3642 18.6642 15.0358 18.6642 15.45 18.25C15.8642 17.8358 15.8642 17.1642 15.45 16.75L11.2657 12.5657C10.9533 12.2533 10.9533 11.7467 11.2657 11.4343Z" fill="currentColor"/>
                            </svg>
                        </span>
                        Kembali ke Stock
                    </a>
                </div>
                <!--end::Card toolbar-->
            </div>
            <!--end::Card header-->

            <!--begin::Card body-->
            <div class="card-body pt-0">
                @if($tanggalLaporan && $suggestions->count() > 0)
                    <!--begin::Alert-->
                    <div class="alert alert-success d-flex align-items-center p-5 mb-10">
                        <span class="svg-icon svg-icon-2hx svg-icon-success me-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.5657C10.9533 12.2533 10.9533 11.7467 11.4343 12.7344Z" fill="currentColor"/>
                            </svg>
                        </span>
                        <div class="d-flex flex-column">
                            <h5 class="mb-1">Saran Artikel Per {{ \Carbon\Carbon::parse($tanggalLaporan)->format('d F Y') }}</h5>
                            <span>Daftar artikel yang bisa diproduksi berdasarkan stock benang yang tersedia</span>
                        </div>
                    </div>
                    <!--end::Alert-->

                    <!--begin::Summary Cards-->
                    <div class="row g-6 g-xl-9 mb-6">
                        <div class="col-md-6 col-lg-3">
                            <div class="card card-flush">
                                <div class="card-body text-center">
                                    <span class="fs-4 fw-bold text-primary d-block">{{ $totalSuggestions }}</span>
                                    <span class="fs-6 fw-bold text-gray-400">Total Artikel</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="card card-flush">
                                <div class="card-body text-center">
                                    <span class="fs-4 fw-bold text-success d-block">{{ $suggestions->count() }}</span>
                                    <span class="fs-6 fw-bold text-gray-400">Jenis Benang</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="card card-flush">
                                <div class="card-body text-center">
                                    <span class="fs-4 fw-bold text-info d-block">{{ $suggestionsByBrand->count() }}</span>
                                    <span class="fs-6 fw-bold text-gray-400">Brand Tersedia</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-3">
                            <div class="card card-flush">
                                <div class="card-body text-center">
                                    <span class="fs-4 fw-bold text-warning d-block">{{ \Carbon\Carbon::parse($tanggalLaporan)->format('d/m') }}</span>
                                    <span class="fs-6 fw-bold text-gray-400">Laporan Terakhir</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Summary Cards-->

                    <!--begin::Accordion-->
                    <div class="accordion" id="kt_accordion_suggestions">
                        @foreach($suggestions as $benangKey => $brandGroups)
                            @php
                                // Ambil item pertama dari brand group pertama
                                $firstBrandItems = $brandGroups->first();
                                $firstItem = $firstBrandItems->first();
                                $accordionId = 'accordion_' . md5($benangKey);
                                $totalArtikel = $brandGroups->sum(function($brandItems) {
                                    return $brandItems->count();
                                });
                            @endphp
                            <!--begin::Accordion item-->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading_{{ $accordionId }}">
                                    <button class="accordion-button fs-4 fw-bold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_{{ $accordionId }}" aria-expanded="false" aria-controls="collapse_{{ $accordionId }}">
                                        <div class="d-flex flex-column">
                                            <span class="text-gray-800">{{ $benangKey }}</span>
                                            <div class="d-flex align-items-center mt-2">
                                                <span class="badge badge-light-primary me-3">{{ number_format($firstItem->stok_akhir_kg, 2) }} kg</span>
                                                <span class="badge badge-light-info me-3">{{ number_format($firstItem->stok_akhir_cones, 0) }} cones</span>
                                                <span class="badge badge-light-success me-3">{{ $totalArtikel }} artikel</span>
                                                <span class="badge badge-light-warning">{{ $brandGroups->count() }} brand</span>
                                            </div>
                                        </div>
                                    </button>
                                </h2>
                                <div id="collapse_{{ $accordionId }}" class="accordion-collapse collapse" aria-labelledby="heading_{{ $accordionId }}" data-bs-parent="#kt_accordion_suggestions">
                                    <div class="accordion-body">
                                        @foreach($brandGroups as $brand => $artikelList)
                                            <!--begin::Brand section-->
                                            <div class="mb-8">
                                                <div class="d-flex align-items-center mb-4">
                                                    <h5 class="text-gray-800 fw-bold mb-0 me-3">Brand: {{ ucfirst($brand) }}</h5>
                                                    <span class="badge badge-light-secondary">{{ $artikelList->count() }} artikel</span>
                                                </div>
                                                
                                                <div class="table-responsive">
                                                    <table class="table table-row-dashed table-row-gray-300 gy-4">
                                                        <thead class="thead-dark">
                                                            <tr class="fw-bolder fs-6 text-gray-800">
                                                                <th>Artikel Code</th>
                                                                {{-- <th>Category</th> --}}
                                                                <th> Jenis</th>
                                                                <th> Warna</th>
                                                                {{-- <th>Kebutuhan (kg)</th> --}}
                                                                {{-- <th>Max Produksi</th> --}}
                                                                {{-- <th>Efisiensi</th> --}}
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($artikelList->sortByDesc('maksimal_produksi') as $artikel)
                                                            <tr>
                                                                <td>
                                                                    <span class="badge badge-light-primary fs-7 fw-bold">{{ $artikel->artikel_code }}</span>
                                                                </td>
                                                                {{-- <td>{{ $artikel->category ?: '-' }}</td> --}}
                                                                <td>
                                                                    <span class="fs-7 text-success">{{ $artikel->template_jenis ?: '-' }}</span>
                                                                </td>
                                                                <td>
                                                                    <span class="fs-7 text-success">{{ $artikel->template_warna ?: '-' }}</span>
                                                                </td>
                                                                {{-- <td>
                                                                    @if($artikel->benang_berat > 0)
                                                                        {{ number_format($artikel->benang_berat, 2) }} kg
                                                                    @else
                                                                        <span class="text-muted">-</span>
                                                                    @endif
                                                                </td> --}}
                                                                {{-- <td>
                                                                    @if($artikel->maksimal_produksi > 0)
                                                                        <span class="badge badge-light-success fs-6 fw-bold">{{ number_format($artikel->maksimal_produksi, 0) }} pcs</span>
                                                                    @else
                                                                        <span class="badge badge-light-danger fs-6 fw-bold">0 pcs</span>
                                                                    @endif
                                                                </td> --}}
                                                                {{-- <td>
                                                                    @if($artikel->benang_berat > 0 && $artikel->stok_akhir_kg > 0)
                                                                        @php
                                                                            $efisiensi = ($artikel->maksimal_produksi * $artikel->benang_berat) / $artikel->stok_akhir_kg * 100;
                                                                        @endphp
                                                                        <div class="progress h-6px w-100">
                                                                            <div class="progress-bar 
                                                                                @if($efisiensi >= 80) bg-success 
                                                                                @elseif($efisiensi >= 50) bg-warning 
                                                                                @else bg-danger 
                                                                                @endif" 
                                                                                role="progressbar" 
                                                                                style="width: {{ min($efisiensi, 100) }}%" 
                                                                                aria-valuenow="{{ $efisiensi }}" 
                                                                                aria-valuemin="0" 
                                                                                aria-valuemax="100">
                                                                            </div>
                                                                        </div>
                                                                        <span class="fs-7 text-muted">{{ number_format($efisiensi, 1) }}%</span>
                                                                    @else
                                                                        <span class="text-muted">-</span>
                                                                    @endif
                                                                </td> --}}
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <!--end::Brand section-->
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <!--end::Accordion item-->
                        @endforeach
                    </div>
                    <!--end::Accordion-->

                    <!--begin::Brand Summary-->
                    @if($suggestionsByBrand->count() > 0)
                    <div class="card mt-6">
                        <div class="card-header">
                            <h3 class="card-title">Ringkasan Per Brand</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                @foreach($suggestionsByBrand as $brand => $count)
                                <div class="col-md-3 col-6 mb-4">
                                    <div class="card card-flush bg-light-primary">
                                        <div class="card-body text-center">
                                            <span class="fs-2 fw-bold text-primary d-block">{{ $count }}</span>
                                            <span class="fs-6 fw-bold text-gray-600">{{ ucfirst($brand) }}</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif
                    <!--end::Brand Summary-->

                @else
                    <!--begin::Empty state-->
                    <div class="d-flex flex-column flex-center">
                        <img src="{{ asset('assets/media/illustrations/sigma-1/5.png') }}" class="mw-300px">
                        <div class="fs-1 fw-bolder text-dark mb-4">Tidak Ada Saran Artikel</div>
                        <div class="fs-6 text-muted">
                            @if(!$tanggalLaporan)
                                Belum ada laporan stock benang yang final
                            @else
                                Tidak ada artikel yang bisa diproduksi dengan stock benang yang tersedia saat ini
                            @endif
                        </div>
                        <a href="{{ route('stock-benang.index') }}" class="btn btn-primary mt-5">Lihat Stock Benang</a>
                    </div>
                    <!--end::Empty state-->
                @endif
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Container-->
</div>
<!--end::Post-->
</div>


@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Custom search for accordion
    $('#kt_filter_search').on('keyup', function() {
        var searchTerm = this.value.toLowerCase();
        
        $('.accordion-item').each(function() {
            var $item = $(this);
            var benangText = $item.find('.accordion-button').text().toLowerCase();
            var artikelTexts = '';
            
            $item.find('tbody tr').each(function() {
                artikelTexts += $(this).text().toLowerCase();
            });
            
            if (benangText.includes(searchTerm) || artikelTexts.includes(searchTerm)) {
                $item.show();
            } else {
                $item.hide();
            }
        });
    });

    // Add collapsible functionality for better UX
    $('.accordion-button').on('click', function() {
        var target = $(this).attr('data-bs-target');
        $(target).on('shown.bs.collapse', function() {
            // Optional: scroll to active accordion
            $('html, body').animate({
                scrollTop: $(this).offset().top - 100
            }, 300);
        });
    });
});
</script>
@endpush