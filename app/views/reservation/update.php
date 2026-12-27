<?php

include "../app/layouts/navbar.php";

$data_reservation = $data_reservation ?? [];
$data_rooms = $data_rooms ?? [];
$data_type_rooms = $data_type_rooms ?? [];

$data_room_by_search = $data_room_by_search ?? [];
$data_check = $data_check ?? [];

?>

<body>

    <?php if (isset($_SESSION["status"])) { ?>

        <script>
            Swal.fire({
                icon: <?= json_encode($_SESSION["status"]) ?>,
                title: <?= json_encode(
                            $_SESSION["status"] === "success" ? "Berhasil" : "Gagal"
                        ) ?>,
                text: <?= json_encode($_SESSION["message"] ?? "") ?>,
                confirmButtonText: "Oke"
            });
        </script>

        <?php
        unset($_SESSION["status"], $_SESSION["message"]);
        ?>

    <?php } ?>


    <?php include "../app/layouts/sidebar.php"; ?>


    <div class="page-wrapper">

        <!-- BREADCRUMB -->

        <div class="page-breadcrumb">

            <div class="row">

                <div class="col-12 d-flex align-items-center">

                    <div>
                        <h4 class="page-title mb-0">
                            Update Reservasi
                        </h4>

                        <small class="text-muted">
                            Perbarui Informasi Reservasi Hotel
                        </small>
                    </div>

                    <div class="ms-auto">

                        <nav aria-label="breadcrumb">

                            <ol class="breadcrumb mb-0">

                                <li class="breadcrumb-item">
                                    <a href="index.php?page=dashboard">Home</a>
                                </li>

                                <li class="breadcrumb-item">
                                    <a href="index.php?page=reservation">Reservasi</a>
                                </li>

                                <li class="breadcrumb-item active">
                                    Update Reservasi
                                </li>

                            </ol>

                        </nav>

                    </div>

                </div>

            </div>

        </div>


        <!-- CONTENT -->

        <div class="container-fluid">

            <div class="row">

                <div class="col-12">

                    <div class="card">

                        <div class="card-body">

                            <div class="d-flex align-items-center mb-4">

                                <div>
                                    <h4 class="card-title mb-1">
                                        Form Update Reservasi
                                    </h4>

                                    <small class="text-muted">
                                        Perbarui informasi pemesanan kamar.
                                    </small>
                                </div>

                                <div class="ms-auto">
                                    <span class="badge bg-info">
                                        EDIT RESERVASI
                                    </span>
                                </div>

                            </div>


                            <form
                                method="POST"
                                action="index.php?page=edit-reservation"
                                id="formUpdateReservation">

                                <input
                                    type="hidden"
                                    name="reservation_id"
                                    value="<?= htmlspecialchars(
                                                (string)$data_reservation["reservation_id"]
                                            ) ?>">


                                <!-- ============================== -->
                                <!-- INFORMASI TAMU -->
                                <!-- ============================== -->

                                <h4 class="page-title mb-0">
                                    <i class="fa-solid fa-user me-2"></i>
                                    Informasi Tamu
                                </h4>

                                <div class="border mt-2 mb-4"></div>


                                <div class="form-group row mb-3">

                                    <label class="col-sm-2 col-form-label">
                                        Tipe Identitas
                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="text"
                                            class="form-control"
                                            value="<?= htmlspecialchars($data_reservation["identity_type"]) ?>"
                                            readonly>

                                    </div>

                                </div>


                                <div class="form-group row mb-3">

                                    <label class="col-sm-2 col-form-label">
                                        Nomor Identitas
                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="text"
                                            class="form-control"
                                            value="<?= htmlspecialchars($data_reservation["identity_number"]) ?>"
                                            readonly>

                                    </div>

                                </div>


                                <div class="form-group row mb-3">

                                    <label class="col-sm-2 col-form-label">
                                        Nama Lengkap
                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="text"
                                            class="form-control"
                                            value="<?= htmlspecialchars($data_reservation["full_name"]) ?>"
                                            readonly>

                                    </div>

                                </div>


                                <div class="form-group row mb-3">

                                    <label class="col-sm-2 col-form-label">
                                        Email
                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="email"
                                            class="form-control"
                                            value="<?= htmlspecialchars($data_reservation["email"]) ?>"
                                            readonly>

                                    </div>

                                </div>


                                <div class="form-group row mb-3">

                                    <label class="col-sm-2 col-form-label">
                                        No HP
                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="text"
                                            class="form-control"
                                            value="<?= htmlspecialchars($data_reservation["phone"]) ?>"
                                            readonly>

                                    </div>

                                </div>


                                <div class="form-group row mb-3">

                                    <label class="col-sm-2 col-form-label">
                                        Alamat
                                    </label>

                                    <div class="col-sm-5">

                                        <textarea
                                            class="form-control"
                                            rows="3"
                                            readonly><?= htmlspecialchars($data_reservation["address"]) ?></textarea>

                                    </div>

                                </div>


                                <hr class="my-4">


                                <!-- ============================== -->
                                <!-- INFORMASI BOOKING -->
                                <!-- ============================== -->


                                <h4 class="page-title mb-0">
                                    <i class="fa-solid fa-bed me-2"></i>
                                    Informasi Booking
                                </h4>

                                <div class="border mt-2 mb-4"></div>


                                <!-- JUMLAH TAMU -->

                                <div class="form-group row mb-3">

                                    <label
                                        for="guest_count"
                                        class="col-sm-2 col-form-label">

                                        Jumlah Tamu

                                    </label>

                                    <div class="col-sm-5">
                                        <input
                                            type="number"
                                            class="form-control"
                                            name="guest_count"
                                            id="guest_count"
                                            min="1"
                                            max="5"
                                            required
                                            value="<?= htmlspecialchars(
                                                        (string)($data_check["guest_count"]
                                                            ?? $data_reservation["guest_count"]
                                                            ?? "")
                                                    ) ?>">
                                    </div>

                                </div>


                                <!-- CHECK IN -->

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
                                            value="<?= htmlspecialchars($data_check["check_in"]
                                                        ?? $data_reservation["check_in"]
                                                        ?? "") ?>"
                                            required>

                                    </div>

                                </div>


                                <!-- CHECK OUT -->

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
                                            value="<?= htmlspecialchars($data_check["check_out"]
                                                        ?? $data_reservation["check_out"]
                                                        ?? "") ?>"
                                            required>

                                    </div>

                                </div>


                                <!-- TIPE KAMAR -->

                                <div class="form-group row mb-3">

                                    <label
                                        for="room_type_id"
                                        class="col-sm-2 col-form-label">

                                        Tipe Kamar

                                    </label>

                                    <div class="col-sm-5">

                                        <select
                                            name="room_type_id"
                                            id="room_type_id"
                                            class="form-select"
                                            required>

                                            <?php foreach ($data_type_rooms as $row) { ?>

                                                <option
                                                    value="<?= htmlspecialchars((string)$row["room_type_id"]) ?>"
                                                    <?= $row["room_type_id"] == (!empty($data_check["room_type_id"]) ? $data_check["room_type_id"] : $data_reservation["room_type_id"])  ? "selected" : "" ?>>

                                                    <?= htmlspecialchars($row["type_name"]) ?>

                                                </option>
                                            <?php } ?>

                                        </select>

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


                                <!-- NOMOR KAMAR -->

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
                                            required>

                                            <?php if (empty($data_room_by_search)) {
                                                foreach ($data_rooms as $row) { ?>
                                                    <?php if ($row["type_name"] == $data_reservation["type_name"]) { ?>

                                                        <option
                                                            value="<?= htmlspecialchars((string)$row["room_id"]) ?>"
                                                            data-rate="<?= htmlspecialchars((string)$row["price_per_night"]) ?>"
                                                            <?= (string)$row["room_id"] === (string)$data_reservation["room_id"] ? "selected" : "" ?>>

                                                            <?= htmlspecialchars($row["room_number"]) ?>
                                                            - Lantai <?= htmlspecialchars($row["floor"] ?? "-") ?>

                                                        </option>

                                                <?php }
                                                }
                                            } else {
                                                ?>
                                                <option value="" disabled selected>Pilih Nomor Kamar</option>
                                                <?php
                                                foreach ($data_room_by_search as $row) { ?>

                                                    <option
                                                        value="<?= htmlspecialchars((string)$row["room_id"]) ?>"
                                                        data-rate="<?= htmlspecialchars((string)$row["price_per_night"]) ?>"
                                                        <?= (string)$row["room_id"] === (string)$data_reservation["room_id"] ? "selected" : "" ?>>

                                                        <?= htmlspecialchars($row["room_number"]) ?>
                                                        - Lantai <?= htmlspecialchars($row["floor"] ?? "-") ?>

                                                    </option>

                                            <?php
                                                }
                                            } ?>

                                        </select>

                                    </div>

                                </div>


                                <!-- HARGA PER MALAM -->

                                <div class="form-group row mb-3">

                                    <label class="col-sm-2 col-form-label">
                                        Harga Permalam
                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="text"
                                            id="room_rate_display"
                                            class="form-control"
                                            readonly>

                                        <input
                                            type="hidden"
                                            name="price_per_night"
                                            id="room_rate">

                                    </div>

                                </div>


                                <hr class="my-4">


                                <!-- ============================== -->
                                <!-- DETAIL BOOKING -->
                                <!-- ============================== -->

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
                                                    Estimasi Reservasi
                                                </h5>

                                                <div class="form-group row mb-3">

                                                    <label class="col-sm-4 col-form-label">
                                                        Total Malam
                                                    </label>

                                                    <div class="col-sm-8">

                                                        <input
                                                            type="text"
                                                            id="total_nights"
                                                            class="form-control"
                                                            readonly>

                                                    </div>

                                                </div>


                                                <div class="form-group row mb-3">

                                                    <label class="col-sm-4 col-form-label">
                                                        Harga Permalam
                                                    </label>

                                                    <div class="col-sm-8">

                                                        <input
                                                            type="text"
                                                            id="summary_price"
                                                            class="form-control"
                                                            readonly>

                                                    </div>

                                                </div>


                                                <div class="form-group row mb-0">

                                                    <label class="col-sm-4 col-form-label fw-bold">
                                                        Total
                                                    </label>

                                                    <div class="col-sm-8">

                                                        <input
                                                            type="text"
                                                            id="total_cost"
                                                            class="form-control fw-bold text-primary"
                                                            readonly>

                                                    </div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                <!-- ============================== -->
                                <!-- INFORMASI PEMBAYARAN -->
                                <!-- ============================== -->

                                <!-- <hr class="my-4">

                                <h4 class="page-title mb-0">
                                    <i class="fa-solid fa-money-bill-wave me-2"></i>
                                    Informasi Pembayaran
                                </h4>

                                <div class="border mt-2 mb-4"></div>


                                <div class="form-group row mb-3">

                                    <label class="col-sm-2 col-form-label">
                                        Metode Pembayaran
                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="text"
                                            class="form-control"
                                            value="<?= htmlspecialchars($data_reservation["payment_method"] ?? "-") ?>"
                                            readonly>

                                    </div>

                                </div>


                                <div class="form-group row mb-3">

                                    <label class="col-sm-2 col-form-label">
                                        Total Pembayaran
                                    </label>

                                    <div class="col-sm-5">

                                        <input
                                            type="text"
                                            class="form-control"
                                            value="Rp <?= number_format((float)($data_reservation["amount"] ?? 0), 0, ",", ".") ?>"
                                            readonly>

                                    </div>

                                </div> -->


                                <!-- BUTTON -->

                                <div class="border-top pt-3 mt-4">

                                    <button
                                        type="submit"
                                        class="btn btn-primary">

                                        <i class="fa-solid fa-floppy-disk me-1"></i>
                                        Update Reservasi

                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-warning"
                                        onclick="cancelUpdate()">

                                        <i class="fa-solid fa-xmark me-1"></i>
                                        Cancel

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>


            <?php include "../app/layouts/footer.php"; ?>

        </div>

    </div>
    <script>
        // =====================================
        // ELEMENT
        // =====================================

        const roomSelect = document.getElementById("room_id");
        const roomRate = document.getElementById("room_rate");
        const roomRateDisplay = document.getElementById("room_rate_display");

        const summaryPrice = document.getElementById("summary_price");
        const totalNights = document.getElementById("total_nights");
        const totalCost = document.getElementById("total_cost");

        const checkIn = document.getElementById("checkin");
        const checkOut = document.getElementById("checkout");


        // =====================================
        // FORMAT RUPIAH
        // =====================================

        function formatRupiah(value) {

            return new Intl.NumberFormat("id-ID", {
                style: "currency",
                currency: "IDR",
                maximumFractionDigits: 0
            }).format(value);

        }


        // =====================================
        // UPDATE HARGA KAMAR
        // =====================================

        function updateRoomPrice() {

            const selectedOption =
                roomSelect.options[roomSelect.selectedIndex];

            const rate = Number(
                selectedOption?.dataset.rate || 0
            );

            roomRate.value = rate;

            roomRateDisplay.value = formatRupiah(rate);

            summaryPrice.value = formatRupiah(rate);

            estimateCost();

        }


        // =====================================
        // ESTIMASI TOTAL RESERVASI
        // =====================================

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
                (end - start) / 86400000
            );

            if (nights <= 0) {

                totalNights.value = "Tanggal Tidak Valid";
                totalCost.value = "Rp 0";

                return;

            }

            const total = nights * price;

            totalNights.value = `${nights} Malam`;

            totalCost.value = formatRupiah(total);

        }


        // =====================================
        // VALIDASI TANGGAL
        // =====================================

        function updateCheckOutMin() {

            if (!checkIn.value) {
                checkOut.min = "";
                return;
            }

            const nextDay = new Date(
                checkIn.value + "T00:00:00"
            );

            nextDay.setDate(nextDay.getDate() + 1);

            const year = nextDay.getFullYear();
            const month = String(nextDay.getMonth() + 1).padStart(2, "0");
            const day = String(nextDay.getDate()).padStart(2, "0");

            checkOut.min = `${year}-${month}-${day}`;

            if (checkOut.value && checkOut.value <= checkIn.value) {
                checkOut.value = "";
            }

        }


        // =====================================
        // EVENT LISTENERS
        // =====================================

        roomSelect.addEventListener("change", updateRoomPrice);

        checkIn.addEventListener("change", function() {

            updateCheckOutMin();

            estimateCost();

        });

        checkOut.addEventListener("change", estimateCost);


        // =====================================
        // INITIAL LOAD
        // =====================================

        updateCheckOutMin();
        updateRoomPrice();


        // =====================================
        // CANCEL
        // =====================================

        function cancelUpdate() {

            window.location.href = "index.php?page=edit-reservation&reset-room=1";
            window.location.href = "index.php?page=reservation";

        }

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
                `index.php?page=edit-reservation&room_type_id=${encodeURIComponent(roomTypeId)}&check_in=${encodeURIComponent(dateIn)}&check_out=${encodeURIComponent(dateOut)}&guest_count=${encodeURIComponent(guestCount)}`;

        }


        // =====================================
        // RESET ROOM
        // =====================================

        function clearRoom() {

            window.location.href =
                "index.php?page=edit-reservation&reset-room=1";

        }
    </script>

</body>

</html>