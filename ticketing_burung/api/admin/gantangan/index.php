<?php

session_start();

include "../../config/koneksi.php";


/* =====================================================
   CEK LOGIN ADMIN
===================================================== */

if (!isset($_SESSION['admin_id'])) {

    header("Location: ../login.php");

    exit;

}


/* =====================================================
   AMBIL LOMBA AKTIF
===================================================== */

$queryLomba = mysqli_query($conn, "

    SELECT *

    FROM lomba

    WHERE status = 'aktif'

    ORDER BY id DESC

    LIMIT 1

");


$lomba = mysqli_fetch_assoc($queryLomba);


if (!$lomba) {

    die("Belum ada lomba aktif.");

}


$lomba_id = intval($lomba['id']);


/* =====================================================
   AMBIL DATA GANTANGAN
===================================================== */

$queryGantangan = mysqli_query($conn, "

    SELECT

        g.id,

        g.nomor_gantangan,

        g.status,

        t.kode_tiket,

        t.status AS status_tiket,

        p.nama AS nama_peserta,

        p.no_hp,

        b.nama_burung,

        b.jenis_burung,

        k.nama_kelas

    FROM gantangan g

    LEFT JOIN tiket t

        ON t.gantangan_id = g.id

    LEFT JOIN peserta p

        ON t.peserta_id = p.id

    LEFT JOIN burung b

        ON t.burung_id = b.id

    LEFT JOIN kelas_lomba k

        ON t.kelas_id = k.id

    WHERE g.lomba_id = '$lomba_id'

    ORDER BY g.id ASC

");


if (!$queryGantangan) {

    die(
        "Gagal mengambil data gantangan: "
        . mysqli_error($conn)
    );

}


$total = 0;

$tersedia = 0;

$terisi = 0;

$dataGantangan = [];


while (
    $data = mysqli_fetch_assoc(
        $queryGantangan
    )
) {

    $dataGantangan[] = $data;

    $total++;


    if (
        $data['status'] == 'terisi'
    ) {

        $terisi++;

    } else {

        $tersedia++;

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
        Gantangan | Admin
    </title>


    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            background: #080808;

            color: #fff;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

        }


        .topbar {

            background: #111;

            border-bottom:
                1px solid #292929;

            padding:
                20px 30px;

        }


        .topbar h4 {

            margin: 0;

            color: #e5b957;

            font-weight: bold;

        }


        .topbar small {

            color: #777;

        }


        .content {

            padding: 30px;

            max-width: 1400px;

            margin: auto;

        }


        .back {

            color: #aaa;

            text-decoration: none;

        }


        .back:hover {

            color: #e5b957;

        }


        .event-card {

            background: #111;

            border:
                1px solid #292929;

            border-radius: 15px;

            padding: 25px;

            margin-bottom: 25px;

        }


        .event-title {

            color: #e5b957;

            font-size: 25px;

            font-weight: bold;

        }


        .event-info {

            color: #888;

            margin-top: 8px;

        }


        .stats {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 15px;

            margin-bottom: 25px;

        }


        .stat-card {

            background: #111;

            border:
                1px solid #292929;

            border-radius: 14px;

            padding: 20px;

        }


        .stat-number {

            font-size: 30px;

            font-weight: bold;

            margin-bottom: 5px;

        }


        .stat-label {

            color: #888;

        }


        .gold {

            color: #e5b957;

        }


        .green {

            color: #4ade80;

        }


        .red {

            color: #f87171;

        }


        .legend {

            display: flex;

            gap: 20px;

            flex-wrap: wrap;

            margin-bottom: 20px;

        }


        .legend-item {

            display: flex;

            align-items: center;

            gap: 8px;

            color: #aaa;

        }


        .legend-box {

            width: 14px;

            height: 14px;

            border-radius: 4px;

        }


        .legend-available {

            background: #198754;

        }


        .legend-used {

            background: #dc3545;

        }


        .arena {

            background: #111;

            border:
                1px solid #292929;

            border-radius: 15px;

            padding: 25px;

        }


        .arena-title {

            color: #e5b957;

            font-size: 22px;

            font-weight: bold;

            margin-bottom: 25px;

        }


        .gantangan-grid {

            display: grid;

            grid-template-columns:
                repeat(5, 1fr);

            gap: 15px;

        }


        .gantangan {

            min-height: 145px;

            border-radius: 13px;

            padding: 15px;

            border: 1px solid;

            position: relative;

            transition: .2s;

        }


        .gantangan:hover {

            transform:
                translateY(-3px);

        }


        .gantangan.available {

            background:
                rgba(25, 135, 84, .12);

            border-color:
                rgba(25, 135, 84, .5);

        }


        .gantangan.used {

            background:
                rgba(220, 53, 69, .12);

            border-color:
                rgba(220, 53, 69, .5);

        }


        .nomor {

            font-size: 24px;

            font-weight: bold;

            margin-bottom: 8px;

        }


        .available .nomor {

            color: #4ade80;

        }


        .used .nomor {

            color: #f87171;

        }


        .status-small {

            font-size: 11px;

            font-weight: bold;

            margin-bottom: 12px;

        }


        .available .status-small {

            color: #4ade80;

        }


        .used .status-small {

            color: #f87171;

        }


        .participant {

            border-top:
                1px solid rgba(255,255,255,.08);

            padding-top: 10px;

        }


        .participant strong {

            display: block;

            color: #fff;

            font-size: 14px;

            margin-bottom: 4px;

        }


        .participant span {

            display: block;

            color: #888;

            font-size: 12px;

            margin-bottom: 3px;

        }


        .btn-checkin {

            display: inline-block;

            margin-top: 8px;

            padding: 6px 10px;

            border-radius: 6px;

            background: #e5b957;

            color: #111;

            text-decoration: none;

            font-size: 11px;

            font-weight: bold;

        }


        .btn-checkin:hover {

            background: #f5cf72;

            color: #111;

        }


        @media(max-width: 1000px) {

            .gantangan-grid {

                grid-template-columns:
                    repeat(4, 1fr);

            }

        }


        @media(max-width: 750px) {

            .stats {

                grid-template-columns: 1fr;

            }


            .gantangan-grid {

                grid-template-columns:
                    repeat(2, 1fr);

            }


            .content {

                padding: 15px;

            }

        }


        @media(max-width: 450px) {

            .gantangan-grid {

                grid-template-columns: 1fr;

            }

        }

    </style>

</head>


<body>


<!-- =====================================================
     TOPBAR
===================================================== -->

<div class="topbar">

    <div
        class="d-flex justify-content-between align-items-center"
    >

        <div>

            <h4>
                GANTANGAN
            </h4>

            <small>
                Panel Admin Ticketing Burung
            </small>

        </div>


        <a
            href="../index.php"
            class="back"
        >

            ← Dashboard

        </a>

    </div>

</div>


<div class="content">


    <!-- =================================================
         INFORMASI LOMBA
    ================================================== -->

    <div class="event-card">

        <div class="event-title">

            <?= htmlspecialchars(
                $lomba['nama_lomba']
            ); ?>

        </div>


        <div class="event-info">

            <?= date(
                'd-m-Y',
                strtotime(
                    $lomba['tanggal']
                )
            ); ?>

            &nbsp; • &nbsp;

            <?= htmlspecialchars(
                $lomba['lokasi']
            ); ?>

            &nbsp; • &nbsp;

            <?= substr(
                $lomba['jam_mulai'],
                0,
                5
            ); ?>

            WIB

        </div>

    </div>


    <!-- =================================================
         STATISTIK
    ================================================== -->

    <div class="stats">


        <div class="stat-card">

            <div class="stat-number gold">

                <?= $total; ?>

            </div>

            <div class="stat-label">

                Total Gantangan

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-number green">

                <?= $tersedia; ?>

            </div>

            <div class="stat-label">

                Gantangan Tersedia

            </div>

        </div>


        <div class="stat-card">

            <div class="stat-number red">

                <?= $terisi; ?>

            </div>

            <div class="stat-label">

                Gantangan Terisi

            </div>

        </div>


    </div>


    <!-- =================================================
         LEGEND
    ================================================== -->

    <div class="legend">

        <div class="legend-item">

            <div
                class="legend-box legend-available"
            ></div>

            Tersedia

        </div>


        <div class="legend-item">

            <div
                class="legend-box legend-used"
            ></div>

            Terisi

        </div>

    </div>


    <!-- =================================================
         ARENA
    ================================================== -->

    <div class="arena">

        <div class="arena-title">

            Nomor Gantangan

        </div>


        <div class="gantangan-grid">


            <?php foreach (
                $dataGantangan
                as $g
            ) { ?>


                <?php

                $isUsed =
                    $g['status']
                    == 'terisi';

                ?>


                <div
                    class="gantangan
                    <?= $isUsed
                        ? 'used'
                        : 'available'; ?>"
                >


                    <div class="nomor">

                        <?= htmlspecialchars(
                            $g[
                                'nomor_gantangan'
                            ]
                        ); ?>

                    </div>


                    <div class="status-small">

                        <?= $isUsed
                            ? '● TERISI'
                            : '● TERSEDIA'; ?>

                    </div>


                    <?php if ($isUsed) { ?>


                        <div class="participant">

                            <strong>

                                <?= htmlspecialchars(
                                    $g[
                                        'nama_peserta'
                                    ]
                                ); ?>

                            </strong>


                            <span>

                                🐦

                                <?= htmlspecialchars(
                                    $g[
                                        'nama_burung'
                                    ]
                                ); ?>

                            </span>


                            <span>

                                <?= htmlspecialchars(
                                    $g[
                                        'nama_kelas'
                                    ]
                                ); ?>

                            </span>


                            <?php if (
                                $g[
                                    'status_tiket'
                                ] != 'checkin'
                            ) { ?>


                                <a
                                    href="../checkin/?kode=<?= urlencode($g['kode_tiket']); ?>"
                                    class="btn-checkin"
                                >

                                    CHECK-IN

                                </a>


                            <?php } else { ?>


                                <span
                                    style="
                                        color:#4ade80;
                                        font-weight:bold;
                                        margin-top:8px;
                                    "
                                >

                                    ✓ SUDAH CHECK-IN

                                </span>


                            <?php } ?>


                        </div>


                    <?php } ?>


                </div>


            <?php } ?>


        </div>

    </div>


</div>


</body>

</html>