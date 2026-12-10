<?php

include "config/koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$kelas_id      = (int) ($_POST['kelas_id'] ?? 0);
$nama          = trim($_POST['nama'] ?? '');
$no_hp         = trim($_POST['no_hp'] ?? '');
$alamat        = trim($_POST['alamat'] ?? '');
$nama_burung   = trim($_POST['nama_burung'] ?? '');
$jenis_burung  = trim($_POST['jenis_burung'] ?? '');

if (
    $kelas_id <= 0 ||
    $nama === '' ||
    $no_hp === '' ||
    $nama_burung === '' ||
    $jenis_burung === ''
) {
    echo "<script>
        alert('Data pendaftaran belum lengkap.');
        history.back();
    </script>";
    exit;
}

/*
|--------------------------------------------------------------------------
| Ambil data kelas
|--------------------------------------------------------------------------
*/

$stmt = mysqli_prepare($conn, "
    SELECT
        k.id,
        k.lomba_id,
        k.nama_kelas,
        k.jenis_burung,
        k.harga,
        k.kuota,
        k.status,
        l.nama_lomba,
        l.tanggal
    FROM kelas_lomba k
    INNER JOIN lomba l ON l.id = k.lomba_id
    WHERE k.id = ?
      AND k.status = 'aktif'
      AND l.status = 'aktif'
    LIMIT 1
");

mysqli_stmt_bind_param($stmt, "i", $kelas_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$kelas = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$kelas) {
    echo "<script>
        alert('Kelas lomba tidak ditemukan atau sudah tidak aktif.');
        window.location='index.php';
    </script>";
    exit;
}

/*
|--------------------------------------------------------------------------
| Cek kuota
|--------------------------------------------------------------------------
*/

$stmt = mysqli_prepare($conn, "
    SELECT COUNT(*) AS jumlah
    FROM tiket
    WHERE kelas_id = ?
      AND status <> 'batal'
");

mysqli_stmt_bind_param($stmt, "i", $kelas_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$dataKuota = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

$jumlahPeserta = (int) $dataKuota['jumlah'];

if ($jumlahPeserta >= (int) $kelas['kuota']) {
    echo "<script>
        alert('Maaf, kuota kelas ini sudah penuh.');
        window.location='daftar.php?kelas={$kelas_id}';
    </script>";
    exit;
}

/*
|--------------------------------------------------------------------------
| Generate kode peserta
|--------------------------------------------------------------------------
*/

$kodePeserta = 'PSR-' . date('YmdHis') . '-' . rand(100, 999);

/*
|--------------------------------------------------------------------------
| Generate kode tiket
|--------------------------------------------------------------------------
*/

$kodeTiket = 'TKT-' . date('YmdHis') . '-' . rand(100, 999);

/*
|--------------------------------------------------------------------------
| Mulai transaksi
|--------------------------------------------------------------------------
*/

mysqli_begin_transaction($conn);

try {

    /*
    |--------------------------------------------------------------------------
    | Simpan peserta
    |--------------------------------------------------------------------------
    */

    $stmt = mysqli_prepare($conn, "
        INSERT INTO peserta
        (
            kode_peserta,
            nama,
            no_hp,
            alamat
        )
        VALUES (?, ?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $kodePeserta,
        $nama,
        $no_hp,
        $alamat
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal menyimpan data peserta.");
    }

    $peserta_id = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt);

    /*
    |--------------------------------------------------------------------------
    | Simpan burung
    |--------------------------------------------------------------------------
    */

    $stmt = mysqli_prepare($conn, "
        INSERT INTO burung
        (
            peserta_id,
            nama_burung,
            jenis_burung
        )
        VALUES (?, ?, ?)
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "iss",
        $peserta_id,
        $nama_burung,
        $jenis_burung
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal menyimpan data burung.");
    }

    $burung_id = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt);

    /*
    |--------------------------------------------------------------------------
    | Cari gantangan kosong
    |--------------------------------------------------------------------------
    */

    $stmt = mysqli_prepare($conn, "
        SELECT id
        FROM gantangan
        WHERE lomba_id = ?
          AND status = 'tersedia'
        ORDER BY id ASC
        LIMIT 1
        FOR UPDATE
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $kelas['lomba_id']
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal mencari gantangan.");
    }

    $result = mysqli_stmt_get_result($stmt);
    $gantangan = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    /*
    |--------------------------------------------------------------------------
    | Kalau gantangan tersedia, langsung pesan
    |--------------------------------------------------------------------------
    */

    $gantangan_id = null;

    if ($gantangan) {

        $gantangan_id = (int) $gantangan['id'];

        $stmt = mysqli_prepare($conn, "
            UPDATE gantangan
            SET status = 'terisi'
            WHERE id = ?
        ");

        mysqli_stmt_bind_param(
            $stmt,
            "i",
            $gantangan_id
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Gagal mengunci gantangan.");
        }

        mysqli_stmt_close($stmt);
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan tiket
    |--------------------------------------------------------------------------
    */

    $harga = (float) $kelas['harga'];

    $stmt = mysqli_prepare($conn, "
        INSERT INTO tiket
        (
            kode_tiket,
            lomba_id,
            kelas_id,
            peserta_id,
            burung_id,
            gantangan_id,
            harga,
            status
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, 'menunggu')
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "siiiiid",
        $kodeTiket,
        $kelas['lomba_id'],
        $kelas_id,
        $peserta_id,
        $burung_id,
        $gantangan_id,
        $harga
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal membuat tiket.");
    }

    $tiket_id = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt);

    /*
    |--------------------------------------------------------------------------
    | Buat data pembayaran
    |--------------------------------------------------------------------------
    */

    $stmt = mysqli_prepare($conn, "
        INSERT INTO pembayaran
        (
            tiket_id,
            metode,
            status
        )
        VALUES (?, 'Transfer Bank', 'menunggu')
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $tiket_id
    );

    if (!mysqli_stmt_execute($stmt)) {
        throw new Exception("Gagal membuat data pembayaran.");
    }

    mysqli_stmt_close($stmt);

    /*
    |--------------------------------------------------------------------------
    | Commit
    |--------------------------------------------------------------------------
    */

    mysqli_commit($conn);

    /*
    |--------------------------------------------------------------------------
    | Redirect ke tiket
    |--------------------------------------------------------------------------
    */

    header(
    "Location: riwayat.php?hp=" .
    urlencode($no_hp) .
    "&baru=" .
    urlencode($kodeTiket)
);

    exit;

} catch (Exception $e) {

    mysqli_rollback($conn);

    echo "<script>
        alert(" . json_encode($e->getMessage()) . ");
        history.back();
    </script>";

    exit;
}
?>