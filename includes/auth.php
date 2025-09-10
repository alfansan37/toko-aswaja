<?php
// includes/auth.php

// Pastikan session sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include file konfigurasi database
require_once 'config.php';

/**
 * Class Auth untuk menangani autentikasi pengguna
 */
class Auth {
    private $koneksi;
    
    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }
    
    /**
     * Fungsi untuk login pengguna
     * @param string $username
     * @param string $password
     * @return bool
     */
    public function login($username, $password) {
        // Hindari SQL injection
        $username = $this->koneksi->real_escape_string($username);
        
        // Query untuk mencari pengguna berdasarkan username
        $query = "SELECT * FROM pengguna WHERE username = '$username'";
        $result = $this->koneksi->query($query);
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Verifikasi password (menggunakan SHA2 hashing)
            $hashedPassword = hash('sha256', $password);
            
            if ($hashedPassword === $user['password']) {
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['level'] = $user['level'];
                $_SESSION['foto'] = $user['foto'];
                
                // Update waktu login terakhir
                $this->updateLastLogin($user['id']);
                
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Fungsi untuk update waktu login terakhir
     * @param int $user_id
     */
    private function updateLastLogin($user_id) {
        $current_time = date('Y-m-d H:i:s');
        $query = "UPDATE pengguna SET terakhir_login = '$current_time' WHERE id = $user_id";
        $this->koneksi->query($query);
    }
    
    /**
     * Fungsi untuk logout pengguna
     */
    public function logout() {
        // Hapus semua session
        session_unset();
        session_destroy();
        
        // Redirect ke halaman login
        header("Location: ../toko-aswaja/login.php");
        exit();
    }
    
    /**
     * Fungsi untuk mengecek apakah pengguna sudah login
     * @return bool
     */
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Fungsi untuk mendapatkan data pengguna yang sedang login
     * @return array|null
     */
    public function getCurrentUser() {
        if ($this->isLoggedIn()) {
            $user_id = $_SESSION['user_id'];
            $query = "SELECT * FROM pengguna WHERE id = $user_id";
            $result = $this->koneksi->query($query);
            
            if ($result->num_rows == 1) {
                return $result->fetch_assoc();
            }
        }
        
        return null;
    }
    
    /**
     * Fungsi untuk mengecek level akses pengguna
     * @param string $level
     * @return bool
     */
    public function hasAccess($level) {
        if ($this->isLoggedIn()) {
            return $_SESSION['level'] === $level;
        }
        
        return false;
    }
    
    /**
     * Fungsi untuk redirect pengguna berdasarkan level
     */
    public function redirectBasedOnRole() {
        if ($this->isLoggedIn()) {
            $level = $_SESSION['level'];
            header("Location: ../index.php");
            exit();
        }
    }
    
    /**
     * Fungsi untuk memvalidasi akses halaman
     * @param string $required_level
     */
    public function validateAccess($required_level = null) {
        if (!$this->isLoggedIn()) {
            $_SESSION['error'] = "Silakan login terlebih dahulu.";
            header("Location: ../toko-aswaja/login.php");
            exit();
        }
        
        if ($required_level && !$this->hasAccess($required_level)) {
            $_SESSION['error'] = "Anda tidak memiliki akses ke halaman ini.";
            header("Location: ../index.php");
            exit();
        }
    }
    
    /**
     * Fungsi untuk mengubah password pengguna
     * @param int $user_id
     * @param string $current_password
     * @param string $new_password
     * @return array
     */
    public function changePassword($user_id, $current_password, $new_password) {
        $response = ['success' => false, 'message' => ''];
        
        // Dapatkan data pengguna
        $query = "SELECT * FROM pengguna WHERE id = $user_id";
        $result = $this->koneksi->query($query);
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Verifikasi password saat ini
            $hashedCurrentPassword = hash('sha256', $current_password);
            
            if ($hashedCurrentPassword === $user['password']) {
                // Hash password baru
                $hashedNewPassword = hash('sha256', $new_password);
                
                // Update password
                $updateQuery = "UPDATE pengguna SET password = '$hashedNewPassword' WHERE id = $user_id";
                
                if ($this->koneksi->query($updateQuery)) {
                    $response['success'] = true;
                    $response['message'] = "Password berhasil diubah.";
                } else {
                    $response['message'] = "Terjadi kesalahan saat mengubah password.";
                }
            } else {
                $response['message'] = "Password saat ini tidak valid.";
            }
        } else {
            $response['message'] = "Pengguna tidak ditemukan.";
        }
        
        return $response;
    }
}

// Inisialisasi objek Auth
$auth = new Auth($koneksi);

// Handle action dari form login
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    if ($auth->login($username, $password)) {
        // Login berhasil
        $auth->redirectBasedOnRole();
    } else {
        // Login gagal
        $_SESSION['error'] = "Username atau password salah.";
        header("Location: ../login.php");
        exit();
    }
}

// Handle action logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    $auth->logout();
}

// Handle action change password
if (isset($_POST['action']) && $_POST['action'] == 'change_password') {
    if ($auth->isLoggedIn()) {
        $user_id = $_SESSION['user_id'];
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validasi konfirmasi password
        if ($new_password !== $confirm_password) {
            $_SESSION['error'] = "Konfirmasi password tidak sesuai.";
            header("Location: ../modules/pengguna/profil.php");
            exit();
        }
        
        $result = $auth->changePassword($user_id, $current_password, $new_password);
        
        if ($result['success']) {
            $_SESSION['success'] = $result['message'];
        } else {
            $_SESSION['error'] = $result['message'];
        }
        
        header("Location: ../modules/pengguna/profil.php");
        exit();
    }
}
?>