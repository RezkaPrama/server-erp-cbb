@extends('layouts.app')
@section('title')Master Production Schedule @endsection
@section('subtitle')List Master Production Schedule (PARKER) @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Master Production Schedule @endsection

@section('content')
<div class="content d-flex flex-column flex-column-fluid" id="kt_content">

    <!--begin::Toolbar-->
    @include('partials.toolbar')
    <!--end::Toolbar-->

    <!--begin::Post-->
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <!--begin::Container-->
        <div id="kt_content_container" class="container-xxl">
            <div class="card shadow-lg">
                
                <div class="card-header border-0 pt-6">
                    <div class="card-title">
                        <div class="d-flex align-items-center position-relative my-1">
                            <span class="svg-icon svg-icon-1 position-absolute ms-4">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2" rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor"></rect>
                                    <path d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z" fill="currentColor"></path>
                                </svg>
                            </span>
                            <input type="text" data-kt-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="Cari" />
                        </div>
                        <div id="kt_datatable_example_1_export" class="d-none"></div>
                    </div>

                    <!--begin::Card toolbar-->
                    <div class="card-toolbar">
                        <!--begin::Toolbar-->
                        <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                            <!--begin::Add user-->
                            {{-- @can('perencanaan manufaktur.create') --}}
                            <a href="{{ route('master-production-schedule.create') }}" class="btn btn-primary">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="currentColor" />
                                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="currentColor" />
                                    </svg>
                                </span>Tambah MPS
                            </a>
                            {{-- @endcan --}}
                            <!--end::Add user-->
                        </div>
                        <!--end::Toolbar-->
                    </div>
                    <!--end::Card toolbar-->
                </div>
                
                <div class="card-body">
                    {{-- Filter Form --}}
                    <form method="GET" action="{{ route('master-production-schedule.index') }}" class="mb-3">
                        <div class="row">
                            <div class="col-md-3">
                                <input type="month" name="month" class="form-control" 
                                       value="{{ request('month') }}" placeholder="Filter Bulan">
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="Draft" {{ request('status') == 'Draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                                    <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-info">Filter</button>
                                <a href="{{ route('master-production-schedule.index') }}" class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    {{-- Alert Messages --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    {{-- Data Table --}}
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Periode</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Jumlah Item</th>
                                    <th>Dibuat Oleh</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mps as $index => $item)
                                    <tr>
                                        <td>{{ $mps->firstItem() + $index }}</td>
                                        <td>{{ $item->formatted_period }}</td>
                                        <td>{{ $item->period_date->format('d/m/Y') }}</td>
                                        <td>
                                            @if($item->status == 'Draft')
                                                <span class="badge badge-warning">{{ $item->status }}</span>
                                            @elseif($item->status == 'Active')
                                                <span class="badge badge-success">{{ $item->status }}</span>
                                            @else
                                                <span class="badge badge-secondary">{{ $item->status }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $item->items->count() }} item</td>
                                        <td>{{ $item->created_by }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('master-production-schedule.show', $item->id) }}" 
                                                   class="btn btn-sm btn-info" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                @if($item->status == 'Draft')
                                                    <a href="{{ route('master-production-schedule.edit', $item->id) }}" 
                                                       class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif

                                                <!-- Dropdown Export -->
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-success btn-sm dropdown-toggle" 
                                                            data-bs-toggle="dropdown" aria-expanded="false" title="Export">
                                                        <i class="fas fa-download"></i>
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><h6 class="dropdown-header">Export Options</h6></li>
                                                        <li>
                                                            <a class="dropdown-item export-link" 
                                                               href="{{ route('mps.export-excel', $item->id) }}"
                                                               data-mps-id="{{ $item->id }}">
                                                                <i class="fas fa-file-excel text-success me-2"></i> Export Semua Kategori
                                                            </a>
                                                        </li>
                                                        
                                                        @php
                                                            $categories = $item->items()->select('category')->distinct()->pluck('category')->filter();
                                                        @endphp
                                                        
                                                        @if($categories->isNotEmpty())
                                                            <li><hr class="dropdown-divider"></li>
                                                            <li><h6 class="dropdown-header">Kategori</h6></li>
                                                            @foreach($categories as $category)
                                                                <li>
                                                                    <a class="dropdown-item export-link" 
                                                                       href="{{ route('mps.export-excel', $item->id) }}?category={{ urlencode($category) }}"
                                                                       data-mps-id="{{ $item->id }}"
                                                                       data-category="{{ $category }}">
                                                                        <i class="fas fa-file-excel text-success me-2"></i> {{ $category }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        @endif
                                                    </ul>
                                                </div>
                                                
                                                {{-- Status Change Dropdown --}}
                                                {{-- <div class="btn-group" role="group">
                                                    <button id="statusDropdown{{ $item->id }}" type="button" 
                                                            class="btn btn-sm btn-secondary dropdown-toggle" 
                                                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        Status
                                                    </button>
                                                    <ul class="dropdown-menu" aria-labelledby="statusDropdown{{ $item->id }}">
                                                        @if($item->status != 'Active')
                                                            <li>
                                                                <a class="dropdown-item" href="#" 
                                                                   onclick="changeStatus({{ $item->id }}, 'Active')">
                                                                    Aktifkan
                                                                </a>
                                                            </li>
                                                        @endif
                                                        @if($item->status != 'Draft')
                                                            <li>
                                                                <a class="dropdown-item" href="#" 
                                                                   onclick="changeStatus({{ $item->id }}, 'Draft')">
                                                                    Draft
                                                                </a>
                                                            </li>
                                                        @endif
                                                        @if($item->status != 'Closed')
                                                            <li>
                                                                <a class="dropdown-item" href="#" 
                                                                   onclick="changeStatus({{ $item->id }}, 'Closed')">
                                                                    Tutup
                                                                </a>
                                                            </li>
                                                        @endif
                                                    </ul>
                                                </div> --}}
                                                
                                                {{-- @if($item->status == 'Draft')
                                                    <form action="{{ route('master-production-schedule.destroy', $item->id) }}" 
                                                          method="POST" style="display: inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                                title="Hapus" 
                                                                onclick="return confirm('Apakah Anda yakin ingin menghapus MPS ini?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif --}}
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Tidak ada data Master Production Schedule</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="d-flex justify-content-center">
                        {{ $mps->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Status Change Form --}}
<form id="statusForm" method="POST" style="display: none;">
    @csrf
    @method('PUT')
</form>

<!-- Modal Export Progress -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exportModalLabel">Exporting Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-3">Silakan tunggu sementara kami menyiapkan file Excel Anda...</p>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="d-none position-fixed top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.5); z-index: 9999;">
    <div class="d-flex justify-content-center align-items-center h-100">
        <div class="text-center">
            <div class="spinner-border text-light" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-light mt-3">Mengekspor data...</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function changeStatus(id, status) {
    if (confirm('Apakah Anda yakin ingin mengubah status MPS ini?')) {
        const form = document.getElementById('statusForm');
        form.action = `/mps/${id}/status/${status}`;
        form.submit();
    }
}

// Export functionality
document.addEventListener('DOMContentLoaded', function() {
    const exportLinks = document.querySelectorAll('.export-link');
    const loadingOverlay = document.getElementById('loadingOverlay');
    
    exportLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const url = this.getAttribute('href');
            const mpsId = this.getAttribute('data-mps-id');
            const category = this.getAttribute('data-category');
            
            // Show loading
            loadingOverlay.classList.remove('d-none');
            
            // Create a temporary link to trigger download
            const tempLink = document.createElement('a');
            tempLink.href = url;
            tempLink.style.display = 'none';
            document.body.appendChild(tempLink);
            
            // Trigger download
            tempLink.click();
            
            // Clean up
            document.body.removeChild(tempLink);
            
            // Hide loading after a delay (adjust as needed)
            setTimeout(() => {
                loadingOverlay.classList.add('d-none');
                
                // Show success message
                showToast('Export berhasil! File akan diunduh segera.', 'success');
            }, 2000);
        });
    });
});

// Toast notification function
function showToast(message, type = 'info') {
    const toastContainer = document.getElementById('toast-container') || createToastContainer();
    const toastId = 'toast-' + Date.now();
    
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement);
    toast.show();
    
    // Remove toast element after it's hidden
    toastElement.addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '11000';
    document.body.appendChild(container);
    return container;
}

// Alternative approach using fetch for better control
function exportMPS(mpsId, category = null) {
    const loadingOverlay = document.getElementById('loadingOverlay');
    loadingOverlay.classList.remove('d-none');
    
    let url = `/mps/${mpsId}/export-excel`;
    if (category) {
        url += `?category=${encodeURIComponent(category)}`;
    }
    
    fetch(url, {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Export failed');
        }
        return response.blob();
    })
    .then(blob => {
        // Create download link
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = url;
        
        // Generate filename
        const now = new Date();
        const timestamp = now.toISOString().slice(0,10);
        const categorySuffix = category ? `_${category.replace(/[^a-zA-Z0-9]/g, '_')}` : '';
        a.download = `MPS_${mpsId}${categorySuffix}_${timestamp}.xlsx`;
        
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
        
        showToast('Export berhasil! File telah diunduh.', 'success');
    })
    .catch(error => {
        console.error('Export error:', error);
        showToast('Terjadi kesalahan saat mengekspor data.', 'error');
    })
    .finally(() => {
        loadingOverlay.classList.add('d-none');
    });
}
</script>
@endsection