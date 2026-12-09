<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

include "../../config/koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$lomba_baru_id = (int) $_GET['id'];

if ($lomba_baru_id <= 0) {
    header("Location: index.php");
    exit;
}


/* =========================
   CEK LOMBA BARU
========================= */

$queryLomba = mysqli_query($conn, "
    SELECT *
    FROM lomba
    WHERE id = '$lomba_baru_id'
    LIMIT 1
");

$lombaBaru = mysqli_fetch_assoc($queryLomba);

if (!$lombaBaru) {
    header("Location: index.php");
    exit;
}


/* =========================
   CARI LOMBA SEBELUMNYA
========================= */

$queryLombaLama = mysqli_query($conn, "
    SELECT *
    FROM lomba
    WHERE id != '$lomba_baru_id'
    ORDER BY id DESC
    LIMIT 1
");

$lombaLama = mysqli_fetch_assoc($queryLombaLama);


/* =========================
   JIKA TIDAK ADA LOMBA LAMA
========================= */

if (!$lombaLama) {

    $_SESSION['error'] = "Belum ada lomba sebelumnya untuk dijadikan sumber.";

    header("Location: index.php");
    exit;
}

$lomba_lama_id = (int) $lombaLama['id'];


/* =========================
   CEK APAKAH SUDAH ADA KELAS
========================= */

$cekKelas = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM kelas_lomba
    WHERE lomba_id = '$lomba_baru_id'
");

$dataKelas = mysqli_fetch_assoc($cekKelas);

if ($dataKelas['total'] > 0) {

    $_SESSION['error'] = "Lomba ini sudah memiliki kelas. Duplikasi tidak dapat dilakukan lagi.";

    header("Location: index.php");
    exit;
}


/* =========================
   MULAI TRANSAKSI
========================= */

mysqli_begin_transaction($conn);

try {

    /* =========================
       AMBIL KELAS LAMA
    ========================= */

    $queryKelas = mysqli_query($conn, "
        SELECT *
        FROM kelas_lomba
        WHERE lomba_id = '$lomba_lama_id'
        ORDER BY id ASC
    ");

    if (!$queryKelas) {
        throw new Exception("Gagal mengambil data kelas lama.");
    }


    /* =========================
       DUPLIKASI KELAS
    ========================= */

    while ($kelas = mysqli_fetch_assoc($queryKelas)) {

        $nama_kelas  = mysqli_real_escape_string($conn, $kelas['nama_kelas']);
        $jenis_burung = mysqli_real_escape_string($conn, $kelas['jenis_burung']);

        $harga = (float) $kelas['harga'];
        $kuota = (int) $kelas['kuota'];

        $juara1 = (float) $kelas['juara1'];
        $juara2 = (float) $kelas['juara2'];
        $juara3 = (float) $kelas['juara3'];
        $juara4 = (float) $kelas['juara4'];
        $juara5 = (float) $kelas['juara5'];

        $status = mysqli_real_escape_string($conn, $kelas['status']);

        $insertKelas = mysqli_query($conn, "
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
                '$lomba_baru_id',
                '$nama_kelas',
                '$jenis_burung',
                '$harga',
                '$kuota',
                '$juara1',
                '$juara2',
                '$juara3',
                '$juara4',
                '$juara5',
                '$status'
            )
        ");

        if (!$insertKelas) {
            throw new Exception(
                "Gagal menyalin kelas: " . $nama_kelas
            );
        }
    }


    /* =========================
       BUAT 50 GANTANGAN
    ========================= */

    for ($i = 1; $i <= 50; $i++) {

        $nomor = "A-" . str_pad($i, 3, "0", STR_PAD_LEFT);

        $insertGantangan = mysqli_query($conn, "
            INSERT INTO gantangan
            (
                lomba_id,
                nomor_gantangan,
                status
            )
            VALUES
            (
                '$lomba_baru_id',
                '$nomor',
                'tersedia'
            )
        ");

        if (!$insertGantangan) {
            throw new Exception(
                "Gagal membuat gantangan nomor $nomor."
            );
        }
    }


    /* =========================
       COMMIT
    ========================= */

    mysqli_commit($conn);

    $_SESSION['success'] =
        "Berhasil menyalin kelas dari lomba sebelumnya dan membuat 50 gantangan.";

} catch (Exception $e) {

    mysqli_rollback($conn);

    $_SESSION['error'] =
        "Proses gagal: " . $e->getMessage();
}


/* =========================
   KEMBALI
========================= */

header("Location: index.php");
exit;
?>