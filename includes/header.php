<?php
// includes/header.php

// Mendapatkan data pengguna yang sedang login
$current_user = $auth->getCurrentUser();
$foto_profil = !empty($current_user['foto']) ? 'assets/images/users/' . $current_user['foto'] : 'https://ui-avatars.com/api/?name=' . urlencode($current_user['nama']) . '&background=2a9d8f&color=fff';
?>
<div class="header">
    <div class="header-left">
        <div class="toggle-sidebar">
            <i class="fas fa-bars"></i>
        </div>
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" placeholder="Cari produk, pelanggan, transaksi..." id="globalSearch">
        </div>
    </div>
    
    <div class="header-right">
        <div class="header-notifications">
            <div class="notification-icon">
                <i class="fas fa-bell"></i>
                <span class="notification-badge">3</span>
            </div>
            <div class="notification-dropdown">
                <div class="notification-header">
                    <h4>Notifikasi</h4>
                    <span class="notification-clear">Bersihkan</span>
                </div>
                <div class="notification-list">
                    <div class="notification-item unread">
                        <div class="notification-icon">
                            <i class="fas fa-exclamation-triangle text-warning"></i>
                        </div>
                        <div class="notification-content">
                            <p>5 produk hampir habis</p>
                            <span class="notification-time">2 jam lalu</span>
                        </div>
                    </div>
                    <div class="notification-item">
                        <div class="notification-icon">
                            <i class="fas fa-shopping-cart text-primary"></i>
                        </div>
                        <div class="notification-content">
                            <p>Transaksi baru #TRX-2023-0895</p>
                            <span class="notification-time">5 jam lalu</span>
                        </div>
                    </div>
                    <div class="notification-item">
                        <div class="notification-icon">
                            <i class="fas fa-truck text-info"></i>
                        </div>
                        <div class="notification-content">
                            <p>Pesanan dari Supplier #SUP001 telah diterima</p>
                            <span class="notification-time">1 hari lalu</span>
                        </div>
                    </div>
                </div>
                <div class="notification-footer">
                    <a href="#">Lihat semua notifikasi</a>
                </div>
            </div>
        </div>
        
        <div class="user-info">
            <img src="<?php echo $foto_profil; ?>" alt="User Profile" class="user-avatar">
            <div class="user-details">
                <span class="user-name"><?php echo $current_user['nama']; ?></span>
                <span class="user-role"><?php echo ucfirst($current_user['level']); ?></span>
            </div>
            <div class="user-dropdown">
                <i class="fas fa-chevron-down"></i>
                <div class="user-dropdown-menu">
                    <a href="modules/pengguna/profil.php">
                        <i class="fas fa-user"></i> Profil Saya
                    </a>
                    <a href="modules/pengguna/">
                        <i class="fas fa-cog"></i> Pengaturan
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="?action=logout" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.header {
    background: var(--white);
    padding: 15px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 0;
    z-index: 100;
}

.header-left {
    display: flex;
    align-items: center;
    gap: 20px;
}

.header-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.toggle-sidebar {
    font-size: 20px;
    cursor: pointer;
    color: var(--dark);
    display: none;
}

.search-box {
    display: flex;
    align-items: center;
    background: var(--light);
    border-radius: 20px;
    padding: 5px 15px;
    width: 300px;
}

.search-box input {
    border: none;
    background: transparent;
    padding: 8px;
    width: 100%;
    outline: none;
}

/* Notifications */
.header-notifications {
    position: relative;
}

.notification-icon {
    position: relative;
    cursor: pointer;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: var(--transition);
}

.notification-icon:hover {
    background: var(--light);
}

.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: var(--danger);
    color: var(--white);
    border-radius: 50%;
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 10px;
    font-weight: 600;
}

.notification-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    width: 350px;
    z-index: 101;
    display: none;
}

.header-notifications:hover .notification-dropdown {
    display: block;
}

.notification-header {
    padding: 15px;
    border-bottom: 1px solid var(--light-gray);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.notification-header h4 {
    margin: 0;
    font-size: 16px;
}

.notification-clear {
    color: var(--primary);
    cursor: pointer;
    font-size: 12px;
}

.notification-list {
    max-height: 300px;
    overflow-y: auto;
}

.notification-item {
    display: flex;
    padding: 15px;
    border-bottom: 1px solid var(--light-gray);
    transition: var(--transition);
}

.notification-item:hover {
    background: var(--light);
}

.notification-item.unread {
    background: #f8f9fa;
}

.notification-item .notification-icon {
    width: 30px;
    height: 30px;
    margin-right: 15px;
    background: var(--light);
    font-size: 14px;
}

.notification-content {
    flex: 1;
}

.notification-content p {
    margin: 0 0 5px;
    font-size: 14px;
}

.notification-time {
    font-size: 12px;
    color: var(--gray);
}

.notification-footer {
    padding: 15px;
    text-align: center;
    border-top: 1px solid var(--light-gray);
}

.notification-footer a {
    color: var(--primary);
    text-decoration: none;
    font-size: 14px;
}

/* User Info */
.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    position: relative;
    cursor: pointer;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
}

.user-details {
    display: flex;
    flex-direction: column;
}

.user-name {
    font-weight: 500;
    font-size: 14px;
}

.user-role {
    font-size: 12px;
    color: var(--gray);
}

.user-dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: var(--white);
    border-radius: var(--border-radius);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    width: 200px;
    padding: 10px 0;
    z-index: 101;
    display: none;
}

.user-info:hover .user-dropdown-menu {
    display: block;
}

.user-dropdown-menu a {
    display: flex;
    align-items: center;
    padding: 10px 20px;
    color: var(--dark);
    text-decoration: none;
    transition: var(--transition);
    font-size: 14px;
}

.user-dropdown-menu a:hover {
    background: var(--light);
}

.user-dropdown-menu a i {
    margin-right: 10px;
    width: 16px;
    text-align: center;
}

.dropdown-divider {
    height: 1px;
    background: var(--light-gray);
    margin: 5px 0;
}

/* Responsive */
@media (max-width: 992px) {
    .toggle-sidebar {
        display: block;
    }
    
    .search-box {
        width: 250px;
    }
    
    .user-details {
        display: none;
    }
}

@media (max-width: 768px) {
    .header {
        padding: 15px;
    }
    
    .search-box {
        display: none;
    }
    
    .notification-dropdown {
        width: 300px;
        right: -50px;
    }
}

@media (max-width: 576px) {
    .notification-dropdown {
        width: 280px;
        right: -100px;
    }
    
    .header-right {
        gap: 15px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Global search functionality
    const globalSearch = document.getElementById('globalSearch');
    if (globalSearch) {
        globalSearch.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const searchTerm = this.value.trim();
                if (searchTerm) {
                    window.location.href = `modules/produk/?search=${encodeURIComponent(searchTerm)}`;
                }
            }
        });
    }
    
    // Clear notifications
    const clearNotifications = document.querySelector('.notification-clear');
    if (clearNotifications) {
        clearNotifications.addEventListener('click', function() {
            const notificationItems = document.querySelectorAll('.notification-item');
            notificationItems.forEach(item => item.remove());
            
            const notificationBadge = document.querySelector('.notification-badge');
            if (notificationBadge) {
                notificationBadge.remove();
            }
            
            // Add empty state
            const notificationList = document.querySelector('.notification-list');
            notificationList.innerHTML = '<div class="notification-empty"><p>Tidak ada notifikasi</p></div>';
        });
    }
    
    // Toggle sidebar on mobile
    const toggleSidebar = document.querySelector('.toggle-sidebar');
    if (toggleSidebar) {
        toggleSidebar.addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('show');
        });
    }
    
    // Close dropdowns when clicking outside
    document.addEventListener('click', function(e) {
        // User dropdown
        const userInfo = document.querySelector('.user-info');
        const userDropdown = document.querySelector('.user-dropdown-menu');
        if (userDropdown && userDropdown.style.display === 'block' && !userInfo.contains(e.target)) {
            userDropdown.style.display = 'none';
        }
        
        // Notification dropdown
        const notifications = document.querySelector('.header-notifications');
        const notificationDropdown = document.querySelector('.notification-dropdown');
        if (notificationDropdown && notificationDropdown.style.display === 'block' && !notifications.contains(e.target)) {
            notificationDropdown.style.display = 'none';
        }
    });
});
</script>