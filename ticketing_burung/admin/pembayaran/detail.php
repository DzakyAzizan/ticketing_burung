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

        pb.*,

        t.kode_tiket,
        t.harga,
        t.status AS status_tiket,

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

        g.nomor_gantangan

    FROM pembayaran pb

    INNER JOIN tiket t
        ON t.id = pb.tiket_id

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

    WHERE pb.id = '$id'

    LIMIT 1

");


if (!$query || mysqli_num_rows($query) == 0) {
    die("Data pembayaran tidak ditemukan.");
}


$data = mysqli_fetch_assoc($query);


// ==========================================
// PATH BUKTI
// ==========================================

$buktiUrl = '';

if (!empty($data['bukti'])) {

    $bukti = $data['bukti'];

    if (
        strpos($bukti, 'uploads/') === 0 ||
        strpos($bukti, 'uploads\\') === 0
    ) {

        $buktiUrl = "../../" .
            str_replace("\\", "/", $bukti);

    } else {

        $buktiUrl =
            "../../uploads/pembayaran/" .
            basename($bukti);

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
        Detail Pembayaran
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

            background: #090909;

            color: #fff;

            font-family: Arial, sans-serif;

            padding: 30px;
        }


        .container-box {
            max-width: 950px;

            margin: auto;
        }


        .header {
            display: flex;

            justify-content:
                space-between;

            align-items: center;

            margin-bottom: 20px;
        }


        .header h1 {
            margin: 0;

            font-size: 25px;
        }


        .header p {
            margin: 5px 0 0;

            color: #777;

            font-size: 12px;
        }


        .btn-back {
            color: #aaa;

            text-decoration: none;

            background: #181818;

            padding:
                10px 14px;

            border-radius: 7px;

            font-size: 11px;
        }


        .grid {
            display: grid;

            grid-template-columns:
                1fr 1fr;

            gap: 20px;
        }


        .card {
            background: #111;

            border:
                1px solid
                rgba(255,255,255,.06);

            border-radius: 13px;

            padding: 20px;
        }


        .card h3 {
            margin:
                0 0 18px;

            color: #d4af37;

            font-size: 14px;
        }


        .info {
            padding: 11px 0;

            border-bottom:
                1px solid
                rgba(255,255,255,.05);
        }


        .info:last-child {
            border-bottom: none;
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


        .price {
            color: #d4af37 !important;

            font-size: 19px !important;
        }


        .proof {
            background: #181818;

            border-radius: 10px;

            min-height: 300px;

            display: flex;

            align-items: center;

            justify-content: center;

            overflow: hidden;
        }


        .proof img {
            max-width: 100%;

            max-height: 500px;

            display: block;

            cursor: zoom-in;
        }


        .no-proof {
            color: #555;

            text-align: center;

            padding: 50px 20px;
        }


        .pdf-proof {
            text-align: center;

            padding: 60px 20px;
        }


        .pdf-proof i {
            display: block;

            color: #d4af37;

            font-size: 55px;

            margin-bottom: 15px;
        }


        .pdf-proof a {
            display: inline-block;

            background: #d4af37;

            color: #000;

            padding:
                10px 15px;

            border-radius: 7px;

            text-decoration: none;

            font-size: 11px;

            font-weight: bold;
        }


        .status {
            display: inline-flex;

            padding:
                6px 10px;

            border-radius: 20px;

            font-size: 10px;

            font-weight: bold;
        }


        .waiting {
            color: #facc15;

            background:
                rgba(234,179,8,.10);
        }


        .accepted {
            color: #4ade80;

            background:
                rgba(34,197,94,.10);
        }


        .rejected {
            color: #f87171;

            background:
                rgba(239,68,68,.10);
        }


        .actions {
            display: flex;

            gap: 10px;

            margin-top: 20px;
        }


        .btn-action {
            flex: 1;

            border: none;

            padding: 12px;

            border-radius: 8px;

            font-weight: bold;

            font-size: 11px;

            cursor: pointer;
        }


        .btn-terima {
            background: #22c55e;

            color: #000;
        }


        .btn-tolak {
            background: #ef4444;

            color: #fff;
        }


        .btn-disabled {
            background: #222;

            color: #555;

            cursor: not-allowed;
        }


        @media(max-width:750px) {

            body {
                padding: 15px;
            }

            .grid {
                grid-template-columns: 1fr;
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


<div class="container-box">


    <div class="header">

        <div>

            <h1>
                Detail Pembayaran
            </h1>

            <p>

                Tiket:
                <strong style="color:#d4af37;">

                    <?= htmlspecialchars(
                        $data['kode_tiket']
                    ); ?>

                </strong>

            </p>

        </div>


        <a
            href="index.php"
            class="btn-back"
        >

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>



    <div class="grid">


        <!-- DATA PEMBAYARAN -->

        <div class="card">


            <h3>
                <i class="bi bi-credit-card-fill"></i>
                Data Pembayaran
            </h3>


            <div class="info">

                <label>
                    Status Pembayaran
                </label>


                <?php if ($data['status'] === 'diterima'): ?>

                    <span class="status accepted">
                        DITERIMA
                    </span>

                <?php elseif ($data['status'] === 'ditolak'): ?>

                    <span class="status rejected">
                        DITOLAK
                    </span>

                <?php else: ?>

                    <span class="status waiting">
                        MENUNGGU
                    </span>

                <?php endif; ?>

            </div>


            <div class="info">

                <label>
                    Metode Pembayaran
                </label>

                <strong>
                    <?= htmlspecialchars(
                        $data['metode']
                    ); ?>
                </strong>

            </div>


            <div class="info">

                <label>
                    Total Pembayaran
                </label>

                <strong class="price">

                    <?= rupiah(
                        $data['harga']
                    ); ?>

                </strong>

            </div>


            <div class="info">

                <label>
                    Tanggal Bayar
                </label>

                <strong>

                    <?php if ($data['tanggal_bayar']): ?>

                        <?= date(
                            'd M Y H:i',
                            strtotime(
                                $data['tanggal_bayar']
                            )
                        ); ?>

                        WIB

                    <?php else: ?>

                        Belum tercatat

                    <?php endif; ?>

                </strong>

            </div>


            <div class="info">

                <label>
                    Nomor Gantangan
                </label>

                <strong style="color:#d4af37;">

                    <?= htmlspecialchars(
                        $data['nomor_gantangan']
                        ?? '-'
                    ); ?>

                </strong>

            </div>


            <?php if ($data['status'] === 'menunggu'): ?>


                <div class="actions">


                    <form
                        action="terima.php"
                        method="POST"
                        style="flex:1;"
                        onsubmit="return confirm('Terima pembayaran ini? Tiket akan menjadi LUNAS.');"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $data['id']; ?>"
                        >


                        <button
                            type="submit"
                            class="btn-action btn-terima"
                        >

                            <i class="bi bi-check-circle-fill"></i>

                            Terima Pembayaran

                        </button>

                    </form>


                    <form
                        action="tolak.php"
                        method="POST"
                        style="flex:1;"
                        onsubmit="return confirm('Tolak pembayaran ini?');"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $data['id']; ?>"
                        >


                        <button
                            type="submit"
                            class="btn-action btn-tolak"
                        >

                            <i class="bi bi-x-circle-fill"></i>

                            Tolak

                        </button>

                    </form>


                </div>


            <?php endif; ?>


        </div>



        <!-- DATA PESERTA -->

        <div class="card">


            <h3>

                <i class="bi bi-person-fill"></i>

                Data Peserta

            </h3>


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


        </div>


    </div>



    <!-- BUKTI -->

    <div class="card"
         style="margin-top:20px;">

        <h3>

            <i class="bi bi-image-fill"></i>

            Bukti Pembayaran

        </h3>


        <div class="proof">


            <?php if ($buktiUrl !== ''): ?>


                <?php

                $ext = strtolower(
                    pathinfo(
                        $data['bukti'],
                        PATHINFO_EXTENSION
                    )
                );

                ?>


                <?php if (
                    in_array(
                        $ext,
                        ['jpg','jpeg','png','webp']
                    )
                ): ?>


                    <a
                        href="<?= htmlspecialchars($buktiUrl); ?>"
                        target="_blank"
                    >

                        <img
                            src="<?= htmlspecialchars($buktiUrl); ?>"
                            alt="Bukti Pembayaran"
                        >

                    </a>


                <?php elseif ($ext === 'pdf'): ?>


                    <div class="pdf-proof">

                        <i class="bi bi-file-earmark-pdf-fill"></i>

                        <p>
                            Bukti pembayaran berupa PDF
                        </p>

                        <a
                            href="<?= htmlspecialchars($buktiUrl); ?>"
                            target="_blank"
                        >

                            <i class="bi bi-eye-fill"></i>

                            Buka Bukti PDF

                        </a>

                    </div>


                <?php else: ?>


                    <div class="no-proof">

                        Format bukti tidak dikenali.

                    </div>


                <?php endif; ?>


            <?php else: ?>


                <div class="no-proof">

                    <i
                        class="bi bi-image"
                        style="font-size:40px;"
                    ></i>

                    <br><br>

                    Belum ada bukti pembayaran.

                </div>


            <?php endif; ?>


        </div>

    </div>


</div>


</body>

</html>