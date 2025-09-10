<?php
// includes/footer.php
?>
<footer class="footer">
    <div class="footer-content">
        <div class="footer-section">
            <h4>Toko Aswaja</h4>
            <p>Menyediakan berbagai kebutuhan islami seperti sarung, baju koko, peci, kitab, dan perlengkapan lainnya.</p>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
        
        <div class="footer-section">
            <h4>Kategori Produk</h4>
            <ul>
                <li><a href="modules/produk/?kategori=1">Sarung</a></li>
                <li><a href="modules/produk/?kategori=2">Baju Koko</a></li>
                <li><a href="modules/produk/?kategori=3">Peci</a></li>
                <li><a href="modules/produk/?kategori=4">Kitab & Buku</a></li>
                <li><a href="modules/produk/?kategori=5">Aksesoris</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>Link Cepat</h4>
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="modules/penjualan/transaksi.php">Transaksi Baru</a></li>
                <li><a href="modules/produk/tambah.php">Tambah Produk</a></li>
                <li><a href="modules/laporan/penjualan.php">Laporan Penjualan</a></li>
                <li><a href="modules/pengguna/profil.php">Profil Saya</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>Kontak</h4>
            <p><i class="fas fa-map-marker-alt"></i> Jl. Aswaja No. 123, Jakarta</p>
            <p><i class="fas fa-phone"></i> (021) 1234-5678</p>
            <p><i class="fas fa-envelope"></i> info@tokoaswaja.com</p>
            <p><i class="fas fa-clock"></i> Buka Setiap Hari: 08:00 - 20:00</p>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Toko Aswaja. All rights reserved. | Developed with <i class="fas fa-heart" style="color: #e76f51;"></i></p>
    </div>
</footer>

<style>
.footer {
    background: var(--secondary);
    color: var(--white);
    padding: 40px 0 20px;
    margin-top: auto;
}

.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.footer-section h4 {
    font-size: 18px;
    margin-bottom: 15px;
    color: var(--accent);
}

.footer-section p {
    line-height: 1.6;
    margin-bottom: 15px;
    color: var(--light);
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 10px;
}

.footer-section ul li a {
    color: var(--light);
    text-decoration: none;
    transition: var(--transition);
}

.footer-section ul li a:hover {
    color: var(--accent);
    padding-left: 5px;
}

.social-links {
    display: flex;
    gap: 15px;
    margin-top: 15px;
}

.social-links a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    color: var(--white);
    text-decoration: none;
    transition: var(--transition);
}

.social-links a:hover {
    background: var(--primary);
    transform: translateY(-3px);
}

.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding: 20px;
    text-align: center;
    margin-top: 30px;
}

.footer-bottom p {
    color: var(--light);
    font-size: 14px;
}

/* Responsive footer */
@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .social-links {
        justify-content: center;
    }
}
</style>