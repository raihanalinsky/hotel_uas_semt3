<?php

/**
 * @var mixed $data
 */

include "../app/layouts/navbar.php"; ?>

<body>
    <?php if (isset($_SESSION["status"])) { ?>

        <script>
            Swal.fire({

                icon: '<?= $_SESSION["status"] ?>',
                title: '<?= $_SESSION["status"] === "success" ? "Berhasil menambah data" : "Gagal menambah data" ?>',
                text: '<?= $_SESSION["message_room"] ?>',
                confirmButtonText: 'Woke boss!'
            });
        </script>

        <?php
        // Hapus session setelah ditampilkan
        unset($_SESSION["message_room"]);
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

        <!-- Container Fluid -->
        <div class="container-fluid">

            <!-- Breadcrumb -->
            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-12 d-flex no-block align-items-center">

                        <div>
                            <h4 class="page-title mb-0">
                                Tambah Kamar
                            </h4>

                            <small class="text-muted">
                                Membuat Kamar secara Real Time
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
                                        Tambah Kamar
                                    </li>
                                </ol>
                            </nav>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Form Kategori Kamar -->
            <div class="row">

                <div class="col-md-12 p-4">

                    <div class="card">

                        <!-- Header Card -->
                        <div class="card-body">
                            <a href="index.php?page=category-room" class="btn btn-info">
                                Daftar Kategori Kamar
                            </a>
                            <a href="index.php?page=add-category-room" class="btn btn-info">
                                Tambah Kategori Kamar
                            </a>
                            <a href="index.php?page=rooms" class="btn btn-info">
                                Daftar Kamar
                            </a>
                            <a href="index.php?page=add-room" class="btn btn-secondary">
                                Tambah Kamar
                            </a>
                        </div>

                        <div class="border"></div>

                        <!-- Form -->
                        <div class="card-body">

                            <form method="POST"
                                action="index.php?page=add-room">

                                <div class="form-group">
                                    <label for="type_name">
                                        Tipe Kamar
                                    </label>

                                    <select name="room_type_id" id="room_type_id" class="form-control">
                                        <option disabled selected>Pilih tipe kamar</option>
                                        <?php
                                        if (!empty($data)) { ?>
                                            <?php foreach ($data as $row) { ?>
                                                <option value="<?= $row["room_type_id"] ?>"><?= $row["type_name"] ?></option>
                                            <?php } ?>
                                        <?php } else {
                                        ?>
                                            <option value="" disabled>Tidak ada Data
                                            </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="room_number">
                                        Nomor Kamar
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="room_number"
                                        name="room_number"
                                        placeholder="Masukkan Nomor Kamar">
                                </div>

                                <div class="form-group">
                                    <label for="floor">
                                        Lantai
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="floor"
                                        name="floor"
                                        placeholder="Masukkan Lantai Kamar">
                                </div>

                                <div class="form-group">
                                    <label for="room_status">
                                        Room Status
                                    </label>

                                    <select name="room_status" id="room_status" class="form-control">
                                        <option value="" disabled selected>Pilih Status</option>
                                        <option value="AVAILABLE">Tersedia</option>
                                        <option value="OCCUPIED">Terisi</option>
                                        <option value="MAINTENANCE">Perbaikan</option>
                                    </select>
                                </div>

                                <button type="submit"
                                    class="btn btn-primary me-2">
                                    Submit
                                </button>

                                <button type="reset"
                                    class="btn btn-warning">
                                    Batal
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Footer -->
            <?php include "../app/layouts/footer.php"; ?>

        </div>
        <!-- End Container Fluid -->

    </div>
    <!-- End Page Wrapper -->

    <!-- End Main Wrapper -->
    </div>
</body>

</html>