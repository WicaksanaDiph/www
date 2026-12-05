@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Edit Supplier</h5>
    </div>
    <div class="card-body">
        <form action="{{ url('supplier/update/' . $supplier->kode) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Kode</label>
                <input type="text" name="kode" value="{{ $supplier->kode }}" class="form-control" readonly>
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" value="{{ $supplier->nama }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required>{{ $supplier->alamat }}</textarea>
            </div>
            <div class="mb-3">
                <label>Telp</label>
                <input type="text" name="telp" value="{{ $supplier->telp }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Perusahaan</label>
                <input type="text" name="perusahaan" value="{{ $supplier->perusahaan }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control">{{ $supplier->keterangan }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url('supplier') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection