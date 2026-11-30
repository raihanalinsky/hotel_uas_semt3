<?php
session_start();

require "../process/process_dashboard.php";

if (!isset($_SESSION["username"]) || !isset($_SESSION["name"])) {
    header("Location: login.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');

$tanggal_hari_ini = date('Y-m-d');
$waktu_sekarang = date('Y-m-d H:i:s');

// Nilai aman cadangan jika variabel belum terisi dari process_dashboard.php
$total_checkin         = $total_checkin ?? 0;
$total_checkout        = $total_checkout ?? 0;
$revenue               = $revenue ?? 0;
$total_booking         = $total_booking ?? 0;
$total_confirmed       = $total_confirmed ?? 0;
$total_pending         = $total_pending ?? 0;
$total_cancelled       = $total_cancelled ?? 0;
$total_all_rooms       = $total_all_rooms ?? 0;
$total_available_rooms = $total_available_rooms ?? 0;
$total_occoupied_room  = $total_occoupied_room ?? 0;
$total_inactive_room   = $total_inactive_room ?? 0;
$selectedPeriod        = $selectedPeriod ?? 'month';
$chartData             = $chartData ?? [];
?>

<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Mercure Centre</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="4x4" href="../assets/images/mercure.png">
    <!-- Custom CSS -->
    <link href="../assets/libs/flot/css/float-chart.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../dist/css/style.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        #reservation-flot-chart {
            width: 100%;
            height: 340px;
            margin-top: 16px;
        }

        .filter-bar {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        @media (max-width: 767.98px) {
            .topbar .navbar-header {
                width: 100%;
                max-width: 100%;
                min-width: 0;
                padding-right: 12px;
            }
        }
    </style>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>

<body>
    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->
    <!-- ============================================================== -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>
    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper" data-layout="vertical" data-navbarbg="skin5" data-sidebartype="full"
        data-sidebar-position="absolute" data-header-position="absolute" data-boxed-layout="full">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        <header class="topbar" data-navbarbg="skin5">
            <nav class="navbar top-navbar navbar-expand-md navbar-dark">
                <div class="navbar-header" data-logobg="skin5">

                    <!-- ============================================================== -->
                    <!-- Logo -->
                    <!-- ============================================================== -->
                    <a class="navbar-brand" href="dashboard.php">
                        <b class="logo-icon ps-2">
                            <i class="mdi mdi-hotel text-white font-20"></i>
                        </b>
                        <span class="logo-text ms-2">
                            <span class="d-block fw-bold text-white" style="font-size: 12px; line-height: 1.15;">MERCURE HOTEL</span>
                            <span class="d-block text-light" style="font-size: 10px; line-height: 1.15; letter-spacing: 0.3px;">Tangerang Centre</span>
                        </span>
                    </a>
                    <!-- ============================================================== -->
                    <!-- End Logo -->
                    <!-- ============================================================== -->
                    <!-- ============================================================== -->
                    <!-- Toggle which is visible on mobile only -->
                    <!-- ============================================================== -->
                    <a class="nav-toggler waves-effect waves-light d-block d-md-none" href="javascript:void(0)"><i
                            class="ti-menu ti-close"></i></a>
                </div>
                <!-- ============================================================== -->
                <!-- End Logo -->
                <!-- ============================================================== -->
                <div class="navbar-collapse collapse" id="navbarSupportedContent" data-navbarbg="skin5">
                    <!-- ============================================================== -->
                    <!-- toggle and nav items -->
                    <!-- ============================================================== -->
                    <ul class="navbar-nav float-start me-auto">
                        <li class="nav-item d-none d-lg-block"><a
                                class="nav-link sidebartoggler waves-effect waves-light" href="javascript:void(0)"
                                data-sidebartype="mini-sidebar"><i class="mdi mdi-menu font-24"></i></a></li>
                    </ul>
                    <!-- ============================================================== -->
                    <!-- Right side toggle and nav items -->
                    <!-- ============================================================== -->
                    <!-- ============================================================== -->
                    <!-- User profile and search -->
                    <!-- ============================================================== -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="../assets/images/users/1.jpg" alt="user" class="rounded-circle" width="31">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end user-dd animated" aria-labelledby="navbarDropdown">
                            <h3 class="dropdown-item">Hai, <?php echo $_SESSION["name"]; ?></h3>
                            <a class="dropdown-item" href="javascript:void(0)"><i class="ti-user me-1 ms-1"></i>
                                My Profile</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="../process/logout.php"><i class="fa fa-power-off me-1 ms-1"></i> Logout</a>
                        </ul>
                    </li>
                    <!-- ============================================================== -->
                    <!-- User profile and search -->
                    <!-- ============================================================== -->
                    </ul>
                </div>
            </nav>
        </header>
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <?php include "../layouts/sidebar.html"; ?>
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->
        <div class="page-wrapper">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-12 d-flex no-block align-items-center">
                        <div>
                            <h4 class="page-title mb-0">Dashboard Hotel</h4>
                            <small class="text-muted">Overview operasional &amp; performa hotel secara real-time</small>
                        </div>
                        <div class="ms-auto text-end">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Dashboard Hotel</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- Container fluid  -->
            <!-- ============================================================== -->
            <div class="container-fluid">

                <!-- ============================================================== -->
                <!-- Bagian 1: AKTIVITAS HARI INI (4 Kartu Utama Sejajar) -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col-12 mb-2">
                        <small class="text-uppercase text-muted fw-bold">Aktivitas Hari Ini</small>
                    </div>
                    <!-- Column -->
                    <div class="col-md-6 col-lg-3">
                        <div class="card card-hover">
                            <div class="box bg-cyan text-center">
                                <h1 class="font-light text-white"><i class="fa-solid fa-door-open"></i> <?php echo $total_checkin; ?></h1>
                                <h6 class="text-white mb-0">Check-in Hari Ini</h6>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                    <div class="col-md-6 col-lg-3">
                        <div class="card card-hover">
                            <div class="box bg-success text-center">
                                <h1 class="font-light text-white"><i class="fa-solid fa-right-from-bracket"></i> <?php echo $total_checkout; ?></h1>
                                <h6 class="text-white mb-0">Check-Out Hari ini</h6>
                            </div>
                        </div>
                    </div>
                    <!-- Column -->
                    <!-- <div class="col-md-6 col-lg-3">
                        <div class="card card-hover">
                            <div class="box bg-warning text-center">
                                <h1 class="font-light text-white"><i class="fa-solid fa-house"></i></h1>
                                <h6 class="text-white mb-0">Tingkat Hunian</h6>
                            </div>
                        </div>
                    </div> -->
                    <!-- Column -->
                    <div class="col-md-6 col-lg-3">
                        <div class="card card-hover">
                            <div class="box bg-danger text-center">
                                <h1 class="font-light text-white"><i class="fa-solid fa-money-bill-1-wave"></i> Rp.<?php echo $revenue; ?></h1>
                                <h6 class="text-white mb-0">Revenue</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================================== -->
                <!-- Bagian 2: RINGKASAN BOOKING & STATUS KAMAR (4 Kolom Sejajar) -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col-12 mb-2">
                        <small class="text-uppercase text-muted fw-bold">Ringkasan Booking &amp; Status Kamar</small>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card">
                            <div class="bg-dark p-10 text-white text-center">
                                <i class="fa fa-user mb-1 font-16"></i>
                                <h5 class="mb-0 mt-1" id="stat-new-users"><?php echo $total_booking; ?></h5>
                                <small class="font-light">Total Booking</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card">
                            <div class="bg-dark p-10 text-white text-center">
                                <i class="fa fa-tag mb-1 font-16"></i>
                                <h5 class="mb-0 mt-1" id="stat-total-orders"><?php echo $total_confirmed; ?></h5>
                                <small class="font-light">Booking Confirmed</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card">
                            <div class="bg-dark p-10 text-white text-center">
                                <i class="fa fa-plus mb-1 font-16"></i>
                                <h5 class="mb-0 mt-1" id="stat-total-users"><?php echo $total_pending; ?></h5>
                                <small class="font-light">Booking Pending</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card">
                            <div class="bg-dark p-10 text-white text-center">
                                <i class="fa-regular fa-circle-xmark"></i>
                                <h5 class="mb-0 mt-1" id="stat-total-shop"><?php echo $total_cancelled; ?></h5>
                                <small class="font-light">Booking Cancelled</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card">
                            <div class="bg-dark p-10 text-white text-center">
                                <i class="fa fa-table mb-1 font-16"></i>
                                <h5 class="mb-0 mt-1" id="stat-pending-orders"><?php echo $total_all_rooms; ?></h5>
                                <small class="font-light">Total Kamar</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card">
                            <div class="bg-dark p-10 text-white text-center">
                                <i class="fa fa-globe mb-1 font-16"></i>
                                <h5 class="mb-0 mt-1" id="stat-online-orders"><?php echo $total_available_rooms; ?></h5>
                                <small class="font-light">Kamar Tersedia</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card">
                            <div class="bg-dark p-10 text-white text-center">
                                <i class="fa fa-minus mb-1 font-16"></i>
                                <h5 class="mb-0 mt-1" id="stat-online-orders"><?php echo $total_occoupied_room; ?></h5>
                                <small class="font-light">Kamar Terbooking</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="card">
                            <div class="bg-dark p-10 text-white text-center">
                                <i class="fa fa-globe mb-1 font-16"></i>
                                <h5 class="mb-0 mt-1" id="stat-online-orders"><?php echo $total_inactive_room; ?></h5>
                                <small class="font-light">Kamar Tidak Siap</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================================== -->
                <!-- Bagian 3: GRAFIK CHECK-IN VS CHECK-OUT & PANEL SAMPING -->
                <!-- ============================================================== -->
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card mb-0">
                            <div class="card-body py-2">
                                <div class="d-md-flex align-items-center justify-content-between">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-md-0">
                                        <form method="GET" class="filter-bar">
                                            <label for="period"><strong>Rentang Waktu:</strong></label>
                                            <select name="period" id="period" onchange="this.form.submit()">
                                                <option value="today" <?= $selectedPeriod === 'today' ? 'selected' : '' ?>>Hari Ini</option>
                                                <option value="week" <?= $selectedPeriod === 'week' ? 'selected' : '' ?>>Minggu Ini</option>
                                                <option value="month" <?= $selectedPeriod === 'month' ? 'selected' : '' ?>>Bulan Ini</option>
                                                <option value="year" <?= $selectedPeriod === 'year' ? 'selected' : '' ?>>Tahun Ini</option>
                                                <option value="5years" <?= $selectedPeriod === '5years' ? 'selected' : '' ?>>5 Tahun Terakhir</option>
                                                <option value="10years" <?= $selectedPeriod === '10years' ? 'selected' : '' ?>>10 Tahun Terakhir</option>
                                            </select>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <!-- Kolom Kiri/Tengah: Grafik Check-In VS Check-Out -->
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-md-flex align-items-center justify-content-between mb-3">
                                    <div>
                                        <h4 class="card-title">Check-In VS Check-Out</h4>
                                        <h5 class="card-subtitle" id="chart-subtitle">Overview of Latest Month</h5>
                                    </div>
                                </div>
                                <div id="reservation-flot-chart"></div>
                            </div>
                        </div>
                    </div>


                    <!-- ============================================================== -->
                    <!-- Recent comment and chats -->
                    <!-- ============================================================== -->
                </div>
                <!-- ============================================================== -->
                <!-- End Container fluid  -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- footer -->
                <!-- ============================================================== -->
                <footer class="footer text-center">
                    All Rights Reserved by Mercure Tangerang Centre Hotel.
                </footer>
                <!-- ============================================================== -->
                <!-- End footer -->
                <!-- ============================================================== -->
            </div>
            <!-- ============================================================== -->
            <!-- End Page wrapper  -->
            <!-- ============================================================== -->
        </div>
        <!-- ============================================================== -->
        <!-- End Wrapper -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- All Jquery -->
        <!-- ============================================================== -->
        <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
        <!-- Bootstrap tether Core JavaScript -->
        <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
        <script src="../assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
        <script src="../assets/extra-libs/sparkline/sparkline.js"></script>
        <!--Wave Effects -->
        <script src="../dist/js/waves.js"></script>
        <!--Menu sidebar -->
        <script src="../dist/js/sidebarmenu.js"></script>
        <!--Custom JavaScript -->
        <script src="../dist/js/custom.min.js"></script>
        <!-- Charts js Files -->
        <script src="../assets/libs/flot/excanvas.js"></script>
        <script src="../assets/libs/flot/jquery.flot.js"></script>
        <script src="../assets/libs/flot/jquery.flot.pie.js"></script>
        <script src="../assets/libs/flot/jquery.flot.time.js"></script>
        <script src="../assets/libs/flot/jquery.flot.stack.js"></script>
        <script src="../assets/libs/flot/jquery.flot.crosshair.js"></script>
        <script src="../assets/libs/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
        <script src="../dist/js/pages/chart/chart-page-init.js"></script>
        <script>
            $(function() {
                const period = <?= json_encode($selectedPeriod) ?>;
                const reservationData = <?= json_encode($chartData) ?>;

                // Atur format label waktu sesuai periode
                let timeformat = "%d %b";
                let tickSize = [1, "day"];

                if (period === "today") {
                    timeformat = "%H:00";
                    tickSize = [3, "hour"];
                } else if (period === "month") {
                    timeformat = "%d %b";
                    tickSize = [3, "day"];
                } else if (period === "year") {
                    timeformat = "%b %Y";
                    tickSize = [1, "month"];
                } else if (period === "5years" || period === "10years") {
                    timeformat = "%Y";
                    tickSize = [1, "year"];
                }

                $.plot("#reservation-flot-chart", [{
                    label: "Jumlah Reservasi",
                    data: reservationData,
                    lines: {
                        show: true,
                        fill: true
                    },
                    points: {
                        show: true,
                        radius: 3
                    }
                }], {
                    xaxis: {
                        mode: "time",
                        timeformat: timeformat,
                        tickSize: tickSize
                    },
                    yaxis: {
                        min: 0,
                        tickDecimals: 0
                    },
                    grid: {
                        hoverable: true,
                        clickable: true,
                        borderWidth: 1
                    }
                });
            });
        </script>

</body>

</html>