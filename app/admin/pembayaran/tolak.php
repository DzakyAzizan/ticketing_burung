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


$id = isset($_POST['id'])
    ? (int) $_POST['id']
    : 0;


if ($id <= 0) {

    $_SESSION['error'] =
        "ID pembayaran tidak valid.";

    header("Location: index.php");

    exit;
}


// ==========================================
// TRANSAKSI
// ==========================================

mysqli_begin_transaction($conn);


try {


    // ======================================
    // CEK PEMBAYARAN
    // ======================================

    $query = mysqli_query($conn, "

        SELECT
            pb.id,
            pb.tiket_id,
            pb.status

        FROM pembayaran pb

        WHERE pb.id = '$id'

        LIMIT 1

        FOR UPDATE

    ");


    if (!$query || mysqli_num_rows($query) == 0) {

        throw new Exception(
            "Data pembayaran tidak ditemukan."
        );
    }


    $data = mysqli_fetch_assoc($query);


    if ($data['status'] !== 'menunggu') {

        throw new Exception(
            "Pembayaran ini sudah diproses sebelumnya."
        );
    }


    // ======================================
    // TOLAK PEMBAYARAN
    // ======================================

    $updatePembayaran = mysqli_query($conn, "

        UPDATE pembayaran

        SET
            status = 'ditolak'

        WHERE id = '$id'

    ");


    if (!$updatePembayaran) {

        throw new Exception(
            "Gagal menolak pembayaran."
        );
    }


    // ======================================
    // KEMBALIKAN TIKET KE MENUNGGU
    // ======================================

    $updateTiket = mysqli_query($conn, "

        UPDATE tiket

        SET status = 'menunggu'

        WHERE id = '{$data['tiket_id']}'

        AND status != 'batal'

    ");


    if (!$updateTiket) {

        throw new Exception(
            "Gagal memperbarui status tiket."
        );
    }


    mysqli_commit($conn);


    $_SESSION['success'] =
        "Pembayaran berhasil ditolak. Peserta dapat mengunggah bukti pembayaran kembali.";


} catch (Exception $e) {


    mysqli_rollback($conn);


    $_SESSION['error'] =
        $e->getMessage();

}


header("Location: index.php");
exit;

?>