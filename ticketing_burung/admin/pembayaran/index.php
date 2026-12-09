<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

include "../../config/koneksi.php";


// ==========================================
// NOTIFIKASI
// ==========================================

$success = $_SESSION['success'] ?? '';
$error   = $_SESSION['error'] ?? '';

unset($_SESSION['success']);
unset($_SESSION['error']);


// ==========================================
// FILTER
// ==========================================

$status = $_GET['status'] ?? '';

$statusValid = [
    '',
    'menunggu',
    'diterima',
    'ditolak'
];

if (!in_array($status, $statusValid, true)) {
    $status = '';
}


// ==========================================
// QUERY
// ==========================================

$where = '';

if ($status !== '') {

    $statusSql = mysqli_real_escape_string(
        $conn,
        $status
    );

    $where = "
        WHERE pb.status = '$statusSql'
    ";
}


$query = mysqli_query($conn, "

    SELECT

        pb.id AS pembayaran_id,
        pb.tiket_id,
        pb.metode,
        pb.bukti,
        pb.status AS status_pembayaran,
        pb.tanggal_bayar,

        t.kode_tiket,
        t.harga,
        t.status AS status_tiket,

        p.nama AS nama_peserta,
        p.no_hp,

        b.nama_burung,

        k.nama_kelas,

        l.nama_lomba,

        g.nomor_gantangan

    FROM pembayaran pb

    INNER JOIN tiket t
        ON t.id = pb.tiket_id

    INNER JOIN peserta p
        ON p.id = t.peserta_id

    INNER JOIN burung b
        ON b.id = t.burung_id

    INNER JOIN kelas_lomba k
        ON k.id = t.kelas_id

    INNER JOIN lomba l
        ON l.id = t.lomba_id

    LEFT JOIN gantangan g
        ON g.id = t.gantangan_id

    $where

    ORDER BY pb.id DESC

");


// ==========================================
// STATISTIK
// ==========================================

$qMenunggu = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM pembayaran
    WHERE status = 'menunggu'
");

$totalMenunggu = mysqli_fetch_assoc($qMenunggu)['total'];


$qDiterima = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM pembayaran
    WHERE status = 'diterima'
");

$totalDiterima = mysqli_fetch_assoc($qDiterima)['total'];


$qDitolak = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM pembayaran
    WHERE status = 'ditolak'
");

$totalDitolak = mysqli_fetch_assoc($qDitolak)['total'];

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Pembayaran | Admin
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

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

            background: #090909;

            color: #fff;

            font-family: Arial, sans-serif;
        }


        /* SIDEBAR */

        .sidebar {
            position: fixed;

            left: 0;
            top: 0;

            width: 240px;
            height: 100vh;

            background: #111;

            border-right:
                1px solid
                rgba(212,175,55,.18);

            padding: 22px 14px;

            overflow-y: auto;
        }


        .brand {
            display: flex;

            align-items: center;

            gap: 10px;

            padding: 10px;

            margin-bottom: 20px;

            border-bottom:
                1px solid
                rgba(255,255,255,.07);
        }


        .brand-icon {
            width: 40px;
            height: 40px;

            display: flex;

            align-items: center;
            justify-content: center;

            background: #d4af37;

            color: #000;

            border-radius: 9px;
        }


        .brand h4 {
            margin: 0;

            font-size: 14px;

            color: #d4af37;
        }


        .brand span {
            color: #777;

            font-size: 10px;
        }


        .menu-title {
            color: #555;

            font-size: 10px;

            text-transform: uppercase;

            margin:
                18px 10px 7px;
        }


        .menu a {
            display: flex;

            align-items: center;

            gap: 9px;

            padding:
                10px 12px;

            margin-bottom: 3px;

            color: #999;

            text-decoration: none;

            border-radius: 8px;

            font-size: 12px;
        }


        .menu a:hover,
        .menu a.active {
            background:
                rgba(212,175,55,.12);

            color: #d4af37;
        }


        /* MAIN */

        .main {
            margin-left: 240px;

            padding: 30px;

            min-height: 100vh;
        }


        .header {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 25px;
        }


        .header h1 {
            margin: 0;

            font-size: 26px;
        }


        .header p {
            margin: 5px 0 0;

            color: #777;

            font-size: 12px;
        }


        .btn-back {
            text-decoration: none;

            color: #aaa;

            background: #181818;

            padding:
                10px 14px;

            border-radius: 8px;

            font-size: 12px;
        }


        /* ALERT */

        .alert-box {
            padding: 13px 16px;

            border-radius: 8px;

            margin-bottom: 20px;

            font-size: 12px;
        }


        .alert-success {
            background:
                rgba(34,197,94,.10);

            color: #4ade80;

            border:
                1px solid
                rgba(34,197,94,.20);
        }


        .alert-error {
            background:
                rgba(239,68,68,.10);

            color: #f87171;

            border:
                1px solid
                rgba(239,68,68,.20);
        }


        /* STAT */

        .stats {
            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 15px;

            margin-bottom: 20px;
        }


        .stat {
            background: #111;

            border:
                1px solid
                rgba(255,255,255,.06);

            border-radius: 11px;

            padding: 18px;
        }


        .stat-icon {
            width: 38px;
            height: 38px;

            display: flex;

            align-items: center;
            justify-content: center;

            background:
                rgba(212,175,55,.10);

            color: #d4af37;

            border-radius: 8px;

            margin-bottom: 10px;
        }


        .stat h2 {
            margin: 0;

            font-size: 22px;
        }


        .stat p {
            margin: 4px 0 0;

            color: #777;

            font-size: 11px;
        }


        /* FILTER */

        .filter {
            background: #111;

            border:
                1px solid
                rgba(255,255,255,.06);

            border-radius: 10px;

            padding: 15px;

            margin-bottom: 20px;
        }


        .filter a {
            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding:
                8px 12px;

            margin-right: 5px;

            text-decoration: none;

            color: #999;

            background: #181818;

            border-radius: 6px;

            font-size: 11px;
        }


        .filter a:hover,
        .filter a.active {
            background: #d4af37;

            color: #000;
        }


        /* TABLE */

        .table-card {
            background: #111;

            border:
                1px solid
                rgba(255,255,255,.06);

            border-radius: 12px;

            overflow: hidden;
        }


        .table-wrapper {
            overflow-x: auto;
        }


        table {
            width: 100%;

            min-width: 1150px;

            border-collapse: collapse;
        }


        th {
            padding: 14px;

            background: #171717;

            color: #666;

            font-size: 10px;

            text-align: left;

            text-transform: uppercase;
        }


        td {
            padding: 14px;

            border-top:
                1px solid
                rgba(255,255,255,.05);

            font-size: 12px;

            color: #ccc;

            vertical-align: middle;
        }


        .kode {
            color: #d4af37;

            font-weight: bold;
        }


        .sub {
            display: block;

            color: #666;

            font-size: 10px;

            margin-top: 3px;
        }


        .gantangan {
            color: #d4af37;

            font-weight: bold;
        }


        .price {
            color: #eee;

            font-weight: bold;
        }


        /* BADGE */

        .badge {
            display: inline-flex;

            padding:
                5px 9px;

            border-radius: 20px;

            font-size: 9px;

            font-weight: bold;
        }


        .waiting {
            color: #facc15;

            background:
                rgba(234,179,8,.10);
        }


        .accepted {
            color: #4ade80;

            background:
                rgba(34,197,94,.10);
        }


        .rejected {
            color: #f87171;

            background:
                rgba(239,68,68,.10);
        }


        .btn-detail {
            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding:
                7px 10px;

            text-decoration: none;

            color: #d4af37;

            background:
                rgba(212,175,55,.10);

            border:
                1px solid
                rgba(212,175,55,.20);

            border-radius: 6px;

            font-size: 10px;
        }


        @media(max-width:800px) {

            .sidebar {
                position: relative;

                width: 100%;

                height: auto;
            }

            .main {
                margin-left: 0;

                padding: 20px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .header {
                flex-direction: column;

                align-items: flex-start;

                gap: 12px;
            }

        }

    </style>

</head>


<body>


<!-- SIDEBAR -->

<aside class="sidebar">


    <div class="brand">

        <div class="brand-icon">

            <i class="bi bi-trophy-fill"></i>

        </div>

        <div>

            <h4>
                ADMIN TICKETING
            </h4>

            <span>
                Bird Competition
            </span>

        </div>

    </div>


    <div class="menu-title">
        Menu Utama
    </div>


    <div class="menu">


        <a href="../index.php">

            <i class="bi bi-grid-1x2-fill"></i>

            Dashboard

        </a>


        <a href="../lomba/">

            <i class="bi bi-trophy-fill"></i>

            Data Lomba

        </a>


        <a href="../kelas/">

            <i class="bi bi-tags-fill"></i>

            Kelas Lomba

        </a>


        <a href="../peserta/">

            <i class="bi bi-people-fill"></i>

            Peserta

        </a>


        <a href="../tiket/">

            <i class="bi bi-ticket-perforated-fill"></i>

            Tiket

        </a>


        <a href="index.php"
           class="active">

            <i class="bi bi-credit-card-fill"></i>

            Pembayaran

        </a>


        <a href="../gantangan/">

            <i class="bi bi-grid-3x3-gap-fill"></i>

            Gantangan

        </a>


        <a href="../checkin/">

            <i class="bi bi-check-circle-fill"></i>

            Check-in

        </a>


        <a href="../laporan/">

            <i class="bi bi-file-earmark-bar-graph-fill"></i>

            Laporan

        </a>


    </div>


    <div class="menu-title">
        Sistem
    </div>


    <div class="menu">

        <a href="../logout.php">

            <i class="bi bi-box-arrow-right"></i>

            Logout

        </a>

    </div>


</aside>



<!-- MAIN -->

<main class="main">


    <div class="header">

        <div>

            <h1>
                Pembayaran
            </h1>

            <p>
                Verifikasi pembayaran tiket peserta.
            </p>

        </div>


        <a href="../index.php"
           class="btn-back">

            <i class="bi bi-arrow-left"></i>

            Dashboard

        </a>

    </div>



    <!-- ALERT -->

    <?php if ($success !== ''): ?>

        <div class="alert-box alert-success">

            <i class="bi bi-check-circle-fill"></i>

            <?= htmlspecialchars($success); ?>

        </div>

    <?php endif; ?>


    <?php if ($error !== ''): ?>

        <div class="alert-box alert-error">

            <i class="bi bi-exclamation-triangle-fill"></i>

            <?= htmlspecialchars($error); ?>

        </div>

    <?php endif; ?>



    <!-- STAT -->

    <div class="stats">


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-hourglass-split"></i>

            </div>

            <h2>
                <?= number_format($totalMenunggu); ?>
            </h2>

            <p>
                Menunggu Verifikasi
            </p>

        </div>


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-check-circle-fill"></i>

            </div>

            <h2>
                <?= number_format($totalDiterima); ?>
            </h2>

            <p>
                Pembayaran Diterima
            </p>

        </div>


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-x-circle-fill"></i>

            </div>

            <h2>
                <?= number_format($totalDitolak); ?>
            </h2>

            <p>
                Pembayaran Ditolak
            </p>

        </div>


    </div>



    <!-- FILTER -->

    <div class="filter">

        <a
            href="index.php"
            class="<?= $status === '' ? 'active' : ''; ?>"
        >

            Semua

        </a>


        <a
            href="?status=menunggu"
            class="<?= $status === 'menunggu' ? 'active' : ''; ?>"
        >

            <i class="bi bi-clock"></i>

            Menunggu

        </a>


        <a
            href="?status=diterima"
            class="<?= $status === 'diterima' ? 'active' : ''; ?>"
        >

            <i class="bi bi-check-circle"></i>

            Diterima

        </a>


        <a
            href="?status=ditolak"
            class="<?= $status === 'ditolak' ? 'active' : ''; ?>"
        >

            <i class="bi bi-x-circle"></i>

            Ditolak

        </a>

    </div>



    <!-- TABLE -->

    <div class="table-card">

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>

                        <th>
                            Tiket
                        </th>

                        <th>
                            Peserta
                        </th>

                        <th>
                            Kelas
                        </th>

                        <th>
                            Gantangan
                        </th>

                        <th>
                            Harga
                        </th>

                        <th>
                            Metode
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php if (mysqli_num_rows($query) > 0): ?>


                    <?php while ($row = mysqli_fetch_assoc($query)): ?>


                        <tr>


                            <td>

                                <span class="kode">

                                    <?= htmlspecialchars(
                                        $row['kode_tiket']
                                    ); ?>

                                </span>

                                <span class="sub">

                                    <?= htmlspecialchars(
                                        $row['nama_lomba']
                                    ); ?>

                                </span>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $row['nama_peserta']
                                ); ?>

                                <span class="sub">

                                    <?= htmlspecialchars(
                                        $row['no_hp']
                                    ); ?>

                                </span>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $row['nama_kelas']
                                ); ?>

                                <span class="sub">

                                    <?= htmlspecialchars(
                                        $row['nama_burung']
                                    ); ?>

                                </span>

                            </td>


                            <td>

                                <span class="gantangan">

                                    <?= htmlspecialchars(
                                        $row['nomor_gantangan']
                                        ?? '-'
                                    ); ?>

                                </span>

                            </td>


                            <td>

                                <span class="price">

                                    <?= rupiah(
                                        $row['harga']
                                    ); ?>

                                </span>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $row['metode']
                                ); ?>

                            </td>


                            <td>


                                <?php if ($row['status_pembayaran'] === 'diterima'): ?>

                                    <span class="badge accepted">

                                        DITERIMA

                                    </span>

                                <?php elseif ($row['status_pembayaran'] === 'ditolak'): ?>

                                    <span class="badge rejected">

                                        DITOLAK

                                    </span>

                                <?php else: ?>

                                    <span class="badge waiting">

                                        MENUNGGU

                                    </span>

                                <?php endif; ?>


                            </td>


                            <td>

                                <a
                                    href="detail.php?id=<?= $row['pembayaran_id']; ?>"
                                    class="btn-detail"
                                >

                                    <i class="bi bi-eye-fill"></i>

                                    Detail

                                </a>

                            </td>


                        </tr>


                    <?php endwhile; ?>


                <?php else: ?>


                    <tr>

                        <td
                            colspan="8"
                            style="
                                text-align:center;
                                padding:50px;
                                color:#666;
                            "
                        >

                            <i
                                class="bi bi-credit-card"
                                style="font-size:35px;"
                            ></i>

                            <br><br>

                            Belum ada data pembayaran.

                        </td>

                    </tr>


                <?php endif; ?>


                </tbody>

            </table>

        </div>

    </div>


</main>


</body>

</html>