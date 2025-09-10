<?php
// includes/functions.php

/**
 * Fungsi untuk mendapatkan total produk
 * @param mysqli $koneksi
 * @return int
 */
function getTotalProduk($koneksi) {
    $query = "SELECT COUNT(*) as total FROM produk";
    $result = $koneksi->query($query);
    $data = $result->fetch_assoc();
    return $data['total'];
}

/**
 * Fungsi untuk mendapatkan total penjualan hari ini
 * @param mysqli $koneksi
 * @return int
 */
function getTotalPenjualanHariIni($koneksi) {
    $today = date('Y-m-d');
    $query = "SELECT COUNT(*) as total FROM penjualan WHERE tanggal_penjualan = '$today'";
    $result = $koneksi->query($query);
    $data = $result->fetch_assoc();
    return $data['total'];
}

/**
 * Fungsi untuk mendapatkan total pendapatan bulan ini
 * @param mysqli $koneksi
 * @return float
 */
function getTotalPendapatanBulanIni($koneksi) {
    $first_day = date('Y-m-01');
    $last_day = date('Y-m-t');
    $query = "SELECT COALESCE(SUM(total), 0) as total FROM penjualan 
              WHERE tanggal_penjualan BETWEEN '$first_day' AND '$last_day'";
    $result = $koneksi->query($query);
    $data = $result->fetch_assoc();
    return $data['total'];
}

/**
 * Fungsi untuk mendapatkan jumlah produk hampir habis
 * @param mysqli $koneksi
 * @return int
 */
function getProdukHampirHabis($koneksi) {
    $query = "SELECT COUNT(*) as total FROM produk WHERE stok <= stok_minimum";
    $result = $koneksi->query($query);
    $data = $result->fetch_assoc();
    return $data['total'];
}

/**
 * Fungsi untuk mendapatkan data penjualan 7 hari terakhir
 * @param mysqli $koneksi
 * @return array
 */
function getDataPenjualan7Hari($koneksi) {
    $data = [
        'labels' => [],
        'data' => []
    ];
    
    for ($i = 6; $i >= 0; $i--) {
        $date = date('Y-m-d', strtotime("-$i days"));
        $label = date('d M', strtotime("-$i days"));
        
        $query = "SELECT COALESCE(SUM(total), 0) as total FROM penjualan 
                  WHERE tanggal_penjualan = '$date'";
        $result = $koneksi->query($query);
        $row = $result->fetch_assoc();
        
        $data['labels'][] = ['label' => $label, 'date' => $date];
        $data['data'][] = $row['total'];
    }
    
    return $data;
}

/**
 * Fungsi untuk mendapatkan produk terbaru
 * @param mysqli $koneksi
 * @param int $limit
 * @return array
 */
function getProdukTerbaru($koneksi, $limit = 5) {
    $produk = [];
    $query = "SELECT p.*, k.nama_kategori 
              FROM produk p 
              LEFT JOIN kategori k ON p.id_kategori = k.id 
              ORDER BY p.dibuat_pada DESC 
              LIMIT $limit";
    $result = $koneksi->query($query);
    
    while ($row = $result->fetch_assoc()) {
        $produk[] = $row;
    }
    
    return $produk;
}

/**
 * Fungsi untuk mendapatkan transaksi terbaru
 * @param mysqli $koneksi
 * @param int $limit
 * @return array
 */
function getTransaksiTerbaru($koneksi, $limit = 5) {
    $transaksi = [];
    $query = "SELECT p.kode_penjualan, p.tanggal_penjualan, 
                     COALESCE(pl.nama_pelanggan, 'Umum') as nama_pelanggan,
                     p.total,
                     (SELECT COUNT(*) FROM detail_penjualan dp WHERE dp.id_penjualan = p.id) as total_items
              FROM penjualan p 
              LEFT JOIN pelanggan pl ON p.id_pelanggan = pl.id 
              ORDER BY p.dibuat_pada DESC 
              LIMIT $limit";
    $result = $koneksi->query($query);
    
    while ($row = $result->fetch_assoc()) {
        $transaksi[] = $row;
    }
    
    return $transaksi;
}

/**
 * Fungsi untuk mendapatkan nama bulan dalam Bahasa Indonesia
 * @param int $month_number
 * @return string
 */
function getIndonesianMonth($month_number) {
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    
    return $months[$month_number] ?? '';
}

/**
 * Fungsi untuk format tanggal Indonesia
 * @param string $date
 * @return string
 */
function formatIndonesianDate($date) {
    if (empty($date)) return '-';
    
    $timestamp = strtotime($date);
    $day = date('d', $timestamp);
    $month = getIndonesianMonth(date('n', $timestamp));
    $year = date('Y', $timestamp);
    
    return "$day $month $year";
}

/**
 * Fungsi untuk format Rupiah
 * @param float $amount
 * @return string
 */
function formatRupiah($amount) {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}
?>