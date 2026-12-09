<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

include "../../config/koneksi.php";


// ==========================================
// SEARCH
// ==========================================

$cari = trim($_GET['cari'] ?? '');

$cariSql = mysqli_real_escape_string(
    $conn,
    $cari
);


// ==========================================
// QUERY TIKET
// ==========================================

$where = "";

if ($cari !== '') {

    $where = "
        WHERE
            t.kode_tiket LIKE '%$cariSql%'
            OR p.nama LIKE '%$cariSql%'
            OR p.no_hp LIKE '%$cariSql%'
            OR b.nama_burung LIKE '%$cariSql%'
            OR g.nomor_gantangan LIKE '%$cariSql%'
            OR k.nama_kelas LIKE '%$cariSql%'
    ";

}


$query = mysqli_query($conn, "

    SELECT

        t.id,
        t.kode_tiket,
        t.harga,
        t.status,
        t.created_at,

        p.nama AS nama_peserta,
        p.no_hp,

        b.nama_burung,
        b.jenis_burung,

        k.nama_kelas,

        l.nama_lomba,

        g.nomor_gantangan,

        pb.status AS status_pembayaran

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

    $where

    ORDER BY t.id DESC

");

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Data Tiket | Admin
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
        }


        .brand {
            display: flex;

            gap: 10px;

            align-items: center;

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


        .main {
            margin-left: 240px;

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
            margin: 5px 0 0;

            color: #777;

            font-size: 12px;
        }


        .btn-back {
            text-decoration: none;

            color: #aaa;

            background: #181818;

            padding: 10px 14px;

            border-radius: 8px;

            font-size: 12px;
        }


        .search-box {
            background: #111;

            border:
                1px solid
                rgba(255,255,255,.06);

            padding: 15px;

            border-radius: 10px;

            margin-bottom: 20px;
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
                rgba(255,255,255,.08);

            color: #fff;

            padding: 11px 13px;

            border-radius: 7px;

            outline: none;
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

            font-weight: bold;
        }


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

            min-width: 1050px;

            border-collapse:
                collapse;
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

            font-size: 15px;

            font-weight: bold;
        }


        .badge {
            display: inline-block;

            padding:
                5px 8px;

            border-radius: 20px;

            font-size: 9px;

            font-weight: bold;
        }


        .waiting {
            background:
                rgba(234,179,8,.10);

            color: #facc15;
        }


        .lunas {
            background:
                rgba(34,197,94,.10);

            color: #4ade80;
        }


        .checkin {
            background:
                rgba(59,130,246,.10);

            color: #60a5fa;
        }


        .batal {
            background:
                rgba(239,68,68,.10);

            color: #f87171;
        }


        .btn-detail {
            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding:
                7px 10px;

            color: #d4af37;

            background:
                rgba(212,175,55,.10);

            border:
                1px solid
                rgba(212,175,55,.20);

            border-radius: 6px;

            text-decoration: none;

            font-size: 10px;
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

            .header {
                flex-direction: column;

                align-items: flex-start;

                gap: 12px;
            }

        }

    </style>

</head>


<body>


<aside class="sidebar">


    <div class="brand">

        <div class="brand-icon">

            <i class="bi bi-ticket-perforated-fill"></i>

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


        <a href="index.php"
           class="active">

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

        <a href="../logout.php">

            <i class="bi bi-box-arrow-right"></i>

            Logout

        </a>

    </div>


</aside>



<main class="main">


    <div class="header">

        <div>

            <h1>
                Data Tiket
            </h1>

            <p>
                Kelola seluruh tiket peserta lomba.
            </p>

        </div>


        <a href="../index.php"
           class="btn-back">

            <i class="bi bi-arrow-left"></i>

            Dashboard

        </a>

    </div>



    <!-- SEARCH -->

    <div class="search-box">

        <form
            method="GET"
            class="search-form"
        >

            <input
                type="text"
                name="cari"
                value="<?= htmlspecialchars($cari); ?>"
                placeholder="Cari kode tiket, nama peserta, burung, kelas, atau gantangan..."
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
                            Burung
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

                                    <?= date(
                                        'd/m/Y H:i',
                                        strtotime(
                                            $row['created_at']
                                        )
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
                                    $row['nama_burung']
                                ); ?>

                                <span class="sub">

                                    <?= htmlspecialchars(
                                        $row['jenis_burung']
                                    ); ?>

                                </span>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $row['nama_kelas']
                                ); ?>

                                <span class="sub">

                                    <?= htmlspecialchars(
                                        $row['nama_lomba']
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

                                <?= rupiah(
                                    $row['harga']
                                ); ?>

                            </td>


                            <td>


                                <?php if ($row['status'] === 'lunas'): ?>

                                    <span class="badge lunas">
                                        LUNAS
                                    </span>

                                <?php elseif ($row['status'] === 'checkin'): ?>

                                    <span class="badge checkin">
                                        CHECK-IN
                                    </span>

                                <?php elseif ($row['status'] === 'batal'): ?>

                                    <span class="badge batal">
                                        BATAL
                                    </span>

                                <?php else: ?>

                                    <span class="badge waiting">
                                        MENUNGGU
                                    </span>

                                <?php endif; ?>


                            </td>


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

                            <i class="bi bi-ticket-perforated"
                               style="font-size:35px;">
                            </i>

                            <br><br>

                            Data tiket tidak ditemukan.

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