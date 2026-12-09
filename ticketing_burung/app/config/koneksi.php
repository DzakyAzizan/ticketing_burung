<?php

// ==========================================
// KONFIGURASI DATABASE TIDB CLOUD
// ==========================================

$host     = "gateway01.ap-southeast-1.prod.aws.tidbcloud.com"; // Ganti dengan Host TiDB Cloud kamu
$port     = 4000;
$user     = "USERNAME_TIDB_KAMU.root"; // Ganti dengan Username TiDB Cloud kamu
$password = "PASSWORD_TIDB_KAMU";      // Ganti dengan Password TiDB Cloud kamu
$database = "ticketing_burung";


// ==========================================
// KONEKSI DATABASE (WAJIB SSL UNTUK TIDB)
// ==========================================

$conn = mysqli_init();

if (!$conn) {
    die("Inisialisasi MySQL gagal.");
}

mysqli_ssl_set($conn, NULL, NULL, NULL, NULL, NULL);

$connected = mysqli_real_connect(
    $conn,
    $host,
    $user,
    $password,
    $database,
    $port,
    NULL,
    MYSQLI_CLIENT_SSL
);


// ==========================================
// CEK KONEKSI
// ==========================================

if (!$connected) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}


// ==========================================
// CHARACTER SET & TIMEZONE INDONESIA
// ==========================================

mysqli_set_charset($conn, "utf8mb4");
date_default_timezone_set("Asia/Jakarta");


// ==========================================
// FUNGSI FORMAT RUPIAH
// ==========================================

if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return "Rp " . number_format((float) $angka, 0, ",", ".");
    }
}


// ==========================================
// FUNGSI MEMBERSIHKAN INPUT
// ==========================================

if (!function_exists('clean')) {
    function clean($data)
    {
        global $conn;
        return mysqli_real_escape_string($conn, trim($data));
    }
}


// ==========================================
// FUNGSI REDIRECT
// ==========================================

if (!function_exists('redirect')) {
    function redirect($url)
    {
        header("Location: " . $url);
        exit;
    }
}

?>