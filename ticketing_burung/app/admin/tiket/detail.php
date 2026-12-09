<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

include "../../config/koneksi.php";


$id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;


if ($id <= 0) {
    header("Location: index.php");
    exit;
}


$query = mysqli_query($conn, "

    SELECT

        t.*,

        p.kode_peserta,
        p.nama AS nama_peserta,
        p.no_hp,
        p.alamat,

        b.nama_burung,
        b.jenis_burung,

        k.nama_kelas,

        l.nama_lomba,
        l.tanggal,
        l.lokasi,
        l.jam_mulai,

        g.nomor_gantangan,

        pb.metode,
        pb.bukti,
        pb.status AS status_pembayaran,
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

    WHERE t.id = '$id'

    LIMIT 1

");


if (!$query || mysqli_num_rows($query) == 0) {
    die("Data tiket tidak ditemukan.");
}


$data = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Detail Tiket
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        body {
            margin: 0;

            background: #090909;

            color: #fff;

            font-family: Arial, sans-serif;

            padding: 30px;
        }


        .container-box {
            max-width: 850px;

            margin: auto;

            background: #111;

            border:
                1px solid
                rgba(212,175,55,.25);

            border-radius: 15px;

            overflow: hidden;
        }


        .header {
            padding: 25px;

            text-align: center;

            background:
                linear-gradient(
                    135deg,
                    #19140a,
                    #111
                );

            border-bottom:
                1px solid
                rgba(212,175,55,.20);
        }


        .header h1 {
            margin: 0;

            color: #d4af37;

            font-size: 25px;
        }


        .header p {
            color: #777;

            margin:
                7px 0 0;

            font-size: 12px;
        }


        .kode {
            margin-top: 15px;

            font-size: 20px;

            font-weight: bold;

            letter-spacing: 2px;
        }


        .body {
            padding: 25px;
        }


        .gantangan {
            text-align: center;

            padding: 25px;

            margin-bottom: 25px;

            background:
                rgba(212,175,55,.07);

            border:
                1px solid
                rgba(212,175,55,.25);

            border-radius: 12px;
        }


        .gantangan small {
            color: #777;

            text-transform: uppercase;

            font-size: 10px;
        }


        .gantangan strong {
            display: block;

            color: #d4af37;

            font-size: 40px;

            margin-top: 5px;
        }


        .grid {
            display: grid;

            grid-template-columns:
                repeat(2,1fr);

            gap: 12px;
        }


        .item {
            background: #181818;

            border:
                1px solid
                rgba(255,255,255,.05);

            border-radius: 9px;

            padding: 13px;
        }


        .item label {
            display: block;

            color: #666;

            font-size: 10px;

            margin-bottom: 5px;

            text-transform: uppercase;
        }


        .item strong {
            font-size: 13px;
        }


        .buttons {
            display: flex;

            gap: 10px;

            margin-top: 25px;

            flex-wrap: wrap;
        }


        .btn {
            text-decoration: none;

            padding:
                11px 16px;

            border-radius: 7px;

            font-size: 12px;

            font-weight: bold;
        }


        .btn-gold {
            background: #d4af37;

            color: #000;
        }


        .btn-dark {
            background: #222;

            color: #ddd;
        }


        @media(max-width:600px) {

            body {
                padding: 15px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>


<body>


<div class="container-box">


    <div class="header">

        <h1>
            DETAIL TIKET
        </h1>

        <p>
            <?= htmlspecialchars(
                $data['nama_lomba']
            ); ?>
        </p>

        <div class="kode">

            <?= htmlspecialchars(
                $data['kode_tiket']
            ); ?>

        </div>

    </div>


    <div class="body">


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


        <div class="grid">


            <div class="item">

                <label>
                    Nama Peserta
                </label>

                <strong>
                    <?= htmlspecialchars(
                        $data['nama_peserta']
                    ); ?>
                </strong>

            </div>


            <div class="item">

                <label>
                    Kode Peserta
                </label>

                <strong>
                    <?= htmlspecialchars(
                        $data['kode_peserta']
                    ); ?>
                </strong>

            </div>


            <div class="item">

                <label>
                    Nomor HP
                </label>

                <strong>
                    <?= htmlspecialchars(
                        $data['no_hp']
                    ); ?>
                </strong>

            </div>


            <div class="item">

                <label>
                    Nama Burung
                </label>

                <strong>
                    <?= htmlspecialchars(
                        $data['nama_burung']
                    ); ?>
                </strong>

            </div>


            <div class="item">

                <label>
                    Jenis Burung
                </label>

                <strong>
                    <?= htmlspecialchars(
                        $data['jenis_burung']
                    ); ?>
                </strong>

            </div>


            <div class="item">

                <label>
                    Kelas
                </label>

                <strong>
                    <?= htmlspecialchars(
                        $data['nama_kelas']
                    ); ?>
                </strong>

            </div>


            <div class="item">

                <label>
                    Harga Tiket
                </label>

                <strong style="color:#d4af37;">

                    <?= rupiah(
                        $data['harga']
                    ); ?>

                </strong>

            </div>


            <div class="item">

                <label>
                    Status Tiket
                </label>

                <strong>

                    <?= strtoupper(
                        htmlspecialchars(
                            $data['status']
                        )
                    ); ?>

                </strong>

            </div>


            <div class="item">

                <label>
                    Status Pembayaran
                </label>

                <strong>

                    <?= strtoupper(
                        htmlspecialchars(
                            $data['status_pembayaran']
                            ?? 'menunggu'
                        )
                    ); ?>

                </strong>

            </div>


            <div class="item">

                <label>
                    Metode Pembayaran
                </label>

                <strong>

                    <?= htmlspecialchars(
                        $data['metode']
                        ?? '-'
                    ); ?>

                </strong>

            </div>


        </div>


        <div class="buttons">

            <a
                href="../../tiket.php?kode=<?= urlencode($data['kode_tiket']); ?>"
                target="_blank"
                class="btn btn-gold"
            >

                Lihat Tiket

            </a>


            <a
                href="index.php"
                class="btn btn-dark"
            >

                Kembali

            </a>

        </div>


    </div>

</div>


</body>

</html>