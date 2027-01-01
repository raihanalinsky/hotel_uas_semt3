<?php

include "../app/layouts/navbar.php";

$data_guest = $data_guest ?? [];
$data_type_room = $data_type_room ?? [];
$data_room_by_search = $data_room_by_search ?? [];
$data_check = $data_check ?? [];
?>

<body>

    <?php if (isset($_SESSION["status"])) { ?>
        <script>
            Swal.fire({
                icon: <?= json_encode($_SESSION["status"]) ?>,
                title: <?= json_encode($_SESSION["status"] === "success" ? "Berhasil" : "Gagal") ?>,
                text: <?= json_encode($_SESSION["message"] ?? "") ?>,
                confirmButtonText: "Oke"
            });
        </script>

        <?php
        unset(
            $_SESSION["status"],
            $_SESSION["message"]
        );
        ?>
    <?php } ?>


    <!-- ================= SIDEBAR ================= -->

    <?php include "../app/layouts/sidebar.php"; ?>


    <!-- ================= PAGE WRAPPER ================= -->

    <div class="page-wrapper">

        <!-- ================= BREADCRUMB ================= -->

        <div class="page-breadcrumb">

            <div class="row">

                <div class="col-12 d-flex no-block align-items-center">

                    <div>

                        <h4 class="page-title mb-0">
                            Reservasi Baru
                        </h4>

                        <small class="text-muted">
                            Membuat Pesanan Kamar secara Real Time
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
                                    <a href="index.php?page=reservation">
                                        Reservasi
                                    </a>
                                </li>

                                <li class="breadcrumb-item active">
                                    Tambah Reservasi
                                </li>

                            </ol>

                        </nav>

                    </div>

                </div>

            </div>

        </div>


        <!-- ================= CONTAINER ================= -->

        <div class="container-fluid">

            <div class="row">

                <div class="col-12">

                    <div class="card">

                        <div class="card-body">

                            <div class="d-flex align-items-center mb-3">

                                <div>

                                    <h4 class="card-title mb-1">
                                        Form Reservasi
                                    </h4>

                                    <small class="text-muted">
                                        Isi Formulir Reservasi di bawah untuk menambahkan reservasi baru.
                                    </small>

                                </div>

                                <div class="ms-auto">

                                    <span class="badge bg-info text-white">
                                        Pesanan Baru
                                    </span>

                                </div>

                            </div>


                            <form
                                method="POST"
                                action="index.php?page=add-reservation"
                                class="form-horizontal">


                                <!-- ================================= -->
                                <!-- 1. GUEST INFORMATION -->
                                <!-- ================================= -->

                                <h4 class="page-title mb-0">
                                    <i class="fa-solid fa-user me-2"></i>
                                    Informasi Tamu
                                </h4>

                                <div class="border mt-2 mb-4"></div>


                                <!-- Identity Type -->

                                <div class="form-group row mb-3">

                                    <label
                                        for="identity_type"
                                        class="col-sm-2 col-form-label">

                                        Tipe Identitas

                                    </label>

                                    <div class="col-sm-5">

                                        <?php if (!empty($data_guest)) { ?>

                                            <input
                                                type="text"
                                                class="form-control"
                                                id="identity_type"
                                                name="identity_type"
                                                value="<?= htmlspecialchars(
                                                            $data_guest["identity_type"]
                                                        ) ?>"
                                                autocomplete="off"
                                                readonly>

                                        <?php } else { ?>

                                            <select
                                                class="form-select"
                                                id="identity_type"
                                                name="identity_type"
                                                autocomplete="off"
                                                required>

                                                <option value="" selected disabled>
                                                    Pilih Tipe Identitas
                                                </option>

                                                <option value="KTP">KTP</option>
                                                <option value="SIM">SIM</option>
                                                <option value="PASPOR">PASPOR</option>

                                            </select>

                                        <?php } ?>

                                    </div>

                                </div>


                                <!-- Identity Number -->

                                <div class="form-group row mb-3">

                                    <label
                                        for="identity_number"
                                        class="col-sm-2 col-form-label">

                                        Nomor Identitas

                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="text"
                                            class="form-control"
                                            id="identity_number"
                                            name="identity_number"
                                            autocomplete="off"
                                            placeholder="Masukkan Nomor Identitas"
                                            value="<?= htmlspecialchars(
                                                        $data_guest["identity_number"] ?? ""
                                                    ) ?>"
                                            <?= !empty($data_guest["identity_number"]) ? "readonly" : "" ?>
                                            required>

                                    </div>

                                    <div class="col-sm-5 mt-2 mt-sm-0">

                                        <button
                                            type="button"
                                            class="btn btn-info"
                                            onclick="searchGuest()"
                                            <?= !empty($data_guest) ? "hidden" : "" ?>>

                                            <i class="fa-solid fa-magnifying-glass me-1"></i>
                                            Search

                                        </button>

                                        <button
                                            type="button"
                                            class="btn btn-primary"
                                            onclick="clearGuest()">

                                            <i class="fa-solid fa-rotate-left me-1"></i>
                                            Reset

                                        </button>

                                    </div>

                                </div>

                                <?php if (!empty($data_guest)) { ?>

                                    <!-- Full Name -->

                                    <div class="form-group row mb-3">

                                        <label
                                            for="full_name"
                                            class="col-sm-2 col-form-label">

                                            Nama Lengkap

                                        </label>

                                        <div class="col-sm-5">

                                            <input
                                                type="text"
                                                class="form-control"
                                                id="full_name"
                                                name="full_name"
                                                autocomplete="name"
                                                placeholder="Masukkan Nama Lengkap"
                                                value="<?= htmlspecialchars(
                                                            $data_guest["full_name"] ?? ""
                                                        ) ?>"
                                                <?= !empty($data_guest["full_name"]) ? "readonly" : "" ?>
                                                required>

                                        </div>
                                        <div class="col-sm-5 mt-2 mt-sm-0">

                                            <button
                                                type="button"
                                                class="btn btn-info"
                                                onclick="saveGuest()"
                                                <?= !empty($data_guest["full_name"]) ? "hidden" : "" ?>>

                                                <i class="fas fa-save"></i>
                                                Simpan Data

                                            </button>

                                        </div>

                                    </div>


                                    <!-- Email -->

                                    <div class="form-group row mb-3">

                                        <label
                                            for="email"
                                            class="col-sm-2 col-form-label">

                                            Email

                                        </label>

                                        <div class="col-sm-5">

                                            <input
                                                type="email"
                                                class="form-control"
                                                id="email"
                                                name="email"
                                                required
                                                autocomplete="email"
                                                placeholder="Masukkan email address"
                                                value="<?= htmlspecialchars(
                                                            $data_guest["email"] ?? ""
                                                        ) ?>"
                                                <?= !empty($data_guest["email"]) ? "readonly" : "" ?>>

                                        </div>

                                    </div>


                                    <!-- Phone -->

                                    <div class="form-group row mb-3">

                                        <label
                                            for="phone"
                                            class="col-sm-2 col-form-label">

                                            No HP

                                        </label>

                                        <div class="col-sm-5">

                                            <input
                                                type="text"
                                                class="form-control"
                                                id="phone"
                                                name="phone"
                                                autocomplete="tel"
                                                placeholder="Masukkan No HP"
                                                value="<?= htmlspecialchars(
                                                            $data_guest["phone"] ?? ""
                                                        ) ?>"
                                                <?= !empty($data_guest["phone"]) ? "readonly" : "" ?>
                                                required>

                                        </div>

                                    </div>


                                    <!-- Address -->

                                    <div class="form-group row mb-3">

                                        <label
                                            for="address"
                                            class="col-sm-2 col-form-label">

                                            Alamat

                                        </label>

                                        <div class="col-sm-5">

                                            <textarea
                                                class="form-control"
                                                id="address"
                                                name="address"
                                                autocomplete="street-address"
                                                rows="3"
                                                required
                                                placeholder="Masukkan Alamat"
                                                <?= !empty($data_guest["address"]) ? "readonly" : "" ?>><?= htmlspecialchars($data_guest["address"] ?? "") ?></textarea>

                                        </div>
                                    </div>

                                <?php } ?>

                                <hr class="my-4">

                                <!-- jumlah tamu -->

                                <h4 class="page-title mb-0">

                                    <i class="fa-solid fa-bed me-2"></i>
                                    Informasi Booking
                                    <!-- <i class="fa-solid mdi mdi-account"></i>
                                    Jumlah Tamu -->

                                </h4>

                                <div class="border mt-2 mb-4"></div>


                                <!-- dewasa -->

                                <div class="form-group row mb-3">

                                    <label
                                        for="guest_count"
                                        class="col-sm-2 col-form-label">

                                        Tamu

                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="number"
                                            class="form-control"
                                            name="guest_count"
                                            id="guest_count"
                                            autocomplete="off"
                                            min="1"
                                            max="5"
                                            required
                                            placeholder="Jumlah Tamu"
                                            <?= !empty($data_check) ? "readonly" : "" ?>
                                            value="<?= !empty($data_check) ? $data_check['count'] : ''; ?>">

                                    </div>

                                </div>

                                <!-- ================================= -->
                                <!-- 2. ROOM INFORMATION -->
                                <!-- ================================= -->


                                <!-- <hr class="my-4"> -->

                                <!-- <h4 class="page-title mb-0">

                                    <i class="fa-solid fa-calendar-check me-2"></i>
                                    Tanggal Cek In & Cek Out

                                </h4>

                                <div class="border mt-2 mb-4"></div> -->


                                <!-- Check In -->

                                <div class="form-group row mb-3">

                                    <label
                                        for="checkin"
                                        class="col-sm-2 col-form-label">

                                        Check In

                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="date"
                                            class="form-control"
                                            id="checkin"
                                            name="check_in"
                                            autocomplete="off"
                                            min="<?= date("Y-m-d") ?>"
                                            required <?= !empty($data_check) ? "readonly" : "" ?>
                                            value="<?= !empty($data_check) ? $data_check["in"] : "" ?>">

                                    </div>

                                </div>


                                <!-- Check Out -->

                                <div class="form-group row mb-3">

                                    <label
                                        for="checkout"
                                        class="col-sm-2 col-form-label">

                                        Check Out

                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="date"
                                            class="form-control"
                                            id="checkout"
                                            name="check_out"
                                            autocomplete="off"
                                            min="<?= date("Y-m-d", strtotime("+1 day")) ?>"
                                            required
                                            <?= !empty($data_check) ? "readonly" : "" ?>
                                            value="<?= !empty($data_check) ? $data_check["out"] : "" ?>">

                                    </div>

                                </div>

                                <!-- <hr class="my-4"> -->

                                <!-- <h4 class="page-title mb-0">

                                    <i class="fa-solid fa-bed me-2"></i>
                                    Informasi Kamar

                                </h4>

                                <div class="border mt-2 mb-4"></div> -->


                                <!-- Room Type -->

                                <div class="form-group row mb-3">

                                    <label
                                        for="room_type_id"
                                        class="col-sm-2 col-form-label">

                                        Tipe Kamar

                                    </label>

                                    <div class="col-sm-5">



                                        <!--  -->


                                        <?php if (!empty($data_room_by_search)) { ?>

                                            <input
                                                type="hidden"
                                                id="room_type_id"
                                                name="room_type_id"
                                                value="<?= htmlspecialchars($data_room_by_search[0]["room_type_id"]) ?>">
                                            <input
                                                type="text"
                                                class="form-control"
                                                value="<?= htmlspecialchars($data_room_by_search[0]["type_name"]) ?>"
                                                autocomplete="off"
                                                readonly>

                                        <?php } else { ?>

                                            <select
                                                name="room_type_id"
                                                id="room_type_id"
                                                class="form-select"
                                                autocomplete="off"
                                                required>

                                                <option
                                                    value=""
                                                    disabled
                                                    <?= empty($data_room_by_search) ? "selected" : "" ?>>

                                                    Pilih Tipe Kamar

                                                </option>

                                                <?php if (!empty($data_type_room)) {
                                                    foreach ($data_type_room as $row) { ?>

                                                        <option
                                                            value="<?= $row["room_type_id"] ?>">

                                                            <?= htmlspecialchars($row["type_name"]) ?> | Kapasitas :
                                                            <?= htmlspecialchars($row["capacity"]) ?> Orang

                                                        </option>
                                                    <?php }
                                                } else {

                                                    ?>
                                                    <option
                                                        value=""
                                                        disabled>

                                                        Tipe Kamar Kosong

                                                    </option>
                                                <?php } ?>
                                            </select>
                                        <?php } ?>
                                        <!--  -->
                                    </div>

                                    <div class="col-sm-5 mt-2 mt-sm-0">

                                        <button
                                            type="button"
                                            class="btn btn-info"
                                            onclick="searchRoom()">

                                            <i class="fa-solid fa-magnifying-glass me-1"></i>
                                            Search

                                        </button>

                                        <button
                                            type="button"
                                            class="btn btn-primary"
                                            onclick="clearRoom()">

                                            <i class="fa-solid fa-rotate-left me-1"></i>
                                            Reset

                                        </button>

                                    </div>

                                </div>

                                <div class="border mt-2 mb-4"></div>

                                <!-- Room Number -->

                                <div class="form-group row mb-3">

                                    <label
                                        for="room_id"
                                        class="col-sm-2 col-form-label">

                                        Nomor Kamar

                                    </label>

                                    <div class="col-sm-5">

                                        <select
                                            name="room_id"
                                            id="room_id"
                                            class="form-select"
                                            autocomplete="off"
                                            required>

                                            <option value="" selected disabled>

                                                <?= empty($data_room_by_search)
                                                    ? "Cari Nomor Ruangan Terlebih Dahulu"
                                                    : "Pilih Ruangan Yang Tersedia" ?>

                                            </option>

                                            <?php foreach ($data_room_by_search as $row) { ?>

                                                <option
                                                    value="<?= $row["room_id"] ?>"
                                                    data-rate="<?= $row["price_per_night"] ?>">

                                                    <?= htmlspecialchars($row["room_number"]) ?>
                                                    - Floor <?= htmlspecialchars($row["floor"] ?? "-") ?>

                                                </option>

                                            <?php } ?>

                                        </select>

                                    </div>

                                </div>


                                <!-- Price Per Night -->

                                <div class="form-group row mb-3">

                                    <label
                                        for="room_rate_display"
                                        class="col-sm-2 col-form-label">

                                        Harga Permalam

                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="text"
                                            class="form-control"
                                            id="room_rate_display"
                                            value="Rp 0"
                                            readonly>

                                        <input
                                            type="hidden"
                                            id="room_rate"
                                            name="price_per_night"
                                            value="0">

                                    </div>

                                </div>


                                <!-- ================================= -->
                                <!-- 4. BOOKING SUMMARY -->
                                <!-- ================================= -->

                                <hr class="my-4">

                                <h4 class="page-title mb-0">

                                    <i class="fa-solid fa-receipt me-2"></i>
                                    Detail Booking

                                </h4>

                                <div class="border mt-2 mb-4"></div>


                                <div class="row">

                                    <div class="col-lg-7">

                                        <div class="card border">

                                            <div class="card-body">

                                                <h5 class="card-title">
                                                    Detail Reservasi
                                                </h5>

                                                <div class="form-group row mb-3">

                                                    <label for="total_nights" class="col-sm-4 col-form-label">
                                                        Total Malam
                                                    </label>

                                                    <div class="col-sm-8">

                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            id="total_nights"
                                                            value="0 Malam"
                                                            readonly>

                                                    </div>

                                                </div>

                                                <div class="form-group row mb-3">

                                                    <label for="summary_price" class="col-sm-4 col-form-label">
                                                        Harga Permalam
                                                    </label>

                                                    <div class="col-sm-8">

                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            id="summary_price"
                                                            value="Rp 0"
                                                            readonly>

                                                    </div>

                                                </div>

                                                <div class="form-group row mb-0">

                                                    <label for="total_cost" class="col-sm-4 col-form-label fw-bold">
                                                        Total
                                                    </label>

                                                    <div class="col-sm-8">

                                                        <input
                                                            type="text"
                                                            class="form-control fw-bold text-primary"
                                                            id="total_cost"
                                                            value="Rp 0"
                                                            readonly>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                <h4 class="page-title mb-0">
                                    <i class="fa-solid fa-user me-2"></i>
                                    Pembayaran
                                </h4>

                                <div class="border mt-2 mb-4"></div>

                                <div class="form-group row mb-3">

                                    <label
                                        for="payment_method"
                                        class="col-sm-2 col-form-label">

                                        Tipe Pembayaran

                                    </label>

                                    <div class="col-sm-5">
                                        <select name="payment_method" id="payment_method" class="form-select" autocomplete="off">
                                            <option value="" selected disabled>Pilih Tipe Pembayaran</option>
                                            <option value="transfer">Transfer</option>
                                            <option value="card">Kartu</option>
                                            <option value="cash">Uang Tunai</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="form-group row mb-3">

                                    <label
                                        for="amount"
                                        class="col-sm-2 col-form-label">

                                        Jumlah Pembayaran

                                    </label>

                                    <div class="col-sm-5">

                                        <input type="number" id="amount" name="amount" class="form-control" placeholder="Masukkan Jumlah Uang Pembayaran" autocomplete="off" min="0" max="">

                                    </div>

                                </div>

                                <!-- ================================= -->
                                <!-- BUTTON -->
                                <!-- ================================= -->

                                <div class="border-top pt-3 mt-4">

                                    <button
                                        type="submit"
                                        class="btn btn-primary">

                                        <i class="fa-solid fa-floppy-disk me-1"></i>
                                        Submit

                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-warning"
                                        onclick="cancel()">

                                        <i class="fa-solid fa-xmark me-1"></i>
                                        Cancel

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ================= FOOTER ================= -->

            <?php include "../app/layouts/footer.php"; ?>

        </div>

    </div>


    <!-- ================= JAVASCRIPT ================= -->

    <script>
        function saveGuest() {
            const idType = document.getElementById("identity_type").value;
            const idNumber = document.getElementById("identity_number").value;
            const fullName = document.getElementById("full_name").value;
            const email = document.getElementById("email").value;
            const phone = document.getElementById("phone").value;
            const address = document.getElementById("address").value;

            if (!idType || !idNumber || !fullName || !email || !phone || !address) {
                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text: "Isi seluruh kolom informasi tamu yang tersedia!",
                    confirmButtonText: "Oke"
                });
                return;
            }

            window.location.href =
                `index.php?page=add-reservation&identity_type=${encodeURIComponent(idType)}&identity_number=${encodeURIComponent(idNumber)}&full_name=${encodeURIComponent(fullName)}&email=${encodeURIComponent(email)}&phone=${encodeURIComponent(phone)}&address=${encodeURIComponent(address)}`;

        }

        function searchGuest() {

            const idType =
                document.getElementById("identity_type").value;

            const identityNumber =
                document.getElementById("identity_number").value.trim();

            if (!idType || !identityNumber) {

                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text: "Masukkan jenis dan nomor identitas terlebih dahulu!",
                    confirmButtonText: "Oke"
                });

                return;
            }

            window.location.href =
                `index.php?page=add-reservation&identity_type=${encodeURIComponent(idType)}&identity_number=${encodeURIComponent(identityNumber)}`;

        }


        // =====================================
        // RESET GUEST
        // =====================================

        function clearGuest() {

            window.location.href =
                "index.php?page=add-reservation&reset=1";

        }


        // =====================================
        // SEARCH ROOM
        // =====================================


        function searchRoom() {

            const roomTypeId = document.getElementById("room_type_id").value;
            const guestCount = document.getElementById("guest_count").value;

            const dateIn = checkIn.value;
            const dateOut = checkOut.value;



            if (!roomTypeId || !dateIn || !dateOut || !guestCount) {

                Swal.fire({
                    icon: "error",
                    title: "Gagal",
                    text: "Masukkan data jumlah tamu, check in, check out, dan tipe kamar terlebih dahulu!",
                    confirmButtonText: "Oke"
                });

                return;
            }

            window.location.href =
                `index.php?page=add-reservation&room_type_id=${encodeURIComponent(roomTypeId)}&check_in=${encodeURIComponent(dateIn)}&check_out=${encodeURIComponent(dateOut)}&guest_count=${encodeURIComponent(guestCount)}`;

        }


        // =====================================
        // RESET ROOM
        // =====================================

        function clearRoom() {

            window.location.href =
                "index.php?page=add-reservation&reset-room=1";

        }


        // =====================================
        // CANCEL
        // =====================================

        function cancel() {

            window.location.href =
                "index.php?page=add-reservation&cancel=1";

        }


        // =====================================
        // ROOM PRICE
        // =====================================

        const roomSelect =
            document.getElementById("room_id");

        const roomRate =
            document.getElementById("room_rate");

        const roomRateDisplay =
            document.getElementById("room_rate_display");

        const summaryPrice =
            document.getElementById("summary_price");


        function updateRoomPrice() {

            const selectedOption =
                roomSelect.options[roomSelect.selectedIndex];

            const rate = Number(
                selectedOption?.dataset.rate || 0
            );

            roomRate.value = rate;

            const formatted = new Intl.NumberFormat("id-ID", {
                style: "currency",
                currency: "IDR",
                maximumFractionDigits: 0
            }).format(rate);

            roomRateDisplay.value = formatted;
            summaryPrice.value = formatted;

            estimateCost();

        }

        roomSelect.addEventListener("change", updateRoomPrice);


        // =====================================
        // ESTIMATE RESERVATION COST
        // =====================================

        const checkIn =
            document.getElementById("checkin");

        const checkOut =
            document.getElementById("checkout");

        const totalNights =
            document.getElementById("total_nights");

        const totalCost =
            document.getElementById("total_cost");


        function estimateCost() {

            const dateIn = checkIn.value;
            const dateOut = checkOut.value;

            const price = Number(roomRate.value);

            if (!dateIn || !dateOut || price <= 0) {

                totalNights.value = "0 Malam";
                totalCost.value = "Rp 0";

                return;
            }

            const start = new Date(dateIn + "T00:00:00");
            const end = new Date(dateOut + "T00:00:00");

            const nights = Math.round(
                (end - start) / (1000 * 60 * 60 * 24)
            );

            if (nights <= 0) {

                totalNights.value = "Invalid Date";
                totalCost.value = "Rp 0";

                return;
            }

            const total = nights * price;

            totalNights.value = nights + " Malam";

            totalCost.value = new Intl.NumberFormat("id-ID", {
                style: "currency",
                currency: "IDR",
                maximumFractionDigits: 0
            }).format(total);

        }


        checkIn.addEventListener("change", function() {

            checkOut.min = checkIn.value ?
                new Date(
                    new Date(checkIn.value + "T00:00:00").getTime() +
                    86400000
                ).toISOString().split("T")[0] :
                "";

            if (checkOut.value && checkOut.value <= checkIn.value) {
                checkOut.value = "";
            }

            estimateCost();

        });

        checkOut.addEventListener("change", estimateCost);

        if (roomSelect.value) {
            updateRoomPrice();
        }

        // Hitung estimasi total
        function calculateTotal() {
            const checkIn = new Date(
                document.getElementById("checkin").value
            );

            const checkOut = new Date(
                document.getElementById("checkout").value
            );

            const nights = Math.round(
                (checkOut - checkIn) / (1000 * 60 * 60 * 24)
            );

            let total = 0;

            document.querySelectorAll(".room-item").forEach(room => {
                const rate = Number(
                    room.querySelector(".room-rate").value
                ) || 0;

                if (nights > 0) {
                    total += rate * nights;
                }
            });

            document.getElementById("total-estimation").textContent =
                "Rp" + total.toLocaleString("id-ID");
        }
    </script>

</body>

</html>