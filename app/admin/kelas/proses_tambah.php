<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/koneksi.php";


/* =========================================================
   CEK REQUEST
========================================================= */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: index.php");

    exit;
}


/* =========================================================
   AMBIL DATA
========================================================= */

$lomba_id =
    isset($_POST['lomba_id'])
    ? (int) $_POST['lomba_id']
    : 0;

$nama_kelas =
    trim($_POST['nama_kelas'] ?? '');

$jenis_burung =
    trim($_POST['jenis_burung'] ?? '');

$harga =
    isset($_POST['harga'])
    ? (float) $_POST['harga']
    : 0;

$kuota =
    isset($_POST['kuota'])
    ? (int) $_POST['kuota']
    : 0;

$juara1 =
    isset($_POST['juara1'])
    ? (float) $_POST['juara1']
    : 0;

$juara2 =
    isset($_POST['juara2'])
    ? (float) $_POST['juara2']
    : 0;

$juara3 =
    isset($_POST['juara3'])
    ? (float) $_POST['juara3']
    : 0;

$juara4 =
    isset($_POST['juara4'])
    ? (float) $_POST['juara4']
    : 0;

$juara5 =
    isset($_POST['juara5'])
    ? (float) $_POST['juara5']
    : 0;


/* =========================================================
   VALIDASI DASAR
========================================================= */

if (
    $lomba_id <= 0 ||
    $nama_kelas === '' ||
    $jenis_burung === ''
) {

    die("
        <script>
            alert('Data kelas belum lengkap.');
            history.back();
        </script>
    ");

}


if ($harga < 0) {

    die("
        <script>
            alert('Harga tiket tidak boleh kurang dari 0.');
            history.back();
        </script>
    ");

}


if ($kuota <= 0) {

    die("
        <script>
            alert('Kuota harus lebih dari 0.');
            history.back();
        </script>
    ");

}


/* =========================================================
   CEK LOMBA
========================================================= */

$stmt = mysqli_prepare(
    $conn,
    "
    SELECT
        id,
        nama_lomba,
        status
    FROM lomba
    WHERE id = ?
    LIMIT 1
    "
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $lomba_id
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);

$lomba =
    mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


if (!$lomba) {

    die("
        <script>
            alert('Lomba tidak ditemukan.');
            window.location='index.php';
        </script>
    ");

}


/* =========================================================
   CEK NAMA KELAS DUPLIKAT
========================================================= */

$stmt = mysqli_prepare(
    $conn,
    "
    SELECT id
    FROM kelas_lomba
    WHERE lomba_id = ?
    AND LOWER(TRIM(nama_kelas))
        = LOWER(TRIM(?))
    LIMIT 1
    "
);

mysqli_stmt_bind_param(
    $stmt,
    "is",
    $lomba_id,
    $nama_kelas
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);

$kelasExist =
    mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


if ($kelasExist) {

    die("
        <script>
            alert(
                'Nama kelas tersebut sudah ada pada lomba ini.'
            );

            window.location='tambah.php?lomba_id={$lomba_id}';
        </script>
    ");

}


/* =========================================================
   INSERT
========================================================= */

$stmt = mysqli_prepare(
    $conn,
    "
    INSERT INTO kelas_lomba
    (
        lomba_id,
        nama_kelas,
        jenis_burung,
        harga,
        kuota,
        juara1,
        juara2,
        juara3,
        juara4,
        juara5,
        status
    )
    VALUES
    (
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        'aktif'
    )
    "
);


mysqli_stmt_bind_param(
    $stmt,
    "issdiddddd",
    $lomba_id,
    $nama_kelas,
    $jenis_burung,
    $harga,
    $kuota,
    $juara1,
    $juara2,
    $juara3,
    $juara4,
    $juara5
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


/* =========================================================
   GAGAL
========================================================= */

$error =
    mysqli_error($conn);

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>
        Gagal Menyimpan
    </title>

</head>

<body>

    <script>

        alert(
            "Gagal menyimpan kelas:\n\n"
            + <?= json_encode($error) ?>
        );

        window.location =
            "tambah.php?lomba_id="
            + <?= (int) $lomba_id ?>;

    </script>

</body>

</html>