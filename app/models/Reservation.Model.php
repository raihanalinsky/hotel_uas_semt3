<?php

use function PHPSTORM_META\type;

class ReservationModel
{
    public function __construct(private mysqli $connect)
    {
        $this->connect = $connect;
    }

    public function countAllGuestsToday($type = 'check_in')
    {
        $allowed = ['check_in', 'check_out'];

        $coloumn = in_array($type, $allowed) ? $type : 'check_in';

        $stmt = $this->connect->prepare("SELECT count(*) as Guests_today from reservations where $coloumn = curdate()");
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();

        return $data["Guests_today"] ?? 0;
    }

    public function sumAllPaymentsToday()
    {
        $stmt = $this->connect->query("SELECT SUM(amount) as amount FROM payments WHERE date(payment_date) = CURDATE();");
        $reslut = $stmt->fetch_assoc();

        $total = $reslut["amount"] ?? 0;

        return $total;
    }

    public function countAllReservationByStatus(?string $status = null)
    {
        if ($status !== null) {
            $stmt = $this->connect->prepare("SELECT count(*) as total FROM reservations WHERE reservation_status = ?;");

            $stmt->bind_param("s", $status);
        } else {
            $stmt = $this->connect->prepare("SELECT count(*) as total FROM reservations");
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $total = $result->fetch_assoc();

        $data = $total["total"] ?? 0;
        return $data;
    }

    public function addReservation(int $guest_id, int $user_id, int $room_id, int $guest_count, int $price_per_night, string $checkin, string $checkout, string $reservation_status)
    {
        $stmt = $this->connect->prepare("INSERT INTO reservations(guest_id, user_id, room_id, guest_count, price_per_night, check_in, check_out, reservation_status) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param("iiiiisss", $guest_id, $user_id, $room_id, $guest_count, $price_per_night, $checkin, $checkout, $reservation_status);

        $stmt->execute();
        return $this->connect->insert_id;
    }

    public function getAllReservation()
    {
        // $stmt = $this->connect->query("SELECT r.*, g.*, u.full_name as nama_admin, rm.* FROM reservations r JOIN guests g on g.guest_id = r.guest_id JOIN users u on u.user_id = r.user_id JOIN rooms rm on rm.room_id = r.room_id");
        $stmt = $this->connect->query("SELECT 
        r.reservation_id,
        r.room_id,
        g.full_name,
        g.email,
        g.phone,
        g.address,
        u.full_name AS nama_admin,
        rm.room_number,
        r.guest_count,
        r.price_per_night,
        r.booking_date,
        r.check_in,
        r.check_out,
        r.reservation_status,
        (DATEDIFF(r.check_out, r.check_in) * r.price_per_night) AS total_bill,
        COALESCE(SUM(p.amount), 0) AS total_paid

    FROM reservations r
    JOIN guests g ON r.guest_id = g.guest_id
    JOIN users u ON r.user_id = u.user_id
    JOIN rooms rm ON r.room_id = rm.room_id
    LEFT JOIN payments p ON r.reservation_id = p.reservation_id
    GROUP BY r.reservation_id
    ORDER BY r.booking_date DESC");

        return $stmt ? $stmt->fetch_all(MYSQLI_ASSOC) : [];
    }
}
