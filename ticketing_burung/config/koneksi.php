<?php

// ==========================================
// KONFIGURASI DATABASE
// ==========================================

$host     = "127.0.0.1";
$user     = "root";
$password = "";
$database = "ticketing_burung";


// ==========================================
// KONEKSI DATABASE
// ==========================================

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
);


// ==========================================
// CEK KONEKSI
// ==========================================

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}


// ==========================================
// CHARACTER SET
// ==========================================

mysqli_set_charset($conn, "utf8mb4");


// ==========================================
// TIMEZONE INDONESIA
// ==========================================

date_default_timezone_set("Asia/Jakarta");


// ==========================================
// FUNGSI FORMAT RUPIAH
// ==========================================

if (!function_exists('rupiah')) {

    function rupiah($angka)
    {
        return "Rp " . number_format(
            (float) $angka,
            0,
            ",",
            "."
        );
    }

}


// ==========================================
// FUNGSI MEMBERSIHKAN INPUT
// ==========================================

if (!function_exists('clean')) {

    function clean($data)
    {
        global $conn;

        return mysqli_real_escape_string(
            $conn,
            trim($data)
        );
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