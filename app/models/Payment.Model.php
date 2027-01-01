<?php

class PaymentModel
{
    public function __construct(private mysqli $connect) {}

    public function addPayment(int $reservation_id, int $user_id, int $amount, string $payment_method)
    {
        $stmt = $this->connect->prepare("INSERT INTO payments(reservation_id, user_id, amount, payment_method) VALUES (?,?,?,?);");
        $stmt->bind_param("iiis", $reservation_id, $user_id, $amount, $payment_method);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function getAllPayment()
    {
        $stmt = $this->connect->query("SELECT p.payment_id,
            p.reservation_id,
            g.full_name AS guest_name,
            rm.room_number,
            p.payment_date,
            p.payment_method,
            p.amount,
            u.full_name AS cashier_name,
            FROM payments p 
            JOIN reservations r on p.reservation_id = r.reservation_id
            JOIN users u on u.user_id = p.user_id 
            JOIN guests g on g.guest_id = r.guest_id 
            JOIN rooms rm on rm.room_id = r.room_id
            ORDER BY p.payment_date DESC");
        return $stmt->fetch_all(MYSQLI_ASSOC) ?? [];
    }
    public function getAllPaymentTop5()
    {
        $stmt = $this->connect->query("SELECT 
            rm.room_number,
            p.amount,
            g.full_name
            FROM payments p 
            JOIN reservations r on p.reservation_id = r.reservation_id
            JOIN users u on u.user_id = p.user_id 
            JOIN guests g on g.guest_id = r.guest_id 
            JOIN rooms rm on rm.room_id = r.room_id
            ORDER BY p.payment_date DESC limit 5");
        return $stmt->fetch_all(MYSQLI_ASSOC) ?? [];
    }

    public function deletePaymentById(int $id)
    {
        $stmt = $this->connect->prepare("DELETE FROM payments WHERE payment_id = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();

        $stmt->close();
        return $result;
    }

    public function findPaymentById(int $id)
    {
        $stmt = $this->connect->prepare("
    SELECT
        p.*,
        r.*,
        (DATEDIFF(r.check_out, r.check_in) * r.price_per_night) AS total_bill,
        (
            SELECT COALESCE(SUM(p2.amount), 0)
            FROM payments p2
            WHERE p2.reservation_id = r.reservation_id
        ) AS total_paid
    FROM payments p
    JOIN reservations r
        ON p.reservation_id = r.reservation_id
    WHERE p.payment_id = ?
");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    public function findPaymentByReservationId(int $reservation_id)
    {
        $stmt = $this->connect->prepare("
        SELECT
            r.reservation_id,
            (DATEDIFF(r.check_out, r.check_in) * r.price_per_night) AS total_bill,
            COALESCE(SUM(p.amount), 0) AS total_paid
        FROM reservations r
        LEFT JOIN payments p
            ON p.reservation_id = r.reservation_id
        WHERE r.reservation_id = ?
        GROUP BY
            r.reservation_id,
            r.check_in,
            r.check_out,
            r.price_per_night
    ");

        $stmt->bind_param("i", $reservation_id);
        $stmt->execute();

        $result = $stmt->get_result();

        $data = $result->fetch_assoc();

        $stmt->close();

        return $data ?: null;
    }

    public function getRevenueByPeriod(string $period)
    {
        $conditions = [
            "today" => [
                "WHERE DATE(payment_date) = CURDATE()",
                "DATE_FORMAT(payment_date, '%Y-%m-%d')"
            ],

            "week" => [
                "WHERE YEARWEEK(payment_date, 1) = YEARWEEK(CURDATE(), 1)",
                "DATE_FORMAT(payment_date, '%Y-%m-%d')"
            ],

            "month" => [
                "WHERE YEAR(payment_date) = YEAR(CURDATE())
             AND MONTH(payment_date) = MONTH(CURDATE())",
                "DATE_FORMAT(payment_date, '%Y-%m-%d')"
            ],

            "year" => [
                "WHERE YEAR(payment_date) = YEAR(CURDATE())",
                "DATE_FORMAT(payment_date, '%Y-%m-01')"
            ],

            "5years" => [
                "WHERE payment_date >= DATE_SUB(CURDATE(), INTERVAL 5 YEAR)",
                "DATE_FORMAT(payment_date, '%Y-01-01')"
            ],

            "10years" => [
                "WHERE payment_date >= DATE_SUB(CURDATE(), INTERVAL 10 YEAR)",
                "DATE_FORMAT(payment_date, '%Y-01-01')"
            ]
        ];

        // Validasi periode
        if (!isset($conditions[$period])) {
            $period = "month";
        }

        [$where, $groupBy] = $conditions[$period];

        $sql = "
        SELECT
            {$groupBy} AS date,
            SUM(amount) AS revenue
        FROM payments
        {$where}
        GROUP BY date
        ORDER BY date ASC
    ";

        $result = $this->connect->query($sql);

        return $result->fetch_all(MYSQLI_ASSOC) ?? [];
    }

    public function getRevenueToday(): float
    {
        $query = "
        SELECT COALESCE(SUM(amount), 0) AS revenue
        FROM payments
        WHERE DATE(payment_date) = CURDATE()
    ";

        $result = $this->connect->query($query);

        return (float) $result->fetch_assoc()["revenue"];
    }

    public function getCashFlowData(string $period): array
    {
        $timezone = new DateTimeZone("Asia/Jakarta");
        $now = new DateTimeImmutable("now", $timezone);

        $start = null;
        $end = null;
        $interval = "";
        $dateFormat = "";

        /*
     * Menentukan rentang dan interval grafik.
     */
        switch ($period) {

            case "today":
                // 00.00 sampai 23.00 hari ini
                $start = $now->setTime(0, 0, 0);
                $end = $start->modify("+1 day");

                $interval = "hour";
                $dateFormat = "%Y-%m-%d %H:00:00";
                break;

            case "week":
                // Senin sampai Minggu
                $start = $now
                    ->modify("monday this week")
                    ->setTime(0, 0, 0);

                $end = $start->modify("+7 days");

                $interval = "day";
                $dateFormat = "%Y-%m-%d";
                break;

            case "month":
                // Tanggal 1 sampai akhir bulan
                $start = $now
                    ->modify("first day of this month")
                    ->setTime(0, 0, 0);

                $end = $start->modify("+1 month");

                $interval = "day";
                $dateFormat = "%Y-%m-%d";
                break;

            case "year":
                // Januari sampai Desember tahun ini
                $start = $now
                    ->setDate((int) $now->format("Y"), 1, 1)
                    ->setTime(0, 0, 0);

                $end = $start->modify("+1 year");

                $interval = "month";
                $dateFormat = "%Y-%m-01";
                break;

            case "5years":
                // 60 bulan terakhir, termasuk bulan ini
                $start = $now
                    ->modify("first day of this month")
                    ->setTime(0, 0, 0)
                    ->modify("-59 months");

                $end = $now
                    ->modify("first day of next month")
                    ->setTime(0, 0, 0);

                $interval = "month";
                $dateFormat = "%Y-%m-01";
                break;

            case "10years":
                // 10 tahun kalender, termasuk tahun ini
                $start = $now
                    ->setDate((int) $now->format("Y") - 9, 1, 1)
                    ->setTime(0, 0, 0);

                $end = $now
                    ->setDate((int) $now->format("Y") + 1, 1, 1)
                    ->setTime(0, 0, 0);

                $interval = "year";
                $dateFormat = "%Y-01-01";
                break;

            default:
                return [];
        }

        /*
     * Query pendapatan berdasarkan interval.
     */
        $query = "
        SELECT
            DATE_FORMAT(payment_date, ?) AS date,
            COALESCE(SUM(amount), 0) AS revenue
        FROM payments
        WHERE payment_date >= ?
          AND payment_date < ?
        GROUP BY DATE_FORMAT(payment_date, ?)
        ORDER BY date ASC
    ";

        $stmt = $this->connect->prepare($query);

        if (!$stmt) {
            throw new RuntimeException(
                "Gagal menyiapkan query cash flow: " .
                    $this->connect->error
            );
        }

        $startDate = $start->format("Y-m-d H:i:s");
        $endDate = $end->format("Y-m-d H:i:s");

        $stmt->bind_param(
            "ssss",
            $dateFormat,
            $startDate,
            $endDate,
            $dateFormat
        );

        if (!$stmt->execute()) {
            throw new RuntimeException(
                "Gagal mengambil data cash flow: " .
                    $stmt->error
            );
        }

        $result = $stmt->get_result();

        /*
     * Simpan hasil query berdasarkan tanggal.
     */
        $revenueData = [];

        while ($row = $result->fetch_assoc()) {
            $revenueData[$row["date"]] = (float) $row["revenue"];
        }

        $stmt->close();

        /*
     * Lengkapi interval yang tidak memiliki transaksi
     * dengan nilai pendapatan 0.
     */
        $cashFlowData = [];

        $current = $start;

        while ($current < $end) {

            switch ($interval) {

                case "hour":
                    $key = $current->format("Y-m-d H:00:00");
                    $next = $current->modify("+1 hour");
                    break;

                case "day":
                    $key = $current->format("Y-m-d");
                    $next = $current->modify("+1 day");
                    break;

                case "month":
                    $key = $current->format("Y-m-01");
                    $next = $current->modify("+1 month");
                    break;

                case "year":
                    $key = $current->format("Y-01-01");
                    $next = $current->modify("+1 year");
                    break;

                default:
                    return [];
            }

            $cashFlowData[] = [
                "date" => $key,
                "revenue" => $revenueData[$key] ?? 0
            ];

            $current = $next;
        }

        return $cashFlowData;
    }
}
