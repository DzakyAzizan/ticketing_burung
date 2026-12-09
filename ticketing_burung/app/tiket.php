<?php

include "config/koneksi.php";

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

$kode = trim($_GET['kode'] ?? '');

if ($kode === '') {
    header("Location: index.php");
    exit;
}

$stmt = mysqli_prepare($conn, "
    SELECT
        t.*,

        p.kode_peserta,
        p.nama AS nama_peserta,
        p.no_hp,
        p.alamat,

        b.nama_burung,
        b.jenis_burung AS jenis_burung_data,

        k.nama_kelas,
        k.jenis_burung AS jenis_kelas,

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

    WHERE t.kode_tiket = ?

    LIMIT 1
");

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $kode
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$tiket = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$tiket) {
    echo "
    <script>
        alert('Tiket tidak ditemukan.');
        window.location='index.php';
    </script>
    ";
    exit;
}

$statusTiket = $tiket['status'];

$statusPembayaran =
    $tiket['status_pembayaran'] ?? 'menunggu';

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>
Tiket <?= htmlspecialchars($tiket['kode_tiket']) ?>
</title>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link
    rel="stylesheet"
    href="assets/css/style.css">

<style>

body {
    background:
        radial-gradient(
            circle at top,
            #242424 0%,
            #0b0b0b 45%,
            #050505 100%
        );
    min-height: 100vh;
    color: #fff;
}

.ticket-wrapper {
    max-width: 850px;
    margin: 50px auto;
    padding: 20px;
}

.ticket-card {
    background: #111;
    border: 1px solid rgba(212,175,55,.45);
    border-radius: 24px;
    overflow: hidden;
    box-shadow:
        0 25px 70px rgba(0,0,0,.55),
        0 0 35px rgba(212,175,55,.08);
}

.ticket-header {
    padding: 35px;
    background:
        linear-gradient(
            135deg,
            #171717,
            #0a0a0a
        );
    border-bottom: 1px solid rgba(212,175,55,.3);
}

.gold {
    color: #d4af37;
}

.ticket-code {
    font-size: 30px;
    font-weight: 800;
    letter-spacing: 2px;
    color: #d4af37;
}

.ticket-body {
    padding: 35px;
}

.info-box {
    background: #181818;
    border: 1px solid #2b2b2b;
    border-radius: 15px;
    padding: 20px;
    height: 100%;
}

.info-label {
    color: #888;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.info-value {
    margin-top: 6px;
    font-size: 17px;
    font-weight: 600;
}

.gantangan {
    font-size: 42px;
    font-weight: 900;
    color: #d4af37;
}

.status {
    display: inline-block;
    padding: 8px 18px;
    border-radius: 50px;
    font-weight: 700;
    font-size: 13px;
}

.status-menunggu {
    background: rgba(255,193,7,.12);
    color: #ffc107;
}

.status-lunas {
    background: rgba(25,135,84,.15);
    color: #20c997;
}

.status-checkin {
    background: rgba(13,202,240,.15);
    color: #0dcaf0;
}

.status-batal {
    background: rgba(220,53,69,.15);
    color: #ff6b7a;
}

.ticket-footer {
    padding: 25px 35px;
    background: #0a0a0a;
    border-top: 1px dashed #444;
}

.btn-gold {
    background: #d4af37;
    color: #080808;
    border: none;
    font-weight: 800;
    border-radius: 12px;
    padding: 12px 22px;
}

.btn-gold:hover {
    background: #f0cf62;
    color: #000;
}

@media print {

    body {
        background: #fff !important;
        color: #000 !important;
    }

    .ticket-wrapper {
        margin: 0;
        max-width: 100%;
    }

    .no-print {
        display: none !important;
    }

    .ticket-card {
        box-shadow: none;
        border: 1px solid #000;
    }
}

</style>

</head>

<body>

<div class="ticket-wrapper">

    <div class="ticket-card">

        <div class="ticket-header">

            <div class="d-flex justify-content-between align-items-start gap-3">

                <div>

                    <div class="text-secondary mb-2">
                        TIKET LOMBA BURUNG
                    </div>

                    <div class="ticket-code">
                        <?= htmlspecialchars($tiket['kode_tiket']) ?>
                    </div>

                </div>

                <div class="text-end">

                    <div class="info-label">
                        Status Tiket
                    </div>

                    <div class="mt-2">

                        <?php

                        $classStatus = 'status-menunggu';

                        if ($statusTiket === 'lunas') {
                            $classStatus = 'status-lunas';
                        }

                        if ($statusTiket === 'checkin') {
                            $classStatus = 'status-checkin';
                        }

                        if ($statusTiket === 'batal') {
                            $classStatus = 'status-batal';
                        }

                        ?>

                        <span class="status <?= $classStatus ?>">
                            <?= strtoupper(
                                htmlspecialchars($statusTiket)
                            ) ?>
                        </span>

                    </div>

                </div>

            </div>

        </div>


        <div class="ticket-body">

            <div class="mb-4">

                <div class="info-label">
                    Nama Lomba
                </div>

                <h2 class="gold mb-1">
                    <?= htmlspecialchars(
                        $tiket['nama_lomba']
                    ) ?>
                </h2>

                <div class="text-secondary">

                    <i class="bi bi-calendar-event"></i>

                    <?= date(
                        'd F Y',
                        strtotime($tiket['tanggal'])
                    ) ?>

                    &nbsp; • &nbsp;

                    <i class="bi bi-geo-alt"></i>

                    <?= htmlspecialchars(
                        $tiket['lokasi']
                    ) ?>

                </div>

            </div>


            <div class="row g-3 mb-3">

                <div class="col-md-6">

                    <div class="info-box">

                        <div class="info-label">
                            Peserta
                        </div>

                        <div class="info-value">
                            <?= htmlspecialchars(
                                $tiket['nama_peserta']
                            ) ?>
                        </div>

                        <div class="text-secondary mt-1">
                            <?= htmlspecialchars(
                                $tiket['no_hp']
                            ) ?>
                        </div>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="info-box">

                        <div class="info-label">
                            Kode Peserta
                        </div>

                        <div class="info-value gold">
                            <?= htmlspecialchars(
                                $tiket['kode_peserta']
                            ) ?>
                        </div>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="info-box">

                        <div class="info-label">
                            Nama Burung
                        </div>

                        <div class="info-value">
                            <?= htmlspecialchars(
                                $tiket['nama_burung']
                            ) ?>
                        </div>

                        <div class="text-secondary mt-1">
                            <?= htmlspecialchars(
                                $tiket['jenis_burung_data']
                            ) ?>
                        </div>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="info-box">

                        <div class="info-label">
                            Kelas
                        </div>

                        <div class="info-value">
                            <?= htmlspecialchars(
                                $tiket['nama_kelas']
                            ) ?>
                        </div>

                        <div class="text-secondary mt-1">
                            <?= htmlspecialchars(
                                $tiket['jenis_kelas']
                            ) ?>
                        </div>

                    </div>

                </div>

            </div>


            <div class="info-box text-center mb-3">

                <div class="info-label">
                    Nomor Gantangan
                </div>

                <?php if (!empty($tiket['nomor_gantangan'])): ?>

                    <div class="gantangan">

                        <?= htmlspecialchars(
                            $tiket['nomor_gantangan']
                        ) ?>

                    </div>

                <?php else: ?>

                    <div class="text-warning mt-3 mb-3">

                        <i class="bi bi-hourglass-split"></i>

                        Gantangan belum ditentukan

                    </div>

                <?php endif; ?>

            </div>


            <div class="row g-3">

                <div class="col-md-6">

                    <div class="info-box">

                        <div class="info-label">
                            Harga Tiket
                        </div>

                        <div class="info-value gold fs-4">

                            <?= rupiah(
                                $tiket['harga']
                            ) ?>

                        </div>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="info-box">

                        <div class="info-label">
                            Pembayaran
                        </div>

                        <div class="info-value">

                            <?= strtoupper(
                                htmlspecialchars(
                                    $statusPembayaran
                                )
                            ) ?>

                        </div>

                        <div class="text-secondary mt-1">

                            <?= htmlspecialchars(
                                $tiket['metode'] ?? '-'
                            ) ?>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        <div class="ticket-footer">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div class="text-secondary">

                    <i class="bi bi-shield-check gold"></i>

                    Simpan tiket ini untuk proses check-in.

                </div>

                <div class="d-flex gap-2 no-print">

                    <?php if ($statusTiket === 'menunggu'): ?>

                        <a
                            href="bayar.php?kode=<?= urlencode($tiket['kode_tiket']) ?>"
                            class="btn btn-gold"
                        >

                            <i class="bi bi-credit-card"></i>

                            Bayar Tiket

                        </a>

                    <?php endif; ?>

                    <button
                        onclick="window.print()"
                        class="btn btn-outline-light"
                    >

                        <i class="bi bi-printer"></i>

                        Cetak

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>