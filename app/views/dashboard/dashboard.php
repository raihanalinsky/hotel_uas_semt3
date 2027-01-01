<?php

// ========================================
// DEFAULT DATA
// ========================================

$checkin_today = $checkin_today ?? 0;
$checkout_today = $checkout_today ?? 0;
$revenue_today = $revenue_today ?? 0;

$data_reservation = $data_reservation ?? [];
$data_rooms = $data_rooms ?? [];
$data_last_booked = $data_last_booked ?? [];
$data_last_check_in = $data_last_check_in ?? [];
$data_last_check_out = $data_last_check_out ?? [];
$data_dirty_room = $data_dirty_room ?? [];
$data_maintenance_room = $data_maintenance_room ?? [];
$data_last_payment = $data_last_payment ?? [];

$period = $period ?? "month";
$chartData = $chartData ?? [];


// ========================================
// DATA BOOKING
// ========================================

$bookingCards = [
    [
        "label" => "Total Booking",
        "value" => $data_reservation["total_booking"] ?? 0,
        "icon" => "fa-calendar-check",
        "color" => "bg-dark"
    ],
    [
        "label" => "Menunggu Check-in",
        "value" => $data_reservation["booked"] ?? 0,
        "icon" => "fa-clock",
        "color" => "bg-warning"
    ],
    [
        "label" => "Sedang Menginap",
        "value" => $data_reservation["booking_checked_in"] ?? 0,
        "icon" => "fa-bed",
        "color" => "bg-info"
    ],
    [
        "label" => "Booking Dibatalkan",
        "value" => $data_reservation["booking_cancelled"] ?? 0,
        "icon" => "fa-circle-xmark",
        "color" => "bg-danger"
    ]
];


// ========================================
// DATA KAMAR
// ========================================

$roomCards = [
    [
        "label" => "Total Kamar",
        "value" => $data_rooms["all_room"] ?? 0,
        "icon" => "fa-hotel",
        "color" => "bg-dark"
    ],
    [
        "label" => "Kamar Tersedia",
        "value" => $data_rooms["available"] ?? 0,
        "icon" => "fa-door-open",
        "color" => "bg-success"
    ],
    [
        "label" => "Kamar Terisi",
        "value" => $data_rooms["occupied"] ?? 0,
        "icon" => "fa-bed",
        "color" => "bg-info"
    ],
    [
        "label" => "Kamar Tidak Siap",
        "value" => ($data_rooms["maintenance"] ?? 0) +
            ($data_rooms["dirty"] ?? 0),
        "icon" => "fa-screwdriver-wrench",
        "color" => "bg-danger"
    ]
];


// ========================================
// DATA RESERVASI TERAKHIR
// ========================================

$roomColors = [
    "Standar" => "bg-primary",
    "Superior" => "bg-success",
    "Deluxe"          => "bg-warning text-dark",
    "Executive"       => "bg-dark",
    "Junior Suite"         => "bg-danger",
    "Family Room"          => "bg-info text-warning",
    "Suite"           => "bg-danger",
    "Presidential Suite"   => "bg-dark text-warning",
];

$bookedCards = [];

if (!empty($data_last_booked)) {
    foreach ($data_last_booked as $row) {
        $typeName = $row["type_name"] ?? "";

        $bookedCards[] = [
            "name"      => $row["full_name"] ?? "-",
            "type_room" => $typeName,
            "color"     => $roomColors[$typeName] ?? "bg-primary"
        ];
    }
}

$checkInCards = [];

if (!empty($data_last_check_in)) {
    foreach ($data_last_check_in as $row) {
        $typeName = $row["type_name"] ?? "";

        $checkInCards[] = [
            "name"      => $row["full_name"] ?? "-",
            "type_room" => $typeName,
            "room_number" => $row["room_number"],
            "color"     => $roomColors[$typeName] ?? "bg-primary"
        ];
    }
}

$checkOutCards = [];

if (!empty($data_last_check_out)) {
    foreach ($data_last_check_out as $row) {
        $typeName = $row["type_name"] ?? "";

        $checkOutCards[] = [
            "name"      => $row["full_name"] ?? "-",
            "type_room" => $typeName,
            "room_number" => $row["room_number"],
            "color"     => $roomColors[$typeName] ?? "bg-primary"
        ];
    }
}
?>

<?php if (isset($_SESSION["message"])): ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: <?= json_encode($_SESSION["status"] ?? "success") ?>,
                title: <?= json_encode(
                            "Hai, " . ($_SESSION["full_name"] ?? "Pengguna"),
                            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
                        ) ?>,
                text: <?= json_encode(
                            $_SESSION["message"],
                            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
                        ) ?>,
                confirmButtonText: "OK"
            });
        });
    </script>

    <?php
    unset($_SESSION["message"], $_SESSION["status"]);
    ?>

<?php endif; ?>

<head>
    <title>Dashboard | Mercure Centre</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="4x4" href="assets/images/mercure.png">
</head>

<body>

    <!-- Preloader -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <!-- Navbar -->
    <?php include "../app/layouts/navbar.php"; ?>

    <!-- Sidebar -->
    <?php include "../app/layouts/sidebar.php"; ?>

    <div class="page-wrapper">

        <!-- BREADCRUMB -->
        <div class="page-breadcrumb">

            <div class="row align-items-center">

                <div class="col-md-8">

                    <h4 class="page-title mb-1">
                        Dashboard Hotel
                    </h4>

                    <small class="text-muted">
                        Ringkasan operasional dan performa Mercure Hotel
                    </small>

                </div>

                <div class="col-md-4 text-md-end">

                    <nav aria-label="breadcrumb">

                        <ol class="breadcrumb justify-content-md-end mb-0">

                            <li class="breadcrumb-item">
                                <a href="#">Home</a>
                            </li>

                            <li class="breadcrumb-item active">
                                Dashboard
                            </li>

                        </ol>

                    </nav>

                </div>

            </div>

        </div>

        <div class="container-fluid">

            <!-- ================================= -->
            <!-- AKTIVITAS HARI INI -->
            <!-- ================================= -->

            <div class="row mb-3">

                <div class="col-12 mb-2">

                    <h5 class="text-uppercase text-muted fw-bold">
                        Aktivitas Hari Ini
                    </h5>

                </div>

                <!-- CHECK IN -->
                <div class="col-md-6 col-lg-4">

                    <div class="card card-hover">

                        <div class="box bg-cyan text-center py-4">

                            <i class="fa-solid fa-door-open text-white fa-2x mb-2"></i>

                            <h2 class="text-white mb-1">
                                <?= number_format($checkin_today) ?>
                            </h2>

                            <h6 class="text-white mb-0">
                                Check-in Hari Ini
                            </h6>

                        </div>

                    </div>

                </div>

                <!-- CHECK OUT -->
                <div class="col-md-6 col-lg-4">

                    <div class="card card-hover">

                        <div class="box bg-success text-center py-4">

                            <i class="fa-solid fa-right-from-bracket text-white fa-2x mb-2"></i>

                            <h2 class="text-white mb-1">
                                <?= number_format($checkout_today) ?>
                            </h2>

                            <h6 class="text-white mb-0">
                                Check-out Hari Ini
                            </h6>

                        </div>

                    </div>

                </div>

                <!-- REVENUE -->
                <div class="col-md-6 col-lg-4">

                    <div class="card card-hover">

                        <div class="box bg-danger text-center py-4">

                            <i class="fa-solid fa-money-bill-wave text-white fa-2x mb-2"></i>

                            <h2 class="text-white mb-1">
                                Rp <?= number_format($revenue_today, 0, ',', '.') ?>
                            </h2>

                            <h6 class="text-white mb-0">
                                Pendapatan Hari Ini
                            </h6>

                        </div>

                    </div>

                </div>

            </div>

            <!-- ================================= -->
            <!-- RINGKASAN BOOKING -->
            <!-- ================================= -->

            <div class="row mb-3">

                <div class="col-12 mb-2">

                    <h5 class="text-uppercase text-muted fw-bold">
                        Ringkasan Booking
                    </h5>

                </div>

                <?php foreach ($bookingCards as $card): ?>

                    <div class="col-md-6 col-lg-3">

                        <div class="card card-hover">

                            <div class="<?= htmlspecialchars($card["color"]) ?> p-3 text-white text-center">

                                <i class="fa-solid <?= htmlspecialchars($card["icon"]) ?> fa-lg mb-2"></i>

                                <h3 class="mb-1">
                                    <?= number_format($card["value"]) ?>
                                </h3>

                                <small>
                                    <?= htmlspecialchars($card["label"]) ?>
                                </small>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- ================================= -->
            <!-- STATUS KAMAR -->
            <!-- ================================= -->

            <div class="row mb-3">

                <div class="col-12 mb-2">

                    <h5 class="text-uppercase text-muted fw-bold">
                        Status Kamar
                    </h5>

                </div>

                <?php foreach ($roomCards as $card): ?>

                    <div class="col-md-6 col-lg-3">

                        <div class="card card-hover">

                            <div class="<?= htmlspecialchars($card["color"]) ?> p-3 text-white text-center">

                                <i class="fa-solid <?= htmlspecialchars($card["icon"]) ?> fa-lg mb-2"></i>

                                <h3 class="mb-1">
                                    <?= number_format($card["value"]) ?>
                                </h3>

                                <small>
                                    <?= htmlspecialchars($card["label"]) ?>
                                </small>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <!-- Ringkasan data -->

            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-0">Booking Terbaru</h5>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Tipe Kamar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bookedCards as $card) {
                                ?>
                                    <tr>
                                        <td>
                                            <?= htmlspecialchars($card["name"]) ?>
                                        </td>
                                        <td>
                                            <span class="badge <?= $card["color"] ?> bg-solid">
                                                <?= htmlspecialchars($card["type_room"]) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-0">Check In Terbaru</h5>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Tipe Kamar</th>
                                    <th scope="col">Nomor Kamar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($checkInCards as $row) {
                                ?>
                                    <tr>
                                        <td><?= $row["name"] ?></td>
                                        <td>
                                            <span class="badge <?= $row['color'] ?>">
                                                <?= $row['type_room'] ?>
                                            </span>
                                        </td>
                                        <td><?= $row['room_number'] ?></td>
                                    </tr>
                                <?php
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-0">Check Out Terbaru</h5>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Tipe Kamar</th>
                                    <th scope="col">Nomor Kamar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($checkOutCards as $row) {
                                ?>
                                    <tr>
                                        <td><?= $row["name"] ?></td>
                                        <td>
                                            <span class="badge <?= $row['color'] ?>">
                                                <?= $row['type_room'] ?>
                                            </span>
                                        </td>
                                        <td><?= $row['room_number'] ?></td>
                                    </tr>
                                <?php
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-0">Kamar Kotor</h5>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Nomor Kamar</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Lantai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data_dirty_room as $row) {
                                ?>
                                    <tr>
                                        <td><?= $row["room_number"] ?></td>
                                        <td>
                                            <span class="badge bg-danger">
                                                <?= $row['room_status'] ?>
                                            </span>
                                        </td>
                                        <td><?= $row['floor'] ?></td>
                                    </tr>
                                <?php
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-0">Kamar Perbaikan</h5>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Nomor Kamar</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Lantai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data_maintenance_room as $row) {
                                ?>
                                    <tr>
                                        <td><?= $row["room_number"] ?></td>
                                        <td>
                                            <span class="badge bg-warning">
                                                <?= $row['room_status'] ?>
                                            </span>
                                        </td>
                                        <td><?= $row['floor'] ?></td>
                                    </tr>
                                <?php
                                } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-0">Pembayaran Hari Ini</h5>
                        </div>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Nomor Kamar</th>
                                    <th scope="col">Pembayaran</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $color = ["info", "warning", "success", "danger", "primary"];
                                foreach ($data_last_payment as $i => $row) {
                                    $c = $color[$i % count($color)];
                                ?>
                                    <tr>
                                        <td>
                                            <span class="badge bg-<?= $c ?>">
                                                <?= $row['full_name'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= $row['room_number'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                Rp.<?= number_format($row['amount']) ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- ================================= -->
            <!-- CASH FLOW -->
            <!-- ================================= -->

            <div class="row">

                <div class="col-12">

                    <div class="card">

                        <div class="card-body">

                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                                <div>

                                    <h4 class="card-title mb-1">
                                        Cash Flow
                                    </h4>

                                    <small class="text-muted">
                                        Ringkasan pendapatan pembayaran hotel
                                    </small>

                                </div>

                                <!-- FILTER PERIODE -->
                                <form method="GET" class="d-flex align-items-center gap-2">

                                    <input
                                        type="hidden"
                                        name="page"
                                        value="dashboard">

                                    <label for="period" class="fw-bold text-muted">
                                        Periode:
                                    </label>

                                    <select
                                        name="period"
                                        id="period"
                                        class="form-select form-select-sm"
                                        onchange="this.form.submit()">

                                        <option value="today"
                                            <?= $period === "today" ? "selected" : "" ?>>
                                            Hari Ini
                                        </option>

                                        <option value="week"
                                            <?= $period === "week" ? "selected" : "" ?>>
                                            Minggu Ini
                                        </option>

                                        <option value="month"
                                            <?= $period === "month" ? "selected" : "" ?>>
                                            Bulan Ini
                                        </option>

                                        <option value="year"
                                            <?= $period === "year" ? "selected" : "" ?>>
                                            Tahun Ini
                                        </option>

                                        <option value="5years"
                                            <?= $period === "5years" ? "selected" : "" ?>>
                                            5 Tahun Terakhir
                                        </option>

                                        <option value="10years"
                                            <?= $period === "10years" ? "selected" : "" ?>>
                                            10 Tahun Terakhir
                                        </option>

                                    </select>

                                </form>

                            </div>

                            <!-- CHART -->
                            <div
                                id="cash-flow-chart"
                                style="height: 350px; width: 100%;">
                            </div>

                            <p
                                id="chart-empty-message"
                                class="text-center text-muted mt-2 mb-0"
                                style="display: none;">

                                Belum ada data pendapatan pada periode ini.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <!-- FOOTER -->
            <?php include "../app/layouts/footer.php"; ?>

        </div>

    </div>

    <!-- ================================= -->
    <!-- FLOT CHART LIBRARIES -->
    <!-- ================================= -->

    <script src="assets/libs/flot/excanvas.js"></script>
    <script src="assets/libs/flot/jquery.flot.js"></script>
    <script src="assets/libs/flot/jquery.flot.time.js"></script>
    <script src="assets/libs/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>

    <!-- ================================= -->
    <!-- CASH FLOW CHART -->
    <!-- ================================= -->

    <script>
        $(document).ready(function() {

            // Data dari DashboardController
            const cashFlowData = <?= json_encode(
                                        $chartData,
                                        JSON_HEX_TAG |
                                            JSON_HEX_APOS |
                                            JSON_HEX_QUOT |
                                            JSON_HEX_AMP |
                                            JSON_NUMERIC_CHECK
                                    ) ?>;

            const period = <?= json_encode($period) ?>;

            const chartElement = $("#cash-flow-chart");

            const emptyMessage = $("#chart-empty-message");

            // Periksa data grafik
            if (!Array.isArray(cashFlowData) || cashFlowData.length === 0) {

                chartElement.hide();
                emptyMessage.show();

                return;
            }

            chartElement.show();
            emptyMessage.hide();

            // Konfigurasi interval sumbu X
            let tickSize = [1, "day"];
            let timeFormat = "%d %b";

            switch (period) {

                case "today":

                    tickSize = [1, "hour"];
                    timeFormat = "%H:%M";

                    break;

                case "week":

                    tickSize = [1, "day"];
                    timeFormat = "%d %b";

                    break;

                case "month":

                    tickSize = [1, "day"];
                    timeFormat = "%d %b";

                    break;

                case "year":

                    tickSize = [1, "month"];
                    timeFormat = "%b %Y";

                    break;

                case "5years":

                    tickSize = [6, "month"];
                    timeFormat = "%b %Y";

                    break;

                case "10years":

                    tickSize = [1, "year"];
                    timeFormat = "%Y";

                    break;

            }

            // Render Flot Chart

            $.plot(chartElement, [{
                label: "Pendapatan",
                data: cashFlowData,
                color: "#26c6da",

                lines: {
                    show: true,
                    fill: true,
                    fillColor: {
                        colors: [{
                                opacity: 0.15
                            },
                            {
                                opacity: 0.02
                            }
                        ]
                    },
                    lineWidth: 2
                },

                points: {
                    show: true,
                    radius: 3,
                    fill: true
                }
            }], {

                grid: {
                    hoverable: true,
                    clickable: true,
                    borderWidth: 1,
                    borderColor: "#e5e5e5",
                    backgroundColor: "#ffffff"
                },

                xaxis: {
                    mode: "time",
                    timezone: "browser",
                    timeformat: timeFormat,
                    tickSize: tickSize,
                    min: cashFlowData[0][0],
                    max: cashFlowData[cashFlowData.length - 1][0]
                },

                yaxis: {
                    min: 0,
                    tickFormatter: function(value) {
                        return "Rp " + value.toLocaleString("id-ID");
                    }
                },

                tooltip: true,

                tooltipOpts: {
                    content: function(label, x, y) {

                        const date = new Date(x);

                        let formattedDate;

                        if (period === "today") {
                            formattedDate = date.toLocaleString("id-ID", {
                                day: "2-digit",
                                month: "long",
                                year: "numeric",
                                hour: "2-digit",
                                minute: "2-digit"
                            });
                        } else {
                            formattedDate = date.toLocaleDateString("id-ID", {
                                day: "2-digit",
                                month: "long",
                                year: "numeric"
                            });
                        }

                        return formattedDate +
                            "<br>Pendapatan: <strong>Rp " +
                            y.toLocaleString("id-ID") +
                            "</strong>";
                    },

                    shifts: {
                        x: 10,
                        y: 20
                    }
                }
            });


        });
    </script>

</body>

</html>