<?php

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../../config/koneksi.php";


/* =========================================================
   AMBIL ID KELAS
========================================================= */

$id = isset($_GET['id'])
    ? (int) $_GET['id']
    : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}


/* =========================================================
   AMBIL DATA KELAS
========================================================= */

$stmt = mysqli_prepare(
    $conn,
    "
    SELECT
        k.*,
        l.nama_lomba,
        l.tanggal,
        l.lokasi,
        l.jam_mulai,
        l.status AS status_lomba
    FROM kelas_lomba k
    INNER JOIN lomba l
        ON l.id = k.lomba_id
    WHERE k.id = ?
    LIMIT 1
    "
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);

$kelas =
    mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


if (!$kelas) {
    header("Location: index.php");
    exit;
}


$lomba_id =
    (int) $kelas['lomba_id'];


/* =========================================================
   HITUNG TIKET
========================================================= */

$stmt = mysqli_prepare(
    $conn,
    "
    SELECT COUNT(*) AS total
    FROM tiket
    WHERE kelas_id = ?
    "
);

mysqli_stmt_bind_param(
    $stmt,
    "i",
    $id
);

mysqli_stmt_execute($stmt);

$result =
    mysqli_stmt_get_result($stmt);

$dataTiket =
    mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

$jumlahTiket =
    (int) ($dataTiket['total'] ?? 0);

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
        Edit Kelas - Admin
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
            font-family: Arial, Helvetica, sans-serif;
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

        .page-header {
            display: flex;
            justify-content: space-between;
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
            text-transform: uppercase;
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

        .ticket-warning {
            margin-top: 15px;
            padding: 12px 14px;
            background: rgba(234,179,8,.08);
            border: 1px solid rgba(234,179,8,.18);
            border-radius: 8px;
            color: #d8b84c;
            font-size: 10px;
        }

        .card {
            background: #111;
            border: 1px solid #292929;
            border-radius: 16px;
            overflow: hidden;
        }

        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid #292929;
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

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full {
            grid-column: 1 / -1;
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
                rgba(212,175,55,.08);
        }

        .input-prefix {
            position: relative;
        }

        .input-prefix span {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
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
        }

        .prize-title {
            grid-column: 1 / -1;
            padding-top: 8px;
            padding-bottom: 5px;
            border-bottom: 1px solid #292929;
            color: #d4af37;
            font-size: 13px;
            font-weight: bold;
        }

        .prize-title i {
            margin-right: 6px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 22px;
            margin-top: 22px;
            border-top: 1px solid #292929;
        }

        @media (max-width: 800px) {

            .admin-content {
                margin-left: 220px;
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full,
            .prize-title {
                grid-column: auto;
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

<?php include "../template/sidebar.php"; ?>


<div class="admin-content">

<div class="container">


    <!-- HEADER -->

    <div class="page-header">

        <div class="page-title">

            <h1>

                <i class="bi bi-pencil-square"></i>

                Edit Kelas

            </h1>

            <p>
                Ubah informasi kelas lomba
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
            Lomba
        </div>

        <div class="event-name">

            <?= htmlspecialchars(
                $kelas['nama_lomba']
            ) ?>

        </div>

        <div class="event-meta">

            <span>

                <i class="bi bi-calendar-event"></i>

                <?= date(
                    'd F Y',
                    strtotime(
                        $kelas['tanggal']
                    )
                ) ?>

            </span>

            <span>

                <i class="bi bi-clock"></i>

                <?= date(
                    'H:i',
                    strtotime(
                        $kelas['jam_mulai']
                    )
                ) ?>

                WIB

            </span>

            <span>

                <i class="bi bi-geo-alt"></i>

                <?= htmlspecialchars(
                    $kelas['lokasi']
                ) ?>

            </span>

        </div>


        <?php if ($jumlahTiket > 0): ?>

            <div class="ticket-warning">

                <i class="bi bi-info-circle"></i>

                Kelas ini sudah memiliki
                <strong>
                    <?= $jumlahTiket ?>
                </strong>
                tiket. Data tiket tetap aman
                selama kelas hanya diedit dan
                tidak dihapus.

            </div>

        <?php endif; ?>


    </div>


    <!-- FORM -->

    <div class="card">

        <div class="card-header">

            <h3>

                <i class="bi bi-grid-3x3-gap"></i>

                Informasi Kelas

            </h3>

            <p>
                Perubahan akan disimpan ke database.
            </p>

        </div>


        <div class="card-body">


            <form
                action="proses_edit.php"
                method="POST"
            >

                <input
                    type="hidden"
                    name="id"
                    value="<?= $id ?>"
                >

                <input
                    type="hidden"
                    name="lomba_id"
                    value="<?= $lomba_id ?>"
                >


                <div class="form-grid">


                    <!-- NAMA -->

                    <div class="form-group">

                        <label>

                            Nama Kelas
                            <span>*</span>

                        </label>

                        <input
                            type="text"
                            name="nama_kelas"
                            value="<?= htmlspecialchars(
                                $kelas['nama_kelas']
                            ) ?>"
                            maxlength="100"
                            required
                            autocomplete="off"
                        >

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
                            value="<?= htmlspecialchars(
                                $kelas['jenis_burung']
                            ) ?>"
                            maxlength="100"
                            required
                            autocomplete="off"
                        >

                    </div>


                    <!-- HARGA -->

                    <div class="form-group">

                        <label>

                            Harga Tiket
                            <span>*</span>

                        </label>

                        <div class="input-prefix">

                            <span>Rp</span>

                            <input
                                type="number"
                                name="harga"
                                value="<?= (float) $kelas['harga'] ?>"
                                min="0"
                                step="1000"
                                required
                            >

                        </div>

                    </div>


                    <!-- KUOTA -->

                    <div class="form-group">

                        <label>

                            Kuota
                            <span>*</span>

                        </label>

                        <input
                            type="number"
                            name="kuota"
                            value="<?= (int) $kelas['kuota'] ?>"
                            min="<?= max(1, $jumlahTiket) ?>"
                            required
                        >

                        <div class="help">

                            Kuota tidak boleh lebih kecil
                            dari jumlah tiket yang sudah ada.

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

                            <span>Rp</span>

                            <input
                                type="number"
                                name="juara1"
                                value="<?= (float) $kelas['juara1'] ?>"
                                min="0"
                                step="1000"
                            >

                        </div>

                    </div>


                    <!-- JUARA 2 -->

                    <div class="form-group">

                        <label>
                            Hadiah Juara 2
                        </label>

                        <div class="input-prefix">

                            <span>Rp</span>

                            <input
                                type="number"
                                name="juara2"
                                value="<?= (float) $kelas['juara2'] ?>"
                                min="0"
                                step="1000"
                            >

                        </div>

                    </div>


                    <!-- JUARA 3 -->

                    <div class="form-group">

                        <label>
                            Hadiah Juara 3
                        </label>

                        <div class="input-prefix">

                            <span>Rp</span>

                            <input
                                type="number"
                                name="juara3"
                                value="<?= (float) $kelas['juara3'] ?>"
                                min="0"
                                step="1000"
                            >

                        </div>

                    </div>


                    <!-- JUARA 4 -->

                    <div class="form-group">

                        <label>
                            Hadiah Juara 4
                        </label>

                        <div class="input-prefix">

                            <span>Rp</span>

                            <input
                                type="number"
                                name="juara4"
                                value="<?= (float) $kelas['juara4'] ?>"
                                min="0"
                                step="1000"
                            >

                        </div>

                    </div>


                    <!-- JUARA 5 -->

                    <div class="form-group">

                        <label>
                            Hadiah Juara 5
                        </label>

                        <div class="input-prefix">

                            <span>Rp</span>

                            <input
                                type="number"
                                name="juara5"
                                value="<?= (float) $kelas['juara5'] ?>"
                                min="0"
                                step="1000"
                            >

                        </div>

                    </div>


                </div>


                <!-- BUTTON -->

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

                        <i class="bi bi-check-lg"></i>

                        Simpan Perubahan

                    </button>

                </div>


            </form>


        </div>

    </div>


</div>

</div>

</body>

</html>