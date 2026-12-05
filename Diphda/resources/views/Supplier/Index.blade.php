@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Supplier</h5>
        <a href="{{ url('supplier/create') }}" class="btn btn-primary btn-sm">+ Tambah Supplier</a>
    </div>
    <div class="card-body">
        <input type="text" id="searchInput" class="form-control mb-3" placeholder="Cari data supplier (jQuery filter)...">

        <table class="table table-bordered table-striped" id="dataTable">
            <thead class="table-dark">
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Telp</th>
                    <th>Perusahaan</th>
                    <th>Keterangan</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($supplier as $s)
                <tr>
                    <td>{{ $s->kode }}</td>
                    <td>{{ $s->nama }}</td>
                    <td>{{ $s->alamat }}</td>
                    <td>{{ $s->telp }}</td>
                    <td>{{ $s->perusahaan }}</td>
                    <td>{{ $s->keterangan }}</td>
                    <td>
                        <a href="{{ url('supplier/edit/' . $s->kode) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ url('supplier/delete/' . $s->kode) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data supplier.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection