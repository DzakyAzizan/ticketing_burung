<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

include "../../config/koneksi.php";


// ==========================================
// PENCARIAN
// ==========================================

$cari = trim($_GET['cari'] ?? '');

$cariSql = mysqli_real_escape_string(
    $conn,
    $cari
);

$where = "";

if ($cari !== '') {

    $where = "
        WHERE
            p.nama LIKE '%$cariSql%'
            OR p.kode_peserta LIKE '%$cariSql%'
            OR p.no_hp LIKE '%$cariSql%'
            OR b.nama_burung LIKE '%$cariSql%'
            OR b.jenis_burung LIKE '%$cariSql%'
            OR t.kode_tiket LIKE '%$cariSql%'
            OR g.nomor_gantangan LIKE '%$cariSql%'
    ";

}


// ==========================================
// DATA PESERTA
// ==========================================

$query = mysqli_query($conn, "

    SELECT

        p.id,
        p.kode_peserta,
        p.nama,
        p.no_hp,
        p.alamat,
        p.created_at,

        GROUP_CONCAT(
            DISTINCT b.nama_burung
            SEPARATOR ', '
        ) AS daftar_burung,

        GROUP_CONCAT(
            DISTINCT k.nama_kelas
            SEPARATOR ', '
        ) AS daftar_kelas,

        GROUP_CONCAT(
            DISTINCT g.nomor_gantangan
            SEPARATOR ', '
        ) AS daftar_gantangan,

        COUNT(DISTINCT t.id) AS jumlah_tiket,

        SUM(
            CASE
                WHEN t.status IN ('lunas','checkin')
                THEN 1
                ELSE 0
            END
        ) AS tiket_lunas,

        SUM(
            CASE
                WHEN t.status = 'checkin'
                THEN 1
                ELSE 0
            END
        ) AS tiket_checkin,

        MAX(t.created_at) AS tiket_terakhir

    FROM peserta p

    LEFT JOIN burung b
        ON b.peserta_id = p.id

    LEFT JOIN tiket t
        ON t.peserta_id = p.id

    LEFT JOIN kelas_lomba k
        ON k.id = t.kelas_id

    LEFT JOIN gantangan g
        ON g.id = t.gantangan_id

    $where

    GROUP BY p.id

    ORDER BY p.id DESC

");


// ==========================================
// STATISTIK
// ==========================================

$qPeserta = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM peserta
");

$totalPeserta = mysqli_fetch_assoc($qPeserta)['total'];


$qBurung = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM burung
");

$totalBurung = mysqli_fetch_assoc($qBurung)['total'];


$qTiket = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM tiket
");

$totalTiket = mysqli_fetch_assoc($qTiket)['total'];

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
        Data Peserta | Admin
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

            color: #d4af37;

            font-size: 14px;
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

            justify-content:
                space-between;

            align-items: center;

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
           STAT
        ========================================== */

        .stats {

            display: grid;

            grid-template-columns:
                repeat(3,1fr);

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
                rgba(255,255,255,.06);

            border-radius: 11px;

            padding: 15px;

            margin-bottom: 20px;
        }


        .search-form {

            display: flex;

            gap: 10px;
        }


        .search-form input {

            flex: 1;

            background: #181818;

            color: #fff;

            border:
                1px solid
                rgba(255,255,255,.08);

            padding:
                11px 14px;

            border-radius: 7px;

            outline: none;

            font-size: 12px;
        }


        .search-form input:focus {

            border-color: #d4af37;
        }


        .btn-search {

            border: none;

            background: #d4af37;

            color: #000;

            padding:
                0 18px;

            border-radius: 7px;

            font-size: 12px;

            font-weight: bold;

            cursor: pointer;
        }


        /* ==========================================
           TABLE
        ========================================== */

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

            text-transform: uppercase;

            text-align: left;

            white-space: nowrap;
        }


        td {

            padding: 14px;

            border-top:
                1px solid
                rgba(255,255,255,.05);

            color: #ccc;

            font-size: 12px;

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

            margin-top: 4px;
        }


        .burung {

            color: #ddd;

            max-width: 180px;

            line-height: 1.5;
        }


        .kelas {

            color: #aaa;

            max-width: 180px;

            line-height: 1.5;
        }


        .gantangan {

            color: #d4af37;

            font-weight: bold;
        }


        .count {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            min-width: 28px;

            height: 25px;

            padding: 0 7px;

            border-radius: 20px;

            background:
                rgba(212,175,55,.10);

            color: #d4af37;

            font-size: 10px;

            font-weight: bold;
        }


        .status {

            display: inline-flex;

            padding:
                5px 8px;

            border-radius: 20px;

            font-size: 9px;

            font-weight: bold;
        }


        .status-checkin {

            color: #60a5fa;

            background:
                rgba(59,130,246,.10);
        }


        .status-lunas {

            color: #4ade80;

            background:
                rgba(34,197,94,.10);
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


        .btn-detail {

            display: inline-flex;

            align-items: center;

            gap: 5px;

            color: #d4af37;

            background:
                rgba(212,175,55,.10);

            border:
                1px solid
                rgba(212,175,55,.20);

            padding:
                7px 10px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 10px;
        }


        .btn-detail:hover {

            background: #d4af37;

            color: #000;
        }


        /* ==========================================
           RESPONSIVE
        ========================================== */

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


            .search-form {

                flex-direction: column;
            }


            .btn-search {

                height: 43px;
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


        <a
            href="index.php"
            class="active"
        >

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


        <a
            href="../logout.php"
            class="logout"
        >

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
                Data Peserta
            </h1>

            <p>
                Kelola data peserta dan burung yang terdaftar.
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
         STATISTIK
    ========================================== -->

    <div class="stats">


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-people-fill"></i>

            </div>

            <h2>

                <?= number_format(
                    $totalPeserta
                ); ?>

            </h2>

            <p>
                Total Peserta
            </p>

        </div>


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-feather"></i>

            </div>

            <h2>

                <?= number_format(
                    $totalBurung
                ); ?>

            </h2>

            <p>
                Total Burung
            </p>

        </div>


        <div class="stat">

            <div class="stat-icon">

                <i class="bi bi-ticket-perforated-fill"></i>

            </div>

            <h2>

                <?= number_format(
                    $totalTiket
                ); ?>

            </h2>

            <p>
                Total Tiket
            </p>

        </div>


    </div>



    <!-- ==========================================
         SEARCH
    ========================================== -->

    <div class="search-card">


        <form
            method="GET"
            class="search-form"
        >


            <input
                type="text"
                name="cari"
                value="<?= htmlspecialchars($cari); ?>"
                placeholder="Cari nama peserta, kode peserta, nomor HP, burung, tiket, atau gantangan..."
                autocomplete="off"
            >


            <button
                type="submit"
                class="btn-search"
            >

                <i class="bi bi-search"></i>

                Cari

            </button>


        </form>


    </div>



    <!-- ==========================================
         TABLE
    ========================================== -->

    <div class="table-card">


        <div class="table-wrapper">


            <table>


                <thead>

                    <tr>

                        <th>
                            Peserta
                        </th>

                        <th>
                            Kontak
                        </th>

                        <th>
                            Burung
                        </th>

                        <th>
                            Kelas
                        </th>

                        <th>
                            Gantangan
                        </th>

                        <th>
                            Tiket
                        </th>

                        <th>
                            Check-in
                        </th>

                        <th>
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php if (
                    $query &&
                    mysqli_num_rows($query) > 0
                ): ?>


                    <?php while (
                        $row = mysqli_fetch_assoc($query)
                    ): ?>


                        <tr>


                            <!-- PESERTA -->

                            <td>

                                <span class="kode">

                                    <?= htmlspecialchars(
                                        $row['kode_peserta']
                                    ); ?>

                                </span>


                                <span
                                    style="
                                        display:block;
                                        margin-top:5px;
                                        color:#ddd;
                                    "
                                >

                                    <?= htmlspecialchars(
                                        $row['nama']
                                    ); ?>

                                </span>


                            </td>



                            <!-- KONTAK -->

                            <td>

                                <?= htmlspecialchars(
                                    $row['no_hp']
                                ); ?>


                                <?php if (
                                    !empty(
                                        $row['alamat']
                                    )
                                ): ?>

                                    <span class="sub">

                                        <?= htmlspecialchars(
                                            $row['alamat']
                                        ); ?>

                                    </span>

                                <?php endif; ?>


                            </td>



                            <!-- BURUNG -->

                            <td>

                                <div class="burung">

                                    <?= htmlspecialchars(
                                        $row['daftar_burung']
                                        ?? '-'
                                    ); ?>

                                </div>

                            </td>



                            <!-- KELAS -->

                            <td>

                                <div class="kelas">

                                    <?= htmlspecialchars(
                                        $row['daftar_kelas']
                                        ?? '-'
                                    ); ?>

                                </div>

                            </td>



                            <!-- GANTANGAN -->

                            <td>

                                <span class="gantangan">

                                    <?= htmlspecialchars(
                                        $row['daftar_gantangan']
                                        ?? '-'
                                    ); ?>

                                </span>

                            </td>



                            <!-- TIKET -->

                            <td>

                                <span class="count">

                                    <?= number_format(
                                        $row['jumlah_tiket']
                                    ); ?>

                                </span>

                                <span class="sub">

                                    Lunas:
                                    <?= number_format(
                                        $row['tiket_lunas']
                                    ); ?>

                                </span>

                            </td>



                            <!-- CHECK-IN -->

                            <td>


                                <?php if (
                                    (int)$row['tiket_checkin'] > 0
                                ): ?>

                                    <span class="status status-checkin">

                                        <i class="bi bi-check-circle-fill"></i>

                                        <?= number_format(
                                            $row['tiket_checkin']
                                        ); ?>

                                        Check-in

                                    </span>


                                <?php elseif (
                                    (int)$row['tiket_lunas'] > 0
                                ): ?>

                                    <span class="status status-lunas">

                                        <i class="bi bi-credit-card-fill"></i>

                                        Siap

                                    </span>


                                <?php else: ?>

                                    <span class="status status-menunggu">

                                        <i class="bi bi-clock"></i>

                                        Belum

                                    </span>

                                <?php endif; ?>


                            </td>



                            <!-- AKSI -->

                            <td>

                                <a
                                    href="detail.php?id=<?= $row['id']; ?>"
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
                                class="bi bi-people"
                                style="font-size:40px;"
                            ></i>

                            <br><br>

                            Data peserta belum tersedia.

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