 <!-- Cart Table -->
 <div class="table-responsive">
     <table class="table table-striped" id="table_detail">
         <thead class="thead-dark">
             <tr class="bg-dark text-white">
                 <th class="align-middle text-center">Artikel</th>
                 <th class="align-middle text-center">Barcode</th>
                 <th class="align-middle text-center">Qty (ls)</th>
                 <th class="align-middle text-center">Dibagi Menjadi (SPK)</th> <!-- Kolom baru -->
                 <th class="align-middle text-center">Qty(ls) per SPK</th> <!-- Kolom baru -->
                 {{-- <th class="align-middle text-center">Satuan</th> --}}
                 <th class="align-middle text-center">Note</th>
                 <th class="align-middle text-center">Action</th>
             </tr>
         </thead>
         <tbody id="cart-body">
             <tr id="empty-cart-row">
                 <td colspan="7" class="text-center">
                     <div class="alert alert-warning">
                         Cari dan Pilih Bahan Baku terlebih dahulu
                     </div>
                 </td>
             </tr>
         </tbody>
     </table>
 </div>

 <input type="hidden" name="total_amount_input" id="total_amount_input">
 <input type="hidden" name="totalQtyInput" id="totalQtyInput">
 <input type="hidden" name="price_no_tax" id="price_no_tax_input">

 <div class="separator separator-content border-dark my-15"><span class="w-250px fw-bolder">List Bills of Materials</span></div>

 <div id="bom_table_wrapper">

     <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x mb-5 fs-6">
         <li class="nav-item">
             <a class="nav-link active text-gray-900" data-bs-toggle="tab" href="#komponentTab"><strong>Komponen</strong></a>
         </li>
         <li class="nav-item">
             <a class="nav-link text-gray-900" data-bs-toggle="tab" href="#processTab"><strong>Work Order</strong></a>
         </li>
         <li class="nav-item">
             <a class="nav-link text-gray-900" data-bs-toggle="tab" href="#specificationTab"><strong>Spesifikasi</strong></a>
         </li>
         <li class="nav-item">
             <a class="nav-link text-gray-900" data-bs-toggle="tab" href="#materialTab"><strong>Bahan Baku</strong></a>
         </li>
         <li class="nav-item" style="display: none;">
             <a class="nav-link text-gray-900" data-bs-toggle="tab" href="#varTab"><strong>Variabel Biaya</strong></a>
         </li>
     </ul>

     <div class="tab-content" id="myTabContent">
         {{-- start komponen --}}
         <div class="tab-pane fade show active" id="komponentTab" role="tabpanel">

             <div class="table-responsive mb-4">
                 {{-- <table class="table table-bordered table-rounded table-row-gray-600" id="table_component">
                     <thead class="thead-dark">
                         <tr class="bg-dark text-white"> --}}
                 <table class="table table-row-dashed table-row-gray-800 " id="table_component">
                     <thead class="thead-dark">
                         <tr class="bg-dark text-white">
                             <th class="align-middle text-center">Nama</th>
                             <th class="align-middle text-center">Warna</th>
                             <th class="align-middle text-center">Ukuran</th>
                             <th class="align-middle text-center">Qty/ls</th>
                             <th class="align-middle text-center">Unit</th>
                             <th class="align-middle text-center">Harga/ls</th>
                             <th class="align-middle text-center">Aksi</th>
                         </tr>
                     </thead>
                     <tbody>
                     </tbody>
                 </table>
             </div>

         </div>
         {{-- end processTab --}}

         {{-- start processTab --}}
         <div class="tab-pane fade" id="processTab" role="tabpanel">
             <div class="table-responsive mb-4">
                 <table class="table table-striped" id="table_process">
                     <thead class="thead-dark">
                         <tr class="bg-dark text-white">
                             <th class="align-middle text-center">Proses</th>
                             <th class="align-middle text-center">Aksi</th>
                         </tr>
                     </thead>
                     <tbody>
                     </tbody>
                 </table>
             </div>
         </div>
         {{-- end specificationTab --}}

         {{-- start specificationTab --}}
         <div class="tab-pane fade" id="specificationTab" role="tabpanel">
             <div class="table-responsive mb-4">
                 <table class="table table-bordered" id="table_spec">
                     <tbody>
                         <tr>
                             <td class="text-center" colspan="3" rowspan="16">
                                 <img src="{{ asset('assets\media\illustrations\cbb\spek kaos kaki.png') }}" alt="Socks Specification Image" style="max-width: 100%; height: auto;">
                             </td>
                         </tr>
                         <tr>
                             <td colspan="5"><strong>1. KARET :</strong></td>
                         </tr>
                         <tr>
                             <td>Panjang :</td>
                             <td>
                                 <div class="input-group mb-5">
                                     <span class="input-group-text" id="basic-addon1">Cm</span>
                                     <input type="text" name="karet_1_panjang" id="karet_1_panjang" class="form-control" placeholder="Panjang" aria-label="Username" aria-describedby="basic-addon1" />
                                 </div>
                             </td>
                         </tr>
                         <tr>
                             <td>Putaran:</td>
                             <td>
                                 <div class="input-group mb-5">
                                     <span class="input-group-text" id="basic-addon1">Cm</span>
                                     <input type="text" name="karet_1_putaran" id="karet_1_putaran" class="form-control" placeholder="Putaran" aria-label="Username" aria-describedby="basic-addon1" />
                                 </div>
                             </td>
                         </tr>
                         <tr>
                             <td>Lebar:</td>
                             <td>
                                 <div class="input-group mb-5">
                                     <span class="input-group-text" id="basic-addon1">Cm</span>
                                     <input type="text" name="karet_1_lebar" id="karet_1_lebar" class="form-control" placeholder="Lebar" aria-label="Username" aria-describedby="basic-addon1" />
                                 </div>
                             </td>
                         </tr>
                         <tr>
                             <td>Tarikan:</td>
                             <td>
                                 <div class="input-group mb-5">
                                     <span class="input-group-text" id="basic-addon1">Cm</span>
                                     <input type="text" name="tarikan_karet" id="tarikan_karet" class="form-control" placeholder="Tarikan" aria-label="Username" aria-describedby="basic-addon1" />
                                 </div>
                             </td>
                         </tr>
                         <tr>
                             <td colspan="5"><strong>2. BODI 1:</strong></td>
                         </tr>
                         <tr>
                             <td>Panjang :</td>
                             <td>
                                 <div class="input-group mb-5">
                                     <span class="input-group-text" id="basic-addon1">Cm</span>
                                     <input type="text" name="body_1_panjang" id="body_1_panjang" class="form-control" placeholder="Panjang" aria-label="Username" aria-describedby="basic-addon1" />
                                 </div>
                             </td>
                         </tr>
                         <tr>
                             <td>Putaran:</td>
                             <td>
                                 <div class="input-group mb-5">
                                     <span class="input-group-text" id="basic-addon1">Cm</span>
                                     <input type="text" name="body_1_putaran" id="body_1_putaran" class="form-control" placeholder="Putaran" aria-label="Username" aria-describedby="basic-addon1" />
                                 </div>
                             </td>
                         </tr>
                         <tr>
                             <td>Lebar:</td>
                             <td>
                                 <div class="input-group mb-5">
                                     <span class="input-group-text" id="basic-addon1">Cm</span>
                                     <input type="text" name="body_1_lebar" id="body_1_lebar" class="form-control" placeholder="Lebar" aria-label="Username" aria-describedby="basic-addon1" />
                                 </div>
                             </td>
                         </tr>
                         <tr>
                             <td>Tarikan:</td>
                             <td>
                                 <div class="input-group mb-5">
                                     <span class="input-group-text" id="basic-addon1">Cm</span>
                                     <input type="text" name="body_1_tarikan" id="body_1_tarikan" class="form-control" placeholder="Tarikan" aria-label="Username" aria-describedby="basic-addon1" />
                                 </div>
                             </td>
                         </tr>
                         <tr>
                             <td colspan="5"><strong>3. BODI 2:</strong></td>
                         </tr>
                         <tr>
                             <td>Panjang :</td>
                             <td>
                                 <div class="input-group mb-5">
                                     <span class="input-group-text" id="basic-addon1">Cm</span>
                                     <input type="text" name="body_2_panjang" id="body_2_panjang" class="form-control" placeholder="Panjang" aria-label="Username" aria-describedby="basic-addon1" />
                                 </div>
                             </td>
                         </tr>
                         <tr>
                             <td>Putaran:</td>
                             <td>
                                 <div class="input-group mb-5">
                                     <span class="input-group-text" id="basic-addon1">Cm</span>
                                     <input type="text" name="body_2_putaran" id="body_2_putaran" class="form-control" placeholder="Putaran" aria-label="Username" aria-describedby="basic-addon1" />
                                 </div>
                             </td>
                         </tr>
                         <tr>
                             <td>Lebar:</td>
                             <td>
                                 <div class="input-group mb-5">
                                     <span class="input-group-text" id="basic-addon1">Cm</span>
                                     <input type="text" name="body_2_lebar" id="body_2_lebar" class="form-control" placeholder="Lebar" aria-label="Username" aria-describedby="basic-addon1" />
                                 </div>
                             </td>
                         </tr>
                         <tr>
                             <td>Tarikan:</td>
                             <td>
                                 <div class="input-group mb-5">
                                     <span class="input-group-text" id="basic-addon1">Cm</span>
                                     <input type="text" name="body_2_tarikan" id="body_2_tarikan" class="form-control" placeholder="Tarikan" aria-label="Username" aria-describedby="basic-addon1" />
                                 </div>
                             </td>
                         </tr>
                     </tbody>
                 </table>
             </div>
         </div>
         {{-- end specificationTab --}}

         {{-- start materialTab --}}
         <div class="tab-pane fade" id="materialTab" role="tabpanel">
             <div class="table-responsive mb-4">
                 <h5 class="text-center">Bahan Dasar & Benang Corak</h5>
                 <table class="table table-striped" id="bahanDasarTable">
                     <thead class="thead-dark">
                         <tr class="bg-dark text-white">
                             <th class="align-middle text-center">Jenis</th>
                             <th class="align-middle text-center">Warna</th>
                             <th class="align-middle text-center">Jumlah</th>
                             <th class="align-middle text-center">Action</th>
                         </tr>
                     </thead>
                     <tbody>
                     </tbody>
                 </table>
                 {{-- <button type="button" disabled class="btn btn-outline-success btn-sm rounded-pill mt-2" id="addBahanDasar">
                     <i class="ph-plus ph-sm me-2"></i> Tambah Bahan Dasar
                 </button> --}}
             </div>
         </div>
         {{-- end materialTab --}}

         {{-- start varTab --}}
         <div class="tab-pane fade" id="varTab" role="tabpanel" style="display: none;">
             <div class="table-responsive mb-4">
                 <table class="table table-striped" id="table_var_cost">
                     <thead class="thead-dark">
                         <tr class="bg-dark text-white">
                             <th class="align-middle text-center">Nama</th>
                             <th class="align-middle text-center">Biaya</th>
                             <th class="align-middle text-center">Aksi</th>
                         </tr>
                     </thead>
                     <tbody>
                     </tbody>
                 </table>
             </div>
         </div>
         {{-- end varTab --}}

     </div>
 </div>
