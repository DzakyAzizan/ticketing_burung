<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/koneksi.php";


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


$lomba_id = isset($_GET['lomba_id'])
    ? (int) $_GET['lomba_id']
    : 0;


if ($lomba_id <= 0) {
    die("Lomba tidak valid.");
}


/* =========================================================
   DATA LOMBA
========================================================= */

$stmt = mysqli_prepare($conn, "
    SELECT
        id,
        nama_lomba,
        tanggal,
        lokasi,
        jam_mulai,
        deskripsi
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


if (!$lomba) {
    die("Data lomba tidak ditemukan.");
}


/* =========================================================
   STATISTIK
========================================================= */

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


/* =========================================================
   REKAP KELAS
========================================================= */

$stmt = mysqli_prepare($conn, "
    SELECT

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

$kelasList = [];

while (
    $row = mysqli_fetch_assoc($result)
) {

    $kelasList[] = $row;

}

mysqli_stmt_close($stmt);


/* =========================================================
   DAFTAR PESERTA / TIKET
========================================================= */

$stmt = mysqli_prepare($conn, "
    SELECT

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

    ORDER BY
        k.id ASC,
        t.id ASC
");

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $lomba_id
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$tiketList = [];

while (
    $row = mysqli_fetch_assoc($result)
) {

    $tiketList[] = $row;

}

mysqli_stmt_close($stmt);

?>

<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <title>
        Laporan - <?= htmlspecialchars(
            $lomba['nama_lomba']
        ) ?>
    </title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff;
            color: #111;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
        }

        .page {
            width: 100%;
            padding: 25px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #111;
            padding-bottom: 18px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            text-transform: uppercase;
        }

        .header h2 {
            margin: 7px 0;
            font-size: 16px;
        }

        .header p {
            margin: 4px 0;
        }

        .info {
            text-align: center;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 25px;
        }

        .summary-box {
            border: 1px solid #aaa;
            padding: 12px;
            text-align: center;
        }

        .summary-box strong {
            display: block;
            font-size: 19px;
            margin-bottom: 5px;
        }

        .summary-box span {
            color: #555;
        }

        h3 {
            margin: 20px 0 10px;
            font-size: 15px;
            border-bottom: 1px solid #222;
            padding-bottom: 7px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        th {
            background: #eee;
            border: 1px solid #999;
            padding: 7px;
            text-align: left;
            font-size: 10px;
        }

        td {
            border: 1px solid #bbb;
            padding: 7px;
            font-size: 10px;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
        }

        .signature {
            margin-top: 55px;
        }

        .print-btn {
            position: fixed;
            top: 15px;
            right: 15px;
            padding: 10px 15px;
            background: #111;
            color: #fff;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
        }

        @media print {

            .print-btn {
                display: none;
            }

            .page {
                padding: 0;
            }

            @page {
                size: A4 landscape;
                margin: 12mm;
            }

        }

    </style>

</head>

<body>

<button
    onclick="window.print()"
    class="print-btn"
>
    Cetak / Simpan PDF
</button>


<div class="page">


    <div class="header">

        <h1>
            LAPORAN LOMBA BURUNG
        </h1>

        <h2>

            <?= htmlspecialchars(
                $lomba['nama_lomba']
            ) ?>

        </h2>

        <div class="info">

            <div>

                Tanggal:

                <?= date(
                    'd F Y',
                    strtotime(
                        $lomba['tanggal']
                    )
                ) ?>

            </div>

            <div>

                Lokasi:

                <?= htmlspecialchars(
                    $lomba['lokasi']
                ) ?>

            </div>

            <div>

                Jam:

                <?= date(
                    'H:i',
                    strtotime(
                        $lomba['jam_mulai']
                    )
                ) ?>

            </div>

        </div>

    </div>


    <!-- RINGKASAN -->

    <div class="summary">


        <div class="summary-box">

            <strong>

                <?= (int)
                    $stat['total_peserta'] ?>

            </strong>

            <span>
                Total Peserta
            </span>

        </div>


        <div class="summary-box">

            <strong>

                <?= (int)
                    $stat['total_tiket'] ?>

            </strong>

            <span>
                Total Tiket
            </span>

        </div>


        <div class="summary-box">

            <strong>

                <?= (int)
                    $stat['total_lunas'] ?>

            </strong>

            <span>
                Tiket Lunas
            </span>

        </div>


        <div class="summary-box">

            <strong>

                <?= rupiah(
                    $stat['pendapatan']
                ) ?>

            </strong>

            <span>
                Total Pendapatan
            </span>

        </div>


    </div>


    <!-- REKAP KELAS -->

    <h3>
        Rekapitulasi Per Kelas
    </h3>

    <table>

        <thead>

            <tr>

                <th class="center">
                    No
                </th>

                <th>
                    Kelas
                </th>

                <th>
                    Jenis Burung
                </th>

                <th class="right">
                    Harga
                </th>

                <th class="center">
                    Kuota
                </th>

                <th class="center">
                    Tiket
                </th>

                <th class="center">
                    Lunas
                </th>

                <th class="center">
                    Check-in
                </th>

                <th class="right">
                    Pendapatan
                </th>

            </tr>

        </thead>


        <tbody>

        <?php

        $no = 1;

        foreach (
            $kelasList
            as $kelas
        ):

        ?>

            <tr>

                <td class="center">
                    <?= $no++ ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $kelas['nama_kelas']
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $kelas['jenis_burung']
                    ) ?>
                </td>

                <td class="right">
                    <?= rupiah(
                        $kelas['harga']
                    ) ?>
                </td>

                <td class="center">
                    <?= $kelas['kuota'] ?>
                </td>

                <td class="center">
                    <?= (int)
                        $kelas[
                            'jumlah_tiket'
                        ] ?>
                </td>

                <td class="center">
                    <?= (int)
                        $kelas[
                            'jumlah_lunas'
                        ] ?>
                </td>

                <td class="center">
                    <?= (int)
                        $kelas[
                            'jumlah_checkin'
                        ] ?>
                </td>

                <td class="right">
                    <?= rupiah(
                        $kelas[
                            'pendapatan'
                        ]
                    ) ?>
                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>


    <!-- DAFTAR PESERTA -->

    <h3>
        Daftar Peserta dan Tiket
    </h3>

    <table>

        <thead>

            <tr>

                <th class="center">
                    No
                </th>

                <th>
                    Kode Tiket
                </th>

                <th>
                    Peserta
                </th>

                <th>
                    No. HP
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

                <th class="right">
                    Harga
                </th>

                <th>
                    Pembayaran
                </th>

                <th>
                    Status
                </th>

            </tr>

        </thead>


        <tbody>

        <?php

        $no = 1;

        foreach (
            $tiketList
            as $tiket
        ):

        ?>

            <tr>

                <td class="center">
                    <?= $no++ ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $tiket[
                            'kode_tiket'
                        ]
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $tiket[
                            'nama_peserta'
                        ] ?? '-'
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $tiket[
                            'no_hp'
                        ] ?? '-'
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $tiket[
                            'nama_burung'
                        ] ?? '-'
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $tiket[
                            'nama_kelas'
                        ] ?? '-'
                    ) ?>
                </td>

                <td class="center">

                    <?= htmlspecialchars(
                        $tiket[
                            'nomor_gantangan'
                        ] ?? '-'
                    ) ?>

                </td>

                <td class="right">

                    <?= rupiah(
                        $tiket['harga']
                    ) ?>

                </td>

                <td>

                    <?= strtoupper(
                        $tiket[
                            'status_pembayaran'
                        ] ?? '-'
                    ) ?>

                </td>

                <td>

                    <?= strtoupper(
                        $tiket[
                            'status_tiket'
                        ]
                    ) ?>

                </td>

            </tr>

        <?php endforeach; ?>

        </tbody>

    </table>


    <div class="footer">

        Tangerang Selatan,

        <?= date('d F Y') ?>


        <div class="signature">

            Admin/Panitia Lomba

            <br><br><br><br>

            __________________________

        </div>

    </div>


</div>


</body>

</html>