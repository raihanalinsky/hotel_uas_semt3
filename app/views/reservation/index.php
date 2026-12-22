<?php
$all_reservation = $all_reservation ?? [];
?>

<?php include "../app/layouts/navbar.php"; ?>
<?php include "../app/layouts/sidebar.php"; ?>

<?php if (isset($_SESSION["status"])) { ?>
    <script>
        Swal.fire({
            icon: '<?= $_SESSION["status"] ?>',
            title: '<?= $_SESSION["status"] === "success" ? "Berhasil" : "Gagal" ?>',
            text: '<?= $_SESSION["message_reservation"] ?>',
            confirmButtonText: 'Woke boss!'
        });
    </script>
    <?php
    unset($_SESSION["message_reservation"]);
    unset($_SESSION["status"]);
    ?>
<?php } ?>

<div class="preloader">
    <div class="lds-ripple">
        <div class="lds-pos"></div>
        <div class="lds-pos"></div>
    </div>
</div>

<div class="page-wrapper">
    <div class="container-fluid">
        <div class="page-breadcrumb">
            <div class="row">
                <div class="col-12 d-flex no-block align-items-center">
                    <div>
                        <h4 class="page-title mb-0">Daftar Reservasi</h4>
                        <small class="text-muted">Melihat Data Reservasi dan Status Pembayaran</small>
                    </div>
                    <div class="ms-auto text-start">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Daftar Reservasi</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12 p-2">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Data Reservasi Tamu</h5>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>No Hp</th>
                                    <th>Alamat</th>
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
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $n = 1;
                                foreach ($all_reservation as $row) { ?>
                                    <tr>
                                        <td><?= $n++ ?></td>
                                        <td><?= htmlspecialchars($row["full_name"]) ?></td>
                                        <td><?= htmlspecialchars($row["email"]) ?></td>
                                        <td><?= htmlspecialchars($row["phone"]) ?></td>
                                        <td><?= htmlspecialchars($row["address"]) ?></td>
                                        <td><?= htmlspecialchars($row["nama_admin"]) ?></td>
                                        <td><?= htmlspecialchars($row["room_number"]) ?></td>
                                        <td><?= $row["guest_count"] ?></td>
                                        <td>Rp.<?= number_format($row["price_per_night"], 0, ',', '.') ?></td>
                                        <td>Rp.<?= number_format($row["total_bill"], 0, ',', '.') ?></td>
                                        <td>
                                            <?php if ($row['total_paid'] >= $row['total_bill'] && $row['total_bill'] > 0): ?>
                                                <span class="badge bg-success">Lunas</span>
                                            <?php elseif ($row['total_paid'] > 0): ?>
                                                <span class="badge bg-warning text-dark">
                                                    DP (Kurang Rp.<?= number_format($row['total_bill'] - $row['total_paid'], 0, ',', '.') ?>)
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Belum Bayar</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date("Y-m-d", strtotime($row["booking_date"])) ?></td>
                                        <td><?= $row["check_in"] ?></td>
                                        <td><?= $row["check_out"] ?></td>
                                        <td>
                                            <span class="badge bg-primary"><?= htmlspecialchars($row["reservation_status"]) ?></span>
                                        </td>
                                        <td>
                                            <div class="d-grid gap-2" style="width: fit-content;">
                                                <a href="index.php?page=edit-reservation&reservation_id=<?= $row['reservation_id'] ?>" class="btn btn-info btn-sm w-100">
                                                    Edit
                                                </a>

                                                <form action="index.php?page=delete-reservation" method="POST" class="m-0">
                                                    <input type="hidden" name="reservation_id" value="<?= $row['reservation_id'] ?>">
                                                    <button type="submit" class="btn btn-warning btn-sm w-100" onclick="return confirm('Yakin hapus reservasi ini?')">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include "../app/layouts/footer.php"; ?>
</div>
