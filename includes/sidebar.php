<?php
// includes/sidebar.php

// Mendapatkan halaman aktif
$current_page = basename($_SERVER['PHP_SELF']);
$active_module = '';
if (isset($_GET['module'])) {
    $active_module = $_GET['module'];
}
?>
<div class="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-store"></i> Toko Aswaja</h3>
    </div>
    <div class="sidebar-menu">
        <ul>
            <li>
                <a href="index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> 
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>
            
            <li class="menu-divider">
                <span>Master Data</span>
            </li>
            
            <li>
                <a href="modules/produk/" class="<?php echo ($active_module == 'produk') ? 'active' : ''; ?>">
                    <i class="fas fa-boxes"></i> 
                    <span class="menu-text">Stok Barang</span>
                </a>
            </li>
            
            <li>
                <a href="modules/kategori/" class="<?php echo ($active_module == 'kategori') ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i> 
                    <span class="menu-text">Kategori</span>
                </a>
            </li>
            
            <li>
                <a href="modules/supplier/" class="<?php echo ($active_module == 'supplier') ? 'active' : ''; ?>">
                    <i class="fas fa-truck-loading"></i> 
                    <span class="menu-text">Supplier</span>
                </a>
            </li>
            
            <li>
                <a href="modules/pelanggan/" class="<?php echo ($active_module == 'pelanggan') ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> 
                    <span class="menu-text">Pelanggan</span>
                </a>
            </li>
            
            <li class="menu-divider">
                <span>Transaksi</span>
            </li>
            
            <li>
                <a href="modules/penjualan/transaksi.php" class="<?php echo ($current_page == 'transaksi.php') ? 'active' : ''; ?>">
                    <i class="fas fa-cash-register"></i> 
                    <span class="menu-text">Transaksi Penjualan</span>
                </a>
            </li>
            
            <li>
                <a href="modules/penjualan/" class="<?php echo ($active_module == 'penjualan') ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i> 
                    <span class="menu-text">Data Penjualan</span>
                </a>
            </li>
            
            <li>
                <a href="modules/pembelian/transaksi.php" class="<?php echo ($current_page == 'transaksi.php' && $active_module == 'pembelian') ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-basket"></i> 
                    <span class="menu-text">Pembelian Barang</span>
                </a>
            </li>
            
            <li>
                <a href="modules/pembelian/" class="<?php echo ($active_module == 'pembelian') ? 'active' : ''; ?>">
                    <i class="fas fa-file-invoice"></i> 
                    <span class="menu-text">Data Pembelian</span>
                </a>
            </li>
            
            <li class="menu-divider">
                <span>Laporan</span>
            </li>
            
            <li>
                <a href="modules/laporan/penjualan.php" class="<?php echo ($current_page == 'penjualan.php') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i> 
                    <span class="menu-text">Laporan Penjualan</span>
                </a>
            </li>
            
            <li>
                <a href="modules/laporan/stok.php" class="<?php echo ($current_page == 'stok.php') ? 'active' : ''; ?>">
                    <i class="fas fa-chart-bar"></i> 
                    <span class="menu-text">Laporan Stok</span>
                </a>
            </li>
            
            <li>
                <a href="modules/laporan/keuangan.php" class="<?php echo ($current_page == 'keuangan.php') ? 'active' : ''; ?>">
                    <i class="fas fa-money-bill-wave"></i> 
                    <span class="menu-text">Laporan Keuangan</span>
                </a>
            </li>
            
            <li class="menu-divider">
                <span>Pengaturan</span>
            </li>
            
            <li>
                <a href="modules/pengguna/" class="<?php echo ($active_module == 'pengguna') ? 'active' : ''; ?>">
                    <i class="fas fa-user-cog"></i> 
                    <span class="menu-text">Manajemen User</span>
                </a>
            </li>
            
            <li>
                <a href="modules/pengguna/profil.php" class="<?php echo ($current_page == 'profil.php') ? 'active' : ''; ?>">
                    <i class="fas fa-user"></i> 
                    <span class="menu-text">Profil Saya</span>
                </a>
            </li>
            
            <li>
                <a href="?action=logout" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                    <i class="fas fa-sign-out-alt"></i> 
                    <span class="menu-text">Keluar</span>
                </a>
            </li>
        </ul>
    </div>
</div>

<style>
.menu-divider {
    padding: 10px 20px;
    margin: 15px 0 5px;
    font-size: 12px;
    text-transform: uppercase;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.6);
    letter-spacing: 1px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
}

.menu-divider:first-child {
    border-top: none;
    margin-top: 0;
}

.sidebar-menu ul {
    max-height: calc(100vh - 100px);
    overflow-y: auto;
}

.sidebar-menu ul::-webkit-scrollbar {
    width: 5px;
}

.sidebar-menu ul::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.1);
}

.sidebar-menu ul::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.3);
    border-radius: 10px;
}

.sidebar-menu ul::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.5);
}
</style>