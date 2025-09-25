 <!-- Cart Table -->
 <div class="table-responsive">
    <table class="table table-bordered">
        <thead class="thead-dark">
            <tr class="bg-dark text-white">
                <th class="align-middle text-center">Bahan Baku</th>
                <th class="align-middle text-center">Harga</th>
                <th class="align-middle text-center">Stock</th>
                <th class="align-middle text-center">Jumlah</th>
                <th class="align-middle text-center">Sub Total</th>
                <th class="align-middle text-center">Action</th>
            </tr>
        </thead>
        <tbody id="cart-body">
            <tr id="empty-cart-row">
                <td colspan="6" class="text-center">
                    <div class="alert alert-warning">
                        Cari dan Pilih Bahan Baku terlebih dahulu
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>

<!-- Cart Summary -->
<div class="row justify-content-md-end">
    <div class="col-md-4">
        <div class="table-responsive">
            <table class="table table-striped">
                {{-- <tr>
                    <th>Pajak</th>
                    <td id="tax-amount">(+) Rp 0</td>
                </tr> --}}
                <tr>
                    <th>PPN </th>
                    <td id="tax-amount">(+) Rp 0</td>
                </tr>
                <tr>
                    <th>Harga Tanpa PPN</th>
                    <td id="price-without-tax">(+) Rp 0</td>
                </tr>
                <tr>
                    <th>Diskon</th>
                    <td id="discount-amount">(-) Rp 0</td>
                </tr>
                <tr>
                    <th>Biaya Pengiriman</th>
                    <td id="shipping-amount">(+) Rp 0</td>
                </tr>
                <tr>
                    <th>Total</th>
                    <td id="total-amount">Rp 0</td>
                </tr>
            </table>
        </div>
    </div>
</div>

<input type="hidden" name="total_amount_input" id="total_amount_input">
<input type="hidden" name="price_no_tax" id="price_no_tax_input">

<!-- Purchase Footer -->
<div class="d-flex flex-column flex-md-row gap-5 mb-12">
    <div class="flex-row-fluid">
        <div class="form-group">
            <label for="tax_percentage">Pajak (%)</label>
            <input type="number" class="form-control" id="tax_percentage" name="tax_percentage" 
                   min="0" max="100" value="0" required>
        </div>
    </div>
    <div class="fv-row flex-row-fluid">
        <div class="form-group">
            <label for="discount_percentage">Diskon (%)</label>
            <input type="number" class="form-control" id="discount_percentage" name="discount_percentage" 
                   min="0" max="100" value="0" required>
        </div>
    </div>
    <div class="fv-row flex-row-fluid">
        <div class="form-group">
            <label for="shipping_amount">Biaya Pengiriman</label>
            <input type="number" class="form-control" id="shipping_amount" name="shipping_amount" 
                   min="0" value="0" required>
        </div>
    </div>
</div>