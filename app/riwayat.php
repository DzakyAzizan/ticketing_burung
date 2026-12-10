<?php
session_start();
include "config/koneksi.php";

if (!function_exists('rupiah')) {
    function rupiah($angka) {
        return "Rp " . number_format((float)$angka, 0, ',', '.');
    }
}

$keyword = '';

if (isset($_GET['hp']) && trim($_GET['hp']) !== '') {
    $keyword = trim($_GET['hp']);
    $_SESSION['riwayat_keyword'] = $keyword;
} elseif (isset($_GET['kode']) && trim($_GET['kode']) !== '') {
    $kodeCari = trim($_GET['kode']);
    $stmtHp = mysqli_prepare($conn, "
        SELECT p.no_hp
        FROM tiket t
        INNER JOIN peserta p ON p.id = t.peserta_id
        WHERE t.kode_tiket = ?
        LIMIT 1
    ");
    mysqli_stmt_bind_param($stmtHp, "s", $kodeCari);
    mysqli_stmt_execute($stmtHp);
    $resHp = mysqli_stmt_get_result($stmtHp);
    if ($rowHp = mysqli_fetch_assoc($resHp)) {
        $keyword = $rowHp['no_hp'];
    } else {
        $keyword = $kodeCari;
    }
    mysqli_stmt_close($stmtHp);
    $_SESSION['riwayat_keyword'] = $keyword;
} elseif (isset($_GET['cari']) && trim($_GET['cari']) !== '') {
    $keyword = trim($_GET['cari']);
    $_SESSION['riwayat_keyword'] = $keyword;
} elseif (!empty($_SESSION['riwayat_keyword'])) {
    $keyword = $_SESSION['riwayat_keyword'];
}

$daftarTiket = [];

if ($keyword !== '') {
    $stmt = mysqli_prepare($conn, "
        SELECT
            t.id,
            t.kode_tiket,
            t.harga,
            t.status AS status_tiket,
            p.nama AS nama_peserta,
            p.no_hp,
            b.nama_burung,
            b.jenis_burung,
            k.nama_kelas,
            l.nama_lomba,
            l.tanggal,
            l.lokasi,
            l.jam_mulai,
            g.nomor_gantangan,
            pb.status AS status_bayar,
            pb.bukti AS bukti_bayar,
            pb.metode AS metode_bayar
        FROM tiket t
        INNER JOIN peserta p ON p.id = t.peserta_id
        INNER JOIN burung b ON b.id = t.burung_id
        INNER JOIN kelas_lomba k ON k.id = t.kelas_id
        INNER JOIN lomba l ON l.id = t.lomba_id
        LEFT JOIN gantangan g ON g.id = t.gantangan_id
        LEFT JOIN pembayaran pb ON pb.tiket_id = t.id
        WHERE p.no_hp = ? OR t.kode_tiket = ?
        ORDER BY t.id DESC
    ");
    mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $daftarTiket[] = $row;
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan Tiket - Masterpiece Arena</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: #090909;
            color: #fff;
            font-family: Arial, sans-serif;
            padding: 25px 16px 50px;
        }
        .container {
            max-width: 820px;
            margin: auto;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            gap: 12px;
        }
        .brand {
            font-weight: bold;
            letter-spacing: 1px;
            color: #d4af37;
            font-size: 16px;
        }
        .btn-home {
            background: #181818;
            color: #ccc;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 13px;
            border: 1px solid rgba(255,255,255,.08);
        }
        .header-box {
            text-align: center;
            margin-bottom: 24px;
        }
        .header-box h1 {
            margin: 0 0 8px;
            color: #d4af37;
            font-size: 26px;
        }
        .header-box p {
            margin: 0;
            color: #888;
            font-size: 14px;
        }
        .alert-success {
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.35);
            color: #4ade80;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.5;
        }
        .search-box {
            background: #111;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 24px;
            display: flex;
            gap: 10px;
        }
        .search-box input {
            flex: 1;
            background: #191919;
            border: 1px solid rgba(255,255,255,.12);
            color: #fff;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }
        .search-box input:focus {
            border-color: #d4af37;
        }
        .search-box button {
            background: #d4af37;
            color: #000;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 13px;
        }
        .ticket-item {
            background: #111;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 16px;
        }
        .ticket-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(255,255,255,.06);
            margin-bottom: 14px;
        }
        .kode {
            font-weight: bold;
            color: #d4af37;
            font-size: 16px;
            letter-spacing: .5px;
        }
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-unpaid { background: rgba(234,179,8,.14); color: #facc15; }
        .badge-wait   { background: rgba(59,130,246,.16); color: #60a5fa; }
        .badge-paid   { background: rgba(34,197,94,.14); color: #4ade80; }
        .badge-reject { background: rgba(239,68,68,.15); color: #f87171; }
        .details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            font-size: 13px;
        }
        .detail-row span {
            display: block;
            color: #666;
            font-size: 11px;
            margin-bottom: 3px;
            text-transform: uppercase;
        }
        .detail-row strong {
            color: #e5e5e5;
        }
        .ticket-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid rgba(255,255,255,.06);
        }
        .price {
            font-size: 18px;
            font-weight: bold;
            color: #d4af37;
        }
        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn {
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }
        .btn-pay {
            background: #d4af37;
            color: #000;
        }
        .btn-view {
            background: #1d1d1d;
            color: #fff;
            border: 1px solid rgba(255,255,255,.12);
        }
        .empty-box {
            background: #111;
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 14px;
            padding: 40px 20px;
            text-align: center;
            color: #777;
        }
        @media (max-width: 600px) {
            .search-box { flex-direction: column; }
            .details { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="container">

    <div class="topbar">
        <div class="brand">MASTERPIECE ARENA</div>
        <a href="index.php" class="btn-home">← Kembali ke Beranda</a>
    </div>

    <div class="header-box">
        <h1>Riwayat Pemesanan Tiket</h1>
        <p>Pantau status pembayaran, e-tiket, dan nomor gantangan Anda.</p>
    </div>

    <?php if (isset($_GET['baru'])): ?>
        <div class="alert-success">
            Pendaftaran berhasil! Tiket <strong><?= htmlspecialchars($_GET['baru']); ?></strong> telah dibuat. Silakan klik tombol <strong>Bayar Sekarang</strong> di bawah untuk mengunggah bukti transfer.
        </div>
    <?php elseif (isset($_GET['status']) && $_GET['status'] === 'terkirim'): ?>
        <div class="alert-success">
            Bukti pembayaran berhasil dikirim! Mohon tunggu konfirmasi dari Admin. Anda dapat memantau status verifikasinya di halaman ini.
        </div>
    <?php endif; ?>

    <form method="GET" action="riwayat.php" class="search-box">
        <input
            type="text"
            name="cari"
            placeholder="Masukkan Nomor HP atau Kode Tiket (contoh: 08923...)"
            value="<?= htmlspecialchars($keyword); ?>"
            required
        >
        <button type="submit">Cek Riwayat</button>
    </form>

    <?php if ($keyword === ''): ?>
        <div class="empty-box">
            Masukkan <strong>Nomor HP</strong> yang digunakan saat mendaftar atau <strong>Kode Tiket</strong> untuk melihat riwayat pemesanan Anda.
        </div>
    <?php elseif (count($daftarTiket) === 0): ?>
        <div class="empty-box">
            Tidak ditemukan riwayat tiket untuk pencarian <strong><?= htmlspecialchars($keyword); ?></strong>.
        </div>
    <?php else: ?>
        <?php foreach ($daftarTiket as $item): ?>
            <?php
            $statusTiket = $item['status_tiket'];
            $statusBayar = $item['status_bayar'] ?? 'menunggu';
            $adaBukti    = !empty($item['bukti_bayar']);

            if ($statusTiket === 'batal') {
                $badgeClass = 'badge-reject';
                $badgeText  = 'DIBATALKAN';
            } elseif ($statusTiket === 'lunas' || $statusBayar === 'diterima') {
                $badgeClass = 'badge-paid';
                $badgeText  = 'LUNAS / TERVERIFIKASI';
            } elseif ($statusBayar === 'ditolak') {
                $badgeClass = 'badge-reject';
                $badgeText  = 'DITOLAK (UPLOAD ULANG)';
            } elseif ($adaBukti) {
                $badgeClass = 'badge-wait';
                $badgeText  = 'MENUNGGU VERIFIKASI ADMIN';
            } else {
                $badgeClass = 'badge-unpaid';
                $badgeText  = 'BELUM BAYAR';
            }
            ?>
            <div class="ticket-item">
                <div class="ticket-top">
                    <div class="kode"><?= htmlspecialchars($item['kode_tiket']); ?></div>
                    <span class="badge <?= $badgeClass; ?>"><?= $badgeText; ?></span>
                </div>

                <div class="details">
                    <div class="detail-row">
                        <span>Peserta & No. HP</span>
                        <strong><?= htmlspecialchars($item['nama_peserta']); ?> (<?= htmlspecialchars($item['no_hp']); ?>)</strong>
                    </div>
                    <div class="detail-row">
                        <span>Kelas & Jenis Burung</span>
                        <strong><?= htmlspecialchars($item['nama_kelas']); ?> — <?= htmlspecialchars($item['jenis_burung']); ?></strong>
                    </div>
                    <div class="detail-row">
                        <span>Nama Burung</span>
                        <strong><?= htmlspecialchars($item['nama_burung']); ?></strong>
                    </div>
                    <div class="detail-row">
                        <span>Nomor Gantangan</span>
                        <strong style="color:#d4af37;">
                            <?= !empty($item['nomor_gantangan']) ? 'No. ' . htmlspecialchars($item['nomor_gantangan']) : 'Menunggu Pembagian'; ?>
                        </strong>
                    </div>
                </div>

                <div class="ticket-bottom">
                    <div class="price"><?= rupiah($item['harga']); ?></div>
                    <div class="actions">
                        <?php if ($statusTiket !== 'batal' && $statusTiket !== 'lunas' && $statusBayar !== 'diterima'): ?>
                            <a href="bayar.php?kode=<?= urlencode($item['kode_tiket']); ?>" class="btn btn-pay">
                                <?= ($statusBayar === 'ditolak') ? 'Upload Ulang Bukti' : ($adaBukti ? 'Ubah Bukti Bayar' : 'Bayar Sekarang'); ?>
                            </a>
                        <?php endif; ?>
                        <a href="tiket.php?kode=<?= urlencode($item['kode_tiket']); ?>" class="btn btn-view">
                            Lihat E-Tiket
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>
</body>
</html>