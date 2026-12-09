<?php

include "config/koneksi.php";

$kode = isset($_GET['kode'])
    ? trim($_GET['kode'])
    : '';

if ($kode == '') {
    die("Kode tiket tidak ditemukan.");
}

$kode_sql = mysqli_real_escape_string($conn, $kode);

$query = mysqli_query($conn, "
    SELECT
        t.id AS tiket_id,
        t.kode_tiket,
        t.harga,
        t.status AS status_tiket,

        p.nama AS nama_peserta,
        p.no_hp,

        b.nama_burung,
        b.jenis_burung,

        k.nama_kelas,
        k.jenis_burung AS jenis_kelas,

        l.nama_lomba,
        l.tanggal,
        l.lokasi,
        l.jam_mulai,

        pb.id AS pembayaran_id,
        pb.metode,
        pb.bukti,
        pb.status AS status_pembayaran

    FROM tiket t

    INNER JOIN peserta p
        ON t.peserta_id = p.id

    INNER JOIN burung b
        ON t.burung_id = b.id

    INNER JOIN kelas_lomba k
        ON t.kelas_id = k.id

    INNER JOIN lomba l
        ON t.lomba_id = l.id

    LEFT JOIN pembayaran pb
        ON t.id = pb.tiket_id

    WHERE t.kode_tiket = '$kode_sql'

    LIMIT 1
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Tiket tidak ditemukan.");
}


function rupiah($angka)
{
    return "Rp " .
        number_format(
            $angka,
            0,
            ',',
            '.'
        );
}


function tanggalIndonesia($tanggal)
{
    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];

    $pecah = explode('-', $tanggal);

    return $pecah[2] . ' ' .
        $bulan[(int)$pecah[1]] . ' ' .
        $pecah[0];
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
        Pembayaran Tiket
    </title>

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

    <style>

        .payment-page {

            min-height: 100vh;

            padding:
                120px 20px 60px;

            background:
                #080808;

        }


        .payment-container {

            max-width: 950px;

            margin: auto;

        }


        .payment-header {

            text-align: center;

            margin-bottom: 35px;

        }


        .payment-header h1 {

            color: #e5b957;

            font-size: 38px;

            margin-bottom: 10px;

        }


        .payment-header p {

            color: #999;

        }


        .payment-grid {

            display: grid;

            grid-template-columns:
                1fr 1fr;

            gap: 25px;

        }


        .payment-card {

            background: #111;

            border:
                1px solid #292929;

            border-radius: 16px;

            padding: 28px;

        }


        .payment-card h3 {

            color: #e5b957;

            margin-bottom: 25px;

        }


        .ticket-code {

            background:
                #1b1b1b;

            border:
                1px solid #333;

            border-radius: 10px;

            padding: 18px;

            text-align: center;

            color: #e5b957;

            font-size: 22px;

            font-weight: bold;

            letter-spacing: 1px;

            margin-bottom: 25px;

        }


        .info-row {

            display: flex;

            justify-content:
                space-between;

            gap: 20px;

            padding:
                12px 0;

            border-bottom:
                1px solid #222;

        }


        .info-row span:first-child {

            color: #888;

        }


        .info-row span:last-child {

            color: #fff;

            text-align: right;

        }


        .total {

            margin-top: 20px;

            padding: 18px;

            border-radius: 10px;

            background:
                rgba(229, 185, 87, .08);

            border:
                1px solid
                rgba(229, 185, 87, .3);

            display: flex;

            justify-content:
                space-between;

        }


        .total span:first-child {

            color: #aaa;

        }


        .total span:last-child {

            color: #e5b957;

            font-size: 22px;

            font-weight: bold;

        }


        .form-label {

            display: block;

            color: #ddd;

            margin-bottom: 8px;

        }


        .form-control {

            width: 100%;

            padding: 13px;

            background: #1b1b1b;

            border:
                1px solid #333;

            border-radius: 8px;

            color: #fff;

            margin-bottom: 20px;

        }


        .form-control:focus {

            outline: none;

            border-color:
                #e5b957;

        }


        input[type="file"] {

            padding: 10px;

        }


        .payment-note {

            color: #888;

            font-size: 13px;

            line-height: 1.7;

            margin-bottom: 20px;

        }


        .payment-button {

            width: 100%;

            padding: 14px;

            background: #e5b957;

            color: #111;

            border: none;

            border-radius: 8px;

            font-weight: bold;

            cursor: pointer;

        }


        .payment-button:hover {

            background: #f3cf70;

        }


        .status-box {

            margin-bottom: 25px;

            padding: 15px;

            border-radius: 10px;

            text-align: center;

            font-weight: bold;

        }


        .status-menunggu {

            background: #3d3215;

            color: #e5b957;

        }


        .status-diterima {

            background: #123d28;

            color: #65d69a;

        }


        .status-ditolak {

            background: #40191d;

            color: #ff8993;

        }


        .bukti-existing {

            margin-top: 20px;

            text-align: center;

        }


        .bukti-existing img {

            max-width: 100%;

            max-height: 300px;

            border-radius: 10px;

            border:
                1px solid #333;

        }


        .back-link {

            display: inline-block;

            margin-top: 25px;

            color: #aaa;

            text-decoration: none;

        }


        .back-link:hover {

            color: #e5b957;

        }


        @media(max-width: 768px) {

            .payment-grid {

                grid-template-columns: 1fr;

            }

            .payment-header h1 {

                font-size: 28px;

            }

        }

    </style>

</head>


<body>


<div class="payment-page">

    <div class="payment-container">


        <div class="payment-header">

            <h1>
                Pembayaran Tiket
            </h1>

            <p>
                <?= htmlspecialchars(
                    $data['nama_lomba']
                ); ?>
            </p>

        </div>


        <div class="payment-grid">


            <!-- DETAIL TIKET -->

            <div class="payment-card">

                <h3>
                    Detail Tiket
                </h3>


                <div class="ticket-code">

                    <?= htmlspecialchars(
                        $data['kode_tiket']
                    ); ?>

                </div>


                <div class="info-row">

                    <span>
                        Peserta
                    </span>

                    <span>
                        <?= htmlspecialchars(
                            $data['nama_peserta']
                        ); ?>
                    </span>

                </div>


                <div class="info-row">

                    <span>
                        No. HP
                    </span>

                    <span>
                        <?= htmlspecialchars(
                            $data['no_hp']
                        ); ?>
                    </span>

                </div>


                <div class="info-row">

                    <span>
                        Burung
                    </span>

                    <span>
                        <?= htmlspecialchars(
                            $data['nama_burung']
                        ); ?>
                    </span>

                </div>


                <div class="info-row">

                    <span>
                        Jenis
                    </span>

                    <span>
                        <?= htmlspecialchars(
                            $data['jenis_burung']
                        ); ?>
                    </span>

                </div>


                <div class="info-row">

                    <span>
                        Kelas
                    </span>

                    <span>
                        <?= htmlspecialchars(
                            $data['nama_kelas']
                        ); ?>
                    </span>

                </div>


                <div class="info-row">

                    <span>
                        Lokasi
                    </span>

                    <span>
                        <?= htmlspecialchars(
                            $data['lokasi']
                        ); ?>
                    </span>

                </div>


                <div class="total">

                    <span>
                        Total Pembayaran
                    </span>

                    <span>

                        <?= rupiah(
                            $data['harga']
                        ); ?>

                    </span>

                </div>

            </div>



            <!-- PEMBAYARAN -->

            <div class="payment-card">

                <h3>
                    Konfirmasi Pembayaran
                </h3>


                <?php

                if (
                    $data['status_pembayaran']
                    == 'diterima'
                ) {

                ?>

                    <div
                        class="status-box status-diterima"
                    >

                        ✓ PEMBAYARAN DITERIMA

                    </div>


                <?php

                } elseif (
                    $data['status_pembayaran']
                    == 'ditolak'
                ) {

                ?>

                    <div
                        class="status-box status-ditolak"
                    >

                        ✕ PEMBAYARAN DITOLAK

                    </div>


                <?php

                } else {

                ?>

                    <div
                        class="status-box status-menunggu"
                    >

                        ⏳ MENUNGGU VERIFIKASI

                    </div>


                <?php

                }

                ?>


                <?php if (
                    $data['status_pembayaran']
                    != 'diterima'
                ) { ?>


                    <form
                        action="proses_bayar.php"
                        method="POST"
                        enctype="multipart/form-data"
                    >


                        <input
                            type="hidden"
                            name="tiket_id"
                            value="<?= $data['tiket_id']; ?>"
                        >


                        <input
                            type="hidden"
                            name="kode_tiket"
                            value="<?= htmlspecialchars($data['kode_tiket']); ?>"
                        >


                        <label class="form-label">

                            Metode Pembayaran

                        </label>


                        <select
                            name="metode"
                            class="form-control"
                            required
                        >

                            <option value="">
                                -- Pilih Metode --
                            </option>

                            <option value="Transfer Bank">
                                Transfer Bank
                            </option>

                            <option value="QRIS">
                                QRIS
                            </option>

                            <option value="Cash">
                                Cash
                            </option>

                        </select>


                        <label class="form-label">

                            Bukti Pembayaran

                        </label>


                        <input
                            type="file"
                            name="bukti"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.pdf"
                            required
                        >


                        <div class="payment-note">

                            Upload bukti pembayaran
                            dalam format JPG, JPEG,
                            PNG atau PDF.

                            Ukuran maksimal 5 MB.

                        </div>


                        <button
                            type="submit"
                            class="payment-button"
                        >

                            KIRIM BUKTI PEMBAYARAN

                        </button>


                    </form>


                <?php } ?>


                <?php if (
                    !empty($data['bukti'])
                ) { ?>


                    <div class="bukti-existing">

                        <p
                            style="color:#888;"
                        >

                            Bukti pembayaran
                            yang sudah dikirim:

                        </p>


                        <?php

                        $ext = strtolower(
                            pathinfo(
                                $data['bukti'],
                                PATHINFO_EXTENSION
                            )
                        );


                        if (
                            in_array(
                                $ext,
                                [
                                    'jpg',
                                    'jpeg',
                                    'png'
                                ]
                            )
                        ) {

                        ?>


                            <img
                                src="uploads/pembayaran/<?= htmlspecialchars($data['bukti']); ?>"
                                alt="Bukti Pembayaran"
                            >


                        <?php } else { ?>


                            <a
                                href="uploads/pembayaran/<?= htmlspecialchars($data['bukti']); ?>"
                                target="_blank"
                                class="payment-button"
                                style="
                                    display:block;
                                    text-decoration:none;
                                "
                            >

                                LIHAT BUKTI PDF

                            </a>


                        <?php } ?>


                    </div>


                <?php } ?>


            </div>


        </div>


        <div style="text-align:center;">

            <a
                href="tiket.php?kode=<?= urlencode($data['kode_tiket']); ?>"
                class="back-link"
            >

                ← Kembali ke Tiket

            </a>

        </div>


    </div>

</div>


</body>

</html>