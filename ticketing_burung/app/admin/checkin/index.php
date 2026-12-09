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
// CARI TIKET
// ==========================================

$kode = trim($_GET['kode'] ?? '');

$data = null;

if ($kode !== '') {

    $kodeSql = mysqli_real_escape_string(
        $conn,
        $kode
    );

    $query = mysqli_query($conn, "

        SELECT

            t.id AS tiket_id,
            t.kode_tiket,
            t.harga,
            t.status AS status_tiket,
            t.created_at,

            p.kode_peserta,
            p.nama AS nama_peserta,
            p.no_hp,

            b.nama_burung,
            b.jenis_burung,

            k.nama_kelas,

            l.nama_lomba,
            l.tanggal,
            l.lokasi,

            g.nomor_gantangan,

            pb.status AS status_pembayaran,
            pb.metode,
            pb.tanggal_bayar

        FROM tiket t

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

        LEFT JOIN pembayaran pb
            ON pb.tiket_id = t.id

        WHERE t.kode_tiket = '$kodeSql'

        LIMIT 1

    ");

    if ($query && mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);

    } else {

        $error = "Tiket dengan kode tersebut tidak ditemukan.";

    }

}


// ==========================================
// STATISTIK CHECK-IN
// ==========================================

$qCheckin = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM tiket
    WHERE status = 'checkin'
");

$totalCheckin = mysqli_fetch_assoc($qCheckin)['total'];


$qLunas = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM tiket
    WHERE status = 'lunas'
");

$totalLunas = mysqli_fetch_assoc($qLunas)['total'];


$qMenunggu = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM tiket
    WHERE status = 'menunggu'
");

$totalMenunggu = mysqli_fetch_assoc($qMenunggu)['total'];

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
        Check-in Peserta | Admin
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

            min-height: 100vh;

            background:
                radial-gradient(
                    circle at top,
                    #211b09,
                    #090909 45%
                );

            color: #fff;

            font-family: Arial, sans-serif;
        }


        /* ==========================================
           SIDEBAR
        ========================================== */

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


        .menu {
            display: flex;

            flex-direction: column;

            gap: 3px;
        }


        .menu a {
            display: flex;

            align-items: center;

            gap: 9px;

            padding:
                10px 12px;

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


        .menu a.logout {
            color: #ef7777;
        }


        /* ==========================================
           MAIN
        ========================================== */

        .main {
            margin-left: 240px;

            min-height: 100vh;

            padding: 30px;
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
            margin:
                5px 0 0;

            color: #777;

            font-size: 12px;
        }


        .btn-dashboard {
            color: #aaa;

            background: #181818;

            padding:
                10px 14px;

            border-radius: 7px;

            text-decoration: none;

            font-size: 11px;
        }


        /* ==========================================
           ALERT
        ========================================== */

        .alert-box {
            padding:
                13px 16px;

            border-radius: 8px;

            margin-bottom: 20px;

            font-size: 12px;
        }


        .alert-success {
            color: #4ade80;

            background:
                rgba(34,197,94,.10);

            border:
                1px solid
                rgba(34,197,94,.20);
        }


        .alert-error {
            color: #f87171;

            background:
                rgba(239,68,68,.10);

            border:
                1px solid
                rgba(239,68,68,.20);
        }


        /* ==========================================
           STATS
        ========================================== */

        .stats {
            display: grid;

            grid-template-columns:
                repeat(3,1fr);

            gap: 15px;

            margin-bottom: 22px;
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

            color: #d4af37;

            background:
                rgba(212,175,55,.10);

            border-radius: 8px;

            margin-bottom: 10px;
        }


        .stat h2 {
            margin: 0;

            font-size: 22px;
        }


        .stat p {
            margin:
                4px 0 0;

            color: #777;

            font-size: 11px;
        }


        /* ==========================================
           SEARCH
        ========================================== */

        .search-card {
            background: #111;

            border:
                1px solid
                rgba(212,175,55,.18);

            border-radius: 13px;

            padding: 25px;

            margin-bottom: 22px;
        }


        .search-title {
            color: #d4af37;

            font-size: 13px;

            font-weight: bold;

            margin-bottom: 15px;
        }


        .search-form {
            display: flex;

            gap: 10px;
        }


        .search-form input {
            flex: 1;

            background: #181818;

            border:
                1px solid
                rgba(255,255,255,.10);

            color: #fff;

            padding:
                13px 15px;

            border-radius: 8px;

            outline: none;

            font-size: 13px;
        }


        .search-form input:focus {
            border-color: #d4af37;
        }


        .btn-search {
            border: none;

            background: #d4af37;

            color: #000;

            padding:
                0 20px;

            border-radius: 8px;

            font-weight: bold;

            cursor: pointer;
        }


        /* ==========================================
           DETAIL
        ========================================== */

        .ticket-card {
            background: #111;

            border:
                1px solid
                rgba(255,255,255,.07);

            border-radius: 14px;

            overflow: hidden;
        }


        .ticket-header {
            padding: 22px;

            background:
                linear-gradient(
                    135deg,
                    #18140a,
                    #111
                );

            border-bottom:
                1px solid
                rgba(212,175,55,.20);

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 15px;
        }


        .ticket-header h2 {
            margin: 0;

            color: #d4af37;

            font-size: 20px;
        }


        .ticket-header p {
            margin:
                5px 0 0;

            color: #777;

            font-size: 11px;
        }


        .ticket-code {
            color: #fff;

            font-size: 17px;

            font-weight: bold;

            letter-spacing: 1px;
        }


        .ticket-body {
            padding: 22px;
        }


        .gantangan {
            text-align: center;

            padding: 25px;

            margin-bottom: 22px;

            background:
                rgba(212,175,55,.07);

            border:
                1px solid
                rgba(212,175,55,.30);

            border-radius: 12px;
        }


        .gantangan small {
            display: block;

            color: #777;

            font-size: 10px;

            text-transform: uppercase;
        }


        .gantangan strong {
            display: block;

            margin-top: 5px;

            color: #d4af37;

            font-size: 40px;

            letter-spacing: 3px;
        }


        .info-grid {
            display: grid;

            grid-template-columns:
                repeat(2,1fr);

            gap: 12px;

            margin-bottom: 22px;
        }


        .info {
            padding: 13px;

            background: #181818;

            border:
                1px solid
                rgba(255,255,255,.05);

            border-radius: 9px;
        }


        .info label {
            display: block;

            color: #666;

            font-size: 9px;

            text-transform: uppercase;

            margin-bottom: 5px;
        }


        .info strong {
            color: #ddd;

            font-size: 13px;
        }


        /* ==========================================
           STATUS
        ========================================== */

        .status {
            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding:
                7px 11px;

            border-radius: 20px;

            font-size: 10px;

            font-weight: bold;
        }


        .status-lunas {
            color: #4ade80;

            background:
                rgba(34,197,94,.10);
        }


        .status-checkin {
            color: #60a5fa;

            background:
                rgba(59,130,246,.10);
        }


        .status-menunggu {
            color: #facc15;

            background:
                rgba(234,179,8,.10);
        }


        .status-batal {
            color: #f87171;

            background:
                rgba(239,68,68,.10);
        }


        /* ==========================================
           CHECKIN BUTTON
        ========================================== */

        .checkin-form {
            margin-top: 20px;

            text-align: center;
        }


        .btn-checkin {
            width: 100%;

            border: none;

            padding: 15px;

            border-radius: 9px;

            background: #d4af37;

            color: #000;

            font-size: 14px;

            font-weight: bold;

            cursor: pointer;

            transition: .2s;
        }


        .btn-checkin:hover {
            background: #f0d16a;

            transform: translateY(-1px);
        }


        .already-checkin {
            padding: 15px;

            text-align: center;

            background:
                rgba(59,130,246,.08);

            border:
                1px solid
                rgba(59,130,246,.20);

            color: #60a5fa;

            border-radius: 9px;

            font-size: 12px;
        }


        .warning {
            padding: 15px;

            margin-top: 20px;

            background:
                rgba(234,179,8,.07);

            border:
                1px solid
                rgba(234,179,8,.20);

            color: #facc15;

            border-radius: 9px;

            font-size: 12px;

            text-align: center;
        }


        .danger-box {
            padding: 15px;

            margin-top: 20px;

            background:
                rgba(239,68,68,.07);

            border:
                1px solid
                rgba(239,68,68,.20);

            color: #f87171;

            border-radius: 9px;

            font-size: 12px;

            text-align: center;
        }


        @media(max-width:750px) {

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

            .info-grid {
                grid-template-columns: 1fr;
            }

            .header,
            .ticket-header {
                flex-direction: column;

                align-items: flex-start;
            }

            .search-form {
                flex-direction: column;
            }

            .btn-search {
                height: 45px;
            }

        }

    </style>

</head>


<body>


<!-- ==========================================
     SIDEBAR
========================================== -->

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


        <a href="../pembayaran/">

            <i class="bi bi-credit-card-fill"></i>

            Pembayaran

        </a>


        <a href="../gantangan/">

            <i class="bi bi-grid-3x3-gap-fill"></i>

            Gantangan

        </a>


        <a href="index.php"
           class="active">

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

        <a href="../logout.php"
           class="logout">

            <i class="bi bi-box-arrow-right"></i>

            Logout

        </a>

    </div>


</aside>



<!-- ==========================================
     MAIN
========================================== -->

<main class="main">


    <div class="header">


        <div>

            <h1>
                Check-in Peserta
            </h1>

            <p>
                Validasi tiket peserta sebelum masuk lomba.
            </p>

        </div>


        <a
            href="../index.php"
            class="btn-dashboard"
        >

            <i class="bi bi-arrow-left"></i>

            Dashboard

        </a>


    </div>



    <!-- ==========================================
         ALERT
    ========================================== -->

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



    <!-- ==========================================
         STAT
    ========================================== -->

    <div class="stats">


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-person-check-fill"></i>

            </div>

            <h2>
                <?= number_format($totalCheckin); ?>
            </h2>

            <p>
                Sudah Check-in
            </p>

        </div>


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-ticket-perforated-fill"></i>

            </div>

            <h2>
                <?= number_format($totalLunas); ?>
            </h2>

            <p>
                Siap Check-in
            </p>

        </div>


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-hourglass-split"></i>

            </div>

            <h2>
                <?= number_format($totalMenunggu); ?>
            </h2>

            <p>
                Belum Lunas
            </p>

        </div>


    </div>



    <!-- ==========================================
         SEARCH
    ========================================== -->

    <div class="search-card">


        <div class="search-title">

            <i class="bi bi-search"></i>

            Cari Tiket Peserta

        </div>


        <form
            method="GET"
            class="search-form"
        >

            <input
                type="text"
                name="kode"
                value="<?= htmlspecialchars($kode); ?>"
                placeholder="Masukkan kode tiket, contoh: TKT-20261005202212-103"
                autocomplete="off"
                autofocus
            >


            <button
                type="submit"
                class="btn-search"
            >

                <i class="bi bi-search"></i>

                Cari Tiket

            </button>

        </form>

    </div>



    <!-- ==========================================
         DATA TIKET
    ========================================== -->

    <?php if ($data): ?>


        <div class="ticket-card">


            <div class="ticket-header">


                <div>

                    <h2>

                        <i class="bi bi-ticket-perforated-fill"></i>

                        Tiket Peserta

                    </h2>

                    <p>

                        <?= htmlspecialchars(
                            $data['nama_lomba']
                        ); ?>

                    </p>

                </div>


                <div class="ticket-code">

                    <?= htmlspecialchars(
                        $data['kode_tiket']
                    ); ?>

                </div>


            </div>



            <div class="ticket-body">


                <!-- GANTANGAN -->

                <div class="gantangan">

                    <small>
                        Nomor Gantangan
                    </small>

                    <strong>

                        <?= htmlspecialchars(
                            $data['nomor_gantangan']
                            ?? '-'
                        ); ?>

                    </strong>

                </div>



                <!-- INFO -->

                <div class="info-grid">


                    <div class="info">

                        <label>
                            Nama Peserta
                        </label>

                        <strong>

                            <?= htmlspecialchars(
                                $data['nama_peserta']
                            ); ?>

                        </strong>

                    </div>


                    <div class="info">

                        <label>
                            Kode Peserta
                        </label>

                        <strong>

                            <?= htmlspecialchars(
                                $data['kode_peserta']
                            ); ?>

                        </strong>

                    </div>


                    <div class="info">

                        <label>
                            Nomor HP
                        </label>

                        <strong>

                            <?= htmlspecialchars(
                                $data['no_hp']
                            ); ?>

                        </strong>

                    </div>


                    <div class="info">

                        <label>
                            Nama Burung
                        </label>

                        <strong>

                            <?= htmlspecialchars(
                                $data['nama_burung']
                            ); ?>

                        </strong>

                    </div>


                    <div class="info">

                        <label>
                            Jenis Burung
                        </label>

                        <strong>

                            <?= htmlspecialchars(
                                $data['jenis_burung']
                            ); ?>

                        </strong>

                    </div>


                    <div class="info">

                        <label>
                            Kelas
                        </label>

                        <strong>

                            <?= htmlspecialchars(
                                $data['nama_kelas']
                            ); ?>

                        </strong>

                    </div>


                    <div class="info">

                        <label>
                            Status Tiket
                        </label>


                        <?php if ($data['status_tiket'] === 'lunas'): ?>

                            <span class="status status-lunas">

                                <i class="bi bi-check-circle-fill"></i>

                                LUNAS

                            </span>

                        <?php elseif ($data['status_tiket'] === 'checkin'): ?>

                            <span class="status status-checkin">

                                <i class="bi bi-person-check-fill"></i>

                                CHECK-IN

                            </span>

                        <?php elseif ($data['status_tiket'] === 'batal'): ?>

                            <span class="status status-batal">

                                <i class="bi bi-x-circle-fill"></i>

                                BATAL

                            </span>

                        <?php else: ?>

                            <span class="status status-menunggu">

                                <i class="bi bi-clock-fill"></i>

                                MENUNGGU PEMBAYARAN

                            </span>

                        <?php endif; ?>


                    </div>


                    <div class="info">

                        <label>
                            Status Pembayaran
                        </label>


                        <?php if ($data['status_pembayaran'] === 'diterima'): ?>

                            <span class="status status-lunas">

                                <i class="bi bi-check-circle-fill"></i>

                                DITERIMA

                            </span>

                        <?php elseif ($data['status_pembayaran'] === 'ditolak'): ?>

                            <span class="status status-batal">

                                <i class="bi bi-x-circle-fill"></i>

                                DITOLAK

                            </span>

                        <?php else: ?>

                            <span class="status status-menunggu">

                                <i class="bi bi-clock-fill"></i>

                                MENUNGGU

                            </span>

                        <?php endif; ?>


                    </div>


                </div>



                <!-- ======================================
                     TOMBOL CHECK-IN
                ======================================= -->


                <?php if ($data['status_tiket'] === 'checkin'): ?>


                    <div class="already-checkin">

                        <i class="bi bi-check-circle-fill"></i>

                        Peserta ini sudah melakukan check-in.

                    </div>


                <?php elseif ($data['status_tiket'] === 'batal'): ?>


                    <div class="danger-box">

                        <i class="bi bi-x-circle-fill"></i>

                        Tiket ini telah dibatalkan dan tidak dapat digunakan.

                    </div>


                <?php elseif ($data['status_tiket'] !== 'lunas'): ?>


                    <div class="warning">

                        <i class="bi bi-exclamation-triangle-fill"></i>

                        Tiket belum lunas.
                        Check-in hanya dapat dilakukan setelah pembayaran diterima.

                    </div>


                <?php elseif ($data['status_pembayaran'] !== 'diterima'): ?>


                    <div class="warning">

                        <i class="bi bi-exclamation-triangle-fill"></i>

                        Pembayaran belum diverifikasi oleh admin.

                    </div>


                <?php elseif (empty($data['nomor_gantangan'])): ?>


                    <div class="danger-box">

                        <i class="bi bi-exclamation-triangle-fill"></i>

                        Tiket belum memiliki nomor gantangan.

                    </div>


                <?php else: ?>


                    <form
                        action="proses.php"
                        method="POST"
                        class="checkin-form"
                        onsubmit="return confirm('Yakin peserta ini sudah hadir dan ingin melakukan CHECK-IN?');"
                    >

                        <input
                            type="hidden"
                            name="tiket_id"
                            value="<?= $data['tiket_id']; ?>"
                        >


                        <input
                            type="hidden"
                            name="kode_tiket"
                            value="<?= htmlspecialchars($data['kode_tiket']); ?>"
                        >


                        <button
                            type="submit"
                            class="btn-checkin"
                        >

                            <i class="bi bi-person-check-fill"></i>

                            KONFIRMASI CHECK-IN

                        </button>

                    </form>


                <?php endif; ?>


            </div>

        </div>


    <?php endif; ?>


</main>


<script>

    setTimeout(function () {

        const alerts =
            document.querySelectorAll('.alert-box');

        alerts.forEach(function (alert) {

            alert.style.transition =
                'opacity .5s';

            alert.style.opacity = '0';

            setTimeout(function () {

                alert.remove();

            }, 500);

        });

    }, 5000);

</script>


</body>

</html>