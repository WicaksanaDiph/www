@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="mb-0">Edit Karyawan</h5>
    </div>
    <div class="card-body">
        <form action="{{ url('karyawan/update/' . $karyawan->kode) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label>Kode</label>
                <input type="text" name="kode" value="{{ $karyawan->kode }}" class="form-control" readonly>
            </div>
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="nama" value="{{ $karyawan->nama }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required>{{ $karyawan->alamat }}</textarea>
            </div>
            <div class="mb-3">
                <label>Telp</label>
                <input type="text" name="telp" value="{{ $karyawan->telp }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ $karyawan->tanggal_lahir }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Pendidikan</label>
                <select name="pendidikan" class="form-select" required>
                    <option value="SMA/SMK" {{ $karyawan->pendidikan == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                    <option value="D3" {{ $karyawan->pendidikan == 'D3' ? 'selected' : '' }}>D3</option>
                    <option value="S1" {{ $karyawan->pendidikan == 'S1' ? 'selected' : '' }}>S1</option>
                    <option value="S2" {{ $karyawan->pendidikan == 'S2' ? 'selected' : '' }}>S2</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ url('karyawan') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection