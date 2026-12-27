<?php

// Helper untuk mengamankan output HTML
$e = static fn($value) => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

// Data invoice
$data_invoice = $data_invoice ?? [];

// Pengolahan pembayaran
$total_bill = (float) ($data_invoice["total_bill"] ?? 0);

// Prioritaskan total pembayaran dari database.
// Session digunakan sebagai fallback jika total_paid tidak tersedia.
$paid = (float) (
    $data_invoice["total_paid"]
    ?? $_SESSION["paid"]
    ?? 0
);

// Perhitungan tagihan
$remaining = max(0, $total_bill - $paid);
$change = max(0, $paid - $total_bill);

// Status pembayaran
if ($paid <= 0) {
    $payment_status = "BELUM BAYAR";
} elseif ($remaining > 0) {
    $payment_status = "BELUM LUNAS";
} else {
    $payment_status = "LUNAS";
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Invoice | <?= $e($data_invoice["full_name"] ?? "Tamu") ?></title>

    <link rel="icon" type="image/png" href="assets/images/mercure.png">
    <link href="dist/css/style.min.css" rel="stylesheet">

    <style>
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
                margin: 0 !important;
                padding: 0 !important;
            }

            .printableArea {
                width: 100% !important;
                margin: 0 !important;
                padding: 15px !important;
                border: none !important;
                box-shadow: none !important;
            }

            h3 {
                font-size: 18px !important;
            }

            h4 {
                font-size: 14px !important;
            }

            p {
                font-size: 10px !important;
                margin-bottom: 5px !important;
            }

            .table {
                font-size: 10px !important;
                margin-top: 10px !important;
            }

            .table th,
            .table td {
                padding: 6px !important;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body onload="window.print()">

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">

                <div class="card card-body printableArea">

                    <!-- Header Invoice -->
                    <h3>
                        <b>INVOICE</b>
                        <span class="pull-right">
                            RES-<?= $e($data_invoice["reservation_id"] ?? "-") ?>
                        </span>
                    </h3>

                    <hr>

                    <div class="row">

                        <!-- Informasi Hotel -->
                        <div class="col-md-6">
                            <address>
                                <h3>
                                    <b class="text-danger">
                                        Mercure Tangerang Centre Hotel
                                    </b>
                                </h3>

                                <p class="text-muted">
                                    Jl. MH. Thamrin No 5,
                                    <br>
                                    RT.001/RW.001, Cikokol,
                                    <br>
                                    Kec. Tangerang, Kota Tangerang,
                                    <br>
                                    Banten 15117
                                </p>
                            </address>
                        </div>

                        <!-- Informasi Tamu -->
                        <div class="col-md-6 text-end">
                            <address>
                                <h3>To,</h3>

                                <h4 class="font-bold">
                                    <?= $e($data_invoice["full_name"] ?? "-") ?>
                                </h4>

                                <p>
                                    <b>Booking Date:</b>
                                    <?= $e($data_invoice["booking_date"] ?? "-") ?>
                                </p>

                                <p>
                                    <b>Check-In:</b>
                                    <?= $e($data_invoice["check_in"] ?? "-") ?>
                                </p>

                                <p>
                                    <b>Check-Out:</b>
                                    <?= $e($data_invoice["check_out"] ?? "-") ?>
                                </p>
                            </address>
                        </div>

                        <!-- Rincian Reservasi -->
                        <div class="col-md-12 mt-4">

                            <h4>Rincian Pemesanan</h4>

                            <div class="table-responsive">
                                <table class="table table-bordered">

                                    <thead>
                                        <tr>
                                            <th width="8%">No.</th>
                                            <th>Deskripsi</th>
                                            <th class="text-end">Informasi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Nama Properti</td>
                                            <td class="text-end">
                                                Mercure Tangerang Centre Hotel
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>2</td>
                                            <td>Nomor Pemesanan</td>
                                            <td class="text-end">
                                                RES-<?= $e($data_invoice["reservation_id"] ?? "-") ?>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>3</td>
                                            <td>Check-In</td>
                                            <td class="text-end">
                                                <?= $e($data_invoice["check_in"] ?? "-") ?>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>4</td>
                                            <td>Check-Out</td>
                                            <td class="text-end">
                                                <?= $e($data_invoice["check_out"] ?? "-") ?>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>5</td>
                                            <td>Harga Per Malam</td>
                                            <td class="text-end">
                                                Rp<?= number_format(
                                                        (float) ($data_invoice["price_per_night"] ?? 0),
                                                        0,
                                                        ',',
                                                        '.'
                                                    ) ?>
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>
                            </div>
                        </div>

                        <!-- Rincian Pembayaran -->
                        <div class="col-md-12 mt-4">

                            <div class="text-end">

                                <p>
                                    <b>Metode Pembayaran:</b>
                                    <?= $e(strtoupper(
                                        $data_invoice["payment_method"] ?? "-"
                                    )) ?>
                                </p>

                                <p>
                                    <b>Jumlah Pembayaran:</b>
                                    Rp<?= number_format($paid, 0, ',', '.') ?>
                                </p>

                                <p>
                                    <b>Total Tagihan:</b>
                                    Rp<?= number_format($total_bill, 0, ',', '.') ?>
                                </p>

                                <hr>

                                <?php if ($payment_status === "BELUM BAYAR"): ?>

                                    <h3>
                                        <b>BELUM BAYAR</b>
                                    </h3>

                                <?php elseif ($remaining > 0): ?>

                                    <h3>
                                        <b>Sisa Tagihan:</b>
                                        Rp<?= number_format($remaining, 0, ',', '.') ?>
                                    </h3>

                                    <h4>
                                        <b>BELUM LUNAS</b>
                                    </h4>

                                <?php else: ?>

                                    <?php if ($change > 0): ?>
                                        <h3>
                                            <b>Uang Kembali:</b>
                                            Rp<?= number_format($change, 0, ',', '.') ?>
                                        </h3>
                                    <?php endif; ?>

                                    <h3>
                                        <b>LUNAS</b>
                                    </h3>

                                <?php endif; ?>

                            </div>

                            <hr>

                            <!-- Tombol -->
                            <div class="text-end no-print">

                                <button
                                    class="btn btn-danger text-white"
                                    type="button"
                                    onclick="window.print()">
                                    Print
                                </button>

                                <a
                                    href="index.php?page=reservation"
                                    class="btn btn-primary text-white">
                                    Kembali
                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>

</body>

</html>