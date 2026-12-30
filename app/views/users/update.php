<?php

$data_user = $data_user ?? [];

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
                                Edit User
                            </h4>

                            <small class="text-muted">
                                Edit User secara Real Time
                            </small>
                        </div>

                        <div class="ms-auto text-start">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0">
                                    <li class="breadcrumb-item">
                                        <a href="#">Home</a>
                                    </li>

                                    <li class="breadcrumb-item"
                                        aria-current="page">
                                        <a href="index.php?page=users">
                                            Daftar Users
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item active"
                                        aria-current="page">
                                        Edit User
                                    </li>
                                </ol>
                            </nav>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Form Kategori User -->
            <div class="row">

                <div class="col-md-12 p-4">

                    <div class="card">
                        <!-- Form -->
                        <div class="card-body">

                            <form method="POST"
                                action="index.php?page=edit-user">
                                <input type="hidden" id="name" name="user_id" value="<?= !empty($data_user) ? $data_user["user_id"] : "" ?>">


                                <div class="form-group">
                                    <label for="name">
                                        Nama Lengkap User
                                    </label>

                                    <input type="text" id="name" name="full_name" class="form-control" placeholder="Masukkan nama lengkap user" value="<?= !empty($data_user) ? $data_user["full_name"] : "" ?>">
                                </div>

                                <div class="form-group">
                                    <label for="username">
                                        Username
                                    </label>

                                    <input
                                        required
                                        type="text"
                                        class="form-control"
                                        id="username"
                                        name="username"
                                        placeholder="Masukkan Username"
                                        value="<?= !empty($data_user) ? $data_user["username"] : "" ?>">
                                </div>

                                <div class="form-group">
                                    <label for="password">
                                        Password
                                    </label>

                                    <div class="input-group">

                                        <input
                                            required
                                            type="password"
                                            class="form-control"
                                            id="password"
                                            name="password"
                                            placeholder="Masukkan Password Baru"
                                            value="<?= !empty($data_user) ? $data_user["password"] : "" ?>">

                                        <button type="button" onclick="togglePassword()" class="btn btn-outline-secondary"><i class="fa-solid fa-eye" id="iconPass"></i></button>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="role">
                                        Role
                                    </label>

                                    <select name="role" id="role" class="form-control" required>
                                        <option value="" disabled selected>Pilih Role</option>
                                        <option value="admin" <?= !empty($data_user) ? ($data_user["role"] == "admin" ? "selected" : "") : "" ?>>Admin</option>
                                        <option value="receptionist" <?= !empty($data_user) ? ($data_user["role"] == "receptionist" ? "selected" : "") : "" ?>>Resepsionis</option>
                                        <option value="housekeeper" <?= !empty($data_user) ? ($data_user["role"] == "housekeeper" ? "selected" : "") : "" ?>>Housekeeper</option>
                                    </select>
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
        function cancel() {
            window.location.href = `index.php?page=users`;
        }

        function togglePassword() {
            const input = document.getElementById("password");
            const icon = document.getElementById("iconPass");
            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }
    </script>
</body>

</html>