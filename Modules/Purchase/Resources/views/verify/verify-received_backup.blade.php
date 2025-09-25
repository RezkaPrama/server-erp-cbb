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

                    <div class="separator separator-dotted separator-content border-dark my-15"><span class="h5">Detail Bahan Baku</span></div>

                    <form action="{{ route('purchases.verify-received', $purchase) }}" method="POST">
                        @csrf

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-dark">
                                    <tr class="bg-dark text-white">
                                        <th class="text-center">Produk</th>
                                        <th class="text-center">Tipe</th>
                                        <th class="text-center">Quantity</th>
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
                                                <input type="text" name="quantities[{{ $detail->id }}]" class="form-control quantity-input" value="{{ number_format($detail->quantity, 2, '.', '') }}" max="{{ $detail->quantity }}" data-price="{{ $detail->price }}" data-original="{{ $detail->quantity }}" required>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">{{ $detail->product->id_uom }}</span>
                                                </div>
                                            </div>

                                            @if($detail->quantity > 0)
                                            <small class="text-muted">info: penginputan koma menggunakan titik cth:5.5</small></br>
                                            <small class="text-muted">Pesanan: {{ $detail->quantity }}</small>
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
                                {{-- <tbody>
                                    @foreach($purchase->purchaseDetails as $detail)
                                    <tr>
                                        <td class="text-center">{{ $detail->product_name }}</td>
                                <td class="text-center">{{ $detail->product_code }}</td>
                                <td class="text-center">{{ $detail->quantity }}</td>
                                <td class="text-center">{{ number_format($detail->price) }}</td>
                                <td class="text-center">{{ number_format($detail->sub_total) }}</td>
                                </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="4" class="text-right">Total:</th>
                                        <th>{{ number_format($purchase->total_amount) }}</th>
                                    </tr>
                                </tfoot> --}}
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
    // Add this script section after your existing scripts
    document.addEventListener('DOMContentLoaded', function() {
        const quantityInputs = document.querySelectorAll('.quantity-input');
        const form = document.querySelector('form');

        function updateCalculations() {
            let totalAmount = 0;
            let totalDifference = 0;

            quantityInputs.forEach(input => {
                const row = input.closest('tr');
                const price = parseFloat(input.dataset.price);
                const currentQty = parseFloat(input.value) || 0; // Bisa menerima desimal
                const originalQty = parseFloat(input.dataset.original);
                const subtotal = price * currentQty;

                row.querySelector('.subtotal').textContent = formatMoney(subtotal);

                totalAmount += subtotal;
                totalDifference += (currentQty - originalQty) * price;
            });

            document.getElementById('grand-total').textContent = formatMoney(totalAmount);
            document.getElementById('total-difference').textContent = formatMoney(totalDifference);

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

        function formatMoney(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency'
                , currency: 'IDR'
                , minimumFractionDigits: 2, // Menampilkan 2 desimal
                maximumFractionDigits: 2
            }).format(amount);
        }

        // Add event listeners
        quantityInputs.forEach(input => {
            input.setAttribute('step', '0.01'); // Mengizinkan input desimal
            input.addEventListener('input', updateCalculations);
            input.addEventListener('change', function() {
                const max = parseFloat(this.getAttribute('max'));
                let value = parseFloat(this.value);

                if (value > max) {
                    Swal.fire({
                        icon: 'warning'
                        , title: 'Peringatan'
                        , text: `Quantity tidak boleh melebihi pesanan awal (${max})`
                    });
                    this.value = max;
                } else if (isNaN(value) || value < 0) {
                    this.value = 0; // Menghindari nilai negatif atau NaN
                }

                updateCalculations();
            });
        });

        // Form submission handler
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Konfirmasi Verifikasi'
                , text: 'Apakah anda yakin data yang diinput sudah benar?'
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
    });
</script>
@endpush
