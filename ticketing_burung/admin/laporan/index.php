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

$resultLomba = mysqli_query($conn, "
    SELECT
        id,
        nama_lomba,
        tanggal,
        lokasi,
        status
    FROM lomba
    ORDER BY tanggal DESC, id DESC
");

$lombaList = [];

while ($row = mysqli_fetch_assoc($resultLomba)) {
    $lombaList[] = $row;
}


/* =========================================================
   LOMBA YANG DIPILIH
========================================================= */

$lomba_id = isset($_GET['lomba_id'])
    ? (int) $_GET['lomba_id']
    : 0;


/* =========================================================
   JIKA BELUM PILIH, AMBIL LOMBA AKTIF
========================================================= */

if ($lomba_id <= 0) {

    $qAktif = mysqli_query($conn, "
        SELECT id
        FROM lomba
        WHERE status = 'aktif'
        ORDER BY id DESC
        LIMIT 1
    ");

    if ($qAktif && mysqli_num_rows($qAktif) > 0) {

        $aktif = mysqli_fetch_assoc($qAktif);

        $lomba_id = (int) $aktif['id'];

    } elseif (count($lombaList) > 0) {

        $lomba_id = (int) $lombaList[0]['id'];

    }
}


/* =========================================================
   DATA LOMBA TERPILIH
========================================================= */

$lomba = null;

if ($lomba_id > 0) {

    $stmt = mysqli_prepare($conn, "
        SELECT
            id,
            nama_lomba,
            tanggal,
            lokasi,
            jam_mulai,
            deskripsi,
            status
        FROM lomba
        WHERE id = ?
        LIMIT 1
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $lomba_id
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $lomba = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);
}


/* =========================================================
   DEFAULT STATISTIK
========================================================= */

$totalPeserta = 0;
$totalTiket = 0;
$totalLunas = 0;
$totalCheckin = 0;
$totalMenunggu = 0;
$totalBatal = 0;
$totalPendapatan = 0;


/* =========================================================
   STATISTIK
========================================================= */

if ($lomba_id > 0) {

    $stmt = mysqli_prepare($conn, "
        SELECT

            COUNT(t.id) AS total_tiket,

            COUNT(
                DISTINCT t.peserta_id
            ) AS total_peserta,

            SUM(
                CASE
                    WHEN t.status IN ('lunas','checkin')
                    THEN 1
                    ELSE 0
                END
            ) AS total_lunas,

            SUM(
                CASE
                    WHEN t.status = 'checkin'
                    THEN 1
                    ELSE 0
                END
            ) AS total_checkin,

            SUM(
                CASE
                    WHEN t.status = 'menunggu'
                    THEN 1
                    ELSE 0
                END
            ) AS total_menunggu,

            SUM(
                CASE
                    WHEN t.status = 'batal'
                    THEN 1
                    ELSE 0
                END
            ) AS total_batal,

            COALESCE(
                SUM(
                    CASE
                        WHEN t.status IN ('lunas','checkin')
                        THEN t.harga
                        ELSE 0
                    END
                ),
                0
            ) AS total_pendapatan

        FROM tiket t

        WHERE t.lomba_id = ?
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $lomba_id
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $stat = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if ($stat) {

        $totalPeserta = (int) $stat['total_peserta'];

        $totalTiket = (int) $stat['total_tiket'];

        $totalLunas = (int) $stat['total_lunas'];

        $totalCheckin = (int) $stat['total_checkin'];

        $totalMenunggu = (int) $stat['total_menunggu'];

        $totalBatal = (int) $stat['total_batal'];

        $totalPendapatan = (float) $stat['total_pendapatan'];
    }
}


/* =========================================================
   REKAP KELAS
========================================================= */

$rekapKelas = [];

if ($lomba_id > 0) {

    $stmt = mysqli_prepare($conn, "
        SELECT

            k.id,
            k.nama_kelas,
            k.jenis_burung,
            k.harga,
            k.kuota,

            COUNT(t.id) AS jumlah_tiket,

            SUM(
                CASE
                    WHEN t.status IN ('lunas','checkin')
                    THEN 1
                    ELSE 0
                END
            ) AS jumlah_lunas,

            SUM(
                CASE
                    WHEN t.status = 'checkin'
                    THEN 1
                    ELSE 0
                END
            ) AS jumlah_checkin,

            COALESCE(
                SUM(
                    CASE
                        WHEN t.status IN ('lunas','checkin')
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
            k.kuota

        ORDER BY k.id ASC
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $lomba_id
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {

        $rekapKelas[] = $row;

    }

    mysqli_stmt_close($stmt);
}


/* =========================================================
   DAFTAR TIKET
========================================================= */

$daftarTiket = [];

if ($lomba_id > 0) {

    $stmt = mysqli_prepare($conn, "
        SELECT

            t.id,
            t.kode_tiket,
            t.harga,
            t.status AS status_tiket,

            p.kode_peserta,
            p.nama AS nama_peserta,
            p.no_hp,

            b.nama_burung,
            b.jenis_burung,

            k.nama_kelas,

            g.nomor_gantangan,

            pb.status AS status_pembayaran

        FROM tiket t

        LEFT JOIN peserta p
            ON p.id = t.peserta_id

        LEFT JOIN burung b
            ON b.id = t.burung_id

        LEFT JOIN kelas_lomba k
            ON k.id = t.kelas_id

        LEFT JOIN gantangan g
            ON g.id = t.gantangan_id

        LEFT JOIN pembayaran pb
            ON pb.tiket_id = t.id

        WHERE t.lomba_id = ?

        ORDER BY t.id DESC
    ");

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $lomba_id
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {

        $daftarTiket[] = $row;

    }

    mysqli_stmt_close($stmt);
}


/* =========================================================
   BADGE
========================================================= */

function statusTiket($status)
{

    switch ($status) {

        case 'lunas':
            return '<span class="badge success">LUNAS</span>';

        case 'checkin':
            return '<span class="badge info">CHECK-IN</span>';

        case 'menunggu':
            return '<span class="badge warning">MENUNGGU</span>';

        case 'batal':
            return '<span class="badge danger">BATAL</span>';

        default:
            return '<span class="badge">' .
                htmlspecialchars($status) .
                '</span>';
    }
}


function statusBayar($status)
{

    switch ($status) {

        case 'diterima':
            return '<span class="badge success">DITERIMA</span>';

        case 'menunggu':
            return '<span class="badge warning">MENUNGGU</span>';

        case 'ditolak':
            return '<span class="badge danger">DITOLAK</span>';

        default:
            return '<span class="badge muted">BELUM ADA</span>';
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

    <title>Laporan - Admin</title>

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

        .wrapper {
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            max-width: 1350px;
            margin: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .title h1 {
            margin: 0;
            color: #d4af37;
            font-size: 28px;
        }

        .title p {
            margin: 7px 0 0;
            color: #888;
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 15px;
            border-radius: 10px;
            border: 1px solid #333;
            background: #151515;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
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

        .filter {
            background: #111;
            border: 1px solid #292929;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 22px;
        }

        .filter-form {
            display: flex;
            gap: 12px;
            align-items: end;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 250px;
        }

        .form-group label {
            display: block;
            color: #888;
            font-size: 12px;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        select {
            width: 100%;
            padding: 12px;
            border-radius: 9px;
            border: 1px solid #333;
            background: #0b0b0b;
            color: #fff;
            outline: none;
        }

        select:focus {
            border-color: #d4af37;
        }

        .event-info {
            background: linear-gradient(
                135deg,
                #171717,
                #0d0d0d
            );

            border: 1px solid #2b2b2b;
            border-radius: 16px;
            padding: 22px;
            margin-bottom: 22px;
        }

        .event-info h2 {
            margin: 0;
            color: #fff;
            font-size: 22px;
        }

        .event-meta {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 12px;
            color: #999;
            font-size: 13px;
        }

        .event-meta span i {
            color: #d4af37;
            margin-right: 5px;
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
            width: 43px;
            height: 43px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(212,175,55,.12);
            color: #d4af37;
            font-size: 20px;
            margin-bottom: 13px;
        }

        .stat h3 {
            margin: 0;
            font-size: 23px;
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
            overflow: hidden;
            margin-bottom: 22px;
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
            min-width: 900px;
        }

        th {
            padding: 13px 15px;
            text-align: left;
            background: #0b0b0b;
            border-bottom: 1px solid #292929;
            color: #888;
            font-size: 11px;
            text-transform: uppercase;
        }

        td {
            padding: 14px 15px;
            border-bottom: 1px solid #202020;
            color: #ddd;
            font-size: 13px;
        }

        tr:hover td {
            background: #151515;
        }

        .small {
            color: #777;
            font-size: 11px;
            margin-top: 3px;
        }

        .badge {
            display: inline-block;
            padding: 6px 9px;
            border-radius: 7px;
            font-size: 10px;
            font-weight: bold;
            background: #333;
        }

        .badge.success {
            color: #4ade80;
            background: rgba(34,197,94,.13);
        }

        .badge.info {
            color: #60a5fa;
            background: rgba(59,130,246,.13);
        }

        .badge.warning {
            color: #facc15;
            background: rgba(234,179,8,.13);
        }

        .badge.danger {
            color: #f87171;
            background: rgba(239,68,68,.13);
        }

        .badge.muted {
            color: #999;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #777;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #555;
            font-size: 12px;
        }

        @media (max-width: 1000px) {

            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

        }

        @media (max-width: 600px) {

            .wrapper {
                padding: 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>

<div class="wrapper">

<div class="container">


    <!-- HEADER -->

    <div class="topbar">

        <div class="title">

            <h1>

                <i class="bi bi-bar-chart-line"></i>

                Laporan Lomba

            </h1>

            <p>
                Rekap data peserta, tiket, pembayaran dan check-in
            </p>

        </div>


        <div class="actions">

            <a
                href="../index.php"
                class="btn"
            >

                <i class="bi bi-arrow-left"></i>

                Dashboard

            </a>

            <?php if ($lomba): ?>

                <a
                    href="cetak.php?lomba_id=<?= $lomba_id ?>"
                    target="_blank"
                    class="btn gold"
                >

                    <i class="bi bi-printer"></i>

                    Cetak / PDF

                </a>

            <?php endif; ?>

        </div>

    </div>


    <!-- FILTER -->

    <div class="filter">

        <form
            method="GET"
            class="filter-form"
        >

            <div class="form-group">

                <label>
                    Pilih Lomba
                </label>

                <select name="lomba_id">

                    <?php if (count($lombaList) === 0): ?>

                        <option value="">
                            Belum ada data lomba
                        </option>

                    <?php else: ?>

                        <?php foreach (
                            $lombaList
                            as $item
                        ): ?>

                            <option
                                value="<?= $item['id'] ?>"
                                <?= (
                                    $item['id'] == $lomba_id
                                )
                                    ? 'selected'
                                    : ''
                                ?>
                            >

                                <?= htmlspecialchars(
                                    $item['nama_lomba']
                                ) ?>

                                -
                                <?= date(
                                    'd/m/Y',
                                    strtotime(
                                        $item['tanggal']
                                    )
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </select>

            </div>


            <button
                type="submit"
                class="btn gold"
            >

                <i class="bi bi-search"></i>

                Tampilkan Laporan

            </button>

        </form>

    </div>


    <?php if ($lomba): ?>


        <!-- EVENT INFO -->

        <div class="event-info">

            <h2>

                <?= htmlspecialchars(
                    $lomba['nama_lomba']
                ) ?>

            </h2>

            <div class="event-meta">

                <span>

                    <i class="bi bi-calendar-event"></i>

                    <?= date(
                        'd F Y',
                        strtotime(
                            $lomba['tanggal']
                        )
                    ) ?>

                </span>


                <span>

                    <i class="bi bi-clock"></i>

                    <?= date(
                        'H:i',
                        strtotime(
                            $lomba['jam_mulai']
                        )
                    ) ?>

                </span>


                <span>

                    <i class="bi bi-geo-alt"></i>

                    <?= htmlspecialchars(
                        $lomba['lokasi']
                    ) ?>

                </span>


                <span>

                    <i class="bi bi-circle-fill"></i>

                    <?= strtoupper(
                        $lomba['status']
                    ) ?>

                </span>

            </div>

        </div>


        <!-- STATISTIK -->

        <div class="stats">


            <div class="stat">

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


            <div class="stat">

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


            <div class="stat">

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


            <div class="stat">

                <div class="stat-icon">

                    <i class="bi bi-cash-stack"></i>

                </div>

                <h3>
                    <?= rupiah($totalPendapatan) ?>
                </h3>

                <p>
                    Pendapatan
                </p>

            </div>


        </div>


        <!-- STATISTIK STATUS -->

        <div class="stats">


            <div class="stat">

                <div class="stat-icon">

                    <i class="bi bi-box-arrow-in-right"></i>

                </div>

                <h3>
                    <?= $totalCheckin ?>
                </h3>

                <p>
                    Sudah Check-in
                </p>

            </div>


            <div class="stat">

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


            <div class="stat">

                <div class="stat-icon">

                    <i class="bi bi-x-circle"></i>

                </div>

                <h3>
                    <?= $totalBatal ?>
                </h3>

                <p>
                    Tiket Batal
                </p>

            </div>


            <div class="stat">

                <div class="stat-icon">

                    <i class="bi bi-percent"></i>

                </div>

                <h3>

                    <?php

                    $persentase = $totalTiket > 0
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


        <!-- REKAP KELAS -->

        <div class="card">

            <div class="card-header">

                <h3>

                    <i class="bi bi-grid-3x3-gap"></i>

                    Rekap Per Kelas

                </h3>

                <span>
                    <?= count($rekapKelas) ?> kelas
                </span>

            </div>


            <?php if (count($rekapKelas) > 0): ?>

                <div class="table-wrap">

                    <table>

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>Kelas</th>

                                <th>Jenis Burung</th>

                                <th>Harga</th>

                                <th>Kuota</th>

                                <th>Tiket</th>

                                <th>Lunas</th>

                                <th>Check-in</th>

                                <th>Pendapatan</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        $no = 1;

                        foreach (
                            $rekapKelas
                            as $kelas
                        ):

                        ?>

                            <tr>

                                <td>
                                    <?= $no++ ?>
                                </td>

                                <td>

                                    <strong>

                                        <?= htmlspecialchars(
                                            $kelas[
                                                'nama_kelas'
                                            ]
                                        ) ?>

                                    </strong>

                                </td>

                                <td>

                                    <?= htmlspecialchars(
                                        $kelas[
                                            'jenis_burung'
                                        ]
                                    ) ?>

                                </td>

                                <td>

                                    <?= rupiah(
                                        $kelas['harga']
                                    ) ?>

                                </td>

                                <td>

                                    <?= $kelas['kuota'] ?>

                                </td>

                                <td>

                                    <?= (int)
                                        $kelas[
                                            'jumlah_tiket'
                                        ] ?>

                                </td>

                                <td>

                                    <?= (int)
                                        $kelas[
                                            'jumlah_lunas'
                                        ] ?>

                                </td>

                                <td>

                                    <?= (int)
                                        $kelas[
                                            'jumlah_checkin'
                                        ] ?>

                                </td>

                                <td>

                                    <strong>

                                        <?= rupiah(
                                            $kelas[
                                                'pendapatan'
                                            ]
                                        ) ?>

                                    </strong>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="empty">

                    Belum ada kelas untuk lomba ini.

                </div>

            <?php endif; ?>

        </div>


        <!-- DAFTAR TIKET -->

        <div class="card">

            <div class="card-header">

                <h3>

                    <i class="bi bi-ticket-detailed"></i>

                    Daftar Tiket

                </h3>

                <span>

                    <?= count($daftarTiket) ?> tiket

                </span>

            </div>


            <?php if (
                count($daftarTiket) > 0
            ): ?>

                <div class="table-wrap">

                    <table>

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>Tiket</th>

                                <th>Peserta</th>

                                <th>Burung</th>

                                <th>Kelas</th>

                                <th>Gantangan</th>

                                <th>Harga</th>

                                <th>Pembayaran</th>

                                <th>Status</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        $no = 1;

                        foreach (
                            $daftarTiket
                            as $tiket
                        ):

                        ?>

                            <tr>

                                <td>
                                    <?= $no++ ?>
                                </td>


                                <td>

                                    <strong>

                                        <?= htmlspecialchars(
                                            $tiket[
                                                'kode_tiket'
                                            ]
                                        ) ?>

                                    </strong>

                                </td>


                                <td>

                                    <strong>

                                        <?= htmlspecialchars(
                                            $tiket[
                                                'nama_peserta'
                                            ] ?? '-'
                                        ) ?>

                                    </strong>

                                    <div class="small">

                                        <?= htmlspecialchars(
                                            $tiket[
                                                'no_hp'
                                            ] ?? '-'
                                        ) ?>

                                    </div>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $tiket[
                                            'nama_burung'
                                        ] ?? '-'
                                    ) ?>

                                    <div class="small">

                                        <?= htmlspecialchars(
                                            $tiket[
                                                'jenis_burung'
                                            ] ?? '-'
                                        ) ?>

                                    </div>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $tiket[
                                            'nama_kelas'
                                        ] ?? '-'
                                    ) ?>

                                </td>


                                <td>

                                    <?php if (
                                        !empty(
                                            $tiket[
                                                'nomor_gantangan'
                                            ]
                                        )
                                    ): ?>

                                        <span
                                            class="badge info"
                                        >

                                            <?= htmlspecialchars(
                                                $tiket[
                                                    'nomor_gantangan'
                                                ]
                                            ) ?>

                                        </span>

                                    <?php else: ?>

                                        <span
                                            class="badge muted"
                                        >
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

                                    <?= statusBayar(
                                        $tiket[
                                            'status_pembayaran'
                                        ]
                                    ) ?>

                                </td>


                                <td>

                                    <?= statusTiket(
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

                    Belum ada tiket pada lomba ini.

                </div>

            <?php endif; ?>

        </div>


    <?php else: ?>


        <div class="card">

            <div class="empty">

                <i
                    class="bi bi-bar-chart"
                    style="font-size:45px;"
                ></i>

                <br><br>

                Belum ada data lomba untuk dibuat laporan.

            </div>

        </div>


    <?php endif; ?>


    <div class="footer">

        Sistem Ticketing Lomba Burung

        &copy;

        <?= date('Y') ?>

    </div>


</div>

</div>

</body>

</html>