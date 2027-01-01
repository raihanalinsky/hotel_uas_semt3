<?php

$data_guests = $data_guests ?? [];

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
                            <h5 class="card-title mb-0">Daftar Tamu</h5>
                        </div>
                        <div class="table-responsive">
                            <table id="zero_config" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Tipe Identitas</th>
                                        <th>Nomor Identitas</th>
                                        <th>Email</th>
                                        <th>No HP</th>
                                        <th>Alamat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1;
                                    foreach ($data_guests as $row) { ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= $row["full_name"] ?></td>
                                            <td><?= $row["identity_type"] ?></td>
                                            <td><?= $row["identity_number"] ?></td>
                                            <td><?= $row["email"] ?></td>
                                            <td><?= $row["phone"] ?></td>
                                            <td><?= $row["address"] ?></td>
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