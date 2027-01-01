<?php

$data_payment = $data_payment ?? [];

?>

<?php include "../app/layouts/navbar.php"; ?>
<?php include "../app/layouts/sidebar.php"; ?>
<?php if (isset($_SESSION["status"])) { ?>

    <script>
        Swal.fire({

            icon: '<?= $_SESSION["status"] ?>',
            title: '<?= $_SESSION["status"] === "success" ? "Berhasil" : "Gagal" ?>',
            text: '<?= $_SESSION["message"] ?>',
            confirmButtonText: 'oke'
        });
    </script>

    <?php
    // Hapus session setelah ditampilkan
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
                        <h4 class="page-title mb-0">
                            Daftar Pembayaran
                        </h4>

                        <small class="text-muted">
                            Melihat Pembayaran secara Real Time
                        </small>
                    </div>

                    <div class="ms-auto text-start">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="#">Home</a>
                                </li>

                                <li class="breadcrumb-item active"
                                    aria-current="page">
                                    Daftar Pembayaran
                                </li>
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
                        <h5 class="card-title mb-0">Tabel Pembayaran</h5>
                        <a href="index.php?page=add-payment" class="btn btn-info rounded-pill">
                            <i class="fas fa-plus"></i> Pembayaran Baru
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
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nomor Reservasi</th>
                                    <th>Nama Tamu</th>
                                    <th>Nomor Kamar</th>
                                    <th>Kasir</th>
                                    <th>Tanggal Bayar</th>
                                    <th>Metode Bayar</th>
                                    <th>Jumlah</th>
                                    <th>Opsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $n = 1;
                                foreach ($data_payment as $row) { ?>
                                    <tr>
                                        <td><?= $n++ ?></td>
                                        <td>RES-<?= $row["reservation_id"] ?></td>
                                        <td><?= $row["guest_name"] ?></td>
                                        <td><?= $row["room_number"] ?></td>
                                        <td><?= $row["cashier_name"] ?></td>
                                        <td><?= date("Y-m-d", strtotime($row["payment_date"])) ?></td>
                                        <td><?= $row["payment_method"] ?></td>
                                        <td>Rp.<?= number_format($row["amount"]) ?></td>
                                        <td>
                                            <div class="d-grid gap-2" style="width: fit-content;">
                                                <a href="index.php?page=edit-payment&payment_id=<?= $row['payment_id'] ?>" class="btn btn-info w-100">
                                                    Edit
                                                </a>

                                                <form action="index.php?page=delete-payment" method="POST" class="m-0">
                                                    <input type="hidden" name="payment_id" value="<?= $row['payment_id'] ?>">
                                                    <button type="submit" class="btn btn-warning w-100">Delete</button>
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
</script>