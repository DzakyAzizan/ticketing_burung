<?php

include "config/koneksi.php";

/*
|--------------------------------------------------------------------------
| Ambil ID kelas dari URL
|--------------------------------------------------------------------------
*/

$kelas_id = isset($_GET['kelas'])
    ? (int) $_GET['kelas']
    : 0;


/*
|--------------------------------------------------------------------------
| Ambil data kelas
|--------------------------------------------------------------------------
*/

$query = mysqli_query(
    $conn,
    "SELECT 
        k.*,
        l.nama_lomba,
        l.tanggal,
        l.lokasi,
        l.jam_mulai
     FROM kelas_lomba k
     INNER JOIN lomba l
        ON l.id = k.lomba_id
     WHERE k.id = '$kelas_id'
     AND k.status = 'aktif'
     LIMIT 1"
);

$kelas = mysqli_fetch_assoc($query);


/*
|--------------------------------------------------------------------------
| Kalau kelas tidak ditemukan
|--------------------------------------------------------------------------
*/

if (!$kelas) {

    die("
        <div style='
            font-family:Arial;
            padding:50px;
            text-align:center;
            background:#080808;
            color:white;
            min-height:100vh;
        '>

            <h2 style='color:#e5b957;'>
                Kelas Tiket Tidak Ditemukan
            </h2>

            <p>
                Silakan kembali ke halaman utama.
            </p>

            <a
                href='index.php'
                style='
                    color:#e5b957;
                    text-decoration:none;
                '
            >
                ← Kembali ke halaman utama
            </a>

        </div>
    ");

}


/*
|--------------------------------------------------------------------------
| Format rupiah
|--------------------------------------------------------------------------
*/

function rupiah($angka)
{
    return "Rp " . number_format(
        $angka,
        0,
        ',',
        '.'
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
        Pendaftaran <?= htmlspecialchars($kelas['nama_kelas']); ?>
    </title>

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

    <style>

        .register-page {
            min-height: 100vh;
            padding: 50px 0;
            background:
                radial-gradient(
                    circle at top,
                    rgba(172, 121, 28, 0.15),
                    transparent 40%
                ),
                #080808;
        }

        .register-wrapper {
            width: 90%;
            max-width: 950px;
            margin: auto;

            display: grid;
            grid-template-columns: 0.8fr 1.2fr;
            gap: 25px;
        }

        .class-preview,
        .register-box {
            background: #111;

            border: 1px solid #72521c;

            border-radius: 15px;

            padding: 30px;

            box-shadow:
                0 20px 50px rgba(0,0,0,.5);
        }

        .class-preview {
            height: fit-content;
        }

        .class-label {
            color: #999;
            font-size: 12px;
            letter-spacing: 3px;
        }

        .class-preview h1 {
            color: #e7bd5d;
            font-family: Georgia, serif;
            margin: 15px 0;
        }

        .class-price {
            font-size: 28px;
            font-weight: bold;
            color: white;
            margin-bottom: 15px;
        }

        .class-preview p {
            color: #999;
            line-height: 1.7;
        }

        .mini-divider {
            height: 1px;
            background: #333;
            margin: 20px 0;
        }

        .register-box h2 {
            color: #e7bd5d;
            margin-bottom: 8px;
        }

        .register-subtitle {
            color: #888;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            color: #ddd;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .form-control {
            width: 100%;
            padding: 13px 14px;

            border-radius: 7px;

            border: 1px solid #3b3b3b;

            background: #090909;

            color: white;

            outline: none;
        }

        .form-control:focus {
            border-color: #bd8b32;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 90px;
        }

        .required {
            color: #d7a746;
        }

        .submit-button {
            width: 100%;

            padding: 14px;

            border: none;

            border-radius: 7px;

            cursor: pointer;

            font-weight: bold;

            color: #111;

            background:
                linear-gradient(
                    135deg,
                    #936118,
                    #f1cc70,
                    #936118
                );
        }

        .back-button {
            display: inline-block;

            margin-bottom: 20px;

            color: #aaa;

            text-decoration: none;
        }

        .back-button:hover {
            color: #e7bd5d;
        }

        @media (max-width: 750px) {

            .register-wrapper {
                grid-template-columns: 1fr;
            }

        }

    </style>

</head>

<body>


<div class="register-page">

    <div class="register-wrapper">


        <!-- =========================
             INFORMASI KELAS
        ========================== -->

        <div class="class-preview">

            <a
                href="index.php"
                class="back-button"
            >
                ← Kembali
            </a>

            <div class="class-label">
                KELAS YANG DIPILIH
            </div>

            <h1>

                <?= htmlspecialchars(
                    $kelas['nama_kelas']
                ); ?>

            </h1>

            <div class="class-price">

                <?= rupiah(
                    $kelas['harga']
                ); ?>

            </div>

            <p>

                <strong>
                    Jenis Burung
                </strong>

                <br>

                <?= htmlspecialchars(
                    $kelas['jenis_burung']
                ); ?>

            </p>

            <div class="mini-divider"></div>

            <p>

                <strong>
                    Tanggal
                </strong>

                <br>

                <?= date(
                    'd F Y',
                    strtotime($kelas['tanggal'])
                ); ?>

            </p>

            <br>

            <p>

                <strong>
                    Lokasi
                </strong>

                <br>

                <?= htmlspecialchars(
                    $kelas['lokasi']
                ); ?>

            </p>

            <div class="mini-divider"></div>

            <p>

                <strong>
                    Hadiah
                </strong>

                <br>

                Juara 1 :
                <?= rupiah($kelas['juara1']); ?>

                <br>

                Juara 2 :
                <?= rupiah($kelas['juara2']); ?>

                <br>

                Juara 3 :
                <?= rupiah($kelas['juara3']); ?>

                <br>

                Juara 4 :
                <?= rupiah($kelas['juara4']); ?>

                <br>

                Juara 5 :
                <?= rupiah($kelas['juara5']); ?>

            </p>

        </div>


        <!-- =========================
             FORM PENDAFTARAN
        ========================== -->

        <div class="register-box">

            <h2>
                Data Peserta
            </h2>

            <p class="register-subtitle">

                Silakan isi data peserta dan burung.

            </p>


            <form
                action="proses_daftar.php"
                method="POST"
            >


                <!-- ID KELAS -->

                <input
                    type="hidden"
                    name="kelas_id"
                    value="<?= $kelas['id']; ?>"
                >


                <!-- NAMA PEMILIK -->

                <div class="form-group">

                    <label>
                        Nama Pemilik
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama"
                        class="form-control"
                        placeholder="Masukkan nama pemilik"
                        required
                    >

                </div>


                <!-- NOMOR HP -->

                <div class="form-group">

                    <label>
                        Nomor WhatsApp
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="no_hp"
                        class="form-control"
                        placeholder="08xxxxxxxxxx"
                        required
                    >

                </div>


                <!-- ALAMAT -->

                <div class="form-group">

                    <label>
                        Alamat
                    </label>

                    <textarea
                        name="alamat"
                        class="form-control"
                        placeholder="Masukkan alamat peserta"
                    ></textarea>

                </div>


                <!-- NAMA BURUNG -->

                <div class="form-group">

                    <label>
                        Nama Burung
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="nama_burung"
                        class="form-control"
                        placeholder="Contoh: Bintang Jaya"
                        required
                    >

                </div>


                <!-- JENIS BURUNG -->

                <div class="form-group">

                    <label>
                        Jenis Burung
                        <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="jenis_burung"
                        class="form-control"
                        value="<?= htmlspecialchars(
                            $kelas['jenis_burung']
                        ); ?>"
                        required
                    >

                </div>


                <button
                    type="submit"
                    class="submit-button"
                >
                    BUAT TIKET SEKARANG
                </button>


            </form>

        </div>

    </div>

</div>


</body>

</html>