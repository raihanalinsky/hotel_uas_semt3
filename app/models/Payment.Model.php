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
}
