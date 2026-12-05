<?php include "koneksi.php"; ?>
<h4 class="mb-4 fw-bold">Menu Penjualan</h4>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Menu Penjualan (Input Transaksi Baru)</h4>
    <button type="button" class="btn btn-secondary btn-sm" id="btnKembaliKeList">← Kembali ke Riwayat</button>
</div>

<div class="row mb-3">
    <label class="col-sm-2 col-form-label">Tanggal</label>
    <div class="col-sm-3">
        <input type="date" class="form-control" id="tanggal">
    </div>
</div>
<div class="row mb-3">
    <label class="col-sm-2 col-form-label">Nama Konsumen</label>
    <div class="col-sm-4">
        <input type="text" class="form-control" id="konsumen">
    </div>
</div>
<div class="row mb-3">
    <label class="col-sm-2 col-form-label">No. Handphone</label>
    <div class="col-sm-4">
        <input type="number" class="form-control" id="telp">
    </div>
</div>
<div class="row mb-4">
    <label class="col-sm-2 col-form-label">Keterangan</label>
    <div class="col-sm-6">
        <input type="text" class="form-control" id="keterangan">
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
        <input type="text" class="form-control" id="kode" readonly placeholder="Klik Pilih Barang">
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
        <label class="form-label small">Harga :</label>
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
    <thead class="table-dark">
        <tr>
            <th>Action</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Harga</th>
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
            <label class="col-sm-5 col-form-label text-end fw-bold">Total Harga (Rp) :</label>
            <div class="col-sm-7">
                <input type="text" class="form-control text-end" id="displayTotal" value="0" readonly>
            </div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-5 col-form-label text-end fw-bold">Diskon (%) :</label>
            <div class="col-sm-7 d-flex gap-2">
                <input type="number" class="form-control text-center" id="inputDiskon" value="0" min="0" max="100" style="width: 80px;">
                <input type="text" class="form-control text-end" id="hasilDiskon" value="0" readonly title="Nominal Potongan">
            </div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-5 col-form-label text-end fw-bold text-primary">Grand Total (Rp) :</label>
            <div class="col-sm-7">
                <input type="text" class="form-control text-end text-primary fw-bold" id="displayGrandTotal" value="0" readonly>
            </div>
        </div>
        <div class="row mb-2 mt-4">
            <label class="col-sm-5 col-form-label text-end fw-bold">Bayar (Rp) :</label>
            <div class="col-sm-7">
                <input type="number" class="form-control text-end" id="inputBayar" value="0">
            </div>
        </div>
        <div class="row mb-2">
            <label class="col-sm-5 col-form-label text-end fw-bold">Kembalian (Rp) :</label>
            <div class="col-sm-7">
                <input type="text" class="form-control text-end" id="displayKembali" value="0" readonly>
            </div>
        </div>
        <hr class="mt-4">
        <div class="row">
            <div class="col-12 text-end">
                <button type="button" class="btn btn-primary btn-lg px-5 fw-bold" id="btnSimpanTransaksi">SIMPAN TRANSAKSI</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="masteritem" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title">Pilih Data Barang</h5>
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
                            <th>Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        // Menarik data barang asli dari database untuk kasir
                        $sql_item = "SELECT * FROM items ORDER BY nama ASC";
                        $result_item = $conn->query($sql_item);
                        
                        if ($result_item && $result_item->num_rows > 0) {
                            while ($row_item = $result_item->fetch_assoc()) {
                                ?>
                                <tr>
                                    <td>
                                        <button class="btn btn-sm btn-success" data-bs-dismiss="modal" 
                                                onclick="memilih('<?php echo $row_item['kode']; ?>','<?php echo htmlspecialchars($row_item['nama']); ?>','<?php echo $row_item['hjual']; ?>','<?php echo htmlspecialchars($row_item['satuan']); ?>')">
                                            Pilih
                                        </button>
                                    </td>
                                    <td><?php echo $row_item['kode']; ?></td>
                                    <td><?php echo htmlspecialchars($row_item['nama']); ?></td>
                                    <td><?php echo htmlspecialchars($row_item['satuan']); ?></td>
                                    <td>Rp <?php echo number_format($row_item['hjual'], 0, ',', '.'); ?></td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="5" class="text-center text-muted py-3">Belum ada data produk di Master. Isi menu Produk terlebih dahulu!</td></tr>';
                        }
                        ?>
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
    $('#tanggal').val(today);

    // --- 2. FUNGSI DIPANGGIL SAAT KLIK TOMBOL "PILIH" DI MODAL ---
    function memilih(kode, nama, harga, satuan) {
        $("#kode").val(kode);
        $("#nama").val(nama);
        $("#harga").val(harga);
        $("#satuan").val(satuan);
        
        // Reset qty jadi 1, dan subtotal sama dengan harga
        $("#qty").val(1);
        $("#subtotal").val(harga * 1);
    }

    // --- 3. FUNGSI MENGHITUNG TOTAL SEMUA BARANG DI TABEL ---
    function hitungTotal() {
        let total = 0;
        // Loop setiap baris di tabel
        $("#tabledata tr").each(function () {
            // Ambil text dari kolom index ke-6 (Subtotal), ubah ke angka
            let subtotal = parseFloat($(this).find("td").eq(6).text()) || 0;
            total += subtotal;
        });
        $("#displayTotal").val(total); // Tampilkan di kotak Total

        hitungPembayaran(); // Panggil fungsi hitung diskon & kembalian
    }

    // --- 4. FUNGSI MENGHITUNG DISKON DAN KEMBALIAN ---
    function hitungPembayaran() {
        let total = parseFloat($("#displayTotal").val()) || 0;
        let persenDiskon = parseFloat($("#inputDiskon").val()) || 0;
        
        // Hitung nominal potongan diskon
        let nominalDiskon = (total * persenDiskon) / 100;
        $("#hasilDiskon").val(nominalDiskon); // Tampilkan info potongan
        
        // Hitung Grand Total
        let grandTotal = total - nominalDiskon;
        $("#displayGrandTotal").val(grandTotal);

        // Hitung Kembalian
        let bayar = parseFloat($("#inputBayar").val()) || 0;
        let kembali = bayar - grandTotal;
        
        // Jika belum bayar, jangan tampilkan minus
        if (kembali < 0 || bayar === 0) {
            $("#displayKembali").val(0);
        } else {
            $("#displayKembali").val(kembali);
        }
    }

    $(document).ready(function () {
        // Logika agar tombol kembali bisa me-load list riwayat penjualan kembali
        $("#btnKembaliKeList").click(function() {
            $("#isi").load('penjualan.php');
        });

        // --- 5. DETEKSI PERUBAHAN INPUT (QTY, DISKON, BAYAR) ---
        // Jika Qty diubah, update Subtotal satuan
        $("#qty").on("input", function () {
            let h = parseFloat($("#harga").val()) || 0;
            let q = parseFloat($(this).val()) || 0;
            $("#subtotal").val(h * q);
        });

        // Jika form diskon atau bayar diubah, hitung ulang
        $("#inputDiskon, #inputBayar").on("input", function () {
            hitungPembayaran();
        });

        // --- 6. LOGIKA TOMBOL TAMBAH KE TABEL ---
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

            // Tempelkan elemen TR (Baris) baru ke dalam Tbody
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

            // Kosongkan form kembali
            $("#kode, #nama, #harga, #satuan, #subtotal").val("");
            $("#qty").val(1);

            hitungTotal();
        });

        // --- 7. LOGIKA TOMBOL HAPUS (DYNAMIC ELEMENT) ---
        $("#tabledata").on("click", ".rem", function () {
            // Cari baris terdekat (TR) dari tombol yang diklik, lalu hapus
            $(this).closest('tr').remove();
            hitungTotal(); // Kalkulasi ulang setelah dihapus
        });
        // --- 8. LOGIKA TOMBOL SIMPAN TRANSAKSI ---
        $("#btnSimpanTransaksi").click(function () {
            // Ambil data dari form informasi pelanggan
            let tgl = $("#tanggal").val();
            let konsumen = $("#konsumen").val();
            let telp = $("#telp").val();
            let ket = $("#keterangan").val();

            // Ambil data kalkulasi uang
            let total = parseFloat($("#displayTotal").val()) || 0;
            let diskon = parseFloat($("#hasilDiskon").val()) || 0;
            let grandtotal = parseFloat($("#displayGrandTotal").val()) || 0;
            let bayar = parseFloat($("#inputBayar").val()) || 0;
            let kembali = parseFloat($("#displayKembali").val()) || 0;

            // Validasi: Cegah simpan jika keranjang kosong atau uang kurang
            if (total === 0) {
                alert("Keranjang masih kosong!");
                return;
            }
            if (bayar < grandtotal) {
                alert("Nominal pembayaran kurang dari Grand Total!");
                return;
            }

            // Kumpulkan SEMUA data barang dari dalam tabel HTML menjadi Array
            let keranjangBelanja = [];
            $("#tabledata tr").each(function () {
                let item = {
                    kode: $(this).find("td").eq(1).text(),
                    nama: $(this).find("td").eq(2).text(),
                    harga: parseFloat($(this).find("td").eq(3).text()),
                    qty: parseInt($(this).find("td").eq(4).text()),
                    satuan: $(this).find("td").eq(5).text(),
                    subtotal: parseFloat($(this).find("td").eq(6).text())
                };
                keranjangBelanja.push(item);
            });

            // Kirim paket data raksasa ini via AJAX ke server PHP
            $.ajax({
                url: 'proses_simpan_pj.php',
                type: 'POST',
                data: {
                    tgl: tgl,
                    konsumen: konsumen,
                    telp: telp,
                    ket: ket,
                    total: total,
                    diskon: diskon,
                    grandtotal: grandtotal,
                    bayar: bayar,
                    kembali: kembali,
                    keranjang: keranjangBelanja // Kirim array jQuery ke PHP
                },
                success: function (response) {
                    alert(response); // Munculkan pop-up sukses dari PHP
                    $("#isi").load('penjualan.php'); // Otomatis kembali ke riwayat
                },
                error: function () {
                    alert("Terjadi kesalahan jaringan saat menyimpan data!");
                }
            });
        });
    }); 
</script>