<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/koneksi.php";


/* =========================================================
   AMBIL LOMBA ID
========================================================= */

$lomba_id = isset($_GET['lomba_id'])
    ? (int) $_GET['lomba_id']
    : 0;


/* =========================================================
   VALIDASI LOMBA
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
   JIKA LOMBA TIDAK DITEMUKAN
========================================================= */

if (!$lomba) {

    header(
        "Location: index.php"
    );

    exit;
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
        Tambah Kelas - Admin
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


        .container {

            max-width: 1050px;

            margin: auto;
        }


        /* HEADER */

        .page-header {

            display: flex;

            justify-content:
                space-between;

            align-items: center;

            gap: 15px;

            flex-wrap: wrap;

            margin-bottom: 22px;
        }


        .page-title h1 {

            margin: 0;

            color: #d4af37;

            font-size: 27px;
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


        /* EVENT */

        .event-card {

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


        .event-label {

            color: #777;

            font-size: 10px;

            text-transform:
                uppercase;

            letter-spacing: 1px;

            margin-bottom: 7px;
        }


        .event-name {

            color: #d4af37;

            font-size: 18px;

            font-weight: bold;

            margin-bottom: 12px;
        }


        .event-meta {

            display: flex;

            flex-wrap: wrap;

            gap: 18px;

            color: #888;

            font-size: 11px;
        }


        .event-meta i {

            color: #d4af37;

            margin-right: 4px;
        }


        /* FORM CARD */

        .card {

            background: #111;

            border: 1px solid #292929;

            border-radius: 16px;

            overflow: hidden;

            margin-bottom: 20px;
        }


        .card-header {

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


        .card-header p {

            margin: 6px 0 0;

            color: #666;

            font-size: 11px;
        }


        .card-body {

            padding: 25px;
        }


        /* GRID */

        .form-grid {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 18px;
        }


        .form-group {

            display: flex;

            flex-direction: column;
        }


        .form-group.full {

            grid-column:
                1 / -1;
        }


        label {

            margin-bottom: 7px;

            color: #aaa;

            font-size: 11px;

            font-weight: bold;
        }


        label span {

            color: #d4af37;
        }


        input,
        select {

            width: 100%;

            padding: 12px 13px;

            background: #090909;

            color: #eee;

            border: 1px solid #333;

            border-radius: 8px;

            outline: none;

            font-size: 12px;

        }


        input:focus,
        select:focus {

            border-color: #d4af37;

            box-shadow:
                0 0 0 2px
                rgba(
                    212,
                    175,
                    55,
                    .08
                );
        }


        input::placeholder {

            color: #555;
        }


        .input-prefix {

            position: relative;
        }


        .input-prefix span {

            position: absolute;

            left: 13px;

            top: 50%;

            transform:
                translateY(-50%);

            color: #777;

            font-size: 12px;

            pointer-events: none;
        }


        .input-prefix input {

            padding-left: 38px;
        }


        .help {

            margin-top: 6px;

            color: #555;

            font-size: 9px;

            line-height: 1.5;
        }


        /* PRIZE */

        .prize-title {

            grid-column:
                1 / -1;

            padding-top: 8px;

            padding-bottom: 4px;

            border-bottom:
                1px solid #292929;

            color: #d4af37;

            font-size: 13px;

            font-weight: bold;
        }


        .prize-title i {

            margin-right: 6px;
        }


        /* BUTTON */

        .form-actions {

            display: flex;

            justify-content:
                flex-end;

            gap: 10px;

            padding-top: 22px;

            margin-top: 22px;

            border-top:
                1px solid #292929;
        }


        /* NOTE */

        .note {

            padding: 13px 15px;

            background:
                rgba(
                    212,
                    175,
                    55,
                    .06
                );

            border:
                1px solid
                rgba(
                    212,
                    175,
                    55,
                    .15
                );

            border-radius: 9px;

            color: #999;

            font-size: 10px;

            line-height: 1.6;

            margin-bottom: 20px;
        }


        .note i {

            color: #d4af37;

            margin-right: 5px;
        }


        /* RESPONSIVE */

        @media (max-width: 800px) {

            .admin-content {

                margin-left: 220px;

                padding: 20px;
            }

            .form-grid {

                grid-template-columns:
                    1fr;
            }

            .form-group.full,
            .prize-title {

                grid-column:
                    auto;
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


<?php

include "../template/sidebar.php";

?>


<div class="admin-content">


<div class="container">


    <!-- HEADER -->

    <div class="page-header">

        <div class="page-title">

            <h1>

                <i class="bi bi-plus-circle"></i>

                Tambah Kelas

            </h1>

            <p>

                Tambahkan kelas baru ke dalam lomba

            </p>

        </div>


        <a
            href="index.php?lomba_id=<?= $lomba_id ?>"
            class="btn"
        >

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>


    <!-- EVENT -->

    <div class="event-card">

        <div class="event-label">

            Lomba yang dipilih

        </div>


        <div class="event-name">

            <?= htmlspecialchars(
                $lomba['nama_lomba']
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
                        $lomba['tanggal']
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
                        $lomba['jam_mulai']
                    )
                ) ?>

                WIB

            </span>


            <span>

                <i
                    class="bi bi-geo-alt"
                ></i>

                <?= htmlspecialchars(
                    $lomba['lokasi']
                ) ?>

            </span>

        </div>

    </div>


    <!-- NOTE -->

    <div class="note">

        <i class="bi bi-info-circle"></i>

        Data kelas yang disimpan akan otomatis
        terhubung dengan lomba
        <strong>
            <?= htmlspecialchars(
                $lomba['nama_lomba']
            ) ?>
        </strong>.

    </div>


    <!-- FORM -->

    <div class="card">


        <div class="card-header">

            <h3>

                <i class="bi bi-grid-3x3-gap"></i>

                Informasi Kelas

            </h3>

            <p>

                Isi informasi kelas, harga tiket,
                kuota, dan hadiah pemenang.

            </p>

        </div>


        <div class="card-body">


            <form
                action="proses_tambah.php"
                method="POST"
            >


                <!-- LOMBA ID -->

                <input
                    type="hidden"
                    name="lomba_id"
                    value="<?= $lomba_id ?>"
                >


                <div class="form-grid">


                    <!-- NAMA KELAS -->

                    <div class="form-group">

                        <label>

                            Nama Kelas
                            <span>*</span>

                        </label>


                        <input
                            type="text"
                            name="nama_kelas"
                            placeholder="Contoh: ATLANTIS"
                            maxlength="100"
                            required
                            autocomplete="off"
                        >


                        <div class="help">

                            Contoh:
                            ATLANTIS,
                            MASTERPIECE,
                            VVIP CLASS.

                        </div>

                    </div>


                    <!-- JENIS BURUNG -->

                    <div class="form-group">

                        <label>

                            Jenis Burung
                            <span>*</span>

                        </label>


                        <input
                            type="text"
                            name="jenis_burung"
                            placeholder="Contoh: Murai Batu"
                            maxlength="100"
                            required
                            autocomplete="off"
                        >


                        <div class="help">

                            Bisa diisi:
                            Murai Batu,
                            Cucak Ijo, dan lainnya.

                        </div>

                    </div>


                    <!-- HARGA -->

                    <div class="form-group">

                        <label>

                            Harga Tiket
                            <span>*</span>

                        </label>


                        <div class="input-prefix">

                            <span>
                                Rp
                            </span>


                            <input
                                type="number"
                                name="harga"
                                min="0"
                                step="1000"
                                placeholder="0"
                                required
                            >

                        </div>


                        <div class="help">

                            Contoh:
                            2200000

                        </div>

                    </div>


                    <!-- KUOTA -->

                    <div class="form-group">

                        <label>

                            Kuota Tiket
                            <span>*</span>

                        </label>


                        <input
                            type="number"
                            name="kuota"
                            min="1"
                            value="50"
                            required
                        >


                        <div class="help">

                            Jumlah maksimal tiket
                            untuk kelas ini.

                        </div>

                    </div>


                    <!-- HADIAH -->

                    <div class="prize-title">

                        <i class="bi bi-trophy-fill"></i>

                        Hadiah Pemenang

                    </div>


                    <!-- JUARA 1 -->

                    <div class="form-group">

                        <label>

                            Hadiah Juara 1

                        </label>


                        <div class="input-prefix">

                            <span>
                                Rp
                            </span>


                            <input
                                type="number"
                                name="juara1"
                                min="0"
                                step="1000"
                                value="0"
                            >

                        </div>

                    </div>


                    <!-- JUARA 2 -->

                    <div class="form-group">

                        <label>

                            Hadiah Juara 2

                        </label>


                        <div class="input-prefix">

                            <span>
                                Rp
                            </span>


                            <input
                                type="number"
                                name="juara2"
                                min="0"
                                step="1000"
                                value="0"
                            >

                        </div>

                    </div>


                    <!-- JUARA 3 -->

                    <div class="form-group">

                        <label>

                            Hadiah Juara 3

                        </label>


                        <div class="input-prefix">

                            <span>
                                Rp
                            </span>


                            <input
                                type="number"
                                name="juara3"
                                min="0"
                                step="1000"
                                value="0"
                            >

                        </div>

                    </div>


                    <!-- JUARA 4 -->

                    <div class="form-group">

                        <label>

                            Hadiah Juara 4

                        </label>


                        <div class="input-prefix">

                            <span>
                                Rp
                            </span>


                            <input
                                type="number"
                                name="juara4"
                                min="0"
                                step="1000"
                                value="0"
                            >

                        </div>

                    </div>


                    <!-- JUARA 5 -->

                    <div class="form-group">

                        <label>

                            Hadiah Juara 5

                        </label>


                        <div class="input-prefix">

                            <span>
                                Rp
                            </span>


                            <input
                                type="number"
                                name="juara5"
                                min="0"
                                step="1000"
                                value="0"
                            >

                        </div>

                    </div>


                </div>


                <!-- ACTION -->

                <div class="form-actions">


                    <a
                        href="index.php?lomba_id=<?= $lomba_id ?>"
                        class="btn"
                    >

                        Batal

                    </a>


                    <button
                        type="submit"
                        class="btn gold"
                    >

                        <i
                            class="bi bi-check-lg"
                        ></i>

                        Simpan Kelas

                    </button>


                </div>


            </form>


        </div>


    </div>


</div>


</div>


</body>

</html>