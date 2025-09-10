// assets/js/header.js

// Header specific functionality
class HeaderManager {
    constructor() {
        this.init();
    }
    
    init() {
        this.setupSearch();
        this.setupNotifications();
        this.setupUserDropdown();
        this.setupSidebarToggle();
    }
    
    setupSearch() {
        const searchInput = document.getElementById('globalSearch');
        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    this.performSearch(searchInput.value);
                }
            });
        }
    }
    
    performSearch(term) {
        if (term.trim()) {
            // Redirect to search results page
            window.location.href = `modules/produk/?search=${encodeURIComponent(term)}`;
        }
    }
    
    setupNotifications() {
        const notificationIcon = document.querySelector('.notification-icon');
        const notificationDropdown = document.querySelector('.notification-dropdown');
        
        if (notificationIcon && notificationDropdown) {
            notificationIcon.addEventListener('click', (e) => {
                e.stopPropagation();
                notificationDropdown.style.display = 
                    notificationDropdown.style.display === 'block' ? 'none' : 'block';
            });
            
            // Mark as read when clicking on notification
            const notificationItems = document.querySelectorAll('.notification-item');
            notificationItems.forEach(item => {
                item.addEventListener('click', () => {
                    item.classList.remove('unread');
                    this.updateNotificationBadge();
                });
            });
            
            // Clear all notifications
            const clearBtn = document.querySelector('.notification-clear');
            if (clearBtn) {
                clearBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    this.clearAllNotifications();
                });
            }
        }
    }
    
    updateNotificationBadge() {
        const unreadCount = document.querySelectorAll('.notification-item.unread').length;
        const badge = document.querySelector('.notification-badge');
        
        if (badge) {
            if (unreadCount > 0) {
                badge.textContent = unreadCount;
                badge.style.display = 'flex';
            } else {
                badge.style.display = 'none';
            }
        }
    }
    
    clearAllNotifications() {
        const notificationList = document.querySelector('.notification-list');
        if (notificationList) {
            notificationList.innerHTML = `
                <div class="notification-empty">
                    <i class="fas fa-bell-slash"></i>
                    <p>Tidak ada notifikasi</p>
                </div>
            `;
            
            const badge = document.querySelector('.notification-badge');
            if (badge) {
                badge.style.display = 'none';
            }
        }
    }
    
    setupUserDropdown() {
        const userInfo = document.querySelector('.user-info');
        const userDropdown = document.querySelector('.user-dropdown-menu');
        
        if (userInfo && userDropdown) {
            userInfo.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.style.display = 
                    userDropdown.style.display === 'block' ? 'none' : 'block';
            });
        }
    }
    
    setupSidebarToggle() {
        const toggleBtn = document.querySelector('.toggle-sidebar');
        const sidebar = document.querySelector('.sidebar');
        
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('show');
            });
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new HeaderManager();
});

// Close dropdowns when clicking outside
document.addEventListener('click', (e) => {
    const notificationDropdown = document.querySelector('.notification-dropdown');
    const userDropdown = document.querySelector('.user-dropdown-menu');
    
    if (notificationDropdown && !e.target.closest('.header-notifications')) {
        notificationDropdown.style.display = 'none';
    }
    
    if (userDropdown && !e.target.closest('.user-info')) {
        userDropdown.style.display = 'none';
    }
});

// Export for global access
window.HeaderManager = HeaderManager;