@extends('layouts.main')

@section('title', 'Data Karyawan')

@section('content')

    <h2>{{ $kategori }}</h2>

    <x-alert type="info">
        <strong>Informasi!</strong> Data karyawan bersifat rahasia dan hanya untuk keperluan internal.
    </x-alert>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Karyawan</th>
                <th>Gaji Pokok</th>
                <th>Lama Bekerja</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($karyawans as $karyawan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $karyawan['nama'] }}</td>
                    <td>Rp {{ number_format($karyawan['gaji'], 0, ',', '.') }}</td>

                    <td>
                        @if($karyawan['lama_kerja'] == 0)
                            <span class="text-danger">Karyawan Baru</span>
                        @else
                            {{ $karyawan['lama_kerja'] }} tahun
                        @endif
                    </td>

                    <td>
                        <span class="{{ $karyawan['is_active'] ? 'badge-success' : 'badge-secondary' }}">
                            {{ $karyawan['is_active'] ? 'Aktif' : 'Non-Aktif' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Tidak ada data karyawan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        <p><strong>Total Karyawan:</strong> {{ count($karyawans) }}</p>
    </div>

@endsection
