<?php

$paid = $_SESSION["paid"];
$data_invoice = $data_invoice ?? [];

?>

<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords"
        content="wrappixel, admin dashboard, html css dashboard, web dashboard, bootstrap 5 admin, bootstrap 5, css3 dashboard, bootstrap 5 dashboard, Matrix lite admin bootstrap 5 dashboard, frontend, responsive bootstrap 5 admin template, Matrix admin lite design, Matrix admin lite dashboard bootstrap 5 dashboard template">
    <meta name="description"
        content="Matrix Admin Lite Free Version is powerful and clean admin dashboard template, inpired from Bootstrap Framework">
    <meta name="robots" content="noindex,nofollow">
    <title>Invoice | <?= $data_invoice["full_name"] ?></title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/mercure.png">
    <!-- Custom CSS -->
    <link href="dist/css/style.min.css" rel="stylesheet">
    <style>
        /* Pengaturan tampilan saat dicetak */
        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm;
            }

            body {
                margin: 0 !important;
                padding: 0 !important;
                font-size: 11px !important;
                color: #000 !important;
            }

            .container-fluid {
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .printableArea {
                width: 100% !important;
                padding: 15px !important;
                margin: 0 !important;
                box-shadow: none !important;
                border: none !important;
            }

            h3 {
                font-size: 18px !important;
                margin-bottom: 8px !important;
            }

            h4 {
                font-size: 14px !important;
            }

            p {
                font-size: 10px !important;
                margin-bottom: 5px !important;
            }

            address {
                margin-bottom: 10px !important;
            }

            .table {
                font-size: 10px !important;
                margin-top: 10px !important;
            }

            .table th,
            .table td {
                padding: 6px !important;
            }

            .mt-5 {
                margin-top: 15px !important;
            }

            .mt-4 {
                margin-top: 10px !important;
            }

            /* Sembunyikan tombol ketika dicetak */
            .no-print {
                display: none !important;
            }
        }
    </style>
    </style>
</head>

<body onload="window.print()">
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-body printableArea">
                    <h3><b>INVOICE</b> <span class="pull-right"><?= $data_invoice["reservation_id"] ?></span></h3>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="pull-left">
                                <address>
                                    <h3> &nbsp;<b class="text-danger">Mercure Tangerang Centre Hotel</b></h3>
                                    <p class="text-muted ms-1">Jl. MH. Thamrin No 5,
                                        <br /> RT.001/RW.001, Cikokol,
                                        <br /> Kec. Tangerang, Kota Tangerang,
                                        <br /> Banten 15117
                                    </p>
                                </address>
                            </div>
                            <div class="pull-right text-end">
                                <address>
                                    <h3>To,</h3>
                                    <h4 class="font-bold"><?= $data_invoice["full_name"] ?>,</h4>
                                    <p class="mt-4"><b>Booking Date :</b> <i class="fa fa-calendar"></i> <?= $data_invoice["booking_date"] ?></p>
                                    <p><b>Check-In Date :</b> <i class="fa fa-calendar"></i> <?= $data_invoice["check_in"] ?></p>
                                    <p><b>Check-Out Date :</b> <i class="fa fa-calendar"></i> <?= $data_invoice["check_out"] ?></p>
                                </address>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive mt-5" style="clear: both;">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th>Rincian Pemesanan</th>
                                            <th class="text-end"></th>
                                            <th class="text-end"></th>
                                            <th class="text-end"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-center">1</td>
                                            <td>Nama Properti</td>
                                            <td class="text-end"></td>
                                            <td class="text-end"> Mercure Tangerang Centre Hotel </td>
                                            <td class="text-end"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">2</td>
                                            <td>Nomor Pemesanan</td>
                                            <td class="text-end"></td>
                                            <td class="text-end"> <?= $data_invoice["reservation_id"] ?> </td>
                                            <td class="text-end"></td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">3</td>
                                            <td>Check-In</td>
                                            <td class="text-end"> </td>
                                            <td class="text-end"> <?= $data_invoice["check_in"] ?> </td>
                                            <td class="text-end"> </td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">4</td>
                                            <td>Check Out</td>
                                            <td class="text-end"> </td>
                                            <td class="text-end"> <?= $data_invoice["check_out"] ?> </td>
                                            <td class="text-end"> </td>
                                        </tr>
                                        <tr>
                                            <td class="text-center">5</td>
                                            <td>Harga Per Malam</td>
                                            <td class="text-end"> </td>
                                            <td class="text-end"> Rp.<?= number_format($data_invoice["price_per_night"]) ?> </td>
                                            <td class="text-end"> </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="pull-right mt-4 text-end">
                                <p>Metode Pembayaran : <?= strtoupper($data_invoice["payment_method"]) ?></p>
                                <p>Jumlah Pembayaran : Rp.<?= number_format($paid) ?></p>
                                <p>Total Bill : Rp.<?= number_format($data_invoice["total_bill"]) ?></p>
                                <hr>
                                <?php if ($paid > $data_invoice["total_bill"]) {
                                ?>
                                    <h3><b>Uang Kembali :</b> <?= number_format($paid - $data_invoice["total_bill"]) ?></h3>
                                    <h3><b>LUNAS</h3>
                                    <?php
                                } elseif ($data_invoice["total_paid"] < $data_invoice["total_bill"]) { ?>
                                    <h3><b>Sisa Bill :</b> <?= number_format(($data_invoice["total_bill"] - $data_invoice["total_paid"])) ?></h3>
                                    <h3><b>DP</h3>
                                <?php } else {
                                ?>
                                    <h3><b>LUNAS</h3>
                                <?php
                                } ?>
                            </div>
                            <div class="clearfix"></div>
                            <hr>
                            <div class="text-end">
                                <button class="btn btn-danger text-white no-print" type="button"
                                    onclick="window.print()">
                                    Print
                                </button>
                                <a href="index.php?page=reservation" class="btn btn-primary text-white no-print">Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- End PAge Content -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Right sidebar -->
        <!-- ============================================================== -->
        <!-- .right-sidebar -->
        <!-- ============================================================== -->
        <!-- End Right sidebar -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- footer -->
    <!-- ============================================================== -->
    <?php include "../app/layouts/footer.php" ?>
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
    <script src="assets/libs/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <!-- slimscrollbar scrollbar JavaScript -->
    <script src="assets/libs/perfect-scrollbar/dist/perfect-scrollbar.jquery.min.js"></script>
    <script src="assets/extra-libs/sparkline/sparkline.js"></script>
    <!--Wave Effects -->
    <script src="dist/js/waves.js"></script>
    <!--Menu sidebar -->
    <script src="dist/js/sidebarmenu.js"></script>
    <!--Custom JavaScript -->
    <script src="dist/js/custom.min.js"></script>
</body>

</html>