<!--Style-->
<style>
    /* Warna dan garis pada judul tabel */
    .table thead th {
        background-color: #007bff !important; /* Warna biru */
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