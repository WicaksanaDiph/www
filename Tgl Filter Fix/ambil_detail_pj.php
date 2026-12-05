<?php
include "koneksi.php";

if (isset($_GET['kodepj'])) {
    $kodepj = $_GET['kodepj'];

    // 1. Ambil data utama transaksi dari masterpenjualan
    $sql_master = "SELECT * FROM masterpenjualan WHERE kodepj = '$kodepj'";
    $res_master = $conn->query($sql_master);

    if ($res_master && $res_master->num_rows > 0) {
        $master = $res_master->fetch_assoc();
        ?>
        
                <div class="row mb-3 bg-light p-3 rounded border mx-0">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">KODE PENJUALAN</small>
                        <strong class="text-primary fs-5"><?php echo $master['kodepj']; ?></strong>
                        <small class="text-muted d-block mt-2">TANGGAL TRANSAKSI</small>
                        <strong><?php echo date('d F Y', strtotime($master['tgl'])); ?></strong>
                    </div>
                    <div class="col-sm-6 border-start">
                        <small class="text-muted d-block">NAMA KONSUMEN</small>
                        <strong class="text-dark"><?php echo htmlspecialchars($master['customerName']); ?></strong>
                        <small class="text-muted d-block mt-2">NOMOR HANDPHONE</small>
                        <strong><?php echo !empty($master['phoneNum']) ? htmlspecialchars($master['phoneNum']) : "-"; ?></strong>
                        <small class="text-muted d-block mt-2">KETERANGAN</small>
                        <span class="small text-secondary"><?php echo !empty($master['ket']) ? htmlspecialchars($master['ket']) : "-"; ?></span>
                    </div>
                </div>

                <h6 class="fw-bold mb-2 text-secondary mt-4">Daftar Item yang Dibeli:</h6>
                <table class="table table-sm table-striped table-bordered align-middle">
                    <thead class="table-secondary small">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th class="text-center">Qty</th>
                            <th>Satuan</th>
                            <th class="text-end">Harga (Rp)</th>
                            <th class="text-end">Subtotal (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // 2. Ambil rincian barang dari detailpj
                        $sql_detail = "SELECT * FROM detailpj WHERE kodepj = '$kodepj' ORDER BY id_detail ASC";
                        $res_detail = $conn->query($sql_detail);

                        if ($res_detail && $res_detail->num_rows > 0) {
                            while ($item = $res_detail->fetch_assoc()) {
                                ?>
                                        <tr>
                                            <td><small class="text-muted"><?php echo $item['kode']; ?></small></td>
                                            <td class="fw-medium"><?php echo htmlspecialchars($item['nama']); ?></td>
                                            <td class="text-center fw-bold"><?php echo $item['qty']; ?></td>
                                            <td><?php echo htmlspecialchars($item['satuan']); ?></td>
                                            <td class="text-end"><?php echo number_format($item['hjual'], 0, ',', '.'); ?></td>
                                            <td class="text-end fw-bold">Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                        </tr>
                                        <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>

                <div class="d-flex justify-content-end mt-3">
                    <table class="table table-sm table-borderless" style="width: 350px;">
                        <tr>
                            <td class="text-end text-muted small">Total Kotor:</td>
                            <td class="text-end fw-bold" width="40%">Rp <?php echo number_format($master['total'], 0, ',', '.'); ?></td>
                        </tr>
                        <tr>
                            <td class="text-end text-muted small">Potongan Diskon:</td>
                            <td class="text-end text-danger fw-bold">- Rp <?php echo number_format($master['diskon'], 0, ',', '.'); ?></td>
                        </tr>
                        <tr class="border-top table-primary">
                            <td class="text-end fw-bold text-primary">Grand Total:</td>
                            <td class="text-end fw-bold text-primary fs-5">Rp <?php echo number_format($master['grandtotal'], 0, ',', '.'); ?></td>
                        </tr>
                    </table>
                </div>

                <?php
    } else {
        echo "<div class='alert alert-danger'>Data transaksi utama tidak ditemukan!</div>";
    }
}
$conn->close();
?>