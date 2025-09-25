@extends('layouts.app')
@section('content')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Styled Table</title>
    <style>
        /* Warna dan garis pada judul tabel */
        .table thead th {
            background-color: #0d6efd !important; /* Warna biru */
            color: white !important; /* Warna teks putih */
            border: 2px solid white !important; /* Garis putih di setiap header */
            text-align: center;
            padding: 12px;
        }

        /* Garis pada seluruh tabel */
        .table-bordered {
            border: 2px solid #ff150007 !important;
        }

        /* Garis pada sel dalam tabel */
        .table-bordered td, 
        .table-bordered th {
            border: 2px solid #007bff00 !important;
        }



        .menu-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .menu-box {
            display: flex;
            border: 2px solid #007bff;
            border-radius: 10px;
            padding: 10px;
            background-color: #f8f9fa;
            width: fit-content;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        }

        .menu-item {
            padding: 10px 20px;
            cursor: pointer;
            font-weight: bold;
            border-radius: 5px;
            transition: background 0.3s ease, color 0.3s ease;
        }

        .menu-item:hover {
            background-color: #007bff;
            color: white;
        }

        .menu-item.active {
            background-color: #007bff;
            color: white;
        }

        .content-box {
            display: none;
            border: 2px solid #007bff;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            background-color: white;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<form action="" method="POST">
    @csrf
<div class="container mt-5">
    <label for="produk">Produk :</label>
    <div class="col-md-8 text-start"> <!-- Batasi lebar form & posisi kiri -->
    <div class="input-group mb-3">
        <label class="input-group-text" for="inputGroupSelect01">Select</label>
        <select class="form-select" id="inputGroupSelect01">
            <option selected>Pilih Produk...</option>
            <option value="1" data-barcode="123456789" data-satuan="PCS">Produk A</option>
            <option value="2" data-barcode="987654321" data-satuan="BOX">Produk B</option>
            <option value="3" data-barcode="456789123" data-satuan="PACK">Produk C</option>
        </select>
        <button class="btn btn-primary" onclick="tambahProduk()">Tambah</button>
    </div>
</div>
</div>

<div class="container mt-5">
    <div class="row">
        <!-- Pilihan Mesin -->
        <div class="col-md-3">
            <label for="mesin">Mesin :</label>
            <div class="input-group mb-3">
                <label class="input-group-text" for="mesin">Select</label>
                <select name="mesin" id="mesin" class="form-control">
                    <option selected>Pilih Mesin...</option>
                    <option value="mesin1" data-type="Type A" data-rpm="1500 RPM" data-kapasitas="10 Ton">Mesin 1</option>
                    <option value="mesin2" data-type="Type B" data-rpm="2000 RPM" data-kapasitas="15 Ton">Mesin 2</option>
                    <option value="mesin3" data-type="Type C" data-rpm="2500 RPM" data-kapasitas="20 Ton">Mesin 3</option>
                </select>
            </div>
        </div>

        <!-- Type Mesin -->
        <div class="col-md-3">
            <label for="type_mesin">Type Mesin :</label>
            <input type="text" id="type_mesin" class="form-control" readonly>
        </div>

        <!-- RPM Mesin -->
        <div class="col-md-3">
            <label for="rpm_mesin">RPM Mesin :</label>
            <input type="text" id="rpm_mesin" class="form-control" readonly>
        </div>

        <!-- Kapasitas Mesin -->
        <div class="col-md-3">
            <label for="kapasitas_mesin">Kapasitas :</label>
            <input type="text" id="kapasitas_mesin" class="form-control" readonly>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row">
        <!-- Input Kode -->
        <div class="col-md-6">
            <label for="kode">Kode <span class="text-danger">*</span></label>
            <div class="input-group mb-3">
                <input type="text" name="kode" id="kode" class="form-control" readonly>
            </div>
        </div>

        <!-- Input Tanggal -->
        <div class="col-md-6">
            <label for="tanggal">Tanggal <span class="text-danger">*</span></label>
            <input type="date" name="tanggal" id="tanggal" class="form-control">
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="col-md-3 text-start"> <!-- Batasi lebar form & posisi kiri -->
        <label for="">Perkiraan Tanggal Selesai <span class="text-danger">*</span></label>
    <div class="input-group mb-5">
   <input type="date" name="kode" class="form-control">
</div>
  </div>

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Barcode</th>
                <th>Qty</th>
                <th>Satuan</th>
                <th>Catatan</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="produkTable">
            <!-- Data akan ditambahkan di sini -->
            <tr>
                <td>Produk A</td>
                <td>123456789</td>
                <td>5</td>
                <td>PCS</td>
                <td>Barang baru</td>
                <td><button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button></td>
            </tr>
        </tbody>
    </table>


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
                            <th>Nama Produk</th>
                            <th>Barcode</th>
                            <th>Qty</th>
                            <th>Satuan</th>
                            <th>Catatan</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="produkTable">
                        <!-- Data akan ditambahkan di sini -->
                        <tr>
                            <td>Produk A</td>
                            <td>123456789</td>
                            <td>5</td>
                            <td>PCS</td>
                            <td>Barang baru</td>
                            <td><button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="workorder" role="tabpanel">
                <h3>Work Order</h3>
                <table class="table table-bordered mt-3">
                    <thead>
                        <tr>
                            <th>Proses</th>
                            <th>Aksi</th>
                           
                        </tr>
                    </thead>
                    <tbody id="produkTable">
                        <!-- Data akan ditambahkan di sini -->
                        <tr>
                            <td>Produk A</td>
                            <td><button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="spesifikasi" role="tabpanel">
                <table class="table table-bordered border-dark">
                    <thead class="table-light border-dark">
                        <tr>
                            <th scope="col" class="text-center border-dark custom-green">1. Karet</th>
                        </tr>
                    </thead>
                    <thead class="table-light border-dark">
                        <tr>
                            <th scope="col" class="text-center border-dark">Parameter</th>
                            <th scope="col" class="text-center border-dark">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border-dark">Panjang</td>
                            <td class="border-dark"><input type="text" placeholder="cm" class="form-control text-end"></td>
                        </tr>
                        <tr>
                            <td class="border-dark">Putaran</td>
                            <td class="border-dark"><input type="text" placeholder="cm" class="form-control text-end"></td>
                        </tr>
                        <tr>
                            <td class="border-dark">Lebar</td>
                            <td class="border-dark"><input type="text" placeholder="cm" class="form-control text-end"></td>
                        </tr>
                        <tr>
                            <td class="border-dark">Tarikan</td>
                            <td class="border-dark"><input type="text" placeholder="cm" class="form-control text-end"></td>
                        </tr>
                    </tbody>
                </table>


                <table class="table table-bordered border-dark">
                    <thead class="table-light border-dark">
                        <tr>
                            <th scope="col" class="text-center border-dark">2. BODI 1</th>
                        </tr>
                    </thead>
                    <thead class="table-light border-dark">
                        <tr>
                            <th scope="col" class="text-center border-dark">Parameter</th>
                            <th scope="col" class="text-center border-dark">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border-dark">Panjang</td>
                            <td class="border-dark"><input type="text" placeholder="cm" class="form-control text-end"></td>
                        </tr>
                        <tr>
                            <td class="border-dark">Putaran</td>
                            <td class="border-dark"><input type="text" placeholder="cm" class="form-control text-end"></td>
                        </tr>
                        <tr>
                            <td class="border-dark">Lebar</td>
                            <td class="border-dark"><input type="text" placeholder="cm" class="form-control text-end"></td>
                        </tr>
                        <tr>
                            <td class="border-dark">Tarikan</td>
                            <td class="border-dark"><input type="text" placeholder="cm" class="form-control text-end"></td>
                        </tr>
                    </tbody>
                </table>


                <table class="table table-bordered border-dark">
                    <thead class="table-light border-dark">
                        <tr>
                            <th scope="col" class="text-center border-dark">3. BODI 2</th>
                        </tr>
                    </thead>
                    <thead class="table-light border-dark">
                        <tr>
                            <th scope="col" class="text-center border-dark">Parameter</th>
                            <th scope="col" class="text-center border-dark">Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="border-dark">Panjang</td>
                            <td class="border-dark"><input type="text" placeholder="cm" class="form-control text-end"></td>
                        </tr>
                        <tr>
                            <td class="border-dark">Putaran</td>
                            <td class="border-dark"><input type="text" placeholder="cm" class="form-control text-end"></td>
                        </tr>
                        <tr>
                            <td class="border-dark">Lebar</td>
                            <td class="border-dark"><input type="text" placeholder="cm" class="form-control text-end"></td>
                        </tr>
                        <tr>
                            <td class="border-dark">Tarikan</td>
                            <td class="border-dark"><input type="text" placeholder="cm" class="form-control text-end"></td>
                        </tr>
                    </tbody>
                </table>

            </div>
            <div class="tab-pane fade" id="bahanbaku" role="tabpanel">
                <h3>Bahan Baku</h3>
                <table class="table table-bordered mt-3">
                    <thead>
                        <tr>
                            <th>Jenis</th>
                            <th>Warna</th>
                            <th>Jumlah</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="produkTable">
                        <!-- Data akan ditambahkan di sini -->
                        <tr>
                            <td>Produk A</td>
                            <td>123456789</td>
                            <td>5</td>
                            <td><button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <label for="">Catatan (jika dibutuhkan)</label>
    <div class="form-floating">
        <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea2" style="height: 100px"></textarea>
    </div>


    <div class="container mt-4 text-end">
        <button type="button" class="btn btn-secondary" onclick="window.history.back()">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </div>
</body>
</form>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function tambahProduk() {
        var select = document.getElementById("inputGroupSelect01");
        var selectedOption = select.options[select.selectedIndex];

        if (selectedOption.value === "Pilih Produk...") {
            alert("Pilih produk terlebih dahulu!");
            return;
        }

        var namaProduk = selectedOption.text;
        var barcode = selectedOption.getAttribute("data-barcode");
        var satuan = selectedOption.getAttribute("data-satuan");

        var tbody = document.getElementById("produkTable");
        var row = document.createElement("tr");

        row.innerHTML = `
            <td>${namaProduk}</td>
            <td>${barcode}</td>
            <td><input type="number" class="form-control" min="1" value="1"></td>
            <td>${satuan}</td>
            <td><input type="text" class="form-control" placeholder="Catatan"></td>
            <td><button class="btn btn-danger btn-sm" onclick="hapusRow(this)">Hapus</button></td>
        `;

        tbody.appendChild(row);
    }

    function hapusRow(button) {
        button.closest("tr").remove();
    }



    document.getElementById("mesin").addEventListener("change", function () {
        var selectedOption = this.options[this.selectedIndex];

        document.getElementById("type_mesin").value = selectedOption.getAttribute("data-type") || "";
        document.getElementById("rpm_mesin").value = selectedOption.getAttribute("data-rpm") || "";
        document.getElementById("kapasitas_mesin").value = selectedOption.getAttribute("data-kapasitas") || "";
    });


    function moveBox(element) {
        const box = document.querySelector('.active-box');
        const navItems = document.querySelectorAll('.nav-link');

        // Menghapus kelas aktif sebelumnya
        navItems.forEach(item => item.classList.remove('active'));

        // Menambahkan kelas aktif pada item yang diklik
        element.classList.add('active');

        // Mengubah posisi kotak geser
        const rect = element.getBoundingClientRect();
        const parentRect = element.parentElement.getBoundingClientRect();
        box.style.left = (rect.left - parentRect.left) + "px";
        box.style.width = rect.width + "px";
    }

    // Posisikan kotak ke menu pertama saat halaman dimuat
    document.addEventListener("DOMContentLoaded", function() {
        moveBox(document.querySelector('.nav-link.active'));
    });

</script>
 
@endsection

