<?php

session_start();

include "../../config/koneksi.php";


if (!isset($_SESSION['admin_id'])) {

    header("Location: ../login.php");
    exit;

}


$id = intval(
    $_GET['id']
    ?? 0
);


if ($id <= 0) {

    header("Location: index.php");
    exit;

}


/* =========================
   CEK TIKET
========================= */

$cekTiket = mysqli_query($conn, "

    SELECT id

    FROM tiket

    WHERE lomba_id = '$id'

    LIMIT 1

");


if (
    mysqli_num_rows($cekTiket) > 0
) {

    die(
        "Lomba tidak dapat dihapus karena "
        . "sudah memiliki data tiket.<br><br>"
        . "<a href='index.php'>Kembali</a>"
    );

}


/* =========================
   HAPUS KELAS
========================= */

mysqli_query($conn, "

    DELETE FROM kelas_lomba

    WHERE lomba_id = '$id'

");


/* =========================
   HAPUS GANTANGAN
========================= */

mysqli_query($conn, "

    DELETE FROM gantangan

    WHERE lomba_id = '$id'

");


/* =========================
   HAPUS LOMBA
========================= */

$query = mysqli_query($conn, "

    DELETE FROM lomba

    WHERE id = '$id'

");


if (!$query) {

    die(
        "Gagal menghapus lomba: "
        . mysqli_error($conn)
    );

}


header("Location: index.php");

exit;

?>