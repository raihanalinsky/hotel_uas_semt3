<?php

/**
 * @var mixed $all_rooms
 */

?>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Kamar | Mercure Centre</title>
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
                            <h5 class="card-title mb-0">Daftar Kamar</h5>
                        </div>
                        <div class="table-responsive">
                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Tipe</th>
                                        <th>Nomor Ruangan</th>
                                        <th>Lantai Kamar</th>
                                        <th>Status Kamar</th>
                                        <th>Harga Permalam</th>
                                        <th>Kapasitas</th>
                                        <th>Deskripsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $n = 1;
                                    foreach ($all_rooms as $row) { ?>
                                        <tr>
                                            <td><?= $n++ ?></td>
                                            <td><?= $row["type_name"] ?></td>
                                            <td><?= $row["room_number"] ?></td>
                                            <td><?= $row["floor"] ?></td>
                                            <td><?= $row["room_status"] ?></td>
                                            <td>Rp.<?= number_format($row["price_per_night"]) ?></td>
                                            <td><?= $row["capacity"] ?></td>
                                            <td><?= $row["description"] ?></td>

                                        </tr>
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