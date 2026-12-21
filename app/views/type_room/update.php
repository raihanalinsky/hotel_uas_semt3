<?php

/**
 *  @var mixed $data

 */

include "../app/layouts/navbar.php"; ?>

<body>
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
                                Edit Kategori Kamar
                            </h4>

                            <small class="text-muted">
                                Edit Kategori Kamar secara Real Time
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

                                    <li class="breadcrumb-item">
                                        <a href="index.php?page=category-room">
                                            Daftar Tipe Kamar
                                        </a>
                                    </li>

                                    <li class="breadcrumb-item active">
                                        Edit Tipe Kamar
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
                            <a href="index.php?page=add-room" class="btn btn-info">
                                Tambah Kamar
                            </a>
                        </div>

                        <div class="border"></div>

                        <!-- Form -->
                        <div class="card-body">

                            <form method="POST"
                                action="index.php?page=edit-room-category">

                                <input type="hidden" name="room_type_id" value="<?= $data['room_type_id'] ?>" class="form-control">

                                <div class="form-group">
                                    <label for="type_name">
                                        Nama Tipe Kamar
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="type_name"
                                        name="type_name"
                                        placeholder="Masukkan Nama Tipe Kamar"
                                        value="<?= $data['type_name'] ?>">
                                </div>

                                <div class="form-group">
                                    <label for="description">
                                        Deskripsi
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="description"
                                        name="description"
                                        placeholder="Masukkan Deskripsi"
                                        value="<?= $data['description'] ?>">
                                </div>

                                <div class="form-group">
                                    <label for="cost_per_night">
                                        Harga Permalam
                                    </label>

                                    <input
                                        required
                                        type="number"
                                        min="0"
                                        class="form-control"
                                        id="cost_per_night"
                                        name="cost_per_night"
                                        placeholder="Masukkan Nominal Permalam"
                                        value="<?= $data['price_per_night'] ?>">
                                </div>

                                <div class="form-group">
                                    <label for="capacity">
                                        Kapasitas
                                    </label>

                                    <input
                                        required
                                        type="number"
                                        min="0"
                                        class="form-control"
                                        id="capacity"
                                        name="capacity"
                                        placeholder="Masukkan Kapasitas Kamar"
                                        value="<?= $data['capacity'] ?>">
                                </div>

                                <button type="submit"
                                    class="btn btn-primary me-2">
                                    Submit
                                </button>

                                <a href="index.php?page=category-room"
                                    class="btn btn-warning">
                                    Kembali
                                </a>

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