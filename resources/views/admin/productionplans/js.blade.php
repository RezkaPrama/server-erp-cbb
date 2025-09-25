<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
    function tambahProduk() {
    let select = document.getElementById("inputGroupSelect01");
    let selectedOption = select.options[select.selectedIndex];
    let productName = selectedOption.text;
    let barcode = selectedOption.getAttribute("data-barcode");
    let satuan = selectedOption.getAttribute("data-satuan");
    
    if (selectedOption.value !== "") {
        alert(`Produk: ${productName}\nBarcode: ${barcode}\nSatuan: ${satuan}`);
    } else {
        alert("Silakan pilih produk terlebih dahulu.");
    }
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


    //Type Mesin
    document.getElementById("mesin").addEventListener("change", function () { 
    var selectedOption = this.options[this.selectedIndex];

    // Debug: Lihat struktur HTML dari option yang dipilih
    console.log("Debug Option:", selectedOption.outerHTML);

    if (selectedOption.value === "") return;

    var name = selectedOption.value;
    var type = selectedOption.getAttribute("data-type");
    var kapasitas = selectedOption.getAttribute("data-kapasitas");

    // Debug: Cek apakah data berhasil diambil
    console.log("Nama Mesin:", name);
    console.log("Type Mesin:", type);
    console.log("Kapasitas:", kapasitas);

    // Handle jika data tidak ada atau undefined
    if (!type || type === "null" || type === "undefined") type = "Data Tidak Diketahui";
    if (!kapasitas || kapasitas === "null" || kapasitas === "undefined") kapasitas = "Data Tidak Diketahui";

    // Cek apakah mesin sudah ada dalam tabel untuk menghindari duplikasi
    var existingRows = document.querySelectorAll("#mesinTable tr");
    for (var i = 0; i < existingRows.length; i++) {
        if (existingRows[i].querySelector("td:first-child").innerText === name) {
            alert("Mesin sudah ada di tabel!");
            return;
        }
    }

    // Tambahkan baris baru ke tabel
    var newRow = document.createElement("tr");
    newRow.innerHTML = `
        <td style="text-align: center; vertical-align: middle;">${name}</td>
        <td style="text-align: center; width: 120px;">
        <input type="text" name="pic_mesin" value="{{ old('pic_mesin') }}"
        class="form-control harga-satuan text-center" style="width: 200px;">
        </td>
        <td style="text-align: center; vertical-align: middle;">${type}</td>
        <td style="text-align: center; vertical-align: middle;">${kapasitas}</td>
        <td style="text-align: center; vertical-align: middle;">${kapasitas}</td>
                <td style="text-align: center; vertical-align: middle;">${kapasitas}</td>


        <td style="text-align: center; vertical-align: middle;">
            <button class="btn btn-danger btn-sm remove-btn">
                <i class="fas fa-trash"></i> 
            </button>
        </td>
    `;

    document.getElementById("mesinTable").appendChild(newRow);

    // Tambahkan event listener ke tombol hapus
    newRow.querySelector(".remove-btn").addEventListener("click", function () {
        newRow.remove();
    });
    });
    //Produk
    $(document).ready(function () {
    $("#name").change(function () {
        var selectedOption = $(this).find(":selected");

        if (selectedOption.val() === "") return;

        var name = selectedOption.val();
        var id = selectedOption.data("id");
        var barcode = selectedOption.data("barcode");
        var quantity = selectedOption.data("quantity");

        var color = selectedOption.data("color") || "N/A";
        var size = selectedOption.data("size") || "N/A";
        var uom = selectedOption.data("uom") || "N/A";
        var price_per_unit = selectedOption.data("price_per_unit") || "N/A";

        // **Cek apakah produk sudah ada dalam tabel produkDetailTable**
        if ($(`#produkDetailTable tr[data-id='${id}']`).length > 0) {
            alert("Produk sudah ada dalam tabel!");
            return;
        }

        // **Tambahkan ke produkDetailTable (Tabel 1 - Produk Utama)**
        var newRowDetail = `
            <tr data-id="${id}">
                <td style="text-align: center;">${name}</td>
                <td style="text-align: center;">${barcode}</td>
                <!--Kode-->
                <td style="text-align: center; width: 120px;">
                    <input type="number" name="quantity" value="{{ old('quantity') }}" class="form-control harga-satuan text-center" style="width: 100px;">
                </td>
                <!--Catatan-->
                <td style="text-align: center; width: 120px;">
                    <input type="text" name="notes" value="{{ old('notes') }}" class="form-control total-harga text-center" readonly style="width: 200px;">
                </td>
                <td style="text-align: center;">
                    <button class="btn btn-danger btn-sm" onclick="removeRow('${id}')">
                        <i class="fas fa-trash"></i> 
                    </button>
                </td>
            </tr>
        `;
        $("#produkDetailTable").append(newRowDetail); // Gunakan .append() agar data bertambah

        // **Ambil data dari m_bom_items dan tambahkan ke produkTable**
        fetch(`/get-bom-items/${id}`)
            .then(response => response.json())
            .then(data => {
                console.log("Data BOM Items:", data); // <-- Tambahkan log ini!

                $("#produkTable").empty(); // Kosongkan sebelum menambahkan data baru

                data.forEach(item => {
                    var newRowProduk = `
                        <tr data-id="${item.id}">
                            <td style="text-align: center;">${item.name}</td>
                            <td style="text-align: center;">${item.color}</td>
                            <td style="text-align: center;">${item.size}</td>
                            <td style="text-align: center;">${item.quantity}</td>
                            <td style="text-align: center;">${item.uom}</td>
                            <td style="text-align: center;">${item.total_price}</td>
                            <td style="text-align: center;">
                                <button class="btn btn-danger btn-sm" onclick="removeRow('${item.id}')">
                                    <i class="fas fa-trash"></i> 
                                </button>
                            </td>
                        </tr>
                    `;
                    $("#produkTable").append(newRowProduk);
                });
            })
            .catch(error => console.error("Error fetching BOM Items:", error));
        // **Ambil data proses dari m_bom_process dan tambahkan ke produkProsesTable**
        fetchBOMProcess(name, id);

        // **Nonaktifkan dropdown setelah memilih produk**
        $("#name").prop("disabled", true);
    });

    // **Fungsi untuk mengambil data proses dari m_bom_process**
    function fetchBOMProcess(productName, productId) {
        fetch('/get-bom-process', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ name: productName })
        })
        .then(response => response.json())
        .then(data => {
            if (!data.processes || data.processes.length === 0) {
                alert("Data proses tidak ditemukan!");
                return;
            }

            $("#produkProsesTable").empty(); // Kosongkan isi tabel sebelum menambahkan data baru
            data.processes.forEach(process => {
                var newRow = `
                    <tr data-id="${productId}">
                        <td style="text-align: center;">${process.name}</td>
                        <td style="text-align: center;">
                            <button class="btn btn-danger btn-sm" onclick="removeRow('${productId}')">
                                <i class="fas fa-trash"></i> 
                            </button>
                        </td>
                    </tr>
                `;
                $("#produkProsesTable").append(newRow);
            });
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Terjadi kesalahan saat mengambil data proses!");
        });
    }

    // **Fungsi untuk menghapus produk dari semua tabel**
    window.removeRow = function (id) {
        $(`tr[data-id='${id}']`).remove();

        // Jika semua produk telah dihapus, aktifkan kembali dropdown
        if ($("#produkDetailTable tr").length === 0) {
            $("#name").prop("disabled", false);
        }
    };
});



</script>