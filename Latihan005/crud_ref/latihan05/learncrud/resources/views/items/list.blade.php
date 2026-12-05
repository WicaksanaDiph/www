@extends('main')

@section('title', 'Daftar Item')
@section('content')
    <div class="container py-4">
        <div class="container">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tambahModal">Create</button>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="itemsTable" class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Action</th>
                            <th class="px-4">Kode</th>
                            <th>Nama</th>
                            <th>Satuan</th>
                            <th>Harga Jual</th>
                            <th>Harga Beli</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td class="px-4">{{ $loop->iteration }}</td>
                                <td>
                                    <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#ubahModal"
                                        onclick="fill(@js($item['kode']), @js($item['nama']), @js($item['satuan']), @js($item['harga_jual']), @js($item['harga_beli']))">
                                        Ubah
                                    </button>
                                </td>
                                <td><span class="fw-semibold">{{ $item['kode'] }}</span></td>
                                <td>{{ $item['nama'] }}</td>
                                <td>{{ $item['satuan'] }}</td>
                                <td data-order="{{ $item['harga_jual'] }}">Rp{{ $item['harga_jual'] }}</td>
                                <td data-order="{{ $item['harga_beli'] }}">Rp{{ $item['harga_beli'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal" id="tambahModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Produk</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">

                    <form>
                        <div class="form-group">
                            <label for="email">Kode :</label>
                            <input type="text" class="form-control" id="kode">
                        </div>
                        <div class="form-group">
                            <label for="pwd">Nama :</label>
                            <input type="text" class="form-control" id="nama">
                        </div>
                        <div class="form-group">
                            <label for="pwd">Satuan :</label>
                            <input type="text" class="form-control" id="satuan">
                        </div>
                        <div class="form-group">
                            <label for="pwd">Harga Jual :</label>
                            <input type="text" class="form-control" id="hargajual">
                        </div>
                        <div class="form-group">
                            <label for="pwd">Harga Beli :</label>
                            <input type="text" class="form-control" id="hargabeli">
                        </div>
                    </form>
                </div>
                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" id="add">Tambah</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal" id="ubahModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Ubah Produk</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">

                    <form>
                        <div class="form-group">
                            <label for="email">Kode :</label>
                            <input type="text" class="form-control" id="kodeEdit" readonly>
                        </div>
                        <div class="form-group">
                            <label for="pwd">Nama :</label>
                            <input type="text" class="form-control" id="namaEdit">
                        </div>
                        <div class="form-group">
                            <label for="pwd">Satuan :</label>
                            <input type="text" class="form-control" id="satuanEdit">
                        </div>
                        <div class="form-group">
                            <label for="pwd">Harga Jual :</label>
                            <input type="text" class="form-control" id="hargajualEdit">
                        </div>
                        <div class="form-group">
                            <label for="pwd">Harga Beli :</label>
                            <input type="text" class="form-control" id="hargabeliEdit">
                        </div>
                    </form>

                    <!-- Modal footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" id="update">Update</button>
                        <button type="button" class="btn btn-danger" id="delete">Delete</button>
                        <button type="button" class="btn btn-success" data-bs-dismiss="modal">Close</button>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        function fill(kode, nama, satuan, hargajual, hargabeli) {
            $("#kodeEdit").val(kode);
            $("#namaEdit").val(nama);
            $("#satuanEdit").val(satuan);
            $("#hargajualEdit").val(hargajual);
            $("#hargabeliEdit").val(hargabeli);
        };
        $(document).ready(function () {
            $('#itemsTable').DataTable({
                order: [[2, 'asc']],
                columnDefs: [
                    { orderable: false, searchable: false, targets: [0, 1] }
                ],
                language: { emptyTable: 'Belum ada data item.' }
            });

            $("#add").on("click", function () {
                if (!confirm("Apakah anda yakin untuk menambahkan item ini ?")) return;
                var formData = new FormData();
                formData.append('kode', $("#kode").val());
                formData.append('nama', $("#nama").val());
                formData.append('satuan', $("#satuan").val());
                formData.append('harga_jual', $("#hargajual").val());
                formData.append('harga_beli', $("#hargabeli").val());
                var csrfToken = $('meta[name="csrf-token"]').attr('content');
                formData.append('_token', csrfToken);
                $.ajax({
                    url: "/items",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: "json",
                    success: function () {
                        location.reload();
                    },
                    error: function (xhr) {
                        console.log(xhr.status, xhr.responseJSON);
                        alert("Gagal menambah, kemungkinan kode duplikat");
                    }
                });
            });
            $("#update").on("click", function () {
                if (!confirm("Apakah anda yakin untuk mengubah item ini ?")) return;
                var formData = new FormData();
                formData.append('_method', 'PUT');
                formData.append('nama', $("#namaEdit").val());
                formData.append('satuan', $("#satuanEdit").val());
                formData.append('harga_jual', $("#hargajualEdit").val());
                formData.append('harga_beli', $("#hargabeliEdit").val());
                var csrfToken = $('meta[name="csrf-token"]').attr('content');
                formData.append('_token', csrfToken);
                $.ajax({
                    url: "/items/" + $("#kodeEdit").val(),
                    type: "PUT",
                    dataType: "json",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function () {
                        location.reload();
                    },
                    error: function () {
                        alert("Gagal mengubah item");
                    }
                });
            });

            $("#delete").on("click", function () {
                if (!confirm("Apakah anda yakin untuk menghapus item ini ?")) return;
                var csrfToken = $('meta[name="csrf-token"]').attr('content');
                formData.append('_token', csrfToken);
                $.ajax({
                    url: "/items/" + $("#kodeEdit").val(),
                    type: "DELETE",
                    dataType: "json",
                    success: function () {
                        location.reload();
                    },
                    error: function () {
                        alert("Gagal menghapus item");
                    }
                });
            });
        });
    </script>
@endsection