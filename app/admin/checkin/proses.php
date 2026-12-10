<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

include "../../config/koneksi.php";


// ==========================================
// CEK METHOD
// ==========================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header("Location: index.php");

    exit;
}


// ==========================================
// DATA
// ==========================================

$tiket_id = isset($_POST['tiket_id'])
    ? (int) $_POST['tiket_id']
    : 0;

$kode_tiket = trim(
    $_POST['kode_tiket'] ?? ''
);


if ($tiket_id <= 0 || $kode_tiket === '') {

    $_SESSION['error'] =
        "Data tiket tidak valid.";

    header("Location: index.php");

    exit;
}


$kode_tiket = mysqli_real_escape_string(
    $conn,
    $kode_tiket
);


// ==========================================
// TRANSAKSI
// ==========================================

mysqli_begin_transaction($conn);


try {


    // ======================================
    // AMBIL TIKET
    // ======================================

    $query = mysqli_query($conn, "

        SELECT

            t.id,
            t.kode_tiket,
            t.status AS status_tiket,
            t.gantangan_id,

            pb.status AS status_pembayaran,

            g.nomor_gantangan

        FROM tiket t

        LEFT JOIN pembayaran pb
            ON pb.tiket_id = t.id

        LEFT JOIN gantangan g
            ON g.id = t.gantangan_id

        WHERE t.id = '$tiket_id'

        AND t.kode_tiket = '$kode_tiket'

        LIMIT 1

        FOR UPDATE

    ");


    if (!$query || mysqli_num_rows($query) == 0) {

        throw new Exception(
            "Tiket tidak ditemukan."
        );
    }


    $tiket = mysqli_fetch_assoc($query);


    // ======================================
    // CEK SUDAH CHECK-IN
    // ======================================

    if ($tiket['status_tiket'] === 'checkin') {

        throw new Exception(
            "Tiket ini sudah melakukan check-in sebelumnya."
        );
    }


    // ======================================
    // CEK BATAL
    // ======================================

    if ($tiket['status_tiket'] === 'batal') {

        throw new Exception(
            "Tiket yang sudah dibatalkan tidak dapat melakukan check-in."
        );
    }


    // ======================================
    // CEK TIKET LUNAS
    // ======================================

    if ($tiket['status_tiket'] !== 'lunas') {

        throw new Exception(
            "Tiket belum berstatus LUNAS."
        );
    }


    // ======================================
    // CEK PEMBAYARAN
    // ======================================

    if ($tiket['status_pembayaran'] !== 'diterima') {

        throw new Exception(
            "Pembayaran belum diterima oleh admin."
        );
    }


    // ======================================
    // CEK GANTANGAN
    // ======================================

    if (
        empty($tiket['gantangan_id']) ||
        empty($tiket['nomor_gantangan'])
    ) {

        throw new Exception(
            "Tiket belum memiliki gantangan."
        );
    }


    // ======================================
    // UPDATE TIKET
    // ======================================

    $updateTiket = mysqli_query($conn, "

        UPDATE tiket

        SET status = 'checkin'

        WHERE id = '$tiket_id'

        AND kode_tiket = '$kode_tiket'

        AND status = 'lunas'

    ");


    if (!$updateTiket) {

        throw new Exception(
            "Gagal melakukan check-in."
        );
    }


    if (mysqli_affected_rows($conn) !== 1) {

        throw new Exception(
            "Tiket gagal di-check-in atau sudah diproses."
        );
    }


    // ======================================
    // GANTANGAN TETAP TERISI
    // ======================================

    if (!empty($tiket['gantangan_id'])) {

        $gantangan_id =
            (int) $tiket['gantangan_id'];


        mysqli_query($conn, "

            UPDATE gantangan

            SET status = 'terisi'

            WHERE id = '$gantangan_id'

        ");
    }


    // ======================================
    // COMMIT
    // ======================================

    mysqli_commit($conn);


    $_SESSION['success'] =
        "CHECK-IN BERHASIL! Tiket " .
        $tiket['kode_tiket'] .
        " dengan gantangan " .
        $tiket['nomor_gantangan'] .
        " telah berhasil melakukan check-in.";


} catch (Exception $e) {


    mysqli_rollback($conn);


    $_SESSION['error'] =
        $e->getMessage();

}


// ==========================================
// KEMBALI KE CHECK-IN
// ==========================================

header(
    "Location: index.php?kode=" .
    urlencode($kode_tiket)
);

exit;

?>