<div class="tab-pane fade" id="spesifikasi" role="tabpanel">
    <!-- Tabel Karet -->
    <table class="table table-bordered border-dark">
        <thead class="table-light border-dark">
            <tr>
                <th colspan="3" class="text-center border-dark custom-green">1. Karet</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td rowspan="5" class="border-dark text-center" style="width: 150px;">
                    <img src="/image/kaoskaki.png" alt="Gambar Karet" class="img-fluid" style="width: 100%; height: 100%;">
                </td>
                <td class="text-center border-dark">Parameter</td>
                <td class="text-center border-dark">Nilai</td>
            </tr>
            <tr>
                <td class="border-dark">Panjang</td>
                <td class="border-dark">
                    <input type="number" name="karet_1_panjang" value="{{ old('karet_1_panjang') }}" placeholder="cm" class="form-control text-end">
                </td>
            </tr>
            <tr>
                <td class="border-dark">Putaran</td>
                <td class="border-dark">
                    <input type="number" name="karet_1_putaran" value="{{ old('karet_1_putaran') }}" placeholder="cm" class="form-control text-end">
                </td>
            </tr>
            <tr>
                <td class="border-dark">Lebar</td>
                <td class="border-dark">
                    <input type="number" name="karet_1_lebar" value="{{ old('karet_1_lebar') }}" placeholder="cm" class="form-control text-end">
                </td>
            </tr>
            <tr>
                <td class="border-dark">Tarikan</td>
                <td class="border-dark">
                    <input type="number" name="karet_1_tarikan" value="{{ old('karet_1_tarikan') }}" placeholder="cm" class="form-control text-end">
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Tabel BODI 1 -->
    <table class="table table-bordered border-dark">
        <thead class="table-light border-dark">
            <tr>
                <th colspan="3" class="text-center border-dark">2. BODI 1</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td rowspan="5" class="border-dark text-center" style="width: 150px;">
                    <img src="/image/kaoskaki.png" alt="Gambar Karet" class="img-fluid" style="width: 100%; height: 100%;">
                </td>
                <td class="text-center border-dark">Parameter</td>
                <td class="text-center border-dark">Nilai</td>
            </tr>
            <tr>
                <td class="border-dark">Panjang</td>
                <td class="border-dark">
                    <input type="number" name="body_1_panjang" value="{{ old('body_1_panjang') }}" placeholder="cm" class="form-control text-end">
                </td>
            </tr>
            <tr>
                <td class="border-dark">Putaran</td>
                <td class="border-dark">
                    <input type="number" name="body_1_putaran" value="{{ old('body_1_putaran') }}" placeholder="cm" class="form-control text-end">
                </td>
            </tr>
            <tr>
                <td class="border-dark">Lebar</td>
                <td class="border-dark">
                    <input type="number" name="body_1_lebar" value="{{ old('body_1_lebar') }}" placeholder="cm" class="form-control text-end">
                </td>
            </tr>
            <tr>
                <td class="border-dark">Tarikan</td>
                <td class="border-dark">
                    <input type="number" name="body_1_tarikan" value="{{ old('body_1_tarikan') }}" placeholder="cm" class="form-control text-end">
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Tabel BODI 2 -->
    <table class="table table-bordered border-dark">
        <thead class="table-light border-dark">
            <tr>
                <th colspan="3" class="text-center border-dark">3. BODI 2</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td rowspan="5" class="border-dark text-center" style="width: 150px;">
                    <img src="/image/kaoskaki.png" alt="Gambar Karet" class="img-fluid" style="width: 100%; height: 100%;">
                </td>
                <td class="text-center border-dark">Parameter</td>
                <td class="text-center border-dark">Nilai</td>
            </tr>
            <tr>
                <td class="border-dark">Panjang</td>
                <td class="border-dark">
                    <input type="number" name="body_2_panjang" value="{{ old('body_2_panjang') }}" placeholder="cm" class="form-control text-end">
                </td>
            </tr>
            <tr>
                <td class="border-dark">Putaran</td>
                <td class="border-dark">
                    <input type="number" name="body_2_putaran" value="{{ old('body_2_putaran') }}" placeholder="cm" class="form-control text-end">
                </td>
            </tr>
            <tr>
                <td class="border-dark">Lebar</td>
                <td class="border-dark">
                    <input type="number" name="body_2_lebar" value="{{ old('body_2_lebar') }}" placeholder="cm" class="form-control text-end">
                </td>
            </tr>
            <tr>
                <td class="border-dark">Tarikan</td>
                <td class="border-dark">
                    <input type="number" name="body_2_tarikan" value="{{ old('body_2_tarikan') }}" placeholder="cm" class="form-control text-end">
                </td>
            </tr>
        </tbody>
    </table>
</div>