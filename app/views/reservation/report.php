<?php
$all_reservation = $all_reservation ?? [];
?>


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Pembayaran | Mercure Centre</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="4x4" href="assets/images/mercure.png">
    <!-- Custom CSS -->
    <link href="assets/libs/flot/css/float-chart.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="dist/css/style.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@latest/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="dist/css/report.css">
</head>

<body onload="window.print()">

    <div class="page-wrapper">
        <div class="container-fluid">
            <div class="col-md-12 p-2">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Daftar Reservasi</h5>
                        </div>
                        <div class="table-responsive">
                            <table id="zero_config" class="table table-striped table-bordered">
                                <?php
                                if (!empty($all_reservation)) {
                                ?>
                                    <thead>
                                        <tr>
                                            <th>No Reservasi</th>
                                            <th>Nomor Identitas</th>
                                            <th>Nama</th>
                                            <th>No Hp</th>
                                            <th>Admin</th>
                                            <th>Nomor Kamar</th>
                                            <th>Jumlah Tamu</th>
                                            <th>Harga Permalam</th>
                                            <th>Total Tagihan</th>
                                            <th>Status Bayar</th>
                                            <th>Tanggal Booking</th>
                                            <th>Tanggal Cek In</th>
                                            <th>Tanggal Cek Out</th>
                                            <th>Status Reservasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        foreach ($all_reservation as $row) { ?>
                                            <tr>
                                                <td>RES-<?= htmlspecialchars($row["reservation_id"]) ?></td>
                                                <td><?= htmlspecialchars($row["identity_number"]) ?></td>
                                                <td><?= htmlspecialchars($row["full_name"]) ?></td>
                                                <td><?= htmlspecialchars($row["phone"]) ?></td>
                                                <td><?= htmlspecialchars($row["nama_admin"]) ?></td>
                                                <td><?= htmlspecialchars($row["room_number"]) ?></td>
                                                <td><?= $row["guest_count"] ?></td>
                                                <td>Rp.<?= number_format($row["price_per_night"], 0, ',', '.') ?></td>
                                                <td>Rp.<?= number_format($row["total_bill"], 0, ',', '.') ?></td>
                                                <td>
                                                    <?= $row["payment_status"] ?>
                                                </td>
                                                <td><?= date("Y-m-d", strtotime($row["booking_date"])) ?></td>
                                                <td><?= $row["check_in"] ?></td>
                                                <td><?= $row["check_out"] ?></td>
                                                <td>
                                                    <?= htmlspecialchars($row["reservation_status"]) ?>
                                                </td>
                                            </tr>
                                        <?php }
                                    } else {
                                        ?>
                                        <div class="text-center">

                                            <h4>Tidak Ada Data Reservasi</h4>
                                        </div>
                                    <?php } ?>
                                    </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <a href="index.php?page=dashboard" class="btn btn-info rounded-pill no-print">Kembali</a>
            </div>
        </div>
        <?php include "../app/layouts/footer.php"; ?>
    </div>
</body>