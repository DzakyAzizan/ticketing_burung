<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/koneksi.php";


$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}


/* =========================================================
   AMBIL DATA KELAS
========================================================= */

$stmt = mysqli_prepare(
    $conn,
    "
    SELECT
        id,
        lomba_id,
        nama_kelas
    FROM kelas_lomba
    WHERE id = ?
    LIMIT 1
    "
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);

$kelas =
    mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


if (!$kelas) {

    die("
        <script>
            alert('Kelas tidak ditemukan.');
            window.location='index.php';
        </script>
    ");
}


$lomba_id =
    (int) $kelas['lomba_id'];


/* =========================================================
   CEK TIKET
========================================================= */

$stmt = mysqli_prepare(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM tiket
    WHERE kelas_id = ?
    "
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);

$data =
    mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

$jumlahTiket =
    (int) ($data['total'] ?? 0);


/* =========================================================
   JANGAN HAPUS JIKA SUDAH ADA TIKET
========================================================= */

if ($jumlahTiket > 0) {

    die("
        <script>

            alert(
                'Kelas tidak dapat dihapus karena sudah memiliki {$jumlahTiket} tiket.'
            );

            window.location =
                'index.php?lomba_id={$lomba_id}';

        </script>
    ");
}


/* =========================================================
   HAPUS
========================================================= */

$stmt = mysqli_prepare(
    $conn,
    "
    DELETE FROM kelas_lomba
    WHERE id = ?
    AND lomba_id = ?
    "
);

mysqli_stmt_bind_param(
    $stmt,
    "ii",
    $id,
    $lomba_id
);

$berhasil =
    mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);


/* =========================================================
   HASIL
========================================================= */

if ($berhasil) {

    header(
        "Location: index.php?lomba_id={$lomba_id}"
    );

    exit;
}


die("
    <script>

        alert('Gagal menghapus kelas.');

        window.location =
            'index.php?lomba_id={$lomba_id}';

    </script>
");