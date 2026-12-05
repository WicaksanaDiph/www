@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Karyawan</h5>
        <a href="{{ url('karyawan/create') }}" class="btn btn-primary btn-sm">+ Tambah Karyawan</a>
    </div>
    <div class="card-body">
        <input type="text" id="searchInput" class="form-control mb-3" placeholder="Cari data karyawan (jQuery filter)...">

        <table class="table table-bordered table-striped" id="dataTable">
            <thead class="table-dark">
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Telp</th>
                    <th>Tanggal Lahir</th>
                    <th>Pendidikan</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($karyawan as $k)
                <tr>
                    <td>{{ $k->kode }}</td>
                    <td>{{ $k->nama }}</td>
                    <td>{{ $k->alamat }}</td>
                    <td>{{ $k->telp }}</td>
                    <td>{{ $k->tanggal_lahir }}</td>
                    <td>{{ $k->pendidikan }}</td>
                    <td>
                        <a href="{{ url('karyawan/edit/' . $k->kode) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('karyawan/delete/' . $k->kode) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data karyawan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection