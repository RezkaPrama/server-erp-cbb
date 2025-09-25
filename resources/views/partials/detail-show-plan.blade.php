<div class="separator separator-content border-dark my-10"><span class="w-250px fw-bolder">Detail Rencana Produksi</span></div>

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
    </ul>

    <div class="tab-content" id="myTabContent">
        <!-- Komponen Tab -->
        <div class="tab-pane fade show active" id="komponentTab" role="tabpanel">
            <div class="table-responsive mb-4">
                <table class="table table-row-dashed table-row-gray-800" id="table_component">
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
                        @if(isset($productId) && $productId)
                        <!-- Data will be loaded via AJAX -->
                        <tr>
                            <td colspan="5" class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </td>
                        </tr>
                        @else
                        <tr>
                            <td colspan="5" class="text-center">Tidak ada data komponen</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Process Tab -->
        <div class="tab-pane fade" id="processTab" role="tabpanel">
            <div class="table-responsive mb-4">
                <table class="table table-striped" id="table_process">
                    <thead class="thead-dark">
                        <tr class="bg-dark text-white">
                            <th class="text-center">Proses</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($productId) && $productId)
                        <!-- Data will be loaded via AJAX -->
                        <tr>
                            <td colspan="2" class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </td>
                        </tr>
                        @else
                        <tr>
                            <td colspan="2" class="text-center">Tidak ada data proses</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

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

        <!-- Material Tab -->
        <div class="tab-pane fade" id="materialTab" role="tabpanel">
            <div class="table-responsive mb-4">
                <h5 class="text-center">Bahan Dasar & Benang Corak</h5>
                <table class="table table-striped" id="bahanDasarTable">
                    <thead class="thead-dark">
                        <tr class="bg-dark text-white">
                            <th class="text-center">Jenis</th>
                            <th class="text-center">Warna</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-center" style="display: none;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be loaded via AJAX -->
                        <tr>
                            <td colspan="4" class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
