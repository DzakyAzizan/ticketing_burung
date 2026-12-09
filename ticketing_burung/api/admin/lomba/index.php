<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/koneksi.php";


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
   AMBIL DATA LOMBA
========================================================= */

$query = mysqli_query($conn, "

    SELECT

        l.id,
        l.nama_lomba,
        l.tanggal,
        l.lokasi,
        l.jam_mulai,
        l.deskripsi,
        l.status,
        l.created_at,

        COUNT(
            DISTINCT k.id
        ) AS jumlah_kelas,

        COUNT(
            DISTINCT t.id
        ) AS jumlah_tiket,

        COUNT(
            DISTINCT t.peserta_id
        ) AS jumlah_peserta

    FROM lomba l

    LEFT JOIN kelas_lomba k
        ON k.lomba_id = l.id

    LEFT JOIN tiket t
        ON t.lomba_id = l.id

    GROUP BY

        l.id,
        l.nama_lomba,
        l.tanggal,
        l.lokasi,
        l.jam_mulai,
        l.deskripsi,
        l.status,
        l.created_at

    ORDER BY
        l.tanggal DESC,
        l.id DESC

");


/* =========================================================
   TOTAL DATA
========================================================= */

$totalLomba = 0;
$totalAktif = 0;
$totalSelesai = 0;

if ($query) {

    $totalLomba = mysqli_num_rows($query);

    mysqli_data_seek($query, 0);

    while ($row = mysqli_fetch_assoc($query)) {

        if ($row['status'] === 'aktif') {
            $totalAktif++;
        }

        if ($row['status'] === 'selesai') {
            $totalSelesai++;
        }

    }

    mysqli_data_seek($query, 0);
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
        Data Lomba - Admin
    </title>


    <!-- BOOTSTRAP ICON -->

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

            font-family:
                Arial,
                Helvetica,
                sans-serif;

        }


        /* =================================================
           CONTENT
        ================================================= */

        .admin-content {

            margin-left: 255px;

            min-height: 100vh;

            padding: 30px;

        }


        .container {

            max-width: 1400px;

            margin: auto;

        }


        /* =================================================
           HEADER
        ================================================= */

        .page-header {

            display: flex;

            justify-content:
                space-between;

            align-items: center;

            gap: 20px;

            flex-wrap: wrap;

            margin-bottom: 25px;

        }


        .page-title h1 {

            margin: 0;

            color: #d4af37;

            font-size: 28px;

        }


        .page-title p {

            margin: 7px 0 0;

            color: #777;

            font-size: 13px;

        }


        .btn {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 8px;

            padding: 11px 16px;

            border-radius: 9px;

            border: 1px solid #333;

            background: #151515;

            color: #ddd;

            text-decoration: none;

            font-size: 12px;

            cursor: pointer;

            transition: .2s;

        }


        .btn:hover {

            border-color: #d4af37;

            color: #d4af37;

        }


        .btn.gold {

            background: #d4af37;

            color: #111;

            border-color: #d4af37;

            font-weight: bold;

        }


        .btn.gold:hover {

            background: #e3c45c;

            color: #111;

        }


        /* =================================================
           STATISTIK
        ================================================= */

        .stats {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 15px;

            margin-bottom: 22px;

        }


        .stat-card {

            background:
                linear-gradient(
                    145deg,
                    #171717,
                    #0e0e0e
                );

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

            background:
                rgba(
                    212,
                    175,
                    55,
                    .12
                );

            color: #d4af37;

            font-size: 19px;

            margin-bottom: 12px;

        }


        .stat-card h3 {

            margin: 0;

            font-size: 24px;

            color: #fff;

        }


        .stat-card p {

            margin: 5px 0 0;

            color: #777;

            font-size: 12px;

        }


        /* =================================================
           CARD
        ================================================= */

        .card {

            background: #111;

            border: 1px solid #292929;

            border-radius: 16px;

            overflow: hidden;

        }


        .card-header {

            display: flex;

            align-items: center;

            justify-content:
                space-between;

            gap: 15px;

            padding: 18px 20px;

            border-bottom:
                1px solid #292929;

        }


        .card-header h3 {

            margin: 0;

            font-size: 16px;

        }


        .card-header h3 i {

            color: #d4af37;

            margin-right: 7px;

        }


        .total-label {

            color: #777;

            font-size: 11px;

        }


        /* =================================================
           TABLE
        ================================================= */

        .table-wrap {

            overflow-x: auto;

        }


        table {

            width: 100%;

            min-width: 1050px;

            border-collapse:
                collapse;

        }


        th {

            padding: 13px 15px;

            text-align: left;

            background: #0b0b0b;

            border-bottom:
                1px solid #292929;

            color: #777;

            font-size: 10px;

            text-transform:
                uppercase;

            white-space: nowrap;

        }


        td {

            padding: 14px 15px;

            border-bottom:
                1px solid #202020;

            color: #ddd;

            font-size: 12px;

            vertical-align: middle;

        }


        tr:hover td {

            background: #151515;

        }


        .number {

            color: #777;

            width: 45px;

        }


        .event-name {

            color: #fff;

            font-weight: bold;

            font-size: 13px;

            line-height: 1.4;

        }


        .event-location {

            color: #777;

            font-size: 10px;

            margin-top: 4px;

        }


        .event-location i {

            color: #d4af37;

            margin-right: 3px;

        }


        .date {

            color: #ddd;

            white-space: nowrap;

        }


        .date small {

            display: block;

            color: #777;

            margin-top: 4px;

        }


        /* =================================================
           BADGE
        ================================================= */

        .badge {

            display: inline-block;

            padding: 6px 9px;

            border-radius: 7px;

            font-size: 9px;

            font-weight: bold;

        }


        .badge.success {

            color: #4ade80;

            background:
                rgba(
                    34,
                    197,
                    94,
                    .13
                );

        }


        .badge.secondary {

            color: #aaa;

            background:
                rgba(
                    150,
                    150,
                    150,
                    .12
                );

        }


        /* =================================================
           MINI DATA
        ================================================= */

        .mini-data {

            display: flex;

            flex-direction: column;

            gap: 3px;

        }


        .mini-data strong {

            color: #eee;

            font-size: 13px;

        }


        .mini-data span {

            color: #666;

            font-size: 9px;

            text-transform:
                uppercase;

        }


        /* =================================================
           ACTION
        ================================================= */

        .actions {

            display: flex;

            align-items: center;

            gap: 6px;

            flex-wrap: wrap;

        }


        .action-btn {

            width: 33px;

            height: 33px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 8px;

            border: 1px solid #303030;

            background: #161616;

            color: #aaa;

            text-decoration: none;

            transition: .2s;

        }


        .action-btn:hover {

            color: #d4af37;

            border-color: #d4af37;

        }


        .action-btn.danger:hover {

            color: #f87171;

            border-color: #f87171;

        }


        /* =================================================
           EMPTY
        ================================================= */

        .empty {

            text-align: center;

            padding: 60px 20px;

            color: #666;

        }


        .empty i {

            display: block;

            font-size: 45px;

            color: #333;

            margin-bottom: 12px;

        }


        .empty h3 {

            margin: 0 0 8px;

            color: #aaa;

            font-size: 16px;

        }


        .empty p {

            margin: 0 0 20px;

            font-size: 12px;

        }


        /* =================================================
           RESPONSIVE
        ================================================= */

        @media (max-width: 900px) {

            .admin-content {

                margin-left: 220px;

                padding: 20px;

            }


            .stats {

                grid-template-columns:
                    1fr;

            }

        }


        @media (max-width: 500px) {

            .admin-sidebar {

                position:
                    relative;

                width: 100%;

            }


            .admin-content {

                margin-left: 0;

            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
====================================================== -->

<?php

include "../template/sidebar.php";

?>


<!-- =====================================================
     CONTENT
====================================================== -->

<div class="admin-content">


<div class="container">


    <!-- HEADER -->

    <div class="page-header">


        <div class="page-title">

            <h1>

                <i class="bi bi-calendar-event"></i>

                Data Lomba

            </h1>

            <p>

                Kelola seluruh event lomba burung

            </p>

        </div>


        <a
            href="tambah.php"
            class="btn gold"
        >

            <i class="bi bi-plus-lg"></i>

            Tambah Lomba

        </a>


    </div>


    <!-- =================================================
         STATISTIK
    ================================================== -->

    <div class="stats">


        <div class="stat-card">

            <div class="stat-icon">

                <i class="bi bi-calendar-event"></i>

            </div>

            <h3>

                <?= $totalLomba ?>

            </h3>

            <p>
                Total Lomba
            </p>

        </div>


        <div class="stat-card">

            <div class="stat-icon">

                <i class="bi bi-check-circle"></i>

            </div>

            <h3>

                <?= $totalAktif ?>

            </h3>

            <p>
                Lomba Aktif
            </p>

        </div>


        <div class="stat-card">

            <div class="stat-icon">

                <i class="bi bi-clock-history"></i>

            </div>

            <h3>

                <?= $totalSelesai ?>

            </h3>

            <p>
                Lomba Selesai
            </p>

        </div>


    </div>


    <!-- =================================================
         TABLE
    ================================================== -->

    <div class="card">


        <div class="card-header">

            <h3>

                <i class="bi bi-list-ul"></i>

                Daftar Lomba

            </h3>


            <div class="total-label">

                <?= $totalLomba ?>

                event

            </div>

        </div>


        <?php if (
            $query &&
            mysqli_num_rows($query) > 0
        ): ?>


            <div class="table-wrap">


                <table>


                    <thead>

                        <tr>

                            <th>
                                #
                            </th>

                            <th>
                                Nama Lomba
                            </th>

                            <th>
                                Tanggal
                            </th>

                            <th>
                                Jam
                            </th>

                            <th>
                                Kelas
                            </th>

                            <th>
                                Peserta
                            </th>

                            <th>
                                Tiket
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


                    <?php

                    $no = 1;

                    while (
                        $row =
                        mysqli_fetch_assoc(
                            $query
                        )
                    ):

                    ?>


                        <tr>


                            <!-- NO -->

                            <td class="number">

                                <?= $no++ ?>

                            </td>


                            <!-- NAMA -->

                            <td>

                                <div class="event-name">

                                    <?= htmlspecialchars(
                                        $row[
                                            'nama_lomba'
                                        ]
                                    ) ?>

                                </div>


                                <div
                                    class="event-location"
                                >

                                    <i
                                        class="bi bi-geo-alt-fill"
                                    ></i>

                                    <?= htmlspecialchars(
                                        $row[
                                            'lokasi'
                                        ]
                                    ) ?>

                                </div>

                            </td>


                            <!-- TANGGAL -->

                            <td>

                                <div class="date">

                                    <i
                                        class="bi bi-calendar3"
                                    ></i>

                                    <?= date(
                                        'd/m/Y',
                                        strtotime(
                                            $row[
                                                'tanggal'
                                            ]
                                        )
                                    ) ?>

                                </div>


                                <div
                                    class="small"
                                    style="
                                        color:#777;
                                        font-size:10px;
                                        margin-top:4px;
                                    "
                                >

                                    <?= date(
                                        'l',
                                        strtotime(
                                            $row[
                                                'tanggal'
                                            ]
                                        )
                                    ) ?>

                                </div>

                            </td>


                            <!-- JAM -->

                            <td>

                                <?= date(
                                    'H:i',
                                    strtotime(
                                        $row[
                                            'jam_mulai'
                                        ]
                                    )
                                ) ?>

                                WIB

                            </td>


                            <!-- KELAS -->

                            <td>

                                <div class="mini-data">

                                    <strong>

                                        <?= (int)
                                            $row[
                                                'jumlah_kelas'
                                            ] ?>

                                    </strong>

                                    <span>
                                        Kelas
                                    </span>

                                </div>

                            </td>


                            <!-- PESERTA -->

                            <td>

                                <div class="mini-data">

                                    <strong>

                                        <?= (int)
                                            $row[
                                                'jumlah_peserta'
                                            ] ?>

                                    </strong>

                                    <span>
                                        Peserta
                                    </span>

                                </div>

                            </td>


                            <!-- TIKET -->

                            <td>

                                <div class="mini-data">

                                    <strong>

                                        <?= (int)
                                            $row[
                                                'jumlah_tiket'
                                            ] ?>

                                    </strong>

                                    <span>
                                        Tiket
                                    </span>

                                </div>

                            </td>


                            <!-- STATUS -->

                            <td>

                                <?php if (
                                    $row[
                                        'status'
                                    ] === 'aktif'
                                ): ?>

                                    <span
                                        class="
                                            badge
                                            success
                                        "
                                    >

                                        AKTIF

                                    </span>

                                <?php else: ?>

                                    <span
                                        class="
                                            badge
                                            secondary
                                        "
                                    >

                                        SELESAI

                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- AKSI -->

                            <td>

                                <div class="actions">


                                    <!-- KELAS -->

                                    <a
                                        href="../kelas/index.php?lomba_id=<?= (int) $row['id'] ?>"
                                        class="action-btn"
                                        title="Lihat Kelas"
                                    >

                                        <i
                                            class="
                                                bi
                                                bi-grid-3x3-gap
                                            "
                                        ></i>

                                    </a>


                                    <!-- EDIT -->

                                    <a
                                        href="edit.php?id=<?= (int) $row['id'] ?>"
                                        class="action-btn"
                                        title="Edit"
                                    >

                                        <i
                                            class="
                                                bi
                                                bi-pencil
                                            "
                                        ></i>

                                    </a>


                                    <!-- HAPUS -->

                                    <a
                                        href="hapus.php?id=<?= (int) $row['id'] ?>"
                                        class="
                                            action-btn
                                            danger
                                        "
                                        title="Hapus"
                                        onclick="
                                            return confirm(
                                                'Yakin ingin menghapus lomba ini?'
                                            );
                                        "
                                    >

                                        <i
                                            class="
                                                bi
                                                bi-trash
                                            "
                                        ></i>

                                    </a>


                                </div>

                            </td>


                        </tr>


                    <?php endwhile; ?>


                    </tbody>


                </table>


            </div>


        <?php else: ?>


            <div class="empty">


                <i
                    class="bi bi-calendar-x"
                ></i>


                <h3>

                    Belum Ada Lomba

                </h3>


                <p>

                    Silakan tambahkan event
                    lomba terlebih dahulu.

                </p>


                <a
                    href="tambah.php"
                    class="btn gold"
                >

                    <i
                        class="bi bi-plus-lg"
                    ></i>

                    Tambah Lomba

                </a>


            </div>


        <?php endif; ?>


    </div>


</div>


</div>


</body>

</html>