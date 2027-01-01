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
            text: '<?= $_SESSION["message"] ?>',
            confirmButtonText: 'Woke boss!'
        });
    </script>
    <?php
    unset($_SESSION["message"]);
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
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Daftar Reservasi</h5>

                        <a href="index.php?page=add-reservation" class="btn btn-info rounded-pill">
                            <i class="fas fa-plus"></i> Reservasi Baru
                        </a>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input
                                type="text"
                                id="search_reservation"
                                class="form-control"
                                placeholder="Cari nomor identitas, nama, kamar...">
                        </div>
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
                                        <th>Ubah Status</th>
                                        <th>Opsi</th>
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
                                                <span class="badge bg-<?= $row["badge"] ?>"><?= $row["payment_status"] ?></span>
                                                <?= $row["payment_status"] != "Lunas" ? "<a class='badge bg-primary' href='index.php?page=add-payment'>Bayar Di Sini!</a>" : "" ?>
                                            </td>
                                            <td><?= date("Y-m-d", strtotime($row["booking_date"])) ?></td>
                                            <td><?= $row["check_in"] ?></td>
                                            <td><?= $row["check_out"] ?></td>
                                            <td>
                                                <span class="badge bg-<?= $row["badge_status"] ?>"><?= htmlspecialchars($row["reservation_status"]) ?></span>
                                            </td>
                                            <td>
                                                <?php
                                                if ($row["reservation_status"] == "booked") {
                                                ?>
                                                    <form action="index.php?page=check-in" method="POST" class="m-0">
                                                        <input type="hidden" name="reservation_id" value="<?= $row['reservation_id'] ?>">
                                                        <input type="hidden" name="status" value="checked_in">
                                                        <button type="submit" class="btn btn-secondary btn-sm w-100">Check In</button>
                                                    </form>
                                                    <form action="index.php?page=cancelled" method="POST" class="m-0">
                                                        <input type="hidden" name="reservation_id" value="<?= $row['reservation_id'] ?>">
                                                        <input type="hidden" name="status" value="cancelled">
                                                        <button type="submit" class="btn btn-danger btn-sm w-100 mt-2">Cancel</button>
                                                    </form>
                                                <?php
                                                } elseif ($row["reservation_status"] == "checked_in") {
                                                ?>
                                                    <form action="index.php?page=check-out" id="formCheckOut" method="POST" class="m-0">
                                                        <input type="hidden" name="reservation_id" value="<?= $row['reservation_id'] ?>">
                                                        <input type="hidden" name="status" value="checked_out">
                                                        <button type="button" class="btn btn-dark btn-sm w-100" onclick="alertCheckOut()">Check Out</button>
                                                    </form>
                                                <?php
                                                } else {
                                                ?>
                                                    <span class="badge bg-success">Reservasi Selesai</span>
                                                <?php
                                                }
                                                ?>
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
        </div>
    </div>
    <?php include "../app/layouts/footer.php"; ?>
</div>
<script>
    const searchInput = document.getElementById("search_reservation");
    const table = document.getElementById("zero_config");

    searchInput.addEventListener("input", function() {

        const keyword = this.value.toLowerCase();

        const rows = table.querySelectorAll("tbody tr");

        rows.forEach(row => {

            const data = row.textContent.toLowerCase();

            if (data.includes(keyword)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }

        });

    });

    function alertCheckOut() {
        Swal.fire({
            icon: "warning",
            title: "Konfirmasi Check-Out Awal",
            text: "Tanggal check-out belum sesuai jadwal. Apakah Anda yakin ingin tetap melanjutkan proses check-out?",
            showCancelButton: true,
            confirmButtonText: "Oke",
            cancelButtonText: "Tidak",
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33"
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById("formCheckOut").submit();
            }
        });
    }
</script>