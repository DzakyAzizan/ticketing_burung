<?php

include "config/koneksi.php";

/* =========================================================
   CEK REQUEST
========================================================= */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

/* =========================================================
   AMBIL DATA FORM
========================================================= */
$tiket_id   = isset($_POST['tiket_id']) ? intval($_POST['tiket_id']) : 0;
$kode_tiket = isset($_POST['kode_tiket']) ? trim($_POST['kode_tiket']) : '';
$metode     = isset($_POST['metode']) ? trim($_POST['metode']) : '';

/* =========================================================
   VALIDASI DATA
========================================================= */
if ($tiket_id <= 0 || $kode_tiket == '' || $metode == '') {
    die("Data pembayaran belum lengkap.");
}

/* =========================================================
   VALIDASI METODE PEMBAYARAN
========================================================= */
$metodeValid = [
    'Transfer Bank',
    'QRIS',
    'Cash'
];

if (!in_array($metode, $metodeValid)) {
    die("Metode pembayaran tidak valid.");
}

/* =========================================================
   CEK TIKET
========================================================= */
$kode_sql = mysqli_real_escape_string($conn, $kode_tiket);

$queryTiket = mysqli_query($conn, "
    SELECT id, harga, status
    FROM tiket
    WHERE id = '$tiket_id'
    AND kode_tiket = '$kode_sql'
    LIMIT 1
");

if (!$queryTiket) {
    die("Gagal mengecek tiket: " . mysqli_error($conn));
}

$tiket = mysqli_fetch_assoc($queryTiket);

if (!$tiket) {
    die("Tiket tidak ditemukan.");
}

/* =========================================================
   CEK STATUS TIKET
========================================================= */
if ($tiket['status'] == 'batal') {
    die("Tiket ini sudah dibatalkan dan tidak dapat melakukan pembayaran.");
}

/* =========================================================
   CEK FILE
========================================================= */
if (!isset($_FILES['bukti'])) {
    die("Bukti pembayaran wajib diupload.");
}

if ($_FILES['bukti']['error'] !== UPLOAD_ERR_OK) {
    switch ($_FILES['bukti']['error']) {
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            die("Ukuran file terlalu besar.");
        case UPLOAD_ERR_PARTIAL:
            die("File hanya terupload sebagian.");
        case UPLOAD_ERR_NO_FILE:
            die("Bukti pembayaran wajib diupload.");
        default:
            die("Terjadi kesalahan saat upload file.");
    }
}

$file = $_FILES['bukti'];

/* =========================================================
   BATAS UKURAN FILE
========================================================= */
$maxSize = 5 * 1024 * 1024;

if ($file['size'] > $maxSize) {
    die("Ukuran file terlalu besar. Maksimal 5 MB.");
}

if ($file['size'] <= 0) {
    die("File pembayaran tidak valid.");
}

/* =========================================================
   CEK EXTENSION
========================================================= */
$namaFileAsli = $file['name'];
$extension = strtolower(pathinfo($namaFileAsli, PATHINFO_EXTENSION));

$allowedExtension = ['jpg', 'jpeg', 'png', 'pdf'];

if (!in_array($extension, $allowedExtension)) {
    die("Format file tidak diperbolehkan. Gunakan JPG, JPEG, PNG atau PDF.");
}

/* =========================================================
   CEK MIME TYPE
========================================================= */
$finfo = finfo_open(FILEINFO_MIME_TYPE);

if (!$finfo) {
    die("Server tidak dapat memeriksa jenis file.");
}

$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

$allowedMime = [
    'image/jpeg',
    'image/png',
    'application/pdf'
];

if (!in_array($mime, $allowedMime)) {
    die("Jenis file tidak valid.");
}

/* =========================================================
   KONVERSI FILE KE BASE64 (PENGGANTI FOLDER UPLOADS)
========================================================= */
$isiFile = file_get_contents($file['tmp_name']);

if ($isiFile === false) {
    die("Gagal membaca file bukti pembayaran.");
}

$buktiBase64 = 'data:' . $mime . ';base64,' . base64_encode($isiFile);

/* =========================================================
   ESCAPE DATA
========================================================= */
$metode_sql = mysqli_real_escape_string($conn, $metode);
$bukti_sql  = mysqli_real_escape_string($conn, $buktiBase64);

/* =========================================================
   CEK PEMBAYARAN YANG SUDAH ADA
========================================================= */
$cekPembayaran = mysqli_query($conn, "
    SELECT id
    FROM pembayaran
    WHERE tiket_id = '$tiket_id'
    LIMIT 1
");

if (!$cekPembayaran) {
    die("Gagal mengecek data pembayaran: " . mysqli_error($conn));
}

/* =========================================================
   UPDATE / INSERT KE DATABASE
========================================================= */
if (mysqli_num_rows($cekPembayaran) > 0) {
    $query = mysqli_query($conn, "
        UPDATE pembayaran
        SET
            metode = '$metode_sql',
            bukti = '$bukti_sql',
            status = 'menunggu',
            tanggal_bayar = NOW()
        WHERE tiket_id = '$tiket_id'
    ");
} else {
    $query = mysqli_query($conn, "
        INSERT INTO pembayaran
        (
            tiket_id,
            metode,
            bukti,
            status,
            tanggal_bayar
        )
        VALUES
        (
            '$tiket_id',
            '$metode_sql',
            '$bukti_sql',
            'menunggu',
            NOW()
        )
    ");
}

/* =========================================================
   CEK HASIL DATABASE
========================================================= */
if (!$query) {
    die("Gagal menyimpan pembayaran:<br>" . mysqli_error($conn));
}

/* =========================================================
   BERHASIL
========================================================= */
header("Location: riwayat.php?kode=" . urlencode($kode_tiket) . "&status=terkirim");
exit;
?>