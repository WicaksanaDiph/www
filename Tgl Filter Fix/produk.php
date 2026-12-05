<?php
include "koneksi.php";

// ==========================================
// KODE BACKEND: MENANGANI AKSI CRUD
// ==========================================
if (isset($_POST['aksi'])) {
    $aksi = $_POST['aksi'];
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $satuan = $_POST['satuan'];
    $hbeli = $_POST['hbeli'];
    $hjual = $_POST['hjual'];

    if ($aksi == "simpan") {
        // Query Create (Tambah Data)
        $sql = "INSERT INTO items (kode, nama, satuan, hbeli, hjual) VALUES ('$kode', '$nama', '$satuan', '$hbeli', '$hjual')";
        $conn->query($sql);
    } elseif ($aksi == "update") {
        // Query Update (Ubah Data)
        $sql = "UPDATE items SET nama='$nama', satuan='$satuan', hbeli='$hbeli', hjual='$hjual' WHERE kode='$kode'";
        $conn->query($sql);
    } elseif ($aksi == "delete") {
        // Query Delete (Hapus Data)
        $sql = "DELETE FROM items WHERE kode='$kode'";
        $conn->query($sql);
    }
    // Karena ini di-load pakai AJAX (.load), kita tidak perlu header(location), cukup exit saja
    exit;
}
?>

<div class="container mt-2 mb-5">
    <div class="card bg-primary text-white mb-4" style="border-radius: 10px;">
        <div class="card-body fw-bold fs-5">Master Data Produk</div>
    </div>
    
    <div class="mb-3">
        <button type="button" class="btn btn-primary" id="btnTambahProduk">
            Tambah Produk
        </button>
    </div>
    
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th width="15%" class="text-center">Aksi</th>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Satuan</th>
                <th class="text-end">Harga Beli (Rp)</th>
                <th class="text-end">Harga Jual (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Query Read (Menampilkan Data)
            $sql = "SELECT * FROM items ORDER BY kode ASC";
            $result = $conn->query($sql);

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                            <tr>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm btnUbah" 
                                            data-kode="<?php echo $row['kode']; ?>"
                                            data-nama="<?php echo htmlspecialchars($row['nama']); ?>"
                                            data-satuan="<?php echo htmlspecialchars($row['satuan']); ?>"
                                            data-hbeli="<?php echo $row['hbeli']; ?>"
                                            data-hjual="<?php echo $row['hjual']; ?>">
                                        Ubah
                                    </button>
                                </td>
                                <td><?php echo $row['kode']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td><?php echo htmlspecialchars($row['satuan']); ?></td>
                                <td class="text-end"><?php echo number_format($row['hbeli'], 0, ',', '.'); ?></td>
                                <td class="text-end"><?php echo number_format($row['hjual'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php
                }
            } else {
                echo '<tr><td colspan="6" class="text-center text-muted py-3">Belum ada data produk.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalProduk" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalJudul">Tambah Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formProduk">
                    <input type="hidden" id="inputAksi" name="aksi" value="simpan">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kode Produk</label>
                        <input type="text" class="form-control" id="formKode" name="kode" required placeholder="Contoh: BRG001">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Produk</label>
                        <input type="text" class="form-control" id="formNama" name="nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Satuan</label>
                        <input type="text" class="form-control" id="formSatuan" name="satuan" required placeholder="Contoh: Pcs, Box, Kg">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Harga Beli (Rp)</label>
                        <input type="number" class="form-control" id="formHbeli" name="hbeli" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Harga Jual (Rp)</label>
                        <input type="number" class="form-control" id="formHjual" name="hjual" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer" id="modalFooterGrup">
                </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // Inisialisasi Modal Bootstrap 5
    var infoModal = new bootstrap.Modal(document.getElementById('modalProduk'));

    // 1. KONDISI JIKA TOMBOL TAMBAH DIKLIK
    $("#btnTambahProduk").click(function() {
        $("#modalJudul").text("Tambah Produk");
        $("#formProduk")[0].reset(); // Kosongkan form
        $("#formKode").attr("readonly", false); // Kode produk bisa diketik
        $("#inputAksi").val("simpan"); // Set aksi jadi simpan

        // Atur tombol bawah: hanya ada Save dan Close sesuai syarat
        $("#modalFooterGrup").html(`
            <button type="button" class="btn btn-primary" id="btnSubmitForm">Save</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        `);
        infoModal.show();
    });

    // 2. KONDISI JIKA TOMBOL UBAH DIKLIK (Mengisi data otomatis ke text field)
    $(".btnUbah").click(function() {
        $("#modalJudul").text("Ubah Data Produk");
        $("#formKode").val($(this).data("kode")).attr("readonly", true); // Kode dikunci (readonly)
        $("#formNama").val($(this).data("nama"));
        $("#formSatuan").val($(this).data("satuan"));
        $("#formHbeli").val($(this).data("hbeli"));
        $("#formHjual").val($(this).data("hjual"));

        // Atur tombol bawah: ada Update, Delete, Close sesuai syarat dari KoVer
        $("#modalFooterGrup").html(`
            <button type="button" class="btn btn-warning text-dark" id="btnUpdate">Update</button>
            <button type="button" class="btn btn-danger" id="btnDelete">Delete</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        `);
        infoModal.show();
    });

    // 3. LOGIKA PENGIRIMAN DATA FORM VIA AJAX
    // Fungsi universal untuk mengirim form ke bagian PHP di atas
    function eksekusiCRUD() {
        $.ajax({
            url: 'produk.php',
            type: 'POST',
            data: $("#formProduk").serialize(), // Mengubah data form jadi string siap kirim
            success: function() {
                infoModal.hide();
                // Trik memuat ulang halaman produk.php secara instan ke div #isi tanpa refresh cangkang web
                $("#isi").load('produk.php');
            },
            error: function() {
                alert("Gagal memproses data ke database!");
            }
        });
    }

    // Deteksi klik tombol dinamis di dalam footer modal
    $(document).off("click", "#btnSubmitForm").on("click", "#btnSubmitForm", function() {
        if($("#formProduk")[0].checkValidity()) {
            eksekusiCRUD();
        } else {
            $("#formProduk")[0].reportValidity();
        }
    });

    $(document).off("click", "#btnUpdate").on("click", "#btnUpdate", function() {
        $("#inputAksi").val("update"); // Ubah instruksi menjadi update
        if($("#formProduk")[0].checkValidity()) {
            eksekusiCRUD();
        } else {
            $("#formProduk")[0].reportValidity();
        }
    });

    $(document).off("click", "#btnDelete").on("click", "#btnDelete", function() {
        if (confirm("Apakah anda yakin ingin menghapus produk ini?")) {
            $("#inputAksi").val("delete"); // Ubah instruksi menjadi delete
            eksekusiCRUD();
        }
    });
});
</script>

<?php
$conn->close();
?>