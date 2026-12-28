<?php

class PaymentModel
{
    public function __construct(private mysqli $connect) {}

    public function addPayment(int $reservation_id, int $user_id, int $amount, string $payment_method)
    {
        $stmt = $this->connect->prepare("INSERT INTO payments(reservation_id, user_id, payment_date, amount, payment_method) VALUES (?,?, curdate(),?,?);");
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
            u.full_name AS cashier_name FROM payments p JOIN reservations r on p.reservation_id = r.reservation_id
        JOIN users u on u.user_id = p.user_id JOIN guests g on g.guest_id = r.guest_id JOIN rooms rm on rm.room_id = r.room_id");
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
}
