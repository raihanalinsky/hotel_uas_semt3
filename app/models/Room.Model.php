<?php

class RoomModel
{
    public function __construct(private mysqli $connect) {}

    public function countAllRoomsByRoomStatus(?string $roomstatus = null)
    {

        if ($roomstatus !== null) {
            $stmt = $this->connect->prepare("SELECT count(*) total FROM rooms WHERE room_status = ?;");
            $stmt->bind_param("s", $roomstatus);
        } else {
            $stmt = $this->connect->prepare("SELECT count(*) total FROM rooms");
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $total = $result->fetch_assoc();
        $data = $total["total"] ?? 0;
        return $data;
    }

    public function allRooms()
    {
        $stmt = $this->connect->query("SELECT r.*, rt.* FROM rooms r JOIN room_types rt on rt.room_type_id = r.room_type_id");
        return $stmt->fetch_all(MYSQLI_ASSOC) ?? [];
    }

    public function findRoomByRoomId(string $room_id)
    {
        $stmt = $this->connect->prepare("SELECT r.*, rt.* FROM rooms r JOIN room_types rt on rt.room_type_id = r.room_type_id WHERE room_id = ?");
        $stmt->bind_param("s", $room_id);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function addRoom(int $room_type_id, string $room_number, string $floor_number, string $room_status)
    {
        $stmt = $this->connect->prepare("INSERT INTO rooms(room_type_id, room_number, floor, room_status) VALUES (?,?,?,?);");
        $stmt->bind_param("isss", $room_type_id, $room_number, $floor_number, $room_status);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    public function updateRoom(int $room_id, int $room_type_id, string $room_number,string $floor_number, string $room_status)
    {
        $stmt = $this->connect->prepare("UPDATE rooms SET room_type_id = ?, room_number = ?, floor = ?, room_status = ? WHERE room_id = ?");
        $stmt->bind_param("isssi", $room_type_id, $room_number, $floor_number, $room_status, $room_id);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    public function deleteTypeRoomById(int $id)
    {
        $stmt = $this->connect->prepare("DELETE FROM rooms WHERE room_id = ?;");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }
}
