@extends('layouts.app')
@section('title')Perencanaan Produksi @endsection
@section('subtitle')List Perencanaan Produksi @endsection
@section('menuUtama')Manufaktur @endsection
@section('menuItem')Perencanaan Produksi @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
@endsection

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
                            @can('perencanaan manufaktur.create')
                            <a href="{{ route('planmanufaktureB.create') }}" class="btn btn-primary">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <rect opacity="0.5" x="11.364" y="20.364" width="16" height="2" rx="1" transform="rotate(-90 11.364 20.364)" fill="currentColor" />
                                        <rect x="4.36396" y="11.364" width="16" height="2" rx="1" fill="currentColor" />
                                    </svg>
                                </span>Pengajuan SPK
                            </a>
                            @endcan
                            <!--end::Add user-->
                        </div>
                        <!--end::Toolbar-->
                        
                        <!--begin::Group actions untuk bulk operations-->
                        <div class="d-flex justify-content-end align-items-center d-none" data-kt-user-table-toolbar="selected">
                            <div class="fw-bolder me-5">
                                <span class="me-2" data-kt-user-table-select="selected_count"></span>Selected
                            </div>
                            <button type="button" class="btn btn-success me-3" data-kt-user-table-select="bulk_approve">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M9 12L11 14L15 10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M21 12C21 16.9706 16.9706 21 12 21C7.02944 21 3 16.9706 3 12C3 7.02944 7.02944 3 12 3C16.9706 3 21 7.02944 21 12Z" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                </span>
                                Approve yang Dipilih
                            </button>
                            <button type="button" class="btn btn-danger me-3" data-kt-user-table-select="bulk_reject">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M15 9L9 15M9 9L15 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"/>
                                    </svg>
                                </span>
                                Reject yang Dipilih
                            </button>
                            <button type="button" class="btn btn-info me-3" data-kt-user-table-select="bulk_print">
                                <span class="svg-icon svg-icon-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M6 9V2H18V9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M6 18H4C2.9 18 2 17.1 2 16V11C2 9.9 2.9 9 4 9H20C21.1 9 22 9.9 22 11V16C22 17.1 21.1 18 20 18H18" stroke="currentColor" stroke-width="2"/>
                                        <path d="M6 14H18V22H6V14Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                Print yang Dipilih
                            </button>
                            <button type="button" class="btn btn-light-primary" data-kt-user-table-select="cancel_selection">Cancel</button>
                        </div>
                        <!--end::Group actions-->
                    </div>
                    <!--end::Card toolbar-->
                </div>
                <!--end::Card header-->

                <div class="card-body py-4">
                    <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="plan-table">
                        <thead>
                            <tr class="text-start text-muted fw-bolder fs-7 gs-0">
                                <th class="text-center w-15px">
                                    <div class="form-check form-check-sm form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" data-kt-check="true" data-kt-check-target="#plan-table .form-check-input" value="1" />
                                    </div>
                                </th>
                                <th class="text-center">#</th>
                                <th class="text-center">Action</th>
                                <th class="text-center">Tgl SPK</th>
                                <th class="text-center">Kode</th>
                                <th class="text-center">Tipe SPK</th>
                                <th class="text-center">Total Qty</th>
                                <th class="text-center">Total Harga (Hpp)</th>
                                <th class="text-center">Tanggal yang direncanakan</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Note</th>
                            </tr>
                        </thead>
                    </table>
                </div>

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
document.addEventListener('DOMContentLoaded', function() {
    "use strict";

    var KTDatatablesButtons = function() {
        // Shared variables
        var table;
        var datatable;
        var toolbarBase;
        var toolbarSelected;
        var selectedCount;

        const initDatatable = function() {
            datatable = $('#plan-table').DataTable({
                processing: true,
                serverSide: true,
                scrollX: true,
                ajax: {
                    url: "{{ route('planmanufaktureB.index') }}",
                    error: function(xhr, error, code) {
                        console.error('DataTable Error:', error);
                        Swal.fire({
                            text: "Gagal memuat data. Silakan refresh halaman.",
                            icon: "error",
                            buttonsStyling: false,
                            confirmButtonText: "Ok",
                            customClass: {
                                confirmButton: "btn fw-bold btn-primary"
                            }
                        });
                    }
                },
                columns: [
                    {
                        data: 'checkbox',
                        name: 'checkbox',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        width: '40px',
                        render: function(data, type, row) {
                            return `<div class="form-check form-check-sm form-check-custom form-check-solid">
                                        <input class="form-check-input row-checkbox" type="checkbox" 
                                            value="${row.id}" 
                                            data-status="${row.status_raw || ''}" 
                                            data-code="${row.code || ''}" />
                                    </div>`;
                        }
                    },
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        width: '60px'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center',
                        width: '100px'
                    },
                    {
                        data: 'date',
                        name: 'date',
                        className: 'text-center'
                    },
                    {
                        data: 'code',
                        name: 'code',
                        className: 'text-center'
                    },
                    {
                        data: 'type',
                        name: 'type',
                        className: 'text-center',
                        render: function(data, type, row) {
                            return data || '-';
                        }
                    },
                    {
                        data: 'total_qty',
                        name: 'total_qty',
                        className: 'text-center',
                        render: function(data) {
                            return data;
                        }
                    },
                    {
                        data: 'total_hpp',
                        name: 'total_hpp',
                        className: 'text-center'
                    },
                    {
                        data: 'planned_date',
                        name: 'planned_date',
                        className: 'text-center'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        className: 'text-center',
                        render: function(data, type, row) {
                            return data || '-';
                        }
                    },
                    {
                        data: 'note',
                        name: 'note',
                        className: 'text-center',
                        render: function(data, type, row) {
                            return data ? `<span title="${data}">${data.length > 50 ? data.substring(0, 50) + '...' : data}</span>` : '-';
                        }
                    }
                ],
                "info": false,
                'order': [[3, 'desc']], // Order by date descending
                'pageLength': 10,
                'language': {
                    'processing': 'Memuat data...',
                    'lengthMenu': 'Tampilkan _MENU_ data per halaman',
                    'zeroRecords': 'Data tidak ditemukan',
                    'info': 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    'infoEmpty': 'Menampilkan 0 sampai 0 dari 0 data',
                    'infoFiltered': '(disaring dari _MAX_ total data)',
                    'search': 'Cari:',
                    'paginate': {
                        'first': 'Pertama',
                        'last': 'Terakhir',
                        'next': 'Selanjutnya',
                        'previous': 'Sebelumnya'
                    }
                }
            });

            // Event handlers
            datatable.on('draw', function() {
                initToggleToolbar();
                toggleToolbars();
                handleDeleteRows();
                if (typeof KTMenu !== 'undefined') {
                    KTMenu.createInstances();
                }
            });

            datatable.on('error.dt', function(e, settings, techNote, message) {
                console.error('DataTables error:', message);
            });

            // Store reference to table DOM element
            table = document.querySelector('#plan-table');
        }

        // Init toggle toolbar
        const initToggleToolbar = function() {
            // Define variables
            toolbarBase = document.querySelector('[data-kt-user-table-toolbar="base"]');
            toolbarSelected = document.querySelector('[data-kt-user-table-toolbar="selected"]');
            selectedCount = document.querySelector('[data-kt-user-table-select="selected_count"]');

            if (!toolbarBase || !toolbarSelected || !selectedCount) {
                console.warn('Toolbar elements not found');
                return;
            }

            // Select all checkboxes
            const allCheckboxes = table.querySelectorAll('tbody [type="checkbox"]');

            // Select elements
            const deleteSelected = document.querySelector('[data-kt-user-table-select="bulk_reject"]');
            const approveSelected = document.querySelector('[data-kt-user-table-select="bulk_approve"]');
            const printSelected = document.querySelector('[data-kt-user-table-select="bulk_print"]');
            const cancelSelection = document.querySelector('[data-kt-user-table-select="cancel_selection"]');

            // Toggle delete selected toolbar
            allCheckboxes.forEach(c => {
                // Remove existing event listeners to prevent duplicates
                c.removeEventListener('click', handleCheckboxClick);
                c.addEventListener('click', handleCheckboxClick);
            });

            // Bulk approve action
            if (approveSelected) {
                approveSelected.removeEventListener('click', handleBulkApprove);
                approveSelected.addEventListener('click', handleBulkApprove);
            }

            // Bulk reject action
            if (deleteSelected) {
                deleteSelected.removeEventListener('click', handleBulkReject);
                deleteSelected.addEventListener('click', handleBulkReject);
            }

            // Bulk print action
            if (printSelected) {
                printSelected.removeEventListener('click', handleBulkPrint);
                printSelected.addEventListener('click', handleBulkPrint);
            }

            // Cancel selection
            if (cancelSelection) {
                cancelSelection.removeEventListener('click', handleCancelSelection);
                cancelSelection.addEventListener('click', handleCancelSelection);
            }
        }

        // Event handlers as separate functions to prevent memory leaks
        const handleCheckboxClick = function() {
            setTimeout(function() {
                toggleToolbars();
            }, 50);
        }

        const handleBulkApprove = function() {
            const selectedIds = getSelectedIds();
            const selectedItems = getSelectedIdsWithStatus();
            
            // Check if any items can be approved
            const approvableItems = selectedItems.filter(item => 
                item.status === 'processing' || item.status === 'draft'
            );
            
            if (selectedIds.length === 0) {
                showAlert('warning', 'Pilih minimal satu item untuk disetujui!');
                return;
            }
            
            if (approvableItems.length === 0) {
                showAlert('warning', 'Tidak ada item yang dapat disetujui dari pilihan Anda!');
                return;
            }
            
            if (approvableItems.length < selectedItems.length) {
                Swal.fire({
                    text: `Hanya ${approvableItems.length} dari ${selectedItems.length} item yang dapat disetujui. Lanjutkan?`,
                    icon: "warning",
                    showCancelButton: true,
                    buttonsStyling: false,
                    confirmButtonText: "Ya, Lanjutkan!",
                    cancelButtonText: "Batal",
                    customClass: {
                        confirmButton: "btn fw-bold btn-success",
                        cancelButton: "btn fw-bold btn-active-light-primary"
                    }
                }).then(function(result) {
                    if (result.value) {
                        bulkApprove(approvableItems.map(item => item.id));
                    }
                });
            } else {
                bulkApprove(selectedIds);
            }
        }

        const handleBulkReject = function() {
            const selectedIds = getSelectedIds();
            if (selectedIds.length > 0) {
                bulkReject(selectedIds);
            } else {
                showAlert('warning', 'Pilih minimal satu item untuk ditolak!');
            }
        }

        const handleBulkPrint = function() {
            const selectedItems = getSelectedIdsWithStatus();
            const completedItems = selectedItems.filter(item => item.status === 'completed');
            
            if (selectedItems.length === 0) {
                showAlert('warning', 'Pilih minimal satu item untuk dicetak!');
                return;
            }
            
            if (completedItems.length === 0) {
                showAlert('warning', "Tidak ada item dengan status 'Completed' yang dipilih untuk dicetak!");
                return;
            }
            
            // Tampilkan konfirmasi dengan info tentang jenis print
            let confirmMessage;
            if (completedItems.length === 1) {
                confirmMessage = `Akan mencetak 1 SPK dalam PDF terpisah. Lanjutkan?`;
            } else {
                confirmMessage = `Akan mencetak ${completedItems.length} SPK dalam 1 PDF dengan ${completedItems.length} halaman. Lanjutkan?`;
            }
            
            if (completedItems.length < selectedItems.length) {
                const skippedCount = selectedItems.length - completedItems.length;
                confirmMessage += `\n\nPerhatian: ${skippedCount} item dengan status selain 'Completed' akan dilewati.`;
            }
            
            Swal.fire({
                title: 'Konfirmasi Cetak',
                text: confirmMessage,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Cetak',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    const ids = completedItems.map(item => item.id);
                    bulkPrint(ids);
                }
            });
        };

        const handleCancelSelection = function() {
            resetSelection();
        }

        // Toggle toolbars
        const toggleToolbars = function() {
            if (!toolbarBase || !toolbarSelected || !selectedCount) {
                return;
            }

            // Select refreshed checkbox DOM elements 
            const allCheckboxes = document.querySelectorAll('#plan-table tbody .row-checkbox');
            let checkedState = false;
            let count = 0;

            // Count checked boxes
            allCheckboxes.forEach(c => {
                if (c.checked) {
                    checkedState = true;
                    count++;
                }
            });

            // Toggle toolbars
            if (checkedState) {
                selectedCount.innerHTML = count;
                toolbarBase.classList.add('d-none');
                toolbarSelected.classList.remove('d-none');
            } else {
                toolbarBase.classList.remove('d-none');
                toolbarSelected.classList.add('d-none');
            }
        }

        // Get selected IDs
        const getSelectedIds = function() {
            const checkboxes = document.querySelectorAll('#plan-table tbody .row-checkbox:checked');
            const ids = [];
            checkboxes.forEach(checkbox => {
                ids.push(checkbox.value);
            });
            return ids;
        }

        // Get selected IDs with status
        const getSelectedIdsWithStatus = function() {
            const checkboxes = document.querySelectorAll('#plan-table tbody .row-checkbox:checked');
            const items = [];
            checkboxes.forEach(checkbox => {
                items.push({
                    id: checkbox.value,
                    status: checkbox.getAttribute('data-status'),
                    code: checkbox.getAttribute('data-code')
                });
            });
            return items;
        }

        // Helper function to show alerts
        const showAlert = function(type, message) {
            const iconType = type === 'warning' ? 'warning' : type === 'error' ? 'error' : 'info';
            Swal.fire({
                text: message,
                icon: iconType,
                buttonsStyling: false,
                confirmButtonText: "Ok, mengerti!",
                customClass: {
                    confirmButton: "btn fw-bold btn-primary"
                }
            });
        }

        // Bulk print function with enhanced error handling
        const bulkPrint = function(ids) {
            if (ids.length === 0) {
                return;
            }

            // Show loading
            Swal.fire({
                text: `Memproses ${ids.length} SPK untuk dicetak...`,
                icon: "info",
                showConfirmButton: false,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Tentukan endpoint berdasarkan jumlah item
            let endpoint;
            let successMessage;
            let requestData;

            if (ids.length === 1) {
                // Single item - gunakan print individual dengan parameter ID
                const singleId = ids[0];
                endpoint = `{{ route('admin.planmanufaktureB.print', ['id' => '__ID__']) }}`.replace('__ID__', singleId);
                successMessage = "SPK berhasil disiapkan untuk dicetak!";
                
                // Untuk single print, kita akan menggunakan GET request langsung
                Swal.close();
                const printWindow = window.open(endpoint, '_blank');
                if (printWindow) {
                    showAlert('success', successMessage);
                    resetSelection();
                } else {
                    showAlert('warning', "PDF berhasil disiapkan, tetapi popup blocker menghalangi pembukaan jendela baru. Silakan buka link berikut: " + endpoint);
                    resetSelection();
                }
                return; // Exit early untuk single print
            } else {
                // Multiple items - gunakan bulk print
                endpoint = "{{ route('admin.planmanufaktureB.bulk-print-combine') }}";
                successMessage = `${ids.length} SPK berhasil digabungkan dalam satu PDF multi-halaman!`;
                requestData = {
                    ids: ids
                };
            }

            // Send AJAX request (hanya untuk multiple items)
            fetch(endpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify(requestData)
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                Swal.close();
            
                if (data.success) {
                    if (data.stream_url) {
                        // Gunakan stream_url untuk membuka PDF di tab baru
                        const printWindow = window.open(data.stream_url, '_blank');
                        if (printWindow) {
                            showAlert('success', data.message || successMessage);
                            resetSelection();
                            
                            // Optional: Tampilkan opsi download juga
                            if (data.download_url) {
                                console.log('Download URL tersedia:', data.download_url);
                                // Bisa ditambahkan tombol download jika diperlukan
                                showDownloadOption(data.download_url);
                            }
                        } else {
                            showAlert('warning', "PDF berhasil disiapkan, tetapi popup blocker menghalangi pembukaan jendela baru.");
                            
                            // Tampilkan opsi alternatif
                            showPdfOptions(data.stream_url, data.download_url);
                            resetSelection();
                        }
                    } else if (data.pdf_url) {
                        // Fallback untuk pdf_url lama (jika masih digunakan)
                        const printWindow = window.open(data.pdf_url, '_blank');
                        if (printWindow) {
                            showAlert('success', data.message || successMessage);
                            resetSelection();
                        } else {
                            showAlert('warning', "PDF berhasil disiapkan, tetapi popup blocker menghalangi pembukaan jendela baru. Silakan buka link berikut: " + data.pdf_url);
                            resetSelection();
                        }
                    } else if (data.pdf_urls && data.pdf_urls.length > 0) {
                        // Fallback untuk multiple PDF URLs (jika masih menggunakan cara lama)
                        handleMultiplePdfPrint(data.pdf_urls);
                    } else {
                        showAlert('success', data.message || successMessage);
                        resetSelection();
                    }
                } else {
                    showAlert('error', data.message || "Gagal memproses SPK untuk dicetak!");
                }
            })
            .catch(error => {
                console.error('Print Error:', error);
                Swal.close();
                showAlert('error', `Terjadi kesalahan saat memproses permintaan cetak: ${error.message}`);
            });
        };

        // Helper function untuk menampilkan opsi download (opsional)
        const showDownloadOption = function(downloadUrl) {
            // Bisa menampilkan notifikasi kecil dengan opsi download
            // Atau menyimpan URL untuk digunakan nanti
            const downloadBtn = document.querySelector('#download-pdf-btn');
            if (downloadBtn) {
                downloadBtn.style.display = 'inline-block';
                downloadBtn.onclick = () => window.open(downloadUrl, '_blank');
            }
        };

        // Helper function untuk menampilkan opsi PDF ketika popup diblokir
        const showPdfOptions = function(streamUrl, downloadUrl) {
            Swal.fire({
                title: 'PDF Berhasil Dibuat',
                html: `
                    <p>Popup blocker menghalangi pembukaan otomatis. Pilih opsi berikut:</p>
                    <div style="margin-top: 15px;">
                        <button id="swal-stream-btn" class="swal2-confirm swal2-styled" style="margin-right: 10px;">
                            Buka PDF
                        </button>
                        ${downloadUrl ? `
                        <button id="swal-download-btn" class="swal2-confirm swal2-styled">
                            Download PDF
                        </button>
                        ` : ''}
                    </div>
                `,
                icon: 'success',
                showConfirmButton: false,
                allowOutsideClick: true,
                didOpen: () => {
                    // Event listener untuk tombol stream
                    document.getElementById('swal-stream-btn').addEventListener('click', () => {
                        window.open(streamUrl, '_blank');
                        Swal.close();
                    });
                    
                    // Event listener untuk tombol download (jika ada)
                    if (downloadUrl) {
                        const downloadBtn = document.getElementById('swal-download-btn');
                        if (downloadBtn) {
                            downloadBtn.addEventListener('click', () => {
                                window.open(downloadUrl, '_blank');
                                Swal.close();
                            });
                        }
                    }
                }
            });
        };

        // Handle multiple PDF printing
        const handleMultiplePdfPrint = function(pdfUrls) {
            let printCount = 0;
            const totalPdfs = pdfUrls.length;
            
            pdfUrls.forEach((url, index) => {
                setTimeout(() => {
                    const printWindow = window.open(url, '_blank');
                    if (printWindow) {
                        printCount++;
                        if (printCount === totalPdfs) {
                            showAlert('success', `${totalPdfs} PDF berhasil dibuka untuk dicetak!`);
                            resetSelection();
                        }
                    } else {
                        showAlert('warning', `PDF ${index + 1} tidak dapat dibuka karena popup blocker. URL: ${url}`);
                    }
                }, index * 500); // Delay 500ms antar window untuk menghindari popup blocker
            });
        };

        // Helper function to reset selection
        const resetSelection = function() {
            // Reset checkbox "select all"
            const selectAllCheckbox = document.getElementById('selectAll');
            if (selectAllCheckbox) {
                selectAllCheckbox.checked = false;
            }
            
            // Reset semua individual checkboxes
            const checkboxes = document.querySelectorAll('input[type="checkbox"][name="selected_items[]"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            
            // Update bulk action buttons
            updateBulkActionButtons();
            
            // Update selection counter jika ada
            updateSelectionCounter();
        };

        const updateBulkActionButtons = function() {
            const selectedItems = getSelectedIdsWithStatus();
            const bulkActionButtons = document.querySelectorAll('.bulk-action-btn');
            
            bulkActionButtons.forEach(button => {
                if (selectedItems.length > 0) {
                    button.disabled = false;
                    button.classList.remove('disabled');
                } else {
                    button.disabled = true;
                    button.classList.add('disabled');
                }
            });
        };

        const updateSelectionCounter = function() {
            const selectedItems = getSelectedIdsWithStatus();
            const counterElement = document.getElementById('selectionCounter');
            
            if (counterElement) {
                if (selectedItems.length > 0) {
                    counterElement.textContent = `${selectedItems.length} item terpilih`;
                    counterElement.style.display = 'inline';
                } else {
                    counterElement.style.display = 'none';
                }
            }
        };

        // Enhanced bulk approve function
        const bulkApprove = function(ids) {
            Swal.fire({
                text: `Apakah Anda yakin akan menyetujui ${ids.length} item yang dipilih?`,
                icon: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonText: "Ya, Setujui!",
                cancelButtonText: "Batal",
                customClass: {
                    confirmButton: "btn fw-bold btn-success",
                    cancelButton: "btn fw-bold btn-active-light-primary"
                }
            }).then(function(result) {
                if (result.value) {
                    performBulkAction("{{ route('planmanufaktureB.bulk-approve') }}", ids, 'approve');
                }
            });
        }

        // Enhanced bulk reject function
        const bulkReject = function(ids) {
            Swal.fire({
                text: `Apakah Anda yakin akan menolak ${ids.length} item yang dipilih?`,
                icon: "warning",
                showCancelButton: true,
                buttonsStyling: false,
                confirmButtonText: "Ya, Tolak!",
                cancelButtonText: "Batal",
                customClass: {
                    confirmButton: "btn fw-bold btn-danger",
                    cancelButton: "btn fw-bold btn-active-light-primary"
                }
            }).then(function(result) {
                if (result.value) {
                    performBulkAction("{{ route('planmanufaktureB.bulk-reject') }}", ids, 'reject');
                }
            });
        }

        // Generic bulk action function
        const performBulkAction = function(url, ids, action) {
            // Show loading
            Swal.fire({
                text: `Memproses ${ids.length} item...`,
                icon: "info",
                showConfirmButton: false,
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    ids: ids
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                Swal.close();
                if (data.success) {
                    showAlert('success', data.message || `Items berhasil ${action === 'approve' ? 'disetujui' : 'ditolak'}!`);
                    datatable.ajax.reload();
                    resetSelection();
                } else {
                    showAlert('error', data.message || `Gagal ${action === 'approve' ? 'menyetujui' : 'menolak'} items!`);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.close();
                showAlert('error', "Terjadi kesalahan saat memproses permintaan!");
            });
        }

        // Hook export buttons
        const exportButtons = () => {
            const documentTitle = 'Plan Manufacture Report';
            var buttons = new $.fn.dataTable.Buttons(table, {
                buttons: [
                    {
                        extend: 'copyHtml5',
                        title: documentTitle,
                        exportOptions: {
                            columns: [1, 3, 4, 5, 6, 7, 8, 9, 10] // Exclude checkbox and action columns
                        }
                    },
                    {
                        extend: 'excelHtml5',
                        title: documentTitle,
                        exportOptions: {
                            columns: [1, 3, 4, 5, 6, 7, 8, 9, 10]
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        title: documentTitle,
                        exportOptions: {
                            columns: [1, 3, 4, 5, 6, 7, 8, 9, 10]
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        title: documentTitle,
                        exportOptions: {
                            columns: [1, 3, 4, 5, 6, 7, 8, 9, 10]
                        }
                    }
                ]
            }).container().appendTo($('#plan-table_export'));

            const exportButtons = document.querySelectorAll('#plan-table_export_menu [data-kt-export]');
            exportButtons.forEach(exportButton => {
                exportButton.addEventListener('click', e => {
                    e.preventDefault();
                    const exportValue = e.target.getAttribute('data-kt-export');
                    const target = document.querySelector('.dt-buttons .buttons-' + exportValue);
                    if (target) {
                        target.click();
                    }
                });
            });
        }

        // Enhanced search function
        const handleSearchDatatable = () => {
            const filterSearch = document.querySelector('[data-kt-filter="search"]');
            if (filterSearch) {
                let searchTimeout;
                filterSearch.addEventListener('keyup', function(e) {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        datatable.search(e.target.value).draw();
                    }, 500); // Debounce search
                });
            }
        }

        // Enhanced delete single row function
        const handleDeleteRows = () => {
            const deleteButtons = document.querySelectorAll('[data-kt-users-table-filter="delete_row"]');

            deleteButtons.forEach(d => {
                d.addEventListener('click', function(e) {
                    e.preventDefault();
                    const parent = e.target.closest('tr');
                    const itemCode = parent.querySelector('[data-code]')?.getAttribute('data-code') || 'Item';

                    Swal.fire({
                        text: `Apakah Anda yakin akan menghapus ${itemCode}?`,
                        icon: "warning",
                        showCancelButton: true,
                        buttonsStyling: false,
                        confirmButtonText: "Ya, Hapus!",
                        cancelButtonText: "Batal",
                        customClass: {
                            confirmButton: "btn fw-bold btn-danger",
                            cancelButton: "btn fw-bold btn-active-light-primary"
                        }
                    }).then(function(result) {
                        if (result.value) {
                            // Add your delete logic here
                            showAlert('success', `${itemCode} berhasil dihapus!`);
                            datatable.ajax.reload();
                        }
                    });
                });
            });
        }

        // Enhanced master checkbox handling
        const handleMasterCheckbox = () => {
            const masterCheckbox = document.querySelector('[data-kt-check="true"]');
            
            if (masterCheckbox) {
                masterCheckbox.addEventListener('change', function() {
                    const checkboxes = document.querySelectorAll('#plan-table tbody .row-checkbox');
                    checkboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    toggleToolbars();
                });
            }
        }

        // Public methods
        return {
            init: function() {
                initDatatable();
                handleSearchDatatable();
                exportButtons();
                handleMasterCheckbox();
            },
            reload: function() {
                if (datatable) {
                    datatable.ajax.reload();
                }
            },
            resetSelection: resetSelection
        }
    }();

    // Initialize with proper error handling
    const initializeDataTable = function() {
        try {
            if (typeof KTUtil !== 'undefined') {
                KTUtil.onDOMContentLoaded(function() {
                    KTDatatablesButtons.init();
                });
            } else if (typeof $ !== 'undefined') {
                $(document).ready(function() {
                    KTDatatablesButtons.init();
                });
            } else {
                // Fallback for vanilla JS
                KTDatatablesButtons.init();
            }
        } catch (error) {
            console.error('Error initializing DataTable:', error);
        }
    };

    // Initialize
    initializeDataTable();

    // Make it globally accessible if needed
    window.KTDatatablesButtons = KTDatatablesButtons;
});
</script>

<script src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.7.1/js/buttons.print.min.js"></script>
@endpush