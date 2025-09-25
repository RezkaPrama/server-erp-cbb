@extends('layouts.app')
@section('title')Pengajuan Pembelian Bahan Baku @endsection
@section('subtitle')Verifikasi Penerimaan Barang @endsection
@section('menuUtama')Manufacture @endsection
@section('menuItem')Pembelian @endsection

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap4.min.css">
@endsection

@section('content')

<div class="content d-flex flex-column flex-column-fluid">
    <div class="post d-flex flex-column-fluid">
        <div class="container-xxl">
            @include('partials.toolbar')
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

                    <div class="separator separator-dotted separator-content border-dark my-15">
                        <span class="h5">Detail Bahan Baku</span>
                    </div>

                    <form action="{{ route('purchases.verify-received', $purchase) }}" method="POST">
                        @csrf

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr class="bg-dark text-white">
                                        <th class="text-center">Produk</th>
                                        <th class="text-center">Tipe</th>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Cones</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchase->purchaseDetails as $detail)
                                    <tr>
                                        <td class="text-center">{{ $detail->product_name }}</td>
                                        <td class="text-center">{{ $detail->product_code }}</td>
                                        <td class="text-center">
                                            <div class="input-group" style="max-width: 150px; margin: 0 auto;">
                                                <input type="text" name="quantities[{{ $detail->id }}]" class="form-control quantity-input" value="{{ number_format($detail->quantity, 2, '.', '') }}" data-price="{{ $detail->price }}" data-original="{{ $detail->quantity }}" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">{{ $detail->product->id_uom }}</span>
                                                </div>
                                            </div>

                                            @if($detail->quantity > 0)
                                            <small class="text-muted">info: penginputan koma menggunakan titik cth:5.5</small></br>
                                            <small class="text-muted">Pesanan: {{ $detail->quantity }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <!-- Add Cones input for Benang type -->
                                            @if($detail->product_code == 'Benang')
                                            <div class="mt-2">
                                                <div class="input-group" style="max-width: 150px; margin: 0 auto;">
                                                    <input type="number" name="cones_quantities[{{ $detail->id }}]" class="form-control cones-input" value="{{ old('cones_quantities.'.$detail->id, 0) }}" min="0">
                                                    <div class="input-group-append">
                                                        <span class="input-group-text">Cones</span>
                                                    </div>
                                                </div>
                                                <small class="text-muted">Jumlah dalam Cones</small>
                                            </div>
                                            @endif
                                        </td>
                                        <td class="text-center">{{ number_format($detail->price) }}</td>
                                        <td class="text-center subtotal">{{ number_format($detail->sub_total) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="text-right"><strong>Total:</strong></td>
                                        <td class="text-center" id="grand-total">{{ number_format($purchase->total_amount) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="text-right"><strong>Selisih dari Pesanan:</strong></td>
                                        <td class="text-center" id="total-difference">0</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div class="separator separator-dashed border-dark my-10"></div>

                        <div class="form-group mb-4">
                            <label>Tanggal Penerimaan</label>
                            <input type="date" name="date_received" class="form-control" required>
                        </div>

                        <div class="form-group mb-4">
                            <label>Catatan</label>
                            <textarea name="note" class="form-control" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Verifikasi Penerimaan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const quantityInputs = document.querySelectorAll('.quantity-input');
        const conesInputs = document.querySelectorAll('.cones-input');
        const form = document.querySelector('form');

        // Function to calculate totals and differences
        function updateCalculations() {
            let totalAmount = 0;
            let totalDifference = 0;

            quantityInputs.forEach(input => {
                const row = input.closest('tr');
                const price = parseFloat(input.dataset.price);
                const currentQty = parseFloat(input.value) || 0; // Bisa menerima desimal
                const originalQty = parseFloat(input.dataset.original);
                const subtotal = price * currentQty;

                // Update the subtotal cell
                row.querySelector('.subtotal').textContent = formatMoney(subtotal);

                // Calculate running totals
                totalAmount += subtotal;
                totalDifference += (currentQty - originalQty) * price;
            });

            // Update the display totals
            document.getElementById('grand-total').textContent = formatMoney(totalAmount);
            document.getElementById('total-difference').textContent = formatMoney(totalDifference);

            // Color code the difference based on whether it's positive, negative, or zero
            const differenceElement = document.getElementById('total-difference');
            if (totalDifference < 0) {
                differenceElement.classList.add('text-danger');
                differenceElement.classList.remove('text-success');
            } else if (totalDifference > 0) {
                differenceElement.classList.add('text-success');
                differenceElement.classList.remove('text-danger');
            } else {
                differenceElement.classList.remove('text-danger', 'text-success');
            }
        }

        // Format currency values
        function formatMoney(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency'
                , currency: 'IDR'
                , minimumFractionDigits: 2
                , maximumFractionDigits: 2
            }).format(amount);
        }

        // Add event listeners to quantity inputs
        quantityInputs.forEach(input => {
            input.setAttribute('step', '0.01'); // Mengizinkan input desimal

            // Update calculations when input changes
            input.addEventListener('input', updateCalculations);

            // Validate the input
            input.addEventListener('change', function() {
                let value = parseFloat(this.value);

                // Just ensure it's not negative or NaN
                if (isNaN(value) || value < 0) {
                    this.value = 0;
                }

                updateCalculations();
            });
        });

        // Add event listeners to cones inputs (no need to affect price calculation)
        conesInputs.forEach(input => {
            // Validate the input
            input.addEventListener('change', function() {
                let value = parseInt(this.value);

                // Just ensure it's not negative or NaN
                if (isNaN(value) || value < 0) {
                    this.value = 0;
                }
            });
        });

        // Form submission handler
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Calculate if there are any differences from original order
            let hasDifference = false;
            let hasExcess = false;
            let hasShortage = false;

            quantityInputs.forEach(input => {
                const currentQty = parseFloat(input.value) || 0;
                const originalQty = parseFloat(input.dataset.original);

                if (currentQty !== originalQty) {
                    hasDifference = true;

                    if (currentQty > originalQty) {
                        hasExcess = true;
                    } else if (currentQty < originalQty) {
                        hasShortage = true;
                    }
                }
            });

            // Custom confirmation message based on the differences
            let confirmMessage = 'Apakah anda yakin data yang diinput sudah benar?';

            if (hasExcess && hasShortage) {
                confirmMessage = 'Terdapat barang yang kurang dan lebih dari pesanan awal. Apakah anda yakin data yang diinput sudah benar?';
            } else if (hasExcess) {
                confirmMessage = 'Terdapat barang yang melebihi pesanan awal. Apakah anda yakin data yang diinput sudah benar?';
            } else if (hasShortage) {
                confirmMessage = 'Terdapat barang yang kurang dari pesanan awal. Apakah anda yakin data yang diinput sudah benar?';
            }

            Swal.fire({
                title: 'Konfirmasi Verifikasi'
                , text: confirmMessage
                , icon: 'question'
                , showCancelButton: true
                , confirmButtonText: 'Ya, Verifikasi'
                , cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.submit();
                }
            });
        });

        // Run calculations on page load
        updateCalculations();
    });

</script>
@endpush
