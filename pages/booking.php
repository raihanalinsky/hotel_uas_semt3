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
                            <h4 class="page-title mb-0">Booking Kamar</h4>
                            <small class="text-muted">Membuat Pesanan Kamar secara Real Time</small>
                        </div>
                        <div class="ms-auto text-start">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Booking</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12 p-4">
                <div class="card">
                    <div class="card-body">
                        <ul class="nav nav-tabs mb-4" id="bookingTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="tab-new-guest" data-bs-toggle="tab"
                                    data-bs-target="#pane-new-guest" type="button" role="tab"
                                    aria-controls="pane-new-guest" aria-selected="true">
                                    Tamu Baru
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="tab-old-guest" data-bs-toggle="tab"
                                    data-bs-target="#pane-old-guest" type="button" role="tab"
                                    aria-controls="pane-old-guest" aria-selected="false">
                                    Tamu Terdaftar
                                </button>
                            </li>
                        </ul>

                        <form class="form-horizontal" method="POST" action="">
                            <div class="tab-content" id="bookingTabsContent">
                                <!-- TAB 1: TAMU BARU -->
                                <div class="tab-pane fade show active" id="pane-new-guest" role="tabpanel"
                                    aria-labelledby="tab-new-guest">
                                    <div class="form-group row mb-3">
                                        <label for="fname" class="col-sm-2 text-start control-label col-form-label">Full Name</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="fname" name="full_name" placeholder="Full Name Here">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-3">
                                        <label for="email" class="col-sm-2 text-start control-label col-form-label">Email</label>
                                        <div class="col-sm-5">
                                            <input type="email" class="form-control" id="email" name="email" placeholder="Email Here">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-3">
                                        <label for="phone" class="col-sm-2 text-start control-label col-form-label">Phone</label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone Here">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-3">
                                        <label for="id_type" class="col-sm-2 text-start control-label col-form-label">ID Type</label>
                                        <div class="col-sm-5">
                                            <select class="select2 form-select shadow-none" id="id_type" name="id_type" style="width: 100%; height: 36px;">
                                                <option value="" disabled selected>Select</option>
                                                <option value="KTP">KTP</option>
                                                <option value="PASPOR">PASPOR</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-3">
                                        <label for="identity_number" class="col-sm-2 text-start control-label col-form-label">
                                            Nomor Identitas
                                        </label>
                                        <div class="col-sm-5">
                                            <input type="text" class="form-control" id="identity_number" name="identity_number" placeholder="Nomor Identitas Here">
                                        </div>
                                    </div>

                                    <div class="form-group row mb-3">
                                        <label for="message" class="col-sm-2 text-start control-label col-form-label">Alamat</label>
                                        <div class="col-sm-5">
                                            <textarea class="form-control" id="message" name="address" rows="3" placeholder="Alamat Here"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- TAB 2: TAMU TERDAFTAR -->
                                <div class="tab-pane fade" id="pane-old-guest" role="tabpanel"
                                    aria-labelledby="tab-old-guest">
                                    <div class="form-group row mb-3">
                                        <label for="existing_guest" class="col-sm-2 text-start control-label col-form-label">Pilih Tamu</label>
                                        <div class="col-sm-5">
                                            <select class="form-select" id="existing_guest" name="guest_id">
                                                <option value="" disabled selected>-- Pilih Tamu Terdaftar --</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- BAGIAN TAMBAHAN DI LUAR TAB -->
                            <div class="form-group row mb-3">
                                <label for="phone-mask" class="col-sm-2 text-start control-label col-form-label">
                                    Phone <small class="d-block text-muted">(999) 999-9999</small>
                                </label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control phone-inputmask" id="phone-mask" placeholder="Enter Phone Number">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="international-mask" class="col-sm-2 text-start control-label col-form-label">
                                    International Number <small class="d-block text-muted">+19 999 999 999</small>
                                </label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control international-inputmask" id="international-mask" placeholder="International Phone Number">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="xphone-mask" class="col-sm-2 text-start control-label col-form-label">
                                    Phone / xEx <small class="d-block text-muted">(999) 999-9999 / x999999</small>
                                </label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control xphone-inputmask" id="xphone-mask" placeholder="Enter Phone Number">
                                </div>
                            </div>

                            <div class="form-group row mb-3">
                                <label for="purchase-mask" class="col-sm-2 text-start control-label col-form-label">
                                    Purchase Order <small class="d-block text-muted">aaaa 9999-****</small>
                                </label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control purchase-inputmask" id="purchase-mask" placeholder="Enter Purchase Order">
                                </div>
                            </div>

                            <div class="border-top pt-3 mt-4">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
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
</body>

</html>