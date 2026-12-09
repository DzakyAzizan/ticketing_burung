<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/koneksi.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    die("ID peserta tidak valid.");
}

/* =========================================================
   FUNGSI RUPIAH
========================================================= */

if (!function_exists('rupiah')) {

    function rupiah($angka)
    {
        return 'Rp ' . number_format(
            (float) $angka,
            0,
            ',',
            '.'
        );
    }
}


/* =========================================================
   AMBIL DATA PESERTA
========================================================= */

$stmt = mysqli_prepare($conn, "
    SELECT
        id,
        kode_peserta,
        nama,
        no_hp,
        alamat,
        created_at
    FROM peserta
    WHERE id = ?
    LIMIT 1
");

if (!$stmt) {
    die(
        "Query peserta gagal: " .
        mysqli_error($conn)
    );
}

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$resultPeserta = mysqli_stmt_get_result($stmt);

$peserta = mysqli_fetch_assoc(
    $resultPeserta
);

mysqli_stmt_close($stmt);


/* =========================================================
   JIKA PESERTA TIDAK DITEMUKAN
========================================================= */

if (!$peserta) {

    $resultSemuaPeserta = mysqli_query(
        $conn,
        "
        SELECT
            id,
            kode_peserta,
            nama,
            no_hp
        FROM peserta
        ORDER BY id ASC
        "
    );

    ?>

    <!DOCTYPE html>
    <html lang="id">

    <head>

        <meta charset="UTF-8">

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1.0"
        >

        <title>Peserta Tidak Ditemukan</title>

        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
            rel="stylesheet"
        >

        <style>

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                min-height: 100vh;
                background: #080808;
                color: #fff;
                font-family: Arial, Helvetica, sans-serif;
            }

            .wrapper {
                padding: 40px 20px;
            }

            .container {
                max-width: 1000px;
                margin: auto;
            }

            .card {
                background: #121212;
                border: 1px solid #2b2b2b;
                border-radius: 18px;
                overflow: hidden;
                box-shadow: 0 15px 40px rgba(0,0,0,.4);
            }

            .header {
                padding: 25px;
                border-bottom: 1px solid #292929;
                background: linear-gradient(
                    135deg,
                    #181818,
                    #0d0d0d
                );
            }

            .header h1 {
                margin: 0;
                color: #d4af37;
                font-size: 25px;
            }

            .header p {
                margin: 8px 0 0;
                color: #888;
            }

            .content {
                padding: 25px;
            }

            .warning {
                padding: 18px;
                border-radius: 12px;
                background: rgba(234,179,8,.08);
                border: 1px solid rgba(212,175,55,.35);
                color: #e8ca67;
                margin-bottom: 25px;
                line-height: 1.7;
            }

            .warning strong {
                color: #fff;
            }

            .table-wrap {
                overflow-x: auto;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                min-width: 700px;
            }

            th {
                text-align: left;
                padding: 14px;
                background: #0b0b0b;
                color: #999;
                font-size: 12px;
                text-transform: uppercase;
                border-bottom: 1px solid #292929;
            }

            td {
                padding: 15px 14px;
                border-bottom: 1px solid #222;
                color: #ddd;
            }

            tr:hover td {
                background: #181818;
            }

            .id {
                color: #d4af37;
                font-weight: bold;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                gap: 7px;
                padding: 9px 13px;
                background: #d4af37;
                color: #111;
                border-radius: 8px;
                font-size: 13px;
                font-weight: bold;
                text-decoration: none;
            }

            .btn:hover {
                background: #f0d46b;
            }

            .back {
                margin-top: 22px;
            }

            .back a {
                color: #d4af37;
                text-decoration: none;
            }

            .empty {
                padding: 30px;
                text-align: center;
                color: #777;
            }

        </style>

    </head>

    <body>

        <div class="wrapper">

            <div class="container">

                <div class="card">

                    <div class="header">

                        <h1>
                            <i class="bi bi-person-x"></i>
                            Data Peserta Tidak Ditemukan
                        </h1>

                        <p>
                            Sistem tidak menemukan peserta dengan ID tersebut.
                        </p>

                    </div>


                    <div class="content">

                        <div class="warning">

                            ID yang dibuka:

                            <strong>
                                <?= $id ?>
                            </strong>

                            <br>

                            Peserta dengan ID tersebut tidak tersedia
                            di tabel <strong>peserta</strong>.

                            <br><br>

                            Silakan pilih peserta yang tersedia di bawah.

                        </div>


                        <?php if (
                            $resultSemuaPeserta &&
                            mysqli_num_rows($resultSemuaPeserta) > 0
                        ): ?>

                            <div class="table-wrap">

                                <table>

                                    <thead>

                                        <tr>

                                            <th>ID</th>

                                            <th>Kode Peserta</th>

                                            <th>Nama</th>

                                            <th>No. HP</th>

                                            <th>Aksi</th>

                                        </tr>

                                    </thead>

                                    <tbody>

                                    <?php while (
                                        $p = mysqli_fetch_assoc(
                                            $resultSemuaPeserta
                                        )
                                    ): ?>

                                        <tr>

                                            <td>

                                                <span class="id">

                                                    #<?= $p['id'] ?>

                                                </span>

                                            </td>

                                            <td>

                                                <?= htmlspecialchars(
                                                    $p['kode_peserta']
                                                ) ?>

                                            </td>

                                            <td>

                                                <strong>

                                                    <?= htmlspecialchars(
                                                        $p['nama']
                                                    ) ?>

                                                </strong>

                                            </td>

                                            <td>

                                                <?= htmlspecialchars(
                                                    $p['no_hp']
                                                ) ?>

                                            </td>

                                            <td>

                                                <a
                                                    href="detail.php?id=<?= $p['id'] ?>"
                                                    class="btn"
                                                >

                                                    <i class="bi bi-eye"></i>

                                                    Lihat Detail

                                                </a>

                                            </td>

                                        </tr>

                                    <?php endwhile; ?>

                                    </tbody>

                                </table>

                            </div>

                        <?php else: ?>

                            <div class="empty">

                                <i
                                    class="bi bi-people"
                                    style="font-size:40px;"
                                ></i>

                                <br><br>

                                <strong>
                                    Belum ada data peserta.
                                </strong>

                                <br>

                                Silakan lakukan pendaftaran peserta terlebih dahulu.

                            </div>

                        <?php endif; ?>


                        <div class="back">

                            <a href="index.php">

                                <i class="bi bi-arrow-left"></i>

                                Kembali ke Data Peserta

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </body>

    </html>

    <?php

    exit;
}


/* =========================================================
   AMBIL DATA BURUNG
========================================================= */

$stmt = mysqli_prepare($conn, "
    SELECT
        id,
        nama_burung,
        jenis_burung
    FROM burung
    WHERE peserta_id = ?
    ORDER BY id DESC
");

if (!$stmt) {
    die(
        "Query burung gagal: " .
        mysqli_error($conn)
    );
}

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$resultBurung = mysqli_stmt_get_result($stmt);

$burungList = [];

while (
    $row = mysqli_fetch_assoc(
        $resultBurung
    )
) {

    $burungList[] = $row;

}

mysqli_stmt_close($stmt);


/* =========================================================
   AMBIL DATA TIKET
========================================================= */

$stmt = mysqli_prepare($conn, "
    SELECT

        t.id,
        t.kode_tiket,
        t.harga,
        t.status AS status_tiket,
        t.created_at,

        b.nama_burung,
        b.jenis_burung,

        k.nama_kelas,
        k.jenis_burung AS jenis_kelas,

        l.nama_lomba,
        l.tanggal,
        l.lokasi,

        g.nomor_gantangan,

        p.status AS status_pembayaran,
        p.metode,
        p.tanggal_bayar

    FROM tiket t

    LEFT JOIN burung b
        ON b.id = t.burung_id

    LEFT JOIN kelas_lomba k
        ON k.id = t.kelas_id

    LEFT JOIN lomba l
        ON l.id = t.lomba_id

    LEFT JOIN gantangan g
        ON g.id = t.gantangan_id

    LEFT JOIN pembayaran p
        ON p.tiket_id = t.id

    WHERE t.peserta_id = ?

    ORDER BY t.id DESC
");

if (!$stmt) {
    die(
        "Query tiket gagal: " .
        mysqli_error($conn)
    );
}

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$resultTiket = mysqli_stmt_get_result($stmt);

$tiketList = [];

while (
    $row = mysqli_fetch_assoc(
        $resultTiket
    )
) {

    $tiketList[] = $row;

}

mysqli_stmt_close($stmt);


/* =========================================================
   STATISTIK
========================================================= */

$jumlahBurung = count(
    $burungList
);

$jumlahTiket = count(
    $tiketList
);

$jumlahLunas = 0;

$jumlahCheckin = 0;

$totalPembayaran = 0;

foreach ($tiketList as $tiket) {

    if (
        $tiket['status_tiket'] === 'lunas' ||
        $tiket['status_tiket'] === 'checkin'
    ) {

        $jumlahLunas++;

        $totalPembayaran +=
            (float) $tiket['harga'];
    }

    if (
        $tiket['status_tiket'] === 'checkin'
    ) {

        $jumlahCheckin++;

    }

}


/* =========================================================
   BADGE TIKET
========================================================= */

function statusTiketBadge($status)
{

    switch ($status) {

        case 'lunas':

            return '
                <span class="badge success">
                    LUNAS
                </span>
            ';

        case 'checkin':

            return '
                <span class="badge info">
                    CHECK-IN
                </span>
            ';

        case 'menunggu':

            return '
                <span class="badge warning">
                    MENUNGGU
                </span>
            ';

        case 'batal':

            return '
                <span class="badge danger">
                    BATAL
                </span>
            ';

        default:

            return '
                <span class="badge">
                    ' . htmlspecialchars($status) . '
                </span>
            ';
    }

}


/* =========================================================
   BADGE PEMBAYARAN
========================================================= */

function statusBayarBadge($status)
{

    switch ($status) {

        case 'diterima':

            return '
                <span class="badge success">
                    DITERIMA
                </span>
            ';

        case 'menunggu':

            return '
                <span class="badge warning">
                    MENUNGGU
                </span>
            ';

        case 'ditolak':

            return '
                <span class="badge danger">
                    DITOLAK
                </span>
            ';

        default:

            return '
                <span class="badge muted">
                    BELUM ADA
                </span>
            ';
    }

}

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Detail Peserta -
        <?= htmlspecialchars($peserta['nama']) ?>
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet"
    >

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #080808;
            color: #f5f5f5;
            font-family: Arial, Helvetica, sans-serif;
        }

        a {
            text-decoration: none;
        }

        .wrapper {
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .title h1 {
            margin: 0;
            font-size: 28px;
            color: #d4af37;
        }

        .title p {
            margin: 7px 0 0;
            color: #999;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 10px;
            border: 1px solid #333;
            color: #fff;
            background: #141414;
            transition: .2s;
        }

        .btn:hover {
            border-color: #d4af37;
            color: #d4af37;
        }

        .profile {
            background: linear-gradient(
                145deg,
                #171717,
                #0d0d0d
            );

            border: 1px solid #292929;
            border-radius: 18px;
            padding: 25px;
            margin-bottom: 22px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 25px;
        }

        .avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #d4af37;
            color: #111;
            font-size: 30px;
            font-weight: bold;
        }

        .profile-header h2 {
            margin: 0 0 6px;
            font-size: 24px;
        }

        .profile-header span {
            color: #d4af37;
            font-size: 14px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .info-box {
            background: #101010;
            border: 1px solid #292929;
            padding: 16px;
            border-radius: 12px;
        }

        .info-box label {
            display: block;
            font-size: 12px;
            color: #777;
            margin-bottom: 7px;
            text-transform: uppercase;
        }

        .info-box strong {
            font-size: 15px;
            color: #eee;
        }

        .address {
            margin-top: 15px;
            background: #101010;
            border: 1px solid #292929;
            padding: 16px;
            border-radius: 12px;
        }

        .address label {
            display: block;
            font-size: 12px;
            color: #777;
            margin-bottom: 7px;
        }

        .address div {
            color: #ddd;
            line-height: 1.6;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 22px;
        }

        .stat {
            background: #111;
            border: 1px solid #292929;
            border-radius: 15px;
            padding: 20px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(212,175,55,.12);
            color: #d4af37;
            font-size: 20px;
            margin-bottom: 13px;
        }

        .stat h3 {
            margin: 0;
            font-size: 24px;
        }

        .stat p {
            margin: 5px 0 0;
            color: #777;
            font-size: 13px;
        }

        .card {
            background: #111;
            border: 1px solid #292929;
            border-radius: 16px;
            margin-bottom: 22px;
            overflow: hidden;
        }

        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #292929;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header h3 {
            margin: 0;
            font-size: 17px;
        }

        .card-header h3 i {
            color: #d4af37;
            margin-right: 7px;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            text-align: left;
            font-size: 12px;
            color: #888;
            padding: 14px 18px;
            background: #0c0c0c;
            border-bottom: 1px solid #292929;
            text-transform: uppercase;
        }

        td {
            padding: 15px 18px;
            border-bottom: 1px solid #202020;
            font-size: 14px;
            color: #ddd;
        }

        tr:hover td {
            background: #151515;
        }

        .badge {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: bold;
            background: #333;
            color: #fff;
        }

        .badge.success {
            background: rgba(34,197,94,.14);
            color: #4ade80;
        }

        .badge.info {
            background: rgba(59,130,246,.14);
            color: #60a5fa;
        }

        .badge.warning {
            background: rgba(234,179,8,.14);
            color: #facc15;
        }

        .badge.danger {
            background: rgba(239,68,68,.14);
            color: #f87171;
        }

        .badge.muted {
            color: #999;
        }

        .bird-name {
            font-weight: bold;
            color: #fff;
        }

        .bird-type {
            color: #888;
            font-size: 12px;
            margin-top: 4px;
        }

        .empty {
            padding: 35px;
            text-align: center;
            color: #777;
        }

        .footer-note {
            text-align: center;
            color: #555;
            padding: 20px 0;
            font-size: 12px;
        }

        @media (max-width: 900px) {

            .info-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media (max-width: 600px) {

            .wrapper {
                padding: 15px;
            }

            .info-grid,
            .stats {
                grid-template-columns: 1fr;
            }

            .profile-header {
                align-items: flex-start;
            }

        }

    </style>

</head>

<body>

<div class="wrapper">

<div class="container">


    <!-- =====================================================
         HEADER
    ====================================================== -->

    <div class="topbar">

        <div class="title">

            <h1>

                <i class="bi bi-person-vcard"></i>

                Detail Peserta

            </h1>

            <p>
                Informasi lengkap peserta lomba
            </p>

        </div>


        <a
            href="index.php"
            class="btn"
        >

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>


    <!-- =====================================================
         PROFIL PESERTA
    ====================================================== -->

    <div class="profile">

        <div class="profile-header">

            <div class="avatar">

                <?= strtoupper(
                    substr(
                        $peserta['nama'],
                        0,
                        1
                    )
                ) ?>

            </div>


            <div>

                <h2>

                    <?= htmlspecialchars(
                        $peserta['nama']
                    ) ?>

                </h2>

                <span>

                    <?= htmlspecialchars(
                        $peserta['kode_peserta']
                    ) ?>

                </span>

            </div>

        </div>


        <div class="info-grid">


            <div class="info-box">

                <label>
                    <i class="bi bi-person"></i>
                    Nama Peserta
                </label>

                <strong>

                    <?= htmlspecialchars(
                        $peserta['nama']
                    ) ?>

                </strong>

            </div>


            <div class="info-box">

                <label>
                    <i class="bi bi-upc-scan"></i>
                    Kode Peserta
                </label>

                <strong>

                    <?= htmlspecialchars(
                        $peserta['kode_peserta']
                    ) ?>

                </strong>

            </div>


            <div class="info-box">

                <label>
                    <i class="bi bi-phone"></i>
                    No. HP
                </label>

                <strong>

                    <?= htmlspecialchars(
                        $peserta['no_hp']
                    ) ?>

                </strong>

            </div>


            <div class="info-box">

                <label>
                    <i class="bi bi-calendar"></i>
                    Terdaftar
                </label>

                <strong>

                    <?= date(
                        'd-m-Y H:i',
                        strtotime(
                            $peserta['created_at']
                        )
                    ) ?>

                </strong>

            </div>


        </div>


        <div class="address">

            <label>

                <i class="bi bi-geo-alt"></i>

                Alamat

            </label>

            <div>

                <?php

                if (!empty($peserta['alamat'])) {

                    echo nl2br(
                        htmlspecialchars(
                            $peserta['alamat']
                        )
                    );

                } else {

                    echo '-';

                }

                ?>

            </div>

        </div>

    </div>


    <!-- =====================================================
         STATISTIK
    ====================================================== -->

    <div class="stats">


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-twitter"></i>

            </div>

            <h3>
                <?= $jumlahBurung ?>
            </h3>

            <p>
                Jumlah Burung
            </p>

        </div>


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-ticket-perforated"></i>

            </div>

            <h3>
                <?= $jumlahTiket ?>
            </h3>

            <p>
                Total Tiket
            </p>

        </div>


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-check-circle"></i>

            </div>

            <h3>
                <?= $jumlahLunas ?>
            </h3>

            <p>
                Tiket Lunas
            </p>

        </div>


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-cash-stack"></i>

            </div>

            <h3>
                <?= rupiah($totalPembayaran) ?>
            </h3>

            <p>
                Total Pembayaran
            </p>

        </div>


    </div>


    <!-- =====================================================
         DATA BURUNG
    ====================================================== -->

    <div class="card">

        <div class="card-header">

            <h3>

                <i class="bi bi-twitter"></i>

                Data Burung

            </h3>

            <span>
                <?= $jumlahBurung ?> burung
            </span>

        </div>


        <?php if ($jumlahBurung > 0): ?>


            <div class="table-wrap">

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Nama Burung</th>

                            <th>Jenis Burung</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php

                    $no = 1;

                    foreach (
                        $burungList
                        as $burung
                    ):

                    ?>

                        <tr>

                            <td>
                                <?= $no++ ?>
                            </td>

                            <td>

                                <div class="bird-name">

                                    <?= htmlspecialchars(
                                        $burung['nama_burung']
                                    ) ?>

                                </div>

                            </td>

                            <td>

                                <?= htmlspecialchars(
                                    $burung['jenis_burung']
                                ) ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>


        <?php else: ?>


            <div class="empty">

                <i
                    class="bi bi-twitter"
                    style="font-size:35px;"
                ></i>

                <br><br>

                Peserta ini belum memiliki
                data burung.

            </div>


        <?php endif; ?>

    </div>


    <!-- =====================================================
         RIWAYAT TIKET
    ====================================================== -->

    <div class="card">

        <div class="card-header">

            <h3>

                <i class="bi bi-ticket-perforated"></i>

                Riwayat Tiket

            </h3>

            <span>
                <?= $jumlahTiket ?> tiket
            </span>

        </div>


        <?php if ($jumlahTiket > 0): ?>


            <div class="table-wrap">

                <table>

                    <thead>

                        <tr>

                            <th>Tiket</th>

                            <th>Lomba</th>

                            <th>Burung</th>

                            <th>Kelas</th>

                            <th>Gantangan</th>

                            <th>Harga</th>

                            <th>Pembayaran</th>

                            <th>Status</th>

                        </tr>

                    </thead>


                    <tbody>


                    <?php foreach (
                        $tiketList
                        as $tiket
                    ): ?>


                        <tr>


                            <td>

                                <strong>

                                    <?= htmlspecialchars(
                                        $tiket['kode_tiket']
                                    ) ?>

                                </strong>

                            </td>


                            <td>

                                <strong>

                                    <?= htmlspecialchars(
                                        $tiket['nama_lomba']
                                        ?? '-'
                                    ) ?>

                                </strong>

                                <?php if (
                                    !empty(
                                        $tiket['tanggal']
                                    )
                                ): ?>

                                    <div class="bird-type">

                                        <?= date(
                                            'd-m-Y',
                                            strtotime(
                                                $tiket['tanggal']
                                            )
                                        ) ?>

                                    </div>

                                <?php endif; ?>

                            </td>


                            <td>

                                <div class="bird-name">

                                    <?= htmlspecialchars(
                                        $tiket['nama_burung']
                                        ?? '-'
                                    ) ?>

                                </div>

                                <div class="bird-type">

                                    <?= htmlspecialchars(
                                        $tiket['jenis_burung']
                                        ?? '-'
                                    ) ?>

                                </div>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $tiket['nama_kelas']
                                    ?? '-'
                                ) ?>

                                <div class="bird-type">

                                    <?= htmlspecialchars(
                                        $tiket['jenis_kelas']
                                        ?? ''
                                    ) ?>

                                </div>

                            </td>


                            <td>

                                <?php if (
                                    !empty(
                                        $tiket['nomor_gantangan']
                                    )
                                ): ?>

                                    <span class="badge info">

                                        <?= htmlspecialchars(
                                            $tiket[
                                                'nomor_gantangan'
                                            ]
                                        ) ?>

                                    </span>

                                <?php else: ?>

                                    <span class="badge muted">

                                        Belum

                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?= rupiah(
                                    $tiket['harga']
                                ) ?>

                            </td>


                            <td>

                                <?= statusBayarBadge(
                                    $tiket[
                                        'status_pembayaran'
                                    ]
                                ) ?>

                            </td>


                            <td>

                                <?= statusTiketBadge(
                                    $tiket[
                                        'status_tiket'
                                    ]
                                ) ?>

                            </td>


                        </tr>


                    <?php endforeach; ?>


                    </tbody>

                </table>

            </div>


        <?php else: ?>


            <div class="empty">

                <i
                    class="bi bi-ticket-perforated"
                    style="font-size:35px;"
                ></i>

                <br><br>

                Peserta ini belum memiliki
                tiket.

            </div>


        <?php endif; ?>

    </div>


    <div class="footer-note">

        Sistem Ticketing Lomba Burung

        &copy;

        <?= date('Y') ?>

    </div>


</div>

</div>

</body>

</html>