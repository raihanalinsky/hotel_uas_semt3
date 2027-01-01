<?php

$data = $data ?? [];
?>


<!DOCTYPE html>
<html dir="ltr" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>My Profile | Mercure Tangerang Centre</title>

    <link rel="icon" type="image/png" href="assets/images/mercure.png">
    <link href="dist/css/style.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@latest/css/materialdesignicons.min.css">
    <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            margin: 0;
            background-color: #f6f9fc;
        }

        /* NAVBAR KHUSUS MY PROFILE */
        .profile-navbar {
            position: relative !important;
            width: 100% !important;
            height: 65px;
            left: 0 !important;
            right: 0 !important;
            z-index: 1000;
        }

        .profile-navbar .navbar {
            min-height: 65px;
            padding: 0 25px;
        }

        .profile-navbar .navbar-header {
            width: auto !important;
            min-width: auto !important;
            max-width: none !important;
            flex: 0 0 auto;
        }

        .profile-navbar .navbar-collapse {
            display: flex !important;
            flex-basis: auto;
            justify-content: flex-end;
        }

        .profile-navbar .navbar-nav {
            margin-left: auto;
        }

        /* FULL WIDTH CONTENT */
        .profile-content {
            width: 100% !important;
            min-height: calc(100vh - 65px);
            margin: 0 !important;
            padding: 30px;
        }

        .profile-image {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 4px solid #edf2f6;
        }

        .profile-info-icon {
            width: 25px;
            display: inline-block;
        }

        .profile-field {
            background-color: #f8f9fa;
        }

        .profile-card {
            height: 100%;
        }

        .profile-navbar {
            background-color: #000000 !important;
        }

        .profile-navbar .navbar {
            background-color: #000000 !important;
        }

        .profile-navbar .navbar-header {
            background-color: #000000 !important;
        }

        @media (max-width: 767.98px) {
            .profile-navbar .navbar {
                padding: 0 12px;
            }

            .profile-content {
                padding: 20px 12px;
            }
        }
    </style>
</head>

<body>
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

    <!-- NAVBAR -->
    <header class="topbar profile-navbar" data-navbarbg="skin5">

        <nav class="navbar top-navbar navbar-expand-md navbar-dark">

            <!-- LOGO MERCURE -->
            <div class="navbar-header" data-logobg="skin5">

                <a class="navbar-brand" href="index.php?page=dashboard">

                    <b class="logo-icon ps-2">
                        <i class="mdi mdi-hotel text-white font-20"></i>
                    </b>

                    <span class="logo-text ms-2">
                        <span class="d-block fw-bold text-white"
                            style="font-size: 12px; line-height: 1.15;">
                            MERCURE HOTEL
                        </span>

                        <span class="d-block text-light"
                            style="font-size: 10px; line-height: 1.15; letter-spacing: 0.3px;">
                            Tangerang Centre
                        </span>
                    </span>

                </a>

            </div>
            <!-- END LOGO -->


            <!-- PROFILE DROPDOWN -->
            <div class="navbar-collapse show">

                <ul class="navbar-nav">

                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle text-muted waves-effect waves-dark pro-pic"
                            href="#"
                            id="navbarDropdown"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <img src="assets/images/users/1.jpg"
                                alt="user"
                                class="rounded-circle"
                                width="31">

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end user-dd animated"
                            aria-labelledby="navbarDropdown">

                            <h3 class="dropdown-item">
                                Hai, <?php echo $_SESSION["full_name"]; ?>
                            </h3>

                            <a class="dropdown-item"
                                href="index.php?page=my-profile">
                                <i class="ti-user me-1 ms-1"></i>
                                My Profile
                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item"
                                href="index.php?page=logout">
                                <i class="fa fa-power-off me-1 ms-1"></i>
                                Logout
                            </a>

                        </ul>

                    </li>

                </ul>

            </div>
            <!-- END PROFILE DROPDOWN -->

        </nav>

    </header>
    <!-- END NAVBAR -->


    <!-- FULL WIDTH PROFILE CONTENT -->
    <main class="profile-content">

        <!-- PAGE HEADER -->
        <div class="row">
            <div class="col-12">

                <h3 class="page-title text-dark fw-bold">
                    My Profile
                </h3>

                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="index.php?page=dashboard">
                            Dashboard
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        My Profile
                    </li>
                </ol>

            </div>
        </div>


        <!-- PROFILE CONTENT -->
        <div class="row mt-4">

            <!-- PROFILE CARD -->
            <div class="col-lg-4 col-md-5 mb-4">

                <div class="card shadow-sm profile-card">

                    <div class="card-body text-center p-4">

                        <div class="mb-3">
                            <img src="assets/images/users/1.jpg"
                                alt="Profile Picture"
                                class="rounded-circle profile-image">
                        </div>

                        <h4 class="fw-bold mb-1">
                            <?= $data["full_name"] ?>
                        </h4>

                        <p class="text-muted mb-2">
                            @<?= $data["username"] ?>
                        </p>

                        <!-- <form action="index.php?page=my-profile" method="POST">
                            <input type="hidden" name="username" id="username" value="<?= $data["username"] ?>">
                            <button class="btn btn-info">Edit Profile</button>
                        </form> -->

                        <a href="index.php?page=edit-profile&username=<?= $data["username"] ?>" class="btn btn-info">Edit Profile</a>

                        <hr class="my-4">

                        <div class="text-start">

                            <div class="mb-3">
                                <i class="mdi mdi-email-outline text-primary me-2 profile-info-icon"></i>
                                admin@mercuretangerang.com
                            </div>

                            <div class="mb-3">
                                <i class="mdi mdi-phone-outline text-primary me-2 profile-info-icon"></i>
                                +62 812-3456-7890
                            </div>

                            <div>
                                <i class="mdi mdi-map-marker-outline text-primary me-2 profile-info-icon"></i>
                                Tangerang, Indonesia
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- PERSONAL INFORMATION -->
            <div class="col-lg-8 col-md-7 mb-4">

                <div class="card shadow-sm profile-card">

                    <div class="card-body p-4">

                        <h4 class="card-title fw-bold mb-1">
                            Personal Information
                        </h4>

                        <p class="text-muted mb-4">
                            Your personal account information.
                        </p>

                        <div class="row">

                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted">Full Name</label>
                                <input type="text" class="form-control profile-field"
                                    value="<?= $data["full_name"] ?>" readonly>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted">Username</label>
                                <input type="text" class="form-control profile-field"
                                    value="<?= $data["username"] ?>" readonly>
                            </div>

                            <!-- <div class="col-md-6 mb-4">
                                <label class="form-label text-muted">Email Address</label>
                                <input type="email" class="form-control profile-field"
                                    value="<?= $data["email"] ?>" readonly>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted">Phone Number</label>
                                <input type="text" class="form-control profile-field"
                                    value="<?= $data["phone"] ?>" readonly>
                            </div> -->

                            <div class="col-md-6 mb-4">
                                <label class="form-label text-muted">Role</label>
                                <input type="text" class="form-control profile-field"
                                    value="<?= $data["role"] ?>" readonly>
                            </div>

                            <!-- <div class="col-md-6 mb-4">
                                <label class="form-label text-muted">Created At</label>
                                <input type="text" class="form-control profile-field"
                                    value="<?= $data["created_at"] ?>" readonly>
                            </div> -->

                            <!-- <div class="col-12 mb-3">
                                <label class="form-label text-muted">Address</label>
                                <textarea class="form-control profile-field"
                                    rows="3" readonly><?= $data["address"] ?></textarea>
                            </div> -->

                        </div>

                        <hr class="my-4">

                        <!-- ACCOUNT INFORMATION -->
                        <h5 class="fw-bold mb-3">
                            Account Information
                        </h5>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <small class="text-muted d-block mb-1">
                                    Account Created
                                </small>

                                <span>
                                    <i class="mdi mdi-calendar-blank-outline text-primary me-1"></i>
                                    <?= $data["created_at"] ?>
                                </span>
                            </div>

                            <!-- <div class="col-md-6 mb-3">
                                <small class="text-muted d-block mb-1">
                                    Last Login
                                </small>

                                <span>
                                    <i class="mdi mdi-clock-outline text-primary me-1"></i>
                                    09 December 2026
                                </span>
                            </div> -->

                        </div>

                    </div>

                </div>

            </div>

        </div>
        <!-- END PROFILE CONTENT -->

    </main>
    <!-- END FULL WIDTH PROFILE CONTENT -->


    <!-- FOOTER -->
    <?php include "../app/layouts/footer.php"; ?>


    <!-- SCRIPTS -->
    <script src="assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="dist/js/custom.min.js"></script>

</body>

</html>