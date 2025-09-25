 <!-- Cart Table -->
 <div class="table-responsive">
     <table class="table table-striped table-row-bordered gy-5 gs-7 border rounded w-100" id="purchases-table">
         <thead class="thead-dark">
             <tr class="bg-dark text-start text-muted fw-bolder fs-7 gs-0">
                 <th class="align-middle text-center">Barcode</th>
                 <th class="align-middle text-center">Artikel</th>
                 <th class="align-middle text-center">Qty</th>
                 <th class="align-middle text-center">Harga (Hpp)</th>
                 <th class="align-middle text-center">Jumlah (Pack)</th>
                 <th class="align-middle text-center" style="display: none;">Jumlah (Pasang)</th>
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
         <tfoot>
             <tr class="fw-bold">
                 <td colspan="4" class="text-end">Total:</td>
                 <td class="text-center" id="total-pack">0</td>
                 <td style="display: none;"></td>
                 <td class="text-end" id="total-amount">Rp 0</td>
                 <td></td>
             </tr>
         </tfoot>
     </table>
 </div>

 <!-- Cart Summary -->
 <div class="row justify-content-md-end">
     <div class="col-md-4">
         <div class="table-responsive">
             <table class="table table-striped">
                 <tr style="display:none;">
                     <th>Hpp </th>
                     <td id="hpp-amount">(+) Rp 0</td>
                 </tr>
                 <tr style="display:none;">
                     <th>Bruto</th>
                     <td id="bruto-amount">(+) Rp 0</td>
                 </tr>
                 <tr style="display:none;">
                     <th>Diskon 1 <span class="badge badge-success fs-base">
                             <span class="svg-icon svg-icon-5 svg-icon-white ms-n1" id="discount_percentage_disp"></span> %</span></th>
                     <td id="discount-amount">(-) Rp 0</td>
                 </tr>
                 <tr style="display:none;">
                     <th>Diskon 2 <span class="badge badge-success fs-base">
                             <span class="svg-icon svg-icon-5 svg-icon-white ms-n1" id="discount_percentage_disp2"></span> %</span></th>
                     <td id="discount-amount2">(-) Rp 0</td>
                 </tr>
                 <tr style="display:none;">
                     <th>Diskon 3 <span class="badge badge-success fs-base">
                             <span class="svg-icon svg-icon-5 svg-icon-white ms-n1" id="discount_percentage_disp3"></span> %</span></th>
                     <td id="discount-amount3">(-) Rp 0</td>
                 </tr>
                 <tr style="display:none;">
                     <th>Netto</th>
                     <td id="netto-amount">Rp 0</td>
                 </tr>
             </table>
         </div>
     </div>
 </div>

 <!-- Hidden inputs for form submission -->
 <input type="hidden" name="hpp_amount" id="hpp_amount" value="0">
 <input type="hidden" name="bruto_amount" id="bruto_amount_input" value="0">
 <input type="hidden" name="discount_amount" id="discount_amount_input" value="0">
 <input type="hidden" name="discount_amount2" id="discount_amount2_input" value="0">
 <input type="hidden" name="discount_amount3" id="discount_amount3_input" value="0">
 <input type="hidden" name="netto_amount" id="netto_amount_input" value="0">
 <input type="hidden" name="total_discount_amount" id="total_discount_amount_input" value="0">
 <input type="hidden" id="total_pack" name="total_pack" value="0">

 <div class="d-flex flex-column flex-md-row gap-5 mb-12" >
     <div class="flex-row-fluid"  style="display:none;">
         <div class="form-group">
             <label for="discount_percentage">Diskon 1 (%)</label>
             <input type="number" class="form-control" id="discount_percentage" name="discount_percentage" min="0" max="100" value="0">
         </div>
     </div>
     <div class="fv-row flex-row-fluid" style="display:none;">
         <div class="form-group">
             <label for="discount_percentage2">Diskon 2 (%)</label>
             <input type="number" class="form-control" id="discount_percentage2" name="discount_percentage2" min="0" max="100" value="0">
         </div>
     </div>
     <div class="fv-row flex-row-fluid" style="display:none;">
         <div class="form-group">
             <label for="discount_percentage3">Diskon 3</label>
             <input type="number" class="form-control" id="discount_percentage3" name="discount_percentage3" min="0" value="0">
         </div>
     </div>
 </div>
