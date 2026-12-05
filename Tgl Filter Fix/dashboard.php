<div class="row mb-4">
    <div class="col-12 text-center">
        <h3 class="fw-bold">Rekapitulasi Data</h3>
        <hr>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-8 offset-md-2">
        <canvas id="chartPenjualan" style="width:100%"></canvas>
    </div>
</div>
<div class="row">
    <div class="col-md-8 offset-md-2">
        <canvas id="chartPembelian" style="width:100%"></canvas>
    </div>
</div>

<script>
    // Penjelasan: Karena file ini diload secara dinamis, scriptnya akan tereksekusi saat halaman dimuat

    // Data Sumbu X (Bulan)
    var labelBulan = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun"];
    
    // --- GRAFIK PENJUALAN ---
    var dataPenjualan = [55, 49, 44, 24, 15, 56];
    var ctxPenjualan = document.getElementById('chartPenjualan').getContext('2d');

    new Chart(ctxPenjualan, {
        type: "bar",
        data: {
            labels: labelBulan,
            datasets: [{
                label: 'Penjualan', // Nama dataset
                backgroundColor: "#0d6efd", 
                data: dataPenjualan
            }]
        },
        options: {
            plugins: {
                legend: { display: false },
                title: { display: true, text: "Grafik Penjualan", font: { size: 16 } }
            }
        }
    });

    // --- GRAFIK PEMBELIAN ---
    var dataPembelian = [30, 42, 25, 45, 35, 60];
    var ctxPembelian = document.getElementById('chartPembelian').getContext('2d');

    new Chart(ctxPembelian, {
        type: "bar",
        data: {
            labels: labelBulan,
            datasets: [{
                label: 'Pembelian',
                backgroundColor: "#6c757d", // Warna abu-abu
                data: dataPembelian
            }]
        },
        options: {
            plugins: {
                legend: { display: false },
                title: { display: true, text: "Grafik Pembelian", font: { size: 16 } }
            }
        }
    });
</script>