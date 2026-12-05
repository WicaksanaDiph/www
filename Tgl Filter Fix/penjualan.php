<?php
include "koneksi.php";

$tglawal = isset($_POST['tglawal']) ? $_POST['tglawal'] : '';
$tglakhir = isset($_POST['tglakhir']) ? $_POST['tglakhir'] : '';

$filterQuery = "";
if (!empty($tglawal) && !empty($tglakhir)) {
    $filterQuery = "WHERE tgl BETWEEN '$tglawal' AND '$tglakhir'";
}
?>

<div class="container mt-2 mb-5">
    <div class="card bg-dark text-white mb-4" style="border-radius: 10px;">
        <div class="card-body fw-bold fs-5">Data Riwayat Penjualan</div>
    </div>
    
    <div class="row mb-3 align-items-center">
        <div class="col-md-3">
            <button type="button" class="btn btn-success" id="btnTambahTransaksi">
                + Tambah Transaksi
            </button>
        </div>
        <div class="col-md-9 text-end">
            <form id="formFilter" class="d-inline-block">
                <div class="input-group">
                    <span class="input-group-text bg-light fw-bold">Dari</span>
                    <input type="date" class="form-control" id="tglawal" value="<?php echo htmlspecialchars($tglawal); ?>">
                    <span class="input-group-text bg-light fw-bold">Sampai</span>
                    <input type="date" class="form-control" id="tglakhir" value="<?php echo htmlspecialchars($tglakhir); ?>">
                    <button class="btn btn-primary fw-bold px-4" type="button" id="btnFilter">Filter</button>
                    <button class="btn btn-secondary fw-bold" type="button" id="btnResetFilter">Reset</button>
                </div>
            </form>
        </div>
    </div>
    
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th width="10%" class="text-center">Detail</th>
                <th>Kode Pj</th>
                <th>Tanggal</th>
                <th>Nama Konsumen</th>
                <th>No. HP</th>
                <th class="text-end">Grand Total</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Menarik data dari tabel masterpenjualan
            $sql = "SELECT * FROM masterpenjualan $filterQuery ORDER BY tgl DESC, kodepj DESC";
            $result = $conn->query($sql);
            $total_omset = 0;

            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $total_omset += $row['grandtotal'];
                    ?>
                            <tr>
                                <td class="text-center">
                                    <button class="btn btn-info btn-sm text-white btnDetail" 
                                            data-kodepj="<?php echo $row['kodepj']; ?>">
                                        Lihat
                                    </button>
                                </td>
                                <td><?php echo $row['kodepj']; ?></td>
                                <td><?php echo date('d-m-Y', strtotime($row['tgl'])); ?></td>
                                <td><?php echo htmlspecialchars($row['customerName']); ?></td>
                                <td><?php echo htmlspecialchars($row['phoneNum']); ?></td>
                                <td class="text-end text-primary fw-bold">Rp <?php echo number_format($row['grandtotal'], 0, ',', '.'); ?></td>
                            </tr>
                            <?php
                }
            } else {
                echo '<tr><td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat transaksi penjualan.</td></tr>';
            }
            ?>
        </tbody>
        <tfoot class="table-secondary">
            <tr>
                <td colspan="5" class="text-end fw-bold">Total Omset Keseluruhan:</td>
                <td class="text-end fw-bold text-success">Rp <?php echo number_format($total_omset, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>
</div>

<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold">Detail Transaksi Penjualan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="tempatDetail">
                <p class="text-center">Memuat data...</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" id="btnCetakPDF">Cetak PDF</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // 1. Logika Pindah ke Form Tambah (Menggunakan UI UTS lama)
    $(document).off("click", "#btnTambahTransaksi").on("click", "#btnTambahTransaksi", function() {
        // Me-load form kasir buatanmu ke dalam div #isi
        $("#isi").load('form_penjualan.php'); 
    });

    // 2. Logika Tombol Detail (Mata)
    $(document).off("click", ".btnDetail").on("click", ".btnDetail", function() {
        let kodepj = $(this).data('kodepj');
        
        // Memunculkan Modal
        var detailModal = new bootstrap.Modal(document.getElementById('modalDetail'));
        detailModal.show();
        
       // Menampilkan animasi loading sebentar, lalu memuat file detail asli dari database
        $("#tempatDetail").html("<p class='text-center py-3'>Mengambil rincian barang...</p>");
        $("#tempatDetail").load('ambil_detail_pj.php?kodepj=' + kodepj);

        // Set action tombol PDF (Dinonaktifkan)
        $("#btnCetakPDF").off("click").on("click", function() {
            // Mematikan fitur PDF dengan menjadikan baris di bawah ini sebagai komentar
            // window.open('cetak_pdf.php?kodepj=' + kodepj, '_blank');
            
            // Memberikan pop-up kecil agar tahu tombolnya tetap merespon saat diklik
            alert("Fitur Cetak PDF saat ini dinonaktifkan."); 
        });
    });

    // 3. Logika Filter Tanggal
    $(document).off("click", "#btnFilter").on("click", "#btnFilter", function() {
        let tglawal = $("#tglawal").val();
        let tglakhir = $("#tglakhir").val();
        if (tglawal && tglakhir) {
            $("#isi").load('penjualan.php', { tglawal: tglawal, tglakhir: tglakhir });
        } else {
            alert("Harap pilih tanggal awal dan akhir untuk melakukan filter!");
        }
    });

    // 4. Logika Reset Filter
    $(document).off("click", "#btnResetFilter").on("click", "#btnResetFilter", function() {
        $("#isi").load('penjualan.php');
    });
});
</script>