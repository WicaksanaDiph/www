<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UTS Web Lanjut</title>
    <!-- Bootstrap 5 CSS Offline -->
    <link href="{{ url('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('karyawan') }}">UTS Web Lanjut</a>
        <div class="navbar-nav">
            <a class="nav-link {{ request()->is('karyawan*') ? 'active' : '' }}" href="{{ url('karyawan') }}">Menu Karyawan</a>
            <a class="nav-link {{ request()->is('supplier*') ? 'active' : '' }}" href="{{ url('supplier') }}">Menu Supplier</a>
        </div>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<!-- jQuery & Bootstrap JS Offline -->
<script src="{{ url('public/assets/js/jquery-4.0.0.min.js') }}"></script>
<script src="{{ url('public/assets/js/bootstrap.bundle.min.js') }}"></script>

<script>
    $(document).ready(function() {
        // jQuery Live Search pada tabel
        $("#searchInput").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#dataTable tbody tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // jQuery Konfirmasi Delete
        $(".btn-hapus").on("click", function(e) {
            if (!confirm("Yakin ingin menghapus data ini?")) {
                e.preventDefault();
            }
        });
    });
</script>
</body>
</html>