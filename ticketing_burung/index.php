<?php

include "config/koneksi.php";

$queryLomba = mysqli_query(
    $conn,
    "SELECT *
     FROM lomba
     WHERE status = 'aktif'
     ORDER BY id DESC
     LIMIT 1"
);

$lomba = mysqli_fetch_assoc($queryLomba);

if (!$lomba) {
    die("Data lomba belum tersedia.");
}

$lomba_id = $lomba['id'];

$queryKelas = mysqli_query(
    $conn,
    "SELECT *
     FROM kelas_lomba
     WHERE lomba_id = '$lomba_id'
     AND status = 'aktif'
     ORDER BY harga DESC"
);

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
        <?= htmlspecialchars($lomba['nama_lomba']); ?>
    </title>

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar">

    <div class="navbar-container">

        <div class="logo">

            MASTERPIECE ARENA

            <span>
                BIRD CONTEST
            </span>

        </div>

        <ul class="nav-menu">

            <li>
                <a href="index.php">
                    Home
                </a>
            </li>

            <li>
                <a href="#kelas">
                    Kelas Tiket
                </a>
            </li>

            <li>
                <a href="#informasi">
                    Informasi
                </a>
            </li>

            <li>
                <a href="admin/login.php">
                    Admin
                </a>
            </li>

        </ul>

    </div>

</nav>


<!-- HERO -->

<section class="hero">

    <div class="hero-content">

        <div class="hero-small">
            MASTERPIECE ARENA PRESENT
        </div>

        <h1>
            ATLANTIS
        </h1>

        <h2>
            CHAMPIONSHIP
        </h2>

        <div class="hero-info">

            <strong>

                <?= date(
                    'd F Y',
                    strtotime($lomba['tanggal'])
                ); ?>

            </strong>

            <br>

            <?= htmlspecialchars(
                $lomba['lokasi']
            ); ?>

            <br>

            Mulai

            <?= date(
                'H:i',
                strtotime($lomba['jam_mulai'])
            ); ?>

            WIB

        </div>

        <a
            href="#kelas"
            class="hero-button"
        >
            LIHAT KELAS TIKET
        </a>

    </div>

</section>


<!-- KELAS TIKET -->

<section
    class="section"
    id="kelas"
>

    <div class="container">

        <div class="section-title">

            <small>
                PILIH KELAS LOMBA
            </small>

            <h2>
                TIKET LOMBA
            </h2>

            <p>
                Pilih kelas sesuai jenis burung yang akan dilombakan.
            </p>

        </div>


        <div class="ticket-grid">

            <?php

            while (
                $kelas = mysqli_fetch_assoc(
                    $queryKelas
                )
            ):

            ?>

            <div class="ticket-card">

                <div class="ticket-class">

                    <?= htmlspecialchars(
                        $kelas['nama_kelas']
                    ); ?>

                </div>

                <div class="ticket-price">

                    <?= rupiah(
                        $kelas['harga']
                    ); ?>

                </div>

                <div class="ticket-bird">

                    <?= htmlspecialchars(
                        $kelas['jenis_burung']
                    ); ?>

                </div>

                <div class="divider"></div>

                <div class="prize-title">

                    HADIAH PEMENANG

                </div>

                <ul class="prize-list">

                    <li>
                        Juara 1 :
                        <span>
                            <?= rupiah(
                                $kelas['juara1']
                            ); ?>
                        </span>
                    </li>

                    <li>
                        Juara 2 :
                        <span>
                            <?= rupiah(
                                $kelas['juara2']
                            ); ?>
                        </span>
                    </li>

                    <li>
                        Juara 3 :
                        <span>
                            <?= rupiah(
                                $kelas['juara3']
                            ); ?>
                        </span>
                    </li>

                    <li>
                        Juara 4 :
                        <span>
                            <?= rupiah(
                                $kelas['juara4']
                            ); ?>
                        </span>
                    </li>

                    <li>
                        Juara 5 :
                        <span>
                            <?= rupiah(
                                $kelas['juara5']
                            ); ?>
                        </span>
                    </li>

                </ul>

                <a
                    href="daftar.php?kelas=<?= $kelas['id']; ?>"
                    class="ticket-button"
                >
                    DAFTAR SEKARANG
                </a>

            </div>

            <?php endwhile; ?>

        </div>

    </div>

</section>


<!-- INFORMASI EVENT -->

<section
    class="section event-info"
    id="informasi"
>

    <div class="container">

        <div class="section-title">

            <small>
                MASTERPIECE ARENA
            </small>

            <h2>
                INFORMASI EVENT
            </h2>

        </div>


        <div class="info-grid">

            <div class="info-box">

                <h3>
                    TANGGAL
                </h3>

                <p>

                    <?= date(
                        'd F Y',
                        strtotime($lomba['tanggal'])
                    ); ?>

                </p>

            </div>


            <div class="info-box">

                <h3>
                    LOKASI
                </h3>

                <p>

                    <?= htmlspecialchars(
                        $lomba['lokasi']
                    ); ?>

                </p>

            </div>


            <div class="info-box">

                <h3>
                    JAM MULAI
                </h3>

                <p>

                    <?= date(
                        'H:i',
                        strtotime($lomba['jam_mulai'])
                    ); ?>

                    WIB

                </p>

            </div>

        </div>

    </div>

</section>


<!-- FOOTER -->

<footer class="footer">

    <div class="container">

        MASTERPIECE ARENA

        <br>

        Sistem Ticketing Lomba Burung

        <br><br>

        © 2026 All Rights Reserved.

    </div>

</footer>

</body>

</html>