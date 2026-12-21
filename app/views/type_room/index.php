<?php

/**
 * @var mixed $categories
 */

?>



<?php include "../app/layouts/navbar.php"; ?>

<body>
    <?php if (isset($_SESSION["status"])) { ?>

        <script>
            Swal.fire({

                icon: '<?= $_SESSION["status"] ?>',
                title: '<?= $_SESSION["status"] === "success" ? "Berhasil" : "Gagal" ?>',
                text: '<?= $_SESSION["message_category"] ?>',
                confirmButtonText: 'Woke boss!'
            });
        </script>

        <?php
        // Hapus session setelah ditampilkan
        unset($_SESSION["message_category"]);
        unset($_SESSION["status"]);
        ?>
    <?php } ?>

    <!-- Preloader -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <!-- Sidebar -->
    <?php include "../app/layouts/sidebar.php"; ?>

    <!-- Main Wrapper -->
    <div class="page-wrapper">
        <div class="container-fluid">

            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-12 d-flex no-block align-items-center">

                        <div>
                            <h4 class="page-title mb-0">
                                Daftar Kategori Kamar
                            </h4>

                            <small class="text-muted">
                                Memuat Kategori Kamar secara Real Time
                            </small>
                        </div>

                        <div class="ms-auto text-start">

                            <nav aria-label="breadcrumb">

                                <ol class="breadcrumb mb-0">

                                    <li class="breadcrumb-item">
                                        <a href="index.php?page=dashboard">
                                            Home
                                        </a>
                                    </li>

                                    <li class="breadcrumb-item active">
                                        Daftar Tipe Kamar
                                    </li>

                                </ol>

                            </nav>

                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 p-2">
                        <div class="card">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <div class="card-body">
                                        <a href="index.php?page=category-room" class="btn btn-secondary">
                                            Daftar Kategori Kamar
                                        </a>
                                        <a href="index.php?page=add-category-room" class="btn btn-info">
                                            Tambah Kategori Kamar
                                        </a>
                                        <a href="index.php?page=rooms" class="btn btn-info">
                                            Daftar Kamar
                                        </a>
                                        <a href="index.php?page=add-room" class="btn btn-info">
                                            Tambah Kamar
                                        </a>
                                    </div>
                                    <table id="zero_config" class="table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>ID Tipe Room</th>
                                                <th>Nama Tipe</th>
                                                <th>Deskripsi</th>
                                                <th>Harga Per Malam</th>
                                                <th>Kapasitas</th>
                                                <th>Opsi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $num = 1;
                                            foreach ($categories as $row) { ?>
                                                <tr>
                                                    <td><?= $num++ ?></td>
                                                    <td><?= $row["room_type_id"] ?></td>
                                                    <td><?= $row["type_name"] ?></td>
                                                    <td><?= $row["description"] ?></td>
                                                    <td>Rp.<?= number_format($row["price_per_night"]) ?></td>
                                                    <td><?= $row["capacity"] ?></td>
                                                    <td>
                                                        <div class="d-grid gap-2" style="width: fit-content;">
                                                            <!-- Tombol Edit -->
                                                            <a href="index.php?page=edit-room-category&room_type_id=<?= $row['room_type_id'] ?>" class="btn btn-info w-100">
                                                                Edit
                                                            </a>

                                                            <!-- Tombol Delete -->
                                                            <form action="index.php?page=delete-room-category" method="POST" class="m-0">
                                                                <input type="hidden" name="room_type_id" value="<?= $row['room_type_id'] ?>">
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
            </div>
            <?php include "../app/layouts/footer.php"; ?>
        </div>
    </div>
    <!-- End Page Wrapper -->

    <!-- End Main Wrapper -->
    </div>
</body>

</html>