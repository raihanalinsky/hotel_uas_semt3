<?php

class RoomService
{
    public function __construct(private RoomModel $roomModel) {}

    public function getAllRooms()
    {
        return $this->roomModel->allRooms();
    }

    public function addRoom(int $room_type_id, string $room_number, string $floor_number, string $room_status)
    {
        return $this->roomModel->addRoom($room_type_id, $room_number, $floor_number, $room_status);
    }

    public function updateRoom(int $room_id, int $room_type_id, string $room_number,string $floor_number, string $room_status) {
        return $this->roomModel->updateRoom($room_id, $room_type_id, $room_number, $floor_number, $room_status);
    }

    public function deleteRoomById(int $id)
    {
        return $this->roomModel->deleteTypeRoomById($id);
    }

    public function getRoomById(int $id)
    {
        return $this->roomModel->findRoomByRoomId($id);
    }
}
