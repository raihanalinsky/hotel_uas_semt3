
<?php

class DashboardController
{
    public function __construct(
        private DashboardService $dashboardService
    ) {}

    public function index()
    {
        // Validasi periode Cash Flow
        $allowed_periods = [
            "today",
            "week",
            "month",
            "year",
            "5years",
            "10years"
        ];

        $period = $_GET["period"] ?? "month";

        if (!in_array($period, $allowed_periods, true)) {
            $period = "month";
        }

        // Ambil data dashboard
        $result = $this->dashboardService
            ->getDashboardData($period);

        if ($result["status"] !== "success") {
            $_SESSION["status"] = "error";
            $_SESSION["message"] = $result["message"];

            header("Location: index.php?page=dashboard");
            exit;
        }

        // Kirim data ke Views
        $data = $result["data"];

        $checkin_today = $data["checkin_today"];
        $checkout_today = $data["checkout_today"];
        $revenue_today = $data["revenue_today"];

        $data_reservation = $data["data_reservation"];
        $data_rooms = $data["data_rooms"];

        $period = $data["period"];
        $chartData = $data["chartData"];

        require "../app/views/dashboard/dashboard.php";
    }
}
