
<?php

/**
 * Data dari DashboardController:
 *
 * $checkin_today
 * $checkout_today
 * $revenue_today
 * $data_booking
 * $data_room
 * $period
 * $cashFlowData = [
 *     ["date" => "2026-12-01", "revenue" => 1500000],
 *     ["date" => "2026-12-02", "revenue" => 2000000]
 * ];
 */

$checkin_today = $checkin_today ?? 0;
$checkout_today = $checkout_today ?? 0;
$revenue_today = $revenue_today ?? 0;

$data_booking = $data_booking ?? [];
$data_room = $data_room ?? [];

$period = $period ?? "month";
$cashFlowData = $cashFlowData ?? [];

// Default data agar tidak muncul undefined index
$booking = [
    "total_booking" => $data_booking["total_booking"] ?? 0,
    "booked" => $data_booking["booked"] ?? 0,
    "booking_checked_in" => $data_booking["booking_checked_in"] ?? 0,
    "booking_cancelled" => $data_booking["booking_cancelled"] ?? 0
];

$room = [
    "all_room" => $data_room["all_room"] ?? 0,
    "available" => $data_room["available"] ?? 0,
    "occupied" => $data_room["occupied"] ?? 0,
    "not_ready" => ($data_room["maintenance"] ?? 0) +
                   ($data_room["inactive"] ?? 0)
];

// Siapkan data grafik Flot dalam timestamp milidetik
$chartData = [];

foreach ($cashFlowData as $item) {
    $timestamp = strtotime($item["date"] ?? "");

    if ($timestamp !== false) {
        $chartData[] = [
            $timestamp * 1000,
            (float) ($item["revenue"] ?? 0)
        ];
    }
}

?>

<?php include "../app/layouts/navbar.php"; ?>

<body>

    <?php if (isset($_SESSION["message"])): ?>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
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

    <!-- Preloader -->
    <div class="preloader">
        <div class="lds-ripple">
            <div class="lds-pos"></div>
            <div class="lds-pos"></div>
        </div>
    </div>

    <!-- Sidebar -->
    <?php include "../app/layouts/sidebar.php"; ?>

    <div class="page-wrapper">

        <!-- Page Breadcrumb -->
        <div class="page-breadcrumb">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="page-title mb-1">Dashboard Hotel</h4>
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

            <!-- ========================= -->
            <!-- AKTIVITAS HARI INI -->
            <!-- ========================= -->

            <div class="row mb-3">
                <div class="col-12 mb-2">
                    <h5 class="text-uppercase text-muted fw-bold">
                        Aktivitas Hari Ini
                    </h5>
                </div>

                <!-- Check In -->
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

                <!-- Check Out -->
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

                <!-- Revenue -->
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

            <!-- ========================= -->
            <!-- RINGKASAN BOOKING -->
            <!-- ========================= -->

            <div class="row mb-3">

                <div class="col-12 mb-2">
                    <h5 class="text-uppercase text-muted fw-bold">
                        Ringkasan Booking
                    </h5>
                </div>

                <?php
                $bookingCards = [
                    [
                        "label" => "Total Booking",
                        "value" => $booking["total_booking"],
                        "icon" => "fa-calendar-check",
                        "color" => "bg-dark"
                    ],
                    [
                        "label" => "Menunggu Check-in",
                        "value" => $booking["booked"],
                        "icon" => "fa-clock",
                        "color" => "bg-warning"
                    ],
                    [
                        "label" => "Sedang Menginap",
                        "value" => $booking["booking_checked_in"],
                        "icon" => "fa-bed",
                        "color" => "bg-info"
                    ],
                    [
                        "label" => "Booking Dibatalkan",
                        "value" => $booking["booking_cancelled"],
                        "icon" => "fa-circle-xmark",
                        "color" => "bg-danger"
                    ]
                ];
                ?>

                <?php foreach ($bookingCards as $card): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card card-hover">
                            <div class="<?= $card["color"] ?> p-3 text-white text-center">
                                <i class="fa-solid <?= $card["icon"] ?> fa-lg mb-2"></i>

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

            <!-- ========================= -->
            <!-- STATUS KAMAR -->
            <!-- ========================= -->

            <div class="row mb-3">

                <div class="col-12 mb-2">
                    <h5 class="text-uppercase text-muted fw-bold">
                        Status Kamar
                    </h5>
                </div>

                <?php
                $roomCards = [
                    [
                        "label" => "Total Kamar",
                        "value" => $room["all_room"],
                        "icon" => "fa-hotel",
                        "color" => "bg-dark"
                    ],
                    [
                        "label" => "Kamar Tersedia",
                        "value" => $room["available"],
                        "icon" => "fa-door-open",
                        "color" => "bg-success"
                    ],
                    [
                        "label" => "Kamar Terisi",
                        "value" => $room["occupied"],
                        "icon" => "fa-bed",
                        "color" => "bg-info"
                    ],
                    [
                        "label" => "Kamar Tidak Siap",
                        "value" => $room["not_ready"],
                        "icon" => "fa-screwdriver-wrench",
                        "color" => "bg-danger"
                    ]
                ];
                ?>

                <?php foreach ($roomCards as $card): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="card card-hover">
                            <div class="<?= $card["color"] ?> p-3 text-white text-center">
                                <i class="fa-solid <?= $card["icon"] ?> fa-lg mb-2"></i>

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

            <!-- ========================= -->
            <!-- CASH FLOW -->
            <!-- ========================= -->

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

                                <form method="GET" class="d-flex align-items-center gap-2">

                                    <input
                                        type="hidden"
                                        name="page"
                                        value="<?= htmlspecialchars($_GET["page"] ?? "dashboard") ?>"
                                    >

                                    <label for="period" class="fw-bold text-muted">
                                        Periode:
                                    </label>

                                    <select
                                        name="period"
                                        id="period"
                                        class="form-select form-select-sm"
                                        onchange="this.form.submit()"
                                    >
                                        <option value="today" <?= $period === "today" ? "selected" : "" ?>>
                                            Hari Ini
                                        </option>

                                        <option value="week" <?= $period === "week" ? "selected" : "" ?>>
                                            Minggu Ini
                                        </option>

                                        <option value="month" <?= $period === "month" ? "selected" : "" ?>>
                                            Bulan Ini
                                        </option>

                                        <option value="year" <?= $period === "year" ? "selected" : "" ?>>
                                            Tahun Ini
                                        </option>

                                        <option value="5years" <?= $period === "5years" ? "selected" : "" ?>>
                                            5 Tahun Terakhir
                                        </option>

                                        <option value="10years" <?= $period === "10years" ? "selected" : "" ?>>
                                            10 Tahun Terakhir
                                        </option>
                                    </select>

                                </form>

                            </div>

                            <div id="cash-flow-chart" style="height: 350px; width: 100%;"></div>

                            <?php if (empty($chartData)): ?>
                                <p class="text-center text-muted mt-2 mb-0">
                                    Belum ada data pendapatan pada periode ini.
                                </p>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>

            </div>

            <!-- Footer -->
            <?php include "../app/layouts/footer.php"; ?>

        </div>
    </div>

    <!-- Flot Chart Libraries -->
    <script src="assets/libs/flot/excanvas.js"></script>
    <script src="assets/libs/flot/jquery.flot.js"></script>
    <script src="assets/libs/flot/jquery.flot.time.js"></script>
    <script src="assets/libs/flot.tooltip/js/jquery.flot.tooltip.min.js"></script>

    <!-- Cash Flow Chart -->
    <script>
        $(document).ready(function () {

            const cashFlowData = <?= json_encode(
                $chartData,
                JSON_NUMERIC_CHECK
            ) ?>;

            if (!cashFlowData.length) {
                return;
            }

            $.plot("#cash-flow-chart", [
                {
                    label: "Pendapatan",
                    data: cashFlowData,
                    color: "#26c6da",
                    lines: {
                        show: true,
                        fill: true,
                        lineWidth: 2
                    },
                    points: {
                        show: true,
                        radius: 4
                    }
                }
            ], {
                grid: {
                    hoverable: true,
                    clickable: true,
                    borderWidth: 1,
                    borderColor: "#e5e5e5"
                },

                xaxis: {
                    mode: "time",
                    timeformat: "%d %b",
                    tickSize: [1, "day"],
                    timezone: "browser"
                },

                yaxis: {
                    min: 0,
                    tickFormatter: function (value) {
                        return "Rp " + value.toLocaleString("id-ID");
                    }
                },

                tooltip: true,
                tooltipOpts: {
                    content: function (label, x, y) {
                        const date = new Date(x);

                        return date.toLocaleDateString("id-ID", {
                            day: "2-digit",
                            month: "long",
                            year: "numeric"
                        }) + " : Rp " + y.toLocaleString("id-ID");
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
