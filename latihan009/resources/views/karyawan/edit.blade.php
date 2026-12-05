<!DOCTYPE html>
<html>
<head><title>Edit Karyawan</title></head>
<body>
    <h1>Edit Karyawan</h1>
    <form action="{{ route('karyawan.update', $karyawan) }}" method="POST">
        @csrf
        @method('PUT')
        <p><input type="text" name="kode" value="{{ old('kode', $karyawan->kode) }}" required></p>
        <p><input type="text" name="nama" value="{{ old('nama', $karyawan->nama) }}" required></p>
        <p><textarea name="alamat" required>{{ old('alamat', $karyawan->alamat) }}</textarea></p>
        <p><input type="text" name="no_telpon" value="{{ old('no_telpon', $karyawan->no_telpon) }}" required></p>
        <p><input type="text" name="jabatan" value="{{ old('jabatan', $karyawan->jabatan) }}" required></p>
        <button type="submit">Update</button>
    </form>
</body>
</html>