<?php

/**
 * @var mixed $checkin_today
 * @var mixed $checkout_today
 * @var mixed $revenue_today
 * @var mixed $data_booking
 * @var mixed $data_room
 * @var mixed $period
 * @var mixed $checkinData
 * @var mixed $checkoutData
 */
?>

<?php include "../app/layouts/navbar.php"; ?>


<body>
    <?php if (isset($_SESSION["message"])) { ?>

        <!-- Panggil CDN SweetAlert2 terlebih dahulu jika belum ada di <head> -->
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Hai, <?= $_SESSION["full_name"] ?>',
                text: '<?= $_SESSION["message"]; ?>', // Diapit tanda kutip PHP
                confirmButtonText: 'OK'
            });
        </script>

        <?php
        // Hapus session setelah ditampilkan
        unset($_SESSION["message"]);
        ?>
    <?php } ?>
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
    <!-- End Topbar header -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- Left Sidebar - style you can find in sidebar.scss  -->
    <!-- ============================================================== -->
    <?php include "../app/layouts/sidebar.php"; ?>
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
                            <h1 class="font-light text-white"><i class="fa-solid fa-door-open"></i> <?php echo $checkin_today; ?></h1>
                            <h6 class="text-white mb-0">Check-in Hari Ini</h6>
                        </div>
                    </div>
                </div>
                <!-- Column -->
                <div class="col-md-6 col-lg-3">
                    <div class="card card-hover">
                        <div class="box bg-success text-center">
                            <h1 class="font-light text-white"><i class="fa-solid fa-right-from-bracket"></i> <?php echo $checkout_today; ?></h1>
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
                            <h1 class="font-light text-white"><i class="fa-solid fa-money-bill-1-wave"></i> Rp.<?php echo number_format($revenue_today); ?></h1>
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
                            <h5 class="mb-0 mt-1" id="stat-new-users"><?php echo $data_booking["total_booking"] ?></h5>
                            <small class="font-light">Total Booking</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card">
                        <div class="bg-dark p-10 text-white text-center">
                            <i class="fa fa-tag mb-1 font-16"></i>
                            <h5 class="mb-0 mt-1" id="stat-total-orders"><?php echo $data_booking["booked"] ?></h5>
                            <small class="font-light">Tamu Yang Sedang Booking</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card">
                        <div class="bg-dark p-10 text-white text-center">
                            <i class="fa fa-plus mb-1 font-16"></i>
                            <h5 class="mb-0 mt-1" id="stat-total-users"><?php echo $data_booking["booking_checked_in"] ?></h5>
                            <small class="font-light">Total Tamu yang sedang Check-In</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card">
                        <div class="bg-dark p-10 text-white text-center">
                            <i class="fa-regular fa-circle-xmark"></i>
                            <h5 class="mb-0 mt-1" id="stat-total-shop"><?php echo $data_booking["booking_cancelled"] ?></h5>
                            <small class="font-light">Booking Cancelled</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card">
                        <div class="bg-dark p-10 text-white text-center">
                            <i class="fa fa-table mb-1 font-16"></i>
                            <h5 class="mb-0 mt-1" id="stat-pending-orders"><?php echo $data_room["all_room"] ?></h5>
                            <small class="font-light">Total Kamar</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card">
                        <div class="bg-dark p-10 text-white text-center">
                            <i class="fa fa-globe mb-1 font-16"></i>
                            <h5 class="mb-0 mt-1" id="stat-online-orders"><?php echo $data_room["available"] ?></h5>
                            <small class="font-light">Kamar Tersedia</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card">
                        <div class="bg-dark p-10 text-white text-center">
                            <i class="fa fa-minus mb-1 font-16"></i>
                            <h5 class="mb-0 mt-1" id="stat-online-orders"><?php echo $data_room["occupied"] ?></h5>
                            <small class="font-light">Kamar Sedang Dipakai</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card">
                        <div class="bg-dark p-10 text-white text-center">
                            <i class="fa fa-globe mb-1 font-16"></i>
                            <h5 class="mb-0 mt-1" id="stat-online-orders"><?php echo $data_room["maintenance"] + $data_room["inactive"]; ?></h5>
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
                            <form method="GET" class="filter-bar">
                                <label for="period"><strong>Rentang Waktu:</strong></label>
                                <select name="period" id="period" onchange="this.form.submit()">
                                    <option value="today" <?php echo (($period ?? '') === 'today') ? 'selected' : ''; ?>>Hari Ini</option>
                                    <option value="week" <?php echo (($period ?? '') === 'week') ? 'selected' : ''; ?>>Minggu Ini</option>
                                    <option value="month" <?php echo (($period ?? '') === 'month') ? 'selected' : ''; ?>>Bulan Ini</option>
                                    <option value="year" <?php echo (($period ?? '') === 'year') ? 'selected' : ''; ?>>Tahun Ini</option>
                                    <option value="5years" <?php echo (($period ?? '') === '5years') ? 'selected' : ''; ?>>5 Tahun Terakhir</option>
                                    <option value="10years" <?php echo (($period ?? '') === '10years') ? 'selected' : ''; ?>>10 Tahun Terakhir</option>
                                </select>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Check-In VS Check-Out</h4>
                            <div id="reservation-flot-chart" style="width:100%; height:400px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- End Container fluid  -->
            <!-- ============================================================== -->
            <!-- ============================================================== -->
            <!-- footer -->
            <!-- ============================================================== -->
            <?php include "../app/layouts/footer.php"; ?>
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

    <!-- Charts js Files -->
    <script src="assets/libs/flot/excanvas.js"></script>
    <script src="assets/libs/flot/jquery.flot.js"></script>
    <script src="assets/libs/flot/jquery.flot.pie.js"></script>
    <script src="assets/libs/flot/jquery.flot.time.js"></script>
    <script src="assets/libs/flot/jquery.flot.stack.js"></script>
    <script src="assets/libs/flot/jquery.flot.crosshair.js"></script>
    <script src="assets/libs/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
    <script src="dist/js/pages/chart/chart-page-init.js"></script>
</body>

</php>