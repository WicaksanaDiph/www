@extends('layouts.main')

@section('title', 'Data Supplier')

@section('content')

    <h2>{{ $kategori }}</h2>

    <x-alert type="success">
        <strong>Pemberitahuan!</strong> Pembayaran kepada supplier dilakukan setiap akhir bulan.
    </x-alert>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Supplier</th>
                <th>Total Tagihan</th>
                <th>Jumlah Barang</th>
                <th>Status Kemitraan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $supplier['nama'] }}</td>
                    <td>Rp {{ number_format($supplier['tagihan'], 0, ',', '.') }}</td>

                    <td>
                        @if($supplier['jumlah_barang'] == 0)
                            <span class="text-danger">Kosong</span>
                        @else
                            {{ $supplier['jumlah_barang'] }} pcs
                        @endif
                    </td>

                    <td>
                        <span class="{{ $supplier['is_active'] ? 'badge-success' : 'badge-secondary' }}">
                            {{ $supplier['is_active'] ? 'Aktif' : 'Putus Kontrak' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data supplier.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <p><strong>Total Supplier:</strong> {{ count($suppliers) }}</p>
    </div>

@endsection
