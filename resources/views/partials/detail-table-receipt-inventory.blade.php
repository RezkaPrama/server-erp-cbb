 <!-- Cart Table -->
 <div class="table-responsive">
     <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="purchases-table">
         <thead class="thead-dark">
             <tr class="bg-dark text-start text-muted fw-bolder fs-7 gs-0">
                 <th class="align-middle text-center">Barcode</th>
                 <th class="align-middle text-center">Artikel</th>
                 <th class="align-middle text-center">Harga (Hpp)</th>
                 <th class="align-middle text-center">Jumlah (Pack)</th>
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
                 <tr>
                     <th>Total</th>
                     <td id="total-amount">Rp 0</td>
                 </tr>
             </table>
         </div>
     </div>
 </div>

 <!-- Hidden inputs for form submission -->
 <input type="hidden" name="total_amount_input" id="total_amount_input" value="0">
 <input type="hidden" name="price_no_tax" id="price_no_tax_input" value="0">
