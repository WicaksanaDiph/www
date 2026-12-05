<!DOCTYPE html>
<html>
<head><title>Tambah Karyawan</title></head>
<body>
    <h1>Tambah Karyawan</h1>
    <form action="{{ route('karyawan.store') }}" method="POST">
        @csrf
        <p><input type="text" name="kode" placeholder="Kode" value="{{ old('kode') }}" required></p>
        <p><input type="text" name="nama" placeholder="Nama" value="{{ old('nama') }}" required></p>
        <p><textarea name="alamat" placeholder="Alamat" required>{{ old('alamat') }}</textarea></p>
        <p><input type="text" name="no_telpon" placeholder="No. Telpon" value="{{ old('no_telpon') }}" required></p>
        <p><input type="text" name="jabatan" placeholder="Jabatan" value="{{ old('jabatan') }}" required></p>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>