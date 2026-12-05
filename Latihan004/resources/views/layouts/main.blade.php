<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <!-- @@yield menyediakan tempat ('placeholder') yang nantinya akan diisi secara dinamis oleh child view -->
    <title>@yield('title') - Toko Kita</title>

    <style>
        /* Base styling untuk halaman */
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f6f9;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #dee2e6;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #343a40;
            color: white;
        }

        .text-danger {
            color: #dc3545;
            font-weight: bold;
        }

        .badge-success {
            background: #198754;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
        }

        .badge-secondary {
            background: #6c757d;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
        }

        .nav-buttons {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .nav-buttons a {
            padding: 10px 15px;
            background-color: #0d6efd;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: background-color 0.2s;
        }

        .nav-buttons a:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="nav-buttons">
            <a href="{{ url('/katalog') }}">Item</a>
            <a href="{{ url('/karyawan') }}">Karyawan</a>
            <a href="{{ url('/supplier') }}">Supplier</a>
            <a href="{{ url('/pratikum') }}">Pratikum</a>
        </div>

        <!-- Konten spesifik dari child view (seperti tabel, form, dll) akan masuk di titik ini -->
        @yield('content')
    </div>
</body>

</html>