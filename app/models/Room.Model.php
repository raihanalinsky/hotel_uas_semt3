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

    public function allRooms(){
        $stmt = $this->connect->query("SELECT r.*, rt.* FROM rooms r JOIN room_types rt on rt.room_type_id = r.room_type_id");
        $result = $stmt->fetch_all(MYSQLI_ASSOC) ?? [];
        return $result;

    }

    public function findRoomByRoomNumber(string $room_number){
        $stmt = $this->connect->prepare("SELECT * FROM rooms WHERE room_number = ?");
        $stmt->bind_param("s", $room_number);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function addRoom(int $room_type_id, string $room_number, int $floor_number, string $bed_type, string $smoking_status, int $accessibility_status, string $room_status, ?string $notes = null){
        $stmt = $this->connect->prepare("INSERT INTO rooms(room_type_id, room_number, floor_number, bed_type, smoking_status, accessibility_status, room_status, notes) VALUES (?,?,?,?,?,?,?,?);");
        $stmt->bind_param("isississ", $room_type_id, $room_number, $floor_number, $bed_type, $smoking_status, $accessibility_status, $room_status, $notes);
        $stmt->execute();

        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }
}
