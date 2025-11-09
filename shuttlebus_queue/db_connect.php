<?php
/**
 * FILE KONEKSI DATABASE
 * Menghubungkan aplikasi ke MySQL database menggunakan MySQLi
 */

// Konfigurasi database
define('DB_HOST', 'localhost');     // Host database (default XAMPP)
define('DB_USER', 'root');          // Username database (default XAMPP)
define('DB_PASS', '');              // Password database (default XAMPP kosong)
define('DB_NAME', 'shuttlebus');    // Nama database

// Buat koneksi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Fungsi untuk membersihkan input (mencegah SQL injection)
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Fungsi untuk mendapatkan nomor antrian terakhir
function get_last_queue_number() {
    global $conn;
    $query = "SELECT MAX(number) as last_number FROM queue";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['last_number'] ? $row['last_number'] : 0;
}

// Fungsi untuk mendapatkan jumlah antrian menunggu
function get_waiting_count() {
    global $conn;
    $query = "SELECT COUNT(*) as count FROM queue WHERE status = 'waiting'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['count'];
}
?>