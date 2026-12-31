<?php

use function PHPSTORM_META\type;

class ReservationModel
{
    public function __construct(private mysqli $connect)
    {
        $this->connect = $connect;
    }

    public function getCheckinToday(): int
    {
        $query = "
        SELECT COUNT(*) AS total
        FROM reservations
        WHERE check_in = CURDATE()
        AND reservation_status != 'cancelled'
    ";

        $result = $this->connect->query($query);

        return (int) $result->fetch_assoc()["total"];
    }

    public function getCheckoutToday(): int
    {
        $query = "
        SELECT COUNT(*) AS total
        FROM reservations
        WHERE check_out = CURDATE()
        AND reservation_status != 'cancelled'
    ";

        $result = $this->connect->query($query);

        return (int) $result->fetch_assoc()["total"];
    }

    public function getReservationSummary(): array
    {
        $query = "
        SELECT
            COUNT(*) AS total_booking,

            SUM(
                CASE
                    WHEN reservation_status = 'booked'
                    THEN 1 ELSE 0
                END
            ) AS booked,

            SUM(
                CASE
                    WHEN reservation_status = 'checked_in'
                    THEN 1 ELSE 0
                END
            ) AS booking_checked_in,

            SUM(
                CASE
                    WHEN reservation_status = 'cancelled'
                    THEN 1 ELSE 0
                END
            ) AS booking_cancelled

        FROM reservations
    ";

        $result = $this->connect->query($query);

        return $result->fetch_assoc();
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
        $stmt = $this->connect->query("SELECT 
        r.reservation_id,
        r.room_id,
        g.identity_number,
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

    public function findReservationById(int $id)
    {
        $stmt = $this->connect->prepare("SELECT 
        r.reservation_id,
        r.room_id,
        g.identity_type,
        g.identity_number,
        g.full_name,
        g.email,
        g.phone,
        g.address,
        u.full_name AS nama_admin,
        rt.room_type_id,
        rt.type_name,
        rt.description,
        rt.capacity,
        rm.room_number,
        r.guest_count,
        r.price_per_night,
        r.booking_date,
        r.check_in,
        r.check_out,
        r.reservation_status,
        p.payment_method,
        (DATEDIFF(r.check_out, r.check_in) * r.price_per_night) AS total_bill,
        COALESCE(SUM(p.amount), 0) AS total_paid
        FROM reservations r
        JOIN guests g ON r.guest_id = g.guest_id
        JOIN users u ON r.user_id = u.user_id
        JOIN rooms rm ON r.room_id = rm.room_id
        JOIN room_types rt ON rm.room_type_id = rt.room_type_id
        LEFT JOIN payments p ON r.reservation_id = p.reservation_id
        WHERE r.reservation_id = ?
        GROUP BY r.reservation_id
        ORDER BY r.booking_date DESC");

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result->fetch_assoc() ?: null;
    }

    public function deleteReservationById(int $id)
    {
        $stmt = $this->connect->prepare("DELETE FROM reservations WHERE reservation_id = ?");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    public function updateReservation(int $reservation_id, int $room_id, int $guest_count, int $price_per_night, string $check_in, string $check_out)
    {
        $stmt = $this->connect->prepare("UPDATE reservations SET room_id = ?, guest_count = ?, price_per_night = ?, check_in = ?, check_out = ? WHERE reservation_id = ?");
        $stmt->bind_param("iiissi", $room_id, $guest_count, $price_per_night, $check_in, $check_out, $reservation_id);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    public function updateReservationStatusById(int $id, string $status)
    {
        $stmt = $this->connect->prepare("UPDATE reservations SET reservation_status = ? WHERE reservation_id = ?");
        $stmt->bind_param("si", $status, $id);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }
}
