<?php


class TypeRoomModel
{
    public function __construct(private mysqli $connect) {}

    public function allCategory()
    {
        $stmt = $this->connect->query("SELECT * FROM room_types");
        return $stmt ? $stmt->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function addCategory(string $name, string $description, int $price, int $capacity): bool
    {
        $stmt = $this->connect->prepare("INSERT INTO room_types(type_name, description, price_per_night, capacity) VALUES (?,?,?,?) ");
        $stmt->bind_param("ssii", $name, $description, $price, $capacity);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    public function checkTypeName(string $name, ?int $room_type_id = null)
    {
        if ($room_type_id == null) {
            $stmt = $this->connect->prepare("SELECT * FROM room_types WHERE type_name =?;");
            $stmt->bind_param("s", $name);
        } else {
            $stmt = $this->connect->prepare("SELECT * FROM room_types WHERE type_name =? AND room_type_id != ?;");
            $stmt->bind_param("si", $name, $room_type_id);
        }
        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }

    public function findTypeRoomById(string $id)
    {
        $stmt = $this->connect->prepare("SELECT * FROM room_types WHERE room_type_id = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function updateTypeRoomById(string $type_name, string $des, int $price, int $capacity, int $id)
    {
        $stmt = $this->connect->prepare("UPDATE room_types SET type_name = ?, description = ?, price_per_night = ?, capacity = ? WHERE room_type_id = ?;");
        $stmt->bind_param("ssiis", $type_name, $des, $price, $capacity, $id);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    public function deleteTypeRoomById(int $id)
    {
        $stmt = $this->connect->prepare("DELETE FROM room_types WHERE room_type_id = ?;");
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }
}
