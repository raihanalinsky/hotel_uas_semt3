<?php

class RoomModel
{
    public function __construct(private mysqli $connect) {}

    public function getRoomSummary(): array
    {
        $query = "
        SELECT
            COUNT(*) AS all_room,

            SUM(
                CASE
                    WHEN room_status = 'available'
                    THEN 1 ELSE 0
                END
            ) AS available,

            SUM(
                CASE
                    WHEN room_status = 'booked'
                    THEN 1 ELSE 0
                END
            ) AS booked,

            SUM(
                CASE
                    WHEN room_status = 'occupied'
                    THEN 1 ELSE 0
                END
            ) AS occupied,

            SUM(
                CASE
                    WHEN room_status = 'maintenance'
                    THEN 1 ELSE 0
                END
            ) AS maintenance,

            SUM(
                CASE
                    WHEN room_status = 'dirty'
                    THEN 1 ELSE 0
                END
            ) AS dirty

        FROM rooms
    ";

        $result = $this->connect->query($query);

        return $result->fetch_assoc();
    }

    public function allRooms()
    {
        $stmt = $this->connect->query("SELECT r.*, rt.* FROM rooms r JOIN room_types rt on rt.room_type_id = r.room_type_id ORDER BY room_number asc;");
        return $stmt->fetch_all(MYSQLI_ASSOC) ?? [];
    }
    public function getAllRoomsByStatus(string $status)
    {
        $stmt = $this->connect->prepare("SELECT r.*, rt.* FROM rooms r JOIN room_types rt on rt.room_type_id = r.room_type_id 
        WHERE room_status = ? ORDER BY room_number asc;");
        $stmt->bind_param("s", $status);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC) ?? [];
    }

    public function getAvailableRooms(int $roomTypeId, string $checkIn, string $checkOut, int $guest_count)
    {
        $stmt = $this->connect->prepare("SELECT r.room_id, r.room_number, r.floor, rt.room_type_id, rt.type_name, rt.price_per_night, rt.capacity
              FROM rooms r
              JOIN room_types rt on r.room_type_id = rt.room_type_id
              WHERE r.room_type_id = ? AND r.room_status = 'AVAILABLE' AND rt.capacity >= ?
              AND NOT EXISTS (
                    SELECT 1
                    FROM reservations res
                    WHERE
                        res.room_id = r.room_id
                        AND res.reservation_status IN ('BOOKED', 'CHECKED_IN')
                        AND res.check_in < ?
                        AND res.check_out > ?
                )");

        $stmt->bind_param(
            "iiss",
            $roomTypeId,
            $guest_count,
            $checkOut,
            $checkIn
        );

        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function findRoomByRoomId(string $room_id)
    {
        $stmt = $this->connect->prepare("SELECT r.*, rt.* FROM rooms r JOIN room_types rt on rt.room_type_id = r.room_type_id WHERE room_id = ?");
        $stmt->bind_param("s", $room_id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function checkDuplicateRoomNumber(string $room_number, ?string $room_id = null)
    {
        if ($room_id !== null) {
            $stmt = $this->connect->prepare("SELECT r.*, rt.* FROM rooms r JOIN room_types rt on rt.room_type_id = r.room_type_id WHERE room_number = ? AND room_id != ?");
            $stmt->bind_param("ss", $room_number, $room_id);
        } else {
            $stmt = $this->connect->prepare("SELECT r.*, rt.* FROM rooms r JOIN room_types rt on rt.room_type_id = r.room_type_id WHERE room_number = ?");
            $stmt->bind_param("s", $room_number);
        }
        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }

    public function addRoom(int $room_type_id, string $room_number, string $floor_number, string $room_status)
    {
        $stmt = $this->connect->prepare("INSERT INTO rooms(room_type_id, room_number, floor, room_status) VALUES (?,?,?,?);");
        $stmt->bind_param("isss", $room_type_id, $room_number, $floor_number, $room_status);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    public function updateRoom(int $room_id, int $room_type_id, string $room_number, string $floor_number, string $room_status)
    {
        $stmt = $this->connect->prepare("UPDATE rooms SET room_type_id = ?, room_number = ?, floor = ?, room_status = ? WHERE room_id = ?");
        $stmt->bind_param("isssi", $room_type_id, $room_number, $floor_number, $room_status, $room_id);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    public function updateStatusRoomByReservationId(int $reservation_id, string $status)
    {
        $stmt = $this->connect->prepare("UPDATE rooms AS r INNER JOIN reservations AS rs ON rs.room_id = r.room_id SET r.room_status = ? WHERE rs.reservation_id = ?;");
        $stmt->bind_param("si", $status, $reservation_id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    public function deleteRoomById(int $id)
    {
        $stmt = $this->connect->prepare("DELETE FROM rooms WHERE room_id = ?;");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }
}
