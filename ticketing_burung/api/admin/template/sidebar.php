<?php

$adminBase = "/ticketing_burung/admin/";

$currentPage = basename($_SERVER['PHP_SELF']);

$currentFolder = basename(
    dirname($_SERVER['PHP_SELF'])
);

$isDashboard =
    $currentFolder === "admin"
    && $currentPage === "index.php";

?>

<style>

.admin-sidebar {
    position: fixed;
    left: 0;
    top: 0;
    bottom: 0;

    width: 255px;

    background: linear-gradient(
        180deg,
        #111111 0%,
        #080808 100%
    );

    border-right: 1px solid #292929;

    z-index: 9999;

    overflow-y: auto;

    padding-bottom: 20px;
}


/* BRAND */

.sidebar-brand {

    padding: 23px 20px;

    border-bottom: 1px solid #292929;

    display: flex;

    align-items: center;

    gap: 12px;
}

.brand-icon {

    width: 45px;
    height: 45px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #d4af37;

    color: #111;

    border-radius: 12px;

    font-size: 21px;

    flex-shrink: 0;
}

.brand-text h3 {

    margin: 0;

    color: #d4af37;

    font-size: 15px;

    letter-spacing: .4px;
}

.brand-text span {

    display: block;

    margin-top: 4px;

    color: #777;

    font-size: 10px;

    letter-spacing: 1px;
}


/* SECTION */

.sidebar-section {

    padding: 20px 18px 8px;

    color: #555;

    font-size: 10px;

    font-weight: bold;

    text-transform: uppercase;

    letter-spacing: 1px;
}


/* MENU */

.sidebar-menu {

    padding: 0 10px;
}

.sidebar-menu a {

    display: flex;

    align-items: center;

    gap: 12px;

    padding: 11px 13px;

    margin-bottom: 4px;

    border-radius: 9px;

    color: #aaa;

    text-decoration: none;

    font-size: 13px;

    transition: .2s;
}

.sidebar-menu a i {

    width: 20px;

    text-align: center;

    font-size: 16px;
}

.sidebar-menu a:hover {

    background: rgba(
        212,
        175,
        55,
        .08
    );

    color: #d4af37;
}

.sidebar-menu a.active {

    background: linear-gradient(
        90deg,
        rgba(212,175,55,.18),
        rgba(212,175,55,.03)
    );

    color: #d4af37;

    border-left: 3px solid #d4af37;

    padding-left: 10px;
}


/* USER */

.sidebar-user {

    margin: 15px;

    padding: 14px;

    background: #111;

    border: 1px solid #292929;

    border-radius: 12px;
}

.sidebar-user-top {

    display: flex;

    align-items: center;

    gap: 10px;
}

.user-avatar {

    width: 36px;
    height: 36px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 50%;

    background: #d4af37;

    color: #111;

    font-weight: bold;

    flex-shrink: 0;
}

.sidebar-user strong {

    display: block;

    color: #eee;

    font-size: 12px;
}

.sidebar-user span {

    display: block;

    margin-top: 3px;

    color: #777;

    font-size: 10px;
}


/* LOGOUT */

.sidebar-logout {

    display: flex;

    align-items: center;

    gap: 8px;

    margin-top: 12px;

    padding-top: 12px;

    border-top: 1px solid #292929;

    color: #e57373;

    text-decoration: none;

    font-size: 12px;
}

.sidebar-logout:hover {

    color: #ff9a9a;
}


/* SCROLLBAR */

.admin-sidebar::-webkit-scrollbar {

    width: 5px;
}

.admin-sidebar::-webkit-scrollbar-track {

    background: #080808;
}

.admin-sidebar::-webkit-scrollbar-thumb {

    background: #333;

    border-radius: 10px;
}


/* MOBILE */

@media (max-width: 900px) {

    .admin-sidebar {

        width: 220px;
    }

}

</style>


<aside class="admin-sidebar">


    <!-- BRAND -->

    <div class="sidebar-brand">

        <div class="brand-icon">

            <i class="bi bi-trophy-fill"></i>

        </div>

        <div class="brand-text">

            <h3>
                TICKETING BURUNG
            </h3>

            <span>
                PANEL ADMIN
            </span>

        </div>

    </div>


    <!-- MENU UTAMA -->

    <div class="sidebar-section">
        Menu Utama
    </div>


    <div class="sidebar-menu">

        <a
            href="<?= $adminBase ?>index.php"
            class="<?= $isDashboard ? 'active' : '' ?>"
        >

            <i class="bi bi-speedometer2"></i>

            Dashboard

        </a>

    </div>


    <!-- DATA MASTER -->

    <div class="sidebar-section">
        Data Master
    </div>


    <div class="sidebar-menu">


        <a
            href="<?= $adminBase ?>lomba/index.php"
            class="<?= $currentFolder === 'lomba'
                ? 'active'
                : ''
            ?>"
        >

            <i class="bi bi-calendar-event"></i>

            Data Lomba

        </a>


        <a
            href="<?= $adminBase ?>kelas/index.php"
            class="<?= $currentFolder === 'kelas'
                ? 'active'
                : ''
            ?>"
        >

            <i class="bi bi-grid-3x3-gap"></i>

            Data Kelas

        </a>


        <a
            href="<?= $adminBase ?>peserta/index.php"
            class="<?= $currentFolder === 'peserta'
                ? 'active'
                : ''
            ?>"
        >

            <i class="bi bi-people"></i>

            Data Peserta

        </a>


        <a
            href="<?= $adminBase ?>tiket/index.php"
            class="<?= $currentFolder === 'tiket'
                ? 'active'
                : ''
            ?>"
        >

            <i class="bi bi-ticket-perforated"></i>

            Data Tiket

        </a>


        <a
            href="<?= $adminBase ?>gantangan/index.php"
            class="<?= $currentFolder === 'gantangan'
                ? 'active'
                : ''
            ?>"
        >

            <i class="bi bi-grid"></i>

            Gantangan

        </a>


    </div>


    <!-- TRANSAKSI -->

    <div class="sidebar-section">
        Transaksi
    </div>


    <div class="sidebar-menu">


        <a
            href="<?= $adminBase ?>pembayaran/index.php"
            class="<?= $currentFolder === 'pembayaran'
                ? 'active'
                : ''
            ?>"
        >

            <i class="bi bi-credit-card"></i>

            Pembayaran

        </a>


        <a
            href="<?= $adminBase ?>checkin/index.php"
            class="<?= $currentFolder === 'checkin'
                ? 'active'
                : ''
            ?>"
        >

            <i class="bi bi-qr-code-scan"></i>

            Check-in

        </a>


    </div>


    <!-- LAPORAN -->

    <div class="sidebar-section">
        Laporan
    </div>


    <div class="sidebar-menu">

        <a
            href="<?= $adminBase ?>laporan/index.php"
            class="<?= $currentFolder === 'laporan'
                ? 'active'
                : ''
            ?>"
        >

            <i class="bi bi-bar-chart-line"></i>

            Laporan

        </a>

    </div>


    <!-- USER -->

    <div class="sidebar-section">
        Akun
    </div>


    <div class="sidebar-user">

        <div class="sidebar-user-top">

            <div class="user-avatar">

                <?= strtoupper(
                    substr(
                        $_SESSION['admin_nama'] ?? 'A',
                        0,
                        1
                    )
                ) ?>

            </div>


            <div>

                <strong>

                    <?= htmlspecialchars(
                        $_SESSION['admin_nama']
                        ?? 'Administrator'
                    ) ?>

                </strong>

                <span>
                    Administrator
                </span>

            </div>

        </div>


        <a
            href="<?= $adminBase ?>logout.php"
            class="sidebar-logout"
            onclick="
                return confirm(
                    'Yakin ingin keluar dari sistem?'
                );
            "
        >

            <i class="bi bi-box-arrow-right"></i>

            Keluar

        </a>

    </div>


</aside>