<div class="container mt-5">
<strong style="font-size: 20px;">List Bill of Materials</strong>
</div>
<hr>
<div class="container mt-4">
    <!-- NavTab -->
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="komponen-tab" data-bs-toggle="tab" data-bs-target="#komponen" type="button" role="tab">Komponen</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="workorder-tab" data-bs-toggle="tab" data-bs-target="#workorder" type="button" role="tab">Work Order</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="spesifikasi-tab" data-bs-toggle="tab" data-bs-target="#spesifikasi" type="button" role="tab">Spesifikasi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="bahanbaku-tab" data-bs-toggle="tab" data-bs-target="#bahanbaku" type="button" role="tab">Bahan Baku</button>
        </li>
    </ul>

    <!-- Konten Tab -->
    <div class="tab-content mt-5" id="myTabContent">
        <div class="tab-pane fade show active" id="komponen" role="tabpanel">
            <h3>Komponen</h3>
        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Warna</th>
                    <th>Ukuran</th>
                    <th>Qty</th>
                    <th>Unit</th>
                    <th>Harga/ls</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="produkTable"></tbody>
        </table>
        </div>
        @include('/admin/productionplans.workorder')
        @include('/admin/productionplans.spesifikasi')
        @include('/admin/productionplans.bahanbaku')
    </div>
</div>