<?php
// index.php

// Mulai session dan include file auth
session_start();
require_once 'includes/auth.php';
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Validasi akses
$auth->validateAccess();

// Ambil data dari database
$current_user = $auth->getCurrentUser();

// Hitung statistik
$total_produk = getTotalProduk($koneksi);
$total_penjualan_hari_ini = getTotalPenjualanHariIni($koneksi);
$total_pendapatan_bulan_ini = getTotalPendapatanBulanIni($koneksi);
$produk_hampir_habis = getProdukHampirHabis($koneksi);

// Ambil data untuk grafik penjualan
$data_penjualan_7_hari = getDataPenjualan7Hari($koneksi);

// Ambil produk terbaru
$produk_terbaru = getProdukTerbaru($koneksi, 5);

// Ambil transaksi terbaru
$transaksi_terbaru = getTransaksiTerbaru($koneksi, 5);

// Tangani pesan flash
$success = '';
$error = '';
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Toko Aswaja</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <!-- Include Header -->
    <?php include 'includes/header.php'; ?>
    
    <div class="main-container">
        <!-- Include Sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="main-content">
            <div class="content">
                <h2 class="page-title">Dashboard</h2>

                <!-- Tampilkan Pesan Flash -->
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <!-- Dashboard Cards -->
                <div class="dashboard-cards">
                    <div class="card">
                        <div class="card-icon">
                            <i class="fas fa-boxes"></i>
                        </div>
                        <h3><?php echo $total_produk; ?></h3>
                        <p>Total Produk</p>
                    </div>
                    <div class="card">
                        <div class="card-icon" style="background: #e9c46a;">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <h3><?php echo $total_penjualan_hari_ini; ?></h3>
                        <p>Penjualan Hari Ini</p>
                    </div>
                    <div class="card">
                        <div class="card-icon" style="background: #f4a261;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h3>Rp <?php echo number_format($total_pendapatan_bulan_ini, 0, ',', '.'); ?></h3>
                        <p>Pendapatan Bulan Ini</p>
                    </div>
                    <div class="card">
                        <div class="card-icon" style="background: #e76f51;">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h3><?php echo $produk_hampir_habis; ?></h3>
                        <p>Produk Hampir Habis</p>
                    </div>
                </div>

                <!-- Grafik Penjualan -->
                <div class="chart-container">
                    <h3 class="chart-title">Grafik Penjualan 7 Hari Terakhir</h3>
                    <canvas id="salesChart" height="100"></canvas>
                </div>

                <!-- Produk Terbaru -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="chart-title">Produk Terbaru</h3>
                        <a href="modules/produk/" class="btn btn-primary">Lihat Semua</a>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Kode Produk</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($produk_terbaru) > 0): ?>
                                <?php foreach ($produk_terbaru as $produk): ?>
                                    <tr>
                                        <td><?php echo $produk['kode_produk']; ?></td>
                                        <td><?php echo $produk['nama_produk']; ?></td>
                                        <td><?php echo $produk['nama_kategori']; ?></td>
                                        <td><?php echo $produk['stok']; ?></td>
                                        <td>Rp <?php echo number_format($produk['harga_jual'], 0, ',', '.'); ?></td>
                                        <td>
                                            <?php 
                                            $status_class = 'badge-success';
                                            $status_text = 'Tersedia';
                                            
                                            if ($produk['stok'] == 0) {
                                                $status_class = 'badge-danger';
                                                $status_text = 'Habis';
                                            } elseif ($produk['stok'] <= $produk['stok_minimum']) {
                                                $status_class = 'badge-warning';
                                                $status_text = 'Terbatas';
                                            }
                                            ?>
                                            <span class="badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                                        </td>
                                        <td>
                                            <a href="modules/produk/edit.php?id=<?php echo $produk['id']; ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
                                            <a href="modules/produk/hapus.php?id=<?php echo $produk['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada data produk</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Transaksi Terbaru -->
                <div class="table-container">
                    <div class="table-header">
                        <h3 class="chart-title">Transaksi Terbaru</h3>
                        <a href="modules/penjualan/" class="btn btn-primary">Lihat Semua</a>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($transaksi_terbaru) > 0): ?>
                                <?php foreach ($transaksi_terbaru as $transaksi): ?>
                                    <tr>
                                        <td><?php echo $transaksi['kode_penjualan']; ?></td>
                                        <td><?php echo date('d M Y', strtotime($transaksi['tanggal_penjualan'])); ?></td>
                                        <td><?php echo !empty($transaksi['nama_pelanggan']) ? $transaksi['nama_pelanggan'] : 'Umum'; ?></td>
                                        <td><?php echo $transaksi['total_items']; ?></td>
                                        <td>Rp <?php echo number_format($transaksi['total'], 0, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge badge-success">Selesai</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data transaksi</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Include Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data untuk grafik penjualan
        const salesData = {
            labels: [<?php echo implode(',', array_map(function($item) { return "'" . $item['label'] . "'"; }, $data_penjualan_7_hari['labels'])); ?>],
            datasets: [{
                label: 'Penjualan (Rp)',
                data: [<?php echo implode(',', $data_penjualan_7_hari['data']); ?>],
                backgroundColor: 'rgba(42, 157, 143, 0.2)',
                borderColor: 'rgba(42, 157, 143, 1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        };

        // Inisialisasi grafik
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            const salesChart = new Chart(ctx, {
                type: 'line',
                data: salesData,
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>