<!DOCTYPE html>
<html>

<head>
    <title>Daftar Karyawan</title>
</head>

<body>
    <h1>Daftar Karyawan</h1>
    <a href="{{ route('karyawan.create') }}">+ Tambah Karyawan</a>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No. Telpon</th>
                <th>Jabatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($karyawans as $karyawan)
                <tr>
                    <td>{{ $karyawan->kode }}</td>
                    <td>{{ $karyawan->nama }}</td>
                    <td>{{ $karyawan->alamat }}</td>
                    <td>{{ $karyawan->no_telpon }}</td>
                    <td>{{ $karyawan->jabatan }}</td>
                    <td>
                        <a href="{{ route('karyawan.edit', $karyawan) }}">Edit</a>
                        <form action="{{ route('karyawan.destroy', $karyawan) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus karyawan ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $karyawans->links() }}
</body>

</html>