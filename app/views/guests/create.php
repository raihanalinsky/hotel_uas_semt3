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
                title: '<?= $_SESSION["status"] === "success" ? "Berhasil" : "Gagal" ?>',
                text: '<?= $_SESSION["message"] ?>',
                confirmButtonText: 'Woke boss!'
            });
        </script>

        <?php
        // Hapus session setelah ditampilkan
        unset($_SESSION["message"]);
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
                                Tambah Tamu
                            </h4>

                            <small class="text-muted">
                                Menambah Tamu secara Real Time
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
                                        <a href="index.php?page=guest">
                                            Daftar Tamu
                                        </a>
                                    </li>

                                    <li class="breadcrumb-item active">
                                        Tambah Tamu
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
                        <!-- <div class="card-body">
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
                        </div> -->

                        <div class="border"></div>

                        <!-- Form -->
                        <div class="card-body">

                            <form method="POST"
                                action="index.php?page=add-guest">
                                <div class="form-group">
                                    <label for="full_name">
                                        Nama Lengkap
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="full_name"
                                        name="full_name"
                                        placeholder="Masukkan Nama Lengkap">
                                </div>


                                <div class="form-group">
                                    <label for="identity_type">
                                        Tipe Identitas
                                    </label>

                                    <select name="identity_type" id="identity_type" class="form-control" required>
                                        <option disabled selected value="">Pilih Tipe Identitas</option>
                                        <option value="KTP">KTP</option>
                                        <option value="PASPORT">PASPORT</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="identity_number">
                                        Nomor Identitas
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="identity_number"
                                        name="identity_number"
                                        placeholder="Masukkan Nomor Identitas">
                                </div>

                                <div class="form-group">
                                    <label for="email">
                                        Email
                                    </label>
                                    <input
                                        required
                                        type="email"
                                        class="form-control"
                                        id="email"
                                        name="email"
                                        placeholder="Masukkan Email">

                                </div>
                                <div class="form-group">
                                    <label for="email">
                                        No Hp
                                    </label>
                                    <input
                                        required
                                        type="text"
                                        inputmode="numeric"
                                        pattern="[0-9]+"
                                        class="form-control"
                                        id="phone"
                                        name="phone"
                                        placeholder="Masukkan No Hp">

                                </div>

                                <div class="form-group">
                                    <label for="address">
                                        Alamat
                                    </label>
                                    <textarea
                                        required
                                        type="address"
                                        class="form-control"
                                        id="address"
                                        name="address"
                                        placeholder="Masukkan Alamat"></textarea>

                                </div>

                                <button type="submit"
                                    class="btn btn-primary me-2">
                                    Submit
                                </button>

                                <button type="reset"
                                    class="btn btn-warning"
                                    onclick="cancel()">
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
    <script>
        function cancel(){
            window.location.href=`index.php?page=guest`;
        }
    </script>
</body>

</html>