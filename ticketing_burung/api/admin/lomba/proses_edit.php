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


$id =
    intval(
        $_POST['id']
        ?? 0
    );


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


if (
    $id <= 0 ||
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
   SATU EVENT AKTIF
========================= */

if ($status == 'aktif') {

    mysqli_query(
        $conn,
        "
        UPDATE lomba

        SET status = 'selesai'

        WHERE id != '$id'

        AND status = 'aktif'
        "
    );

}


/* =========================
   UPDATE
========================= */

$query = mysqli_query($conn, "

    UPDATE lomba

    SET

        nama_lomba = '$nama_lomba_sql',

        tanggal = '$tanggal',

        lokasi = '$lokasi_sql',

        jam_mulai = '$jam_mulai',

        deskripsi = '$deskripsi_sql',

        status = '$status'

    WHERE id = '$id'

");


if (!$query) {

    die(
        "Gagal mengubah lomba: "
        . mysqli_error($conn)
    );

}


header("Location: index.php");

exit;

?>