<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$lomba_id = (int) ($_POST['lomba_id'] ?? 0);

$nama_kelas = trim($_POST['nama_kelas'] ?? '');
$jenis_burung = trim($_POST['jenis_burung'] ?? '');

$harga = (float) ($_POST['harga'] ?? 0);
$kuota = (int) ($_POST['kuota'] ?? 0);

$juara1 = (float) ($_POST['juara1'] ?? 0);
$juara2 = (float) ($_POST['juara2'] ?? 0);
$juara3 = (float) ($_POST['juara3'] ?? 0);
$juara4 = (float) ($_POST['juara4'] ?? 0);
$juara5 = (float) ($_POST['juara5'] ?? 0);

if (
    $id <= 0 ||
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

if ($harga < 0 || $kuota <= 0) {
    die("
        <script>
            alert('Harga atau kuota tidak valid.');
            history.back();
        </script>
    ");
}


/* CEK KELAS */

$stmt = mysqli_prepare(
    $conn,
    "
    SELECT id, lomba_id
    FROM kelas_lomba
    WHERE id = ?
    LIMIT 1
    "
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$dataKelas = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$dataKelas) {
    die("
        <script>
            alert('Kelas tidak ditemukan.');
            window.location='index.php';
        </script>
    ");
}


/* PASTIKAN LOMBA SAMA */

if ((int) $dataKelas['lomba_id'] !== $lomba_id) {
    die("
        <script>
            alert('Lomba kelas tidak sesuai.');
            window.location='index.php';
        </script>
    ");
}


/* HITUNG TIKET */

$stmt = mysqli_prepare(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM tiket
    WHERE kelas_id = ?
    "
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$dataTiket = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

$jumlahTiket = (int) ($dataTiket['total'] ?? 0);

if ($kuota < $jumlahTiket) {
    die("
        <script>
            alert(
                'Kuota tidak boleh lebih kecil dari jumlah tiket yang sudah ada.'
            );

            window.location='edit.php?id={$id}';
        </script>
    ");
}


/* CEK NAMA DUPLIKAT */

$stmt = mysqli_prepare(
    $conn,
    "
    SELECT id
    FROM kelas_lomba
    WHERE lomba_id = ?
    AND id != ?
    AND LOWER(TRIM(nama_kelas))
        = LOWER(TRIM(?))
    LIMIT 1
    "
);

mysqli_stmt_bind_param(
    $stmt,
    "iis",
    $lomba_id,
    $id,
    $nama_kelas
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$duplicate = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if ($duplicate) {
    die("
        <script>
            alert(
                'Nama kelas tersebut sudah digunakan pada lomba ini.'
            );

            window.location='edit.php?id={$id}';
        </script>
    ");
}


/* UPDATE */

$stmt = mysqli_prepare(
    $conn,
    "
    UPDATE kelas_lomba
    SET
        nama_kelas = ?,
        jenis_burung = ?,
        harga = ?,
        kuota = ?,
        juara1 = ?,
        juara2 = ?,
        juara3 = ?,
        juara4 = ?,
        juara5 = ?
    WHERE id = ?
    AND lomba_id = ?
    "
);


/*
    s = nama_kelas
    s = jenis_burung
    d = harga
    i = kuota
    d = juara1
    d = juara2
    d = juara3
    d = juara4
    d = juara5
    i = id
    i = lomba_id
*/

mysqli_stmt_bind_param(
    $stmt,
    "ssdidddddii",
    $nama_kelas,
    $jenis_burung,
    $harga,
    $kuota,
    $juara1,
    $juara2,
    $juara3,
    $juara4,
    $juara5,
    $id,
    $lomba_id
);

$berhasil = mysqli_stmt_execute($stmt);

$error = mysqli_error($conn);

mysqli_stmt_close($stmt);


if ($berhasil) {

    header(
        "Location: index.php?lomba_id={$lomba_id}"
    );

    exit;
}


die("
    <script>
        alert(
            " . json_encode(
                "Gagal mengubah kelas: " . $error
            ) . "
        );

        window.location='edit.php?id={$id}';
    </script>
");