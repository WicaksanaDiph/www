<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Penjualan & Pembelian Diphy's</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }

        .kotak-utama {
            background-color: white;
            border-radius: 15px;
            border: 2px dashed #6c757d;
            padding: 30px;
            margin-top: 20px;
            margin-bottom: 50px;
        }

        /* Agar input readonly terlihat berbeda (abu-abu terang) */
        input[readonly] {
            background-color: #e9ecef;
        }
        
        /* Modifikasi kursor untuk tombol navigasi */
        .nav-btn {
            cursor: pointer;
        }

        .navbar-nav .nav-link.active, .navbar-nav .nav-link.show {
            color: red!important;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand bg-white text-dark px-3 rounded fw-bold" href="#">Diphy's</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-3">
                    <li class="nav-item">
                        <a class="nav-link nav-btn active btn btn-outline-light px-3 me-2 border-0" id="btn-dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-btn btn btn-outline-light px-3 me-2 border-0" id="btn-produk">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-btn btn btn-outline-light px-3 me-2 border-0" id="btn-penjualan">Penjualan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-btn btn btn-outline-light px-3 border-0" id="btn-pembelian">Pembelian</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container kotak-utama" id="isi">
        </div>

    <script>
        $(document).ready(function () {
            // --- 1. LOAD HALAMAN PERTAMA KALI (DEFAULT) ---
            // Saat website dibuka, otomatis muat dashboard.php ke dalam div #isi
            $("#isi").load('dashboard.php');

            // --- 2. FUNGSI KLIK NAVIGASI ---
            // Ketika tombol Dashboard diklik
            $("#btn-dashboard").on("click", function () {
                $("#isi").load('dashboard.php');
                aturWarnaTombol(this);
            });

            // Ketika tombol produk diklik
            $("#btn-produk").on("click", function () {
                $("#isi").load('produk.php');
                aturWarnaTombol(this);
            });

            // Ketika tombol Penjualan diklik
            $("#btn-penjualan").on("click", function () {
                $("#isi").load('penjualan.php');
                aturWarnaTombol(this);
            });

            // Ketika tombol Pembelian diklik
            $("#btn-pembelian").on("click", function () {
                $("#isi").load('pembelian.php');
                aturWarnaTombol(this);
            });

            // Fungsi tambahan agar tombol yang aktif terlihat lebih terang
            function aturWarnaTombol(elemenAktif) {
                $(".nav-btn").removeClass("active");
                $(elemenAktif).addClass("active");
            }
        });
    </script>
</body>

</html>