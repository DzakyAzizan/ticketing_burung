<?php

session_start();

include "../../config/koneksi.php";


if (!isset($_SESSION['admin_id'])) {

    header("Location: ../login.php");
    exit;

}


if (
    $_SERVER['REQUEST_METHOD']
    !== 'POST'
) {

    header("Location: index.php");
    exit;

}


$nama_lomba =
    trim(
        $_POST['nama_lomba']
        ?? ''
    );


$tanggal =
    $_POST['tanggal']
    ?? '';


$jam_mulai =
    $_POST['jam_mulai']
    ?? '';


$lokasi =
    trim(
        $_POST['lokasi']
        ?? ''
    );


$deskripsi =
    trim(
        $_POST['deskripsi']
        ?? ''
    );


$status =
    $_POST['status']
    ?? 'aktif';


/* =========================
   VALIDASI
========================= */

if (
    $nama_lomba == '' ||
    $tanggal == '' ||
    $jam_mulai == '' ||
    $lokasi == ''
) {

    die(
        "Data lomba belum lengkap."
    );

}


if (
    !in_array(
        $status,
        ['aktif', 'selesai']
    )
) {

    $status = 'aktif';

}


/* =========================
   ESCAPE
========================= */

$nama_lomba_sql =
    mysqli_real_escape_string(
        $conn,
        $nama_lomba
    );


$lokasi_sql =
    mysqli_real_escape_string(
        $conn,
        $lokasi
    );


$deskripsi_sql =
    mysqli_real_escape_string(
        $conn,
        $deskripsi
    );


/* =========================
   CEK LOMBA AKTIF
========================= */

if ($status == 'aktif') {

    /*
        Hanya satu lomba yang aktif
        sebagai event utama.
    */

    mysqli_query(
        $conn,
        "
        UPDATE lomba

        SET status = 'selesai'

        WHERE status = 'aktif'
        "
    );

}


/* =========================
   INSERT
========================= */

$query = mysqli_query($conn, "

    INSERT INTO lomba
    (
        nama_lomba,
        tanggal,
        lokasi,
        jam_mulai,
        deskripsi,
        status
    )

    VALUES
    (
        '$nama_lomba_sql',
        '$tanggal',
        '$lokasi_sql',
        '$jam_mulai',
        '$deskripsi_sql',
        '$status'
    )

");


if (!$query) {

    die(
        "Gagal menambahkan lomba: "
        . mysqli_error($conn)
    );

}


header("Location: index.php");

exit;

?>