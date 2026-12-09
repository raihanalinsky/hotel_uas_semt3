<?php
include "../app/layouts/navbar.php";

$data_guest = $data_guest ?? [];
?>

<body>

    <?php if (isset($_SESSION["status"])) { ?>
        <script>
            Swal.fire({
                icon: <?= json_encode($_SESSION["status"]) ?>,
                title: <?= json_encode($_SESSION["status"] === "success" ? "Berhasil" : "Gagal") ?>,
                text: <?= json_encode($_SESSION["message_reservation"] ?? "") ?>,
                confirmButtonText: "Oke"
            });
        </script>

        <?php
        unset(
            $_SESSION["status"],
            $_SESSION["message_reservation"]
        );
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

    <!-- Page Wrapper -->
    <div class="page-wrapper">

        <!-- Breadcrumb -->
        <div class="page-breadcrumb">
            <div class="row">
                <div class="col-12 d-flex no-block align-items-center">

                    <div>
                        <h4 class="page-title mb-0">Booking Kamar</h4>
                        <small class="text-muted">
                            Membuat Pesanan Kamar secara Real Time
                        </small>
                    </div>

                    <div class="ms-auto text-start">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item">
                                    <a href="#">Home</a>
                                </li>
                                <li class="breadcrumb-item active">
                                    Booking
                                </li>
                            </ol>
                        </nav>
                    </div>

                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="container-fluid p-4">

            <div class="card">
                <div class="card-body">

                    <form
                        class="form-horizontal"
                        method="POST"
                        action="">

                        <!-- ================= DATA PELANGGAN ================= -->

                        <h4 class="page-title mb-0">Data Pelanggan</h4>
                        <div class="border mt-2 mb-4"></div>

                        <!-- ID Type -->
                        <div class="form-group row mb-3">

                            <label for="id_type"
                                class="col-sm-2 col-form-label">
                                ID Type
                            </label>

                            <div class="col-sm-5">

                                <?php if (!empty($data_guest)) { ?>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="id_type"
                                        name="id_type"
                                        value="<?= htmlspecialchars($data_guest["identity_type"]) ?>"
                                        readonly>

                                <?php } else { ?>

                                    <select
                                        class="form-select"
                                        id="id_type"
                                        name="id_type">
                                        <option value="" selected disabled>
                                            Pilih Tipe Identitas
                                        </option>

                                        <option value="KTP">KTP</option>
                                        <option value="PASPORT">PASPOR</option>
                                    </select>

                                <?php } ?>

                            </div>
                        </div>

                        <!-- Nomor Identitas -->
                        <div class="form-group row mb-3">

                            <label for="identity_number"
                                class="col-sm-2 col-form-label">
                                Nomor Identitas
                            </label>

                            <div class="col-sm-5">
                                <input
                                    type="text"
                                    class="form-control"
                                    id="identity_number"
                                    name="identity_number"
                                    placeholder="Masukkan Nomor Identitas"
                                    value="<?= htmlspecialchars($data_guest["identity_number"] ?? "") ?>"
                                    <?= !empty($data_guest) ? "readonly" : "" ?>>
                            </div>

                            <div class="col-sm-5 mt-2 mt-sm-0">

                                <button
                                    type="button"
                                    class="btn btn-info"
                                    onclick="searchGuest()">
                                    Search
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-primary"
                                    onclick="clearGuest()">
                                    Reset
                                </button>

                            </div>
                        </div>

                        <!-- Full Name -->
                        <div class="form-group row mb-3">

                            <label for="fname"
                                class="col-sm-2 col-form-label">
                                Full Name
                            </label>

                            <div class="col-sm-5">
                                <input
                                    type="text"
                                    class="form-control"
                                    id="fname"
                                    name="full_name"
                                    placeholder="Masukkan Nama Lengkap"
                                    value="<?= htmlspecialchars($data_guest["full_name"] ?? "") ?>"
                                    <?= !empty($data_guest) ? "readonly" : "" ?>>
                            </div>

                        </div>

                        <!-- Email -->
                        <div class="form-group row mb-3">

                            <label for="email"
                                class="col-sm-2 col-form-label">
                                Email
                            </label>

                            <div class="col-sm-5">
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    placeholder="Masukkan Email"
                                    value="<?= htmlspecialchars($data_guest["email"] ?? "") ?>"
                                    <?= !empty($data_guest) ? "readonly" : "" ?>>
                            </div>

                        </div>

                        <!-- Phone -->
                        <div class="form-group row mb-3">

                            <label for="phone"
                                class="col-sm-2 col-form-label">
                                Phone
                            </label>

                            <div class="col-sm-5">
                                <input
                                    type="text"
                                    class="form-control"
                                    id="phone"
                                    name="phone"
                                    placeholder="Masukkan Nomor Telepon"
                                    value="<?= htmlspecialchars($data_guest["phone"] ?? "") ?>"
                                    <?= !empty($data_guest) ? "readonly" : "" ?>>
                            </div>

                        </div>

                        <!-- Address -->
                        <div class="form-group row mb-3">

                            <label for="message"
                                class="col-sm-2 col-form-label">
                                Alamat
                            </label>

                            <div class="col-sm-5">
                                <textarea
                                    class="form-control"
                                    id="message"
                                    name="address"
                                    rows="3"
                                    placeholder="Masukkan Alamat"
                                    <?= !empty($data_guest) ? "readonly" : "" ?>><?= htmlspecialchars($data_guest["address"] ?? "") ?></textarea>
                            </div>

                        </div>


                        <hr class="my-4">


                        <!-- ================= DATA KAMAR ================= -->

                        <h4 class="page-title mb-0">Data Kamar</h4>
                        <div class="border mt-2 mb-4"></div>

                        <!-- Tipe Kamar -->
                        <div class="form-group row mb-3">

                            <label for="room_type_id"
                                class="col-sm-2 col-form-label">
                                Tipe Kamar
                            </label>

                            <div class="col-sm-5">

                                <select
                                    name="room_type_id"
                                    id="room_type_id"
                                    class="form-select">
                                    <option value="" disabled selected>
                                        Pilih Tipe Kamar
                                    </option>

                                    <?php if (!empty($data)) { ?>

                                        <?php foreach ($data as $row) { ?>

                                            <option value="<?= $row["room_type_id"] ?>">
                                                <?= htmlspecialchars($row["type_name"]) ?>
                                            </option>

                                        <?php } ?>

                                    <?php } else { ?>

                                        <option value="" disabled>
                                            Tidak ada data
                                        </option>

                                    <?php } ?>

                                </select>

                            </div>
                            <div class="col-sm-5 mt-2 mt-sm-0">

                                <button
                                    type="button"
                                    class="btn btn-info"
                                    onclick="searchGuest()">
                                    Search
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-primary"
                                    onclick="clearGuest()">
                                    Reset
                                </button>

                            </div>
                        </div>


                        <!-- Nomor Kamar -->
                        <div class="form-group row mb-3">

                            <label for="room_number"
                                class="col-sm-2 col-form-label">
                                Nomor Kamar
                            </label>

                            <div class="col-sm-5">
                                <input
                                    required
                                    readonly
                                    type="text"
                                    class="form-control"
                                    placeholder="0">
                                    
                                <select
                                    name="room_type_id"
                                    id="room_type_id"
                                    class="form-select">
                                    <option value="" disabled selected>
                                        Pilih Tipe Kamar
                                    </option>

                                    <?php if (!empty($data)) { ?>

                                        <?php foreach ($data as $row) { ?>

                                            <option value="<?= $row["room_type_id"] ?>">
                                                <?= htmlspecialchars($row["type_name"]) ?>
                                            </option>

                                        <?php } ?>

                                    <?php } else { ?>

                                        <option value="" disabled>
                                            Tidak ada data
                                        </option>

                                    <?php } ?>

                                </select>
                            </div>

                        </div>

                        <!-- Lantai -->
                        <div class="form-group row mb-3">

                            <label for="floor"
                                class="col-sm-2 col-form-label">
                                Lantai
                            </label>

                            <div class="col-sm-5">
                                <input
                                    required
                                    readonly
                                    type="text"
                                    class="form-control"
                                    id="floor"
                                    name="floor"
                                    placeholder="0">
                            </div>

                        </div>

                        <!-- Room Status -->
                        <div class="form-group row mb-3">

                            <label for="room_status"
                                class="col-sm-2 col-form-label">
                                Biaya Permalam
                            </label>

                            <div class="col-sm-5">
                                <input
                                    required
                                    readonly
                                    type="text"
                                    class="form-control"
                                    id="floor"
                                    name="floor"
                                    placeholder="0">

                                <!-- <select
                                    name="room_status"
                                    id="room_status"
                                    class="form-select">
                                    <option value="" disabled selected>
                                        Pilih Status
                                    </option>

                                    <option value="AVAILABLE">
                                        Tersedia
                                    </option>

                                    <option value="OCCUPIED">
                                        Terisi
                                    </option>

                                    <option value="MAINTENANCE">
                                        Perbaikan
                                    </option>

                                </select> -->

                            </div>
                        </div>


                        <hr class="my-4">


                        <!-- ================= DETAIL RESERVASI ================= -->

                        <h4 class="page-title mb-0">Detail Reservasi</h4>
                        <div class="border mt-2 mb-4"></div>

                        <!-- Check In -->
                        <div class="form-group row mb-3">

                            <label for="checkin"
                                class="col-sm-2 col-form-label">
                                Check In
                            </label>

                            <div class="col-sm-5">
                                <input
                                    type="date"
                                    class="form-control"
                                    id="checkin"
                                    name="check_in"
                                    required>
                            </div>

                        </div>

                        <!-- Check Out -->
                        <div class="form-group row mb-3">

                            <label for="checkout"
                                class="col-sm-2 col-form-label">
                                Check Out
                            </label>

                            <div class="col-sm-5">
                                <input
                                    type="date"
                                    class="form-control"
                                    id="checkout"
                                    name="check_out"
                                    required>
                            </div>

                        </div>

                        <!-- Pilih Kamar -->
                        <!-- <div class="form-group row mb-3">

                            <label for="room_id"
                                class="col-sm-2 col-form-label">
                                Pilih Kamar
                            </label>

                            <div class="col-sm-5">

                                <select
                                    class="form-select"
                                    id="room_id"
                                    name="room_id"
                                    required>
                                    <option
                                        value=""
                                        data-price="0"
                                        disabled
                                        selected>
                                        Pilih Kamar
                                    </option>
                                </select>

                            </div>
                        </div> -->

                        <!-- Estimasi Biaya -->
                        <div class="form-group row mb-3">

                            <label for="estim_cost"
                                class="col-sm-2 col-form-label">
                                Estimasi Biaya
                            </label>

                            <div class="col-sm-5">
                                <div
                                    class="form-control-plaintext fw-bold"
                                    id="estim_cost">
                                    Rp 0
                                </div>

                                <input
                                    type="hidden"
                                    name="total_amount"
                                    id="total_amount_input"
                                    value="0">
                            </div>

                        </div>


                        <hr class="my-4">


                        <!-- ================= ADMIN ================= -->

                        <h4 class="page-title mb-0">Informasi Admin</h4>
                        <div class="border mt-2 mb-4"></div>

                        <div class="form-group row mb-3">

                            <label for="admin_id"
                                class="col-sm-2 col-form-label">
                                Admin
                            </label>

                            <div class="col-sm-5">

                                <select
                                    name="admin_id"
                                    id="admin_id"
                                    class="form-select">

                                    <option value="" disabled selected>
                                        Pilih Admin
                                    </option>

                                    <?php if (!empty($all_users)) { ?>

                                        <?php foreach ($all_users as $row) { ?>

                                            <option value="<?= htmlspecialchars((string) $row["user_id"]) ?>">
                                                <?= htmlspecialchars((string) $row["full_name"]) ?>
                                            </option>

                                        <?php } ?>

                                    <?php } ?>

                                </select>

                            </div>
                        </div>


                        <!-- ================= BUTTON ================= -->

                        <div class="border-top pt-3 mt-4">

                            <button
                                type="submit"
                                class="btn btn-primary">
                                Submit
                            </button>

                            <button
                                type="reset"
                                class="btn btn-warning">
                                Batal
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

    <!-- Footer -->
    <?php include "../app/layouts/footer.php"; ?>

</body>


<!-- ================= JAVASCRIPT ================= -->

<script>
    // Search Guest
    function searchGuest() {

        const idType = document.getElementById("id_type").value;
        const identityNumber = document.getElementById("identity_number").value.trim();

        if (!idType || !identityNumber) {

            Swal.fire({
                icon: "error",
                title: "Gagal",
                text: "Masukkan data identitas dan tipenya terlebih dahulu!",
                confirmButtonText: "Oke"
            });

            return;
        }

        window.location.href =
            `index.php?page=add-reservation&identity_type=${encodeURIComponent(idType)}&identity_number=${encodeURIComponent(identityNumber)}`;
    }


    // Reset Guest
    function clearGuest() {

        window.location.href =
            "index.php?page=add-reservation&reset=1";

    }
</script>


<!-- Charts JS Files -->
<script src="assets/libs/flot/excanvas.js"></script>
<script src="assets/libs/flot/jquery.flot.js"></script>
<script src="assets/libs/flot/jquery.flot.pie.js"></script>
<script src="assets/libs/flot/jquery.flot.time.js"></script>
<script src="assets/libs/flot/jquery.flot.stack.js"></script>
<script src="assets/libs/flot/jquery.flot.crosshair.js"></script>
<script src="assets/libs/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>
<script src="dist/js/pages/chart/chart-page-init.js"></script>

</html>