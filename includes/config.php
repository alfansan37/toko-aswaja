<?php
// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "toko_aswaja";

$koneksi = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}

// Setting timezone
date_default_timezone_set('Asia/Jakarta');

// Base URL
define('BASE_URL', 'http://localhost/toko-aswaja/');

// Mulai session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk redirect
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Fungsi untuk menampilkan pesan flash
function flash_message($name, $message = '', $class = 'alert alert-success') {
    if (!empty($message)) {
        // Set pesan
        if (!empty($_SESSION[$name])) {
            unset($_SESSION[$name]);
        }
        if (!empty($_SESSION[$name . '_class'])) {
            unset($_SESSION[$name . '_class']);
        }
        $_SESSION[$name] = $message;
        $_SESSION[$name . '_class'] = $class;
    } elseif (!empty($_SESSION[$name])) {
        // Tampilkan pesan
        $class = !empty($_SESSION[$name . '_class']) ? $_SESSION[$name . '_class'] : '';
        echo '<div class="' . $class . '" id="msg-flash">' . $_SESSION[$name] . '</div>';
        unset($_SESSION[$name]);
        unset($_SESSION[$name . '_class']);
    }
}
?>