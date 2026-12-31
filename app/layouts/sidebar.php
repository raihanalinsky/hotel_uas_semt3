<?php
$current_page = $_GET["page"] ?? "dashboard";
$user_role = $_SESSION["role"] ?? "";

// Menentukan menu aktif
$is_master_active = in_array($current_page, [
    "rooms",
    "category-room",
    "guest"
]);

$is_transaction_active = in_array($current_page, [
    "reservation",
    "payment"
]);

$is_report_active = in_array($current_page, [
    "report-reservation",
    "report-payment"
]);

$is_user_active = in_array($current_page, [
    "users",
    "register"
]);
?>

<style>
    /* JARAK MENU */
    .sidebar-nav .sidebar-item {
        margin-bottom: 2px;
    }

    /* SUBMENU LEVEL 1 */
    .sidebar-nav .submenu-level-1 {
        padding-left: 12px !important;
        margin-left: 12px;
        border-left: 1px solid rgba(255, 255, 255, 0.15);
    }

    /* SUBMENU LEVEL 2 */
    .sidebar-nav .submenu-level-2 {
        padding-left: 12px !important;
        margin-left: 12px;
        border-left: 1px solid rgba(255, 255, 255, 0.15);
    }

    /* LINK SUBMENU */
    .sidebar-nav .submenu-level-1>.sidebar-item>.sidebar-link,
    .sidebar-nav .submenu-level-2>.sidebar-item>.sidebar-link {
        padding-left: 15px;
    }

    /* ICON SUBMENU */
    .sidebar-nav .submenu-level-1 .sidebar-link i,
    .sidebar-nav .submenu-level-2 .sidebar-link i {
        font-size: 16px;
    }

    /* MENU AKTIF */
    .sidebar-nav .sidebar-link.active {
        font-weight: 600;
        color: #fff;
    }
</style>

<aside class="left-sidebar" data-sidebarbg="skin5">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav" class="pt-4">

                <!-- DASHBOARD -->
                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link
                        <?= $current_page === 'dashboard' ? 'active' : '' ?>"
                        href="index.php?page=dashboard">

                        <i class="mdi mdi-view-dashboard"></i>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                <!-- DATA MASTER -->
                <?php if ($user_role == "admin" || $user_role == "receptionist") { ?>
                    <li class="sidebar-item">

                        <a class="sidebar-link has-arrow waves-effect waves-dark
                        <?= $is_master_active ? 'active' : '' ?>"
                            data-bs-toggle="collapse"
                            href="#menuDataMaster"
                            role="button"
                            aria-expanded="<?= $is_master_active ? 'true' : 'false' ?>"
                            aria-controls="menuDataMaster">

                            <i class="mdi mdi-database"></i>
                            <span class="hide-menu">Data Master</span>
                        </a>

                        <ul id="menuDataMaster"
                            class="collapse first-level submenu-level-1
                        <?= $is_master_active ? 'show' : '' ?>">

                            <!-- DATA KAMAR -->
                            <li class="sidebar-item">

                                <a class="sidebar-link has-arrow"
                                    data-bs-toggle="collapse"
                                    href="#menuKamar"
                                    role="button"
                                    aria-expanded="<?= in_array($current_page, ['rooms', 'category-room']) ? 'true' : 'false' ?>"
                                    aria-controls="menuKamar">

                                    <i class="mdi mdi-bed"></i>
                                    <span class="hide-menu">Data Kamar</span>
                                </a>

                                <ul id="menuKamar"
                                    class="collapse second-level submenu-level-2
                                <?= in_array($current_page, ['rooms', 'category-room']) ? 'show' : '' ?>">

                                    <li class="sidebar-item">
                                        <a class="sidebar-link <?= $current_page === 'rooms' ? 'active' : '' ?>"
                                            href="index.php?page=rooms">

                                            <i class="mdi mdi-view-list"></i>
                                            <span class="hide-menu">List Kamar</span>
                                        </a>
                                    </li>

                                    <li class="sidebar-item">
                                        <a class="sidebar-link <?= $current_page === 'category-room' ? 'active' : '' ?>"
                                            href="index.php?page=category-room">

                                            <i class="mdi mdi-tag-multiple"></i>
                                            <span class="hide-menu">List Kategori Kamar</span>
                                        </a>
                                    </li>

                                </ul>
                            </li>

                            <!-- DATA TAMU -->
                            <li class="sidebar-item">

                                <a class="sidebar-link has-arrow"
                                    data-bs-toggle="collapse"
                                    href="#menuGuest"
                                    role="button"
                                    aria-expanded="<?= $current_page === 'guest' ? 'true' : 'false' ?>"
                                    aria-controls="menuGuest">

                                    <i class="mdi mdi-account"></i>
                                    <span class="hide-menu">Data Tamu</span>
                                </a>

                                <ul id="menuGuest"
                                    class="collapse second-level submenu-level-2
                                <?= $current_page === 'guest' ? 'show' : '' ?>">

                                    <li class="sidebar-item">
                                        <a class="sidebar-link <?= $current_page === 'guest' ? 'active' : '' ?>"
                                            href="index.php?page=guest">

                                            <i class="mdi mdi-view-list"></i>
                                            <span class="hide-menu">List Tamu</span>
                                        </a>
                                    </li>

                                </ul>
                            </li>

                        </ul>
                    </li>

                    <!-- TRANSAKSI -->
                    <li class="sidebar-item">

                        <a class="sidebar-link has-arrow waves-effect waves-dark
                        <?= $is_transaction_active ? 'active' : '' ?>"
                            data-bs-toggle="collapse"
                            href="#menuTransaksi"
                            role="button"
                            aria-expanded="<?= $is_transaction_active ? 'true' : 'false' ?>"
                            aria-controls="menuTransaksi">

                            <i class="mdi mdi-swap-horizontal"></i>
                            <span class="hide-menu">Transaksi</span>
                        </a>

                        <ul id="menuTransaksi"
                            class="collapse first-level submenu-level-1
                        <?= $is_transaction_active ? 'show' : '' ?>">

                            <li class="sidebar-item">
                                <a class="sidebar-link <?= $current_page === 'reservation' ? 'active' : '' ?>"
                                    href="index.php?page=reservation">

                                    <i class="mdi mdi-calendar-check"></i>
                                    <span class="hide-menu">Reservasi</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link <?= $current_page === 'payment' ? 'active' : '' ?>"
                                    href="index.php?page=payment">

                                    <i class="mdi mdi-cash-multiple"></i>
                                    <span class="hide-menu">Pembayaran</span>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <!-- LAPORAN -->
                    <li class="sidebar-item">

                        <a class="sidebar-link has-arrow waves-effect waves-dark
                        <?= $is_report_active ? 'active' : '' ?>"
                            data-bs-toggle="collapse"
                            href="#menuLaporan"
                            role="button"
                            aria-expanded="<?= $is_report_active ? 'true' : 'false' ?>"
                            aria-controls="menuLaporan">

                            <i class="mdi mdi-chart-box"></i>
                            <span class="hide-menu">Laporan</span>
                        </a>

                        <ul id="menuLaporan"
                            class="collapse first-level submenu-level-1
                        <?= $is_report_active ? 'show' : '' ?>">

                            <li class="sidebar-item">
                                <a class="sidebar-link <?= $current_page === 'report-reservation' ? 'active' : '' ?>"
                                    href="index.php?page=report-reservation">

                                    <i class="mdi mdi-file-document"></i>
                                    <span class="hide-menu">Laporan Data Reservasi</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link <?= $current_page === 'report-payment' ? 'active' : '' ?>"
                                    href="index.php?page=report-payment">

                                    <i class="mdi mdi-file-chart"></i>
                                    <span class="hide-menu">Laporan Data Pembayaran</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link <?= $current_page === 'report-rooms' ? 'active' : '' ?>"
                                    href="index.php?page=report-rooms">

                                    <i class="mdi mdi-file-document"></i>
                                    <span class="hide-menu">Laporan Data Kamar</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link <?= $current_page === 'report-guest' ? 'active' : '' ?>"
                                    href="index.php?page=report-guest">

                                    <i class="mdi mdi-file-chart"></i>
                                    <span class="hide-menu">Laporan Data Tamu</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php } ?>

                <!-- HOUSEKEEPING -->
                <?php if ($user_role === "admin" || $user_role === "housekeeper") { ?>
                    <li class="sidebar-item">
                        <a class="sidebar-link waves-effect waves-dark sidebar-link
                        <?= $current_page === 'housekeeping' ? 'active' : '' ?>"
                            href="index.php?page=housekeeping">

                            <i class="mdi mdi-broom"></i>
                            <span class="hide-menu">Housekeeping</span>
                        </a>
                    </li>
                <?php } ?>

                <!-- USERS SETTING -->
                <?php if ($user_role === "admin") { ?>

                    <li class="sidebar-item">

                        <a class="sidebar-link has-arrow waves-effect waves-dark
                            <?= $is_user_active ? 'active' : '' ?>"
                            data-bs-toggle="collapse"
                            href="#menuUserSetting"
                            role="button"
                            aria-expanded="<?= $is_user_active ? 'true' : 'false' ?>"
                            aria-controls="menuUserSetting">

                            <i class="mdi mdi-account-outline"></i>
                            <span class="hide-menu">Users Setting</span>
                        </a>

                        <ul id="menuUserSetting"
                            class="collapse first-level submenu-level-1
                            <?= $is_user_active ? 'show' : '' ?>">

                            <li class="sidebar-item">
                                <a class="sidebar-link <?= $current_page === 'users' ? 'active' : '' ?>"
                                    href="index.php?page=users">

                                    <i class="mdi mdi-account-group"></i>
                                    <span class="hide-menu">Daftar Users</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a class="sidebar-link <?= $current_page === 'register' ? 'active' : '' ?>"
                                    href="index.php?page=register">

                                    <i class="mdi mdi-account-plus"></i>
                                    <span class="hide-menu">Register</span>
                                </a>
                            </li>

                        </ul>
                    </li>

                <?php } ?>
                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link"
                        href="index.php?page=logout">

                        <i class="fa fa-right-from-bracket"></i>
                        <span class="hide-menu">Logout</span>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>