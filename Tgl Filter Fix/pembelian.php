<h4 class="mb-4 fw-bold">Menu Pembelian</h4>

<div class="row mb-3">
    <label class="col-sm-2 col-form-label">Tgl Datang</label>
    <div class="col-sm-3">
        <input type="date" class="form-control" id="tgl_datang">
    </div>
</div>
<div class="row mb-3">
    <label class="col-sm-2 col-form-label">Nama Perusahaan</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="supplier" placeholder="Contoh: PT. Sentosa">
    </div>
</div>
<div class="row mb-3">
    <label class="col-sm-2 col-form-label">Contact Person</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="contact_person">
    </div>
</div>
<div class="row mb-3">
    <label class="col-sm-2 col-form-label">No. Telepon</label>
    <div class="col-sm-4">
        <input type="number" class="form-control" id="telp">
    </div>
</div>
<div class="row mb-4">
    <label class="col-sm-2 col-form-label">Alamat / Keterangan</label>
    <div class="col-sm-6">
        <input type="text" class="form-control" id="alamat">
    </div>
</div>

<hr>

<div class="row mb-4 align-items-end">
    <div class="col-sm-12 mb-2">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#masteritem">
            Pilih Barang
        </button>
    </div>

    <div class="col-sm-2">
        <label class="form-label small">Kode :</label>
        <input type="text" class="form-control" id="kode" readonly placeholder="Pilih...">
    </div>
    <div class="col-sm-2">
        <label class="form-label small">Nama :</label>
        <input type="text" class="form-control" id="nama" readonly>
    </div>
    <div class="col-sm-1">
        <label class="form-label small">Satuan :</label>
        <input type="text" class="form-control" id="satuan" readonly>
    </div>
    <div class="col-sm-2">
        <label class="form-label small">Harga Beli:</label>
        <input type="number" class="form-control" id="harga" readonly>
    </div>
    <div class="col-sm-1">
        <label class="form-label small">Qty :</label>
        <input type="number" class="form-control" id="qty" min="1" value="1">
    </div>
    <div class="col-sm-2">
        <label class="form-label small">Subtotal :</label>
        <input type="number" class="form-control" id="subtotal" readonly>
    </div>
    <div class="col-sm-2">
        <button id="tambah" class="btn btn-success w-100">TAMBAH</button>
    </div>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-secondary">
        <tr>
            <th>Action</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Harga Beli</th>
            <th>Qty</th>
            <th>Satuan</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody id="tabledata">
        </tbody>
</table>

<div class="row mt-4">
    <div class="col-md-5 offset-md-7">
        <div class="row mb-2">
            <label class="col-sm-5 col-form-label text-end fw-bold">Total Tagihan :</label>
            <div class="col-sm-7">
                <input type="text" class="form-control text-end" id="displayTotal" value="0" readonly>
            </div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-5 col-form-label text-end fw-bold">Diskon Pemasok (%) :</label>
            <div class="col-sm-7 d-flex gap-2">
                <input type="number" class="form-control text-center" id="inputDiskon" value="0" min="0" max="100" style="width: 80px;">
                <input type="text" class="form-control text-end" id="hasilDiskon" value="0" readonly title="Nominal Potongan">
            </div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-5 col-form-label text-end fw-bold text-success">Grand Total (Rp) :</label>
            <div class="col-sm-7">
                <input type="text" class="form-control text-end text-success fw-bold" id="displayGrandTotal" value="0" readonly>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="masteritem" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title">Pilih Data Barang Suplai</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Aksi</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Satuan</th>
                            <th>Harga Beli</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><button class="btn btn-sm btn-primary" data-bs-dismiss="modal" onclick="memilih('p01','Kertas HVS','45000','rim')">Pilih</button></td>
                            <td>p01</td><td>Kertas HVS</td><td>rim</td><td>45000</td>
                        </tr>
                        <tr>
                            <td><button class="btn btn-sm btn-primary" data-bs-dismiss="modal" onclick="memilih('p02','Tinta Printer','75000','botol')">Pilih</button></td>
                            <td>p02</td><td>Tinta Printer</td><td>botol</td><td>75000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    // --- 1. SET TANGGAL HARI INI OTOMATIS ---
    var date = new Date();
    var today = date.getFullYear() + "-" + ("0" + (date.getMonth() + 1)).slice(-2) + "-" + ("0" + date.getDate()).slice(-2);
    $('#tgl_datang').val(today);

    // --- 2. FUNGSI DIPANGGIL SAAT KLIK TOMBOL "PILIH" DI MODAL ---
    function memilih(kode, nama, harga, satuan) {
        $("#kode").val(kode);
        $("#nama").val(nama);
        $("#harga").val(harga);
        $("#satuan").val(satuan);
        
        $("#qty").val(1);
        $("#subtotal").val(harga * 1);
    }

    // --- 3. FUNGSI MENGHITUNG TOTAL ---
    function hitungTotal() {
        let total = 0;
        $("#tabledata tr").each(function () {
            let subtotal = parseFloat($(this).find("td").eq(6).text()) || 0;
            total += subtotal;
        });
        $("#displayTotal").val(total); 
        hitungPembayaran(); 
    }

    // --- 4. FUNGSI MENGHITUNG DISKON ---
    function hitungPembayaran() {
        let total = parseFloat($("#displayTotal").val()) || 0;
        let persenDiskon = parseFloat($("#inputDiskon").val()) || 0;
        
        let nominalDiskon = (total * persenDiskon) / 100;
        $("#hasilDiskon").val(nominalDiskon);
        
        let grandTotal = total - nominalDiskon;
        $("#displayGrandTotal").val(grandTotal);
    }

    $(document).ready(function () {
        // --- 5. DETEKSI PERUBAHAN INPUT ---
        $("#qty").on("input", function () {
            let h = parseFloat($("#harga").val()) || 0;
            let q = parseFloat($(this).val()) || 0;
            $("#subtotal").val(h * q);
        });

        $("#inputDiskon").on("input", function () {
            hitungPembayaran();
        });

        // --- 6. LOGIKA TOMBOL TAMBAH ---
        $("#tambah").click(function () {
            let k = $("#kode").val();
            let n = $("#nama").val();
            let h = $("#harga").val();
            let q = $("#qty").val();
            let s = $("#satuan").val();
            let subtotal = $("#subtotal").val();

            if (k === "") {
                alert("Pilih barang terlebih dahulu!");
                return;
            }

            let barisBaru = `
                <tr>
                    <td><button class="btn btn-sm btn-danger rem">Hapus</button></td>
                    <td>${k}</td>
                    <td>${n}</td>
                    <td>${h}</td>
                    <td>${q}</td>
                    <td>${s}</td>
                    <td>${subtotal}</td>
                </tr>`;
            
            $("#tabledata").append(barisBaru);

            $("#kode, #nama, #harga, #satuan, #subtotal").val("");
            $("#qty").val(1);

            hitungTotal();
        });

        // --- 7. LOGIKA TOMBOL HAPUS ---
        $("#tabledata").on("click", ".rem", function () {
            $(this).closest('tr').remove();
            hitungTotal(); 
        });
    }); 
</script>