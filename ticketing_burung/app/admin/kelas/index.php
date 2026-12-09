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
   AMBIL ID LOMBA
========================================================= */

$lomba_id = isset($_GET['lomba_id'])
    ? (int) $_GET['lomba_id']
    : 0;


/* =========================================================
   JIKA BELUM ADA LOMBA DIPILIH
   AMBIL LOMBA AKTIF
========================================================= */

if ($lomba_id <= 0) {

    $queryAktif = mysqli_query(
        $conn,
        "
        SELECT id
        FROM lomba
        WHERE status = 'aktif'
        ORDER BY id DESC
        LIMIT 1
        "
    );

    if (
        $queryAktif &&
        mysqli_num_rows($queryAktif) > 0
    ) {

        $dataAktif =
            mysqli_fetch_assoc(
                $queryAktif
            );

        $lomba_id =
            (int) $dataAktif['id'];
    }
}


/* =========================================================
   DATA SEMUA LOMBA
========================================================= */

$queryLomba = mysqli_query(
    $conn,
    "
    SELECT
        id,
        nama_lomba,
        tanggal,
        status
    FROM lomba
    ORDER BY tanggal DESC, id DESC
    "
);


/* =========================================================
   DATA LOMBA TERPILIH
========================================================= */

$lomba = null;

if ($lomba_id > 0) {

    $stmt = mysqli_prepare(
        $conn,
        "
        SELECT
            id,
            nama_lomba,
            tanggal,
            lokasi,
            jam_mulai,
            status
        FROM lomba
        WHERE id = ?
        LIMIT 1
        "
    );

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $lomba_id
    );

    mysqli_stmt_execute($stmt);

    $result =
        mysqli_stmt_get_result($stmt);

    $lomba =
        mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
}


/* =========================================================
   DATA KELAS
========================================================= */

$queryKelas = false;

if ($lomba_id > 0) {

    $stmt = mysqli_prepare(
        $conn,
        "
        SELECT

            k.id,
            k.nama_kelas,
            k.jenis_burung,
            k.harga,
            k.kuota,

            k.juara1,
            k.juara2,
            k.juara3,
            k.juara4,
            k.juara5,

            k.status,

            COUNT(t.id)
                AS jumlah_tiket,

            COUNT(
                CASE
                    WHEN t.status IN
                        ('lunas','checkin')
                    THEN t.id
                END
            ) AS jumlah_lunas,

            COUNT(
                CASE
                    WHEN t.status = 'checkin'
                    THEN t.id
                END
            ) AS jumlah_checkin,

            COALESCE(
                SUM(
                    CASE
                        WHEN t.status IN
                            ('lunas','checkin')
                        THEN t.harga
                        ELSE 0
                    END
                ),
                0
            ) AS pendapatan

        FROM kelas_lomba k

        LEFT JOIN tiket t
            ON t.kelas_id = k.id
            AND t.lomba_id = k.lomba_id

        WHERE k.lomba_id = ?

        GROUP BY

            k.id,
            k.nama_kelas,
            k.jenis_burung,
            k.harga,
            k.kuota,
            k.juara1,
            k.juara2,
            k.juara3,
            k.juara4,
            k.juara5,
            k.status

        ORDER BY k.id ASC
        "
    );

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $lomba_id
    );

    mysqli_stmt_execute($stmt);

    $queryKelas =
        mysqli_stmt_get_result($stmt);

}


/* =========================================================
   STATISTIK
========================================================= */

$totalKelas = 0;
$totalTiket = 0;
$totalLunas = 0;
$totalPendapatan = 0;


if ($queryKelas) {

    while (
        $data =
        mysqli_fetch_assoc($queryKelas)
    ) {

        $totalKelas++;

        $totalTiket +=
            (int) $data['jumlah_tiket'];

        $totalLunas +=
            (int) $data['jumlah_lunas'];

        $totalPendapatan +=
            (float) $data['pendapatan'];
    }

    mysqli_data_seek(
        $queryKelas,
        0
    );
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
        Data Kelas - Admin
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


        /* =================================================
           CONTENT
        ================================================= */

        .admin-content {

            margin-left: 255px;

            min-height: 100vh;

            padding: 30px;
        }


        .container {

            max-width: 1450px;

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

            margin-bottom: 22px;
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


        .header-actions {

            display: flex;

            gap: 8px;

            flex-wrap: wrap;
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

            border-color: #d4af37;

            color: #111;

            font-weight: bold;
        }


        .btn.gold:hover {

            background: #e1c04e;

            color: #111;
        }


        /* =================================================
           FILTER
        ================================================= */

        .filter-card {

            background: #111;

            border: 1px solid #292929;

            border-radius: 15px;

            padding: 18px;

            margin-bottom: 20px;
        }


        .filter-form {

            display: flex;

            align-items: end;

            gap: 12px;

            flex-wrap: wrap;
        }


        .form-group {

            flex: 1;

            min-width: 280px;
        }


        .form-group label {

            display: block;

            margin-bottom: 7px;

            color: #777;

            font-size: 10px;

            font-weight: bold;

            text-transform:
                uppercase;
        }


        select {

            width: 100%;

            padding: 12px;

            background: #0a0a0a;

            color: #eee;

            border: 1px solid #333;

            border-radius: 8px;

            outline: none;
        }


        select:focus {

            border-color: #d4af37;
        }


        /* =================================================
           EVENT INFO
        ================================================= */

        .event-info {

            background:
                linear-gradient(
                    135deg,
                    #171717,
                    #0d0d0d
                );

            border: 1px solid #292929;

            border-radius: 15px;

            padding: 20px;

            margin-bottom: 20px;
        }


        .event-name {

            font-size: 19px;

            color: #fff;

            font-weight: bold;

            margin-bottom: 12px;
        }


        .event-meta {

            display: flex;

            align-items: center;

            gap: 20px;

            flex-wrap: wrap;

            color: #888;

            font-size: 11px;
        }


        .event-meta i {

            color: #d4af37;

            margin-right: 4px;
        }


        /* =================================================
           STATS
        ================================================= */

        .stats {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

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

            padding: 19px;
        }


        .stat-icon {

            width: 42px;

            height: 42px;

            display: flex;

            align-items: center;

            justify-content: center;

            background:
                rgba(
                    212,
                    175,
                    55,
                    .12
                );

            color: #d4af37;

            border-radius: 10px;

            margin-bottom: 12px;

            font-size: 18px;
        }


        .stat-card h3 {

            margin: 0;

            font-size: 23px;

            color: #fff;
        }


        .stat-card p {

            margin: 5px 0 0;

            color: #777;

            font-size: 11px;
        }


        /* =================================================
           TABLE CARD
        ================================================= */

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


        .card-header span {

            color: #777;

            font-size: 11px;
        }


        .table-wrap {

            overflow-x: auto;
        }


        table {

            width: 100%;

            min-width: 1250px;

            border-collapse:
                collapse;
        }


        th {

            padding: 12px 14px;

            background: #0b0b0b;

            color: #777;

            text-align: left;

            font-size: 9px;

            text-transform:
                uppercase;

            border-bottom:
                1px solid #292929;

            white-space: nowrap;
        }


        td {

            padding: 14px;

            color: #ddd;

            font-size: 11px;

            border-bottom:
                1px solid #202020;

            vertical-align: middle;
        }


        tr:hover td {

            background: #151515;
        }


        /* =================================================
           CLASS NAME
        ================================================= */

        .class-name {

            color: #fff;

            font-size: 13px;

            font-weight: bold;
        }


        .bird-type {

            color: #777;

            font-size: 10px;

            margin-top: 4px;
        }


        /* =================================================
           PRICE
        ================================================= */

        .price {

            color: #d4af37;

            font-weight: bold;

            white-space: nowrap;
        }


        /* =================================================
           QUOTA
        ================================================= */

        .quota {

            min-width: 110px;
        }


        .quota-number {

            color: #eee;

            font-weight: bold;
        }


        .progress {

            height: 5px;

            margin-top: 7px;

            background: #292929;

            border-radius: 20px;

            overflow: hidden;
        }


        .progress-bar {

            height: 100%;

            background: #d4af37;

            border-radius: 20px;
        }


        .quota-text {

            margin-top: 5px;

            color: #666;

            font-size: 9px;
        }


        /* =================================================
           PRIZES
        ================================================= */

        .prizes {

            display: flex;

            flex-direction: column;

            gap: 3px;

            white-space: nowrap;
        }


        .prize {

            color: #777;

            font-size: 9px;
        }


        .prize strong {

            color: #bbb;
        }


        /* =================================================
           BADGE
        ================================================= */

        .badge {

            display: inline-block;

            padding: 6px 8px;

            border-radius: 6px;

            font-size: 8px;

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

            color: #999;

            background:
                rgba(
                    150,
                    150,
                    150,
                    .12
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


        /* =================================================
           ACTION
        ================================================= */

        .actions {

            display: flex;

            gap: 6px;
        }


        .action-btn {

            width: 32px;

            height: 32px;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #161616;

            border: 1px solid #303030;

            color: #aaa;

            border-radius: 8px;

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

            padding: 55px 20px;

            color: #666;
        }


        .empty i {

            display: block;

            font-size: 45px;

            color: #333;

            margin-bottom: 12px;
        }


        .empty h3 {

            margin: 0 0 7px;

            color: #aaa;

            font-size: 16px;
        }


        .empty p {

            margin: 0 0 18px;

            font-size: 12px;
        }


        /* =================================================
           RESPONSIVE
        ================================================= */

        @media (max-width: 1100px) {

            .stats {

                grid-template-columns:
                    repeat(2, 1fr);
            }

        }


        @media (max-width: 700px) {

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

                <i class="bi bi-grid-3x3-gap"></i>

                Data Kelas

            </h1>

            <p>

                Kelola kelas lomba dan hadiah pemenang

            </p>

        </div>


        <div class="header-actions">


            <a
                href="../lomba/index.php"
                class="btn"
            >

                <i class="bi bi-arrow-left"></i>

                Data Lomba

            </a>


            <?php if ($lomba): ?>

                <a
                    href="tambah.php?lomba_id=<?= $lomba_id ?>"
                    class="btn gold"
                >

                    <i class="bi bi-plus-lg"></i>

                    Tambah Kelas

                </a>

            <?php endif; ?>


        </div>

    </div>


    <!-- =================================================
         FILTER LOMBA
    ================================================== -->

    <div class="filter-card">


        <form
            method="GET"
            class="filter-form"
        >


            <div class="form-group">

                <label>

                    Pilih Lomba

                </label>


                <select
                    name="lomba_id"
                    onchange="this.form.submit()"
                >


                    <?php if (
                        $queryLomba &&
                        mysqli_num_rows(
                            $queryLomba
                        ) > 0
                    ): ?>


                        <?php while (
                            $item =
                            mysqli_fetch_assoc(
                                $queryLomba
                            )
                        ): ?>


                            <option
                                value="<?= (int) $item['id'] ?>"
                                <?= (
                                    $item['id']
                                    == $lomba_id
                                )
                                    ? 'selected'
                                    : ''
                                ?>
                            >

                                <?= htmlspecialchars(
                                    $item[
                                        'nama_lomba'
                                    ]
                                ) ?>

                                -

                                <?= date(
                                    'd/m/Y',
                                    strtotime(
                                        $item[
                                            'tanggal'
                                        ]
                                    )
                                ) ?>

                            </option>


                        <?php endwhile; ?>


                    <?php else: ?>


                        <option value="">

                            Belum ada lomba

                        </option>


                    <?php endif; ?>


                </select>

            </div>


        </form>

    </div>


    <?php if ($lomba): ?>


        <!-- =================================================
             EVENT INFO
        ================================================== -->

        <div class="event-info">


            <div class="event-name">

                <?= htmlspecialchars(
                    $lomba[
                        'nama_lomba'
                    ]
                ) ?>

            </div>


            <div class="event-meta">


                <span>

                    <i
                        class="bi bi-calendar-event"
                    ></i>

                    <?= date(
                        'd F Y',
                        strtotime(
                            $lomba[
                                'tanggal'
                            ]
                        )
                    ) ?>

                </span>


                <span>

                    <i
                        class="bi bi-clock"
                    ></i>

                    <?= date(
                        'H:i',
                        strtotime(
                            $lomba[
                                'jam_mulai'
                            ]
                        )
                    ) ?>

                    WIB

                </span>


                <span>

                    <i
                        class="bi bi-geo-alt"
                    ></i>

                    <?= htmlspecialchars(
                        $lomba[
                            'lokasi'
                        ]
                    ) ?>

                </span>


                <span>

                    <?php if (
                        $lomba[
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

                </span>


            </div>


        </div>


        <!-- =================================================
             STATS
        ================================================== -->

        <div class="stats">


            <div class="stat-card">

                <div class="stat-icon">

                    <i
                        class="bi bi-grid-3x3-gap"
                    ></i>

                </div>

                <h3>

                    <?= $totalKelas ?>

                </h3>

                <p>
                    Total Kelas
                </p>

            </div>


            <div class="stat-card">

                <div class="stat-icon">

                    <i
                        class="bi bi-ticket-perforated"
                    ></i>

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

                    <i
                        class="bi bi-check-circle"
                    ></i>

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

                    <i
                        class="bi bi-cash-stack"
                    ></i>

                </div>

                <h3>

                    <?= rupiah(
                        $totalPendapatan
                    ) ?>

                </h3>

                <p>
                    Pendapatan
                </p>

            </div>


        </div>


        <!-- =================================================
             TABLE KELAS
        ================================================== -->

        <div class="card">


            <div class="card-header">


                <h3>

                    <i
                        class="bi bi-list-ul"
                    ></i>

                    Daftar Kelas

                </h3>


                <span>

                    <?= $totalKelas ?>

                    kelas

                </span>


            </div>


            <?php if (
                $queryKelas &&
                mysqli_num_rows(
                    $queryKelas
                ) > 0
            ): ?>


                <div class="table-wrap">


                    <table>


                        <thead>

                            <tr>

                                <th>
                                    #
                                </th>

                                <th>
                                    Kelas
                                </th>

                                <th>
                                    Harga
                                </th>

                                <th>
                                    Kuota
                                </th>

                                <th>
                                    Tiket
                                </th>

                                <th>
                                    Lunas
                                </th>

                                <th>
                                    Check-in
                                </th>

                                <th>
                                    Hadiah
                                </th>

                                <th>
                                    Pendapatan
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
                                $queryKelas
                            )
                        ):

                            $kuota =
                                (int) $row[
                                    'kuota'
                                ];

                            $jumlah =
                                (int) $row[
                                    'jumlah_tiket'
                                ];

                            $persen = 0;

                            if ($kuota > 0) {

                                $persen =
                                    (
                                        $jumlah
                                        / $kuota
                                    ) * 100;

                                if (
                                    $persen > 100
                                ) {
                                    $persen = 100;
                                }
                            }

                        ?>


                            <tr>


                                <!-- NO -->

                                <td>

                                    <?= $no++ ?>

                                </td>


                                <!-- KELAS -->

                                <td>


                                    <div
                                        class="
                                            class-name
                                        "
                                    >

                                        <?= htmlspecialchars(
                                            $row[
                                                'nama_kelas'
                                            ]
                                        ) ?>

                                    </div>


                                    <div
                                        class="
                                            bird-type
                                        "
                                    >

                                        <i
                                            class="
                                                bi
                                                bi-feather
                                            "
                                        ></i>

                                        <?= htmlspecialchars(
                                            $row[
                                                'jenis_burung'
                                            ]
                                        ) ?>

                                    </div>


                                </td>


                                <!-- HARGA -->

                                <td>

                                    <div
                                        class="price"
                                    >

                                        <?= rupiah(
                                            $row[
                                                'harga'
                                            ]
                                        ) ?>

                                    </div>

                                </td>


                                <!-- KUOTA -->

                                <td>


                                    <div
                                        class="quota"
                                    >

                                        <div>

                                            <span
                                                class="
                                                    quota-number
                                                "
                                            >

                                                <?= $jumlah ?>

                                                /

                                                <?= $kuota ?>

                                            </span>

                                        </div>


                                        <div
                                            class="
                                                progress
                                            "
                                        >

                                            <div
                                                class="
                                                    progress-bar
                                                "
                                                style="
                                                    width:
                                                    <?= $persen ?>%;
                                                "
                                            ></div>

                                        </div>


                                        <div
                                            class="
                                                quota-text
                                            "
                                        >

                                            <?= number_format(
                                                $persen,
                                                0
                                            ) ?>%

                                            terisi

                                        </div>

                                    </div>


                                </td>


                                <!-- TIKET -->

                                <td>

                                    <strong>

                                        <?= $jumlah ?>

                                    </strong>

                                </td>


                                <!-- LUNAS -->

                                <td>

                                    <span
                                        class="
                                            badge
                                            success
                                        "
                                    >

                                        <?= (int)
                                            $row[
                                                'jumlah_lunas'
                                            ] ?>

                                    </span>

                                </td>


                                <!-- CHECKIN -->

                                <td>

                                    <span
                                        class="
                                            badge
                                            info
                                        "
                                    >

                                        <?= (int)
                                            $row[
                                                'jumlah_checkin'
                                            ] ?>

                                    </span>

                                </td>


                                <!-- HADIAH -->

                                <td>


                                    <div
                                        class="prizes"
                                    >

                                        <div
                                            class="prize"
                                        >

                                            Juara 1:

                                            <strong>

                                                <?= rupiah(
                                                    $row[
                                                        'juara1'
                                                    ]
                                                ) ?>

                                            </strong>

                                        </div>


                                        <div
                                            class="prize"
                                        >

                                            Juara 2:

                                            <strong>

                                                <?= rupiah(
                                                    $row[
                                                        'juara2'
                                                    ]
                                                ) ?>

                                            </strong>

                                        </div>


                                        <div
                                            class="prize"
                                        >

                                            Juara 3:

                                            <strong>

                                                <?= rupiah(
                                                    $row[
                                                        'juara3'
                                                    ]
                                                ) ?>

                                            </strong>

                                        </div>


                                        <div
                                            class="prize"
                                        >

                                            Juara 4:

                                            <strong>

                                                <?= rupiah(
                                                    $row[
                                                        'juara4'
                                                    ]
                                                ) ?>

                                            </strong>

                                        </div>


                                        <div
                                            class="prize"
                                        >

                                            Juara 5:

                                            <strong>

                                                <?= rupiah(
                                                    $row[
                                                        'juara5'
                                                    ]
                                                ) ?>

                                            </strong>

                                        </div>


                                    </div>


                                </td>


                                <!-- PENDAPATAN -->

                                <td>

                                    <strong
                                        style="
                                            color:#d4af37;
                                            white-space:nowrap;
                                        "
                                    >

                                        <?= rupiah(
                                            $row[
                                                'pendapatan'
                                            ]
                                        ) ?>

                                    </strong>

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

                                            NONAKTIF

                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- AKSI -->

                                <td>


                                    <div
                                        class="actions"
                                    >


                                        <a
                                            href="edit.php?id=<?= (int) $row['id'] ?>"
                                            class="action-btn"
                                            title="Edit Kelas"
                                        >

                                            <i
                                                class="
                                                    bi
                                                    bi-pencil
                                                "
                                            ></i>

                                        </a>


                                        <a
                                            href="hapus.php?id=<?= (int) $row['id'] ?>"
                                            class="
                                                action-btn
                                                danger
                                            "
                                            title="Hapus Kelas"
                                            onclick="
                                                return confirm(
                                                    'Yakin ingin menghapus kelas ini?'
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
                        class="
                            bi
                            bi-grid-3x3-gap
                        "
                    ></i>


                    <h3>

                        Belum Ada Kelas

                    </h3>


                    <p>

                        Belum ada kelas yang
                        dibuat untuk lomba ini.

                    </p>


                    <a
                        href="tambah.php?lomba_id=<?= $lomba_id ?>"
                        class="btn gold"
                    >

                        <i
                            class="bi bi-plus-lg"
                        ></i>

                        Tambah Kelas

                    </a>


                </div>


            <?php endif; ?>


        </div>


    <?php else: ?>


        <div class="card">


            <div class="empty">


                <i
                    class="
                        bi
                        bi-calendar-x
                    "
                ></i>


                <h3>

                    Belum Ada Lomba

                </h3>


                <p>

                    Buat lomba terlebih dahulu
                    sebelum menambahkan kelas.

                </p>


                <a
                    href="../lomba/tambah.php"
                    class="btn gold"
                >

                    <i
                        class="bi bi-plus-lg"
                    ></i>

                    Tambah Lomba

                </a>


            </div>


        </div>


    <?php endif; ?>


</div>


</div>


</body>

</html>