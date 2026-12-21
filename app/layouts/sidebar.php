<head>
    <style>
        /* =================================
   SIDEBAR - NESTED SUBMENU
================================= */

        /* Submenu tingkat pertama */
        .sidebar-nav .submenu-level-1 {
            padding-left: 12px !important;
            margin-left: 12px;
            border-left: 1px solid rgba(255, 255, 255, 0.15);
        }

        /* Submenu tingkat kedua */
        .sidebar-nav .submenu-level-2 {
            padding-left: 12px !important;
            margin-left: 12px;
            border-left: 1px solid rgba(255, 255, 255, 0.15);
        }

        /* Link pada submenu */
        .sidebar-nav .submenu-level-1>.sidebar-item>.sidebar-link {
            padding-left: 15px;
        }

        .sidebar-nav .submenu-level-2>.sidebar-item>.sidebar-link {
            padding-left: 15px;
        }

        /* Ukuran ikon submenu */
        .sidebar-nav .submenu-level-1 .sidebar-link i,
        .sidebar-nav .submenu-level-2 .sidebar-link i {
            font-size: 16px;
        }

        /* Jarak antar menu */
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
                        href="javascript:void(0)"
                        data-bs-target="#menuDataMaster"
                        role="button"
                        aria-expanded="false"
                        aria-controls="menuDataMaster">
                        <i class="mdi mdi-database"></i>
                        <span class="hide-menu">Data Master</span>
                    </a>

                    <ul id="menuDataMaster" class="collapse first-level submenu-level-1">

                        <!-- DATA RESERVASI -->
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow"
                                data-bs-toggle="collapse"
                                href="javascript:void(0)"
                                data-bs-target="#menuReservasi"
                                role="button"
                                aria-expanded="false"
                                aria-controls="menuReservasi">
                                <i class="mdi mdi-calendar-check"></i>
                                <span class="hide-menu">Data Reservasi</span>
                            </a>

                            <ul id="menuReservasi" class="collapse second-level submenu-level-2">

                                <li class="sidebar-item">
                                    <a class="sidebar-link" href="index.php?page=reservation">
                                        <i class="mdi mdi-view-list"></i>
                                        <span class="hide-menu">List Reservasi</span>
                                    </a>
                                </li>

                                <li class="sidebar-item">
                                    <a class="sidebar-link" href="index.php?page=add-reservation">
                                        <i class="mdi mdi-plus-circle"></i>
                                        <span class="hide-menu">Tambah Reservasi</span>
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <!-- DATA KAMAR -->
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow"
                                data-bs-toggle="collapse"
                                href="javascript:void(0)"
                                data-bs-target="#menuKamar"
                                role="button"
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

                                <li class="sidebar-item">
                                    <a class="sidebar-link" href="index.php?page=add-room">
                                        <i class="mdi mdi-plus-circle"></i>
                                        <span class="hide-menu">Tambah Kamar</span>
                                    </a>
                                </li>

                                <!-- KATEGORI KAMAR -->
                                <li class="sidebar-item">
                                    <a class="sidebar-link has-arrow"
                                        data-bs-toggle="collapse"
                                        href="javascript:void(0)"
                                        data-bs-target="#menuKategori"
                                        role="button"
                                        aria-expanded="false"
                                        aria-controls="menuKategori">
                                        <i class="mdi mdi-tag-multiple"></i>
                                        <span class="hide-menu">Kategori Kamar</span>
                                    </a>

                                    <ul id="menuKategori" class="collapse third-level submenu-level-2">

                                        <li class="sidebar-item">
                                            <a class="sidebar-link" href="index.php?page=category-room">
                                                <i class="mdi mdi-view-list"></i>
                                                <span class="hide-menu">List Kategori</span>
                                            </a>
                                        </li>

                                        <li class="sidebar-item">
                                            <a class="sidebar-link" href="index.php?page=add-category-room">
                                                <i class="mdi mdi-plus-circle"></i>
                                                <span class="hide-menu">Tambah Kategori</span>
                                            </a>
                                        </li>

                                    </ul>
                                </li>

                            </ul>
                        </li>


                        <!-- DATA Guest -->
                        <li class="sidebar-item">
                            <a class="sidebar-link has-arrow"
                                data-bs-toggle="collapse"
                                href="javascript:void(0)"
                                data-bs-target="#menuGuest"
                                role="button"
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

                                <li class="sidebar-item">
                                    <a class="sidebar-link" href="index.php?page=add-guest">
                                        <i class="mdi mdi-account-plus"></i>
                                        <span class="hide-menu">Tambah Tamu</span>
                                    </a>
                                </li>

                            </ul>
                        </li>

                    </ul>
                </li>

                <!-- HOUSE KEEPING -->
                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link"
                        href="index.php?page=housekeeping">
                        <i class="mdi mdi-broom"></i>
                        <span class="hide-menu">House Keeping</span>
                    </a>
                </li>
                <?php if ($_SESSION["role"] === "admin") { ?>

                    <!-- USER Setting -->
                    <li class="sidebar-item">
                        <a class="sidebar-link has-arrow waves-effect waves-dark"
                            data-bs-toggle="collapse"
                            href="#menuUser"
                            role="button"
                            aria-expanded="false"
                            aria-controls="menuUser">
                            <i class="mdi mdi-account-outline"></i>
                            <span class="hide-menu">Users Setting</span>
                        </a>

                        <ul id="menuUser" class="collapse first-level submenu-level-1">
                            <li class="sidebar-item">
                                <a href="index" class="sidebar-link">
                                    <i class="mdi mdi-all-inclusive"></i>
                                    <span class="hide-menu">Daftar Users</span>
                                </a>
                            </li>

                            <li class="sidebar-item">
                                <a href="authentication-register.html" class="sidebar-link">
                                    <i class="mdi mdi-account-plus"></i>
                                    <span class="hide-menu">Register</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php } ?>


                <!-- ENGINEERING -->
                <!-- <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link"
                        href="index.php?page=engineering">
                        <i class="mdi mdi-account-outline"></i>
                        <span class="hide-menu">Users Setting</span>
                    </a>
                </li> -->

                <!-- CPM -->
                <!-- <li class="sidebar-item">
                    <a class="sidebar-link has-arrow waves-effect waves-dark"
                        data-bs-toggle="collapse"
                        href="#menuCPM"
                        role="button"
                        aria-expanded="false"
                        aria-controls="menuCPM">
                        <i class="mdi mdi-clipboard-list"></i>
                        <span class="hide-menu">CPM</span>
                    </a>

                    <ul id="menuCPM" class="collapse first-level submenu-level-1">
                        <li class="sidebar-item">
                            <a href="form-basic.html" class="sidebar-link">
                                <i class="mdi mdi-note-outline"></i>
                                <span class="hide-menu">Manajemen Kamar</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="form-wizard.html" class="sidebar-link">
                                <i class="mdi mdi-note-plus"></i>
                                <span class="hide-menu">Form Wizard</span>
                            </a>
                        </li>
                    </ul>
                </li> -->

                <!-- BUTTONS -->
                <!-- <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link"
                        href="pages-buttons.html">
                        <i class="mdi mdi-relative-scale"></i>
                        <span class="hide-menu">Buttons</span>
                    </a>
                </li> -->

                <!-- ICONS -->
                <!-- <li class="sidebar-item">
                    <a class="sidebar-link has-arrow waves-effect waves-dark"
                        data-bs-toggle="collapse"
                        href="#menuIcons"
                        role="button"
                        aria-expanded="false"
                        aria-controls="menuIcons">
                        <i class="mdi mdi-face"></i>
                        <span class="hide-menu">Icons</span>
                    </a>

                    <ul id="menuIcons" class="collapse first-level submenu-level-1">
                        <li class="sidebar-item">
                            <a href="icon-material.html" class="sidebar-link">
                                <i class="mdi mdi-emoticon"></i>
                                <span class="hide-menu">Material Icons</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="icon-fontawesome.html" class="sidebar-link">
                                <i class="mdi mdi-emoticon-cool"></i>
                                <span class="hide-menu">Font Awesome Icons</span>
                            </a>
                        </li>
                    </ul>
                </li> -->

                <!-- ELEMENTS -->
                <!-- <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark sidebar-link"
                        href="pages-elements.html">
                        <i class="mdi mdi-pencil"></i>
                        <span class="hide-menu">Elements</span>
                    </a>
                </li> -->

                <!-- ADDONS -->
                <!-- <li class="sidebar-item">
                    <a class="sidebar-link has-arrow waves-effect waves-dark"
                        data-bs-toggle="collapse"
                        href="#menuAddons"
                        role="button"
                        aria-expanded="false"
                        aria-controls="menuAddons">
                        <i class="mdi mdi-move-resize-variant"></i>
                        <span class="hide-menu">Addons</span>
                    </a>

                    <ul id="menuAddons" class="collapse first-level submenu-level-1">
                        <li class="sidebar-item">
                            <a href="index2.html" class="sidebar-link">
                                <i class="mdi mdi-view-dashboard"></i>
                                <span class="hide-menu">Dashboard-2</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="pages-gallery.html" class="sidebar-link">
                                <i class="mdi mdi-multiplication-box"></i>
                                <span class="hide-menu">Gallery</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="pages-calendar.html" class="sidebar-link">
                                <i class="mdi mdi-calendar-check"></i>
                                <span class="hide-menu">Calendar</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="pages-invoice.html" class="sidebar-link">
                                <i class="mdi mdi-bulletin-board"></i>
                                <span class="hide-menu">Invoice</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="pages-chat.html" class="sidebar-link">
                                <i class="mdi mdi-message-outline"></i>
                                <span class="hide-menu">Chat Option</span>
                            </a>
                        </li>
                    </ul>
                </li> -->

                <!-- ERRORS -->
                <!-- <li class="sidebar-item">
                    <a class="sidebar-link has-arrow waves-effect waves-dark"
                        data-bs-toggle="collapse"
                        href="#menuErrors"
                        role="button"
                        aria-expanded="false"
                        aria-controls="menuErrors">
                        <i class="mdi mdi-alert"></i>
                        <span class="hide-menu">Errors</span>
                    </a>

                    <ul id="menuErrors" class="collapse first-level submenu-level-1">
                        <li class="sidebar-item">
                            <a href="error-403.html" class="sidebar-link">
                                <i class="mdi mdi-alert-octagon"></i>
                                <span class="hide-menu">Error 403</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="error-404.html" class="sidebar-link">
                                <i class="mdi mdi-alert-octagon"></i>
                                <span class="hide-menu">Error 404</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="error-405.html" class="sidebar-link">
                                <i class="mdi mdi-alert-octagon"></i>
                                <span class="hide-menu">Error 405</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a href="error-500.html" class="sidebar-link">
                                <i class="mdi mdi-alert-octagon"></i>
                                <span class="hide-menu">Error 500</span>
                            </a>
                        </li>
                    </ul>
                </li> -->
            </ul>
        </nav>
    </div>
</aside>