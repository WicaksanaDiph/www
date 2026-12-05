@extends('layouts.main')

@section('title', 'Katalog Pratikum')

@section('content')

    <h2>{{ $kategori }}</h2>

    <x-alert type="info">
        <strong>Informasi!</strong> Pendaftaran praktikum dibuka setiap awal semester.
    </x-alert>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Diskon</th>
                <th>Harga Bersih</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pratikums as $pratikum)
                @php
                    // Menghitung harga bersih
                    $harga_bersih = $pratikum['harga'] - ($pratikum['harga'] * $pratikum['diskon'] / 100);

                    // Menentukan style untuk sel jika diskon lebih dari 19%
                    $diskon_style = $pratikum['diskon'] > 19 ? 'background-color: #dc3545; color: white; font-weight: bold;' : '';
                @endphp
                <tr style="{{ $diskon_style }}">
                    <td>{{ $pratikum['kode'] }}</td>
                    <td>{{ $pratikum['nama'] }}</td>
                    <td>{{ $pratikum['kategori'] }}</td>
                    <td>Rp {{ number_format($pratikum['harga'], 0, ',', '.') }}</td>

                    <td>
                        {{ $pratikum['diskon'] }}%
                    </td>

                    <td>Rp {{ number_format($harga_bersih, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada data pratikum.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <p><strong>Total Praktikum:</strong> {{ count($pratikums) }}</p>
    </div>

@endsection
