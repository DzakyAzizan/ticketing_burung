<?php

session_start();

if (!isset($_SESSION['admin_id'])) {

    header("Location: login.php");

    exit;
}

require_once "../config/koneksi.php";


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
   DATA ADMIN
========================================================= */

$namaAdmin =
    $_SESSION['admin_nama']
    ?? 'Administrator';


/* =========================================================
   TOTAL PESERTA
========================================================= */

$queryPeserta = mysqli_query(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM peserta
    "
);

$totalPeserta = 0;

if ($queryPeserta) {

    $data = mysqli_fetch_assoc(
        $queryPeserta
    );

    $totalPeserta =
        (int) $data['total'];
}


/* =========================================================
   TOTAL TIKET
========================================================= */

$queryTiket = mysqli_query(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM tiket
    "
);

$totalTiket = 0;

if ($queryTiket) {

    $data = mysqli_fetch_assoc(
        $queryTiket
    );

    $totalTiket =
        (int) $data['total'];
}


/* =========================================================
   TOTAL TIKET LUNAS
========================================================= */

$queryLunas = mysqli_query(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM tiket
    WHERE status IN ('lunas','checkin')
    "
);

$totalLunas = 0;

if ($queryLunas) {

    $data = mysqli_fetch_assoc(
        $queryLunas
    );

    $totalLunas =
        (int) $data['total'];
}


/* =========================================================
   TOTAL CHECK-IN
========================================================= */

$queryCheckin = mysqli_query(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM tiket
    WHERE status = 'checkin'
    "
);

$totalCheckin = 0;

if ($queryCheckin) {

    $data = mysqli_fetch_assoc(
        $queryCheckin
    );

    $totalCheckin =
        (int) $data['total'];
}


/* =========================================================
   TOTAL PENDAPATAN
========================================================= */

$queryPendapatan = mysqli_query(
    $conn,
    "
    SELECT
        COALESCE(
            SUM(harga),
            0
        ) AS total
    FROM tiket
    WHERE status IN ('lunas','checkin')
    "
);

$totalPendapatan = 0;

if ($queryPendapatan) {

    $data = mysqli_fetch_assoc(
        $queryPendapatan
    );

    $totalPendapatan =
        (float) $data['total'];
}


/* =========================================================
   TOTAL MENUNGGU
========================================================= */

$queryMenunggu = mysqli_query(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM tiket
    WHERE status = 'menunggu'
    "
);

$totalMenunggu = 0;

if ($queryMenunggu) {

    $data = mysqli_fetch_assoc(
        $queryMenunggu
    );

    $totalMenunggu =
        (int) $data['total'];
}


/* =========================================================
   TOTAL LOMBA
========================================================= */

$queryLomba = mysqli_query(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM lomba
    "
);

$totalLomba = 0;

if ($queryLomba) {

    $data = mysqli_fetch_assoc(
        $queryLomba
    );

    $totalLomba =
        (int) $data['total'];
}


/* =========================================================
   LOMBA AKTIF
========================================================= */

$queryLombaAktif = mysqli_query(
    $conn,
    "
    SELECT
        id,
        nama_lomba,
        tanggal,
        lokasi,
        jam_mulai
    FROM lomba
    WHERE status = 'aktif'
    ORDER BY id DESC
    LIMIT 1
    "
);

$lombaAktif = null;

if ($queryLombaAktif) {

    $lombaAktif =
        mysqli_fetch_assoc(
            $queryLombaAktif
        );
}


/* =========================================================
   TIKET TERBARU
========================================================= */

$queryTerbaru = mysqli_query(
    $conn,
    "
    SELECT

        t.kode_tiket,
        t.harga,
        t.status,

        p.nama AS nama_peserta,

        b.nama_burung,

        k.nama_kelas,

        g.nomor_gantangan

    FROM tiket t

    LEFT JOIN peserta p
        ON p.id = t.peserta_id

    LEFT JOIN burung b
        ON b.id = t.burung_id

    LEFT JOIN kelas_lomba k
        ON k.id = t.kelas_id

    LEFT JOIN gantangan g
        ON g.id = t.gantangan_id

    ORDER BY t.id DESC

    LIMIT 8
    "
);


/* =========================================================
   CLASS STATUS
========================================================= */

function statusBadge($status)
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
                    ' .
                    htmlspecialchars($status)
                    .
                '</span>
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
        Dashboard Admin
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

            font-family:
                Arial,
                Helvetica,
                sans-serif;

        }


        .admin-content {

            margin-left: 255px;

            min-height: 100vh;

            padding: 30px;

        }


        .page-container {

            max-width: 1400px;

            margin: auto;

        }


        /* HEADER */

        .page-header {

            display: flex;

            align-items: center;

            justify-content:
                space-between;

            gap: 20px;

            margin-bottom: 25px;

            flex-wrap: wrap;

        }


        .page-title h1 {

            margin: 0;

            color: #d4af37;

            font-size: 28px;

        }


        .page-title p {

            margin: 7px 0 0;

            color: #888;

            font-size: 13px;

        }


        .admin-welcome {

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 10px 14px;

            background: #111;

            border: 1px solid #292929;

            border-radius: 10px;

            color: #aaa;

            font-size: 12px;

        }


        .admin-welcome i {

            color: #d4af37;

            font-size: 17px;

        }


        /* STATISTIK */

        .stats {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 15px;

            margin-bottom: 22px;

        }


        .stat-card {

            position: relative;

            overflow: hidden;

            background:
                linear-gradient(
                    145deg,
                    #171717,
                    #0e0e0e
                );

            border: 1px solid #292929;

            border-radius: 15px;

            padding: 20px;

            transition: .2s;

        }


        .stat-card:hover {

            border-color:
                rgba(212,175,55,.45);

            transform:
                translateY(-2px);

        }


        .stat-icon {

            width: 45px;

            height: 45px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 11px;

            background:
                rgba(
                    212,
                    175,
                    55,
                    .12
                );

            color: #d4af37;

            font-size: 20px;

            margin-bottom: 15px;

        }


        .stat-card h3 {

            margin: 0;

            font-size: 25px;

            color: #fff;

        }


        .stat-card p {

            margin: 6px 0 0;

            color: #777;

            font-size: 12px;

        }


        .stat-number {

            color: #fff;

            font-weight: bold;

        }


        /* GRID */

        .dashboard-grid {

            display: grid;

            grid-template-columns:
                1.5fr 1fr;

            gap: 20px;

            margin-bottom: 22px;

        }


        /* CARD */

        .card {

            background: #111;

            border: 1px solid #292929;

            border-radius: 16px;

            overflow: hidden;

        }


        .card-header {

            padding: 18px 20px;

            border-bottom:
                1px solid #292929;

            display: flex;

            align-items: center;

            justify-content:
                space-between;

            gap: 10px;

        }


        .card-header h3 {

            margin: 0;

            font-size: 16px;

        }


        .card-header h3 i {

            color: #d4af37;

            margin-right: 7px;

        }


        .card-header a {

            color: #d4af37;

            font-size: 11px;

            text-decoration: none;

        }


        /* EVENT */

        .event-card {

            padding: 22px;

        }


        .event-title {

            font-size: 20px;

            font-weight: bold;

            color: #fff;

            margin-bottom: 15px;

            line-height: 1.4;

        }


        .event-detail {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 12px;

        }


        .event-item {

            padding: 12px;

            background: #0c0c0c;

            border: 1px solid #252525;

            border-radius: 9px;

        }


        .event-item small {

            display: block;

            color: #666;

            font-size: 10px;

            margin-bottom: 5px;

        }


        .event-item strong {

            color: #ddd;

            font-size: 12px;

        }


        .no-event {

            text-align: center;

            padding: 35px;

            color: #777;

        }


        .no-event i {

            font-size: 40px;

            color: #444;

            display: block;

            margin-bottom: 10px;

        }


        /* QUICK MENU */

        .quick-menu {

            padding: 20px;

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 10px;

        }


        .quick-menu a {

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 13px;

            background: #0d0d0d;

            border: 1px solid #252525;

            border-radius: 10px;

            color: #aaa;

            text-decoration: none;

            font-size: 12px;

            transition: .2s;

        }


        .quick-menu a:hover {

            color: #d4af37;

            border-color:
                rgba(212,175,55,.4);

        }


        .quick-menu i {

            color: #d4af37;

            font-size: 17px;

        }


        /* TABLE */

        .table-wrap {

            overflow-x: auto;

        }


        table {

            width: 100%;

            border-collapse:
                collapse;

            min-width: 750px;

        }


        th {

            text-align: left;

            padding: 13px 15px;

            background: #0b0b0b;

            border-bottom:
                1px solid #292929;

            color: #777;

            font-size: 10px;

            text-transform:
                uppercase;

        }


        td {

            padding: 14px 15px;

            border-bottom:
                1px solid #202020;

            color: #ddd;

            font-size: 12px;

        }


        tr:hover td {

            background: #151515;

        }


        .small {

            color: #777;

            font-size: 10px;

            margin-top: 4px;

        }


        .badge {

            display: inline-block;

            padding: 5px 8px;

            border-radius: 6px;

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


        .badge.info {

            color: #60a5fa;

            background:
                rgba(
                    59,
                    130,
                    246,
                    .13
                );

        }


        .badge.warning {

            color: #facc15;

            background:
                rgba(
                    234,
                    179,
                    8,
                    .13
                );

        }


        .badge.danger {

            color: #f87171;

            background:
                rgba(
                    239,
                    68,
                    68,
                    .13
                );

        }


        .empty {

            text-align: center;

            padding: 35px;

            color: #666;

        }


        /* RESPONSIVE */

        @media (max-width: 1100px) {

            .stats {

                grid-template-columns:
                    repeat(2, 1fr);

            }

            .dashboard-grid {

                grid-template-columns:
                    1fr;

            }

        }


        @media (max-width: 700px) {

            .admin-sidebar {

                width: 210px;

            }

            .admin-content {

                margin-left: 210px;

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

                height: auto;

            }

            .admin-content {

                margin-left: 0;

            }

            .event-detail {

                grid-template-columns:
                    1fr;

            }

        }

    </style>

</head>


<body>


<?php

include "template/sidebar.php";

?>


<!-- =====================================================
     CONTENT
====================================================== -->

<div class="admin-content">


<div class="page-container">


    <!-- HEADER -->

    <div class="page-header">


        <div class="page-title">

            <h1>

                <i class="bi bi-speedometer2"></i>

                Dashboard

            </h1>

            <p>

                Selamat datang kembali,
                <?= htmlspecialchars(
                    $namaAdmin
                ) ?>

            </p>

        </div>


        <div class="admin-welcome">

            <i class="bi bi-shield-check"></i>

            Administrator

        </div>


    </div>


    <!-- =================================================
         STATISTIK UTAMA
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

                <i class="bi bi-people"></i>

            </div>

            <h3>

                <?= $totalPeserta ?>

            </h3>

            <p>
                Total Peserta
            </p>

        </div>


        <div class="stat-card">

            <div class="stat-icon">

                <i class="bi bi-ticket-perforated"></i>

            </div>

            <h3>

                <?= $totalTiket ?>

            </h3>

            <p>
                Total Tiket
            </p>

        </div>


        <div class="stat-card">

            <div class="stat-icon">

                <i class="bi bi-cash-stack"></i>

            </div>

            <h3>

                <?= rupiah(
                    $totalPendapatan
                ) ?>

            </h3>

            <p>
                Total Pendapatan
            </p>

        </div>


    </div>


    <!-- =================================================
         STATISTIK TAMBAHAN
    ================================================== -->

    <div class="stats">


        <div class="stat-card">

            <div class="stat-icon">

                <i class="bi bi-check-circle"></i>

            </div>

            <h3>

                <?= $totalLunas ?>

            </h3>

            <p>
                Tiket Lunas
            </p>

        </div>


        <div class="stat-card">

            <div class="stat-icon">

                <i class="bi bi-qr-code-scan"></i>

            </div>

            <h3>

                <?= $totalCheckin ?>

            </h3>

            <p>
                Sudah Check-in
            </p>

        </div>


        <div class="stat-card">

            <div class="stat-icon">

                <i class="bi bi-hourglass-split"></i>

            </div>

            <h3>

                <?= $totalMenunggu ?>

            </h3>

            <p>
                Menunggu Pembayaran
            </p>

        </div>


        <div class="stat-card">

            <div class="stat-icon">

                <i class="bi bi-percent"></i>

            </div>

            <h3>

                <?php

                $persentase =
                    $totalTiket > 0
                    ? (
                        $totalLunas /
                        $totalTiket
                    ) * 100
                    : 0;

                echo number_format(
                    $persentase,
                    1
                );

                ?>%

            </h3>

            <p>
                Tingkat Pelunasan
            </p>

        </div>


    </div>


    <!-- =================================================
         EVENT + QUICK MENU
    ================================================== -->

    <div class="dashboard-grid">


        <!-- EVENT AKTIF -->

        <div class="card">


            <div class="card-header">

                <h3>

                    <i class="bi bi-trophy"></i>

                    Lomba Aktif

                </h3>


                <a
                    href="lomba/index.php"
                >

                    Lihat Semua

                </a>

            </div>


            <?php if ($lombaAktif): ?>


                <div class="event-card">


                    <div class="event-title">

                        <?= htmlspecialchars(
                            $lombaAktif[
                                'nama_lomba'
                            ]
                        ) ?>

                    </div>


                    <div class="event-detail">


                        <div class="event-item">

                            <small>
                                TANGGAL
                            </small>

                            <strong>

                                <i
                                    class="bi bi-calendar"
                                ></i>

                                <?= date(
                                    'd F Y',
                                    strtotime(
                                        $lombaAktif[
                                            'tanggal'
                                        ]
                                    )
                                ) ?>

                            </strong>

                        </div>


                        <div class="event-item">

                            <small>
                                JAM MULAI
                            </small>

                            <strong>

                                <i
                                    class="bi bi-clock"
                                ></i>

                                <?= date(
                                    'H:i',
                                    strtotime(
                                        $lombaAktif[
                                            'jam_mulai'
                                        ]
                                    )
                                ) ?>

                                WIB

                            </strong>

                        </div>


                        <div class="event-item">

                            <small>
                                LOKASI
                            </small>

                            <strong>

                                <i
                                    class="bi bi-geo-alt"
                                ></i>

                                <?= htmlspecialchars(
                                    $lombaAktif[
                                        'lokasi'
                                    ]
                                ) ?>

                            </strong>

                        </div>


                        <div class="event-item">

                            <small>
                                STATUS
                            </small>

                            <strong>

                                <span
                                    class="badge success"
                                >

                                    AKTIF

                                </span>

                            </strong>

                        </div>


                    </div>


                </div>


            <?php else: ?>


                <div class="no-event">

                    <i
                        class="bi bi-calendar-x"
                    ></i>

                    Belum ada lomba aktif.

                    <br><br>

                    <a
                        href="lomba/tambah.php"
                        style="
                            color:#d4af37;
                            text-decoration:none;
                        "
                    >

                        + Tambah Lomba

                    </a>

                </div>


            <?php endif; ?>


        </div>


        <!-- QUICK MENU -->

        <div class="card">


            <div class="card-header">

                <h3>

                    <i class="bi bi-lightning-charge"></i>

                    Akses Cepat

                </h3>

            </div>


            <div class="quick-menu">


                <a
                    href="lomba/tambah.php"
                >

                    <i
                        class="bi bi-calendar-plus"
                    ></i>

                    Tambah Lomba

                </a>


                <a
                    href="kelas/tambah.php"
                >

                    <i
                        class="bi bi-grid-3x3-gap"
                    ></i>

                    Tambah Kelas

                </a>


                <a
                    href="peserta/index.php"
                >

                    <i
                        class="bi bi-people"
                    ></i>

                    Data Peserta

                </a>


                <a
                    href="tiket/index.php"
                >

                    <i
                        class="bi bi-ticket"
                    ></i>

                    Data Tiket

                </a>


                <a
                    href="pembayaran/index.php"
                >

                    <i
                        class="bi bi-credit-card"
                    ></i>

                    Pembayaran

                </a>


                <a
                    href="checkin/index.php"
                >

                    <i
                        class="bi bi-qr-code-scan"
                    ></i>

                    Check-in

                </a>


                <a
                    href="gantangan/index.php"
                >

                    <i
                        class="bi bi-grid"
                    ></i>

                    Gantangan

                </a>


                <a
                    href="laporan/index.php"
                >

                    <i
                        class="bi bi-bar-chart"
                    ></i>

                    Laporan

                </a>


            </div>


        </div>


    </div>


    <!-- =================================================
         TIKET TERBARU
    ================================================== -->

    <div class="card">


        <div class="card-header">

            <h3>

                <i class="bi bi-clock-history"></i>

                Tiket Terbaru

            </h3>


            <a
                href="tiket/index.php"
            >

                Lihat Semua

            </a>

        </div>


        <?php if (
            $queryTerbaru &&
            mysqli_num_rows(
                $queryTerbaru
            ) > 0
        ): ?>


            <div class="table-wrap">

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

                        </tr>

                    </thead>


                    <tbody>


                    <?php while (
                        $row =
                        mysqli_fetch_assoc(
                            $queryTerbaru
                        )
                    ): ?>


                        <tr>


                            <td>

                                <strong>

                                    <?= htmlspecialchars(
                                        $row[
                                            'kode_tiket'
                                        ]
                                    ) ?>

                                </strong>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $row[
                                        'nama_peserta'
                                    ] ?? '-'
                                ) ?>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $row[
                                        'nama_burung'
                                    ] ?? '-'
                                ) ?>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $row[
                                        'nama_kelas'
                                    ] ?? '-'
                                ) ?>

                            </td>


                            <td>

                                <?php if (
                                    !empty(
                                        $row[
                                            'nomor_gantangan'
                                        ]
                                    )
                                ): ?>

                                    <span
                                        class="badge info"
                                    >

                                        <?= htmlspecialchars(
                                            $row[
                                                'nomor_gantangan'
                                            ]
                                        ) ?>

                                    </span>

                                <?php else: ?>

                                    -

                                <?php endif; ?>

                            </td>


                            <td>

                                <?= rupiah(
                                    $row['harga']
                                ) ?>

                            </td>


                            <td>

                                <?= statusBadge(
                                    $row['status']
                                ) ?>

                            </td>


                        </tr>


                    <?php endwhile; ?>


                    </tbody>

                </table>

            </div>


        <?php else: ?>


            <div class="empty">

                <i
                    class="bi bi-ticket-perforated"
                    style="
                        font-size:35px;
                        display:block;
                        margin-bottom:10px;
                    "
                ></i>

                Belum ada tiket.

            </div>


        <?php endif; ?>


    </div>


</div>


</div>


</body>

</html>