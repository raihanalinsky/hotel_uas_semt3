<?php


class HousekeeperController
{
    public function __construct(private RoomService $roomService) {}

    public function index()
    {
        $data_rooms = $this->roomService->getAllRoomsByStatus("dirty");
        require_once "../app/views/housekeeper/index.php";
        exit;
    }

    public function update()
    {
        if (isset($_POST["room_id"])) {
            $room_id = $_POST["room_id"];
            $room_type_id = $_POST["room_type_id"];
            $room_number = $_POST["room_number"];
            $floor = $_POST["floor"];
            $room_status = $_POST["room_status"];

            $result = $this->roomService->updateRoom($room_id, $room_type_id, $room_number, $floor, $room_status);
            $_SESSION["status"] = $result["status"];
            $_SESSION["message"] = $result["message"];

            header("Location: index.php?page=housekeeping");
            exit;
        }
        header("Location: index.php?page=housekeeping");
        exit;
    }
}
