@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Tambah Supplier</h5>
    </div>
    <div class="card-body">
        <form action="{{ url('supplier/store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label>Kode</label>
                <input type="text" name="kode" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="mb-3">
                <label>Telp</label>
                <input type="text" name="telp" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Perusahaan</label>
                <input type="text" name="perusahaan" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="{{ url('supplier') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection