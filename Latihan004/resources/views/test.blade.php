<!DOCTYPE html>
<html>
<head>
    <title>Test Data Dummy</title>
</head>
<body>

    <!-- Menampilkan variabel string sederhana -->
    <h1>Kategori: {{ $kategori }}</h1>
    <hr>

    <h3>Daftar Item:</h3>
    <ul>
        <!-- Looping data array sederhana tanpa tabel -->
        @forelse($items as $item)
            <li>
                <strong>{{ $item['nama'] }}</strong> 
                | Harga: Rp {{ $item['harga'] }}
                | Stok: 
            <!-- Jika stok 0 maka habis, else = unit -->
                {{ $item['stok'] == 0 ? 'Habis (0)' : $item['stok'] . ' unit' }}
            </li>
        @empty
            <li>Waduh, datanya kosong nih!</li>
        @endforelse
    </ul>

</body>
</html>