<head>
    <style>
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

        /* JARAK MENU */
        .sidebar-nav .sidebar-item {
            margin-bottom: 2px;
        }
    </style>
</head>

<aside class="left-sidebar" data-sidebarbg="skin5">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav" class="pt-4">

                <!-- DASHBOARD -->
                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link"
                        href="index.php?page=dashboard">
                        <i class="mdi mdi-view-dashboard"></i>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                <!-- DATA MASTER -->
                <li class="sidebar-item">
                    <a class="sidebar-link has-arrow waves-effect waves-dark"
                        data-bs-toggle="collapse"
                        href="#menuDataMaster"
                        role="button"
                        aria-expanded="false"
                        aria-controls="menuDataMaster">

                        <i class="mdi mdi-database"></i>
                        <span class="hide-menu">Data Master</span>
                    </a>

                    <ul id="menuDataMaster" class="collapse first-level submenu-level-1">

                        <!-- DATA KAMAR -->
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow"
                                data-bs-toggle="collapse"
                                href="#menuKamar"
                                aria-expanded="false"
                                aria-controls="menuKamar">

                                <i class="mdi mdi-bed"></i>
                                <span class="hide-menu">Data Kamar</span>
                            </a>

                            <ul id="menuKamar" class="collapse second-level submenu-level-2">

                                <li class="sidebar-item">
                                    <a class="sidebar-link" href="index.php?page=rooms">
                                        <i class="mdi mdi-view-list"></i>
                                        <span class="hide-menu">List Kamar</span>
                                    </a>
                                </li>

                                <!-- <li class="sidebar-item">
                                    <a class="sidebar-link" href="index.php?page=add-room">
                                        <i class="mdi mdi-plus-circle"></i>
                                        <span class="hide-menu">Tambah Kamar</span>
                                    </a>
                                </li> -->
                                <li class="sidebar-item">
                                    <a class="sidebar-link"
                                        href="index.php?page=category-room">
                                        <i class="mdi mdi-view-list"></i>
                                        <span class="hide-menu">List Kategori Kamar</span>
                                    </a>
                                </li>

                                <!-- KATEGORI KAMAR -->
                                <!-- <li class="sidebar-item">
                                    <a class="sidebar-link has-arrow"
                                        data-bs-toggle="collapse"
                                        href="#menuKategori"
                                        aria-expanded="false"
                                        aria-controls="menuKategori">

                                        <i class="mdi mdi-tag-multiple"></i>
                                        <span class="hide-menu">Kategori Kamar</span>
                                    </a>

                                    <ul id="menuKategori" class="collapse third-level submenu-level-2">

                                        <li class="sidebar-item">
                                            <a class="sidebar-link"
                                                href="index.php?page=category-room">
                                                <i class="mdi mdi-view-list"></i>
                                                <span class="hide-menu">List Kategori</span>
                                            </a>
                                        </li>

                                        <li class="sidebar-item">
                                            <a class="sidebar-link"
                                                href="index.php?page=add-category-room">
                                                <i class="mdi mdi-plus-circle"></i>
                                                <span class="hide-menu">Tambah Kategori</span>
                                            </a>
                                        </li>

                                    </ul>
                                </li> -->

                            </ul>
                        </li>

                        <!-- DATA TAMU -->
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow"
                                data-bs-toggle="collapse"
                                href="#menuGuest"
                                aria-expanded="false"
                                aria-controls="menuGuest">

                                <i class="mdi mdi-account"></i>
                                <span class="hide-menu">Data Tamu</span>
                            </a>

                            <ul id="menuGuest" class="collapse second-level submenu-level-2">

                                <li class="sidebar-item">
                                    <a class="sidebar-link" href="index.php?page=guest">
                                        <i class="mdi mdi-view-list"></i>
                                        <span class="hide-menu">List Tamu</span>
                                    </a>
                                </li>

                                <!-- <li class="sidebar-item">
                                    <a class="sidebar-link" href="index.php?page=add-guest">
                                        <i class="mdi mdi-account-plus"></i>
                                        <span class="hide-menu">Tambah Tamu</span>
                                    </a>
                                </li> -->

                            </ul>
                        </li>

                    </ul>
                </li>

                <!-- TRANSAKSI -->
                <li class="sidebar-item">

                    <a class="sidebar-link has-arrow waves-effect waves-dark"
                        data-bs-toggle="collapse"
                        href="#menuTransaksi"
                        aria-expanded="false"
                        aria-controls="menuTransaksi">

                        <i class="mdi mdi-swap-horizontal"></i>
                        <span class="hide-menu">Transaksi</span>
                    </a>

                    <ul id="menuTransaksi" class="collapse first-level submenu-level-1">
                        <li class="sidebar-item">
                            <a class="sidebar-link"
                                href="index.php?page=reservation">
                                <i class="mdi mdi-view-list"></i>
                                <span class="hide-menu">Reservasi</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link"
                                href="index.php?page=payment">
                                <i class="mdi mdi-cash-multiple"></i>
                                <span class="hide-menu">Pembayaran</span>
                            </a>
                        </li>

                    </ul>
                </li>

                <li class="sidebar-item">

                    <a class="sidebar-link has-arrow waves-effect waves-dark"
                        data-bs-toggle="collapse"
                        href="#menuLaporan"
                        aria-expanded="false"
                        aria-controls="menuLaporan">

                        <i class="mdi mdi-swap-horizontal"></i>
                        <span class="hide-menu">Laporan</span>
                    </a>

                    <ul id="menuLaporan" class="collapse first-level submenu-level-1">
                        <li class="sidebar-item">
                            <a class="sidebar-link"
                                href="index.php?page=reservation">
                                <i class="mdi mdi-view-list"></i>
                                <span class="hide-menu">Laporan Reservasi</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link"
                                href="index.php?page=payment">
                                <i class="mdi mdi-cash-multiple"></i>
                                <span class="hide-menu">Laporan Pembayaran</span>
                            </a>
                        </li>

                    </ul>
                </li>

                <!-- HOUSEKEEPING -->
                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link"
                        href="index.php?page=housekeeping">

                        <i class="mdi mdi-broom"></i>
                        <span class="hide-menu">Housekeeping</span>
                    </a>
                </li>

                <!-- USERS SETTING -->
                <?php if ($_SESSION["role"] === "admin") { ?>

                    <li class="sidebar-item">

                        <a class="sidebar-link has-arrow waves-effect waves-dark"
                            data-bs-toggle="collapse"
                            href="#menuUserSetting"
                            aria-expanded="false"
                            aria-controls="menuUserSetting">

                            <i class="mdi mdi-account-outline"></i>
                            <span class="hide-menu">Users Setting</span>
                        </a>

                        <ul id="menuUserSetting" class="collapse first-level submenu-level-1">

                            <li class="sidebar-item">
                                <a href="index.php?page=users" class="sidebar-link">
                                    <i class="mdi mdi-all-inclusive"></i>
                                    <span class="hide-menu">Daftar Users</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a href="index.php?page=register" class="sidebar-link">
                                    <i class="mdi mdi-account-plus"></i>
                                    <span class="hide-menu">Register</span>
                                </a>
                            </li>

                        </ul>
                    </li>

                <?php } ?>

            </ul>
        </nav>
    </div>
</aside>