<!-- 1. Mengambil template dari main.blade.php -->
@extends('layouts.main')

@section('title', 'Katalog Item Penjualan')

<!-- 2. Semua isi di dalam section 'content' ini akan dimasukkan ke @yield('content') di main layout -->
@section('content')

    <!-- Menampilkan variabel kategori dari controller -->
    <h2>Katalog Item: {{ $kategori }}</h2>

    <!-- 3. Memanggil komponen alert.blade.php -->
    <x-alert type="warning">
        <strong>Perhatian!</strong> Harap periksa ketersediaan stok sebelum memproses pesanan.
    </x-alert>

    <!-- 4. Membangun Tabel Data -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Item</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <!-- Mulai perulangan data -->
            @forelse($items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>

                    <!-- Pengecekan stok -->
                    <td>
                        @if($item['stok'] == 0)
                            <span class="text-danger">Habis</span>
                        @else
                            {{ $item['stok'] }} unit
                        @endif
                    </td>

                    <!-- Pengecekan status aktif menggunakan ternary operator untuk class dan teks -->
                    <td>
                        <span class="{{ $item['is_active'] ? 'badge-success' : 'badge-secondary' }}">
                            {{ $item['is_active'] ? 'Aktif' : 'Non-Aktif' }}
                        </span>
                    </td>
                </tr>
            @empty
                <!-- Tampil jika array $items kosong -->
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data item dalam katalog ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <p><strong>Total Jenis Item:</strong> {{ count($items) }}</p>
    </div>

@endsection